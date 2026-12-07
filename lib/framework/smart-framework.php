<?php
// [LIB - Smart.Framework :: Loader]
// (c) 2006-present unix-world.org - all rights reserved
// r.8.7 / smart.framework.v.8.7

//----------------------------------------------------- PREVENT EXECUTION BEFORE RUNTIME READY
if(!defined('SMART_FRAMEWORK_RUNTIME_READY')) { // this must be defined in the first line of the application
	@http_response_code(500);
	die('Invalid Runtime Status in PHP Script: '.@basename(__FILE__).' ...');
} //end if
//----------------------------------------------------- PREVENT SEPARATE EXECUTION WITH VERSION CHECK
if((!defined('SMART_FRAMEWORK_VERSION')) || ((string)SMART_FRAMEWORK_VERSION !== 'smart.framework.v.8.7')) {
	@http_response_code(500);
	die('Invalid Framework Version in PHP Script: '.@basename(__FILE__).' ...');
} //end if
//-----------------------------------------------------

// [===]+[!==] ready

//======================================================
// Smart-Framework v.8.7 # r.20261207
//======================================================
// Preferred:     PHP 8.4
// Stable with:   PHP 8.5, 8.4, PHP 8.3, PHP 8.2, PHP 8.1
// Unstable with: PHP 8.6 and later versions
// Broken with:   PHP 8.0 and earlier versions
//======================================================
// this library should be loaded from app web root only
//======================================================

// [REGEX-SAFE-OK] ; [PHP8]

//=====================================================================================
// LOAD FRAMEWORK LIBS !!! DO NOT CHANGE THE ORDER OF THE LIBS !!! LIBS DEPEND IN THIS DEFINED ORDER ON THE LIBS LOADED ABOVE !!!
//=====================================================================================
// {{{SYNC-SMART-FRAMEWORK-LIBS-ORDER}}}
//---------------------------------------------------- all these libs depend on lib runtime that need to be loaded via smart runtime before executing any function from these libs ...
require('lib/framework/lib_unicode.php'); 			// smart unicode (support)
require('lib/framework/lib_security.php'); 			// smart security (compliance)
require('lib/framework/lib_smart.php'); 			// smart (base) core + filesysutils
require('lib/framework/lib_cryptohs.php');			// smart crypto (utils) hash
require('lib/framework/lib_cryptoss.php');			// smart crypto (utils) symmetric
require('lib/framework/lib_cryptoas.php');			// smart crypto (utils) asymmetric
require('lib/framework/lib_archive.php');			// smart archive compress/uncompress support
require('lib/framework/lib_caching.php');			// smart cache (non-persistent + abstract persistent)
require('lib/framework/lib_templating.php');		// smart markers templating engine
require('lib/framework/lib_valid_parse.php');		// smart validators and parsers
require('lib/framework/lib_http_cli.php');			// smart http client
require('lib/framework/lib_auth.php');				// smart authentication
require('lib/framework/lib_registry.php');			// smart registry
//----------------------------------------------------
require('lib/framework/plugins/autoload.php'); 		// auto load framework plugins
//----------------------------------------------------
require('lib/framework/extras/autoload.php'); 		// auto load framework extras
//=====================================================================================


//=====================================================================================
//===================================================================================== CLASS START
//=====================================================================================


//--
if((string)trim((string)SMART_FRAMEWORK_ROOT_ABSOLUTE_PATH) === '') {
	@http_response_code(500);
	die('Empty value for SMART_FRAMEWORK_ROOT_ABSOLUTE_PATH detected in PHP Script: '.@basename(__FILE__).' ...');
} //end if
if((string)DIRECTORY_SEPARATOR !== '\\') { // do not test on windows, will fail, path may start with c: which is unsafe ...
	if((int)SmartFileSysUtils::checkIfSafePath((string)SMART_FRAMEWORK_ROOT_ABSOLUTE_PATH, false, true) !== 1) {
		@http_response_code(500);
		die('Invalid value for SMART_FRAMEWORK_ROOT_ABSOLUTE_PATH detected in PHP Script: '.@basename(__FILE__).' ...');
	} //end if
} //end if
//--


/**
 * Class: SmartFramework - provides app level functionalities.
 *
 * THIS CLASS IS FOR PRIVATE USE.
 * @access 		private
 * @internal
 *
 * @usage 		static object: Class::method() - This class provides only STATIC methods
 *
 * @depends 	extensions: classes: Smart, SmartFileSysUtils, SmartMarkersTemplating ; constants: SMART_FRAMEWORK_LIB_PATH
 * @version 	v.20260807
 * @package 	Application
 *
 */
