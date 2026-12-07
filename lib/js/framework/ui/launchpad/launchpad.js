
// Apps LaunchPad # inspired from github.com/linkorb/launchpad @ (c) 2015 LinkORB
// (c) 2025-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$Utils, smartJ$Dom
// DEPENDS-OPTIONAL: smartJ$Browser
// REQUIRES-CSS: launchpad.css

//==================================================================
//==================================================================

//================== [ES6]

const smartJ$UiAppsLaunchPad = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$UiAppsLaunchPad';
	const VER = 'r.20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Dom$ = smartJ$Dom;
	const $ = _Dom$.$;
//	const $ = jQuery; // replaced by esQuery
//	const _BwUtils$ = smartJ$Browser; // optional, used only if detected

	const dEBUG = false;

	const overlayId = 'launchpad-overlay';
	const canvasId  = 'launchpad-canvas';

	const cssVisibleOverlay = {
		'top': '0',
		'left': '0',
		'width': '100vw',
		'height': '100vh',
		'z-index': 2147472007,
	};
	const cssVisibleCanvas = {
		'top': '0',
		'left': '0',
		'width': '100vw',
		'height': '100vh',
		'z-index': 2147472018,
	};

	const cssHidden = {
		'top': '-25px',
		'left': '-25px',
		'width': '1px',
		'height': '1px',
		'z-index': 1,
	};

	const keyLStorage = 'smartAppsLaunchPad';
	let useSessStorage = false;

	let isVisible = false;
	let isActive = false;
	let numInterractions = 0;


	const getISize = (iSize) => {
		//--
		iSize = _Utils$.stringPureVal(iSize, true).toLowerCase();
		switch(iSize) {
			case 'xsmall': // small
				break;
			case 'small': // medium
				break;
			case 'large': // large
			case '':
			default:
				iSize = '';
		} //end switch
		//--
		return String(iSize);
		//--
	}; //END
	// no export

	const drawApp = (app, iSize) => {
		//--
		const _m$ = 'drawApp';
		//--
		if(!app || _Utils$.isEmptyObject(app)) {
			if(dEBUG) {
				_p$.warn(_N$, _m$, 'App is Null');
			} //end if
			return '';
		} //end if
		if(!_Utils$.isPlainScalarObject(app)) {
			if(dEBUG) {
				_p$.warn(_N$, _m$, 'App Definition is Invalid:', app);
			} //end if
			return '';
		} //end if
		//--
		iSize = _Utils$.stringTrim(getISize(iSize));
		//--
		let forcePopUp = null;
		const appLinkMode = _Utils$.stringPureVal(app['mode'] || '', true).toLowerCase();
		switch(appLinkMode) {
			case '': // default
				break;
			case 'modal':
				forcePopUp = -1;
				break;
			case 'popup':
				forcePopUp = 1;
				break;
			default:
				if(dEBUG) {
					_p$.warn(_N$, _m$, 'App LinkMode Definition is Invalid:', appLinkMode);
				} //end if
				return '';
		} //end switch
		//--
		const appTitle = _Utils$.stringPureVal(app['label'] || 'App', true);
		//--
		let theAppHref = _Utils$.stringPureVal(app['link'], true);
		let theAppOnClick = '';
		if(theAppHref === '') {
			theAppHref = '#'; // avoid empty link
		} else {
			if((appLinkMode === 'modal') || (appLinkMode === 'popup')) {
				if(typeof(smartJ$Browser) !== 'undefined') {
					theAppOnClick = 'smartJ$Browser.PopUpLink(\'' + _Utils$.escape_js(theAppHref) + '\', \'tgt-apps-launchpad\', 0, 0, ' + String(forcePopUp) + '); return false;';
					theAppHref = 'javascript:void(0)';
				} //end if
			} //end if
		} //end if else
		//--
		let h = '';
		//--
		h += '<div class="launchpad-app-container' + _Utils$.escape_html((iSize !== '') ? String(' ' + iSize) : '') + '" title="' + _Utils$.escape_html(appTitle) + '">';
		h += '<a href="' + _Utils$.escape_html(theAppHref) + '"' + ((theAppOnClick !== '') ? ' onclick="' + _Utils$.escape_html(theAppOnClick) + '"' : '') + '>';
		h += '<div class="launchpad-app-icon' + _Utils$.escape_html((iSize !== '') ? String(' ' + iSize) : '') + '">' + '<img src="' + _Utils$.escape_html(app['icon'] || 'data:,') + '" height="100%">' + '</div>';
		h += '<div class="launchpad-app-label' + _Utils$.escape_html((iSize !== '') ? String(' ' + iSize) : '') + '">' + _Utils$.escape_html(appTitle) + '</div>';
		h += '</a>';
		h += '</div>';
		//--
		return String(h);
		//--
	}; //END
	// no export

	const drawAppsGroup = (appGroup, iSize) => {
		//--
		const _m$ = 'drawAppsGroup';
		//--
		if(!appGroup || _Utils$.isEmptyObject(appGroup)) {
			if(dEBUG) {
				_p$.warn(_N$, _m$, 'Apps Group is Null');
			} //end if
			return '';
		} //end if
		if(!_Utils$.isPlainObject(appGroup)) {
			if(dEBUG) {
				_p$.warn(_N$, _m$, 'Apps Group Definition is Invalid:', appGroup);
			} //end if
			return '';
		} //end if
		//--
		if(!_Utils$.isArray(appGroup['apps'])) {
			if(dEBUG) {
				_p$.warn(_N$, _m$, 'Apps Group Definition is Wrong:', appGroup);
			} //end if
			return '';
		} //end if
		//--
		iSize = _Utils$.stringTrim(getISize(iSize));
		//--
		let a = '';
		appGroup['apps'].forEach(app => {
			a += drawApp(app, iSize);
		});
		if(a === '') {
			return '';
		} //end if
		//--
		let h = '';
		//--
		h += '<div class="launchpad-app-group">';
		//--
		h += '<div class="launchpad-app-group-header' + _Utils$.escape_html((iSize !== '') ? String(' ' + iSize) : '') + '">';
		h += _Utils$.escape_html(appGroup['group'] || ''); // group name ; can be empty
		h += '</div>';
		//--
		h += '<div class="launchpad-app-group-body">';
		h += String(a); // group apps
		h += '</div>';
		//--
		h += '</div>';
		//--
		return String(h);
		//--
	}; //END
	// no export

	const setApps = (data, opts=null, useSessionStorage=false) => {
		//--
		const _m$ = 'setApps';
		//--
		const options = _Utils$.updateObject({
			title: '',
			iClass: '',
			iSize: '',
		}, opts);
		//--
		useSessStorage = !! useSessionStorage;
		//--
		numInterractions = 0; // reset
		if(useSessStorage === true) {
			numInterractions = _Utils$.format_number_int(_Dom$.storageGet(keyLStorage), false); // use session storage, not local storage (if possible)
			if(numInterractions < 0) {
				numInterractions = 0;
			} //end if
			if(dEBUG) {
				_p$.log(_N$, _m$, 'DEBUG', 'Apps LaunchPad Num Interractions restored from Session Storage:', numInterractions);
			} //end if
		} //end if
		//--
		isActive = false; // reset
		//--
		if($('div#' + overlayId).length <= 0) {
			_p$.error(_N$, _m$, 'Failed to find LaunchPad Overlay');
			return false;
		} //end if
		if($('div#' + canvasId).length <= 0) {
			_p$.error(_N$, _m$, 'Failed to find LaunchPad Canvas');
			return false;
		} //end if
		//--
		const $overlay = $('div#' + overlayId);
		$overlay.empty().hide();
		//--
		$('div#' + canvasId).off(); // remove click event
		const $canvas = $('div#' + canvasId); // refresh element after off(), req.
		$canvas.empty().hide();
		//--
		if(!data || !_Utils$.isArray(data)) {
			return false;
		} //end if
		//--
		const iSize = getISize(options.iSize);
		//--
		let htmlCode = '';
		data.forEach(app => {
			if(!!app && !_Utils$.isEmptyObject(app) && _Utils$.isPlainObject(app)) {
				if(app.hasOwnProperty('apps')) {
					htmlCode += String(drawAppsGroup(app, iSize));
				} else {
					htmlCode += String(drawApp(app, iSize));
				} //end if else
			} //end if
		});
		//--
		if(htmlCode === '') {
			return false;
		} //end if
		//--
		const iClass = _Utils$.stringPureVal(options.iClass, true);
		const title = _Utils$.stringPureVal(options.title, true);
		if(title !== '') {
			htmlCode = '<div class="launchpad-title">' + ((iClass !== '') ? '<i title="[X]" class="' + _Utils$.escape_html(iClass) + '"></i>&nbsp;&nbsp;' : '') + _Utils$.escape_html(title) + '</div><br>' + htmlCode;
		} //end if
		//--
		$('div#' + canvasId).html(htmlCode).on('click', (evt) => {
			_C$.hide();
		});
		//--
		isActive = true;
		//--
		return true;
		//--
	}; //END
	_C$.setApps = setApps; // export

	const incrementInterractions = () => {
		//--
		const _m$ = 'incrementInterractions';
		//--
		numInterractions++;
		if(useSessStorage === true) {
			const ok = _Dom$.storageSet(keyLStorage, numInterractions); // use session storage, not local storage (if possible)
			if(dEBUG) {
				_p$.log(_N$, _m$, 'DEBUG', 'Apps LaunchPad Num Interractions set into Session Storage:', ok, numInterractions);
			} //end if
		} //end if
		//--
	}; //END
	// no export

	const toggle = (incInteract=true) => {
		//--
		if(!isVisible) {
			show(incInteract);
		} else {
			hide();
		} //end if else
		//--
	}; //END
	_C$.toggle = toggle; // export

	const show = (incInteract=true) => {
		//--
		if(incInteract !== false) {
			incrementInterractions();
		} //end if
		//--
		$('div#' + overlayId).css(cssVisibleOverlay).show();
		$('div#' + canvasId).css(cssVisibleCanvas).show();
		//--
		isVisible = true;
		//--
	}; //END
	_C$.show = show; // export

	const hide = () => {
		//--
		$('div#' + overlayId).css(cssHidden).hide();
		$('div#' + canvasId).css(cssHidden).hide();
		//--
		isVisible = false;
		//--
	}; //END
	_C$.hide = hide; // export

	const isRunning = () => {
		//--
		return !! isActive;
		//--
	}; //END
	_C$.isRunning = isRunning; // export

	const haveInterractions = () => {
		//--
		if(numInterractions > 0) {
			return true;
		} //end if
		//--
		if(_Utils$.format_number_int(_Dom$.storageGet(keyLStorage), false) > 0) {
			return true;
		} //end if
		//--
		return false;
		//--
	};
	_C$.haveInterractions = haveInterractions; // export

	const resetInterractions = () => {
		//--
		let ok = false
		//--
		numInterractions = 0;
		if(useSessStorage === true) {
			ok = _Dom$.storageUnset(keyLStorage); // use session storage, not local storage (if possible)
			if(dEBUG) {
				_p$.log(_N$, _m$, 'DEBUG', 'Apps LaunchPad Num Interractions reset the Session Storage:', ok, numInterractions);
			} //end if
		} //end if
		//--
		return !! ok;
		//--
	};
	_C$.resetInterractions = resetInterractions; // export

	const getInterractionsCount = () => {
		//--
		const _m$ = 'getInterractionsCount';
		//--
		let num = _Utils$.format_number_int(numInterractions, false);
		if(num < 0) {
			num = 0;
		} //end if
		//--
		return num;
		//--
	}; //END
	_C$.getInterractionsCount = getInterractionsCount; // export

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

	//================================== # [DOM REGISTERS]

	$(document).ready(() => {
		//-- requires: launchpad.css
		$('body').append('<div data-info-smartframework="Smart.Apps.LaunchPad: ' + _Utils$.escape_html(VER) + '"><div id="' + _Utils$.escape_html(overlayId) + '"></div><div id="' + _Utils$.escape_html(canvasId) + '"></div></div>');
		//--
		_C$.hide();
		//--
	}); //END DOCUMENT READY

	//==================================

}}; //END CLASS

window.smartJ$UiAppsLaunchPad = smartJ$UiAppsLaunchPad; // global export

//==================================================================
//==================================================================

// #END
