<?php
// [LIB - Smart.Framework / Plugins / SQLite 3 Database Client]
// (c) 2006-present unix-world.org - all rights reserved
// r.8.7 / smart.framework.v.8.7

//----------------------------------------------------- PREVENT SEPARATE EXECUTION WITH VERSION CHECK
if((!defined('SMART_FRAMEWORK_VERSION')) || ((string)SMART_FRAMEWORK_VERSION !== 'smart.framework.v.8.7')) {
	@http_response_code(500);
	die('Invalid Framework Version in PHP Script: '.@basename(__FILE__).' ...');
} //end if
//-----------------------------------------------------

// [===]+[!==] ready

//======================================================
// Smart-Framework - SQLite 3 Database Client
// DEPENDS:
// 	* SmartEnvironment::
//	* Smart::
//	* SmartFileSysUtils::
//	* SmartUnicode::
// 	* SmartHashCrypto::
//	* SmartFramework::
// DEPENDS-EXT: PHP SQLite3 Extension
//======================================================

// [REGEX-SAFE-OK] ; [PHP8]

//=====================================================================================
//===================================================================================== CLASS START
//=====================================================================================


/**
 * Class: SmartSQliteDb - provides a Dynamic SQLite Database Client.
 *
 * The SLQLite file path should be starting with '#db/' or 'tmp/', which are protected via HtAccess files or by config.
 * Do not use other dir prefixes unless you know what you are doing ...
 * Or you have to protect the SQlite DB folder by placing it outside the web root or restrict the access via web server configs.
 *
 * Tested and Stable on SQLite versions: 3.x
 *
 * <code>
 *
 * // IMPORTANT: https://sqlite.org/lang_keywords.html
 * // 	* SQLIte3 uses by default ' (single quotes) to quote strings and ` (backticks) or nothing to quote identifiers (table names / field names)
 * // 	* It is recommended to quote identifiers (table names / field names) using ` (backtick) instead of not quoting at all to avoid confusion with SQL reserved syntax
 * // 	* Using ` (backticks) is prefered as SELECT `field1` FROM `table1` is a strict syntax in SQLite3 and will throw error if either table1 or field1 do not exists
 * // 	* Using " (double quote) for quoting identifiers may result in unexpected results as SELECT "field1" FROM "table1" will not throw exception if field1 / table1 do not exists
 *
 * //Sample Usage
 * $db = new SmartSQliteDb('tmp/testunit.sqlite');
 * $db->open();
 * $sq_rd = (array) $db->read_asdata("SELECT `description` FROM `mytable` WHERE (`id` = '".$db->escape_str($my_id)."') LIMIT 1 OFFSET 0");
 * $sq_cnt = (int) $db->count_data("SELECT COUNT(1) FROM mytable WHERE (score > ?)", array(100));
 * $arr_insert = array(
 * 		'id' => 100,
 * 		'active' => 1,
 * 		'name' => 'Test Record'
 * );
 * $sq_ins = (array) $db->write_data('INSERT INTO other_table '.$db->prepare_statement($arr_insert, 'insert'));
 * $sq_ins = (array) $db->write_data('INSERT OR REPLACE INTO other_table '.$db->prepare_statement($arr_insert, 'insert')); // upsert
 * $sq_upd = (array) $db->write_data('UPDATE other_table SET active = 0 WHERE (id = ?)', array(100));
 * $prepared_sql = $db->prepare_param_query('SELECT * FROM table WHERE id = ?', [99]);
 * $db->close(); // optional, but safe
 *
 * </code>
 *
 * @usage 		dynamic object: (new Class())->method() - This class provides only DYNAMIC methods
 *
 * @depends 	extensions: PHP SQLite (3) ; classes: Smart, SmartEnvironment, SmartUnicode, SmartFileSysUtils, SmartFramework ; constants: SMART_FRAMEWORK_LIB_PATH
 * @version 	v.20260807
 * @package 	Application:Plugins:Database:SQLite
 *
 */
final class SmartSQliteDb {

	// ->

	//-- private vars
	private $db = null;
	private $file = '';
	private $opened = false;
	private $timeoutbusysec = 60;
	private $regextfuncs = true;
	//--


	//--
	/**
	 * Class constructor
	 *
	 * @param STRING $sqlite_db_file 				:: The path to the SQLite Database File :: Example: 'tmp/test.sqlite' ; (if DB does not exist, will create it)
	 * @param INTEGER+ $timeout_busy_sec 			:: The busy timeout in seconds
	 * @param BOOLEAN $register_extra_functions 	:: If set to FALSE will not register the default extra SQL functions ; default is TRUE ; extra SQL functions can be set later with register_sql_function()
	 *
	 */
	public function __construct(?string $sqlite_db_file, ?int $timeout_busy_sec=60, bool $register_extra_functions=true) {

		//--
		if((string)$sqlite_db_file === '') {
			Smart::log_warning(__METHOD__.' SQlite File is Empty');
			return;
		} //end if
		//--

		//--
		if(SmartEnvironment::ifDebug()) {
			//--
			SmartEnvironment::setDebugMsg('db', 'sqlite|log', [
				'type' => 'metainfo',
				'data' => 'SQLite App Connector Version: '.SMART_FRAMEWORK_VERSION
			]);
			//--
		} //end if
		//--

		//--
		$this->regextfuncs = (bool) $register_extra_functions;
		//--
		$this->file = (string) $sqlite_db_file; // add SQLite Version as suffix
		//--
		$this->timeoutbusysec = (int) $timeout_busy_sec;
		if($this->timeoutbusysec < 0) {
			$this->timeoutbusysec = 0;
		} //end if
		//--

		//--
		register_shutdown_function(array($this, 'close')); // for extra safety when connection is not closed because of previous errors
		//--

	} //END FUNCTION
	//--


	//--
	/**
	 * Class Destructor
	 * This will automatically close the current DB of this class (if not closed explicit before).
	 */
	public function __destruct() {
		$this->close();
	} //END FUNCTION
	//--


	//--
	/**
	 * Returns the SQLite DB version string.
	 * It can be called prior to open/connect ...
	 */
	public function version() : string {
		return (string) SmartSQliteUtilDb::version();
	} //END FUNCTION
	//--


	//--
	/**
	 * Opens the current SQLite DB (similar to server connect).
	 * This must be called prior any other DB operations: read / write / count / ...
	 */
	public function open() : void {
		$this->db = SmartSQliteUtilDb::open($this->file, $this->timeoutbusysec, $this->regextfuncs);
		if($this->db) {
			$this->opened = true;
		} //end if
	} //END FUNCTION
	//--


	//--
	/**
	 * Manually Closes the current SQLite DB (similar to server disconnect).
	 * This is for safety and should be used when coding to explicit close the DB after ending operations to avoid DB corruption in high-load environments.
	 * Otherwise, it will be closed automatically on object __destruct() ...
	 */
	public function close() : void {
		if($this->opened === true) {
			SmartSQliteUtilDb::close($this->db, $this->file);
			$this->opened = false;
		} //end if
		$this->db = null; // reset object
		$this->file = ''; // reset file
	} //END FUNCTION
	//--


	//--
	/**
	 * Fix a string to be compliant with SQLite LIKE / SIMILAR syntax.
	 * It will use special quotes for the LIKE / SIMILAR special characters: % _
	 * This function IS NOT INTENDED TO ESCAPE AGAINST SQL INJECTIONS ; USE IT ONLY WITH PREPARED PARAMS OR USE escape_str() with mode 'likes'
	 *
	 * @param STRING $y_string						:: A String or a Number to be Quoted for LIKES
	 */
	public function quote_likes(?string $y_string) : string {
		return (string) SmartSQliteUtilDb::quote_likes((string)$y_string);
	} //END FUNCTION
	//--


	//--
	/**
	 * Will return the escaper character for likes syntax: \
	 * This is intended to be used with the ESCAPE keyword that must follow a LIKE escaped syntax
	 */
	public static function likes_escaper() : string {
		return (string) SmartSQliteUtilDb::likes_escaper();
	} //END FUNCTION
	//--


	//--
	/**
	 * Escape a string to be compliant and Safe (against SQL Injection) with SQLite standards.
	 * This function will not add the (single) quotes arround the string, but just will just escape it to be safe.
	 *
	 * IMPORTANT: in SQLite when using this to escape a LIKE expression it must be followed by ESCAPE keyword to indicate the escaping character used
	 * Ex: PHP $db->read_(a|as)data('SELECT * FROM table1 WHERE name LIKE \'%'.$db->escape_str('a_b', 'likes').'\' ESCAPE \''.$db->likes_escaper().'\'');
	 *
	 * @param STRING $string 						:: A String or a Number to be Escaped
	 * @param ENUM $y_mode							:: '' = default ; 'likes' = Escape LIKE Syntax (\ % _) ; SELECT * FROM table1 WHERE name LIKE '%a\_b' ESCAPE '\' ;
	 * @return STRING 								:: The Escaped String without surrounding quotes
	 */
	public function escape_str(?string $string, ?string $y_mode='') : string {
		$this->check_opened();
		return (string) SmartSQliteUtilDb::escape_str($this->db, (string)$string, (string)$y_mode);
	} //END FUNCTION
	//--


	//--
	/**
	 * SQlite compliant and Safe Json Encode.
	 * This should be used with SQlite json fields.
	 *
	 * @param STRING $mixed_content					:: A mixed variable
	 * @return STRING 								:: JSON string
	 *
	 */
	public function json_encode($mixed_content) : string {
		return (string) SmartSQliteUtilDb::json_encode($mixed_content);
	} //END FUNCTION
	//--


	//--
	/**
	 * Registers a PHP function for use as an SQL scalar function with SQLite.
	 *
	 * @param STRING $func 							:: A PHP or custom Function Name (will be registered with `custom_fx_` as prefix
	 * @param INTEGER $argnum 						:: The number of required args ; If this parameter is -1, then the SQL function may take any number of arguments
	 */
	public function register_sql_function(?string $func, ?int $argnum, ?string $sqlname) : bool {
		$this->check_opened();
		return (bool) SmartSQliteUtilDb::register_sql_function($this->db, (string)$func, (int)$argnum, (string)$sqlname); // force $sqlname as string to avoid be null (null can be used ONLY internal)
	} //END FUNCTION
	//--


