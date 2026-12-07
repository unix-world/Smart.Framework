
// [@[#[!NO-STRIP!]#]@]
// Minimal Settings for Smart.Framework JS
// (c) 2006-present unix-world.org - all rights reserved
// settings.js
// v.20261207

// settings.js

const smartJ$OptPrefix = ''; // if set to '#' will not use images or html loader features

const smartJ$Options = {};
Object.seal(smartJ$Options); // sec.
Object.freeze(smartJ$Options); // sec.

if(typeof(window) !== 'undefined') {
	window.smartJ$Options = smartJ$Options; // g-exp.
} //end if

// #END
