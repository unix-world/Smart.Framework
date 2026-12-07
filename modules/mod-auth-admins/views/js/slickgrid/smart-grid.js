
// JS: Smart Grid Object (SlickGrid + NavPager + Session/Local Storage)
// (c) 2006-present unix-world.org - all rights reserved
// v.20261110

// DEPENDS: jQuery, smartJ$Utils, smartJ$Dom, smartJ$Browser, Growl (Notify), jQuery SlickGrid, jQuery SimplePagination

//================== [ES6]

if(typeof(SmartGrid) !== 'undefined') { // fix for load by ajax tabs

	console.warn('SmartGrid class has been already loaded !');

} else {

const SmartGrid = class{constructor(gridID, infoListID, jsonURL, localStorageSavePrefix, sortColumn, sortDir, sortType, formNameID=null, showLoadNotification=true, notifCssGrowlClass=null, evcode=null, useLocalStorage=false) { // OBJECT-CLASS
	const _N$ = 'SmartGrid';
	const VER = '20261110';

	// -> dynamic (new)
	const _C$ = this; // self referencing

	const _p$ = console;

	// class security: below

	const $ = jQuery; // jQuery referencing

	const _Utils$ = smartJ$Utils;
	const _Dom$ = smartJ$Dom;
	const _BwUtils$ = smartJ$Browser;

	const _Grid$ = Slick.Grid;


	//-- SETTINGS
	//gridID 					= 'MyGrid'; 			// the HTML ID of the Grid Element (div)
	//infoListID 				= 'MyListInfo'; 		// the HTML ID of the InfoList Element
	//jsonURL 					= 'data/grid/json';		// the URL to Json Data to load into Grid
	//localStorageSavePrefix 	= 'myGrid';				// the Local Storage key name to be used to save Grid status
	//sortColumn 				= 'id'; 				// sorting field;
	//sortDir 					= 'ASC'; 				// sorting direction: ASC / DESC
	//sortType 					= ''; 					// sorting type: 'text' / 'numeric' (applies only with clientSort and is not used for Server-Side sort);
	//--
	//formNameID 				= 'filtering'; 			// filter form HTML ID or null
	//showLoadNotification 		= true; 				// show loading growl or not
	//notifCssGrowlClass 		= true;					// if show loading growl the css class for it or default is 'white'
	//evcode 					= null; 				// the js code as fucntion to execute on load data
	//--

	//-- CHECKS
	gridID = _Utils$.stringPureVal(gridID, true);
	if(gridID === '') {
		throw 'ERR: ' + _N$ + ': Empty param gridID !';
		return;
	} //end if
	//--
	infoListID = _Utils$.stringPureVal(infoListID, true); // can be empty
	//--
	jsonURL = _Utils$.stringPureVal(jsonURL, true);
	if(jsonURL === '') { // test undefined is also for null
		throw 'ERR: ' + _N$ + ': Empty param jsonURL !';
		return;
	} //end if
	//--
	localStorageSavePrefix = _Utils$.stringPureVal(localStorageSavePrefix, true);
	if(localStorageSavePrefix === '') { // test undefined is also for null
		throw 'ERR: ' + _N$ + ': Empty param localStorageSavePrefix !';
		return;
	} //end if
	//--
	sortColumn = _Utils$.stringPureVal(sortColumn, true); // can be empty
	sortDir = _Utils$.stringPureVal(sortDir, true); // can be empty
	sortType = _Utils$.stringPureVal(sortType, true); // can be empty
	//--
	formNameID = _Utils$.stringPureVal(formNameID, true); // can be empty
	//--
	showLoadNotification = !! showLoadNotification;
	notifCssGrowlClass = !! notifCssGrowlClass;
	//--
	if(evcode && typeof(evcode) !== 'function') {
		throw 'ERR: ' + _N$ + ': Invalid evcode, if set must be a function !';
		return;
	} //end if
	//--
	const isSessionStorage = ! useLocalStorage;
	//--

	//-- PUBLIC PROPS
	_C$.grid 		= null;
	_C$.navPager 	= null;
	_C$.data 		= [];
	//--

	//-- PRIVATE PROPS
	let offs 				= 0;
	let itemsPerPage 		= 1;
	let itemsTotal 			= 0;
	let crrOffset 			= 0;
	let locStorageKeyUrl 	= 'smartGrid-' + localStorageSavePrefix + '-URL';
	let locStorageKeyWidths = 'smartGrid-' + localStorageSavePrefix + '-Wdts';
	let crrSavedURL 		= '';
	let clientSort 			= false;
	let saved_sortColumn 	= sortColumn;
	let saved_sortDir 		= sortDir;
	let saved_sortType 		= sortType;
	//--

	const amperSand = '&';

	//== METHODS

	//-- reset the Grid
	const resetGrid = () => {
		//--
		_Dom$.storageUnset(locStorageKeyUrl, isSessionStorage);
		_Dom$.storageUnset(locStorageKeyWidths, isSessionStorage);
		//--
		sortColumn = saved_sortColumn;
		sortDir = saved_sortDir;
		sortType = saved_sortType;
		offs = 0;
		crrSavedURL = '';
		//--
	}; //END
	_C$.resetGrid = resetGrid; // export
	//--

	//-- loads Data into Grid
	const loadGridData = function(offs=0) { // keep function, not arrow, evcode context may use 'this'
		//--
		if(_C$.grid === null) {
			_p$.error(_N$, 'ERR: Grid was not initialized ... use initGrid(columns, options); first !');
			return;
		} //end if
		//--
		if(showLoadNotification !== false) {
			_BwUtils$.OverlayShow('<div><center><b>... loading data ...</b></center></div>', '', notifCssGrowlClass);
		} //end if
		//--
		let fdata = '';
		if(formNameID !== '') {
			fdata = _Utils$.stringPureVal($('#' + formNameID).serialize(), true);
		} //end if
		//--
		let crrLsavedURL = _Utils$.stringTrim(_Dom$.storageGet(locStorageKeyUrl, isSessionStorage));
		if(crrLsavedURL === '') {
			crrLsavedURL = amperSand; // trick, needs non empty to simplify conditions and logic below for reset
		} //end if
		//--
		if(location.hash) { // ex: #!&id=test
			crrSavedURL = _Utils$.stringTrim(String(location.hash.substring(2))); // remove #! from hash
			//location.hash=''; // it leaves the # at the end and breaks self.location = ...
			let clean_uri = String(location.protocol) + '//' + String(location.host) + String(location.pathname) + String(location.search); // location.host returns also host and also the port
			try {
				self.history.replaceState({}, document.title, String(clean_uri));
			} catch(err) {
				setTimeout(() => {
					self.location = String(clean_uri);
				}, 250);
				return; // must return here, will execute location redirect above
			} //end try catch
		} else if((crrSavedURL === '') && (crrLsavedURL !== '') && (crrLsavedURL !== amperSand)) {
			crrSavedURL = _Utils$.stringTrim(crrLsavedURL);
		} else {
			crrSavedURL = 'sortby=' + _Utils$.escape_url(sortColumn) + '&sortdir=' + _Utils$.escape_url(sortDir) + '&sorttype=' + _Utils$.escape_url(sortType) + '&ofs=' + _Utils$.format_number_int(offs, false);
			if(crrLsavedURL !== amperSand) {
				crrSavedURL += amperSand + fdata;
			} //end if
			crrSavedURL = _Utils$.stringTrim(crrSavedURL);
		} //end if else
		//--
		_Dom$.storageSet(locStorageKeyUrl, crrSavedURL, isSessionStorage);
		//--
		let crrURL = String(jsonURL + amperSand + crrSavedURL);
		//--
		_BwUtils$.AjaxRequestFromURL(crrURL, 'POST', 'json').done((msg) => { // {{{JQUERY-AJAX}}}
			//--
			if((msg.status !== undefined) && (msg.status === 'OK') && (msg.rowsList !== undefined) && (msg.crrOffset !== undefined) && (msg.itemsPerPage !== undefined) && (msg.totalRows !== undefined)) {
				//--
				_C$.data = msg.rowsList;
				crrOffset = _Utils$.format_number_int(msg.crrOffset, false);
				itemsPerPage = _Utils$.format_number_int(msg.itemsPerPage, false);
				itemsTotal = _Utils$.format_number_int(msg.totalRows, false);
				sortColumn = String(msg.sortBy || '');
				sortDir = String(msg.sortDir || '');
				sortType = String(msg.sortType || '');
				clientSort = false;
				if(msg.clientSort !== undefined) { // if the server-side did not provide the sorting
					if(msg.clientSort === sortColumn) {
						clientSort = true;
					} //end if
				} //end if
				//--
				if(formNameID !== '') {
					if(msg.filter !== undefined) {
						$.each(msg.filter, (index, value) => {
							try {
								$('#' + formNameID).find(':input[name=' + _Utils$.escape_url(index) + ']').val(value); // https://api.jquery.com/input-selector/
							} catch(err) {
								_p$.warn(_N$, 'WARN: Grid Failed to Set a Filter value: [' + value + '] on Control: [' + index + ']' + '\nDetails:', err);
							} //end try catch
						});
					} //end if
				} //end if
				//--
				if(itemsPerPage <= 0) {
					_p$.error(_N$, 'ERR: Invalid Value for Pagination itemsPerPage ... Must be > 0 !');
				} else {
					if(_C$.navPager !== null) {
						_C$.navPager.pagination('updateItemsOnPage', itemsPerPage);
						_C$.navPager.pagination('updateItems', itemsTotal);
						_C$.navPager.pagination('drawPage', (Math.round(_Utils$.format_number_float(_Utils$.format_number_int(crrOffset, false) / _Utils$.format_number_int(itemsPerPage, false))) + 1));
						_C$.navPager.pagination('redraw');
					} //end if
				} //end if else
				//-- sort
				if(clientSort === true) { // if it is not already done via server-side, do it client-side
					if(sortType === 'numeric') {
						_C$.data.sort(_Utils$.numericSort(sortColumn));
					} else {
						_C$.data.sort(_Utils$.textSort(sortColumn, true)); // use locale sorting
					} //end if else
					if(sortDir === 'DESC') {
						_C$.data.reverse(); // it is made server-side
					} //end if else
				} //end if
				//--
				_C$.grid.setSelectedRows([]);
				_C$.grid.invalidate();
				_C$.grid.removeAllRows(); // invalidate already does it but with this works smooth
				if(sortDir === 'DESC') {
					_C$.grid.setSortColumn(sortColumn, false);
				} else {
					_C$.grid.setSortColumn(sortColumn, true);
				} //end if else
				setTimeout(() => {
					_C$.grid.setData(_C$.data);
					_C$.grid.render(true);
				}, 125);
				//--
				let tLstRec = _Utils$.format_number_int(crrOffset, false) + _Utils$.format_number_int(itemsPerPage, false);
				if(!_Utils$.isFiniteNumber(tLstRec)) {
					tLstRec - 0;
				} //end if
				if(tLstRec > itemsTotal) {
					tLstRec = itemsTotal;
				} //end if
				if(infoListID !== '') {
					$('#' + infoListID).text(String(crrOffset + ' - ' + tLstRec + ' / ' + itemsTotal));
				} //end if
				//--
				_Utils$.evalJsFxCode( // EV.CTX
					_N$ + '.loadGridData',
					(typeof(evcode) === 'function' ?
						() => {
							'use strict'; // req. strict mode for security !
							(evcode)(gridID, _C$.grid, _C$.navPager, _C$.data, msg, formNameID, infoListID);
						} :
						() => {
							'use strict'; // req. strict mode for security !
							!! evcode ? eval(evcode) : null // already is sandboxed in a method to avoid code errors if using return ; need to be evaluated in this context because of parameters access: gridID, _C$.grid, _C$.navPager, _C$.data, msg, formNameID, infoListID
						}
					)
				);
				//--
				_BwUtils$.OverlayHide();
				//--
			} else {
				//--
				_BwUtils$.AlertDialog('ERROR: ' + _N$ + ' :: Invalid Data Format while trying to get Data via AJAX !' + '<hr>' + 'Details:<br>' + String((msg.status !== undefined) ? msg.status : '') + ': ' + String((msg.error !== undefined) ? msg.error : ''), '', 'ERROR', 550, 250);
				//--
				_BwUtils$.OverlayHide();
				//--
			} //end if else
			//--
		}).fail((msg) => {
			//--
			_BwUtils$.AlertDialog('ERROR: ' + _N$ + ' :: Invalid Server Response via AJAX !' + '<hr>' + msg.responseText, '', 'ERROR', 750, 425);
			//--
			_BwUtils$.OverlayHide();
			//--
		});
		//--
	}; //END
	_C$.loadGridData = loadGridData; // export
	//--

	//-- inits the Grid
	const initGrid = (columns, options={}) => {
		//--
		_C$.grid = new _Grid$($('#' + String(gridID)), _C$.data, columns, options);
		//--
		let theSavedWidths = _Dom$.storageGet(locStorageKeyWidths, isSessionStorage);
		if(theSavedWidths !== '') {
			let arrSavedWidths = theSavedWidths.split(';');
			$.each(columns, (index, value) => {
				let theCrrWidth = _Utils$.format_number_int(arrSavedWidths[index], true); // must parse from string with px (ex: 100px)
				if(theCrrWidth < 25) {
					theCrrWidth = 25;
				} else if(theCrrWidth > 1280) {
					theCrrWidth = 1280;
				} //end if else
			//	_p$.log(_N$, 'initGrid', 'resize column:', index, 'from:', columns[index].currentWidth, 'to:', theCrrWidth, columns[index]);
				columns[index].minWidth     = 0;
				columns[index].maxWidth     = 0;
				columns[index].width        = theCrrWidth;
			});
		} //end if
		//--
		_C$.grid.autosizeColumns();
		//--
		_C$.grid.onColumnsResized = (colWidths) => {
			let savedWidths = '', j = 0;
			for(let j=0; j < colWidths.length; j++) {
				let crrWdth = parseInt(colWidths[j]);
				if(!_Utils$.isFiniteNumber(crrWdth)) {
					crrWdth = 25;
				} //end if
				savedWidths += String(parseInt(colWidths[j])) + ';';
			} //end for
			_Dom$.storageSet(locStorageKeyWidths, savedWidths, isSessionStorage);
		};
		//--
		_C$.grid.onSort = (sortCol, sortAsc) => {
			//--
			sortColumn = sortCol.field;
			//--
			if(sortCol.sortNumeric) {
				sortType = 'numeric';
			} else {
				sortType = 'text';
			} //end if else
			//--
			if(sortAsc !== true) {
				sortDir = 'DESC';
			} else {
				sortDir = 'ASC';
			} //end if
			//--
			loadGridData(0);
			//--
		};
		//--
	}; //END
	_C$.initGrid = initGrid; // export
	//--

	//-- get current offset
	const getOffset = () => {
		//--
		return _Utils$.format_number_int(parseInt(crrOffset, 10) || 0); // must parse from string with px (ex: 100px)
		//--
	}; //END
	_C$.getOffset = getOffset; // export
	//--

	//-- inits the NavPager (optional)
	const initNavPager = (pager_id, pagerDisplayPages=5) => {
		//--
		pager_id = _Utils$.stringPureVal(pager_id);
		if(pager_id === '') {
			throw 'ERR: ' + _N$ + ': Invalid PagerID on initNavPager !';
			return;
		} //end if
		//--
		pagerDisplayPages = _Utils$.format_number_int(pagerDisplayPages, false);
		if((pagerDisplayPages < 1) || (pagerDisplayPages > 50)) {
			pagerDisplayPages = 5; // default
		} //end if
		//--
		_C$.navPager = $('#' + String(pager_id));
		if(typeof(_C$.navPager.pagination) === 'undefined') {
			throw 'ERR: ' + _N$ + ': NavPager is N/A on initNavPager !';
			return;
		} //end if
		//--
		_C$.navPager.pagination({
			ellipseClass: 'ux-field',
			cssStyle: 'light-theme',
			displayedPages: pagerDisplayPages,
			edges: pagerDisplayPages,
			onPageClick: (pageNumber, event) => {
				if(event != undefined) {
					if((event.type === 'click') || (event.type === 'touchend')) {
						crrOffset = _Utils$.format_number_int((pageNumber - 1) * itemsPerPage, false);
						loadGridData(crrOffset);
					} //end if
				} //end if
				return false;
			},
			itemsOnPage: itemsPerPage,
			items: itemsTotal
		});
		//--
	}; //END
	_C$.initNavPager = initNavPager;
	//--

	//-- handle the rows selector and retuns array as [ rowNum => data[rowNum][selectedDataColumn], ... ]
	const getSelectedRows = (selectedDataColumn) => {
		//--
		// the returning array can be iterated as: $.each(a, (key, value) => { if(value !== 'undefined') { _p$.log(key, ':', value); } });
		//--
		if(!selectedDataColumn) {
			return [];
		} //end if
		//--
		let arr_sel_items = [];
		//--
		if(_C$.data.length <= 0) {
			return arr_sel_items;
		} //end if
		//--
		let rows_selected = _C$.grid.getSelectedRows();
		if(rows_selected.length <= 0) {
			return arr_sel_items;
		} //end if
		//--
		let theRowIndexSelected = -1;
		for(let i=0; i<rows_selected.length; i++) {
			if(rows_selected[i] != undefined) {
				theRowIndexSelected = _Utils$.format_number_int(rows_selected[i], false);
				if((theRowIndexSelected >= 0) && (theRowIndexSelected < _C$.data.length)) {
					arr_sel_items[String(theRowIndexSelected)] = _C$.data[theRowIndexSelected][selectedDataColumn];
				} //end if
			} //end if
		} //end for
		//--
		return arr_sel_items;
		//--
	}; //END
	_C$.getSelectedRows = getSelectedRows;
	//--

	//-- reload the Grid
	const reloadGrid = (redirect=null) => {
		//--
		redirect = _Utils$.stringPureVal(redirect);
		//--
		if(redirect !== '') { // test undefined is also for null
			self.location = redirect;
		} else {
			self.location = self.location; // self.location.reload(false); does not work
		} //end if
		//--
	}; //END
	_C$.reloadGrid = reloadGrid;
	//--

	//-- lock
	Object.seal(_C$);
//	Object.freeze(_C$); // do not freeze, there are some public props that must be set
	//-- #

}}; //END OBJECT-CLASS
Object.seal(SmartGrid); // seal also the obj class def
Object.freeze(SmartGrid); // freeze also the obj class def

window.SmartGrid = SmartGrid; // global export

} //end if

//==

/* Sample Server-Side Data Response by Ajax:
{
	"status":"OK",
	"crrOffset":0,
	"itemsPerPage":25,
	"sortBy":"id",
	"sortDir":"ASC",
	"sortType":"", // "numeric" or "text" if clientSort
	"filter":{
		"id":"",
		"name":"",
		//... populate the rest of filters
	},
	"totalRows":5000,
	"rowsList":[
		{
			"id":"1",
			"name":"Name 1"
		},
		{
			"id":"2",
			"name":"Name 2"
		},
		// ...
	]
}
*/

// #END
