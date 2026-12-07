
// UI AutoComplete (SmartLightUI)
// (c) 2015-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$Utils, smartJ$Dom
// REQUIRES-CSS: autocomplete.css

//==================================================================
//==================================================================

//================== [ES6]

const smartJ$UiAComplete = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$UiAComplete';
	const VER = '20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Dom$ = smartJ$Dom;
	const $ = _Dom$.$;
//	const $ = jQuery; // replaced by esQuery

	const imgLoader = 'data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20version%3D%221.1%22%20viewBox%3D%220%200%2032%2032%22%20width%3D%2232%22%20height%3D%2232%22%20fill%3D%22grey%22%20id%3D%22loading-spin%22%3E%0D%0A%20%20%3Cpath%20opacity%3D%22.25%22%20d%3D%22M16%200%20A16%2016%200%200%200%2016%2032%20A16%2016%200%200%200%2016%200%20M16%204%20A12%2012%200%200%201%2016%2028%20A12%2012%200%200%201%2016%204%22%2F%3E%0D%0A%20%20%3Cpath%20d%3D%22M16%200%20A16%2016%200%200%201%2032%2016%20L28%2016%20A12%2012%200%200%200%2016%204z%22%3E%0D%0A%20%20%20%20%3CanimateTransform%20attributeName%3D%22transform%22%20type%3D%22rotate%22%20from%3D%220%2016%2016%22%20to%3D%22360%2016%2016%22%20dur%3D%220.8s%22%20repeatCount%3D%22indefinite%22%20%2F%3E%0D%0A%20%20%3C%2Fpath%3E%0D%0A%3C%2Fsvg%3E';

	const classWidget = 'smart-acomplete';
	const attrField   = 'data-acomplete-field';
	const attrStatus  = 'data-acomplete-status';

	const translations = {
		language: 			'en',
		noMatchingResults: 	'No Matching Results',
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

	const regexValidDataAttr = RegExp(/^[0-9a-z]{1,20}$/);

	const bindToInput = function(y_type, y_fld, y_txt, y_res_url, y_bttn, y_size, min_term_len, evcode) {
		//--
		const _m$ = 'bindToInput';
		//--
		y_type = _Utils$.stringPureVal(y_type, true).toLowerCase();
		y_txt = _Utils$.stringPureVal(y_txt, true);
		y_res_url = _Utils$.stringPureVal(y_res_url, true);
		//--
		min_term_len = _Utils$.format_number_int(min_term_len, false);
		if(min_term_len < 0) {
			min_term_len = 0; // allow zero as min for click the button with empty field
		} //end if
		if(min_term_len > 255) {
			min_term_len = 255;
		} //end if
		//--
		let $fld = null;
		let theId = '';
		if(typeof(y_fld) === 'string') {
			y_fld = _Utils$.stringPureVal(y_fld, true);
			if(y_fld !== '') {
				theId = String(y_fld);
				$fld = $('#' + y_fld);
			} //end if
		} else if(!!y_fld && typeof(y_fld) === 'object') {
			$fld = y_fld;
			y_fld = null;
			if(!$fld.attr('id')) {
				theId = classWidget + '-uuid-' + _Utils$.uuid();
				$fld.attr('id', theId);
			} else {
				theId = $fld.attr('id') || '';
			} //end if
		} //end if else
		theId = _Utils$.stringPureVal(theId, true);
		//--
		if(typeof($fld) !== 'object') {
			_p$.error(_N$, _m$, 'Field must be string or object');
			return;
		} else if(theId === '') {
			_p$.error(_N$, _m$, 'ID must be non-empty');
			return;
		} //end if
		//--
		const dataAutoComplete = _Utils$.stringPureVal($fld.attr(attrField), true);
		if(dataAutoComplete !== '') {
			if(regexValidDataAttr.test(dataAutoComplete)) {
				y_res_url = _Utils$.url_add_suffix(y_res_url, dataAutoComplete + '=');
			} //end if
		} //end if
		//--
		$fld.attr('autocomplete', 'off');
		if((y_txt != '') && (y_txt != null)) {
			$fld.attr('placeholder', y_txt);
		} //end if
		//--
		if(y_type === 'multilist') {
			y_bttn = false; // button does not work correct with multilist as it pops last element from list because that is supposed to be the typed value for autocomplete search
		} //end if
		//--
		const btnHandler = () => {
			const status = $('#' + classWidget).attr(attrStatus);
			if(status === 'closed') {
				autoCompleteAction($fld, y_type, y_size, y_res_url, min_term_len, evcode);
			} else {
				autoCompleteHide();
			} //end if else
		};
		//--
		let bttn = null;
		if(!!y_bttn && typeof(y_bttn) === 'object') {
			bttn = y_bttn;
		} else if(!!y_bttn && (theId !== '')) { // this only works with id
			$('<button type="button" id="' + _Utils$.escape_html(theId) + '-aCompleteBttnAction" ' + _Utils$.escape_html(attrStatus) + '="closed">...</button>').insertAfter('#' + theId);
			bttn = $('#' + theId + '-aCompleteBttnAction');
		} else {
			if(min_term_len < 1) {
				min_term_len = 1;
			} //end if
		} //end if
		if(!!bttn && typeof(bttn) === 'object') {
			bttn.on('click', btnHandler).on('focusout', () => { setTimeout(() => { autoCompleteHide(); }, 700); });
		} //end if
		//--
		const arrow_up = 38;
		const arrow_down = 40;
		const enter = 13;
		const tab = 9;
		const esc = 27;
		//--
		let globalTimeout = null;
		//--
		$fld.on('dblclick', (e) => {
			//--
			if(!!$(e.currentTarget).prop('readonly')) {
				return;
			} //end if
			//--
			$(e.currentTarget).val('');
			//--
		}).on('blur', () => {
			//--
			if(!bttn) {
				setTimeout(() => { autoCompleteHide(); }, 500); // it may missbehave on select
			} //end if
			//--
		}).on('keydown', (evt) => {
			//--
			if(evt.keyCode != enter && evt.keyCode != arrow_down && evt.keyCode != arrow_up && evt.keyCode != tab && evt.keyCode != esc) {
				//--
				if(bttn === null) { // use timeout instead of button
					//--
					if(globalTimeout != null) {
						clearTimeout(globalTimeout);
					} //end if
					//--
					globalTimeout = setTimeout(() => { globalTimeout = null; autoCompleteAction($fld, y_type, y_size, y_res_url, min_term_len, evcode); }, 500);
					//--
				} //end if
				//--
			} else {
				//--
				evt.preventDefault();
				//--
			} //end if
			//--
			if((evt.keyCode == enter) || evt.keyCode == arrow_down) {
				autoCompleteAction($fld, y_type, y_size, y_res_url, min_term_len, evcode);
			} //end if
			//--
			return (evt.keyCode != enter);
			//--
		});
		//--
		return $fld;
		//--
	}; //END
	_C$.bindToInput = bindToInput; // export

	const handleSelection = function(y_type, y_fld, id, value, label, data, evcode) {
		//--
		// for evcode the selected items structure is: id (id to display, can be empty, is optional), value (id to select), label (extra description), data (optional, can be a json to be used with JSON.parse(data) to pass extra properties)
		//--
		const _m$ = 'handleSelection';
		//--
		let $fld;
		if(typeof(y_fld) === 'string') {
			$fld = $('#' + y_fld);
		} else if(!!y_fld && typeof(y_fld) === 'object') {
			$fld = y_fld;
			y_fld = null;
		} else {
			_p$.error(_N$, _m$, 'Field must be string or object');
			return;
		} //end if else
		//-- can be: 'multilist' | 'single' | '' (if empty will not handle input field value, will let that to do programaticaly)
		if(y_type === 'multilist') {
			$fld.val(_Utils$.addToList(value, $fld.val(), ','));
		} else if(y_type === 'single') {
			$fld.val(value);
		} //end if else
		//--
		_Utils$.evalJsFxCode( // EV.CTX
			_N$ + '.handleSelection',
			(typeof(evcode) === 'function' ?
				() => {
					'use strict'; // req. strict mode for security !
					(evcode)(id, value, label, data, $fld);
				} :
				() => {
					'use strict'; // req. strict mode for security !
					!! evcode ? eval(evcode) : null // already is sandboxed in a method to avoid code errors if using return ; need to be evaluated in this context because of parameters access: id, value, label, data
				}
			)
		);
		//--
		setTimeout(() => { autoCompleteHide(); }, 100);
		//--
	}; //END
	_C$.handleSelection = handleSelection; // export

	//== PRIVATES

	const autoCompleteShow = function($fld, size, html) {
		//--
		let marginLeft = 0;
		if((size == undefined) || (!size)) { // undefined tests also for null
			size = 'auto';
		} else {
			size = _Utils$.format_number_int(size, false);
			if(size < 50) {
				size = 50;
			} else if(size > 920) {
				size = 920;
			} //end if
			marginLeft = size;
			size = String(size) + 'px';
		} //end if else
		//--
		const offset = $fld.offset();
		const width = $fld.width();
		if(marginLeft > width) {
			marginLeft = _Utils$.format_number_int((marginLeft - width) / 2, false); // center
		} else {
			marginLeft = 0;
		} //end if
		$('#' + classWidget).css({
			'position': 'fixed',
			'top': (_Utils$.format_number_int(offset.top - $(window).scrollTop()) + $fld.outerHeight()) + 'px', // + 1px ?
			'left': _Utils$.format_number_int(offset.left - marginLeft - $(window).scrollLeft()) + 'px',
			'width': size,
			'min-width': '25px',
			'max-width': '920px',
			'height': 'auto',
			'min-height': '25px',
			'max-height': '225px',
			'overflow': 'auto',
			'z-index': 8877,
			'text-align': 'left'
		}).show().attr(attrStatus, 'opened').empty().html(html);
		//--
	}; //END

	const autoCompleteHide = () => {
		//--
		$('#' + classWidget).css({
			'position': 'fixed',
			'top': '-50px',
			'left': '-50px',
			'width': '1px',
			'height': '1px',
			'z-index': 1
		}).empty().html('').attr(attrStatus, 'closed').hide();
		//--
	}; //END

	const autoCompleteAction = function($fld, y_type, y_size, y_res_url, min_term_len, evcode) {
		//--
		const typedTxt = _Utils$.stringPureVal(_Utils$.arrayGetLast(_Utils$.stringSplitbyComma(_Utils$.stringPureVal($fld.val(), true))), true);
		if(typedTxt.length < min_term_len) {
			return;
		} //end if
		//--
		const theID = _Utils$.stringPureVal($fld.attr('id'), true);
		if(theID === '') {
			return;
		} //end if
		//--
		const table_code_start = '<table>';
		const table_code_end = '</table>';
		//--
		autoCompleteShow($fld, y_size, '<div><center><img width="16" height="16" src="' + _Utils$.escape_html(imgLoader) + '"></center></div>');
		//--
		const ajaxError = (reqObj, textStatus, errMessage) => {
			//--
			autoCompleteShow($fld, y_size, '<div style="color:#FF3300; padding:4px;"><b>' + 'HTTP Status: ' + _Utils$.escape_html(reqObj.statusMessage ? reqObj.statusMessage : (reqObj.status + ' ' + reqObj.statusText)) + '</b><br>' + 'ERROR: ' + _Utils$.nl2br(_Utils$.escape_html(String(errMessage))) + '</div>');
			//--
		};
		const ajaxSuccess = (answer) => { // expects: Array or String with Error Message or No Matching Results
			//--
			let el = 0;
			let theHtml = '';
			//--
			if(answer instanceof Array) {
				//--
				let extcols = 1;
				for(let i=0; i<answer.length; i++) {
					if(answer[i].label instanceof Array) {
						extcols = Math.max(extcols, answer[i].label.length);
					} //end if
				} //end for
				let cols = 0;
				//--
				for(let i=0; i<answer.length; i++) {
					//--
					theHtml += '<tr valign="top" onclick="' + _Utils$.escape_html(String(_N$)) + '.handleSelection(\'' + _Utils$.escape_js(String(y_type)) + '\', \'' + _Utils$.escape_js(String(theID)) + '\', \'' + _Utils$.escape_js(String(answer[i].id)) + '\', \'' + _Utils$.escape_js(String(answer[i].value)) + '\', \'' + _Utils$.escape_js(typeof(answer[i].label) == 'string' ? String(answer[i].label) : JSON.stringify(answer[i].label)) + '\', \'' + _Utils$.escape_js(JSON.stringify(answer[i].data)) + '\', ';
					if(typeof(evcode) === 'function') {
						theHtml += String(evcode); // cast function to string !
					} else {
						theHtml += '\'' + _Utils$.escape_js(evcode) + '\'';
					} //end if else
					theHtml += ');" title="' + _Utils$.escape_html(el+1) + '">';
					//--
					theHtml += '<th>';
					theHtml += _Utils$.escape_html(answer[i].id);
					theHtml += '</th>';
					//--
					if(answer[i].label instanceof Array) {
						cols = answer[i].label.length;
						for(let j=0; j<cols; j++) {
							if(answer[i].label[j].hasOwnProperty('text')) {
								let cssStyles = '';
								if(answer[i].label[j]['color'] === true) {
									cssStyles = 'class="hilite"';
								} else if(_Utils$.isHexColor(answer[i].label[j]['color'])) {
									cssStyles = 'style="color:' + _Utils$.escape_html(answer[i].label[j]['color']) + '!important;"';
								} //end if
								theHtml += '<td' + ((cssStyles !== '') ? ' ' + cssStyles : '') + '>' + _Utils$.escape_html(answer[i].label[j]['text']) + '</td>';
							} else {
								theHtml += '<td>' + _Utils$.escape_html(answer[i].label[j]) + '</td>';
							} //end if else
						} //end for
					} else {
						cols = 1;
						theHtml += '<td>' + _Utils$.escape_html(answer[i].label) + '</td>';
					} //end if else
					//--
					if(cols < extcols) { // fix
						for(let k=0; k<(extcols - cols); k++) {
							theHtml += '<td>&nbsp;</td>';
						} //end for
					} //end if
					//--
					theHtml += '</tr>';
					//--
					el++;
					//--
				} //end for
				//--
			} //end if
			//-- set div content
			if(el > 0) {
				autoCompleteShow($fld, y_size, table_code_start + theHtml + table_code_end);
			} else {
				autoCompleteShow($fld, y_size, '<center>[ ' + _Utils$.escape_html(((typeof(answer) === 'string') && !!answer) ? answer : String(translations.noMatchingResults)) + ' ]</center>');
			} //end if
			//-- cleanup
			el = 0;
			theHtml = '';
			//--
		};
		//--
		const url = _Utils$.url_add_suffix(y_res_url, _Utils$.escape_url(typedTxt));
		const method = 'GET'; // it works with mixing GET/POST as POST
		//--
		setTimeout(() => {
			//--
			const ajaxOpts = {
				url: url,
				type: method,
				headers: null,
				data: null,
				dataType: 'json',
			};
			//--
			const ajax = $.fetch(ajaxOpts); // esQuery / jQuery
		//	const ajax = $.ajax(ajaxOpts); // esQuery / jQuery
		//	const ajax = _Dom$.fAjax(ajaxOpts); // esQuery
		//	const ajax = _Dom$.xAjax(ajaxOpts); // esQuery
			//--
			ajax.done(ajaxSuccess).fail(ajaxError); // esQuery | jQuery
			//--
		}, 225);
		//--
	}; //END

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

	//================================== # [DOM REGISTERS]

	$(document).ready(() => {
		//-- requires: autocomplete.css
		$('body').append('<div id="' + _Utils$.escape_html(classWidget) + '" data-info-smartframework="SmartFramework.Js.AutoComplete: ' + _Utils$.escape_html(VER) + '"></div>');
		//--
		autoCompleteHide();
		//--
	}); // end on document ready

	//==================================

}}; //END CLASS

window.smartJ$UiAComplete = smartJ$UiAComplete; // global export

//==================================================================
//==================================================================

// #END
