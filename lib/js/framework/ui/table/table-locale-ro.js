
// UI Table (SmartLightUI) :: Language RO
// (c) 2015-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$UiTable

//==================================================================
//==================================================================

//================== [ES6]

const smartJ$UiTableLangRO = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$UiTableLangRO';
	const VER = 'r.20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const translations = {
		language: 		'ro',
		navPrev: 		'Pagina Anterioară',
		navNext: 		'Pagina Următoare',
		navCrrPage: 	'Pagina Curentă',
		navTotalPages: 	'Total Pagini',
		noRecords: 		'Nu există Date',
		listRecords: 	'Rezultate Afișate',
		totalRecords: 	'Total Rezultate',
	};

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

	if(typeof(smartJ$UiTable) !== 'undefined') {
		smartJ$UiTable.setTranslations(translations);
	} else {
		_p$.warn(_N$, 'Failed to Set Translations, smartJ$UiTable has not been loaded yet !');
	} //end if else

}}; //END CLASS

window.smartJ$UiTableLangRO = smartJ$UiTableLangRO; // global export

//==================================================================
//==================================================================

// #END
