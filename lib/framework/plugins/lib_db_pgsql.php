<?php
// [LIB - Smart.Framework / Plugins / PostgreSQL Database Client]
// (c) 2006-present unix-world.org - all rights reserved
// r.8.7 / smart.framework.v.8.7

//----------------------------------------------------- PREVENT SEPARATE EXECUTION WITH VERSION CHECK
if((!defined('SMART_FRAMEWORK_VERSION')) || ((string)SMART_FRAMEWORK_VERSION !== 'smart.framework.v.8.7')) {
	@http_response_code(500);
	die('Invalid Framework Version in PHP Script: '.@basename(__FILE__).' ...');
} //end if
//-----------------------------------------------------

// [===]+[!==] ready

// NOTES ABOUT REUSING CONNECTIONS:
//		* BY DEFAULT the PHP PgSQL driver reuses connections if the same host:port@dbname#username are used
//		* this is not enough since Smart.Framework uses also the concept of settings like UTF8 and transaction mode
//		* thus the Smart.Framework implements a separate mechanism to control the connections re-use, to avoid break transactions while mixing (re)connections

//======================================================
// Smart-Framework - PostgreSQL Database Client
// DEPENDS:
//	* Smart::
//	* SmartUnicode::
//	* SmartFramework::
// DEPENDS-EXT: PHP PgSQL Extension
//======================================================

// [REGEX-SAFE-OK] ; [PHP8]

//=====================================================================================
//===================================================================================== CLASS START
//=====================================================================================


/**
 * Class: SmartPgsqlDb - provides a Static PostgreSQL DB Server Client that can be used just with the DEFAULT connection from configs.
 *
 * Minimum supported version of PostgreSQL is: 9.6
 * Tested and Stable on PostgreSQL versions:  9.6.x / 10.x / 11.x / 12.x / 13.x / 14.x / 15.x / 16.x / 17.x / 18.x
 * Tested and Stable with PgPool-II versions: 3.2.x / 3.3.x / 3.4.x / 3.5.x / 3.6.x / 3.7.x / 4.0.x / 4.1.x / 4.2.x
 * Tested and Stable with PgBouncer: all versions
 *
 * This class provides an easy and convenient way to work with the PostgreSQL DEFAULT connection, as all methods are static.
 * It can be used just with the DEFAULT connection which must be set in etc/config.php: $configs['pgsql'].
 * It connects automatically, when needed (the connection is lazy, and is made just when is needed to avoid permanent connections to PgSQL which slower down the app and takes busy the slots).
 * NOTICE: You should never modify the (optional) connection parameter which should always have the value of (string) 'DEFAULT' for this static class to work.
 * Actually you should not use this parameter at all as it is optional ... This parameter is reserved for advanced usage to implement derived classes like SmartPgsqlExtDb !
 *
 * <code>
 *
 * // The connection to the DEFAULT PostgreSQL Server will be done automatically, when needed, using the config parameters ; but if you want to pre-connect, use SmartPgsqlDb::default_connect() ...
 * $count = (int) SmartPgsqlDb::count_data('SELECT COUNT("id") FROM "table" WHERE ("active" = \''.SmartPgsqlDb::escape_str('some-id').'\')');
 * $non_associative_read_multi_records = (array) SmartPgsqlDb::read_data('SELECT * FROM "table" WHERE "id" = '.SmartPgsqlDb::escape_literal(3));
 * $associative_read_multi_records = (array) SmartPgsqlDb::read_adata('SELECT * FROM "table" WHERE "id" = $1', array('other-id'));
 * $associative_read_for_just_one_record = (array) SmartPgsqlDb::read_asdata('SELECT * FROM "table" WHERE "id" = $1 LIMIT 1 OFFSET 0', array(99)); // NOTICE: this function will return just one record, so always use LIMIT 1 OFFSET 0 (or LIMIT 0,1) ; if the query will return more records will raise an error
 * $update = (array) SmartPgsqlDb::write_data('UPDATE "table" SET "active" = 1 WHERE "id" = $1', array(55)); // will return an array[ 0 => message, 1 => (int) affected rows ]
 * $arr_insert = array(
 * 		'id' => 100,
 * 		'active' => 1,
 * 		'name' => 'Test Record'
 * );
 * $insert = (array) SmartPgsqlDb::write_data('INSERT INTO "table" '.SmartPgsqlDb::prepare_statement($arr_insert, 'insert'));
 * $prepared_sql = SmartPgsqlDb::prepare_param_query('SELECT * FROM "table" WHERE "id" = $1', [99]);
 *
 * </code>
 *
 * @usage  		static object: Class::method() - This class provides only STATIC methods
 * @hints		This class have no catcheable exception because the ONLY errors will raise are when the server returns an ERROR regarding a malformed SQL Statement, which is not acceptable to be just exception, so will raise a fatal error !
 *
 * @depends 	extensions: PHP PostgreSQL ; classes: Smart, SmartEnvironment, SmartHashCrypto, SmartUnicode, SmartFramework ; constants: SMART_FRAMEWORK_SQL_CHARSET, SMART_FRAMEWORK_LIB_PATH
 * @version 	v.20260807
 * @package 	Plugins:Database:PostgreSQL
 *
 */
final class SmartPgsqlDb {

	// ::

	public const CONNECTION_DEFAULT = 'DEFAULT';

	private const minVersionServer = '9.6.x'; // PostgreSQL minimum version required [11.3.x] or later (DO NOT RUN THIS SOFTWARE ON OLDER PostgreSQL Versions !!!

	private static $slow_time = 0.0050;
	private static $server_version = [];

	private static $default_connection = null;
	private static $ini_set = false;


