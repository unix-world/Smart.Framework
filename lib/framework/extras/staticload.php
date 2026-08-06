<?php
// [LIB - Smart.Framework / Extras / StaticLoad]
// (c) 2006-present unix-world.org - all rights reserved
// r.8.7 / smart.framework.v.8.7

//----------------------------------------------------- PREVENT EXECUTION BEFORE RUNTIME READY
if(!defined('SMART_FRAMEWORK_RUNTIME_READY')) { // this must be defined in the first line of the application
	@http_response_code(500);
	die('Invalid Runtime Status in PHP Script: '.@basename(__FILE__).' ...');
} //end if
//-----------------------------------------------------


//-- r.20260723
// #EXTRAS# :: they can be loaded always (require) or as dependency injection (require_once)
//--
require_once('lib/framework/extras/lib_utils.php');					// utils
require_once('lib/framework/extras/lib_session.php');				// session
//--


//--

// end of php code
