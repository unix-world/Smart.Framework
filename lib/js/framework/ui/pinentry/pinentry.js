
// UI PinEntry (SmartLightUI)
// (c) 2015-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$Utils

//==================================================================
//==================================================================

//================== [ES6]

const smartJ$UiPinEntry = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$UiPinEntry';
	const VER = 'r.20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Dom$ = smartJ$Dom;
	const $ = _Dom$.$;

	const dEBUG = false;

	const regexValidDigit = RegExp(/^[0-9]{1}$/);

	const defaultPlaceHolder = '•';

	const htmlTplPinEntry = `
	<style>
	div.pinentry-container {
		display: inline-block !important;
		text-align: center !important;
	}
	input.pinentry-input,
	input.pinentry-input[disabled] {
		font-size: 1rem !important;
		width: 24px !important;
		height: 24px !important;
		background: #FFFFFF;
		color: #444444;
		border: 1px solid #ECECEC !important;
		border-radius: 2px !important;
		margin: 0 !important;
		margin-right: 2px !important;
		padding: 0 !important;
		text-align: center !important;
	}
	input.pinentry-input {
		cursor: cell !important;
		pointer-events: none !important;
	}
	input.pinentry-input:focus {
		border-bottom: 1px solid #ED2558 !important;
		outline: none !important;
	}
	input.pinentry-input:nth-child(1),
	input.pinentry-input:last-child {
		cursor: text !important;
		pointer-events: all !important;
	}
	input.pinentry-input.dark,
	input.pinentry-input.dark[disabled] {
		background: #242424;
		color: #FFFFFF;
	}
	input.pinentry-input.xlsize,
	input.pinentry-input.xlsize[disabled] {
		font-size: 1.5rem !important;
		width: 48px !important;
		height: 48px !important;
	}
	</style>
	<div class="pinentry-container" data-version="[###VERSION|html###]">[###HTML-INPUTS###]</div>
	`;

	const bindToDomElement = (elemId, opts) => {
		//--
		const _m$ = 'bindToDomElement';
		//--
		const options = _Utils$.updateObject({
			dark: false,
			xlsize: false,
			fields: 6,
			placeholder: defaultPlaceHolder,
			hideinput: true,
			delay: 200,
			complete: (pin) => {}, // pin:	the entered pincode
		}, opts);
		//--
		if(typeof(options.complete) !== 'function') {
			_p$.error(_N$, _m$, 'Complete is Not a Function !');
			return;
		} //end if
		//--
		options.dark   = !! options.dark;
		options.xlsize = !! options.xlsize;
		//--
		options.fields = _Utils$.format_number_int(options.fields, false);
		if(options.fields < 4) {
			options.fields = 4;
		} else if(options.fields > 16) {
			options.fields = 16;
		} //end if
		//--
		options.placeholder = _Utils$.stringPureVal(options.placeholder, true);
		if((options.placeholder === '') || (options.placeholder.length !== 1)) {
			options.placeholder = defaultPlaceHolder;
		} //end if
		//--
		options.hideinput = !! options.hideinput;
		//--
		options.delay = _Utils$.format_number_int(options.delay, false);
		if(options.delay < 50) {
			options.delay = 50;
		} else if(options.delay > 500) {
			options.delay = 500;
		} //end if
		//--
		elemId = _Utils$.create_htmid(_Utils$.stringPureVal(elemId, true));
		if(elemId === '') {
			_p$.error(_N$, _m$, 'Element ID is Empty or Invalid');
			return;
		} //end if
		//--
		if($('#' + elemId).length <= 0) {
			_p$.error(_N$, _m$, 'DOM Element Not Found:', elemId);
			return;
		} //end if
		//--
		let htmlInputs = '';
		for(let i=0; i<options.fields; i++) {
			htmlInputs += '<input id="pinentry-input-' + _Utils$.escape_html(i + 1) + '" class="pinentry-input' + (options.dark ? ' dark' : '') + (options.xlsize ? ' xlsize' : '') + '" type="text" inputmode="numeric" maxlength="1" autocomplete="off" title="" data-field-num="' + _Utils$.escape_html(i + 1) + '">';
		} //end for
		//--
		const htmlPinEntry = _Utils$.renderMarkersTpl(_Utils$.stringTrim(htmlTplPinEntry), {
			'VERSION': 		String(VER),
			'HTML-INPUTS': 	String(htmlInputs),
		});
		//--
		let thePinCode = '';
		//--
		$('#' + elemId).off();
		const $elem = $('#' + elemId);
		$elem.empty().html(htmlPinEntry);
		//--
		const $inputs = $elem.find('input.pinentry-input');
		$inputs.each((idx, el) => {
			const $elm = $(el);
			$elm.on('click', (evt) => {
				const $el = $(evt.currentTarget);
				$el.val('');
				if(dEBUG) {
					_p$.log(_N$, _m$, 'DEBUG', 'Reset on Click');
				} //end if
			});
			$elm.on('input', (evt) => {
				const $el = $(evt.currentTarget);
				const val = _Utils$.stringPureVal($el.val(), true);
				if((val === '') || (!regexValidDigit.test(val))) {
					$el.val('');
					if(dEBUG) {
						_p$.log(_N$, _m$, 'DEBUG', 'Input Value is Invalid:', val);
					} //end if
					return;
				} //end if
				//--
				const num = _Utils$.stringPureVal($el.attr('data-field-num'), true);
				if(dEBUG) {
					_p$.log(_N$, _m$, 'DEBUG', 'Input on Field Num:', num);
				} //end if
				const isFirstField = !! (num === '1');
				const isLastField  = !! (num === String(options.fields));
				if(!!isFirstField) {
					thePinCode = '';
					thePinCode += String(val || '');
					if(dEBUG) {
						_p$.log(_N$, _m$, 'DEBUG', 'First Field, Reset PinCode');
					} //end if
				} else if(!!isLastField) {
					thePinCode += String(val || '');
					try {
						options.complete(thePinCode);
					} catch(err) {
						_p$.error(_N$, _m$, 'Complete FN Failed:', err);
					} //end try catch
					thePinCode = '';
					if(dEBUG) {
						_p$.log(_N$, _m$, 'DEBUG', 'Last Field, Call onComplete + Reset PinCode');
					} //end if
				} else {
					thePinCode += String(val || '');
				} //end if else
				//--
				if(!!options.hideinput) {
					setTimeout(() => {
						const vl = _Utils$.stringPureVal($el.val(), true);
						if(vl !== '') {
							$el.val(options.placeholder);
						} //end if
					}, options.delay);
				} //end if
				const elNext = $el.get(0).nextElementSibling || null;
				if(!!elNext) {
					const $next = $(elNext);
					if($next.length > 0) {
						$next.focus();
						$next.val('');
						return;
					} //end if
				} //end if
				if(!!isLastField) {
					setTimeout(() => {
						$el.prop('disabled', true);
						setTimeout(() => {
							$el.prop('disabled', false);
						}, options.delay);
					}, options.delay);
					if(dEBUG) {
						_p$.log(_N$, _m$, 'DEBUG', 'Last Field, trigger Blur');
					} //end if
				} else {
					_p$.warn(_N$, _m$, 'DEBUG', 'Next Field not Found');
				} //end if
			});
			$elm.on('keyup', (evt) => {
				const $el = $(evt.currentTarget);
				const key = _Utils$.stringPureVal(evt.key, true).toLowerCase();
				if(key === 'delete') {
					$el.val('');
					const elNext = $el.get(0).nextElementSibling || null;
					if(!!elNext) {
						const $next = $(elNext);
						if($next.length > 0) {
							$next.focus();
						} //end if
					} //end if
					if(dEBUG) {
						_p$.log(_N$, _m$, 'DEBUG', 'KeyUp DELETE');
					} //end if
				} else if(key === 'backspace') {
					$el.val('');
					const elPrev = $el.get(0).previousElementSibling || null;
					if(!!elPrev) {
						const $prev = $(elPrev);
						if($prev.length > 0) {
							$prev.focus();
						} //end if
					} //end if
					if(dEBUG) {
						_p$.log(_N$, _m$, 'DEBUG', 'KeyUp BACKSPACE');
					} //end if
				} else {
					const elPrev = $el.get(0).previousElementSibling || null;
					if(!!elPrev) {
						const $prev = $(elPrev);
						if($prev.length > 0) {
							const vl = _Utils$.stringPureVal($prev.val(), true);
							if(vl === '') {
								$el.val('');
							} //end if
						} //end if
					} //end if
					if(dEBUG) {
						_p$.log(_N$, _m$, 'DEBUG', 'KeyUp:', key);
					} //end if
				} //end if else
			});
		});
		//--
	}; //END
	_C$.bindToDomElement = bindToDomElement; // export

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

}}; //END CLASS

window.smartJ$UiPinEntry = smartJ$UiPinEntry; // global export

//==================================================================
//==================================================================

// #END