	//======================================================
	/**
	 * Pre-connects manually to the Default PostgreSQL Server.
	 * This function is OPTIONAL as the connection on the DEFAULT PostgreSQL Server will be done automatically when needed.
	 * Anyway, if there is a need to create an explicit connection to the DEFAULT PostgreSQL server earlier, this function can be used by example in App Bootstrap.
	 *
	 * @return Connection Resource
	 */
	public static function default_connect() {
		//--
		return self::check_connection(self::CONNECTION_DEFAULT, 'DEFAULT-CONNECT');
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Create a PostgreSQL Server Custom Connection.
	 * This MUST NOT be used with the default connection ... as that is handled automatically.
	 *
	 * @param STRING $yhost 						:: db host
	 * @param STRING $yport 						:: db port
	 * @param STRING $ydb 							:: db name
	 * @param STRING $yuser							:: db user
	 * @param STRING $ypass							:: db pass
	 * @param INTEGER $ytimeout 					:: connection timeout
	 * @param ENUM $y_transact_mode					:: transactional mode ('READ COMMITTED' | 'REPEATABLE READ' | 'SERIALIZABLE' | '' to leave it as default)
	 * @param FLOAT $y_debug_sql_slowtime			:: debug query slow time
	 * @param ENUM $y_type							:: server type: postgresql or pgpool2
	 *
	 * @return RESOURCE/OBJECT						:: the postgresql connection resource ID or Object (since PHP 8.1+)
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public static function server_connect(?string $yhost, null|int|string $yport, ?string $ydb, ?string $yuser, ?string $ypass, ?int $ytimeout, ?string $y_transact_mode='', ?float $y_debug_sql_slowtime=0, ?string $y_type='postgresql') { // mixed

		//--
		if(defined('SMART_FRAMEWORK_SQL_CHARSET')) {
			if((string)SMART_FRAMEWORK_SQL_CHARSET !== 'UTF8') {
				self::error('[PRE-CONNECT]', 'PHP-PgSQL', 'Check App Configuration', 'The SMART_FRAMEWORK_SQL_CHARSET must be set as: UTF8', 'Invalid INI Settings');
				return null;
			} //end if
		} else {
			self::error('[PRE-CONNECT]', 'PHP-PgSQL', 'Check App Configuration', 'The SMART_FRAMEWORK_SQL_CHARSET must be set', 'Invalid INI Settings');
			return null;
		} //end if else
		//--

		//--
		if(!function_exists('pg_connect')) {
			self::error('[PRE-CONNECT]', 'PHP-PgSQL', 'Check PgSQL PHP Extension', 'PHP Extension is required to run this software !', 'Cannot find PgSQL PHP Extension');
			return null;
		} //end if
		//--
		if(self::$ini_set !== true) {
			ini_set('pgsql.ignore_notice', '0'); // this is REQUIRED to be set to 0 in order to work with advanced PostgreSQL Notifications (example: write ignores)
			self::$ini_set = true;
		} //end if
		if((string)ini_get('pgsql.ignore_notice') !== '0') { // {{{SYNC-PGSQL-NOTIF-CHECK}}}
			self::error('[PRE-CONNECT]', 'PHP-Inits-PgSQL', 'Check PgSQL PHP.INI Settings', 'SETTINGS: PostgreSQL Notifications need to be ENABLED in PHP.INI !', 'SET in PHP.INI this: pgsql.ignore_notice = 0');
			return null;
		} //end if
		//--

		//-- connection timeout
		$timeout = (int) $ytimeout;
		//--
		if($timeout < 1) {
			$timeout = 1;
		} //end if
		if($timeout > 60) {
			$timeout = 60;
		} //end if
		//--

		//-- debug settings
		if(SmartEnvironment::ifDebug()) {
			//--
			$y_debug_sql_slowtime = (float) $y_debug_sql_slowtime;
			if($y_debug_sql_slowtime <= 0) {
				$y_debug_sql_slowtime = (float) self::$slow_time;
			} //end if
			//--
			if($y_debug_sql_slowtime < 0.0000001) {
				$y_debug_sql_slowtime = 0.0000001;
			} elseif($y_debug_sql_slowtime > 0.9999999) {
				$y_debug_sql_slowtime = 0.9999999;
			} //end if
			//--
			self::$slow_time = (float) $y_debug_sql_slowtime; // update
			//--
		} //end if
		//--

		//-- debug inits
		if(SmartEnvironment::ifDebug()) {
			SmartEnvironment::setDebugMsg('db', 'pgsql|slow-time', number_format(self::$slow_time, 7, '.', ''), '=');
			SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
				'type' => 'metainfo',
				'data' => 'Database Server: PgSQL ('.$y_type.') / App Connector Version: '.SMART_FRAMEWORK_VERSION.' / Connection Charset: '.SMART_FRAMEWORK_SQL_CHARSET
			]);
			SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
				'type' => 'metainfo',
				'data' => 'Connection Timeout: '.$timeout.' seconds / Fast Query Reference Time < '.self::$slow_time.' seconds'
			]);
		} //end if
		//--

		//--
		if((string)$ypass !== '') {
			$password = (string) Smart::b64_dec((string)$ypass, true); // STRICT
		} else {
			$password = '';
		} //end if else
		//--

		//--
		if(((string)$yhost === '') OR ((int)$yport <= 0) OR ((string)$ydb === '') OR ((string)$yuser === '')) { // {{{SYNC-PGSQL-CFG-PARAMS-CHECK}}}
			self::error('[PRE-CONNECT]', 'Config Params Check', 'The Default PostgreSQL Configs are not complete !', 'Some of the configs[pgsql] parameters are missing !', 'Can not connect to PostgreSQL Server');
			return null;
		} //end if
		//--

		//-- {{{SYNC-CONNECTIONS-IDS}}}
		$the_conn_key = (string) $yhost.':'.$yport.'@'.$ydb.'#'.$yuser;
		//--
	//	$connection = @pg_connect('host='.$yhost.' port='.$yport.' dbname='.$ydb.' user='.$yuser.' password='.$password.' connect_timeout='.$timeout);
		$connection = @pg_connect('host='.$yhost.' port='.$yport.' dbname='.$ydb.' user='.$yuser.' password='.$password.' connect_timeout='.$timeout.' sslmode=disable gssencmode=disable'); // bug fix for frozen connections `gssencmode` ; extra added `sslmode`
		// @pg_close($connection) (if is resource) ; but reusing connections policy dissalow disconnects
		//--
		if(!self::is_valid_connection($connection)) {
			self::error((string)$yhost.':'.$yport.'@'.$ydb.'#'.$yuser, 'Connection', 'Connect to PgSQL Server', 'NO CONNECTION !!!', 'Connection Failed to PgSQL Server !');
			return null;
		} //end if
		//--
		if(SmartEnvironment::ifDebug()) {
			SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
				'type' => 'open-close',
				'data' => 'Connected to PgSQL Server: '.$the_conn_key,
				'connection' => (string) self::connection_hash($connection)
			]);
		} //end if
		//--

		//--
		@pg_set_error_verbosity($connection, PGSQL_ERRORS_DEFAULT); // this must be reset to PGSQL_ERRORS_DEFAULT and must NOT use PGSQL_ERRORS_VERBOSE because will affect write-igdata notice messages
		//--
		$tmp_pg_tracefile = 'tmp/logs/pgsql-trace.log';
		//--
		if(SmartEnvironment::ifDebug()) {
			//--
			if(defined('SMART_FRAMEWORK_DEBUG_SQL_TRACE')) {
				if(function_exists('pg_trace')) {
					@pg_trace($tmp_pg_tracefile, 'w', $connection); // pg_trace can cause some PHP versions to crash (Ex: Debian 6.0.6 with PHP 5.3 / Apache 2.0.x)
				} //end if
			} //end if
			//--
		} //end if else
		//--

		//--
		$result = @pg_query_params($connection, 'SELECT pg_encoding_to_char("encoding") FROM "pg_database" WHERE "datname" = $1', array($ydb));
		if(!$result) {
			self::error($connection, 'Encoding-Charset', 'Check Query Failed', 'Error='.@pg_last_error($connection), 'DB='.$ydb);
			return null;
		} //end if
		$server_encoding = @pg_fetch_row($result);
		if((!is_array($server_encoding)) OR ((string)trim((string)$server_encoding[0]) !== (string)trim((string)SMART_FRAMEWORK_SQL_CHARSET))) {
			self::error($connection, 'Encoding-Get-Charset', 'Wrong Server Encoding on PgSQL Server', 'Server='.$server_encoding[0], 'Client='.SMART_FRAMEWORK_SQL_CHARSET);
			return null;
		} //end if
		if(self::is_valid_result($result)) { // check in case of error
			@pg_free_result($result);
		} //end if
		//--

		//--
		$encoding = (int) @pg_set_client_encoding($connection, (string)SMART_FRAMEWORK_SQL_CHARSET);
		//--
		if(((int)$encoding < 0) OR ((string)@pg_client_encoding($connection) !== (string)SMART_FRAMEWORK_SQL_CHARSET)) {
			self::error($connection, 'Encoding-Check-Charset', 'Failed to set Client Encoding on PgSQL Server', 'Server='.SMART_FRAMEWORK_SQL_CHARSET, 'Client='.@pg_client_encoding($connection));
			return null;
		} //end if
		//--
		if(SmartEnvironment::ifDebug()) {
			SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
				'type' => 'set',
				'data' => 'SET Client Encoding [+check] to: '.@pg_client_encoding($connection),
				'connection' => (string) self::connection_hash($connection),
				'skip-count' => 'yes'
			]);
		} //end if
		//--

		//--
		$transact = (string) strtoupper((string)$y_transact_mode);
		switch((string)$transact) {
			case 'SERIALIZABLE':
			case 'REPEATABLE READ':
			case 'READ COMMITTED':
				//--
				$result = @pg_query($connection, 'SET SESSION CHARACTERISTICS AS TRANSACTION ISOLATION LEVEL '.$transact);
				if(!$result) {
					self::error($connection, 'Set-Session-Transaction-Level', 'Failed to Set Session Transaction Level as '.$transact, 'Error='.@pg_last_error($connection), 'DB='.$ydb);
					return null;
				} //end if
				if(self::is_valid_result($result)) { // check in case of error
					@pg_free_result($result);
				} //end if
				//--
				$result = @pg_query($connection, 'SHOW transaction_isolation');
				$chk = @pg_fetch_row($result);
				if((!is_array($chk)) OR ((string)trim((string)$chk[0]) === '') OR ((string)$transact !== (string)strtoupper((string)trim((string)$chk[0])))) {
					self::error($connection, 'Check-Session-Transaction-Level', 'Failed to Set Session Transaction Level as '.$transact, 'Error='.@pg_last_error($connection), 'DB='.$ydb);
					return null;
				} //end if
				if(SmartEnvironment::ifDebug()) {
					SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
						'type' => 'set',
						'data' => 'SET Session Transaction Isolation Level [+check] to: '.strtoupper($chk[0]),
						'connection' => (string) self::connection_hash($connection),
						'skip-count' => 'yes'
					]);
				} //end if
				if(self::is_valid_result($result)) { // check in case of error
					@pg_free_result($result);
				} //end if
				//--
				break;
			default:
				// LEAVE THE SESSION TRANSACTION AS SET IN CFG
		} //end switch
		//--

		//-- export only at the end (after all settings)
		SmartEnvironment::$Connections['pgsql'][(string)$the_conn_key] = &$connection; // export connection
		//--

		//-- OUTPUT
		return $connection; // mixed
		//-- OUTPUT

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Fix a string to be compliant with PgSQL LIKE / ILIKE / SIMILAR syntax.
	 * It will use special quotes for the LIKE / ILIKE / SIMILAR special characters: % _ and \
	 * This function IS NOT INTENDED TO ESCAPE AGAINST SQL INJECTIONS ; USE IT ONLY WITH PREPARED PARAMS OR USE escape_str() with mode 'likes' / escape_literal() with mode 'likes'
	 *
	 * @param STRING $y_string						:: A String or a Number to be Quoted for LIKES
	 */
	public static function quote_likes(?string $y_string) : string {
		//--
		if((string)$y_string === '') {
			return '';
		} //end if
		//--
		return (string) str_replace(['\\', '_', '%'], ['\\\\', '\\_', '\\%'], (string)$y_string); // escape for LIKE / ILIKE / SIMILAR: extra special escape: \ = \\ ; _ = \_ ; % = \%
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Fix a string to be compliant with PgSQL REGEX syntax.
	 * It will use special quotes for the REGEX special characters: . \ + * ? [ ^ ] $ ( ) { } = ! < > | : -
	 * This function IS NOT INTENDED TO ESCAPE AGAINST SQL INJECTIONS ; USE IT ONLY WITH PREPARED PARAMS OR USE escape_str() with mode 'regex' / escape_literal() with mode 'regex'
	 *
	 * @param STRING $y_string						:: A String or a Number to be Quoted for REGEX
	 */
	public static function quote_regex(?string $y_string) : string {
		//--
		if((string)$y_string === '') {
			return '';
		} //end if
		//--
		return (string) preg_quote((string)str_replace(['\\'], [''], (string)$y_string)); // escape for regex: ~ ~* !~ !~*
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Escape a string to be compliant and Safe (against SQL Injection) with PgSQL standards.
	 * This function WILL NOT ADD the SINGLE QUOTES (') arround the string, but just will just escape it to be safe.
	 *
	 * @param STRING $y_string						:: A String or a Number to be Escaped
	 * @param ENUM $y_mode							:: '' = default ; 'likes' = Escape LIKE / ILIKE / SIMILAR Syntax (% _) ; :: '' = default ; 'regex' = Escape ~ ~* !~ !~* Syntax
	 * @param RESOURCE $y_connection				:: the connection
	 * @return STRING 								:: The Escaped String without surrounding quotes
	 *
	 */
	public static function escape_str(?string $y_string, ?string $y_mode='', $y_connection=self::CONNECTION_DEFAULT) : string {

		//==
		$y_connection = self::check_connection($y_connection, 'ESCAPE-STR:['.$y_mode.']');
		//==

		//--
		if((string)$y_string === '') {
			return '';
		} //end if
		//--

		//-- Fix
		$y_string = (string) SmartUnicode::fix_charset((string)$y_string);
		$y_mode = (string) trim((string)strtolower((string)$y_mode));
		//--

		//--
		if((string)$y_mode === 'likes') { // escape for LIKE / ILIKE / SIMILAR: extra special escape: \ = \\ ; _ = \_ ; % = \%
			$y_string = (string) self::quote_likes((string)$y_string);
		} elseif((string)$y_mode === 'regex') { // escape for regex: ~ ~* !~ !~*
			$y_string = (string) self::quote_regex((string)$y_string);
		} //end if else
		//--
		$y_string = (string) @pg_escape_string($y_connection, (string)$y_string); // [CONN]
		//--

		//--
		return (string) $y_string;
		//--

	} // END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Escape a variable in the literal way to be compliant and Safe (against SQL Injection) with PgSQL standards.
	 * This function WILL ADD the SINGLE QUOTES (') arround the string as needed and will escape expressions containing backslashes \ in the postgresql way using E'' escapes.
	 * This is the preferred way to escape variables inside PostgreSQL SQL Statements, and is better than escape_str().
	 *
	 * @param STRING $y_string						:: A String or a Number to be Escaped
	 * @param ENUM $y_mode							:: '' = default ; 'likes' = Escape LIKE / ILIKE / SIMILAR Syntax (% _) ; :: '' = default ; 'regex' = Escape ~ ~* !~ !~* Syntax
	 * @param RESOURCE $y_connection				:: the connection
	 * @return STRING 								:: The Escaped String with surrounding single quotes ; example: 'string'
	 *
	 */
	public static function escape_literal(?string $y_string, ?string $y_mode='', $y_connection=self::CONNECTION_DEFAULT) : string {

		//==
		$y_connection = self::check_connection($y_connection, 'ESCAPE-LITERAL:['.$y_mode.']');
		//==

		//--
		if((string)$y_string === '') {
			(string) @pg_escape_literal($y_connection, ''); // [CONN] ; bug fix: MUST NOT RETUN EMPTY STRING here, PostgreSQL Escape Literal adds single quotes arround empty string
		} //end if
		//--

		//-- Fix
		$y_string = (string) SmartUnicode::fix_charset((string)$y_string);
		$y_mode = (string) trim((string)strtolower((string)$y_mode));
		//--

		//--
		if((string)$y_mode === 'likes') { // escape for LIKE / ILIKE / SIMILAR: extra special escape: \ = \\ ; _ = \_ ; % = \%
			$y_string = (string) self::quote_likes((string)$y_string);
		} elseif((string)$y_mode === 'regex') { // escape for regex: ~ ~* !~ !~*
			$y_string = (string) self::quote_regex((string)$y_string);
		} //end if else
		//--
		$y_string = (string) @pg_escape_literal($y_connection, (string)$y_string); // [CONN]
		//--

		//--
		return (string) $y_string;
		//--

	} // END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Escape an identifier to be compliant and Safe (against SQL Injection) with PgSQL standards.
	 * This function WILL ADD the DOUBLE QUOTES (") arround the identifiers (fields / table names) as needed.
	 * If Identifier is Empty will Raise Error.
	 *
	 * @param STRING $y_identifier					:: The Identifier to be Escaped: field / table
	 * @param RESOURCE $y_connection				:: the connection
	 * @return STRING 								:: The Escaped Identifier with surrounding double quotes ; example: "field" / "table"
	 *
	 */
	public static function escape_identifier(?string $y_identifier, $y_connection=self::CONNECTION_DEFAULT) : string {

		//==
		$y_connection = self::check_connection($y_connection, 'ESCAPE-IDENTIFIER');
		//==

		//--
		if((string)$y_identifier === '') { // this is ERROR, an identifier can not be empty
			self::error($y_connection, 'ESCAPE-IDENTIFIER', 'Identifier string is Empty');
			return (string) @pg_escape_identifier($y_connection, ''); // [CONN] ; bug fix: MUST NOT RETURN EMPTY STRING HERE, PostgreSQL Escape Identifier adds double quotes arround empty string
		} //end if
		//--

		//-- Fix
		$y_identifier = (string) SmartUnicode::utf8_to_iso((string)$y_identifier); // this is in sync with validate table and field names to make them all ISO
		$y_identifier = (string) SmartUnicode::fix_charset((string)$y_identifier); // fix in the case that something went wrong
		$y_identifier = (string) str_replace('?', '', (string)$y_identifier); // remove ? after conversion
		//--

		//--
		$y_identifier = (string) @pg_escape_identifier($y_connection, (string)$y_identifier); // [CONN]
		//--

		//--
		return (string) $y_identifier;
		//--

	} // END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Fix charset for param queries
	 * Used for: pg_query_params()
	 *
	 * @param ARRAY $arr_params						:: A mixed variable
	 * @return STRING 								:: JSON string
	 *
	 */
	private static function escape_arr_params(array $arr_params) : array {

		//--
		if(empty($arr_params)) {
			return [];
		} //end if
		//--

		//--
		foreach($arr_params as $k => $v) {
			$arr_params[$k] = (string) SmartUnicode::fix_charset((string)strval($v)); // fix
		} //end foreach
		//--

		//--
		return (array) $arr_params;
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * PostgreSQL compliant and Safe Json Encode.
	 * This should be used with PostgreSQL json / jsonb fields.
	 *
	 * @param STRING $y_mixed_content				:: A mixed variable
	 * @return STRING 								:: JSON string
	 *
	 */
	public static function json_encode($y_mixed_content, int $y_depth=512) : string {
		//-- {{{SYNC-JSON-DEFAULT-AND-MAX-DEPTH}}}
		if((int)$y_depth <= 0) {
			$y_depth = 512; // default
		} elseif((int)$y_depth > 1024) {
			$y_depth = 1024; // max
		} //end if
		//--
		$json = (string) @json_encode($y_mixed_content, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE, (int)$y_depth); // Fix: must return a string ; depth was added in PHP 5.5 only !
		if((string)$json === '') {
			Smart::log_warning('Invalid Encoded Json in '.__METHOD__.'() for input: '.print_r($y_mixed_content,1)); // this should not happen except if PHP's json encode fails !!!
			$json = '[]'; // FIX: in PostgreSQL JSON/JSON-B fields cannot be empty, thus consider empty array
		} //end if
		//--
		return (string) $json;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Check if a Schema Exists in the current Database.
	 *
	 * @param STRING $y_schema 						:: The Schema Name
	 * @param RESOURCE $y_connection				:: The connection to PgSQL server
	 * @return 0/1									:: 1 if exists ; 0 if not
	 *
	 */
	public static function check_if_schema_exists(?string $y_schema, $y_connection=self::CONNECTION_DEFAULT) : int {

		//==
		$y_connection = self::check_connection($y_connection, 'SCHEMA-CHECK-IF-EXISTS');
		//==

		//--
		$y_schema = (string) trim((string)$y_schema);
		if((string)$y_schema === '') {
			return 0;
		} //end if
		//--

		//--
		$y_schema = (string) str_replace('"', '', (string)$y_schema); // remove quotes if any
		//--

		//--
		$out = 0;
		//--
		$arr_data = (array) self::read_data('SELECT "nspname" FROM "pg_namespace" WHERE ("nspname" = \''.self::escape_str((string)$y_schema, '', $y_connection).'\')', 'Check if Schema Exists', $y_connection);
		if(isset($arr_data[0]) AND ((string)$arr_data[0] === (string)$y_schema)) {
			$out = 1;
		} //end if
		//--

		//--
		return (int) $out;
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Check if a Table Exists in the current Database.
	 *
	 * @param STRING $y_table 						:: The Table Name
	 * @param STRING $y_schema						:: The Schema Name
	 * @param RESOURCE $y_connection				:: The connection to PgSQL server
	 * @return 0/1									:: 1 if exists ; 0 if not
	 *
	 */
	public static function check_if_table_exists(?string $y_table, ?string $y_schema='public', $y_connection=self::CONNECTION_DEFAULT) : int {

		//==
		$y_connection = self::check_connection($y_connection, 'TABLE-CHECK-IF-EXISTS');
		//==

		//--
		$y_table = (string) trim((string)$y_table);
		if((string)$y_table === '') {
			return 0;
		} //end if
		//--
		$y_schema = (string) trim((string)$y_schema);
		if((string)$y_schema === '') {
			return 0;
		} //end if
		//--

		//--
		$y_table = (string) str_replace('"', '', (string)$y_table); // remove quotes if any
		//--
		$arr_data = self::read_data('SELECT "tablename", "schemaname" FROM "pg_tables" WHERE (("schemaname" = \''.self::escape_str((string)$y_schema, '', $y_connection).'\') AND ("tablename" = \''.self::escape_str((string)$y_table, '', $y_connection).'\'))', 'Check if Table Exists', $y_connection);
		if(array_key_exists(0, $arr_data) AND ((string)$arr_data[0] === (string)$y_table)) {
			return 1;
		} //end if else
		//--

		//--
		return 0;
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * PgSQL Query :: Count
	 * This function is intended to be used for count type queries: SELECT COUNT().
	 *
	 * @param STRING $queryval						:: the query
	 * @param STRING $params_or_title 				:: *optional* array of parameters ($1, $2, ... $n) or query title for easy debugging
	 * @param RESOURCE $y_connection				:: the connection
	 * @return INTEGER								:: the result of COUNT()
	 */
	public static function count_data(?string $queryval, array|null|string $params_or_title='', $y_connection=self::CONNECTION_DEFAULT) : int {

		//==
		$y_connection = self::check_connection($y_connection, 'COUNT-DATA');
		//==

		//-- samples
		// $queryval = 'SELECT COUNT(*) FROM "tablename" WHERE ("field" = \'x\')';
		//--

		//--
		if((string)trim((string)$queryval) === '') {
			self::error($y_connection, 'COUNT-DATA', 'Query string is Empty', $queryval, $params_or_title);
			return 0;
		} //end if
		//--

		//--
		$time_start = 0;
		if(SmartEnvironment::ifDebug()) {
			$time_start = microtime(true);
		} //end if
		//--

		//--
		$use_param_query = false;
		if(is_array($params_or_title)) {
			if((int)Smart::array_size($params_or_title) > 0) {
				$use_param_query = true;
			} else {
				$params_or_title = '';
			} //end if else
		} //end if
		//--
		$result = null;
		if($use_param_query === true) {
			$the_query_title = '';
			if(array_key_exists('@title', $params_or_title) OR array_key_exists('@params', $params_or_title)) {
				$the_query_title = (string) $params_or_title['@title'];
				if(is_array($params_or_title['@params'])) {
					$params_or_title = (array) $params_or_title['@params'];
				} else {
					$params_or_title = [];
				} //end if else
			} //end if
			$params_or_title = (array) self::escape_arr_params((array)$params_or_title); // fix charset
			$result = @pg_query_params($y_connection, (string)$queryval, (array)$params_or_title);
		} else {
			$the_query_title = (string) $params_or_title;
			$result = @pg_query($y_connection, (string)$queryval);
		} //end if else
		//--

		//--
		$error = '';
		if(!$result) {
			$error = 'Query FAILED: '.@pg_last_error($y_connection);
		} //end if else
		//--

		//--
		$time_end = 0;
		if(SmartEnvironment::ifDebug()) {
			$time_end = (float) (microtime(true) - (float)$time_start);
		} //end if
		//--

		//--
		$pgsql_result_count = 0; // store COUNT data
		if((string)$error === '') {
			if($result) {
				$record = @pg_fetch_row($result);
				if(is_array($record)) {
					$pgsql_result_count = (int) Smart::format_number_int(intval($record[0] ?? null));
				} //end if
			} //end if
		} //end if
		//--

		//--
		if(SmartEnvironment::ifDebug()) {
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|total-queries', 1, '+');
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|total-time', $time_end, '+');
			//--
			if(is_array($params_or_title)) {
				$dbg_query_params = (array) $params_or_title;
			} else {
				$dbg_query_params = '';
			} //end if else
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
				'type' => 'count',
				'data' => 'COUNT :: '.$the_query_title,
				'query' => $queryval,
				'params' => $dbg_query_params,
				'rows' => $pgsql_result_count,
				'time' => Smart::format_number_dec($time_end, 9, '.', ''),
				'connection' => (string) self::connection_hash($y_connection)
			]);
			//--
		} //end if
		//--

		//-- init vars
		if((string)$error !== '') {
			//--
			self::error($y_connection, 'COUNT-DATA', $error, $queryval, $params_or_title);
			return 0;
			//--
		} //end else
		//--

		//--
		if(self::is_valid_result($result)) { // check in case of error
			@pg_free_result($result);
		} //end if
		//--

		//--
		return (int) Smart::format_number_int($pgsql_result_count, '+'); // be sure is 0 or greater
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * PgSQL Query :: Read (Non-Associative) one or multiple rows.
	 * This function is intended to be used for read type queries: SELECT.
	 *
	 * @param STRING $queryval						:: the query
	 * @param STRING $params_or_title 				:: *optional* array of parameters ($1, $2, ... $n) or query title for easy debugging
	 * @param RESOURCE $y_connection				:: the connection
	 * @return ARRAY (non-asociative) of results	:: array('column-0-0', 'column-0-1', null, ..., 'column-0-n', 'column-1-0', 'column-1-1', ... 'column-1-n', ..., 'column-m-0', 'column-m-1', ..., 'column-m-n')
	 */
	public static function read_data(?string $queryval, array|null|string $params_or_title='', $y_connection=self::CONNECTION_DEFAULT) : array {

		//==
		$y_connection = self::check_connection($y_connection, 'READ-DATA');
		//==

		//-- samples
		// $queryval = 'SELECT * FROM "tablename" WHERE ("field" = \'x\') ORDER BY "field" ASC LIMIT '.$limit.' OFFSET '.$offset; // [LIMIT-OFFSET]
		//--

		//--
		if((string)trim((string)$queryval) === '') {
			self::error($y_connection, 'READ-DATA', 'Query string is Empty', $queryval, $params_or_title);
			return [];
		} //end if
		//--

		//--
		$time_start = 0;
		if(SmartEnvironment::ifDebug()) {
			$time_start = microtime(true);
		} //end if
		//--

		//--
		$use_param_query = false;
		if(is_array($params_or_title)) {
			if((int)Smart::array_size($params_or_title) > 0) {
				$use_param_query = true;
			} else {
				$params_or_title = '';
			} //end if else
		} //end if
		//--
		$result = null;
		if($use_param_query === true) {
			$the_query_title = '';
			if(array_key_exists('@title', $params_or_title) OR array_key_exists('@params', $params_or_title)) {
				$the_query_title = (string) $params_or_title['@title'];
				if(is_array($params_or_title['@params'])) {
					$params_or_title = (array) $params_or_title['@params'];
				} else {
					$params_or_title = [];
				} //end if else
			} //end if
			$params_or_title = (array) self::escape_arr_params((array)$params_or_title); // fix charset
			$result = @pg_query_params($y_connection, (string)$queryval, (array)$params_or_title);
		} else {
			$the_query_title = (string) $params_or_title;
			$result = @pg_query($y_connection, (string)$queryval);
		} //end if else
		//--

		//--
		$error = '';
		if(!$result) {
			$error = 'Query FAILED:'."\n".@pg_last_error($y_connection);
		} //end if else
		//--

		//--
		$time_end = 0;
		if(SmartEnvironment::ifDebug()) {
			$time_end = (float) (microtime(true) - (float)$time_start);
		} //end if
		//--

		//--
		$number_of_rows = 0;
		$number_of_fields = 0;
		if((string)$error === '') {
			if($result) {
				$number_of_rows = @pg_num_rows($result);
				$number_of_fields = @pg_num_fields($result);
			} //end if
		} //end if
		//--

		//--
		if(SmartEnvironment::ifDebug()) {
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|total-queries', 1, '+');
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|total-time', $time_end, '+');
			//--
			if(is_array($params_or_title)) {
				$dbg_query_params = (array) $params_or_title;
			} else {
				$dbg_query_params = '';
			} //end if else
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
				'type' => 'read',
				'data' => 'READ [NON-ASSOCIATIVE] :: '.$the_query_title,
				'query' => $queryval,
				'params' => $dbg_query_params,
				'rows' => $number_of_rows,
				'time' => Smart::format_number_dec($time_end, 9, '.', ''),
				'connection' => (string) self::connection_hash($y_connection)
			]);
			//--
		} //end if
		//--

		//-- init vars
		$pgsql_result_arr = array(); // store SELECT data
		//--
		if((string)$error !== '') {
			//--
			self::error($y_connection, 'READ-DATA', $error, $queryval, $params_or_title);
			return [];
			//--
		} else {
			//--
			for($i=0; $i<$number_of_rows; $i++) {
				//--
				$record = @pg_fetch_row($result);
				//--
				if(is_array($record)) {
					for($ii=0; $ii<$number_of_fields; $ii++) {
						if($record[$ii] === null) {
							$pgsql_result_arr[] = null; // preserve null
						} else {
							$pgsql_result_arr[] = (string) $record[$ii]; // force string
						} //end if else
					} // end for
				} //end if
				//--
			} //end for
			//--
		} //end else
		//--

		//--
		if(self::is_valid_result($result)) { // check in case of error
			@pg_free_result($result);
		} //end if
		//--

		//--
		return (array) $pgsql_result_arr;
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * PgSQL Query :: Read (Associative) one or multiple rows.
	 * This function is intended to be used for read type queries: SELECT.
	 *
	 * @param STRING $queryval						:: the query
	 * @param STRING $params_or_title 				:: *optional* array of parameters ($1, $2, ... $n) or query title for easy debugging
	 * @param RESOURCE $y_connection				:: the connection
	 * @return ARRAY (asociative) of results		:: array(0 => array('column1' => 'val1', 'column2' => null, ... 'column-n' => 't'), 1 => array('column1' => 'val2', 'column2' => 'val2', ... 'column-n' => 'f'), ..., m => array('column1' => 'valM', 'column2' => 'xyz', ... 'column-n' => 't'))
	 */
	public static function read_adata(?string $queryval, array|null|string $params_or_title='', $y_connection=self::CONNECTION_DEFAULT) : array {

		//==
		$y_connection = self::check_connection($y_connection, 'READ-aDATA');
		//==

		//-- samples
		// $queryval = 'SELECT * FROM "tablename" WHERE ("field" = \'x\') ORDER BY "field" ASC; // [LIMIT-OFFSET]
		//--

		//--
		if((string)trim((string)$queryval) === '') {
			self::error($y_connection, 'READ-aDATA', 'Query string is Empty', $queryval, $params_or_title);
			return [];
		} //end if
		//--

		//--
		$time_start = 0;
		if(SmartEnvironment::ifDebug()) {
			$time_start = microtime(true);
		} //end if
		//--

		//--
		$use_param_query = false;
		if(is_array($params_or_title)) {
			if((int)Smart::array_size($params_or_title) > 0) {
				$use_param_query = true;
			} else {
				$params_or_title = '';
			} //end if else
		} //end if
		//--
		$result = null;
		if($use_param_query === true) {
			$the_query_title = '';
			if(array_key_exists('@title', $params_or_title) OR array_key_exists('@params', $params_or_title)) {
				$the_query_title = (string) $params_or_title['@title'];
				if(is_array($params_or_title['@params'])) {
					$params_or_title = (array) $params_or_title['@params'];
				} else {
					$params_or_title = [];
				} //end if else
			} //end if
			$params_or_title = (array) self::escape_arr_params((array)$params_or_title); // fix charset
			$result = @pg_query_params($y_connection, (string)$queryval, (array)$params_or_title);
		} else {
			$the_query_title = (string) $params_or_title;
			$result = @pg_query($y_connection, (string)$queryval);
		} //end if else
		//--

		//--
		$error = '';
		if(!$result) {
			$error = 'Query FAILED:'."\n".@pg_last_error($y_connection);
		} //end if else
		//--

		//--
		$time_end = 0;
		if(SmartEnvironment::ifDebug()) {
			$time_end = (float) (microtime(true) - (float)$time_start);
		} //end if
		//--

		//--
		$number_of_rows = 0;
		$number_of_fields = 0;
		if((string)$error === '') {
			if($result) {
				$number_of_rows = @pg_num_rows($result);
				$number_of_fields = @pg_num_fields($result);
			} //end if
		} //end if
		//--

		//--
		if(SmartEnvironment::ifDebug()) {
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|total-queries', 1, '+');
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|total-time', $time_end, '+');
			//--
			if(is_array($params_or_title)) {
				$dbg_query_params = (array) $params_or_title;
			} else {
				$dbg_query_params = '';
			} //end if else
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
				'type' => 'read',
				'data' => 'aREAD [ASSOCIATIVE] :: '.$the_query_title,
				'query' => $queryval,
				'params' => $dbg_query_params,
				'rows' => $number_of_rows,
				'time' => Smart::format_number_dec($time_end, 9, '.', ''),
				'connection' => (string) self::connection_hash($y_connection)
			]);
			//--
		} //end if
		//--

		//-- init vars
		$pgsql_result_arr = array(); // store SELECT data
		//--
		if((string)$error !== '') {
			//--
			self::error($y_connection, 'READ-aDATA', $error, $queryval, $params_or_title);
			return [];
			//--
		} else {
			//--
			if($number_of_rows > 0) {
				//--
				for($i=0; $i<$number_of_rows; $i++) {
					//--
					$record = @pg_fetch_array($result, $i, PGSQL_ASSOC);
					//--
					if(is_array($record)) {
						//--
						$tmp_datarow = []; // init
						//--
						foreach($record as $key => $val) {
							if($val === null) {
								$tmp_datarow[(string)$key] = null; // preserve null
							} else {
								$tmp_datarow[(string)$key] = (string) $val; // force string
							} //end if else
						} //end foreach
						//--
						$pgsql_result_arr[] = (array) $tmp_datarow;
						//--
						$tmp_datarow = []; // free
						//--
					} //end if
					//--
				} //end for
				//--
			} //end if else
			//--
		} //end else
		//--

		//--
		if(self::is_valid_result($result)) { // check in case of error
			@pg_free_result($result);
		} //end if
		//--

		//--
		return (array) $pgsql_result_arr;
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * PgSQL Query :: Read (Associative) - Single Row (just for 1 row, to easy the use of data from queries).
	 * !!! This will raise an error if more than one row(s) are returned !!!
	 * This function does not support multiple rows because the associative data is structured without row iterator.
	 * For queries that return more than one row use: read_adata() or read_data().
	 * This function is intended to be used for read type queries: SELECT.
	 *
	 * @hints	ALWAYS use a LIMIT 1 OFFSET 0 with all queries using this function to avoid situations that will return more than 1 rows and will raise ERROR with this function.
	 *
	 * @param STRING $queryval						:: the query
	 * @param STRING $params_or_title 				:: *optional* array of parameters ($1, $2, ... $n) or query title for easy debugging
	 * @param RESOURCE $y_connection				:: the connection
	 * @return ARRAY (asociative) of results		:: Returns just a SINGLE ROW as: array('column1' => 'val1', 'column2' => null, ... 'column-n' => 't')
	 */
	public static function read_asdata(?string $queryval, array|null|string $params_or_title='', $y_connection=self::CONNECTION_DEFAULT) : array {

		//==
		$y_connection = self::check_connection($y_connection, 'READ-asDATA');
		//==

		//-- samples
		// $queryval = 'SELECT * FROM "tablename" WHERE ("field" = \'x\') ORDER BY "field" ASC LIMIT '.$limit.' OFFSET '.$offset; // [LIMIT-OFFSET]
		//--

		//--
		if((string)trim((string)$queryval) === '') {
			self::error($y_connection, 'READ-asDATA', 'Query string is Empty', $queryval, $params_or_title);
			return [];
		} //end if
		//--

		//--
		$time_start = 0;
		if(SmartEnvironment::ifDebug()) {
			$time_start = microtime(true);
		} //end if
		//--

		//--
		$use_param_query = false;
		if(is_array($params_or_title)) {
			if((int)Smart::array_size($params_or_title) > 0) {
				$use_param_query = true;
			} else {
				$params_or_title = '';
			} //end if else
		} //end if
		//--
		$result = null;
		if($use_param_query === true) {
			$the_query_title = '';
			if(array_key_exists('@title', $params_or_title) OR array_key_exists('@params', $params_or_title)) {
				$the_query_title = (string) $params_or_title['@title'];
				if(is_array($params_or_title['@params'])) {
					$params_or_title = (array) $params_or_title['@params'];
				} else {
					$params_or_title = [];
				} //end if else
			} //end if
			$params_or_title = (array) self::escape_arr_params((array)$params_or_title); // fix charset
			$result = @pg_query_params($y_connection, (string)$queryval, (array)$params_or_title);
		} else {
			$the_query_title = (string) $params_or_title;
			$result = @pg_query($y_connection, (string)$queryval);
		} //end if else
		//--

		//--
		$error = '';
		if(!$result) {
			$error = 'Query FAILED:'."\n".@pg_last_error($y_connection);
		} //end if else
		//--

		//--
		$time_end = 0;
		if(SmartEnvironment::ifDebug()) {
			$time_end = (float) (microtime(true) - (float)$time_start);
		} //end if
		//--

		//--
		$number_of_rows = 0;
		$number_of_fields = 0;
		if((string)$error === '') {
			if($result) {
				$number_of_rows = @pg_num_rows($result);
				$number_of_fields = @pg_num_fields($result);
			} //end if
		} //end if
		//--

		//--
		if(SmartEnvironment::ifDebug()) {
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|total-queries', 1, '+');
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|total-time', $time_end, '+');
			//--
			if(is_array($params_or_title)) {
				$dbg_query_params = (array) $params_or_title;
			} else {
				$dbg_query_params = '';
			} //end if else
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
				'type' => 'read',
				'data' => 'asREAD [SINGLE-ROW-ASSOCIATIVE] :: '.$the_query_title,
				'query' => $queryval,
				'params' => $dbg_query_params,
				'rows' => $number_of_rows,
				'time' => Smart::format_number_dec($time_end, 9, '.', ''),
				'connection' => (string) self::connection_hash($y_connection)
			]);
			//--
		} //end if
		//--

		//-- init vars
		$pgsql_result_arr = array(); // store SELECT data
		//--
		if((string)$error !== '') {
			//--
			self::error($y_connection, 'READ-asDATA', $error, $queryval, $params_or_title);
			return [];
			//--
		} else {
			//--
			if((int)$number_of_rows === 1) {
				//--
				$record = @pg_fetch_array($result, 0, PGSQL_ASSOC);
				//--
				if(is_array($record)) {
					foreach($record as $key => $val) {
						if($val === null) {
							$pgsql_result_arr[(string)$key] = null; // preserve null
						} else {
							$pgsql_result_arr[(string)$key] = (string) $val; // force string
						} //end if else
					} //end foreach
				} //end if
				//--
			} elseif((int)$number_of_rows > 1) {
				//--
				self::error($y_connection, 'READ-asDATA', 'The Result contains more than one row ...', $queryval, $params_or_title);
				return [];
				//--
			} //end if else
			//--
		} //end else
		//--

		//--
		if(self::is_valid_result($result)) { // check in case of error
			@pg_free_result($result);
		} //end if
		//--

		//--
		return (array) $pgsql_result_arr;
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * PgSQL Query :: Write.
	 * This function is intended to be used for write type queries: BEGIN (TRANSACTION) ; COMMIT ; ROLLBACK ; INSERT ; UPDATE ; CREATE SCHEMAS ; CALLING STORED PROCEDURES ...
	 *
	 * @param STRING $queryval						:: the query
	 * @param STRING $params_or_title 				:: *optional* array of parameters ($1, $2, ... $n) or query title for easy debugging
	 * @param RESOURCE $y_connection				:: the connection
	 * @return ARRAY 								:: [ 0 => 'control-message', 1 => #affected-rows, 2 => returning[0,..n]|bool|null ]
	 */
	public static function write_data(?string $queryval, array|null|string $params_or_title='', $y_connection=self::CONNECTION_DEFAULT) : array {

		//==
		$y_connection = self::check_connection($y_connection, 'WRITE-DATA');
		//==

		//-- samples
		// $queryval = 'BEGIN'; // start transaction
		// $queryval = 'UPDATE "tablename" SET "field" = \'value\' WHERE ("id_field" = \'val1\')';
		// $queryval = 'INSERT INTO "tablename" ("desiredfield1", "desiredfield2") VALUES (\'val1\', \'val2\')'; // RETURNING "id"
		// $queryval = 'DELETE FROM "tablename" WHERE ("id_field" = \'val1\')';
		// $queryval = 'COMMIT'; // commit transaction (on success)
		// $queryval = 'ROLLBACK'; // rollback transaction (on error)
		//--

		//--
		if((string)trim((string)$queryval) === '') {
			self::error($y_connection, 'WRITE-DATA', 'Query string is Empty', $queryval, $params_or_title);
			return [ 'erroremptyquerystring: '.'Query string is Empty', 0, null ];
		} //end if
		//--

		//--
		$time_start = 0;
		if(SmartEnvironment::ifDebug()) {
			$time_start = microtime(true);
		} //end if
		//--

		//--
		$use_param_query = false;
		if(is_array($params_or_title)) {
			if((int)Smart::array_size($params_or_title) > 0) {
				$use_param_query = true;
			} else {
				$params_or_title = '';
			} //end if else
		} //end if
		//--
		$result = null;
		if($use_param_query === true) {
			$the_query_title = '';
			if(array_key_exists('@title', $params_or_title) OR array_key_exists('@params', $params_or_title)) {
				$the_query_title = (string) $params_or_title['@title'];
				if(is_array($params_or_title['@params'])) {
					$params_or_title = (array) $params_or_title['@params'];
				} else {
					$params_or_title = [];
				} //end if else
			} //end if
			$params_or_title = (array) self::escape_arr_params((array)$params_or_title); // fix charset
			$result = @pg_query_params($y_connection, (string)$queryval, (array)$params_or_title); // NOTICE: parameters are only allowed in ONE command not combined statements
		} else {
			$the_query_title = (string) $params_or_title;
			$result = @pg_query($y_connection, (string)$queryval);
		} //end if else
		//--

		//--
		$error = '';
		$affected = 0;
		if(!$result) {
			$error = 'Query FAILED:'."\n".@pg_last_error($y_connection);
		} else {
			$affected = @pg_affected_rows($result);
		} //end if else
		//--

		//--
		$time_end = 0;
		if(SmartEnvironment::ifDebug()) {
			$time_end = (float) (microtime(true) - (float)$time_start);
		} //end if
		//--

		//--
		if(SmartEnvironment::ifDebug()) {
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|total-queries', 1, '+');
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|total-time', $time_end, '+');
			//--
			if(is_array($params_or_title)) {
				$dbg_query_params = (array) $params_or_title;
			} else {
				$dbg_query_params = '';
			} //end if else
			//--
			if( // {{{SYNC-PGSQL-STATEMENTS-TRANSACTION}}}
				(stripos((string)trim((string)$queryval), 'BEGIN') === 0) OR
				(stripos((string)trim((string)$queryval), 'START TRANSACTION') === 0) OR
				(stripos((string)trim((string)$queryval), 'COMMIT') === 0) OR
				(stripos((string)trim((string)$queryval), 'ROLLBACK') === 0) OR
				(stripos((string)trim((string)$queryval), 'ABORT') === 0)
			) {
				SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
					'type' => 'transaction',
					'data' => 'TRANSACTION :: '.$the_query_title,
					'query' => $queryval,
					'params' => '',
					'time' => Smart::format_number_dec($time_end, 9, '.', ''),
					'connection' => (string) self::connection_hash($y_connection)
				]);
			} elseif(stripos((string)trim((string)$queryval), 'SET ') === 0) {
				SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
					'type' => 'set',
					'data' => 'SET :: '.$the_query_title,
					'query' => $queryval,
					'params' => $dbg_query_params,
					'time' => Smart::format_number_dec($time_end, 9, '.', ''),
					'connection' => (string) self::connection_hash($y_connection)
				]);
			} elseif( // {{{SYNC-PGSQL-STATEMENTS-SPECIAL}}}
				(stripos((string)trim((string)$queryval), 'COPY ') === 0) OR
				(stripos((string)trim((string)$queryval), 'TRUNCATE ') === 0) OR
				(stripos((string)trim((string)$queryval), 'DROP ') === 0) OR
				(stripos((string)trim((string)$queryval), 'CREATE ') === 0) OR
				(stripos((string)trim((string)$queryval), 'ALTER ') === 0) OR
				(stripos((string)trim((string)$queryval), 'COMMENT ') === 0) OR
				(stripos((string)trim((string)$queryval), 'ANALYZE ') === 0) OR
				(stripos((string)trim((string)$queryval), 'VACUUM ') === 0) OR
				(stripos((string)trim((string)$queryval), 'EXPLAIN ') === 0)
			) {
				SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
					'type' => 'special',
					'data' => 'COMMAND :: '.$the_query_title,
					'query' => $queryval,
					'params' => $dbg_query_params,
					'rows' => $affected,
					'time' => Smart::format_number_dec($time_end, 9, '.', ''),
					'connection' => (string) self::connection_hash($y_connection)
				]);
			} else {
				SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
					'type' => 'write',
					'data' => 'WRITE :: '.$the_query_title,
					'query' => $queryval,
					'params' => $dbg_query_params,
					'rows' => $affected,
					'time' => Smart::format_number_dec($time_end, 9, '.', ''),
					'connection' => (string) self::connection_hash($y_connection)
				]);
			} //end if else
			//--
		} //end if
		//--

		//--
		$record = null;
		//--
		if((string)$error !== '') {
			//--
			$message = 'errorsqlwriteoperation: '.$error;
			//--
			self::error($y_connection, 'WRITE-DATA', $error, $queryval, $params_or_title);
			return [ (string)$message, 0, null ];
			//--
		} else {
			//--
			$record = @pg_fetch_row($result); // bool(false) OR array( 0 => id ) when using RETURNING "id"
			//--
			$message = 'oksqlwriteoperation'; // this can be extended to detect extra notices
			//--
		} //end else
		//--

		//--
		if(self::is_valid_result($result)) { // check in case of error
			@pg_free_result($result);
		} //end if
		//--

		//--
		return [ (string)$message, (int)Smart::format_number_int($affected, '+'), $record ];
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * PgSQL Query :: Write Ignore - Catch Duplicate Key Violation or Foreign Key Violation Errors (This is the equivalent of MySQL's INSERT IGNORE / UPDATE IGNORE / DELETE IGNORE, but it can catch UNIQUE violations on any of: INSERT / UPDATE / DELETE statements and also can catch FOREIGN KEY violations).
	 * This function is intended to be used only for write type queries like: INSERT / UPDATE / DELETE which can be ignored if unique violations or foreign key violations and will return the # of affected rows or zero if an exception raised.
	 * The catch of PostgreSQL exceptions is handled completely by this function so there is no need for a catch errors outside.
	 *
	 * IMPORTANT:
	 * This function needs the pgsql notice message tracking enabled in PHP (not ignored); This must be set in php.ini (pgsql.ignore_notice = 0).
	 * The internal mechanism of this function to catch UNIQUE or FOREIGN KEYS violations is that the EXCEPTIONS are catch at the PostgreSQL level in a DO block.
	 * This is the best approach to handle safe UPSERT or INSERT IGNORE / UPDATE IGNORE / DELETE IGNORE like queries in high load envionments or to avoid fatal errors when a INSERT / UPDATE / DELETE violates a unique key or a foreign key with PostgreSQL.
	 * This function can be used inside transactions blocks but never use this function to execute statements as: BEGIN, START TRANSACTION, COMMIT, ROLLBACK or SET statements, as the context is incompatible.
	 * HINTS:
	 * On PostgreSQL 9.5 and later there is an alternative (just on INSERT) which can be used directly with write_data() without the need of this function as the following statement: INSERT ... ON CONFLICT DO NOTHING/UPDATE ... (as the equivalent of INSERT IGNORE / UPSERT), but the following statements are still missing (not implemented): UPDATE ... ON CONFLICT DO NOTHING / DELETE ... ON CONFLICT DO NOTHING .
	 * This function will remain in the future to offer backward compatibility with PostgreSQL 8.4 ... 9.5 even if PostgreSQL at some moment will have ON CONFLICT DO implemented for all 3 INSERT / UPDATE / DELETE.
	 *
	 * @param STRING $queryval						:: the query
	 * @param STRING $params_or_title 				:: *optional* array of parameters ($1, $2, ... $n) or query title for easy debugging
	 * @param RESOURCE $y_connection				:: the connection
	 * @return ARRAY 								:: [ 0 => 'control-message', 1 => #affected-rows, 2 => returning[0,..n]|bool|null ] ; currently this method will ALWAYS have a NULL returning result due to PostgreSQL limitations ...
	 */
	public static function write_igdata(?string $queryval, array|null|string $params_or_title='', $y_connection=self::CONNECTION_DEFAULT) : array {

		//==
		$y_connection = self::check_connection($y_connection, 'WRITE-IG-DATA');
		//==

		//-- samples
		// $queryval = 'UPDATE "tablename" SET "field" = \'value\' WHERE ("id_field" = \'val1\')';
		// $queryval = 'INSERT INTO "tablename" ("desiredfield1", "desiredfield2") VALUES (\'val1\', \'val2\')';
		//--

		// ##### 'pgsql.ignore_notice' must be set to 0 in PHP.INI (checked via connect) #####

		//--
		/* PRE-CHECK (DO NOT ALLOW IN TRANSACTION BLOCKS) - No More Necessary !!, now can be safe used also in transactions as the exceptions are catch in the DO block
		$transact_status = @pg_transaction_status($y_connection);
		if(($transact_status === PGSQL_TRANSACTION_INTRANS) OR ($transact_status === PGSQL_TRANSACTION_INERROR)) {
			self::error($y_connection, 'WRITE-IG-DATA', 'ERROR: Write Ignore cannot be used inside Transaction Blocks ...', $queryval, '');
			return [ 'errortransact: '.'Write Ignore cannot be used inside Transaction Blocks', 0, null ];
		} //end if
		*/
		//--

		//--
		if((string)trim((string)$queryval) === '') {
			self::error($y_connection, 'WRITE-IG-DATA', 'Query string is Empty', $queryval, $params_or_title);
			return [ 'erroremptyquerystring: '.'Query string is Empty', 0, null ];
		} //end if
		//--

		//--
		$time_start = 0;
		if(SmartEnvironment::ifDebug()) {
			$time_start = microtime(true);
		} //end if
		//--

		//--
		$use_param_query = false;
		if((strpos((string)$queryval, '$') !== false) AND ((int)Smart::array_size($params_or_title) > 0)) {
			$use_param_query = true;
		} //end if
		//--
		$the_query_title = '';
		if($use_param_query === true) {
			if(array_key_exists('@title', $params_or_title) OR array_key_exists('@params', $params_or_title)) {
				$the_query_title = (string) $params_or_title['@title'];
				if(is_array($params_or_title['@params'])) {
					$params_or_title = (array) $params_or_title['@params'];
				} else {
					$params_or_title = [];
				} //end if else
			} //end if
			$params_or_title = (array) self::escape_arr_params((array)$params_or_title); // fix charset
		} else {
			if(!is_array($params_or_title)) {
				$the_query_title = (string) $params_or_title;
			} //end if
		} //end if else
		//--

		//--
		/* At the moment, in PgSQL 9.5 and later only works ON CONFLICT DO NOTHING for INSERT (for UPDATE statements fails ...)
		if(version_compare((string)self::check_server_version($y_connection), '9.6') >= 0) {
			//--
			$xmode = 'affected';
			$vmode = '[ON CONFLICT DO NOTHING]';
			//--
			$prep_query = (string) $queryval.' ON CONFLICT DO NOTHING'; // fix for PostgreSQL >= 9.5 :: RETURNING *
			//--
			if($use_param_query === true) {
				$result = @pg_query_params($y_connection, $prep_query, $params_or_title); // NOTICE: parameters are only allowed in ONE command not combined statements
			} else {
				$result = @pg_query($y_connection, $prep_query);
			} //end if else
			//--
		} else {
		*/
		//--
		if((string)ini_get('pgsql.ignore_notice') !== '0') { // {{{SYNC-PGSQL-NOTIF-CHECK}}}
			self::error($y_connection, 'WRITE-IG-DATA', 'Check PgSQL PHP.INI Settings', 'SETTINGS: PostgreSQL Notifications need to be ENABLED in PHP.INI !', 'SET in PHP.INI this: pgsql.ignore_notice = 0');
			return [ 'errorinits: PostgreSQL Notifications need to be ENABLED in PHP.INI', 0, null ];
		} //end if
		//--
		$xmode = 'notice';
		$vmode = '[Catch EXCEPTION on Violations for: Unique / Foreign Key]';
		//--
		if($use_param_query === true) {
			$queryval = (string) self::prepare_param_query((string)$queryval, (array)$params_or_title, $y_connection);
		} //end if
		//--
		$unique_id = 'WrIgData_PgSQL_'.Smart::uuid_12_seq().'_'.Smart::uuid_10_str().'_'.Smart::uuid_10_num().'_'.SmartHashCrypto::sha256((string)Smart::uuid_37().':'.Smart::uuid_36('pgsql-write-ig').':'.Smart::uuid_45('pgsql-write-ig')).'_Func'; // this must be a unique that cannot guess to avoid dollar escaping injections
		//--
		$prep_query = (string) '
		DO LANGUAGE plpgsql
		$'.$unique_id.'$
		DECLARE affected_rows BIGINT;
		BEGIN
			-- execute the query with a safe catch exceptions (unique key, foreign key), v.20200505
				affected_rows := 0;
		'."\t\t".trim((string)rtrim((string)trim((string)$queryval), ';')).';'.'
				GET DIAGNOSTICS affected_rows = ROW_COUNT;
				RAISE NOTICE \'SMART-FRAMEWORK-PGSQL-NOTICE: AFFECTED ROWS #%\', affected_rows;
				RETURN;
			EXCEPTION
				WHEN unique_violation THEN RAISE NOTICE \'SMART-FRAMEWORK-PGSQL-NOTICE: AFFECTED ROWS #0\';
				WHEN foreign_key_violation THEN RAISE NOTICE \'SMART-FRAMEWORK-PGSQL-NOTICE: AFFECTED ROWS #0\'; -- this is a different behaviour than ON CONFLICT DO NOTHING in PgSQL 9.5 or later versions ...
		END
		$'.$unique_id.'$;
		';
		//--
		$result = @pg_query($y_connection, (string)$prep_query);
		//--
		//} //end if else
		//--

		//--
		$error = '';
		$affected = 0;
		if(!$result) {
			$error = 'Query FAILED:'."\n".@pg_last_error($y_connection);
		} else {
			//if((string)$xmode === 'notice') {
			$affected = (int) self::extract_affected_rows_from_notice((string)@pg_last_notice($y_connection, PGSQL_NOTICE_LAST)); // in this case we can only monitor affected rows via a custom notice (the only possible way to return something from anonymous pgsql functions ...)
			//} else { // affected
			//	$affected = @pg_affected_rows($result); // for PostgreSQL >= 9.5
			//} //end if else
		} //end if else
		//--

		//--
		$time_end = 0;
		if(SmartEnvironment::ifDebug()) {
			$time_end = (float) (microtime(true) - (float)$time_start);
		} //end if
		//--

		//--
		if( // {{{SYNC-PGSQL-STATEMENTS-TRANSACTION}}}
			(stripos((string)trim((string)$queryval), 'BEGIN') === 0) OR
			(stripos((string)trim((string)$queryval), 'START TRANSACTION') === 0) OR
			(stripos((string)trim((string)$queryval), 'COMMIT') === 0) OR
			(stripos((string)trim((string)$queryval), 'ROLLBACK') === 0) OR
			(stripos((string)trim((string)$queryval), 'ABORT') === 0)
		) {
			// ERROR
			self::error($y_connection, 'WRITE-IG-DATA '.$vmode, 'ERROR: This function cannot handle TRANSACTION Specific Statements ...', $queryval, $the_query_title);
			return [ 'errorsqlstatement: '.'This function cannot handle TRANSACTION Specific Statements', 0, null ];
		} elseif(stripos((string)trim((string)$queryval), 'SET ') === 0) {
			// ERROR
			self::error($y_connection, 'WRITE-IG-DATA '.$vmode, 'ERROR: This function cannot handle SET Statements ...', $queryval, $the_query_title);
			return [ 'errorsqlstatement: '.'This function cannot handle SET Statements', 0, null ];
		} elseif( // {{{SYNC-PGSQL-STATEMENTS-SPECIAL}}}
			(stripos((string)trim((string)$queryval), 'COPY ') === 0) OR
			(stripos((string)trim((string)$queryval), 'TRUNCATE ') === 0) OR
			(stripos((string)trim((string)$queryval), 'DROP ') === 0) OR
			(stripos((string)trim((string)$queryval), 'CREATE ') === 0) OR
			(stripos((string)trim((string)$queryval), 'ALTER ') === 0) OR
			(stripos((string)trim((string)$queryval), 'COMMENT ') === 0) OR
			(stripos((string)trim((string)$queryval), 'ANALYZE ') === 0) OR
			(stripos((string)trim((string)$queryval), 'VACUUM ') === 0) OR
			(stripos((string)trim((string)$queryval), 'EXPLAIN ') === 0)
		) {
			// ERROR
			self::error($y_connection, 'WRITE-IG-DATA '.$vmode, 'ERROR: This function cannot handle SPECIAL Statements ...', $queryval, $the_query_title);
			return [ 'errorsqlstatement: '.'This function cannot handle SPECIAL Statements', 0, null ];
		} //end if else
		//--
		if(SmartEnvironment::ifDebug()) {
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|total-queries', 1, '+');
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|total-time', $time_end, '+');
			//--
			$dbg_query_params = '';
			//--
			SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
				'type' => 'write',
				'data' => 'WRITE / IGNORE '.$vmode.' :: '.$the_query_title,
				'query' => $queryval,
				'params' => $dbg_query_params,
				'rows' => $affected,
				'time' => Smart::format_number_dec($time_end, 9, '.', ''),
				'connection' => (string) self::connection_hash($y_connection)
			]);
			//--
		} //end if
		//--

		//--
		$record = null;
		//--
		if((string)$error !== '') {
			//--
			$message = 'errorsqlwriteoperation: '.$error;
			//--
			self::error($y_connection, 'WRITE-IG-DATA '.$vmode, $error, $queryval, $the_query_title);
			return [ (string)$message, 0, null ];
			//--
		} else {
			//--
		//	if($result) {
		//		$record = @pg_fetch_row($result); // bool(false) OR array( 0 => id ) when using RETURNING "id" (for PostgreSQL >= 9.5) ; for the complex plpgsql procedure there is not possible to return anything !!
		//	} //end if
			//--
			$message = 'oksqlwriteoperation'; // this can be extended to detect extra notices
			//--
		} //end else
		//--

		//--
		if(self::is_valid_result($result)) { // check in case of error
			@pg_free_result($result);
		} //end if
		//--

		//--
		return [ (string)$message, (int)Smart::format_number_int($affected, '+'), $record ];
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Create Escaped Write SQL Statements from Data - to be used with PgSQL for: INSERT ; INSERT-SUBSELECT ; UPDATE ; IN-SELECT ; DATA-ARRAY
	 * Can be used with: write_data() or write_igdata() to build INSERT / INSERT (SELECT) / UPDATE queries from an associative array
	 * or can be used with read_data(), read_adata(), read_asdata(), count_data() to build IN-SELECT / DATA-ARRAY queries from a non-associative array
	 *
	 * @param ARRAY-associative $arrdata			:: associative array: array of form data as $arr=array(); $arr['field1'] = 'a string'; $arr['field2'] = 100; | non-associative array $arr[] = 'some value'; $arr[] = 'other-value', ...
	 * @param ENUM $mode							:: mode: 'insert' | 'insert-subselect' | 'update' | 'in-select', 'data-array'
	 * @param RESOURCE $y_connection 				:: the connection to pgsql server
	 * @return STRING								:: The SQL partial Statement
	 *
	 */
	public static function prepare_statement(?array $arrdata, ?string $mode, $y_connection=self::CONNECTION_DEFAULT) : string {

		// version: 20260120

		//==
		$y_connection = self::check_connection($y_connection, 'PREPARE-STATEMENT');
		//==

		//--
		$mode = (string) strtolower((string)trim((string)$mode));
		//--
		switch((string)$mode) {
			//-- associative array
			case 'insert':
				$mode = 'insert';
				break;
			case 'insert-subselect':
				$mode = 'insert-subselect';
				break;
			case 'update':
				$mode = 'update';
				break;
			//-- non-associative array
			case 'in-select':
				$mode = 'in-select';
				break;
			case 'data-array':
				$mode = 'data-array';
				break;
			//-- invalid
			default:
				self::error($y_connection, 'PREPARE-STATEMENT', 'Invalid Mode', '', (string)$mode);
				return '';
		} //end switch
		//--

		//--
		$tmp_query = '';
		//--
		$tmp_query_x = '';
		$tmp_query_y = '';
		$tmp_query_z = '';
		$tmp_query_w = '';
		//--

		//--
		if((int)Smart::array_size((array)$arrdata) <= 0) {
			self::error($y_connection, 'PREPARE-STATEMENT', 'The data to prepare array is Empty !', '', '');
			return '';
		} //end if
		//--
		foreach($arrdata as $key => $val) {
			//-- check for SQL INJECTION
			$key = (string) trim((string)str_replace(array('`', "'", '"'), array('', '', ''), (string)$key));
			//-- except [ in-select | 'data-array' ], do not allow invalid keys as they represent the field names ; valid fields must contain only the following chars [A..Z][a..z][0..9][_]
			if(((string)$mode === 'in-select') OR ((string)$mode === 'data-array')) { // in-select, data-array
				$key = (int) $key; // force int keys
			} elseif(!self::validate_table_and_fields_names((string)$key)) { // no unicode modifier
				self::error($y_connection, 'PREPARE-STATEMENT', 'Invalid KEY', '', (string)$key);
				return '';
			} //end if
			//--
			$val_x = ''; // reset
			//--
			if(is_array($val)) { // array (this is a special case, and always escape data)
				//--
				$val_x = (string) self::escape_literal((string)Smart::array_to_list((array)$val), '', $y_connection); // array values will be always escaped and converted to: <val1>, <val2>, ...
				//--
			} elseif($val === null) { // emulate the SQL: NULL
				//--
				$val_x = 'NULL';
				//--
			} elseif($val === false) { // emulate the SQL: FALSE
				//--
				$val_x = 'FALSE';
				//--
			} elseif($val === true) { // emulate the SQL: TRUE
				//--
				$val_x = 'TRUE';
				//--
			} else { // string, number or other cases
				//--
				$val_x = (string) self::escape_literal((string)$val, '', $y_connection);
				//--
			} //end if else
			//--
			if(((string)$mode === 'in-select') OR ((string)$mode === 'data-array')) { // in-select, data-array
				$tmp_query_w .= $val_x.',';
			} elseif((string)$mode === 'update') { // update
				$tmp_query_x .= self::escape_identifier((string)$key, $y_connection).'='.$val_x.',';
			} else { // insert, insert-subselect
				$tmp_query_y .= self::escape_identifier((string)$key, $y_connection).',';
				$tmp_query_z .= $val_x.',';
			} //end if else
			//--
		} //end foreach
		//--

		//-- eliminate last comma
		if(((string)$mode === 'in-select') OR ((string)$mode === 'data-array')) { // in-select, data-array
			$tmp_query_w = rtrim($tmp_query_w, ' ,');
		} elseif((string)$mode === 'update') { // update
			$tmp_query_x = rtrim($tmp_query_x, ' ,');
		} else { // insert, insert-subselect
			$tmp_query_y = rtrim($tmp_query_y, ' ,');
			$tmp_query_z = rtrim($tmp_query_z, ' ,');
		} //end if else
		//--

		//--
		if((string)$mode === 'in-select') { // in-select
			$tmp_query = ' IN ('.$tmp_query_w.') ';
		} elseif((string)$mode === 'data-array') { // data-array
			$tmp_query = ' ARRAY ['.$tmp_query_w.'] ';
		} elseif((string)$mode === 'update') { // update
			$tmp_query = ' SET '.$tmp_query_x.' ';
		} elseif((string)$mode === 'insert-subselect') { // (upsert) insert-subselect
			$tmp_query = ' ('.$tmp_query_y.') SELECT '.$tmp_query_z.' ';
		} else { // (new) insert
			$tmp_query = ' ('.$tmp_query_y.') VALUES ('.$tmp_query_z.') ';
		} //end if else
		//--

		//--
		return (string) $tmp_query;
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Create Escaped SQL Statements from Parameters and Array of Data by replacing $# params
	 * This can be used for a full SQL statement or just for a part.
	 * The statement must not contain any Single Quotes to prevent SQL injections which are unpredictable if mixing several statements at once !
	 *
	 * @param STRING $query							:: SQL Statement to process like '   WHERE ("id" = $1)'
	 * @param ARRAY $arrdata 						:: The non-associative array as of: $arr=array('a');
	 * @param RESOURCE $y_connection 				:: the connection to pgsql server
	 * @return STRING								:: The SQL processed (partial/full) Statement
	 */
	public static function prepare_param_query(?string $query, ?array $replacements_arr, $y_connection=self::CONNECTION_DEFAULT) : string { // {{{SYNC-SQL-PARAM-QUERY}}}

		// version: 20260120

		//==
		$y_connection = self::check_connection($y_connection, 'PREPARE-PARAM-QUERY');
		//==

		//--
		if((string)trim((string)$query) === '') {
			self::error($y_connection, 'PREPARE-PARAM-QUERY', 'Query string is empty !', (string)$query, $replacements_arr);
			return ''; // empty query not allowed
		} //end if
		//--

		//--
		if((int)Smart::array_size($replacements_arr) <= 0) { // this must be a separate check than if is array ; if there are no replacements return the plain / unchanged query (as below) like it would not contain $# or ?
			// NO ERROR: do not check if array or array size is > 0 ; can be used for debugging
			return (string) $query; // this situation is important for a query like: SELECT * FROM table WHERE (json_field::jsonb ? 1) and if it would have no
		} //end if
		//--

		//--
		$out_query = '';
		//--
		$regex_have_dollar_params = '{'.'([^\$]*)?(\$[0-9]+)?'.'}s';
		//--
		if((strpos((string)$query, '$') !== false) AND (preg_match((string)$regex_have_dollar_params, (string)$query))) { // 1st check for $# instead of ? because the query can contains $# but also ? as part of newer json syntax like: SELECT * FROM table WHERE (json_field::jsonb ? $1)
			//--
			if(strpos($query, "'") !== false) { // do this check only if contains $# ... this must be avoided as below will be exploded by $# thus if a $# is inside '' this is a problem ...
				self::error($y_connection, 'PREPARE-PARAM-QUERY', 'Query used for prepare with $# params in '.__FUNCTION__.'() cannot contain single quotes to prevent possible SQL injections which can produce unpredictable results !', (string)$query, $replacements_arr);
				return ''; // single quote is not allowed
			} //end if
			//--
			$expr_arr = array();
			$pcre = preg_match_all((string)$regex_have_dollar_params, (string)$query, $expr_arr, PREG_SET_ORDER, 0);
			if($pcre === false) {
				self::error($y_connection, 'PREPARE-PARAM-QUERY', 'ERROR: '.SMART_FRAMEWORK_ERR_PCRE_SETTINGS, (string)$query, $replacements_arr);
				return ''; // regex failed
			} //end if
			//print_r($expr_arr); die();
			$expr_count = (int) Smart::array_size($expr_arr);
			//--
			for($i=0; $i<$expr_count; $i++) {
				//--
				$out_query .= (string) $expr_arr[$i][1];
				//--
				$crr_key = 0;
				if(array_key_exists(2, $expr_arr[$i])) {
					$crr_key = (int) substr((string)trim((string)$expr_arr[$i][2]), 1);
				} //end if
				$crr_key -= 1; // fix: $1 is for $arr[0]
				//--
				if((int)$crr_key >= 0) {
					//--
					if(!array_key_exists((string)$crr_key, $replacements_arr)) {
						self::error($y_connection, 'PREPARE-PARAM-QUERY', 'Invalid Replacements Array.Size ; Key: #'.$i.' / $'.($crr_key+1), (string)$query, $replacements_arr);
						return ''; // array key does not exists in replacements
						break;
					} //end if
					//-- {{{SYNC-DETECT-PURE-NUMERIC-INT-OR-DECIMAL-VALUES}}} :: for PostgreSQL IS IMPOSSIBLE TO KNOW OUT OF CONTEXT TO PASS A PURE NUMERIC OR A STRING VALUE BECAUSE OF ERRORS ; THUS IS SAFE TO USE ESCAPE LITERAL WHICH ALWAYS ADDS QUOTES ARROUND VALUES (INCL. NUMERIC) ; ERROR EXAMPLE: DO A QUERY WHERE A VALUE = NUMERIC WHERE COLUMN IS TEXT
					$out_query .= (string) self::escape_literal((string)$replacements_arr[$crr_key], '', $y_connection);
					//--
				} //end if
				//--
			} //end for
			//--
		} elseif(strpos((string)$query, '?') !== false) {
			//--
			if(strpos($query, "'") !== false) { // do this check only if contains ? ... this must be avoided as below will be exploded by ? thus if a ? is inside '' this is a problem ...
				self::error($y_connection, 'PREPARE-PARAM-QUERY', 'Query used for prepare with ? params in '.__FUNCTION__.'() cannot contain single quotes to prevent possible SQL injections which can produce unpredictable results !', (string)$query, $replacements_arr);
				return ''; // single quote is not allowed
			} //end if
			//--
			$expr_arr = (array) explode('?', (string)$query);
			$expr_count = (int) count((array)$expr_arr);
			//--
			for($i=0; $i<$expr_count; $i++) {
				//--
				$out_query .= (string) $expr_arr[$i];
				//--
				if($i < ($expr_count - 1)) { // this is req. as it comes from explode
					//--
					if(!array_key_exists((string)$i, $replacements_arr)) {
						self::error($y_connection, 'PREPARE-PARAM-QUERY', 'Invalid Replacements Array.Size ; Key: #'.$i, (string)$query, $replacements_arr);
						return ''; // array key does not exists in replacements
						break;
					} //end if
					//-- {{{SYNC-DETECT-PURE-NUMERIC-INT-OR-DECIMAL-VALUES}}} :: for PostgreSQL IS IMPOSSIBLE TO KNOW OUT OF CONTEXT TO PASS A PURE NUMERIC OR A STRING VALUE BECAUSE OF ERRORS ; THUS IS SAFE TO USE ESCAPE LITERAL WHICH ALWAYS ADDS QUOTES ARROUND VALUES (INCL. NUMERIC) ; ERROR EXAMPLE: DO A QUERY WHERE A VALUE = NUMERIC WHERE COLUMN IS TEXT
					$out_query .= (string) self::escape_literal((string)$replacements_arr[$i], '', $y_connection);
					//--
				} //end if
				//--
			} //end for
			//--
		} else {
			//--
			$out_query = (string) $query; // query contains no $# or ? ... return it unchanged
			//--
		} //end if else
		//--
		//echo $out_query; die();
		//--

		//--
		return (string) $out_query;
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Get A UNIQUE (SAFE) ID for DB Tables / Schema
	 *
	 * @param ENUM 		$y_mode 					:: mode: uid10str | uid10num | uid10seq | uid12seq | uid13seq | uid15seq | uid32 | uid34 | uid35 | uid37 | uid36 | uid45
	 * @param STRING 	$y_field_name 				:: the field name
	 * @param STRING 	$y_table_name 				:: the table name
	 * @param STRING 	$y_schema 					:: the schema
	 * @param BOOL 		$y_raise_err 				:: OPTIONAL, default is TRUE ; if set to TRUE will raise error if fails to return a valid ID, otherwise if set to FALSE will just return an empty ID
	 * @param RESOURCE 	$y_connection 				:: pgsql connection
	 * @return STRING 								:: the generated Unique ID
	 *
	 */
	public static function new_safe_id(?string $y_mode, ?string $y_id_field, ?string $y_table_name, ?string $y_schema='public', bool $y_raise_err=true, $y_connection=self::CONNECTION_DEFAULT) : string {

		//==
		$y_connection = self::check_connection($y_connection, 'NEW-SAFE-ID');
		//==

		//--
		if(!self::validate_table_and_fields_names((string)$y_id_field)) {
			self::error($y_connection, 'NEW-SAFE-ID', 'Get New Safe ID', 'Invalid Field Name', $y_id_field.' / [Schema='.$y_schema.';Table='.$y_table_name.']');
			return '';
		} //end if
		if(!self::validate_table_and_fields_names((string)$y_table_name)) {
			self::error($y_connection, 'NEW-SAFE-ID', 'Get New Safe ID', 'Invalid Table Name', $y_table_name);
			return '';
		} //end if
		if(!self::validate_table_and_fields_names((string)$y_schema)) {
			self::error($y_connection, 'NEW-SAFE-ID', 'Get New Safe ID', 'Invalid Schema Name', $y_schema);
			return '';
		} //end if
		//--

		//--
		$use_safe_id_record = true;
		if(defined('SMART_SOFTWARE_DB_DISABLE_SAFE_IDS')) {
			if(SMART_SOFTWARE_DB_DISABLE_SAFE_IDS === true) {
				$use_safe_id_record = false;
			} //end if
		} //end if
		//--
		if($use_safe_id_record === true) {
			//--
			if(self::check_if_table_exists('_safe_id_records', 'smart_runtime', $y_connection) !== 1) {
				if(self::check_if_schema_exists('smart_runtime', $y_connection) !== 1) {
					self::write_data('CREATE SCHEMA "smart_runtime"', 'Initialize SafeID Schema', $y_connection);
				} //end if
				self::write_data((string)self::schema_safe_id_records_table(), 'Initialize SafeID Table', $y_connection);
			} //end if
			//--
			if((int)Smart::random_number(0,99) === 1) { // 1% chance to run it for cleanup records older than 24 hours
				self::write_data('DELETE FROM "smart_runtime"."_safe_id_records" WHERE ("date_time" < \''.self::escape_str((string)date('Y-m-d H:i:s', @strtotime('-1 day')), '', $y_connection).'\')', 'Safe ID Records Cleanup (OLDs)', $y_connection); // cleanup olds
			} //end if
			//--
		} //end if
		//--
		$tmp_result = 'NO-ID-INIT'; // init (must be not empty)
		$counter = 0;
		$id_is_ok = false;
		//--
		while($id_is_ok !== true) { // while we cannot find an unused ID
			//--
			$counter += 1;
			//--
			if((int)$counter > 10000) { // loop to max 10000
				if($y_raise_err !== false) {
					self::error($y_connection, 'NEW-SAFE-ID', 'Get New Safe ID', 'Could Not Assign a Unique ID', '(timeout / 10000 cycles) ... try again !');
				} //end if
				return '';
			} //end if
			//--
			if((int)((int)$counter % 500) === 0) {
				sleep(1); // sleep 1 second for each 500 cycles
			} //end if
			//--
			$new_id = 'NO-ID-ALGO';
			switch((string)$y_mode) {
				case 'uid45': // standard
					$new_id = (string) Smart::uuid_45((string)Smart::net_server_id()); // will use the server ID.Host as Prefix to ensure it is true unique in a cluster
					break;
				case 'uid36': // standard
					$new_id = (string) Smart::uuid_36((string)Smart::net_server_id()); // will use the server ID.Host as Prefix to ensure it is true unique in a cluster
					break;
				case 'uid37': // for cluster, case sensitive
					$new_id = (string) Smart::uuid_37();
					break;
				case 'uid35': // case sensitive
					$new_id = (string) Smart::uuid_35();
					break;
				case 'uid34': // for cluster
					$new_id = (string) Smart::uuid_34();
					break;
				case 'uid32':
					$new_id = (string) Smart::uuid_32();
					break;
				case 'uid15seq': // for cluster, case sensitive ; if SMART_SOFTWARE_DB_DISABLE_SAFE_IDS is defined (that means the Use Safe ID Record is disabled) sequences are not safe without a second registry allocation table as the chance to generate the same ID in the same time moment is just 1 in 999
					$new_id = (string) Smart::uuid_15_seq();
					break;
				case 'uid13seq': // case sensitive ; if SMART_SOFTWARE_DB_DISABLE_SAFE_IDS is defined (that means the Use Safe ID Record is disabled) sequences are not safe without a second registry allocation table as the chance to generate the same ID in the same time moment is just 1 in 999
					$new_id = (string) Smart::uuid_13_seq();
					break;
				case 'uid12seq': // for cluster ; if SMART_SOFTWARE_DB_DISABLE_SAFE_IDS is defined (that means the Use Safe ID Record is disabled) sequences are not safe without a second registry allocation table as the chance to generate the same ID in the same time moment is just 1 in 999
					$new_id = (string) Smart::uuid_12_seq();
					break;
				case 'uid10seq': // if SMART_SOFTWARE_DB_DISABLE_SAFE_IDS is defined (that means the Use Safe ID Record is disabled) sequences are not safe without a second registry allocation table as the chance to generate the same ID in the same time moment is just 1 in 999
					$new_id = (string) Smart::uuid_10_seq();
					break;
				case 'uid10num': // numeric, small scale
					$new_id = (string) Smart::uuid_10_num();
					break;
				case 'uid10str': // medium scale, string
				default:
					$new_id = (string) Smart::uuid_10_str();
			} //end switch
			//--
			$result_arr = array();
			$chk_uniqueness = 'SELECT '.self::escape_identifier((string)$y_id_field, $y_connection).' FROM '.self::escape_identifier((string)$y_schema, $y_connection).'.'.self::escape_identifier((string)$y_table_name, $y_connection).' WHERE ('.self::escape_identifier((string)$y_id_field, $y_connection).' = '.self::escape_literal((string)$new_id, '', $y_connection).') LIMIT 1 OFFSET 0';
			$result_arr = self::read_data($chk_uniqueness, 'Safe Check if NEW ID Exists into Table', $y_connection);
			$tmp_result = '';
			if(array_key_exists(0, $result_arr)) {
				$tmp_result = (string) trim((string)$result_arr[0]);
			} //end if
			$result_arr = array();
			//--
			if((string)$tmp_result === '') {
				//--
				if($use_safe_id_record === true) { // with safety check against safe ID records table
					//-- reserve this ID to bse sure will not be assigned to another instance
					$uniqueness_mark = (string) $y_schema.'.'.$y_table_name.':'.$y_id_field;
					$write_res = self::write_igdata(
						'INSERT INTO "smart_runtime"."_safe_id_records" ("id", "table_space", "date_time") ( SELECT \''.self::escape_str((string)$new_id, '', $y_connection).'\', \''.self::escape_str((string)$uniqueness_mark, '', $y_connection).'\', \''.self::escape_str((string)date('Y-m-d H:i:s'), '', $y_connection).'\' WHERE (NOT EXISTS ( SELECT 1 FROM "smart_runtime"."_safe_id_records" WHERE (("id" = \''.self::escape_str((string)$new_id, '', $y_connection).'\') AND ("table_space" = \''.self::escape_str((string)$uniqueness_mark, '', $y_connection).'\')) LIMIT 1 OFFSET 0 ) AND NOT EXISTS ('.$chk_uniqueness.') ) )',
						'Safe Record for NEW ID of Table into Zone Control',
						$y_connection
					);
					//--
					if($write_res[1] === 1) {
						$id_is_ok = true;
					} //end if
					//--
				} else { // default (not safe in very high load environments ...
					//--
					$id_is_ok = true;
					//--
				} //end if else
				//--
			} //end if
			//--
		} //end while
		//--

		//--
		return (string) $new_id;
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * List All Tables in the current Database.
	 *
	 * @param STRING $y_schema 						:: PgSQL Schema Name (public | *other)
	 * @param RESOURCE $y_connection				:: The connection to PgSQL server
	 * @return ARRAY
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public static function list_db_tables(?string $y_schema, $y_connection=self::CONNECTION_DEFAULT) : array {

		//==
		$y_connection = self::check_connection($y_connection, 'LIST-DB-TABLES');
		//==

		//--
		return (array) self::read_data('SELECT "schemaname", "tablename" FROM "pg_tables" WHERE ("schemaname" = \''.self::escape_str((string)$y_schema, '', $y_connection).'\') ORDER BY "tablename" ASC', 'List DB Tables', $y_connection);
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Check and Return the PostgreSQL Server Version
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public static function check_server_version($y_connection=self::CONNECTION_DEFAULT, bool $y_revalidate=false) : string {

		//==
		$y_connection = self::check_connection($y_connection, 'CHECK-SERVER-VERSION');
		//==

		//--
		$conn_hash = (string) self::connection_hash($y_connection);
		//--

		//--
		if($y_revalidate !== true) {
			if((string)self::$server_version[(string)$conn_hash] !== '') {
				return (string) self::$server_version[(string)$conn_hash];
			} //end if
		} //end if
		//--

		//--
		$queryval = 'SHOW SERVER_VERSION';
		$result = @pg_query($y_connection, $queryval);
		//--
		$error = '';
		if(!$result) {
			$error = 'CHECK PgSQL Version FAILED:'."\n".@pg_last_error($y_connection);
		} //end if else
		//--
		if((string)$error !== '') {
			//--
			self::error($y_connection, 'CHECK-SERVER-VERSION', $error, $queryval, '');
			return '';
			//--
		} else {
			//--
			$record = @pg_fetch_row($result);
			//--
		} //end if else
		//--
		if(self::is_valid_result($result)) { // check in case of error
			@pg_free_result($result);
		} //end if
		//--

		//--
		$pgsql_version = '0.0';
		if(is_array($record)) {
			$pgsql_version = (string) trim((string)($record[0] ?? null));
		} //end if
		$pgsql_txt_version = (string) strtoupper('PostgreSQL');
		$pgsql_num_version = (string) strtolower((string)$pgsql_version);
		//--

		//--
		if(SmartEnvironment::ifDebug()) {
			SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
				'type' => 'metainfo',
				'data' => 'PostgreSQL Server Version: '.$pgsql_version,
				'connection' => (string) self::connection_hash($y_connection),
				'skip-count' => 'yes'
			]);
		} //end if
		//--

		//--
		if(((string)$pgsql_txt_version !== 'POSTGRESQL') OR (version_compare((string)self::major_version(self::minVersionServer), (string)self::major_version($pgsql_num_version)) > 0)) {
			self::error($y_connection, 'Server-Version', 'PgSQL Server Version not supported', $pgsql_txt_version.' '.$pgsql_num_version, 'PgSQL.version='.self::major_version(self::minVersionServer).' or later is required to run this software !');
			return '';
		} //end if
		//--

		//--
		self::$server_version[(string)$conn_hash] = (string) $pgsql_num_version;
		//--

		//--
		return (string) $pgsql_num_version;
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * List All Runtime Info from the current PostgreSQL server.
	 *
	 * @param RESOURCE $y_connection				:: The connection to PgSQL server
	 * @return ARRAY
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public static function runtime_info($y_connection=self::CONNECTION_DEFAULT) : array {

		//==
		$y_connection = self::check_connection($y_connection, 'RUNTIME-INFO');
		//==

		//--
		return (array) self::read_data('SHOW ALL', 'Show Runtime Info', $y_connection);
		//--

	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Conform the PostgreSQL Connection Array (fix for PHP8)
	 *
	 * @param ARRAY 	$cfg			:: The configuration array or an empty array
	 * @return ARRAY
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public static function conform_config_array(?array $cfg) : array {
		//--
		return (array) Smart::array_init_keys(
			(array) $cfg,
			[
				'type',
				'server-host',
				'server-port',
				'dbname',
				'username',
				'password',
				'timeout',
				'slowtime',
				'transact'
			]
		);
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Check if a connection is a valid PostgreSQL Connection
	 *
	 * @return 										:: STRING
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public static function connection_hash($y_connection) : string {
		//--
		if(is_object($y_connection)) { // object
			$y_connection = (string) Smart::base_from_hex_convert((string)spl_object_hash($y_connection), 36).'#'.pg_host($y_connection).':'.pg_port($y_connection).'/'.pg_dbname($y_connection);
		} elseif(Smart::is_nscalar($y_connection)) { // scalar or null
			$y_connection = (string) $y_connection;
		} else {
			$y_connection = '?connection?'; // invalid, cannot be array
		} //end if
		//--
		return (string) $y_connection;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================================
	// # PRIVATES
	//======================================================================


	//======================================================
	private static function extract_affected_rows_from_notice(?string $y_pgsql_notice) : int {
		//--
		$y_pgsql_notice = (string) trim((string)$y_pgsql_notice);
		if((string)$y_pgsql_notice === '') {
			return 0;
		} //end if
		//--
		if(strpos((string)$y_pgsql_notice, 'SMART-FRAMEWORK-PGSQL-NOTICE: AFFECTED ROWS #') === false) {
			return 0;
		} //end if
		//--
		$arr = (array) explode('SMART-FRAMEWORK-PGSQL-NOTICE: AFFECTED ROWS #', (string)$y_pgsql_notice);
		if(array_key_exists(1, (array)$arr)) {
			return (int) intval((string)trim((string)$arr[1]));
		} //end if
		//--
		return 0;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Check the connection to PgSQL if Active and Not Busy
	 * If not connected will connect
	 * PRIVATE
	 *
	 * @param RESOURCE 	$y_connection 				:: The Connection to PgSQL Server
	 * @param STRING 	$y_description				:: The Description of Where it is Checked (for having a clue where it fails)
	 * @return Connection Resource
	 *
	 */
	private static function check_connection($y_connection, ?string $y_description) { // mixed
		//--
		$cfg = (array) Smart::get_from_config('pgsql', 'array');
		//--
		if($y_connection === self::CONNECTION_DEFAULT) { // just for the default connection !!!
			//--
			if(!self::$default_connection) { // PostgreSQL default connection check to avoid re-connection which can break transactions
				//--
				if((int)Smart::array_size($cfg) <= 0) {
					self::error('', 'CHECK-DEFAULT-PGSQL-CONFIGS', 'The Default PostgreSQL Configs not detected !', 'The configs[pgsql] is not an array or not set correctly !', (string)$y_description);
					return null;
				} //end if
				//--
				$cfg = (array) self::conform_config_array((array)$cfg);
				//--
				if(((string)$cfg['server-host'] === '') OR ((int)$cfg['server-port'] <= 0) OR ((string)$cfg['dbname'] === '') OR ((string)$cfg['username'] === '')) { // {{{SYNC-PGSQL-CFG-PARAMS-CHECK}}}
					self::error('', 'CHECK-DEFAULT-PGSQL-CONFIGS', 'The Default PostgreSQL Configs are not complete !', 'Some of the configs[pgsql] parameters are missing !', (string)$y_description);
					return null;
				} //end if
				//-- {{{SYNC-CONNECTIONS-IDS}}}
				$the_conn_key = (string) $cfg['server-host'].':'.$cfg['server-port'].'@'.$cfg['dbname'].'#'.$cfg['username'];
				if((array_key_exists('pgsql', (array)SmartEnvironment::$Connections)) AND (array_key_exists((string)$the_conn_key, (array)SmartEnvironment::$Connections['pgsql']))) { // if the connection was made before using the SmartPgsqlExtDb
					//--
					$y_connection = &SmartEnvironment::$Connections['pgsql'][(string)$the_conn_key];
					//--
					self::$default_connection = (string) $the_conn_key;
					//--
					if(SmartEnvironment::ifDebug()) {
						SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
							'type' => 'open-close',
							'data' => 'Re-Using Connection to PgSQL Server as DEFAULT: '.$the_conn_key,
							'connection' => (string) self::connection_hash($y_connection)
						]);
					} //end if
					//--
				} else {
					//--
					$y_connection = self::server_connect( // create a DEFAULT connection using default postgresql connection params from config
						(string) $cfg['server-host'],
						(int)    $cfg['server-port'],
						(string) $cfg['dbname'],
						(string) $cfg['username'],
						(string) $cfg['password'],
						(int)    $cfg['timeout'],
						(string) $cfg['transact'],
						(float)  $cfg['slowtime'],
						(string) $cfg['type']
					);
					//--
					self::$default_connection = (string) $the_conn_key;
					//--
					if(self::is_valid_connection($y_connection)) {
						//--
						define('SMART_FRAMEWORK_DB_VERSION_PostgreSQL', self::check_server_version($y_connection, true)); // re-validate
						//--
					} //end if
					//--
				} //end if else
				//--
			} else {
				//-- re-use the default connection
				$y_connection = &SmartEnvironment::$Connections['pgsql'][(string)self::$default_connection];
				//--
			} //end if
			//--
		} //end if
		//--
		if(!self::is_valid_connection($y_connection)) { // if no connection
			//--
			self::error($y_connection, 'CHECK-CONNECTION', 'Connection is BROKEN !', 'Connection-ID: '.self::connection_hash($y_connection), (string)$y_description);
			return null;
			//--
		} //end if
		//--
		if(@pg_connection_status($y_connection) !== PGSQL_CONNECTION_OK) {
			//--
			$re_connect = @pg_ping($y_connection);
			//--
			if(!$re_connect) {
				self::error($y_connection, 'CHECK-CONNECTION', 'Connection LOST !', 'Connection-ID: '.self::connection_hash($y_connection), (string)$y_description);
				return null;
			} //end if
			//--
		} //end if else
		//--
		return $y_connection; // resource / object / mixed
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	private static function validate_table_and_fields_names(?string $y_table_or_field) : bool {
		//--
		if((string)trim((string)$y_table_or_field) === '') {
			return false;
		} //end if
		//--
		if(preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', (string)$y_table_or_field)) {
			return true;
		} //end if
		//--
		return false;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	// returns major version for pgsql versions
	private static function major_version(?string $y_version) : string {
		//--
		$y_version = (string) trim((string)$y_version);
		if((string)$y_version === '') {
			return '0.0.x';
		} //end if
		//--
		$arr = (array) explode('.', (string)$y_version);
		if(!array_key_exists(0, $arr)) {
			$arr[0] = null;
		} //end if
		if(!array_key_exists(1, $arr)) {
			$arr[1] = null;
		} //end if
		//--
		return (string) trim((string)intval($arr[0])).'.'.trim((string)intval($arr[1])).'.x';
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Check if a connection is a valid PostgreSQL Connection
	 *
	 * @return 										:: TRUE / FALSE
	 *
	 */
	private static function is_valid_connection($y_connection) : bool {
		//--
		if(is_a($y_connection, '\\PgSql\\Connection')) { // fix to be PHP 8.1 compatible # https://www.php.net/manual/en/function.pg-connect.php
			return true;
		} //end if
		//--
		return false;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Check if a connection is a valid PostgreSQL Result
	 *
	 * @return 										:: TRUE / FALSE
	 *
	 */
	private static function is_valid_result($y_result) : bool {
		//--
		if(is_a($y_result, '\\PgSql\\Result')) { // fix to be PHP 8.1 compatible # https://www.php.net/manual/en/function.pg-free-result.php
			return true;
		} //end if
		//--
		return false;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Displays the PgSQL Errors and HALT EXECUTION (This have to be a FATAL ERROR as it occur when a FATAL PgSQL ERROR happens or when a Query Syntax is malformed)
	 * PRIVATE
	 *
	 * @return 										:: HALT EXECUTION WITH ERROR MESSAGE
	 *
	 */
	private static function error($y_connection, ?string $y_area, ?string $y_error_message, ?string $y_query='', array|null|string $y_params_or_title='') : void {
		//--
		if(defined('SMART_SOFTWARE_SQLDB_FATAL_ERR') AND (SMART_SOFTWARE_SQLDB_FATAL_ERR === false)) {
			throw new Exception('#POSTGRESQL-DB@'.self::connection_hash($y_connection).'# :: Q# // PgSQL Client :: EXCEPTION :: '.$y_area."\n".$y_error_message);
			return;
		} //end if
		//--
		$def_warn = 'Execution Halted !';
		if(SmartEnvironment::ifDebug()) {
			$width = 750;
			$the_area = (string) $y_area;
			$the_error_message = 'Operation FAILED: '.$def_warn."\n".$y_error_message;
			if(is_array($y_params_or_title)) {
				$the_params = '*** Params ***'."\n".print_r($y_params_or_title, 1);
			} elseif((string)$y_params_or_title !== '') {
				$the_params = '[ Reference Title ]: '.$y_params_or_title;
			} else {
				$the_params = '- No Params or Reference Title -';
			} //end if
			$the_query_info = (string) trim((string)$y_query);
			if((string)$the_query_info === '') {
				$the_query_info = '-'; // query cannot e empty in this case (templating enforcement)
			} //end if
		} else {
			$width = 550;
			$the_area = '';
			$the_error_message = 'Operation FAILED: '.$def_warn;
			$the_params = '';
			$the_query_info = ''; // do not display query if not in debug mode ... this a security issue if displayed to public ;)
		} //end if else
		//--
		$out = '';
		if((string)SMART_FRAMEWORK_LIB_PATH !== '') {
			$out = (string) SmartFramework::app_error_message(
				'PgSQL Client',
				'PostgreSQL',
				'SQL/DB',
				'Server',
				(string) SMART_FRAMEWORK_LIB_PATH.'img/postgresql-logo.svg', // from: 'lib/framework/'
				(int)    $width, // width
				(string) $the_area, // area
				(string) $the_error_message, // err msg
				(string) $the_params, // title or params
				(string) $the_query_info // sql statement
			);
		} //end if
		//--
		Smart::raise_error(
			'#POSTGRESQL-DB@'.self::connection_hash($y_connection).' :: Q# // PgSQL Client :: ERROR :: '.$y_area."\n".'*** Error-Message: '.$y_error_message."\n".'*** Params / Title:'."\n".print_r($y_params_or_title,1)."\n".'*** Query:'."\n".$y_query,
			$out, // msg to display
			true // is html
		);
		die(''); // just in case
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	private static function schema_safe_id_records_table() {
	//--
$sql = <<<'SQL'
-- Table smart_runtime._safe_id_records #
CREATE TABLE smart_runtime._safe_id_records (
    id character varying(45) NOT NULL,
    table_space character varying(512) NOT NULL,
    date_time character varying(128) NOT NULL,
    CONSTRAINT _safe_id_records__check__id CHECK ((char_length((id)::text) >= 10)),
    CONSTRAINT _safe_id_records__check__table_space CHECK ((char_length((table_space)::text) >= 1)),
    CONSTRAINT _safe_id_records__check__date_time CHECK ((char_length((date_time)::text) >= 19))
);
ALTER TABLE ONLY smart_runtime._safe_id_records ADD CONSTRAINT _safe_id_records__id PRIMARY KEY (id);
CREATE INDEX _safe_id_records__table_space 	ON smart_runtime._safe_id_records USING btree (table_space);
CREATE INDEX _safe_id_records__date_time 	ON smart_runtime._safe_id_records USING btree (date_time);
COMMENT ON TABLE smart_runtime._safe_id_records IS 'Smart.Framework Safe-ID Records v.2020.05.05';
COMMENT ON COLUMN smart_runtime._safe_id_records.id IS 'ID';
COMMENT ON COLUMN smart_runtime._safe_id_records.table_space IS 'Table Space as: schema.table:field';
COMMENT ON COLUMN smart_runtime._safe_id_records.date_time IS 'Date and Time ( yyyy-mm-dd hh:ii:ss)';
SQL;
	//--
	return (string) $sql;
	//--
	} //END FUNCTION
	//======================================================


} //END CLASS

//=====================================================================================
//===================================================================================== CLASS END
//=====================================================================================



//=====================================================================================
//===================================================================================== CLASS START
//=====================================================================================


/**
 * Class: SmartPgsqlExtDb - provides a Dynamic (Extended) PostgreSQL DB Server Client that can be used with custom made connections.
 *
 * Minimum supported version of PostgreSQL is: 9.6
 * Tested and Stable on PostgreSQL versions:  9.6.x / 10.x / 11.x / 12.x / 13.x / 14.x / 15.x / 16.x / 17.x
 * Tested and Stable with PgPool-II versions: 3.2.x / 3.3.x / 3.4.x / 3.5.x / 3.6.x / 3.7.x / 4.0.x / 4.1.x / 4.2.x
 * Tested and Stable with PgBouncer: all versions
 *
 * This class is made to be used with custom made PostgreSQL connections (other servers than default).
 *
 * <code>
 * // Sample config array for this class constructor:
 * $custom_pgsql = array();
 * $custom_pgsql['type']         = 'postgresql';            // postgresql / pgpool2
 * $custom_pgsql['server-host']  = '127.0.0.1';             // database host (default is 127.0.0.1)
 * $custom_pgsql['server-port']  = '5432';                  // database port (default is 5432)
 * $custom_pgsql['dbname']       = 'smart_framework';       // database name
 * $custom_pgsql['username']     = 'pgsql';                 // sql server user name
 * $custom_pgsql['password']     = base64_encode('pgsql');  // sql server Base64-Encoded password for that user name B64
 * $custom_pgsql['timeout']      = 30;                      // connection timeout (how many seconds to wait for a valid PgSQL Connection)
 * $custom_pgsql['slowtime']     = 0.0050;                  // 0.0025 .. 0.0090 slow query time (for debugging)
 * $custom_pgsql['transact']     = 'READ COMMITTED';        // Default Transaction Level: 'READ COMMITTED' | 'REPEATABLE READ' | 'SERIALIZABLE' | '' to leave it as default
 * // sample usage:
 * $pgsql = new SmartPgsqlExtDb($custom_pgsql);
 * $pgsql->read_adata('SELECT * FROM "my_table" LIMIT 100 OFFSET 0');
 * //... for other hints look to the samples of the class: SmartPgsqlDb::*
 * </code>
 *
 * @usage 		dynamic object: (new Class())->method() - This class provides only DYNAMIC methods
 * @hints		This class have no catcheable exception because the ONLY errors will raise are when the server returns an ERROR regarding a malformed SQL Statement, which is not acceptable to be just exception, so will raise a fatal error !
 *
 * @depends 	extensions: PHP PostgreSQL ; classes: Smart, SmartEnvironment, SmartUnicode, SmartFramework ; constants: SMART_FRAMEWORK_SQL_CHARSET, SMART_FRAMEWORK_LIB_PATH
 * @version 	v.20260807
 * @package 	Plugins:Database:PostgreSQL
 *
 */
final class SmartPgsqlExtDb {

	// ->


	private $connection;


	//==================================================


	/**
	 * Class Constructor
	 * It will initiate also the custom connection
	 * or will re-use an existing connection (if the same connection parameters are provided)
	 * for a PostgreSQL Server.
	 *
	 * @param ARRAY $y_configs_arr 					:: The Array of Configuration parameters for the connection - the ARRAY STRUCTURE should be identical with the default config.php: $configs['pgsql'].
	 *
	 */
	public function __construct(array $y_configs_arr) {
		//--
		$y_configs_arr = (array) SmartPgsqlDb::conform_config_array((array)$y_configs_arr);
		//-- {{{SYNC-CONNECTIONS-IDS}}}
		$the_conn_key = (string) $y_configs_arr['server-host'].':'.$y_configs_arr['server-port'].'@'.$y_configs_arr['dbname'].'#'.$y_configs_arr['username'];
		if(
			( // {{{SYNC-PGSQL-CFG-PARAMS-CHECK}}}
				((string)$y_configs_arr['server-host'] !== '') AND
				((int)$y_configs_arr['server-port'] > 0) AND
				((string)$y_configs_arr['dbname'] !== '') AND
				((string)$y_configs_arr['username'] !== '')
			) AND
			(array_key_exists('pgsql', (array)SmartEnvironment::$Connections)) AND
			(array_key_exists((string)$the_conn_key, (array)SmartEnvironment::$Connections['pgsql']))
		) {
			//-- try to reuse the connection :: only check if array key exists, not if it is a valid resource ; this should be as so to avoid mismatching connection mixings (if by example will re-use the connection of another server, and connection is broken in the middle of a transaction, it will fail ugly ;) and out of any control !
			$this->connection = &SmartEnvironment::$Connections['pgsql'][(string)$the_conn_key];
			//--
			if(SmartEnvironment::ifDebug()) {
				SmartEnvironment::setDebugMsg('db', 'pgsql|log', [
					'type' => 'open-close',
					'data' => 'Re-Using Connection to PgSQL Server: '.$the_conn_key,
					'connection' => (string) SmartPgsqlDb::connection_hash($this->connection)
				]);
			} //end if
			//--
		} else {
			//-- connect
			$this->connection = SmartPgsqlDb::server_connect(
				(string) $y_configs_arr['server-host'],
				(int)    $y_configs_arr['server-port'],
				(string) $y_configs_arr['dbname'],
				(string) $y_configs_arr['username'],
				(string) $y_configs_arr['password'],
				(int)    $y_configs_arr['timeout'],
				(string) $y_configs_arr['transact'],
				(float)  $y_configs_arr['slowtime'],
				(string) $y_configs_arr['type']
			);
			//--
			$this->check_server_version(true); // re-validate
			//--
		} //end if else
		//--
	} //END FUNCTION


	//==================================================


	/**
	 * Returns the connection resource of the current PostgreSQL Server.
	 */
	public function getConnection() { // null | false | resource
		//--
		return $this->connection;
		//--
	} //END FUNCTION


	//==================================================


	/**
	 * Fix a string to be compliant with PgSQL LIKE / ILIKE / SIMILAR syntax.
	 * It will use special quotes for the LIKE / ILIKE / SIMILAR special characters: % _
	 * This function IS NOT INTENDED TO ESCAPE AGAINST SQL INJECTIONS ; USE IT ONLY WITH PREPARED PARAMS OR USE escape_str() with mode 'likes' / escape_literal() with mode 'likes'
	 *
	 * @param STRING $y_string						:: A String or a Number to be Quoted for LIKES
	 */
	public function quote_likes(?string $y_string) : string {
		//--
		return (string) SmartPgsqlDb::quote_likes((string)$y_string);
		//--
	} //END FUNCTION


	/**
	 * Fix a string to be compliant with PgSQL REGEX syntax.
	 * It will use special quotes for the REGEX special characters: . \ + * ? [ ^ ] $ ( ) { } = ! < > | : -
	 * This function IS NOT INTENDED TO ESCAPE AGAINST SQL INJECTIONS ; USE IT ONLY WITH PREPARED PARAMS OR USE escape_str() with mode 'regex' / escape_literal() with mode 'regex'
	 *
	 * @param STRING $y_string						:: A String or a Number to be Quoted for REGEX
	 */
	public function quote_regex(?string $y_string) : string {
		//--
		return (string) SmartPgsqlDb::quote_regex((string)$y_string);
		//--
	} //END FUNCTION


	/**
	 * Escape a string to be compliant and Safe (against SQL Injection) with PgSQL standards.
	 * This function will not add the (single) quotes arround the string, but just will just escape it to be safe.
	 *
	 * @param STRING $y_string						:: A String or a Number to be Escaped
	 * @param ENUM $y_mode							:: '' = default ; 'likes' = Escape LIKE / ILIKE / SIMILAR Syntax (% _) ; :: '' = default ; 'regex' = Escape ~ ~* !~ !~* Syntax
	 * @return STRING 								:: The Escaped String without surrounding quotes
	 *
	 */
	public function escape_str(?string $y_string, ?string $y_mode='') : string {
		//--
		return (string) SmartPgsqlDb::escape_str((string)$y_string, (string)$y_mode, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * Escape a variable in the literal way to be compliant and Safe (against SQL Injection) with PgSQL standards.
	 * This function will add the (single) quotes arround the string as needed and will escape expressions containing backslashes \ in the postgresql way using E'' escapes.
	 * This is the preferred way to escape variables inside PostgreSQL SQL Statements, and is better than escape_str().
	 *
	 * @param STRING $y_string						:: A String or a Number to be Escaped
	 * @param ENUM $y_mode							:: '' = default ; 'likes' = Escape LIKE / ILIKE / SIMILAR Syntax (% _) ; :: '' = default ; 'regex' = Escape ~ ~* !~ !~* Syntax
	 * @return STRING 								:: The Escaped String with surrounding single quotes ; example: 'string'
	 *
	 */
	public function escape_literal(?string $y_string, ?string $y_mode='') : string {
		//--
		return (string) SmartPgsqlDb::escape_literal((string)$y_string, (string)$y_mode, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * Escape an identifier to be compliant and Safe (against SQL Injection) with PgSQL standards.
	 * This function will add the double quotes arround the identifiers (fields / table names) as needed.
	 * If Identifier is Empty will Raise Error.
	 *
	 * @param STRING $y_identifier					:: The Identifier to be Escaped: field / table
	 * @return STRING 								:: The Escaped Identifier with surrounding double quotes ; example: "field" / "table"
	 *
	 */
	public function escape_identifier(?string $y_identifier) : string {
		//--
		return (string) SmartPgsqlDb::escape_identifier((string)$y_identifier, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * PostgreSQL compliant and Safe Json Encode.
	 * This should be used with PostgreSQL json / jsonb fields.
	 *
	 * @param STRING $y_mixed_content				:: A mixed variable
	 * @return STRING 								:: JSON string
	 *
	 */
	public function json_encode($y_mixed_content, int $y_depth=512) : string {
		//--
		return (string) SmartPgsqlDb::json_encode($y_mixed_content, (int)$y_depth);
		//--
	} //END FUNCTION


	/**
	 * Check if a Schema Exists in the current Database.
	 *
	 * @param STRING $y_schema 						:: The Schema Name
	 * @return 0/1									:: 1 if exists ; 0 if not
	 *
	 */
	public function check_if_schema_exists(?string $y_schema) : int {
		//--
		return (int) SmartPgsqlDb::check_if_schema_exists((string)$y_schema, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * Check if a Table Exists in the current Database.
	 *
	 * @param STRING $y_table 						:: The Table Name
	 * @param STRING $y_schema						:: The Schema Name
	 * @return 0/1									:: 1 if exists ; 0 if not
	 *
	 */
	public function check_if_table_exists(?string $y_table, ?string $y_schema='public') : int {
		//--
		return (int) SmartPgsqlDb::check_if_table_exists((string)$y_table, (string)$y_schema, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * PgSQL Query -> Count
	 * This function is intended to be used for count type queries: SELECT COUNT().
	 *
	 * @param STRING $queryval						:: the query
	 * @param STRING $params_or_title 				:: *optional* array of parameters ($1, $2, ... $n) or query title for easy debugging
	 * @return INTEGER								:: the result of COUNT()
	 */
	public function count_data(?string $queryval, array|null|string $params_or_title='') : int {
		//--
		return (int) SmartPgsqlDb::count_data((string)$queryval, $params_or_title, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * PgSQL Query -> Read (Non-Associative) one or multiple rows.
	 * This function is intended to be used for read type queries: SELECT.
	 *
	 * @param STRING $queryval						:: the query
	 * @param STRING $params_or_title 				:: *optional* array of parameters ($1, $2, ... $n) or query title for easy debugging
	 * @return ARRAY (non-asociative) of results	:: array('column-0-0', 'column-0-1', null, ..., 'column-0-n', 'column-1-0', 'column-1-1', ... 'column-1-n', ..., 'column-m-0', 'column-m-1', ..., 'column-m-n')
	 */
	public function read_data(?string $queryval, array|null|string $params_or_title='') : array {
		//--
		return (array) SmartPgsqlDb::read_data((string)$queryval, $params_or_title, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * PgSQL Query -> Read (Associative) one or multiple rows.
	 * This function is intended to be used for read type queries: SELECT.
	 *
	 * @param STRING $queryval						:: the query
	 * @param STRING $params_or_title 				:: *optional* array of parameters ($1, $2, ... $n) or query title for easy debugging
	 * @return ARRAY (asociative) of results		:: array(0 => array('column1' => 'val1', 'column2' => null, ... 'column-n' => 't'), 1 => array('column1' => 'val2', 'column2' => 'val2', ... 'column-n' => 'f'), ..., m => array('column1' => 'valM', 'column2' => 'xyz', ... 'column-n' => 't'))
	 */
	public function read_adata(?string $queryval, array|null|string $params_or_title='') : array {
		//--
		return (array) SmartPgsqlDb::read_adata((string)$queryval, $params_or_title, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * PgSQL Query -> Read (Associative) - Single Row (just for 1 row, to easy the use of data from queries).
	 * !!! This will raise an error if more than one row(s) are returned !!!
	 * This function does not support multiple rows because the associative data is structured without row iterator.
	 * For queries that return more than one row use: read_adata() or read_data().
	 * This function is intended to be used for read type queries: SELECT.
	 *
	 * @hints	ALWAYS use a LIMIT 1 OFFSET 0 with all queries using this function to avoid situations that will return more than 1 rows and will raise ERROR with this function.
	 *
	 * @param STRING $queryval						:: the query
	 * @param STRING $params_or_title 				:: *optional* array of parameters ($1, $2, ... $n) or query title for easy debugging
	 * @return ARRAY (asociative) of results		:: Returns just a SINGLE ROW as: array('column1' => 'val1', 'column2' => null, ... 'column-n' => 't')
	 */
	public function read_asdata(?string $queryval, array|null|string $params_or_title='') : array {
		//--
		return (array) SmartPgsqlDb::read_asdata((string)$queryval, $params_or_title, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * PgSQL Query -> Write.
	 * This function is intended to be used for write type queries: BEGIN (TRANSACTION) ; COMMIT ; ROLLBACK ; INSERT ; UPDATE ; CREATE SCHEMAS ; CALLING STORED PROCEDURES ...
	 *
	 * @param STRING $queryval						:: the query
	 * @param STRING $params_or_title 				:: *optional* array of parameters ($1, $2, ... $n) or query title for easy debugging
	 * @return ARRAY 								:: [ 0 => 'control-message', 1 => #affected-rows, 2 => returning[0,..n]|bool|null ]
	 */
	public function write_data(?string $queryval, array|null|string $params_or_title='') : array {
		//--
		return (array) SmartPgsqlDb::write_data((string)$queryval, $params_or_title, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * PgSQL Query :: Write Ignore - Catch Duplicate Key Violation or Foreign Key Violation Errors (This is the equivalent of MySQL's INSERT IGNORE / UPDATE IGNORE / DELETE IGNORE, but it can catch UNIQUE violations on any of: INSERT / UPDATE / DELETE statements and also can catch FOREIGN KEY violations).
	 * This function is intended to be used only for write type queries like: INSERT / UPDATE / DELETE which can be ignored if unique violations or foreign key violations and will return the # of affected rows or zero if an exception raised.
	 * The catch of PostgreSQL exceptions is handled completely by this function so there is no need for a catch errors outside.
	 *
	 * IMPORTANT:
	 * This function needs the pgsql notice message tracking enabled in PHP (not ignored); This must be set in php.ini (pgsql.ignore_notice = 0).
	 * The internal mechanism of this function to catch UNIQUE or FOREIGN KEYS violations is that the EXCEPTIONS are catch at the PostgreSQL level in a DO block.
	 * This is the best approach to handle safe UPSERT or INSERT IGNORE / UPDATE IGNORE / DELETE IGNORE like queries in high load envionments or to avoid fatal errors when a INSERT / UPDATE / DELETE violates a unique key or a foreign key with PostgreSQL.
	 * This function can be used inside transactions blocks but never use this function to execute statements as: BEGIN, START TRANSACTION, COMMIT, ROLLBACK or SET statements, as the context is incompatible.
	 * HINTS:
	 * On PostgreSQL 9.5/later there is an alternative which can be used directly with write_data() without the need of this function as the following statement: INSERT ... ON CONFLICT DO NOTHING/UPDATE ... (as the equivalent of INSERT IGNORE / UPSERT), but the following statements are still missing (not implemented): UPDATE ... ON CONFLICT DO NOTHING / DELETE ... ON CONFLICT DO NOTHING .
	 * This function will remain in the future to offer backward compatibility with PostgreSQL 8.4 ... 9.5 even if PostgreSQL at some moment will have ON CONFLICT DO implemented for all 3 INSERT / UPDATE / DELETE.
	 *
	 * @param STRING $queryval						:: the query
	 * @param STRING $params_or_title 				:: *optional* array of parameters ($1, $2, ... $n) or query title for easy debugging
	 * @return ARRAY 								:: [ 0 => 'control-message', 1 => #affected-rows ]
	 */
	public function write_igdata(?string $queryval, array|null|string $params_or_title='') : array {
		//--
		return (array) SmartPgsqlDb::write_igdata((string)$queryval, $params_or_title, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * Create Escaped Write SQL Statements from Data - to be used with PgSQL for: INSERT ; INSERT-SUBSELECT ; UPDATE ; IN-SELECT ; DATA-ARRAY
	 * Can be used with: write_data() or write_igdata() to build INSERT / INSERT (SELECT) / UPDATE queries from an associative array
	 * or can be used with read_data(), read_adata(), read_asdata(), count_data() to build IN-SELECT / DATA-ARRAY queries from a non-associative array
	 *
	 * @param ARRAY-associative $arrdata			:: associative array: array of form data as $arr=array(); $arr['field1'] = 'a string'; $arr['field2'] = 100; | non-associative array $arr[] = 'some value'; $arr[] = 'other-value', ...
	 * @param ENUM $mode							:: mode: 'insert' | 'insert-subselect' | 'update' | 'in-select', 'data-array'
	 * @return STRING								:: The SQL partial Statement
	 *
	 */
	public function prepare_statement(?array $arrdata, ?string $mode) : string {
		//--
		return (string) SmartPgsqlDb::prepare_statement((array)$arrdata, (string)$mode, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * Create Escaped SQL Statements from Parameters and Array of Data by replacing $# params
	 * This can be used for a full SQL statement or just for a part.
	 * The statement must not contain any Single Quotes to prevent SQL injections which are unpredictable if mixing several statements at once !
	 *
	 * @param STRING $query							:: SQL Statement to process like '   WHERE ("id" = $1)'
	 * @param ARRAY $arrdata 						:: The non-associative array as of: $arr=array('a');
	 * @return STRING								:: The SQL processed (partial/full) Statement
	 */
	public function prepare_param_query(?string $query, ?array $arrdata) : string {
		//--
		return (string) SmartPgsqlDb::prepare_param_query((string)$query, (array)$arrdata, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * Get A UNIQUE (SAFE) ID for DB Tables / Schema
	 *
	 * @param ENUM 		$y_mode 					:: mode: uid10str | uid10num | uid10seq | uid12seq | uid13seq | uid15seq | uid32 | uid34 | uid35 | uid37 | uid36 | uid45
	 * @param STRING 	$y_field_name 				:: the field name
	 * @param STRING 	$y_table_name 				:: the table name
	 * @param STRING 	$y_schema 					:: the schema (default is: public)
	 * @param BOOL 		$y_raise_err 				:: OPTIONAL, default is TRUE ; if set to TRUE will raise error if fails to return a valid ID, otherwise if set to FALSE will just return an empty ID
	 * @return STRING 								:: the generated Unique ID
	 *
	 */
	public function new_safe_id(?string $y_mode, ?string $y_id_field, ?string $y_table_name, ?string $y_schema='public', bool $y_raise_err=true) : string {
		//--
		return (string) SmartPgsqlDb::new_safe_id((string)$y_mode, (string)$y_id_field, (string)$y_table_name, (string)$y_schema, (bool)$y_raise_err, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * List All Tables in the current Database.
	 *
	 * @param STRING $y_schema 						:: PgSQL Schema Name (public | *other)
	 * @return ARRAY
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public function list_db_tables(?string $y_schema) : array {
		//--
		return (array) SmartPgsqlDb::list_db_tables((string)$y_schema, $this->connection);
		//--
	} //END FUNCTION


	/**
	 * Check and Return the PostgreSQL Server Version
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public function check_server_version(bool $y_revalidate=false) : string {
		//--
		return (string) SmartPgsqlDb::check_server_version($this->connection, (bool)$y_revalidate);
		//--
	} //END FUNCTION


	/**
	 * List All Runtime Info from the current PostgreSQL server.
	 *
	 * @return ARRAY
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public function runtime_info() : array {
		//--
		return (array) SmartPgsqlDb::runtime_info($this->connection);
		//--
	} //END FUNCTION


	//==================================================


} //END CLASS


//=====================================================================================
//===================================================================================== CLASS END
//=====================================================================================


//end of php code
