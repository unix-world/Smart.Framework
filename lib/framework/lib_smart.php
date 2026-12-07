<?php
// [LIB - Smart.Framework / Base]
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
// Smart-Framework - Base
// DEPENDS-PHP: 8.1 or later
// DEPENDS-EXT: PHP XML, PHP JSON
//======================================================

// [REGEX-SAFE-OK] ; [PHP8]

//================================================================
if((!function_exists('json_encode')) OR (!function_exists('json_decode')) OR (!defined('JSON_INVALID_UTF8_SUBSTITUTE'))) {
	@http_response_code(500);
	die('ERROR: The PHP JSON Extension with JSON_INVALID_UTF8_SUBSTITUTE support is required for the Smart.Framework / Base');
} //end if
if(!function_exists('hex2bin')) {
	@http_response_code(500);
	die('ERROR: The PHP hex2bin Function is required for Smart.Framework / Base');
} //end if
if(!function_exists('bin2hex')) {
	@http_response_code(500);
	die('ERROR: The PHP bin2hex Function is required for Smart.Framework / Base');
} //end if
//================================================================
if((!defined('SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH')) OR (!is_string(SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH))) {
	@http_response_code(500);
	die('The SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH was not set or is invalid (must be string) ...');
} //end if
//================================================================
// removed after dropping off PHP compatibility lower than PHP 8.1
//define('SMART_FRAMEWORK_PHP_HAVE_ARRAY_LIST', (bool)((version_compare((string)phpversion(), '8.1.0') >= 0) && function_exists('array_is_list')));
//================================================================
if(!defined('SMART_FRAMEWORK_CHMOD_DIRS')) {
	@http_response_code(500);
	die('A required INIT constant has not been defined: SMART_FRAMEWORK_CHMOD_DIRS');
} //end if
if(
	(!is_int(SMART_FRAMEWORK_CHMOD_DIRS)) OR
	(!in_array((string)str_pad((string)decoct(SMART_FRAMEWORK_CHMOD_DIRS), 4, '0', STR_PAD_LEFT), [ '0700', '0750', '0755', '0770', '0775', '0777' ]))
) {
	@http_response_code(500);
	die('Invalid INIT constant value for SMART_FRAMEWORK_CHMOD_DIRS: '.SMART_FRAMEWORK_CHMOD_DIRS.' (decimal) / '.str_pad((string)decoct(SMART_FRAMEWORK_CHMOD_DIRS), 4, '0', STR_PAD_LEFT).' (octal)');
} //end if
//--
if(!defined('SMART_FRAMEWORK_CHMOD_FILES')) {
	@http_response_code(500);
	die('A required INIT constant has not been defined: SMART_FRAMEWORK_CHMOD_FILES');
} //end if
if(
	(!is_int(SMART_FRAMEWORK_CHMOD_FILES)) OR
	(!in_array((string)str_pad((string)decoct(SMART_FRAMEWORK_CHMOD_FILES), 4, '0', STR_PAD_LEFT), [ '0600', '0640', '0644', '0660', '0664', '0666' ]))
) {
	@http_response_code(500);
	die('Invalid INIT constant value for SMART_FRAMEWORK_CHMOD_FILES: '.SMART_FRAMEWORK_CHMOD_FILES.' (decimal) / '.str_pad((string)decoct(SMART_FRAMEWORK_CHMOD_FILES), 4, '0', STR_PAD_LEFT).' (octal)');
} //end if
//--
if(!defined('SMART_FRAMEWORK_HTACCESS_NOEXECUTION')) {
	@http_response_code(500);
	die('A required INIT constant has not been defined: SMART_FRAMEWORK_HTACCESS_NOEXECUTION');
} //end if
if(!defined('SMART_FRAMEWORK_HTACCESS_FORBIDDEN')) {
	@http_response_code(500);
	die('A required INIT constant has not been defined: SMART_FRAMEWORK_HTACCESS_FORBIDDEN');
} //end if
if(!defined('SMART_FRAMEWORK_HTACCESS_NOINDEXING')) {
	@http_response_code(500);
	die('A required INIT constant has not been defined: SMART_FRAMEWORK_HTACCESS_NOINDEXING');
} //end if
//================================================================


/***** PHP and Dynamic Language / Variable Basics :: Comparing different type of variables can be tricky in PHP

//##### NOTICE !!! The PHP comparison between string and number is tricky with equal sign #####
$var = 0;
//-- incorrect
if($var == 'some-string') { // the same situation if using ' != '
	echo 'This comparison will give unexpected results !';
} //end if
//-- correct use
if((string)$var == 'some-string') {
	echo 'This will avoid comparison problems';
} //end if

//##### safe compare strings, use === (or !===) and cast always both parts to string as (string)$str1 === (string)$str2, or (string)$str1 !== (string)$str2, otherwise a situation like below may happen
var_dump(('00000000'  == '0'));  // true, but would expect false
var_dump(('-00000000' == '0'));  // true, but would expect false
#fix:
var_dump(('00000000'  === '0')); // false
var_dump(('-00000000' === '0')); // false

//##### safe compare integers, use === (or !===) and cast always both parts to integer as (int)$int1 === (int)$int2, or (int)$int1 !== (int)$int2, otherwise unexpected results may happen
if((int)$var === 0){} // this is safe
if((int)$var !== 0){} // this is safe

//##### safe compare floats, use === (or !===) and cast always both parts to float as (float)$flt1 === (float)$flt2, or (float)$flt1 !== (float)$flt2, otherwise unexpected results may happen
// {{{SYNC-COMPARE-ALWAYS-FLOAT-WITH-FLOAT}}}
// unsafe, never use, as there are cases when fail due to float vs integer comparison, when $var comes as a result of a calculation or some other strange cases:
if((float)$var === 0){} // fail in some cases
if((float)$var !== 0){} // fail in some cases
// use instead:
if((float)$var === (float)0){} // this is safe
if((float)$var !== (float)0){} // this is safe

//##### other hints:
// never use break; return ...;  // return will never get executed !! :: # pcregrep -rM 'break;\s*return' .

*****/


//=====================================================================================
//===================================================================================== CLASS START
//=====================================================================================


/**
 * Class: Smart (Base Functions) - provides the base methods for an easy and secure development with Smart.Framework and PHP.
 *
 * <code>
 * // Usage example:
 * Smart::some_method_of_this_class(...);
 * </code>
 *
 * @usage       static object: Class::method() - This class provides only STATIC methods
 * @hints       It is recommended to use the methods in this class instead of PHP native methods whenever is possible because this class will offer Long Term Support and the methods will be supported even if the behind PHP methods can change over time, so the code would be easier to maintain.
 *
 * @access      PUBLIC
 * @depends     extensions: PHP JSON ; classes: SmartUnicode, SmartFrameworkSecurity, SmartEnvironment ; constants: SMART_FRAMEWORK_CHARSET ; optional-constants: SMART_FRAMEWORK_SECURITY_KEY, SMART_SOFTWARE_NAMESPACE, SMART_FRAMEWORK_NETSERVER_ID, SMART_FRAMEWORK_INFO_LOG
 * @version     v.20261205
 * @package     @Core
 *
 */
final class Smart {

	// ::

	public const REGEX_ASCII_NOSPACE_CHARACTERS 	= '/^[[:graph:]]+$/'; 			// match all ASCII safe printable characters except spaces ; [[:graph:]] is equivalent to [[:alnum:][:punct:]]
	public const REGEX_ASCII_ANDSPACE_CHARACTERS 	= '/^[[:graph:] \t\r\n]+$/'; 	// match all ASCII safe printable characters ; allow extra safe spaces only: space, tab, line feed, carriage return
	public const REGEX_ASCII_PRINTABLE_CHARACTERS 	= '/^[[:print:]]+$/'; 			// match all ASCII printable characters ; [[:print:]] is equivalent to [[:graph:][:whitespace:]] ; [:whitespace:] match a whitespace character such as space, tab, formfeed, and carriage return

	public const REGEX_SAFE_PATH_NAME 	= '/^[_a-zA-Z0-9\-\.@\#\/]+$/';
	public const REGEX_SAFE_FILE_NAME 	= '/^[_a-zA-Z0-9\-\.@\#]+$/';

	public const REGEX_SAFE_VAR_NAME 	= '/^[_a-zA-Z0-9]+$/';

	public const REGEX_SAFE_VALID_NAME 	= '/^[_a-z0-9\-\.@]+$/';
	public const REGEX_SAFE_USERNAME 	= '/^[a-z0-9\.]+$/';

	public const REGEX_SAFE_HEX_STR 	= '/^[0-9a-f]+$/'; // if need case insensitive check just append the `i` flag
	public const REGEX_SAFE_B64_STR 	= '/^[a-zA-Z0-9\+\/\=]+$/';
	public const REGEX_SAFE_B64S_STR 	= '/^[a-zA-Z0-9\-_\.]+$/';
	public const REGEX_SAFE_B64U_STR 	= '/^[a-zA-Z0-9\-_]+$/';

	public const DECIMAL_NUM_PRECISION 	= '9999999999999.9'; // DECIMAL I[13].D[1] ; if I + D > 14 looses some decimal precision ; by example: 99999999999999.9900 becomes 99999999999999.98 with 2 decimals and 100000000000000.0 with one decimal on number format ! ; no higher decimal numbers than this are safe using a precision like 14, the max in PHP

