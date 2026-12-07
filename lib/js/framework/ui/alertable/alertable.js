
// UI Alertable (SmartLightUI)
// (c) 2015-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$Utils, smartJ$Dom
// REQUIRES-CSS: alertable.css

//==================================================================
//==================================================================

//================== [ES6]

const smartJ$UiAlertable = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$UiAlertable';
	const VER = 'r.20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Dom$ = smartJ$Dom;
	const $ = _Dom$.$;
//	const $ = jQuery; // replaced by esQuery

	const zIndexOverlay = 2147482007; // sync with alertable
	const zIndexDialog  = 2147482008; // sync with alertable

	const minWidth =  200;
	const maxWidth = 1080;

	const minHeight = 150;
	const maxHeight = 720;

	const spanEnd = '</span>';
	const spanUicon  = '<span class="uicon">';
	const spanUiconx = '<span class="uiconx">';
	const spanTxtStart = '<span class="txt">';

	const idUxmAlertable = 'uxm-alertable-';
	const idHashUxmAlertable = '#' + idUxmAlertable;

	const disableBodyScroll = false; // TODO: add this as an external setting

	const translations = {
		txtOK: 'OK',
		txtCancel: 'Cancel',
	};

	let widgetIsOpen = null;
	let isDarkScheme = null;

	const setColorScheme = () => {
		//--
		// IMPORTANT: allow use this method just once, to avoid issues
		// once theme is set must remain ... this is the expected behaviour
		// defaults to theme light
		// to use theme dark define this as below, before loading the alertable Js ...
		// const smartJ$UiThemeDark = true;
		//--
		if(isDarkScheme !== null) {
			return;
		} //end if
		//--
		if(typeof(smartJ$UiThemeDark) !== 'undefined') {
			if(smartJ$UiThemeDark === true) {
				isDarkScheme = true;
				$(idHashUxmAlertable + 'container').addClass('dark');
			} //end if
		} //end if
		//--
		isDarkScheme = false;
		//--
	}; //END
	_C$.setColorScheme = setColorScheme; // export

	const alert = (htmlMessage, evcode=null, htmlTitle='', theWidth=550, theHeight=300) => { // sync with smartJ$Browser.AlertDialog()
		//--
		widgetIsOpen = true;
		//--
		htmlMessage = _Utils$.stringPureVal(htmlMessage, true);
		if(htmlMessage === '') {
			_p$.warn(_N$, 'alertable.alert message is empty');
			htmlMessage = '[!]';
		} //end if
		//--
		htmlTitle = _Utils$.stringPureVal(htmlTitle, true);
		if(htmlTitle === '') {
			htmlTitle = ' ';
		} //end if
		//--
		theWidth = getMaxWidth(theWidth);
		theHeight = getMaxHeight(theHeight);
		//--
		let the_top = 25; // 50/2
		let the_left = _Utils$.format_number_int((parseInt($(window).width()) / 2) - (theWidth / 2) - 4); // -4 for borders
		if(the_left < 0) {
			the_left = 0;
		} //end if
		//--
		if(disableBodyScroll) {
			$('body').css({
				'overflow': 'hidden', // disable body scroll
			});
		} //end if
		//--
		$(idHashUxmAlertable + 'overlay').css({
			'top': '0',
			'left': '0',
			'width': '100vw',
			'height': '100vh',
			'z-index': zIndexOverlay,
		}).show();
		//--
		$(idHashUxmAlertable + 'area-head').html(htmlTitle);
		$(idHashUxmAlertable + 'area-msg').html(htmlMessage);
		$(idHashUxmAlertable + 'bttn-no').show().text('').hide();
		$(idHashUxmAlertable + 'bttn-yes').show().html(spanUicon + spanEnd + spanTxtStart + _Utils$.escape_html(translations.txtOK) + spanEnd).on('click', () => {
			close(false); // - reset content
			_Utils$.evalJsFxCode(_N$ + '.alert', evcode); // EV.NOCTX
			reset(); // reset content ONLY after eval code otherwise jQuery selectors will fail !!!
		});
		$(idHashUxmAlertable + 'area-msg').css({
			'height': (theHeight - 130) + 'px',
		});
		const HtmlElement = $(idHashUxmAlertable + 'container');
		HtmlElement.css({
			'top': the_top + 'px',
			'left': the_left + 'px',
			'width': theWidth + 'px',
			'height': theHeight + 'px',
			'z-index': zIndexDialog,
		}).show();
		//--
		return HtmlElement;
		//--
	}; //END
	_C$.alert = alert; // export

	const confirm = (htmlMessage, evcode=null, htmlTitle='', theWidth=550, theHeight=250) => { // sync with smartJ$Browser.ConfirmDialog()
		//--
		widgetIsOpen = true;
		//--
		htmlMessage = _Utils$.stringPureVal(htmlMessage, true);
		if(htmlMessage === '') {
			_p$.warn(_N$, 'alertable.confirm message is empty');
			htmlMessage = '[?]';
		} //end if
		//--
		htmlTitle = _Utils$.stringPureVal(htmlTitle, true);
		if(htmlTitle === '') {
			htmlTitle = ' ';
		} //end if
		//--
		theWidth = getMaxWidth(theWidth);
		theHeight = getMaxHeight(theHeight);
		//--
		let the_top = 25; // 50/2
		let the_left = _Utils$.format_number_int((parseInt($(window).width()) / 2) - (theWidth / 2) - 4); // -4 for borders
		if(the_left < 0) {
			the_left = 0;
		} //end if
		//--
		if(disableBodyScroll) {
			$('body').css({
				'overflow': 'hidden', // disable body scroll
			});
		} //end if
		//--
		$(idHashUxmAlertable + 'overlay').css({
			'top': '0',
			'left': '0',
			'width': '100vw',
			'height': '100vh',
			'z-index': zIndexOverlay,
		}).show();
		//--
		$(idHashUxmAlertable + 'area-head').html(htmlTitle);
		$(idHashUxmAlertable + 'area-msg').html(htmlMessage);
		$(idHashUxmAlertable + 'bttn-no').show().html(spanUiconx + spanEnd + spanTxtStart + _Utils$.escape_html(translations.txtCancel) + spanEnd).on('click', () => {
			close(true); // + reset content
		});
		$(idHashUxmAlertable + 'bttn-yes').show().html(spanUicon + spanEnd + spanTxtStart + _Utils$.escape_html(translations.txtOK) + spanEnd).on('click', () => {
			close(false); // - reset content
			_Utils$.evalJsFxCode(_N$ + '.confirm', evcode); // EV.NOCTX
			reset(); // reset content ONLY after eval code otherwise jQuery selectors will fail !!!
		});
		$(idHashUxmAlertable + 'area-msg').css({
			'height': (theHeight - 130) + 'px',
		});
		const HtmlElement = $(idHashUxmAlertable + 'container');
		HtmlElement.css({
			'top': the_top + 'px',
			'left': the_left + 'px',
			'width': theWidth + 'px',
			'height': theHeight + 'px',
			'z-index': zIndexDialog,
		}).show();
		//--
		return HtmlElement;
		//--
	}; //END
	_C$.confirm = confirm; // export

	const reset = () => { // method is required to avoid reset contents on press OK prior to eval code
		//--
		setTimeout(() => {
			if(widgetIsOpen !== true) { // avoid reset it if evcode open another instance, it will rewrite the title and message !
			//	_p$.log(_N$, 'Reset ...');
				$(idHashUxmAlertable + 'area-head').text('[T]');
				$(idHashUxmAlertable + 'area-msg').text('[M]');
			} //end if
		}, 250);
		//--
	}; //END
	_C$.reset = reset; // export

	const close = (doReset) => {
		//--
		widgetIsOpen = false; // signal this here before reset(), it will lok after this value ! the evcode may open another instance and will change this value to TRUE to avoid reset it after another instance is opened !!
		//--
		doReset = !! doReset;
		if(doReset === true) {
			reset();
		} //end if
		//--
		$(idHashUxmAlertable + 'bttn-no').text('[N]').off().hide();
		$(idHashUxmAlertable + 'bttn-yes').text('[Y]').off().hide();
		$(idHashUxmAlertable + 'area-msg').css({
			'height': '40%',
		});
		const HtmlElement = $(idHashUxmAlertable + 'container');
		HtmlElement.css({
			'top': '-50px',
			'left': '-50px',
			'width': '1px',
			'height': '1px',
			'z-index': 1,
		}).hide();
		$(idHashUxmAlertable + 'overlay').css({
			'top': '-50px',
			'left': '-50px',
			'width': '1px',
			'height': '1px',
			'z-index': 1,
		}).hide();
		//--
		if(disableBodyScroll) {
			$('body').css({
				'overflow': 'auto', // re-enable body scroll
			});
		} //end if
		//--
		return HtmlElement;
		//--
	}; //END
	_C$.close = close; // export

	//== [ PRIVATES ]

	const getMaxWidth = (theWidth) => {
		//--
		theWidth = _Utils$.format_number_int(theWidth, false);
		if(theWidth < minWidth) {
			theWidth = minWidth;
		} else if(theWidth > maxWidth) {
			theWidth = maxWidth;
		} //end if
		let max_width = _Utils$.format_number_int($(window).width() - 50, false);
		if(max_width < minWidth) {
			max_width = minWidth;
		} //end if
		if(theWidth > max_width) {
			theWidth = max_width; // responsive fix width: min 320
		} //end if
		//--
		return theWidth;
		//--
	}; //END

	const getMaxHeight = (theHeight) => {
		//--
		theHeight = _Utils$.format_number_int(theHeight, false);
		if(theHeight < minHeight) {
			theHeight = minHeight;
		} else if (theHeight > maxHeight) {
			theHeight = maxHeight;
		} //end if else
		let max_height = _Utils$.format_number_int($(window).height() - 50, false);
		if(max_height < minHeight) {
			max_height = minHeight;
		} //end if
		if(theHeight > max_height) {
			theHeight = max_height; // responsive fix height: min 320
		} //end if
		//--
		return theHeight;
		//--
	}; //END

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

	//================================== # [DOM REGISTERS]

	$(document).ready(() => {
		//-- requires: alertable.css
		$('body').append('<div data-info-smartframework="SmartFramework.Js.Alertable: ' + _Utils$.escape_html(VER) + '"><div id="' + _Utils$.escape_html(idUxmAlertable) + 'overlay"></div><div id="' + _Utils$.escape_html(idUxmAlertable) + 'container"><div id="' + _Utils$.escape_html(idUxmAlertable) + 'area-head" class="header">[T]</div><div id="' + _Utils$.escape_html(idUxmAlertable) + 'area-msg" class="message">[M]</div><hr><div class="buttons"><div id="' + _Utils$.escape_html(idUxmAlertable) + 'bttn-yes">[Y]</div><div id="' + _Utils$.escape_html(idUxmAlertable) + 'bttn-no">[N]</div></div></div></div>');
		//--
		_C$.setColorScheme();
		_C$.close(true); // + reset content
		//--
	}); //END DOCUMENT READY

	//==================================

}}; //END CLASS

window.smartJ$UiAlertable = smartJ$UiAlertable; // global export

//==================================================================
//==================================================================

// #END
