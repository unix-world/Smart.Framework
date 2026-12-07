
// UI Calendar (SmartLightUI) :: Locale: RO
// (c) 2015-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$Utils, smartJ$Date, smartJ$Dom
// REQUIRES-CSS: calendar.css

//==================================================================
//==================================================================

//================== [ES6]

const smartJ$UiCalendar = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$UiCalendar';
	const VER = 'r.20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Date$ = smartJ$Date;
	const _Dom$ = smartJ$Dom;
	const $ = _Dom$.$; // esQuery
//	const $ = jQuery; // replaced by esQuery

	const translations = {
		language: 		'en',
		weekStartsOn: 	0,
		calMonthsS: 	[ 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec' ],
		calMonthsL: 	[ 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December' ],
		calDaysSS: 		[ 'Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa' ],
		calDaysMS: 		[ 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su' ],
		calDaysSL: 		[ 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ],
		calDaysML: 		[ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ],
		txtDay: 		'Day',
		txtToday: 		'Today',
		txtInfo: 		'Info',
		txtEvents: 		'Events',
	};

	let translationsSet = false; // allow to call this just once !
	const setTranslations = (transl) => {
		//--
		if(translationsSet === true) {
			_p$.warn(_N$, 'Translations already set, current language is:', translations.language);
			return;
		} //end if
		translationsSet = true;
		//--
		transl = _Utils$.ensureObject(transl);
		for(const [key, val] of Object.entries(transl)) {
			if(translations.hasOwnProperty(key)) {
				if(_Utils$.isArray(val)) {
					if(val.length > 0) {
						let reqLen = 0;
						switch(key) {
							case 'calMonthsS':
							case 'calMonthsL':
								reqLen = 12;
								break;
							case 'calDaysSS':
							case 'calDaysMS':
							case 'calDaysSL':
							case 'calDaysML':
								reqLen = 7;
								break;
						} //end switch
						if(reqLen > 0) {
							if(val.length === reqLen) {
								for(let t=0; t<val.length; t++) {
									val[t] = _Utils$.stringPureVal(val[t], true);
									if(val[t] === '') {
										val[t] = '!Def';
									} //end if
									translations[key] = val;
								} //end for
							} //end if
						} //end if
					} //end switch
				} else {
					let txt = _Utils$.stringPureVal(val, true);
					if(txt !== '') {
						translations[key] = String(txt);
					} //end if
				} //end if else
			} //end if
		} //end for
		//--
	};
	_C$.setTranslations = setTranslations; // export

	const maxDefaultTitleListEntries = 15;
	let maxTitleListEntries = maxDefaultTitleListEntries;

	let calMonthsS, calMonthsL, calDaysSS, calDaysSL, calDaysMS, calDaysML, wkSt_M;

	const initLocales = () => {
		//--
		calMonthsS = translations.calMonthsS;
		calMonthsL = translations.calMonthsL;
		calDaysSS  = translations.calDaysSS; // start on Sunday ; default
		calDaysSL  = translations.calDaysSL; // start on Sunday ; default
		calDaysMS  = translations.calDaysMS; // start on Monday
		calDaysML  = translations.calDaysML; // start on Monday
		wkSt_M = !! translations.weekStartsOn; // if TRUE, starts on Monday
		//--
	}; //END
	// no export

	const getMonths = (large=false) => {
		//--
		if(large) {
			return calMonthsL;
		} //end if
		//--
		return calMonthsS;
		//--
	}; //END
	// no export

	const getDays = (large=false) => {
		//--
		if(wkSt_M === true) { // {{{SYNC-CALENDAR-STARTS-ON-MONDAY}}}}
			if(large) {
				return calDaysML;
			} //end if
			return calDaysMS;
		} //end if
		//--
		if(large) {
			return calDaysSL;
		} //end if
		return calDaysSS; // default
		//--
	}; //END
	// no export

	const getDaysInMonth = (year, month) => {
		//--
		return new Date(year, month + 1, 0).getDate();
		//--
	}; //END
	// no export

	const showMonthYearTitle = (year, month, large=false) => {
		//--
		const months = getMonths(large);
		//--
		const div = document.createElement('div');
		div.className = 'events-calendar-title';
		div.innerHTML = months[month] + ' ' + year;
		//--
		return div;
		//--
	}; //END
	// no export

	const titleFromData = (data) => {
		//--
		let titleTxt = '';
		//--
		if(_Utils$.isArray(data)) {
			const entries = [];
			for(let entry of data) { // IMPORTANT .forEach() does not stop on return ! replaced with similar syntax which supports return statements or break !
				entry = _Utils$.stringTrim(_Utils$.normalizeSpaces(_Utils$.stringPureVal(entry, true)));
				if(entry !== '') {
					entries.push('• ' + entry);
				} //end if
				if(entries.length >= maxTitleListEntries) {
					if(entries.length < data.length) {
						entries.push('• ' + '...');
					} //end if
					break;
				} //end if
			} //end for
			if(entries.length > 0) {
				titleTxt = '(' + data.length + ')' + '\n' + _Utils$.stringTrim(_Utils$.stringPureVal(entries.join('\n'), true));
			} //end if
		} else { // string
			titleTxt = _Utils$.stringTrim(_Utils$.normalizeSpaces(_Utils$.stringPureVal(data, true)));
		} //end if else
		//--
		return String(titleTxt);
		//--
	}; //END
	// no export

	const create = (year, month, large=false, selectedDays={}, eventsDays={}, texts={}) => {
		//--
		let txtInfo   = String(translations.txtInfo);
		let txtEvents = String(translations.txtEvents);
		if(!!texts && _Utils$.isPlainScalarObject(texts)) {
			if(texts.hasOwnProperty('txtInfo')) {
				const infoTxt = _Utils$.stringPureVal(texts['txtInfo'], true);
				if(infoTxt !== '') {
					txtInfo = String(infoTxt);
				} //end if
			} //end if
			if(texts.hasOwnProperty('txtEvents')) {
				const eventsTxt = _Utils$.stringPureVal(texts['txtEvents'], true);
				if(eventsTxt !== '') {
					txtEvents = String(eventsTxt);
				} //end if
			} //end if
		} //end if
		//--
		const days = getDays(large);
		const getNoOfDays = getDaysInMonth(year, month);
		//--
		const table = document.createElement('table');
		const tHead = document.createElement('thead');
		const tBody = document.createElement('tbody');
		const tr = document.createElement('tr');
		const heading = showMonthYearTitle(year, month, large);
		//--
		const div = document.createElement('div');
		div.className = 'events-calendar-month ' + (large ? 'events-calendar-month-large' : 'events-calendar-month-small');
		div.appendChild(heading);
		//--
		for(let i=0, len=days.length; i<len ; i++) {
			const th = document.createElement('th');
			const textNode = document.createTextNode(days[i]);
			th.appendChild(textNode);
			tr.appendChild(th);
		} //end for
		tHead.appendChild(tr);
		table.appendChild(tHead);
		//--
		let firstDay = (new Date(year, month)).getDay();
		let wks = 0;
		let wke = days.length;
		if(wkSt_M === true) { // {{{SYNC-CALENDAR-STARTS-ON-MONDAY}}}}
			wks += 1;
			wke += 1;
			if(firstDay === 0) {
				firstDay = 7;
			} //end if
		} //end if
		const todayDate = new Date();
		const todayIsoDate = _Date$.getIsoDate(todayDate);
		let date = 1;
		for(let j = 0; j < 6; j++) { // render fixed 6 weeks in a month view
			const tr = document.createElement('tr');
			for(let i = wks, len = days.length; i < wke ; i++) {
				const td = document.createElement('td');
				const tdClasses = [];
				let textNode = document.createTextNode('');
				if(j === 0 && i < firstDay) {
					// empty days before month starts
				} else if(getNoOfDays >= date) {
					const theDate = new Date(year, month, date);
					const theDay = theDate.getDay(); // week day 0..6
					const isoDate = _Date$.getIsoDate(theDate);
					const isoArrDate = isoDate.split('-');
					let iscrrDay = false;
					if(isoDate === todayIsoDate) {
						iscrrDay = true;
					} //end if
					let isSelectedDay = false;
					let titleDaySelected = '';
					if((!_Utils$.isEmptyObject(selectedDays)) && _Utils$.isPlainObject(selectedDays) && selectedDays.hasOwnProperty(isoDate)) {
						isSelectedDay = true;
						titleDaySelected = _Utils$.stringTrim(titleFromData(selectedDays[isoDate]));
						if(titleDaySelected !== '') {
							titleDaySelected = String(txtInfo) + ': ' + titleDaySelected;
						} //end if
					} //end if
					let dayHaveEvents = false;
					let titleDayEvents = '';
					if((!_Utils$.isEmptyObject(eventsDays)) && _Utils$.isPlainObject(eventsDays) && eventsDays.hasOwnProperty(isoDate)) {
						dayHaveEvents = true;
						titleDayEvents = _Utils$.stringTrim(titleFromData(eventsDays[isoDate]));
						if(titleDayEvents !== '') {
							titleDayEvents = String(txtEvents) + ': ' + titleDayEvents;
						} //end if
					} //end if
					td.setAttribute('data-events-calendar-year', isoArrDate[0]);
					td.setAttribute('data-events-calendar-month', isoArrDate[0] + '-' + isoArrDate[1]);
					td.setAttribute('data-events-calendar-date', isoDate);
					td.setAttribute('data-events-calendar-day', theDay);
					td.title = (iscrrDay ? String(translations.txtToday) : String(translations.txtDay)) + ': ' + isoDate + ((titleDaySelected !== '') ? '\n' + titleDaySelected : '') + ((titleDayEvents !== '') ? '\n' + titleDayEvents : '');
					tdClasses.push('events-calendar-day');
					tdClasses.push('events-calendar-date-' + isoDate);
					tdClasses.push('events-calendar-day-' + theDay);
					if(iscrrDay === true) {
						tdClasses.push('events-calendar-current-day');
						td.setAttribute('data-events-calendar-today', 'true');
					} //end if
					if(isSelectedDay === true) {
						tdClasses.push('events-calendar-selected-day');
						td.setAttribute('data-events-calendar-selected-day', 'true');
					} //end if
					if(dayHaveEvents === true) {
						tdClasses.push('events-calendar-events-day');
						td.setAttribute('data-events-calendar-events-day', 'true');
					} //end if
					textNode = document.createTextNode(date);
					date++;
				} else {
					// empty days after month ends
				} //end if else
				td.appendChild(textNode);
				if(tdClasses.length > 0) {
					td.className = tdClasses.join(' ');
				} //end if
				tr.appendChild(td);
			} //end for
			tBody.appendChild(tr);
		} //end for
		//--
		table.appendChild(tBody);
		div.appendChild(table);
		//--
		return div;
		//--
	}; //END
	// no export

	const showFullYear = (year, large=false, selectedDays={}, eventsDays={}, texts={}) => {
		//--
		const months = getMonths(large);
		//--
		const div = document.createElement('div');
		for(let i = 0, len = months.length; i < len; i++) {
			const table = create(year, i, large, selectedDays, eventsDays, texts);
			div.appendChild(table);
		} //end for
		//--
		return div;
		//--
	}; //END
	// no export

	const showWithAdiacentsMonth = (year, month, large=false, selectedDays={}, eventsDays={}, texts={}) => {
		//--
		const div = document.createElement('div');
		//--
		const crrMonth = month - 1;
		//--
		let prevYear  = year;
		let prevMonth = crrMonth - 1;
		if(prevMonth < 0) {
			prevYear  = prevYear - 1;
			prevMonth = 11;
		} //end if
		//--
		let nextYear  = year;
		let nextMonth = crrMonth + 1;
		if(nextMonth > 11) {
			nextYear = nextYear + 1;
			nextMonth = 0;
		} //end if
		//--
		const table1 = create(prevYear, prevMonth, large, selectedDays, eventsDays, texts);
		div.appendChild(table1);
		//--
		const table2 = create(year, crrMonth, large, selectedDays, eventsDays, texts);
		div.appendChild(table2);
		//--
		const table3 = create(nextYear, nextMonth, large, selectedDays, eventsDays, texts);
		div.appendChild(table3);
		//--
		return div;
		//--
	}; //END
	// no export

	const showMonth = (year, month, large=false, selectedDays={}, eventsDays={}, texts={}) => {
		//--
		const div = document.createElement('div');
		const table = create(year, month - 1, large, selectedDays, eventsDays, texts);
		div.appendChild(table);
		//--
		return div;
		//--
	}; //END
	// no export

	const parseJsonData = (data, infoArea) => {
		//--
		infoArea = _Utils$.stringPureVal(infoArea, true);
		//--
		data = _Utils$.stringPureVal(data, true);
		if(data === '') {
			return {};
		} //end if
		//--
		try {
			data = JSON.parse(data);
		} catch(err) {
			_p$.warn(_N$, 'JSON parse failed', infoArea, err);
			return {};
		} //end try catch
		//--
		if(!data) {
			_p$.warn(_N$, 'JSON data is Null', infoArea);
			return {};
		} //end if
		if(!_Utils$.isPlainObject(data)) {
			_p$.warn(_N$, 'JSON data is Invalid', infoArea);
			return {};
		} //end if
		//--
		return data;
		//--
	}; //END
	// no export

	const bindToDomElement = (elemId, opts) => {
		//--
		const _m$ = 'bindToDomElement';
		//--
		initLocales();
		//--
		const dateToday = new Date();
		const currentYear = dateToday.getFullYear();
		const currentMonth = dateToday.getMonth() + 1;
		//--
		const options = _Utils$.updateObject({
			year: currentYear,
			month: null, // if month is null will display the full year ...
			adiacents: false,
			weekStart: wkSt_M, // 0 = Sunday ; 1 = Monday
			sizeLarge: true,
			maxTitleEntries: maxDefaultTitleListEntries,
			selectedDays: {},
			eventsDays: {},
			texts: {},
			dayHandler: null, // (dayObj, $dayDomSelector) => { console.log(dayObj, $dayDomSelector); },
		}, opts);
		//--
		elemId = _Utils$.create_htmid(_Utils$.stringPureVal(elemId, true));
		if(elemId === '') {
			_p$.error(_N$, _m$, 'Element ID is Empty or Invalid');
			return;
		} //end if
		//--
		const $calendar = $('#' + elemId);
		if($calendar.length <= 0) {
			_p$.error(_N$, _m$, 'DOM Element Not Found:', elemId);
			return;
		} //end if
		//--
		options.year = _Utils$.format_number_int(options.year, false); // disallow negatives
		if(options.year < (currentYear - 1000)) {
			options.year = currentYear;
		} else if(options.year > (currentYear + 1000)) {
			options.year = currentYear;
		} //end if else
		//--
		if(options.month !== null) {
			options.month = _Utils$.format_number_int(options.month, false); // disallow negatives
			if(options.month === 0) {
				options.month = currentMonth;
			} //end if
			if(options.month < 1) {
				options.month = 1;
			} else if(options.month > 12) {
				options.month = 12;
			} //end if
		} //end if
		//--
		options.weekStart = _Utils$.format_number_int(options.weekStart, false); // disallow negatives
		if(options.weekStart !== 1) {
			options.weekStart = 0;
		} //end if
		wkSt_M = !! options.weekStart;
		//--
		options.sizeLarge = !! options.sizeLarge;
		//--
		options.maxTitleEntries = _Utils$.format_number_int(options.maxTitleEntries, false); // disallow negatives
		if(options.maxTitleEntries === 0) {
			options.maxTitleEntries = maxDefaultTitleListEntries;
		} //end if
		if(options.maxTitleEntries > maxDefaultTitleListEntries) {
			options.maxTitleEntries = maxDefaultTitleListEntries;
		} else if(options.maxTitleEntries < 1) {
			options.maxTitleEntries = 1;
		} //end if
		maxTitleListEntries = _Utils$.format_number_int(options.maxTitleEntries, false); // disallow negatives
		//--
		options.selectedDays = parseJsonData(options.selectedDays, 'options.selectedDays');
		//--
		options.eventsDays = parseJsonData(options.eventsDays, 'options.eventsDays');
		//--
		if(options.dayHandler !== null) {
			if(typeof(options.dayHandler) !== 'function') {
				options.dayHandler = null;
				_p$.warn(_N$, _m$, 'Day Handler is not a Function !');
			} //end if
		} //end if
		//--
		let cal;
		if(options.month !== null) { // month (+ adiacent months)
			if(options.adiacents === true) { // month + adiacent months
				cal = showWithAdiacentsMonth(options.year, options.month, options.sizeLarge, options.selectedDays, options.eventsDays, options.texts);
			} else { // month
				cal = showMonth(options.year, options.month, options.sizeLarge, options.selectedDays, options.eventsDays, options.texts);
			} //end if else
		} else { // year
			cal = showFullYear(options.year, options.sizeLarge, options.selectedDays, options.eventsDays, options.texts);
		} //end if else
		//--
		$calendar.empty();
		if(cal) {
			$calendar.html($(cal));
		} //end if
		//--
		if(typeof(options.dayHandler) === 'function') {
			$calendar.find('div.events-calendar-area div.events-calendar-month td').each((idx, el) => {
				//--
				const $el = $(el);
				//--
				$el.css({ 'cursor': 'pointer !important' });
				//--
				$el.on('click', (evt) => {
					//--
					const $elm = $(evt.currentTarget);
					//--
					const dayObj = {
						year:  		_Utils$.stringPureVal($elm.attr('data-events-calendar-year'), true),
						month: 		_Utils$.stringPureVal($elm.attr('data-events-calendar-month'), true),
						date:  		_Utils$.stringPureVal($elm.attr('data-events-calendar-date'), true),
						day:   		_Utils$.stringPureVal($elm.attr('data-events-calendar-day'), true),
						today: 		!! ((_Utils$.stringPureVal($elm.attr('data-events-calendar-today'), true).toLowerCase() === 'true') ? true : false),
						selected: 	!! ((_Utils$.stringPureVal($elm.attr('data-events-calendar-selected-day'), true).toLowerCase() === 'true') ? true : false),
						events: 	!! ((_Utils$.stringPureVal($elm.attr('data-events-calendar-events-day'), true).toLowerCase() === 'true') ? true : false),
					};
					//--
					try {
						options.dayHandler(dayObj, $elm);
					} catch(err) {
						console.error('Calendar Day Click Handler Error:', err);
					} //end try catch
					//--
				});
				//--
			});
		} //end if
		//--
	}; //END
	_C$.bindToDomElement = bindToDomElement; // export

	const unbindFromDomElement = (elemId) => {
		//--
		const _m$ = 'unbindFromDomElement';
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
		$('#' + elemId).off();
		//--
		$('#' + elemId).empty().html('');
		//--
	}; //END
	_C$.unbindFromDomElement = unbindFromDomElement; // export

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

}}; //END CLASS

window.smartJ$UiCalendar = smartJ$UiCalendar; // global export

//==================================================================
//==================================================================

// #END
