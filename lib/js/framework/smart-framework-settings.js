
// [@[#[!NO-STRIP!]#]@]
// Default Settings for Smart.Framework JS
// smart-framework-settings.js
// v.20261207

// these are the essential (optional) settings

const smartJ$OptPrefix = ''; // if set to '#' will not use images or html loader features
const smartJ$Options = {
	BrowserUtils: {
		LanguageId: 'en',
		CookieLifeTime: 0,
		CookieDomain: '',
		CookieSameSitePolicy: 'Lax',
		Notifications: 'growl',
		NotificationDialogType: 'auto',
		ModalBoxProtected: true,
		NotifyLoadError: false,
	},
};
Object.seal(smartJ$Options); // sec.
Object.freeze(smartJ$Options); // sec.

if(typeof(window) !== 'undefined') {
	window.smartJ$Options = smartJ$Options; // g-exp.
} //end if

// #END