	public const CHARSET_BASE_16 = '0123456789abcdef';
	public const CHARSET_BASE_32 = '0123456789ABCDEFGHIJKLMNOPQRSTUV'; // cs09AV
	public const CHARSET_BASE_36 = '0123456789abcdefghijklmnopqrstuvwxyz';
	public const CHARSET_BASE_58 = '123456789ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz'; // compatible with smartgo
	public const CHARSET_BASE_62 = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	public const CHDIFF_BASE_64s = [ '+' => '-', '/' => '_', '=' => '.' ]; // with padding
	public const CHDIFF_BASE_64u = [ '+' => '-', '/' => '_', '=' => '' ]; // with no padding
	public const CHARSET_BASE_85 = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ.-:+=^!/*?&<>()[]{}@%$#'; // https://rfc.zeromq.org/spec:32/Z85/
	public const CHARSET_BASE_92 = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ.-:+=^!/*?&<>()[]{}@%$#|;,_~`"'; // uxm, compatible with smartgo

	public const UNDEF_VAR_NAME = 'Undef____V_a_r';

	public const SIZE_BYTES_1M  =  1048576; // Reference Unit  1MB
	public const SIZE_BYTES_16M = 16777216; // Reference Unit 16MB

	public const REGEX_SAFE_HEX_RGB_COLOR   = '/^\#([A-F0-9]{6})$/i';
	public const REGEX_SAFE_HEX_RGBA_COLOR 	= '/^\#([A-F0-9]{8})$/i';

	public const SVG_BLANK_CODE 			= '<svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="1" height="1"></svg>';

	public const DATAURL_PREFIX_SVG 		= 'data:image/svg+xml';
	public const DATAURL_ENC_URL_SEGMENT 	= ',';
	public const DATAURL_ENC_B64_SEGMENT  	= ';base64,';

	public const REGEX_VALID_DATA_URL 		= '/^\s*data:([a-z]+\/[a-z0-9\-\+\.]+(;[a-z\-]+\=[a-z0-9\-]+)?)?(;base64)?,([a-z0-9\!\$&'."'".',\(\)\*\+;\=\-\._~\:@\/\?%]*)\s*$/i'; // {{{SYNC-REGEX-VALIDATE-DATA-URL-GO}}}

	//--

	private const STRIP_HTML_ENTITIES = [ // keep unique also in case insensitive ! the most usual HTML Entities list, used for normalize strip tags only ; no need to export as public
		'&NewLine;' 	=> "\n",
		'&Tab;' 		=> "\t",
		'&nbsp;' 		=> ' ',
		'&quot;' 		=> '"',
		'&apos;' 		=> "'",
		'&#039;' 		=> "'",   // alternate for &apos; (HTML4)
		'&#39;' 		=> "'",   // short version of &#039;
		'&lt;' 			=> '<',
		'&gt;' 			=> '>',
		'&sol;' 		=> '/',
		'&#047;' 		=> '/',   // alternate for &sol; better supported by schema.org
		'&#47;' 		=> '/',   // short version of &#047;
		'&bsol;' 		=> '\\',
		'&#092;' 		=> '\\',  // alternate for &bsol; better supported by schema.org
		'&#92;' 		=> '\\',  // short version of &#092;
		'&middot;' 		=> '.',
		'&centerdot;' 	=> '.',
		'&bull;' 		=> '.',
		'&sdot;' 		=> '.',
		'&copy;' 		=> '(c)',
		'&#169;' 		=> '(c)', // alternate for &copy;
		'&reg;' 		=> '(R)',
		'&#174;' 		=> '(R)', // alternate for &reg;
		'&circledR;' 	=> '(R)', // alternate for &reg;
		'&trade;' 		=> '(TM)',
		'&excl;' 		=> '!',
		'&quest;'		=> '?',
		'&num;' 		=> '#',
		'&commat;' 		=> '@',
		'&#064;' 		=> '@',   // alternate for &commat;
		'&#64;' 		=> '@',   // short version of &#064;
		'&curren;' 		=> '¤',
		'&euro;' 		=> '€',
		'&dollar;' 		=> '$',
		'&cent;' 		=> '¢',
		'&pound;' 		=> '£',
		'&yen;' 		=> '¥',
		'&lsaquo;' 		=> '‹',
		'&rsaquo;' 		=> '›',
		'&laquo;' 		=> '«',
		'&raquo;' 		=> '»',
		'&lsquo;' 		=> '‘',
		'&rsquo;' 		=> '’',
		'&ldquo;' 		=> '“',
		'&rdquo;' 		=> '”',
		'&bdquo;' 		=> '„',
		'&acute;' 		=> '`',
		'&prime;' 		=> '`',
		'&dash;' 		=> '-',
		'&ndash;' 		=> '-',
		'&mdash;' 		=> '-',
		'&horbar;' 		=> '--',
		'&minus;' 		=> '-',
		'&macr;' 		=> '-',
		'&strns;' 		=> '-',
		'&OverBar;' 	=> '-',
		'&uml;' 		=> '..',
		'&die;' 		=> '..',
		'&Dot;' 		=> '..',
		'&DoubleDot;' 	=> '..',
		'&lowbar;' 		=> '_',
		'&Hat;' 		=> '^',
		'&comma;' 		=> ',',
		'&nldr;' 		=> '..',
		'&hellip;' 		=> '...',
		'&tilde;' 		=> '~',
		'&sim;' 		=> '~',
		'&circ;' 		=> '^',
		'&spades;' 		=> '♠',
		'&clubs;' 		=> '♣',
		'&hearts;' 		=> '♥',
		'&diams;' 		=> '♦',
		'&sung;' 		=> '♪',
		'&flat;' 		=> '♭',
		'&natur;' 		=> '♮',
		'&natural;' 	=> '♮',
		'&sharp;' 		=> '♯',
		'&check;' 		=> '✓',
		'&cross;' 		=> '✗',
		'&sext;' 		=> '✶',
		'&infin;' 		=> '∞',
		'&percnt;' 		=> '%',
		'&permil;' 		=> '‰',
		'&lpar;' 		=> '(',
		'&rpar;' 		=> ')',
		'&equals;' 		=> '=',
		'&lowast;' 		=> '*',
		'&ast;' 		=> '*',
		'&midast;' 		=> '*',
		'&plus;' 		=> '+',
		'&divide;' 		=> '÷',
		'&times;' 		=> 'x',
		'&frac12;' 		=> '1/2',
		'&frac14;' 		=> '1/4',
		'&frac34;' 		=> '3/4',
		'&brvbar;' 		=> '¦',
		'&brkbar;' 		=> '¦',
		'&sect;' 		=> '§',
		'&para;' 		=> '¶',
		'&micro;' 		=> 'µ',
		'&iexcl;' 		=> '¡',
		'&iquest;' 		=> '¿',
		'&hibar;' 		=> '¯',
		'&deg;' 		=> '°',
		'&ordm;' 		=> 'º',
		'&plusmn;' 		=> '±',
		'&PlusMinus;' 	=> '±',
		'&sup1;' 		=> '¹',
		'&sup2;' 		=> '²',
		'&sup3;' 		=> '³',
		'&ordf;' 		=> 'ª',
		'&amp;' 		=> '&', // must be at the end because it is contained as prexif in any entity if double encoded ...
	];

	//--
	private static $Cfgs = []; // registry of cached config data

	private static $SemaphoreAreLogHandlersDisabled = false; // by default they are supposed to be not
	//--


	//================================================================
	/**
	 * Test if a variable value is Scalar or Null
	 *
	 * @param 	MIXED 		$val 			:: The value to be tested
	 *
	 * @return 	BOOL						:: FALSE if array, object or resource ; TRUE for the rest
	 */
	public static function is_nscalar($val) : bool {
		//--
		if(is_scalar($val) OR is_null($val)) {
			return true;
		} //end if
		//--
		return false;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Test if a variable value is Array or Scalar or Null
	 *
	 * @param 	MIXED 		$val 			:: The value to be tested
	 *
	 * @return 	BOOL						:: FALSE if object or resource ; TRUE for the rest
	 */
	public static function is_arr_or_nscalar($val) : bool {
		//--
		if(self::is_nscalar($val) OR is_array($val)) {
			return true;
		} //end if
		//--
		return false;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Get the value for a Config parameter from the app $configs array.
	 *
	 * @param 	STRING 		$param 			:: The selected configuration parameter. Example: 'app.info-url' will get value (STRING) from $configs['app']['info-url'] ; 'app' will get the value (ARRAY) from $configs['app']
	 * @param 	ENUM 		$type 			:: The type to pre-format the value: 'array', 'string', 'boolean', 'integer', 'numeric' OR '' to leave the value as is (raw)
	 *
	 * @return 	MIXED						:: The value for the selected parameter. If the Config parameter does not exists, will return an empty string.
	 */
	public static function get_from_config(?string $param, ?string $type='') { // mixed
		//--
		global $configs;
		//--
		$param = (string) trim((string)$param);
		if((string)$param === '') {
			self::log_warning(__METHOD__.' # Empty Parameter ; Type ['.$type.']');
			return null;
		} //end if
		//--
		if(array_key_exists((string)$param, self::$Cfgs)) {
			return self::$Cfgs[(string)$param]; // mixed
		} //end if
		//--
		$value = self::array_get_by_key_path($configs, strtolower((string)$param), '.'); // mixed
		//--
		if(is_object($value) OR is_resource($value)) {
			$value = ''; // fix: dissalow objects in config ; allowed types: NULL, BOOL, NUMERIC, STRING, ARRAY
		} //end if
		//--
		self::$Cfgs[(string)$param] = $value; // mixed
		//--
		switch((string)$type) {
			case 'array':
				if(!is_array($value)) {
					$value = array();
				} //end if
				break;
			case 'string':
				if(!self::is_nscalar($value)) {
					$value = '';
				} //end if
				$value = (string) $value;
				break;
			case 'boolean':
				$value = (string) strtolower((string)$value); // {{{SYNC-SMART-BOOL-GET-EXT}}}
				if((!$value) OR ((string)$value === 'false')) {
					$value = false;
				} else {
					$value = true;
				} //end if
				break;
			case 'integer':
				if(!self::is_nscalar($value)) {
					$value = 0;
				} //end if
				$value = (int) $value;
				break;
			case 'numeric':
				if(!self::is_nscalar($value)) {
					$value = 0;
				} //end if
				$value = (float) $value;
				break;
			case '':
				// return as is (raw, unformatted) ...
				break;
			default:
				self::log_warning(__METHOD__.' # Invalid Type to get from Config for: Parameter ['.$param.'] ; Type ['.$type.']');
		} //end switch
		//--
		return $value; // mixed
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Fix for Directory Separator if on Windows
	 *
	 * @param 	STRING 	$y_path 			:: The path name to fix
	 *
	 * @return 	STRING						:: The fixed path name
	 */
	public static function fix_path_separator(string $y_path, bool $y_force=false) : string {
		//--
		if((string)$y_path !== '') {
			if(((string)DIRECTORY_SEPARATOR === '\\') OR ($y_force === true)) { // if on Windows, Fix Path Separator !!!
				if(strpos((string)$y_path, '\\') !== false) {
					$y_path = (string) strtr((string)$y_path, [ '\\' => '/' ]); // convert \ to / on paths
				} //end if
			} //end if
		} //end if
		//--
		return (string) $y_path;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Return the FIXED realpath() as absolute path, also with fix on Windows
	 * This should be mostly used for existing paths. If path does not exists will return the same path as passed argument.
	 * It does not support passing empty paths to avoid security issues like rtrim(Smart::real_path(''),'/').'/' which will point to the root folder of the filesystem.
	 *
	 * @param 	STRING 	$y_path 			:: The path name from to extract realpath()
	 *
	 * @return 	STRING						:: The real path
	 */
	public static function real_path(?string $y_path) : string {
		//--
		$y_path = (string) trim((string)$y_path);
		if((string)$y_path === '') {
			self::raise_error(__METHOD__.' # Empty Path passed as argument');
			return 'tmp/invalid-real-path/';
		} //end if
		//--
		$the_path = (string) trim((string)realpath((string)$y_path));
		if((string)$the_path === '') { // realpath will return false/empty-string if the path does not exists
			$the_path = (string) $y_path;
		} //end if
		//--
		return (string) self::fix_path_separator((string)$the_path); // FIX: on Windows, is possible to return a backslash \ instead of slash /
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Return the FIXED dirname(), safe on Linux and Unix and with safety fix on Windows
	 *
	 * @param 	STRING 	$y_path 			:: The path name from to extract dirname()
	 *
	 * @return 	STRING						:: The dirname or . or empty string
	 */
	public static function dir_name(?string $y_path) : string {
		//--
		$dir_name = (string) dirname((string)$y_path);
		//--
		return (string) self::fix_path_separator((string)$dir_name); // FIX: on Windows, is possible to return a backslash \ instead of slash /
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Return the FIXED basename(), in a safe way
	 * The directory separator character is the forward slash (/), except Windows where both slash (/) and backslash (\) are considered
	 *
	 * @param 	STRING 	$y_path 			:: The path name from to extract basename()
	 * @param 	STRING 	$y_suffix 			:: If the name component ends in suffix this will also be cut off
	 *
	 * @return 	STRING						:: The basename
	 */
	public static function base_name(?string $y_path, ?string $y_suffix='') : string {
		//--
		if((string)$y_suffix !== '') {
			$base_name = (string) basename((string)$y_path, (string)$y_suffix);
		} else {
			$base_name = (string) basename((string)$y_path);
		} //end if else
		//--
		return (string) $base_name;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Return the FIXED pathinfo(), also with fix on Windows
	 *
	 * @param 	STRING 	$y_path 			:: The path to process as pathinfo()
	 *
	 * @return 	ARRAY						:: The pathinfo array
	 */
	public static function path_info(?string $y_path) : array {
		//--
		$path_info = pathinfo((string)$y_path, PATHINFO_DIRNAME | PATHINFO_BASENAME | PATHINFO_EXTENSION | PATHINFO_FILENAME); // mixed return ... do not cast to array !!
		//-- PHP8 fix
		$path_info = (array) self::array_init_keys(
			$path_info,
			[
				'dirname',
				'basename',
				'filename',
				'extension'
			]
		);
		//--
		$path_info['dirname'] = (string) self::fix_path_separator((string)$path_info['dirname']);
		//--
		return (array) $path_info;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Binary Safe 					:: Check if a string contains another, Case Sensitive
	 *
	 * @param STRING 	$str		:: The string to check
	 * @param STRING 	$part		:: The sub-string to search for in the string
	 *
	 * @return BOOLEAN				:: Returns TRUE if contains part or FALSE if not
	 */
	public static function str_contains(string $str, string $part) : bool {
		//--
		if(((string)$str === '') OR ((string)$part === '')) {
			return false;
		} //end if
		//--
	//	return (bool) (strpos((string)$str, (string)$part) !== false);
		return (bool) str_contains((string)$str, (string)$part); // requires PHP >= 8.0 ; faster
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Binary Safe 					:: Check if a string starts with another, Case Sensitive
	 *
	 * @param STRING 	$str		:: The string to check
	 * @param STRING 	$part		:: The sub-string to search for in the string
	 *
	 * @return BOOLEAN				:: Returns TRUE if starts with or FALSE if not
	 */
	public static function str_startswith(string $str, string $part) : bool {
		//--
		if(((string)$str === '') OR ((string)$part === '')) {
			return false;
		} //end if
		//--
	//	return (bool) (strpos((string)$str, (string)$part, 0) === 0);
		return (bool) str_starts_with((string)$str, (string)$part); // requires PHP >= 8.0 ; faster
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Binary Safe 					:: Check if a string ends with another, Case Sensitive
	 *
	 * @param STRING 	$str		:: The string to check
	 * @param STRING 	$part		:: The sub-string to search for in the string
	 *
	 * @return BOOLEAN				:: Returns TRUE if ends with or FALSE if not
	 */
	public static function str_endswith(string $str, string $part) : bool {
		//--
		if(((string)$str === '') OR ((string)$part === '')) {
			return false;
		} //end if
		//--
	//	return (bool) (strrpos((string)$str, (string)$part, 0) === (int)(strlen((string)$str) - strlen((string)$part)));
		return (bool) str_ends_with((string)$str, (string)$part); // requires PHP >= 8.0 ; faster
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Str Replace, Only First Occurence
	 *
	 * @param 	STRING 		$search 		:: The value being searched for, otherwise known as the needle
	 * @param 	STRING 		$replace 		:: The replacement value that replaces found search value
	 * @param 	STRING 		$str			:: The string being searched and replaced on, otherwise known as the haystack
	 *
	 * @return 	STRING						:: This function returns a string with the replaced value only on first occurence if search value is found
	 */
	public static function str_replace_first(?string $search, ?string $replace, ?string $str) : string {
		//--
		if((string)$str !== '') {
			if((string)$search !== '') {
				$pos = strpos((string)$str, (string)$search); // MIXED: FALSE or INT+
				if($pos !== false) {
					$str = (string) substr_replace((string)$str, (string)$replace, (int)$pos, (int)strlen((string)$search));
				} //end if
			} //end if
		} //end if
		//--
		return (string) $str;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Str Replace, Only Last Occurence
	 *
	 * @param 	STRING 		$search 		:: The value being searched for, otherwise known as the needle
	 * @param 	STRING 		$replace 		:: The replacement value that replaces found search value
	 * @param 	STRING 		$str			:: The string being searched and replaced on, otherwise known as the haystack
	 *
	 * @return 	STRING						:: This function returns a string with the replaced value only on last occurence if search value is found
	 */
	public static function str_replace_last(?string $search, ?string $replace, ?string $str) : string {
		//--
		if((string)$str !== '') {
			if((string)$search !== '') {
				$pos = strrpos((string)$str, (string)$search); // MIXED: FALSE or INT+
				if($pos !== false) {
					$str = (string) substr_replace((string)$str, (string)$replace, (int)$pos, (int)strlen((string)$search));
				} //end if
			} //end if
		} //end if
		//--
		return (string) $str;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Return a filtered, safe URL
	 * The URL needs to start with `http://` or `https://`
	 *
	 * @param STRING 		$url			:: URL to be processed
	 *
	 * @return STRING 						:: The safe filtered and validated url or an empty string
	 */
	public static function safe_validurl(?string $url) : string {
		//--
		if((string)$url === '') {
			return '';
		} //end if
		//--
		if(
			(self::str_startswith((string)$url, 'http://') === true)
			OR
			(self::str_startswith((string)$url, 'https://') === true)
		) {
			return (string) filter_var((string)$url, FILTER_VALIDATE_URL); // on success will return the validated URL
		} //end if
		//--
		return '';
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Return a filtered, safe DataURL
	 * The DataURL needs to start with `data:`
	 *
	 * @param STRING 		$dataurl		:: DataURL to be processed
	 *
	 * @return STRING 						:: The safe filtered and validated url or an empty string
	 */
	public static function safe_validdataurl(?string $dataurl) : string {
		//--
		if((string)$dataurl === '') {
			return '';
		} //end if
		//--
		if(self::str_startswith((string)$dataurl, 'data:') === true) {
			if(preg_match((string)self::REGEX_VALID_DATA_URL, (string)$dataurl)) {
				$parts = parse_url((string)$dataurl);
				if(!is_array($parts)) {
					return '';
				} //end if
				if((string)($parts['scheme'] ?? null) !== 'data') {
					return '';
				} //end if
				if((string)trim((string)($parts['path'] ?? null)) === '') {
					return '';
				} //end if
				if(self::str_endswith((string)$dataurl, (string)($parts['path'] ?? null)) === true) {
					return (string) $dataurl;
				} //end if
			} //end if
		} //end if
		//--
		return '';
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Safe Parse URL 					:: a better replacement for parse_url()
	 *
	 * @param STRING 	$y_url			:: The URL to be parsed
	 * @param BOOL 		$y_skiport 		:: If set to TRUE will skip the port if standard (empty: 80 or 443) ; Default is FALSE
	 *
	 * @return ARRAY 					:: The separed URL (associative array) as: protocol, server, port, path, scriptname
	 */
	public static function url_parse(?string $y_url, bool $y_skiport=false) : array {
		//--
		$y_url = (string) $y_url;
		//--
		$parts = array();
		$parts = parse_url((string)$y_url); // do not cast
		if(!is_array($parts)) {
			$parts = [];
		} //end if
		//--
		$scheme = '';
		if(array_key_exists('scheme', $parts)) {
			$scheme = (string) trim((string)$parts['scheme']);
		} //end if
		//--
		$protocol = (string) $scheme;
		if((string)$protocol !== '') {
			$protocol .= ':';
		} //end if
		$protocol .= '//';
		//--
		$server = '';
		if(array_key_exists('host', $parts)) {
			$server = (string) trim((string)$parts['host']);
		} //end if
		//--
		$port = '';
		if(array_key_exists('port', $parts)) {
			$port = (string) trim((string)$parts['port']);
		} //end if
		if($y_skiport !== true) {
			if((string)$port === '') {
				if((string)$scheme === 'https') {
					$port = '443';
				} else {
					$port = '80';
				} //end if else
			} //end if
		} //end if
		//--
		$path = '';
		if(array_key_exists('path', $parts)) {
			$path = (string) trim((string)$parts['path']);
		} //end if
		//--
		$query = '';
		if(array_key_exists('query', $parts)) {
			$query = (string) trim((string)$parts['query']);
		} //end if
		//--
		$fragment = '';
		if(array_key_exists('fragment', $parts)) {
			$fragment = (string) trim((string)$parts['fragment']);
		} //end if
		//--
		$suffix = (string) $path;
		if((string)$query !== '') {
			$suffix .= '?'.$query;
		} //end if
		if((string)$fragment !== '') {
			$suffix .= '#'.$fragment;
		} //end if
		if((string)$suffix === '') {
			$suffix = '/'; // FIX: this is required as default http path for HTTP Cli requests !!
		} //end if
		//--
		return [ // must be compatible with: PHP's parse_url() but may have extra entries
			'protocol' 	=> (string) $protocol,
			'scheme' 	=> (string) $scheme,
			'host' 		=> (string) $server,
			'port' 		=> (string) $port,
			'path' 		=> (string) $path,
			'query' 	=> (string) $query,
			'fragment' 	=> (string) $fragment,
			'suffix' 	=> (string) $suffix,
		];
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Safe Parse URL Query 			:: a better replacement for parse_str()
	 *
	 * @param STRING 	$y_query_url	:: The URL Query to be parsed ; Ex: first=value&arr[]=foo+bar&arr[]=baz
	 *
	 * @return ARRAY 					:: The array with all parsed values
	 */
	public static function url_parse_query(?string $y_query_url) : array {
		//--
		$y_query_url = (string) trim((string)$y_query_url);
		$y_query_url = (string) ltrim((string)$y_query_url, '?');
		$y_query_url = (string) ltrim((string)$y_query_url, '&');
		$y_query_url = (string) ltrim((string)$y_query_url);
		//--
		if((string)$y_query_url === '') {
			return [];
		} //end if
		//--
		$arr = [];
		parse_str((string)$y_query_url, $arr); // this method does not output
		if(!is_array($arr)) {
			$arr = [];
		} //end if
		//--
		return (array) $arr;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	// [PRIVATE]
	private static function url_encode_value(?string $value, bool $y_allow_late_binding_params) : string {
		//--
		if(
			($y_allow_late_binding_params === true) AND
			((string)substr((string)$value, 0, 3) === '{{{') AND
			((string)substr((string)$value, -3, 3) === '}}}') AND
			((string)$value !== '{{{}}}')
		) { // this is {{{param}}} ; protect: `{{{` and `}}}` if starts or ends with them and not {{{}}}
			$value = (string) substr((string)$value, 3);
			$value = (string) substr((string)$value, 0, (int)strlen((string)$value)-3);
			$value = (string) '{{{'.rawurlencode((string)$value).'}}}';
		} else {
			$value = (string) rawurlencode((string)$value);
		} //end if
		//--
		return (string) $value;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	// [PRIVATE] on init this function $suffix must be set to ''
	private static function url_encode_params(?string $name, $value, bool $y_allow_late_binding_params, ?string $suffix='') : string {
		//--
		$ret = [];
		//--
		if((int)self::array_size($value) > 0) { // Non-Empty Array
			$arrtype = self::array_type_test($value); // 0: not an array ; 1: non-associative ; 2:associative
			foreach($value as $kk => $vv) {
				if($arrtype === 1) { // 1: non-associative
					$ek = (string) '[]';
				} else { // 2: associative
					$ek = (string) '['.rawurlencode((string)$kk).']';
				} //end if else
				if(is_array($vv)) {
					$ret[] = (string) self::url_encode_params((string)$name, (array)$vv, (bool)$y_allow_late_binding_params, (string)$suffix.$ek);
				} else {
					$ret[] = (string) rawurlencode((string)$name).$suffix.$ek.'='.self::url_encode_value((string)$vv, (bool)$y_allow_late_binding_params);
				} //end if else
			} //end foreach
		} elseif(self::is_nscalar($value) OR is_array($value)) { // nScalar or Empty Array
			if(is_array($value)) {
				$value = null; // keep empty arrays, normally they are discarded by the http_build_query()
			} elseif($value === true) {
				$value = 1;
			} elseif($value === false) {
				$value = 0;
			} //end if
			$ret[] = (string) rawurlencode((string)$name).$suffix.'='.self::url_encode_value((string)$value, (bool)$y_allow_late_binding_params);
		} //end if else
		//--
		return (string) implode('&', (array)$ret);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Remove URL Params (Build a standard RFC3986 URL from script and parameters) as: script.xyz?a=b&param1=value1&param2=value2&param3={{{late-binding}}}
	 * It may allow or not late binding params in url (when re-parsing url query) such as 'param3={{{late-binding}}}'
	 *
	 * @param 	STRING 		$y_url							:: The base URL like: script.php or script.php?a=b or empty
	 * @param 	ARRAY		$y_params 						:: Non-Associative array as [param1, Param2]
	 * @param 	BOOLEAN 	$y_allow_late_binding_params	:: Allow late binding params in URL query (when re-parsing) ex: a={{{param}}}&b=true
	 *
	 * @return 	STRING										:: The prepared URL in the standard RFC3986 format (all values are escaped using rawurlencode() to be Unicode full compliant
	 */
	public static function url_remove_params(?string $y_url, ?array $y_params, bool $y_allow_late_binding_params=true) : string {
		//--
		$y_url = (string) trim((string)$y_url);
		if((string)$y_url === '') {
			return ''; // url is empty
		} //end if
		//--
		if((int)self::array_size($y_params) <= 0) {
			self::log_notice(__METHOD__.' # Input parameters array is empty');
			return (string) $y_url; // err
		} //end if
		if((int)self::array_type_test($y_params) !== 1) {
			self::log_warning(__METHOD__.' # Input parameters array must be non-associative');
			return (string) $y_url; // err
		} //end if
		//--
		if(strpos((string)$y_url, '?') === false) {
			return (string) $y_url; // no query URL, nothing to remove
		} //end if
		//--
		$arr = (array) explode('?', (string)$y_url, 2);
		$part_url = (string) trim((string)($arr[0] ?? null));
		$part_query = (string) trim((string)($arr[1] ?? null));
		$arr = null;
		//--
		if((string)$part_query === '') {
			return (string) $y_url; // nothing after ?, nothing to remove
		} //end if
		//--
		$part_hash = '';
		if(strpos((string)$part_query, '#') !== false) {
			$arr = (array) explode('#', (string)$part_query, 2);
			$part_query = (string) trim((string)($arr[0] ?? null));
			$part_hash = (string) trim((string)($arr[1] ?? null));
		} //end if
		//--
		if((string)$part_query === '') {
			return (string) $y_url; // nothing after ? before #, nothing to remove
		} //end if
		//--
		$arr = (array) self::url_parse_query((string)$part_query);
		if((int)self::array_size($arr) <= 0) {
			return (string) $y_url; // malformed url, nothing to remove
		} //end if
		//--
		for($i=0; $i<self::array_size($y_params); $i++) {
			$key = '';
			if(self::is_nscalar($y_params[$i])) {
				$key = (string) trim((string)$y_params[$i]);
				if((string)$key !== '') {
					if(array_key_exists((string)$key, (array)$arr)) {
						unset($arr[(string)$key]);
					} //end if
				} //end if
			} else {
				self::log_warning(__METHOD__.' # Input parameters array contains a non-scalar value at index: #'.(int)$i);
			} //end if else
		} //end for
		$part_query = (string) trim((string)self::url_build_query((array)$arr, (bool)$y_allow_late_binding_params));
		if((string)$part_query !== '') {
			$part_query = '?'.$part_query;
		} //end if
		//--
		if((string)$part_hash !== '') {
			$part_hash = (string) '#'.$part_hash;
		} //end if
		//--
		return (string) $part_url.$part_query.$part_hash;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Add URL Params (Build a standard RFC3986 URL from script and parameters) as: script.xyz?a=b&param1=value1&param2=value2&param3={{{late-binding}}}
	 * It may allow or not late binding params such as 'param3' => '{{{late-binding}}}'
	 *
	 * @param 	STRING 		$y_url							:: The base URL like: script.php or script.php?a=b or empty
	 * @param 	ARRAY		$y_params 						:: Associative array as [param1 => value1, Param2 => Value2, param3 => {{{late-binding}}}]
	 * @param 	BOOLEAN 	$y_allow_late_binding_params	:: Allow late binding params ex: a={{{param}}}&b=true
	 *
	 * @return 	STRING										:: The prepared URL in the standard RFC3986 format (all values are escaped using rawurlencode() to be Unicode full compliant
	 */
	public static function url_add_params(?string $y_url, ?array $y_params, bool $y_allow_late_binding_params=true) : string {
		//--
		if((int)self::array_size($y_params) <= 0) {
			return (string) $y_url;
		} //end if
		//--
		$url = (string) trim((string)$y_url);
		//--
		foreach($y_params as $key => $val) {
			if(((string)trim((string)$key) !== '') AND (SmartFrameworkSecurity::ValidateUrlVariableName((string)$key))) { // {{{SYNC-REQVARS-VALIDATION}}}
				$url = (string) self::url_add_suffix((string)$url, (string)self::url_build_query([ (string)$key => $val ], (bool)$y_allow_late_binding_params));
			} //end if
		} //end foreach
		//--
		return (string) $url;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Add URL Suffix (to a standard RFC3986 URL) as: script.php?a=b&C=D&e=%20d
	 *
	 * @param 	STRING 		$y_url				:: The base URL to use as prefix like: script.php or script.php?a=b&c=d or empty
	 * @param 	STRING		$y_suffix 			:: A RFC3986 URL segment like: a=b or E=%20d (without ? or not starting with & as they will be detected if need append ? or &; variable values must be encoded using rawurlencode() RFC3986)
	 *
	 * @return 	STRING							:: The prepared URL in the standard RFC3986 format (all values are escaped using rawurlencode() to be Unicode full compliant
	 */
	public static function url_add_suffix(?string $y_url, ?string $y_suffix) : string {
		//--
		$y_url = (string) trim((string)$y_url);
		$y_suffix = (string) trim((string)$y_suffix);
		//--
		if((string)$y_url === '') {
			$y_url = '?';
		} //end if
		//--
		$needsSeparator = true;
		if(self::str_startswith((string)$y_suffix, '?') OR self::str_startswith((string)$y_suffix, '&')) {
			$y_suffix = (string) trim((string)ltrim((string)$y_suffix, '?&'));
		} elseif(self::str_endswith((string)$y_url, '?') OR self::str_endswith((string)$y_url, '&')) { // ex: URL is `script?a=` and suffix is `%20d` ; should not add the ?|& separator before ; also if url ends with ?|& already there is a separator
			$needsSeparator = false; // important: this applies just if suffix does not start explicit with ?|&
		} elseif(self::str_endswith((string)$y_url, '=')) {
			if(!self::str_contains((string)$y_suffix, '=')) { // if suffix does not contains = assume is a value
				$needsSeparator = false;
			} //end if
		} //end if else
		if((string)$y_suffix === '') {
			return (string) $y_url;
		} //end if
		//--
		$separator = '';
		if($needsSeparator) {
			if(self::str_contains((string)$y_url, '?')) {
				$separator = '&';
			} else {
				$separator = '?';
			} //end if else
		} //end if
		//--
		return (string) $y_url.$separator.$y_suffix;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Add URL Anchor (to a standard RFC3986 URL) as: script.php?a=b&C=D&e=%20d
	 *
	 * @param 	STRING 		$y_url				:: The base URL to use as prefix like: script.php or script.php?a=b&c=d or empty
	 * @param 	STRING		$y_anchor 			:: A RFC3986 URL anchor like: myAnchor
	 *
	 * @return 	STRING							:: The prepared URL as script.php?a=b&c=d&e=%20d#myAnchor
	 */
	public static function url_add_anchor(?string $y_url, ?string $y_anchor) : string {
		//--
		$y_url = (string) trim((string)$y_url);
		$y_anchor = (string) trim((string)$y_anchor);
		//--
		if(((string)$y_anchor === '') OR ((string)$y_anchor === '#')) {
			return (string) $y_url.$y_anchor;
		} //end if
		//--
		if(self::str_startswith((string)$y_anchor, '#')) {
			$y_anchor = (string) trim((string)ltrim((string)$y_anchor, '#'));
		} //end if
		//--
		return (string) $y_url.'#'.$y_anchor; // for the anchor event if there is empty preserve the # separator
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Build an URL Query (Build a standard RFC3986 URL from an array of parameters) as: a=b&param1=value1&param2=value2&c[0]=a&c[1]=x&d[a]=15&d[b]=z
	 *
	 * @param 	ARRAY		$y_params 						:: Associative array as [param1 => value1, Param2 => Value2]
	 * @param 	BOOLEAN 	$y_allow_late_binding_params	:: Allow late binding params ex: a={{{param}}}&b=true
	 *
	 * @return 	STRING										:: The prepared URL in the standard RFC3986 format (all values are escaped using rawurlencode() to be Unicode full compliant
	 */
	public static function url_build_query(?array $y_params, bool $y_allow_late_binding_params) : string {
		//--
		if((int)self::array_size($y_params) <= 0) {
			return '';
		} //end if
		//--
		$out = [];
		if(is_array($y_params)) {
			foreach($y_params as $key => $val) {
				if(((string)trim((string)$key) !== '') AND (SmartFrameworkSecurity::ValidateUrlVariableName((string)$key))) { // {{{SYNC-REQVARS-VALIDATION}}}
					$out[] = (string) self::url_encode_params((string)$key, $val, (bool)$y_allow_late_binding_params);
				} //end if
			} //end foreach
		} //end if
		//--
		return (string) implode('&', (array)$out);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Safe escape URL Variable (using RFC3986 standards to be full Unicode compliant)
	 * This is a shortcut to the rawurlencode() to provide a standard into Smart.Framework
	 *
	 * @param 	STRING 		$y_string			:: The variable value to be escaped
	 *
	 * @return 	STRING							:: The escaped URL variable using the RFC3986 standard format (this variable can be appended to URL, by example: ?variable={escaped-value-returned-by-this-method}
	 */
	public static function escape_url(?string $y_string) : string {
		//--
		return (string) rawurlencode((string)$y_string);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Safe escape strings to be injected in HTML code
	 * This is a shortcut to the htmlspecialchars() for HTML mode, to avoid use long options each time and provide a standard into Smart.Framework
	 *
	 * @param 	STRING 		$y_string			:: The string to be escaped
	 *
	 * @return 	STRING							:: The escaped string using htmlspecialchars() HTML standards with Unicode-Safe control
	 */
	public static function escape_html(?string $y_string) : string {
		//-- v.20181203
		// Default is: ENT_HTML401 | ENT_COMPAT
		// keep the ENT_HTML401 instead of ENT_HTML5 to avoid troubles with misc. HTML Parsers (robots, htmldoc, ...)
		// keep the ENT_COMPAT (replace only < > ") and not replace '
		// add ENT_SUBSTITUTE to avoid discard the entire invalid string (with UTF-8 charset) but substitute dissalowed characters with ?
		// enforce 4th param as TRUE as default (double encode)
		//--
		if((string)$y_string === '') {
			return '';
		} //end if
		//--
		return (string) htmlspecialchars((string)$y_string, ENT_HTML401 | ENT_COMPAT | ENT_SUBSTITUTE, (string)SMART_FRAMEWORK_CHARSET, true); // use charset from INIT (to prevent XSS attacks) ; the 4th parameter double_encode is set to TRUE as default
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Safe escape strings to be injected in XML code
	 * This is a shortcut to the htmlspecialchars() for XML mode, to avoid use long options each time and provide a standard into Smart.Framework
	 *
	 * @param 	STRING 		$y_string			:: The string to be escaped
	 * @param 	BOOL 		$y_extra_escapings 	:: Default is TRUE ; if set to FALSE will skip replacing special characters such as TAB, LF and CR with the corresponding entities
	 *
	 * @return 	STRING							:: The escaped string using htmlspecialchars() XML standards with Unicode-Safe control
	 */
	public static function escape_xml(?string $y_string, bool $y_extra_escapings=true) : string {
		//-- v.20241228
		if((string)$y_string === '') {
			return '';
		} //end if
		//--
		$y_string = (string) htmlspecialchars((string)$y_string, ENT_XML1 | ENT_COMPAT | ENT_SUBSTITUTE, (string)SMART_FRAMEWORK_CHARSET, true); // use charset from INIT (to prevent XSS attacks) ; the 4th parameter double_encode is set to TRUE as default
		//--
		if($y_extra_escapings === true) {
			$y_string = (string) strtr((string)$y_string, [ // golang compliant
				"\r" => '&#xD;', // '&#13;',
				"\n" => '&#xA;', // '&#10;',
				"\t" => '&#x9;', // '&#09;',
			]);
		} //end if
		//--
		return (string) $y_string;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Test if string is valid Hex Color
	 *
	 * @param 	STRING 		$y_color			:: The string to be tested
	 * @param 	BOOL 		$allowRGBA 			:: *Optional* Default is FALSE ; if set to TRUE will allow RGBA color
	 *
	 * @return 	BOOL							:: TRUE if is Hex color (ex: #A1B2C3 | #A1B2C3FF with RGBA channel), FALSE if NOT a valid Hex Color
	 */
	public static function is_hex_color(?string $y_color, bool $allowRGBA=false) : bool {
		//--
		$y_color = (string) \trim((string)$y_color);
		if((string)$y_color === '') {
			return false;
		} //end if
		//--
		if($allowRGBA === true) {
			if(!!\preg_match((string)self::REGEX_SAFE_HEX_RGBA_COLOR, (string)$y_color)) {
				return true;
			} //end if
		} //end if
		//--
		if(!!\preg_match((string)self::REGEX_SAFE_HEX_RGB_COLOR, (string)$y_color)) {
			return true;
		} //end if
		//--
		return false;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Safe escape strings to be injected in CSS code, provides a CSS escaper for CSS values
	 *
	 * @param 	STRING 		$y_string			:: The string to be escaped
	 *
	 * @return 	STRING							:: The escaped string compatible with CSS standard for values
	 */
	public static function escape_css(?string $y_string) : string {
		//-- r.20261008
		if((string)$y_string === '') {
			return '';
		} //end if
		//--
		if((string)$y_string === '') {
			return '';
		} //end if
		//--
		$allowed = [ // unixman
			 32, // space
			 33, // ! 		used for `!important`
			 34, // " 		used in various expressions, ex: url("")
			 35, // # 		used by hex colors
			 37, // % 		used by dimensions percent
			 39, // ' 		used to enclose values as url('')
			 40, // ( 		used by various, ex: rgb(), rgba(), calc(), url(), filter()
			 41, // ) 		used by various, ex: rgb(), rgba(), calc(), url(), filter()
			 42, // * 		used for calc() expressions, ex: rotate(calc(1turn * exp(1))) or `bold smaller*`
			 43, // + 		b64, also used for calc() expressions
			 44, // , 		used for enums, ex: rgb(0, 0, 0)
			 45, // - 		used for units as `-2px`, also used for calc() expressions
			 46, // . 		used for units as `1.25rem`
			 47, // / 		b64 ; also used for calc() expressions or color(display-p3 0.6 0.6 0 / 0.3)
			 61, // = 		b64
			 63, // ? 		ex: `function([argument]? [, argument]!)`
			 91, // [ 		ex: `bold [ thin && 200 ]`
			 93, // ] 		ex: `[ bold? smaller? ]!`
			 95, // _ 		for image names
			123, // { 		ex: `bold smaller{1,3}`
			124, // | 		ex:` normal | big` or `'border-image-outset' || 'border-image-slice'`
			125, // } 		ex: {min,max}
		];
		//--
		$out = '';
		//--
		for($i=0; $i<SmartUnicode::str_len((string)$y_string); $i++) {
			$c = (string) SmartUnicode::sub_str((string)$y_string, $i, 1);
			$code = (int) SmartUnicode::ord($c);
			if((string)$c === (string)SmartUnicode::chr((int)$code)) {
				if(in_array((int)$code, (array)$allowed) || ((((int)$code >= 48) && ((int)$code <= 57)) || (((int)$code >= 65) && ((int)$code <= 90)) || (((int)$code >= 97) && ((int)$code <= 122)))) {
					$out .= (string) $c; // a-zA-Z0-9
				} else {
					$out .= (string) sprintf("\\%04X", (int)$code); // UTF-8
				} //end if else
			} else {
				self::log_notice(__METHOD__.' # Skip Invalid Character Code Point: `'.$code.'`');
			} //end if else
		} //end for
		//--
		return (string) $out;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Safe escape strings to be injected in Javascript or LD+JSON code as strings
	 *
	 * @param 	STRING 		$str			:: The string to be escaped
	 * @param 	BOOL 		$ldjs 			:: Default is FALSE ; If set to TRUE will escape for compatibility with ld+json
	 *
	 * @return 	STRING						:: The escaped string using a json_encode() standard to be injected between single quotes '' or double quotes ""
	 */
	public static function escape_js(?string $str, bool $ldjs=false) : string {
		//-- v.20250302
		// Prepare a string to pass in JavaScript Single or Double Quotes
		// By The Situation:
		// * Using inside tags as '<a onClick="self.location = \''.Smart::escape_js($str).'\';"></a>'
		// * Using inside tags as '<script>self.location = \''.Smart::escape_js($str).'\';></script>
		//--
		if((string)$str === '') {
			return '';
		} //end if
		//--
		$options = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE;
		if($ldjs === true) {
			$options = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
		} //end if
		//-- encode as json
		$encoded = (string) @json_encode((string)$str, $options, 1); // encode the string includding unicode chars, with all possible: < > ' " &
		//-- the above will provide a json encoded string as: "mystring" ; we get just what's between double quotes as: mystring
		return (string) substr((string)trim((string)$encoded), 1, -1);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * JSON Encode PHP variables to a JSON string
	 *
	 * @param 	MIXED 		$data				:: The variable to be encoded (mixed): numeric, string, array
	 * @param 	BOOLEAN 	$prettyprint		:: *Optional* Default to FALSE ; If TRUE will format the json as pretty-print (takes much more space, but sometimes make sense ...)
	 * @param 	BOOLEAN 	$unescaped_unicode 	:: *Optional* Default to TRUE ; If FALSE will escape unicode characters
	 * @param 	BOOLEAN 	$htmlsafe 			:: *Optional* Default to TRUE ; If FALSE the JSON will not be HTML-Safe as it will not escape: < > ' " &
	 * @param   INTEGER+ 	$depth 				:: *Optional* Default to 512 ; the maximum depth ; must be greater than zero and no more than 1024 (to keep memory footprint low) !
	 *
	 * @return 	STRING							:: The JSON encoded string
	 */
	public static function json_encode($data, bool $prettyprint=false, bool $unescaped_unicode=true, bool $htmlsafe=true, int $depth=512) : string {
		//-- {{{SYNC-JSON-DEFAULT-AND-MAX-DEPTH}}}
		if((int)$depth <= 0) {
			$depth = 512; // default
		} elseif((int)$depth > 1024) {
			$depth = 1024; // max
		} //end if else
		//--
		$options = 0;
		if(!$unescaped_unicode) {
			if($prettyprint) {
				if($htmlsafe) {
					$options = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE;
				} else {
					$options = JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE;
				} //end if else
			} else {
				if($htmlsafe) {
					$options = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE;
				} else {
					$options = JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE;
				} //end if else
			} //end if else
		} else { // default
			if($prettyprint) {
				if($htmlsafe) {
					$options = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE;
				} else {
					$options = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE;
				} //end if else
			} else {
				if($htmlsafe) {
					$options = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE;
				} else {
					$options = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE;
				} //end if else
			} //end if else
		} //end if else
		//--
		$json = (string) @json_encode($data, $options, (int)$depth); // Fix: must return a string ; mixed data ; depth was added since PHP 5.5
		if((string)$json === '') { // fix if json encode returns FALSE
			self::log_warning(__METHOD__.' # Invalid Encoded JSON for input: '.print_r($data,1));
			$json = 'null';
		} //end if
		//--
		return (string) $json;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Decode JSON strings to PHP native variable(s)
	 *
	 * @param 	STRING 		$json				:: The JSON string
	 * @param 	BOOLEAN		$return_array		:: *Optional* Default to FALSE ; When TRUE, returned objects will be converted into associative arrays (default to TRUE)
	 * @param   INTEGER+ 	$depth 				:: *Optional* Default to 512 ; the maximum depth ; must be greater than zero and no more than 1024 (to keep memory footprint low) !
	 *
	 * @return 	MIXED							:: The PHP native Variable: NULL ; INT ; NUMERIC ; STRING ; ARRAY
	 */
	public static function json_decode(?string $json, bool $return_array=true, int $depth=512) { // mixed
		//-- {{{SYNC-JSON-DEFAULT-AND-MAX-DEPTH}}}
		if((int)$depth <= 0) {
			$depth = 512; // default
		} elseif((int)$depth > 1024) {
			$depth = 1024; // max
		} //end if else
		//-- fix: json decode to decode the exact as encoded using the same depth actually needs the encodingDepth + 1 !
		return @json_decode((string)$json, (bool)$return_array, (int)((int)$depth+1), JSON_BIGINT_AS_STRING); // as json decode depth is added just in PHP 5.5 use the default depth = 512 by now ...
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Serialize PHP variables to a JSON string
	 * This is a safe replacement for PHP serialize() which can break the security if contain unsafe Objects
	 *
	 * @param 	MIXED 		$data			:: The variable to be encoded: numeric, string, array
	 *
	 * @return 	STRING						:: The JSON encoded string
	 */
	public static function seryalize($data) : string {
		//-- seryalize json v.170503
		return (string) self::json_encode($data, false, false, false); // no pretty print, escaped unicode is safer for Redis, no html safe, depth 512
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Unserialize JSON data to PHP native variable(s)
	 * This is a safe replacement for PHP unserialize() which can break the security if contain unsafe Objects
	 *
	 * @param 	STRING 		$y_json			:: The JSON string
	 *
	 * @return 	MIXED						:: The PHP native Variable
	 */
	public static function unseryalize(?string $y_json) { // mixed
		//-- unseryalize json v.170503
		return self::json_decode((string)$y_json, true);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Check if an integer number overflows the minimum or maximum safe int
	 * All numbers over this must use special operators from BCMath to avoid floating point precision issues
	 * On 32-bit platforms the INTEGER is between 		   -2147483648 		to 				 2147483647
	 * On 64-bit platforms the INTEGER is between -9223372036854775808 		to		9223372036854775807
	 *
	 * @param INTEGER NUMBER AS STRING 		$y_number	:: The integer number to be checked
	 *
	 * @return BOOLEAN 									:: TRUE if overflows the max safe integer ; FALSE if is OK (not overflow maximum)
	 */
	public static function check_int_number_overflow($y_number) : bool { // do not enforce a type, will check to be nscalar and numeric !
		//--
		if(!self::is_nscalar($y_number)) {
			return false; // like a string which will be zero if cast to float
		} //end if
		//--
		$overflow = false;
		if( // IMPORTANT: do not cast or pre-format the number to anything before this comparison, by ex if format as float will loose some precision and comparing min float with min int is ... tricky as it will return FALSE ;-)
			((float)abs((float)$y_number) > (int)PHP_INT_MAX)
			OR
			((float)(-1 * abs((float)$y_number)) < (int)PHP_INT_MIN)
		) { // must do both comparisons as this as float min/max is non-symetric
			$overflow = true;
		} //end if
		//--
		return (bool) $overflow;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Check if a decimal number overflows the minimum or maximum safe decimal as precision = 14 (PHP default)
	 * Thus decimal numbers must be between -999999999999.9900 and 999999999999.9900
	 * All numbers over this must use special operators from BCMath to avoid floating point precision issues
	 * This is more intended for decimal numbers like financial operations where the significant decimal digits are important
	 *
	 * @param DECIMAL NUMBER AS STRING 		$y_number	:: The decimal number to be checked
	 *
	 * @return BOOLEAN 									:: TRUE if overflows the max safe decimal ; FALSE if is OK (not overflow maximum)
	 */
	public static function check_dec_number_overflow($y_number) : bool { // do not enforce a type, will check to be nscalar and numeric !
		//--
		if(!self::is_nscalar($y_number)) {
			return false; // like a string which will be zero if cast to float
		} //end if
		//--
		$overflow = false;
		if((float)abs((float)$y_number) > (float)self::DECIMAL_NUM_PRECISION) {
			$overflow = true;
		} //end if else
		//--
		return (bool) $overflow;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Safe Floor a number as FLOAT
	 *
	 * @param 	NUMERIC 	$y_number		:: A numeric value
	 *
	 * @return 	INT							:: An integer number
	 */
	public static function floor_number($y_number, ?string $y_signed=null) : int {
		//--
		// this method fixes a deep bug in PHP, similar with the bug explained below, at cell()
		//--
		$y_number = (float) floatval($y_number);
		//--
		return (int) (string) floor((string)$y_number);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Safe Ceil a number as FLOAT
	 *
	 * @param 	NUMERIC 	$y_number		:: A numeric value
	 *
	 * @return 	INT							:: An integer number
	 */
	public static function ceil_number($y_number, ?string $y_signed=null) : int {
		//--
		// this method fixes a deep bug in PHP, described here: https://www.phphelp.com/t/error-with-ceil-function/14334/2
		// ex: $var = 294.85 / 58.97; echo ceil($var); // will return 6 instead of 5 because it was passed 5 as a float and ran it’s normal operation of rounding up
		//--
		$y_number = (float) floatval($y_number);
		//--
		return (int) (string) ceil((string)$y_number);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Format a number as FLOAT
	 *
	 * @param 	NUMERIC 	$y_number		:: A numeric value
	 * @param 	ENUM		$y_signed		:: Default to '' ; If set to '+' will return (enforce) an UNSIGNED/POSITIVE Number ; If set to '-' will return (enforce) an NEGATIVE Number ; Otherwise if set to NULL or '' will return just a regular SIGNED Number wich can be negative or positive
	 *
	 * @return 	FLOAT						:: An float number
	 */
	public static function format_number_float($y_number, ?string $y_signed=null) : float { // do not make strongtype on number, it may come as string
		//--
		// must be notice not warning ; in production environments cannot control values that come from request ...
		//--
		if(!self::is_nscalar($y_number)) { // array, object or resource
			self::log_notice(__METHOD__.' # The expected (numeric) input value is not nScalar ; fixed as ZERO [0] : '.print_r($y_number,1));
			$y_number = 0;
		} //end if
		if(is_null($y_number)) { // NULL
			$y_number = 0;
		} //end if
		if(is_bool($y_number)) { //  FALSE/TRUE
			$y_number = (int) $y_number; // cast to 0/1
		} //end if
		if((string)trim((string)$y_number) === '') { // empty string ; must check after bool and null !
			$y_number = 0; // cast to 0
		} //end if
		if(is_nan((float)$y_number)) { // must cast to float ; ex: 0/0
			self::log_notice(__METHOD__.' # The expected (numeric) input value is NAN ; fixed as ZERO [0] : '.$y_number);
			$y_number = 0; // NAN is considered overflow
		} //end if
		if(!is_numeric($y_number)) { // must check after check for null and nan ; it returns true also for number as strings ; ex: a non-numeric string
			$y_number = (float) floatval((string)trim((string)$y_number)); // don't log, extract what can, there are many cases when request variables comes malformed, out of control !
		} //end if
		if(is_infinite((float)$y_number)) { // must cast to float ; ex: log(0) = -INF ; -1 * log(0) = INF
			if((float)$y_number < 0) {
				self::log_notice(__METHOD__.' # The expected (numeric) input value is INFINITE[-] ; fixed as ['.(float)PHP_FLOAT_MIN.'] : '.$y_number);
				$y_number = (float) PHP_FLOAT_MIN;
			} elseif((float)$y_number > 0) {
				self::log_notice(__METHOD__.' # The expected (numeric) input value is INFINITE[+] ; fixed as ['.(float)PHP_FLOAT_MAX.'] : '.$y_number);
				$y_number = (float) PHP_FLOAT_MAX;
			} else {
				self::log_notice(__METHOD__.' # The expected (numeric) input value is INFINITE ; fixed as ZERO [0] : '.$y_number);
				$y_number = 0;
			} //end if else
		} //end if
		//--
		// there is no way to check in PHP if a float overflows ... the PHP_FLOAT_MIN and PHP_FLOAT_MAX are just informative ...
		//--
		if((string)$y_signed === '+') { // positive (unsigned) float
			if((float)$y_number < 0) { // {{{SYNC-SMART-FLOAT+}}}
				$y_number = 0; // it must be zero if negative for the all logic in this framework
			} //end if
		} elseif((string)$y_signed === '-') { // negative float
			if((float)$y_number > 0) { // {{{SYNC-SMART-FLOAT-}}}
				$y_number = 0; // it must be zero if positive for the all logic in this framework
			} //end if
		} //end if else
		//--
		return (float) $y_number;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Format a number as INTEGER
	 * On 64-bit platforms the INTEGER is between -9223372036854775808 		to		9223372036854775807
	 *
	 * @param 	NUMERIC 	$y_number		:: A numeric value
	 * @param 	ENUM		$y_signed		:: Default to '' ; If set to '+' will return (enforce) an UNSIGNED/POSITIVE Number ; If set to '-' will return (enforce) an NEGATIVE Number ; Otherwise if set to NULL or '' will return just a regular SIGNED Number wich can be negative or positive
	 *
	 * @return 	INTEGER						:: An integer number
	 */
	public static function format_number_int($y_number, ?string $y_signed=null) : int { // do not make strongtype on number, it may come as string
		//--
		// must be notice not warning ; in production environments cannot control values that come from request ...
		//--
		if(!self::is_nscalar($y_number)) { // array, object or resource
			self::log_notice(__METHOD__.' # The expected (numeric) input value is not nScalar ; fixed as ZERO [0] : '.print_r($y_number,1));
			$y_number = 0;
		} //end if
		if(is_null($y_number)) { // NULL
			$y_number = 0;
		} //end if
		if(is_bool($y_number)) { //  FALSE/TRUE
			$y_number = (int) $y_number; // cast to 0/1
		} //end if
		if((string)trim((string)$y_number) === '') { // empty string ; must check after bool and null !
			$y_number = 0; // cast to 0
		} //end if
		if(is_nan((float)$y_number)) { // must cast to float ; ex 0/0 = NAN
			self::log_notice(__METHOD__.' # The expected (numeric) input value is NAN ; fixed as ZERO [0] : '.$y_number);
			$y_number = 0; // NAN is considered overflow
		} //end if
		if(!is_numeric($y_number)) { // must check after check for null and nan ; it returns true also for number as strings ; ex: a non-numeric string
			$y_number = (float) floatval((string)trim((string)$y_number)); // AS FLOAT !! ; don't log, extract what can, there are many cases when request variables comes malformed, out of control !
		} //end if
		if(is_infinite((float)$y_number)) { // must cast to float ; ex: log(0) = -INF ; -1 * log(0) = INF
			if((float)$y_number < 0) {
				self::log_notice(__METHOD__.' # The expected (numeric) input value is INFINITE[-] ; fixed as ['.(int)PHP_INT_MIN.'] : '.$y_number);
				$y_number = (int) PHP_INT_MIN;
			} elseif((float)$y_number > 0) {
				self::log_notice(__METHOD__.' # The expected (numeric) input value is INFINITE[+] ; fixed as ['.(int)PHP_INT_MAX.'] : '.$y_number);
				$y_number = (int) PHP_INT_MAX;
			} else {
				self::log_notice(__METHOD__.' # The expected (numeric) input value is INFINITE ; fixed as ZERO [0] : '.$y_number);
				$y_number = 0;
			} //end if else
		} //end if
		if(self::check_int_number_overflow($y_number) === true) { // must bind to be in limits
			if((float)$y_number < 0) {
				self::log_notice(__METHOD__.' # The expected (numeric) input value OVERFLOWS[-] the limits ; fixed as ['.(int)PHP_INT_MIN.'] : '.$y_number);
				$y_number = (int) PHP_INT_MIN;
			} elseif((float)$y_number > 0) {
				self::log_notice(__METHOD__.' # The expected (numeric) input value OVERFLOWS[+] the limits ; fixed as ['.(int)PHP_INT_MAX.'] : '.$y_number);
				$y_number = (int) PHP_INT_MAX;
			} else {
				self::log_notice(__METHOD__.' # The expected (numeric) input value OVERFLOWS the limits ; fixed as ZERO [0] : '.$y_number);
				$y_number = 0;
			} //end if else
		} //end if
		//--
		if((string)$y_signed === '+') { // positive (unsigned) integer
			if((int)$y_number < 0) { // {{{SYNC-SMART-INT+}}}
				$y_number = 0; // it must be zero if negative for the all logic in this framework
			} //end if
		} elseif((string)$y_signed === '-') { // negative integer
			if((int)$y_number > 0) { // {{{SYNC-SMART-INT-}}}
				$y_number = 0; // it must be zero if positive for the all logic in this framework
			} //end if
		} //end if
		//--
		return (int) $y_number;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Format a number as DECIMAL (NOTICE: The maximum PHP.INI precision is 14, includding decimals).
	 * Because of the precision, it supports values between -999999999999.9900 and 999999999999.9900 ; If a value overflows limits will return -limit / +limit depends if value is negative or positive
	 * This is a better replacement for the PHP's number_format() which throws a warning if first argument passed is a string since PHP 5.3
	 *
	 * @param 	NUMERIC 			$y_number			:: A numeric value
	 * @param 	INTEGER+			$y_decimals			:: The number of decimal to use (safe value is between 1..13, keeping in mind the 14 max precision) ; Default is 2
	 * @param 	STRING				$y_sep_decimals 	:: The decimal separator symbol as: 	. or , (default is .)
	 * @param 	STRING 				$y_sep_thousands	:: The thousand separator symbol as: 	, or . (default is [none])
	 *
	 * @return 	DECIMAL 								:: A decimal number as string
	 */
	public static function format_number_dec($y_number, $y_decimals=2, ?string $y_sep_decimals='.', ?string $y_sep_thousands='') : string { // do not make strongtype on number or decimals, it may come as string
		//--
		// must be notice not warning ; in production environments cannot control values that come from request ...
		//--
		if(!self::is_nscalar($y_decimals)) {
			self::log_notice(__METHOD__.' # The expected (decimals) input value is not nScalar ; fixed as ZERO [0] : '.print_r($y_decimals,1));
			$y_decimals = 0;
		} //end if
		$y_decimals = (int) self::format_number_int($y_decimals, '+'); // fix decimals
		if($y_decimals < 1) { // 9999999999999.9
			$y_decimals = 1;
		} elseif($y_decimals > 13) { // 0.0000000000001
			$y_decimals = 13;
		} //end if
		//-- fix float
		if(!self::is_nscalar($y_number)) {
			self::log_notice(__METHOD__.' # The expected (numeric) input value is not nScalar ; fixed as ZERO [0] : '.print_r($y_number,1));
			$y_number = 0;
		} //end if
		if(self::check_dec_number_overflow($y_number) === true) {
			if((float)$y_number < 0) {
				self::log_notice(__METHOD__.' # The expected (numeric) input value OVERFLOWS[-] the limits ; fixed as [-'.self::DECIMAL_NUM_PRECISION.'] : '.$y_number); // must be notice not warning ; in production environments cannot control values that come from request ...
				$y_number = (float) (-1 * (float)self::DECIMAL_NUM_PRECISION);
			} elseif((float)$y_number > 0) {
				self::log_notice(__METHOD__.' # The expected (numeric) input value OVERFLOWS[+] the limits ; fixed as ['.self::DECIMAL_NUM_PRECISION.'] : '.$y_number); // must be notice not warning ; in production environments cannot control values that come from request ...
				$y_number = (float) self::DECIMAL_NUM_PRECISION;
			} else {
				self::log_notice(__METHOD__.' # The expected (numeric) input value OVERFLOWS the limits ; fixed as ZERO [0] : '.$y_number); // must be notice not warning ; in production environments cannot control values that come from request ...
				$y_number = 0;
			} //end if
		} //end if
		$y_number = (float) self::format_number_float($y_number);
		//-- by default number_format() returns string, so enforce string as output to keep decimals
		return (string) number_format((float)$y_number, (int)$y_decimals, (string)$y_sep_decimals, (string)$y_sep_thousands); // {{{SYNC-SMART-DECIMAL}}}
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Format a number as DECIMALX (NOTICE: The maximum PHP.INI precision is 14, includding decimals).
	 * DECIMALX is a standard to present number as DECIMAL with fixed decimals length or INTEGER if all decimals are zero
	 * Because of the precision, it supports values between -999999999999.9900 and 999999999999.9900 ; If a value overflows limits will return -limit / +limit depends if value is negative or positive
	 * This is a better replacement for the PHP's number_format() which throws a warning if first argument passed is a string since PHP 5.3
	 *
	 * @param 	NUMERIC 			$y_number			:: A numeric value
	 * @param 	INTEGER+			$y_decimals			:: The number of decimal to use (safe value is between 1..13, keeping in mind the 14 max precision) ; Default is 2
	 * @param 	STRING				$y_sep_decimals 	:: The decimal separator symbol as: 	. or , (default is .)
	 * @param 	STRING 				$y_sep_thousands	:: The thousand separator symbol as: 	, or . (default is [none])
	 *
	 * @return 	DECIMAL 								:: A decimal number as string
	 */
	public static function format_number_dex($y_number, $y_decimals=2, ?string $y_sep_decimals='.', ?string $y_sep_thousands='') : string { // do not make strongtype on number or decimals, it may come as string
		//--
		$number = (string) self::format_number_dec($y_number, $y_decimals, $y_sep_decimals, $y_sep_thousands);
		$y_number = (float) $number;
		if(strpos((string)$y_number, '.') !== false) { // if there are decimals, make sure there are at least xnum
			$y_number = (string) $number;
		} //end if
		//--
		return (string) $y_number;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Safe array count(), for safety, with array type check ; this should be used instead of count() because count(string) returns a non-zero value and can confuse if a string is passed to count instead of an array
	 *
	 * @param ARRAY/MIXED 		$y_arr			:: The array to count elements on ; can be a mixed variable ; if non-array will return zero
	 *
	 * @return INTEGER 							:: The array COUNT of elements, or zero if array is empty or non-array is provided
	 */
	public static function array_size($y_arr) : int { // !!! DO NOT FORCE ARRAY TYPE ON METHOD PARAMETER AS IT HAVE TO TEST ALSO NON-ARRAY VARS !!!
		//--
		if(is_array($y_arr)) {
			return (int) count($y_arr);
		} else {
			return 0;
		} //end if else
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Easy sort for NON-Associative arrays ...
	 *
	 * @param ARRAY 		$y_arr			:: The array to be sorted by a criteria (type, see below)
	 * @param ENUM 			$y_mode			:: The sort type: natsort, sort, rsort, asort, arsort, ksort, krsort
	 *
	 * @return ARRAY 						:: The sorted array
	 */
	public static function array_sort(?array $y_arr, ?string $y_mode) : array {
		//--
		if((int)self::array_size($y_arr) <= 0) {
			return array();
		} //end if
		//--
		switch((string)strtolower((string)$y_mode)) {
			//--
			case 'natsort': // natural sort
				@natsort($y_arr);
				break;
			case 'natcasesort': // natural case-sensitive sort
				@natcasesort($y_arr);
				break;
			case 'sort': // regular sort
				@sort($y_arr);
				break;
			case 'rsort': // regular reverse sort
				@rsort($y_arr);
				break;
			//--
			case 'asort': // associative sort
				@asort($y_arr);
				break;
			case 'arsort': // associative reverse sort
				@arsort($y_arr);
				break;
			case 'ksort': // associative key sort
				@ksort($y_arr);
				break;
			case 'krsort': // associative key reverse sort
				@krsort($y_arr);
				break;
			//--
			default:
				self::log_warning(__METHOD__.' # Invalid Sort Mode: `'.$y_mode.'`');
				return (array) $y_arr;
			//--
		} //end switch
		//--
		if((int)self::array_type_test((array)$y_arr) !== 2) {
			$y_arr = (array) array_values((array)$y_arr); // only for non-associative arrays ; for associative arrays this will lost the keys, don't apply !
		} //end if
		//--
		return (array) $y_arr;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Shuffle for NON-Associative arrays ...
	 *
	 * @param ARRAY 		$y_arr			:: The array to be sorted by a criteria (type, see below)
	 *
	 * @return ARRAY 						:: The sorted array
	 */
	public static function array_shuffle(?array $y_arr) : array {
		//--
		if((int)self::array_size($y_arr) <= 0) {
			return array();
		} //end if
		//--
		shuffle($y_arr);
		//--
		return (array) $y_arr;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Array Get (value) By Key Path (case sensitive)
	 *
	 * @param ARRAY 		$y_arr 					:: The input array
	 * @param STRING 		$y_key_path 			:: The composed key path by levels (Ex: key1.key2) :: case-sensitive
	 * @param STRING 		$y_path_separator 		:: The key path separator (Example: .)
	 *
	 * @return MIXED 		:: The value from the specified array by the specific key path or NULL if the value does not exists
	 */
	public static function array_get_by_key_path(?array $y_arr, ?string $y_key_path, ?string $y_path_separator) { // mixed
		//--
		if((int)self::array_size($y_arr) <= 0) {
			return null;
		} //end if
		//--
		$y_key_path = (string) trim((string)$y_key_path);
		$y_path_separator = (string) trim((string)$y_path_separator);
		//--
		if((string)$y_key_path === '') {
			return null; // dissalow empty key path
		} //end if
		//--
		if((int)strlen((string)$y_path_separator) !== 1) {
			return null; // dissalow empty separator
		} //end if
		//--
		$arr = (array) explode((string)$y_path_separator, (string)$y_key_path);
		$max = (int) count($arr);
		for($i=0; $i<$max; $i++) {
			if((string)trim((string)$arr[$i]) !== '') {
				if(is_array($y_arr)) {
					if(array_key_exists($arr[$i], $y_arr)) {
						$y_arr = $y_arr[$arr[$i]];
					} else {
						$y_arr = null;
						break;
					} //end if
				} else {
					$y_arr = null;
					break;
				} //end if
			} else {
				$y_arr = null;
				break;
			} //end if
		} //end for
		//--
		return $y_arr; // mixed
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Array Test if Key Exist By (Key) Path (case sensitive)
	 *
	 * @param ARRAY 		$y_arr 					:: The input array
	 * @param STRING 		$y_key_path 			:: The composed key path by levels (Ex: key1.key2) :: case-sensitive
	 * @param STRING 		$y_path_separator 		:: The key path separator (Example: .)
	 *
	 * @return BOOL 								:: TRUE if Key Exist / FALSE if NOT
	 */
	public static function array_test_key_by_path_exists(?array $y_arr, ?string $y_key_path, ?string $y_path_separator) : bool {
		//--
		if((int)self::array_size($y_arr) <= 0) {
			return false;
		} //end if
		//--
		$y_key_path = (string) trim((string)$y_key_path);
		$y_path_separator = (string) trim((string)$y_path_separator);
		//--
		if((string)$y_key_path === '') {
			return false; // dissalow empty key path
		} //end if
		//--
		if((int)strlen($y_path_separator) !== 1) {
			return false; // dissalow empty separator
		} //end if
		//--
		$arr = (array) explode((string)$y_path_separator, (string)$y_key_path);
		$max = (int) count($arr);
		$tarr = (array) $y_arr;
		for($i=0; $i<$max; $i++) {
			$arr[$i] = (string) trim((string)$arr[$i]);
			if((string)$arr[$i] !== '') {
				if(!is_array($tarr)) {
					return false;
				} //end if
				if(!array_key_exists((string)$arr[$i], (array)$tarr)) {
					return false;
				} //end if
				$tarr = $tarr[(string)$arr[$i]];
			} //end if
		} //end for
		//--
		return true;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Array Recursive Change Key Case
	 *
	 * @param ARRAY 		$y_arr 					:: The input array
	 * @param ENUM 			$y_mode 				:: Change Mode: LOWER | UPPER
	 *
	 * @return ARRAY 								:: The modified array
	 */
	public static function array_change_key_case_recursive(?array $y_arr, ?string $y_mode) : array {
		//--
		if((int)self::array_size($y_arr) <= 0) { // fix bug if empty array / max nested level
			return array();
		} //end if
		//--
		switch((string)strtoupper((string)$y_mode)) {
			case 'UPPER':
				$case = CASE_UPPER;
				break;
			case 'LOWER':
				$case = CASE_LOWER;
				break;
			default:
				return (array) $y_arr;
		} //end if
		//--
		return (array) array_map(
			function($y_newarr) use($y_mode) {
				if(is_array($y_newarr)) {
					$y_newarr = self::array_change_key_case_recursive($y_newarr, $y_mode);
				} //end if
				return $y_newarr; // mixed
			},
			array_change_key_case($y_arr, $case)
		);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Array Initialize Keys
	 *
	 * @param ARRAY/MIXED 		$y_arr 					:: The input array
	 * @param LIST/ARRAY 		$y_keys 				:: The array keys to initialize: will add these keys to the array assigned with a NULL value only if the key does not exists ; the existing keys will be preserved with their existing values ; must be a non-associative array, as: [ 'key1', 'key2', '', ...] ; a key can be also an empty string
	 *
	 * @return ARRAY 									:: The modified array
	 */
	public static function array_init_keys($y_arr, $y_keys) : array { // do not enforce parameters type, it have a wide usage and detects !
		//--
		if(!is_array($y_arr)) {
			$y_arr = array();
		} //end if
		//--
		if((int)self::array_type_test($y_keys) === 1) {
			$num_keys = (int) self::array_size($y_keys);
			if((int)$num_keys > 0) {
				for($i=0; $i<$num_keys; $i++) {
					if(self::is_nscalar($y_keys[$i])) {
						if(!array_key_exists((string)$y_keys[$i], $y_arr)) {
							$y_arr[(string)$y_keys[$i]] = null;
						} //end if
					} else {
						self::log_warning(__METHOD__.' # Array init key is not nScalar: '.print_r($y_keys[$i],1));
					} //end if else
				} //end for
			} //end if
		} else {
			self::log_warning(__METHOD__.' # Array init keys are not compliant ... must be non-associative type: '.print_r($y_keys,1));
		} //end if
		//--
		return (array) $y_arr;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Test if the Array Type for a given variable
	 *
	 * @param ARRAY 		$y_arr			:: The variable to test
	 *
	 * @return INT/ENUM 					:: Will return the type: 0 = not an array ; 1 = non-associative array (list, sequential array or empty array) ; 2 = associative array (map, non-sequential key/val)
	 */
	public static function array_type_test($y_arr) : int { // !!! DO NOT FORCE ARRAY TYPE ON METHOD PARAMETER $y_arr AS IT HAVE TO TEST ALSO NON-ARRAY VARS !!!
		//--
		if(!is_array($y_arr)) {
			return 0; // not an array
		} //end if
		//--
	//	$is_list = false; // by default consider is non-list (associative array, aka: map)
	//	if(SMART_FRAMEWORK_PHP_HAVE_ARRAY_LIST === true) {
			$is_list = (bool) array_is_list((array)$y_arr); // requires PHP >= 8.1.0 ; faster
	//	} else {
	//		$is_list = (bool) ((array)array_values((array)$y_arr) === (array)$y_arr); // speed-optimized, the fastest with PHP < 8.1 with non-associative large arrays, tested in all scenarios with large or small arrays
	//	} //end if
		//--
		if($is_list === true) {
			return 1; // non-associative array (list, sequential numeric index, 0..n)
		} else {
			return 2; // associative (map, aka: key/val, non-sequential)
		} //end if else
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Array recursive Diff (Dual-Way, from Left to Right and from Right to Left)
	 *
	 * @param ARRAY $array1
	 * @param ARRAY $array2
	 *
	 * @return ARRAY
	 */
	public static function array_diff_assoc_recursive(array $array1, array $array2) : array {
		//--
		$diff1 = (array) self::array_diff_assoc_oneway_recursive((array)$array1, (array)$array2);
		$diff2 = (array) self::array_diff_assoc_oneway_recursive((array)$array2, (array)$array1);
		//--
		return (array) array_merge_recursive((array)$diff1, (array)$diff2);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Array recursive Diff (One Way Only, from Left to Right)
	 *
	 * @param ARRAY $array1
	 * @param ARRAY $array2
	 *
	 * @return ARRAY
	 */
	public static function array_diff_assoc_oneway_recursive(array $array1, array $array2) : array {
		//--
		$difference = [];
		//--
		foreach($array1 as $key => $value) {
			if(is_array($value)) {
				if(!isset($array2[$key]) || !is_array($array2[$key])) {
					$difference[$key] = $value;
				} else {
					$new_diff = self::array_diff_assoc_oneway_recursive($value, $array2[$key]);
					if(!empty($new_diff)) {
						$difference[$key] = $new_diff;
					} //end if
				} //end if else
			} elseif(!array_key_exists($key, $array2) || ($array2[$key] !== $value)) { // !=
				$difference[$key] = $value;
			} //end if else
		} //end foreach
		//--
		return (array) $difference;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Convert an Array to a List String
	 *
	 * @param ARRAY 	$y_arr			:: The Array to be converted: Array(elem1, elem2, ..., elemN)
	 *
	 * @return STRING 					:: The List String: '<elem1>, <elem2>, ..., <elemN>'
	 */
	public static function array_to_list($y_arr) : string { // !!! DO NOT FORCE ARRAY TYPE ON METHOD PARAMETER AS IT HAVE TO WORK ALSO NON-ARRAY VARS !!!
		//--
		$out = '';
		//--
		if((int)self::array_size($y_arr) > 0) { // this also check if it is array
			//--
			$arr = [];
			//--
			foreach($y_arr as $key => $val) {
				//--
				if(!is_array($val)) {
					//--
					$val = (string) trim((string)$val); // must not do strtolower as it is used to store both cases
					$val = (string) str_replace(['<', '>'], ['‹', '›'], (string)$val); // {{{SYNC-SMARTLIST-BRACKET-REPLACEMENTS}}}
					$val = (string) str_replace(',', ';', (string)$val); // fix just on value
					if((string)$val !== '') {
						if(!in_array('<'.$val.'>', (array)$arr)) {
							$arr[] = '<'.$val.'>';
						} //end if
					} //end if
					//--
				} //end if
				//--
			} //end foreach
			//--
			$out = (string) implode(', ', (array)$arr);
			//--
			$arr = array();
			//--
		} //end if else
		//--
		return (string) trim((string)$out);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Convert a List String to Array
	 *
	 * @param STRING 	$y_list			:: The List String to be converted: '<elem1>, <elem2>, ..., <elemN>'
	 * @param BOOLEAN 	$y_trim 		:: *Optional* default is TRUE ; If set to FALSE will not trim the values in the list, in some cases preserve spaces is required
	 *
	 * @return ARRAY 					:: The Array: Array(elem1, elem2, ..., elemN)
	 */
	public static function list_to_array(?string $y_list, bool $y_trim=true) : array {
		//--
		if((string)trim((string)$y_list) === '') {
			return array(); // empty list
		} //end if
		//--
		$y_list = (string) trim((string)$y_list);
		//--
		$arr = (array) explode(',', (string)$y_list);
		$new_arr = [];
		for($i=0; $i<self::array_size($arr); $i++) {
			$arr[$i] = (string) trim((string)$arr[$i]); // must trim outside <> entries because was exploded by ',' and list can be also ', '
			$arr[$i] = (string) str_replace(['<', '>'], ['', ''], (string)$arr[$i]);
			if($y_trim !== false) {
				$arr[$i] = (string) trim((string)$arr[$i]); // trim <> inside values only if explicit required (otherwise preserve inside spaces)
			} //end if
			if((string)trim((string)$arr[$i]) !== '') {
				if(!in_array((string)$arr[$i], (array)$new_arr)) {
					$new_arr[] = (string) $arr[$i];
				} //end if
			} //end if
		} //end for
		//--
		return (array) $new_arr;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Cut a text by a fixed length, if longer than allowed length.
	 * If cut words option is FALSE it may make the string shorted by rolling back until the last space and cutting off the last partial word.
	 * The default cut suffix is (...) but can be disabled using the last parameter.
	 *
	 * @param 	STRING 	$ytxt 				:: The text string to be processed
	 * @param 	STRING 	$ylen 				:: The fixed length of the string
	 * @param 	BOOLEAN	$y_cut_words		:: *Optional* Default TRUE ; if TRUE, will CUT last word to provide a fixed length ; if FALSE will eliminate unterminate last word ; default is TRUE
	 * @param 	ENUM 	$y_suffix 			:: *Optional* Default '...' ; Can be '' or '[...a cutoff-message...]'
	 *
	 * @return 	STRING						:: The processed string (text)
	 */
	public static function text_cut_by_limit(?string $ytxt, ?int $ylen, bool $y_cut_words=true, ?string $y_suffix='...') : string {
		//--
		$ytxt = (string) trim((string)$ytxt);
		$ylen = (int) self::format_number_int($ylen, '+');
		//--
		if((string)$y_suffix === '') {
			$cutoff = (int) $ylen;
		} else {
			$cutoff = (int) self::format_number_int(((int)$ylen - (int)SmartUnicode::str_len((string)$y_suffix)), '+');
		} //end if else
		if($cutoff <= 0) {
			$cutoff = 1;
		} //end if
		//--
		if((int)SmartUnicode::str_len((string)$ytxt) > (int)$cutoff) {
			//--
			$ytxt = (string) SmartUnicode::sub_str((string)$ytxt, 0, (int)$cutoff);
			//--
			if($y_cut_words === false) {
				//-- {{{SYNC-REGEX-TEXT-CUTOFF}}}
				$ytxt = (string) preg_replace('/\s+?(\S+)?$/', '', (string)$ytxt); // cut off last word until first space (if no space, no cut)
				//--
			} //end if
			//--
			$ytxt .= (string) $y_suffix;
			//--
		} //end if
		//--
		return (string) $ytxt;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Easy HTML5 compliant nl2br() ; Will replace new lines (\n) with HTML5 <br> instead of XHTML <br />
	 *
	 * @param STRING 		$y_code			:: The string to apply nl2br()
	 *
	 * @return STRING 						:: The formatted string
	 */
	public static function nl_2_br(?string $y_code, bool $y_trim=true) : string {
		//--
		if($y_trim !== false) {
			$y_code = (string) trim((string)$y_code);
		} //end if
		//--
		return (string) nl2br((string)$y_code, false); // 2nd param is false for not xhtml tags, since PHP 5.3 !!
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Decode XML Entities
	 *
	 * @param STRING 		$str			:: The code to be processed
	 *
	 * @return STRING 						:: The processed Code
	 */
	public static function decode_xml_entities(?string $str) : string {
		//--
		return (string) html_entity_decode((string)$str, ENT_XML1 | ENT_QUOTES, (string)SMART_FRAMEWORK_CHARSET);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Decode HTML Entities
	 *
	 * @param STRING 		$str			:: The code to be processed
	 *
	 * @return STRING 						:: The processed Code
	 */
	public static function decode_html_entities(?string $str) : string {
		//--
		return (string) html_entity_decode((string)$str, ENT_HTML5 | ENT_QUOTES, (string)SMART_FRAMEWORK_CHARSET);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Enhanced strip_tags() :: will revert also special entities like nbsp; and more
	 *
	 * @param ARRAY 		$yhtmlcode		:: HTML Code to be stripped of tags
	 * @param BOOL 			$y_mode			:: Default is TRUE to convert <br> to new lines \n, otherwise (if FALSE) will convert <br> to spaces
	 * @param BOOL 			$ynormalize 	:: Default is TRUE to normalize the code as text, otherwise (if FALSE) will do not use extra normalize feature so the code may be re-used for re-encoding as html (ex: extract markdown) ...
	 *
	 * @return STRING 						:: The processed HTML Code
	 */
	public static function stripTags(?string $yhtmlcode, bool $ynewline=true, bool $ynormalize=true) : string { // {{{SYNC-SMART-STRIP-TAGS-LOGIC}}}
		//-- fix xhtml tag ends and add spaces between tags
		$yhtmlcode = (string) strtr((string)$yhtmlcode, [
			' />' 	=> '> ',
			'/>' 	=> '> ',
			'>' 	=> '> ',
		]);
		//-- remove special tags
		$html_regex_h = [
			'#<head[^>]*?'.'>.*?</head[^>]*?'.'>#si',				// head
			'#<style[^>]*?'.'>.*?</style[^>]*?'.'>#si',				// style
			'#<script[^>]*?'.'>.*?</script[^>]*?'.'>#si',			// script
			'#<noscript[^>]*?'.'>.*?</noscript[^>]*?'.'>#si',		// noscript
			'#<frameset[^>]*?'.'>.*?</frameset[^>]*?'.'>#si',		// frameset
			'#<frame[^>]*?'.'>.*?'.'</frame[^>]*?'.'>#si',			// frame
			'#<iframe[^>]*?'.'>.*?'.'</iframe[^>]*?'.'>#si',		// iframe
			'#<canvas[^>]*?'.'>.*?'.'</canvas[^>]*?'.'>#si',		// canvas
			'#<audio[^>]*?'.'>.*?'.'</audio[^>]*?'.'>#si',			// audio
			'#<video[^>]*?'.'>.*?'.'</video[^>]*?'.'>#si',			// video
			'#<applet[^>]*?'.'>.*?'.'</applet[^>]*?'.'>#si',		// applet
			'#<param[^>]*?'.'>.*?'.'</param[^>]*?'.'>#si',			// param
			'#<object[^>]*?'.'>.*?'.'</object[^>]*?'.'>#si',		// object
			'#<form[^>]*?'.'>.*?'.'</form[^>]*?'.'>#si',			// form
			'#<link[^>]*?'.'>#si',									// link
			'#<img[^>]*?'.'>#si'									// img
		];
		$yhtmlcode = (string) preg_replace((array)$html_regex_h, ' ', (string)$yhtmlcode);
		$yhtmlcode = (string) str_replace(["\r\n", "\r", "\t", "\f"], ["\n", "\n", ' ', ' '], (string)$yhtmlcode);
		//-- replace new line tags
		if($ynewline === true) {
			$replchr = "\n"; // newline
		} else {
			$replchr = ' '; // space
		} //end if else
		$yhtmlcode = (string) str_ireplace(['<br>', '</br>', '<br/>', '<br />'], (string)$replchr, (string)$yhtmlcode);
		//-- strip the tags
		$yhtmlcode = (string) strip_tags((string)$yhtmlcode);
		//-- restore some usual html entities
		if($ynormalize === true) {
			$yhtmlcode = (string) str_ireplace((array)array_keys((array)self::STRIP_HTML_ENTITIES), (array)array_values((array)self::STRIP_HTML_ENTITIES), (string)$yhtmlcode); // must be insensitive replace ... by example &Prime; can be also &prime; ... in this context, using STRIP_HTML_ENTITIES they willnot conflict with wrong entities if using case insensitice since they are unique also in case insensitive
		} //end if
		//-- if new tags may appear after strip tags that is natural as they were encoded already with entities ... ; Anyway, the following can't be used as IT BREAKS TEXT THAT COMES AFTER < which was previous encoded as &lt; !!!
		//$yhtmlcode = (string) strip_tags((string)$yhtmlcode); // [disabled, not needed] fix: after all fixes when reversing entities, new tags can appear that were encoded, so needs run again for safety ...
		//-- restore html unicode entities
		$yhtmlcode = (string) str_replace((array)array_values((array)SmartUnicode::ACCENTED_HTML_ENTITIES), (array)array_keys((array)SmartUnicode::ACCENTED_HTML_ENTITIES), (string)$yhtmlcode);
		//-- try to convert other remaining html entities
		$yhtmlcode = (string) self::decode_html_entities((string)$yhtmlcode);
		//-- clean any other remaining html entities
		if($ynormalize === true) {
			$yhtmlcode = (string) preg_replace('/&\#?([0-9a-z]+);/i', ' ', (string)$yhtmlcode);
		} //end if
		//-- cleanup multiple spaces with just one space
		$yhtmlcode = (string) preg_replace('/[ \\t]+/', ' ', (string)$yhtmlcode); // replace multiple tabs or spaces with one space
		//-- other fixes ; {{{SYNC-FIX-EMPTY-MULTI-LINES-WITH-ONE-LINE}}}
		$yhtmlcode = (string) preg_replace('/^\s*[\n]{2,}/m', '', (string)$yhtmlcode); // fix: replace multiple consecutive lines that may also contain before optional leading spaces
		$yhtmlcode = (string) preg_replace('/[^\S\r\n]+$/m', '', (string)$yhtmlcode); // remove trailing spaces on each line
		//--
		return (string) trim((string)$yhtmlcode);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Test and Fix if unsafe detected for: safe path / safe filename / safe valid name / safe username / safe varname
	 * This is intended to be used against the result of above functions to avoid generate an unsafe file system path (ex: . or .. or / or /. or /..)
	 * Because all the above functions may return an empty (string) result, if unsafe sequences are detected will just fix it by clear the result (enforce empty string is better than unsafe)
	 * It should allow also both: absolute and relative paths, thus if absolute path should be tested later
	 *
	 * @access 		private
	 * @internal
	 *
	 * @return STRING 						:: The fixed (filesys) safe string
	 *
	 */
	public static function safe_fix_invalid_filesys_names(?string $y_fsname) : string {
		//-- v.20231022
		$y_fsname = (string) trim((string)$y_fsname);
		//-- {{{SYNC-SAFE-PATH-CHARS}}} {{{SYNC-CHK-SAFE-PATH}}}
		if(
			((string)$y_fsname === '.') OR
			((string)$y_fsname === '..') OR
			((string)$y_fsname === ':') OR
			((string)$y_fsname === '/') OR
			((string)$y_fsname === '/.') OR
			((string)$y_fsname === '/..') OR
			((string)$y_fsname === '/:') OR
			((string)ltrim((string)$y_fsname, '/')    === '.') OR
			((string)ltrim((string)$y_fsname, '/')    === '..') OR
			((string)ltrim((string)$y_fsname, '/')    === ':') OR
			((string)trim((string)$y_fsname, '/')     === '') OR
			((string)substr((string)$y_fsname, -2, 2) === '/.') OR
			((string)substr((string)$y_fsname, -3, 3) === '/..')
		) {
			$y_fsname = '';
		} //end if
		//--
		return (string) $y_fsname; // returns trimmed value or empty if non-safe
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Create a Safe Path Name to be used to process dynamic build paths to avoid weird path character injections
	 * This should be used for relative or absolute path to files or dirs
	 * It should allow also both: absolute and relative paths, thus if absolute path should be tested later
	 * NOTICE: It may return an empty string if all characters in the path are invalid or invalid path sequences detected, so if empty path name must be tested later
	 * ALLOWED CHARS: [a-zA-Z0-9] _ - . @ # /
	 *
	 * @param STRING 		$y_path			:: Path to be processed
	 * @param STRING 		$ysupresschar	:: The suppression character to replace weird characters ; optional ; default is ''
	 * @param BOOL 			$limit_size 	:: default is FALSE ; if set to TRUE will disallow oversized > 4096
	 *
	 * @return STRING 						:: The safe path ; if invalid will return empty value
	 */
	public static function safe_pathname(?string $y_path, ?string $ysupresschar='', bool $limit_size=false) : string {
		//-- v.20260804
		$y_path = (string) trim((string)$y_path); // force string and trim
		if((string)$y_path === '') {
			return '';
		} //end if
		//--
		if($limit_size === true) {
			if((int)strlen((string)$y_path) > 4096) {
				return '';
			} //end if
		} //end if
		//--
		if(preg_match((string)self::REGEX_SAFE_PATH_NAME, (string)$y_path)) { // {{{SYNC-CHK-SAFE-PATH}}}
			return (string) self::safe_fix_invalid_filesys_names((string)$y_path);
		} //end if
		//--
		$ysupresschar = (string) $ysupresschar; // force string and be sure is lower
		switch((string)$ysupresschar) { // strict control: must not contain any regex backreferences such as: $ as $1.. or \\1
			case '-':
			case '_':
				break;
			default:
				$ysupresschar = '';
		} //end if
		//--
		$y_path = (string) preg_replace((string)self::lower_unsafe_characters(), '', (string)$y_path); // remove dangerous characters
		$y_path = (string) SmartUnicode::utf8_to_iso((string)$y_path); // bring STRING to ISO-8859-1
		$y_path = (string) stripslashes((string)$y_path); // remove any possible back-slashes
		$y_path = (string) self::normalize_spaces((string)$y_path); // normalize spaces to catch null seq.
		//$y_path = (string) str_replace('?', $ysupresschar, $y_path); // replace questionmark (that may come from utf8 decode) ; this is already done below
		$y_path = (string) preg_replace('/[^_a-zA-Z0-9\-\.@\#\/]/', (string)$ysupresschar, (string)$y_path); // {{{SYNC-SAFE-PATH-CHARS}}} suppress any other characters than these, no unicode modifier
		$y_path = (string) preg_replace("/(\.)\\1+/", '.', (string)$y_path); // suppress multiple . dots and replace with single dot
		$y_path = (string) preg_replace("/(\/)\\1+/", '/', (string)$y_path); // suppress multiple // slashes and replace with single slash
		$y_path = (string) str_replace([ '../', './' ], [ '-', '-' ], (string)$y_path); // replace any unsafe path combinations (do not suppress but replace with a fixed character to avoid create security breaches)
		$y_path = (string) trim((string)$y_path); // finally trim it
		//--
		return (string) self::safe_fix_invalid_filesys_names((string)$y_path);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Create a Safe File Name to be used to process dynamic build file names or dir names to avoid weird path character injections
	 * To should be used only for file or dir names (not paths)
	 * NOTICE: DO NOT USE for full paths or full dir paths because will break them, as the / character is supressed
	 * NOTICE: It may return an empty string if all characters in the file/dir name are invalid or invalid path sequences detected, so if empty file/dir name must be tested later
	 * ALLOWED CHARS: [a-zA-Z0-9] _ - . @ #
	 *
	 * @param STRING 		$y_fname		:: File Name or Dir Name to be processed
	 * @param STRING 		$ysupresschar	:: The suppression character to replace weird characters ; optional ; default is ''
	 * @param BOOL 			$limit_size 	:: default is FALSE ; if set to TRUE will disallow oversized > 255
	 *
	 * @return STRING 						:: The safe file or dir name ; if invalid will return empty value
	 */
	public static function safe_filename(?string $y_fname, ?string $ysupresschar='', bool $limit_size=false) : string {
		//-- v.20260804
		$y_fname = (string) trim((string)$y_fname); // force string and trim
		if((string)$y_fname === '') {
			return '';
		} //end if
		//--
		if($limit_size === true) {
			if((int)strlen((string)$y_fname) > 255) {
				return '';
			} //end if
		} //end if
		//--
		if(preg_match((string)self::REGEX_SAFE_FILE_NAME, (string)$y_fname)) { // {{{SYNC-CHK-SAFE-FILENAME}}}
			return (string) self::safe_fix_invalid_filesys_names((string)$y_fname);
		} //end if
		//--
		$ysupresschar = (string) $ysupresschar; // force string and be sure is lower
		switch((string)$ysupresschar) { // DO NOT ALLOW DOT . AS IS SECURITY RISK, replaced below
			case '-':
			case '_':
				break;
			default:
				$ysupresschar = '';
		} //end if
		//--
		$y_fname = (string) self::safe_pathname((string)$y_fname, (string)$ysupresschar, (bool)$limit_size);
		$y_fname = (string) str_replace('/', '-', (string)$y_fname); // replace the path character with a fixed character (do not suppress to avoid create security breaches)
		$y_fname = (string) trim((string)$y_fname); // finally trim it
		//--
		return (string) self::safe_fix_invalid_filesys_names((string)$y_fname);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Create a (RFC, ISO) Safe compliant User Name, Domain Name or Email Address
	 * NOTICE: It may return an empty string if all characters in the given name are invalid or invalid path sequences detected, so if empty name must be tested later
	 * ALLOWED CHARS: [a-z0-9] _ - . @
	 * IF ALLOW UPPERCASE, ALSO ALLOW: [A-Z]
	 *
	 * @param STRING 		$y_name			:: Name to be processed
	 * @param STRING 		$ysupresschar	:: The suppression character to replace weird characters ; optional ; default is ''
	 * @param BOOL 			$y_allow_upper 	:: Allow UpperCase ; *Optional* ; Default is FALSE
	 *
	 * @return STRING 						:: The safe name ; if invalid should return empty value
	 */
	public static function safe_validname(?string $y_name, ?string $ysupresschar='', bool $y_allow_upper=false) : string {
		//-- v.20231119
		$y_name = (string) trim((string)$y_name); // force string and trim
		if((string)$y_name === '') {
			return '';
		} //end if
		//--
		if(
			(
				($y_allow_upper !== true)
				AND
				(preg_match((string)self::REGEX_SAFE_VALID_NAME, (string)$y_name))
			)
			OR
			(
				($y_allow_upper === true)
				AND
				(preg_match((string)self::REGEX_SAFE_VALID_NAME, (string)strtolower((string)$y_name)))
			)
		) {
			return (string) self::safe_fix_invalid_filesys_names((string)$y_name);
		} //end if
		//--
		$ysupresschar = (string) $ysupresschar; // force string and be sure is lower
		switch((string)$ysupresschar) {
			case '-':
			case '_':
				break;
			default:
				$ysupresschar = '';
		} //end if
		//--
		$y_name = (string) self::safe_filename((string)$y_name, (string)$ysupresschar);
		if($y_allow_upper !== true) {
			$y_name = (string) strtolower((string)$y_name); // make all lower chars
		} //end if
		$y_name = (string) str_replace('#', '', (string)$y_name); // replace also diez
		$y_name = (string) trim((string)$y_name);
		//--
		return (string) self::safe_fix_invalid_filesys_names((string)$y_name);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Create a Safe Valid Strict User Name
	 * NOTICE: It may return an empty string if all characters in the given name are invalid or invalid path sequences detected, so if empty name must be tested later
	 * ALLOWED CHARS: [a-z0-9] .
	 *
	 * @param STRING 		$y_name			:: Name to be processed
	 *
	 * @return STRING 						:: The safe name ; if invalid should return empty value
	 */
	public static function safe_username(?string $y_name) : string {
		//-- v.20231119
		$y_name = (string) trim((string)$y_name); // force string and trim
		if((string)$y_name === '') {
			return '';
		} //end if
		//--
		if(preg_match((string)self::REGEX_SAFE_USERNAME, (string)$y_name)) {
			return (string) self::safe_fix_invalid_filesys_names((string)$y_name);
		} //end if
		//--
		$y_name = (string) self::safe_validname((string)$y_name); // cannot use dot as a suppress character because is unsupported by validname
		$y_name = (string) str_replace(['@', '-', '_'], '', (string)$y_name); // replace also @ - _
		$y_name = (string) trim((string)$y_name);
		//--
		return (string) self::safe_fix_invalid_filesys_names((string)$y_name);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Creates a Safe Valid Variable Name
	 * NOTICE: this have a special usage and must allow also 0..9 as prefix because is can be used for other purposes not just for real safe variable names, thus if real safe valid variable name must be tested later (real safe variable names cannot start with numbers ...)
	 * NOTICE: In case of empty string will return Undef____V_a_r
	 * ALLOWED CHARS: [a-z0-9] _
	 * IF ALLOW UPPERCASE, ALSO ALLOW: [A-Z]
	 *
	 * @param STRING 		$y_name				:: Variable Name to be processed
	 * @param BOOL 			$y_allow_upper 		:: Allow UpperCase ; *Optional* ; Default is TRUE
	 * @param BOOL 			$y_allow_empty 		:: Allow Empty ; *Optional* ; Default is TRUE ; if FALSE will allow return an empty value
	 *
	 * @return STRING 							:: The safe variable name ; if invalid instead of returning an empty value, will return an undef var name
	 */
	public static function safe_varname(?string $y_name, bool $y_allow_upper=true, bool $y_allow_empty=false) : string {
		//-- v.20260728
		$y_name = (string) trim((string)$y_name); // force string and trim
		if((string)$y_name === '') {
			if($y_allow_empty !== true) {
				$y_name = (string) self::UNDEF_VAR_NAME;
				if($y_allow_upper === false) {
					$y_name = (string) strtolower((string)$y_name); // must be at the end
				} //end if
			} //end if
			return (string) $y_name;
		} //end if
		//--
		if(preg_match((string)self::REGEX_SAFE_VAR_NAME, (string)$y_name)) {
			if($y_allow_upper === false) {
				$y_name = (string) strtolower((string)$y_name); // must be at the end
			} //end if
			return (string) self::safe_fix_invalid_filesys_names((string)$y_name);
		} //end if
		//--
		$y_name = (string) self::safe_filename((string)$y_name, '-');
		$y_name = (string) str_replace([ '-', '.', '@', '#' ], '', (string)$y_name); // replace the invalid - . @ #
		$y_name = (string) trim((string)$y_name);
		$y_name = (string) self::safe_fix_invalid_filesys_names((string)$y_name);
		//--
		if((string)$y_name === '') {
			if($y_allow_empty !== true) {
				$y_name = (string) self::UNDEF_VAR_NAME;
			} //end if
		} //end if
		if($y_allow_upper === false) {
			$y_name = (string) strtolower((string)$y_name); // must be at the end
		} //end if
		//--
		return (string) $y_name; // this may not be empty, mandatory at least: UNDEF_VAR_NAME
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Creates a Nice Text from an ID
	 *
	 * @param STRING 		$y_str			:: The string to be processed
	 *
	 * @return STRING 						:: Example: `id_one` will be converted to `Id-One`
	 */
	public static function create_idtxt(?string $y_str) : string {
		//--
		if((string)$y_str === '') {
			return '';
		} //end if
		//--
		$y_str = (string) str_replace('_', '-', (string)$y_str);
		$y_str = (string) SmartUnicode::uc_words((string)$y_str);
		//--
		return (string) $y_str;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Creates a Slug (URL safe slug) from a string
	 *
	 * @param STRING 		$y_str			:: The string to be processed
	 * @param BOOLEAN 		$y_lowercase 	:: *OPTIONAL* If TRUE will return the slug with enforced lowercase characters ; DEFAULT is FALSE
	 * @param INTEGER+ 		$y_maxlen 		:: *OPTIONAL* If a positive value greater than zero is supplied here the slug max length will be constrained to this value
	 *
	 * @return STRING 						:: The slug which will contain only: a-z 0-9 _ - (A-Z will be converted to a-z if lowercase is enforced)
	 */
	public static function create_slug(?string $y_str, bool $y_lowercase=false, ?int $y_maxlen=0) : string {
		//--
		if((string)$y_str === '') {
			return '';
		} //end if
		//--
		$y_str = (string) SmartUnicode::deaccent_str((string)trim((string)$y_str));
		$y_str = (string) preg_replace('/[^a-zA-Z0-9_\-]/', '-', (string)$y_str);
		$y_str = (string) trim((string)preg_replace('/[\-]+/', '-', (string)$y_str), '-'); // suppress multiple -
		//--
		if($y_lowercase === true) {
			$y_str = (string) strtolower((string)$y_str);
		} //end if
		//--
		if((int)$y_maxlen > 0) {
			if((int)strlen((string)$y_str) > (int)$y_maxlen) {
				$y_str = (string) substr((string)$y_str, 0, (int)$y_maxlen);
				$y_str = (string) rtrim((string)$y_str, '-');
			} //end if
		} //end if
		//--
		return (string) $y_str;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Creates a compliant HTML-ID (HTML ID used for HTML elements) from a string
	 *
	 * @param STRING 		$y_str			:: The string to be processed
	 *
	 * @return STRING 						:: The HTML-ID which will contain only: a-z A-Z 0-9 _ -
	 */
	public static function create_htmid(?string $y_str) : string {
		//--
		if((string)$y_str === '') {
			return '';
		} //end if
		//--
		return (string) trim((string)preg_replace('/[^a-zA-Z0-9_\-]/', '', (string)$y_str));
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Creates a compliant Js-Var (JavaScript Variable Name) from a string
	 *
	 * @param STRING 		$y_str			:: The string to be processed
	 *
	 * @return STRING 						:: The Js-Var which will contain only: a-z A-Z 0-9 _ $
	 */
	public static function create_jsvar(?string $y_str) : string {
		//--
		if((string)$y_str === '') {
			return '';
		} //end if
		//--
		return (string) trim((string)preg_replace('/[^a-zA-Z0-9_\$]/', '', (string)$y_str));
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Normalize Spaces
	 * This will replace: "\r", "\n", "\t", "\v" = "\x0B", "\0" = "\x00", "\f" = \x0C, "\b", "\a" with normal space ' '
	 *
	 * @param STRING 		$y_txt			:: Text to be normalized
	 *
	 * @return STRING 						:: The normalized text
	 */
	public static function normalize_spaces(?string $y_txt) : string {
		//--
		if((string)$y_txt === '') {
			return '';
		} //end if
		//-- {{{SYNC-NORMALIZE-SPACES}}}
	//	return (string) str_replace(["\r\n", "\r", "\n", "\t", "\v", "\0", "\f", "\b", "\a"], ' ', (string)$y_txt);
		return (string) str_replace(["\r\n", "\r", "\n", "\t", "\v", chr(0), "\f", chr(8), chr(7)], ' ', (string)$y_txt); // bug fix: \b \0 \a will not work in PHP as in other languages (ex: Golang) ...
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Generates an integer random number between min and max using mt_rand() which is4x times faster than rand().
	 * It may use a random seed based on microtime or custom using mt_srand() which uses MT_RAND_MT19937 for PHP >= 7.1
	 * NOTICE: using a time based seed may result in most of the calls to a random number may return the same number which perhaps is not what is expected !!
	 * The min is zero. The max is limited to 2147483647 on most of the platforms.
	 *
	 * @return INTEGER 						:: An integer random number
	 */
	public static function random_number(?int $y_min=0, ?int $y_max=-1, bool $y_mtseed=false) : int {
		//-- PHP 8.1 Fix to avoid deprecation notice float to int conversion
		$y_min = (int) $y_min;
		$y_max = (int) $y_max;
		//-- seed the mt_rand() using mt_srand()
		if($y_mtseed === true) {
			$y_mtseed = (int) (microtime(true) * 10000);
			mt_srand((int)$y_mtseed);
		} //end if
		//-- the mt_rand() is 4x times faster than rand() ; but the max is limited to 2147483647 on most of the platforms
		if((int)$y_min < 0) {
			$y_min = 0;
		} //end if
		if((int)$y_max < 0) {
			$y_max = (int) mt_getrandmax();
		} //end if
		if($y_min > $y_max) {
			$y_min = (int) $y_max;
		} //end if
		//--
		return (int) mt_rand((int)$y_min, (int)$y_max);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Converts from Base64 to Base64s / Base64u (Base64 Safe URL / Base64 URL) by replacing characters as follows:
	 * '+' with '-',
	 * '/' with '_',
	 * '=' with '.' (if padding) or '' (if no padding)
	 *
	 * @param STRING 	$str 				:: The Base64 string to be converted
	 * @param BOOL 		$pad 				:: Use padding ; Default is TRUE ; if set to FALSE will not use padding (`=`:`` instead of `=`:`.`)
	 * @return STRING 						:: The Base64s or Base64u (if no padding) encoded string
	 */
	public static function b64_to_b64s(?string $str, bool $pad=true) : string {
		//--
		if((string)$str === '') {
			return '';
		} //end if
		//--
		$repl = (array) self::CHDIFF_BASE_64s;
		if($pad === false) {
			$repl = (array) self::CHDIFF_BASE_64u;
		} //end if
		//--
		return (string) strtr((string)$str, (array)$repl);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Converts from Base64s / Base64u (Base64 Safe URL / Base64 URL) to Base64 by replacing characters as follows:
	 * '-' with '+',
	 * '_' with '/',
	 * '.' with '=' (optional, if padded, otherwise ignore)
	 *
	 * @param STRING 	$str 				:: The Base64s or Base64u (if no padding) string to be converted
	 * @return STRING 						:: The Base64 string
	 */
	public static function b64s_to_b64(?string $str) : string {
		//--
		if((string)$str === '') {
			return '';
		} //end if
		//--
		return (string) strtr((string)$str, (array)array_flip((array)self::CHDIFF_BASE_64s));
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns the Base64s / Base64u (Base64 Safe URL / Base64 URL) Modified Encoding from a string by replacing the standard base64 encoding as follows:
	 * '+' with '-',
	 * '/' with '_',
	 * '=' with '.' (if padding) or '' (if no padding)
	 *
	 * @param STRING 	$str 				:: The string to be encoded
	 * @param BOOL 		$pad 				:: Use padding ; Default is TRUE ; if set to FALSE will not use padding (`=`:`` instead of `=`:`.`)
	 * @return STRING 						:: The Base64s or Base64u (if no padding) encoded string
	 */
	public static function b64s_enc(?string $str, bool $pad=true) : string {
		//--
		if((string)$str === '') {
			return '';
		} //end if
		//--
		$repl = (array) self::CHDIFF_BASE_64s;
		if($pad === false) {
			$repl = (array) self::CHDIFF_BASE_64u;
		} //end if
		//--
		return (string) strtr((string)self::b64_enc((string)$str), (array)$repl);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns the Decoded string from Base64s / Base64u (Base64 Safe URL / Base64 URL) Encoding by replacing back as follows before applying the standard base64 decoding:
	 * '-' with '+',
	 * '_' with '/',
	 * '.' with '=' (optional, if padded, otherwise ignore)
	 *
	 * @param STRING 	$str 				:: The Base64s or Base64u (if no padding) encoded string
	 * @param BOOL 		$strict 			:: Strict mode: default is FALSE ; set to TRUE for strict decoding (may return null for invalid characters) ; FALSE means non-strict (if the input contains character from outside the base64 alphabet will be silently discarded)
	 * @return STRING 						:: The decoded string
	 */
	public static function b64s_dec(?string $str, bool $strict=false) : string {
		//--
		$str = (string) trim((string)$str);
		if((string)$str === '') {
			return '';
		} //end if
		//--
		return (string) self::b64_dec((string)strtr((string)$str, (array)array_flip((array)self::CHDIFF_BASE_64s)), (bool)$strict);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns the Safet Decoded string from Base64 ; Will Fix the missing padding
	 *
	 * @param STRING 	$str 				:: The Base64 encoded string
	 * @param BOOL 		$strict 			:: Strict mode: default is FALSE ; set to TRUE for strict decoding (may return null for invalid characters) ; FALSE means non-strict (if the input contains character from outside the base64 alphabet will be silently discarded)
	 * @return STRING | NULL 				:: The decoded string ; if base64_decode() will return FALSE, it will return NULL, otherwise will return STRING
	 */
	public static function b64_dec(?string $str, bool $strict=false) : ?string {
		//--
		$str = (string) trim((string)$str);
		if((string)$str === '') {
			return '';
		} //end if
		//--
		$l = (int) ((int)strlen((string)$str) % 4);
		if((int)$l > 0) {
			if((int)$l === 1) { // {{{SYNC-B64-WRONG-PAD-3}}} ; it cannot end with 3 "=" signs ; every 4 characters of base64 encoded string represent exactly 3 bytes, because byte contains 8 bits (2^8), and 64 = 2^6 ; so 4 characters of base-64 encoding can hold up to 2^6 * 2^6 * 2^6 * 2^6 bits, which is exactly 2^8 * 2^8 * 2^8 = 3 bytes
				self::log_notice(__METHOD__.' # Invalid B64 Padding Length, more than 2, L = '.(int)$l);
				return null;
			} //end if
			$str .= (string) str_repeat('=', (int)(4 - (int)$l)); // fix missing padding
		} //end if
		//--
		$str = base64_decode((string)$str, (bool)$strict); // returns: string | false
		if($str === false) {
			self::log_notice(__METHOD__.' # Invalid B64 Content');
			return null;
		} //end if
		//--
		return (string) $str;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns the Base64 Encoded from a string
	 *
	 * @param STRING 	$str 				:: The string to be encoded
	 * @return STRING 						:: The Base64s or Base64u (if no padding) encoded string
	 */
	public static function b64_enc(?string $str) : string {
		//--
		if((string)$str === '') {
			return '';
		} //end if
		//--
		return (string) base64_encode((string)$str);
		//--
	} //END FUNCTION
	//================================================================


	//==============================================================
	/**
	 * Perform the rot13 transform on a string
	 * ! This is not encryption ; It is just simply obfuscate !
	 * When combined with encryption, this can be very powerful ...
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param $str 				The string ; must be ISO-8859-1 character set only !
	 * @return STRING 			The modified string
	 */
	public static function dataRot13(string $str) {
		//--
		return (string) str_rot13((string)$str);
		//--
	} //END FUNCTION
	//==============================================================


	//==============================================================
	/**
	 * Perform the rot13 + reverse transform on a string
	 * ! This is not encryption ; It is just simply obfuscate !
	 * When combined with encryption, this can be very powerful ...
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param $str 				The string ; must be ISO-8859-1 character set only !
	 * @return STRING 			The modified string
	 */
	public static function dataRRot13(string $str) {
		//--
		return (string) strrev((string)self::dataRot13((string)$str));
		//--
	} //END FUNCTION
	//==============================================================


	//================================================================
	/**
	 * Returns the Safe Decoded string from a HEX String
	 * It will validate the string to have an EVEN length not ODD, as required by hex2bin ; if string length is ODD or invalid HEX, a notice will be logged
	 *
	 * Hint: to avoid warnings from hex2bin use this method instead, on invalid input will log just notices
	 *
	 * @param STRING 	$hexstr 			:: The Bin2Hex (HEX) encoded string
	 * @param BOOL 		$ignore_case 		:: Default is TRUE (hex2bin default behaviour, accept both lower/upper case letters and numbers) ; if set to FALSE will accept just lowercase letters and numbers
	 * @param BOOL 		$log_if_invalid 	:: Default is TRUE (hex2bin default behaviour, except that will log notice not warning) ; if set to FALSE will not log at all (useful for input that comes from untrusted sources, ex: URL)
	 * @return STRING 						:: The decoded string or empty string on failure
	 */
	public static function safe_hex_2_bin(?string $hexstr, bool $ignore_case=true, bool $log_if_invalid=true) : string {
		//--
		$hexstr = (string) trim((string)$hexstr);
		if((string)$hexstr === '') {
			return '';
		} //end if
		//-- 1st check to be even length, not odd ; hex2bin requires this to be valid, otherwise will return empty string and exit with a warning (prevent warning)
		$len = (int) strlen((string)$hexstr);
		if((int)($len % 2) !== 0) {
			if($log_if_invalid !== false) {
				self::log_notice(__METHOD__.' # Invalid Input, IS ODD (Length=`'.(int)$len.'`), and must be EVEN: `'.$hexstr.'`');
			} //end if
			return '';
		} //end if
		//-- 2nd handle the case ignore option
		if($ignore_case !== false) {
			if(!\preg_match((string)self::REGEX_SAFE_HEX_STR, (string)$hexstr)) { // pre-check, case sensitive, to avoid make all lower if is already lower
				$hexstr = (string) strtolower((string)$hexstr); // default behaviour of hex2bin is to ignore the case
			} //end if
		} //end if
		//-- 3rd check if all characters matches B16 lower (ignore case option was handled above)
		if((int)strlen((string)$hexstr) !== (int)strspn((string)$hexstr, (string)self::CHARSET_BASE_16)) { // check, case sensitive ; if ignore case was set to TRUE the hex str must be previous converted to all lower characters
			if($log_if_invalid !== false) {
				self::log_notice(__METHOD__.' # Invalid Input, NOT HEX: `'.$hexstr.'`');
			} //end if
			return '';
		} //end if
		//--
		return (string) hex2bin((string)$hexstr);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	// based on idea by: https://github.com/tuupola/base62 # License MIT
	private static function base_asciihex_convert(array $source, int $sourceBase, int $targetBase) : array {
		//--
		$result = [];
		//--
		while($count = count($source)) {
			$quotient = [];
			$remainder = 0;
			for($i = 0; $i !== $count; $i++) {
				$accumulator = $source[$i] + $remainder * $sourceBase;
				//--
				$digit = intdiv($accumulator, $targetBase); // PHP 7+
			//	$digit = ($accumulator - ($accumulator % $targetBase)) / $targetBase; // PHP 5.6-
				//--
				$remainder = $accumulator % $targetBase;
				if(count($quotient) || $digit) {
					$quotient[] = $digit;
				} //end if
			} //end for
			array_unshift($result, $remainder);
			$source = $quotient;
		} //end while
		$source = null;
		//--
		return (array) $result;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	// based on idea by: https://github.com/tuupola/base62 # License MIT
	/**
	 * Safe convert to hex from any of the following bases: 32, 36, 58, 62, 85, 92
	 * In case of error will return an empty string.
	 *
	 * @param STRING 		$encoded			:: A string (baseXX encoded) that was previous encoded using Smart::base_from_hex_convert()
	 * @param INTEGER 		$currentBase		:: The base to convert ; Available source base: 32, 36, 58, 62, 85, 92
	 * @param STRING 		$charset 			:: *OPTIONAL* an alternate charset if non-empty ; if empty (default) the built-in charset will be used
	 * @return STRING 							:: The decoded string (as hex) from the selected base or empty string on error
	 */
	public static function base_to_hex_convert(string $encoded, int $currentBase, string $charset='') : string {
		//--
		$encoded = (string) trim((string)$encoded);
		if((string)$encoded === '') {
			self::log_notice(__METHOD__.' # Empty Input');
			return '';
		} //end if
		//--
		$currentBase = (int) $currentBase;
		$baseCharset = '';
		if((string)trim((string)$charset) !== '') {
			$baseCharset = (string) $charset;
		} else {
			switch((int)$currentBase) { // {{{SYNC-SMART-BASE-CONV-INTERNAL-CHARSETS}}}
				case 32:
					$baseCharset = (string) self::CHARSET_BASE_32;
					break;
				case 36:
					$baseCharset = (string) self::CHARSET_BASE_36;
					break;
				case 58:
					$baseCharset = (string) self::CHARSET_BASE_58;
					break;
				case 62:
					$baseCharset = (string) self::CHARSET_BASE_62;
					break;
				case 85:
					$baseCharset = (string) self::CHARSET_BASE_85;
					break;
				case 92:
					$baseCharset = (string) self::CHARSET_BASE_92;
					break;
				default:
					break;
			} //end switch
		} //end if
		$baseCharset = (string) trim((string)$baseCharset);
		if((string)$baseCharset === '') {
			self::log_warning(__METHOD__.' # Invalid Current Base: `'.(int)$currentBase.'`');
			return '';
		} //end if
		//--
		if((int)strlen((string)$encoded) !== (int)strspn((string)$encoded, (string)$baseCharset)) {
			self::log_notice(__METHOD__.' # Invalid Input, NOT in Current Base ['.(int)$currentBase.']: `'.$encoded.'`');
			return '';
		} //end if
		//--
		$data = (array) str_split((string)$encoded, 1);
		$encoded = null;
		$data = (array) array_map(function($character) use($baseCharset) {
			return strpos($baseCharset, $character); // do not cast, may return FALSE instead of INT
		}, $data);
		//--
		$leadingZeroes = 0;
		while(!empty($data) && (0 === ($data[0] ?? null))) {
			$leadingZeroes++;
			array_shift($data);
		} //end while
		//--
		$converted = (array) self::base_asciihex_convert((array)$data, (int)$currentBase, 256);
		$data = null;
		//--
		if(0 < (int)$leadingZeroes) {
			$converted = (array) array_merge(
				(array) array_fill(0, $leadingZeroes, 0),
				(array) $converted
			);
		} //end if
		//--
		$converted = (string) implode('', (array)array_map('chr', (array)$converted));
		//--
		return (string) bin2hex((string)$converted);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	// based on idea by: https://github.com/tuupola/base62 # License MIT
	/**
	 * Safe convert from hex to any of the following bases: 32, 36, 58, 62, 85, 92
	 * In case of error will return an empty string.
	 *
	 * @param STRING 		$hexstr				:: A hexadecimal string (base16) ; can be from bin2hex($string) or from dechex($integer) but in the case of using dechex must use also left padding with zeros to have an even length of the hex data
	 * @param INTEGER 		$targetBase			:: The base to convert ; Available target base: 32, 36, 58, 62, 85, 92
	 * @param STRING 		$charset 			:: *OPTIONAL* an alternate charset if non-empty ; if empty (default) the built-in charset will be used
	 * @return STRING 							:: The encoded string in the selected base or empty string on error
	 */
	public static function base_from_hex_convert(string $hexstr, int $targetBase, string $charset='') : string {
		//--
		$hexstr = (string) trim((string)$hexstr); // req. hex to allow converting also integer values not only strings as bin2hex($string) ; passing an integer can be done using dechex($integer) will use a different compression, making a shorter converted string ; Ex: bin2hex('2') = 3132 / dec2hex(2) = c !!
		if((string)$hexstr === '') {
			self::log_notice(__METHOD__.' # Empty Input');
			return '';
		} //end if
		//--
		$targetBase = (int) $targetBase;
		$baseCharset = '';
		if((string)trim((string)$charset) !== '') {
			$baseCharset = (string) $charset;
		} else {
			switch((int)$targetBase) { // {{{SYNC-SMART-BASE-CONV-INTERNAL-CHARSETS}}}
				case 32:
					$baseCharset = (string) self::CHARSET_BASE_32;
					break;
				case 36:
					$baseCharset = (string) self::CHARSET_BASE_36;
					break;
				case 58:
					$baseCharset = (string) self::CHARSET_BASE_58;
					break;
				case 62:
					$baseCharset = (string) self::CHARSET_BASE_62;
					break;
				case 85:
					$baseCharset = (string) self::CHARSET_BASE_85;
					break;
				case 92:
					$baseCharset = (string) self::CHARSET_BASE_92;
					break;
				default:
					break;
			} //end switch
		} //end if
		$baseCharset = (string) trim((string)$baseCharset);
		if((string)$baseCharset === '') {
			self::log_warning(__METHOD__.' # Invalid Target Base: `'.(int)$targetBase.'`');
			return '';
		} //end if
		//--
		$source = (string) self::safe_hex_2_bin((string)$hexstr, false, false); // do not ignore case ; ignore logging ; if invalid will log below !
		if((string)$source === '') {
			self::log_notice(__METHOD__.' # Invalid HEX Input: `'.$hexstr.'`');
			return '';
		} //end if
		$hexstr = null; // free mem
		$source = (array) array_map('ord', (array)str_split((string)$source, 1)); // map hex (16) to ascii (256)
		//--
		$leadingZeroes = 0;
		while(!empty($source) && (0 === $source[0])) {
			$leadingZeroes++;
			array_shift($source); // trim off leading zeroes
		} //end while
		//--
		$result = (array) self::base_asciihex_convert((array)$source, 256, (int)$targetBase);
		$source = null;
		//--
		if(0 < (int)$leadingZeroes) {
			$result = (array) array_merge(
				(array) array_fill(0, (int)$leadingZeroes, 0),
				(array) $result
			);
		} //end if
		//--
		return (string) implode('', (array)array_map(function($val) use($baseCharset) {
			return (string) $baseCharset[$val];
		}, (array)$result));
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/* Converts hex (string) to 64-bit integer number
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param INTEGER+ $num
	 * @return STRING
	 */
	 public static function hex_to_int10(?string $hex) : int {
		//--
		$hex = (string) strtolower((string)trim((string)$hex));
		//-- standardize for comparing
		if(strpos((string)$hex, '0x') === 0) {
			$hex = (string) substr((string)$hex, 2);
		} //end if
		//-- add prefix
		$hex = (string) '0x'.trim((string)ltrim((string)$hex, '0'));
		//-- compare with max supported hex on this platform to avoid overflows
		$maxhex = (string) '0x'.trim((string)ltrim((string)self::int10_to_hex((int)PHP_INT_MAX), '0'));
		if(((int)strlen((string)$hex) > (int)strlen((string)$maxhex)) OR ((string)$hex > (string)$maxhex)) {
			self::log_warning(__METHOD__.' # HEX `'.$hex.'` is too large for this platform. Max HEX is: `'.$maxhex.'` as :`'.PHP_INT_MAX.'`');
			$hex = (string) $maxhex;
		} //end if
		//--
		return (int) hexdec((string)$hex);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/* Converts a 64-bit integer number to hex (string)
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param INTEGER+ $num
	 * @return STRING
	 */
	 public static function int10_to_hex(?int $num) : string {
		//--
		$num = (int) $num;
		if($num < 0) {
			$num = 0;
		} //end if
		//--
		$hex = (string) dechex((int)$num);
		$len = (int) strlen((string)$hex);
		if((int)$len <= 0) {
			$hex = '00'; // this should not happen but anyway, it have to be fixed just in the case
		} elseif((int)((int)$len % 2) !== 0) {
			$hex = '0'.$hex; // even zeros padding
		} //end if
		//--
		return (string) $hex;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/* Converts a 64-bit integer number to base62 (string)
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param INTEGER+ $num
	 * @return STRING
	 */
	public static function int10_to_base62_str(?int $num) : string {
		//--
		$num = (int) $num;
		if($num < 0) {
			$num = 0;
		} //end if
		//--
		// METHOD UPGRADED ON 2021.08.12 AS THIS IS SAFER ON ALL 64-bit PLATFORMS
		// THE OLD METHOD IS AVAILABLE ONLY FOR TESTING IN: modules/mod-samples/libs/TestUnitCrypto.php
		//--
		$hex = (string) self::int10_to_hex((int)$num);
		//--
		return (string) self::base_from_hex_convert((string)$hex, 62);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns the valid Net Server ID (to be used in a cluster)
	 * Valid values are 0..1295 (or 00..ZZ if BASE36)
	 */
	public static function net_server_id(bool $base36=false) : string { // {{{SYNC-MIN-MAX-NETSERVER-ID}}}
		//--
		$netserverid = (int) 0;
		if(defined('SMART_FRAMEWORK_NETSERVER_ID')) {
			$netserverid = (int) SMART_FRAMEWORK_NETSERVER_ID;
		} //end if
		//--
		if($netserverid < 0) {
			$netserverid = 0;
		} elseif($netserverid > 1295) {
			$netserverid = 1295;
		} //end if else
		//--
		if($base36 === true) {
			$netserverid = (string) strtoupper((string)sprintf('%02s', (string)base_convert((string)$netserverid, 10, 36))); // 00..ZZ
		} //end if
		//--
		return (string) $netserverid; // return int as string
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Generates a time based entropy as replacement for uniqid() to ensure is unique in time and space.
	 * It is based on a full unique signature in space and time: server name, server unique id, a unique time sequence that repeats once in 1000 years and 2 extremely large (fixed length) random values .
	 * If a suffix is provided will append it.
	 *
	 * @return STRING 						:: variable length Unique Entropy string
	 */
	public static function unique_entropy(?string $y_suffix='', bool $y_use_net_server_id=true) : string {
		//--
		$netserverid = '';
		if($y_use_net_server_id !== false) {
			$netserverid = (string) self::net_server_id();
		} //end if
		//--
		$namespace = '';
		//--
		if(defined('SMART_SOFTWARE_NAMESPACE')) {
			$namespace .= (string) ' `'.trim((string)SMART_SOFTWARE_NAMESPACE).'` ';
		} //end if
		if(defined('SMART_FRAMEWORK_SECURITY_KEY')) {
			$namespace .= (string) ' `'.trim((string)SMART_FRAMEWORK_SECURITY_KEY).'` ';
		} //end if
		//--
		$namespace = (string) trim((string)$namespace);
		//--
		if((string)$namespace === '') {
			$namespace = (string) __METHOD__.'#'.microtime();
		} //end if
		//--
		return (string) 'Namespace:'.$namespace.'NetServer#'.$netserverid.'UUIDUSequence='.self::uuid_13_seq().';UUIDSequence='.self::uuid_10_seq().';UUIDRandStr='.self::uuid_10_str().';UUIDRandNum='.self::uuid_10_num().';'.$y_suffix;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Intended usage: Small scale.
	 * Generates a random, almost unique numeric UUID of 10 characters [0..9] ; Example: 5457229400 .
	 * For the same time moment, duplicate values can happen with a chance of 1 in a 9 million.
	 * Min is: 0000000001 ; Max id: 9999999999 .
	 * Values: 9999999998 .
	 *
	 * @return STRING 						:: the UUID
	 */
	public static function uuid_10_num() : string {
		//--
		$uid = '';
		for($i=0; $i<9; $i++) {
			$rand = (string) self::random_number(0,9);
			$uid .= (string) $rand;
		} //end for
		$rand = (string) self::random_number(1,9);
		$uid .= (string) $rand;
		//--
		return (string) $uid;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Intended usage: Medium scale.
	 * Generates a random, almost unique string (base36) UUID of 10 characters [0..9A..Z] ; Example: Z4C9S6F1H1 .
	 * For the same time moment, duplicate values can occur with a chance of ~ 1 in a 3000 trillion.
	 * Min is: 0A0A0A0A0A (28232883707050) ; Max id: Z9Z9Z9Z9Z9 (3582752942424645) .
	 * Values YZYZYZYZYZ (3554520058717595) .
	 *
	 * @return STRING 						:: the UUID
	 */
	public static function uuid_10_str() : string {
		//--
		$toggle = (int) self::random_number(0, 1);
		//--
		$uid = '';
		for($i=0; $i<10; $i++) {
			if((int)((int)$i % 2) === (int)$toggle) {
				$rand = (string) self::random_number(0,9);
			} else { // alternate nums with chars (this avoid to have ugly words)
				$rand = (string) self::random_number(10,35);
			} //end if else
			$uid .= (string) base_convert((string)$rand, 10, 36);
		} //end for
		//--
		return (string) strtoupper((string)$uid);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Intended usage: Large scale.
	 * Generates a random string (base36) UUID of 10 characters [0..9A..Z] ; Example: 0G1G74W362 .
	 * Intended usage: Medium scale / Sequential / Non-Repeating (never repeats in a period cycle of 1000 years).
	 * This is sequential, date and time based with miliseconds and a randomizer factor to ensure an ~ unique ID.
	 * Duplicate values can occur just in the same milisecond (1000 miliseconds = 1 second) with a chance of ~ 3%
	 * Values: 34 k / sec ; 200 k / min ; 120 mil / hour .
	 *
	 * Advantages: This is one of the most powerful UUID system for medium scale as the ID will never repeat in a large period of time.
	 * Compared with the classic autoincremental IDs this UUID is much better as on the next cycle can fill up unallocated
	 * values and more, because the next cycle occur after so many time there is no risk to re-use some IDs if they were
	 * previous deleted or deactivated in terms of generating confusions with previous records.
	 * The classic autoincremental systems can NOT do this and also, once the max ID is reached the DB table is blocked
	 * as autoincremental records reach the max ID !!!
	 *
	 * Disadvantages: The database connectors require more complexity and must be able to retry within a cycle with
	 * double check before alocating, such UUIDs and must use a pre-alocation table since the UUIDs are time based and if
	 * in the same milisecond more than 1 inserts is allocated they can conflict each other without such pre-alocation !
	 *
	 * Smart.Framework implements the retry + cycle + pre-alocating table as a standard feature
	 * in the bundled PostgreSQL library (connector/plugin) as PostgreSQL can do DDLs in transactions.
	 * Using such functionality with MySQL would be tricky as DDLs will break the transactions, but still usable ;-).
	 * And for SQLite it does not make sense since SQLite is designed for small DBs thus no need for such high scalability ...
	 *
	 * @return STRING 						:: the UUID
	 */
	public static function uuid_10_seq() : string { // v7
		//-- 00 .. RR
		$b10_thousands_year = (int) substr((string)date('Y'), -3, 3); // get last 3 digits from year 000 .. 999
		$b36_thousands_year = (string) sprintf('%02s', (string)base_convert((string)$b10_thousands_year, 10, 36));
		//-- 00000 .. ITRPU
		$b10_day_of_year = (int) (date('z') + 1); // 1 .. 366
		$b10_second_of_day = (int) ((((int)date('H')) * 60 * 60) + ((int)date('i') * 60) + ((int)date('s'))); // 0 .. 86399
		$b10_second_of_year = (int) ($b10_day_of_year * $b10_second_of_day); // 0 .. 31622399
		$b36_second_of_year = (string) sprintf('%05s', (string)base_convert((string)$b10_second_of_year, 10, 36));
		//-- 00 .. RR
		$microtime = (array) explode('.', (string)microtime(true));
		$b10_microseconds = (int) substr((string)trim((string)($microtime[1] ?? null)), 0, 3); // 0 .. 999
		$b36_microseconds = (string) sprintf('%02s', (string)base_convert((string)$b10_microseconds, 10, 36));
		//-- 1 .. Z
		$rand = (string) self::random_number(1, 35); // trick: avoid 0000000000
		$b36_randomizer = (string) sprintf('%01s', (string)base_convert((string)$rand, 10, 36));
		//--
		$uid = (string) trim((string)$b36_thousands_year.$b36_second_of_year.$b36_microseconds.$b36_randomizer);
		//--
		return (string) strtoupper((string)$uid);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Intended usage: Large scale, in a cluster.
	 * Generates a random string (base62) UUID of 12 characters [0..9a..zA..Z] ; Example: 0K4M6V04JM01 .
	 * It is based on Smart::uuid_10_seq() but will append the last two characters in base36 00..ZZ using Smart::net_server_id(true) that represent the Net Server ID in a cluster.
	 * To set the Net Server ID as unique per each running instance of Smart.Framework under the same domain,
	 * set the constant SMART_FRAMEWORK_NETSERVER_ID in etc/init.php with a number between 0..1295 to have a unique number for each instance of Smart.Framework
	 * where supposed all this instances will run in a cluster.
	 * If there is only one instance running and no plans at all to implement a multi-server cluster, makes non-sense to use this function, use instead the Smart::uuid_10_seq()
	 * For how is implemented, read the documentation for the functions: Smart::uuid_10_seq() and Smart::net_server_id(true)
	 *
	 * @return STRING 						:: the UUID
	 */
	public static function uuid_12_seq() : string { // v7
		//--
		return (string) self::uuid_10_seq().self::net_server_id(true);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Intended usage: Very Large scale. Case sensitive.
	 * Generates a random string (base62) UUID of 13 characters [0..9a..zA..Z] ; Example: 00wA0whhw2e9L .
	 * Intended usage: Very Large scale / Sequential / Non-Repeating (never repeats in a period cycle of 9999999 years).
	 * This is sequential, date and time based with miliseconds and a randomizer factor to ensure an ~ unique ID.
	 * Duplicate values can occur just in the same milisecond (1000 miliseconds = 1 second) with a chance of ~ 0.3%
	 * Values: 340000 k / sec ; 2000000 k / min ; 1200000 mil / hour .
	 *
	 * Advantages: This is one of the most powerful UUID system for large scale as the ID will never repeat in a huge period of time.
	 * Compared with the classic autoincremental IDs this UUID is much better as on the next cycle can fill up unallocated
	 * values and more, because the next cycle occur after so many time there is no risk to re-use some IDs if they were
	 * previous deleted or deactivated in terms of generating confusions with previous records.
	 * The classic autoincremental systems can NOT do this and also, once the max ID is reached the DB table is blocked
	 * as autoincremental records reach the max ID !!!
	 *
	 * Disadvantages: The database connectors require more complexity and must be able to retry within a cycle with
	 * double check before alocating, such UUIDs and must use a pre-alocation table since the UUIDs are time based and if
	 * in the same milisecond more than 1 inserts is allocated they can conflict each other without such pre-alocation !
	 *
	 * Smart.Framework implements the retry + cycle + pre-alocating table as a standard feature
	 * in the bundled PostgreSQL library (connector/plugin) as PostgreSQL can do DDLs in transactions.
	 * Using such functionality with MySQL would be tricky as DDLs will break the transactions, but still usable ;-).
	 * And for SQLite it does not make sense since SQLite is designed for small DBs thus no need for such high scalability ...
	 *
	 * @return STRING 						:: the UUID
	 */
	public static function uuid_13_seq() : string { // v1
		//-- YEAR: 0 .. 9999999 in base62 is 0000 .. FXsj
		$b10_10milion_year = (int) substr((string)date('Y'), -7, 7); // get last 7 digits of year
		$b62_10milion_year = (string) sprintf('%04s', self::int10_to_base62_str($b10_10milion_year));
		//-- SECOND OF YEAR: 0 .. 31622399 in base62 is 00000 .. 28GqH
		$b10_day_of_year = (int) (date('z') + 1); // 1 .. 366
		$b10_second_of_day = (int) ((((int)date('H')) * 60 * 60) + ((int)date('i') * 60) + ((int)date('s'))); // 0 .. 86399
		$b10_second_of_year = (int) ($b10_day_of_year * $b10_second_of_day); // 0 .. 31622399
		$b62_second_of_year = (string) sprintf('%05s', self::int10_to_base62_str($b10_second_of_year));
		//-- MICROSECOND: 0 .. 9999999 in base62 is 0000 .. FXsj
		$microtime = (array) explode('.', (string)microtime(true));
		$b10_microseconds = (string) sprintf('%04s', (int)substr((string)trim((string)($microtime[1] ?? null)), 0, 4)); // 0000 .. 9999
		$rand = self::random_number(1, 999); // trick: avoid 0000000000000
		$b10_randomizer = (string) sprintf('%03s', $rand);
		$b10_microseconds .= $b10_randomizer; // append 0000 .. 9999 with 3 more digits 000 .. 999
		$b62_microseconds = (string) sprintf('%04s', self::int10_to_base62_str((int)$b10_microseconds));
		//--
		return (string) $b62_10milion_year.$b62_second_of_year.$b62_microseconds;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Intended usage: Very Large scale, in a cluster. Case sensitive.
	 * Generates a random string (base62) UUID of 15 characters [0..9a..zA..Z] ; Example: 00wA0whhw2e9L01 .
	 * It is based on Smart::uuid_13_seq() but will append the last two characters in base36 00..ZZ using Smart::net_server_id(true) that represent the Net Server ID in a cluster.
	 * To set the Net Server ID as unique per each running instance of Smart.Framework under the same domain,
	 * set the constant SMART_FRAMEWORK_NETSERVER_ID in etc/init.php with a number between 0..1295 to have a unique number for each instance of Smart.Framework
	 * where supposed all this instances will run in a cluster.
	 * If there is only one instance running and no plans at all to implement a multi-server cluster, makes non-sense to use this function, use instead the Smart::uuid_13_seq()
	 * For how is implemented, read the documentation for the functions: Smart::uuid_13_seq() and Smart::net_server_id(true)
	 *
	 * @return STRING 						:: the UUID
	 */
	public static function uuid_15_seq() : string { // v1
		//--
		return (string) self::uuid_13_seq().self::net_server_id(true);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Generates an almost unique BASE36 based UUID of 32 characters [0..9A..Z] ; Example: Y123AY7WK5-9187139702-Z98W7T091K .
	 * This compose as: Smart::uuid_10_seq().'-'.Smart::uuid_10_num().'-'.Smart::uuid_10_str()
	 * Intended usage: Very Large scale.
	 *
	 * @return STRING 						:: the UUID
	 */
	public static function uuid_32() : string {
		//--
		return (string) self::uuid_10_seq().'-'.self::uuid_10_num().'-'.self::uuid_10_str();
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Generates an almost unique BASE36 based UUID of 34 characters [0..9A..Z] ; Example: Y123AY7WK501-9187139702-Z98W7T091K .
	 * This compose as: Smart::uuid_12_seq().'-'.Smart::uuid_10_num().'-'.Smart::uuid_10_str()
	 * Intended usage: Very Large scale, in a cluster.
	 *
	 * @return STRING 						:: the UUID
	 */
	public static function uuid_34() : string {
		//--
		return (string) self::uuid_12_seq().'-'.self::uuid_10_num().'-'.self::uuid_10_str();
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Generates an almost unique BASE62 + BASE36 based UUID of 35 characters [0..9a..zA..Z] ; Example: 00wA0whhw2e9L-9187139702-Z98W7T091K .
	 * This compose as: Smart::uuid_13_seq().'-'.Smart::uuid_10_num().'-'.Smart::uuid_10_str()
	 * Intended usage: Extremely Large scale. Case sensitive.
	 *
	 * @return STRING 						:: the UUID
	 */
	public static function uuid_35() : string {
		//--
		return (string) self::uuid_13_seq().'-'.self::uuid_10_num().'-'.self::uuid_10_str();
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Generates an almost unique BASE62 + BASE36 based UUID of 37 characters [0..9a..zA..Z] ; Example: 00wA0whhw2e9L01-9187139702-Z98W7T091K .
	 * This compose as: Smart::uuid_15_seq().'-'.Smart::uuid_10_num().'-'.Smart::uuid_10_str()
	 * Intended usage: Extremely Large scale, in a cluster. Case sensitive.
	 *
	 * @return STRING 						:: the UUID
	 */
	public static function uuid_37() : string {
		//--
		return (string) self::uuid_15_seq().'-'.self::uuid_10_num().'-'.self::uuid_10_str();
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Generates an almost unique MD5 based UUID of 36 characters [0..9a..f] ; Example: cfcb6c2a-a6e0-f539-141d-083abee19a4e .
	 * The uniqueness of this is based on a full unique signature in space and time: 2 random UUIDS, server name, year/day/month hour:minute:seconds, time, microseconds, a random value 0...9999 .
	 * For the same time moment, duplicates values can occur with a chance of 1 in ~ a 340282366920938586008062602462446642046 .
	 * The Net Server ID can be passed via the $prefix parameter
	 * Intended usage: Large scale. Standard.
	 *
	 * @param STRING $prefix 				:: A prefix to use for more uniqueness entropy ; Ex: can use the Smart::net_server_id()
	 *
	 * @return STRING 						:: the UUID
	 */
	public static function uuid_36(string $prefix='') : string {
		//--
		$hash = (string) md5((string)$prefix.self::unique_entropy('uid36', false)); // by default use no reference to net server id, which can be passed via prefix
		//--
		$uuid  = (string) substr($hash,0,8).'-';
		$uuid .= (string) substr($hash,8,4).'-';
		$uuid .= (string) substr($hash,12,4).'-';
		$uuid .= (string) substr($hash,16,4).'-';
		$uuid .= (string) substr($hash,20,12);
		//--
		return (string) strtolower((string)$uuid);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Generates an almost unique SHA1 based UUID of 45 characters [0..9a..f] ; Example: c02acc84-97f4-0807-b12c-ed6f28dd2078-400c1baf .
	 * The uniqueness of this is based on a full unique signature in space and time: 2 random UUIDS, server name, year/day/month hour:minute:seconds, time, microseconds, a random value 0...9999 .
	 * For the same time moment, duplicates values can occur with a chance of 1 in ~ a 1461501637330903466848266086008062602462446642046 .
	 * The Net Server ID can be passed via the $prefix parameter
	 * Intended usage: Large scale. Standard.
	 *
	 * @param STRING $prefix 				:: A prefix to use for more uniqueness entropy ; Ex: can use the Smart::net_server_id()
	 *
	 * @return STRING 						:: the UUID
	 */
	public static function uuid_45(string $prefix='') : string {
		//--
		$hash = (string) sha1((string)$prefix.self::unique_entropy('uid45', false)); // by default use no reference to net server id, which can be passed via prefix
		//--
		$uuid  = (string) substr($hash,0,8).'-';
		$uuid .= (string) substr($hash,8,4).'-';
		$uuid .= (string) substr($hash,12,4).'-';
		$uuid .= (string) substr($hash,16,4).'-';
		$uuid .= (string) substr($hash,20,12);
		$uuid .= (string) '-'.substr($hash,32,8);
		//--
		return (string) strtolower((string)$uuid);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Remove brackets [] from IPv6 domain for using it as IPv6 address
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param STRING 	$domipv4orv6 		:: The IPv6 domain as [::ffff:127.0.0.1]
	 * @return STRING 						:: The IPv6 address as ::ffff:127.0.0.1
	 */
	public static function ip_domain_to_ip_addr(?string $domipv4orv6) : string {
		//--
		return (string) strtr((string)$domipv4orv6, [ '[' => '', ']' => '' ]); // {{{SYNC-SMART-SERVER-DOMAIN-IPV6-BRACKETS}}}
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Compress an IPv6 address to shortest form, lowercase ; they are also validated
	 * The IPv4 will be returned as they are, they are only validated
	 *
	 * @param STRING 	$ipv4orv6 			:: The IP address ; IPv4 (ex: 127.0.0.1) or IPv6 (ex: ::ffff:127.0.0.1)
	 * @return STRING 						:: The validated (IPV6 also compressed) IP address ; will return an empty string if invalid IP
	 */
	public static function ip_addr_compress(?string $ipv4orv6) : string {
		//--
		// {{{SYNC-IPV6-STORE-SHORTEST-POSSIBLE}}} ; IPV6 addresses may vary .. find a standard form, ex: shortest
		// For IPv4 it returns exact the same ; for IPv6 it returns as, ex: 2001::6dcd:8c74:0:0:0:0 as 2001:0:6dcd:8c74::
		// This should be used when comparing 2 ip addresses because the IPv6 may be in short or long form, so compressing them both before comparing is the best !
		//--
		$ipv4orv6 = (string) trim((string)$ipv4orv6);
		if((string)$ipv4orv6 === '') {
			return '';
		} //end if
		//--
		return (string) trim((string)inet_ntop((string)inet_pton((string)strtolower((string)$ipv4orv6))));
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Compare 2 IP addresses if they are identical
	 * Works for IPv4 / IPv6 (any form, will standardize it using compression)
	 * Will compare them using numeric translation format IP to INTEGER
	 *
	 * @param STRING 	$ip1 				:: The first  IP address to compare
	 * @param STRING 	$ip2 				:: The second IP address to compare
	 * @return BOOL 						:: Will return TRUE if they are identical, valid, non-empty ; FALSE if not identical OR not valid OR empty
	 */
	public static function ip_addr_compare(?string $ip1, ?string $ip2) : bool {
		//--
		// {{{SYNC-IPV6-STORE-SHORTEST-POSSIBLE}}} ; IPV6 addresses may vary .. find a standard form, ex: shortest
		//--
		$ip1 = (string) self::ip_addr_compress((string)$ip1);
		$ip2 = (string) self::ip_addr_compress((string)$ip2);
		//--
		if(((string)$ip1 === '') OR ((string)$ip2 === '')) {
			return false;
		} //end if
		//--
		if((int)ip2long((string)$ip1) !== (int)ip2long((string)$ip2)) {
			return false;
		} //end if
		//--
		return true;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Check if an IPv4 or IPv6 is in range ; doesn't matter what form IPv6 is, will do numeric validation
	 * Works for IPv4 / IPv6 (any form, will standardize it using compression)
	 * Will compare the range and IP using numeric translation format IP to INTEGER
	 *
	 * @param STRING 	$lower_range_ip_address 	:: The lower range IP
	 * @param STRING 	$upper_range_ip_address 	:: The upper range IP
	 * @return BOOL 								:: Will return TRUE if the IP is in range ; FALSE if not
	 */
	public static function ip_addr_in_range(?string $lower_range_ip_address, ?string $upper_range_ip_address, ?string $needle_ip_address) : bool {
			//-- get the numeric reprisentation of the IP Address with IP2long
			$min 	= ip2long((string)$lower_range_ip_address);
			$max 	= ip2long((string)$upper_range_ip_address);
			$needle = ip2long((string)$needle_ip_address);
			//-- then it is as simple as checking whether the needle falls between the lower and upper ranges
			return (bool) (($needle >= $min) AND ($needle <= $max));
			//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Convert the first byte of a string to a value between 0 and 255, replaces PHP ord()
	 * This is a safe replacement for PHP ord(), which since PHP 8.5 expects exactly one byte and will not accept escaped sequence characters
	 * Prior to PHP 8.5 passing '\n' or "\n" was the same ; also '\0' vs  "\0"
	 * Also, in PHP 8.5 neither "\b" or "\f" would not be accepted ; still accepts "\n" | "\r" | "\t"
	 * This is compatible also with PHP 8.4 and lower versions
	 *
	 * @param STRING 	$c 							:: A single byte character that can be escaped such as '\0' | "\0"
	 * @return INTEGER+ 							:: the converted character as byte to a value between 0 and 255
	 */
	public static function safeOrd(?string $c) : int {
		//--
		return (int) ord((string)stripcslashes((string)$c)); // PHP 8.5 deprecation fix: passing '\n' or "\n" to ord() raise a warning in PHP 8.5 as `ord() providing a string that is not one byte long is deprecated`
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * The Info logger.
	 * This will add messages to the App Info Log. (depending if on admin or index, will output into 'tmp/logs/adm/' or 'tmp/logs/idx/')
	 *
	 * @param STRING 	$title			:: The title of the message to be logged
	 * @param STRING 	$message		:: The message to be logged
	 *
	 * @return -						:: This function does not return anything
	 */
	public static function log_info(?string $title, ?string $message) : void {
		//--
		if((defined('SMART_FRAMEWORK_INFO_LOG')) AND is_string(SMART_FRAMEWORK_INFO_LOG) AND ((string)trim((string)SMART_FRAMEWORK_INFO_LOG) !== '') AND (is_dir((string)self::dir_name((string)trim((string)SMART_FRAMEWORK_INFO_LOG))))) { // must use is_dir here to avoid dependency with smart file system lib
			@file_put_contents((string)trim((string)SMART_FRAMEWORK_INFO_LOG), '[INF]'."\t".date('Y-m-d H:i:s O')."\t".self::normalize_spaces($title)."\t".self::normalize_spaces($message)."\n", FILE_APPEND | LOCK_EX);
		} else {
			self::log_notice('INFO-LOG NOT SET :: Logging to Notices ... # Message: '.self::normalize_spaces($title)."\t".self::normalize_spaces($message));
		} //end if else
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * A quick replacement for trigger_error() / E_USER_NOTICE.
	 * This is intended to log APP Level Notices.
	 * This will log the message as NOTICE into the App Error Log.
	 * Notices are logged ONLY for Development Environment (and NOT for Production Environment)
	 *
	 * @param STRING 	$message		:: The message to be triggered
	 *
	 * @return -						:: This function does not return anything
	 */
	public static function log_notice(?string $message) : void {
		//--
		if(SmartEnvironment::ifDevMode() === false) {
			return; // use this only in DEV mode
		} //end if
		//--
		$callerMethod = '';
		if(SMART_FRAMEWORK_LOG_DEBUG_BACKTRACE === true) { // if prod mode
			$callerMethod = (string) self::get_caller_method().' < '."\n";
		} //end if
		//--
		trigger_error('#SMART-FRAMEWORK.NOTICE# '.$callerMethod.$message, E_USER_NOTICE);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * A quick replacement for trigger_error() / E_USER_WARNING.
	 * This is intended to log APP Level Warnings.
	 * This will log the message as WARNING into the App Error Log.
	 *
	 * @param STRING 	$message		:: The message to be triggered
	 *
	 * @return -						:: This function does not return anything
	 */
	public static function log_warning(?string $message) : void {
		//--
		$callerMethod = '';
		if(SMART_FRAMEWORK_LOG_DEBUG_BACKTRACE === true) { // if prod mode
			$callerMethod = (string) self::get_caller_method().' < '."\n";
		} //end if
		//--
		trigger_error('#SMART-FRAMEWORK.WARNING# '.$callerMethod.$message, E_USER_WARNING);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * A quick replacement for trigger_error() / E_USER_ERROR.
	 * Since PHP 8.4 E_USER_ERROR has dissapeared
	 * Fix: E_USER_ERROR was replaced by E_USER_WARNING + a message that must start with: '#SMART-FRAMEWORK.ERROR#' in order to preserve the past behaviour ...
	 * This is intended to log APP Level Errors.
	 * This will log the message as ERROR into the App Error Log and stop the execution (also in the Smart Error Handler will raise a HTTP 500 Code).
	 *
	 * @param STRING 	$message_to_log			:: The message to be triggered
	 * @param STRING 	$message_to_display 	:: *Optional* the message to be displayed (must be html special chars safe)
	 *
	 * @return -								:: This function does not return anything
	 */
	public static function raise_error(?string $message_to_log, ?string $message_to_display='', bool $is_html_message_to_display=false) : void {
		//--
		global $smart_____framework_____last__error;
		global $smart_____framework_____is_html_last__error;
		//--
		$callerMethod = '';
		if(SMART_FRAMEWORK_LOG_DEBUG_BACKTRACE === true) { // if prod mode
			$callerMethod = (string) self::get_caller_method().' < '."\n";
		} //end if
		//--
		if((string)trim((string)$message_to_display) === '') {
			if((string)SMART_FRAMEWORK_ENV === 'prod') { // if prod mode
				$message_to_display = 'See Error Log for More Details'; // avoid empty message to display
				$is_html_message_to_display = false;
			} else {
				if((string)trim((string)$message_to_display) === '') {
					$message_to_display = (string) $callerMethod.$message_to_log;
					$is_html_message_to_display = false;
				} //end if
			} //end if
		} //end if
		//--
		$smart_____framework_____last__error = (string) $message_to_display;
		$smart_____framework_____is_html_last__error = (bool) $is_html_message_to_display;
		//--
		trigger_error('#SMART-FRAMEWORK.ERROR# '.$callerMethod.$message_to_log, E_USER_WARNING); // {{{SF-PHP-EMULATE-E_USER_ERROR}}} ; to emulate the old behaviour of E_USER_ERROR the message must start mandatory with '#SMART-FRAMEWORK.ERROR#'
		die('App Level Raise ERROR. Execution Halted. '.$message_to_display); // normally this line will never be executed because the E_USER_ERROR via Smart Error Handler will die() before ... but this is just in case, as this is a fatal error and the execution should be halted here !
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Disable the current Error/Exception Handlers, for temporary use
	 *
	 * @access 		private
	 * @internal
	 */
	public static function disableErrLog() : void {
		//--
		if(SmartEnvironment::ifDebug()) {
			return;
		} //end if
		//--
		if(self::$SemaphoreAreLogHandlersDisabled !== false) {
			return; // AVOID call this method twice without calling restoreErrLog(), a semaphore is used
		} //end if
		//--
		set_exception_handler(function(){return true;});
		set_error_handler(function(){return true;});
		//--
		self::$SemaphoreAreLogHandlersDisabled = true; // semaphore ON
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Restore the previous Error/Exception Handlers, for temporary use
	 *
	 * @access 		private
	 * @internal
	 */
	public static function restoreErrLog() : void {
		//--
		if(SmartEnvironment::ifDebug()) {
			return;
		} //end if
		//--
		if(self::$SemaphoreAreLogHandlersDisabled !== true) {
			return; // AVOID call this method twice without calling disableErrLog(), a semaphore is used
		} //end if
		//--
		restore_error_handler();
		restore_exception_handler();
		//--
		self::$SemaphoreAreLogHandlersDisabled = false; // semaphore OFF
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	public static function InstantFlush() : void {
		//--
		$output_buffering_status = @ob_get_status();
		//-- type: 0 = PHP_OUTPUT_HANDLER_INTERNAL ; 1 = PHP_OUTPUT_HANDLER_USER
		if(is_array($output_buffering_status) AND array_key_exists('type', $output_buffering_status) AND array_key_exists('chunk_size', $output_buffering_status)) {
			if(((string)$output_buffering_status['type'] === '0') AND ((int)$output_buffering_status['chunk_size'] > 0)) { // avoid to break user level output buffering(s), so enable this just for level zero (internal, if set in php.ini)
				@ob_flush();
			} //end if
		} //end if
		//--
		@flush();
		//--
		return;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Comment out PHP Code from a string
	 *
	 * @access 		private
	 * @internal
	 *
	 * @return STRING
	 *
	 */
	public static function commentOutPhpCode(?string $y_code, array $y_repl=['tag-start' => '<!--? ', 'tag-end' => ' ?-->']) : string {
		//--
		$y_code = (string) $y_code;
		$y_repl = (array)  $y_repl;
		//--
		$tag_start 	= (string) ($y_repl['tag-start'] ?? '');
		$tag_end 	= (string) ($y_repl['tag-end']   ?? '');
		//--
		$tmp_regex_php = [
			'<'.'?php',
			'<'.'?',
			'?'.'>'
		];
		$tmp_regex_htm = [
			(string) $tag_start,
			(string) $tag_start,
			(string) $tag_end
		];
		//--
		return (string) str_ireplace((array)$tmp_regex_php, (array)$tmp_regex_htm, (string)$y_code);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns the Regex Expr. with the lower unsafe characters
	 *
	 * @access 		private
	 * @internal
	 *
	 * @return STRING 						:: A regex expression
	 *
	 */
	public static function lower_unsafe_characters() : string {
		//--
		return '/[\x00-\x08\x0B-\x0C\x0E-\x1F]/'; // all lower dangerous characters: x00 - x1F except: \t = x09 \n = 0A \r = 0D
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns the PHP Class Name from a Namespace Prefixed Class Name
	 *
	 * @access 		private
	 * @internal
	 *
	 * @return STRING 						:: The Class Name
	 *
	 */
	public static function getClassNameWithoutNamespacePrefix(string $class) : string {
		//--
		$class = (string) trim((string)$class);
		//--
		if((string)$class !== '') {
			if(strpos((string)$class, '\\') !== false) {
				$arr = (array) explode('\\', (string)$class);
				$class = (string) array_pop($arr);
				$arr = null;
			} //end if
		} //end if
		//--
		if((string)$class !== '') {
			if(!SmartFrameworkSecurity::ValidateVariableName((string)$class)) {
				$class = '';
			} //end if
		} //end if
		//--
		if((string)$class !== '') {
			return (string) $class;
		} //end if
		//--
		return '_UNDEFINED____CLASS_';
		//--
	} //END FUNCTION
	//================================================================


	//##### DEBUG ONLY


	//================================================================
	/**
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public static function registerInternalCacheToDebugLog() : void {
		//--
		if(SmartEnvironment::ifInternalDebug()) {
			if(SmartEnvironment::ifDebug()) {
				SmartEnvironment::setDebugMsg('extra', '***SMART-CLASSES:INTERNAL-CACHE***', [
					'title' => 'Smart (Base) // Internal Cache',
					'data' => 'Dump of Cfgs:'."\n".print_r(self::$Cfgs,1)
				]);
			} //end if
		} //end if
		//--
		return;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Get Caller Method fro Another Method
	 * This is expensive in execution try limit to minimum the calls
	 * It is VERY EXPENSIVE in production environments, so only use inside here in log_notice, log_warning, raise_error
	 * ! THIS METHOD SHOULD REMAIN PRIVATE !
	 *
	 * @access 		private
	 * @internal
	 *
	 * @return 	STRING						:: The method name or empty if not
	 */
	private static function get_caller_method() : string {
		//--
		$arr = (array) debug_backtrace((int)DEBUG_BACKTRACE_IGNORE_ARGS, 4); //  limit to 4 the number of stack frames returned, we only need to get last method inside the log methods of this class
		if(isset($arr[3])) {
			if(is_array($arr[3])) {
				$class  = (string) trim((string)($arr[3]['class'] ?? null));
				$method = (string) trim((string)($arr[3]['function'] ?? null));
				return (string) ($class ? $class.'::' : '').$method;
			} //end if
		} //end if
		//--
		return '';
		//--
	} //END FUNCTION
	//================================================================


} //END CLASS


//=====================================================================================
//===================================================================================== CLASS END
//=====================================================================================



//=====================================================================================
//===================================================================================== CLASS START
//=====================================================================================


/**
 * Class: SmartFileSysUtils - provides the File System Util functions.
 *
 * This class enforces the use of RELATIVE PATHS to force using correct path access in a web environment application.
 * Relative paths must be relative to the web application folder as folder: `some-folder/` or file: `some-folder/my-file.txt`.
 * Absolute paths are denied by internal checks as they are NOT SAFE in a Web Application from the security point of view ...
 * Also the backward path access like `../some-file-or-folder` is denied from the above exposed reasons.
 * Files and Folders must contain ONLY safe characters as: `[a-z] [A-Z] [0-9] _ - . @ #` ; folders can also contain slashes `/` (as path separators); no spaces are allowed in paths !!
 *
 * NOTICE: To use paths in a safe manner, never add manually a / at the end of a path variable, because if it is empty will result in accessing the root of the file system (/).
 * To handle this in an easy and safe manner, use the function SmartFileSysUtils::addPathTrailingSlash((string)$my_dir) so it will add the trailing slash ONLY if misses but NOT if the $my_dir is empty to avoid root access !
 *
 * <code>
 *
 * // Usage example:
 * SmartFileSysUtils::some_method_of_this_class(...);
 *
 *  //-----------------------------------------------------------------------------------------------------
 *  // SAFE REPLACEMENTS:
 *  // In order to supply a common framework for Unix / Linux but also on Windows,
 *  // because on Windows dir separator is \ instead of / the following functions must be used as replacements:
 *  //-----------------------------------------------------------------------------------------------------
 *  // Smart::real_path()        instead of:        realpath()
 *  // Smart::dir_name()         instead of:        dirname()
 *  // Smart::path_info()        instead of:        pathinfo()
 *  //-----------------------------------------------------------------------------------------------------
 *  // Also, when folders are get from external environments and are not certified if they have
 *  // been converted from \ to / on Windows, those paths have to be fixed using: Smart::fix_path_separator()
 * 	// To check compliancy may use: checkIfSafeFileOrDirName or checkIfSafePath
 *  //-----------------------------------------------------------------------------------------------------
 *
 * </code>
 *
 * @usage  		static object: Class::method() - This class provides only STATIC methods
 *
 * @depends 	classes: Smart, SmartEnvironment ; constants: SMART_FRAMEWORK_CHMOD_DIRS, SMART_FRAMEWORK_CHMOD_FILES, SMART_FRAMEWORK_HTACCESS_FORBIDDEN, SMART_FRAMEWORK_HTACCESS_NOINDEXING
 * @version 	v.20261205
 * @package 	@Core:FileSystem
 *
 */
final class SmartFileSysUtils {

	// ::

	/**
	 * @access 		private
	 * @internal
	 */
	public const APP_DB_FOLDER = '#db/'; // {{{SYNC-APP-DB-FOLDER}}}

	/**
	 * @access 		private
	 * @internal
	 */
	public  const SPECIAL_PATHS   = [ '/', '.', '..', '|', ':', '\\' ]; // {{{SYNC-APP-SPECIAL-PATHS}}}

	/**
	 * @access 		private
	 * @internal
	 */
	private const PROTECTED_PATHS = [ // linux & bsd: well-known protected system paths
		'/', // aka root
		'/#trash', 			'/apps', 			'/applications',
		'/altroot', 		'/backup', 			'/bkp', 			'/bin', 			'/boot',
		'/bsd', 			'/bsd.booted', 		'/bsd.mp', 			'/bsd.rd', 			'/bsd.sp',
		'/cores',			'/dev', 			'/db', 				'/etc',
		'/games', 			'/home', 			'/initrd.img',
		'/lib', 			'/lib32', 			'/lib64', 			'/libexec', 		'/library',
		'/lost+found', 		'/media', 			'/mnt', 			'/opt', 			'/private',
		'/proc', 			'/pkg',				'/rescue', 			'/root', 			'/run',
		'/sbin', 			'/snap',			'/srv', 			'/swapfile', 		'/sys',
		'/system', 			'/tmp', 			'/usr', 			'/users', 			'/var',
		'/vmlinuz', 		'/vol',				'/volumes',			'/www', 			'/zfs',
	];

	private static ?string $sfrootpath = null;

	private static array $cachedStaticDirPaths  = [];
	private static array $cachedStaticFilePaths = [];


	//================================================================
	/**
	 * Return the MAX allowed Upload Size
	 *
	 * @return INTEGER								:: the Max Upload Size in Bytes
	 */
	public static function maxUploadFileSize() : int {
		//--
		$inival = (string) trim((string)ini_get('upload_max_filesize'));
		if((string)$inival === '') {
			return 0;
		} //end if
		//--
		$last = (string) strtoupper((string)substr((string)$inival, -1, 1));
		$value = (int) intval((string)$inival);
		//--
		if((string)$last === 'K') { // kilo
			$value *= 1000;
		} elseif((string)$last === 'M') { // mega
			$value *= 1000 * 1000;
		} elseif((string)$last === 'G') { // giga ; is this used ?
			$value *= 1000 * 1000 * 1000;
		/* unused at the moment
		} elseif((string)$last === 'T') { // tera
			$value *= 1000 * 1000 * 1000 * 1000;
		} elseif((string)$last === 'P') { // peta
			$value *= 1000 * 1000 * 1000 * 1000 * 1000;
		*/
		/* the below unit of measures may overflow the max 64-bit integer value with higher values set in php.ini ... anyway there is no case to upload such large files ...
		} elseif((string)$last === 'E') { // exa
			$value *= 1000 * 1000 * 1000 * 1000 * 1000 * 1000;
		} elseif((string)$last === 'Z') { // zetta
			$value *= 1000 * 1000 * 1000 * 1000 * 1000 * 1000 * 1000;
		} elseif((string)$last === 'Y') { // yotta
			$value *= 1000 * 1000 * 1000 * 1000 * 1000 * 1000 * 1000 * 1000;
		*/
		} //end if else
		//--
		return (int) Smart::format_number_int((int)$value, '+');
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Get the file permissions for a File or Dir, as string
	 * WORKS WITH ABSOLUTE OR RELATIVE PATHS
	 *
	 * <code>
	 *
	 * // To compare a string '0770' as this method may return with an octal chmod as 0777 by example, use the below code:
	 * if(str_pad((string)decoct(0777), 4, '0', STR_PAD_LEFT) === SmartFileSysUtils::getFileOrDirPerms('some/path')) {
	 * 		// OK ...
	 * }
	 *
	 * </code>
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param 	STRING 		$file_or_dir 						:: The path of a file or dir to be verified
	 *
	 * @return 	STRING											:: '' (empty string) if fail or if success may be as example: '0770' or '0660' ...
	 *
	 */
	public static function getFileOrDirPerms(string $file_or_dir) : string { // returns empty string or ex: '0770' | '0660'
		//--
		if((string)trim((string)$file_or_dir) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return '';
		} //end if
		//--
		return (string) trim((string)substr((string)sprintf('%o', (string)fileperms((string)$file_or_dir)), -4)); // will return
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns true if Path is Readable
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/something)
	 *
	 * @param 	STRING 		$relative_path 						:: The relative path to a file or dir to be tested (can be a symlink)
	 *
	 * @return 	BOOL											:: if Path is readable returns TRUE ; otherwise return FALSE
	 */
	public static function pathIsReadable(?string $relative_path) : bool {
		//--
		if((string)trim((string)$relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return false;
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		if(!file_exists((string)$smartRootPath.$relative_path)) {
			return false;
		} //end if
		//--
		if(!is_readable((string)$smartRootPath.$relative_path)) {
			return false;
		} //end if
		//--
		return true;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns true if Path is Writable
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/something)
	 *
	 * @param 	STRING 		$relative_path 						:: The relative path to a file or dir to be tested (can be a symlink)
	 *
	 * @return 	BOOL											:: if Path is writable returns TRUE ; otherwise return FALSE
	 */
	public static function pathIsWritable(?string $relative_path) : bool {
		//--
		if((string)trim((string)$relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return false;
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		if(!file_exists((string)$smartRootPath.$relative_path)) {
			return false;
		} //end if
		//--
		if(!is_writable((string)$smartRootPath.$relative_path)) {
			return false;
		} //end if
		//--
		return true;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns true if Path is Executable
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/something)
	 *
	 * @param 	STRING 		$relative_path 						:: The relative path to a file or dir to be tested (can be a symlink)
	 *
	 * @return 	BOOL											:: if Path is executable returns TRUE ; otherwise return FALSE
	 */
	public static function pathIsExecutable(?string $relative_path) : bool {
		//--
		if((string)trim((string)$relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return false;
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		if(!file_exists((string)$smartRootPath.$relative_path)) {
			return false;
		} //end if
		//--
		if(!is_executable((string)$smartRootPath.$relative_path)) {
			return false;
		} //end if
		//--
		return true;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns true if Path Exists or Path Real Exists, depends if tested with Skip Links or Not
	 * If the path is a symlink but is broken will return FALSE !
	 * Also, if tested with Skip Links set to TRUE, if Path is Link will return FALSE
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/something)
	 *
	 * @param 	STRING 		$relative_path 						:: The relative path to a file or dir to be tested (can be a symlink)
	 * @param 	BOOL 		$skip_links 						:: Default is FALSE ; If set to TRUE (Path Real Exists) and the path is Link will return FALSE (skip links)
	 *
	 * @return 	BOOL											:: if Path exists returns TRUE ; otherwise return FALSE
	 */
	public static function pathExists(?string $relative_path, bool $skip_links=false) : bool {
		//--
		if((string)trim((string)$relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return false;
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		$isLink = (bool) is_link((string)$smartRootPath.$relative_path);
		if(($skip_links === true) AND ($isLink === true)) { // Test for Real Path
			return false;
		} //end if
		//--
		if((file_exists((string)$smartRootPath.$relative_path)) OR ($isLink === true)) { // {{{SYNC-SF-PATH-EXISTS}}}
			return true; // file exists will return false on broken links so also test if it is a link
		} //end if
		//--
		return false;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns the origin of a SymLink
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/something)
	 *
	 * @param 	STRING 		$relative_path 						:: The relative path to a symlink
	 *
	 * @return 	STRING											:: if not a SymLink or the link origin does not exists (broken link) returns EMPTY STRING ; otherwise return the symlink ORIGIN PATH
	 */
	public static function getLinkOrigin(?string $relative_path) : string {
		//--
		if((string)substr((string)$relative_path, -1, 1) === '/') {
			$relative_path = (string) rtrim((string)$relative_path, '/'); // remove trailing slashes
		} //end if
		//--
		if((string)trim((string)$relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return '';
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		if(!is_link((string)$smartRootPath.$relative_path)) { // no need to check if exists, this method does both
			return '';
		} //end if
		//--
		return (string) @readlink((string)$smartRootPath.$relative_path);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Check if a path is a SymLink (checks also if exists)
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/something)
	 *
	 * @param 	STRING 		$relative_path 						:: The relative path to a file or dir to be tested (can be a symlink)
	 *
	 * @return 	BOOL											:: if is a SymLink returns TRUE ; otherwise return FALSE
	 */
	public static function isLink(?string $relative_path) : bool {
		//--
		if((string)trim((string)$relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return false;
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		if(!is_link((string)$smartRootPath.$relative_path)) { // no need to check if exists, this method does both
			return false;
		} //end if
		//--
		return true;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Check if a path is a Dir (checks also if exists)
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/dir)
	 * Can use or not a cached result
	 *
	 * @param 	STRING 		$dir_relative_path 					:: The relative path of dir to be read (can be a symlink to a dir)
	 * @param 	BOOL 		$use_cache 							:: *Optional* ; default is FALSE ; if TRUE will check if exists using cached result
	 *
	 * @return 	BOOL											:: TRUE if dir exists, is not link and path is safe ; FALSE otherwise
	 */
	public static function isDir(?string $dir_relative_path, bool $use_cache=false) : bool {
		//--
		if((string)trim((string)$dir_relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return false;
		} //end if
		//--
		if(!is_array(self::$cachedStaticDirPaths)) {
			self::$cachedStaticDirPaths = [];
		} //end if
		if($use_cache === true) {
			if(array_key_exists((string)$dir_relative_path, (array)self::$cachedStaticDirPaths)) {
				self::$cachedStaticDirPaths[(string)$dir_relative_path]++; // keep number ou accesses
				return (bool) self::$cachedStaticDirPaths[(string)$dir_relative_path];
			} //end if
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		$deny_absolute_path = true;
		if((string)$smartRootPath !== '') { // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}} ; if SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH is non-empty (outside Smart.Framework environment use only), allow absolute paths
			$deny_absolute_path = false;
		} //end if
		//--
		// do not use clearstatcache(), too much overhead and may generate errors on very busy file systems
		//--
		$ok = true;
		if(!is_dir((string)$smartRootPath.$dir_relative_path)) { // no need to check if exists, this method does both
			$ok = false;
		} //end if
		//--
		self::$cachedStaticDirPaths[(string)$dir_relative_path] = (int) $ok; // 0 or 1 (will increment above, if more than 1 access)
		//--
		return (bool) self::$cachedStaticDirPaths[(string)$dir_relative_path];
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Check if a path is a File (checks also if exists)
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/file.ext)
	 * Can use or not a cached result
	 *
	 * @param 	STRING 		$file_relative_path 				:: The relative path of file to be tested (can be a symlink to a file)
	 * @param 	BOOL 		$use_cache 							:: *Optional* ; default is FALSE ; if TRUE will check if exists using cached result
	 *
	 * @return 	BOOL											:: TRUE if file exists and path is safe ; FALSE otherwise
	 */
	public static function isFile(?string $file_relative_path, bool $use_cache=false) : bool {
		//--
		if((string)trim((string)$file_relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return false;
		} //end if
		//--
		if(!is_array(self::$cachedStaticFilePaths)) {
			self::$cachedStaticFilePaths = [];
		} //end if
		if($use_cache === true) {
			if(array_key_exists((string)$file_relative_path, (array)self::$cachedStaticFilePaths)) {
				self::$cachedStaticFilePaths[(string)$file_relative_path]++; // keep number ou accesses
				return (bool) self::$cachedStaticFilePaths[(string)$file_relative_path];
			} //end if
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		$deny_absolute_path = true;
		if((string)$smartRootPath !== '') { // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}} ; if SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH is non-empty (outside Smart.Framework environment use only), allow absolute paths
			$deny_absolute_path = false;
		} //end if
		//--
		// do not use clearstatcache(), too much overhead and may generate errors on very busy file systems
		//--
		$ok = true;
		if(!is_file((string)$smartRootPath.$file_relative_path)) { // no need to check if exists, this method does both
			$ok = false;
		} //end if
		//--
		self::$cachedStaticFilePaths[(string)$file_relative_path] = (int) $ok; // 0 or 1 (will increment above, if more than 1 access)
		//--
		return (bool) self::$cachedStaticFilePaths[(string)$file_relative_path];
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns the File MD5 Checksum of a File
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/file.ext)
	 *
	 * @param 	STRING 		$file_relative_path 				:: The relative path of file to be tested (can be a symlink to a file)
	 *
	 * @return 	STRING											:: the File MD5 Checksum or empty string if does not exists
	 */
	public static function fileSumMd5(?string $file_relative_path) : string {
		//--
		if((string)trim((string)$file_relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return '';
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		if(!is_file((string)$smartRootPath.$file_relative_path)) {
			return '';
		} //end if
		//--
		return (string) md5_file((string)$smartRootPath.$file_relative_path);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns the File SHA1 Checksum of a File
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/file.ext)
	 *
	 * @param 	STRING 		$file_relative_path 				:: The relative path of file to be tested (can be a symlink to a file)
	 *
	 * @return 	STRING											:: the File SHA1 Checksum or empty string if does not exists
	 */
	public static function fileSumSha1(?string $file_relative_path) : string {
		//--
		if((string)trim((string)$file_relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return '';
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		if(!is_file((string)$smartRootPath.$file_relative_path)) {
			return '';
		} //end if
		//--
		return (string) sha1_file((string)$smartRootPath.$file_relative_path);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns the File Size of a File
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/file.ext)
	 *
	 * @param 	STRING 		$file_relative_path 				:: The relative path of file to be tested (can be a symlink to a file)
	 *
	 * @return 	INT												:: the File Size or zero if does not exists
	 */
	public static function fileSize(?string $file_relative_path) : int {
		//--
		if((string)trim((string)$file_relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return 0;
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		if(!is_file((string)$smartRootPath.$file_relative_path)) {
			return 0;
		} //end if
		//--
		return (int) filesize((string)$smartRootPath.$file_relative_path);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns the Creation Time of a File or a Dir
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/file.ext ; or: path/to/a/dir)
	 *
	 * @param 	STRING 		$file_or_dir_relative_path 			:: The relative path of file or dir to be tested (can be a symlink to a file or dir)
	 *
	 * @return 	INT												:: the Creation Time or zero if does not exists
	 */
	public static function fileOrDirCTime(?string $file_or_dir_relative_path) : int {
		//--
		if((string)trim((string)$file_or_dir_relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return 0;
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		if(!file_exists((string)$smartRootPath.$file_or_dir_relative_path)) {
			return 0;
		} //end if
		//--
		return (int) filectime((string)$smartRootPath.$file_or_dir_relative_path);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Returns the Modification Time of a File or a Dir
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/file.ext ; or: path/to/a/dir)
	 *
	 * @param 	STRING 		$file_or_dir_relative_path 			:: The relative path of file or dir to be tested (can be a symlink to a file or dir)
	 *
	 * @return 	INT												:: the Modification Time or zero if does not exists
	 */
	public static function fileOrDirMTime(?string $file_or_dir_relative_path) : int {
		//--
		if((string)trim((string)$file_or_dir_relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return 0;
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		if(!file_exists((string)$smartRootPath.$file_or_dir_relative_path)) {
			return 0;
		} //end if
		//--
		return (int) filemtime((string)$smartRootPath.$file_or_dir_relative_path);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================ READ UPLOADED FILE
	/**
	 * Get (Reads and return) one Uploaded File
	 * Supports just Single File Uploads
	 *
	 * @param STRING 	$var_name					:: The HTML Variable Name
	 * @param INTEGER 	$max_size					:: The max file size in bytes that would be accepted ; set to zero for allow maximum size supported by PHP via INI settings ; DEFAULT is zero
	 * @param STRING	$allowed_extensions			:: The list of allowed file extensions ; Default is '' ; Example to restrict to several extensions: '<ext1>,<ext2>,...<ext100>,...' ; set to empty string to allow all extenstions supported via Smart.Framework INI: SMART_FRAMEWORK_ALLOW_UPLOAD_EXTENSIONS / SMART_FRAMEWORK_DENY_UPLOAD_EXTENSIONS
	 * @return ARRAY								:: array [ status => 'OK' | 'WARN' | 'ERR', 'message' => '' | 'WARN Message' | 'ERR Message', 'msg-code' => 0..n, 'filename' => '' | 'filename.ext', 'filetype' => '' | 'ext', 'filesize' => Bytes, 'filecontent' => '' | 'the Contents of the file ...' ]
	 */
	public static function getUploadedFile(?string $var_name, int $max_size=0, ?string $allowed_extensions='') : array {
		//-- {{{SYNC-HANDLE-F-UPLOADS}}} v.20220509
		$var_name 	= (string) trim((string)$var_name);
		if((int)$max_size <= 0) {
			$max_size = (int) self::maxUploadFileSize();
		} //end if
		$allowed_extensions = (string) trim((string)$allowed_extensions);
		//--
		$out = [
			'status' 		=> 'ERR', 			// 'OK' | 'WARN' | 'ERR'
			'message' 		=> '???', 			// '' | 'WARN Message' | 'ERR Message'
			'msg-code' 		=> -999, 			// Message Code
			'filename' 		=> '', 				// '' | 'filename.ext'
			'filetype' 		=> '', 				// '' | 'ext'
			'filesize' 		=> 0, 				// Bytes
			'filecontent' 	=> '' 				// '' | 'the Contents of the file ...'
		];
		//--
		if((string)$var_name === '') {
			$out['status'] = 'ERR';
			$out['message'] = 'Empty File VarName for Upload';
			$out['msg-code'] = 2;
			return (array) $out;
		} //end if
		//--
		if((int)Smart::array_size($_FILES) <= 0) {
			$out['status'] = 'WARN';
			$out['message'] = 'No files uploads detected ...';
			$out['msg-code'] = 1;
			return (array) $out;
		} //end if
		if((!isset($_FILES[$var_name])) OR (!is_array($_FILES[$var_name]))) {
			$out['status'] = 'WARN';
			$out['message'] = 'No files uploads detected for `'.$var_name.'` ...';
			$out['msg-code'] = 1;
			return (array) $out;
		} //end if
		//--
		$the_upld_file_name 	= (string) $_FILES[$var_name]['name'];
		$the_upld_file_tmpname 	= (string) $_FILES[$var_name]['tmp_name'];
		$the_upld_file_error 	= (int)    $_FILES[$var_name]['error'];
		//--
		$the_upld_file_tmpname = (string) trim((string)$the_upld_file_tmpname);
		if((string)$the_upld_file_tmpname === '') {
			$out['status'] = 'WARN';
			$out['message'] = 'No File Uploaded (Empty TMP Name) ...';
			$out['msg-code'] = 3;
			return (array) $out;
		} //end if
		//-- check if file extension is allowed
		$tmp_fext = (string) strtolower((string)self::extractPathFileExtension((string)$the_upld_file_name)); // get the extension
		if((string)$allowed_extensions !== '') {
			if(stripos((string)$allowed_extensions, '<'.$tmp_fext.'>') === false) {
				$out['status'] = 'WARN';
				$out['message'] = 'Upload Failed: The uploaded file extension is not in the current custom allowed extensions list for file: '.$the_upld_file_name;
				$out['msg-code'] = 8;
				return (array) $out;
			} //end if
		} //end if
		//-- check for upload errors
		$up_err = '';
		$up_code = 0;
		switch((int)$the_upld_file_error) {
			case UPLOAD_ERR_OK:
				// OK, no error
				break;
			case UPLOAD_ERR_INI_SIZE:
				$up_code = 101;
				$up_err = 'UPLOAD ERROR: The uploaded file exceeds the upload_max_filesize directive in php.ini';
				break;
			case UPLOAD_ERR_FORM_SIZE:
				$up_code = 102;
				$up_err = 'UPLOAD ERROR: The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form';
				break;
			case UPLOAD_ERR_PARTIAL:
				$up_code = 103;
				$up_err = 'UPLOAD ERROR: The uploaded file was only partially uploaded';
				break;
			case UPLOAD_ERR_NO_FILE:
				$up_code = 104;
				$up_err = 'UPLOAD ERROR: No file was uploaded';
				break;
			case UPLOAD_ERR_NO_TMP_DIR:
				$up_code = 105;
				$up_err = 'UPLOAD ERROR: Missing a temporary folder';
				break;
			case UPLOAD_ERR_CANT_WRITE:
				$up_code = 106;
				$up_err = 'UPLOAD ERROR: Failed to write file to disk';
				break;
			case UPLOAD_ERR_EXTENSION:
				$up_code = 107;
				$up_err = 'UPLOAD ERROR: File upload stopped by extension';
				break;
			default:
				$up_code = 108;
				$up_err =  'UPLOAD ERROR: Unknown error ...';
		} //end switch
		if((string)$up_err !== '') {
			$out['status'] = 'ERR';
			$out['message'] = (string) $up_err.' for file: '.$the_upld_file_name;
			$out['msg-code'] = (int) $up_code;
			return (array) $out;
		} //end if
		//-- check if is a real uploaded file
		if(!is_uploaded_file((string)$the_upld_file_tmpname)) {
			$out['status'] = 'ERR';
			$out['message'] = 'UPLOAD ERROR: Cannot find the uploaded data for file: '.$the_upld_file_name.' at: '.$the_upld_file_tmpname;
			$out['msg-code'] = 11;
			return (array) $out;
		} //end if
		//-- check size
		$fsize_upld = (int) filesize((string)$the_upld_file_tmpname); // this is an absolute path, not compatibe with SmartFileSysUtils::fileSize()
		if((int)$fsize_upld <= 0) { // dissalow upload empty files, does not make sense or there was an error !!!
			$out['status'] = 'WARN';
			$out['message'] = 'Upload Failed: File is empty: '.$the_upld_file_name;
			$out['msg-code'] = 12;
			return (array) $out;
		} elseif((int)$fsize_upld > (int)$max_size) {
			$out['status'] = 'WARN';
			$out['message'] = 'Upload Failed: File is oversized: '.$the_upld_file_name;
			$out['msg-code'] = 13;
			return (array) $out;
		} //end if
		//-- all ok
		$out['status'] = 'OK';
		$out['message'] = '';
		$out['msg-code'] = 0;
		$out['filename'] = (string) $the_upld_file_name;
		$out['filetype'] = (string) $tmp_fext;
		$out['filecontent'] = (string) file_get_contents(
			(string) $the_upld_file_tmpname,
			false, // don't use include path
			null,  // context resource
			0 // start from begining (negative offsets still don't work)
		);
		$out['filesize'] = (int) strlen($out['filecontent']);
		//--
		return (array) $out;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Read a File
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/file.ext)
	 * It does not use safe lock checks
	 *
	 * @param 	STRING 		$file_relative_path 				:: The relative path of file to be read (can be a symlink to a file)
	 * @param 	INTEGER+	$length 							:: *Optional* ; DEFAULT is NULL ; If NULL or <= 0 will read the entire file ; If > 0 (ex: 100) will read only the first 100 bytes fro the file or less if the file size is under 100 bytes
	 * @param 	BOOL 		$dont_read_if_overSized 			:: *Optional* ; DEFAULT is FALSE ; if set to TRUE and a Max length is Set the file will not be read if size is more than max length
	 * @param 	BOOL 		$allow_protected_relative_paths 	:: If set to TRUE will allow operating Protected Relative Paths (starting with a `#`)
	 *
	 * @return 	STRING											:: The file contents or an empty string if file not found or cannot read file or other error cases
	 */
	public static function readFile(?string $file_relative_path, ?int $length=null, bool $dont_read_if_overSized=false, bool $allow_protected_relative_paths=false) : string {
		//--
		return (string) self::fsFileRead((string)$file_relative_path, (int)$length, (bool)$dont_read_if_overSized, false, (bool)$allow_protected_relative_paths); // use NO cache
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Read a Static File
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/file.ext)
	 * It does not use safe lock checks
	 *
	 * IMPORTANT: It will check if File Exists using a cached result to avoid overload File System checks ; this is intended to be used for static files which do not change between executions
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param 	STRING 		$file_relative_path 				:: The relative path of file to be read (can be a symlink to a file)
	 * @param 	INTEGER+	$length 							:: *Optional* ; DEFAULT is NULL ; If NULL or <= 0 will read the entire file ; If > 0 (ex: 100) will read only the first 100 bytes fro the file or less if the file size is under 100 bytes
	 * @param 	BOOL 		$dont_read_if_overSized 			:: *Optional* ; DEFAULT is FALSE ; if set to TRUE and a Max length is Set the file will not be read if size is more than max length
	 * @param 	BOOL 		$allow_protected_relative_paths 	:: If set to TRUE will allow operating Protected Relative Paths (starting with a `#`)
	 *
	 * @return 	STRING											:: The file contents or an empty string if file not found or cannot read file or other error cases
	 */
	public static function readStaticFile(?string $file_relative_path, ?int $length=null, bool $dont_read_if_overSized=false, bool $allow_protected_relative_paths=false) : string {
		//--
		return (string) self::fsFileRead((string)$file_relative_path, (int)$length, (bool)$dont_read_if_overSized, true, (bool)$allow_protected_relative_paths); // use cache
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * READ A FILE or a STATIC FILE.
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/file.ext)
	 * It does not use safe lock checks
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param 	STRING 		$file_relative_path 				:: The relative path of file to be read (can be a symlink to a file)
	 * @param 	INTEGER+	$length 							:: If NULL or <= 0 will read the entire file ; If > 0 (ex: 100) will read only the first 100 bytes fro the file or less if the file size is under 100 bytes
	 * @param 	BOOL 		$dont_read_if_overSized 			:: If set to TRUE and a Max length is Set the file will not be read if size is more than max length
	 * @param 	BOOL 		$use_cache 							:: *Optional* ; default is FALSE ; if TRUE will check if exists using cached result
	 * @param 	BOOL 		$allow_protected_relative_paths 	:: If set to TRUE will allow operating Protected Relative Paths (starting with a `#`)
	 *
	 * @return 	STRING											:: The file contents or an empty string if file not found or cannot read file or other error cases
	 */
	private static function fsFileRead(?string $file_relative_path, ?int $length, bool $dont_read_if_overSized, bool $use_cache, bool $allow_protected_relative_paths) : string {
		//--
		if((string)trim((string)$file_relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return '';
		} //end if
		//--
		$length = (int) $length;
		if((int)$length <= 0) {
			$length = 0;
		} //end if
		//--
		// do not use clearstatcache(), too much overhead and may generate errors on very busy file systems
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		$deny_absolute_path = true;
		if((string)$smartRootPath !== '') { // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}} ; if SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH is non-empty (outside Smart.Framework environment use only), allow absolute paths
			$deny_absolute_path = false;
		} //end if
		//--
		if(
			((int)self::checkIfSafePath((string)$file_relative_path,                true,                      (bool)$allow_protected_relative_paths) !== 1) // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-PATH-ALWAYS}}} ; disallow absolute, this should be always relative path !
			OR
			((int)self::checkIfSafePath((string)$smartRootPath.$file_relative_path, (bool)$deny_absolute_path, (bool)$allow_protected_relative_paths) !== 1) // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}}
		) {
			Smart::log_warning(__METHOD__.' # Unsafe or Disallowed Path: `'.$file_relative_path.'`');
			return '';
		} //end if
		//--
		if(self::isFile((string)$file_relative_path, (bool)$use_cache) !== true) {
			Smart::log_warning(__METHOD__.' # File Path is Invalid: Empty / Unsafe / Not Found / Not Readable: `'.$smartRootPath.$file_relative_path.'`');
			return '';
		} //end if
		//--
		if(!is_readable((string)$smartRootPath.$file_relative_path)) {
			Smart::log_warning(__METHOD__.' # Failed to Read a File, Not Readable: `'.$smartRootPath.$file_relative_path.'`');
			return '';
		} //end if
		//--
		if($dont_read_if_overSized === true) { // {{{SYNC-DONT-READ-FILE-IF-SPECIFIC-LEN-AND-OVERSIZED}}}
			if((int)filesize((string)$smartRootPath.$file_relative_path) > (int)$length) { // if this param is set to TRUE even if the max length was not specified and that is zero stop here !
				return '';
			} //end if
		} //end if
		//--
		$fcontent = null;
		if((int)$length > 0) {
			$fcontent = file_get_contents(
				(string) $smartRootPath.$file_relative_path,
				false, // don't use include path
				null, // context resource
				0, // start from begining (negative offsets still don't work)
				(int) $length // max length to read ; must be greater than zero if used
			);
		} else {
			$fcontent = file_get_contents(
				(string) $smartRootPath.$file_relative_path,
				false, // don't use include path
				null, // context resource
				0 // start from begining (negative offsets still don't work)
				// max length to read ; don't use this parameter here ...
			);
		} //end if else
		//--
		if($fcontent === false) { // check
			Smart::log_warning(__METHOD__.' # Failed to Read a File: `'.$smartRootPath.$file_relative_path.'`');
			return '';
		} //end if
		//--
		return (string) $fcontent;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Write a File
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/file.ext)
	 * It does not use safe lock checks
	 *
	 * @param 	STRING 		$file_relative_path 				:: The relative path of file to be written (can be a symlink to a file)
	 * @param 	STRING		$contents 							:: The file contents
	 * @param 	BOOL 		$skip_if_identical 					:: *Optional* ; Default is FALSE ; if set to TRUE will do not rewrite the file if content is identical ; this may be an optimization to avoid intensive writes on the file system ; but is optimal just with small content ; if content is large may be better to keep this option to FALSE
	 * @param 	BOOL 		$allow_protected_relative_paths 	:: If set to TRUE will allow operating Protected Relative Paths (starting with a `#`)
	 *
	 * @return 	BOOL											:: TRUE if success, FALSE if fail
	 */
	public static function writeFile(?string $file_relative_path, ?string $contents='', bool $skip_if_identical=false, bool $allow_protected_relative_paths=false) : bool {
		//-- {{{SYNC_FILESYSUTILS-WRITEFILE-PLUS-MINUS-ALLOWPROTECTEDPATHS}}}
		return (bool) self::fsFileWriteOrAppend((string)$file_relative_path, (string)$contents, (bool)$skip_if_identical, false, (bool)$allow_protected_relative_paths); // write in non-append mode
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Write Append to a File
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/file.ext)
	 * It does not use safe lock checks
	 *
	 * @param 	STRING 		$file_relative_path 				:: The relative path of file to be written (can be a symlink to a file)
	 * @param 	STRING		$contents 							:: The file contents
	 * @param 	BOOL 		$allow_protected_relative_paths 	:: If set to TRUE will allow operating Protected Relative Paths (starting with a `#`)
	 *
	 * @return 	BOOL											:: TRUE if success, FALSE if fail
	 */
	public  static function writeAppendToFile(?string $file_relative_path, ?string $contents='', bool $allow_protected_relative_paths=false) : bool {
		//--
		return (bool) self::fsFileWriteOrAppend((string)$file_relative_path, (string)$contents, false, true, (bool)$allow_protected_relative_paths); // write in append mode ; can't do identical check, the meaning of append is to be atomic apend to the existing content and may not be compared in async Fs operations ...
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * WRITE OR APPEND A FILE WITH CONTENTS
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/file.ext)
	 * It does not use safe lock checks
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param 	STRING 		$file_relative_path 				:: The relative path of file to be written (can be a symlink to a file)
	 * @param 	STRING		$contents 							:: The file contents
	 * @param 	BOOL 		$skip_if_identical 					:: If set to TRUE if file exists will don't check if the content is identical ; this is an optimization to avoid intensive writes on the file system ; but is optimal just with small content ; if content is large may be better to turn this option to FALSE
	 * @param 	BOOL 		$write_append 						:: If this parameter is set to TRUE the above parameter has no effect because will use write.append not write so nothing to compare
	 * @param 	BOOL 		$allow_protected_relative_paths 	:: If set to TRUE will allow operating Protected Relative Paths (starting with a `#`)
	 *
	 * @return 	BOOL											:: TRUE if success, FALSE if fail
	 */
	private static function fsFileWriteOrAppend(?string $file_relative_path, ?string $contents, bool $skip_if_identical, bool $write_append, bool $allow_protected_relative_paths) : bool {
		//--
		if(!defined('SMART_FRAMEWORK_CHMOD_FILES')) {
			Smart::raise_error(__METHOD__.' # Skip: A required constant (SMART_FRAMEWORK_CHMOD_FILES) has not been defined ...');
			return false;
		} //end if
		//--
		if((string)trim((string)$file_relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return false;
		} //end if
		//--
		if($write_append === true) { // write append
			if($skip_if_identical === true) {
				Smart::raise_error(__METHOD__.' # Conflict: both parameters are set to TRUE: `skip_check_identical` and `write_append`, this is unsupported !');
				return false;
			} //end if
		} else { // normal write
			if(self::isFile((string)$file_relative_path) === true) { // use no cache
				if($skip_if_identical === true) {
					$chkContents = (string) self::fsFileRead((string)$file_relative_path, null, false, false, (bool)$allow_protected_relative_paths); // use no cache
					if((string)$chkContents === (string)$contents) {
					//	Smart::log_notice(__METHOD__.' # Skip File Write, Content is Identical: '.$file_relative_path);
						return true;
					} //end if
				} //end if else
			} //end if
		} //end if
		//--
		// do not use clearstatcache(), too much overhead and may generate errors on very busy file systems
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		$deny_absolute_path = true;
		if((string)$smartRootPath !== '') { // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}} ; if SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH is non-empty (outside Smart.Framework environment use only), allow absolute paths
			$deny_absolute_path = false;
		} //end if
		//--
		if(
			((int)self::checkIfSafePath((string)$file_relative_path,                true,                      (bool)$allow_protected_relative_paths) !== 1) // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-PATH-ALWAYS}}} ; disallow absolute, this should be always relative path !
			OR
			((int)self::checkIfSafePath((string)$smartRootPath.$file_relative_path, (bool)$deny_absolute_path, (bool)$allow_protected_relative_paths) !== 1) // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}}
		) {
			Smart::log_warning(__METHOD__.' # Unsafe or Disallowed Path: `'.$file_relative_path.'`');
			return false;
		} //end if
		//--
		if(is_dir((string)$smartRootPath.$file_relative_path)) {
			Smart::log_warning(__METHOD__.' # Failed to Write the File, it is a Dir: `'.$smartRootPath.$file_relative_path.'`');
			return false;
		} //end if
		//--
		if((is_link((string)$smartRootPath.$file_relative_path)) AND (!file_exists((string)$smartRootPath.$file_relative_path))) { // broken link ; {{{SYNC-BROKEN-LINK}}}
			Smart::log_warning(__METHOD__.' # Failed to Write the File, it is a Broken Link: `'.$smartRootPath.$file_relative_path.'`');
			return false; // DO NOT REMOVE THE BROKEN LINK, it may be by example `wpub/#wpub` linked from an external volume
		} //end if
		//--
		$writeFlags = LOCK_EX; // do not cast
		if($write_append === true) {
			$writeFlags = FILE_APPEND | LOCK_EX; // do not cast
		} //end if
		//--
		$result = file_put_contents(
			(string) $smartRootPath.$file_relative_path,
			(string) $contents,
			$writeFlags // do not cast
		);
		//--
		if($result === false) { // check
			Smart::log_warning(__METHOD__.' # Failed to Write the File: `'.$smartRootPath.$file_relative_path.'`');
			return false;
		} //end if
		$flen = (int) strlen((string)$contents);
		if($result !== (int)$flen) {
			Smart::log_warning(__METHOD__.' # Writing the File: `'.$smartRootPath.$file_relative_path.'` has returned an incomplete result, only '.$flen.' bytes were written');
			return false;
		} //end if
		if(!is_file((string)$smartRootPath.$file_relative_path)) {
			Smart::log_warning(__METHOD__.' # Failed to Write the File, Not Found: `'.$smartRootPath.$file_relative_path.'`');
			return false;
		} //end if
		//--
		// {{{SYNC-DO-NOT-CHECK-FILESIZE-AFTER-FILE-WRITE}}} ; DO NOT CHECK filesize, may fail on busy writes, cost too much in execution on slow or busy file systems because the disk write cache delays ; trust the file_put_contents result and the disk write promise
		//--
		if(!is_dir((string)$smartRootPath.$file_relative_path)) { // avoid chmod if it is a dir
			if(!chmod((string)$smartRootPath.$file_relative_path, SMART_FRAMEWORK_CHMOD_FILES)) {
				Smart::log_warning(__METHOD__.' # Failed to CHMOD the File: `'.$smartRootPath.$file_relative_path.'`');
			} //end if
		} //end if
		//--
		/* this will log warnings on slow file systems becuse there are delays between set chmod and get chmod
		$filePerms = (string) self::getFileOrDirPerms((string)$smartRootPath.$file_relative_path);
		$fileReqPerms = (string) str_pad((string)decoct(SMART_FRAMEWORK_CHMOD_FILES), 4, '0', STR_PAD_LEFT);
		//	Smart::log_notice(__METHOD__.' # Perms for `'.$smartRootPath.$file_relative_path.'`: `'.$filePerms.'` and must be: `'.$fileReqPerms.'`');
		if((string)$filePerms !== (string)$fileReqPerms) {
			Smart::log_warning(__METHOD__.' # Invalid CHMOD for File: `'.$smartRootPath.$file_relative_path.'` ; have `'.$filePerms.'` but expected: `'.$fileReqPerms.'`');
		} //end if
		*/
		//--
		if(!is_readable((string)$smartRootPath.$file_relative_path)) {
			Smart::log_warning(__METHOD__.' # File is Not Readable: `'.$smartRootPath.$file_relative_path.'`');
			return false;
		} //end if
		//--
		return true;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Rename a File or Symlink or Directory
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/file.ext ; Or: path/to/a/dir )
	 * It does not use safe lock checks
	 *
	 * if FILE or LINK will rewrite the destination
	 * if DIR and destination exists will emit a warning
	 *
	 * @param 	STRING 		$the_relative_path 					:: The relative path to rename
	 * @param 	STRING 		$new_relative_path 					:: The destination relative path
	 * @param 	BOOL 		$overwrite_destination 				:: *Optional* ; default is FALSE ; if TRUE and destination exists will return FALSE
	 * @param 	BOOL 		$warn_failures 						:: *Optional* ; default is FALSE ; if set to TRUE will log all the warnings otherwise will ignore them
	 * @param 	BOOL 		$allow_protected_relative_paths 	:: If set to TRUE will allow operating Protected Relative Paths (starting with a `#`)
	 *
	 * @return 	BOOL											:: TRUE if success, FALSE if fail
	 */
	public static function renameFileOrDir(?string $the_relative_path, ?string $new_relative_path, bool $overwrite_destination=false, bool $warn_failures=false, bool $allow_protected_relative_paths=false) : bool {
		//--
		// do not use clearstatcache(), too much overhead and may generate errors on very busy file systems
		//--
		$the_relative_path = (string) trim((string)rtrim((string)trim((string)$the_relative_path), '/'));
		if((string)$the_relative_path === '') {
			Smart::log_warning(__METHOD__.' # Path is Empty');
			return false;
		} //end if
		//--
		$new_relative_path = (string) trim((string)rtrim((string)trim((string)$new_relative_path), '/'));
		if((string)$new_relative_path === '') {
			Smart::log_warning(__METHOD__.' # Destination Path is Empty');
			return false;
		} //end if
		//--
		if((string)$the_relative_path === (string)$new_relative_path) {
			Smart::log_warning(__METHOD__.' # Path and Destination Path are the same `'.$the_relative_path.'` as `'.$new_relative_path.'`');
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		$deny_absolute_path = true;
		if((string)$smartRootPath !== '') { // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}} ; if SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH is non-empty (outside Smart.Framework environment use only), allow absolute paths
			$deny_absolute_path = false;
		} //end if
		//--
		if(
			((int)self::checkIfSafePath((string)$the_relative_path,                true,                      (bool)$allow_protected_relative_paths) !== 1) // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-PATH-ALWAYS}}} ; disallow absolute, this should be always relative path !
			OR
			((int)self::checkIfSafePath((string)$smartRootPath.$the_relative_path, (bool)$deny_absolute_path, (bool)$allow_protected_relative_paths) !== 1) // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}}
		) {
			if($warn_failures !== false) {
				Smart::log_warning(__METHOD__.' # Unsafe or Disallowed Relative Path for `'.$the_relative_path.'`');
			} //end if
			return false;
		} //end if
		if(
			((int)self::checkIfSafePath((string)$new_relative_path,                true,                      (bool)$allow_protected_relative_paths) !== 1) // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-PATH-ALWAYS}}} ; disallow absolute, this should be always relative path !
			OR
			((int)self::checkIfSafePath((string)$smartRootPath.$new_relative_path, (bool)$deny_absolute_path, (bool)$allow_protected_relative_paths) !== 1) // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}}
		) {
			if($warn_failures !== false) {
				Smart::log_warning(__METHOD__.' # Unsafe or Disallowed Relative Path for `'.$new_relative_path.'`');
			} //end if
			return false;
		} //end if
		//--
		if(!self::pathExists((string)$smartRootPath.$the_relative_path)) {
			Smart::log_warning(__METHOD__.' # Path does Not Exists `'.$the_relative_path.'`');
			return false;
		} //end if
		//--
		if(($overwrite_destination !== true) OR (self::isDir((string)$smartRootPath.$new_relative_path))) {
			if(self::pathExists((string)$smartRootPath.$new_relative_path)) {
				Smart::log_warning(__METHOD__.' # Destination Path Exists `'.$new_relative_path.'`');
				return false;
			} //end if
		} //end if
		//--
		$result = rename((string)$smartRootPath.$the_relative_path, (string)$smartRootPath.$new_relative_path); // If renaming a file and newname exists, it will be overwritten. If renaming a directory and newname exists, this function will emit a warning
		if($result === true) {
			return true;
		} //end if
		//--
		if($warn_failures !== false) {
			Smart::log_warning(__METHOD__.' # Failed to Rename `'.$the_relative_path.'` as `'.$new_relative_path.'`');
		} //end if
		return false;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Delete a File or Symlink or Directory (including recursive entries)
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/file.ext ; Or: path/to/a/dir )
	 * It does not use safe lock checks
	 *
	 * if FILE or LINK will delete it
	 * if DIR will (recursive) delete a directory and all it's content but will NOT follow symlinks (if any) to avoid to delete other unintended stuff ...
	 *
	 * @param 	STRING 		$file_or_dir_relative_path 			:: The relative path of file or dir to be deleted (can be a symlink)
	 * @param 	BOOL 		$warn_failures 						:: *Optional* ; default is FALSE ; if set to TRUE will log all the warnings otherwise will ignore them
	 * @param 	BOOL 		$allow_protected_relative_paths 	:: If set to TRUE will allow operating Protected Relative Paths (starting with a `#`)
	 *
	 * @return 	BOOL											:: TRUE if success, FALSE if fail
	 */
	public static function deleteFileOrDir(?string $file_or_dir_relative_path, bool $warn_failures=false, bool $allow_protected_relative_paths=false) : bool {
		//--
		// do not use clearstatcache(), too much overhead and may generate errors on very busy file systems
		//--
		if((string)trim((string)$file_or_dir_relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path'); // this warning will always do, does not depend on $warn_failures
			return false;
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		$deny_absolute_path = true;
		$file_or_dir_real_path = (string) $file_or_dir_relative_path;
		if((string)$smartRootPath !== '') { // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}} ; if SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH is non-empty (outside Smart.Framework environment use only), allow absolute paths
			$deny_absolute_path = false;
			$file_or_dir_real_path = (string) self::addPathTrailingSlash((string)Smart::fix_path_separator((string)realpath((string)$smartRootPath))).$file_or_dir_relative_path;
			if((string)trim((string)$file_or_dir_real_path) === '') {
				if($warn_failures !== false) {
					Smart::log_warning(__METHOD__.' # Failed to get the Real Path for `'.$smartRootPath.$file_or_dir_relative_path.'`');
				} //end if
				return false;
			} //end if
		} //end if else
		//-- do not cast the following 2 lines !
		$isOkPathRelative = self::checkIfSafePath((string)$file_or_dir_relative_path, true,                      (bool)$allow_protected_relative_paths); // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-PATH-ALWAYS}}} ; disallow absolute, this should be always relative path !
		$isOkPathAbsolute = self::checkIfSafePath((string)$file_or_dir_real_path,     (bool)$deny_absolute_path, (bool)$allow_protected_relative_paths); // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}}
		//--
		if($isOkPathRelative !== 1) {
			if($warn_failures !== false) {
				Smart::log_warning(__METHOD__.' # Unsafe or Disallowed Relative Path for `'.$file_or_dir_relative_path.'`');
			} //end if
			return false;
		} //end if
		if($isOkPathAbsolute !== 1) {
			if($warn_failures !== false) {
				Smart::log_warning(__METHOD__.' # Unsafe or Disallowed Absolute (Real) Path for `'.$smartRootPath.$file_or_dir_relative_path.'` as `'.$file_or_dir_real_path.'`');
			} //end if
			return false;
		} //end if
		//--
		if(!file_exists((string)$file_or_dir_real_path)) {
			if(is_link((string)$file_or_dir_real_path)) { // {{{SYNC-BROKEN-LINK}}} ; MUST do this check and above one, as the above method may return FALSE if a link exists but is broken
				// broken link, will be deleted below
			} else {
				return true; // must be true, maybe another sub-process has already deleted it
			} //end if
		} //end if
		//--
		if(is_file((string)$file_or_dir_real_path) OR is_link((string)$file_or_dir_real_path)) { // file or symlink
			//--
			if(unlink((string)$file_or_dir_real_path) !== true) {
				if($warn_failures !== false) {
					Smart::log_warning(__METHOD__.' # Failed to remove the File or SymLink `'.$file_or_dir_real_path.'`: '.$e->getMessage());
				} //end if
				return false;
			} //end if
			//--
			return true;
			//--
		} elseif(is_dir((string)$file_or_dir_real_path)) {
			//--
			try {
				//--
				$rdi =  new RecursiveIteratorIterator( // part of the SPL :: Standard PHP Library
					new RecursiveDirectoryIterator((string)$file_or_dir_real_path),
					RecursiveIteratorIterator::CHILD_FIRST,
					FilesystemIterator::UNIX_PATHS // apparently the FilesystemIterator::SKIP_DOTS option is not working thus fix this by detect below `.` and `..`
				//	FilesystemIterator::UNIX_PATHS | FilesystemIterator::SKIP_DOTS
				// DO NOT USE: FilesystemIterator::FOLLOW_SYMLINKS option here, don't want to delete files and dirs in linked dirs !
				);
				//--
				//	$debugPathsArr = [];
				foreach($rdi as $item) {
					$name = (string) strtr((string)
						trim((string)$item->getFilename()), // fileName, amke it safe
						[ // get rid of weird paths or filename, just in case ...
							'\\' 	=> '',
							'/' 	=> '',
							':' 	=> '',
							'|' 	=> '',
						]
					);
					// above and below: partial, from {{{SYNC-SMARTFRAMEWORK-SPECIAL-PATHS}}}
					if(
						((string)trim((string)$name) !== '')
						AND
						(!in_array((string)$name, (array)self::SPECIAL_PATHS))
						AND
						(!in_array((string)$name, (array)self::PROTECTED_PATHS))
					) { // fix: the option FilesystemIterator::SKIP_DOTS does not work ... so detect here `.` and `..`
						$path = (string) trim((string)$item->getPathname()); // filePath
						if( // {{{SYNC-SMARTFRAMEWORK-SPECIAL-PATHS}}}
							((string)trim((string)$path) !== '')
							AND
							(!in_array((string)$path, (array)self::SPECIAL_PATHS))
							AND
							(!in_array((string)$path, (array)self::PROTECTED_PATHS))
						) {
							$isDir = (bool) (!!$item->isDir() && !$item->isLink()); // fix: if reported as dir must not be link, otherwise will not work the rmdir below !
							if($isDir === true) { // dir
							//	$debugPathsArr[] = '[D] `'.$path.'` : `'.$name.'`';
								if(rmdir((string)$item->getPathname()) !== true) {
									if($warn_failures !== false) {
										Smart::log_warning(__METHOD__.' # Failed to remove a Sub-Dir `'.$path.'` inside the Dir `'.$file_or_dir_real_path.'`');
									} //end if
									// do not return false, delete as much as doable ...
								} //end if
							} else { // file or symlink inside a sir or sub-dir
								//	$debugPathsArr[] = '[F] `'.$path.'` : `'.$name.'`';
								if(unlink((string)$item->getPathname()) !== true) {
									if($warn_failures !== false) {
										Smart::log_warning(__METHOD__.' # Failed to remove a File or SymLink `'.$path.'` inside the Dir `'.$file_or_dir_real_path.'`');
									} //end if
									// do not return false, delete as much as doable ...
								} //end if
							} //end if else
						} //end if
					} //end if
				} //end foreach
				//	echo "\n".implode("\n", (array)$debugPathsArr)."\n";
				//--
			} catch (Exception $e) {
				//--
				if($warn_failures !== false) {
					Smart::log_warning(__METHOD__.' # Failed to remove some entries of the Dir `'.$file_or_dir_real_path.'`, ErrMsg: '.$e->getMessage());
				} //end if
				return false;
				//--
			} //end try catch
			//--
			if(rmdir((string)$file_or_dir_real_path) !== true) {
				if($warn_failures !== false) {
					Smart::log_warning(__METHOD__.' # Failed to remove the Dir `'.$file_or_dir_real_path.'`');
				} //end if
				return false;
			} //end if
			//--
			return true;
			//--
		} //end if else
		//--
		return false;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Create a Directory (Folder)
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/dir)
	 * It does not use safe lock checks
	 *
	 * @param 	STRING 		$dir_relative_path 					:: The relative path of dir to be created
	 * @param 	BOOL 		$forceHtAccessProtection 			:: *Optional* ; default is FALSE ; if set to TRUE will create additional htAccess and Index files inside the dir
	 *
	 * @return 	BOOL											:: TRUE if success, FALSE if fail
	 */
	public static function createDir(?string $dir_relative_path, bool $forceHtAccessProtection=false) : bool {
		//--
		$err = (string) self::fsDirCreate(
			(string) $dir_relative_path,
			false,   // skip zero level htAccess
			(bool)   $forceHtAccessProtection,
			false,   // disallow protected relative paths
			false    // non-public mode
		);
		if((string)$err !== '') {
			Smart::log_notice(__METHOD__.' # Warn: '.$err);
			return false;
		} //end if
		return true;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Create a Public Access Directory (Folder)
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/dir)
	 * It does not use safe lock checks
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param 	STRING 		$dir_relative_path 					:: The relative path of dir to be created
	 *
	 * @return 	BOOL											:: TRUE if success, FALSE if fail
	 */
	public static function createPublicDir(?string $dir_relative_path) : bool {
		//--
		$err = (string) self::fsDirCreate(
			(string) $dir_relative_path,
			true,  // creates zero level htAccess
			false, // do not enforce htaccess
			false, // disallow protected relative paths
			true   // public mode
		);
		if((string)$err !== '') {
			Smart::log_notice(__METHOD__.' # Warn: '.$err);
			return false;
		} //end if
		return true;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Create a Protected Directory (Folder) ; Ex: `#/protected-dir`
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/dir)
	 * It does not use safe lock checks
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param 	STRING 		$dir_relative_path 					:: The relative path of dir to be created
	 * @param 	BOOL 		$forceHtAccessProtection 			:: *Optional* ; default is TRUE ; if set to FALSE will NOT create additional htAccess and Index files inside the dir
	 *
	 * @return 	STRING											:: '' (empty string) if success, 'error message' if fail
	 *
	 */
	public static function createProtectedDir(?string $dir_relative_path, bool $forceHtAccessProtection=true) : string {
		//--
		return (string) self::fsDirCreate(
			(string) $dir_relative_path,
			true,    // creates zero level htAccess
			(bool)   $forceHtAccessProtection, // do enforce htaccess by default
			true,    // allow protected relative paths
			false    // non-public mode
		);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Create a Dir or a Protected Directory
	 * WORKS ONLY WITH RELATIVE PATHS (Ex: path/to/a/dir)
	 * It does not use safe lock checks
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param 	STRING 		$dir_relative_path 					:: The relative path of dir to be created
	 * @param 	BOOL 		$levelZeroProtection 				:: If set to TRUE will create additional htAccess and Index files in the first level of the dir
	 * @param 	BOOL 		$forceHtAccessProtection 			:: If set to TRUE will create additional htAccess and Index files in the last level of the dir
	 * @param 	BOOL 		$allow_protected_relative_paths 	:: If set to TRUE will allow operating Protected Relative Paths (starting with a `#`)
	 * @param 	BOOL 		$publicAccess 						:: If set to TRUE will create a public access dir without the htAccess protection ; does not support create additional htAccess or operating Protected Relative Paths in this mode
	 *
	 * @return 	STRING											:: '' (empty string) if success, 'error message' if fail
	 *
	 */
	private static function fsDirCreate(?string $dir_relative_path, bool $levelZeroProtection, bool $forceHtAccessProtection, bool $allow_protected_relative_paths, bool $publicAccess) : string {
		//--
		// {{{SYNC-LOGIC-SMARTFILESYS-CREATE-DIR-W/O-HTACCESS}}}
		//--
		if(!defined('SMART_FRAMEWORK_CHMOD_DIRS')) {
			Smart::raise_error(__METHOD__.' # Skip: A required constant (SMART_FRAMEWORK_CHMOD_DIRS) has not been defined ...');
			return 'ERR: Undefined SMART_FRAMEWORK_CHMOD_DIRS !';
		} //end if
		if(!defined('SMART_FRAMEWORK_CHMOD_FILES')) {
			Smart::raise_error(__METHOD__.' # Skip: A required constant (SMART_FRAMEWORK_CHMOD_FILES) has not been defined ...');
			return 'ERR: Undefined SMART_FRAMEWORK_CHMOD_FILES !';
		} //end if
		//--
		if((string)trim((string)$dir_relative_path) === '') {
			Smart::log_warning(__METHOD__.' # Empty Path');
			return 'ERR: Folder Path is Empty !';
		} //end if
		//--
		if($publicAccess === true) { // {{{SYNC-HTACCESS-MODE-PUBLIC-PROTECTED}}}
			if($forceHtAccessProtection === true) {
				Smart::raise_error(__METHOD__.' # Conflict: both parameters are set to TRUE: `publicAccess` and `forceHtAccessProtection`, this is unsupported !');
				return 'ERR: Invalid Method Parameters: publicAccess vs. forceHtAccessProtection !';
			} //end if
			if($allow_protected_relative_paths === true) {
				Smart::raise_error(__METHOD__.' # Conflict: both parameters are set to TRUE: `publicAccess` and `allow_protected_relative_paths`, this is unsupported !');
				return 'ERR: Invalid Method Parameters: publicAccess vs. allow_protected_relative_paths !';
			} //end if
		} //end if
		//--
		$dir_relative_path = (string) trim((string)$dir_relative_path, '/').'/';
		if((string)substr((string)$dir_relative_path, -1, 1) !== '/') {
			return 'ERR: Folder Mising Slash Suffix !';
		} //end if
		if((string)$dir_relative_path === '/') {
			return 'ERR: Folder is Absolute Root !';
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		$deny_absolute_path = true;
		if((string)$smartRootPath !== '') { // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}} ; if SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH is non-empty (outside Smart.Framework environment use only), allow absolute paths
			$deny_absolute_path = false;
		} //end if
		//--
		if( // both must be allowed to be verified as protected paths, in the case that $smartRootPath is empty, second check will be on $dir_relative_path ...
			((int)self::checkIfSafePath((string)$dir_relative_path, true, (bool)$allow_protected_relative_paths)                                     !== 1) // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-PATH-ALWAYS}}} ; disallow absolute, this should be always relative path !
			OR
			((int)self::checkIfSafePath((string)$smartRootPath.$dir_relative_path, (bool)$deny_absolute_path, (bool)$allow_protected_relative_paths) !== 1) // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}}
		) {
			return 'ERR: Folder path is Unsafe or Disallowed: `'.$dir_relative_path.'`';
		} //end if
		//-- #end sync
		$errHtAccess = '';
		$errSubHtAccess = '';
		$dirLevels = 0;
		$isNowCreated = false;
		$existsDir = false;
		if(is_dir((string)$smartRootPath.$dir_relative_path)) {
			//--
			$existsDir = true; // OK, dir exists
			//--
		} else { // {{{SYNC-SF-PATH-EXISTS}}}
			//--
			if(
				(
					(is_link((string)$smartRootPath.rtrim((string)$dir_relative_path, '/'))) // fix: a broken link check must not have a trailing slash
					OR
					(is_link((string)$smartRootPath.$dir_relative_path)) // check also this way, with a trailing slash, some os supports it
				)
				AND
				(!file_exists((string)$smartRootPath.$dir_relative_path))
			) { // broken link ; {{{SYNC-BROKEN-LINK}}}
				Smart::log_warning(__METHOD__.' # Failed, Path exists and is a Broken Link: `'.$smartRootPath.$dir_relative_path.'`');
				return 'ERR: Folder path Failed to be Created, Broken Link !'; // DO NOT REMOVE THE BROKEN LINK, it may be by example `wpub/` linked from an external volume
			} //end if
			//--
			if(!file_exists((string)$smartRootPath.$dir_relative_path)) {
				$isNowCreated = true;
				@mkdir((string)$smartRootPath.$dir_relative_path, SMART_FRAMEWORK_CHMOD_DIRS, true); // do not test mkdir, may return false if folder exists
				if(is_dir((string)$smartRootPath.$dir_relative_path) !== true) {
					return 'ERR: Folder path Failed to be Created !';
				} //end if
			} //end if
			//--
		} //end if
		//--
		if(($existsDir === false) AND ($isNowCreated === false)) {
			return 'ERR: Folder cannot be Created !';
		} //end if
		//--
		$skip_html_index = false;
		if((defined('SMART_STANDALONE_APP')) AND (SMART_STANDALONE_APP === true)) {
			$skip_html_index = true; // skip create index.html if standalone app (AppCodeUnpack fails) on level zero because this operates from a different dir level
		} //end if
		//--
		$dirSegments = (array) explode('/', (string)$dir_relative_path); // use only the relative path to get elements, DO NOT WANT TO CHMOD THE REST OF THE PATH !
		$crrDir = '';
		for($i=0; $i<count($dirSegments); $i++) { // fix: to chmod all dir segments (in PHP the mkdir chmod is applied only to the last dir segment if recursive mkdir ...)
			$dirLevels = (int) $i;
			$dirSegments[$i] = (string) trim((string)$dirSegments[$i]);
			if((string)$dirSegments[$i] !== '') {
				if( // {{{SYNC-RECURSIVE-DIR_CHMOD_SAFETY-CHECKS}}}
					((string)$dirSegments[$i] !== '/')
					AND
					((string)$dirSegments[$i] !== '.')
					AND
					((string)$dirSegments[$i] !== '..')
					AND
					(Smart::str_contains((string)$dirSegments[$i], '/') === false)
				) {
					$crrDir .= (string) $dirSegments[$i].'/';
					if(
						(is_dir((string)$smartRootPath.$crrDir)) // must be dir
						AND
						(!is_link((string)$smartRootPath.$crrDir)) // and not a link ; avoid chown in a linked dir
						AND
						(!is_link((string)$smartRootPath.rtrim((string)$crrDir, '/'))) // and not a link ; avoid chown in a linked dir ; fix: a broken link check must not have a trailing slash
					) {
						//-- chmod dir ; if dir existed do not chmod again to avoid overload to the FS
						if($isNowCreated === true) { // if new created don't know how many segments were before existing, re-apply chmod to all segments
							if(!chmod((string)$smartRootPath.$crrDir, SMART_FRAMEWORK_CHMOD_DIRS)) {
								Smart::log_warning(__METHOD__.' # Failed to CHMOD the Dir: `'.$smartRootPath.$crrDir.'`');
							} //end if
						} //end if
						//-- if the 1st level of the folder ALWAYS create htaccess file
						if($i === 0) {
							if($levelZeroProtection === true) {
								$errHtAccess = (string) self::fsDirHtAccessCreate((string)$crrDir, (bool)$allow_protected_relative_paths, (bool)$publicAccess);
							} //end if
						} //end if
						//-- create index file in the dir and every sub-dir 1..n levels
						if($skip_html_index !== true) {
							$fpathIndexHtm = (string) $crrDir.'index.html';
							if(is_dir((string)$smartRootPath.$fpathIndexHtm)) { // non-fatal
								Smart::log_warning(__METHOD__.' # Folder index-protection is Dir: '.$smartRootPath.$fpathIndexHtm);
							} elseif(!file_exists((string)$smartRootPath.$fpathIndexHtm)) {
								if(!is_link((string)$smartRootPath.$fpathIndexHtm)) { // skip rewrite if linked
									$resultIndexHtm = file_put_contents(
										(string) $smartRootPath.$fpathIndexHtm,
										'', // empty contents
										LOCK_EX
									);
									if($resultIndexHtm === false) { // non-fatal
										Smart::log_warning(__METHOD__.' # Folder index-protection Write Failed on File: '.$smartRootPath.$fpathIndexHtm);
									} else { // non-fatal
										if(!chmod((string)$smartRootPath.$fpathIndexHtm, SMART_FRAMEWORK_CHMOD_FILES)) { // non-fatal, there is already an htaccess
											Smart::log_warning(__METHOD__.' # Failed to CHMOD the Folder index-protection File: `'.$smartRootPath.$fpathIndexHtm.'`');
										} //end if
									} //end if else
								} //end if
							} //end if
						} //end if
						//--
					} //end if
				} else {
					Smart::log_warning(__METHOD__.' # Skip to CHMOD an Invalid Segment ['.$dirSegments[$i].'] for Dir: `'.$smartRootPath.$crrDir.'`');
				} //end if
			} //end if
		} //end for
		//--
		/* this will log warnings on slow file systems becuse there are delays between set chmod and get chmod
		$dirPerms = (string) self::getFileOrDirPerms((string)$smartRootPath.$dir_relative_path);
		$dirReqPerms = (string) str_pad((string)decoct(SMART_FRAMEWORK_CHMOD_DIRS), 4, '0', STR_PAD_LEFT);
		//	Smart::log_notice(__METHOD__.' # Perms for `'.$smartRootPath.$dir_relative_path.'`: `'.$dirPerms.'` and must be: `'.$dirReqPerms.'`');
		if((string)$dirPerms !== (string)$dirReqPerms) {
			Smart::log_warning(__METHOD__.' # Invalid CHMOD for Dir: `'.$smartRootPath.$dir_relative_path.'` ; have `'.$dirPerms.'` but expected: `'.$dirReqPerms.'`');
		} //end if
		*/
		//--
		if(!is_writable((string)$smartRootPath.$dir_relative_path)) {
			return 'ERR: Folder is Not Writable !';
		} //end if
		//--
		if((string)$errHtAccess !== '') {
			return 'ERR: '.$errHtAccess;
		} //end if
		if((int)$dirLevels > 0) { // skip for the 1st level, has been created above
			if($forceHtAccessProtection === true) { // if not 1st level dir ONLY create if forceHtAccessProtection is set explicit to TRUE
				if($publicAccess !== true) {
					$errSubHtAccess = (string) self::fsDirHtAccessCreate((string)$dir_relative_path, (bool)$allow_protected_relative_paths, (bool)$publicAccess);
				} //end if
				if((string)$errSubHtAccess !== '') {
					return (string) 'ERR: '.$errSubHtAccess;
				} //end if
			} //end if
		} //end if
		//--
		return ''; // OK
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Add htAccess file to Dir
	 *
	 * @access 		private
	 * @internal
	 */
	private static function fsDirHtAccessCreate(?string $dir_relative_path, bool $allow_protected_relative_paths, bool $publicAccess) : string {
		//--
		// {{{SYNC-LOGIC-SMARTFILESYS-CREATE-DIR-W/O-HTACCESS}}}
		//--
		if(!defined('SMART_FRAMEWORK_HTACCESS_NOEXECUTION')) {
			Smart::raise_error(__METHOD__.' # Skip: A required constant (SMART_FRAMEWORK_HTACCESS_NOEXECUTION) has not been defined ...');
			return 'Undefined SMART_FRAMEWORK_HTACCESS_NOEXECUTION !';
		} //end if
		if(!defined('SMART_FRAMEWORK_HTACCESS_NOINDEXING')) {
			Smart::raise_error(__METHOD__.' # Skip: A required constant (SMART_FRAMEWORK_HTACCESS_NOINDEXING) has not been defined ...');
			return 'Undefined SMART_FRAMEWORK_HTACCESS_NOINDEXING !';
		} //end if
		if(!defined('SMART_FRAMEWORK_HTACCESS_FORBIDDEN')) {
			Smart::raise_error(__METHOD__.' # Skip: A required constant (SMART_FRAMEWORK_HTACCESS_FORBIDDEN) has not been defined ...');
			return 'Undefined SMART_FRAMEWORK_HTACCESS_FORBIDDEN !';
		} //end if
		//--
		if((string)substr((string)$dir_relative_path, -1, 1) !== '/') {
			return 'Folder Mising Slash Suffix !';
		} //end if
		if((string)$dir_relative_path === '/') {
			return 'Folder is Absolute Root !';
		} //end if
		//--
		$mode = 'Protected';
		$contentHtAccess = '### Smart.Framework // '.__METHOD__.' @ HtAccess ['.$mode.'] Folder :: `'.$dir_relative_path.'` ###'."\n\n".trim((string)SMART_FRAMEWORK_HTACCESS_NOINDEXING)."\n\n".trim((string)SMART_FRAMEWORK_HTACCESS_FORBIDDEN)."\n\n".'### END ###'."\n";
		if($publicAccess === true) {
			$mode = 'Public';
			$contentHtAccess = '### Smart.Framework // '.__METHOD__.' @ HtAccess ['.$mode.'] Folder :: `'.$dir_relative_path.'` ###'."\n\n".trim((string)SMART_FRAMEWORK_HTACCESS_NOEXECUTION)."\n\n".'### END ###'."\n";
		} //end if
		//-- {{{SYNC_FILESYSUTILS-WRITEFILE-PLUS-MINUS-ALLOWPROTECTEDPATHS}}}
		if(self::fsFileWriteOrAppend((string)$dir_relative_path.'.htaccess', (string)$contentHtAccess, true, false, true) !== true) { // allow protected paths
			return 'Folder htAccess ['.$mode.'] Write Failed !';
		} //end if
		//--
		return ''; // OK
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * @access 		private
	 * @internal
	 */
	public static function getSmartFsRootPath() : string {
		//--
		if(!defined('SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH')) {
			Smart::raise_error(
				__METHOD__.' # The Static Root Path was not defined',
				'Smart.Framework / FileSystem Utils / [SECURITY]: UNDEFINED ROOT PATH !' // msg to display
			);
			return '';
		} //end if
		//--
		if(self::$sfrootpath !== null) {
			return (string) self::$sfrootpath;
		} //end if
		//--
		$smartRootPath = (string) trim((string)SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH);
		if((string)$smartRootPath === '') {
			return '';
		} //end if
		//--
		if( // {{{SYNC-SMARTFRAMEWORK-SPECIAL-PATHS}}}
			((string)trim((string)$smartRootPath) === '')
			OR
			(!!in_array((string)$smartRootPath, (array)self::SPECIAL_PATHS))
			OR
			(!!in_array((string)$smartRootPath, (array)self::PROTECTED_PATHS))
		) {
			Smart::raise_error(
				__METHOD__.' # The Static Path is disallowed (unsaf: `'.$smartRootPath.'`',
				'Smart.Framework / FileSystem Utils / [SECURITY]: INVALID ROOT PATH, ROOT SLASH !' // msg to display
			);
			return '';
		} //end if
		//--
		if((string)substr((string)$smartRootPath, -1, 1) !== '/') {
			Smart::raise_error(
				__METHOD__.' # The Static Root Path is invalid, trailing slash missing: `'.SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH.'`',
				'Smart.Framework / FileSystem Utils / [SECURITY]: INVALID ROOT PATH, TRAILING SLASH !' // msg to display
			);
			return '';
		} //end if
		//--
		if(self::testIfProtectedPath((string)$smartRootPath) !== 1) {
			Smart::raise_error(
				__METHOD__.' # The Static Root Path is invalid, cannot be protected (should not start with #): `'.SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH.'`',
				'Smart.Framework / FileSystem Utils / [SECURITY]: INVALID ROOT PATH, PROTECTED PATH !' // msg to display
			);
			return '';
		} //end if
		//--
		self::$sfrootpath = (string) $smartRootPath;
		//--
		return (string) self::$sfrootpath;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Check a Name of a File or Directory (not a path containing /) if contain valid characters (to avoid filesystem path security injections)
	 * Security: provides check if unsafe filenames or dirnames are accessed.
	 *
	 * @param 	STRING 	$y_fname 								:: The dirname or filename, (not path containing /) to validate
	 *
	 * @return 	0/1												:: returns 1 if VALID ; 0 if INVALID
	 */
	public static function checkIfSafeFileOrDirName(?string $y_fname) : int {
		//-- test empty filename
		if((string)trim((string)$y_fname) === '') {
			return 0;
		} //end if else
		//-- test valid characters in filename or dirname (must not contain / (slash), it is not a path)
		if(!preg_match((string)Smart::REGEX_SAFE_FILE_NAME, (string)$y_fname)) { // {{{SYNC-CHK-SAFE-FILENAME}}}
			return 0;
		} //end if
		//-- test valid path (should pass all tests from valid, especially: must not be equal with: / or . or .. (and they are includded in valid path)
		if(self::testIfValidPath((string)$y_fname) !== 1) {
			return 0;
		} //end if
		//--
		if((int)strlen((string)$y_fname) > 255) {
			return 0;
		} //end if
		//--
		// IMPORTANT: it should not test if filenames or dirnames start with a # (protected) as they are not paths !!!
		//--
		return 1;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Check a Path (to a Directory or to a File) if contain valid characters (to avoid filesystem path security injections)
	 * Security: provides check if unsafe paths are accessed.
	 * Absolute paths on windows if checked as intended must be previous be converted using slash instead of backslash using Smart::fix_path_separator()
	 *
	 * @param 	STRING 	$path 									:: The path (dir or file) to validate
	 * @param 	BOOL 	$deny_absolute_path 					:: *Optional* If TRUE will dissalow absolute paths
	 * @param 	BOOL 	$allow_protected_relative_paths 		:: *Optional* ! This is for very special case usage only so don't set it to TRUE except if you know what you are really doing ! If set to TRUE will allow access to special protected paths of this framework which may have impact on security ... ; this parameter is intended just for relative paths only (not absolute paths) as: #dir/.../file.ext ; #file.ext ; for task area this is always hardcoded to TRUE and cannot be overrided
	 *
	 * @return 	0/1												:: returns 1 if VALID ; 0 if INVALID
	 */
	public static function checkIfSafePath(?string $path, bool $deny_absolute_path=true, bool $allow_protected_relative_paths=false) : int { // {{{SYNC-FS-PATHS-CHECK}}}
		//-- override
		if(SmartEnvironment::isAdminArea() === true) {
			if(SmartEnvironment::isTaskArea() === true) {
				$allow_protected_relative_paths = true; // this is required as default for various tasks that want to access #protected dirs
			} //end if
		} //end if
		//-- dissalow empty paths
		if((string)trim((string)$path) === '') {
			return 0;
		} //end if else
		//-- test valid path
		$vpath = (string) $path; // linux/unix compatible operating systems, use as is
		if((string)DIRECTORY_SEPARATOR === '\\') { // Fix: just for Windows OS, remove the `c:` to avoid change rules ; this is not as safe as on other platforms, but Windows support is intended just for development purposes ...
			if($deny_absolute_path === false) { // only if absolute paths are not denied
				if(strpos((string)$vpath, ':') === 1) { // 2nd character must be `:` (colon)
					if(preg_match('/^[a-zA-Z]{1}/', (string)$vpath)) { // 1st character must be a-z A-Z (drive letter)
						$vpath = (string) substr((string)$vpath, 2); // important: do not fix path separator here, must be fixed prior to pass to this function to ensure correct usage
					} //end if
				} //end if
			} //end if
		} //end if
		if(self::testIfValidPath((string)$vpath) !== 1) {
			return 0;
		} //end if
		//-- test backward path
		if(self::testIfBackwardPath((string)$path) !== 1) {
			return 0;
		} //end if
		//-- test absolute path and protected path
		if($deny_absolute_path !== false) {
			if(self::testIfAbsolutePath((string)$path) !== 1) {
				return 0;
			} //end if
		} //end if
		//-- test protected path
		if($allow_protected_relative_paths !== true) {
			if(self::testIfProtectedPath((string)$path) !== 1) { // check protected path only if deny absolute path access, otherwise n/a
				return 0;
			} //end if
		} //end if
		//-- test max path length
		if(((int)strlen((string)$path) > 1024) OR ((int)strlen((string)$path) > (int)PHP_MAXPATHLEN)) { // IMPORTANT: this also protects against cycled loops that can occur when scanning linked folders
			return 0; // path is longer than the allowed path max length by PHP_MAXPATHLEN between 512 to 4096 (safe is 1024)
		} //end if
		//--
		return 1; // valid
		//--
	} //END FUNCTION
	//================================================================


	//================================================================ CHECK ABSOLUTE PATH ACCESS
	/**
	 * Function: Raise Error if Unsafe Path.
	 * Security: implements protection if unsafe paths are accessed.
	 *
	 * @param 	STRING 	$path 									:: The path (dir or file) to validate
	 * @param 	BOOL 	$deny_absolute_path 					:: *Optional* If TRUE will dissalow absolute paths
	 * @param 	BOOL 	$allow_protected_relative_paths 		:: *Optional* ! This is for very special case usage only so don't set it to TRUE except if you know what you are really doing ! If set to TRUE will allow access to special protected paths of this framework which may have impact on security ... ; this parameter is intended just for relative paths only (not absolute paths) as: #dir/.../file.ext ; #file.ext ; for task area this is always hardcoded to TRUE and cannot be overrided
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public static function raiseErrorIfUnsafePath(?string $path, bool $deny_absolute_path=true, bool $allow_protected_relative_paths=false) : void { // {{{SYNC-FS-PATHS-CHECK}}}
		//--
		if(self::checkIfSafePath((string)$path, (bool)$deny_absolute_path, (bool)$allow_protected_relative_paths) !== 1) {
			Smart::raise_error(
				__METHOD__.' # Unsafe Path Usage Detected in code: `'.$path.'`',
				'Smart.Framework / FileSystem Utils / [SECURITY]: UNSAFE PATH USAGE DETECTED !' // msg to display
			);
			return;
		} //end if
		//--
		return;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================ TEST IF PROTECTED (SPECIAL) PATH
	// special protected paths (only relative) start with '#'
	// returns 1 if OK
	private static function testIfProtectedPath(?string $y_path) : int {
		//--
		$y_path = (string) $y_path;
		//--
		if((string)substr((string)trim((string)$y_path), 0, 1) === '#') { // {{{SYNC-PROTECTED-PATH-PREFIX}}}
			return 0;
		} //end if
		//--
		return 1; // valid
		//--
	} //END FUNCTION
	//================================================================


	//================================================================ TEST IF VALID PATH
	// test if path is valid ; on windows paths must use the / instead of backslash (and without drive letter prefix c:) to comply
	// path should not contain SPACE, BACKSLASH, :, |, ...
	// the : is denied also on unix because can lead to unpredictable paths behaviours
	// the | is denied because old MacOS is not supported
	// path should not be EMPTY or equal with: / . .. ./ ../ ./.
	// path should contain just these characters _ a-z A-Z 0-9 - . @ # /
	// returns 1 if OK
	private static function testIfValidPath(?string $y_path) : int {
		//--
		$y_path = (string) $y_path;
		//--
		if(!preg_match((string)Smart::REGEX_SAFE_PATH_NAME, (string)$y_path)) { // {{{SYNC-SAFE-PATH-CHARS}}} {{{SYNC-CHK-SAFE-PATH}}} only ISO-8859-1 characters are allowed in paths (unicode paths are unsafe for the network environments !!!)
			return 0;
		} //end if
		//--
		if(
			((string)trim((string)$y_path)                        === '')    OR 	// empty path: error
			((string)trim((string)$y_path)                        === '.')   OR 	// special: protected
			((string)trim((string)$y_path)                        === '..')  OR 	// special: protected
			((string)trim((string)$y_path)                        === '/')   OR 	// root dir: security
			(strpos((string)$y_path, ' ')                         !== false) OR 	// no space allowed ; Windows paths must be re-converted using / instead of \
			(strpos((string)$y_path, '\\')                        !== false) OR 	// no backslash allowed
			(strpos((string)$y_path, '://')                       !== false) OR 	// no protocol access allowed
			(strpos((string)$y_path, ':')                         !== false) OR 	// no dos/win disk access allowed
			(strpos((string)$y_path, '|')                         !== false) OR 	// no macos disk access allowed
			((string)trim((string)$y_path)                        === './')  OR 	// this must not be used - dissalow FS operations to the app root path, enforce use relative paths such as path/to/something
			((string)trim((string)$y_path)                        === '../') OR 	// backward path access denied: security
			((string)trim((string)$y_path)                        === './.') OR 	// this is a risk that can lead to unpredictable results
			(strpos((string)$y_path, '...')                       !== false) OR 	// this is a risk that can lead to unpredictable results
			((string)substr((string)trim((string)$y_path), -2, 2) === '/.')  OR 	// special: protected ; this may lead to rewrite/delete the special protected . in a directory if refered as a filename or dirname that may break the filesystem
			((string)substr((string)trim((string)$y_path), -3, 3) === '/..')  		// special: protected ; this may lead to rewrite/delete the special protected .. in a directory if refered as a filename or dirname that may break the filesystem
		) {
			return 0;
		} //end if else
		//--
		return 1; // valid
		//--
	} //END FUNCTION
	//================================================================


	//================================================================ TEST IF BACKWARD PATH
	// test backpath or combinations against crafted paths to access backward paths on filesystem
	// will test only combinations allowed by testIfValidPath()
	// returns 1 if OK
	private static function testIfBackwardPath(?string $y_path) : int {
		//--
		$y_path = (string) $y_path;
		//--
		if(
			(strpos((string)$y_path, '/../') !== false) OR
			(strpos((string)$y_path, '/./') !== false) OR
			(strpos((string)$y_path, '/..') !== false) OR
			(strpos((string)$y_path, '../') !== false)
		) {
			return 0;
		} //end if else
		//--
		return 1; // valid
		//--
	} //END FUNCTION
	//================================================================


	//================================================================ TEST IF ABSOLUTE PATH
	// test against absolute path access
	// will test only combinations allowed by testIfValidPath() and testIfBackwardPath()
	// the first character should not be / ; path must not contain :, :/
	// returns 1 if OK
	private static function testIfAbsolutePath(?string $y_path) : int {
		//--
		$y_path = (string) trim((string)$y_path);
		//--
		$c1 = (string) substr((string)$y_path, 0, 1);
		$c2 = (string) substr((string)$y_path, 1, 1);
		//--
		if(
			((string)$c1 === '/') OR // unix/linux # /path/to/
			((string)$c1 === ':') OR // windows # :/path/to/
			((string)$c2 === ':')    // windows # c:/path/to
		) {
			return 0;
		} //end if
		//--
		return 1; // valid
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Safe add a trailing slash to a path if not already have it, with safe detection and avoid root access.
	 *
	 * Adding a trailing slash to a path is not a simple task as if path is empty, adding the trailing slash will result in accessing the root file system as will be: /.
	 * Otherwise it have to detect if the trailing slash exists already to avoid double slash.
	 *
	 * @param 	STRING 	$y_path 					:: The path to add the trailing slash to
	 *
	 * @return 	STRING								:: The fixed path with a trailing
	 */
	public static function addPathTrailingSlash(?string $y_path) : string {
		//--
		$y_path = (string) trim((string)Smart::fix_path_separator((string)trim((string)$y_path)));
		//--
		if(((string)$y_path === '') OR ((string)$y_path === '.') OR ((string)$y_path === './')) {
			return './'; // this is a mandatory security fix for the cases when used with dirname() which may return empty or just .
		} //end if
		//--
		$smartRootPath = (string) self::getSmartFsRootPath();
		//--
		$deny_absolute_path = true;
		if((string)$smartRootPath !== '') { // {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}} ; if SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH is non-empty (outside Smart.Framework environment use only), allow absolute paths
			$deny_absolute_path = false;
		} //end if
		//--
		if(
			((string)$y_path === '/')
			OR
			((string)trim((string)str_replace(['/', '.'], ['', ''], (string)$y_path)) === '')
			OR
			(strpos((string)$y_path, '\\') !== false)
		) {
			Smart::log_warning(__METHOD__.' # Add Last Dir Slash: Invalid Path: ['.$y_path.'] ; Returned: tmp/invalid/');
			return 'tmp/invalid/'; // Security Fix: avoid make the path as root: / (if the path is empty, adding a trailing slash is a huge security risk)
		} //end if
		//--
		if((string)substr((string)$y_path, -1, 1) !== '/') {
			$y_path = (string) $y_path.'/';
		} //end if
		//--
		self::raiseErrorIfUnsafePath((string)$y_path, (bool)$deny_absolute_path, true); // allow #protected paths ; {{{SYNC-SMART-STATIC-EXISTS-READ-WRITE-RELATIVE-OR-ABSOLUTE-PATH-BY-STATIC-ROOT-PATH}}}
		//--
		return (string) $y_path;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Remove the versioning from a file name
	 * Ex: myfile.@1505240360@.ext will become: myfile.ext
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param 	STRING 	$file 						:: The file name (with version or not) to be processed
	 *
	 * @return 	STRING								:: The fixed file name without the version
	 */
	public static function fnameVersionClear(?string $file) : string {
		//--
		$file = (string) $file;
		//--
		if((strpos($file, '.@') !== false) AND (strpos($file, '@.') !== false)) {
			//--
			$arr = (array) explode('.@', (string)$file);
			if(!array_key_exists(0, $arr)) {
				$arr[0] = null;
			} //end if
			if(!array_key_exists(1, $arr)) {
				$arr[1] = null;
			} //end if
			//--
			$arr2 = (array) explode('@.', (string)$arr[1]);
			if(!array_key_exists(0, $arr2)) {
				$arr2[0] = null;
			} //end if
			if(!array_key_exists(1, $arr2)) {
				$arr2[1] = null;
			} //end if
			//--
			if((string)trim((string)$arr[0]) === '') {
				$arr[0] = '_empty-filename_';
			} //end if
			if(((string)$arr2[1] === '_no-ext_') OR ((string)$arr2[1] === '')) { // {{{SYNC-FILE-VER-NOEXT}}}
				$file = (string) $arr[0];
			} else {
				$file = (string) $arr[0].'.'.$arr2[1];
			} //end if else
			//--
		} //end if
		//--
		return (string) $file;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Add the version to a file name. The file name MUST have a valid extension (do not use on file names without extension)
	 * Ex: myfile.ext will become: myfile.@1505240360@.ext OR myfile.@a1-32_zx@.ext
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param 	STRING 	$file 						:: The file name (with version or not) to be processed ; if version detected will be preserved
	 * @param 	STRING 	$version 					:: The version to be added ; if the version is empty, a stdmtime version will be used (microtime: 1517576620.6128 as 15175766206128) ; if version is invalid, will NOT add a version: allowed characters for version (as safe valid name): [a-z0-9] _ - (except the . @ which are allowed but will be removed)
	 *
	 * @return 	STRING								:: The fixed file name with a version
	 */
	public static function fnameVersionAdd(?string $file, ?string $version=null) : string {
		//--
		$file = (string) self::fnameVersionClear((string)trim((string)$file)); // clear any previous version ...
		if((string)$file === '') {
			return '';
		} //end if
		//--
		if((string)trim((string)$version) === '') {
			$version = (string) strtr((string)microtime(true), [ '.' => '' ]); // version stdmtime
		} //end if
		$version = (string) trim((string)strtolower((string)str_replace(['.', '@'], ['', ''], (string)Smart::safe_validname((string)$version))));
		if((string)$version === '') {
			return (string) $file; // just in case
		} //end if
		//--
		$file_no_ext = (string) self::extractPathFileNoExtName((string)$file); // fix: removed strtolower()
		$file_ext = (string) self::extractPathFileExtension((string)$file); // fix: removed strtolower()
		//--
		if((string)$file_ext === '') { // because file versioning expects a valid file extension, to avoid break when version remove will find no extension and would consider the version as extension, add something as extension
			$file_ext = '_no-ext_'; // {{{SYNC-FILE-VER-NOEXT}}}
		} //end if
		//--
		$fwithver = (string) $file_no_ext.'.@'.$version.'@.'.$file_ext;
		//--
		$test_ver = (string) self::fnameVersionGet((string)$fwithver);
		if((string)$test_ver === '') {
			Smart::log_warning(__METHOD__.' # Failed to get the FileName Version from: `'.$fwithver.'` [`'.$file.'`, `'.$version.'`]');
		} //end if
		//--
		return (string) $fwithver;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Get the version from a file name.
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param 	STRING 	$file 						:: The file name to be processed
	 *
	 * @return 	STRING								:: The version from filename or ''
	 */
	public static function fnameVersionGet(?string $file) : string {
		//--
		$file = (string) $file;
		//--
		$version = '';
		//--
		if((strpos($file, '.@') !== false) AND (strpos($file, '@.') !== false)) {
			//--
			$arr = (array) explode('.@', (string)$file);
			if(!array_key_exists(0, $arr)) {
				$arr[0] = null;
			} //end if
			if(!array_key_exists(1, $arr)) {
				$arr[1] = null;
			} //end if
			//--
			$arr2 = (array) explode('@.', (string)$arr[1]);
			if(!array_key_exists(0, $arr2)) {
				$arr2[0] = null;
			} //end if
			if(!array_key_exists(1, $arr2)) {
				$arr2[1] = null;
			} //end if
			//--
			$version = (string) $arr2[0];
			//--
		} //end if
		//--
		return (string) $version;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Check a file name for a specific version.
	 *
	 * @access 		private
	 * @internal
	 *
	 * @param 	STRING 	$file 						:: The file name to be checked
	 * @param 	STRING 	$version 					:: The version to be checked
	 *
	 * @return 	0/1									:: returns 1 if the version is detected ; otherwise returns 0 if version not detected
	 */
	public static function fnameVersionCheck(?string $file, ?string $version) : int {
		//--
		$file = (string) trim((string)$file);
		$version = (string) trim((string)strtolower((string)str_replace(['.', '@'], '', (string)Smart::safe_validname((string)$version))));
		//--
		if(stripos($file, '.@'.$version.'@.') !== false) {
			return 1;
		} //end if
		//--
		return 0;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Return the folder name from a path (except last trailing slash: /)
	 *
	 * @param STRING 	$y_path						:: the path (dir or file)
	 * @return STRING 								:: a directory path [FOLDER NAME]
	 */
	public static function extractPathDir(?string $y_path) : string {
		//--
		$y_path = (string) trim((string)$y_path);
		if((string)$y_path === '') {
			return '';
		} //end if
		//--
		$y_path = (string) trim((string)Smart::safe_pathname((string)$y_path, '', true)); // limit
		if((string)$y_path === '') {
			return '';
		} //end if
		//--
		$arr = (array) Smart::path_info((string)$y_path);
		//--
		return (string) trim((string)Smart::safe_pathname((string)$arr['dirname'], '', true)); // limit ; this may contain /
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Return the file name (includding extension) from path
	 * WARNING: path_info('c:\\file.php') will not work correct on unix, but on windows will work correct both: path_info('c:\\file.php') and path_info('path/file.php'
	 * @param STRING 	$y_path			path or file
	 * @return STRING 					[FILE NAME]
	 */
	public static function extractPathFileName(?string $y_path) : string {
		//--
		$y_path = (string) trim((string)$y_path);
		if((string)$y_path === '') {
			return '';
		} //end if
		//--
		$y_path = (string) trim((string)Smart::safe_pathname((string)$y_path, '', true)); // limit
		if((string)$y_path === '') {
			return '';
		} //end if
		//--
		$arr = (array) Smart::path_info((string)$y_path);
		//--
		return (string) trim((string)Smart::safe_filename((string)$arr['basename'], '', true)); // limit
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Return the file name (WITHOUT extension) from path
	 *
	 * @param STRING 	$y_path			path or file
	 * @return STRING 					[FILE NAME]
	 */
	public static function extractPathFileNoExtName(?string $y_path) : string {
		//--
		$y_path = (string) trim((string)$y_path);
		if((string)$y_path === '') {
			return '';
		} //end if
		//--
		$y_path = (string) trim((string)Smart::safe_pathname((string)$y_path, '', true)); // limit
		if((string)$y_path === '') {
			return '';
		} //end if
		//--
		$arr = (array) Smart::path_info((string)$y_path);
		//--
		$tmp_ext = (string) $arr['extension'];
		$tmp_file = (string) $arr['basename'];
		//--
		$str_len = (int) ((int)strlen($tmp_file) - (int)strlen($tmp_ext) - 1);
		//--
		if((int)strlen($tmp_ext) > 0) {
			// with .extension
			$tmp_xfile = (string) substr((string)$tmp_file, 0, (int)$str_len);
		} else {
			// no extension
			$tmp_xfile = (string) $tmp_file;
		} //end if else
		//--
		return (string) trim((string)Smart::safe_filename((string)$tmp_xfile, '', true)); // limit
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Return the file extension (without .) from path
	 *
	 * @param STRING 	$y_path			path or file
	 * @return STRING 					[FILE EXTENSION]
	 */
	public static function extractPathFileExtension(?string $y_path) : string {
		//--
		$y_path = (string) trim((string)$y_path);
		if((string)$y_path === '') {
			return '';
		} //end if
		//--
		$y_path = (string) trim((string)Smart::safe_pathname((string)$y_path, '', true)); // limit
		if((string)$y_path === '') {
			return '';
		} //end if
		//--
		if(strpos((string)$y_path, '.') === false) {
			return '';
		} //end if
		//--
		$arr = (array) Smart::path_info((string)$y_path);
		//--
		return (string) trim((string)strtolower((string)Smart::safe_filename((string)$arr['extension'], '', true))); // limit
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Generate a prefixed dir from a base62 / base58 / base36 / base32 / base16 / base10 UID, 8..72 chars length : [a-zA-Z0-9].
	 * It does include also the UID as final folder segment.
	 * Example: for ID 8iAz0WtTuV72QZ72Re5X0PlIgB23M6 and spectrum 2 will return: 8i/Az/8iAz0WtTuV72QZ72Re5X0PlIgB23M6/ as the generated prefixed path.
	 * This have to be used for large folder storage structure to avoid limitations on some filesystems (ext3 / ntfs) where max sub-dirs per dir is 32k.
	 *
	 * The prefixed path will be grouped by each 2 characters (sub-folders per folder, max: 62 * 62 = 3844 ; min: 10 * 10 = 100).
	 * The minimum length of UID is 8 chars, the max length is 72 chars.
	 *
	 * @param STRING 		$y_id			8..72 chars id (uid)
	 * @param INTEGER		$y_spectrum 	1..7 the expanding levels spectrum
	 * @return STRING 						Prefixed Path
	 */
	public static function prefixedUidPath(?string $y_id, int $y_spectrum) : string {
		//--
		$y_id = (string) trim((string)$y_id);
		if(
			((int)strlen((string)$y_id) < 8)
			OR
			((int)strlen((string)$y_id) > 72)
			OR
			(!preg_match('/^[a-zA-Z0-9]+$/', (string)$y_id))
		) {
			Smart::log_warning(__METHOD__.' # Invalid ID (min length is 8 ; max length is 72 ; may contain only [a-zA-Z0-9] characters) ['.$y_id.']');
			$y_id = '00000000'; // 8 chars long
		} //end if
		//--
		$y_spectrum = (int) $y_spectrum;
		if((int)$y_spectrum < 1) {
			Smart::log_warning(__METHOD__.' # Invalid Spectrum (min is 1): ['.(int)$y_spectrum.']');
			$y_spectrum = 1;
		} elseif((int)$y_spectrum > 3) {
			Smart::log_warning(__METHOD__.' # Invalid Spectrum (max is 3): ['.(int)$y_spectrum.']');
			$y_spectrum = 3;
		} //end if else
		//--
		$arr = [];
		for($i=0; $i<(int)($y_spectrum * 2); $i++) {
			$arr[] = (string) substr((string)$y_id, (int)$i, 2);
			$i++;
		} //end for
		$arr[] = (string) $y_id; // this have to be the last entry
		//--
		$dir = (string) rtrim((string)implode('/', (array)$arr),'/').'/';
		//--
		if(!self::checkIfSafePath((string)$dir)) { // dir is always a relative path, no need to allow here check for absolute or protected
			Smart::log_warning(__METHOD__.' # Invalid Dir Path: ['.$dir.'] :: From ID: ['.$y_id.']');
			return 'tmp/invalid/pfx-uid-path/'; // this error should not happen ...
		} //end if
		//--
		return (string) $dir;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Get the File MimeType
	 *
	 * @param STRING 		$file_name_or_path			the filename or path (includding file extension) ; Ex: file.ext or path/to/file.ext
	 * @return STRING 									the mime type by extension (will also detect some standard files without extension: ex: readme)
	 */
	public static function getMimeType(?string $file_name_or_path) : string {
		//--
		return (string) self::mimeEval((string)$file_name_or_path, false);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Get the File MimeType
	 *
	 * @param STRING 		$file_name_or_path			the filename or path (includding file extension) ; Ex: file.ext or path/to/file.ext
	 * @param MIXED 		$disposition 				EMPTY STRING (leave as is) ; ENUM: attachment | inline - to force a disposition type
	 * @return ARRAY 									Example: ARRAY [ 0 => 'text/plain' ; 1 => 'inline; filename="file.ext"' ; 2 => 'inline' ] OR [ 0 => 'application/octet-stream' ; 1 => 'attachment; filename="file.ext"' ; 2 => 'attachment' ]
	 */
	public static function getArrMimeType(?string $file_name_or_path, ?string $disposition='') : array {
		//--
		return (array) self::mimeEval((string)$file_name_or_path, (string)$disposition);
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 * Evaluate and return the File MimeType (and *Optional* the Disposition by File Extension).
	 *
	 * @param STRING 		$yfile			the filename or path (includding file extension) ; Ex: file.ext or path/to/file.ext
	 * @param MIXED 		$ydisposition 	NULL or EMPTY STRING (leave as is) ; ENUM: attachment | inline - to force a disposition type ; BOOLEAN: FALSE to get just Mime Type (TRUE is currently not used)
	 * @return MIXED 						ARRAY [ 0 => mimeType ; 1 => inline/attachment; filename="file.ext" ; 2 => inline/attachment ] ; IF $ydisposition === FALSE will return STRING: mimeType
	 */
	private static function mimeEval(?string $yfile, $ydisposition=null) { // mixed type: STRING | ARRAY
		//--
		$yfile = (string) Smart::safe_pathname((string)$yfile);
		//--
		$file = (string) self::extractPathFileName((string)$yfile); // bug fixed: if a full path is sent, try to get just the file name to return
		$lfile = (string) strtolower((string)$file);
		//--
		$type = '';
		$disp = '';
		//--
		if(in_array((string)$lfile, [ // all lowercase as file is already strtolower
			'#release',
			'license',
			'license-bsd',
			'license-gplv3',
			'changelog',
			'changes',
			'readme',
			'makefile',
			'cmake',
			'meson.build',
			'go.mod', // go module
			'go.sum', // go checksum
			'mime.types', // apache
			'magic', // apache
			'manifest', // github
			'exports',
			'fstab',
			'group',
			'hosts',
			'machine-id',
			'.htaccess',
			'.htpasswd',
			'.gitignore',
			'.gitattributes',
			'.gitmodules',
			'.properties',
		])) {
			$extension = (string) $lfile;
		} else {
			$extension = (string) strtolower((string)self::extractPathFileExtension((string)$yfile)); // [OK]
		} //end if else
		//--
		switch((string)$extension) {
			//-------------- html / css
			case 'htm':
			case 'html':
			case 'mtpl': // marker tpl templating
			case 'tpl':  // tpl templating
			case 'twist': // tpl twist
			case 'twig': // twig templating
			case 't3fluid': // typo3 fluid templating
			case 'django': // django templating
				$type = 'text/html';
				$disp = 'attachment';
				break;
			case 'css':
			case 'less':
			case 'scss':
			case 'sass':
				$type = 'text/css';
				$disp = 'attachment';
				break;
			//-------------- php
			case 'php':
				$type = 'application/x-php';
				$disp = 'attachment';
				break;
			//-------------- web assembler
			case 'wasm':
				$type = 'application/wasm';
				$disp = 'attachment';
				break;
			//-------------- javascript
			case 'js':
			case 'mjs':
				$type = 'application/javascript';
				$disp = 'attachment';
				break;
			case 'json':
				$type = 'application/json';
				$disp = 'attachment';
				break;
			//-------------- xml
			case 'xhtml':
			case 'xml':
			case 'xsl':
			case 'dtd':
			case 'sgml': // Standard Generalized Markup Language
			case 'glade': // glade UI XML file
			case 'ui': // qt ui XML file
				$type = 'application/xml';
				$disp = 'attachment';
				break;
			//-------------- rss / atom / rdf
			case 'rdf':
				$type = 'application/rdf+xml';
				$disp = 'inline';
				break;
			case 'rss':
				$type = 'application/rss+xml';
				$disp = 'inline';
				break;
			case 'atom':
				$type = 'application/atom+xml';
				$disp = 'inline';
				break;
			//-------------- plain text and development
			case 'tex': // TeX
			case 'latex': // LaTEX
			case 'txt': // text
			case 'log': // log file
			case 'sql': // sql file
			case 'cf': // config file
			case 'cfg': // config file
			case 'conf': // config file
			case 'config': // config file
			case 'sh': // shell script
			case 'bash': // bash (shell) script
			case 'awk': // AWK script
			case 'll': // llvm IR assembler
			case 's': // llvm IR assembler
			case 'asm': // assembler (x86)
			case 'aasm': // assembler (arm)
			case 'masm': // assembler (mips)
			case 'cmd': // windows command file
			case 'bat': // windows batch file
			case 'ps1': // windows powershell
			case 'psm1': // windows powershell
			case 'psd1': // windows powershell
			case 'asp': // active server page
			case 'csharp': // C#
			case 'cs': // C#
			case 'm': // Objective C Method
			case 'c': // C
			case 'h': // C header
			case 'y': // Yacc source code file
			case 'f': // Fortran
			case 'fs': // Fortran Sharp
			case 'fsharp': // Fortran Sharp
			case 'r': // R language
			case 'd': // D language
			case 'diff': // Diff File
			case 'patch': // Diff Patch
			case 'pro': // QT project file
			case 'cpp': // C++
			case 'hpp': // C++ header
			case 'ypp': // Bison source code file
			case 'cxx': // C++
			case 'hxx': // C++ header
			case 'yxx': // Bison source code file
			case 'csh': // C-Shell script
			case 'tcl': // TCL
			case 'tk': // Tk
			case 'lua': // Lua
			case 'gjs': // gnome js
			case 'toml': // Tom's Obvious, Minimal Language (used with Cargo / Rust definitions)
			case 'rs': // Rust Language
			case 'go': // Go Lang
			case 'go.mod': // Go Module
			case 'go.sum': // Go Module Checksum
			case 'coffee': // Coffee Script
			case 'cson': // Coffee Script
			case 'ocaml': // Ocaml
			case 'ml': // Ocaml ML
			case 'mli': // Ocaml MLI (plain signature)
			case 'erl': // Erlang
			case 'hrl': // Erlang macro
			case 'pl': // perl
			case 'pm': // perl module
			case 'py': // python
			case 'phps': // php source, assign text/plain !
			case 'hh': // hip-hop (a kind of PHP for HipHop VM)
			case 'swift': // apple swift language
			case 'vala': // vala language
			case 'vapi': // vala vapi
			case 'deps': // vala deps
			case 'hx': // haxe
			case 'hxml': // haxe compiler arguments
			case 'hs': // haskell
			case 'lhs': // haskell literate
			case 'jsp': // java server page (html + syntax)
			case 'java': // java source code
			case 'groovy': // apache groovy language
			case 'gvy': // apache groovy language
			case 'gy': // apache groovy language
			case 'gsh': // apache groovy language, shell script
			case 'kotlin': // kotlin language
			case 'kt': // kotlin language
			case 'ktm': // kotlin language module
			case 'kts': // kotlin language script, shell script
			case 'scala': // Scala
			case 'sc': // scala
			case 'gradle': // automation tool for java like languages
			case 'ss': // scheme
			case 'scm': // scheme
			case 'sld': // scheme
			case 'pas': // Delphi / Pascal
			case 'as': // action script
			case 'ts': // type script
			case 'tsx': // type script
			case 'basic': // Basic
			case 'bas': // basic
			case 'vb': // visual basic - vbnet
			case 'vbs': // visual basic script - vbnet
			case 'openscad': // openscad
			case 'jscad': // openscad (js version)
			case 'scad': // openscad
			case 'stl': // openscad
			case 'obj': // openscad
			case 'inc': // include file
			case 'ins': // install config file
			case 'inf': // info file
			case 'ini': // ini file
			case 'yml': // yaml file
			case 'yaml': // yaml file
			case 'md': // markdown
			case 'markdown': // markdown
			case 'protobuf': // protocol buffers
			case 'pb': // protocol buffers
			case 'vhd': // vhdl
			case '#release': // release
			case 'license': // license
			case 'license-bsd': // license
			case 'license-gplv3': // license
			case 'changelog': // changelog
			case 'changes': // changes
			case 'readme': // license
			case 'makefile': // makefile
			case 'cmake': // cmake file
			case 'meson.build': // meson build file
			case 'mime.types': // apache
			case 'magic': // apache
			case 'manifest': // github
			case 'exports': // linux exports
			case 'fstab': // linux fstab
			case 'group': // linux group
			case 'hosts': // linux hosts
			case 'machine-id': // openbsd machine-id
			case '.htaccess': // .htaccess
			case '.htpasswd': // .htpasswd
			case '.gitignore': // git ignore
			case '.gitattributes': // git attributes
			case '.gitmodules': // git modules
			case '.properties': // properties file
			case 'pem': // PEM Certificate File
			case 'crl': // Certificate Revocation List
			case 'crt': // Certificate File
			case 'key': // Certificate Key File
			case 'keys': // Bind DNS keys
			case 'dns': // DNS Config
			case 'csp': // Content Security Policy
			case 'httph': // HTTP Header
			case 'dist': // .dist files are often configuration files which do not contain the real-world deploy-specific parameters
			case 'lock': // ex: yarn.lock
				$type = 'text/plain';
				$disp = 'attachment';
				break;
			//-------------- web images
			case 'svg':
				$type = 'image/svg+xml';
				$disp = 'inline';
				break;
			case 'png':
				$type = 'image/png';
				$disp = 'inline';
				break;
			case 'gif':
				$type = 'image/gif';
				$disp = 'inline';
				break;
			case 'jpg':
			case 'jpe':
			case 'jpeg':
				$type = 'image/jpeg';
				$disp = 'inline';
				break;
			case 'webp':
				$type = 'image/webp';
				$disp = 'inline';
				break;
			case 'ico':
				$type = 'image/vnd.microsoft.icon';
				$disp = 'inline';
				break;
			//-------------- other images
			case 'tif':
			case 'tiff':
				$type = 'image/tiff';
				$disp = 'attachment';
				break;
			case 'wmf':
				$type = 'application/x-msmetafile';
				$disp = 'attachment';
				break;
			case 'bmp':
				$type = 'image/bmp';
				$disp = 'attachment';
				break;
			//-------------- fonts
			case 'ttf':
				$type = 'application/x-font-ttf';
				$disp = 'attachment';
				break;
			case 'woff':
				$type = 'application/x-font-woff';
				$disp = 'attachment';
				break;
			case 'woff2':
				$type = 'application/x-font-woff2';
				$disp = 'attachment';
				break;
			//-------------- portable documents
			case 'pdf':
				$type = 'application/pdf';
				$disp = 'inline'; // 'attachment';
				break;
			case 'xfdf':
				$type = 'application/vnd.adobe.xfdf';
				$disp = 'attachment';
				break;
			case 'epub':
				$type = 'application/epub+zip';
				$disp = 'attachment';
				break;
			//-------------- email / calendar / addressbook
			case 'eml':
				$type = 'message/rfc822';
				$disp = 'attachment';
				break;
			case 'ics':
				$type = 'text/calendar';
				$disp = 'attachment';
				break;
			case 'vcf':
				$type = 'text/vcard';
				$disp = 'attachment';
				break;
			case 'vcs':
				$type = 'text/x-vcalendar';
				$disp = 'attachment';
				break;
			case 'vcard':
				$type = 'text/x-vcard';
				$disp = 'attachment';
				break;
			case 'ldif':
				$type = 'text/ldif';
				$disp = 'attachment';
				break;
			//-------------- data
			case 'csv': // csv comma
			case 'tab': // csv tab
				$type = 'text/csv';
				$disp = 'attachment';
				break;
			//-------------- specials
			case 'asc':
			case 'sig':
				$type = 'application/pgp-signature';
				$disp = 'attachment';
				break;
			case 'curl':
				$type = 'application/vnd.curl';
				$disp = 'attachment';
				break;
			//-------------- graphics
			case 'psd': // photoshop file
			case 'xcf': // gimp file
				$type = 'image/x-xcf';
				$disp = 'attachment';
				break;
			case 'ai': // illustrator file
			case 'eps':
			case 'ps':
				$type = 'application/postscript';
				$disp = 'attachment';
				break;
			//-------------- web video
			case 'ogg': // theora audio
			case 'oga':
			case 'opus':
				$type = 'audio/ogg';
				$disp = 'inline';
				break;
			case 'ogv': // theora video
				$type = 'video/ogg';
				$disp = 'inline';
				break;
			case 'weba': // google vp8
				$type = 'audio/webm';
				$disp = 'inline';
				break;
			case 'webm': // google vp8
				$type = 'video/webm';
				$disp = 'inline';
				break;
			//-------------- other video
			case 'mp4':
				$type = 'video/mp4';
				$disp = 'attachment';
				break;
			case 'mpeg':
			case 'mpg':
			case 'mpe':
			case 'mpv':
				$type = 'video/mpeg';
				$disp = 'attachment';
				break;
			case 'mp4a':
				$type = 'audio/mp4';
				$disp = 'attachment';
				break;
			case 'mpga':
			case 'mp2':
			case 'mp3':
				$type = 'audio/mpeg';
				$disp = 'attachment';
				break;
			case 'qt':
			case 'mov':
				$type = 'video/quicktime';
				$disp = 'attachment';
				break;
			case 'flv':
				$type = 'video/x-flv';
				$disp = 'attachment';
				break;
			case 'avi':
				$type = 'video/x-msvideo';
				$disp = 'attachment';
				break;
			case 'wm':
			case 'wmv':
			case 'wmx':
			case 'wvx':
				$type = 'video/x-ms-'.$extension;
				$disp = 'attachment';
				break;
			//-------------- flash
			case 'swf':
				$type = 'application/x-shockwave-flash';
				$disp = 'attachment';
				break;
			//-------------- rich text
			case 'rtf':
				$type = 'application/rtf';
				$disp = 'attachment';
				break;
			case 'abw': // Abi Word
				$type = 'application/x-abiword';
				$disp = 'attachment';
				break;
			//-------------- openoffice / libreoffice
			case 'odc':
				$type = 'application/vnd.oasis.opendocument.chart';
				$disp = 'attachment';
				break;
			case 'otc':
				$type = 'application/vnd.oasis.opendocument.chart-template';
				$disp = 'attachment';
				break;
			case 'odf':
			case 'sxm':
				$type = 'application/vnd.oasis.opendocument.formula';
				$disp = 'attachment';
				break;
			case 'otf':
				$type = 'application/vnd.oasis.opendocument.formula-template';
				$disp = 'attachment';
				break;
			case 'odg':
			case 'fodg':
			case 'sxd':
				$type = 'application/vnd.oasis.opendocument.graphics';
				$disp = 'attachment';
				break;
			case 'otg':
				$type = 'application/vnd.oasis.opendocument.graphics-template';
				$disp = 'attachment';
				break;
			case 'odi':
				$type = 'application/vnd.oasis.opendocument.image';
				$disp = 'attachment';
				break;
			case 'oti':
				$type = 'application/vnd.oasis.opendocument.image-template';
				$disp = 'attachment';
				break;
			case 'odp':
			case 'fodp':
			case 'sxi':
				$type = 'application/vnd.oasis.opendocument.presentation';
				$disp = 'attachment';
				break;
			case 'otp':
			case 'sti':
				$type = 'application/vnd.oasis.opendocument.presentation-template';
				$disp = 'attachment';
				break;
			case 'ods':
			case 'fods':
			case 'sxc':
				$type = 'application/vnd.oasis.opendocument.spreadsheet';
				$disp = 'attachment';
				break;
			case 'ots':
			case 'stc':
				$type = 'application/vnd.oasis.opendocument.spreadsheet-template';
				$disp = 'attachment';
				break;
			case 'odt':
			case 'fodt':
			case 'sxw':
				$type = 'application/vnd.oasis.opendocument.text';
				$disp = 'attachment';
				break;
			case 'ott':
			case 'stw':
				$type = 'application/vnd.oasis.opendocument.text-template';
				$disp = 'attachment';
				break;
			case 'otm':
				$type = 'application/vnd.oasis.opendocument.text-master';
				$disp = 'attachment';
				break;
			case 'oth':
				$type = 'application/vnd.oasis.opendocument.text-web';
				$disp = 'attachment';
				break;
			case 'odb':
				$type = 'application/vnd.oasis.opendocument.database';
				$disp = 'attachment';
				break;
			//-------------- ms office
			case 'doc':
			case 'dot':
				$type = 'application/msword';
				$disp = 'attachment';
				break;
			case 'docx':
			case 'dotx':
				$type = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
				$disp = 'attachment';
				break;
			case 'xla':
			case 'xlc':
			case 'xlm':
			case 'xls':
			case 'xlt':
			case 'xlw':
				$type = 'application/vnd.ms-excel';
				$disp = 'attachment';
				break;
			case 'xlsx':
			case 'xltx':
				$type = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
				$disp = 'attachment';
				break;
			case 'pot':
			case 'pps':
			case 'ppt':
				$type = 'application/vnd.ms-powerpoint';
				$disp = 'attachment';
				break;
			case 'potx':
			case 'ppsx':
			case 'pptx':
				$type = 'application/vnd.openxmlformats-officedocument.presentationml.presentation';
				$disp = 'attachment';
				break;
			case 'mdb':
				$type = 'application/x-msaccess';
				$disp = 'attachment';
				break;
			//-------------- archives
			case 'zstd':
				$type = 'application/zstd';
				$disp = 'attachment';
				break;
			case 'sz':
				$type = 'application/x-snappy-framed';
				$disp = 'attachment';
				break;
			case '7z':
				$type = 'application/x-7z-compressed';
				$disp = 'attachment';
				break;
			case 'xz':
				$type = 'application/x-xz';
				$disp = 'attachment';
				break;
			case 'tar':
				$type = 'application/x-tar';
				$disp = 'attachment';
				break;
			case 'tgz':
			case 'tbz':
				$type = 'application/x-compressed';
				$disp = 'attachment';
				break;
			case 'gz':
				$type = 'application/x-gzip';
				$disp = 'attachment';
				break;
			case 'bz2':
				$type = 'application/x-bzip2';
				$disp = 'attachment';
				break;
			case 'z':
				$type = 'application/x-compress';
				$disp = 'attachment';
				break;
			case 'zip':
				$type = 'application/zip';
				$disp = 'attachment';
				break;
			case 'rar':
				$type = 'application/x-rar-compressed';
				$disp = 'attachment';
				break;
			case 'sit':
				$type = 'application/x-stuffit';
				$disp = 'attachment';
				break;
			//-------------- packages
			case 'apk':
				$type = 'application/vnd.android.package-archive';
				$disp = 'attachment';
				break;
			//-------------- executables
			case 'exe':
			case 'msi':
			case 'dll':
			case 'com':
				$type = 'application/x-msdownload';
				$disp = 'attachment';
				break;
			//-------------- others, default
			default:
				$type = 'application/octet-stream';
				$disp = 'attachment';
			//--------------
		} //end switch
		//--
		if($ydisposition === false) {
			//--
			return (string) $type; // mime type
			//--
		} else {
			//--
			switch((string)$ydisposition) {
				case 'inline':
					$disp = 'inline'; // rewrite display mode
					break;
				case 'attachment':
					$disp = 'attachment'; // rewrite display mode
					break;
				default:
					// nothing
			} //end switch
			//--
			return [
				(string) $type, // mime type
				(string) $disp.'; filename="'.Smart::safe_filename((string)$file, '-').'"', // mime header disposition suffix
				(string) $disp // mime disposition
			];
			//--
		} //end if else
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	/**
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public static function registerInternalCacheToDebugLog() : void {
		//--
		if(SmartEnvironment::ifInternalDebug()) {
			if(SmartEnvironment::ifDebug()) {
				SmartEnvironment::setDebugMsg('extra', '***SMART-CLASSES:INTERNAL-CACHE***', [
					'title' => 'Smart (FileSysUtils) // Required Settings',
					'data' => 'FileSysUtils RootPath : `'.(defined('SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH') ? print_r(SMART_FRAMEWORK_FILESYSUTILS_ROOTPATH,1) : '').'`'
				]);
				SmartEnvironment::setDebugMsg('extra', '***SMART-CLASSES:INTERNAL-CACHE***', [
					'title' => 'Smart (FileSysUtils) // Internal Cache',
					'data' => 'Dump of Cached Static Dir Paths:'."\n".print_r(self::$cachedStaticDirPaths,1)
				]);
				SmartEnvironment::setDebugMsg('extra', '***SMART-CLASSES:INTERNAL-CACHE***', [
					'title' => 'Smart (FileSysUtils) // Internal Cache',
					'data' => 'Dump of Cached Static File Paths:'."\n".print_r(self::$cachedStaticFilePaths,1)
				]);
			} //end if
		} //end if
		//--
		return;
		//--
	} //END FUNCTION
	//================================================================


} //END CLASS


//=====================================================================================
//===================================================================================== CLASS END
//=====================================================================================


//=====================================================================================
//===================================================================================== CLASS START
//=====================================================================================


/**
 * Class: SmartGetFileSystem - provides the File System Get/Scan functions.
 *
 * This class requires the use of RELATIVE PATHS to force using correct path access in a web environment application.
 * Relative paths must be relative to the web application folder as folder: `some-folder/` or file: `some-folder/my-file.txt`.
 * Absolute paths are denied by internal checks as they are NOT SAFE in a Web Application from the security point of view ...
 * Also the backward path access like `../some-file-or-folder` is denied from the above exposed reasons.
 * Files and Folders must contain ONLY safe characters as: `[a-z] [A-Z] [0-9] _ - . @ #` ; folders can also contain slashes `/` (as path separators); no spaces are allowed in paths !!
 *
 * <code>
 *
 * // Get Storage example:
 * $filesys = new SmartGetFileSystem(true);
 * $data = $filesys->get_storage('my_dir/my_subdir');
 * print_r($data);
 *
 * // Search for Files example:
 * $obj = new SmartGetFileSystem();
 * $arr = $obj->search_files(true, 'uploads/', false, '.svg', 100);
 * print_r($arr);
 *
 * </code>
 *
 * @usage  		dynamic object: (new Class())->method() - This class provides only DYNAMIC methods
 * @hints 		This class can handle thread concurency to the filesystem in a safe way by using the LOCK_EX (lock exclusive) feature on each file written / appended thus making also reads to be safe
 *
 * @depends 	classes: Smart, SmartFileSysUtils
 * @version 	v.20261205
 * @package 	Application:FileSystem
 *
 */
final class SmartGetFileSystem {

	// ->


	//================================================================
	//--
	private $allow_protected_paths		= false;
	private $list_files_and_dirs		= false;
	private $num_size 					= 0;
	private $num_dirs_size				= 0;
	private $num_files_size				= 0;
	private $num_links 					= 0;
	private $num_dirs 					= 0;
	private $num_files 					= 0;
	private $errors_arr 				= [];
	private $scanned_folders 			= [];
	private $pattern_file_matches 		= [];
	private $pattern_dir_matches 		= [];
	private $pattern_search_str			= '';
	private $search_prevent_file		= '';
	private $search_prevent_override 	= '';
	private $limit_search_files			= 0;
	//--
	//================================================================


	//================================================================
	public function __construct(bool $list_files_and_dirs=false, bool $allow_protected_paths=false) { // CONSTRUCTOR
		//--
		$this->list_files_and_dirs   = (bool) $list_files_and_dirs;
		$this->allow_protected_paths = (bool) $allow_protected_paths;
		//--
		$this->init_vars();
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	private function init_vars() : void {
		//--
		$this->num_size 			= 0;
		$this->num_dirs_size 		= 0;
		$this->num_files_size 		= 0;
		$this->num_links 			= 0;
		$this->num_dirs 			= 0;
		$this->num_files 			= 0;
		$this->pattern_file_matches = [];
		$this->pattern_dir_matches 	= [];
		$this->scanned_folders 		= [];
		$this->errors_arr 			= [];
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	public function get_storage(?string $dir_name, bool $recurring=true, bool $include_dot_files=false, ?string $search_pattern='') : array {
		//--
		$dir_name = (string) $dir_name;
		$search_pattern = (string) $search_pattern;
		//--
		if((string)$dir_name === '') {
			Smart::log_warning(__METHOD__.' # Dir Name is Empty !');
			return [];
		} //end if
		//-- fix invalid path (must end with /)
		$dir_name = (string) SmartFileSysUtils::addPathTrailingSlash((string)$dir_name);
		//-- protection
		SmartFileSysUtils::raiseErrorIfUnsafePath((string)$dir_name, true, (bool)$this->allow_protected_paths); // deny absolute paths
		//--
		$this->init_vars();
		//--
		$this->limit_search_files = 0;
		//-- get
		$this->folder_iterator((bool)$recurring, (string)$dir_name, (bool)$include_dot_files, (string)$search_pattern); // no search pattern (return only sizes)
		//-- sort dirs list descending by modified time, newest first
		$this->pattern_dir_matches = array_keys($this->pattern_dir_matches);
		natsort($this->pattern_dir_matches);
		$this->pattern_dir_matches = array_values($this->pattern_dir_matches);
		//-- sort files list descending by modified time, newest first
		$this->pattern_file_matches = array_keys($this->pattern_file_matches);
		natsort($this->pattern_file_matches);
		$this->pattern_file_matches = array_values($this->pattern_file_matches);
		//--
		$arr = []; // {{{SYNC-SmartGetFileSystem-Output}}}
		//--
		$arr['quota'] 							= 0; //this will be set later
		$arr['path'] 							= (string) $dir_name;
		$arr['reccuring'] 						= (string) $recurring;
		$arr['search@max-files'] 				= (int)    $this->limit_search_files;
		$arr['search@pattern'] 					= (string) $this->pattern_search_str;
		$arr['restrict@dir-containing-file'] 	= (string) $this->search_prevent_file;
		$arr['restrict@dir-override'] 			= (string) $this->search_prevent_override;
		//--
		$arr['errors'] 							= (array) $this->errors_arr;
		//--
		$arr['size']							= (int)   $this->num_size;
		$arr['size-dirs']						= (int)   $this->num_dirs_size;
		$arr['size-files']						= (int)   $this->num_files_size;
		$arr['links'] 							= (int)   $this->num_links; // this is just for info, it is contained in the dirs or files num
		$arr['dirs'] 							= (int)   $this->num_dirs;
		$arr['files'] 							= (int)   $this->num_files;
		$arr['list#dirs'] 						= (int)   Smart::array_size($this->pattern_dir_matches);
		$arr['list#files']						= (int)   Smart::array_size($this->pattern_file_matches);
		$arr['list-dirs'] 						= (array) $this->pattern_dir_matches;
		$arr['list-files'] 						= (array) $this->pattern_file_matches;
		//--
		return (array) $arr ;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	public function search_files(bool $recurring, ?string $dir_name, bool $include_dot_files, ?string $search_pattern, ?int $limit_search_files, ?string $search_prevent_file='', ?string $search_prevent_override='') : array {
		//--
		$dir_name = (string) $dir_name;
		$search_pattern = (string) $search_pattern;
		//--
		if((string)$dir_name === '') {
			Smart::log_warning(__METHOD__.' # Dir Name is Empty !');
			return [];
		} //end if
		//-- fix invalid path (must end with /)
		$dir_name = (string) SmartFileSysUtils::addPathTrailingSlash((string)$dir_name);
		//-- protection
		SmartFileSysUtils::raiseErrorIfUnsafePath((string)$dir_name, true, (bool)$this->allow_protected_paths); // deny absolute paths
		//--
		$this->init_vars();
		//--
		$this->limit_search_files = (int) Smart::format_number_int((int)$limit_search_files, '+');
		//--
		$this->list_files_and_dirs = true;
		$this->folder_iterator((bool)$recurring, (string)$dir_name, (bool)$include_dot_files, (string)$search_pattern, (string)$search_prevent_file, (string)$search_prevent_override); // ! search pattern (return found files and dirs up to max matches)
		//-- sort dirs list descending by modified time, newest first
		arsort($this->pattern_dir_matches, SORT_NUMERIC);
		$this->pattern_dir_matches = array_keys($this->pattern_dir_matches);
		//-- sort files list descending by modified time, newest first
		arsort($this->pattern_file_matches, SORT_NUMERIC);
		$this->pattern_file_matches = array_keys($this->pattern_file_matches);
		//--
		$arr = []; // {{{SYNC-SmartGetFileSystem-Output}}}
		//--
		$arr['quota'] 							= 0; //this will be set later
		$arr['path'] 							= (string) $dir_name;
		$arr['reccuring'] 						= (string) $recurring;
		$arr['search@max-files'] 				= (int)    $this->limit_search_files;
		$arr['search@pattern'] 					= (string) $this->pattern_search_str;
		$arr['restrict@dir-containing-file'] 	= (string) $this->search_prevent_file;
		$arr['restrict@dir-override'] 			= (string) $this->search_prevent_override;
		//--
		$arr['errors'] 							= (array) $this->errors_arr;
		//--
		$arr['size']							= (int)   $this->num_size;
		$arr['size-dirs']						= (int)   $this->num_dirs_size;
		$arr['size-files']						= (int)   $this->num_files_size;
		$arr['links'] 							= (int)   $this->num_links; // this is just for info, it is contained in the dirs or files num
		$arr['dirs'] 							= (int)   $this->num_dirs;
		$arr['files'] 							= (int)   $this->num_files;
		$arr['list#dirs'] 						= (int)   Smart::array_size($this->pattern_dir_matches);
		$arr['list#files']						= (int)   Smart::array_size($this->pattern_file_matches);
		$arr['list-dirs'] 						= (array) $this->pattern_dir_matches;
		$arr['list-files'] 						= (array) $this->pattern_file_matches;
		//--
		return (array) $arr ;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	private function get_std_real_dir_path(?string $relative_or_linked_path) : string {
		//--
		$relative_or_linked_path = (string) trim((string)$relative_or_linked_path);
		if((string)$relative_or_linked_path === '') {
			return '';
		} //end if
		//--
		$relative_or_linked_path = (string) Smart::real_path((string)$relative_or_linked_path);
		$relative_or_linked_path = (string) rtrim((string)$relative_or_linked_path, '/');
		//--
		return (string) $relative_or_linked_path;
		//--
	} //END FUNCTION
	//================================================================


	//================================================================
	private function folder_iterator(bool $recurring, ?string $dir_name, bool $include_dot_files, ?string $search_pattern='', ?string $search_prevent_file='', ?string $search_prevent_override='') : void {
		//--
		$recurring = (bool) $recurring;
		$dir_name = (string) $dir_name;
		$include_dot_files = (bool) $include_dot_files;
		$search_pattern = (string) $search_pattern;
		$search_prevent_file = (string) $search_prevent_file;
		$search_prevent_override = (string) $search_prevent_override;
		//--
		if((string)$dir_name === '') {
			Smart::log_warning(__METHOD__.' # Dir Name is Empty !');
			return; // this function does not return anything, but just stop here in this case
		} //end if
		//-- fix invalid path (must end with /)
		$dir_name = (string) SmartFileSysUtils::addPathTrailingSlash((string)$dir_name);
		//-- protection
		SmartFileSysUtils::raiseErrorIfUnsafePath((string)$dir_name, true, (bool)$this->allow_protected_paths); // deny absolute paths
		//--
		clearstatcache(true, (string)$dir_name);
		//--
		$this->pattern_search_str 		= (string) $search_pattern;
		$this->search_prevent_file 		= (string) $search_prevent_file;
		$this->search_prevent_override 	= (string) $search_prevent_override;
		//--
		if((SmartFileSysUtils::pathExists((string)$dir_name)) AND (!SmartFileSysUtils::isFile((string)$dir_name))) { // can be dir or link
			//-- circular reference check for linked dirs that can trap execution into an infinite loop ; catch here ... otherwise will be catched by the max path lenth allowance
			if(!array_key_exists((string)$this->get_std_real_dir_path((string)$dir_name), $this->scanned_folders)) {
				$this->scanned_folders[(string)$this->get_std_real_dir_path((string)$dir_name)] = 0; // PHP8 Fix
			} //end if
			if((int)$this->scanned_folders[(string)$this->get_std_real_dir_path((string)$dir_name)] > 1) {
			//	Smart::log_notice(__METHOD__.' # Cycle Trap Linked Dir Detected for: '.$dir_name);
				$this->errors_arr[] = (string) $dir_name;
				return; // this function does not return anything, but just stop here in this case
			} //end if
			//-- list
			$arr_dir_files = scandir((string)$dir_name); // mixed: can be array or false
			//--
			//if($handle = opendir($dir_name)) {
			if(($arr_dir_files !== false) AND ((int)Smart::array_size($arr_dir_files) > 0)) {
				//---------------------------------------
				//while(false !== ($file = readdir($handle))) {
				for($i=0; $i<Smart::array_size($arr_dir_files); $i++) {
					//--
					$file = (string) $arr_dir_files[$i]; // used by for loop
					//--
					if(((string)$file !== '') AND ((string)$file !== '.') AND ((string)$file !== '..')) { // fix empty, skip get the unsafe file names to avoid errors
						//--
						if(SmartFileSysUtils::checkIfSafeFileOrDirName((string)$file, true, (bool)$this->allow_protected_paths) !== 1) { // deny absolute paths
							Smart::log_warning(__METHOD__.' # Skip Unsafe FileName or DirName `'.$file.'` detected in path: '.$dir_name);
							continue; // skip
						} //end if
						//--
						if(($include_dot_files) OR ((!$include_dot_files) AND ((string)substr((string)$file, 0, 1) !== '.'))) {
							//--
							SmartFileSysUtils::raiseErrorIfUnsafePath((string)$dir_name.$file, true, (bool)$this->allow_protected_paths); // deny absolute paths
							//-- params to see if counted or added to pattern matches
							$tmp_allow_addition = 1;
							$tmp_add_pattern = 0;
							//-- this is for #private folders, will prevent searching in folders containing for example this file: .private-folder but can be overriden by the $search_prevent_override option exluding a particular path like folder/private/user1
							if(((int)strlen((string)$search_prevent_file) > 0) AND (SmartFileSysUtils::isFile((string)$dir_name.$search_prevent_file))) {
								if(((int)strlen((string)$search_prevent_override) <= 0) OR (((int)strlen((string)$search_prevent_override) > 0) AND (!SmartFileSysUtils::isFile((string)$dir_name.$search_prevent_override)))) {
									$tmp_allow_addition = 0;
								} //end if
							} //end if
							//-- this is a search pattern (search pattern does not apply to folders !!) ; if no empty will populate the pattern matches array with all files and folders matching ; to include all, use * or a particular search for the rest like myfile1
							if(((string)$search_pattern === '') OR (SmartFileSysUtils::isDir((string)$dir_name.$file))) {
								if($tmp_allow_addition) {
									if($this->list_files_and_dirs) {
										$tmp_add_pattern = 1;
									} //end if
								} //end if
							} else {
								if(((int)$this->limit_search_files <= 0) OR ((int)Smart::array_size($this->pattern_file_matches) < (int)$this->limit_search_files)) {
									if(
										((string)$search_pattern === '*') OR
										(
											((string)$search_pattern === '[image]') AND
											(
												((string)substr((string)$file, -4, 4) === '.svg')  OR
												((string)substr((string)$file, -4, 4) === '.gif')  OR
												((string)substr((string)$file, -4, 4) === '.png')  OR
												((string)substr((string)$file, -4, 4) === '.jpg')  OR
												((string)substr((string)$file, -5, 5) === '.jpeg') OR
												((string)substr((string)$file, -5, 5) === '.webp')
											)
										) OR
										(
											((string)$search_pattern !== '*') AND
											((string)$search_pattern !== '[image]') AND
											(
												((strpos((string)$search_pattern, '*') !== false) AND (stripos((string)$file, (string)str_replace('*', '', (string)$search_pattern)) !== false)) // search for file contains the pattern # TODO: try to parse this in a more fancy way ...
												OR
												((strpos((string)$search_pattern, '*') === false) AND (stripos((string)strrev((string)$file), (string)strrev((string)$search_pattern)) === 0)) // search for file ends with pattern
											)
										)
									) {
										if($tmp_allow_addition) {
											if($this->list_files_and_dirs) {
												$tmp_add_pattern = 1;
											} //end if
										} //end if
									} else {
										$tmp_allow_addition = 0;
									} //end if else
								} //end if
							} //end if
							//--
							if((int)$this->limit_search_files > 0) { // the dir should not be taken in count here
								if((int)((int)$this->num_files + (int)$this->num_links) >= (int)$this->limit_search_files) {
									break;
								} //end if
							} //end if
							//--
							if(!SmartFileSysUtils::isLink((string)$dir_name.$file)) {
								//--
								if(SmartFileSysUtils::isDir((string)$dir_name.$file)) {
									//-- dir
									if($tmp_allow_addition) {
										//--
										$tmp_fsize = (int) Smart::format_number_int(SmartFileSysUtils::fileSize((string)$dir_name.$file),'+');
										//--
										$this->num_dirs++;
										$this->num_size += (int) $tmp_fsize;
										$this->num_dirs_size += (int) $tmp_fsize;
										//--
										$tmp_fsize = 0;
										//--
										if($tmp_add_pattern) {
											if($recurring) { // if recurring, add the full path
												$this->pattern_dir_matches[(string)$dir_name.$file] = SmartFileSysUtils::fileOrDirMTime((string)$dir_name.$file);
											} else { // if not recurring, add just base path, without dir name prefix
												$this->pattern_dir_matches[(string)$file] = SmartFileSysUtils::fileOrDirMTime((string)$dir_name.$file);
											} //end if else
										} //end if
										//--
									} //end if
									//--
									if(!array_key_exists((string)$this->get_std_real_dir_path((string)$dir_name.$file), $this->scanned_folders)) {
										$this->scanned_folders[(string)$this->get_std_real_dir_path((string)$dir_name.$file)] = 0; // PHP8 Fix
									} //end if
									$this->scanned_folders[(string)$this->get_std_real_dir_path((string)$dir_name.$file)]++;
									//--
									if($recurring) {
										//-- we go search inside even if this folder name may not match the search pattern, it is a folder, except if dissalow addition from above
										$this->folder_iterator((bool)$recurring, (string)SmartFileSysUtils::addPathTrailingSlash((string)$dir_name.$file), (bool)$include_dot_files, (string)$search_pattern, (string)$search_prevent_file, (string)$search_prevent_override);
										//--
									} //end if
									//--
								} else {
									//-- file
									if($tmp_allow_addition) {
										//--
										$tmp_fsize = (int) Smart::format_number_int(SmartFileSysUtils::fileSize((string)$dir_name.$file),'+');
										//--
										$this->num_files++;
										$this->num_size += (int) $tmp_fsize;
										$this->num_files_size += (int) $tmp_fsize;
										//--
										$tmp_fsize = 0;
										//--
										if($tmp_add_pattern) {
											if($recurring) { // if recurring, add the full path
												$this->pattern_file_matches[(string)$dir_name.$file] = SmartFileSysUtils::fileOrDirMTime((string)$dir_name.$file);
											} else { // if not recurring, add just base path, without dir name prefix
												$this->pattern_file_matches[(string)$file] = SmartFileSysUtils::fileOrDirMTime((string)$dir_name.$file);
											} //end if else
										} //end if
										//--
									} //end if
									//--
								} //end else
								//--
							} else {
								//-- link: dir or file or broken link
								if($tmp_allow_addition) {
									//--
									$link_origin = (string) SmartFileSysUtils::getLinkOrigin((string)$dir_name.$file); // deny absolute paths
									if(!SmartFileSysUtils::checkIfSafePath((string)$dir_name.$file, true, (bool)$this->allow_protected_paths)) { // deny absolute paths
										$link_origin = '';
									} //end if
									//--
									if(((string)$link_origin === '') OR (!SmartFileSysUtils::pathExists((string)$link_origin))) {
										//--
										// case of broken link or protected path ; do not include any of these
										//--
									} else {
										//--
										$tmp_size_arr = [];
										$tmp_fsize = 0; // checking the size with lstat() may break compare if on a different file system or in distributed storage on various OS
										//--
										$this->num_links++;
										//--
										if(SmartFileSysUtils::pathExists((string)$dir_name.$file, true)) { // here the real path must exists to be tested because if broken link and stat on it (file modif time) will log un-necessary errors ...
											//-- bugfix: not if broken link
											$this->num_size += (int) $tmp_fsize;
											if($tmp_add_pattern) {
												if(SmartFileSysUtils::isDir((string)$dir_name.$file)) {
													//--
													$this->num_dirs++;
													$this->num_dirs_size += (int) $tmp_fsize;
													if(!!$recurring) { // if recurring, add the full path
														$this->pattern_dir_matches[(string)$dir_name.$file] = SmartFileSysUtils::fileOrDirMTime((string)$dir_name.$file);
													} else { // if not recurring, add just base path, without dir name prefix
														$this->pattern_dir_matches[(string)$file] = SmartFileSysUtils::fileOrDirMTime((string)$dir_name.$file);
													} //end if else
													//--
													if((string)$this->get_std_real_dir_path((string)$link_origin) !== (string)$this->get_std_real_dir_path((string)$dir_name.$file)) { // avoid register if this is the same as the linked folder (this happen in rare situations ; ex: with the 1st sub-level linked folders)
														if(!array_key_exists((string)$this->get_std_real_dir_path((string)$link_origin), $this->scanned_folders)) {
															$this->scanned_folders[(string)$this->get_std_real_dir_path((string)$link_origin)] = 0; // PHP8 Fix
														} //end if
														$this->scanned_folders[(string)$this->get_std_real_dir_path((string)$link_origin)]++; // if link origin real path is different, register it too
													} //end if
													if(!array_key_exists((string)$this->get_std_real_dir_path((string)$dir_name.$file), $this->scanned_folders)) {
														$this->scanned_folders[(string)$this->get_std_real_dir_path((string)$dir_name.$file)] = 0; // PHP8 Fix
													} //end if
													$this->scanned_folders[(string)$this->get_std_real_dir_path((string)$dir_name.$file)]++;
													//--
													if(!!$recurring) {
														//-- we go search inside even if this folder name may not match the search pattern, it is a folder, except if dissalow addition from above
														$this->folder_iterator((bool)$recurring, (string)SmartFileSysUtils::addPathTrailingSlash((string)$dir_name.$file), (bool)$include_dot_files, (string)$search_pattern, (string)$search_prevent_file, (string)$search_prevent_override);
														//--
													} //end if
													//--
												} else {
													//--
													$this->num_files++;
													$this->num_files_size += (int) $tmp_fsize;
													if($recurring) { // if recurring, add the full path
														$this->pattern_file_matches[(string)$dir_name.$file] = SmartFileSysUtils::fileOrDirMTime((string)$dir_name.$file);
													} else { // if not recurring, add just base path, without dir name prefix
														$this->pattern_file_matches[(string)$file] = SmartFileSysUtils::fileOrDirMTime((string)$dir_name.$file);
													} //end if else
													//--
												} //end if else
											} //end if
											//--
										} //end if
										//--
										$tmp_fsize = 0;
										$tmp_size_arr = [];
										//--
									} //end if else
									//--
								} //end if
								//--
							} //end if else
							//--
						} //end if
						//--
					} //end if (. ..)
					//--
				} //end for
				//---------------------------------------
				//@closedir($handle);
				//---------------------------------------
			} else {
				//---------------------------------------
				$this->errors_arr[] = (string) $dir_name;
				//---------------------------------------
			} //end else
			//--
		} else {
			//---------------------------------------
			// nothing ...
			//---------------------------------------
		} //end if else
		//--
		return;
		//--
	} //END FUNCTION
	//================================================================


} //END CLASS


//=====================================================================================
//===================================================================================== CLASS END
//=====================================================================================


// end of php code
