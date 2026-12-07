
// UI Notify (SmartLightUI) v.3.1.7.8
// (c) 2021-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$Utils, smartJ$Dom
// REQUIRES-CSS: notify.css

//==================================================================
//==================================================================

// Based on Toastr v.2.1.1 @ github.com/CodeSeven/toastr # License: MIT
// (c) 2012-2015, John Papa, Hans Fjällemark, Tim Ferrell, Greta Krafsig

//================== [ES6]

const smartJ$UiNotify = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$UiNotify';
	const VER = 'r.20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Dom$ = smartJ$Dom;
	const $ = _Dom$.$;
//	const $ = jQuery; // replaced by esQuery

	const dEBUG = false;

	//--
	_C$.version = VER;
	//--

	let $container;
	let listener;
	let notifId = 0;
	let previousNotif;

	//--

	const translateCssClasses = (class_name) => { // {{{SYNC-JS-GROWL-TRANSLATE-CLASSES}}}
		//--
		class_name = _Utils$.stringPureVal(class_name, true).toLowerCase();
		//--
		class_name = class_name.replace('gritter-', ''); // gritter
		class_name = class_name.replace('toast-', ''); // toastr
		class_name = class_name.replace('notify-', ''); // notify
		//--
		switch(class_name) {
			case 'summer': // std
			case 'light': // gritter, std
				class_name = 'notify-light';
				break;
			case 'neutral': // gritter
			case 'white': // std
			case 'info': // std
				class_name = 'notify-info';
				break;
			case 'dark': // gritter
			case 'black': // std
			case 'hint': // std
				class_name = 'notify-dark';
				break;
			case 'blue': // gritter
			case 'details': // gritter
			case 'notice': // std
				class_name = 'notify-notice';
				break;
			case 'green': // gritter
			case 'ok': // std
			case 'success': // std
				class_name = 'notify-success';
				break;
			case 'yellow': // gritter
			case 'warn': // std
			case 'warning': // std
				class_name = 'notify-warning';
				break;
			case 'pink': // gritter
			case 'colored': // std
			case 'err': // std
			case 'error': // std
				class_name = 'notify-colored';
				break;
			case 'red': // gritter
			case 'fail': // std
			case 'failed': // std
			case 'fatal': // std
				class_name = 'notify-error';
				break;
			case 'default':
			case 'azure': // notify default
			case '': // notify default
				class_name = 'notify-default';
				break;
			default: // invalid, map to default
				_p$.warn(_N$, 'CssClass is Invalid:', class_name);
				class_name = 'notify-default';
		} //end switch
		//--
		return String(class_name);
		//--
	}; //END
	_C$.translateCssClasses = translateCssClasses; // export

	//--

	const theEmptyDiv = '<div></div>';
	const closeHtml = '<button type="button">&times;</button>';

	const containerId = 'notify-container';
	const defaultCssClass = 'notify-default';
	const defaultCssPosClass = 'notify-top-right';
	const titleClass = 'notify-title';
	const messageClass = 'notify-message';

	const defaultOptions = {
		//--
		title: '',
		message: '',

		appearanceClass: '', // the color theme
		timeOut: 7000, // Set timeOut to 0 to make it sticky

		closeButton: true,
		progressBar: true,
		newestOnTop: false,
		preventDuplicates: false,
		tapToDismiss: false,

		onBeforeVisible: null, // or function
		onVisible: null, // or function
		onBeforeHidden: null, // or function
		onHidden: null, // or function

		//-- private options

		notifClass: defaultCssClass,
		positionClass: defaultCssPosClass,

		enableEffects: true, // by unixman

		showMethod: 'fadeIn',  // supported by esQuery and jQuery
		showDuration: 400,
		showEasing: 'swing',   // swing and linear are built into jQuery ; ignored by esQuery
		hideMethod: 'fadeOut', // supported by esQuery and jQuery
		hideDuration: 500,
		hideEasing: 'swing',

		target: 'body',
		//--
	};

	const getOptions = () => {
		//--
		return defaultOptions;
		//--
	}; //END
	// no export

	const isElementHovered = ($el) => { // by unixman
		//--
		if(!$el) {
			return false;
		} //end if
		//--
	//	return !! $el.is(':hover');
		return !! $el.attr('data-hover');
		//--
	};

	//--

	const getContainer = (create) => {
		//--
		const options = getOptions();
		//--
		$container = $('#' + containerId);
		if($container.length) {
			return $container;
		} //end if
		if(create) {
			$container = createContainer(options);
		} //end if
		//--
		return $container;
		//--
	}; //END
	_C$.getContainer = getContainer; // export

	const subscribe = (callback) => {
		//--
		listener = callback;
		//--
	}; //END
	_C$.subscribe = subscribe; // export

	const clear = ($notifyElement, clearOptions) => {
		//--
		const options = getOptions();
		//--
		if(!$container) {
			getContainer(options);
		} //end if
		if(!clearNotif($notifyElement, options, clearOptions)) {
			clearContainer(options);
		} //end if
		//--
	}; //END
	_C$.clear = clear; // export

	const remove = ($notifyElement) => {
		//--
		const options = getOptions();
		//--
		if(!$container) {
			getContainer(options);
		} //end if
		if($notifyElement && !isElementHovered($notifyElement)) {
			removeNotif($notifyElement);
			return;
		} //end if
		if($container.children().length) {
			$container.remove();
		} //end if
		//--
	}; //END
	_C$.remove = remove; // export

	//-- [ internal methods ]

	const clearContainer = (options) => {
		//--
		const notifsToClear = $container.children();
		//--
		for(let i = (notifsToClear.length - 1); i >= 0; i--) {
			clearNotif($(notifsToClear[i]), options);
		} //end for
		//--
	}; //END
	// no export

	const clearNotif = ($notifyElement, options, clearOptions) => {
		//--
		const force = !! (clearOptions && clearOptions.force ? clearOptions.force : false);
		//--
		if($notifyElement && (force || !isElementHovered($notifyElement))) {
			//-- unixman
			if(options.enableEffects === true) {
				$notifyElement[options.hideMethod]({
					easing: options.hideEasing,
					duration: options.hideDuration,
					complete: () => {
						removeNotif($notifyElement);
					},
				});
			} else { // by unixman
				$notifyElement.hide();
				removeNotif($notifyElement);
			} //end if else
			//-- #
			return true;
			//--
		} //end if
		//--
		return false;
		//--
	}; //END
	// no export

	const createContainer = (options) => {
		//--
		options.positionClass = _Utils$.stringPureVal(options.positionClass, true).toLowerCase();
		switch(options.positionClass) {
			case 'notify-bottom-full-width':
			case 'notify-top-full-width':
			case 'notify-bottom-center':
			case 'notify-top-center':
			case 'notify-bottom-left':
			case 'notify-top-left':
			case 'notify-bottom-right':
			case 'notify-top-right':
				break;
			default:
				options.positionClass = defaultCssPosClass;
				break;
		} //end switch
		//--
		$container = $(theEmptyDiv).attr('id', containerId).addClass(options.positionClass).attr('aria-live', 'polite').attr('role', 'alert');
		//--
		$(options.target).append($container);
		//--
		return $container;
		//--
	}; //END
	// no export

	const publish = (args) => {
		//--
		if(!listener) {
			return;
		} //end if
		//--
		listener(args);
		//--
	}; //END
	// no export

	const removeNotif = ($notifyElement) => {
		//--
		if(!$container) {
			$container = getContainer();
		} //end if
		//-- fix by unixman: must be removed even if hidden because otherwise the progressbar will run in background infinitely !
	//	if($notifyElement.is(':visible')) {
	//		return;
	//	} //end if
		//-- #
		$notifyElement.remove();
		$notifyElement = null;
		if($container.children().length === 0) {
			$container.remove();
			previousNotif = null;
		} //end if
		//--
	}; //END

	const notify = (map) => {
		//--
		map = map ?? {};
		//--
		let options = getOptions();
		options = $.extend(options, map);
		//--
		const shouldExit = (map) => {
			if(map.preventDuplicates === true) {
				if(map.message === previousNotif) {
					return true;
				} else {
					previousNotif = map.message;
				} //end if else
			} //end if
			return false;
		}; //end
		//--
		if(shouldExit(options)) {
			return;
		} //end if
		//--
		notifId++;
		//--
		$container = getContainer(options, true);
		//--
		let intervalId = null;
		//--
		const $notifyElement = $(theEmptyDiv);
		const $titleElement = $(theEmptyDiv);
		const $messageElement = $(theEmptyDiv);
		const $progressElement = $(theEmptyDiv);
		const $closeElement = $(closeHtml);
		//--
		const progressBar = {
			intervalId: null,
			hideEta: null,
			maxHideTime: null,
		};
		//--
		const response = {
			notifId: notifId,
			state: 'visible',
			startTime: new Date(),
			options: options,
		};
		//--
		const setAppearance = (map) => {
			$notifyElement.parent().focus(); // unixman: fix focus
			let theClass = _Utils$.stringPureVal(map.appearanceClass, true);
			if(theClass == '') {
				theClass = _Utils$.stringPureVal(map.notifClass, true);
			}
			theClass = translateCssClasses(theClass); // will apply lower case
			if(theClass == '') {
				theClass = defaultCssClass;
			} //end if
			$notifyElement.addClass(theClass);
		}; //end
		//--
		const setTitle = (map) => {
			if(map.title != '') {
				$titleElement.append('<div>' + map.title + '</div>').addClass(titleClass);
				$notifyElement.append($titleElement);
			} //end if
		}; //end
		//--
		const setMessage = (map) => {
			if(map.message != '') {
				$messageElement.append('<div>' + map.message + '</div>').addClass(messageClass);
				$notifyElement.append($messageElement);
			} //end if
		}; //end
		//--
		const setCloseButton = (map) => {
			if(map.closeButton === true) {
				$closeElement.addClass('notify-close-button').attr('role', 'button');
				$notifyElement.prepend($closeElement);
			} //end if
		}; // end
		//--
		const setProgressBar = (map) => {
			if(map.progressBar === true) {
				$progressElement.addClass('notify-progress');
				$notifyElement.prepend($progressElement);
			} //end if
		}; //end
		//--
		const setSequence = (map) => {
			if(map.newestOnTop === true) {
				$container.prepend($notifyElement);
			} else {
				$container.append($notifyElement);
			} //end if
		}; //end
		//--
		const displayProgressBar = () => {
			let theTimeout = _Utils$.format_number_int(options.timeOut, false); // allow only positive int
			if(theTimeout > 0) {
				if(theTimeout < 1000) { // 1 sec, min ; ... less should be unapropriate ...
					theTimeout = 1000;
				} else if(theTimeout > 60000) { // 60 sec, max ; ... more should be unapropriate ...
					theTimeout = 60000;
				} //end if
			} //end if
			if(theTimeout > 0) {
				intervalId = setTimeout(hideNotif, theTimeout); // {{{SYNC-TIMEOUT-INTERVAL-ID}}}
				progressBar.maxHideTime = theTimeout;
				progressBar.hideEta = new Date().getTime() + progressBar.maxHideTime;
				if(options.progressBar === true) {
					if(progressBar.intervalId !== null) {
						try {
							clearInterval(progressBar.intervalId); // fix by unixman, was running in background after mouseover
						} catch(err) {
							_p$.warn(_N$, 'notify.displayProgressBar#clearInterval, Failed:', err);
						} //end try catch
						progressBar.intervalId = null; // reset
					} //end if
					progressBar.intervalId = setInterval(updateProgress, 10);
				} //end if
			} //end if
		}; //end
		//--
		const displayNotif = () => {
			if(options.onBeforeVisible && (typeof(options.onBeforeVisible) === 'function')) {
				options.onBeforeVisible();
			} //end if
			//-- unixman
			if(options.enableEffects === true) {
				$notifyElement.hide();
				$notifyElement[options.showMethod]({
					easing: options.showEasing,
					duration: options.showDuration,
					complete: options.onVisible,
				});
			} else { // by unixman
				if(options.onVisible && (typeof(options.onVisible) === 'function')) {
					setTimeout(() => {
						options.onVisible();
					}, options.showDuration);
				} //end if
			} //end if else
			//-- #
			displayProgressBar();
			//--
		}; //end
		//--
		const handleEvents = () => {
			$notifyElement.hover(stickAround, delayedHideNotif);
			if(options.tapToDismiss === true) {
				$notifyElement.on('click', hideNotif);
			} //end if
			if((options.closeButton === true) && $closeElement) {
				$closeElement.on('click', (event) => {
					if(event.stopPropagation) {
						event.stopPropagation();
					} else if(event.cancelBubble !== undefined && event.cancelBubble !== true) {
						event.cancelBubble = true;
					} //end if else
					hideNotif(true);
				});
			} //end if
		}; //end
		//--
		const hideNotif = (override) => {
			//--
			if(!!isElementHovered($notifyElement) && !override) {
				return;
			} //end if
			//--
			if(progressBar.intervalId !== null) {
				try {
					clearInterval(progressBar.intervalId); // bug fix by unixman: this was handled by an setInterval not setTimeout, thus clearTimeout does nothing !
				} catch(err) {
					_p$.warn(_N$, 'notify.hideNotif#clearInterval, Failed:', err);
				} //end try catch
				progressBar.intervalId = null; // reset
			} //end if
			//-- unixman
			if(options.enableEffects === true) {
				return $notifyElement[options.hideMethod]({
					easing: options.hideEasing,
					duration: options.hideDuration,
					complete: () => {
						if(options.onBeforeHidden && (typeof(options.onBeforeHidden) === 'function') && response.state !== 'hidden') {
							options.onBeforeHidden();
						} //end if
						removeNotif($notifyElement);
						response.state = 'hidden';
						response.endTime = new Date();
						if(options.onHidden && (typeof(options.onHidden) === 'function') && response.state === 'hidden') {
							options.onHidden();
						} //end if
						publish(response);
					},
				});
			} else { // by unixman
				$notifyElement.hide();
				if(options.onBeforeHidden && (typeof(options.onBeforeHidden) === 'function') && response.state !== 'hidden') {
					options.onBeforeHidden();
				} //end if
				removeNotif($notifyElement);
				response.state = 'hidden';
				response.endTime = new Date();
				if(options.onHidden && (typeof(options.onHidden) === 'function') && response.state === 'hidden') {
					setTimeout(() => {
						options.onHidden();
					}, options.hideDuration);
				} //end if
				publish(response);
				return $notifyElement;
			} //end if else
			//-- #
		}; //end
		//--
		const delayedHideNotif = () => {
			$notifyElement.attr('data-hover', ''); // unixman
			displayProgressBar();
		}; //end
		//--
		const stickAround = () => {
			$notifyElement.attr('data-hover', '1'); // unixman
			try {
				clearTimeout(intervalId); // {{{SYNC-TIMEOUT-INTERVAL-ID}}}
			} catch(err) {
				_p$.warn(_N$, 'notify.stickAround#clearTimeout, Failed:', err);
			} //end try catch
			intervalId = null; // reset
			progressBar.hideEta = 0; // reset
		}; //end
		//--
		const updateProgress = () => {
			let percentage = 0;
			if(progressBar.hideEta > 0) {
				percentage = ((progressBar.hideEta - (new Date().getTime())) / progressBar.maxHideTime) * 100;
			} else {
				percentage = 100;
			} //end if else
			if(percentage <= 0) {
				if(percentage < 0) {
					percentage = 0;
				} //end if
				if(progressBar.intervalId !== null) {
					try {
						clearInterval(progressBar.intervalId);
					} catch(err) {
						_p$.warn(_N$, 'notify.updateProgress#clearInterval, Failed:', err);
					} //end try catch
					progressBar.intervalId = null; // reset
				} //end if
			} //end if
			if(dEBUG) {
				_p$.log(_N$, 'notify', 'Debug ProgressBar Percentage:', percentage);
			} //end if
			$progressElement.width(percentage + '%');
		}; //end
		//--
		setAppearance(options);
		setTitle(options);
		setMessage(options);
		setCloseButton(options);
		setProgressBar(options);
		setSequence(options);
		//--
		displayNotif();
		//--
		handleEvents();
		//--
		publish(response);
		//--
		if(dEBUG) {
			_p$.log(_N$, 'notify', 'Debug Response:', response);
		} //end if
		//--
		return $notifyElement;
		//--
	}; //END
	_C$.notify = notify; // export

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

}}; //END CLASS

window.smartJ$UiNotify = smartJ$UiNotify; // global export

//==================================================================
//==================================================================

// #END
