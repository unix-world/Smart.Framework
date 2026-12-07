
// [LIB - Smart.Framework / JS / Math Utils]
// (c) 2006-present unix-world.org - all rights reserved
// r.8.7 / smart.framework.v.8.7

// DEPENDS: smartJ$Utils

//==================================================================
//==================================================================

//================== [ES6]

/**
 * CLASS :: Smart MathUtils (ES6, Strict Mode)
 *
 * @package Sf.Javascript:Math
 *
 * @private : for internal use only
 *
 * @requires		smartJ$Utils
 *
 * @desc The class provides Math Big Float Math methods for JavaScript API of Smart.Framework
 * @author unix-world.org
 * @license BSD
 * @file math_utils.js
 * @version 20261207
 * @class smartJ$BigFloat
 * @new
 * @frozen
 *
 */
const smartJ$BigFloat = class{constructor(value, DECIMALS, ROUNDED, FIXED) { // OBJECT-CLASS
	'use strict';
	const _N$ = 'smartJ$BigFloat';
	const VER = '20261207';

	// :: static
	const _C$ = this; // self referencing

	const _Utils$ = smartJ$Utils;

	//==

	//-- DECIMALS ; default: 2
	if(DECIMALS === undefined) {
		DECIMALS = 2; // default is using 2 decimals
	} //end if
	//--
	DECIMALS = _Utils$.format_number_int(DECIMALS, false); // disallow negatives
	if(DECIMALS < 1) {
		DECIMALS = 1;
	} else if(DECIMALS > 16) {
		DECIMALS = 16;
	} //end if else
	//--
	// IMPORTANT:
	// the entire logic of this class is for decimal numbers ...
	// anyway, it can operate also on bigInt numbers and the result is returned without decimals as long as they don't have decimals
	// *** using parameter ROUNDED=true on negative numbers with DECIMALS=0 returns eronate result ***
	// thus minimum decimals is enforced to 1, above
	//--

	//-- ROUNDED ; default: TRUE
	if(ROUNDED === undefined) {
		ROUNDED = true;
	} //end if
	//--
	ROUNDED = !! ROUNDED; // enforce boolean
	//--

	//-- FIXED ; default: FALSE
	if(FIXED === undefined) {
		FIXED = false;
	} //end if
	//--
	FIXED = !! FIXED; // enforce boolean
	//--

	//==

	let _n;

	const getN = () => {
		return _n;
	};
	_C$.getN = getN; // export

	const setN = (n) => {
		_n = n;
	};
	_C$.setN = setN; // export

	//==

	const SHIFT = () => { // derived constant
		//--
		return BigInt('1' + '0'.repeat(DECIMALS));
		//--
	}; //END
	// no export

	const fromBigInt = (bigint) => {
		//--
		const bFlt = new smartJ$BigFloat('0', DECIMALS, ROUNDED, FIXED);
		bFlt.setN(bigint);
		//--
		return bFlt;
		//--
	}; //END
	// no export

	const _divRound = (dividend, divisor) => {
		//--
		return fromBigInt(dividend / divisor + (ROUNDED ? dividend  * 2n / divisor % 2n : 0n));
		//--
	} //END
	// no export

	//==

	const add = (num) => { // `+`
		//--
		return fromBigInt(_n + new smartJ$BigFloat(num, DECIMALS, ROUNDED, FIXED).getN());
		//--
	}; //END
	_C$.add = add; // export

	const subtract = (num) => { // `-`
		//--
		return fromBigInt(_n - new smartJ$BigFloat(num, DECIMALS, ROUNDED, FIXED).getN());
		//--
	}; //END
	_C$.subtract = subtract; // export

	const multiply = (num) => { // `*`
		//--
		return _divRound(_n * new smartJ$BigFloat(num, DECIMALS, ROUNDED, FIXED).getN(), SHIFT());
		//--
	}; //END
	_C$.multiply = multiply; // export

	const divide = (num) => { // `/`
		//--
		return _divRound(_n * SHIFT(), new smartJ$BigFloat(num, DECIMALS, ROUNDED, FIXED).getN());
		//--
	}; //END
	_C$.divide = divide; // export

	//==

	const abs = () => { // `abs`
		//--
		let sign = '1';
		if(_n < 0n) {
			sign = '-1';
		} //end if
		//--
		return multiply(sign);
		//--
	}; //END
	_C$.abs = abs; // export

	const round = () => { // `round`
		//--
		let s = value;
		//--
		let bFlt = new smartJ$BigFloat(s, DECIMALS, true, false); // force rounded, will get rid off trailing decimal zeroes
		s = bFlt.toString();
		//--
		const isNegative = !! _Utils$.stringStartsWith(s, '-');
		//--
		let [intPart, fracPart] = s.split('.').concat('');
		bFlt = new smartJ$BigFloat(intPart, 1, true, false);
		//--
		if(fracPart !== '') {
			fracPart = fracPart[0];
			if(fracPart >= '5') {
				if(!!isNegative) {
					bFlt = bFlt.subtract('1');
				} else {
					bFlt = bFlt.add('1');
				} //end if
			} //end if
		} //end if
		//--
		return bFlt;
		//--
	}; //END
	_C$.round = round; // export

	const floor = () => { // `floor`
		//--
		let s = value;
		//--
		let bFlt = new smartJ$BigFloat(s, DECIMALS, true, false); // force rounded, will get rid off trailing decimal zeroes
		s = bFlt.toString();
		//--
		let [intPart, fracPart] = s.split('.').concat('');
		bFlt = new smartJ$BigFloat(intPart, 1, true, false);
		//--
		return bFlt;
		//--
	}; //END
	_C$.floor = floor; // export

	const ceil = () => { // `round`
		//--
		let s = value;
		//--
		let bFlt = new smartJ$BigFloat(s, DECIMALS, true, false); // force rounded, will get rid off trailing decimal zeroes
		s = bFlt.toString();
		//--
		const isNegative = !! _Utils$.stringStartsWith(s, '-');
		//--
		let [intPart, fracPart] = s.split('.').concat('');
		bFlt = new smartJ$BigFloat(intPart, 1, true, false);
		//--
		if(fracPart !== '') {
			if(!!isNegative) {
				bFlt = bFlt.subtract('1');
			} else {
				bFlt = bFlt.add('1');
			} //end if
		} //end if
		//--
		return bFlt;
		//--
	}; //END
	_C$.ceil = ceil; // export

	//==

	const toString = () => { // special method
		//--
		let s = _n.toString().replace('-', '').padStart(DECIMALS + 1, '0');
		//--
		if(DECIMALS > 0) {
			s = (s.slice(0, -1 * DECIMALS) + '.' + s.slice(-1 * DECIMALS));
			if(!FIXED) {
				s = s.replace(/(\.0*|0+)$/, ''); // discard trailing zeroes
			} //end if
		} //end if
		//--
		s = String(_n < 0n ? '-' + s : s);
		if(s === '') {
			s = '0';
		} //end if
		//--
		return String(s);
		//--
	}; //END
	_C$.toString = toString; // export

	//==

	let initialized = false;
	const initVal = () => {
		//--
		// if not instanceof smartJ$BigFloat then should be String
		//--
		if(!!initialized) {
			return; // avoid run twice
		} //end if
		//--
	//	const regexValidNum = RegExp(/^(\-)?[0-9]+(\.[0-9]+)?$/);
		const regexValidNum = RegExp(/^(\-)?([0-9]+(\.[0-9]+)?){1,50}$/); // hardcoded length, max 50 ; 1 (minus) + 32 (int) + 1 (dot) + 16 (decimals)
		//--
		value = _Utils$.stringPureVal(value, true);
		if((value === '') || (!regexValidNum.test(value))) {
			value = '0';
		} //end if
		//--
		let [intPart, fracPart] = value.split('.').concat('');
		_n = BigInt(intPart + fracPart.padEnd(DECIMALS, '0').slice(0, DECIMALS)) + BigInt(ROUNDED && fracPart[DECIMALS] >= '5');
		//--
	}; //END
	// no export

	//==

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

	//==

	//--
	if(value instanceof smartJ$BigFloat) {
		return value;
	} //end if
	//--
	initVal(); // if not instanceof smartJ$BigFloat then initialize ...
	//--

	//==

}}; //END OBJECT-CLASS
Object.seal(smartJ$BigFloat); // seal also the obj class def
Object.freeze(smartJ$BigFloat); // freeze also the obj class def

if(typeof(window) !== 'undefined') {
	window.smartJ$BigFloat = smartJ$BigFloat; // global export
} //end if

//==================================================================
//==================================================================

// #END
