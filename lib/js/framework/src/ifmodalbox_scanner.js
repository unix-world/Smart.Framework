
// [LIB - Smart.Framework / JS / Smart Modal Scanner]
// (c) 2006-present unix-world.org - all rights reserved
// r.8.7 / smart.framework.v.8.7

// DEPENDS: smartJ$Utils, smartJ$Dom | jQuery, smartJ$ModalBox, smartJ$Browser

//==================================================================
//==================================================================

//================== [ES6]

/**
 * jQuery Plugin class :: Smart ModalBoxScanner (ES6)
 *
 * @package Sf.Javascript:Browser
 *
 * @requires		smartJ$Utils
 * @requires		smartJ$Dom | jQuery
 * @requires		smartJ$ModalBox
 * @requires		smartJ$Browser
 *
 * @private : used by smartJ$ModalBox only
 *
 * @desc on document.ready will use jQuery to scan all a[data-smart] links from a page to implement Modal iFrame / iPopUp based on smartJ$Browser
 * @author unix-world.org
 * @license BSD
 * @file ifmodalbox_scanner.js
 * @version 20261207
 * @class jQuery.Plugin::smartJ$ModalBox@Scanner
 * @static
 *
 */
const smartJ$SmartLinkScanner = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$SmartLinkScanner';
	const VER = '20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Dom$ = smartJ$Dom;
	const $ = _Dom$.$;
//	const $ = jQuery; // jQuery referencing
	const _BwUtils$ = smartJ$Browser;
	const _ModalBox$ = smartJ$ModalBox;

	const smartLinkClickHandler = ($el) => {
		//--
		const _m$ = 'smartLinkClickHandler';
		//--
		const dataSmart = _Utils$.stringPureVal($el.attr('data-smart'), true);
		const isModal = RegExp(/^open.modal/i).test(dataSmart);
		const isPopup = RegExp(/^open.popup/i).test(dataSmart);
		if((isModal !== true) && (isPopup !== true)) { // does not have proper syntax
			isPopup = true; // if wrong set map to popup
		} //end if
		//--
		let attrHref = _Utils$.stringPureVal($el.attr('data-href'), true); // cast to string, trim
		if(attrHref === '') {
			attrHref = _Utils$.stringPureVal($el.attr('href'), true); // cast to string, trim
			if(attrHref === '') {
				_p$.warn(_N$, _m$, 'The Clicked Data-Smart [' + dataSmart + '] Link has an empty Href Attribute: `' + _Utils$.stringTrim($el.text()) + '`');
				return true;
			} //end if
		} //end if
		if(_Utils$.stringIStartsWith(attrHref, 'javascript:')) {
			_p$.warn(_N$, _m$, 'The Clicked Data-Smart [' + dataSmart + '] Link has no valid Href Attribute: `' + _Utils$.stringTrim($el.text()) + '`:', attrHref);
			return true;
		} //end if
		//--
		let attrTarget = _Utils$.stringPureVal($el.attr('target'), true); // cast to string, trim
		if(attrTarget === '') {
			attrTarget = '_blank';
		} //end if
		//--
		let winWidth = _Utils$.format_number_int(parseInt($(window).width()), false);
		if(winWidth < 200) {
			winWidth = 200;
		} //end if
		let winHeight = parseInt($(window).height());
		if(winHeight < 100) {
			winHeight = 100;
		} //end if
		//--
		const aDim = dataSmart.match(/[0-9]+(\.[0-9][0-9]?)?/g);
		let w = winWidth;
		let h = winHeight;
		let u = (aDim && (aDim[2] > 0)) ? aDim[2] : 0;
		//--
		if(aDim) {
			if(aDim[0] > 0) {
				if(aDim[0] < 1) {
					w = aDim[0] * winWidth;
				} else {
					w = aDim[0];
				} //end if else
			} //end if
			if(aDim[1] > 0) {
				if(aDim[1] < 1) {
					h = aDim[1] * winHeight;
				} else {
					h = aDim[1];
				} //end if else
			} //end if
		} //end if
		//--
		w = _Utils$.format_number_int(parseInt(w), false);
		h = _Utils$.format_number_int(parseInt(h), false);
		u = _Utils$.format_number_int(parseInt(u), false);
		//--
		if(w > winWidth) {
			w = _Utils$.format_number_int(parseInt(winWidth * 0.9), false);
		} //end if
		if(w < 200) {
			w = 200;
		} //end if
		if(h > winHeight) {
			h = _Utils$.format_number_int(parseInt(winHeight * 0.9), false);
		} //end if
		if(h < 100) {
			h = 100;
		} //end if
		//--
		let mode = 0; // 1 = popup, 0 = modal if not in modal, -1 = modal
		switch(u) {
			case 1:
				mode = -1; // force modal
				break;
			default:
				mode = 0; // default
		} //end switch
		//--
		if(isModal === true) {
			_BwUtils$.PopUpLink(attrHref, attrTarget, w, h, mode, 1);
		} else if(isPopup === true) {
			_BwUtils$.PopUpLink(attrHref, attrTarget, w, h, 1, 1);
		} //end if else
		//--
	}; //END
	// no export

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

	//================================== # [DOM REGISTERS AND WINDOW EVENT HANDLERS]

	$(document).ready(() => { // ON DOCUMENT READY
		//--
		$('a[data-smart]').each((i, el) => { // process all existing links in the page
			//--
			$(el).on('click', (evt) => {
				//--
				evt.preventDefault();
				//--
				const $el = $(evt.currentTarget);
				//--
				$el.attr('data-click-smart', 'true');
				//--
				smartLinkClickHandler($el);
				//--
			});
			//--
		});
		//--
		$('body').on('click', 'a[data-smart]', (evt) => { // delegate click for future upcoming links from dynamic content
			//--
			const $el = $(evt.currentTarget);
			//--
			if($el.attr('data-click-smart') === 'true') {
				return; // prevent bind to already binded click above
			} //end if
			//--
			try {
				evt.originalEvent.preventDefault();
			} catch(err) {
				_p$.error(_N$, _m$, 'Event.preventDefault Failed:', err);
				return true;
			} //end try catch
			//--
			smartLinkClickHandler($el);
			//--
		});
		//--
	}); // end on document ready

	//==================================

}}; //END CLASS

window.smartJ$SmartLinkScanner = smartJ$SmartLinkScanner; // global export

//==================================================================
//==================================================================

// #END
