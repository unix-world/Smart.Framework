<?php
// PHP Auth Users Apps for Smart.Framework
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
//===================================================================================== CLASS START [OK: NAMESPACE]
//=====================================================================================


/**
 * Class: \SmartModExtLib\AuthUsers\Apps
 * Auth Users Apps
 *
 * @access 		private
 * @internal
 *
 * @version 	v.20261128
 * @package 	modules:AuthUsers
 *
 */
final class Apps {

	// ::

	private const APP_DEF_LANG = 'en';

	private const APPSIZE = 'medium'; 		// SMART_AUTHUSERS_APPSIZE
	private const APPS = [ 					// SMART_AUTHUSERS_APPS
		[
			'label' => 'OAuth2 Manager',
			'icon'  => 'modules/mod-oauth2/views/img/logo-oauth.svg',
			'link'  => '?page=oauth2.manager',
			'mode' 	=> 'modal', // link mode: '' | 'modal' | 'popup'
		],
	];


	public static function getAppSize() : string {
		//--
		$size = (string) self::APPSIZE;
		//--
		if(\defined('\\SMART_AUTHUSERS_APPSIZE') AND is_string(\SMART_AUTHUSERS_APPSIZE)) {
			$size = (string) \strtolower((string)\trim((string)\SMART_AUTHUSERS_APPSIZE));
		} //end if
		//--
		switch((string)$size) {
			case 'small':
				$size = 'xsmall';
				break;
			case 'medium':
				$size = 'small';
				break;
			case 'large':
			case '':
			default:
				$size = '';
		} //end switch
		//--
		return (string) $size;
		//--
	} //END FUNCTION


	public static function getApps() : array {
		//--
		$apps = [];
		//--
		$lang = (string) \SmartTextTranslations::getLanguage();
		if((string)$lang !== '') {
			if((string)$lang === (string)self::APP_DEF_LANG) {
				$lang = '';
			} //end if
			if(!\SmartTextTranslations::validateLanguage((string)$lang)) {
				$lang = '';
			} //end if
		} //end if
		//--
		if((\defined('\\SMART_AUTHUSERS_APPS')) AND ((int)\Smart::array_size(\SMART_AUTHUSERS_APPS) > 0)) {
			foreach(\SMART_AUTHUSERS_APPS as $key => $val) {
				if(\is_array($val)) {
					//--
					$app = [];
					if(\array_key_exists('group', (array)$val)) { // group
						$group = (array) self::getGroupAppsDef((array)$val, (string)$lang);
						if((int)\Smart::array_size($group) === 2) { // {{{SYNC-APP-GROUP-DEFS-ELEMENTS-NUM}}}
							$apps[] = (array) $group;
						} else {
							\Smart::log_warning(__METHOD__.' # Invalid Group definition at key: '.$key);
						} //end if else
					} else { // app
						$app = (array) self::getAppDef((array)$val, (string)$lang);
						if((int)\Smart::array_size($app) === 4) { // {{{SYNC-APP-DEFS-ELEMENTS-NUM}}}
							$apps[] = (array) $app;
						} else {
							\Smart::log_warning(__METHOD__.' # Invalid App definition at key: '.$key);
						} //end if
					} //end if else
					//--
				} else {
					\Smart::log_warning(__METHOD__.' # Wrong App definition at key: '.$key);
				} //end if else
			} //end foreach
		} //end if
		//--
		if((int)\Smart::array_size($apps) <= 0) {
			$apps = (array) self::APPS;
		} //end if
		//--
		return (array) $apps;
		//--
	} //END FUNCTION


	private static function getAppDef(array $app, string $lang) : array {
		//--
		if((int)\Smart::array_size($app) <= 0) {
			return [];
		} //end if
		//--
		$lang = (string) \strtolower((string)\trim((string)$lang));
		//--
		$label = (string) \trim((string)\strval($app['label'] ?? null));
		if((string)$lang !== '') {
			if(isset($app['label:'.$lang])) {
				$llabel = (string) \trim((string)($app['label:'.$lang] ?? null));
				if((string)$llabel !== '') {
					$label = (string) $llabel;
				} //end if
			} //end if
		} //end if
		//--
		$link = (string) \trim((string)\strval($app['link'] ?? null));
		if((string)$lang !== '') {
			if(isset($app['link:'.$lang])) {
				$llink = (string) \trim((string)($app['link:'.$lang] ?? null));
				if((string)$llink !== '') {
					$link = (string) $llink;
				} //end if
			} //end if
		} //end if
		//--
		$icon  = (string) \trim((string)\strval($app['icon'] ?? null));
		//--
		$mode  = (string) \strtolower((string)\trim((string)\strval($app['mode'] ?? null))); // link mode: '' | 'modal' | 'popup'
		if(
			((string)$label === '') // mandatory
			OR
			((string)$icon === '') // mandatory
			OR
			((string)$link === '') // mandatory
			OR
			((int)\strlen((string)$label) > 64)
			OR
			((int)\strlen((string)$icon) > 128)
			OR
			((int)\strlen((string)$link) > 255)
		) {
			return [];
		} //end if
		//--
		switch((string)$mode) {
			case 'modal':
			case 'popup':
				break;
			case '':
			default:
				$mode = '';
		} //end switch
		//--
		return [ // {{{SYNC-APP-DEFS-ELEMENTS-NUM}}}
			'label' => (string) $label,
			'icon'  => (string) $icon,
			'link'  => (string) $link,
			'mode' 	=> (string) $mode,
		];
		//--
	} //END FUNCTION


	private static function getGroupAppsDef(array $group, string $lang) : array {
		//--
		if((int)\Smart::array_size($group) <= 0) {
			return [];
		} //end if
		//--
		$lang = (string) \strtolower((string)\trim((string)$lang));
		//--
		$name = ''; // name can be empty ... is allowed
		if(\is_array($group['group'])) {
			$name = (string) \trim((string)($group['group']['name'] ?? null));
			if((string)$lang !== '') {
				if(isset($group['group']['name:'.$lang])) {
					$lname = (string) \trim((string)($group['group']['name:'.$lang] ?? null));
					if((string)$lname !== '') {
						$name = (string) $lname;
					} //end if
				} //end if
			} //end if
		} else {
			$name = (string) \trim((string)\strval($group['group']));
		} //end if else
		//--
		if((int)\Smart::array_size($group['apps'] ?? null) <= 0) {
			return [];
		} //end if
		//--
		$apps = [];
		foreach($group['apps'] as $key => $val) {
			//--
			$app = (array) self::getAppDef((array)$val, (string)$lang);
			//--
			if((int)\Smart::array_size($app) === 4) { // {{{SYNC-APP-DEFS-ELEMENTS-NUM}}}
				$apps[] = (array) $app;
			} //end if
			//--
		} //end foreach
		if((int)\Smart::array_size($apps) <= 0) {
			return [];
		} //end if
		//--
		return [ // {{{SYNC-APP-GROUP-DEFS-ELEMENTS-NUM}}}
			'group' => (string) $name,
			'apps'  => (array)  $apps,
		];
		//--
	} //END FUNCTION


} //END CLASS


//=====================================================================================
//===================================================================================== CLASS END
//=====================================================================================

// end of php code