	//--
	/**
	 * Check if a Table exists in the current SQLite DataBase
	 *
	 * @param STRING $table_name					:: The Table Name
	 * @return INTEGER 								:: 1 if exists, 0 if not
	 *
	 */
	public function check_if_table_exists(?string $table_name) : int {
		$this->check_opened();
		return (int) SmartSQliteUtilDb::check_if_table_exists($this->db, (string)$table_name);
	} //END FUNCTION
	//--


	//--
	/**
	 * SQLite Query -> Count
	 * This function is intended to be used for count type queries: SELECT COUNT().
	 *
	 * @param STRING $query 						:: the SQLite Query
	 * @param STRING $qparams 						:: *optional* array of parameters (?, ?, ... ?)
	 * @param STRING $qtitle 						:: *optional* query title for easy debugging
	 * @return INTEGER 								:: the result of COUNT()
	 */
	public function count_data(?string $query, array|null|string $qparams='', ?string $qtitle='') : int {
		$this->check_opened();
		return (int) SmartSQliteUtilDb::count_data($this->db, (string)$query, $qparams, (string)$qtitle);
	} //END FUNCTION
	//--


	//--
	/**
	 * SQLite Query -> Read (Non-Associative) one or multiple rows.
	 * This function is intended to be used for read type queries: SELECT.
	 *
	 * @param STRING $query 						:: the SQLite Query
	 * @param STRING $qparams 						:: *optional* array of parameters (?, ?, ... ?)
	 * @param STRING $qtitle 						:: *optional* query title for easy debugging
	 * @return ARRAY (non-asociative) of results	:: array('column-0-0', 'column-0-1', null, ..., 'column-0-n', 'column-1-0', 'column-1-1', ... 'column-1-n', ..., 'column-m-0', 'column-m-1', ..., 'column-m-n')
	 */
	public function read_data(?string $query, array|null|string $qparams='', ?string $qtitle='') : array {
		$this->check_opened();
		return (array) SmartSQliteUtilDb::read_data($this->db, (string)$query, $qparams, (string)$qtitle);
	} //END FUNCTION
	//--


	//--
	/**
	 * SQLite Query -> Read (Associative) one or multiple rows.
	 * This function is intended to be used for read type queries: SELECT.
	 *
	 * @param STRING $query 						:: the SQLite Query
	 * @param STRING $qparams 						:: *optional* array of parameters (?, ?, ... ?)
	 * @param STRING $qtitle 						:: *optional* query title for easy debugging
	 * @return ARRAY (asociative) of results		:: array(0 => array('column1' => 'val1', 'column2' => null, ... 'column-n' => 't'), 1 => array('column1' => 'val2', 'column2' => 'val2', ... 'column-n' => 'f'), ..., m => array('column1' => 'valM', 'column2' => 'xyz', ... 'column-n' => 't'))
	 */
	public function read_adata(?string $query, array|null|string $qparams='', ?string $qtitle='') : array {
		$this->check_opened();
		return (array) SmartSQliteUtilDb::read_adata($this->db, (string)$query, $qparams, (string)$qtitle);
	} //END FUNCTION
	//--


	//--
	/**
	 * SQLite Query -> Read (Associative) - Single Row (just for 1 row, to easy the use of data from queries).
	 * !!! This will raise an error if more than one row(s) are returned !!!
	 * This function does not support multiple rows because the associative data is structured without row iterator.
	 * For queries that return more than one row use: read_adata() or read_data().
	 * This function is intended to be used for read type queries: SELECT.
	 *
	 * @hints	ALWAYS use a LIMIT 1 OFFSET 0 with all queries using this function to avoid situations that will return more than 1 rows and will raise ERROR with this function.
	 *
	 * @param STRING $query 						:: the SQLite Query
	 * @param STRING $qparams 						:: *optional* array of parameters (?, ?, ... ?)
	 * @param STRING $qtitle 						:: *optional* query title for easy debugging
	 * @return ARRAY (asociative) of results		:: Returns just a SINGLE ROW as: array('column1' => 'val1', 'column2' => null, ... 'column-n' => 't')
	 */
	public function read_asdata(?string $query, array|null|string $qparams='', ?string $qtitle='') : array {
		$this->check_opened();
		return (array) SmartSQliteUtilDb::read_asdata($this->db, (string)$query, $qparams, (string)$qtitle);
	} //END FUNCTION
	//--


	//--
	/**
	 * SQLite Query -> Write.
	 * This function is intended to be used for write type queries: BEGIN (TRANSACTION) ; COMMIT ; ROLLBACK ; INSERT ; UPDATE ; CREATE SCHEMAS ; CALLING STORED PROCEDURES ...
	 *
	 * @param STRING $query 						:: the SQLite Query
	 * @param STRING $qparams 						:: *optional* array of parameters (?, ?, ... ?)
	 * @param STRING $qtitle 						:: *optional* query title for easy debugging
	 * @return ARRAY 								:: [ 0 => 'control-message', 1 => #affected-rows, 2 => #last-inserted-id(autoincrement)|0|null ]
	 */
	public function write_data(?string $query, array|null|string $qparams='', ?string $qtitle='') : array {
		$this->check_opened();
		return (array) SmartSQliteUtilDb::write_data($this->db, (string)$query, $qparams, (string)$qtitle);
	} //END FUNCTION
	//--


	//--
	/**
	 * Create Escaped Write SQL Statements from Data - to be used with SQLite for: INSERT ; UPDATE ; IN-SELECT
	 * Can be used with: write_data() to build INSERT / UPDATE queries from an associative array
	 * or can be used with read_data(), read_adata(), read_asdata(), count_data() to build IN-SELECT queries from a non-associative array
	 *
	 * @param ARRAY $arrdata 						:: associative array: array of form data as $arr=array(); $arr['field1'] = 'a string'; $arr['field2'] = 100; | non-associative array $arr[] = 'some value'; $arr[] = 'other-value', ...
	 * @param ENUM $mode							:: mode: 'insert' | 'update' | 'in-select'
	 * @return STRING								:: The SQL partial Statement
	 */
	public function prepare_statement(?array $arrdata, ?string $mode) : string {
		$this->check_opened();
		return (string) SmartSQliteUtilDb::prepare_statement($this->db, (array)$arrdata, (string)$mode);
	} //END FUNCTION
	//--


	//--
	/**
	 * Create Escaped SQL Statements from Parameters and Array of Data by replacing ? (question marks)
	 * This can be used for a full SQL statement or just for a part.
	 * The statement must not contain any Single Quotes to prevent SQL injections which are unpredictable if mixing several statements at once !
	 *
	 * @param STRING $query							:: SQL Statement to process like '   WHERE (id = ?)'
	 * @param ARRAY $arrdata 						:: The non-associative array as of: $arr=array('a');
	 * @return STRING								:: The SQL processed (partial/full) Statement
	 */
	public function prepare_param_query(?string $query, ?array $arrdata) : string {
		$this->check_opened();
		return (string) SmartSQliteUtilDb::prepare_param_query($this->db, (string)$query, (array)$arrdata);
	} //END FUNCTION
	//--


	//--
	/**
	 * Get A UNIQUE (SAFE) ID for DB Tables / Schema
	 *
	 * @param ENUM $mode 							:: mode: uid10str | uid10num | uid10seq | uid12seq | uid32 | uid34
	 * @param STRING $id_field 						:: the field name
	 * @param STRING $table_name 					:: the table name
	 * @param BOOL $raise_err 						:: OPTIONAL, default is TRUE ; if set to TRUE will raise error if fails to return a valid ID, otherwise if set to FALSE will just return an empty ID
	 * @return STRING 								:: the generated Unique ID
	 *
	 */
	public function new_safe_id(?string $mode, ?string $id_field, ?string $table_name, bool $raise_err=true) : string {
		$this->check_opened();
		return (string) SmartSQliteUtilDb::new_safe_id($this->db, (string)$mode, (string)$id_field, (string)$table_name, (bool)$raise_err);
	} //END FUNCTION
	//--


	//--
	/**
	 * Create a new Table in the current SQLite DataBase
	 *
	 * @param STRING $table_name		:: The Table Name
	 * @param STRING $table_schema		:: The Table SQL Schema for create the table ; Example: 'id varchar(100), name text'
	 * @param ARRAY $table_arr_indexes 	:: The Table indexes (Array) ; Example: [ 'my_table_col1_idx' => 'col1', 'my_table_idx_uidls' => 'date_time ASC, status_delete, status_read', 'my_table_unq_idx' => [ 'mode' => 'unique', 'index' => 'id DESC' ] ]
	 * @return BOOLEAN 					:: TRUE if exists, FALSE if not
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public function create_table(?string $table_name, ?string $table_schema, ?array $table_arr_indexes=[]) : bool {
		$this->check_opened();
		return (bool) SmartSQliteUtilDb::create_table($this->db, (string)$table_name, (string)$table_schema, (array)$table_arr_indexes);
	} //END FUNCTION
	//--


	//--
	/**
	 * Returns the SQLite DB (full Path, includding the Filename)
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public function get_filename() : string {
		return (string) $this->file;
	} //END FUNCTION
	//--


	//--
	/**
	 * Returns true if the SQLite DB exists
	 *
	 * @access 		private
	 * @internal
	 */
	private function check_exists() : bool {
		if(((string)$this->get_filename() !== '') AND (SmartFileSysUtils::isFile((string)$this->get_filename()))) {
			return true;
		} //end if
		return false;
	} //END FUNCTION
	//--


