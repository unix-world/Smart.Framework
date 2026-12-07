
// Mod Auth Users - Browser Security Analysis / Trust Score:
// max score is 10 ; an acceptable score is 8 or more ; score can be also negative if important features are missing or browser is headless or marionette
// (c) 2026-present unix-world.org - all rights reserved
// r.20261110.2358

const browserSecurityTrust$core = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'browserSecurityTrust$core';
	const VER = '20261110';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Dom$ = smartJ$Dom;

	const dEBUG = false;

	const safeTryCheck = (ky, fx) => {
		//--
		const _m$ = 'safeTryCheck';
		//--
		let s = 0;
		//--
		try {
			s = fx();
		} catch(err) {
			if(dEBUG) {
				_p$.warn(_N$, _m$, 'Test Failed:', ky, 'Error:', err);
			} //end if
			s = 0;
		} //end try catch
		//--
		return s;
		//--
	}; //end
	// no export

	const runAllChecks = () => {
		//--
		const _m$ = 'runAllChecks';
		//--
		let score = 0;
		//--
		if(window && window.self && self && navigator && document && document.body) {
			//--
			const checks = {
				//--
				testWebDriver: () => { // #1. web driver test: if supported or browser is a marionette, controlled by remote or running headless
					if(typeof(navigator.webdriver) === 'undefined') {
						return -95;
					} //end if
					if(navigator.webdriver === true) { // if is TRUE than browser is a robot or a testing marionette
						return -90;
					} //end if
					if(navigator.webdriver !== false) { // if lacks is not a trusted browser
						return -5;
					} //end if
					return 1; // ok
				},
				testHeadLess: () => { // #2. if user agent signature adverts as headless
					if(typeof(navigator.userAgent) === 'undefined') {
						return -85;
					} //end if
					const ua = navigator.userAgent;
					const rx = RegExp(/headless/i);
					if(rx.test(ua)) {
						return -80;
					} //end if
					return 1; // ok
				},
				testLanguages: () => { // #3. all headful browser has at least one language. So we can say that if it has no language it's headless
					if(typeof(navigator.language) === 'undefined') {
						return -75;
					} //end if
					if(!navigator.language) {
						return -70;
					} //end if
					return 1; // ok
				},
				testMimeTypes: () => { // #4. headless browsers or emulated JS environments have no mime types
					if(typeof(navigator.mimeTypes) === 'undefined') {
						return -65;
					} //end if
					if(!navigator.mimeTypes || (navigator.mimeTypes.length < 1)) {
						return -64;
					} //end if
					if(!MimeTypeArray) {
						return -61;
					} //end if
					if(!MimeTypeArray.prototype) {
						return -60;
					} //end if
					return 1; // ok
				},
				testInterractivity: () => { // #5. test if scroll is supported and mouse moved
					if(typeof(self.scrollBy) === 'undefined') {
						return -55;
					} //end if
					if(typeof(Event) === 'undefined') {
						return -54;
					} //end if
					const canvas = document.createElement('canvas');
					if(!canvas) {
						return -51;
					} //end if
					if(!canvas.getContext('2d')) {
						return -50;
					} //end if
					const event = new MouseEvent('mouseleave', document);
					if(!event) {
						return 0;
					} //end if
					return 1; // ok
				},
				testSvgSupport: () => { // #6. basic SVG support test ; extended SVG support + animations will be run later by Quantum Engine (animation)
					if(!document.createElementNS) {
						return -45;
					} //end if
					const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
					if(!svg) {
						return -44;
					} //end if
					if(!svg.createSVGRect) {
						return -41;
					} //end if
					const svgRect = svg.createSVGRect();
					if(!svgRect) {
						return -40;
					} //end if
					if(!_Utils$.stringIContains(svg.outerHTML, '<svg>')) {
						return 0;
					} //end if
					return 1; // ok
				},
				testDocumentComputedStyle: () => { // #7. computed style test
					const cStyle = getComputedStyle(document.body);
					if(!cStyle || (cStyle.length <= 0)) {
						return 0;
					} //end if
					return 1; // ok
				},
				testServiceWorker: () => { // #8. service worker test
					if(!('serviceWorker' in navigator)) {
						return 0;
					} //end if
					return 1; // ok
				},
				testHistory: () => { // #9. browser history test
					if(!(window.history && 'pushState' in window.history)) {
						return 0;
					} //end if
					return 1; // ok
				},
				testLocalStorage: () => { // #10
					const sK = 'smartBrowserSecurityTrustTest';
					const randStrNum = String(smartJ$Utils.randNum(7777, 8888));
					const okSet = _Dom$.storageSet(sK, randStrNum);
					if(okSet !== true) {
						return 0;
					} //end if
					const valGet = _Dom$.storageGet(sK);
					if(valGet !== randStrNum) {
						return 0;
					} //end if
					const okUnset = _Dom$.storageUnset(sK);
					if(okUnset !== true) {
						return 0;
					} //end if
					if(_Dom$.storageGet(sK) !== '') {
						return 0;
					} //end if
					return 1; // ok
				},
				//-- #
			};
			//--
			for(const [key, val] of Object.entries(checks)) {
				const s = safeTryCheck(key, val);
				score += _Utils$.format_number_int(s);
				if(dEBUG) {
					_p$.log(_N$, _m$, 'DEBUG', 'Running Test:', key, 'Score:', s, 'OverallScore:', score);
				} //end if
			} //end for
			//--
		} else {
			score = -100;
		} //end if else
		//--
		return _Utils$.format_number_int(score);
		//--
	}; //END
	_C$.runAllChecks = runAllChecks; // export

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

}}; //END CLASS

window.browserSecurityTrust$core = browserSecurityTrust$core; // global export

// #end
