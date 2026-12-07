<?php
// Controller: Samples/TablePagination
// Route: ?/page/samples.table-pagination&ofs=8 (?page=table-pagination&ofs=8)
// (c) 2006-present, unix-world.org - all rights reserved
// r.8.7 / smart.framework.v.8.7

//----------------------------------------------------- PREVENT EXECUTION BEFORE RUNTIME READY
if(!defined('SMART_FRAMEWORK_RUNTIME_READY')) { // this must be defined in the first line of the application
	@http_response_code(500);
	die('Invalid Runtime Status in PHP Script: '.@basename(__FILE__).' ...');
} //end if
//-----------------------------------------------------

define('SMART_APP_MODULE_AREA', 'SHARED');

/**
 * Abstract Controller
 *
 * @ignore
 *
 */
abstract class abstractController extends SmartAbstractAppController {

	private const MAX_RECORDS = 1000; // max supported by Table Pagination is 1000 ; {{{SYNC-MAX-ROWS-ESQUERY-TABLE-PAGINATION}}}
	private const ROWS_PER_PAGE = 10;

	public function Run() {

		//-- dissalow run this sample if not test mode enabled
		if(!defined('SMART_FRAMEWORK_TEST_MODE') OR (SMART_FRAMEWORK_TEST_MODE !== true)) {
			$this->PageViewSetErrorStatus(503, 'ERROR: Test mode is disabled ...');
			return;
		} //end if
		//--

		//--
		$this->PageViewSetCfg('template-path', '@'); // set template path to this module
		$this->PageViewSetCfg('template-file', 'template-table-pagination.htm'); // the default template
		//--

		//--
		$arrCss = [
			'lib/core/plugins/fonts/typo/sans/ibm-plex-sans.css',
			'lib/css/default.css',
			'lib/css/toolkit/ux-toolkit.css',
			'lib/css/toolkit/ux-toolkit-responsive.css',
			'lib/js/framework/ui/table/table.css',
		];
		$headCss = (string) SmartViewHtmlHelpers::html_css_links((array)$arrCss);
		//--

		//--
		$arrJs = [
		//	'lib/js/jquery/jquery.js', // unused, replaced by esQuery
			'lib/js/framework/smart-framework.pak.js',
		//	'lib/js/framework/ui/pager/pager.js', // TODO
			'lib/js/framework/ui/table/table.js',
		];
		$headJs = (string) SmartViewHtmlHelpers::html_js_scripts((array)$arrJs);
		//--

		//--
		$tableRows = [];
		//--
		for($i=0; $i<(int)self::MAX_RECORDS; $i++) {
			$num = (int) ((int)$i + 1);
			$tableRows[] = [
				'id' 	=> (string) (int) $num,
				'name' 	=> (string) 'Name '.$num,
				'date' 	=> (string) date('Y-m-d H:i:s', strtotime('now + '.$num.' minutes'))
			];
		} //end for
		//--
		$numPages = (int) ceil(self::MAX_RECORDS / self::ROWS_PER_PAGE);
		//--
		$crrPage = (int) $this->RequestVarGet('ofs', '0', 'integer+');
		if((int)$crrPage < 1) {
			$crrPage = 1;
		} elseif((int)$crrPage > (int)$numPages) {
			$crrPage = (int) $numPages;
		} //end if
		//--

		//--
		$title = 'Table Pagination';
		$this->PageViewSetVars([
			'title' 	=> (string) $title,
			'head-css' 	=> (string) $headCss,
			'head-js' 	=> (string) $headJs,
			'main' 		=> SmartMarkersTemplating::render_file_template(
				(string) $this->ControllerGetParam('module-view-path').'table-pagination.mtpl.htm',
				[
					'TITLE' 			=> (string) $title,
					'CRR-PAGE' 			=> (string) (int) $crrPage,
					'ROWS-PER-PAGE' 	=> (string) (int) self::ROWS_PER_PAGE,
					'ARR-TABLE-ROWS' 	=> (array)  $tableRows,
				]
			)
		]);
		//--

	} //END FUNCTION

} //END CLASS


/**
 * Index Controller
 *
 * @ignore
 *
 */
final class SmartAppIndexController extends abstractController {} //END CLASS


/**
 * Admin Controller
 *
 * @ignore
 *
 */
final class SmartAppAdminController extends abstractController {} //END CLASS


/**
 * Task Controller
 *
 * @ignore
 *
 */
final class SmartAppTaskController extends abstractController {} //END CLASS


// end of php code
