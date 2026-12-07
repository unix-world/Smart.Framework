
// UI Table (SmartLightUI)
// (c) 2015-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$Utils, smartJ$BigFloat

//==================================================================
//==================================================================

//================== [ES6]

const smartJ$spreadsheetUtils = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$spreadsheetUtils';
	const VER = 'r.20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _b$Float = smartJ$BigFloat;

	const dEBUG = false;

	const maxDataAllowedRows 	= 100000; // {{{SYNC-SPREADSHEET-MAX-ROWS}}}
	const maxDataAllowedCols 	=    128; // {{{SYNC-SPREADSHEET-MAX-COLS}}}
	const maxFormulaCycles 		=    256; // max formula cycles is 256 to keep things cool

	const regexValidNum  		= RegExp(/^(\-)?([0-9]{1,32}(\.[0-9]{1,8})?)$/); // {{{SYNC-MATH-MAX-BIGFLOAT}}}

	const calcErr 				= '#FORMULA!';
	const calcDataErr 			= '#DATA!';
	const calcOperationErr 		= '#OPERATOR!';
	const calcFormulaRecErr 	= '#RECURSION!';
	const calcPreprocErr 		= '#ERROR!';
	const calcExprErr 			= '#NUMEXPR!';

	//--
	// supported Formulas:
	// 		SUM(A1, B2, C3) 		or SUM(A1:A10)
	// 		AVERAGE(A1, B2, C3) 	or AVERAGE(A1:A10)
	// 		COUNT(A1, B2, C3) 		or COUNT(A1:A10)
	//--

	const toBase26 = (value) => { // inspired from http://en.wikipedia.org/wiki/Hexavigesimal
		//--
		if(typeof(value) === 'undefined') { // covers also null
			return '';
		} //end if
		//--
		value = Math.abs(value);
		if(isNaN(value)) {
			return '';
		} //end if
		//--
		let converted = '';
		let iteration = false;
		let remainder;
		//-- continuous divide the number by 26 and convert the remainder into the appropriate letter
		do {
			//--
			remainder = value % 26;
			//-- compensate for the last letter of the series being corrected on 2 or more iterations
			if(iteration && value < 25) {
				remainder--;
			} //end if
			//--
			converted = String.fromCharCode((remainder + 'A'.charCodeAt(0))) + converted;
			value = Math.floor((value - remainder) / 26);
			//--
			iteration = true;
			//--
		} while(value > 0);
		//--
		return String(converted);
		//--
	}; //END
	// no export

	const fromBase26 = (number) => { // inspired from http://en.wikipedia.org/wiki/Hexavigesimal
		//--
		number = _Utils$.stringPureVal(number, true).toUpperCase();
		//--
		let dec = 0;
		//--
		let s = 0;
		let i = 0;
		if((number !== null) && (typeof number !== 'undefined') && (number.length > 0)) {
			//--
			for(; i < number.length; i++) {
				//--
				s = number.charCodeAt(number.length - i - 1) - 'A'.charCodeAt(0);
				//--
				dec += (Math.pow(26, i)) * (s+1);
				//--
			} //end for
			//--
		} //end if
		//--
		return _Utils$.format_number_int(dec - 1, false);
		//--
	}; //END
	// no export

	const breakOutRanges = (rangeStr, delimStr) => {
		//--
		// Pass a range such as A1:B2 along with a delimiter to get back a full list of ranges.
		// Example: breakOutRanges('A1:B2', '+'); // returns: A1+A2+B1+B2
		//--
		const _m$ = 'breakOutRanges';
		//--
		if(typeof(rangeStr) === 'undefined') {
			return '';
		} //end if
		if(rangeStr === null) {
			return '';
		} //end if
		//--
		if(_Utils$.isArray(rangeStr) || _Utils$.isObject(rangeStr)) { // can be an excel object or array of objects !
			rangeStr = String(rangeStr); // force toString ...
		} //end if
		//--
		rangeStr = _Utils$.stringPureVal(rangeStr, true);
		if(rangeStr === '') {
			return '';
		} //end if
		//--
		delimStr = _Utils$.stringPureVal(delimStr); // do not trim !
		if(delimStr === '') {
			return String(rangeStr);
		} //end if
		//-- quick check to see if if rangeStr is a valid range
		if(!RegExp('[a-z]+[0-9]+:[a-z]+[0-9]+','gi').test(rangeStr)) {
			//--
			if(dEBUG) {
				_p$.log(_N$, _m$, 'DEBUG', 'not a valid range:', rangeStr);
			} //end if
			//--
			return String(rangeStr);
			//--
		} //end if
		//-- make the rangeStr lowercase to deal with looping.
		const range = rangeStr.split(':');
		//--
		const startRow = parseInt(range[0].match(/[0-9]+/gi)[0]);
		const startCol = range[0].match(/[A-Z]+/gi)[0];
		const startColDec = fromBase26(startCol);
		//--
		const endRow =  parseInt(range[1].match(/[0-9]+/gi)[0]);
		const endCol = range[1].match(/[A-Z]+/gi)[0];
		const endColDec = fromBase26(endCol);
		//-- total rows and cols
		const totalRows = endRow - startRow + 1;
		const totalCols = fromBase26(endCol) - fromBase26(startCol) + 1;
		//-- loop vars
		let curCol = 0;
		let curRow = 1;
		let curCell = '';
		//-- returning String
		let retStr = '';
		//--
		for(; curRow <= totalRows; curRow+=1) {
			//--
			for(; curCol < totalCols; curCol+=1) { // get the current cell id
				//--
				curCell = toBase26(startColDec + curCol) + String(startRow + curRow - 1);
				//--
				retStr += curCell + (curRow === totalRows && curCol === totalCols-1 ? '' : delimStr);
				//--
			} //end for
			//--
			curCol = 0;
			//--
		} //end for
		//--
		return String(retStr);
		//--
	}; //END
	// no export

	const isFormula = (cell) => {
		//--
		cell = _Utils$.stringPureVal(cell, true);
		if(cell === '') {
			return false;
		} //end if
		//--
		if(cell.substring(0, 1) === '=') {
			return true;
		} //end if
		//--
		return false;
		//--
	}; //END
	_C$.isFormula = isFormula; // export

	const parseFormula = (formula) => {
		//--
		const _m$ = 'parseFormula';
		//--
		formula = _Utils$.stringPureVal(formula, true);
		formula = _Utils$.stringReplaceAll(' ', '', formula); // replace all spaces
		if(formula === '') {
			return '';
		} //end if
		//--
		if(isFormula(formula) !== true) {
			if(dEBUG) {
				_p$.log(_N$, _m$, 'DEBUG', 'Not a Formula', formula);
			} //end if
			return String(formula);
		} //end if
		//--
		let fixFormula = _Utils$.stringTrim(formula.substring(1));
		if(dEBUG) {
			_p$.log(_N$, _m$, 'DEBUG', 'init fixFormula:', fixFormula, '|', 'formula:', formula);
		} //end if
		if(fixFormula === '') {
			return String(formula);
		} //end if
		//--
		const regexFormula = RegExp(/[\=A-Z0-9\:\+\-\*\/\,\(\)]+/g);
		if(!regexFormula.test(fixFormula)) {
			return String(formula);
		} //end if
		//--
		const regexRanges = RegExp(/[A-Z]+[0-9]+:[A-Z]+[0-9]+/g);
		const elements = _Utils$.stringRegexMatchAll(fixFormula, regexRanges);
		if(elements.length) {
			//--
			if(dEBUG) {
				_p$.log(_N$, _m$, 'DEBUG', 'formula elements (JSON):', JSON.stringify(elements), '|', 'formula:', formula);
			} //end if
			//--
			let fixedRange = '';
			for(let i=0; i<elements.length; i++) {
				fixedRange = breakOutRanges(elements[i], ',');
				fixFormula = fixFormula.replace(elements[i], fixedRange);
			} //end for
			//--
		} //end if
		//--
		if(dEBUG) {
			_p$.log(_N$, _m$, 'DEBUG', 'parsed fixFormula:', fixFormula, '|', 'formula:', formula);
		} //end if
		//--
		return String(fixFormula);
		//--
	}; //END
	_C$.parseFormula = parseFormula; // export

	const tokenizeFormula = (s) => {
		//--
		let r = [];
		//--
		let token = '';
		for(const character of s) {
			if('*/+-(,)'.includes(character)) { // by unixman
				if(token === '' && character === '-') {
					token = '-';
				} else {
					r.push(token, character); // big nums
					token = '';
				} //end if else
			} else {
				token += character;
			} //end if else
		} //end for
		if(token !== '') {
			r.push(token);
		} //end if
		//--
		if(r.length > 0) {
			let fx = '';
			let openParanthesis = false;
			let closeParanthesis = false;
			let numElements = 0;
			for(let i=0; i<r.length; i++) {
				r[i] = _Utils$.stringPureVal(r[i], true);
				if(r[i] !== '') {
					let isSpecial = false;
					const upperMeth = r[i].toUpperCase();
					switch(upperMeth) {
						case 'SUM':
						case 'AVERAGE':
						case 'COUNT':
							fx = upperMeth;
							r[i] = ''; // clear
							isSpecial = true;
							break;
						case '(':
							openParanthesis = true;
							isSpecial = true;
							break;
						case ')':
							if(fx === 'AVERAGE') {
								r[i] = [ ')', '/', numElements ];
							} //end if
							closeParanthesis = true;
							isSpecial = true;
							break;
					} //end switch
					if(!isSpecial && (fx !== '')) {
						if(!!openParanthesis && !closeParanthesis) {
							if(r[i] === ',') {
								switch(fx) {
									case 'SUM':
									case 'AVERAGE':
									case 'COUNT':
										r[i] = '+';
										break;
								} //end if
							} else {
								numElements++;
								switch(fx) {
									case 'COUNT':
										r[i] = '1';
										break;
								} //end if
							} //end if else
						} else if(!!closeParanthesis) {
						//	break; // TODO: recursivity ; now it stops after closing the paranthesis ...
						} //end if
					} //end if
				} //end if
			} //end for
			if((fx !== '') && !!openParanthesis && !!closeParanthesis) {
				const op = [];
				for(let i=0; i<r.length; i++) {
					let arr = [];
					if(_Utils$.isArray(r[i])) {
						for(let j=0; j<r[i].length; j++) {
							r[i][j] = _Utils$.stringPureVal(r[i][j], true);
							if(r[i][j] !== '') {
								arr.push(r[i][j]);
							} //end if
						} //end for
					} else {
						r[i] = _Utils$.stringPureVal(r[i], true);
						if(r[i] !== '') {
							arr.push(r[i]);
						} //end if
					} //end if else
					for(let k=0; k<arr.length; k++) {
						op.push(arr[k]);
					} //end for
				} //end for
				r = op;
			} //end if
		} //end if
		//--
		return r;
		//--
	}; //END
	// no export

	const getDataCellAsNumVal = (data, numRow, numCol) => {
		//--
		if((!data) || !_Utils$.isArray(data) || (data.length <= 0)) {
			return '0';
		} //end if
		//--
		numRow = _Utils$.format_number_int(numRow, false);
		numCol = _Utils$.format_number_int(numCol, false);
		//--
		if(numRow > maxDataAllowedRows) {
			return '0';
		} //end if
		if(numCol > maxDataAllowedCols) {
			return '0';
		} //end if
		//--
		if(data.length < numRow) {
			return '0';
		} //end if
		const theRow = data[numRow];
		if(!theRow || !_Utils$.isArray(theRow) || (theRow.length <= 0)) {
			return '0';
		} //end if
		//--
		let cell = _Utils$.stringPureVal(theRow[numCol], true);
		if(cell === '') {
			return '0';
		} //end if
		//--
		return String(cell);
		//--
	}; //END
	// no export

	const isValidNumeric = (val) => {
		//--
		val = _Utils$.stringPureVal(val, true);
		if(val === '') {
			return false;
		} //end if
		//--
		if(!!regexValidNum.test(val)) {
			return true;
		} //end if
		//--
		return false;
		//--
	}; //END
	// no export

	const isErrExpr = (val) => {
		//--
		val = _Utils$.stringPureVal(val, true);
		//--
		if(!_Utils$.stringStartsWith(val, '#')) {
			return false;
		} //end if
		//--
		if(!_Utils$.stringEndsWith(val, '!')) {
			return false;
		} //end if
		//--
		return true;
		//--
	}; //END
	// no export

	const calculateFormula = (s, data, keepDecimals=4, cycle=0) => {
		//--
		const _m$ = 'calculateFormula';
		//--
		cycle = _Utils$.format_number_int(cycle, false);
		if(cycle > maxFormulaCycles) {
			return false; // special return type FALSE
		} //end if
		//--
		s = _Utils$.stringPureVal(s, true);
		s = _Utils$.stringCharTrim(s, '.');
		s = _Utils$.stringTrim(s);
		if(s === '') {
			return '';
		} //end if
		//--
		if(isFormula(s)) {
			s = parseFormula(s);
			s = _Utils$.stringPureVal(s, true);
			if(dEBUG) {
				_p$.log(_N$, _m$, 'DEBUG', 'parsed Formula:', s);
			} //end if
			if(s === '') {
				return String(calcErr);
			} //end if
		} //end if
		//--
		if(!data || !_Utils$.isArray(data) || (data.length <= 0) || (data.length > maxDataAllowedRows)) {
			return String(calcDataErr);
		} //end if
		//--
		let tokens = tokenizeFormula(s);
		if(dEBUG) {
			_p$.log(_N$, _m$, 'DEBUG', 'tokenizedFormula:', tokens, 'Formula:', s);
		} //end if
		//--
		let groupOperationsByParanthesis = '';
		let openParanthesis = false;
		let closeParanthesis = false;
		let preProcessedGroups = 0;
		for(let i=0; i<tokens.length; i++) { // pre-process because of paranthesis
			let token = tokens[i];
			if(token === '(') {
				token = ''; // clear
				openParanthesis = true;
				preProcessedGroups++; // used just for debug or stats
			} else if(token === ')') {
				token = ''; // clear
				closeParanthesis = true;
				token = calculateFormula(groupOperationsByParanthesis, data, keepDecimals, cycle+1);
				if(dEBUG) {
					_p$.log(_N$, _m$, 'DEBUG:', 'groupOperationsByParanthesis:', groupOperationsByParanthesis, 'with result:', token, 'Formula:', s);
				} //end if
				if(token === false) { // {{{SYNC-RECURSIVITY-ERR}}}
					return String(calcFormulaRecErr);
				} //end if
				token = String(token);
				groupOperationsByParanthesis = ''; // reset
				openParanthesis = false; // reset
				closeParanthesis = false; // reset
			} else {
				if(openParanthesis === true) {
					groupOperationsByParanthesis += String(token); // extract data between paranthesis in a separate buffer
					token = ''; // clear
				} //end if
			} //end if
			tokens[i] = token; // write back
		} //end for
		if(dEBUG) {
		//	if(preProcessedGroups > 0) {
				_p$.log(_N$, _m$, 'DEBUG:', 'preProcessedGroups:', preProcessedGroups, 'Formula:', s);
		//	} //end if
		} //end if
		if((openParanthesis === true) || (closeParanthesis === true) || (groupOperationsByParanthesis !== '')) {
			return String(calcPreprocErr);
		} //end if
		//--
		const operatorPrecedence = [ // 'bigfloat' :: OK
			{ '*': (a, b) => { return new _b$Float(a, keepDecimals, true).multiply(b).toString(); }, '/': (a, b) => { return new _b$Float(a, keepDecimals, true).divide(b).toString();   }, },
			{ '+': (a, b) => { return new _b$Float(a, keepDecimals, true).add(b).toString();      }, '-': (a, b) => { return new _b$Float(a, keepDecimals, true).subtract(b).toString(); }, },
		];
		//--
		const regexSpreadSheetCellName = RegExp(/^(([A-Z]{1,2})(([1-9]{1})([0-9]{0,4}))){1,5}$/); // between 2 A1 and DY99999 max cols 128 = DY ; max rows: 0..99999 (100K)
		//--
		let operator;
		for(const operators of operatorPrecedence) {
			const newTokens = [];
			for(let token of tokens) {
				//-- unixman
				if((token === '(') || (token === ')') || (token === ',')) { // comma is processed via tokenizeFormula if possible ; paranthesis are pre-processed before !
					if(dEBUG) {
						_p$.warn(_N$, _m$, 'ERROR: Operation Failed:', 'Unsupported Token:', token, 'Formula:', s);
					} //end if
					return String(calcOperationErr);
				} //end if
				if(!!regexSpreadSheetCellName.test(String(token))) { // is spreadsheet cell name A1..DY99999
					const arrCellName = String(token).match(regexSpreadSheetCellName);
					const strCellName = _Utils$.stringPureVal(arrCellName[2], true); // A..DY
					const numCellName = _Utils$.format_number_int(arrCellName[3], false); // 1..99999
					if((strCellName.length >= 1) && (strCellName.length <= 2) && (numCellName >= 1)) { // A..DY
						const numRow = numCellName - 1;
						const numCol = fromBase26(strCellName);
						const dataCell = getDataCellAsNumVal(data, numRow, numCol);
						if(!isFormula(dataCell)) {
							if(dEBUG) {
								_p$.log(_N$, _m$, 'DEBUG:', 'Replacing Token: `' + token +'` with value from data: `' + String(dataCell) + '`', 'on data[row][col]:', numRow, numCol, 'Formula:', s);
							} //end if
							token = String(dataCell);
						} else { // calculate recursive formula
							token = calculateFormula(String(dataCell), data, keepDecimals, cycle+1);
							if(dEBUG) {
								_p$.log(_N$, _m$, 'DEBUG:', 'RECURSIVE Formula: `' + dataCell +'` with resolved value from data:', token, 'on data[row][col]:', numRow, numCol, 'Formula:', s);
							} //end if
							if(token === false) { // {{{SYNC-RECURSIVITY-ERR}}}
								return String(calcFormulaRecErr);
							} //end if
							token = String(token);
						} //end if else
					} //end if
				} //end if
				//--
				if(token !== '') {
					if(token in operators) {
						operator = operators[token];
					} else if(operator) {
						try {
							newTokens[newTokens.length - 1] = operator(newTokens[newTokens.length - 1], token);
						} catch(err) {
							if(dEBUG) {
								_p$.error(_N$, _m$, 'ERROR: Operation Failed:', err, operator, 'Formula:', s);
							} //end if
							return String(calcOperationErr);
						} //end try catch
						operator = null;
					} else {
						switch(token) {
							case '*':
							case '/':
							case '+':
							case '-':
								// operator
								break;
							default: // should be valid number
								if(dEBUG) {
									_p$.log(_N$, _m$, 'DEBUG', 'Numeric Expression: `' + token + '`', 'Formula:', s);
								} //end if
								if(!isValidNumeric(token)) {
									if(dEBUG) {
										_p$.error(_N$, _m$, 'ERROR: Invalid Numeric Expression: `' + token + '`', 'Formula:', s);
									} //end if
									if(isErrExpr(token)) {
										return String(token); // token is already an err expr, return it
									} //end if
									return String(calcExprErr);
								} //end if
						} //end switch
						newTokens.push(token);
					} //end if else
				} //end if
			} //end for
			tokens = newTokens;
		} //end for
		//--
		let out = '';
		if(tokens.length !== 1) {
			if(dEBUG) {
				_p$.warn(_N$, _m$, 'DEBUG: Failed: unable to resolve calculation:', tokens, 'Formula:', s);
			} //end if
			out = ''; // Err: output empty
			return String(calcErr);
		} else {
			if(dEBUG) {
				_p$.log(_N$, _m$, 'DEBUG: Calculation tokens:', tokens, 'Formula:', s);
			} //end if
			if(typeof(tokens[0]) === 'object') {
				tokens[0] = tokens[0].toString();
			} //end if
			out = _Utils$.stringPureVal(tokens[0], true);
		} //end if else
		//--
		return String(out);
		//--
	}; //END
	// no export

	const resolveFormula = (formula, data, keepDecimals=4) => {
		//--
		const _m$ = 'resolveFormula';
		//--
		keepDecimals = _Utils$.format_number_int(keepDecimals, false);
		if(keepDecimals < 2) {
			keepDecimals = 2;
		} else if(keepDecimals > 8) {
			keepDecimals = 8;
		} //end if else
		//--
		formula = _Utils$.stringPureVal(formula); // do not trim, if not formula must return the result unaltered
		if(_Utils$.stringTrim(formula) === '') {
			return '';
		} //end if
		//--
		if(isFormula(formula) !== true) {
			return String(formula); // return unaltered
		} //end if
		//--
		const calculatedFormula = calculateFormula(formula, data, keepDecimals);
		if(dEBUG) {
			_p$.log(_N$, _m$, 'DEBUG', 'calculatedFormula:', calculatedFormula);
		} //end if
		if(calculatedFormula === false) { // {{{SYNC-RECURSIVITY-ERR}}}
			return String(calcFormulaRecErr);
		} //end if
		//--
		return String(calculatedFormula);
		//--
	}; //END
	_C$.resolveFormula = resolveFormula; // export

	const exportCSV = (data) => {
		//--
		if(!_Utils$.isArray(data)) {
			return '';
		} //end if
		//--
		if(data.length <= 0) {
			return '';
		} //end if
		//--
		const csv = [];
		for(let i=0; i<data.length; i++) {
			if(_Utils$.isArray(data[i]) && (data[i].length > 0)) {
				const row = [];
				for(let j=0; j<data[i].length; j++) {
					let cell = _Utils$.stringPureVal(data[i][j], true);
					if(!isValidNumeric(cell)) {
						cell = '"' + cell.replace(new RegExp('"', 'g'), '""') + '"';
						cell = _Utils$.normalizeSpaces(cell);
					} //end if else
					row.push(String(cell));
				} //end for
				csv.push(row.join(','));
			} //end if
		} //end for
		//--
		return String(csv.join('\n'));
		//--
	}; //END
	_C$.exportCSV = exportCSV; // export

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

}}; //END CLASS

window.smartJ$spreadsheetUtils = smartJ$spreadsheetUtils; // global export

//==================================================================
//==================================================================

// #END
