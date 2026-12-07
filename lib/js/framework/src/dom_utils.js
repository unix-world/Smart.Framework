
// [LIB - Smart.Framework / JS / DOM Utils]
// (c) 2006-present unix-world.org - all rights reserved
// r.8.7 / smart.framework.v.8.7

// DEPENDS: smartJ$Utils

//==================================================================
//==================================================================

//================== [ES6]

/**
 * CLASS :: Smart DomUtils - esQuery (ES6)
 *
 * @package Sf.Javascript:Dom
 *
 * @requires		smartJ$Utils
 *
 * @desc The JavaScript class provides methods to simplify the DOM Interraction and Ajax/Fetch Requests, featuring an ES6 replacement for jQuery (87% of features implemented).
 * @author unix-world.org
 * @license BSD
 * @file dom_utils.js
 * @version 20261207
 * @class smartJ$Dom
 * @static
 * @frozen
 *
 */
const smartJ$Dom = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$Dom';
	const VER = '20261207';
	const NAME = 'esQuery';

	// :: static
	const _C$ = this; // self referencing

	const _w$ = (typeof(window) !== 'undefined') ? window : null;
	const _n$ = (typeof(navigator) !== 'undefined') ? navigator : null;

	const _p$ = console;

	const _Utils$ = smartJ$Utils;

	const _Option$ = ((typeof(smartJ$Options) !== 'undefined') && smartJ$Options && (typeof(smartJ$Options) === 'object') && (smartJ$Options.Dom != undefined) && (typeof(smartJ$Options.Dom) === 'object')) ? smartJ$Options.Dom : null;

	const param_useJQuery = (_Option$ && (_Option$.UseJQuery === true) && (typeof(jQuery) !== 'undefined')) ? true : false;
