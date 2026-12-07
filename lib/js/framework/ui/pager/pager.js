
// UI Pager (SmartLightUI)
// (c) 2015-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$Utils

//==================================================================
//==================================================================

//================== [ES6]

const smartJ$UiPager = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$UiPager';
	const VER = 'r.20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;

	const pagerModel = (crrPage, totalPages, opts) => {
		//--
		crrPage    = _Utils$.format_number_int(crrPage, false);
		totalPages = _Utils$.format_number_int(totalPages, false);
		//--
		const options = _Utils$.updateObject({
			surroundWith: 1,
			outputFirst:  true,
			outputLast:   true,
		}, opts);
		//--
		let surroundWith = _Utils$.format_number_int(options.surroundWith, false);
		if(surroundWith < 1) {
			surroundWith = 1;
		} else if(surroundWith > 8) {
			surroundWith = 8;
		} //end if
		//--
		const outputFirst = !! options.outputFirst;
		const outputLast  = !! options.outputLast;
		//--
		const model = [{
			page:    crrPage,
			current: true,
		}];
		//--
		for(let i=0; i<surroundWith; i++) {
			let testPage = crrPage + i + 1;
			if(testPage <= totalPages && testPage > 0) {
				model.push({ page: testPage });
			} else {
				break;
			} //end if else
		} //end for
		//--
		if(outputLast && model[model.length - 1].page < totalPages) {
			model.push({page: totalPages});
		} //end if
		if(model[model.length - 1].page >= totalPages) {
			model[model.length - 1].last = true;
		} //end if
		//--
		for(let i=0; i<surroundWith; i++) {
			let testPage = crrPage - i - 1;
			if(testPage <= totalPages && testPage > 0) {
				model.unshift({ page: testPage });
			} else {
				break;
			} //end if
		} //end for
		//--
		if(outputFirst && (model[0].page > 1)) {
			model.unshift({page: 1});
		} //end if
		if(model[0].page <= 1) {
			model[0].first = true;
		} //end if
		//--
		return model;
		//--
	}; //END
	_C$.pagerModel = pagerModel; // export

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

}}; //END CLASS

window.smartJ$UiPager = smartJ$UiPager; // global export

//==================================================================
//==================================================================

// #END
