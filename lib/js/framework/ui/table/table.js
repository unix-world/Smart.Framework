
// UI Table (SmartLightUI)
// (c) 2015-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$Utils, smartJ$Date, smartJ$CryptoHash, smartJ$Dom | jQuery
// DEPENDS-OPTIONAL: smartJ$spreadsheetUtils
// REQUIRES-CSS: table.css

//==================================================================
//==================================================================

//================== [ES6]

const smartJ$UiTable = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$UiTable';
	const VER = 'r.20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Date$ = smartJ$Date;
	const _Crypto$Hash = smartJ$CryptoHash;
	const _Dom$ = smartJ$Dom;
	const $ = _Dom$.$; // esQuery
//	const $ = jQuery; // replaced by esQuery

	const dEBUG = false;

	const translations = {
		language: 		'en',
		navPrev: 		'Prev Page',
		navNext: 		'Next Page',
		navCrrPage: 	'Current Page',
		navTotalPages: 	'Total Pages',
		noRecords: 		'No Records',
		listRecords: 	'Results',
		totalRecords: 	'Total Results',
	};

	let translationsSet = false; // allow to call this just once !
	const setTranslations = (transl) => {
		//--
		if(translationsSet === true) {
			_p$.warn(_N$, 'Translations already set, current language is:', translations.language);
			return;
		} //end if
		translationsSet = true;
		//--
		transl = _Utils$.ensureObject(transl);
		for(const [key, val] of Object.entries(transl)) {
			if(translations.hasOwnProperty(key)) {
				let txt = _Utils$.stringPureVal(val, true);
				if(txt !== '') {
					translations[key] = String(txt);
				} //end if
			} //end if
		} //end for
		//--
	};
	_C$.setTranslations = setTranslations; // export

	const maxPaginateAllowedRows =   1000; // {{{SYNC-MAX-ROWS-ESQUERY-TABLE-PAGINATION}}} ; this is the hard limit, over this number becomes really slow ...
	const maxDataAllowedRows     = 100000; // {{{SYNC-SPREADSHEET-MAX-ROWS}}} ; after 100k becomes slow, there is no virtual scroll by now ; also spreadsheet utils formula have this limit
	const maxDataAllowedCols     =    128; // {{{SYNC-SPREADSHEET-MAX-COLS}}} ; this is a hard limitations for number of columns to make browser interractions but also spreadsheet mode reliable

	const regexValidNum  = RegExp(/^(\-)?([0-9]{1,32}(\.[0-9]{1,8})?)$/); // {{{SYNC-MATH-MAX-BIGFLOAT}}}

	const cssClassSpreadSheetSelected = 'cell-selected';

	const isNumericValue = (val, useTrim=false) => {
		//--
		val = _Utils$.stringPureVal(val, !!useTrim); // trim
		//--
		if((val !== '') && (!!regexValidNum.test(val))) { // is numeric
			return true;
		} //end if
		//--
		return false;
		//--
	}; //END
	// no export

	const renderPager = (showEmptyNav, $container, elID, jumpPage, totalPages, crrPage, fnDisplayPage, numRecords=null, totalRecords=null) => {
		//--
		const _m$ = 'renderPager';
		//--
		showEmptyNav = !! showEmptyNav;
		//--
		if(!$container || ($container.length <= 0)) {
			_p$.error(_N$, _m$, 'Container is Null');
			return false;
		} //end if
		//--
		elID = _Utils$.create_htmid(_Utils$.stringPureVal(elID, true));
		if(elID === '') {
			_p$.error(_N$, _m$, 'Element ID is Null');
			return false;
		} //end if
		//--
		if(!fnDisplayPage || (typeof(fnDisplayPage) !== 'function')) {
			_p$.error(_N$, _m$, 'FN Display Page is Null or Not a Function');
			return false;
		} //end if
		//--
		jumpPage = _Utils$.stringPureVal(jumpPage, true).toLowerCase();
		if(jumpPage !== 'input') { // {{{SYNC-TBL-JUMP-PAGE}}}
			jumpPage = 'select';
		} //end if
		//--
		totalPages = _Utils$.format_number_int(totalPages, false);
		if(totalPages < 1) {
			totalPages = 1;
		} //end if
		//--
		crrPage = _Utils$.format_number_int(crrPage, false);
		if(crrPage < 1) {
			crrPage = 1;
		} else if(crrPage > totalPages) {
			crrPage = totalPages;
		} //end if
		//--
		const idPager = 'table-pagination-area-' + elID;
		//--
		$container.append('<div id="' + _Utils$.escape_html(idPager) + '"><div class="table-pagination-area ' + _Utils$.escape_html(idPager) + '"></div></div>');
		//--
		const $areaPager = $('#table-pagination-area-' + elID);
		//--
		if(numRecords !== null) {
			totalRecords = _Utils$.format_number_int(totalRecords, false);
			numRecords = _Utils$.format_number_int(numRecords, false);
			if(numRecords <= 0) {
				$areaPager.empty().text(String(translations.noRecords)).attr('title', String(translations.listRecords) + ': #0');
				return;
			} else {
				let nfoRec = String(translations.listRecords) + ': #' + String(numRecords);
				if(totalRecords > 0) {
					nfoRec += ' / ' + String(translations.totalRecords) + ': #' + String(totalRecords);
				} //end if
				$areaPager.attr('title', String(nfoRec));
				if((totalPages <= 1) && !showEmptyNav) {
					$areaPager.empty().html('&nbsp;');
					return;
				} //end if
			} //end if
		} //end if
		//--
		$areaPager.hide();
		//--
		const $pager = $('.table-pagination-area-' + elID);
		//--
		$pager.append('<button title="' + _Utils$.escape_html(translations.navPrev) + '" class="table-pagination-prev-btn table-pagination-prev-btn-' + _Utils$.escape_html(elID) + '"' + String((crrPage <= 1) ? ' disabled' : '') + '></button>');
		$pager.append('<button title="' + _Utils$.escape_html(translations.navNext) + '" class="table-pagination-next-btn table-pagination-next-btn-' + _Utils$.escape_html(elID) + '"' + String((crrPage >= totalPages) ? ' disabled' : '') + '></button>');
		//--
		let htmlJumpSelector = '<div class="table-pagination-jump-container table-pagination-jump-container-' + _Utils$.escape_html(elID) + '">';
		if(jumpPage === 'select') {
			htmlJumpSelector += '<select autocomplete="off" title="' + _Utils$.escape_html(translations.navCrrPage) + '" class="table-pagination-jump-input table-pagination-jump-input-' + _Utils$.escape_html(elID) + '">';
			for(let i=0; i<totalPages; i++) {
				htmlJumpSelector += '<option value="' + _Utils$.escape_html(i+1) + '"' + (((i+1) === crrPage) ? ' selected' : '') + '>' + _Utils$.escape_html(i+1) + '</option>';
			} //end for
			htmlJumpSelector += '</select>';
		} else { // input
			htmlJumpSelector += '<input autocomplete="off" title="' + _Utils$.escape_html(translations.navCrrPage) + '" class="table-pagination-jump-input table-pagination-jump-input-' + _Utils$.escape_html(elID) + '" type="text" value="' + _Utils$.escape_html(crrPage) + '">';
		} //end if else
		htmlJumpSelector += '&nbsp;/&nbsp;<span title="' + _Utils$.escape_html(translations.navTotalPages) + '" class="table-pagination-jump-info table-pagination-jump-info-' + _Utils$.escape_html(elID) + '">' + _Utils$.escape_html(totalPages) + '</span>';
		htmlJumpSelector += '</div>';
		//--
		$pager.append(htmlJumpSelector);
		//--
		$('.table-pagination-prev-btn-' + elID).on('click', (evt) => {
			const $elem = $(evt.currentTarget);
			fnDisplayPage(elID, $elem, 'prev', totalPages);
		});
		$('.table-pagination-next-btn-' + elID).on('click', (evt) => {
			const $elem = $(evt.currentTarget);
			fnDisplayPage(elID, $elem, 'next', totalPages);
		});
		$('.table-pagination-jump-input-' + elID).on('change', (evt) => {
			const $elem = $(evt.currentTarget);
			let pgNum = _Utils$.format_number_int($elem.val(), true);
			if(pgNum < 0) {
				pgNum = Math.abs(pgNum);
			} //end if
			if(pgNum < 1) {
				pgNum = 1;
			} else if(pgNum > totalPages) {
				pgNum = totalPages;
			} //end if else
			$elem.val(pgNum);
			fnDisplayPage(elID, $elem, 'jump', totalPages);
		});
		//--
		if((totalPages > 1) || !!showEmptyNav) {
			$areaPager.show();
		} //end if
		//--
		return true;
		//--
	}; //END
	_C$.renderPager = renderPager;

	const paginateTable = (tblId, opts) => {
		//--
		const _m$ = 'paginateTable';
		//-- skipNav option does not make sense here, if no nav is necessary for an existing table simple don't bind to this method
		const settings = _Utils$.updateObject({
			currentPage: 1,
			rowPerPage: 10,
			jumpPage: 'select', // 'select' | 'input'
			showEmptyNav: false,
			allowRebind: false,
		}, opts);
		//--
		const allowRebind = !! settings.allowRebind;
		const showEmptyNav = !! settings.showEmptyNav;
		//--
		let jumpPage = _Utils$.stringPureVal(settings.jumpPage, true).toLowerCase();
		if(jumpPage !== 'input') { // {{{SYNC-TBL-JUMP-PAGE}}}
			jumpPage = 'select';
		} //end if
		//--
		tblId = _Utils$.create_htmid(_Utils$.stringPureVal(tblId, true));
		if(tblId === '') {
			_p$.error(_N$, _m$, 'Table ID is Empty or Invalid');
			return;
		} //end if
		//--
		const $table = $('table#' + tblId);
		if($table.length <= 0) {
			_p$.error(_N$, _m$, 'Table DOM Element Not Found:', tblId);
			return;
		} //end if
		//--
		if(!allowRebind && _Utils$.stringPureVal($table.attr('data-smart-table'), true) !== '') {
			_p$.warn(_N$, _m$, 'tblId:', tblId, 'Paginate Table already binded, will skip rebind again');
			return; // already binded
		} //end if
		$table.attr('data-smart-table', VER);
		//--
		const totalRows = $table.find('tbody > tr').length;
		if(totalRows > maxPaginateAllowedRows) {
			_p$.warn(_N$, _m$, 'Component bind skip, too many rows detected ...', totalRows);
			return;
		} //end if
		//--
		let rowPerPage = _Utils$.format_number_int(settings.rowPerPage, false);
		if(rowPerPage < 1) {
			rowPerPage = 1;
		} else if(rowPerPage > totalRows) {
			rowPerPage = totalRows;
		} //end if
		//--
		let totalPages = _Utils$.format_number_int(((rowPerPage > 0) ? Math.ceil(totalRows / rowPerPage) : 0), false);
		if(totalPages < 1) {
			totalPages = 1;
		} //end if
		//--
		let crrPage = _Utils$.format_number_int(settings.currentPage, false);
		if(crrPage < 1) {
			crrPage = 1;
		} else if(crrPage > totalPages) {
			crrPage = totalPages;
		} //end if
		//--
		const tblIndex = $table.index();
		const tblWidth = $table.width();
		//--
		const pageDisplay = [];
		//--
		const $parentContainer = $table.parent();
		$parentContainer.append('<div class="table-pagination-container table-pagination-container-' + tblId + '"></div>');
		$table.off().remove();
		$('.table-pagination-container-' + tblId).append($table);
		$table.attr('data-table-mode', 'paginated-table');
		//--
		for(let i = 0; i < totalPages; i++) { // assign the Row Start and Row End for each page
			let $rowStart = (i * rowPerPage);
			let $rowEnd = ((i + 1) * rowPerPage);
			if($rowEnd > totalRows) {
				$rowEnd = totalRows;
			} //end if
			const objDisplayPage = {
				rowStart: $rowStart,
				rowEnd: $rowEnd,
			};
			pageDisplay[i] = objDisplayPage;
		} //end for
		//--
		let crrActivePage = crrPage;
		//--
		const renderPaginationTable = () => {
			//--
			$table.hide();
			//--
			$table.find('tbody > tr').each((idx, el) => {
				const $el = $(el);
				if($el.index() >= pageDisplay[crrActivePage - 1].rowStart && $el.index() < pageDisplay[crrActivePage - 1].rowEnd) {
					$el.show();
				} else {
					$el.hide();
				} //end if else
			});
			//--
			$table.show();
			//--
		}; //end fx
		//--
		renderPaginationTable();
		//--
		const displayPaginateTablePage = (tblId, $elm, type, totalPages) => {
			//--
			const _s$ = 'displayPaginateTablePage';
			//--
			if(!$elm || $elm.length <= 0) {
				_p$.warn(_N$, _m$, _s$, 'tblId:', tblId, 'Element Selector is Empty');
				return;
			} //end if
			//--
			if(dEBUG) {
				_p$.log(_N$, _m$, _s$, 'tblId:', tblId, 'type:', type, $elm);
			} //end if
			//--
			type = _Utils$.stringPureVal(type, true).toLowerCase();
			switch(type) { // {{{SYNC-tABLE-NAV-ACTIONS}}}
			//	case 'number': // TODO ...
			//		crrActivePage = Math.floor($elm.attr('data-page-id'));
			//		break;
			//	case 'first': // TODO ...
			//		crrActivePage = 1;
			//		break;
			//	case 'last': // TODO ...
			//		crrActivePage = totalPages;
			//		break;
				case 'next':
					if(crrActivePage < totalPages) {
						crrActivePage = crrActivePage + 1;
					} //end if
					break;
				case 'prev':
					if(crrActivePage > 1) {
						crrActivePage = crrActivePage - 1;
					} //end if
					break;
				case 'jump':
					crrActivePage = _Utils$.format_number_int($elm.val(), false);
					if(crrActivePage < 1) {
						crrActivePage = 1;
					} else if(crrActivePage > totalPages) {
						crrActivePage = totalPages;
					} //end if
					break;
				default:
					_p$.error(_N$, _m$, _s$, 'Invalid Selection Type:', type);
					return;
			} //end switch
			//--
			$('.table-pagination-jump-input-' + tblId).val(crrActivePage);
			//--
			renderPaginationTable();
			//--
		}; //end fx
		//--
		renderPager(showEmptyNav, $parentContainer, tblId, jumpPage, totalPages, crrPage, displayPaginateTablePage);
		//--
	}; //END
	_C$.paginateTable = paginateTable; // export

	const spreadColumnNames = (i) => {
		//--
		const a2z = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
		//--
		const num2Col = n => (n > 26 ? num2Col((n-1) / 26 | 0) : '') + a2z[(n - 1) % 26];
		//--
		return num2Col(i);
		//--
	}; //END
	// no export

	const dataTable = (divID, opts) => {
		//--
		const _m$ = 'dataTable';
		//--
		const settings = _Utils$.updateObject({
			data: [],
			colDefs: [],
			cssClasses: '',
			cssStyles: '',
			currentPage: 1,
			totalRecords: null,
			rowPerPage: 10,
			jumpPage: 'select', // 'select' | 'input'
			showEmptyNav: false,
			skipNav: false, // with ajax table or spreadsheet this may be set to true if want to manage separately the nav or disable the nav completely
			allowRebind: false,
			spreadSheet: false,
			spreadFormula: false, // depends on smartJ$spreadsheetUtils
			spreadFormulaNumDecimals: 4,
			spreadEditable: false,
			spreadAllowMultiSelect: false,
			spreadAllowDragSelect: false, // when this is enabled, text inputs behave a bit strange in Firefox ...
		}, opts);
		//--
		const spreadSheet = !! settings.spreadSheet;
		const spreadFormula = !! settings.spreadFormula;
		const spreadEditable = !! settings.spreadEditable;
		const spreadAllowMultiSelect = !! settings.spreadAllowMultiSelect; // when set to false allows just one cell selected on a mouse click, and only if shift is used can select many
		const spreadAllowDragSelect = !! settings.spreadAllowDragSelect;
		//--
		let spreadFormulaNumDecimals = _Utils$.format_number_int(settings.spreadFormulaNumDecimals, false);
		if(spreadFormulaNumDecimals < 2) {
			spreadFormulaNumDecimals = 2;
		} else if(spreadFormulaNumDecimals > 8) {
			spreadFormulaNumDecimals = 8;
		} //end if else
		//--
		const allowRebind = !! settings.allowRebind;
		const showEmptyNav = !! settings.showEmptyNav;
		const skipNav = !! settings.skipNav;
		//--
		let jumpPage = _Utils$.stringPureVal(settings.jumpPage, true).toLowerCase();
		if(jumpPage !== 'input') { // {{{SYNC-TBL-JUMP-PAGE}}}
			jumpPage = 'select';
		} //end if
		//--
		divID = _Utils$.create_htmid(_Utils$.stringPureVal(divID, true));
		if(divID === '') {
			_p$.error(_N$, _m$, 'Div ID is Empty or Invalid');
			return;
		} //end if
		//--
		let data = settings.data;
		if(!_Utils$.isArray(data)) {
			_p$.error(_N$, _m$, 'divID:', divID, 'Data is Not Array:', typeof(data));
			return;
		} //end if else
		//--
		let isDataRowsArray = true; // if this will be true, spreadsheet formula is supported
		for(let i=0; i<data.length; i++) {
			if(_Utils$.isArray(data[i])) {
				if(data[i].length > maxDataAllowedCols) { // {{{SYNC-DATA-ROW-MAX-LENGTH}}}
					_p$.error(_N$, _m$, 'divID:', divID, 'Row Definition[' + i + '] is Oversized, max supported length is:', maxDataAllowedCols, 'but length is:', data[i].length);
					return;
				} //end if
			} else {
				isDataRowsArray = false;
				break;
			} //end if
		} //end for
		//--
		let useSpreadsheetFormula = false;
		if(spreadSheet === true) {
			if(spreadFormula === true) {
				if(isDataRowsArray === true) {
					const typOfSpreadSheetUtils = typeof(smartJ$spreadsheetUtils);
					if(typOfSpreadSheetUtils !== 'undefined') {
						useSpreadsheetFormula = true;
					} else {
						_p$.warn(_N$, _m$, 'divID:', divID, 'SpreadSheet Formula is Enabled but SpreadSheet Utils is not available:', typOfSpreadSheetUtils);
					} //end if else
				} else {
					_p$.warn(_N$, _m$, 'divID:', divID, 'SpreadSheet Formula is Enabled but data is Not Array');
				} //end if else
			} //end if
		} //end if
		//--
		if(dEBUG) {
			_p$.log(_N$, _m$, 'DEBUG', 'divID:', divID, 'SpreadSheet Mode:', spreadSheet, 'SpreadSheet Formula Enabled:', useSpreadsheetFormula, 'Data Rows Mode Array:', isDataRowsArray);
		} //end if
		//--
		const totalRows = data.length;
		if(totalRows > maxDataAllowedRows) {
			_p$.error(_N$, _m$, 'divID:', divID, 'Data is OverSized, too many rows:', totalRows);
			return;
		} //end if
		//--
		let totalRecords = settings.totalRecords;
		if(totalRecords !== null) {
			totalRecords = _Utils$.format_number_int(totalRecords, false);
		} //end if
		//--
		let rowPerPage = _Utils$.format_number_int(settings.rowPerPage, false);
		if(rowPerPage < 1) {
			rowPerPage = 1;
		} else if(rowPerPage > totalRows) {
			rowPerPage = totalRows;
		} //end if
		//--
		let totalPages = _Utils$.format_number_int(((rowPerPage > 0) ? Math.ceil(totalRows / rowPerPage) : 0), false);
		if(totalPages < 1) {
			totalPages = 1;
		} //end if
		//--
		let crrPage = _Utils$.format_number_int(settings.currentPage, false);
		if(crrPage < 1) {
			crrPage = 1;
		} else if(crrPage > totalPages) {
			crrPage = totalPages;
		} //end if
		//--
		const cDefs = settings.colDefs;
		if(!_Utils$.isArray(cDefs)) {
			_p$.error(_N$, _m$, 'divID:', divID, 'Column Definitions is Not Array');
			return;
		} //end if
		if(cDefs.length < 1) {
			_p$.error(_N$, _m$, 'divID:', divID, 'Column Definitions is Empty');
			return;
		} //end if
		if(cDefs.length > maxDataAllowedCols) { // {{{SYNC-DATA-ROW-MAX-LENGTH}}}
			_p$.error(_N$, _m$, 'divID:', divID, 'Column Definitions is Oversized, max supported length is:', maxDataAllowedCols, 'but length is:', cDefs.length);
			return;
		} //end if
		//--
		const cssCls = _Utils$.stringPureVal(settings.cssClasses, true);
		//--
		const cssStyls = _Utils$.stringPureVal(settings.cssStyles, true);
		//--
		const $container = $('div#' + divID);
		if($container.length <= 0) {
			_p$.error(_N$, _m$, 'divID:', divID, 'Div DOM Element Not Found');
			return;
		} //end if
		//--
		if(!allowRebind && (_Utils$.stringPureVal($container.attr('data-smart-table'), true) !== '')) {
			_p$.warn(_N$, _m$, 'divID:', divID, 'Data Table already binded, will skip rebind again');
			return; // already binded
		} //end if
		$container.attr('data-smart-table', VER);
		//--
		const tblContainerId = String(divID) + '--div';
		const tblId = String(divID) + '--tbl';
		//--
		const tableContainer = document.createElement('div');
		tableContainer.setAttribute('id', tblContainerId);
		//--
		$container.empty().append($(tableContainer));
		//--
		const $tableContainer = $('#' + tblContainerId);
		if($tableContainer.length <= 0) {
			_p$.error(_N$, _m$, 'divID:', divID, 'Table Container DOM Element Not Found');
			return;
		} //end if
		//--
		let crrActivePage = crrPage;
		//--
		const renderDataTable = () => {
			//--
			const table = document.createElement('table');
			table.setAttribute('id', tblId);
			table.setAttribute('data-table-mode', 'data-table');
			if(cssStyls !== '') {
				table.setAttribute('style', cssStyls);
			} //end if
			let tblCssClasses = _Utils$.stringTrim(cssCls);
			if(spreadSheet === true) {
				tblCssClasses += ' data-table-spreadsheet';
			} else {
				tblCssClasses += ' data-table';
			} //end if else
			tblCssClasses = _Utils$.stringTrim(tblCssClasses);
			if(tblCssClasses !== '') {
				table.setAttribute('class', tblCssClasses);
			} //end if
			//--
			const tblSpreadSheetRecalculateFormulas = ($tbl) => {
				const $td = $tbl.find('tbody').find('tr').find('td');
				$td.each((idx, el) => {
					//--
					const $el = $(el);
					const $dv = $el.find('div');
					const $in = $el.find('input');
					//--
					const fmla = _Utils$.stringPureVal($in.val(), true); // trim
					if(smartJ$spreadsheetUtils.isFormula(fmla) === true) {
						const reCalc = smartJ$spreadsheetUtils.resolveFormula(fmla, data, spreadFormulaNumDecimals);
						$dv.empty().text(reCalc);
					} //end if
					//--
				});
			}; //end fx
			//--
			const tHead = document.createElement('thead');
			const tr = document.createElement('tr');
			if(spreadSheet === true) {
				const sTh = document.createElement('th');
				const txtNode = document.createTextNode(' ');
				sTh.appendChild(txtNode);
				tr.appendChild(sTh);
			} //end if
			for(let i=0; i<cDefs.length; i++) {
				const cDef = cDefs[i];
				if(cDef.hasOwnProperty('id')) {
					const id = _Utils$.stringPureVal(cDef['id'], true);
					if(id !== '') {
						let colName = _Utils$.stringPureVal(cDef['name'], true);
						if(colName === '') {
							colName = 'Undef #' + i;
						} //end if
						const classesCss = _Utils$.stringPureVal(cDef['cssClasses'], true);
						const styleCss = _Utils$.stringPureVal(cDef['cssStyles'], true);
						const th = document.createElement('th');
						if(classesCss !== '') {
							th.setAttribute('class', classesCss);
						} //end if
						if(styleCss !== '') {
							th.setAttribute('style', styleCss);
						} //end if
						if(spreadSheet === true) {
							th.innerHTML = '<div class="spreadsheet-resizable" title="' + _Utils$.escape_html(colName) + '">' + _Utils$.escape_html(spreadColumnNames(i + 1)) + '</div>';
						} else {
							if(cDef.hasOwnProperty('thHtml') && (cDef['thHtml'] === true)) {
								th.innerHTML = colName;
							} else {
								const textNode = document.createTextNode(colName);
								th.appendChild(textNode);
							} //end if
						} //end if else
						tr.appendChild(th);
					} //end if
				} //end if
			} //end for
			tHead.appendChild(tr);
			table.appendChild(tHead);
			//--
			let startRow = (crrActivePage - 1) * rowPerPage;
			if(startRow >= totalRows) {
				startRow = (totalRows - rowPerPage);
			} //end if
			if(startRow < 0) {
				startRow = 0;
			} //end if
			//--
			let endRow = crrActivePage * rowPerPage;
			if(endRow < (startRow + rowPerPage)) {
				endRow = (startRow + rowPerPage);
			} //end if
			if(endRow > totalRows) {
				endRow = totalRows;
			} //end if
			//--
			/* {{{SYNC-RE-ENABLE-CELL-HIGHLIGHT}}} ; cell highlight must need need a new concept ... must be tested, may be interfering with the focus events of TD
			let startRowIndex = null;
			let startCellIndex = null;
			const spreadSelectCells = ($cel) => { // this works just for the spreadsheet because it uses below a column shift due the reason that spreadsheet have an extra left column
				//--
				if(spreadSheet !== true) {
					return;
				} //end if
				//--
				if(!$cel || ($cel.length <= 0)) {
					return;
				} //end if
				//--
				const row = $cel.parent();
				const cellIndex = $cel.index();
				const rowIndex = row.index();
				//--
				let rowStart, rowEnd, cellStart, cellEnd;
				//--
				if(rowIndex < startRowIndex) {
					rowStart = rowIndex;
					rowEnd = startRowIndex;
				} else {
					rowStart = startRowIndex;
					rowEnd = rowIndex;
				} //end if else
				//--
				if(cellIndex < startCellIndex) {
					cellStart = cellIndex;
					cellEnd = startCellIndex;
				} else {
					cellStart = startCellIndex;
					cellEnd = cellIndex;
				} //end if else
				//--
				if(spreadAllowMultiSelect === true) { // {{{SYNC-INVERSED-CLEAR-BY-TOGGLE}}} ; this must be inversed compared with on mouse down
					$(table).find('tbody').find('tr').find('td.' + cssClassSpreadSheetSelected).removeClass(cssClassSpreadSheetSelected);
				} //end if
				//--
				for(let i = rowStart; i <= rowEnd; i++) {
					const rowCells = $(table).find('tbody').find('tr').eq(i).find('td');
					for(let j = cellStart; j <= cellEnd; j++) {
						const elr = rowCells.eq(j-1); // use j-1 instead of j ; reason is extra column in spreadsheet
						elr.addClass(cssClassSpreadSheetSelected);
					} //end for
				} //end for
			}; //end fx
			*/
			//--
			const tBody = document.createElement('tbody');
			for(let j=startRow; j<endRow; j++) {
				//--
				const row = data[j];
				//--
				const trD = document.createElement('tr');
				//--
				if(spreadSheet === true) {
					const sTh = document.createElement('th');
					sTh.setAttribute('class', 'vertical-numbering');
					const txtNode = document.createTextNode(String(j + 1));
					sTh.appendChild(txtNode);
					trD.appendChild(sTh);
				} //end if
				//--
				for(let i=0; i<cDefs.length; i++) {
					const cDef = cDefs[i];
					let rowMode = null;
					if(cDef && cDef.hasOwnProperty('id')) {
						if(_Utils$.isArray(row)) {
							rowMode = 'ARR';
						} else if(_Utils$.isObject(row)) {
							rowMode = 'OBJ';
						} //end if
					} //end if
					if(dEBUG) {
						_p$.log(_N$, _m$, 'DEBUG', 'divID:', divID, 'SpreadSheet Mode:', spreadSheet, 'Data Row[' + i + '] Mode:', rowMode);
					} //end if
					if(rowMode !== null) {
						let id = null;
						if(rowMode === 'OBJ') {
							id = _Utils$.stringPureVal(cDef['id'], true);
							if(id === '') {
								_p$.warn(_N$, _m$, 'divID:', divID, 'Table Data MisMatch, Row ID is Null at #', i);
							} //end if
						} else { // ARR
							id = String(i);
						} //end if
						if(id !== null) {
							//--
							let cell = _Utils$.stringPureVal(row[id], true);
							//--
							const classesCss = _Utils$.stringPureVal(cDef['cssClasses'], true);
							const styleCss = _Utils$.stringPureVal(cDef['cssStyles'], true);
							const td = document.createElement('td');
							if(classesCss !== '') {
								td.setAttribute('class', classesCss);
							} //end if
							if(styleCss !== '') {
								td.setAttribute('style', styleCss);
							} //end if
							if(spreadSheet === true) {
								//--
								const inClassNum = 'input-numeric';
								const inClassFormula = 'cell-formula';
								//--
								const renderDiv = document.createElement('div');
								//--
								const input = document.createElement('input');
								input.type = 'text';
								$(input).css({
									display: 'none', // need to be hidden, will be displyed on click
								});
								if(spreadEditable !== true) {
									input.readOnly = true;
								} //end if
								//--
								let cellFormula = null;
								let renderVal = String(cell);
								if(useSpreadsheetFormula === true) {
									if(smartJ$spreadsheetUtils.isFormula(cell) === true) {
										cellFormula = String(cell);
										renderVal = smartJ$spreadsheetUtils.resolveFormula(cell, data, spreadFormulaNumDecimals);
										$(td).addClass(inClassFormula);
									} //end if
								} //end if
								td.title = _Utils$.stringPureVal(cellFormula, true);
								//--
								renderVal = _Utils$.stringTrim(renderVal);
								if(isNumericValue(renderVal, false)) { // already trimmed above
									$(input).addClass(inClassNum);
									$(renderDiv).addClass(inClassNum);
								} //end if
								$(input).val(cell);
								$(renderDiv).text(renderVal);
								//--
								const safeHash = _Crypto$Hash.crc32b(String(tblId) + '@' + String(j) + '|' + String(i) + '|' + String(id), true); // b36
								//--
								$(input).attr('name', 'cell[' + String(j) + '][' + id + ']').attr('data-cell-exf', String(cellFormula)).attr('data-cell-shc', String(safeHash)).attr('data-cell-row', String(j)).attr('data-cell-col', String(i)).attr('data-cell-clk', String(id));
								$(input).on('keyup', (evt) => {
									try {
										if(evt.key) {
											if(String(evt.key).toUpperCase() === 'ENTER') {
												evt.preventDefault();
												evt.currentTarget.blur();
											} //end if
										} //end if
									} catch(err){
										_p$.warn(_N$, _m$, 'divID:', divID, 'Enter Key Event Catch Failed:', err);
									} //end try catch
								});
								if(spreadEditable === true) {
									$(input).on('blur', (evt) => {
										//--
										const $in = $(evt.currentTarget);
										const $parent = $in.parent();
										const $dv = $parent.find('div');
										//--
										let vl = _Utils$.stringPureVal($in.val(), true); // trim
										//--
										const hS = _Utils$.stringPureVal($in.attr('data-cell-shc'), true); // trim
										const cR = _Utils$.stringPureVal($in.attr('data-cell-row'), true); // trim
										const cC = _Utils$.stringPureVal($in.attr('data-cell-col'), true); // trim
										const kC = _Utils$.stringPureVal($in.attr('data-cell-clk'), true); // trim
										//--
										let isModifiedCell = false;
										//--
										if((hS !== '') && (cR !== '') && (cC !== '') && (kC !== '')) {
											const chkHash = _Crypto$Hash.crc32b(String(tblId) + '@' + String(cR) + '|' + String(cC) + '|' + String(kC), true); // b36
											if(String(chkHash) === String(hS)) {
												const dtRow = data[cR];
												if(_Utils$.isObject(dtRow) && !_Utils$.isEmptyObject(dtRow)) {
													let iterRowDt = 0;
													for(const [kk, vv] of Object.entries(dtRow)) {
														if((String(kk) === String(kC)) && (String(iterRowDt) === String(cC))) { // compare as strings
															if(String(dtRow[kk]) !== String(vl)) {
																dtRow[kk] = vl; // update back the value in Data
																isModifiedCell = true;
															} //end if
														} //end if
														iterRowDt++;
													} //end for
												} //end if
											} else {
												_p$.warn(_N$, _m$, 'divID:', divID, 'SpreadSheet.Update.Cell', 'Checksum is Invalid:', hS, 'Cell data NOT updated:', cR, cC, kC);
											} //end if else
										} else {
											_p$.warn(_N$, _m$, 'divID:', divID, 'SpreadSheet.Update.Cell', 'At least a cell Data parameter is empty:', hS, 'Cell data NOT updated:', cR, cC, kC);
										} //end if else
										//--
										if(isModifiedCell === true) {
											$in.attr('data-cel-mod', String(_Date$.getIsoDate(new Date(), true)));
										} //end if
										//--
										let rndrVal = String(vl);
										let formula = '';
										//--
										if(useSpreadsheetFormula === true) {
											if(smartJ$spreadsheetUtils.isFormula(vl) === true) {
												formula = String(vl);
												rndrVal = smartJ$spreadsheetUtils.resolveFormula(vl, data, spreadFormulaNumDecimals);
											} //end if
										} //end if
										//--
										if(formula !== '') {
											$parent.addClass(inClassFormula);
										} else {
											$parent.removeClass(inClassFormula);
										} //end if else
										$parent.attr('title', _Utils$.stringPureVal(formula, true));
										//--
										rndrVal = _Utils$.stringTrim(rndrVal);
										if(isNumericValue(rndrVal, false)) { // already trimmed above
											$in.addClass(inClassNum);
											$dv.addClass(inClassNum);
										} else {
											$in.removeClass(inClassNum);
											$dv.removeClass(inClassNum);
										} //end if
										//--
									//	evt.currentTarget.setSelectionRange(0, 0); // scroll field back left
										//--
										const tdW = $parent.width();
										const tdH = $parent.height();
										$in.attr('data-cell-exf', String(formula)).css({ // {{{SYNC-INPUT-AND-DIV-RESIZING}}}
											width:  String(tdW) + 'px',
											height: String(tdH) + 'px',
										}).hide();
										$dv.text(rndrVal).css({ // {{{SYNC-INPUT-AND-DIV-RESIZING}}}
										//	width:  String(tdW) + 'px',
											height: String(tdH) + 'px',
										}).show();
										//--
										if(isModifiedCell === true) {
											setTimeout(() => {
												tblSpreadSheetRecalculateFormulas($(table)); // need to recalculate on all situations because may be a formula or not but may be refered in other places !
											}, 25);
										} //end if
										//--
									});
								} //end if
								//--
								td.appendChild(renderDiv);
								td.appendChild(input);
								//--
								if(spreadAllowDragSelect === true) {
									td.draggable = true; // {{{SYNC-ALLOW-DRAG}}} ; enable dragging ; when this is enabled in Firefox the text field and text selection on the field behaves strangely
								} //end if
								//--
								$(td).on('mousedown', (evt) => {
									//--
									const $cel = $(evt.currentTarget);
									//--
									if(useSpreadsheetFormula === true) {
										const $in = $cel.find('input');
										const $dv = $cel.find('div');
										const tdW = $cel.width();
										const tdH = $cel.height();
										$in.css({ // {{{SYNC-INPUT-AND-DIV-RESIZING}}}
											width:  String(tdW) + 'px',
											height: String(tdH) + 'px',
										}).show();
										$dv.css({ // {{{SYNC-INPUT-AND-DIV-RESIZING}}}
										//	width:  String(tdW) + 'px',
											height: String(tdH) + 'px',
										}).hide();
										setTimeout(() => { // THIS IS A FIX FOR NOT TRIGGERING BLUR WHEN LEAVES THE FIELD, by using a timeout on focus !!!!
											$in.focus();
										}, 10);
									} //end if
									//--
								});
								/* {{{SYNC-RE-ENABLE-CELL-HIGHLIGHT}}} ; cell highlight must need need a new concept ... must be tested, may be interfering with the focus events of TD
								$(td).on('mousedown', (evt) => {
									//--
									const $cel = $(evt.currentTarget);
									//--
									if(spreadAllowMultiSelect !== true) { // {{{SYNC-INVERSED-CLEAR-BY-TOGGLE}}} ; this must be inversed compared with spreadSelectCells()
										$(table).find('tbody').find('tr').find('td.' + cssClassSpreadSheetSelected).removeClass(cssClassSpreadSheetSelected); // deselect everything
									} //end if
									//--
									if(evt.shiftKey) {
										spreadSelectCells($cel);
									} else {
										if(spreadAllowMultiSelect !== true) {
											$cel.addClass(cssClassSpreadSheetSelected);
										} else {
											$cel.toggleClass(cssClassSpreadSheetSelected);
										} //end if else
										startCellIndex = $cel.index();
										startRowIndex = $cel.parent().index();
									} //end if else
									//--
									return false; // prevent text selection
									//--
								});
								if(spreadAllowDragSelect === true) {
									//--
									$(td).on('dragstart', (evt) => { // {{{SYNC-ALLOW-DRAG}}}
										//--
										$(evt.currentTarget).addClass('cell-dragging');
										//--
										try {
											evt.dataTransfer.setDragImage(new Image(), 0, 0); // hide dragging shaddow
										} catch(err){}
										//--
									}).on('dragend', (evt) => {
										//--
										$(evt.currentTarget).removeClass('cell-dragging');
										//--
									}).on('dragover', (evt) => {
										//--
										evt.preventDefault(); // prevent real dragging
										//--
										const $cel = $(evt.currentTarget);
										//--
										spreadSelectCells($cel);
										//--
										return false; // prevent real dragging
										//--
									});
									//--
								} //end if
								*/
								//--
							} else {
								//--
								if(cDef.hasOwnProperty('render') && (typeof(cDef['render']) === 'function')) {
									//--
									const htmlCode = cDef['render'](cell, row);
									//--
									td.innerHTML = _Utils$.stringPureVal(htmlCode);
									//--
								} else {
									//--
									const textNode = document.createTextNode(cell);
									//--
									td.appendChild(textNode);
									//--
								} //end if else
								//--
							} //end if else
							//--
							trD.appendChild(td);
							//--
						} //end if
					} //end if
				} //end for
				//--
				tBody.appendChild(trD);
				//--
			} //end if
			//--
			table.appendChild(tBody);
			//--
			$tableContainer.empty().html($(table));
			//--
		}; //end fx
		//--
		renderDataTable();
		//--
		const displayDataTablePage = (tblId, $elm, type, totalPages) => {
			//--
			const _s$ = 'displayDataTablePage';
			//--
			if(!$elm || $elm.length <= 0) {
				_p$.warn(_N$, _m$, _s$, 'tblId:', tblId, 'Element Selector is Empty');
				return;
			} //end if
			//--
			if(dEBUG) {
				_p$.log(_N$, _m$, _s$, 'tblId:', tblId, 'type:', type, $elm);
			} //end if
			//--
			type = _Utils$.stringPureVal(type, true).toLowerCase();
			switch(type) { // {{{SYNC-tABLE-NAV-ACTIONS}}}
			//	case 'number': // TODO ...
			//		crrActivePage = Math.floor($elm.attr('data-page-id'));
			//		break;
			//	case 'first': // TODO ...
			//		crrActivePage = 1;
			//		break;
			//	case 'last': // TODO ...
			//		crrActivePage = totalPages;
			//		break;
				case 'next':
					if(crrActivePage < totalPages) {
						crrActivePage = crrActivePage + 1;
					} //end if
					break;
				case 'prev':
					if(crrActivePage > 1) {
						crrActivePage = crrActivePage - 1;
					} //end if
					break;
				case 'jump':
					crrActivePage = _Utils$.format_number_int($elm.val(), false);
					if(crrActivePage < 1) {
						crrActivePage = 1;
					} else if(crrActivePage > totalPages) {
						crrActivePage = totalPages;
					} //end if
					break;
				default:
					_p$.error(_N$, _m$, _s$, 'Invalid Selection Type:', type);
					return;
			} //end switch
			//--
			$('.table-pagination-jump-input-' + tblId).val(crrActivePage);
			//--
			renderDataTable();
			//--
		}; //end fx
		//--
		if(skipNav !== true) {
			renderPager(showEmptyNav, $container, tblId, jumpPage, totalPages, crrPage, displayDataTablePage, data.length, totalRecords);
		} //end if
		//--
	}; //END
	_C$.dataTable = dataTable; // export

	const resetDataTable = (divID) => { // this works just for data table ; paginated table have a surrounding div, and will not be resetd by this method !
		//--
		const _m$ = 'resetDataTable';
		//--
		divID = _Utils$.create_htmid(_Utils$.stringPureVal(divID, true));
		if(divID === '') {
			_p$.error(_N$, _m$, 'Div ID is Empty or Invalid');
			return;
		} //end if
		//--
		if($('div#' + divID).length <= 0) {
			_p$.error(_N$, _m$, 'divID:', divID, 'Div DOM Element Not Found');
			return;
		} //end if
		//--
		$('div#' + divID).off();
		$('div#' + divID).removeAttr('data-smart-table').empty();
		//--
	}; //END
	_C$.resetDataTable = resetDataTable; // export

	const resetPager = (divID) => { // this works just for pager
		//--
		const _m$ = 'resetPager';
		//--
		divID = _Utils$.create_htmid(_Utils$.stringPureVal(divID, true));
		if(divID === '') {
			_p$.error(_N$, _m$, 'Div ID is Empty or Invalid');
			return;
		} //end if
		//--
		if($('div#' + divID).length <= 0) {
			_p$.error(_N$, _m$, 'divID:', divID, 'Div DOM Element Not Found');
			return;
		} //end if
		//--
		$('div#' + divID).off();
		$('div#' + divID).empty();
		//--
	}; //END
	_C$.resetPager = resetPager; // export

	const downloadCSV = (data, fileName='') => {
		//--
		const _m$ = 'downloadCSV';
		//--
		if(typeof(smartJ$spreadsheetUtils) === 'undefined') {
			_p$.error(_N$, _m$, 'Spreadsheet Utils is N/A');
			return;
		} //end if
		//--
		const csv = smartJ$spreadsheetUtils.exportCSV(data);
		if(csv === '') {
			_p$.warn(_N$, _m$, 'CSV Data is Empty');
			return;
		} //end if
		//--
		fileName = _Utils$.stringPureVal(fileName);
		if(fileName === '') {
			fileName = 'spreadsheet';
		} //end if
		//--
		try {
			const link = document.createElement('a');
			link.href = String('data:' + 'text/csv;charset=utf-8;base64,' + _Utils$.b64Enc(csv));
			link.target = '_blank';
			link.setAttribute('download', String(fileName) + '.csv');
			document.body.appendChild(link);
			link.style = 'display:none';
			link.click();
			setTimeout(() => {
				try {
					document.body.removeChild(link);
				} catch(e) {
					_p$.warn(_N$, _m$, 'Remove Download Link Failed:', e);
				} //end try catch
			}, 250);
		} catch(err) {
			_p$.error(_N$, _m$, 'Create Download Link Failed:', err);
			return;
		} //end try catch
		//--
	}; //END
	_C$.downloadCSV = downloadCSV; // export

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

}}; //END CLASS

window.smartJ$UiTable = smartJ$UiTable; // global export

//==================================================================
//==================================================================

// #END