//	const param_useJQuery = true;

	const dEBUG = false;

	//==

	const regexValidHttpHeaderKeyName = RegExp(/^[0-9a-zA-Z\-]+$/); // perhaps number should not be allowed here, but anyway ...

	const regexValidHtmlAttribute = RegExp(/^[a-z\-]+$/);
	const regexValidHtmlProperty = RegExp(/^[a-zA-Z]+$/);
	const regexValidHtmlCssProp = RegExp(/^[a-zA-Z\-]+$/);
	const regexValidHtmlCssClass = RegExp(/^[_0-9a-zA-Z\-]+$/);

	//==

	const translations = {
		ajaxObjIvOrNull: 	'Ajax Object is Null or Invalid',
		ajaxMTypeNull: 		'Ajax Method Type is Null',
		ajaxDTypeNull: 		'Ajax Data Type is Null',
		ajaxFxOkInvalid: 	'Ajax Success Callback is not a function',
		ajaxFxErrInvalid: 	'Ajax Error Callback is not a function',
		ajaxErrFxDispatch: 	'Ajax Dispatch Callback is not a function',
		ajaxErrDispatched: 	'Ajax Call Already Dispatched',
		ajaxInvalidResp: 	'Invalid Response from Server',
		ajaxInvalidData: 	'Data Dispatch Failed | Null / Invalid Data',
	};

	//==

	const HTTP_NO_BODY_METHODS = [ // these http methods does not accept a body
		'GET',
		'OPTIONS',
		'HEAD',
	];
	_C$.HTTP_NO_BODY_METHODS = HTTP_NO_BODY_METHODS; // export

	const HTTP_HEADER_KEY_X_REQUESTED_WITH = 'X-Requested-With'; // reserved for Ajax
	_C$.HTTP_HEADER_KEY_X_REQUESTED_WITH = HTTP_HEADER_KEY_X_REQUESTED_WITH; // export

	const HTTP_HEADER_KEY_AUTHORIZATION = 'Authorization';
	_C$.HTTP_HEADER_KEY_AUTHORIZATION = HTTP_HEADER_KEY_AUTHORIZATION; // export

	const HTTP_HEADER_KEY_ACCEPT = 'Accept';
	_C$.HTTP_HEADER_KEY_ACCEPT = HTTP_HEADER_KEY_ACCEPT; // export

	const HTTP_HEADER_VAL_REQUEST_ACCEPT = { // from jQuery ; usage: HTTP Request Headers `Accept`, for the Content expected to be served ; servers may or not fulfill this condition, it is optional
		'any': 		'*/*', // default
		'json': 	'application/json, text/json',
		'xml': 		'application/xml, text/xml',
		'text': 	'text/plain',
		'html': 	'text/html',
		'blob': 	'application/octet-stream',
	};
	_C$.HTTP_HEADER_VAL_REQUEST_ACCEPT = HTTP_HEADER_VAL_REQUEST_ACCEPT; // export

	const HTTP_HEADER_KEY_CONTENT_TYPE = 'Content-Type';
	_C$.HTTP_HEADER_KEY_CONTENT_TYPE = HTTP_HEADER_KEY_CONTENT_TYPE; // export

	const HTTP_HEADER_VAL_REQUEST_CONTENT_TYPE = { // usage: HTTP Request Headers `Content-Type`, for the Content being Sent
		'form': 	'application/x-www-form-urlencoded; charset=UTF-8', // POST ; default ; for use with forms that have no file uploads
		'mp-form': 	'multipart/form-data; boundary=', // POST ; should be used *only* with forms that upload file(s) ; this should not be used without appending the boundary, mandatory (easy way: use FormData and will auto-set this header ; programatic way: do it manually)
		'json': 	'application/json; charset=UTF-8', // PUT / PATCH
		'xml': 		'application/xml; charset=UTF-8', // PUT / PATCH
		'text': 	'text/plain; charset=UTF-8', // PUT / PATCH
	};
	_C$.HTTP_HEADER_VAL_REQUEST_CONTENT_TYPE = HTTP_HEADER_VAL_REQUEST_CONTENT_TYPE; // export

	//==

	const browser = {
		detected: false,
	};

	const getBrowserInfo = () => {
		//--
		if(browser.detected === true) {
			return browser;
		} //end if
		//--
		const uaMatch = (ua) => {
			ua = _Utils$.stringPureVal(ua).toLowerCase();
			const bwm = / (firefox)\//.exec(ua) || / (fxios)\//.exec(ua) || /(msie) ([\w.]+)/.exec(ua) || / (trident)\//.exec(ua) || / (edge)\//.exec(ua) || / (opr)\//.exec(ua) || / (opios)\//.exec(ua) || /(opera)(?:.*version|)[ \/]([\w.]+)/.exec(ua) || / (crios)\//.exec(ua) || /(chromium)[ \/]([\w.]+)/.exec(ua) || /(chrome)[ \/]([\w.]+)/.exec(ua) || /(webkit)[ \/]([\w.]+)/.exec(ua) || ua.indexOf('compatible') < 0 && /(mozilla)(?:.*? rv:([\w.]+)|)/.exec(ua) || [];
			return {
				browser: _Utils$.stringPureVal(bwm[1]),
				version: _Utils$.stringPureVal(bwm[2] || '0'),
			};
		};
		//--
		browser.detected = true;
		//--
		const bwm = uaMatch(navigator.userAgent);
		//--
		if(bwm.browser) {
			browser[bwm.browser] = true;
			browser.version = bwm.version;
		} //end if
		//-- fixes
		if((browser.trident) || (browser.edge)) {
			browser.msie = true;
		} //end if
		if((browser.opr) || (browser.opios)) {
			browser.opera = true;
		} //end if
		if((browser.crios) || (browser.chromium)) {
			browser.chrome = true;
		} //end if
		if(browser.fxios) {
			browser.firefox = true;
		} //end if
		if(browser.webkit) {
			browser.safari = true;
		} //end if else
		if((browser.chrome) || (browser.opera)) {
			browser.webkit = true;
		} //end if
		if(browser.firefox) {
			browser.firefox = true;
			browser.mozilla = true;
		} //end if
		//--
		return browser;
		//--
	};
	_C$.getBrowserInfo = getBrowserInfo; // export

	const cookiesEnabled = () => {
		//--
		if(_n$ && (_n$.cookieEnabled === true)) {
			return true;
		} //end if
		//--
		return false;
		//--
	}; //END
	_C$.cookiesEnabled = cookiesEnabled; // export

	const isMobileDevice = () => {
		//--
		if(_n$ && _w$ && (_w$.matchMedia('(pointer: coarse)').matches || (_n$.maxTouchPoints > 0))) {
			return true;
		} //end if
		//--
		return false;
		//--
	};
	_C$.isMobileDevice = isMobileDevice; // export

	const isTouchDevice = () => {
		//--
		if(_n$ && _w$ && ((_w$.ontouchstart !== undefined) || (_n$.maxTouchPoints > 0))) {
			return true;
		} //end if
		//--
		return false;
		//--
	};
	_C$.isTouchDevice = isTouchDevice; // export

	const isDomObject = (selector) => {
		//--
		if(!_Utils$.isRealObject(selector)) {
			return false;
		} //end if
		//--
	//	if(selector.nodeType > 0) {
		if(selector instanceof Window || selector instanceof Document || selector instanceof DocumentFragment || selector instanceof Element || selector instanceof Text) {
			return true;
		} //end if
		//--
		return false;
		//--
	};
	_C$.isDomObject = isDomObject; // export

	const isDomNodeList = (selector) => {
		//--
		if(!_Utils$.isRealObject(selector)) {
			return false;
		} //end if
		//--
		if(selector instanceof NodeList) {
			return true;
		} //end if
		//--
		return false;
		//--
	};
	_C$.isDomNodeList = isDomNodeList; // export

	const isDomElement = (element) => {
		//--
		if(!_Utils$.isRealObject(element)) {
			return false;
		} //end if
		//--
		if((element instanceof Element) && (element.nodeType > 0)) {
			return true;
		} //end if
		//--
		return false;
		//--
	};
	_C$.isDomElement = isDomElement; // export

	const createDomElementFromHtml = (content) => {
		//--
		content = _Utils$.stringPureVal(content); // do not trim
		//--
		let item = null;
		//--
		try {
			item = document.createRange().createContextualFragment(content);
		} catch(err) {
			item = null;
			_p$.warn(_N$, 'createDomElementFromHtml Failed:', err);
		} //end try catch
		//--
		return item;
		//--
	};
	_C$.createDomElementFromHtml = createDomElementFromHtml; // export

	const formDataToArray = (formData) => {
		//--
		const output = [];
		//--
		if(!(formData instanceof FormData)) {
			if(dEBUG) {
				_p$.warn(_N$, 'formDataToArray', 'Input must be an instance of FormData');
			} //end if
			return output;
		} //end if
		//--
	//	const arr = formData.entries().toArray(); // does not work in FFox128
		const arr = Array.from(formData.entries());
		for(let i=0; i<arr.length; i++) {
			output.push({
				name: _Utils$.stringPureVal(arr[i][0], true),
				value: _Utils$.stringPureVal(arr[i][1]), // DO NOT TRIM ! the value can be Blob if a file is attached
			});
		} //end for
		//--
		return output;
		//--
	};
	_C$.formDataToArray = formDataToArray; // export

	const serializeFormAsObjArray = (selector) => { // An ES6 version of the jQuery .serializeArray function # gist.github.com/magnetardev/d82e0502e08f2b936d9e24d97c0188ac
		//--
		// creates a JavaScript array of objects, ready to be encoded as a JSON string, similar with jQuery.serializeArray
		//--
		const _m$ = 'serializeFormAsObjArray';
		//--
		let output = [];
		//--
		let form = null;
		if(typeof(selector) === 'string') {
			selector = _Utils$.stringPureVal(selector, true);
			if(selector === '') {
				return output;
			} //end if
			try {
				form = document.querySelector(selector);
			} catch(err) {
				form = null;
				if(dEBUG) {
					_p$.warn(_N$, _m$, 'querySelector Failed:', err);
				} //end if
			} //end try catch
		} else if(isDomObject(selector)) {
			form = selector;
		} //end if else
		if(!form) {
			if(dEBUG) {
				_p$.warn(_N$, _m$, 'Form is Null');
			} //end if
			return output;
		} //end if
		//--
		output = formDataToArray(new FormData(form));
		//--
		/*
		[...form.querySelectorAll('input, textarea, select')].map((el) => {
			switch(el.localName) {
				case 'textarea':
				case 'input':
					if((el.getAttribute('type') === 'checkbox') || (el.getAttribute('type') === 'radio')) {
						if(el.checked) {
							output.push({
								name: el.getAttribute('name'),
								value: el.value,
							});
						} //end if
					} else {
						output.push({
							name: el.getAttribute('name'),
							value: el.value,
						});
					} //end if else
					break;
				case 'select':
					const val = [...el.querySelectorAll('option')].map((option) => {
						if(option.selected) {
							return option.value;
						} //end if
					}).filter((v) => {
						if(v) {
							return v;
						} //end if
					});
					output.push({
						name: el.getAttribute('name'),
						value: val,
					});
					break;
			} //end switch
		});
		*/
		//--
		return output;
		//--
	};
	_C$.serializeFormAsObjArray = serializeFormAsObjArray; // export

	const serializeParam = (a) => { // from jQuery (jQuery.param) ; serialize an array of form elements or a set of key/values into a query string
		//--
		if(a == null) { // use == NOT === ; also catch undefined
			return '';
		} //end if
		//--
		const s = [];
		//--
		const add = (key, valueOrFunction) => { // if value is a function, invoke it and use its return value
			const value = (typeof(valueOrFunction) === 'function') ? valueOrFunction() : valueOrFunction;
			key = encodeURIComponent(key);
			key = _Utils$.stringReplaceAll('%5B', '[', key);
			key = _Utils$.stringReplaceAll('%5D', ']', key);
			s[s.length] = key + '=' + encodeURIComponent((value == null) ? '' : value); // use == NOT ===
		};
		//--
		const toType = (obj) => {
			const class2type = {};
			const toString = class2type.toString;
			if(obj == null) { // use == NOT === ; also catch undefined
				return obj + '';
			} //end if
			return typeof(obj) === 'object' || typeof(obj) === 'function' ? class2type[toString.call(obj)] || 'object' : typeof(obj); // support: Android <=2.3 only (functionish RegExp)
		};
		//--
		const buildParams = (prefix, obj, fxAdd) => { // removed traditional parameter
			const rbracket = /\[\]$/;
			if(_Utils$.isArray(obj)) {
				for(let i=0; i<obj.length; i++) { // serialize array item
					if(rbracket.test(prefix)) {
						fxAdd(prefix, obj[i]); // treat each array item as a scalar
					} else { // item is non-scalar (array or object), encode its numeric index
						buildParams(prefix + '[' + (typeof(obj[i]) === 'object' && obj[i] != null ? i : '') + ']', obj[i], fxAdd);
					} //end if else
				} //end for
			} else if(toType(obj) === 'object') { // serialize object item
				for(let name in obj) {
					buildParams(prefix + '[' + name + ']', obj[name], fxAdd);
				} //end for
			} else { // serialize scalar item
				fxAdd(prefix, obj);
			} //end if else
		};
		//--
		if(_Utils$.isArray(a)) { // serialize the form elements ; if an array was passed in, assume that it is an array of form elements in either form array of [ array[0:name, 1:value] or objects[name,value] ]
			for(let i=0; i<a.length; i++) {
				if(_Utils$.isArray(a[i]) && (a[i].length === 2)) { // by unixman
					add(a[i][0], a[i][1]); // by unixman
				} else if(typeof(a[i]) === 'object') {
					add(a[i].name, a[i].value);
				} //end if else
			} //end for
		} else {
			for(let prefix in a) {
				buildParams(prefix, a[prefix], add);
			} //end for
		} //end if else
		//--
		return s.join('&'); // return the resulting serialization, string
		//--
	};
	_C$.serializeParam = serializeParam; // export

	const safeHttpHeaderKeyName = (key) => { // to be used with HTTP Headers
		//--
		key = _Utils$.stringPureVal(key, true);
		key = _Utils$.stringTrim(_Utils$.stringReplaceAll('-', ' ', key)); // decompose into words
		key = _Utils$.stringUcWords(key); // make each word start with uppercase while the rest being lowercase
		key = _Utils$.stringTrim(_Utils$.stringReplaceAll(' ', '-', key)); // recompose
		//--
		if(!regexValidHttpHeaderKeyName.test(key)) {
			key = '';
		} //end if
		//--
		return key; // string
		//--
	};
	_C$.safeHttpHeaderKeyName = safeHttpHeaderKeyName; // export

	const safeHttpHeaderValue = (val) => { // to be used with HTTP Headers
		//--
		val = _Utils$.stringPureVal(val, true);
		val = _Utils$.normalizeSpaces(val);
		val = _Utils$.stringTrim(val);
		//--
		return val; // string
		//--
	};
	_C$.safeHttpHeaderValue = safeHttpHeaderValue; // export

	const authBasicHttpHeaderValue = (user, pass) => { // to be used with HTTP Headers
		//--
		user = _Utils$.stringPureVal(user, true); 	// trim
		pass = _Utils$.stringPureVal(pass); 		// do not trim
		//--
		return safeHttpHeaderValue('Basic ' + _Utils$.b64Enc(user + ':' + pass));
		//--
	};
	_C$.authBasicHttpHeaderValue = authBasicHttpHeaderValue; // export

	const authTokenHttpHeaderValue = (mode, token) => { // to be used with HTTP Headers
		//--
		mode  = _Utils$.stringPureVal(mode, true); // trim
		token = _Utils$.stringPureVal(token, true); // trim
		//--
		let auth = null;
		switch(mode.toUpperCase()) { // {{{SYNC-AUTH-BY-TOKEN}}}
			case ':BEARER':
				auth = 'Bearer';
				break;
			case ':APIKEY':
				auth = 'ApiKey';
				break;
			case ':TOKEN':
				auth = 'Token';
				break;
			case ':RAW':
			default:
				auth = ''; // uses just token, no prefix, as: '...token...'
		} //end switch
		//--
		return safeHttpHeaderValue(_Utils$.stringTrim(auth + ' ' + token)); // trim because auth raw is empty and trim spaces prefix
		//--
	};
	_C$.authTokenHttpHeaderValue = authTokenHttpHeaderValue; // export

	const authHttpHeaderValue = (user, pass) => { // to be used with HTTP Headers
		//--
		switch(_Utils$.stringPureVal(user, true)) { // {{{SYNC-AUTH-BY-TOKEN}}}
			case ':BEARER':
			case ':APIKEY':
			case ':TOKEN':
			case ':RAW':
				//--
				return authTokenHttpHeaderValue(user, pass); // string
				//--
				break;
			default:
				// fallback on Auth Basic
		} //end switch
		//--
		return authBasicHttpHeaderValue(user, pass); // string
		//--
	};
	_C$.authHttpHeaderValue = authHttpHeaderValue; // export

	const safeHttpHeaders = (objHeaders, arrDisallowKeys=[]) => { // to be used with HTTP Headers
		//--
		const headers = {}; // ex: { 'Content-Type': 'application/json' }
		//--
		if(objHeaders && _Utils$.isPlainScalarObject(objHeaders)) { // {{{SYNC-RECOMPOSE-AJAX-HEADERS}}}
			//--
			if(!_Utils$.isArray(arrDisallowKeys)) {
				arrDisallowKeys = [];
			} //end if
			for(let i=0; i<arrDisallowKeys.length; i++) { // prepare the disallowed keys array, all lowercase and canonized, for compare below
				arrDisallowKeys[i] = safeHttpHeaderKeyName(arrDisallowKeys[i]).toLowerCase();
			} //end for
			//--
			for(let [key, val] of Object.entries(objHeaders)) {
				//--
				key = safeHttpHeaderKeyName(key);
				val = safeHttpHeaderValue(val);
				//--
				if(key !== '') { // disallow empty key
					if(!_Utils$.inArray(key.toLowerCase(), arrDisallowKeys)) { // disallow key (lower-case) if in the list of disallowed keys
						headers[key] = val; // should an empty val be allowed here ? ...
					} //end if
				} //end if
				//--
			} //end for
			//--
		} //end if
		//--
		return headers; // object
		//--
	};
	_C$.safeHttpHeaders = safeHttpHeaders; // export

	const isHttp2xxAnswer = (status) => {
		//--
		status = _Utils$.format_number_int(status, false);
		//--
		return !! ((status >= 200) && (status <= 299)); // {{{SYNC-VALID-AJAX-2XX}}}
		//--
	} //end if
	// no export

	const ajaxDispatchError = (errObj) => {
		//--
		let err = '';
		if(typeof(errObj.err) === 'string') {
			err = errObj.err;
		} else if(typeof(errObj.err) === 'object') {
			if(typeof(errObj.err.message) === 'string') { // fetch api
				err = errObj.err.message;
			} else if(typeof(errObj.err.statusText) === 'string') { // xhr api
				err = errObj.statusText;
				errObj.statusText = errObj.err.statusText;
			} //end if
			if(typeof(errObj.err.status) === 'number') {
				errObj.status = errObj.err.status;
			} //end if else
		} //end if else
		err = _Utils$.stringPureVal(err, true);
		//--
		const errStatus = _Utils$.strPad(_Utils$.format_number_int(errObj.status, false), 3, '0');
		let errTxt = _Utils$.stringPureVal(errObj.statusText, true);
		if(errTxt === '') {
			errTxt = _Utils$.httpStatusCode(errStatus);
		} //end if
		const is2xxAnswer = !! isHttp2xxAnswer(errObj.status); // {{{SYNC-VALID-AJAX-2XX}}}
		const errMsg = String(errStatus + (!!is2xxAnswer ? ' #' : '') + ' ' + errTxt);
		//--
		return {
			reqObj: { // compliant with jQuery Ajax .fail()
				status: errStatus, 		// status code, ex: 404
				statusText: errTxt, 	// ex: Not Found
				statusMessage: errMsg, 	// ex: 404 Not Found ; custom
			},
			textStatus: 'error', 		// error | success
			errMessage: err, 			// ex: JSON parse error
		};
		//--
	};
	// no export

	const ajaxDispatchXhr = (ajax, ajaxSuccess, ajaxError) => {
		//--
		const _m$ = 'ajaxDispatchXhr';
		//--
		if(!ajax || !ajax.esQueryXhr || !(ajax instanceof Promise)) {
			_p$.error(_N$, _m$, translations.ajaxObjIvOrNull);
			return;
		} //end if
		//--
		if(typeof(ajaxSuccess) !== 'function') {
			ajaxSuccess = (data) => {};
			_p$.warn(_N$, _m$, translations.ajaxFxOkInvalid);
		} //end if
		//--
		if(typeof(ajaxError) !== 'function') {
			ajaxError = (statusCode, statusMessage, errorMessage) => {};
			_p$.warn(_N$, _m$, translations.ajaxFxErrInvalid);
		} //end if
		//--
		try {
			ajax.then((resolveObj) => {
				resolveObj = _Utils$.ensureObject(resolveObj);
				resolveObj.xhrObj = _Utils$.ensureObject(resolveObj.xhrObj);
				if( // xhr api: HTTP 2xx
					(isHttp2xxAnswer(resolveObj.xhrObj.status)) // {{{SYNC-VALID-AJAX-2XX}}}
					&&
					(resolveObj.data !== null) // test for null
					&&
					(typeof(resolveObj.data) !== 'undefined') // test for null
					&&
					(
						_Utils$.isPlainObject(resolveObj.data) // json object
						||
						_Utils$.isArray(resolveObj.data) // json array
						||
						(typeof(resolveObj.data) === 'string') // plain text, html, xml, ...
						||
						(typeof(resolveObj.data) === 'number') // json number
						||
						(typeof(resolveObj.data) === 'boolean') // json boolean
					)
				) {
					try {
						ajaxSuccess(resolveObj.data); // xhr api: data dispatch OK
					} catch(err) { // xhr api: data dispatch FAILED
						const errObj = ajaxDispatchError({err: String(err), status: resolveObj.xhrObj.status, statusText: translations.ajaxInvalidData});
						ajaxError(errObj.reqObj, errObj.textStatus, errObj.errMessage);
					} //end try catch
				} else { // xhr api:  data dispatch ERROR
					const errObj = ajaxDispatchError({err: translations.ajaxInvalidData, status: resolveObj.xhrObj.status, statusText: resolveObj.xhrObj.statusText ?? resolveObj.msg});
					ajaxError(errObj.reqObj, errObj.textStatus, errObj.errMessage);
				} //end if else
			}).catch((rejectObj) => { // xhr api 4xx, 5xx
				rejectObj = _Utils$.ensureObject(rejectObj);
				rejectObj.xhrObj = _Utils$.ensureObject(rejectObj.xhrObj);
				if(rejectObj.message) { // from ReferenceError if thrown
					rejectObj.err = String(rejectObj.message);
				} //end if
			//	const errObj = ajaxDispatchError({err: (rejectObj.err || rejectObj.xhrObj) || null, status: rejectObj.xhrObj.status || 0, statusText: translations.ajaxInvalidResp});
				const is2xxAnswer = !! isHttp2xxAnswer(rejectObj.xhrObj.status); // {{{SYNC-VALID-AJAX-2XX}}}
				const errObj = ajaxDispatchError({err: (!!is2xxAnswer) ? rejectObj.err : translations.ajaxInvalidResp || null, status: rejectObj.xhrObj.status || 0, statusText: (!!is2xxAnswer) ? translations.ajaxInvalidData : (rejectObj.xhrObj.statusText || rejectObj.err)});
				ajaxError(errObj.reqObj, errObj.textStatus, errObj.errMessage);
			});
		} catch(err) {
			const errObj = ajaxDispatchError({err: String(err), status: 0, statusText: 'Request object Failed'});
			ajaxError(errObj.reqObj, errObj.textStatus, errObj.errMessage);
		} //end try catch
		//--
	};
	// no export

	const ajaxDispatchFetch = (ajax, ajaxSuccess, ajaxError) => {
		//--
		const _m$ = 'ajaxDispatchFetch';
		//--
		if(!ajax || !ajax.esQueryFetch || !(ajax instanceof Promise)) {
			_p$.error(_N$, _m$, translations.ajaxObjIvOrNull);
			return;
		} //end if
		//--
		if(typeof(ajaxSuccess) !== 'function') {
			ajaxSuccess = (data) => {};
			_p$.warn(_N$, _m$, translations.ajaxFxOkInvalid);
		} //end if
		//--
		if(typeof(ajaxError) !== 'function') {
			ajaxError = (statusCode, statusMessage, errorMessage) => {};
			_p$.warn(_N$, _m$, translations.ajaxFxErrInvalid);
		} //end if
		//--
		try {
			ajax.then((response) => {
				const responseOK = !! (response.ok || isHttp2xxAnswer(response.status)); // {{{SYNC-VALID-AJAX-2XX}}}
				if(responseOK) { // fetch api: HTTP 2xx
					try { // this is to redirect parsing errors below not outside in promise error fallback which have a different response: invalid server response ...
						let parse;
						if(ajax.dataType === 'json') {
							parse = response.json();
						} else {
							parse = response.text();
						} //end if else
						parse.then((data) => { // fetch api: data dispatch OK
							ajaxSuccess(data);
						}).catch((error) => { // fetch api: data dispatch FAILED
							const errObj = ajaxDispatchError({err: error, status: response.status, statusText: translations.ajaxInvalidData});
							ajaxError(errObj.reqObj, errObj.textStatus, errObj.errMessage);
						});
					} catch(err) { // fetch api: data dispatch ERROR
						const errObj = ajaxDispatchError({err: String(err), status: response.status, statusText: translations.ajaxInvalidData});
						ajaxError(errObj.reqObj, errObj.textStatus, errObj.errMessage);
					} //end if else
				} else { // fetch api: HTTP 4xx, 5xx
					const errObj = ajaxDispatchError({err: translations.ajaxInvalidResp, status: response.status, statusText: response.statusText});
					ajaxError(errObj.reqObj, errObj.textStatus, errObj.errMessage);
				} //end if else
			}).catch((error) => { // fetch api network error (ex: invalid url protocol or no connection)
				const errObj = ajaxDispatchError({err: error.message ? error.message : error, status: 0, statusText: translations.ajaxInvalidResp});
				ajaxError(errObj.reqObj, errObj.textStatus, errObj.errMessage);
			});
		} catch(err) {
			const errObj = ajaxDispatchError({err: String(err), status: 0, statusText: 'Request object Failed'});
			ajaxError(errObj.reqObj, errObj.textStatus, errObj.errMessage);
		} //end try catch
		//--
	};
	// no export

	const ajaxObject = (ajax, methodType, dataType, ajaxDispatchFx) => {
		//--
		const _m$ = 'ajaxObject';
		//--
		if(!ajax || (!ajax.esQueryFetch && !ajax.esQueryXhr) || !(ajax instanceof Promise)) {
			_p$.error(_N$, _m$, translations.ajaxObjIvOrNull);
			return;
		} //end if
		//--
		methodType = _Utils$.stringPureVal(methodType, true);
		if(methodType === '') {
			_p$.error(_N$, _m$, translations.ajaxMTypeNull);
			return;
		} //end if
		//--
		dataType = _Utils$.stringPureVal(dataType, true);
		if(dataType === '') {
			_p$.error(_N$, _m$, translations.ajaxDTypeNull);
			return;
		} //end if
		//--
		if(typeof(ajaxDispatchFx) !== 'function') {
			_p$.error(_N$, _m$, translations.ajaxErrFxDispatch);
			return;
		} //end if
		//--
		ajax.methodType = methodType;
		ajax.dataType   = dataType; // required by ajaxDispatchFetch and ajaxDispatchXhr
		//--
		Object.defineProperty(ajax, '_dispatcher', {
			enumerable: false,
			configurable: false,
			writable: false,
			value: {
				done: null,
				fail: null,
				dispatched: false,
			}
		});
		ajax.dispatch = function(ajaxSuccess, ajaxError) {
			if(typeof(ajaxSuccess) !== 'function') {
				_p$.error(_N$, _m$, translations.ajaxFxOkInvalid);
				return;
			} //end if
			if(typeof(ajaxError) !== 'function') {
				_p$.error(_N$, _m$, translations.ajaxFxErrInvalid);
				return;
			} //end if
			if(this._dispatcher.dispatched !== false) {
				_p$.error(_N$, _m$, translations.ajaxErrDispatched);
				return;
			} //end if
			this._dispatcher.dispatched = true;
			_Utils$.evalJsFxCode('ajax.Dispatch.' + methodType, () => {
				(function(ajax, ajaxSuccess, ajaxError) {
					ajaxDispatchFx(ajax, ajaxSuccess, ajaxError);
				})(ajax, ajaxSuccess, ajaxError);
			});
		};
		ajax.done = function (ajaxSuccess) {
			if(typeof(ajaxSuccess) === 'function') {
				this._dispatcher.done = ajaxSuccess;
			} //end if
			if(this._dispatcher.done && this._dispatcher.fail) {
				this.dispatch(this._dispatcher.done, this._dispatcher.fail);
			} //end if
			return this; // chaining
		};
		ajax.fail = function(ajaxError) {
			if(typeof(ajaxError) === 'function') {
				this._dispatcher.fail = ajaxError;
			} //end if
			if(this._dispatcher.done && this._dispatcher.fail) {
				this.dispatch(this._dispatcher.done, this._dispatcher.fail);
			} //end if
			return this; // chaining
		};
		//--
		return ajax;
		//--
	};
	// no export

	/**
	 * Create a general purpose Ajax XHR (XMLHttpRequest), mostly compatible with jQuery
	 * (ES6, works just in modern browsers)
	 *
	 * @memberof smartJ$Dom
	 * @method xAjax
	 * @static
	 *
	 * [options]
	 * @param 	{String} 	url 						The URL to send the Request to
	 * @param 	{Enum} 		method 						The Request Method: GET / POST / PUT / PATCH / DELETE / OPTIONS / HEAD
	 * @param 	{Enum} 		dataType 					The Request/Accept Data Type: json | text (text include also html or xml)
	 * @param 	{Mixed} 	data 						The Data to be sent: a serialized string via serialize() such as: '&var1=value1&var2=value2' or an associative array (Object) as: { var1: "value1", var2: "value2" } or NewFormData
	 * @param 	{String} 	authUser 					*Optional* The Authentication UserName or Type  (:BEARER, :APIKEY, :TOKEN, :RAW) ; set only if custom Authentication need to be used ; set to FALSE to avoid accidental auto-send, if unused, for CORS or 3rd party domains (security !)
	 * @param 	{String} 	authPass 					*Optional* The Authentication Password or Token (with UserName use a password ; with other type use a token instead of password) ; set only if custom Authentication need to be used ; set to FALSE to avoid accidental auto-send, if unused, for CORS or 3rd party domains (security !)
	 * @param 	{Object} 	headers 					*Optional* Extra Headers to be sent with the Request ; Default is NULL (ex: { 'X-Head1': 'Test1', ... })
	 * @param 	{Boolean} 	credentials 				*Optional* Send Credentials (auth data / cookies): null='same-origin' (default) ; false='omit' (will not send credentials) ; true='include' (this may send credentials and/or cookies also on cross requests so usage have to be used carefuly)
	 * @param 	{Boolean} 	crossDomain 				*Optional* CORS Mode ; null='same-origin' (default) ; false='no-cors' ; true='cors' (this is explicit and if set so will send also on cross domain requests)
	 * @param 	{Boolean} 	cache 						*Optional* if set to TRUE will use the default browsing cache ; Default is FALSE (use no cache)
	 * @param 	{Boolean} 	xhrHeader 					*Optional* if set to FALSE will not set the X Requested With header (on cross domain request is not sent) ; Default is TRUE
	 * @return 	{Object} 								The Ajax XHR Request Object ; The following methods must be bind to the object and redefined:
	 *
	 * @example
	 * const ajax = smartJ$Dom.xAjax('http(s);//url', 'POST', 'json', '&var1=value1&var2=value2');
	 * const ajaxSuccess = (data) => {};
	 * const ajaxError = (statusCode, statusMessage, errorMessage) => {};
	 * ajax.dispatch(ajaxSuccess, ajaxError);
	 */
	const xAjax = (options) => {
		//--
		const _m$ = 'xAjax';
		//--
		if(typeof(self.XMLHttpRequest) !== 'function') {
			_p$.error(_N$, _m$, 'ERR: Browser XMLHttpRequest is N/A');
			return null;
		} //end if
		//--
		const opts = _Utils$.updateObject({
			url: '', // mandatory
			type: 'GET', // method, jQuery compatibility
			dataType: 'text',
			data: null,
			authUser: null,
			authPass: null,
			headers: null,
			credentials: null,
			crossDomain: null,
			cache: false,
			xhrHeader: true,
			timeout: 0,
			async: true, // not changeable
		}, options);
		//--
		let url = _Utils$.stringPureVal(opts.url, true);
		if(url === '') {
			_p$.error(_N$, _m$, 'ERR: URL is Empty');
			return null;
		} //end if
		//--
		let method = _Utils$.httpValidMethod(opts.type);
		if(!method) {
			method = 'GET'; // fallback
		} //end if
		//--
		let data = opts.data;
		if(_Utils$.inArray(method, HTTP_NO_BODY_METHODS)) {
			data = null; // must not send data for methods like GET / HEAD / OPTIONS
		} //end if
		//--
		let xhrHeader = !! opts.xhrHeader;
		let crossDomain = opts.crossDomain;
		if(crossDomain === true) { // if explicit TRUE
			xhrHeader = false; // for cross-domain requests, as in jQuery ; if xhrHeader is FALSE can be set manually via headers if need so, in this case
		} //end if
		//--
		const arrDisallowKeys = [
			HTTP_HEADER_KEY_X_REQUESTED_WITH,
		];
		let headers = safeHttpHeaders(opts.headers, (xhrHeader === true) ? arrDisallowKeys : []); // ex: { 'Content-Type': 'application/json' }
		if(xhrHeader === true) {
			headers[HTTP_HEADER_KEY_X_REQUESTED_WITH] = 'XMLHttpRequest'; // emulate XHR, needed by many checks !
		} //end if
		//-- Notice: the Content-Type header if required may be set manually using: HTTP_HEADER_KEY_CONTENT_TYPE with a value from HTTP_HEADER_VAL_REQUEST_CONTENT_TYPE or use custom value
		let dataType = _Utils$.stringPureVal(opts.dataType, true).toLowerCase();
		if(dataType === '') {
			dataType = 'text';
		} //end if
		let responseType = null; // to be used by XHR
		let acceptHdrVal = null;
		switch(dataType) {
			//--
			case 'any': // normally this should not be set but perhaps there are situations that require set this explicit
				acceptHdrVal = HTTP_HEADER_VAL_REQUEST_ACCEPT['any'];
				break;
			case 'arraybuffer':
				responseType = 'arraybuffer';
				acceptHdrVal = HTTP_HEADER_VAL_REQUEST_ACCEPT['any'];
				break;
			case 'blob':
				responseType = dataType;
				acceptHdrVal = HTTP_HEADER_VAL_REQUEST_ACCEPT['blob'];
				break;
			//--
			case 'text':
				responseType = dataType;
				acceptHdrVal = HTTP_HEADER_VAL_REQUEST_ACCEPT['text'];
				break;
			case 'json':
			//	responseType = dataType;
				responseType = 'text'; // better use text and parse manually to get the error
				acceptHdrVal = HTTP_HEADER_VAL_REQUEST_ACCEPT['json'];
				break;
			//--
			case 'xml':
			//	responseType = 'document';
				responseType = 'text'; // better use text and return as text ; parsing untrusted XML with DomParser can inject XSS !
				acceptHdrVal = HTTP_HEADER_VAL_REQUEST_ACCEPT['xml'];
				break;
			case 'html':
			//	responseType = 'document';
				responseType = 'text'; // better use text and return as text ; parsing untrusted XML with DomParser can inject XSS !
				acceptHdrVal = HTTP_HEADER_VAL_REQUEST_ACCEPT['html'];
				break;
			default: // should not include such header
				_p$.warn(_N$, _m$, 'Invalid value for Accept header:', dataType);
			//--
		} //end switch
		if(acceptHdrVal) {
			headers[HTTP_HEADER_KEY_ACCEPT] = safeHttpHeaderValue(acceptHdrVal);
		} //end if
		//--
		let authUser = _Utils$.stringPureVal(opts.authUser, true); // cast to string, trim
		let authPass = _Utils$.stringPureVal(opts.authPass); // cast to string, do not trim
		let credentials = opts.credentials;
		if((authUser !== '') && (authPass !== '')) { // don't pass if empty ; if works as sandboxed will fail to auto-send auth in admin/task environments ; set ONLY if explicit set
			credentials = false; // use the provided auth user/pass
			headers[HTTP_HEADER_KEY_AUTHORIZATION] = authHttpHeaderValue(authUser, authPass);
		} //end if
		//--
		if(crossDomain === true) { // if explicit TRUE
			credentials = false; // Security: Do not include credentials in the request ; for CORS Requests the User/Pass must be provided
		} //end if
		//--
		let withCredentials = null;
		if((credentials === true) || (credentials === false)) { // if explicit TRUE or FALSE, otherwise let it default
			withCredentials = !! credentials;
		} //end if
		//--
		let cache = opts.cache;
		if(cache !== true) { // no cache / cache: false | null (default)
			if(cache === false) { // skip below if cache is null
				const utcTimeStamp = String(new Date().getTime());
				url = _Utils$.url_add_suffix(url, '_=' + _Utils$.escape_url(utcTimeStamp));
			} //end if
			cache = false; // if was null or false, the same after this point
		} //end if else
		//--
		let timeout = _Utils$.format_number_int(opts.timeout, false);
		if(timeout < 0) {
			timeout = 0;
		} //end if
		//--
		//==
		// GET / HEAD / OPTIONS: no data, was reset above
		//--
		// POST: there is no need to serialize data, except if plain Object ; otherwise it accepts: String, URLSearchParams, FormData ; but also: ArrayBuffer, Document, TypedArray, DataView
		// POST: FormData must be left intact as it may contain files for upload ; using FormData will also set the required headers to multipart/form-data !
		// POST: as an alternative to string such as as `var1=a&var2=b` can use URLSearchParams
		// POST: if data is plain Object must be serialized here or outside using serializeParam() which is a better alternative to URLSearchParams as it makes prettier output
		// POST: for string or plain Object that is serialized here the content type must be set to application/x-www-form-urlencoded
		//--
		// PUT / PATCH / DELETE: let body intact, no modifications !
		//==
		//--
		if(_Utils$.inArray(method, HTTP_NO_BODY_METHODS)) {
			data = null; // must not send data for methods like GET / HEAD / OPTIONS
		} //end if
		if(method === 'POST') {
			if(data && _Utils$.isObject(data) && _Utils$.isPlainObject(data)) { // not null, plain object ; notice: null is also an object in javascript !
				data = serializeParam(data); // string ; why do this ony for POST ? ... simple: GET / HEAD / OPTIONS use no body data ; PUT / PATCH / DELETE must preserve data, by example a JSON object must not be serialized as POST string, must be send as is !
			} //end if
			if(typeof(data) === 'string') {
				headers[HTTP_HEADER_KEY_CONTENT_TYPE] = safeHttpHeaderValue(HTTP_HEADER_VAL_REQUEST_CONTENT_TYPE['form']); // why do this just for POST ?
			} //end if
		} //end if
		//==
		//--
		let ajax = new Promise((resolve, reject) => {
			//--
			const xhr = new XMLHttpRequest();
			//--
			xhr.timeout = timeout;
			//--
			if(withCredentials !== null) { // if explicit TRUE or FALSE, otherwise let it default
				xhr.withCredentials = !! withCredentials;
			} //end if
			//--
			if(responseType !== '') {
				xhr.responseType = responseType;
			} //end if
			//--
			xhr.onreadystatechange = function() {
				if(this.readyState == 4) { // readyState = 1 is for beforeSend only ; use == NOT ===
					if(isHttp2xxAnswer(this.status)) { // {{{SYNC-VALID-AJAX-2XX}}}
						if(this.response) {
							if(dataType === 'json') {
								let json = this.response;
								try {
									json = JSON.parse(json);
								} catch(err) {
									reject({err:'JSON Parse Error: ' + String(err), xhrObj:this});
									return;
								} //end try catch
								resolve({dataType:dataType, data:json, msg:'Success:json', xhrObj:this});
							} else {
								resolve({dataType:dataType, data:this.response, msg:'Success', xhrObj:this});
							} //end if else
						} else {
							reject({err:'Response is Null', xhrObj:this});
						} //end if else
					} else {
						reject({err:'Invalid HTTP Status: ' + String(this.status), xhrObj:this});
					} //end if else
				} //end if
			};
			//--
			try {
				//--
				xhr.open(method, url);
				//--
				if(!_Utils$.isEmptyObject(headers)) {
					for(const [key, val] of Object.entries(headers)) {
						xhr.setRequestHeader(key, val); // this can be done only after XHR open, above !
					} //end for
				} //end if
				//--
				xhr.send(data);
				//--
			} catch(err) {
				//--
				reject({err: 'XHR Object Failed: ' + String(err), xhrObj:xhr});
				//--
			} //end try catch
			//--
		});
		//-- jQuery ajax type vs esQuery xAjax: jQuery implements directly the XHR, detect by ajax.readyState ; esQuery object is a promise identified by the esQueryXhr property
		ajax.esQueryXhr = NAME + ' ' + VER; // required by ajaxDispatchXhr
		ajax = ajaxObject(ajax, 'Xhr', dataType, ajaxDispatchXhr);
		//--
		Object.freeze(ajax);
		Object.seal(ajax);
		//--
		return ajax;
		//--
	};
	_C$.xAjax = xAjax; // export

	/**
	 * Create a general purpose Ajax Fetch (API) Request
	 * (ES6, works just in modern browsers)
	 *
	 * @memberof smartJ$Dom
	 * @method fAjax
	 * @static
	 *
	 * [options]
	 * @param 	{String} 	url 						The URL to send the Request to
	 * @param 	{Enum} 		method 						The Request Method: GET / POST / PUT / PATCH / DELETE / OPTIONS / HEAD
	 * @param 	{Enum} 		dataType 					The Request/Accept Data Type: json | text (text include also html or xml)
	 * @param 	{Mixed} 	data 						The Data to be sent: a serialized string via serialize() such as: '&var1=value1&var2=value2' or an associative array (Object) as: { var1: "value1", var2: "value2" } or NewFormData
	 * @param 	{String} 	authUser 					*Optional* The Authentication UserName or Type  (:BEARER, :APIKEY, :TOKEN, :RAW) ; set only if custom Authentication need to be used ; set to FALSE to avoid accidental auto-send, if unused, for CORS or 3rd party domains (security !)
	 * @param 	{String} 	authPass 					*Optional* The Authentication Password or Token (with UserName use a password ; with other type use a token instead of password) ; set only if custom Authentication need to be used ; set to FALSE to avoid accidental auto-send, if unused, for CORS or 3rd party domains (security !)
	 * @param 	{Object} 	headers 					*Optional* Extra Headers to be sent with the Request ; Default is NULL (ex: { 'X-Head1': 'Test1', ... })
	 * @param 	{Boolean} 	credentials 				*Optional* Send Credentials (auth data / cookies): null='same-origin' (default) ; false='omit' (will not send credentials) ; true='include' (this may send credentials and/or cookies also on cross requests so usage have to be used carefuly)
	 * @param 	{Boolean} 	crossDomain 				*Optional* CORS Mode ; null='same-origin' (default) ; false='no-cors' ; true='cors' (this is explicit and if set so will send also on cross domain requests)
	 * @param 	{Boolean} 	cache 						*Optional* if set to TRUE will use the default browsing cache ; Default is FALSE (use no cache)
	 * @param 	{Boolean} 	xhrHeader 					*Optional* if set to FALSE will not set the X Requested With header (on cross domain request is not sent) ; Default is TRUE
	 * @return 	{Object} 								The Ajax XHR Request Object ; The following methods must be bind to the object and redefined:
	 *
	 * @example
	 * const ajax = smartJ$Dom.fAjax('http(s);//url', 'POST', 'json', '&var1=value1&var2=value2');
	 * const ajaxSuccess = (data) => {};
	 * const ajaxError = (statusCode, statusMessage, errorMessage) => {};
	 * ajax.dispatch(ajaxSuccess, ajaxError);
	 */
	const fAjax = (options) => {
		//--
		const _m$ = 'fAjax';
		//--
		if(typeof(self.fetch) !== 'function') {
			_p$.error(_N$, _m$, 'ERR: Browser Fetch API is N/A');
			return null;
		} //end if
		//--
		const opts = _Utils$.updateObject({
			url: '', // mandatory
			type: 'GET', // method, jQuery compatibility
			dataType: 'text',
			data: null,
			authUser: null,
			authPass: null,
			headers: null,
			credentials: null,
			crossDomain: null,
			cache: false,
			xhrHeader: true,
			timeout: 0, // unused
			async: true, // not changeable
		}, options);
		//--
		let url = _Utils$.stringPureVal(opts.url, true);
		if(url === '') {
			_p$.error(_N$, _m$, 'ERR: URL is Empty');
			return null;
		} //end if
		//--
		let method = _Utils$.httpValidMethod(opts.type);
		if(!method) {
			method = 'GET'; // fallback
		} //end if
		//--
		let data = opts.data;
		if(_Utils$.inArray(method, HTTP_NO_BODY_METHODS)) {
			data = null; // must not send data for methods like GET / HEAD / OPTIONS
		} //end if
		//--
		let xhrHeader = !! opts.xhrHeader;
		let crossDomain = opts.crossDomain;
		if(crossDomain === true) { // if explicit TRUE
			xhrHeader = false; // for cross-domain requests, as in jQuery ; if xhrHeader is FALSE can be set manually via headers if need so, in this case
		} //end if
		//--
		const arrDisallowKeys = [
			HTTP_HEADER_KEY_X_REQUESTED_WITH,
		];
		let headers = safeHttpHeaders(opts.headers, (xhrHeader === true) ? arrDisallowKeys : []); // ex: { 'Content-Type': 'application/json' }
		if(xhrHeader === true) {
			headers[HTTP_HEADER_KEY_X_REQUESTED_WITH] = 'XMLHttpRequest'; // emulate XHR, needed by many checks !
		} //end if
		//-- Notice: the Content-Type header if required may be set manually using: HTTP_HEADER_KEY_CONTENT_TYPE with a value from HTTP_HEADER_VAL_REQUEST_CONTENT_TYPE or use custom value
		let dataType = _Utils$.stringPureVal(opts.dataType, true).toLowerCase();
		if(dataType === '') {
			dataType = 'text';
		} //end if
		let acceptHdrVal = null;
		switch(dataType) {
			//--
			case 'any': // use with others, bytes() / arrayBuffer() ; normally this should not be set but perhaps there are situations that require set this explicit
				acceptHdrVal = HTTP_HEADER_VAL_REQUEST_ACCEPT['any'];
				break;
			case 'blob': // use with .blob()
				acceptHdrVal = HTTP_HEADER_VAL_REQUEST_ACCEPT['blob'];
				break;
			//--
			case 'json': // use with .json()
				acceptHdrVal = HTTP_HEADER_VAL_REQUEST_ACCEPT['json'];
				break;
			case 'text': // use with .text()
				acceptHdrVal = HTTP_HEADER_VAL_REQUEST_ACCEPT['text'];
				break;
			//--
			case 'xml': // use with .text()
				acceptHdrVal = HTTP_HEADER_VAL_REQUEST_ACCEPT['xml'];
				break;
			case 'html': // use with .text()
				acceptHdrVal = HTTP_HEADER_VAL_REQUEST_ACCEPT['html'];
				break;
			default: // should not include such header
				_p$.warn(_N$, _m$, 'Invalid value for Accept header:', dataType);
			//--
		} //end switch
		if(acceptHdrVal) {
			headers[HTTP_HEADER_KEY_ACCEPT] = safeHttpHeaderValue(acceptHdrVal);
		} //end if
		//--
		let authUser = _Utils$.stringPureVal(opts.authUser, true); // cast to string, trim
		let authPass = _Utils$.stringPureVal(opts.authPass); // cast to string, do not trim
		let credentials = opts.credentials;
		if((authUser !== '') && (authPass !== '')) { // don't pass if empty ; if works as sandboxed will fail to auto-send auth in admin/task environments ; set ONLY if explicit set
			credentials = false; // use the provided auth user/pass
			headers[HTTP_HEADER_KEY_AUTHORIZATION] = authHttpHeaderValue(authUser, authPass);
		} //end if
		//--
		let corsMode = 'same-origin'; // default (null or other cases) ; disallows cross-origin requests ; if a request is made to another origin with this mode set, the result is an error
		if(crossDomain === true) { // if explicit TRUE
			credentials = false; // Security: Do not include credentials in the request ; for CORS Requests the User/Pass must be provided
			corsMode = 'cors'; // if the request is cross-origin then it will use the Cross-Origin Resource Sharing (CORS) mechanism
		} else if(crossDomain === false) { // explicit FALSE
			corsMode = 'no-cors'; // disables CORS for cross-origin requests ; the response is opaque, meaning that its headers and body are not available to JavaScript
		} //end if else
		//--
		let credentialsMode = 'same-origin'; // default (null or other cases)
		if(credentials === true) { // if explicit TRUE
			credentialsMode = 'include'; // important: this will send credentials also on cross requests so usage have to be used carefuly !
		} else if(credentials === false) { // explicit FALSE
			credentialsMode = 'omit'; // will not send any credentials, neither if same origin or cross domain request ; this is the appropriate mode for cross-domain request
		} //end if else
		//--
		let cache = opts.cache;
		let cacheMode = 'default';
		if(cache !== true) { // no cache / cache: false | null (default)
			if(cache === false) { // skip below if cache is null
				const utcTimeStamp = String(new Date().getTime());
				url = _Utils$.url_add_suffix(url, '_=' + _Utils$.escape_url(utcTimeStamp));
			} //end if
			cache = false; // if was null or false, the same after this point
			cacheMode = 'no-store'; // browser fetches the resource from the remote server without first looking in the cache, and will not update the cache with the downloaded resource
		} //end if else
		//--
		//==
		// GET / HEAD / OPTIONS: no data, was reset above
		//--
		// POST: there is no need to serialize data, except if plain Object ; otherwise it accepts: String, URLSearchParams, FormData ; but also: ArrayBuffer, Document, TypedArray, DataView
		// POST: FormData must be left intact as it may contain files for upload ; using FormData will also set the required headers to multipart/form-data !
		// POST: as an alternative to string such as as `var1=a&var2=b` can use URLSearchParams
		// POST: if data is plain Object must be serialized here or outside using serializeParam() which is a better alternative to URLSearchParams as it makes prettier output
		// POST: for string or plain Object that is serialized here the content type must be set to application/x-www-form-urlencoded
		//--
		// PUT / PATCH / DELETE: let body intact, no modifications !
		//==
		//--
		if(_Utils$.inArray(method, HTTP_NO_BODY_METHODS)) {
			data = null; // must not send data for methods like GET / HEAD / OPTIONS
		} //end if
		if(method === 'POST') {
			if(data && _Utils$.isObject(data) && _Utils$.isPlainObject(data)) { // not null, plain object ; notice: null is also an object in javascript !
				data = serializeParam(data); // string ; why do this ony for POST ? ... simple: GET / HEAD / OPTIONS use no body data ; PUT / PATCH / DELETE must preserve data, by example a JSON object must not be serialized as POST string, must be send as is !
			} //end if
			if(typeof(data) === 'string') {
				headers[HTTP_HEADER_KEY_CONTENT_TYPE] = safeHttpHeaderValue(HTTP_HEADER_VAL_REQUEST_CONTENT_TYPE['form']); // why do this just for POST ?
			} //end if
		} //end if
		//==
		//--
		let ajax = fetch(url, {
			cache: cacheMode,
			method: method,
			credentials: credentialsMode,
			mode: corsMode,
			headers: headers,
			body: data, // for POST use new FormData(), ex: 'a=b&c=d' ; for PUT ex: JSON.stringify(data) ...
		});
		//--
		ajax.esQueryFetch = NAME + ' ' + VER; // required by ajaxDispatchFetch
		ajax = ajaxObject(ajax, 'Fetch', dataType, ajaxDispatchFetch);
		//--
		Object.freeze(ajax);
		Object.seal(ajax);
		//--
		return ajax;
		//--
	};
	_C$.fAjax = fAjax; // export

	const fadeTo = (element, toValue=0, duration=300, fx=null) => {
		//--
		const _m$ = 'fadeTo';
		//--
		if(!element) {
			return;
		} //end if
		if(toValue < 0) { // opacity min is 0
			toValue = 0;
		} else if(toValue > 1) { // opacity max is 1
			toValue = 1;
		} //end if
		if(duration < 50) {
			duration = 50; // fix + prevent divide by zero below
		} else if(duration > 10000) { // hardcoded, max 10 seconds ... more should be unapropriate ...
			duration = 10000;
		} //end if
		//--
		const fromValue = _Utils$.format_number_float(parseFloat(self.getComputedStyle(element)['opacity']) || 1, false); // Store our element's current opacity (or default to 1 if null)
		const startTime = Date.now(); // Mark the start time (in ms). We use this to calculate a ratio over time that applied to our supplied duration argument
		const framerate = 1000 / 60; // 60fps ; Determines time (ms) between each frame. Sometimes you may not want a full 60 fps for performance reasons or aesthetic
		//--
		if((fromValue <= toValue) && (toValue > 0)) { // this looks like a fadeIn so be sure to unhide if hidden
			element.style.setProperty('display', 'revert', 'important'); // {{{SYNC-STYLE-DISPLAY-DEFAULT}}} ; fix: be sure to display after opacity was set in case it was hidden
		} //end if
		//--
		let intervalId = null; // init
		intervalId = setInterval(() => { // Store reference to interval (number) so we can clear it later
			//--
			const currentTime = Date.now();
			const timeDiff = (currentTime - startTime) / duration; // This creates a normalized number between now vs when we started and how far into our desired duration it goes
			const value = _Utils$.format_number_float(fromValue - (fromValue - toValue) * timeDiff, false); // Interpolate our values using the ratio from above
			//--
			if(dEBUG) {
				_p$.log(_N$, _m$, 'Debug Opacity:', value, value.toString());
			} //end if
			//--
			if(intervalId !== null) {
				element.style.setProperty('opacity', value.toString(), 'important'); // {{{SYNC-STYLE-DISPLAY-OPACITY}}}
			} //end if
			//--
			if(timeDiff >= 1) { // If our ratio is >= 1, then we're done.. so stop processing
				try {
					clearInterval(intervalId);
				} catch(err) {
					_p$.warn(_N$, _m$, 'clearInterval Failed:', err);
				} //end try catch
				intervalId = false; // set to FALSE to signal the Fx can be executed
			} //end if
			//--
			if(intervalId === false) {
				intervalId = null; // reset, to avoid fx execute twice
				if(typeof(fx) === 'function') {
					_Utils$.evalJsFxCode(_N$ + '.fadeTo', fx); // EV.NOCTX
				} //end if
				if(value <= 0.01) { // maybe is not quite zero ... is float ! but actually is invisible, so hide
					element.style.setProperty('display', 'none', 'important'); // {{{SYNC-STYLE-DISPLAY-NONE}}}
				} //end if
			} //end if
			//--
		}, framerate);
		//--
	};
	_C$.fadeTo = fadeTo; // export

	//==

	const contentHtmlFrag = (content) => {
		//--
		let isObj = false;
		//--
		if(_Utils$.isObject(content) && !_Utils$.isEmptyObject(content)) {
			isObj = true;
		} //end if
		//--
		if(!isObj) {
			content = _Utils$.stringPureVal(content);
			content = createDomElementFromHtml(content);
		} //end if
		//--
		if(!content.esQuery) {
			content = $(content);
		} //end if
		//--
		return content;
		//--
	};

	/**
	 * Create a general purpose jQuery ~ compatible selector
	 * (ES6, works just in modern browsers)
	 *
	 * @memberof smartJ$Dom
	 * @method $
	 * @static
	 *
	 * @param 	{String|Object} 	selector 			Ex: 'body' | '#id' | '.class' | window | document | element | text
	 * @return 	{Object} 								The selector with attached methods: show/hide/toggle ; empty/text/html/append/prepend ; attr/prop/css ; on/off ; each
	 */
	const $ = (selector) => { // ok
		//--
		if(_Utils$.isObject(selector) && !_Utils$.isEmptyObject(selector) && selector.esQuery) {
			//--
			return selector;
			//--
		} else if(isDomObject(selector) === true) {
			//--
			const elements = [];
			elements.push(selector);
			Object.assign(elements, $.fn);
			//--
			return elements;
			//--
		} else if(isDomNodeList(selector)) {
			//--
			const elements = [];
			selector.forEach(item => { // ok
				elements.push(item);
			});
			Object.assign(elements, $.fn);
			//--
			return elements;
			//--
		} else if(_Utils$.isArray(selector)) {
			//--
			Object.assign(selector, $.fn);
			//--
			return selector;
			//--
		} //end if else
		//-- string
		selector = _Utils$.stringPureVal(selector, true); // trim
		let obj = [];
		if(selector === 'body') {
			obj.push(document.body);
		} else if(_Utils$.stringStartsWith(selector, '<') && _Utils$.stringEndsWith(selector, '>')) {
			selector = createDomElementFromHtml(selector);
			if(!!selector && !!selector.firstElementChild) {
				obj.push(selector.firstElementChild);
			} //end if
		} else { // ex: '#id' | '.class' | ...
			if(selector !== '') {
				try {
					obj = document.querySelectorAll(selector);
				} catch(err) {
					if(dEBUG) {
						_p$.warn(_N$, '$', 'querySelectorAll Failed:', err);
					} //end if
				} //end try catch
			} //end if
		} //end if
		if(!!obj) {
			Object.assign(obj, $.fn);
		} //end if
		//--
		return obj;
		//--
	};

	$.esQuery  = true;
	$.software = NAME; // it does not conflicts with jQuery internal props
	$.version  = VER;

	$.browser = getBrowserInfo(); // for jQuery compat
	$.extend  = _Utils$.extendObject;

	$.ajax  = xAjax;
	$.fetch = fAjax;

	$.fn = {
		version: $.version,
		browser: $.browser,
	};

	$.isEmptyObject = function(obj) { // from jQuery
		//--
		for(const name in obj) {
			return false;
		} //end for
		//--
		return true;
		//--
	};

	$.fn.ready = function(fx) {
		//--
		if(typeof(fx) !== 'function') {
			_p$.warn(_N$, '$.ready', 'CallBack Fx is Not a Function');
			return this;
		} //end if
		//--
		if(document.readyState === 'complete' || document.readyState !== 'loading') { // if DOM is already ready, fire the callback now
			fx();
		} else { // otherwise, wait for the DOM and execute the callback when the it is ready
			document.addEventListener('DOMContentLoaded', fx);
		} //end if else
		//--
		return this;
		//--
	};

	$.fn.hover = function(fnOver, fnOut) { // ok
		//--
		return this.on('mouseenter', fnOver).on('mouseleave', fnOut || fnOver);
		//--
	};

	$.fn.focus = function() { // ok
		//--
		let elementFocused = false;
		this.forEach(element => { // ok
			if(!elementFocused) { // only focus 1st found !
				try {
					elementFocused = true;
					element.focus();
				} catch(err) {
					elementFocused = false;
				} //end try catch
			} //end if
		});
		//--
		return this;
		//--
	};

	$.fn.show = function(displayMode='') { // ok
		//--
		displayMode = _Utils$.stringPureVal(displayMode, true).toLowerCase();
		if(displayMode === 'none') {
			displayMode = '';
		} //end if
		//--
		this.forEach(element => { // ok
			element.style.setProperty('display', String((displayMode !== '') ? displayMode : 'revert'), 'important'); // {{{SYNC-STYLE-DISPLAY-DEFAULT}}}
		});
		//--
		return this;
		//--
	};

	$.fn.hide = function() { // ok
		//--
		this.forEach(element => { // ok
			element.style.setProperty('display', 'none', 'important'); // {{{SYNC-STYLE-DISPLAY-NONE}}}
		});
		//--
		return this;
		//--
	};

	$.fn.toggle = function() { // ok
		//--
		this.forEach(element => { // ok
			const cssDisplay = _Utils$.stringPureVal(self.getComputedStyle(element)['display'], true).toLowerCase();
			if(cssDisplay === 'none') {
				element.style.setProperty('display', 'revert', 'important'); // {{{SYNC-STYLE-DISPLAY-DEFAULT}}}
			} else {
				element.style.setProperty('display', 'none', 'important'); // {{{SYNC-STYLE-DISPLAY-NONE}}}
			} //end if else
		});
		//--
		return this;
		//--
	};

	$.fn.fadeIn = function(opts, mode, fxDone) {
		//--
		if((typeof(opts) === 'undefined') || (opts === null)) {
			opts = 400; // as in jQuery, default
		} else if(typeof(opts) === 'string') { // for jQuery compatibility if opts is string then is an effect, so emulate using time
			switch(opts.toLowerCase()) {
				case 'fast':
					opts = 200; // as in jQuery
					break;
				case 'slow':
					opts = 600; // as in jQuery
					break;
				default:
					opts = 400; // as in jQuery, default
			} //end switch
		} //end if
		let onComplete = null;
		let theEasing = null;
		if(typeof(mode) === 'function') {
			onComplete = mode;
		} else if((typeof(mode) === 'string') && (typeof(fxDone) === 'function')) { // jQuery: mode = easing
			theEasing = String(mode);
			onComplete = fxDone;
		} //end if
		if(typeof(opts) === 'number') {
			const duration = opts;
			opts = {
				easing: theEasing, // unused, implemented just for compatibility with jQuery
				duration: duration,
				complete: onComplete,
			};
		} //end if
		//--
		opts = _Utils$.ensureObject(opts);
		//--
		opts.easing = null; // N/A # just keep for jQuery compatibility
		opts.duration = _Utils$.format_number_int(opts.duration || 0, false);
		opts.complete = (typeof(opts.complete) === 'function') ? opts.complete : null;
		//--
		this.forEach(element => { // ok
			element.style.setProperty('opacity', '0.0001', 'important'); // {{{SYNC-STYLE-DISPLAY-OPACITY}}} ; init as zero not work, so init as 0.0001
			fadeTo(element, 1, opts.duration, opts.complete);
		});
		//--
	};

	$.fn.fadeOut = function(opts, mode, fxDone) {
		//--
		if((typeof(opts) === 'undefined') || (opts === null)) {
			opts = 400; // as in jQuery, default
		} else if(typeof(opts) === 'string') { // for jQuery compatibility if opts is string then is an effect, so emulate using time
			switch(opts.toLowerCase()) {
				case 'fast':
					opts = 200; // as in jQuery
					break;
				case 'slow':
					opts = 600; // as in jQuery
					break;
				default:
					opts = 400; // as in jQuery, default
			} //end switch
		} //end if
		let onComplete = null;
		let theEasing = null;
		if(typeof(mode) === 'function') {
			onComplete = mode;
		} else if((typeof(mode) === 'string') && (typeof(fxDone) === 'function')) { // jQuery: mode = easing
			theEasing = String(mode);
			onComplete = fxDone;
		} //end if
		if(typeof(opts) === 'number') {
			const duration = opts;
			opts = {
				easing: theEasing, // unused, implemented just for compatibility with jQuery
				duration: duration,
				complete: onComplete,
			};
		} //end if
		//--
		opts = _Utils$.ensureObject(opts);
		//--
		opts.easing = null; // N/A # just keep for jQuery compatibility
		opts.duration = _Utils$.format_number_int(opts.duration || 0, false);
		opts.complete = (typeof(opts.complete) === 'function') ? opts.complete : null;
		//--
		this.forEach(element => { // ok
			element.style.setProperty('opacity', '1', 'important'); // {{{SYNC-STYLE-DISPLAY-OPACITY}}} ; init as 1
			fadeTo(element, 0, opts.duration, opts.complete);
		});
		//--
	};

	$.fn.is = function(selector) { // ok ; missing pseudo selectors as in jQuery ... that part is very complicated and have too much code ...
		//--
		let result = false;
		//--
		for(const element of this) { // IMPORTANT .forEach() does not stop on return ! replaced with similar syntax which supports return statements or break !
			if(typeof(selector) === 'string') {
				//--
				selector = _Utils$.stringTrim(selector);
				if(selector === '') {
					return false; // don't look further
				} //end if
				//--
				switch(selector.toLowerCase()) { // jQuery pseudo selectors
					case ':hover':
						// have native supported
						break;
					case ':visible':
						result = !! ((this.css('display') !== 'none') && (this.css('visibility') !== 'hidden') && (this.css('opacity') !== '0')); // {{{SYNC-STYLE-DISPLAY-NONE}}}
						return !! result; // don't look further
						break;
					case ':hidden':
						result = !! ((this.css('display') === 'none') || (this.css('visibility') === 'hidden') || (this.css('opacity') === '0')); // {{{SYNC-STYLE-DISPLAY-NONE}}}
						return !! result; // don't look further
						break;
					case ':button':
						selector = 'button, input[type="button"]';
						break;
					case ':submit':
						selector = 'input[type="submit"], button[type="submit"], button:not([type])'; // most of browsers consider button not type being submit as default
						break;
					case ':radio':
						selector = 'input[type="radio"]';
						break;
					case ':checkbox':
						selector = 'input[type="checkbox"]';
						break;
					case ':text':
						selector = 'input[type="text"]';
						break;
					case ':textarea':
						selector = 'textarea'; // by unixman
						break;
				} //end switch
				//--
				/*
				let qa;
				try {
					qa = document.querySelectorAll(selector);
				} catch(err) {
					if(dEBUG) {
						_p$.warn(_N$, '$.is', 'querySelectorAll Failed:', err);
					} //end if
					result = false; // set result to FALSE
					return !! result;
				} //end try catch
				let length = qa.length;
				while(length--) {
					if(qa[length] === element) {
						result = true; // set result to TRUE
						return !! result; // don't look further
					} //end if
				} //end while
				*/
				if(!!(element.matches).call(element, selector)) {
					result = true; // set result to TRUE
					return !! result; // don't look further
				} //end if
				//--
			} else if(typeof(selector) === 'object') {
				//--
				if(
					(selector.esQuery && element === selector[0]) // selector is a an object of $.fn and the current element matches the first element in the set of matched elements
					||
					(isDomObject(selector))
				) {
					result = true; // set result to TRUE
					return !! result; // don't look further
				} //end if
				//--
			} //end if else
		} //end for
		//--
		return !! result;
		//--
	};

	$.fn.not = function(selector) {
		//--
		return ! this.is(selector);
		//--
	};

	$.fn.clone = function() { // ok
		//--
		const result = [];
		//--
		const el = this[0] ? (this[0].cloneNode(true) ?? '') : '';
		result.push(el);
		//--
		return $(result);
		//--
	};

	$.fn.remove = function() { // ok
		//--
		this.forEach(element => { // ok
			element.remove();
		});
		//--
		return this;
		//--
	};

	$.fn.empty = function() { // ok
		//--
		this.forEach(element => { // ok
			element.innerText = ''; // setting innerText on a node removes all of the node's children and replaces them with a single text node with the given string value, empty text in this case !
		});
		//--
		return this;
		//--
	};

	$.fn.text = function(content) { // ok
		//--
		// important: because the content can be plain text there is no way to detect is a text or a css selector, thus this method handles logic in a separate way
		//--
		if(content === undefined) {
			return this[0] ? (this[0].textContent ?? null) : null; // if content is not provided, return text content of first element ; textContent is a better alternative to innerText as the last one would not return sub-childs text
		} //end if
		//--
		let isObj = false;
		if(_Utils$.isObject(content) && !_Utils$.isEmptyObject(content)) {
			isObj = true;
		} //end if
		if(!isObj) {
			content = _Utils$.stringPureVal(content);
		} //end if
		//--
		this.forEach(element => { // ok
			if(!!isObj) {
				element.textContent = _Utils$.stringPureVal(content[0].textContent);
			} else {
				element.textContent = content; // set the text content of each element
			} //end if else
		});
		//--
		return this;
		//--
	};

	$.fn.outerHtml = function(content) { // ok
		//--
		// important: after using outerHtml() the object must be refreshed by selecting again !
		//--
		if(content === undefined) {
			return this[0] ? (this[0].outerHTML ?? null) : null; // if content is not provided, return outer html content of first element
		} //end if
		//--
		content = $(content);
		//--
		this.forEach(element => { // ok
			content.forEach(item => { // ok
				element.outerHTML = _Utils$.stringPureVal(item.outerHTML);
			});
		});
		//--
		return this;
		//--
	};

	$.fn.html = function(content) { // ok
		//--
		if(content === undefined) {
			return this[0] ? (this[0].innerHTML ?? null) : null; // if content is not provided, return html content of first element
		} //end if
		//--
		content = contentHtmlFrag(content); // uses fragment not dom element, this method needs to insert and interpret also javascript code together with the html code !
		//--
		const $this = this;
		this.forEach((element, elIdx) => { // ok
			element.innerHTML = ''; // empty element before, then below insert all childs
			content.forEach(item => { // ok
				element.appendChild(elIdx < $this.length - 1 ? item.cloneNode(true) : item);
			});
		});
		//--
		return this;
		//--
	};

	$.fn.append = function(content) { // ok
		//--
		content = contentHtmlFrag(content); // uses fragment not dom element, this method needs to insert and interpret also javascript code together with the html code !
		//--
		const $this = this;
		this.forEach((element, elIdx) => { // ok
			content.forEach(item => { // ok
				element.insertBefore(elIdx < $this.length - 1 ? item.cloneNode(true) : item, null);
			});
		});
		//--
		return this;
		//--
	};

	$.fn.prepend = function(content) { // ok
		//--
		content = contentHtmlFrag(content); // uses fragment not dom element, this method needs to insert and interpret also javascript code together with the html code !
		//--
		const $this = this;
		this.forEach((element, elIdx) => { // ok
			content.forEach(item => { // ok
				element.insertBefore(elIdx < $this.length - 1 ? item.cloneNode(true) : item, element.firstChild);
			});
		});
		//--
		return this;
		//--
	};

	$.fn.after = function(content) { // ok
		//--
		content = contentHtmlFrag(content); // uses fragment not dom element, this method needs to insert and interpret also javascript code together with the html code !
		//--
		const $this = this;
		this.forEach((element, elIdx) => { // ok
			content.forEach(item => { // ok
				element.after(item);
			});
		});
		//--
		return this;
		//--
	};

	$.fn.before = function(content) { // ok
		//--
		content = contentHtmlFrag(content); // uses fragment not dom element, this method needs to insert and interpret also javascript code together with the html code !
		//--
		const $this = this;
		this.forEach((element, elIdx) => { // ok
			content.forEach(item => { // ok
				element.before(item);
			});
		});
		//--
		return this;
		//--
	};

	$.fn.insertAfter = function(content) { // ok
		//--
		content = $(content); // this is a dom element, not fragment, will not interpret javascript code if any
		//--
		this.forEach(element => { // ok
			content.forEach(item => { // ok
				item.after(element);
			});
		});
		//--
		return this;
		//--
	};

	$.fn.insertBefore = function(content) { // ok
		//--
		content = $(content); // this is a dom element, not fragment, will not interpret javascript code if any
		//--
		this.forEach(element => { // ok
			content.forEach(item => { // ok
				item.before(element);
			});
		});
		//--
		return this;
		//--
	};

	$.fn.index = function(selector) {
		//--
		if(selector === undefined) { // if no argument is provided
			//--
			if(this.length > 0) { // if we have elements
				//--
				const element = this[0]; // get the first element
				const elements = element.parentNode ? Array.from(element.parentNode.children) : []; // get all child elements of the parent (or empty array if no parent)
				//--
				return elements.indexOf(element); // find and return the index (returns -1 if empty array)
				//--
			} //end if
			//--
			return -1; // if no elements, return -1
			//--
		} //end if
		//-- if a selector string is provided
		if(typeof(selector) === 'string') {
			//--
			if(this.length > 0) { // if we have elements
				//--
				const element = this[0]; // get the first element
				const elements = $(selector); // get all elements matching the selector
				//--
				return elements.indexOf(element); // find and return the index
				//--
			} //end if
			//--
			return -1; // if no elements, return -1
			//--
		} else if(isDomElement(selector)) { // if a DOM element is provided
			//--
			return this.findIndex(el => el === selector); // find the index of this element in the current set
			//--
		} else if((typeof(selector) === 'object') && selector.esQuery) { // if an esQuery object is provided
			//--
			if(selector.length > 0) { // if the object has elements
				//--
				return this.findIndex(el => el === selector[0]); // find the index of the first element in the current set
				//--
			} //end if
			//--
			return -1; // not found
			//--
		} //end if else
		//--
		return -1; // default return
		//--
	};

	$.fn.attr = function(attribute, value) { // ok
		//--
		const _m$ = '$.attr';
		//--
		attribute = _Utils$.stringPureVal(attribute, true).toLowerCase();
		if(attribute === '') {
			_p$.warn(_N$, _m$, 'Attribute is Empty');
			return this;
		} //end if
		if(!regexValidHtmlAttribute.test(attribute)) {
			_p$.warn(_N$, _m$, 'Attribute is Invalid: `' + attribute + '`');
			return this;
		} //end if
		//--
		if(value === undefined) {
			return this[0] ? (this[0].getAttribute(attribute) ?? null) : null; // if content is not provided, return text content of first element
		} //end if
		//--
		let isRemove = false;
		let isProp = false;
		if((value === null) || (value === false)) {
			isRemove = true;
			value = '';
		} else if(value === true) {
			isProp = true;
			value = '';
		} else {
			value = _Utils$.stringPureVal(value);
		} //end if else
		//--
		this.forEach(element => { // ok
			if(isRemove) {
				element.removeAttribute(attribute); // remove attribute
			} else if(isProp) {
				element.setAttribute(attribute, true); // set attribute as prop
			} else {
				element.setAttribute(attribute, value); // set attribute with value
			} //end if else
		});
		//--
		return this;
		//--
	};

	$.fn.removeAttr = function(attribute) {
		//--
		return this.attr(attribute, null);
		//--
	};

	const propsFix = [ // from jQuery ; no export
		'tabIndex',
		'readOnly',
		'maxLength',
		'cellSpacing',
		'cellPadding',
		'rowSpan',
		'colSpan',
		'useMap',
		'frameBorder',
		'contentEditable',
	];

	$.fn.prop = function(property, value) { // ok
		//--
		const _m$ = '$.prop';
		//--
		property = _Utils$.stringPureVal(property, true); // do not make lowercase
		if(property === '') {
			_p$.warn(_N$, _m$, 'Property is Empty');
			return this;
		} //end if
		if(!regexValidHtmlProperty.test(property)) {
			_p$.warn(_N$, _m$, 'Property is Invalid: `' + property + '`');
			return this;
		} //end if
		//--
		for(let i=0; i<propsFix.length; i++) {
			if(propsFix[i].toLowerCase() === property.toLowerCase()) {
				property = propsFix[i];
				break;
			} //end if
		} //end for
		//--
		if(value === undefined) {
			return this[0] ? (this[0][property] ?? null) : null; // if content is not provided, return text content of first element
		} //end if
		//--
		this.forEach(element => { // ok
			element[property] = value; // set property with value
		});
		//--
		return this;
		//--
	};

	$.fn.val = function(value) { // ok
		//--
		const result = [];
		//-- if "value" argument is not specified
		if(value === undefined) {
			//--
			if(this[0] && this[0].tagName.toLowerCase() === 'select' && this[0].multiple) { // if first element in the list of matched elements is a select box with the "multiple" attribute set
				//--
				Array.from(this[0].options).forEach(elem => { // ok
					if(elem.selected && !elem.disabled) {
						result.push(elem.value); // add each selected option to the results array
					} //end if
				});
				//--
				return result; // return the values of selected options
				//--
			} //end if
			//-- for other elements, return the first element's value
			return this[0] ? (this[0].value ?? '') : '';
			//--
		} //end if
		//--
		this.forEach(element => { // ok ; if "value" argument is specified iterate through the set of matched elements
			if(!_Utils$.isArray(value)) { // if value is not an array
				element.value = value; // set the value of of the current element
			} else if(element.tagName.toLowerCase() === 'input' && element.type && (element.type === 'checkbox' || element.type === 'radio') && element.value && value.includes(element.value)) { // if value is an array, the current element is an checkbox/radio input and its value is in the array
				element.checked = true; // mark the element as checked
			} else if(element.tagName.toLowerCase() === 'select' && element.multiple) { // if element is a select box with the "multiple" attribute set
				Array.from(element.options).forEach(elem => { // ok ; set the "selected" attribute to each matching option
					if(value.includes(elem.value)) {
						elem.selected = true;
					} //end if
				});
			} //end if else
		});
		//--
		return this; // return the set of matched elements
		//--
	};

	$.fn.scrollLeft = function(value) { // ok
		//--
		if(value === undefined) {
			return _Utils$.format_number_int(this[0] instanceof Window || this[0] instanceof Document ? document.documentElement.scrollLeft : this[0].scrollLeft);
		} //end if
		//--
		this.forEach(element => { // ok
			element.scrollLeft = _Utils$.format_number_int(parseFloat(value));
		});
		//--
		return this;
		//--
	};

	$.fn.scrollTop = function(value) { // ok
		//--
		if(value === undefined) {
			return _Utils$.format_number_int(this[0] instanceof Window || this[0] instanceof Document ? document.documentElement.scrollTop : this[0].scrollTop);
		} //end if
		//--
		this.forEach(element => { // ok
			element.scrollTop = _Utils$.format_number_int(parseFloat(value));
		});
		//--
		return this;
		//--
	};

	$.fn.offset = function() { // ok
		//--
		if(!this[0]) { // in case of empty
			//--
			return {
				top:  0,
				left: 0,
			};
			//--
		} //end if
		//--
		const box = this[0].getBoundingClientRect(); // get the bounding box of the first element in the set of matched elements
		//--
		return {
			top:  _Utils$.format_number_int(box.top  + self.pageYOffset - document.documentElement.clientTop),
			left: _Utils$.format_number_int(box.left + self.pageXOffset - document.documentElement.clientLeft),
		};
		//--
	};

	$.fn.position = function() { // ok
		//--
		if(!this[0]) { // in case of empty
			//--
			return {
				top:  0,
				left: 0,
			};
			//--
		} //end if
		//--
		return {
			top:  _Utils$.format_number_int(parseFloat(this[0].offsetTop)),
			left: _Utils$.format_number_int(parseFloat(this[0].offsetLeft)),
		};
		//--
	};

	$.fn.outerWidth = function(includeMargins) { // ok
		//--
		includeMargins = !! includeMargins;
		//--
		const computedStyles = (includeMargins ? (self.getComputedStyle(this[0]) ?? null) : null);
		//--
		return _Utils$.format_number_int(this[0].offsetWidth + ((includeMargins && !!computedStyles) ? parseFloat(computedStyles.marginLeft) + parseFloat(computedStyles.marginRight) : 0), false);
		//--
	};

	$.fn.outerHeight = function(includeMargins) { // ok
		//--
		includeMargins = !! includeMargins;
		//--
		const computedStyles = (includeMargins ? (self.getComputedStyle(this[0]) ?? null) : null);
		//--
		return _Utils$.format_number_int(this[0].offsetHeight + ((includeMargins && !!computedStyles) ? parseFloat(computedStyles.marginTop) + parseFloat(computedStyles.marginBottom) : 0), false);
		//--
	};

	$.fn.width = function(width) { // ok
		//--
		if(width !== undefined) {
			//--
			width = _Utils$.stringPureVal(width, true);
			if(width === '') {
				width = '0';
			} //end if
			width += (((width !== '0') && (String(parseFloat(width)) === width)) ? 'px' : ''); // must use == not === (string vs float)
			//--
			return this.css({'width': width});
			//--
		} //end if
		//--
		if(this[0] === window) {
			//--
			return _Utils$.format_number_int(window.innerWidth, false);
			//--
		} else if(this[0] === self) {
			//--
			return _Utils$.format_number_int(self.innerWidth, false);
			//--
		} //end if else
		//--
		if(this[0] === document) {
			//--
			return _Utils$.format_number_int(Math.max(
				document.body.offsetWidth,
				document.body.scrollWidth,
				document.documentElement.clientWidth,
				document.documentElement.offsetWidth,
				document.documentElement.scrollWidth
			), false);
			//--
		} //end if
		//--
		const styles = self.getComputedStyle(this[0]);
		const offsetWidth = this[0].offsetWidth;
		const borderLeftWidth = parseFloat(styles.borderLeftWidth);
		const borderRightWidth = parseFloat(styles.borderRightWidth);
		const paddingLeft = parseFloat(styles.paddingLeft);
		const paddingRight = parseFloat(styles.paddingRight);
		//--
		return _Utils$.format_number_int(offsetWidth - borderLeftWidth - borderRightWidth - paddingLeft - paddingRight, false);
		//--
	};

	$.fn.height = function(height) { // ok
		//--
		if(height !== undefined) {
			//--
			height = _Utils$.stringPureVal(height, true);
			if(height === '') {
				height = '0';
			} //end if
			height += (((height !== '0') && (String(parseFloat(height)) === height)) ? 'px' : ''); // must use == not === (string vs float)
			//--
			return this.css({'height': height});
			//--
		} //end if
		//--
		if(this[0] === window) {
			//--
			return _Utils$.format_number_int(window.innerHeight, false);
			//--
		} else if(this[0] === self) {
			//--
			return _Utils$.format_number_int(self.innerHeight, false);
			//--
		} //end if else
		//--
		if(this[0] === document) {
			//--
			return _Utils$.format_number_int(Math.max(
				document.body.offsetHeight,
				document.body.scrollHeight,
				document.documentElement.clientHeight,
				document.documentElement.offsetHeight,
				document.documentElement.scrollHeight
			), false);
			//--
		} //end if
		//--
		const styles = self.getComputedStyle(this[0]);
		const offsetHeight = this[0].offsetHeight;
		const borderTopWidth = parseFloat(styles.borderTopWidth);
		const borderBottomWidth = parseFloat(styles.borderBottomWidth);
		const paddingTop = parseFloat(styles.paddingTop);
		const paddingBottom = parseFloat(styles.paddingBottom);
		//--
		return _Utils$.format_number_int(offsetHeight - borderBottomWidth - borderTopWidth - paddingTop - paddingBottom, false);
		//--
	};

	$.fn.css = function(prop) { // ok
		//--
		const _m$ = '$.css';
		//--
		if(prop === undefined) {
			return this[0] ? (self.getComputedStyle(this[0]) ?? null) : null;
		} //end if
		//--
		if(_Utils$.isObject(prop)) {
			//--
			if((!_Utils$.isPlainScalarObject(prop)) || _Utils$.isEmptyObject(prop)) {
				_p$.warn(_N$, _m$, 'Property Values Object must be Plain/Scalar and Non-Empty');
				return this;
			} //end if
			//--
			this.forEach(element => { // ok
				for(let [key, val] of Object.entries(prop)) {
					key = _Utils$.stringPureVal(key, true);
					if((key === '') || (!regexValidHtmlCssProp.test(key))) {
						_p$.warn(_N$, _m$, 'CSS Property is Empty or Invalid:', key);
					} else {
						val = _Utils$.stringPureVal(val, true);
						let priority = '';
						if(_Utils$.stringIContains(val, '!important')) {
							priority = 'important';
							val = _Utils$.stringTrim(_Utils$.stringIReplaceAll('!important', '', val));
						} //end if
						element.style.setProperty(key, val, priority);
					} //end if else
				} //end for
			});
			//--
		} else {
			//--
			prop = _Utils$.stringPureVal(prop, true);
			if((prop === '') || (!regexValidHtmlCssProp.test(prop))) {
				_p$.warn(_N$, _m$, 'CSS Property is Empty or Invalid:', prop);
				return this;
			} //end if
			//--
			return this[0] ? self.getComputedStyle(this[0])[prop] : null;
			//--
		} //end if
		//--
		return this;
		//--
	};

	$.fn.addClass = function(className) { // ok
		//--
		className = _Utils$.stringPureVal(className, true);
		if(className === '') {
			return this;
		} //end if
		//--
		this.forEach(element => { // ok
			const newClasses = className.split(' ');
			for(let i=0; i<newClasses.length; i++) {
				newClasses[i] = _Utils$.stringTrim(newClasses[i]);
				if((newClasses[i] !== '') && regexValidHtmlCssClass.test(newClasses[i])) {
					element.classList.add(newClasses[i]); // adds the given class to the list, omitting any that are already present
				} //end if
			} //end for
		});
		//--
		return this;
		//--
	};

	$.fn.removeClass = function(className) { // ok
		//--
		className = _Utils$.stringPureVal(className, true);
		if(className === '') {
			return this;
		} //end if
		//--
		this.forEach(element => { // ok
			const newClasses = className.split(' ');
			for(let i=0; i<newClasses.length; i++) {
				newClasses[i] = _Utils$.stringTrim(newClasses[i]);
				if((newClasses[i] !== '') && regexValidHtmlCssClass.test(newClasses[i])) {
					element.classList.remove(newClasses[i]);
				} //end if
			} //end for
		});
		//--
		return this;
		//--
	};

	$.fn.toggleClass = function(className) { // ok
		//--
		className = _Utils$.stringPureVal(className, true);
		if(className === '') {
			return this;
		} //end if
		//--
		this.forEach(element => { // ok
			const newClasses = className.split(' ');
			for(let i=0; i<newClasses.length; i++) {
				newClasses[i] = _Utils$.stringTrim(newClasses[i]);
				if((newClasses[i] !== '') && regexValidHtmlCssClass.test(newClasses[i])) {
					element.classList.toggle(newClasses[i]); // toggle the given class to the list, omitting any that are already present if is being add
				} //end if
			} //end for
		});
		//--
		return this;
		//--
	};

	$.fn.hasClass = function(className) { // ok
		//--
		className = _Utils$.stringPureVal(className, true);
		if(className === '') {
			return false;
		} //end if
		//--
		let doesHaveClass = false;
		this.forEach(element => { // ok
			if(!doesHaveClass) {
				if(!!element.classList.contains(className)) {
					doesHaveClass = true;
				} else {
					doesHaveClass = false;
				} //end if else
			} //end if
		});
		//--
		return !! doesHaveClass;
		//--
	};

	$.fn.on = function(evt, selectorOrFx, fxOrOptions, Options) { // ok
		//--
		const _m$ = '$.on';
		//--
		const enableDoubleTap = (element) => { // 'doubletap' emulates a 'dblclick' like event for tap devices
			if(!isTouchDevice()) {
				return;
			} //end if
			let lastTap = 0;
			let isActive = true;
			element.addEventListener('touchstart', (event) => {
				if(event.touches && event.touches.length > 1) { // multi-finger touch
					return;
				} //end if
				const now = Date.now();
				const delay = now - lastTap;
				if(isActive && (delay > 30) && (delay < 300)) {
					isActive = false;
					event.preventDefault();
					const doubleTapEvent = new CustomEvent('doubletap', {
						detail: {
							originalEvent: event,
						},
						bubbles: true,
					});
					element.dispatchEvent(doubleTapEvent);
					setTimeout(() => {
						isActive = true;
					}, 300);
				} //end if
				lastTap = now;
			});
		};
		//--
		evt = _Utils$.stringPureVal(evt, true).toLowerCase();
		if(evt === '') {
			_p$.warn(_N$, _m$, 'Event is Empty');
			return this;
		} //end if
		//--
		let isDelegate = false;
		let selector, fx, options;
		if(typeof(selectorOrFx) === 'function') { // 3 params
			selector = undefined;
			fx = selectorOrFx || undefined;
			options = fxOrOptions || undefined;
		} else { // 4 params
			selector = _Utils$.stringPureVal(selectorOrFx, true);
			if(selector === '') {
				_p$.warn(_N$, _m$, 'Selector is Empty');
				return this;
			} //end if
			if(typeof(fxOrOptions) !== 'function') {
				_p$.warn(_N$, _m$, 'CallBack Fx with Selector is Not a Function');
				return this;
			} //end if
			isDelegate = true;
			fx = (evt) => {
				const sel = selector;
				if(evt && evt.target && evt.target.matches(sel)) {
					const e = Object.create(evt);
					Object.defineProperty(e, 'currentTarget', {
						value: evt.target,
						writable: false,
					});
					Object.defineProperty(e, 'delegateTarget', {
						value: $(sel),
						writable: false,
					});
					Object.defineProperty(e, 'isDelegateTarget', {
						value: isDelegate,
						writable: false,
					});
					Object.defineProperty(e, 'originalEvent', {
						value: evt,
						writable: false,
					});
					fxOrOptions.call(evt.target, e);
				} //end if
			};
			options = Options || undefined;
		} //end if else
		//--
		if(typeof(fx) !== 'function') {
			_p$.warn(_N$, _m$, 'CallBack Fx is Not a Function');
			return this;
		} //end if
		//--
		let haveOpts = false;
		if(_Utils$.isObject(options)) {
			if((!_Utils$.isPlainScalarObject(options)) || _Utils$.isEmptyObject(options)) {
				_p$.warn(_N$, _m$, 'Options Object must be Plain/Scalar and Non-Empty');
				return this;
			} else {
				haveOpts = true;
			} //end if else
		} //end if
		//--
		const evts = evt.split(' ');
		this.forEach(element => { // ok
			for(let i=0; i<evts.length; i++) {
				evts[i] = _Utils$.stringTrim(evts[i]).toLowerCase();
				if(evts[i] !== '') {
					switch(evts[i]) { // {{{SYNC-CUSTOM-EVENTS-REMAP}}}
						case 'doubletap': // custom event, register handler below
							enableDoubleTap(element);
							break;
						case 'blur': // trick: for delegate 'blur' does not work, remap to 'focusout'
							evts[i] = 'focusout';
							break;
						case 'focus': // trick: for delegate 'focus' does not work, remap to 'focusin'
							evts[i] = 'focusin';
							break;
					} //end switch
					if(haveOpts) {
						element.addEventListener(evts[i], fx, options);
					} else {
						element.addEventListener(evts[i], fx);
					} //end if else
				} //end if
			} //end for
		});
		//--
		return this;
		//-- selector
	};

	$.fn.off = function(evt, fx, options) { // ok
		//--
		// important: after using off() with empty params - to remove all listeners - the object must be refreshed by selecting again because in this case it is using outerHTML()
		// important: to remove a listener by type the fx and options must be identical with the ones used in on() ... this is a limitation in browsers !
		//--
		const _m$ = '$.off';
		//--
		if(evt === undefined) {
			//--
			this.forEach(element => { // ok
				element.outerHTML = element.outerHTML; // remove all listeners
			});
			//--
			return this;
			//--
		} //end if
		//--
		evt = _Utils$.stringPureVal(evt, true).toLowerCase();
		if(evt === '') {
			_p$.warn(_N$, _m$, 'Event is Empty');
			return this;
		} //end if
		//--
		if(typeof(fx) !== 'function') {
			_p$.warn(_N$, _m$, 'CallBack Fx is Not a Function');
			return this;
		} //end if
		//--
		let haveOpts = false;
		if(_Utils$.isObject(options)) {
			if((!_Utils$.isPlainScalarObject(options)) || _Utils$.isEmptyObject(options)) {
				_p$.warn(_N$, _m$, 'Options Object must be Plain/Scalar and Non-Empty');
				return this;
			} else {
				haveOpts = true;
			} //end if else
		} //end if
		//--
		const evts = evt.split(' ');
		this.forEach(element => { // ok
			for(let i=0; i<evts.length; i++) {
				evts[i] = _Utils$.stringTrim(evts[i]).toLowerCase();
				if(evts[i] !== '') {
					switch(evts[i]) { // {{{SYNC-CUSTOM-EVENTS-REMAP}}}
						case 'blur': // trick: for delegate 'blur' does not work, remap to 'focusout'
							evts[i] = 'focusout';
							break;
						case 'focus': // trick: for delegate 'focus' does not work, remap to 'focusin'
							evts[i] = 'focusin';
							break;
					} //end switch
					if(haveOpts) {
						element.removeEventListener(evts[i], fx, options);
					} else {
						element.removeEventListener(evts[i], fx);
					} //end if else
				} //end if
			} //end for
		});
		//--
		return this;
		//--
	};

	$.fn.trigger = function(eventType, data) { // ok
		//--
		eventType = _Utils$.stringPureVal(eventType, true).toLowerCase();
		if(eventType === '') {
			return this;
		} //end if
		//--
		switch(eventType) { // {{{SYNC-CUSTOM-EVENTS-REMAP}}}
			case 'blur': // trick: for delegate 'blur' does not work, remap to 'focusout'
				eventType = 'focusout';
				break;
			case 'focus': // trick: for delegate 'focus' does not work, remap to 'focusin'
				eventType = 'focusin';
				break;
		} //end switch
		//--
		this.forEach(element => { // ok
			//--
			const event = new Event(eventType, {
				cancelable: true,
				bubbles: true,
			});
			//--
			if(_Utils$.isObject(data) && !_Utils$.isEmptyObject(data)) {
				Object.keys(data).forEach(key => { // ok
					event[key] = data[key]; // attach to the event object
				});
			} //end if
			//--
			setTimeout(() => {
				element.dispatchEvent(event);
			}, 1);
			//--
		});
		//--
		return this;
		//--
	};

	$.fn.find = function(selector) { // ok
		//--
		const output = [];
		//--
		selector = _Utils$.stringPureVal(selector, true);
		if(selector === '') {
			return $(output);
		} //end if
		//--
		this.forEach(element => { // ok
			let elems = [];
			try {
				elems = element.querySelectorAll(selector);
			} catch(err) {
				elems = [];
				if(dEBUG) {
					_p$.warn(_N$, '$.find', 'querySelectorAll Failed:', err);
				} //end if
			} //end try catch
			if(elems.length > 0) {
				for(let i=0; i<elems.length; i++) {
					output.push(elems[i]);
				} //end for
			} //end if
		});
		//--
		return $(output);
		//--
	};

	$.fn.parent = function(selector) { // ok
		//--
		const output = [];
		//--
		selector = _Utils$.stringPureVal(selector, true);
		//--
		this.forEach(element => { // ok
			if(output.indexOf(element.parentNode) === -1) {
				const elem = element.parentNode;
				let isOk = true;
				if(selector !== '') {
					if(!$(elem).is(selector)) {
						isOk = false;
					} //end if
				} //end if
				if(!!isOk) {
					output.push(elem);
				} //end if
			} //end if
		});
		//--
		return $(output);
		//--
	};

	$.fn.children = function(selector) { // ok
		//--
		const output = [];
		//--
		selector = _Utils$.stringPureVal(selector, true);
		//--
		let levels = 0;
		this.forEach(element => { // ok
			if(levels <= 0) { // only get 1st level child elements, children() should not traverse down all the dom as find()
				levels++;
				const elems = element.children;
				if(elems.length > 0) {
					for(let i=0; i<elems.length; i++) {
						let isOk = true;
						if(selector !== '') {
							if(!$(elems[i]).is(selector)) {
								isOk = false;
							} //end if
						} //end if
						if(!!isOk) {
							output.push(elems[i]);
						} //end if
					} //end for
				} //end if
			} //end if
		});
		//--
		return $(output);
		//--
	};

	$.fn.first = function() { // ok
		//--
		return this.length > 0 ? $(this[0]) : $([]);
		//--
	};

	$.fn.last = function() { // ok
		//--
		return this.length > 0 ? $(this[this.length - 1]) : $([]);
		//--
	};

	$.fn.eq = function(index) { // ok
		//-- index is mandatory ; jQuery compatibility, use also backward index if negative
		if((index === undefined) || (!_Utils$.isFiniteSafeInteger(index))) {
			return $([]);
		} //end if
		//--
		index = _Utils$.format_number_int(index);
		if(index < 0) {
			index = Math.max(0, this.length + index); // handle negative indexes
		} //end if
		//--
		if((index < 0) || (this.length <= 0) || (index > (this.length - 1))) {
			return $([]);
		} //end if
		//--
		return $(this[index] ?? []);
		//--
	};

	$.fn.get = function(index) { // ok
		//-- index is optional
		if(index === undefined) {
			const out = [];
			out.push(...this);
			return out;
		} //end if
		//--
		if(!_Utils$.isFiniteSafeInteger(index)) {
			return null;
		} //end if
		//--
		return this[index] ?? null;
		//--
	};

	$.fn.map = function(callback) { // ok
		//--
		return $(Array.prototype.concat.apply([], Array.prototype.map.call(this, function (ele, i) { return callback.call(ele, i, ele); })));
		//--
	};

	$.fn.each = function(fx) { // ok
		//--
		if(typeof(fx) !== 'function') {
			_p$.warn(_N$, '$.each', 'CallBack Fx is Not a function');
			return;
		} //end if
		//--
		for(let i=0; i<this.length; i++) { // iterate through the set of matched elements
			if(fx.call(this[i], i, this[i]) === false) { // apply the callback function
				return;
			} //end if
		} //end for
		//--
	};

	$.fn.serialize = function() { // ok
		//-- {{{SYNC-JS-SERIALIZE}}}
		if(!this[0]) {
			return '';
		} //end if
		//--
		const form = this[0] || false;
		//--
		let queryString = '';
		if(isDomElement(form)) {
			if(form.nodeName.toLowerCase() === 'form') { // only if element is a form
			//	queryString = _Utils$.url_serialize(new FormData(form)); // ~ ok, basic only, can't encode nested objects or arrays
			//	queryString = serializeParam(serializeFormAsObjArray(form)); // ok, not using FormData
				queryString = serializeParam(formDataToArray(new FormData(form))); // ok, passing as array[object[name,value]...]
			} //end if
		} //end if
		//--
		return queryString; // serialized data
		//--
	};

	$.fn.serializeArray = function() { // ok
		//-- {{{SYNC-JS-SERIALIZE}}}
		if(!this[0]) {
			return '';
		} //end if
		//--
		const form = this[0];
		//--
		let output = {};
		if(isDomElement(form)) {
			if(form.nodeName.toLowerCase() === 'form') { // only if element is a form
				output = serializeFormAsObjArray(form);
			} //end if
		} //end if
		//--
		return output;
		//--
	};

	//-- standard
	$.param      = serializeParam; // export to $
	//-- extra
	$.strPureVal = _Utils$.stringPureVal;
	$.nl2br      = _Utils$.nl2br;
	$.escapeHtml = _Utils$.escape_html;
	$.escapeJs   = _Utils$.escape_js;
	$.escapeUrl  = _Utils$.escape_url;
	//-- #

	Object.freeze($);
	Object.seal($);

	//==

	/**
	 * Serialize Form as Arr Object (jQI mode)
	 *
	 * @memberof smartJ$Dom
	 * @method serializeFormAsArrObj
	 * @static
	 * @arrow
	 *
	 * @param 	{String} 	formID 					The element ID of the Form to be serialized
	 * @param 	{String} 	rKey 					The object root key ; Optional ; if not specified will be set as 'data' ; '#' is the object metainfo
	 * @return 	{Object} 	 						Serialized data: ex: { "#":{ "levels": 2, "keys":6, "size":11}, "data":{...} }
	 */
	const serializeFormAsArrObj = (formID, rKey) => { // ok
		//-- r.20241226.2358
		formID = _Utils$.stringPureVal(formID, true);
		formID = _Utils$.create_htmid(formID);
		if(formID === '') {
			return null;
		} //end if
		//--
		rKey = _Utils$.stringPureVal(rKey, true);
		if(rKey === '') {
			rKey = 'formData';
		} //end if
		//--
		let a = $('form#' + formID).serializeArray();
		if(!_Utils$.isArray(a)) {
			return {};
		} //end if
		if(a.length <= 0) {
			return {};
		} //end if
		if(a.length > 16384) {
			return {};
		} //end if
		//--
		let o = {};
		let i = 0;
		let l = 0; // array levels
		a.forEach((val, idx) => { // ok
			let n = _Utils$.stringTrim(val['name']);
			let z = '';
			let isTypeArr = false;
			let isTypeObj = false;
			if(n !== '') {
				if(_Utils$.stringEndsWith(n, '[]')) { // []
					isTypeArr = true;
					if(n.length > 2) {
						n = n.substring(0, n.length-2);
					} else {
						n = '';
					} //end if
				} else if(_Utils$.stringEndsWith(n, ']')) { // [key]
					isTypeObj = true;
					if(n.length > 3) {
						let at = n.split('[')
						n = _Utils$.stringPureVal(at[0]);
						z = _Utils$.stringCharTrim(_Utils$.stringPureVal(at[1]), ']');
					} else {
						n = '';
					} //end if
				} //end if
			} //end if
			n = _Utils$.stringTrim(n);
			if(n !== '') {
				const v = _Utils$.stringPureVal(val['value']); // do not trim, preserve the value as it is !
				if(!!isTypeArr) { // arr
					if(o[n] !== undefined) {
						if(!o[n].push) {
							o[n] = [o[n]];
						} //end if
						o[n].push(v);
						l = Math.max(l, o[n].length); // 2..n levels
					} else {
						o[n] = [v];
						l = Math.max(l, 1); // 1st level
						i++; // increment keys just on 1st level
					} //end if else
				} else if((!!isTypeObj) && (z !== '')) { // obj
					if(o[n] !== undefined) {
						o[n][z] = v;
						// do not increment here levels or keys after object initialization
					} else {
						o[n] = {};
						o[n][z] = v;
						l = Math.max(l, 1); // 1st level only
						i++; // increment keys just on 1st level
					} //end if else
				} else {
					o[n] = v; // scalar value
					i++; // increment keys for any scalar value
				} //end if else
			} //end if
		});
		//--
		const obj = {};
		obj['#'] = { levels: l, keys: i, size: a.length }; // levels are the max sub-key levels
		obj[rKey] = o;
		//--
		return obj;
		//--
	}; //END
	_C$.serializeFormAsArrObj = serializeFormAsArrObj; // export

	//==

	// detects if the Browser supports LocalStorage/SessionStorage and returns the selected one or fallback if any available
	const storageObject = (isSession) => { // ES6
		//--
		const haveLStorage = !! ((window.localStorage   != undefined) && (typeof(localStorage)   === 'object')); // Html5 ;  5 Mb ; Same tab   ; Expires: On tab close
		const haveSStorage = !! ((window.sessionStorage != undefined) && (typeof(sessionStorage) === 'object')); // Html5 ; 10 Mb ; Any Window ; Expires: Never or on Browser Clear Cache manually
		//--
		let storage = null;
		//--
		if(isSession === true) {
			if(haveSStorage) {
				storage = sessionStorage; // session storage selected
			} else if(haveLStorage) {
				storage = localStorage; // fallback
			} //end if else
		} else {
			if(haveLStorage) {
				storage = localStorage; // local storage selected
			} else if(haveSStorage) {
				storage = sessionStorage; // fallback
			} //end if else
		} //end if
		//--
		if(!storage) {
			if(dEBUG) {
				_p$.warn(_N$, 'storageObject', 'isSession:', isSession, 'WARN: No Browser Storage Available'); // don't show this in console except if debug ON
			} //end if
		} //end if
		//--
		return storage;
		//--
	}; //END
	// no export

	// returns a htmid formatted key or empty string
	const storageSafeKey = (key) => {
		//--
		key = _Utils$.stringPureVal(key, true); // cast to string, trim
		if(key === '') {
			return '';
		} //end if
		//--
		key = _Utils$.create_htmid(key);
		key = _Utils$.stringCharTrim(key, '-');
		key = _Utils$.stringCharTrim(key, '_');
		//--
		return _Utils$.stringTrim(key);
		//--
	}; //END
	// no export

	/**
	 * Get a LocalStorage/SessionStorage item from Browser by Key and return it's Value
	 *
	 * @memberof smartJ$Dom
	 * @method storageGet
	 * @static
	 *
	 * @param 	{String} 	key 			The Local Storage item Key
	 * @param 	{Boolean} 	isSession 		If set to TRUE will use the sessionStorage otherwise will use the localStorage, with fallback if possible
	 * @return 	{String} 					The Local Storage item Value
	 */
	const storageGet = (key, isSession=false) => { // ES6
		//--
		const _m$ = 'storageGet';
		//--
		key = storageSafeKey(key);
		if(key === '') {
			_p$.warn(_N$, _m$, 'isSession:', isSession, 'WARN: Empty or Invalid Key: `' + key + '`');
			return '';
		} //end if
		//--
		let val = null;
		try {
			const storage = storageObject(!!isSession);
			if(storage) {
				val = _Utils$.stringPureVal(storage.getItem(key)); // do not trim, preserve the value
			} //end if
		} catch(err) {
			_p$.error(_N$, _m$, 'isSession:', isSession, 'ERR: Failed [key: `' + key + '`]:', err);
			return '';
		} //end try catch
		//--
		return _Utils$.stringPureVal(val, true);
		//--
	}; //END
	_C$.storageGet = storageGet; // export

	/**
	 * Set a LocalStorage/SessionStorage item in Browser by Key and Value
	 *
	 * @memberof smartJ$Dom
	 * @method storageSet
	 * @static
	 *
	 * @param 	{String} 	key 			The Local Storage item Key
	 * @param 	{String} 	val 			The Local Storage item Value
	 * @param 	{Boolean} 	isSession 		If set to TRUE will use the sessionStorage otherwise will use the localStorage, with fallback if possible
	 * @return 	{Boolean} 					TRUE on success and FALSE on failure
	 */
	const storageSet = (key, val, isSession=false) => { // ES6
		//--
		const _m$ = 'storageSet';
		//--
		key = storageSafeKey(key);
		if(key === '') {
			_p$.warn(_N$, _m$, 'isSession:', isSession, 'WARN: Empty or Invalid Key: `' + key + '`');
			return false;
		} //end if
		//--
		val = _Utils$.stringPureVal(val, true); // cast to string, trim
		//--
		let ok = false;
		try {
			const storage = storageObject(!!isSession);
			if(storage) {
				storage.setItem(key, val);
				ok = true;
			} //end if
		} catch(err){
			ok = false;
			_p$.error(_N$, _m$, 'isSession:', isSession, 'ERR: Failed [key: `' + key + '`]:', err);
		} //end try catch
		//--
		return !! ok;
		//--
	}; //END
	_C$.storageSet = storageSet; // export

	/**
	 * Unset a LocalStorage/SessionStorage item from Browser by Key
	 *
	 * @memberof smartJ$Dom
	 * @method storageUnset
	 * @static
	 *
	 * @param 	{String} 	key 			The Local Storage item Key
	 * @param 	{Boolean} 	isSession 		If set to TRUE will use the sessionStorage otherwise will use the localStorage, with fallback if possible
	 * @return 	{Boolean} 					TRUE on success and FALSE on failure
	 */
	const storageUnset = (key, isSession=false) => { // ES6
		//--
		const _m$ = 'storageUnset';
		//--
		key = storageSafeKey(key);
		if(key === '') {
			_p$.warn(_N$, _m$, 'isSession:', isSession, 'WARN: Empty or Invalid Key: `' + key + '`');
			return false;
		} //end if
		//--
		let ok = false;
		try {
			const storage = storageObject(!!isSession);
			if(storage) {
				storage.removeItem(key);
				ok = true;
			} //end if
		} catch(err){
			ok = false;
			_p$.error(_N$, _m$, 'isSession:', isSession, 'ERR: Failed [key: `' + key + '`]:', err);
		} //end try catch
		//--
		return !! ok;
		//--
	}; //END
	_C$.storageUnset = storageUnset; // export

	//==

	const overlayValidID = (overlayId=null) => {
		//--
		const sfOverlayID = 'smart-esQuery-Overlay';
		//--
		overlayId = _Utils$.stringPureVal(overlayId, true); // cast to string, trim
		if(overlayId !== '') {
			overlayId = _Utils$.create_htmid(overlayId);
		} //end if
		if(overlayId === '') {
			overlayId = String(sfOverlayID);
		} //end if
		//--
		return String(overlayId);
		//--
	}; //END
	// no export

	const overlayShow = (overlayId=null, innerHtml='', cssOverlayBgColor='#FFFFFF', cssOverlayOpacity=0.1) => { // ES6
		//--
		const the_style = 'style="display: none; position: fixed; top: -50px; left: -50px; width: 1px; height: 1px; background: ' + _Utils$.escape_html(_Utils$.hex2rgba(cssOverlayBgColor, cssOverlayOpacity)) + '; backdrop-filter: blur(1px);"'; // {{{SYNC-OVERLAY}}}
		//--
		overlayId = overlayValidID(overlayId);
		//--
		$('#' + overlayId).remove(); // remove any instance if previous exist
		//--
		const overlay = $('<div id="' + _Utils$.escape_html(overlayId) + '" ' + the_style + '></div>').css({ 'z-index': 2147400000, 'position': 'fixed', 'top': '0px', 'left': '0px', 'width': '100%', 'height': '100%' }).hide();
		$('body').append(overlay);
		$('#' + overlayId).html('<div style="width:100%; position:fixed; top:25px; left:0px;"><center><div>' + innerHtml + '</div></center></div>');
		//--
		overlay.show();
		//--
		return overlay;
		//--
	}; //END
	_C$.overlayShow = overlayShow; // export

	const overlayClear = (overlayId=null) => { // ES6
		//--
		overlayId = overlayValidID(overlayId);
		$('#' + overlayId).empty().html('');
		//--
	}; //END
	_C$.overlayClear = overlayClear; // export

	const overlayHide = (overlayId=null) => { // ES6
		//--
		overlayId = overlayValidID(overlayId);
		const overlay = $('#' + overlayId).empty().html('');
		overlay.css({ 'z-index': 1, 'position': 'fixed', 'top': '-50px', 'left': '-50px', 'width': 1, 'height': 1 }).hide();
		overlay.remove(); // remove the instance
	//	console.log($('#' + overlayId)); // test if overlay still exists
		//--
	}; //END
	_C$.overlayHide = overlayHide; // export

	//==

	/**
	 * Make a Select List ReadOnly by marking all non-selected options as disabled
	 *
	 * @memberof smartJ$Dom
	 * @method selectReadOnly
	 * @static
	 * @arrow
	 *
	 * @param 	{String} 	$elem 						The esQuery / jQuery select element to apply this method to ; expects: `<select><option>...</select>`
	 * @param 	{Boolean} 	readOnly 					Default is TRUE ; if FALSE will revert the Read-Only attributes
	 */
	const selectReadOnly = ($elem, readOnly=true) => {
		//--
		const _m$ = 'selectReadOnly';
		//--
		if($elem.length <= 0) {
			_p$.warn(_N$, _m$, 'Element is Empty');
			return;
		} //end if
		try {
			if($elem.is('select') !== true) {
				_p$.warn(_N$, _m$, 'Element is Not a Select List');
				return;
			} //end if
			if(readOnly === false) {
				$elem.removeAttr('readonly').find('option').each((idx, elm) => {
					$(elm).prop('disabled', false);
				});
			} else {
				$elem.attr('readonly', '').find('option').each((idx, elm) => {
					const $elm = $(elm);
					if(!$elm.prop('selected')) {
						$elm.prop('disabled', true);
					} //end if
				});
			} //end if
		} catch(err) {
			_p$.error(_N$, _m$, 'ERR:', err);
		} //end try catch
		//--
	}; //END
	_C$.selectReadOnly = selectReadOnly; // export

	/**
	 * Converts a Date Field to a Smart Date Field
	 * Requires in HTML: an input type date that will display ISO yyyy-mm-dd date instead as browser locales as mm/dd/yyyy or mm.dd.yyyy.
	 *
	 * @memberof smartJ$Dom
	 * @method dateSmartField
	 * @static
	 * @arrow
	 *
	 * @param 	{String} 	elem 						The esQuery/jQuery element selector to apply this method to ; expects: `<input type="date">`
	 */
	const dateSmartField = (elem) => {
		//--
		const _m$ = 'dateSmartField';
		//--
		if(elem.length <= 0) {
			_p$.warn(_N$, _m$, 'Element is Empty');
			return;
		} //end if
		try {
			const $elem = $(elem);
			if(($elem.length <= 0) || ($elem.is('input') !== true) || ($elem.attr('type') !== 'date')) {
				_p$.warn(_N$, _m$, 'Element is Not an Input type Date');
				return;
			} //end if
			//--
			const min = _Utils$.stringPureVal($elem.attr('min'), true);
			const max = _Utils$.stringPureVal($elem.attr('max'), true);
			const step = _Utils$.stringPureVal($elem.attr('step'), true);
			if(!$elem.prop('readonly')) {
				$elem.addClass('ux-fake-readonly');
			} //end if
			$elem.attr('data-readonly', $elem.prop('readonly') ? 'true' : 'false').attr('data-min', min).attr('data-max', max).attr('data-step', step).attr('placeholder', 'yyyy-mm-dd');
			$elem.removeAttr('step').removeAttr('max').removeAttr('min').attr('type', 'text');
			$elem.prop('readonly', true);
			//--
			$elem.on('click focusin', (evt) => {
				const $tgt = $(evt.currentTarget);
				const readOnly = _Utils$.stringPureVal($tgt.attr('data-readonly'), true);
				if(readOnly === 'true') {
					return;
				} //end if
				const dataMin = _Utils$.stringPureVal($tgt.attr('data-min'), true);
				const dataMax = _Utils$.stringPureVal($tgt.attr('data-max'), true);
				const dataStep = _Utils$.stringPureVal($tgt.attr('data-step'), true);
				$tgt.prop('readonly', false);
				$tgt.attr('type', 'date').attr('min', dataMin).attr('max', dataMax).attr('step', dataStep);
				setTimeout(() => {
					try {
						$tgt.get(0).showPicker();
					} catch(er){}
				}, 125);
			}).on('blur focusout uxmreadonly', (evt) => { // hint: when this type of field is managed by prop readonly outside, needs a .trigger('blur') or .trigger('focusout') to manage clearing the css class .ux-fake-readonly if required
				const $tgt = $(evt.currentTarget);
				setTimeout(() => {
					const readOnly = _Utils$.stringPureVal($tgt.attr('data-readonly'), true);
					if(readOnly === 'true') {
						$elem.removeClass('ux-fake-readonly');
					} else {
						$elem.addClass('ux-fake-readonly');
					} //end if
					$tgt.removeAttr('step').removeAttr('max').removeAttr('min').attr('type', 'text');
					$tgt.prop('readonly', true);
				}, 250); // bug fix: in Firefox if opening calendar and not selecting a date, then closing the calendar, will not re-open if the timeout is not at least 200 ; use 250 to be safe !
			});
		} catch(err) {
			_p$.error(_N$, _m$, 'ERR:', err);
		} //end try catch
		//--
	}; //END
	_C$.dateSmartField = dateSmartField; // export

	/**
	 * Converts all Date Fields of type .ux-date-field to Smart Date Fields
	 * See: dateSmartField()
	 *
	 * @memberof smartJ$Dom
	 * @method dateSmartsFields
	 * @static
	 * @arrow
	 *
	 */
	const dateSmartsFields = (className) => {
		//--
		const _m$ = 'dateSmartsFields';
		//--
		className = _Utils$.stringTrim(_Utils$.create_htmid(_Utils$.stringPureVal(className, true)));
		if(className === '') {
			_p$.warn(_N$, _m$, 'ClassName is Empty or Invalid');
			return '';
		} //end if
		//--
		$('input[type=date].' + className).each((idx, elem) => {
			dateSmartField(elem);
		});
		//--
	}; //END
	_C$.dateSmartsFields = dateSmartsFields; // export

	//==

	if(param_useJQuery === true) {

		const $$ = jQuery; // export

		$$.browser = getBrowserInfo(); // export to jQuery

		$$.event.special.doubletap = { // ok ; export to jQuery ; {{{SYNC-EVENT-DOUBLETAP}}} ; gist.github.com/attenzione/7098476
			bindType: 'touchend',
			delegateType: 'touchend',
			handle: function(event) {
				if(event.touches && event.touches.length > 1) { // multi-finger touch
					return;
				} //end if
				const handleObj = event.handleObj;
				const targetData = $.data(event.target);
				const now = new Date().getTime();
				const delta = targetData.lastTouch ? now - targetData.lastTouch : 0;
				if((delta > 30) && (delta < 300)) {
					targetData.lastTouch = null;
					event.type = handleObj.origType;
					['clientX', 'clientY', 'pageX', 'pageY'].forEach(function(property) { // ok
						event[property] = event.originalEvent.changedTouches[0][property];
					});
					handleObj.handler.apply(this, arguments); // let jQuery handle the triggering of 'doubletap' event handlers
				} else {
					targetData.lastTouch = now;
				} //end if else
			} //end function
		};

		$$.fn.outerHtml = function(content) { // ok ; export to jQuery ; extra
			//--
			if(content === undefined) {
				return this.prop('outerHTML') || null; // if content is not provided, return outer html content of first element
			} //end if
			//--
			content = _Utils$.stringPureVal(content);
			this.prop('outerHTML', content);
			//--
			return this;
			//--
		};

		//-- extra
		$$.fetch      = fAjax;
		$$.strPureVal = _Utils$.stringPureVal;
		$$.nl2br      = _Utils$.nl2br;
		$$.escapeHtml = _Utils$.escape_html;
		$$.escapeJs   = _Utils$.escape_js;
		$$.escapeUrl  = _Utils$.escape_url;
		//--

		//--
		_C$.$ = $$; // jQuery
		//--

		if(dEBUG) {
			_p$.info(_N$, 'Using jQuery as Dom Selector');
		} //end if

	} else {

		if(dEBUG) {
			_p$.info(_N$, 'Using smart.esQuery as Dom Selector');
		} //end if

		_C$.$ = $; // export

	} //end if else

	//==

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

}}; //END CLASS

window.smartJ$Dom = smartJ$Dom; // global export

//==================================================================
//==================================================================

// #END
