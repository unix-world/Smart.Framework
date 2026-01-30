<?php
// [LIB - Smart.Framework / Extras / AutoLoad]
// (c) 2006-present unix-world.org - all rights reserved
// r.8.7 / smart.framework.v.8.7

//----------------------------------------------------- PREVENT EXECUTION BEFORE RUNTIME READY
if(!defined('SMART_FRAMEWORK_RUNTIME_READY')) { // this must be defined in the first line of the application
	@http_response_code(500);
	die('Invalid Runtime Status in PHP Script: '.@basename(__FILE__).' ...');
} //end if
//-----------------------------------------------------


//-- r.20260130
// #EXTRAS# :: they are loaded via Dependency Injection
//--
/**
 * Function AutoLoad Extras
 *
 * @access 		private
 * @internal
 *
 */
spl_autoload_register(function(string $classname) : void {
	//--
	if(str_starts_with((string)$classname, 'Smart') !== true) { // class name must start with Smart
		return;
	} //end if
	//--
	switch((string)$classname) {
		//--
		case 'SmartUtils':
			require_once('lib/framework/extras/lib_utils.php');				// utils
			break;
		case 'SmartAbstractCustomSession':
		case 'SmartSession':
			require_once('lib/framework/extras/lib_session.php');			// session
			break;
		//--
		default:
			return; // other classes are not managed here ...
		//--
	} //end switch
	//--
}, true, false); // throw / append
//--


// end of php code
