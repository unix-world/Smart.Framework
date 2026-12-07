<?php
// PHP Auth User Account for Smart.Framework
// Module Library
// (c) 2008-present unix-world.org - all rights reserved

// this class integrates with the default Smart.Framework modules autoloader so does not need anything else to be setup

namespace SmartModExtLib\AuthUsers;

//----------------------------------------------------- PREVENT DIRECT EXECUTION (Namespace)
if(!\defined('\\SMART_FRAMEWORK_RUNTIME_READY')) { // this must be defined in the first line of the application
	@\http_response_code(500);
	die('Invalid Runtime Status in PHP Script: '.@\basename(__FILE__).' ...');
} //end if
//-----------------------------------------------------

// [===]+[!==] ready


//=====================================================================================
//===================================================================================== CLASS START
//=====================================================================================


/**
 * Class: \SmartModExtLib\AuthUsers\AuthUserAccount
 * Auth User Account
 *
 * @depends 	-
 *
 * @access 		private
 * @internal
 *
 * @version 	v.20261128
 * @package 	modules:AuthUsers
 *
 */
final class AuthUserAccount {

	// ::

	private const DATA_FIELDS = [ // fieldId: maxLength ; {{{SYNC-AUTH-USERS-DB-KEYS-MAX-LEN}}}
		'#updated' 	=>  28,
		'ccountry' 	=>   2,
		'country' 	=>  64,
		'region' 	=>  64,
		'city' 		=>  64,
		'address' 	=> 128,
		'zipcode' 	=>  12,
		'phone' 	=>  16,
	];


	public static function safeFormatData(array $frx) : array {
		//--
		$data = [];
		//--
		foreach(self::DATA_FIELDS as $key => $val) { // add all mandatory keys
			if(isset($frx[(string)$key]) && !!\Smart::is_nscalar($frx[(string)$key])) {
				$frx[(string)$key] = (string) \trim((string)\strval($frx[(string)$key]));
			} else {
				$frx[(string)$key] = '';
			} //end if
			if((int)\strlen($frx[(string)$key]) <= (int)$val) {
				$data[(string)$key] = (string) $frx[(string)$key];
			} //end if
		} //end if
		//--
		return (array) $data;
		//--
	} //END FUNCTION


	public static function validateData(?array $frx) : string {
		//--
		// TO BE DONE ...
		//--
		return ''; // must return empty or field name (mapped also in translations) ; ex: `` | `country`
		//--
	} //END FUNCTION


} //END CLASS


//=====================================================================================
//===================================================================================== CLASS END
//=====================================================================================


// end of php code
