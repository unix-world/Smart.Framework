
// UI Table (SmartLightUI)
// (c) 2015-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$Utils, smartJ$Dom, smartJ$Browser, smartJ$UiTable

//==================================================================
//==================================================================

//================== [ES6]

const smartJ$UiAjaxTable = class{constructor(){ // OBJECT CLASS
	'use strict';
	const _N$ = 'smartJ$UiAjaxTable';
	const VER = 'r.20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Dom$ = smartJ$Dom;
	const $ = _Dom$.$;
	const _BwUtils$ = smartJ$Browser;
	const _uiTable$ = smartJ$UiTable;

	let numPages = 1; // init as 1, will be updated via json later

	const renderTable = (divTblId, divPgrId, tblCssClasses, tblCssStyles, jsonUrl, colDefs, fnDisplayPage, jumpPage, resultsPerPage, currentPage, formID=null, showEmptyNav=false) => {
		//--
		const _m$ = 'renderTable';
		//--
		divTblId = _Utils$.create_htmid(_Utils$.stringPureVal(divTblId, true));
		divPgrId = _Utils$.create_htmid(_Utils$.stringPureVal(divPgrId, true));
		//--
		if(divTblId === '') {
			_p$.error(_N$, _m$, 'Table Div-ID is Empty or Invalid');
			return;
		} //end if
		if(divPgrId === '') {
			_p$.error(_N$, _m$, 'Pager Div-ID is Empty or Invalid');
			return;
		} //end if
		//--
		jsonUrl = _Utils$.stringPureVal(jsonUrl, true);
		if(jsonUrl === '') {
			_p$.error(_N$, _m$, 'JSON URL is Empty or Invalid');
			return;
		} //end if
		//--
		if(!_Utils$.isArray(colDefs) || (colDefs.length < 1)) {
			_p$.error(_N$, _m$, 'Column Definitions must be Array, Non-Empty');
			return;
		} //end if
		//--
		const typOfFnPageDisplay = typeof(fnDisplayPage);
		if(typOfFnPageDisplay !== 'function') {
			_p$.error(_N$, _m$, 'FN Display Page is Not a Function', typOfFnPageDisplay);
			return;
		} //end if
		//--
		jumpPage = _Utils$.stringPureVal(jumpPage, true).toLowerCase();
		if(jumpPage !== 'input') { // {{{SYNC-TBL-JUMP-PAGE}}}
			jumpPage = 'select';
		} //end if
		//--
		resultsPerPage = _Utils$.format_number_int(resultsPerPage, false);
		if(resultsPerPage < 1) {
			resultsPerPage = 1;
		} else if(resultsPerPage > 100) {
			resultsPerPage = 100;
		} //end if
		//--
		currentPage = _Utils$.format_number_int(currentPage, false);
		if(currentPage < 1) {
			currentPage = 1;
		} else if(currentPage > numPages) {
			currentPage = numPages;
		} //end if else
		//--
		_uiTable$.resetPager(divPgrId);
		_uiTable$.resetDataTable(divTblId);
		//--
		const ajaxError = (reqObj, textStatus, errMessage) => {
			//--
			const msg = 'Load JSON: ' + String(reqObj.statusMessage ? reqObj.statusMessage : (reqObj.status + ' ' + reqObj.statusText)) + '\n' + String(errMessage);
			//--
			_BwUtils$.GrowlNotificationAdd('Failed', _Utils$.escape_html(msg), null, 0, true, 'error');
			//--
		}; //end fx
		//--
		const ajaxSuccess = (json) => {
			//--
			if(
				!json || !_Utils$.isPlainObject(json)
				||
				(!json.hasOwnProperty('completed')) || (typeof(json.completed) !== 'string') || (json.completed !== 'DONE')
				||
				(!json.hasOwnProperty('status')) || (typeof(json.status) !== 'string')
				||
				(!json.hasOwnProperty('title')) || (typeof(json.title) !== 'string')
				||
				(!json.hasOwnProperty('message')) || (typeof(json.message) !== 'string')
				||
				(!json.hasOwnProperty('data')) || (!_Utils$.isObject(json.data))
				||
				(!json.data.hasOwnProperty('count')) || (typeof(json.data.count) !== 'number')
				||
				(!json.data.hasOwnProperty('docs')) || (!_Utils$.isArray(json.data.docs))
			) {
				_p$.error(_N$, _m$, 'JSON Data Format Mismatch');
				_BwUtils$.GrowlNotificationAdd('Error', _Utils$.escape_html('Data Format is Invalid'), null, 0, true, 'fail');
				return;
			} //end if
			//--
			if(json.status !== 'OK') {
				json.title = _Utils$.stringPureVal(json.title, true);
				if(json.title === '') {
					json.title = 'Error';
				} //end if
				json.message = _Utils$.stringPureVal(json.message, true);
				if(json.message === '') {
					json.message = 'Invalid Data Status';
				} //end if
				json.status = _Utils$.stringPureVal(json.status, true).toLowerCase();
				if(json.status === '') {
					json.status = 'fail';
				} //end if
				_p$.warn(_N$, _m$, 'JSON Data Response Status:', json.status);
				_BwUtils$.GrowlNotificationAdd(String(json.title), String(json.message), null, 0, true, String(json.status));
				return;
			} //end if
			//--
			let docCnt = _Utils$.format_number_int(json.data.count, false);
			if(docCnt < 0) {
				docCnt = 0;
			} //end if
			//--
			numPages = Math.abs(Math.ceil(docCnt / resultsPerPage)); // important: avoid division by zero, above is conditional if < 1 is 1
			if(numPages < 1) {
				numPages = 1; // important check
			} //end if
			//--
			try {
				_uiTable$.dataTable(divTblId, {
					colDefs: colDefs,
					data: json.data.docs,
					cssClasses: _Utils$.stringPureVal(tblCssClasses, true),
					cssStyles: _Utils$.stringPureVal(tblCssStyles, true),
					currentPage: currentPage,
					totalRecords: docCnt,
					rowPerPage: resultsPerPage,
					jumpPage: jumpPage,
					skipNav: true,
				});
				_uiTable$.renderPager(!!showEmptyNav, $('#' + divPgrId), divTblId, jumpPage, numPages, currentPage, fnDisplayPage, json.data.docs.length, docCnt);
			} catch(err) {
				_p$.error(_N$, _m$, 'Ajax Done Failed:', err);
				_BwUtils$.GrowlNotificationAdd('Error', _Utils$.escape_html('Failed to Render Data'), null, 0, true, 'fail');
			} //end try catch
			//--
		}; //end fx
		//--
		let urlPage = currentPage - 1;
		if(urlPage < 0) {
			urlPage = 0;
		} //end if
		//--
		let method = 'GET';
		let rqData = null;
		if(formID !== null) {
			formID = _Utils$.create_htmid(_Utils$.stringPureVal(formID, true));
			if(formID !== '') {
				method = 'POST';
				rqData = $('#' + formID).serialize();
			} //end if
		} //end if
		//--
		const url = String(jsonUrl) + String(urlPage);
		const ajaxOpts = {
			url: String(url),
			type: String(method),
			dataType: 'json',
			data: rqData,
		};
		const ajax = _Dom$.xAjax(ajaxOpts);
		ajax.dispatch(ajaxSuccess, ajaxError);
		//--
	}; //END
	_C$.renderTable = renderTable;

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

}}; //END CLASS
Object.seal(smartJ$UiAjaxTable);
Object.freeze(smartJ$UiAjaxTable);

window.smartJ$UiAjaxTable = smartJ$UiAjaxTable; // global export

//==================================================================
//==================================================================

// #END
