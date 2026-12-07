
// AppJs Local Functions
// (c) 2008-present unix-world.org
// License: BSD
// v.20261110

// DEPENDS: smartJ$Utils, smartJ$Date, smartJ$CryptoHash, smartJ$CipherCrypto, smartJ$Dom | jQuery
// DEPENDS-UI: smartJ$UiAlertable (alert / confirm) ; smartJ$UiNotify (growl)

//==================================================================
//==================================================================

const AppJs = new class{constructor(){ // STATIC CLASS, ES6
	'use strict';
	const _N$ = 'AppJs';
	const VER = '20261110';

	// :: static
	const _C$ = this;

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Date$ = smartJ$Date;
	const _Crypto$Hash = smartJ$CryptoHash;
	const _Crypto$Cipher = smartJ$CipherCrypto;
	const _Dom$ = smartJ$Dom;
	const $ = _Dom$.$;
//	const $ = jQuery;


	//--
	const cssTitleAlertable 	= 'text-align:right!important; font-size:1.25rem!important; font-weight:normal!important; padding-top:2px; padding-bottom:2px; padding-left:7px; padding-right:7px; padding-top:7px;';
	const cssMessageAlertable 	= 'font-size:1rem; font-weight:normal!important'; // don't make it important, it may contain sub-html and must preserve styles
	//--
	let objRefWinPopup = null;
	//--


	const getCrrRfcDateTime = () => String(_Date$.getIsoDate(new Date(), true, true)); //END
	_C$.getCrrRfcDateTime = getCrrRfcDateTime;


	const getCrrIsoDateTime = () => String(_Date$.getIsoDate(new Date(), true)); //END
	_C$.getCrrIsoDateTime = getCrrIsoDateTime;


	const createUUID = (seed) => {
		//--
		seed = _Utils$.stringPureVal(seed);
		if(_Utils$.stringTrim(seed) === '') {
			_p$.error(_N$, 'getUUID', 'The seed is empty');
			return '';
		} //end if
		//--
		return String(_Crypto$Hash.crc32b(_Utils$.uuid() + '#' + seed)).toUpperCase();
		//--
	}; //END
	_C$.createUUID = createUUID;


	const displayAlertDialog = (y_message, evcode=null, y_title='', y_width=null, y_height=null) => {
		//--
		y_message = _Utils$.stringPureVal(y_message, true);
		y_title = _Utils$.stringPureVal(y_title, true);
		//--
		const theW = ((y_width && (y_width >= 200) && (y_width <= 1080)) ? y_width : 550);
		const theH = ((y_height && (y_height >= 150) && (y_height <= 720)) ? y_height : 300);
		const theT = String((y_title !== '') ? '<div style="' + _Utils$.escape_html(cssTitleAlertable) + '">' + y_title + '</div>' : '');
		const theM = '<div style="' + _Utils$.escape_html(cssMessageAlertable) + '">' + y_message + '</div>';
		//--
		smartJ$UiAlertable.alert(theM, evcode, theT, theW, theH); // EV.NOCTX
		//--
	}; //END
	_C$.displayAlertDialog = displayAlertDialog;


	const displayConfirmDialog = (y_message, evcode=null, y_title='', y_width=null, y_height=null) => {
		//--
		y_message = _Utils$.stringPureVal(y_message, true);
		y_title = _Utils$.stringPureVal(y_title, true);
		//--
		const theW = ((y_width && (y_width >= 200) && (y_width <= 1080)) ? y_width : 550);
		const theH = ((y_height && (y_height >= 150) && (y_height <= 720)) ? y_height : 300);
		const theT = String((y_title !== '') ? '<div style="' + _Utils$.escape_html(cssTitleAlertable) + '">' + y_title + '</div>' : '');
		const theM = '<div style="' + _Utils$.escape_html(cssMessageAlertable) + '">' + y_message + '</div>';
		//--
		smartJ$UiAlertable.confirm(theM, evcode, theT, theW, theH); // EV.NOCTX
		//--
	}; //END
	_C$.displayConfirmDialog = displayConfirmDialog;


	const removeAllGrowls = () => {
		try {
			smartJ$UiNotify.clear();
		} catch(err) {
			_p$.error(_N$, 'removeAllGrowls', 'ERR:', err);
		} //end try catch
	}; //END
	_C$.removeAllGrowls = removeAllGrowls;


	const displayGrowl = function(title, html, time=0, sticky=false, css_class=null, options=null, isTitleHtml=false) {
		//--
		title = _Utils$.stringPureVal(title); // do not trim, needed for NL2BR
		if(isTitleHtml === true) {
			// let as it is, it is supposed to be valid HTML
		} else {
			title = _Utils$.nl2br(_Utils$.escape_html(title)); // escape, it is plain text + NL2BR
		} //end if
		//--
		html = _Utils$.stringPureVal(html, true);
		//--
		time = _Utils$.format_number_int(time, false);
		if(time < 0) {
			time = 0;
		} else if(time > 60000) {
			time = 60000;
		} //end if
		//--
		css_class = _Utils$.stringPureVal(css_class, true); // cast to string, trim
		if(css_class === 'undefined') {
			css_class = '';
		} //end if
		//--
		let growl_before_open = null;
		let growl_after_open = null;
		let growl_before_close = null;
		let growl_after_close = null;
		if(options) {
			if(options.hasOwnProperty('before_open')) {
				growl_before_open = options.before_open;
			} //end if
			if(options.hasOwnProperty('after_open')) {
				growl_after_open = options.after_open;
			} //end if
			if(options.hasOwnProperty('before_close')) {
				growl_before_close = options.before_close;
			} //end if
			if(options.hasOwnProperty('after_close')) {
				growl_after_close = options.after_close;
			} //end if
		} //end if
		//--
		try {
			smartJ$UiNotify.notify({ // no need to translate the css class, will auto translate it
				appearanceClass: String(css_class),
				title: String(title),
				message: String(html),
				onBeforeVisible: growl_before_open,
				onVisible: growl_after_open,
				onBeforeHidden: growl_before_close,
				onHidden: growl_after_close,
				timeOut: (sticky ? 0 : time),
				progressBar: true,
				newestOnTop: false, // if true will flicker with many growls
			});
		} catch(err) {
			_p$.error(_N$, 'displayGrowl', 'ERR:', err);
		} //end try catch
		//--
	};
	_C$.displayGrowl = displayGrowl;


	const AjaxRequestByURL = function(y_url, y_method, y_data_type, y_data_arr_or_serialized=null, y_is_multipart=false) {
		//--
		const _m$ = 'AjaxRequestByURL';
		//--
		y_url = _Utils$.stringPureVal(y_url, true);
		if((y_url === '') || (y_url === '#')) {
			_p$.error(_N$, _m$, 'ERR: URL is Empty');
			return null;
		} //end if
		//--
		const origMethod = y_method;
		y_method = _Utils$.httpValidMethod(y_method);
		if(!y_method) {
			_p$.error(_N$, _m$, 'ERR: Invalid Method:', origMethod);
			return null;
		} //end if
		//--
		y_data_type = _Utils$.stringPureVal(y_data_type, true).toLowerCase();
		switch(y_data_type) {
			case 'json':
			case 'html':
			case 'text':
				break;
			default:
				_p$.error(_N$, _m$, 'ERR: Invalid DataType:', y_data_type);
				return null;
		} //end switch
		//--
		let ajxOpts = {
			async: 			true,
			timeout: 		0,
			cache: 			false,
			type: 			String(y_method),
			url: 			String(y_url),
			data: 			y_data_arr_or_serialized,
			dataType: 		String(y_data_type),
		};
		if(y_is_multipart === true) {
			ajxOpts.contentType = false;
			ajxOpts.processData = false;
		} //end if
		//--
		return $.ajax(ajxOpts);
		//--
	}; //END
	_C$.AjaxRequestByURL = AjaxRequestByURL;


	const AjaxRequestByTheForm = function(the_form_id, url) {
		//--
		const _m$ = 'AjaxRequestByTheForm';
		//--
		url = _Utils$.stringPureVal(url, true);
		if((url === '') || (url === '#')) {
			_p$.error(_N$, _m$, 'ERR: URL is Empty');
			return null;
		} //end if
		//--
		the_form_id = _Utils$.stringPureVal(the_form_id, true);
		if(the_form_id === '') {
			_p$.error(_N$, _m$, 'ERR: Form ID is Empty');
			return null;
		} //end if
		//--
		const $form = $('form#' + the_form_id);
		if(typeof($form.get(0)) === 'undefined') {
			_p$.error(_N$, _m$, 'ERR: FormID:', the_form_id, 'was not found');
			return null;
		} //end if
		//--
		let ajax = null;
		let data = null;
		const fMethod = _Utils$.stringPureVal($form.attr('method'), true);
		const fEncType = _Utils$.stringPureVal($form.attr('enctype'), true);
		let isMultipart = false;
		if((fMethod.toLowerCase() === 'post') && (fEncType.toLowerCase() === 'multipart/form-data')) {
			const haveFiles = $form.find('input[type="file"]');
			if(!!haveFiles) {
				if(!!haveFiles.get(0)) {
					isMultipart = true; // have files
				} //end if
			} //end if
		} //end if
		if(isMultipart === true) {
			data = new FormData($form.get(0));
			ajax = AjaxRequestByURL(url, 'POST', 'json', data, true);
		} else {
			data = $form.serialize(); // no files detected use serialize
			ajax = AjaxRequestByURL(url, 'POST', 'json', data);
		} //end if else
		//--
		return ajax;
		//--
	}; //END
	_C$.AjaxRequestByTheForm = AjaxRequestByTheForm;


	const SubmitTheFormByAjax = function(the_form_id, url, evcode=null, everrcode=null, evfailcode=null) {
		//--
		const _m$ = 'SubmitTheFormByAjax';
		//--
		const ajax = AjaxRequestByTheForm(the_form_id, url);
		if(ajax === null) {
			_p$.error(_N$, _m$, 'ERR: Null XHR Object !');
			displayGrowl('Form POST ERROR', '<h3>XHR Object is NULL ! See the javascript console for more details ...</h3>', 0, true, 'fatal');
			return;
		} //end if
		//--
		ajax.done((msg) => {
			if((typeof(msg) === 'object') && (msg.hasOwnProperty('completed')) && (msg.completed === 'DONE') && (msg.hasOwnProperty('status')) && (msg.status !== null) && (msg.hasOwnProperty('title')) && (msg.title !== null) && (msg.hasOwnProperty('message')) && (msg.message !== null)) {
				msg.status = _Utils$.stringPureVal(msg.status, true).toUpperCase();
				if(msg.status === 'OK') {
					_Utils$.evalJsFxCode(
						_m$ + ' (1)',
						(typeof(evcode) === 'function' ?
							() => {
								'use strict';
								(evcode)(the_form_id, url, msg);
							} :
							() => {
								'use strict';
								!! evcode ? eval(evcode) : null
							}
						)
					);
					displayGrowl(_Utils$.escape_html(msg.title), '<h5>' + _Utils$.nl2br(_Utils$.escape_html(msg.message)) + '</h5>', 2500, false, 'success');
				} else {
					let growlClass = ''; // UNKNOWN
					switch(msg.status) {
						case 'INFO':
							growlClass = 'info';
							break;
						case 'HINT':
							growlClass = 'hint';
							break;
						case 'NOTICE':
							growlClass = 'notice';
							break;
						case 'WARN':
						case 'WARNING':
							growlClass = 'warning';
							break;
						case 'ERR':
						case 'ERROR':
							growlClass = 'error';
							break;
						case 'FAIL':
						case 'FAILED':
							growlClass = 'fail';
							break;
					} //end switch
					_Utils$.evalJsFxCode(
						_m$ + ' (2)',
						(typeof(everrcode) === 'function' ?
							() => {
								'use strict';
								(everrcode)(the_form_id, url, msg);
							} :
							() => {
								'use strict';
								!! everrcode ? eval(everrcode) : null
							}
						)
					);
					displayGrowl('FAIL # ' + _Utils$.escape_html(msg.title), '<h5>' + _Utils$.nl2br(_Utils$.escape_html(msg.message)) + '</h5>', 0, true, growlClass);
				} //end if else
			} else {
				_p$.warn(_N$, _m$, 'ERR: Invalid Data Object Format');
				displayGrowl('Form POST ERROR', '<h3>Invalid Form Submit Response: Unexpected Data Object Format</h3>', 0, true, 'fail');
				_Utils$.evalJsFxCode(
					_m$ + ' (3)',
					(typeof(evfailcode) === 'function' ?
						() => {
							'use strict';
							(evfailcode)(the_form_id, url, msg);
						} :
						() => {
							'use strict';
							!! evfailcode ? eval(evfailcode) : null
						}
					)
				);
			} //end if else
		}).fail((msg) => {
			displayAlertDialog(
				'<h4>HTTP&nbsp;Status: ' + _Utils$.escape_html(msg.status) + '</h4><br>' + '\n' + '<h5>XHR Server Response NOT Validated ...</h5><h6>' + ((msg.status == 401) ? 'If the auth credentials are valid and still getting this message do a full page refresh in the browser and try again, it could be a re-auth issue !<br>Status: `' : (msg.statusText ? _Utils$.escape_html(msg.statusText) : 'Unknown')) + '`</h6>',
				(typeof(evfailcode) === 'function' ?
					() => {
						'use strict';
						(evfailcode)(the_form_id, url, msg);
					} :
					() => {
						'use strict';
						!! evfailcode ? eval(evfailcode) : null
					}
				),
				'FAIL'
			);
		});
		//--
	}; //END
	_C$.SubmitTheFormByAjax = SubmitTheFormByAjax;


	const SubmitAjaxRequest = function(url, data=null, evcode=null, everrcode=null, evfailcode=null) {
		//--
		const _m$ = 'SubmitAjaxRequest';
		//--
		const ajax = AjaxRequestByURL(url, 'POST', 'json', data);
		if(ajax === null) {
			_p$.error(_N$, _m$, 'ERR: Null XHR Object !');
			displayGrowl('Submit ERROR', '<h3>XHR Object is NULL ! See the javascript console for more details ...</h3>', 0, true, 'fatal');
			return;
		} //end if
		//--
		ajax.done((msg) => {
			if((typeof(msg) === 'object') && (msg.hasOwnProperty('completed')) && (msg.completed === 'DONE') && (msg.hasOwnProperty('status')) && (msg.status !== null) && (msg.hasOwnProperty('title')) && (msg.title !== null) && (msg.hasOwnProperty('message')) && (msg.message !== null)) {
				msg.status = _Utils$.stringPureVal(msg.status, true).toUpperCase();
				if(msg.status === 'OK') {
					_Utils$.evalJsFxCode(
						_m$ + ' (1)',
						(typeof(evcode) === 'function' ?
							() => {
								'use strict';
								(evcode)(null, url, msg);
							} :
							() => {
								'use strict';
								!! evcode ? eval(evcode) : null
							}
						)
					);
					displayGrowl(_Utils$.escape_html(msg.title), '<h5>' + _Utils$.nl2br(_Utils$.escape_html(msg.message)) + '</h5>', 2500, false, 'success');
				} else {
					let growlClass = ''; // UNKNOWN
					switch(msg.status) {
						case 'INFO':
							growlClass = 'info';
							break;
						case 'HINT':
							growlClass = 'hint';
							break;
						case 'NOTICE':
							growlClass = 'notice';
							break;
						case 'WARN':
						case 'WARNING':
							growlClass = 'warning';
							break;
						case 'ERR':
						case 'ERROR':
							growlClass = 'error';
							break;
						case 'FAIL':
						case 'FAILED':
							growlClass = 'fail';
							break;
					} //end switch
					_Utils$.evalJsFxCode(
						_m$ + ' (2)',
						(typeof(everrcode) === 'function' ?
							() => {
								'use strict';
								(everrcode)(null, url, msg);
							} :
							() => {
								'use strict';
								!! everrcode ? eval(everrcode) : null
							}
						)
					);
					displayGrowl('FAIL # ' + _Utils$.escape_html(msg.title), '<h5>' + _Utils$.nl2br(_Utils$.escape_html(msg.message)) + '</h5>', 0, true, growlClass);
				} //end if else
			} else {
				_p$.warn(_N$, _m$, 'ERR: Invalid Data Object Format');
				displayGrowl('POST ERROR', '<h3>Invalid Submit Response: Unexpected Data Object Format</h3>', 0, true, 'fail');
				_Utils$.evalJsFxCode(
					_m$ + ' (3)',
					(typeof(evfailcode) === 'function' ?
						() => {
							'use strict';
							(evfailcode)(null, url, msg);
						} :
						() => {
							'use strict';
							!! evfailcode ? eval(evfailcode) : null
						}
					)
				);
			} //end if else
		}).fail((msg) => {
			displayAlertDialog(
				'<h4>HTTP&nbsp;Status: ' + _Utils$.escape_html(msg.status) + '</h4><br>' + '\n' + '<h5>XHR Server Response NOT Validated ...</h5><h6>' + ((msg.status == 401) ? 'If the auth credentials are valid and still getting this message do a full page refresh in the browser and try again, it could be a re-auth issue !<br>Status: `' : (msg.statusText ? _Utils$.escape_html(msg.statusText) : 'Unknown')) + '`</h6>',
				(typeof(evfailcode) === 'function' ?
					() => {
						'use strict';
						(evfailcode)(null, url, msg);
					} :
					() => {
						'use strict';
						!! evfailcode ? eval(evfailcode) : null
					}
				),
				'FAIL'
			);
		});
		//--
	}; //END
	_C$.SubmitAjaxRequest = SubmitAjaxRequest;


	const selectAllCheckBoxes = (name) => {
		//--
		name = _Utils$.stringPureVal(name, true);
		if(name === '') {
			_p$.warn(_N$, 'selectCheckBoxes', 'Empty Selector Name');
			return false;
		} //end if
		//--
		let numSelected = 0;
		$('input[type="checkbox"]').each((idx, el) => {
			const $el = $(el);
			const elName = _Utils$.stringPureVal($el.attr('name'), true);
			if(elName === name) {
				const isSelected = !! $el.prop('checked');
				if(isSelected !== true) {
					numSelected++;
				} //end if
				$el.prop('checked', ! isSelected);
			} //end if
		});
		//--
		return !! numSelected;
		//--
	}; //END
	_C$.selectAllCheckBoxes = selectAllCheckBoxes;


	const getSelectedCheckBoxesValues = (name) => {
		//--
		const arr = [];
		//--
		name = _Utils$.stringPureVal(name, true);
		if(name == '') {
			_p$.warn(_N$, 'getSelectedCheckBoxesValues', 'Empty Selector Name');
			return arr;
		} //end if
		//--
		$('input[type="checkbox"]').each((idx, el) => {
			const $el = $(el);
			const elName = _Utils$.stringPureVal($el.attr('name'), true);
			if(elName === name) {
				if(!!$el.prop('checked')) {
					const theVal = _Utils$.stringPureVal($el.val(), true);
					if(theVal !== '') {
						arr.push(theVal);
					} //end if
				} //end if
			} //end if
		});
		//--
		return arr;
		//--
	}; //END
	_C$.getSelectedCheckBoxesValues = getSelectedCheckBoxesValues;


	const popUpWnd = function(strUrl, strTarget) {
		//--
		const _m$ = 'popUpWnd';
		//--
		strUrl = _Utils$.stringPureVal(strUrl); // cast to string, trim
		strTarget = _Utils$.stringPureVal(strTarget); // cast to string, trim
		//--
		let the_screen_width = 0;
		try { // try to center
			the_screen_width = _Utils$.format_number_int(parseInt(screen.width));
		} catch(e){} //end try catch
		if(the_screen_width <= 0) {
			the_screen_width = 920;
		} //end if
		//--
		let the_screen_height = 0;
		try { // try to center
			the_screen_height = _Utils$.format_number_int(parseInt(screen.height));
		} catch(e){} //end try catch
		if(the_screen_height <= 0) {
			the_screen_height = 700;
		} //end if
		//--
		let windowWidth = _Utils$.format_number_int(Math.round(the_screen_width * 0.90));
		let windowHeight = _Utils$.format_number_int(Math.round(the_screen_height * 0.80)); // on height there are menus or others
		//--
		if(windowWidth < 200) {
			windowWidth = 200;
		} //end if
		if(windowHeight < 100) {
			windowHeight = 100;
		} //end if
		//--
		let windowTop = 50;
		let windowLeft = _Utils$.format_number_int(Math.round((the_screen_width / 2) - (windowWidth / 2)));
		if(windowLeft < 10) {
			windowLeft = 10;
		} //end if
		//--
		try {
			if(objRefWinPopup) {
				setTimeout(() => {
					objRefWinPopup.focus(); // pre-focus if opened, with try/catch in windowFocus
				}, 100);
			} //end if
		} catch(err){}
		try {
			objRefWinPopup = window.open(String(strUrl), strTarget, 'top=' + windowTop + ',left=' + windowLeft + ',width=' + windowWidth + ',height=' + windowHeight + ',toolbar=0,scrollbars=1,resizable=1'); // most of modern browsers do no more support display toolbar on popUp
		} catch(err){
			_p$.error(_N$, _m$, 'ERROR raising a new PopUp Window:', err);
		} //end try catch
		if(objRefWinPopup) {
			try {
				setTimeout(() => { // fix: execute with timeout fixes a warning in Firefox: 'Opening multiple popups was blocked due to lack of user activation.'
					objRefWinPopup.focus(); // post-focus, with try/catch in windowFocus
				}, 200);
			} catch(err){}
		} //end if
		//--
	}; //END
	_C$.popUpWnd = popUpWnd;


	_C$.isFiniteNumber = _Utils$.isFiniteNumber;
	_C$.stringPureVal = _Utils$.stringPureVal;
	_C$.stringTrim = _Utils$.stringTrim;

	_C$.format_number_float = _Utils$.format_number_float;
	_C$.format_number_int = _Utils$.format_number_int;
	_C$.format_number_dec = _Utils$.format_number_dec;

	_C$.escape_css = _Utils$.escape_css;
	_C$.escape_html = _Utils$.escape_html;
	_C$.escape_js = _Utils$.escape_js;
	_C$.escape_url = _Utils$.escape_url;

	_C$.create_slug = _Utils$.create_slug;
	_C$.create_htmid = _Utils$.create_htmid;
	_C$.create_jsvar = _Utils$.create_jsvar;

	_C$.preg_quote = _Utils$.preg_quote;
	_C$.nl2br = _Utils$.nl2br;
	_C$.url_add_suffix = _Utils$.url_add_suffix;
	_C$.renderMarkersTpl = _Utils$.renderMarkersTpl;

	_C$.b64enc = _Utils$.b64Enc;
	_C$.b64dec = _Utils$.b64Dec;

	_C$.crc32b 	= _Crypto$Hash.crc32b;
	_C$.md5 	= _Crypto$Hash.md5;
	_C$.sha1 	= _Crypto$Hash.sha1;
	_C$.sha224 	= _Crypto$Hash.sha224;
	_C$.sha256 	= _Crypto$Hash.sha256;
	_C$.sha384 	= _Crypto$Hash.sha384;
	_C$.sha512 	= _Crypto$Hash.sha512;
	_C$.sh3a224 = _Crypto$Hash.sh3a224;
	_C$.sh3a256 = _Crypto$Hash.sh3a256;
	_C$.sh3a384 = _Crypto$Hash.sh3a384;
	_C$.sh3a512 = _Crypto$Hash.sh3a512;
	_C$.hmac 	= _Crypto$Hash.hmac;
	_C$.pbkdf2 	= _Crypto$Hash.pbkdf2;

	_C$.bfEnc = _Crypto$Cipher.bfEnc;
	_C$.bfDec = _Crypto$Cipher.bfDec;
	_C$.tfEnc = _Crypto$Cipher.tfEnc;
	_C$.tfDec = _Crypto$Cipher.tfDec;

	_C$.$ = $;

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #


}}; //END CLASS

window.AppJs = AppJs; // export AppJs

window.$ = smartJ$Dom.$; // export $

//==================================================================
//==================================================================

// #END
