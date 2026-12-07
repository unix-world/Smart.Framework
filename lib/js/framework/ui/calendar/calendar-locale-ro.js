
// UI Calendar (SmartLightUI)
// (c) 2015-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$UiCalendar

//==================================================================
//==================================================================

//================== [ES6]

const smartJ$UiCalendarLangRO = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$UiCalendarLangRO';
	const VER = 'r.20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const translations = {
		language: 		'ro',
		weekStartsOn: 	1,
		calMonthsS: 	[ 'Ian', 'Feb', 'Mar', 'Apr', 'Mai', 'Iun', 'Iul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec' ],
		calMonthsL: 	[ 'Ianuarie', 'Februarie', 'Martie', 'Aprilie', 'Mai', 'Iunie', 'Iulie', 'August', 'Septembrie', 'Octombrie', 'Noiembrie', 'Decembrie' ],
		calDaysSS: 		[ 'Du', 'Lu', 'Ma', 'Mi', 'Jo', 'Vi', 'Sâ' ],
		calDaysMS: 		[ 'Lu', 'Ma', 'Mi', 'Jo', 'Vi', 'Sâ', 'Du' ],
		calDaysSL: 		[ 'Duminică', 'Luni', 'Marți', 'Miercuri', 'Joi', 'Vineri', 'Sâmbătă' ],
		calDaysML: 		[ 'Luni', 'Marți', 'Miercuri', 'Joi', 'Vineri', 'Sâmbătă', 'Duminică' ],
		txtDay: 		'Ziua',
		txtToday: 		'Azi',
		txtInfo: 		'Info',
		txtEvents: 		'Evenimente',
	};

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

	if(typeof(smartJ$UiCalendar) !== 'undefined') {
		smartJ$UiCalendar.setTranslations(translations);
	} else {
		_p$.warn(_N$, 'Failed to Set Translations, smartJ$UiCalendar has not been loaded yet !');
	} //end if else

}}; //END CLASS

window.smartJ$UiCalendarLangRO = smartJ$UiCalendarLangRO; // global export

//==================================================================
//==================================================================

// #END
