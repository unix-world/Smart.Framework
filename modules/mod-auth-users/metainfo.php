<?php
// Controller: AuthUsers/MetaInfo
// Route: ?page=auth-users.metainfo.stml
// (c) 2008-present unix-world.org - all rights reserved
// r.8.7 / smart.framework.v.8.7

//----------------------------------------------------- PREVENT S EXECUTION
if(!defined('SMART_FRAMEWORK_RUNTIME_READY')) { // this must be defined in the first line of the application
	@http_response_code(500);
	die('Invalid Runtime Status in PHP Script: '.@basename(__FILE__).' ...');
} //end if
//-----------------------------------------------------

// [===]+[!==] ready

define('SMART_APP_MODULE_AREA', 'INDEX');
define('SMART_APP_MODULE_AUTH', true);

// [PHP8]


class SmartAppIndexController extends SmartAbstractAppController {

	// v.20261128


	public function Initialize() {
		//--
		$this->PageViewSetCfg('template-path', '@'); // set template path to this module
		$this->PageViewSetCfg('template-file', 'template.htm');
		//--
		return true;
		//--
	} //END FUNCTION


	public function Run() { // (OUTPUTS: HTML)

		//--
		if(SmartAuth::is_authenticated() !== true) {
			$this->PageViewSetCfg('error', 'This Area Requires Authentication ! ...');
			return 403;
		} //end if
		//--

		//--
		$metainfo = [
			'Client MetaInfo: `'.SmartUtils::pretty_print_var((array)SmartUtils::get_os_browser_ip()).'`',
			'Client User-Agent: `'.SmartUtils::get_visitor_useragent().'`',
			'Client Visitor ID (Cookie): `'.(defined('SMART_APP_VISITOR_COOKIE') ? SMART_APP_VISITOR_COOKIE : '').'`',
			'',
			'Client IP: `'.SmartUtils::get_ip_client().'`',
			'Client Proxy: `'.SmartUtils::get_ip_proxyclient().'`',
			'Client Request Method: `'.SmartUtils::get_server_current_request_method().'`',
		];
		//--

		//--
		$metainfo[] = '';
		$metainfo[] = 'Auth Data: `'.SmartUtils::pretty_print_var((array)SmartAuth::get_auth_data(true)).'`';
		//--

		//--
		$metainfo[] = '';
		$metainfo[] = '#END';
		//--

		//--
		$this->PageViewSetVars([
			'title' => 'MetaInfo',
			'main' 	=> '<h1>Web Server MetaInfo</h1><pre>'.Smart::escape_html((string)implode("\n", (array)$metainfo)).'</pre>'
		]);
		//--


	} //END FUNCTION


} //END CLASS


//end of php code
