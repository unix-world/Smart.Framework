
// oauth2 :: formRecord Handler :: Locale: RO
// (c) 2023-present unix-world.org
// v.20261110

const oauth2FormHandlerLangRO = new class{constructor(){ // STATIC CLASS
	'use strict';
	const _N$ = 'oauth2FormHandlerLangRO';
	const VER = '20261110';

	// :: static
	const _C$ = this; // self referencing

	//-- lock
	Object.seal(_C$);
	Object.freeze(_C$);
	//-- #

	const translations = {
		language: 			'ro',
		notice: 			'Notificare',
		btnStep1: 			'Pas 1: Obține Codul de Autorizare de la Server-ul OAuth2',
		btnStep2: 			'Pas 2: Inițializează Token-urile OAuth2 și Salvează OAuth2 APP',
		errIdEmpty: 		'ID-ul pentru OAuth2 APP este nul sau are o lungime invalidă',
		errIdInvalid: 		'ID-ul pentru OAuth2 APP conține caractere invalide',
		errDescription: 	'Descrierea pentru OAuth2 APP este nulă sau prea scurtă',
		errO2ClientId: 		'ID-ul de Client OAuth2 este nul',
		errO2ClientSecret: 	'Secretul pentru Clientul OAuth2 este nul',
		errO2UrlRedirect: 	'URL-ul de Redirecționare pentru OAuth2 este nul',
		errO2UrlAuth: 		'URL-ul pentru OAuth2 Auth este nul sau invalid',
		errO2UrlToken: 		'URL-ul pentru OAuth2 Token este nul sau invalid',
		errO2Code: 			'Codul de Autorizare OAuth2 este nul',
		errO2Verifier: 		'Codul de Verificare OAuth2 este nul sau invalid',
		errO2PCKEMethod: 	'Metoda OAuth2 PKCE este invalidă',
		errO2PCKEChallenge: 'Hash-ul tip OAuth2 PKCE Challenge este nul pentru Metoda',
		errFormStep: 		'Eroare: Pas Invalid pentru acest Formular',
	};

	if(typeof(oauth2FormHandler) !== 'undefined') {
		oauth2FormHandler.setTranslations(translations);
	} else {
		_p$.warn(_N$, 'Failed to Set Translations, oauth2FormHandler has not been loaded yet !');
	} //end if else

}}; //END CLASS

window.oauth2FormHandlerLangRO = oauth2FormHandlerLangRO; // global export

// #END