	//--
	/**
	 * check if DB is opened
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	private function check_opened() : void {
		if($this->opened !== true) {
			Smart::log_notice('The DataBase: '.$this->file.' was not opened or has been already closed !');
		} //end if
	} //END FUNCTION
	//--


} //END CLASS


//=====================================================================================
//===================================================================================== CLASS END
//=====================================================================================



//=====================================================================================
//===================================================================================== CLASS START
//=====================================================================================

/**
 * Class: SmartSQliteDb - provides a Static SQLite Database Client.
 *
 * Tested and Stable on SQLite versions: 3.x
 *
 * THIS CLASS IS FOR PRIVATE USE. USE INSTEAD THE: SmartSQliteDb
 * @access 		private
 * @internal
 *
 * @usage 		static object: Class::method() - This class provides only STATIC methods
 *
 * @depends 	extensions: PHP SQLite (3) ; classes: Smart, SmartEnvironment, SmartUnicode, SmartFileSysUtils, SmartFileSysUtils, SmartFramework ; constants: SMART_FRAMEWORK_LIB_PATH
 * @version 	v.20260807
 * @package 	Application:Plugins:Database:SQLite
 *
 */
final class SmartSQliteUtilDb {

	// ::

	public const INVALID_CONN = '[?+SQLITE-FILE+?]'; // DO NOT CHANGE THIS !!!

	private static float $slow_time = 0.0025;

	// min SQLite3 version for json  support is 3.38.0
	// min SQLite3 version for jsonb support is 3.45.0
	private static ?string $version = null;


