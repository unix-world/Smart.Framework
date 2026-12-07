
// oauth2 :: formRecord Handler
// (c) 2023-present unix-world.org
// v.20261110

const oauth2FormHandler = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'oauth2FormHandler';
	const VER = '20261110';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Ba$eConv = smartJ$BaseConv;
	const _Crypto$Hash = smartJ$CryptoHash;
	const _Dom$ = smartJ$Dom;
	const $ = _Dom$.$;
//	const $ = jQuery;
	const _BwUtils$ = smartJ$Browser;

	const translations = {
		language: 			'en',
		notice: 			'Notice',
		btnStep1: 			'Step 1: Get the Authorization Code from the OAuth2 Server',
		btnStep2: 			'Step 2: Initialize OAuth2 Tokens and Save the OAuth2 APP',
		errIdEmpty: 		'OAuth2 APP ID is empty or have an invalid length',
		errIdInvalid: 		'OAuth2 APP ID contains invalid characters',
		errDescription: 	'OAuth2 APP Description is empty or too short',
		errO2ClientId: 		'OAuth2 Client ID is empty',
		errO2ClientSecret: 	'OAuth2 Client Secret is empty',
		errO2UrlRedirect: 	'OAuth2 Redirect URL is empty',
		errO2UrlAuth: 		'OAuth2 Auth URL is empty or invalid',
		errO2UrlToken: 		'OAuth2 Token URL is empty or invalid',
		errO2Code: 			'OAuth2 Authorization Code is empty',
		errO2Verifier: 		'OAuth2 Code Verifier is Empty or Invalid',
		errO2PCKEMethod: 	'OAuth2 PKCE Method is Invalid',
		errO2PCKEChallenge: 'OAuth2 PKCE Challenge Hash is Empty for Method',
		errFormStep: 		'Error: Invalid Step for this Form',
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

	let UrlActions = '';

	let TplAuthParamsUrl = ''; // init
	let TplAuthCPartUrl = ''; // init
	let RegexExprValidApiID = /^[\x21-\x7E]{5,127}$/g; // init ; before x20 are only special characters ; x20 is space, exclude ; last is 7F (delete, special)

	let CsrfState = '';
	let CsrfCookieName = '';
	let CsrfCookieValue = '';

	let theDataStepOne = null;
	let theDataStepTwo = null;
	let submitStep = 0;

	const validateUrl = (url) => { // {{{SYNC-OAUTH2-VALIDATE-URL}}}
		url = _Utils$.stringPureVal(url, true); // +trim
		if((url.length < 15) || (url.length > 255)) {
			return false;
		} //end if
		if(url.indexOf('https://') !== 0) { // security check
			return false;
		}
		return true;
	};

	const notificationDialog = (msg) => {
		_BwUtils$.GrowlNotificationAdd(translations.notice, _Utils$.escape_html(_Utils$.stringPureVal(msg, true)), null, 3500, false);
	};

	const readDataStepOne = () => {
		theDataStepOne = null;
		const theApiId = _Utils$.stringPureVal($('input#api_id').val() || '', true);
		if((theApiId == '') || (theApiId.length < 5) || (theApiId.length > 127)) {
			notificationDialog(translations.errIdEmpty + (theApiId ? ': `' + theApiId + '`' : ''));
			return false;
		}
		if(!theApiId.match(RegexExprValidApiID)) {
			notificationDialog(translations.errIdInvalid + ': `' + theApiId + '`');
			return false;
		}
		const theDescription = _Utils$.stringPureVal($('textarea#api_desc').val() || '', true);
		if((theDescription == '') || (theDescription.length < 10)) {
			notificationDialog(translations.errDescription);
			return null;
		}
		const theClientId = _Utils$.stringPureVal($('input#oauth2_client_id').val() || '', true);
		if(theClientId == '') {
			notificationDialog(translations.errO2ClientId);
			return null;
		}
		const theClientSecret = _Utils$.stringPureVal($('input#oauth2_client_secret').val() || '', true);
		if(theClientSecret == '') {
			notificationDialog(translations.errO2ClientSecret);
			return null;
		}
		const theScope = _Utils$.stringPureVal($('input#oauth2_scope').val() || '', true); // can be empty
		const oauth2UrlRedirect = _Utils$.stringPureVal($('input#oauth2_url_redirect').val() || '', true);
		if(oauth2UrlRedirect == '') {
			notificationDialog(translations.errO2UrlRedirect);
			return null;
		}
		const oauth2UrlAuth = _Utils$.stringPureVal($('input#oauth2_url_auth').val() || '', true);
		if((oauth2UrlAuth == '') || (!validateUrl(oauth2UrlAuth))) {
			notificationDialog(translations.errO2UrlAuth);
			return false;
		}
		const oauth2UrlToken = _Utils$.stringPureVal($('input#oauth2_url_token').val() || '', true);
		if((oauth2UrlToken == '') || (!validateUrl(oauth2UrlToken))) {
			notificationDialog(translations.errO2UrlToken);
			return null;
		}
		return {
			theApiId: theApiId,
			theDescription: theDescription,
			theClientId: theClientId,
			theClientSecret: theClientSecret,
			theScope: theScope,
			oauth2UrlRedirect: oauth2UrlRedirect,
			oauth2UrlAuth: oauth2UrlAuth,
			oauth2UrlToken: oauth2UrlToken,
		}
	};

	const readDataStepTwo = () => {
		theDataStepTwo = null;
		const theCode = _Utils$.stringPureVal($('input#oauth2_code').val() || '', true);
		if(theCode == '') {
			notificationDialog(translations.errO2Code);
			return null;
		}
		return {
			theCode: theCode,
		}
	};

	const btnHandlerSubmit = () => { // used by submit button
		const csrfState = String(CsrfState || '');
		const csrfCookieName = String(CsrfCookieName || '');
		const csrfCookieValue = String(CsrfCookieValue || '');
		submitStep = _Utils$.format_number_int(submitStep);
		const $elemId = $('span#btn-submit-label');
		if(submitStep <= 0) {
			submitStep = 1;
			$elemId.text(translations.btnStep1);
		} else if(submitStep == 1) {
			theDataStepOne = readDataStepOne();
			if(!theDataStepOne) {
				return false;
			}
			const oauth2UrlRedirect = _Utils$.stringPureVal(theDataStepOne.oauth2UrlRedirect, true);
			let isStandaloneUri = true;
			if((oauth2UrlRedirect.indexOf('https://') === 0) || (oauth2UrlRedirect.indexOf('http://') === 0)) {
				isStandaloneUri = false;
			}
			let oauth2UrlAuth = _Utils$.stringPureVal(theDataStepOne.oauth2UrlAuth, true);
			if((oauth2UrlAuth == '') || (!validateUrl(oauth2UrlAuth))) {
				notificationDialog(translations.errO2UrlAuth);
				return false;
			}
			oauth2UrlAuth = new URL(String(oauth2UrlAuth));
			const fragUrlAuth = String(_Utils$.stringPureVal(oauth2UrlAuth.hash || '', true)).substring(1); // eliminate # from fragment
			oauth2UrlAuth.hash = ''; // clear fragment
			oauth2UrlAuth = String(oauth2UrlAuth); // rewrite url without fragment
			const settingsUrlAuth = new URLSearchParams(fragUrlAuth);
			let usePKCE = true;
			let methodPKCE = 'S256'; // default, wide supported
			for(const [kk, vv] of settingsUrlAuth) {
				if(kk === 'skip-PKCE') {
					if(!!vv) {
						usePKCE = false;
					}
				} else if(kk === 'method-PKCE') {
					if(!!vv) {
						methodPKCE = _Utils$.stringPureVal(vv, true);
					}
				}
			}
			if(oauth2UrlAuth.indexOf('?') == -1) {
				oauth2UrlAuth += '?';
			} else {
				oauth2UrlAuth += '&';
			}
			const theApiId = _Utils$.stringPureVal(theDataStepOne.theApiId, true);
			if(theApiId == '') {
				notificationDialog(translations.errIdEmpty);
				return false;
			}
			const cId = _Utils$.stringPureVal(theDataStepOne.theClientId, true);
			if(cId == '') {
				notificationDialog(translations.errO2ClientId);
				return false;
			}
			oauth2UrlAuth += _Utils$.renderMarkersTpl(_Utils$.stringPureVal(TplAuthParamsUrl), {
					'CLIENT-ID': 				String(cId || ''),
					'SCOPE': 					_Utils$.stringPureVal(theDataStepOne.theScope, true),
					'REDIRECT-URI': 			_Utils$.stringPureVal(oauth2UrlRedirect, true),
					'STATE': 					_Utils$.stringPureVal(csrfState, true),
				},
				true
			);
			const cVfy = _Ba$eConv.base_from_hex_convert(_Crypto$Hash.hmac('sha3-384', _Utils$.strRot13(_Ba$eConv.b64s_enc(theApiId)), cId), 62); // {{{SYNC-OAUTH2-CODE-VERIFIER}}}
			if((_Utils$.stringTrim(cVfy) == '') || (cVfy.length < 43) || (cVfy.length > 128)) {
				notificationDialog(translations.errO2Verifier);
				return false;
			} //end if
			let cChl = '';
			let chB64u = true;
			methodPKCE = _Utils$.stringTrim(methodPKCE.toUpperCase());
			switch(methodPKCE) { // {{{SYNC-OAUTH2-CHALLENGE-METHODS}}}
				case 'S224':
					cChl = _Crypto$Hash.sha224(cVfy, true);
					break;
				case 'S256': // most common
					cChl = _Crypto$Hash.sha256(cVfy, true);
					break;
				case 'S384':
					cChl = _Crypto$Hash.sha384(cVfy, true);
					break;
				case 'S512':
					cChl = _Crypto$Hash.sha512(cVfy, true);
					break;
				case '3S224':
					cChl = _Crypto$Hash.sh3a224(cVfy, true);
					break;
				case '3S256':
					cChl = _Crypto$Hash.sh3a256(cVfy, true);
					break;
				case '3S384':
					cChl = _Crypto$Hash.sh3a384(cVfy, true);
					break;
				case '3S512':
					cChl = _Crypto$Hash.sh3a512(cVfy, true);
					break;
				case 'PLAIN':
					cChl = cVfy;
					chB64u = false;
					methodPKCE = methodPKCE.toLowerCase(); // plain, lowercase
					break;
				default: // invalid
					notificationDialog(translations.errO2PCKEMethod + ': `' + methodPKCE + '`');
					return false;
			}
			if(!!chB64u) {
				cChl = _Ba$eConv.b64_to_b64s(cChl, false); // b64u
			}
			if(!cChl) {
				notificationDialog(translations.errO2PCKEChallenge + ': `' + methodPKCE + '`');
				return false;
			}
			if(usePKCE === true) {
				oauth2UrlAuth += _Utils$.renderMarkersTpl(_Utils$.stringPureVal(TplAuthCPartUrl), {
						'CODE-CHALLENGE': 		String(cChl || ''),
						'METHOD-CHALLENGE': 	String(methodPKCE || ''),
					},
					true
				);
			}
			oauth2UrlAuth += '&';
			$('div.form-step1').each((index, element) => {
				$(element).find('input[type=text],textarea').prop('readonly', true);
			});
			$('div.form-step2').each((index, element) => {
				$(element).show();
			});
			submitStep++;
			$elemId.text(translations.btnStep2);
			if(!isStandaloneUri) {
				_BwUtils$.setCookie(csrfCookieName, csrfCookieValue);
			}
			_BwUtils$.PopUpLink(oauth2UrlAuth, 'oauth2_wnd_auth', 0.75, 0.7, 1, 1);
		} else if(submitStep == 2) {
			theDataStepTwo = readDataStepTwo();
			if(!theDataStepTwo) {
				return false;
			}
			$('div.form-step2').each((index, element) => {
				$(element).find('input[type=text],textarea').prop('readonly', true);
			});
			$('button#btn-submit-btn').prop('disabled', true);
			submitStep++;
			_BwUtils$.SubmitFormByAjax('oauth2_form', String(UrlActions || ''), 'yes');
		} else {
			notificationDialog(translations.errFormStep + ': ' + submitStep);
		}
		return false;
	};
	_C$.btnHandlerSubmit = btnHandlerSubmit; // export

	const btnHandlerCancel = () => { // use by the cancel button
		if(submitStep === 2) {
			const $frmStep1 = $('div.form-step1');
			const $frmStep2 = $('div.form-step2');
			$frmStep2.each((index, element) => {
				$(element).find('input[type=text],textarea').prop('readonly', false).val('');
			});
			$frmStep2.each((index, element) => {
				$(element).hide();
			});
			$frmStep1.each((index, element) => {
				$(element).find('input[type=text],textarea').prop('readonly', false);
			});
			submitStep--;
		} else {
			const isModalOrPopUp = !! (_BwUtils$.WindowIsiFrame() || _BwUtils$.WindowIsPopup());
			if(isModalOrPopUp) {
				_BwUtils$.CloseDelayedModalPopUp();
			} else {
				try { history.back(); } catch(err){}
			}
		}
		return false;
	};
	_C$.btnHandlerCancel = btnHandlerCancel; // export

	const submitFormReset = () => { // if form submit failed on step 3, call this method to reset the step back to 2
		if(submitStep === 3) {
			submitStep--;
			$('button#btn-submit-btn').prop('disabled', false);
		} //end if
	};
	_C$.submitFormReset = submitFormReset; // export

	const initForm = (regexExprValidApiID, tplAuthParamsUrl, tplAuthCPartUrl, csrfState, csrfCookieName, csrfCookieValue, urlActions) => { // inits the form
		RegexExprValidApiID 	= regexExprValidApiID;
		TplAuthParamsUrl 		= tplAuthParamsUrl;
		TplAuthCPartUrl 		= tplAuthCPartUrl;
		CsrfState 				= csrfState;
		CsrfCookieName 			= csrfCookieName;
		CsrfCookieValue 		= csrfCookieValue;
		UrlActions 				= urlActions;
		$('div.form-step2').hide();
		btnHandlerSubmit();
	};
	_C$.initForm = initForm; // export

	const setFormOauth2Code = (code) => { // used by getCode as a callback ; returns boolean
		code = _Utils$.stringPureVal(code, true);
		if(code == '') {
			return false;
		}
		$('input#oauth2_code').val(code).prop('readonly', true);
		return !! _Utils$.stringPureVal($('input#oauth2_code').val(), true);
	};
	_C$.setFormOauth2Code = setFormOauth2Code; // export

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

}}; //END CLASS

window.oauth2FormHandler = oauth2FormHandler; // global export

// #END
