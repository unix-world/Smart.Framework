
// UI Tooltip-Bubble (SmartLightUI)
// (c) 2015-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$Utils, smartJ$Dom
// REQUIRES-CSS: tooltip.css

//==================================================================
//==================================================================

//================== [ES6]

const smartJ$UiTooltipBubble = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$UiTooltipBubble';
	const VER = 'r.20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Dom$ = smartJ$Dom;
	const $ = _Dom$.$; // esQuery
//	const $ = jQuery; // replaced by esQuery

	const tooltipBubbleId = 'tooltip-bubble';
	const tooltipWidth = 280; // as 280px ; because elemnt is display flex returns the full screen width, so sync this with CSS !

	let isVisible = false;

	const getValidMode = (mode) => {
		//--
		mode = _Utils$.stringPureVal(mode, true).toLowerCase();
		switch(mode) { // {{{SYNC-TOOLTIP-MODE}}}
			case 'top':
			case 'left':
			case 'right':
			case 'bottom':
				break;
			default:
				return ''; // invalid mode
		} //end switch
		//--
		return String(mode);
		//--
	}; //END
	// no export

	const hide = () => { // internal use only !
		//--
		if(!isVisible) {
			return; // stop propagate !
		} //end if
		//--
		const pos = {
			'z-index': 1,
			top:  '-10px',
			left: '-10px',
		};
		//--
		$('div#' + tooltipBubbleId).off();
		$('div#' + tooltipBubbleId).empty().attr('class', '').css(pos).hide();
		isVisible = false;
		//--
	}; //END
	_C$.hide = hide; // export

	const show = ($elem) => { // internal use only !
		//--
		const _m$ = 'show';
		//--
		if(!$elem || ($elem.length <= 0)) {
			_p$.error(_N$, _m$, '$Element is Null or Invalid');
			return;
		} //end if
		//--
		if(isVisible) {
			return; // stop propagate !
		} //end if
		//--
		let options = null;
		try {
			options = JSON.parse($elem.attr('data-tooltip-bubble') || null);
		} catch(err){}
		//--
		if(!options || _Utils$.isEmptyObject(options) || !_Utils$.isPlainScalarObject(options)) {
			return;
		} //end if
		if(!options.hasOwnProperty('mode')) {
			return;
		} //end if
		options.mode = _Utils$.stringTrim(getValidMode(options.mode));
		if(options.mode === '') {
			return;
		} //end if
		//--
		let txt = '';
		if(!!options.hasOwnProperty('text')) {
			txt = _Utils$.stringPureVal(options.text);
		} //end if
		if(txt === '') {
			txt = _Utils$.stringPureVal($elem.attr('data-title-tooltip-bubble'));
		} //end if else
		if(txt === '') {
			txt = _Utils$.stringPureVal($elem.attr('title'));
		} //end if else
		if(txt === '') {
			return;
		} //end if
		//--
		options.top = _Utils$.format_number_int(options.top); // allow also negatives, it is for adjustement
		options.left = _Utils$.format_number_int(options.left); // allow also negatives, it is for adjustement
		//--
		const $tooltip = $('div#' + tooltipBubbleId);
		const W = tooltipWidth;
		const H = $tooltip.height();
		//--
		const w = $elem.width();
		const h = $elem.height();
		const offs = $elem.offset();
		//--
		let top  = offs.top;
		let left = offs.left;
		switch(options.mode) { // {{{SYNC-TOOLTIP-MODE}}}
			case 'top':
				top += Math.ceil(options.top) + Math.ceil(-1 * (h + 50)); // 32 is the min height
				break;
			case 'left':
				top += Math.ceil(options.top) + Math.ceil(-1 * ((h / 2) + (H / 2) + 20));
				left += Math.ceil(options.left) + Math.ceil(-1 * (W + 40)); // 45px is the indicator
				break;
			case 'right':
				top += Math.ceil(options.top) + Math.ceil(-1 * ((h / 2) + (H / 2) + 20));
				left += Math.ceil(options.left) + Math.ceil(w + 40); // 45px is the indicator
				break;
			case 'bottom':
				top += Math.ceil(options.top) + Math.ceil(1 * (h + 50/2)); // 32 is the min height
				break;
			default:
				// nothing
		} //end switch
		const pos = {
			'z-index': 2111110098, // sync with iFrmBox, must be lower !
			top:  String(top) + 'px',
			left: String(left) + 'px',
			display: 'flex', // overwrite display revert !
		};
		$tooltip.attr('class', '').addClass('tooltip-bubble tooltip-bubble-' + String(options.mode)).text(txt).show().css(pos);
		isVisible = true;
		//--
	}; //END
	_C$.show = show; // export:hidden

	const bindTo$Element = ($elem, opts) => {
		//--
		const _m$ = 'bindTo$Element';
		//--
		const options = _Utils$.updateObject({
			mode: 'top', // how is positioned, relative to the element: 'left' | 'right' | 'top' | 'bottom'
			top: 0, 	 // adjust 'top' ; this can be used also for the 'bottom' position
			left: 0, 	 // adjust 'left' ; this can be used also for the 'right' position
			text: '', 	 // if this is not set (empty) text can be used from attributes, in this order: 'data-title-tooltip-bubble' | 'title'
		}, opts);
		//--
		if(!$elem || ($elem.length <= 0)) {
			_p$.error(_N$, _m$, '$Element is Null or Invalid');
			return;
		} //end if
		//--
		options.mode = getValidMode(options.mode);
		if(options.mode === '') {
			_p$.warn(_N$, _m$, 'Mode is Invalid');
			return;
		} //end if
		//--
		options.top = _Utils$.format_number_int(options.top); // allow also negatives, it is for adjustement
		options.left = _Utils$.format_number_int(options.left); // allow also negatives, it is for adjustement
		//--
		options.text = _Utils$.stringPureVal(options.text, true);
		if(options.text.length > 255) { // hard limit
			options.text = '';
		} //end if
		//--
		$elem.attr('data-tooltip-bubble', JSON.stringify(options));
		//--
		$elem.on('mouseover focusin tooltip.on', (evt) => { // show
			const $el = $(evt.currentTarget);
			setTimeout(() => {
				_C$.show($el);
			}, 100); // timeout time must be equal with hide
		}).on('mouseleave focus focusout blur click tooltip.off', (evt) => { // hide ; skip: 'mouseout', behaves wrong with dashboard apps menu
			setTimeout(() => {
				_C$.hide();
			}, 100); // timeout time must be equal with show
		});
		//--
	}; //END
	_C$.bindTo$Element = bindTo$Element; // export

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

	//================================== # [DOM REGISTERS]

	$(document).ready(() => {
		//-- requires: tooltip.css
		$('body').append('<div data-info-smartframework="Smart.Tooltip.Bubble: ' + _Utils$.escape_html(VER) + '"><div id="' + _Utils$.escape_html(tooltipBubbleId) + '"></div></div>');
		//--
		_C$.hide();
		//--
	}); //END DOCUMENT READY

	//==================================

}}; //END CLASS

window.smartJ$UiTooltipBubble = smartJ$UiTooltipBubble; // global export

//==================================================================
//==================================================================

// #END