	//======================================================
	public static function version() : string {
		//--
		if(self::$version !== null) {
			return (string) self::$version;
		} //end if
		//--
		if(!class_exists('SQLite3')) {
			self::$version = '';
			return (string) self::$version;
		} //end if
		//--
		$version = SQLite3::version();
		if(!is_array($version)) {
			self::$version = '0.0';
			return (string) self::$version;
		} //end if
		//--
		self::$version = (string) trim((string)strval($version['versionString'] ?? null));
		return (string) self::$version;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	public static function check_is_available() : void {
		//--
		if(!class_exists('SQLite3')) {
			self::error('', 'CHECK-IF-AVAILABLE', 'SQLite3 PHP Extenstion is not available !');
			return;
		} //end if
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	// SQLite will automatically lock file on write access (does not allow multiple write acess at same time)
	public static function open(?string $db_fpath, ?int $timeout_busy_sec=60, ?bool $register_extra_functions=true) : ?SQLite3 { // returns null | db instance
		//-- check if available
		self::check_is_available();
		//--
		$register_extra_functions = (bool) $register_extra_functions;
		//--
		if((string)trim((string)$db_fpath) === '') {
			self::error((string)$db_fpath, 'OPEN', 'ERROR: DB path is empty !');
			return null;
		} //end if
		//--
		if((string)substr((string)$db_fpath, -7, 7) !== '.sqlite') {
			self::error((string)$db_fpath, 'OPEN', 'ERROR: DB must have .sqlite file extension !');
			return null;
		} //end if
		//--
		$staticRootPath = (string) SmartFileSysUtils::getSmartFsRootPath();
		//--
		$deny_absolute_path = true;
		if((string)$staticRootPath !== '') { // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}} ; if SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH is non-empty (outside Smart.Framework environment use only), allow absolute paths
			$deny_absolute_path = false;
		} //end if
		//--
		if((int)SmartFileSysUtils::checkIfSafePath((string)$db_fpath, true, true) !== 1) { // deny absolute path access ; allow protected path access (starting with #)
			self::error((string)$db_fpath, 'OPEN', 'ERROR: DB path is invalid !');
			return null;
		} //end if
		if((int)SmartFileSysUtils::checkIfSafePath((string)$staticRootPath.$db_fpath, (bool)$deny_absolute_path, true) !== 1) { // allow absolute path access ; allow protected path access (starting with #)
			self::error((string)$db_fpath, 'OPEN', 'ERROR: DB full path is invalid !');
			return null;
		} //end if
		//--
		if(is_dir((string)$staticRootPath.$db_fpath)) {
			self::error((string)$db_fpath, 'OPEN', 'ERROR: DB path is a directory !');
			return null;
		} //end if
		//--
		$dir_of_db = (string) Smart::dir_name((string)$db_fpath); // ok, get from relative
		//--
		$err = (string) SmartFileSysUtils::createProtectedDir((string)$dir_of_db, false); // {{{SYNC-APP-DB-FOLDER}}} ; do not force htAccess ; this checks also if safe path of dir
		if((string)$err !== '') {
			self::error((string)$db_fpath, 'OPEN', 'ERROR: DB path creation failed # '.$err);
			return null;
		} //end if
		//-- open DB connection
		try {
			//--
			$db = @new SQLite3((string)$staticRootPath.$db_fpath, SQLITE3_OPEN_READWRITE | SQLITE3_OPEN_CREATE);
			//--
			$db->busyTimeout((int)$timeout_busy_sec * 1000); // the $timeout_busy_sec is in seconds ; we set a busy timeout in miliseconds
			//--
			if(SmartEnvironment::ifDebug()) {
				//--
				SmartEnvironment::setDebugMsg('db', 'sqlite|log', [
					'type' => 'metainfo',
					'data' => 'SQLite Library Version: '.self::version()
				]);
				//--
				$cfg = (array) Smart::get_from_config('sqlite', 'array');
				if((int)Smart::array_size($cfg) > 0) {
					if(isset($cfg['slowtime']) AND ((float)$cfg['slowtime'] > 0)) {
						self::$slow_time = (float) $cfg['slowtime'];
					} //end if
				} //end if
				if(self::$slow_time < 0.0000001) {
					self::$slow_time = 0.0000001;
				} elseif(self::$slow_time > 0.9999999) {
					self::$slow_time = 0.9999999;
				} //end if
				//--
				SmartEnvironment::setDebugMsg('db', 'sqlite|slow-time', number_format(self::$slow_time, 7, '.', ''), '=');
				SmartEnvironment::setDebugMsg('db', 'sqlite|log', [
					'type' => 'metainfo',
					'data' => 'Fast Query Reference Time < '.self::$slow_time.' seconds'
				]);
				//--
			} //end if
			//--
		} catch (Exception $e) {
			//--
			self::error((string)$db_fpath, 'OPEN', (string)$e->getMessage(), 'Catch Exception');
			return null;
			//--
		} //end try catch
		//--
		if(is_file((string)$staticRootPath.$db_fpath)) {
			if((int)filesize((string)$staticRootPath.$db_fpath) <= 0) {
				if(defined('SMART_FRAMEWORK_CHMOD_FILES')) {
					chmod((string)$staticRootPath.$db_fpath, SMART_FRAMEWORK_CHMOD_FILES);
				} //end if
			} //end if
			if(!is_writable((string)$staticRootPath.$db_fpath)) { // MUST NOT check Write Access since in some situations the DB can be in Read-Only Mode !!!
				self::error((string)$db_fpath, 'OPEN', 'The DB File have not read access', 'Failed to set Fix CHMOD on this file !', (string)$db_fpath);
				return null;
			} //end if
			// the write access will result in write query fail and must not be checked here ... (when DB is read-only)
		} //end if
		//--
		self::check_connection($db);
		//--
		SmartEnvironment::$Connections['sqlite'][(string)self::get_connection_id($db)] = (string) $db_fpath;
		//--
		if(@$db->lastErrorCode() !== 0) {
			$sqlite_error = 'SQLite3-ERR:: '.@$db->lastErrorMsg();
			self::error((string)$db_fpath, 'OPEN', 'Failed to Open DB File', 'ERR: '.$sqlite_error, (string)$db_fpath);
			return null;
		} //end if
		//--
		if(SmartEnvironment::ifDebug()) {
			SmartEnvironment::setDebugMsg('db', 'sqlite|log', [
				'type' => 'open-close',
				'data' => 'Open SQLite Database: '.$db_fpath
			]);
		} //end if
		//-- register basic user functions (will use as prefix: `smart_` for each below)
		if($register_extra_functions !== false) {
			$ext_functions = [ // 0 = no arguments ; -1 = variadic ; 1..n args
				'time' 						=>  0, // no arguments
				'strtotime' 				=>  1,
				'date' 						=> -1, // can have 1 or 2 args
				'date_diff' 				=>  2,
				'period_diff' 				=>  2,
				'urlencode' 				=>  1,
				'urldecode' 				=>  1,
				'rawurlencode' 				=>  1,
				'rawurldecode' 				=>  1,
				'base64_encode' 			=>  1,
				'base64_decode' 			=>  1,
				'bin2hex' 					=>  1,
				'hex2bin' 					=>  1,
				'crc32b' 					=>  1,
				'md5' 						=>  1,
				'sha1' 						=>  1,
				'sha224' 					=>  1,
				'sha256' 					=>  1,
				'sha384' 					=>  1,
				'sha512' 					=>  1,
				'sh3a224' 					=>  1,
				'sh3a256' 					=>  1,
				'sh3a384' 					=>  1,
				'sh3a512' 					=>  1,
				'strlen' 					=>  1,
				'charlen' 					=>  1, // mbstring
				'str_wordcount' 			=>  1,
				'strip_tags' 				=> -1, // can have 1 or 2 args (PHP)
				'striptags' 				=>  1, // Smart
				'deaccent_str' 				=>  1,
				'utf8_enc' 					=>  1,
				'utf8_dec' 					=>  1,
				'json_arr_contains' 		=>  2,
				'json_obj_contains' 		=>  3,
				'json_arr_delete' 			=>  2,
				'json_obj_delete' 			=>  3,
				'json_arr_append' 			=>  2,
				'json_obj_append' 			=>  2
			];
			foreach($ext_functions as $func => $argnum) {
				if(self::register_sql_function($db, (string)$func, (int)$argnum) !== true) {
					Smart::log_warning('WARNING: '.__METHOD__.' # Failed to Register Internal Function: `'.(string)$func.'` with SQLite DB');
				} //end if
			} //end foreach
			if(SmartEnvironment::ifDebug()) {
				SmartEnvironment::setDebugMsg('db', 'sqlite|log', [
					'type' => 'nosql',
					'data' => 'SQLite Registered Extra Functions: '.implode(', ', (array)array_keys((array)$ext_functions))
				]);
			} //end if
		} //end if
		//-- create the first time table to record the sqlite version
		if(!self::check_if_table_exists($db, '_smartframework_metadata')) {
			self::create_table($db, '_smartframework_metadata', '`id` VARCHAR(255) PRIMARY KEY UNIQUE, `description` TEXT');
			self::write_data($db, 'INSERT OR REPLACE INTO `_smartframework_metadata` (`id`, `description`) VALUES (\'sqlite-version\', \''.self::escape_str($db, '3').'\')');
			self::write_data($db, 'INSERT OR REPLACE INTO `_smartframework_metadata` (`id`, `description`) VALUES (\'smartframework-version\', \''.self::escape_str($db, (string)SMART_FRAMEWORK_VERSION).'\')');
			self::write_data($db, 'INSERT OR REPLACE INTO `_smartframework_metadata` (`id`, `description`) VALUES (\'creation-date-and-time\', \''.self::escape_str($db, (string)date('Y-m-d H:i:s O')).'\')');
			self::write_data($db, 'INSERT OR REPLACE INTO `_smartframework_metadata` (`id`, `description`) VALUES (\'database-name\', \''.self::escape_str($db, (string)$db_fpath).'\')');
			self::write_data($db, 'INSERT OR REPLACE INTO `_smartframework_metadata` (`id`, `description`) VALUES (\'domain-realm-id\', \''.self::escape_str($db, (string)SMART_SOFTWARE_NAMESPACE).'\')');
		} //end if
		//--
		return $db;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	public static function close($db, $infofile='') : bool {
		//--
		//self::check_connection($db);
		//-- close DB connection
		try {
			//--
			if($db instanceof SQLite3) {
				//--
				$conn = (string) self::get_connection_id($db);
				if((string)$conn !== (string)self::INVALID_CONN) { // does not make sense to unset default INVALID connection !
					if((string)$conn !== '') {
						//Smart::log_notice('Unsetting SQLite connection from Registry: '.$conn.' @ '.__METHOD__);
						unset(SmartEnvironment::$Connections['sqlite'][(string)$conn]);
					} else {
						Smart::log_warning('Cannot Unset EMPTY SQLite connection from Registry @ '.__METHOD__);
					} //end if else
				} //end if
				//--
				@$db->close();
				$db = null; // reset obj
				//--
				if(SmartEnvironment::ifDebug()) {
					//--
					SmartEnvironment::setDebugMsg('db', 'sqlite|log', [
						'type' => 'open-close',
						'data' => 'Close SQLite Database: '.$infofile
					]);
					//--
				} //end if
				//--
			} else {
				//--
				Smart::log_warning('WARNING: '.__METHOD__.' # The connection is not an instance of SQLite DB');
				//--
			} //end if
			//--
		} catch(Exception $e) {
			//--
			Smart::log_warning('WARNING: '.__METHOD__.' # Something get wrong when trying to close an SQLite DB: '.$e->getMessage());
			//--
		} //end try catch
		//--
		return true;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	public static function check_connection($db) : void {
		//--
		if(!($db instanceof SQLite3)) {
			self::error($db, 'CHECK-CONNECTION', 'DB-Object is not an instance of SQLite3 !');
			return;
		} //end if else
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	public static function register_sql_function($db, ?string $func, ?int $argnum, ?string $custom=null) : bool {
		//--
		$func = (string) trim((string)$func);
		if((string)$func === '') {
			return false;
		} //end if
		if(!preg_match((string)Smart::REGEX_SAFE_VAR_NAME, (string)$func)) {
			return false;
		} //end if
		//--
		self::check_connection($db);
		//--
		if($custom === null) {
			$fx = 'smart_'.$func;
			$ex = 'SmartSQliteFunctions::'.$func;
		} else {
			$custom = (string) trim((string)$custom);
			if((string)$custom === '') {
				return false;
			} //end if
			if(!preg_match((string)Smart::REGEX_SAFE_VAR_NAME, (string)$custom)) {
				return false;
			} //end if
			$fx = 'custom_fx_'.$custom;
			$ex = (string) $func;
		} //end if else
		//--
		if(SmartEnvironment::ifInternalDebug()) {
			if(SmartEnvironment::ifDebug()) {
				$time_start = microtime(true);
			} //end if
		} //end if
		//--
		$ok = (bool) $db->createFunction((string)$fx, (string)$ex, (int)$argnum);
		//--
		if(SmartEnvironment::ifInternalDebug()) {
			if(SmartEnvironment::ifDebug()) {
				//--
				$time_end = (float) (microtime(true) - (float)$time_start);
				SmartEnvironment::setDebugMsg('db', 'sqlite|total-time', $time_end, '+');
				//--
				$args = [];
				if((int)$argnum < 0) {
					$args[] = 'variadic';
				} elseif((int)$argnum > 0) {
					for($i=0; $i<(int)$argnum; $i++) {
						$args[] = 'arg'.($i+1);
					} //end for
				} //end if
				//--
				SmartEnvironment::setDebugMsg('db', 'sqlite|log', [
					'type' => 'set',
					'data' => 'SQLite Register PHP Function :: '.$fx.'('.implode(', ', (array)$args).')',
					'query' => (string) $ex.'() :: '.($ok === true ? 'OK' : 'FAIL'),
					'params' => '',
					'time' => Smart::format_number_dec($time_end, 9, '.', ''),
					'connection' => (string) self::get_connection_id($db)
				]);
				//--
			} //end if
		} //end if
		//--
		return (bool) $ok;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	public static function check_if_table_exists($db, ?string $table_name) : int {
		//--
		self::check_connection($db);
		//--
		$table_name = (string) trim((string)$table_name);
		if((string)$table_name === '') {
			return 0;
		} //end if
		//--
		$tquery = 'SELECT `name` FROM `sqlite_master` WHERE `type`=\'table\' AND `name`=\''.self::escape_str($db, (string)$table_name).'\'';
		$test = (array) self::read_data($db, (string)$tquery);
		//--
		if(((int)Smart::array_size($test) <= 0) OR (((string)($test[0] ?? null)) !== ((string)$table_name))) {
			return 0;
		} //end if else
		//--
		return 1;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	public static function count_data($db, ?string $query, array|null|string $qparams='', ?string $qtitle='') : int {
		//--
		self::check_connection($db);
		//--
		if((string)trim((string)$query) === '') {
			self::error($db, 'COUNT-DATA', 'Query string is Empty', (string)$query, $qparams);
			return 0;
		} //end if
		//--
		if(SmartEnvironment::ifDebug()) {
			$time_start = microtime(true);
		} //end if
		//--
		if(is_array($qparams)) {
			$query = (string) self::prepare_param_query($db, (string)$query, (array)$qparams);
		} //end if
		//--
		$result = @$db->query($query);
		//--
		$num_count = 0;
		//--
		if($result) {
			//--
			$sqlite_error = '';
			//--
			$num_count = 0;
			//--
			$res = @$result->fetchArray(SQLITE3_NUM);
			//--
			if(is_array($res)) {
				//--
				$num_count = (int) intval($res[0] ?? null);
				//--
			} else {
				//--
				//$sqlite_error = 'SQLite3-ERR:: Result is not an array (Count) !'; // this must not be used because it raise error with no results on count
				//--
				$num_count = 0;
				//--
			} //end if
			//--
			@$result->finalize(); // free result
			//--
		} else {
			//--
			$sqlite_error = 'SQLite3-ERR:: (Count): '.@$db->lastErrorMsg();
			//--
			$num_count = 0;
			//--
		} //end if else
		//--
		if(SmartEnvironment::ifDebug()) {
			//--
			SmartEnvironment::setDebugMsg('db', 'sqlite|total-queries', 1, '+');
			//--
			$time_end = (float) (microtime(true) - (float)$time_start);
			SmartEnvironment::setDebugMsg('db', 'sqlite|total-time', $time_end, '+');
			//--
			SmartEnvironment::setDebugMsg('db', 'sqlite|log', [
				'type' => 'count',
				'data' => 'COUNT :: '.$qtitle,
				'query' => $query,
				'rows' => $num_count,
				'time' => Smart::format_number_dec($time_end, 9, '.', ''),
				'connection' => (string) self::get_connection_id($db)
			]);
			//--
		} //end if
		//--
		if((string)$sqlite_error !== '') {
			self::error($db, 'COUNT-DATA', (string)$sqlite_error, (string)$query, $qparams);
			return 0;
		} //end if
		//--
		return (int) Smart::format_number_int($num_count, '+'); // be sure is 0 or greater
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	public static function read_data($db, ?string $query, array|null|string $qparams='', ?string $qtitle='') : array {
		//--
		self::check_connection($db);
		//--
		if((string)trim((string)$query) === '') {
			self::error($db, 'READ-DATA', 'Query string is Empty', (string)$query, $qparams);
			return [];
		} //end if
		//--
		if(SmartEnvironment::ifDebug()) {
			$time_start = microtime(true);
		} //end if
		//--
		if(is_array($qparams)) {
			$query = (string) self::prepare_param_query($db, (string)$query, (array)$qparams);
		} //end if
		//--
		$result = @$db->query($query);
		//--
		$number_of_rows = 0;
		$number_of_fields = 0;
		//--
		if($result) {
			//--
			$sqlite_error = '';
			//--
			$arr_data = array();
			//--
			while($res = @$result->fetchArray(SQLITE3_NUM)) {
				//--
				if(is_array($res)) {
					//--
					$number_of_rows++;
					$number_of_fields = 0;
					//--
					$arrsize = (int) Smart::array_size($res);
					//--
					for($i=0; $i<$arrsize; $i++) {
						//--
						$number_of_fields++;
						//--
						if($res[$i] === null) {
							$arr_data[] = null; // preserve null
						} else {
							$arr_data[] = (string) $res[$i]; // force string
						} //end if else
						//--
					} //end for
					//--
				} else {
					//--
					$sqlite_error = 'SQLite3-ERR:: Result is not an array (Read) !';
					//--
					break;
					//--
				} //end if else
				//--
			} //end while
			//--
			@$result->finalize(); // free result
			//--
		} else {
			//--
			$sqlite_error = 'SQLite3-ERR:: (Read): '.@$db->lastErrorMsg();
			//--
			$arr_data = array();
			//--
		} //end if
		//--
		if(SmartEnvironment::ifDebug()) {
			//--
			SmartEnvironment::setDebugMsg('db', 'sqlite|total-queries', 1, '+');
			//--
			$time_end = (float) (microtime(true) - (float)$time_start);
			SmartEnvironment::setDebugMsg('db', 'sqlite|total-time', $time_end, '+');
			//--
			SmartEnvironment::setDebugMsg('db', 'sqlite|log', [
				'type' => 'read',
				'data' => 'READ [NON-ASSOCIATIVE] :: '.$qtitle,
				'query' => $query,
				'rows' => $number_of_rows,
				'time' => Smart::format_number_dec($time_end, 9, '.', ''),
				'connection' => (string) self::get_connection_id($db)
			]);
			//--
		} //end if
		//--
		if((string)$sqlite_error !== '') {
			self::error($db, 'READ-DATA', (string)$sqlite_error, (string)$query, $qparams);
			return [];
		} //end if
		//--
		return (array) $arr_data;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	public static function read_adata($db, ?string $query, array|null|string $qparams='', ?string $qtitle='') : array {
		//--
		self::check_connection($db);
		//--
		if((string)trim((string)$query) === '') {
			self::error($db, 'READ-aDATA', 'Query string is Empty', (string)$query, $qparams);
			return [];
		} //end if
		//--
		if(SmartEnvironment::ifDebug()) {
			$time_start = microtime(true);
		} //end if
		//--
		if(is_array($qparams)) {
			$query = (string) self::prepare_param_query($db, (string)$query, (array)$qparams);
		} //end if
		//--
		$result = @$db->query($query);
		//--
		$number_of_rows = 0;
		$number_of_fields = 0;
		//--
		if($result) {
			//--
			$sqlite_error = '';
			//--
			$arr_data = array();
			//--
			while($res = @$result->fetchArray(SQLITE3_ASSOC)) {
				//--
				if(is_array($res)) {
					//--
					$number_of_rows++;
					$number_of_fields = 0;
					//--
					$tmp_datarow = array();
					//--
					foreach($res as $key => $val) {
						//--
						$number_of_fields++;
						//--
						if($val === null) {
							$tmp_datarow[(string)$key] = null; // preserve null
						} else {
							$tmp_datarow[(string)$key] = (string) $val; // force string
						} //end if else
						//--
					} //end foreach
					//--
					$arr_data[] = (array) $tmp_datarow;
					//--
					$tmp_datarow = array();
					//--
				} else {
					//--
					$sqlite_error = 'SQLite3-ERR:: Result is not an array (aRead) !';
					//--
					break;
					//--
				} //end if else
				//--
			} //end while
			//--
			@$result->finalize(); // free result
			//--
		} else {
			//--
			$sqlite_error = 'SQLite3-ERR:: (aRead): '.@$db->lastErrorMsg();
			//--
			$arr_data = array();
			//--
		} //end if
		//--
		if(SmartEnvironment::ifDebug()) {
			//--
			SmartEnvironment::setDebugMsg('db', 'sqlite|total-queries', 1, '+');
			//--
			$time_end = (float) (microtime(true) - (float)$time_start);
			SmartEnvironment::setDebugMsg('db', 'sqlite|total-time', $time_end, '+');
			//--
			SmartEnvironment::setDebugMsg('db', 'sqlite|log', [
				'type' => 'read',
				'data' => 'aREAD [ASSOCIATIVE] :: '.$qtitle,
				'query' => $query,
				'rows' => $number_of_rows,
				'time' => Smart::format_number_dec($time_end, 9, '.', ''),
				'connection' => (string) self::get_connection_id($db)
			]);
			//--
		} //end if
		//--
		if((string)$sqlite_error !== '') {
			self::error($db, 'READ-aDATA', (string)$sqlite_error, (string)$query, $qparams);
			return [];
		} //end if
		//--
		return (array) $arr_data;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	// CAN BE USED JUST WITH ONE ROW !!!
	public static function read_asdata($db, ?string $query, array|null|string $qparams='', ?string $qtitle='') : array {
		//--
		self::check_connection($db);
		//--
		if((string)trim((string)$query) === '') {
			self::error($db, 'READ-asDATA', 'Query string is Empty', (string)$query, $qparams);
			return [];
		} //end if
		//--
		if(SmartEnvironment::ifDebug()) {
			$time_start = microtime(true);
		} //end if
		//--
		if(is_array($qparams)) {
			$query = (string) self::prepare_param_query($db, (string)$query, (array)$qparams);
		} //end if
		//--
		$result = @$db->query($query);
		//--
		$number_of_rows = 0;
		$number_of_fields = 0;
		//--
		if($result) {
			//--
			$sqlite_error = '';
			//--
			$arr_data = [];
			//--
			while($res = @$result->fetchArray(SQLITE3_ASSOC)) {
				//--
				if(is_array($res)) {
					//--
					$number_of_rows++;
					$number_of_fields = 0;
					//--
					foreach($res as $key => $val) {
						//--
						if(!isset($arr_data[$key])) {
							//--
							$number_of_fields++;
							//--
							if($val === null) {
								$arr_data[(string)$key] = null; // preserve null
							} else {
								$arr_data[(string)$key] = (string) $val; // force string
							} //end if else
							//--
						} else {
							//--
							$sqlite_error = 'SQLite3-ERR:: Result contains more than one row (asRead) !';
							//--
							$arr_data = [];
							//--
							break;
							//--
						} //end if else
						//--
					} //end foreach
					//--
				} else {
					//--
					$sqlite_error = 'SQLite3-ERR:: Result is not an array (asRead) !';
					//--
					$arr_data = [];
					//--
					break;
					//--
				} //end if else
				//--
			} //end while
			//--
			@$result->finalize(); // free result
			//--
		} else {
			//--
			$sqlite_error = 'SQLite3-ERR:: (asRead): '.@$db->lastErrorMsg();
			//--
			$arr_data = [];
			//--
		} //end if else
		//--
		if((int)$number_of_rows > 1) { // can be zero
			//--
			$sqlite_error = 'SQLite3-ERR:: Result must contain only one row (asRead) !';
			//--
			$arr_data = [];
			//--
		} //end if
		//--
		if(SmartEnvironment::ifDebug()) {
			//--
			SmartEnvironment::setDebugMsg('db', 'sqlite|total-queries', 1, '+');
			//--
			$time_end = (float) (microtime(true) - (float)$time_start);
			SmartEnvironment::setDebugMsg('db', 'sqlite|total-time', $time_end, '+');
			//--
			SmartEnvironment::setDebugMsg('db', 'sqlite|log', [
				'type' => 'read',
				'data' => 'asREAD [SINGLE-ROW-ASSOCIATIVE] :: '.$qtitle,
				'query' => $query,
				'rows' => $number_of_rows,
				'time' => Smart::format_number_dec($time_end, 9, '.', ''),
				'connection' => (string) self::get_connection_id($db)
			]);
			//--
		} //end if
		//--
		if((string)$sqlite_error !== '') {
			self::error($db, 'READ-asDATA', (string)$sqlite_error, (string)$query, $qparams);
			return [];
		} //end if
		//--
		return (array) $arr_data;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	public static function write_data($db, ?string $query, array|null|string $qparams='', ?string $qtitle='') : array {
		//--
		self::check_connection($db);
		//--
		if((string)trim((string)$query) === '') {
			self::error($db, 'WRITE-DATA', 'Query string is Empty', (string)$query, $qparams);
			return [ 'erroremptyquerystring: '.'Query string is Empty', 0, null ];
		} //end if
		//--
		if(SmartEnvironment::ifDebug()) {
			$time_start = microtime(true);
		} //end if
		//--
		if(is_array($qparams)) {
			$query = (string) self::prepare_param_query($db, (string)$query, (array)$qparams);
		} //end if
		//--
		$result = @$db->exec($query);
		//--
		if($result) {
			$affected_rows = (int) @$db->changes();
			// free result is not available for exec, but just for query
			$sqlite_error = '';
		} else {
			$affected_rows = 0;
			$sqlite_error = 'SQLite3-ERR:: '.@$db->lastErrorMsg();
		} //end if
		//--
		if(SmartEnvironment::ifDebug()) {
			//--
			SmartEnvironment::setDebugMsg('db', 'sqlite|total-queries', 1, '+');
			//--
			$time_end = (float) (microtime(true) - (float)$time_start);
			SmartEnvironment::setDebugMsg('db', 'sqlite|total-time', $time_end, '+');
			//--
			if(
				(stripos((string)trim((string)$query), 'BEGIN') === 0) OR
				(stripos((string)trim((string)$query), 'COMMIT') === 0) OR
				(stripos((string)trim((string)$query), 'ROLLBACK') === 0)
			) {
				SmartEnvironment::setDebugMsg('db', 'sqlite|log', [
					'type' => 'transaction',
					'data' => 'TRANSACTION :: '.$qtitle,
					'query' => $query,
					'time' => Smart::format_number_dec($time_end, 9, '.', ''),
					'connection' => (string) self::get_connection_id($db)
				]);
			} elseif(
				(stripos((string)trim((string)$query), 'TRUNCATE ') === 0) OR
				(stripos((string)trim((string)$query), 'DROP ') === 0) OR
				(stripos((string)trim((string)$query), 'CREATE ') === 0) OR
				(stripos((string)trim((string)$query), 'ALTER ') === 0) OR
				(stripos((string)trim((string)$query), 'EXPLAIN ') === 0) OR
				(stripos((string)trim((string)$query), 'VACUUM') === 0)
			) {
				SmartEnvironment::setDebugMsg('db', 'sqlite|log', [
					'type' => 'special',
					'data' => 'COMMAND :: '.$qtitle,
					'query' => $query,
					'rows' => $affected_rows,
					'time' => Smart::format_number_dec($time_end, 9, '.', ''),
					'connection' => (string) self::get_connection_id($db)
				]);
			} else {
				SmartEnvironment::setDebugMsg('db', 'sqlite|log', [
					'type' => 'write',
					'data' => 'WRITE :: '.$qtitle,
					'query' => $query,
					'rows' => $affected_rows,
					'time' => Smart::format_number_dec($time_end, 9, '.', ''),
					'connection' => (string) self::get_connection_id($db)
				]);
			} //end if else
			//--
		} //end if
		//--
		$last_insert_id = null;
		//--
		if((string)$sqlite_error !== '') {
			$message = 'errorsqlwriteoperation: '.$sqlite_error;
			self::error($db, 'WRITE-DATA', (string)$sqlite_error, (string)$query, $qparams);
			return [ (string)$message, 0, null ];
		} else {
			$last_insert_id = (string) @$db->lastInsertRowID();
			$message = 'oksqlwriteoperation';
		} //end if
		//--
		return [ (string)$message, (int)Smart::format_number_int($affected_rows, '+'), $last_insert_id ];
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	// IMPORTANT: in SQLite when using this to escape a LIKE expression it must be followed by ESCAPE keyword to indicate the escaping character used
	public static function quote_likes(?string $y_string) : string {
		//--
		if((string)$y_string === '') {
			return '';
		} //end if
		//--
		return (string) str_replace(['\\', '_', '%'], ['\\\\', '\\_', '\\%'], (string)$y_string); // escape for LIKE: extra special escape: \ = \\ ; _ = \_ ; % = \%
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	public static function likes_escaper() : string {
		//--
		return '\\'; // return the escaper character for likes syntax: \ ; this is intended to be used with the ESCAPE keyword that must follow a LIKE escaped syntax
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	// IMPORTANT: in SQLite when using this to escape a LIKE expression it must be followed by ESCAPE keyword to indicate the escaping character used
	// Ex SQL: SELECT * FROM table1 WHERE name LIKE '%a\_b' ESCAPE '\'
	// Ex: PHP self::read_(a|as)data($db, 'SELECT * FROM table1 WHERE name LIKE \'%'.self::escape_str($db, 'a_b', 'likes').'\' ESCAPE \''.self::likes_escaper().'\'');
	public static function escape_str($db, ?string $y_string, ?string $y_mode='') : string {
		//--
		self::check_connection($db);
		//--
		if((string)$y_string === '') {
			return '';
		} //end if
		//--
		$y_string = (string) SmartUnicode::fix_charset((string)$y_string); // Fix
		$y_mode = (string) trim((string)strtolower((string)$y_mode));
		//--
		if((string)$y_mode === 'likes') { // escape for LIKE / ILIKE / SIMILAR: extra special escape: \ = \\ ; _ = \_ ; % = \%
			$y_string = (string) self::quote_likes((string)$y_string);
		} //end if
		//--
		$y_string = (string) @$db->escapeString((string)$y_string);
		//--
		return (string) $y_string;
		//--
	} // END FUNCTION
	//======================================================


	//======================================================
	public static function json_encode($y_mixed_content, int $y_depth=512) : string {
		//-- {{{SYNC-JSON-DEFAULT-AND-MAX-DEPTH}}}
		if((int)$y_depth <= 0) {
			$y_depth = 512; // default
		} elseif((int)$y_depth > 1024) {
			$y_depth = 1024; // max
		} //end if
		//--
		$json = (string) @json_encode($y_mixed_content, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE, (int)$y_depth); // {{{SYNC-JSON-DEFAULT-AND-MAX-DEPTH}}} ; Fix: must return a string ; depth was added in PHP 5.5 only !
		if((string)$json === '') {
			Smart::log_warning('Invalid Encoded Json in '.__METHOD__.'() for input: '.print_r($y_mixed_content,1)); // this should not happen except if PHP's json encode fails !!!
			$json = '[]'; // FIX: to make compatible with PostgreSQL JSON/JSON-B fields that cannot be empty, consider empty array
		} //end if
		//--
		return (string) $json;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	public static function prepare_statement($db, ?array $arrdata, ?string $mode) : string {

		// version: 20260120

		//--
		$mode = (string) strtolower((string)trim((string)$mode));
		//--
		switch((string)$mode) {
			//-- associative array
			case 'insert':
				$mode = 'insert';
				break;
			case 'update':
				$mode = 'update';
				break;
			//-- non-associative array
			case 'in-select':
				$mode = 'in-select';
				break;
			//-- invalid
			default:
				self::error($db, 'PREPARE-STATEMENT', 'Invalid Mode', '', (string)$mode);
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
			self::error($db, 'PREPARE-STATEMENT', 'The data to prepare array is Empty !');
			return '';
		} //end if
		//--
		foreach($arrdata as $key => $val) {
			//-- check for SQL INJECTION
			$key = (string) trim((string)str_replace(array('`', "'", '"'), array('', '', ''), (string)$key));
			//-- except in-select, do not allow invalid keys as they represent the field names ; valid fields must contain only the following chars [A..Z][a..z][0..9][_]
			if((string)$mode === 'in-select') { // in-select
				$key = (int) $key; // force int keys
			} elseif(!self::validate_table_and_fields_names((string)$key)) { // no unicode modifier
				self::error($db, 'PREPARE-STATEMENT', 'Invalid KEY', '', (string)$key);
				return '';
			} //end if
			//--
			$val_x = ''; // reset
			//--
			if(is_array($val)) { // array (this is a special case, and always escape data)
				//--
				$val_x = (string) "'".self::escape_str($db, (string)Smart::array_to_list((array)$val))."'"; // array values will be converted to: <val1>, <val2>, ...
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
			} elseif(SmartValidator::validate_numeric_integer_or_decimal_values((string)$val, true) === true) { // number, check if safe to pass as numeric ; {{{SYNC-DETECT-PURE-NUMERIC-INT-OR-DECIMAL-VALUES}}}
				//--
				$val_x = (string) trim((string)$val); // not escaped, it is safe: numeric and can contain just 0-9 - .
				//--
			} else { // string or other cases
				//--
				$val_x = (string) "'".self::escape_str($db, (string)$val)."'";
				//--
			} //end if else
			//--
			if((string)$mode === 'in-select') { // in-select
				$tmp_query_w .= $val_x.',';
			} elseif((string)$mode === 'update') { // update
				$tmp_query_x .= '`'.$key.'`'.'='.$val_x.','; // no field escaping
			} else { // insert
				$tmp_query_y .= '`'.$key.'`'.','; // no field escaping
				$tmp_query_z .= $val_x.',';
			} //end if else
			//--
		} //end foreach
		//--

		//-- eliminate last comma
		if((string)$mode === 'in-select') { // in-select
			$tmp_query_w = rtrim($tmp_query_w, ' ,');
		} elseif((string)$mode === 'update') { // update
			$tmp_query_x = rtrim($tmp_query_x, ' ,');
		} else { // insert
			$tmp_query_y = rtrim($tmp_query_y, ' ,');
			$tmp_query_z = rtrim($tmp_query_z, ' ,');
		} //end if else
		//--

		//--
		if((string)$mode === 'in-select') { // in-select
			$tmp_query = ' IN ('.$tmp_query_w.') ';
		} elseif((string)$mode === 'update') { // update
			$tmp_query = ' SET '.$tmp_query_x.' ';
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
	 * Create Escaped SQL Statements from Parameters and Array of Data by replacing ? (question marks)
	 * This can be used for a full SQL statement or just for a part.
	 * The statement must not contain any Single Quotes to prevent SQL injections which are unpredictable if mixing several statements at once !
	 *
	 * @param STRING $query							:: SQL Statement to process like '   WHERE (id = ?)'
	 * @param ARRAY $arrdata 						:: The non-associative array as of: $arr=array('a');
	 * @return STRING								:: The SQL processed (partial/full) Statement
	 */
	public static function prepare_param_query($db, ?string $query, ?array $replacements_arr) : string { // {{{SYNC-SQL-PARAM-QUERY}}}
		//-- version: 20260120
		if((string)trim((string)$query) === '') {
			self::error($db, 'PREPARE-PARAM-QUERY', 'Query is empty !', (string)$query, $replacements_arr);
			return ''; // empty query not allowed
		} //end if
		//--
		if((int)Smart::array_size($replacements_arr) <= 0) { // this must be a separate check than if is array ; if there are no replacements return the plain / unchanged query (as below) like it would not contain ?
			// NO ERROR: do not check if array or array size is > 0 ; can be used for debugging
			return (string) $query; // this situation is important for a query like: SELECT * FROM table WHERE (json_field::jsonb ? 1) and if it would have no
		} //end if
		//--
		$out_query = '';
		//--
		if(strpos((string)$query, '?') !== false) {
			//--
			if(strpos($query, "'") !== false) { // do this check only if contains ? ... this must be avoided as below will be exploded by ? thus if a ? is inside '' this is a problem ...
				self::error($db, 'PREPARE-PARAM-QUERY', 'Query used for prepare with params in '.__FUNCTION__.'() cannot contain single quotes to prevent possible SQL injections which can produce unpredictable results !', (string)$query, $replacements_arr);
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
				if($i < ($expr_count - 1)) {
					//--
					if(!array_key_exists((string)$i, $replacements_arr)) {
						self::error($db, 'PREPARE-PARAM-QUERY', 'Invalid Replacements Array Size ; Key='.$i, (string)$query, $replacements_arr);
						return ''; // array key does not exists in replacements
						break;
					} //end if
					//--
					if(SmartValidator::validate_numeric_integer_or_decimal_values((string)$replacements_arr[$i], true) === true) { // number, check if safe to pass as numeric ; {{{SYNC-DETECT-PURE-NUMERIC-INT-OR-DECIMAL-VALUES}}}
						$out_query .= (string) trim((string)$replacements_arr[$i]); // not escaped, it is safe: numeric and can contain just 0-9 - .
					} else {
						$out_query .= "'".self::escape_str($db, (string)$replacements_arr[$i])."'";
					} //end if else
					//--
				} //end if
				//--
			} //end for
			//--
		} else {
			//--
			$out_query = (string) $query; // query contains no ? ... return it unchanged
			//--
		} //end if else
		//--
		return (string) $out_query;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	public static function new_safe_id($db, ?string $y_mode, ?string $y_id_field, ?string $y_table_name, bool $y_raise_err=true) : string {
		//--
		if(!self::validate_table_and_fields_names((string)$y_table_name)) {
			self::error($db, 'NEW-SAFE-ID', 'Get New Safe ID', 'Invalid Table Name', (string)$y_table_name);
			return '';
		} //end if
		//--
		if(!self::validate_table_and_fields_names((string)$y_id_field)) {
			self::error($db, 'NEW-SAFE-ID', 'Get New Safe ID', 'Invalid Field Name', (string)$y_id_field.' / [Table='.$y_table_name.']');
			return '';
		} //end if
		//--
		$tmp_result = 'NO-ID-INIT'; //init (must be not empty)
		$counter = 0; // default is zero
		//--
		while((string)$tmp_result !== '') { // while we cannot find an unused ID
			//--
			$counter += 1;
			//--
			if((int)$counter > 5000) { // loop to max 5000
				if($y_raise_err !== false) {
					self::error($db, 'NEW-SAFE-ID', 'Get New Safe ID', 'Could Not Assign a Unique ID', '(timeout / 5000 cycles) ... try again !');
				} //end if
				return '';
			} //end if
			//--
			if((int)((int)$counter % 1000) === 0) { // for sqlite lower timings, no 500
				sleep(1);
			} //end if
			//--
			$new_id = 'NO-ID-ALGO';
			switch((string)$y_mode) {
				// IMPORTANT: SQlite is not cross-platform safe for case sensitive UUIDs such as base62 ...
				case 'uid34': // for cluster, this should be safe enough !!
					$new_id = (string) Smart::uuid_34();
					break;
				case 'uid32': // this should be safe enough !!
					$new_id = (string) Smart::uuid_32();
					break;
				case 'uid12seq': // ! sequences are not safe without a second registry allocation table as the chance to generate the same ID in the same time moment is just 1 in 999 per server in a cluster
					$new_id = (string) Smart::uuid_12_seq();
					break;
				case 'uid10seq': // ! sequences are not safe without a second registry allocation table as the chance to generate the same ID in the same time moment is just 1 in 999
					$new_id = (string) Smart::uuid_10_seq();
					break;
				case 'uid10num':
					$new_id = (string) Smart::uuid_10_num();
					break;
				case 'uid10str':
				default:
					$new_id = (string) Smart::uuid_10_str();
			} //end switch
			//--
			$result_arr = array();
			//--
			$result_arr = self::read_data($db, 'SELECT `'.$y_id_field.'` FROM `'.$y_table_name.'` WHERE (`'.$y_id_field.'` = \''.self::escape_str($db, (string)$new_id).'\') LIMIT 1 OFFSET 0');
			//--
			$tmp_result = '';
			if(array_key_exists(0, $result_arr)) {
				$tmp_result = (string) trim((string)$result_arr[0]);
			} //end if
			$result_arr = array();
			//--
		} //end while
		//--
		return (string) $new_id;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	public static function create_table($db, ?string $table_name, ?string $table_schema, ?array $table_indexes=[]) : bool {
		//-- samples
		// $table_indexes = '';
		// $table_indexes = 'date_time ASC, status_delete, status_read';
		// $table_indexes = [ 'my_table_col1_idx' => 'col1', 'my_table_idx_uidls' => 'date_time ASC, status_delete, status_read', 'my_table_unq_idx' => [ 'mode' => 'unique', 'index' => 'id DESC' ] ];
		//--
		self::check_connection($db);
		//-- check names
		$table_name = (string) $table_name;
		if(!self::validate_table_and_fields_names((string)$table_name)) {
			self::error($db, 'CREATE TABLE', 'Create Table: `'.$table_name.'`', 'Invalid Table Name');
			return false;
		} //end if
		if((string)trim((string)$table_schema) === '') {
			self::error($db, 'CREATE TABLE', 'Create Table: `'.$table_name.'`', 'Schema is Empty');
			return false;
		} //end if
		//-- check if table exists
		if(self::check_if_table_exists($db, (string)$table_name) === 1) { // if test failed means table is not available
			return true;
		} //end if
		//-- the create table query
		$tbl_query = "CREATE TABLE IF NOT EXISTS {$table_name} (\n{$table_schema}\n);";
		//--
		$idx_query = '';
		//--
		if((int)Smart::array_size($table_indexes) > 0) {
			foreach($table_indexes as $key => $val) {
				if(!self::validate_table_and_fields_names((string)$key)) {
					self::error($db, 'CREATE TABLE', 'Create Table: '.$table_name, 'Invalid Index Name', (string)$key);
					return false;
				} //end if
				if(is_array($val)) {
					$iMode = (string) strtoupper((string)trim((string)strval($val['mode']  ?? null))); // can be empty or `UNIQUE`
					$iIdx  = (string) trim((string)strval($val['index'] ?? null)); // cannot be empty !
					if(
						(
							((string)$iMode === '')
							OR
							((string)$iMode === 'UNIQUE')
						)
						AND
						((string)$iIdx !== '') // can be: 'column1' | | '`column3` ASC' | '`column3` ASC, `column4` DESC'
					) {
						$idx_query .= ' CREATE '.$iMode.' INDEX IF NOT EXISTS \''.(string)$key.'\' ON `'.(string)$table_name.'` ('.$iIdx.');';
					} else {
						self::error($db, 'CREATE TABLE', 'Create Table: '.$table_name, 'Invalid Index Definition', (string)$key);
						return false;
					} //end if
				} else {
					$idx_query .= ' CREATE INDEX IF NOT EXISTS \''.(string)$key.'\' ON `'.(string)$table_name.'` ('.strval($val).');';
				} //end if else
			} //end foreach
		} //end if
		//--
		self::write_data($db, (string)$tbl_query.$idx_query); // this will die with message if query have errors ; nothing to return
		//--
		return true;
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
	private static function get_connection_id($db) : string {
		//--
		$out = (string) self::INVALID_CONN;
		//--
		self::check_connection($db);
		//--
		try { // if DB is very busy this may fail, thus needs a try/catch
			//--
			$arr = (array) @$db->query('PRAGMA database_list')->fetchArray(SQLITE3_ASSOC);
			//--
		} catch (Exception $e) {
			//--
			Smart::log_warning('WARNING: '.__METHOD__.' # Failed to Get Connection ID: '.$e->getMessage());
			//--
		} //end try catch
		//--
		if((int)Smart::array_size($arr) > 0) {
			if(((string)$arr['seq'] === '0') AND ((string)$arr['name'] === 'main') AND ((string)$arr['file'] !== '')) {
				$out = (string) $arr['file'];
			} //end if
		} //end if
		//--
		return (string) $out;
		//--
	} //END FUNCTION
	//======================================================


	//======================================================
	/**
	 * Displays the SQLite Errors and HALT EXECUTION (This have to be a FATAL ERROR as it occur when a FATAL SQLite ERROR happens or when a Query Syntax is malformed)
	 * PRIVATE
	 *
	 * @return :: HALT EXECUTION WITH ERROR MESSAGE
	 *
	 */
	private static function error($db, ?string $y_area, ?string $y_error_message, ?string $y_query='', array|null|string $y_params_or_title='') : void {
		//--
		if(!($db instanceof SQLite3)) {
			$the_conn = (string) strval($db);
		} else {
			$the_conn = (string) self::get_connection_id($db);
		} //end if else
		//--
		if(defined('SMART_SOFTWARE_SQLDB_FATAL_ERR') AND (SMART_SOFTWARE_SQLDB_FATAL_ERR === false)) {
			throw new Exception('#SQLITE-DB@'.$the_conn.'# :: Q# // SQLite Client :: EXCEPTION :: '.$y_area."\n".$y_error_message);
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
				'SQLite Client',
				'SQLite',
				'Embedded',
				'SQL/DB',
				(string) SMART_FRAMEWORK_LIB_PATH.'img/sqlite-logo.svg', // from: 'lib/framework/'
				(int)    $width, // width
				(string) $the_area, // area
				(string) $the_error_message, // err msg
				(string) $the_params, // title or params
				(string) $the_query_info // sql statement
			);
		} //end if
		//--
		Smart::raise_error(
			'#SQLITE-DB@'.$the_conn.' :: Q# // SQLite Client :: ERROR :: '.$y_area."\n".'*** Error-Message: '.$y_error_message."\n".'*** Params / Title:'."\n".print_r($y_params_or_title,1)."\n".'*** Query:'."\n".$y_query,
			$out, // msg to display
			true // is html
		);
		die(''); // just in case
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
 * Class: SmartSQliteFunctions - provides extended functionalities for SQLite supplied via PHP
 *
 * Tested and Stable on SQLite versions: 3.x
 *
 * THIS CLASS IS FOR PRIVATE USE ONLY (used in both: SmartSQliteDb and SmartSQliteUtilDb)
 * @access 		private
 * @internal
 *
 * @usage 		static object: Class::method() - This class provides only STATIC methods
 *
 * @depends 	classes: Smart, SmartUnicode
 * @version 	v.20260807
 * @package 	Application:Plugins:Database:SQLite
 *
 */
final class SmartSQliteFunctions {

	// ::


	public static function time() : int {
		//--
		return (int) time();
		//--
	} //END FUNCTION


	public static function date(?string $format='Y-m-d H:i:s', null|string|int $timestamp=null) : string {
		//--
		if($timestamp === null) {
			$timestamp = (int) time();
		} //end if
		//--
		return (string) date((string)$format, (int)intval($timestamp));
		//--
	} //END FUNCTION


	public static function date_diff(?string $date_start, ?string $date_end) : int { // return date diff in days
		//--
		return (int) Smart::floor_number(((int)@strtotime((string)$date_start) - (int)@strtotime((string)$date_end)) / (3600 * 24));
		//--
	} //END FUNCTION


	public static function period_diff(?string $date_start, ?string $date_end) : int { // return date period diff in months
		//--
		$date_start = (string) date('Y-m-d', @strtotime((string)$date_start));
		$date_end   = (string) date('Y-m-d', @strtotime((string)$date_end));
		//--
		$datetime_start = new DateTime((string)$date_start);
		$datetime_end 	= new DateTime((string)$date_end);
		$diff = $datetime_start->diff($datetime_end);
		//--
		return (int) (intval($diff->format('%y')) * 12 + intval($diff->format('%m')));
		//--
	} //END FUNCTION


	public static function strtotime(?string $str) : int {
		//--
		$time = (int) strtotime((string)$str);
		if($time < 0) {
			$time = 0;
		} //end if
		//--
		return (int) $time;
		//--
	} //END FUNCTION


	public static function utf8_enc(?string $str) : string {
		//--
		return (string) SmartUnicode::utf8_enc((string)$str);
		//--
	} //END FUNCTION


	public static function utf8_dec(?string $str) : string {
		//--
		return (string) SmartUnicode::utf8_dec((string)$str);
		//--
	} //END FUNCTION


	public static function urlencode(?string $str) : string {
		//--
		return (string) urlencode((string)$str);
		//--
	} //END FUNCTION


	public static function urldecode(?string $str) : string {
		//--
		return (string) urldecode((string)$str);
		//--
	} //END FUNCTION


	public static function rawurlencode(?string $str) : string {
		//--
		return (string) rawurlencode((string)$str);
		//--
	} //END FUNCTION


	public static function rawurldecode(?string $str) : string {
		//--
		return (string) rawurldecode((string)$str);
		//--
	} //END FUNCTION


	public static function base64_encode(?string $str) : string {
		//--
		return (string) Smart::b64_enc((string)$str);
		//--
	} //END FUNCTION


	public static function base64_decode(?string $str) : string {
		//--
		return (string) Smart::b64_dec((string)$str);
		//--
	} //END FUNCTION


	public static function bin2hex(?string $str) : string {
		//--
		return (string) bin2hex((string)$str);
		//--
	} //END FUNCTION


	public static function hex2bin(?string $str) : string {
		//--
		return (string) hex2bin((string)$str);
		//--
	} //END FUNCTION


	public static function crc32b(?string $str) : string {
		//--
		return (string) SmartHashCrypto::crc32b((string)$str);
		//--
	} //END FUNCTION


	public static function md5(?string $str) : string {
		//--
		return (string) SmartHashCrypto::md5((string)$str);
		//--
	} //END FUNCTION


	public static function sha1(?string $str) : string {
		//--
		return (string) SmartHashCrypto::sha1((string)$str);
		//--
	} //END FUNCTION

	public static function sha224(?string $str) : string {
		//--
		return (string) SmartHashCrypto::sha224((string)$str);
		//--
	} //END FUNCTION


	public static function sha256(?string $str) : string {
		//--
		return (string) SmartHashCrypto::sha256((string)$str);
		//--
	} //END FUNCTION


	public static function sha384(?string $str) : string {
		//--
		return (string) SmartHashCrypto::sha384((string)$str);
		//--
	} //END FUNCTION


	public static function sha512(?string $str) : string {
		//--
		return (string) SmartHashCrypto::sha512((string)$str);
		//--
	} //END FUNCTION


	public static function sh3a224(?string $str) : string {
		//--
		return (string) SmartHashCrypto::sh3a224((string)$str);
		//--
	} //END FUNCTION


	public static function sh3a256(?string $str) : string {
		//--
		return (string) SmartHashCrypto::sh3a256((string)$str);
		//--
	} //END FUNCTION


	public static function sh3a384(?string $str) : string {
		//--
		return (string) SmartHashCrypto::sh3a384((string)$str);
		//--
	} //END FUNCTION


	public static function sh3a512(?string $str) : string {
		//--
		return (string) SmartHashCrypto::sh3a512((string)$str);
		//--
	} //END FUNCTION


	public static function strlen(?string $str) : int {
		//--
		return (int) strlen((string)$str);
		//--
	} //END FUNCTION


	public static function charlen(?string $str) : int {
		//--
		return (int) SmartUnicode::str_len((string)$str);
		//--
	} //END FUNCTION


	public static function str_wordcount(?string $str) : int {
		//--
		return (int) SmartUnicode::str_wordcount((string)$str);
		//--
	} //END FUNCTION


	public static function strip_tags(?string $str, ?string $allowable_tags='') : string {
		//--
		if((string)$str === '') {
			return '';
		} //end if
		//--
		$allowable_tags = (string) trim((string)$allowable_tags);
		//--
		if((string)$allowable_tags !== '') {
			$str = (string) strip_tags((string)$str, (string)$allowable_tags);
		} else {
			$str = (string) strip_tags((string)$str);
		} //end if else
		return (string) $str;
		//--
	} //END FUNCTION


	public static function striptags(?string $str) : string {
		//--
		return (string) Smart::stripTags((string)$str);
		//--
	} //END FUNCTION


	public static function deaccent_str(?string $str) : string {
		//--
		return (string) SmartUnicode::deaccent_str($str);
		//--
	} //END FUNCTION


	// SQLite does not have BOOLEAN, so map to INT 0/1
	public static function json_arr_contains(?string $json, ?string $val) : int {
		//--
		$arr = Smart::json_decode((string)$json);
		if(!is_array($arr)) {
			return 0; // false (as int)
		} //end if
		if((int)Smart::array_type_test($arr) !== 1) { // expects non-associative array
			return 0; // false (as int)
		} //end if
		//--
		return (int) in_array((string)$val, (array)$arr); // true/false (as int)
		//--
	} //END FUNCTION


	// SQLite does not have BOOLEAN, so map to INT 0/1
	public static function json_obj_contains(?string $json, ?string $key, ?string $val) : int {
		//--
		$key = (string) trim((string)$key);
		if((string)$key === '') {
			return 0; // false (as int)
		} //end if
		//--
		$arr = Smart::json_decode((string)$json);
		if(!is_array($arr)) {
			return 0; // false (as int)
		} //end if
		if((int)Smart::array_type_test($arr) !== 2) { // expects associative array
			return 0; // false (as int)
		} //end if
		//--
		$exists = false;
		foreach($arr as $k => $v) {
			if((string)$k === (string)$key) {
				if((string)strval($v) === (string)$val) {
					$exists = true;
					break;
				} //end if
			} //end if
		} //end foreach
		//--
		return (int) $exists; // true/false (as int)
		//--
	} //END FUNCTION


	public static function json_arr_delete(?string $json, ?string $val) : string {
		//--
		$arr = Smart::json_decode((string)$json);
		if(!is_array($arr)) {
			return '[]';
		} //end if
		if((int)Smart::array_type_test($arr) !== 1) { // expects non-associative array
			return '[]';
		} //end if
		//--
		$newarr = [];
		for($i=0; $i<(int)Smart::array_size($arr); $i++) {
			if((is_scalar($arr[$i])) OR (is_null($arr[$i]))) {
				if((string)strval($arr[$i]) !== (string)$val) {
					$newarr[] = $arr[$i]; // mixed: number or string (do not force string, to avoid change type)
				} //end if
			} //end if
		} //end for
		//--
		return (string) SmartSQliteUtilDb::json_encode((array)$newarr);
		//--
	} //END FUNCTION


	public static function json_obj_delete(?string $json, ?string $key, ?string $val) : string {
		//--
		$arr = Smart::json_decode((string)$json);
		if(!is_array($arr)) {
			return '[]';
		} //end if
		if((int)Smart::array_type_test($arr) !== 2) { // expects associative array
			return '[]';
		} //end if
		//--
		$newarr = [];
		foreach($arr as $k => $v) {
			if((string)$k === (string)$key) {
				if((is_scalar($v)) OR (is_null($v))) {
					if((string)strval($v) === (string)$val) {
						continue; // skip
					} //end if
				} //end if
			} //end if
			if((is_scalar($v)) OR (is_null($v))) {
				$newarr[(string)$k] = $v; // mixed: number or string (do not force string, to avoid change type)
			} //end if
		} //end foreach
		//--
		return (string) SmartSQliteUtilDb::json_encode((array)$newarr);
		//--
	} //END FUNCTION


	public static function json_arr_append(?string $json, ?string $jsval) {
		//--
		$arr = Smart::json_decode((string)$json);
		if(!is_array($arr)) {
			return '[]';
		} //end if
		if((int)Smart::array_type_test($arr) !== 1) { // expects non-associative array
			return '[]';
		} //end if
		//--
		$val = Smart::json_decode((string)$jsval);
		$jsval = ''; // free mem
		if((int)Smart::array_type_test($val) === 2) { // expects non-associative array or string
			return '[]';
		} //end if
		//--
		if(is_array($val)) {
			$newarr = (array) array_merge((array)$arr, (array)$val);
		} else {
			$newarr = (array) array_merge((array)$arr, [(string)$val]);
		} //end if else
		$arr = []; // free mem
		$newarr = (array) array_values((array)array_unique((array)$newarr));
		//--
		return (string) SmartSQliteUtilDb::json_encode((array)$newarr);
		//--
	} //END FUNCTION


	public static function json_obj_append(?string $json, ?string $jsval) : string {
		//--
		$arr = Smart::json_decode((string)$json);
		if(!is_array($arr)) {
			return '[]';
		} //end if
		if((int)Smart::array_type_test($arr) !== 2) { // expects associative array
			return '[]';
		} //end if
		//--
		$val = Smart::json_decode((string)$jsval);
		$jsval = ''; // free mem
		if((int)Smart::array_type_test($val) === 1) { // expects associative array or string
			return '[]';
		} //end if
		//--
		if(is_array($val)) {
			$newarr = (array) array_merge((array)$arr, (array)$val);
		} else {
			$newarr = (array) array_merge((array)$arr, [(string)$val]);
		} //end if else
		$arr = []; // free mem
		//--
		return (string) SmartSQliteUtilDb::json_encode((array)$newarr);
		//--
	} //END FUNCTION


} //END CLASS


//=====================================================================================
//===================================================================================== CLASS END
//=====================================================================================


//end of php code