final class SmartFramework { // this class should not depend of plugins, just the base


	private static ?string $tpl_err_msg_app = null;


	//================================================================
	/**
	 * Compose an App Error Message
	 *
	 * @access 		private
	 * @internal
	 *
	 */
	public static function app_error_message(?string $y_title, ?string $y_name, ?string $y_mode, ?string $y_type, ?string $y_svg_logo, ?int $y_width, ?string $y_area, ?string $y_errmsg, ?string $y_area_one, ?string $y_area_two) : string {
		//--
		if(self::$tpl_err_msg_app === null) {
			self::$tpl_err_msg_app = '';
			if(SmartFileSysUtils::isFile((string)SMART_FRAMEWORK_LIB_PATH.'templates/app-error-message.inc.htm', true) === true) { // use caching
				self::$tpl_err_msg_app = (string) SmartFileSysUtils::readStaticFile((string)SMART_FRAMEWORK_LIB_PATH.'templates/app-error-message.inc.htm'); // from 'lib/framework/'
			} //end if
		} //end if
		if((string)trim((string)self::$tpl_err_msg_app) === '') {
			return (string) 'Smart.Framework App Error Message # TPL is Empty or Not Found: `app-error-message.inc.htm`';
		} //end if
		//--
		$y_width = (int) $y_width;
		if($y_width < 250) {
			$y_width = 250;
		} elseif($y_width > 750) {
			$y_width = 750;
		} //end if
		//--
		$y_area     = (string) trim((string)$y_area); // if this is empty will simply not be displayed
		$y_area_one = (string) trim((string)$y_area_one); // if this is empty will display: DEBUG OFF
		$y_area_two = (string) trim((string)$y_area_two); // if this is empty will display: View App Log for more details ...
		//--
		$img_sign_crit = (string) SMART_FRAMEWORK_LIB_PATH.'img/sign-crit-warn.svg'; // from 'lib/framework/'
		if(SmartFileSysUtils::isFile((string)$img_sign_crit, true)) { // use cached result ; do not warn if not found, to support vendoring
			$img_sign_crit = (string) SmartFileSysUtils::readStaticFile((string)$img_sign_crit);
		} else {
			$img_sign_crit = ''; // reset, support vendoring, can be empty
		} //end if else
		//--
		$y_svg_logo = (string) trim((string)$y_svg_logo);
		if((string)$y_svg_logo !== '') { // do not warn if empty, to support vendoring
			if((string)substr((string)$y_svg_logo, -4, 4) === '.svg') {
				if(SmartFileSysUtils::isFile((string)$y_svg_logo, true)) { // use cached result ; do not warn if not found, to support vendoring
					$y_svg_logo = (string) SmartFileSysUtils::readStaticFile((string)$y_svg_logo);
				} else {
					$y_svg_logo = ''; // reset, invalid
					Smart::log_warning(__METHOD__.' # Logo Not Found');
				} //end if else
			} else { // do not warn if not found, to support vendoring
				$y_svg_logo = ''; // reset, invalid
				Smart::log_warning(__METHOD__.' # Logo must be SVG');
			} //end if
		} //end if
		//--
		return (string) SmartMarkersTemplating::render_template(
			(string) self::$tpl_err_msg_app,
			[
				'WIDTH' 	=> (int)    $y_width,
				'TITLE' 	=> (string) $y_title,
				'AREA' 		=> (string) $y_area,
				'CLOGO' 	=> (string) ($img_sign_crit === '') ? '' : 'data:image/svg+xml,'.Smart::escape_url((string)$img_sign_crit),
				'LOGO' 		=> (string) ($y_svg_logo === '')    ? '' : 'data:image/svg+xml,'.Smart::escape_url((string)$y_svg_logo),
				'NAME' 		=> (string) $y_name,
				'MODE' 		=> (string) $y_mode,
				'TYPE' 		=> (string) $y_type,
				'ERR-MSG' 	=> (string) $y_errmsg,
				'AREA-ONE' 	=> (string) $y_area_one,
				'AREA-TWO' 	=> (string) $y_area_two,
			]
		);
		//--
	} //END FUNCTION
	//================================================================


} //END CLASS


//=====================================================================================
//===================================================================================== CLASS END
//=====================================================================================


// end of php code
