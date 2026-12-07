
// UI Tabs (SmartLightUI)
// (c) 2016-present unix-world.org
// License: BSD
// v.20261207

// DEPENDS: smartJ$Utils, smartJ$CryptoHash, smartJ$Dom | jQuery
// REQUIRES-CSS: tabs.css

//==================================================================
//==================================================================

//================== [ES6]

const smartJ$UiTabs = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'smartJ$UiTabs';
	const VER = 'r.20261207';

	// :: static
	const _C$ = this; // self referencing

	const _p$ = console;

	const _Utils$ = smartJ$Utils;
	const _Crypto$Hash = smartJ$CryptoHash;
	const _Dom$ = smartJ$Dom;
	const $ = _Dom$.$;
//	const $ = jQuery; // replaced by esQuery

	const svgLoaderImg = '<svg xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 32 32" width="32" height="32" fill="#778888" id="loading-spin"><path opacity="0.25" d="M16 0 A16 16 0 0 0 16 32 A16 16 0 0 0 16 0 M16 4 A12 12 0 0 1 16 28 A12 12 0 0 1 16 4"/><path d="M16 0 A16 16 0 0 1 32 16 L28 16 A12 12 0 0 0 16 4z"><animateTransform attributeName="transform" type="rotate" from="0 16 16" to="360 16 16" dur="0.8s" repeatCount="indefinite" /></path></svg><!-- github.com/jxnblk/loading ; License: MIT -->';
	const errLoadTab = 'TAB Loading FAILED: Async Load Timeout or Broken URL ...';
	const errInvalidLoadUrl = 'TAB Loading ERROR: Empty or Invalid URL ...';

	//=======================================

	const initTabs = function(tabs_id, selected=0, prevent_reload=false) {
		//-- input safety
		tabs_id = _Utils$.stringPureVal(tabs_id, true); // +trim
		tabs_id = _Utils$.create_htmid(tabs_id);
		if(tabs_id === '') {
			_p$.warn(_N$, 'initTabs', 'Invalid or Empty Element ID');
			return;
		} //end if
		prevent_reload = !! prevent_reload; // bool
		selected = _Utils$.format_number_int(selected, false);
		if(selected < 0) {
			selected = 0;
		} //end if
		//-- get tabs element
		const $elTab = $('#' + tabs_id);
		$elTab.attr('data-smart-js-elem-type', String(_N$));
		//-- apply tab styles
		$elTab.removeAttr('style').attr('class', '').addClass('smart_jstabs_container').attr('data-tabs-active', 'yes');
		//--
		$elTab.find('ul:first-child').removeAttr('style').attr('class', '').addClass('smart_jstabs_head').each((idex, elm) => {
			//-- process tabs
			const $tabsLinks = $(elm).find('a'); // find tab header links except the ones that have the attribute: id="tabs-exclude"
			let selectedTabById = _Utils$.stringPureVal(location.hash, true); // +trim ; if hash provided, use it to select tab
			//--
			let crrTab = 0;
			$tabsLinks.each((idx, el) => {
				const $el = $(el);
				if(!!$el.not('#tabs-exclude')) {
					$el.removeAttr('style').attr('class', '').addClass('smart_jstabs_inactive');
					let CrrHref = _Utils$.stringPureVal($el.attr('href'), true); // +trim
					if(CrrHref === '') {
						CrrHref = _Utils$.uuid();
						CrrHref =  String('#UNDEF--' + CrrHref + '--' + _Crypto$Hash.sha512(CrrHref));
					} //end if
					let crrHash = '';
					if(_Utils$.stringStartsWith(CrrHref, '#')) {
						crrHash = String(CrrHref);
					} //end if
					if(crrHash) {
						$(crrHash).attr('data-tabs-num', crrTab).attr('data-tabs-mode', 'internal').removeAttr('style').attr('class', '').addClass('smart_jstabs_content').hide();
					} else {
						const crrSha1 = String(tabs_id + '--URL--' + _Crypto$Hash.sha1(CrrHref));
						crrHash = String('#' + crrSha1);
						$el.attr('href', crrHash);
						$elTab.append('<div id="' + _Utils$.escape_html(crrSha1) + '" class="smart_jstabs_content" data-tabs-num="' + _Utils$.escape_html(crrTab) + '" data-tabs-mode="external" data-tabs-loaded="" data-tabs-url="' + _Utils$.escape_html(CrrHref) + '">... loading ...</div>');
						$('#' + crrSha1).hide();
					} //end if
					if(crrTab === selected) {
						if(selectedTabById === '') {
							selectedTabById = String(crrHash); // update selected tab by ID only if not already selected by hash
						} //end if
					} //end if
					crrTab++;
				} //end if
			});
			//-- if the location hash matches one of the links, use that as the active tab ; if no match is found, use the first link as the initial active tab.
			let $activeTab = $($tabsLinks[0]); // by default, select tab 0
			if(selectedTabById !== '') {
				let filteredTab = $tabsLinks[0];
				$tabsLinks.each((idx, el) => {
					const theHRef = $(el).attr('href');
					if(theHRef === selectedTabById) {
						if(!!$(el)[0]) {
							filteredTab = $(el)[0];
						} //end if
					} //end if
				});
				$activeTab = $(filteredTab);
			} //end if
			$activeTab.addClass('smart_jstabs_active');
			displayTabContent($activeTab.attr('href'), prevent_reload);
			//-- bind the click event handler
			$tabsLinks.each((idx, el) => {
				//--
				$(el).on('click', (evt) => {
					//-- prevent the anchor's default click action
					evt.preventDefault();
					const $el = $(evt.currentTarget);
					//-- test if tabs active
					if($elTab.attr('data-tabs-active') !== 'yes') {
						return;
					} //end if
					//-- make the old tab inactive
					$activeTab.removeClass('smart_jstabs_active');
					const theHash = _Utils$.stringPureVal($activeTab.attr('href'), true);
					const $tab = $(theHash);
					const isExternal = !! ($tab.attr('data-tabs-mode') === 'external');
					if((isExternal === true) && (prevent_reload !== true)) {
						$tab.empty().html(''); // this is safer for unbinding events
					} //end if
					$tab.hide();
					//-- update the selected tab with the new link and content
					$activeTab = $el;
					$activeTab.addClass('smart_jstabs_active');
					//-- activate tab
					displayTabContent($activeTab.attr('href'), prevent_reload);
					//--
				});
				//--
			});
			//--
		});
		//--
		return $elTab;
		//--
	} //END FUNCTION
	_C$.initTabs = initTabs; // export

	//=======================================

	const activateTabs = function(tabs_id, activation) {
		//-- input safety
		tabs_id = _Utils$.stringPureVal(tabs_id, true); // +trim
		tabs_id = _Utils$.create_htmid(tabs_id);
		if(tabs_id === '') {
			_p$.warn(_N$, 'activateTabs', 'Invalid or Empty Element ID');
			return;
		} //end if
		activation = !! activation;
		//-- get tabs element
		const $elTab = $('#' + tabs_id);
		//-- apply tab styles
		if(activation === false) {
			$elTab.attr('data-tabs-active', 'no');
		} else {
			$elTab.attr('data-tabs-active', 'yes');
		} //end if else
		//--
		$elTab.find('ul:first-child').each((ix, emt) => {
			const $links = $(emt).find('a').not('#tabs-exclude'); // find tab header links except the ones that have the attribute: id="tabs-exclude"
			$links.each((idx, el) => {
				if(activation === false) {
					$(el).addClass('smart_jstabs_disabled');
				} else {
					$(el).removeClass('smart_jstabs_disabled');
				} //end if else
			});
		});
		//--
		return $elTab;
		//--
	}; //END
	_C$.activateTabs = activateTabs; // export

	//=======================================

	// #PRIVATES#

	//=======================================

	const AjaxRequestGetURL = (y_url) => { // ES6
		//--
		const _m$ = 'AjaxRequestGetURL';
		//--
		y_url = _Utils$.stringPureVal(y_url, true); // +trim
		if(y_url === '') {
			_p$.error(_N$, _m$, 'WARN:', 'Empty URL');
			return null;
		} //end if
		if((y_url === '#') || (_Utils$.stringStartsWith(y_url, '#'))) {
			_p$.error(_N$, _m$, 'WARN:', 'Invalid URL:', y_url);
			return null;
		} //end if
		//--
		const ajxOpts = {
			async: 			true,
			type: 			'GET',
			url: 			String(y_url),
			contentType: 	false,
			processData: 	false,
			data: 			null,
			dataType: 		'html',
		};
		//--
		return $.ajax(ajxOpts);
		//--
	}; // END
	// no export

	//=======================================

	const getLoaderImg = () => String('data:image/svg+xml,' + _Utils$.escape_url(svgLoaderImg)); // ES6

	//=======================================

	const displayTabContent = function(the_hash, prevent_reload) { // ES6
		//--
		const _m$ = 'displayTabContent';
		//--
		the_hash = _Utils$.stringPureVal(the_hash, true); // +trim
		if(the_hash === '') {
			_p$.warn(_N$, _m$, 'WARN:', 'Empty Hash');
		} //end of
		//--
		prevent_reload = !! prevent_reload; // bool
		//--
		const $tabContent = $(the_hash);
		//--
		if($tabContent.attr('data-tabs-mode') === 'external') {
			//--
			$tabContent.show();
			//--
			if(!!$tabContent.attr('data-tabs-url')) {
				//--
				if(($tabContent.attr('data-tabs-loaded') !== 'yes') || (prevent_reload !== true)) {
					//--
					const imgLoader = '<img src="' + _Utils$.escape_html(getLoaderImg()) + '" alt="... loading TAB content ...">';
					//--
					$tabContent.empty().html('<div class="smart_jstabs_loader">' + imgLoader + '</div>');
					//--
					setTimeout(() => {
						const ajx = AjaxRequestGetURL($tabContent.attr('data-tabs-url'));
						if(ajx !== null) {
							ajx.done((msg) => {
								$tabContent.attr('data-tabs-loaded', 'yes').empty().html(_Utils$.stringPureVal(msg));
							}).fail((msg) => {
								_p$.warn(_N$, _m$, 'WARN:', errLoadTab, 'Tab:', the_hash);
								$(the_hash).empty().html('<div class="smart_jstabs_load_err">' + _Utils$.escape_html(errLoadTab) + '</div>');
							});
						} else {
							_p$.warn(_N$, _m$, 'WARN:', errInvalidLoadUrl, 'Tab:', the_hash);
							$(the_hash).empty().html('<div class="smart_jstabs_load_err">' + _Utils$.escape_html(errInvalidLoadUrl) + '</div>');
						} //end if else
					}, 500);
					//--
				} //end if else
				//--
			} //end if
			//--
		} else if($tabContent.attr('data-tabs-mode') === 'internal') {
			//--
			$tabContent.show();
			//--
		} else {
			//--
			_p$.warn(_N$, _m$, 'WARN:', 'Failed to activate Tab:', the_hash, '# Data-Mode:', $tabContent.attr('data-tabs-mode'))
			//--
		} //end if else
		//--
	}; //END
	// no export

	//=======================================

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

}}; //END CLASS

window.smartJ$UiTabs = smartJ$UiTabs; // global export

//==================================================================
//==================================================================

// END
