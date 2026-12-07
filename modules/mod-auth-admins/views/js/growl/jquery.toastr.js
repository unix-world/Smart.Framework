/*
 * Toastr v.3.7.8.1
 * (c) 2021-present unix-world.org
 *
 * Based on Toastr v.2.1.1
 * Copyright 2012-2015
 * Authors: John Papa, Hans Fjällemark, and Tim Ferrell.
 * All Rights Reserved.
 * Use, reproduction, distribution, and modification of this code is subject to the terms and
 * conditions of the MIT license
 * ARIA Support: Greta Krafsig
 * Project: https://github.com/CodeSeven/toastr
 */

// fixes by unixman r.20261006:
// 	* jQuery 3.7.1 ready (fixed XHTML Tags + fix deprecations)
// 	* Added options: onBeforeVisible, onVisible, onBeforeHidden + fix detect onHidden and these if type function
// 	* Added extra styles to be compliant with gritter and std css classes for growl
// 	* Added css translator for css classes from other growl components: translateCssClasses ; by now only supports gritter classes
// 	* core optimizations and refactoring
// 	* commented out effects

;(function(define) { define(['jquery'], function($) { // global define

	//--

	return (() => {

		//--

		const VER = '3.7.8.1';

		//--

		let $container;
		let listener;
		let toastId = 0;
		let previousToast;

		//--

		const getContainer = (options, create) => {
			if(!options) {
				options = getOptions();
			}
			$container = $('#' + options.containerId);
			if($container.length) {
				return $container;
			}
			if(create) {
				$container = createContainer(options);
			}
			return $container;
		};

		const subscribe = (callback) => {
			listener = callback;
		};

		//--

		const translateCssClasses = (class_name) => { // {{{SYNC-JS-GROWL-TRANSLATE-CLASSES}}}
			class_name = String(class_name || '');
			class_name = class_name.replace('gritter-', '');
			class_name = class_name.replace('toast-', '');
			class_name = class_name.replace('notify-', '');
			switch(class_name) {
				case 'summer': // std
				case 'light': // gritter, std
					class_name = 'toast-light';
					break;
				case 'neutral': // gritter
				case 'white': // std
				case 'info': // std
					class_name = 'toast-info';
					break;
				case 'dark': // gritter
				case 'black': // std
				case 'hint': // std
					class_name = 'toast-darknote';
					break;
				case 'blue': // gritter
				case 'notice': // std
					class_name = 'toast-notice';
					break;
				case 'green': // gritter
				case 'success': // std
					class_name = 'toast-success';
					break;
				case 'yellow': // gritter
				case 'warning': // std
					class_name = 'toast-warning';
					break;
				case 'pink': // gritter
				case 'colored': // std
				case 'error': // std
					class_name = 'toast-colored';
					break;
				case 'red': // gritter
				case 'fail': // std
				case 'fatal': // std
					class_name = 'toast-error';
					break;
				case '': // toastr default
					class_name = 'toast';
					break;
				default: // invalid, map to fatal
					class_name = 'toast-error';
			}
			return String(class_name);
		};

		//--

		const clear = ($toastElement, clearOptions) => {
			const options = getOptions();
			if(!$container) {
				getContainer(options);
			}
			if(!clearToast($toastElement, options, clearOptions)) {
				clearContainer(options);
			}
		};

		const remove = ($toastElement) => {
			const options = getOptions();
			if(!$container) {
				getContainer(options);
			}
			if($toastElement && $(':focus', $toastElement).length === 0) {
				removeToast($toastElement);
				return;
			}
			if($container.children().length) {
				$container.remove();
			}
		};

		// internal methods

		const clearContainer = (options) => {
			const toastsToClear = $container.children();
			for(let i = (toastsToClear.length - 1); i >= 0; i--) {
				clearToast($(toastsToClear[i]), options);
			}
		};

		const clearToast = ($toastElement, options, clearOptions) => {
			const force = clearOptions && clearOptions.force ? clearOptions.force : false;
			if($toastElement && (force || $(':focus', $toastElement).length === 0)) {
				//-- unixman
				if(options.enableEffects === true) {
					$toastElement[options.hideMethod]({
						duration: options.hideDuration,
						easing: options.hideEasing,
						complete: () => {
							removeToast($toastElement);
						},
					});
				} else { // by unixman
					$toastElement.hide();
					removeToast($toastElement);
				}
				//-- #
				return true;
			}
			return false;
		};

		const createContainer = (options) => {
			$container = $('<div></div>')
				.attr('id', options.containerId)
				.addClass(options.positionClass)
				.attr('aria-live', 'polite')
				.attr('role', 'alert');
			//-- unixman
		//	$container.appendTo($(options.target));
			$(options.target).append($container);
			//-- #
			return $container;
		};

		const getDefaults = () => {
			//--
			return {
				//-- public options

				title: '',
				message: '',

				timeOut: 7000, // Set timeOut to 0 to make it sticky

				appearanceClass: '', // to be set external

				closeButton: true,
				closeHtml: '<button type="button">&times;</button>',

				progressBar: true,

				onBeforeVisible: undefined, // or function
				onVisible: undefined, // or function
				onBeforeHidden: undefined, // or function
				onHidden: undefined, // or function

				newestOnTop: true,
				preventDuplicates: false,
				tapToDismiss: false,

				//-- private options

				containerId: 'toast-container',

				toastClass: 'toast',
				positionClass: 'toast-top-right',
				titleClass: 'toast-title',
				messageClass: 'toast-message',

				enableEffects: true, // by unixman

				showMethod: 'fadeIn', // fadeIn, slideDown, and show are built into jQuery
				showDuration: 300,
				showEasing: 'swing', // swing and linear are built into jQuery
				hideMethod: 'fadeOut',
				hideDuration: 1000,
				hideEasing: 'swing',

				target: 'body',

				debug: false,
			};
			//--
		};

		const publish = (args) => {
			if(!listener) {
				return;
			}
			listener(args);
		};

		const notify = (map) => {
			let options = getOptions();
			options = $.extend(options, map);

			const shouldExit = (map) => {
				if(map.preventDuplicates) {
					if(map.message === previousToast) {
						return true;
					} else {
						previousToast = map.message;
					}
				}
				return false;
			};

			if(shouldExit(options)) {
				return;
			}

			toastId++;

			$container = getContainer(options, true);

			let intervalId = null;
			const theEmptyDiv = '<div></div>';
			const $toastElement = $(theEmptyDiv);
			const $titleElement = $(theEmptyDiv);
			const $messageElement = $(theEmptyDiv);
			const $progressElement = $(theEmptyDiv);
			const $closeElement = $(options.closeHtml);
			const progressBar = {
				intervalId: null,
				hideEta: null,
				maxHideTime: null
			};
			const response = {
				toastId: toastId,
				state: 'visible',
				startTime: new Date(),
				options: options
			};

			const setAppearance = (map) => {
				if(map.appearanceClass != '') {
					$toastElement.addClass(map.appearanceClass);
				} else {
					$toastElement.addClass(map.toastClass);
				}
			};

			const setTitle = (map) => {
				if(map.title != '') {
					$titleElement.append(map.title).addClass(map.titleClass);
					$toastElement.append($titleElement);
				}
			};

			const setMessage = (map) => {
				if(map.message != '') {
					$messageElement.append(map.message).addClass(map.messageClass);
					$toastElement.append($messageElement);
				}
			};

			const setCloseButton = (map) => {
				if(map.closeButton === true) {
					$closeElement.addClass('toast-close-button').attr('role', 'button');
					$toastElement.prepend($closeElement);
				}
			};

			const setProgressBar = (map) => {
				if(map.progressBar === true) {
					$progressElement.addClass('toast-progress');
					$toastElement.prepend($progressElement);
				}
			};

			const setSequence = (map) => {
				if(map.newestOnTop === true) {
					$container.prepend($toastElement);
				} else {
					$container.append($toastElement);
				}
			};

			const displayProgressBar = () => {
				if(options.timeOut > 0) {
					intervalId = setTimeout(hideToast, options.timeOut);
					progressBar.maxHideTime = parseFloat(options.timeOut);
					progressBar.hideEta = new Date().getTime() + progressBar.maxHideTime;
					if(options.progressBar) {
						progressBar.intervalId = setInterval(updateProgress, 10);
					}
				}
			};

			const displayToast = () => {
				$toastElement.hide();
				if(options.onBeforeVisible && (typeof options.onBeforeVisible === 'function')) {
					options.onBeforeVisible();
				}
				//-- unixman
				if(options.enableEffects === true) {
					$toastElement[options.showMethod](
						{duration: options.showDuration, easing: options.showEasing, complete: options.onVisible}
					);
				} else { // by unixman
					$toastElement.show();
					if(options.onVisible && (typeof options.onVisible === 'function')) {
						setTimeout(() => {
							options.onVisible();
						}, options.showDuration);
					}
				}
				//-- #
				displayProgressBar();
			};

			const handleEvents = () => {
				$toastElement.hover(stickAround, delayedHideToast);
				if(options.tapToDismiss) {
					$toastElement.on('click', hideToast);
				}
				if(options.closeButton && $closeElement) {
					$closeElement.on('click', (event) => {
						if(event.stopPropagation) {
							event.stopPropagation();
						} else if(event.cancelBubble !== undefined && event.cancelBubble !== true) {
							event.cancelBubble = true;
						}
						hideToast(true);
					});
				}
			};

			const hideToast = (override) => {
				if($(':focus', $toastElement).length && !override) {
					return;
				}
				clearTimeout(progressBar.intervalId);
				//-- unixman
				if(options.enableEffects === true) {
					return $toastElement[options.hideMethod]({
						duration: options.hideDuration,
						easing: options.hideEasing,
						complete: () => {
							if(options.onBeforeHidden && (typeof options.onBeforeHidden === 'function') && response.state !== 'hidden') {
								options.onBeforeHidden();
							}
							removeToast($toastElement);
							response.state = 'hidden';
							response.endTime = new Date();
							if(options.onHidden && (typeof options.onHidden === 'function') && response.state === 'hidden') {
								options.onHidden();
							}
							publish(response);
						},
					});
				} else { // by unixman
					$toastElement.hide();
					if(options.onBeforeHidden && (typeof options.onBeforeHidden === 'function') && response.state !== 'hidden') {
						options.onBeforeHidden();
					}
					removeToast($toastElement);
					response.state = 'hidden';
					response.endTime = new Date();
					if(options.onHidden && (typeof options.onHidden === 'function') && response.state === 'hidden') {
						setTimeout(() => {
							options.onHidden();
						}, options.hideDuration/2);
					}
					publish(response);
					return $toastElement;
				}
				//-- #
			};

			const delayedHideToast = () => {
				displayProgressBar();
			};

			const stickAround = () => {
				clearTimeout(intervalId);
				progressBar.hideEta = 0;
				//-- unixman
				if(options.enableEffects === true) {
					$toastElement.stop(true, true)[options.showMethod](
						{duration: options.showDuration, easing: options.showEasing}
					);
				}
				//-- #
			};

			const updateProgress = () => {
				const percentage = ((progressBar.hideEta - (new Date().getTime())) / progressBar.maxHideTime) * 100;
				$progressElement.width(percentage + '%');
			};

			setAppearance(options);
			setTitle(options);
			setMessage(options);
			setCloseButton(options);
			setProgressBar(options);
			setSequence(options);

			displayToast();

			handleEvents();

			publish(response);

			if(options.debug && console) {
				console.log(response);
			}

			return $toastElement;

		};

		const getOptions = () => {
			return $.extend({}, getDefaults(), toastr.options);
		};

		const removeToast = ($toastElement) => {
			if(!$container) {
				$container = getContainer();
			}
			if($toastElement.is(':visible')) {
				return;
			}
			$toastElement.remove();
			$toastElement = null;
			if($container.children().length === 0) {
				$container.remove();
				previousToast = undefined;
			}
		};

		//--

		const toastr = {
			version: VER,
			options: {},
			notify: notify,
			clear: clear,
			remove: remove,
			subscribe: subscribe,
			getContainer: getContainer,
			translateCssClasses: translateCssClasses,
		};

		//--

		return toastr;

		//--

	})();

	//-- #

});
}(typeof define === 'function' && define.amd ? define : function (deps, factory) {
//	if(typeof module !== 'undefined' && module.exports) { // NodeJs
//		module.exports = factory(require('jquery'));
//	} else {
		jQuery.toastr = factory(window['jQuery']);
//	}
}));

// #end
