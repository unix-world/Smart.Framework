<?php
// [LIB - Smart.Framework / Samples / Test (Unicode) Strings]
// (c) 2006-2021 unix-world.org - all rights reserved
// r.8.7 / smart.framework.v.8.7

// Class: \SmartModExtLib\Samples\TestUnitStrings
// Type: Module Library
// Info: this class integrates with the default Smart.Framework modules autoloader so does not need anything else to be setup

namespace SmartModExtLib\Samples;

//----------------------------------------------------- PREVENT DIRECT EXECUTION (Namespace)
if(!\defined('\\SMART_FRAMEWORK_RUNTIME_READY')) { // this must be defined in the first line of the application
	@\http_response_code(500);
	die('Invalid Runtime Status in PHP Script: '.@\basename(__FILE__).' ...');
} //end if
//-----------------------------------------------------

// [===]+[!==] ready

//=====================================================================================
//===================================================================================== CLASS START [OK: NAMESPACE]
//=====================================================================================


/**
 * Test (Unicode) Strings
 *
 * @access 		private
 * @internal
 *
 * @version 	v.20261205
 *
 */
final class TestUnitStrings {

	// ::

	private const ENTITIES_TEXT 	= 'Platform クラウドアプリケーションプラットフォーム \'áâãäåāăąÁÂÃÄÅĀĂĄćĉčçĆĈČÇďĎèéêëēĕėěęÈÉÊËĒĔĖĚĘĝģĜĢĥħĤĦìíîïĩīĭȉȋįÌÍÎÏĨĪĬȈȊĮĳĵĲĴķĶĺļľłĹĻĽŁñńņňÑŃŅŇòóôõöōŏőøœÒÓÔÕÖŌŎŐØŒŕŗřŔŖŘșşšśŝßȘŞŠŚŜțţťȚŢŤùúûüũūŭůűųÙÚÛÜŨŪŬŮŰŲŵŴẏỳŷÿýẎỲŶŸÝźżžŹŻŽ "';
	private const ENTITIES_HTML 	= 'Platform &#12463;&#12521;&#12454;&#12489;&#12450;&#12503;&#12522;&#12465;&#12540;&#12471;&#12519;&#12531;&#12503;&#12521;&#12483;&#12488;&#12501;&#12457;&#12540;&#12512; \'&#225;&#226;&#227;&#228;&#229;&#257;&#259;&#261;&#193;&#194;&#195;&#196;&#197;&#256;&#258;&#260;&#263;&#265;&#269;&#231;&#262;&#264;&#268;&#199;&#271;&#270;&#232;&#233;&#234;&#235;&#275;&#277;&#279;&#283;&#281;&#200;&#201;&#202;&#203;&#274;&#276;&#278;&#282;&#280;&#285;&#291;&#284;&#290;&#293;&#295;&#292;&#294;&#236;&#237;&#238;&#239;&#297;&#299;&#301;&#521;&#523;&#303;&#204;&#205;&#206;&#207;&#296;&#298;&#300;&#520;&#522;&#302;&#307;&#309;&#306;&#308;&#311;&#310;&#314;&#316;&#318;&#322;&#313;&#315;&#317;&#321;&#241;&#324;&#326;&#328;&#209;&#323;&#325;&#327;&#242;&#243;&#244;&#245;&#246;&#333;&#335;&#337;&#248;&#339;&#210;&#211;&#212;&#213;&#214;&#332;&#334;&#336;&#216;&#338;&#341;&#343;&#345;&#340;&#342;&#344;&#537;&#351;&#353;&#347;&#349;&#223;&#536;&#350;&#352;&#346;&#348;&#539;&#355;&#357;&#538;&#354;&#356;&#249;&#250;&#251;&#252;&#361;&#363;&#365;&#367;&#369;&#371;&#217;&#218;&#219;&#220;&#360;&#362;&#364;&#366;&#368;&#370;&#373;&#372;&#7823;&#7923;&#375;&#255;&#253;&#7822;&#7922;&#374;&#376;&#221;&#378;&#380;&#382;&#377;&#379;&#381; "';

	private const LOREM_ISO_TEXT 	= 'Lorem Ipsum dolor sit Amet';
	private const UNICODE_TEXT   	= '"Unicode78źź:ăĂîÎâÂșȘțȚşŞţŢグッド';

	private const IDN_DOMAIN_UNICODE = 'jösefsson.tßst123.org';
	private const IDN_DOMAIN_ISO     = 'xn--jsefsson-n4a.xn--tst123-bta.org';
	private const IDN_EMAIL_UNICODE  = 'räksmörgås@jösefsson.tßst123.org';
	private const IDN_EMAIL_ISO      = 'xn--rksmrgs@jsefsson-vnbx43ag.xn--tst123-bta.org';


	//============================================================
	public static function testStr() {
		//--
		return self::ENTITIES_TEXT.' <p></p> ? & * ^ $ @ ! ` ~ % () [] {} | \ / + - _ : ; , . #\'0.51085630 1454529172#'."\r\n\t".'`~@#$%^&*()-_=+[{]}|;:"<>,.?/\\'; // this must be NOT dynamic
		//--
	} //END FUNCTION
	//============================================================


	//============================================================
	public static function testUnicode($str_php, $str_js) {

		//--
		$time = \microtime(true);
		//--

		//--
		$invalid_string = (string) self::UNICODE_TEXT.pack("H*" ,'c32e').'#';
		//--

		//--
		$err = '';
		//--

		//--
		$tests[] = '===== Unicode STRING / TESTS: =====';
		//--

		//--
		if((string)$err === '') {
			$the_test = 'safeOrd with single byte escaped characters';
			$tests[] = $the_test;
			$arrOrd = [
				[ '\\' 		, "\\"     ],
				[ '\0' 		, \chr(0)  ],
				[ "\0" 		, \chr(0)  ],
				[ '\x00' 	, \chr(0)  ],
				[ "\x00" 	, \chr(0)  ],
				[ '\1' 		, \chr(1)  ],
				[ '\2' 		, \chr(2)  ],
				[ '\3' 		, \chr(3)  ],
				[ '\4' 		, \chr(4)  ],
				[ '\5' 		, \chr(5)  ],
				[ '\6' 		, \chr(6)  ],
				[ '\7' 		, \chr(7)  ], // this is octal sequence, min is 0, max is 6 ; then next is \a
				[ '\a' 		, \chr(7)  ],
				[ "\a" 		, \chr(7)  ],
				[ '\b' 		, \chr(8)  ],
				[ "\b" 		, \chr(8)  ],
				[ '\f' 		, "\f"     ],
				[ '\x0C' 	, "\f"     ],
				[ "\x0C" 	, "\f"     ],
				[ '\v' 		, "\v"     ],
				[ '\x0B' 	, "\v"     ],
				[ "\x0B" 	, "\v"     ],
				[ '\r' 		, "\r"     ],
				[ '\13' 	, "\13"    ],
				[ '\33' 	, "\33"    ],
				[ '\34' 	, "\34"    ],
				[ '\35' 	, "\35"    ],
				[ '\36' 	, "\36"    ],
				[ '\37' 	, "\37"    ],
				[ '\n' 		, "\n"     ],
				[ '\t' 		, "\t"     ],
				[ ' ' 		, " "      ],
				[ '@' 		, "@"      ],
				[ '^' 		, "^"      ],
				[ '_' 		, "_"      ],
				[ '`' 		, "`"      ],
				[ '|' 		, "|"      ],
				[ '~' 		, "~"      ],
				[ '\177' 	, "\177"   ],
				[ '\'' 		, "'"      ],
			];
			$i = 0;
			foreach($arrOrd as $kk => $vv) {
				$key = $vv[0];
				$val = $vv[1];
				if(
					(\Smart::safeOrd((string)$key) !== (int)\Smart::safeOrd((string)$val))
					OR
					(\Smart::safeOrd((string)$key) !== \ord((string)\stripcslashes((string)$val)))
				) {
					$err = 'Test Failed at `'.$key.'` #'.$i; // PHP 8.5 deprecations fix # test
					break;
				} //end if
				$i++;
			} //end foreach
		} //end if
		//--

		//--
		$regex_positive = '/^[\w"\:\?]+$/';
		$regex_negative = '/[^\w"\:\?]/';
		//--

		//--
		if((string)$err === '') {
			$the_test = 'Unicode Characters Encoding Detection';
			$tests[] = $the_test;
			$teststr = [
				'A * B',
				'A / B',
				'A - B',
				'A + B', // expected to fail in PHP 8.1 / 8.2 may fail if detected as UTF-7 (as in new iconv versions)
				'3 + 4', // expected to fail in PHP 8.1 / 8.2 may fail if detected as UTF-7 (as in new iconv versions)
			];
			foreach($teststr as $kk => $vv) {
				$encoding = \SmartUnicode::detect_encoding((string)$vv);
				if((string)$encoding !== (string)\SMART_FRAMEWORK_CHARSET) {
					$err = 'ERROR: '.$the_test.' FAILED with string: `'.$vv.'` ; Encoding is `'.$encoding.'` instead of `'.\SMART_FRAMEWORK_CHARSET.'`';
					break;
				} //end if
			} //end foreach
		} //end if
		//--

		//--
		if((string)$err === '') {
			$the_test = 'Unicode URL Input Test from PHP (semantic URL vars)';
			$tests[] = $the_test;
			if(((string)$str_php === '') OR ((string)$str_php !== (string)self::testStr().' .')) { // +. must be decoded as space. by urldecode() instead of rawurldecode()
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Unicode URL Input Test from Javascript (URL vars)';
			$tests[] = $the_test;
			if(((string)$str_js === '') OR ((string)$str_js !== (string)self::testStr().' .')) { // +. must be decoded as space. by urldecode() instead of rawurldecode()
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if(\defined('\\SMART_FRAMEWORK_SECURITY_FILTER_INPUT')) {
			if((string)\SMART_FRAMEWORK_SECURITY_FILTER_INPUT !== '') {
				if((string)$err === '') {
					$the_test = 'Unicode Input Filter Regex - Smart.Framework Security';
					$tests[] = $the_test;
					if(\preg_match((string)\SMART_FRAMEWORK_SECURITY_FILTER_INPUT, (string)self::testStr())) {
						$err = 'ERROR: '.$the_test.' FAILED ...';
					} //end if
				} //end if
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode String Replace First Occurence Only';
			$tests[] = $the_test;
			if(
				((string)\Smart::str_replace_first((string)self::UNICODE_TEXT, '', (string)self::UNICODE_TEXT.'[1]'.self::UNICODE_TEXT.'[2]'.self::UNICODE_TEXT) !== (string)'[1]'.self::UNICODE_TEXT.'[2]'.self::UNICODE_TEXT) OR
				((string)\Smart::str_replace_first((string)self::UNICODE_TEXT, '', (string)'[0]'.self::UNICODE_TEXT.'[1]'.self::UNICODE_TEXT.'[2]'.self::UNICODE_TEXT) !== (string)'[0][1]'.self::UNICODE_TEXT.'[2]'.self::UNICODE_TEXT) OR
				((string)\Smart::str_replace_first((string)self::UNICODE_TEXT, '', (string)'[0]'.self::UNICODE_TEXT.'[1]'.self::UNICODE_TEXT.'[2]'.self::UNICODE_TEXT.'[3]') !== (string)'[0][1]'.self::UNICODE_TEXT.'[2]'.self::UNICODE_TEXT.'[3]')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode String Replace Last Occurence Only';
			$tests[] = $the_test;
			if(
				((string)\Smart::str_replace_last((string)self::UNICODE_TEXT, '', (string)self::UNICODE_TEXT.'[1]'.self::UNICODE_TEXT.'[2]'.self::UNICODE_TEXT) !== (string)self::UNICODE_TEXT.'[1]'.self::UNICODE_TEXT.'[2]') OR
				((string)\Smart::str_replace_last((string)self::UNICODE_TEXT, '', (string)'[0]'.self::UNICODE_TEXT.'[1]'.self::UNICODE_TEXT.'[2]'.self::UNICODE_TEXT) !== (string)'[0]'.self::UNICODE_TEXT.'[1]'.self::UNICODE_TEXT.'[2]') OR
				((string)\Smart::str_replace_last((string)self::UNICODE_TEXT, '', (string)'[0]'.self::UNICODE_TEXT.'[1]'.self::UNICODE_TEXT.'[2]'.self::UNICODE_TEXT.'[3]') !== (string)'[0]'.self::UNICODE_TEXT.'[1]'.self::UNICODE_TEXT.'[2][3]')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode Json Encode / Decode Test';
			$tests[] = $the_test;
			if((string)\Smart::json_decode(\Smart::json_encode(self::UNICODE_TEXT)) !== (string)self::UNICODE_TEXT) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode Json Encode / Decode Test with Invalid (out of Unicode Range) String';
			$tests[] = $the_test;
			if((int)\strlen((string)\Smart::json_decode(\Smart::json_encode($invalid_string))) <= 0) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode HTML Entities Encode / Decode Test';
			$tests[] = $the_test;
			if((string)\SmartUnicode::html_entities(self::ENTITIES_TEXT) !== (string)self::ENTITIES_HTML) {
				$err = 'ERROR: '.$the_test.' FAILED (Encode) ...';
			} elseif((string)\Smart::stripTags((string)self::ENTITIES_HTML) !== (string)self::ENTITIES_TEXT) {
				$err = 'ERROR: '.$the_test.' FAILED (Decode) ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode Regex Test Positive';
			$tests[] = $the_test;
			if(!\preg_match((string)$regex_positive.'u', (string)self::UNICODE_TEXT)) {
				$err = 'ERROR: '.$the_test.' FAILED (1) ...';
			} elseif(\preg_match((string)$regex_positive, (string)self::UNICODE_TEXT)) {
				$err = 'ERROR: '.$the_test.' FAILED (2) ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode Regex Test Negative';
			$tests[] = $the_test;
			if(\preg_match((string)$regex_negative.'u', (string)self::UNICODE_TEXT)) {
				$err = 'ERROR: '.$the_test.' FAILED (1) ...';
			} elseif(!\preg_match((string)$regex_negative, (string)self::UNICODE_TEXT)) {
				$err = 'ERROR: '.$the_test.' FAILED (2) ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Deaccented ISO Regex Test Positive';
			$tests[] = $the_test;
			if(!\preg_match((string)$regex_positive, (string)\SmartUnicode::deaccent_str(self::UNICODE_TEXT))) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Deaccented ISO Regex Test Negative';
			$tests[] = $the_test;
			if(\preg_match((string)$regex_negative, (string)\SmartUnicode::deaccent_str(self::UNICODE_TEXT))) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Unicode Strlen Test';
			$tests[] = $the_test;
			if(\SmartUnicode::str_len(self::UNICODE_TEXT) !== 30) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Unicode String Starts With (Case Sensitive), Positive';
			$tests[] = $the_test;
			if(\SmartUnicode::str_startswith(self::UNICODE_TEXT, '"Unicode78źź:') !== true) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode String Starts With (Case Sensitive), Negative';
			$tests[] = $the_test;
			if(\SmartUnicode::str_startswith(self::UNICODE_TEXT, '"unicode78źź:') === true) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Unicode String Starts With (Case Insensitive), Positive';
			$tests[] = $the_test;
			if(\SmartUnicode::str_istartswith(self::UNICODE_TEXT, '"unicode78źź:') !== true) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode String Starts With (Case Insensitive), Negative';
			$tests[] = $the_test;
			if(\SmartUnicode::str_istartswith(self::UNICODE_TEXT, '"nicode78źź:') === true) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Unicode String Ends With (Case Sensitive), Positive';
			$tests[] = $the_test;
			if(\SmartUnicode::str_endswith(self::UNICODE_TEXT, ':ăĂîÎâÂșȘțȚşŞţŢグッド') !== true) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode String Ends With (Case Sensitive), Negative';
			$tests[] = $the_test;
			if(\SmartUnicode::str_endswith(self::UNICODE_TEXT, ':ĂăîÎâÂșȘțȚşŞţŢグッド') === true) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Unicode String Ends With (Case Insensitive), Positive';
			$tests[] = $the_test;
			if(\SmartUnicode::str_iendswith(self::UNICODE_TEXT, ':ĂăîÎâÂșȘțȚşŞţŢグッド') !== true) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode String Ends With (Case Insensitive), Negative';
			$tests[] = $the_test;
			if(\SmartUnicode::str_iendswith(self::UNICODE_TEXT, ':ăĂîÎâÂșȘțȚşŞţŢグッ') === true) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') { // this tests also \SmartUnicode::str_ipos
			$the_test = 'Unicode Find Substring (Case Insensitive), Positive';
			$tests[] = $the_test;
			if(\SmartUnicode::str_icontains(self::UNICODE_TEXT, 'șș') !== true) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') { // this tests also \SmartUnicode::str_ipos
			$the_test = 'Unicode Find Substring (Case Insensitive), Negative';
			$tests[] = $the_test;
			if(\SmartUnicode::str_icontains(self::UNICODE_TEXT, 'șş') !== false) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') { // this tests also \SmartUnicode::str_pos
			$the_test = 'Unicode Find Substring (Case Sensitive), Positive';
			$tests[] = $the_test;
			if(\SmartUnicode::str_contains(self::UNICODE_TEXT, 'țȚ') !== true) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') { // this tests also \SmartUnicode::str_pos
			$the_test = 'Unicode Find Substring (Case Sensitive), Negative';
			$tests[] = $the_test;
			if(\SmartUnicode::str_contains(self::UNICODE_TEXT, 'țŢ') !== false) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Unicode Find Substring (Case Insensitive), Reverse';
			$tests[] = $the_test;
			if(\SmartUnicode::str_ripos(self::UNICODE_TEXT, 'ţţグ') === false) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode Find Substring (Case Sensitive), Reverse';
			$tests[] = $the_test;
			if(\SmartUnicode::str_rpos(self::UNICODE_TEXT, 'ţŢグ') === false) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Unicode Return Substring (Case Insensitive)';
			$tests[] = $the_test;
			if(\SmartUnicode::stri_str(self::UNICODE_TEXT, 'âȘșȚ') !== 'ÂșȘțȚşŞţŢグッド') {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode Return Substring (Case Sensitive)';
			$tests[] = $the_test;
			if(\SmartUnicode::str_str(self::UNICODE_TEXT, 'ÂșȘț') !== 'ÂșȘțȚşŞţŢグッド') {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Unicode String to LowerCase';
			$tests[] = $the_test;
			if(\SmartUnicode::str_tolower(self::UNICODE_TEXT) !== '"unicode78źź:ăăîîââșșțțşşţţグッド') {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode String to UpperCase';
			$tests[] = $the_test;
			if(\SmartUnicode::str_toupper(self::UNICODE_TEXT) !== '"UNICODE78ŹŹ:ĂĂÎÎÂÂȘȘȚȚŞŞŢŢグッド') {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Unicode SubString function (without last param)';
			$tests[] = $the_test;
			if(\SmartUnicode::sub_str(self::UNICODE_TEXT, 25) !== 'ţŢグッド') {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'Unicode SubString function (with last param)';
			$tests[] = $the_test;
			if(\SmartUnicode::sub_str(self::UNICODE_TEXT, 25, 3) !== 'ţŢグ') {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Unicode SubString Count function';
			$tests[] = $the_test;
			if(\SmartUnicode::substr_count(self::UNICODE_TEXT, 'ţ') !== 1) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Unicode String Replace with Limit (Case Sensitive)';
			$tests[] = $the_test;
			if(\SmartUnicode::str_limit_replace('ź', '@', self::UNICODE_TEXT, 1) !== '"Unicode78@ź:ăĂîÎâÂșȘțȚşŞţŢグッド') {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'String Replace without Limit (Case Sensitive)';
			$tests[] = $the_test;
			if(str_replace('ź', '@', self::UNICODE_TEXT) !== '"Unicode78@@:ăĂîÎâÂșȘțȚşŞţŢグッド') {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		if((string)$err === '') { /* This test fails if the replacements accented characters are different case than one find in string (upper/lower) ... */
			$the_test = 'String Replace without Limit (Case Insensitive) *** Only with unaccented replacements !!';
			$tests[] = $the_test;
			if(str_ireplace('E7', '@', self::UNICODE_TEXT) !== '"Unicod@8źź:ăĂîÎâÂșȘțȚşŞţŢグッド') {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Deaccent String';
			$tests[] = $the_test;
			if(\SmartUnicode::deaccent_str(self::UNICODE_TEXT) !== '"Unicode78zz:aAiIaAsStTsStT???') {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Word Wrap';
			$tests[] = $the_test;
			if(\SmartUnicode::word_wrap(self::UNICODE_TEXT, 13, "\n", true, '') !== '"Unicode78źź:'."\n".'ăĂîÎâÂșȘțȚşŞţ'."\n".'Ţグッド') {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'YAML Unicode Test: Compose from Array / Parse from YAML';
			$tests[] = $the_test;
			$test_arr = array(
				'@test' => 'Testing weird key characters',
				'line1' => 'Some ISO-8859-1 String: @ # $ % ^ & * (\') _ - + = { [ ] } ; < ,. > / ? \\ |', 'line2' => 'Unicode (long) String: '.self::UNICODE_TEXT.' '.\SmartUnicode::str_toupper(self::UNICODE_TEXT).' '.self::UNICODE_TEXT.' '.\SmartUnicode::str_tolower(self::UNICODE_TEXT).' '.self::UNICODE_TEXT.' '.\SmartUnicode::deaccent_str(self::UNICODE_TEXT).' '.self::UNICODE_TEXT,
				self::UNICODE_TEXT => 'Unicode as Key',
				'line3' => ['A' => 'b', 100, 'Thousand'],
				'line4' => [1, 0.2, 3.0001],
				'line5' => \date('Y-m-d H:i:s')
			);
			$test_yaml = (string) '# start YAML (to test also comments)'."\n".(new \SmartYamlConverter())->compose($test_arr)."\n".'# end YAML';
			$test_parr = (new \SmartYamlConverter())->parse($test_yaml);
			if($test_arr !== $test_parr) {
				$err = 'ERROR: '.$the_test.' FAILED ...'.' #ORIGINAL Array ['.\print_r($test_arr,1).']'."\n\n".'#YAML Array (from YAML String): '.\print_r($test_parr,1)."\n\n".'#YAML String (from ORIGINAL Array): '."\n".$test_yaml;
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'XML Unicode Test: Compose ArrayToXML / Format+Validate / XMLToArray :: Simple / Extended';
			if(\class_exists('\\DOMDocument')) {
				$the_test .= '/ DomXML';
			} //end if
			$tests[] = $the_test;
			$test_arr = array(
				'LINE0' => 'Testing weird key characters with case sensitive keys',
				'line1' => 'Some ISO-8859-1 Unsafe Characters: @ # $ % ^ & * (\') _ - + = { [ " ] } ; < ,. > ~` / ! ? \\ |',
				'line2' => '<Unicode> ("long") \'String\': '.self::UNICODE_TEXT.' '.\SmartUnicode::str_toupper(self::UNICODE_TEXT).' '.self::UNICODE_TEXT.' '.\SmartUnicode::str_tolower(self::UNICODE_TEXT).' '.self::UNICODE_TEXT.' '.\SmartUnicode::deaccent_str(self::UNICODE_TEXT).' '.self::UNICODE_TEXT,
				'line3' => ['A' => 'b', 'c' => 'D', 'e' => '', 'F' => ['g' => 'H', 'i' => '']],
				'line4' => '',
				'line5' => \date('Y-m-d H:i:s'),
				'Line6' => \SmartHashCrypto::md5((string)\time()),
				'linE7' => \SmartHashCrypto::sha1((string)\time()),
				'LiNe8' => \SmartHashCrypto::sha256((string)\time()),
				'LiNE9' => \SmartHashCrypto::sha512((string)\time())
			);
			$test_xml = (string) (new \SmartXmlComposer())->transform($test_arr, 'xml'); // array to xml
			$test_xml = (string) (new \SmartXmlParser())->format($test_xml); // simple and extended
			if(\class_exists('\\DOMDocument')) {
				$test_xml = (string) (new \SmartXmlParser('domxml'))->format($test_xml); // domxml
			} //end if
			$test_parr = (new \SmartXmlParser())->transform($test_xml); // simple : xml to array
			if(!\is_array($test_parr)) {
				$test_parr = array();
			} //end if
			if($test_arr !== $test_parr['xml']) {
				$err = 'ERROR: '.$the_test.' FAILED ...'.' #ORIGINAL Array ['.\print_r($test_arr,1).']'."\n\n".'#XML Array (from XML String): '.\print_r($test_parr['xml'],1)."\n\n".'#XML String (from ORIGINAL Array): '."\n".$test_xml;
			} //end if
			$test_parr = (new \SmartXmlParser('extended'))->transform($test_xml); // extended : xml to array
			if(!\is_array($test_parr)) {
				$test_parr = array();
			} //end if
			if(
				(!is_array(($test_parr['xml'] ?? null)))
				OR
				(\Smart::array_size(($test_parr['xml'] ?? null)) <= 0)
				OR
				(\Smart::array_size(($test_parr['xml'][0] ?? null)) <= 0)
				OR
				(\Smart::array_size(($test_parr['xml'][0]['line2'] ?? null)) <= 0)
				OR
				((string)($test_parr['xml'][0]['line2'][0] ?? null) !== (string)$test_arr['line2'])
			) {
				$err = 'ERROR: '.$the_test.' EXTENDED FAILED ...'.'#XML Array (from XML String): '.\print_r($test_parr['xml'],1)."\n\n".'#XML String (from ORIGINAL Array): '."\n".$test_xml;
			} //end if
			if(\class_exists('\\DOMDocument')) {
				$test_parr = (new \SmartXmlParser('domxml'))->transform($test_xml); // domxml : xml to array
				if(!\is_array($test_parr)) {
					$test_parr = array();
				} //end if
				if(((string)$test_parr['@root'] !== 'xml') OR ((string)$test_parr['line2'] !== (string)$test_arr['line2'])) {
					$err = 'ERROR: '.$the_test.' EXTENDED FAILED ...'.'#XML Array (from XML String): '.\print_r($test_parr,1)."\n\n".'#XML String (from ORIGINAL Array): '."\n".$test_xml;
				} //end if
			} //end if
		} //end if
		//--
		$the_random_unicode_text = (string) \SmartHashCrypto::sha1((string)self::UNICODE_TEXT.\Smart::random_number(1000,9999)).'-'.self::UNICODE_TEXT." \r\n\t".'-'.\Smart::uuid_10_num().'-'.\Smart::uuid_10_str().'-'.\Smart::uuid_10_seq();
		$arch_text = (string) str_repeat(self::LOREM_ISO_TEXT."\t".self::UNICODE_TEXT, 1150)."\n".$the_random_unicode_text; // ~ 65KB
		//--
		if((string)$err === '') {
			$the_test = 'ZLib: Compress / Uncompress';
			$tests[] = $the_test;
			if(\SmartZLib::uncompress(\SmartZLib::compress((string)$the_random_unicode_text, 9, true)) !== (string)$the_random_unicode_text) {
				$err = 'ERROR: '.$the_test.' FAILED ...'.' ['.$the_random_unicode_text.']';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Data: Archive / Unarchive (v3)';
			$tests[] = $the_test;
			$testPhpArchDataV3 = 'HclNDoIwEEDhw3CBoZ3OwFbwJ2lqCBSVJVhKE4kCCxM5vYTdy/vwSZ4FKXICMGVgyXsTkqfdxPYoZdw8JkeKMcp0VRuZ4E1GbTvX5mVHdzcwuUkV37U/Hx76Mlx19wMQufkU4LMmNLYDtZTV/D72QzwGG07o8z8='."\n".'[SFZ.20231031/B64.ZLibRaw.hex]'."\n".'(5uWtdgv2ICZ71xLMEKSYXxPMEL8Yamlx3losdn)';
			if((string)\SmartZLib::dataUnarchive((string)$testPhpArchDataV3) !== (string)self::LOREM_ISO_TEXT) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
			if((string)\SmartZLib::dataUnarchive((string)\SmartZLib::dataArchive((string)$arch_text)) !== (string)$arch_text) {
				$err = 'ERROR: '.$the_test.' FAILED ...'.' ['.$the_random_unicode_text.']'; // too long to include all, the rest is fixed text ; include just the random part
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Data: Unarchive (v2)';
			$tests[] = $the_test;
			$testPhpArchDataV2 = 'Hcm5DcNADETRYtTAmscMGSs0HBkqgHv1X4IEZR//2cCmwDGlWbJR+TYMG6/J85C0xz+YcNpxfv/XTxzH6qymQ8khMStZKxlhHrLQZ+MuM4rVzmRGN/FUdV+aO2T0Gw=='."\n".'SFZ.20210818/B64.ZLibRaw.hex';
			if((string)\SmartZLib::dataUnarchive((string)$testPhpArchDataV2) !== (string)self::LOREM_ISO_TEXT) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Data: Unarchive (v1)';
			$tests[] = $the_test;
			$testPhpArchDataV1 = 'HclBDkBAEETRw1hLplupZimDSMRKHMD06Psfgdj9/IfM1ZQ9Z00YLVlnfxNc+Zt+j6Phc+HM3tDkbcn7eR3tuU3SDKGhjwrCUaM4i6dbS7r9qRgEdIsq6i8='."\n".'PHP.SF.151129/B64.ZLibRaw.HEX';
			if((string)\SmartZLib::dataUnarchive((string)$testPhpArchDataV1) !== (string)self::LOREM_ISO_TEXT) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Snappy: Pak / Unpack';
			$tests[] = $the_test;
			if(\SmartSnappy::dataUnpack(\SmartSnappy::dataPack((string)$the_random_unicode_text)) !== (string)$the_random_unicode_text) {
				$err = 'ERROR: '.$the_test.' FAILED ...'.' ['.$the_random_unicode_text.']';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'GZip: Pak / Unpack';
			$tests[] = $the_test;
			if(\SmartGZip::dataUnpack(\SmartGZip::dataPack((string)$the_random_unicode_text)) !== (string)$the_random_unicode_text) {
				$err = 'ERROR: '.$the_test.' FAILED ...'.' ['.$the_random_unicode_text.']';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'CacheVar: Compress / Uncompress';
			$tests[] = $the_test;
			if(\SmartPersistentCache::varUncompress(\SmartPersistentCache::varCompress(['Test:Encode/Decode'=>$the_random_unicode_text])) !== (array)['Test:Encode/Decode'=>$the_random_unicode_text]) {
				$err = 'ERROR: '.$the_test.' FAILED ...'.' ['.$the_random_unicode_text.']';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'CacheVar: Encode / Decode';
			$tests[] = $the_test;
			if(\SmartPersistentCache::varDecode(\SmartPersistentCache::varEncode(['Test:Encode/Decode'=>$the_random_unicode_text])) !== (array)['Test:Encode/Decode'=>$the_random_unicode_text]) {
				$err = 'ERROR: '.$the_test.' FAILED ...'.' ['.$the_random_unicode_text.']';
			} //end if
		} //end if
		//--

		//--
		if((string)$err === '') {
			$the_test = 'IDN: Domain Punycode Encode UTF-8 to ISO';
			$tests[] = $the_test;
			if((string)(new \SmartPunycode())->encode(self::IDN_DOMAIN_UNICODE) !== (string)self::IDN_DOMAIN_ISO) {
				$err = 'ERROR: '.$the_test.' FAILED ...'.' ['.self::IDN_DOMAIN_UNICODE.' -> '.self::IDN_DOMAIN_ISO.']';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'IDN: Domain Punycode Decode ISO to UTF-8';
			$tests[] = $the_test;
			if((string)(new \SmartPunycode())->decode(self::IDN_DOMAIN_ISO) !== (string)self::IDN_DOMAIN_UNICODE) {
				$err = 'ERROR: '.$the_test.' FAILED ...'.' ['.self::IDN_DOMAIN_ISO.' -> '.self::IDN_DOMAIN_UNICODE.']';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'IDN: Email Punycode Encode UTF-8 to ISO';
			$tests[] = $the_test;
			if((string)(new \SmartPunycode())->encode(self::IDN_EMAIL_UNICODE) !== (string)self::IDN_EMAIL_ISO) {
				$err = 'ERROR: '.$the_test.' FAILED ...'.' ['.self::IDN_EMAIL_UNICODE.' -> '.self::IDN_EMAIL_ISO.']';
			} //end if
		} //end if
		if((string)$err === '') {
			$the_test = 'IDN: Email Punycode Decode ISO to UTF-8';
			$tests[] = $the_test;
			if((string)(new \SmartPunycode())->decode(self::IDN_EMAIL_ISO) !== (string)self::IDN_EMAIL_UNICODE) {
				$err = 'ERROR: '.$the_test.' FAILED ...'.' ['.self::IDN_EMAIL_ISO.' -> '.self::IDN_EMAIL_UNICODE.']';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'Special Numeric Values';
			$tests[] = $the_test;
			$arr_special_nums = [ '00000000', '-00000000', '001', '010', '-0.10', '-1.10', '0.10', '1.10' ];
			foreach((array)$arr_special_nums as $key => $val) {
				if(\SmartValidator::validate_numeric_integer_or_decimal_values((string)$val, true) !== false) {
					$err = 'ERROR: '.$the_test.' FAILED for `'.$val.'`';
				} //end if
			} //end foreach
		} //end if
		//--
		if((string)$err === '') {
			//-- regex positive tests
			$arr_regex = [
				'number-integer' 		=> [ 0, '75', '-101' ],
				'number-decimal' 		=> [ 0, '0.0', '0.1', '75', '75.0', '75.1', '-555', '-555.0', '-555.1' ],
				'number-list-integer' 	=> '1;2;30',
				'number-list-decimal' 	=> '1.0;2;30.44',
				'url' 					=> [ 'https://192.168.1.0', 'http://localhost', 'https://www.dom.ext', 'http://dom.ext/path?a=b&c=d%20#s' ],
				'domain' 				=> [ 'domain.com', 'sdom.domain.org' ],
				'email' 				=> [ 'root@localhost', 'root@localhost.loc', 'sometest-name.extra@dom.ext' ],
				'fax' 					=> [ '~+99-(0)999-123.456.78~' ],
				'macaddr' 				=> [ '00:0A:95:9d:68:16', '00-0a-95-9D-68-16' ],
				'ipv4' 					=> [ '192.168.0.1', '169.254.1.0', '1.0.0.1' ],
				'ipv6' 					=> [ '::1', '0000:0000:0000:0000:0000:0000:0000:0001', '2001:0db8:0000:0000:0000:ff00:0042:8329', '2001:dB8::2:1', '2001:db8::1', '3731:54:65fe:2::a7' ]
			];
			//--
			foreach((array)$arr_regex as $key => $val) {
				//--
				if(\is_array($val)) {
					for($i=0; $i<\Smart::array_size($val); $i++) {
						$the_test = 'Regex Validate Positive (#'.$i.'): '.$key.' ['.$val[$i].']';
						$tests[] = $the_test;
						if(\SmartValidator::validate_string((string)$val[$i], (string)$key) !== true) {
							$err = 'ERROR: '.$the_test.' FAILED ...';
							break;
						} //end if
						if((\stripos((string)$key, 'number-') === 0) AND (\stripos((string)$key, 'number-list-') === false)) {
							$the_test = 'Regex Validate Numeric Positive (#'.$i.'): '.$key.' ['.$val[$i].']';
							$tests[] = $the_test;
							if(\SmartValidator::validate_numeric_integer_or_decimal_values((string)$val[$i]) !== true) {
								$err = 'ERROR: '.$the_test.' FAILED ...';
								break;
							} //end if
						} //end if
					} //end for
				} else {
					$the_test = 'Regex Validate Positive: '.$key.' ['.$val.']';
					$tests[] = $the_test;
					if(\SmartValidator::validate_string((string)$val, (string)$key) !== true) {
						$err = 'ERROR: '.$the_test.' FAILED ...';
					} //end if
					if((\stripos((string)$key, 'number-') === 0) AND (\stripos((string)$key, 'number-list-') === false)) {
						$the_test = 'Regex Validate Numeric Positive: '.$key.' ['.$val.']';
						$tests[] = $the_test;
						if(\SmartValidator::validate_numeric_integer_or_decimal_values((string)$val) !== true) {
							$err = 'ERROR: '.$the_test.' FAILED ...';
						} //end if
					} //end if
				} //end if else
				//--
				if((string)$err !== '') {
					break;
				} //end if
				//--
			} //end foreach
			//-- regex negative tests
			$arr_regex = [
				'number-integer' 		=> [ '', '.', 'a9', '7B', '-9 ', ' -7' ],
				'number-decimal' 		=> [ '', '.0', '.1', '-.10', ' -7', '-9.0 ' ],
				'number-list-integer' 	=> '1;2.3;30',
				'number-list-decimal' 	=> '1.0;2;30.44a',
				'url' 					=> [ 'http:://192.168.1.0', 'https://local host', 'http:/www.dom.ext', 'https:dom.ext/path?a=b&c=d%20#s' ],
				'domain' 				=> [ 'doMain.com', 's dom.domain.org', '.dom.ext', 'dom..ext', 'localhost', 'loc', 'dom.ext.' ],
				'email' 				=> [ 'rooT@localhost', 'root@local host.loc', 'sometest-name.extra@do_m.ext' ],
				'fax' 					=> [ '~ +99-(0)999-123.456.78 ~' ],
				'macaddr' 				=> [ '00:0A:95:9z:68:16', '00-0Z-95-9D-68-16' ],
				'ipv4' 					=> [ '192.168.0.', '169..1.0', '1.0.1' ],
				'ipv6' 					=> [ '::x', '00z0:0000:0000:0000:0000:0000:0000:0001', '2001:0dx8:0000:0000:0000:ff00:0042:8329', '2001:WB8::2:1', '2001:@db8::1', '3731:54:65Qe:2::a7' ]
			];
			//--
			foreach((array)$arr_regex as $key => $val) {
				//--
				if(\is_array($val)) {
					for($i=0; $i<\Smart::array_size($val); $i++) {
						$the_test = 'Regex Validate Negative (#'.$i.'): '.$key.' ['.$val[$i].']';
						$tests[] = $the_test;
						if(\SmartValidator::validate_string((string)$val[$i], (string)$key) === true) {
							$err = 'ERROR: '.$the_test.' FAILED ...';
							break;
						} //end if
					} //end for
				} else {
					$the_test = 'Regex Validate Negative: '.$key.' ['.$val.']';
					$tests[] = $the_test;
					if(\SmartValidator::validate_string((string)$val, (string)$key) === true) {
						$err = 'ERROR: '.$the_test.' FAILED ...';
					} //end if
				} //end if else
				//--
				if((string)$err !== '') {
					break;
				} //end if
				//--
			} //end foreach
			//--
		} //end if
		//--

		//-- Image Detect
		if((string)$err === '') {
			//--
			$the_test = 'Image Detection Tests';
			$tests[] = $the_test;
			//--
			$tplSampleHeaders = 'HTTP/1.1 200 OK
Date: Sat, 08 Aug 2026 19:13:20 GMT
Server: Apache/2.4.66 (Unix) PHP/8.5.2
Last-Modified: Mon, 03 Mar 2025 02:24:36 GMT
ETag: "bac-62f66db7f8100"
Accept-Ranges: bytes
Content-Length: 2988
Keep-Alive: timeout=5, max=100
Connection: Keep-Alive
Content-Type: [###CONTENT-TYPE###]
Content-Disposition: inline
';
			//--
			$svgB64 = 'PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZlcnNpb249IjEuMSIgd2lkdGg9IjEyOCIgaGVpZ2h0PSIxMjgiIHZpZXdCb3g9IjAgMCAxMjggMTI4IiBpZD0ic21hcnQuZnJhbWV3b3JrLWxvZ28iPgoJPGcgaWQ9ImcwIj4KCQk8ZyBpZD0iZzEiIHN0eWxlPSJmaWxsOiNmZmZmZmY7ZmlsbC1vcGFjaXR5OjE7ZmlsbC1ydWxlOmV2ZW5vZGQ7c3Ryb2tlOm5vbmUiIHRyYW5zZm9ybT0ibWF0cml4KDEuNjg5NTgwMywwLDAsMS42ODk1ODAzLDIuOTY0ODQ2OSwyLjk2NDg0NzcpIj4KCQkJPHBhdGggaWQ9InAwIiBzdHlsZT0iZmlsbDojRUQyNTU5O2ZpbGwtb3BhY2l0eToxO2ZpbGwtcnVsZTpldmVub2RkO3N0cm9rZTojRUQyNTU5O3N0cm9rZS13aWR0aDoxNC4xMjEwODUxNztzdHJva2Utb3BhY2l0eToxIiBkPSJtIDYyLjkzMDU3MywzNi4xMjQ0NDYgYSAyNi44MDYxMjgsMjYuODA2MTI4IDAgMSAxIC01My42MTIyNTMxLDAgMjYuODA2MTI4LDI2LjgwNjEyOCAwIDEgMSA1My42MTIyNTMxLDAgeiIvPgoJCQk8ZyBpZD0iZzciIHN0eWxlPSJmaWxsOiMwMDAwMDA7ZmlsbC1vcGFjaXR5OjE7c3Ryb2tlOm5vbmUiLz4KCQkJPGcgaWQ9Imc4IiBzdHlsZT0iZmlsbDojMDAwMDAwO2ZpbGwtb3BhY2l0eToxO3N0cm9rZTpub25lO3N0cm9rZS13aWR0aDowLjU0OTcyODYzIiB0cmFuc2Zvcm09InNjYWxlKDAuOTI4ODEwNjYsMS4wNzY2NDU3KSI+CgkJCQk8cGF0aCBpZD0icDEiIHN0eWxlPSJmaWxsOiNmZmZmZmY7c3Ryb2tlLXdpZHRoOjAuNTQ5NzI4NjMiIGQ9Ik0gMTIuMTM1ODM1LDQ2LjkxNjk3NSBWIDQwLjM0NiBsIDIuMjIyNTM1LDAuMDE5MzMgcSAwLjA5NjYzLDMuMjg1NDg3IDEuODkzOTg3LDQuODcwMjUxIDEuODE2NjgxLDEuNTY1NDM5IDUuNTA4MDIzLDEuNTY1NDM5IDMuNDQwMDk5LDAgNS4yMzc0NTQsLTEuMzUyODQ4IDEuODE2NjgxLC0xLjM3MjE3NCAxLjgxNjY4MSwtMy45ODEyMzggMCwtMi4wODcyNTEgLTEuMTAxNjA1LC0zLjIwODE4MiAtMS4wODIyNzgsLTEuMTIwOTMxIC00LjU5OTY4MiwtMi4xODM4ODIgbCAtMy44MDczLC0xLjE0MDI1OCBxIC00LjEzNTg0OSwtMS4yNTYyMTUgLTUuODM2NTcyLC0zLjEzMDg3NiAtMS42ODEzOTYsLTEuODc0NjYgLTEuNjgxMzk2LC01LjE0MDgyMSAwLC0zLjY3MjAxNiAyLjYwOTA2MywtNS43MDEyODcgMi42MDkwNjQsLTIuMDI5MjcyIDcuMzI0NzA0LC0yLjAyOTI3MiAyLjAwOTk0NiwwIDQuNDA2NDE5LDAuNDQ0NTA3IDIuMzk2NDczLDAuNDI1MTgxIDUuMTAyMTY4LDEuMjU2MjE2IHYgNi4xNDU3OTQgaCAtMi4xODM4ODIgcSAtMC4zMjg1NDksLTMuMDUzNTcxIC0yLjA0ODU5OCwtNC40MDY0MTggLTEuNzAwNzIzLC0xLjM3MjE3NCAtNS4xOTg4MDEsLTEuMzcyMTc0IC0zLjA1MzU3MSwwIC00LjY1NzY2MiwxLjI1NjIxNSAtMS41ODQ3NjQsMS4yMzY4OSAtMS41ODQ3NjQsMy42MTQwMzYgMCwyLjA2NzkyNSAxLjE5ODIzNywzLjI0NjgzNSAxLjE5ODIzNiwxLjE3ODkxIDUuMDgyODQyLDIuMzM4NDk0IGwgMy41NzUzODMsMS4wNjI5NTIgcSAzLjkyMzI1OCwxLjE3ODkxIDUuNTg1MzI5LDMuMDE0OTE4IDEuNjgxMzk2LDEuODE2NjgxIDEuNjgxMzk2LDQuODg5NTc4IDAsNC4xOTM4MjggLTIuNjg2MzY5LDYuMzE5NzMxIC0yLjY4NjM2OSwyLjEyNTkwNCAtOC4wMDExMjgsMi4xMjU5MDQgLTIuMzc3MTQ3LDAgLTQuODUwOTI2LC0wLjQ4MzE2IC0yLjQ1NDQ1MiwtMC40ODMxNiAtNS4wMDU1MzYsLTEuNDY4ODA2IHoiLz4KCQkJCTxwYXRoIGlkPSJwNyIgc3R5bGU9ImZpbGw6I0MyMjAzRjtzdHJva2Utd2lkdGg6MC41NDk3Mjg2MyIgZD0ibSAzOS43MTQ2MDIsNDYuMjk4NTMgcSAwLC0xLjA4MjI3OCAwLjczNDQwMywtMS44MzYwMDcgMC43NTM3MywtMC43NTM3MyAxLjgzNjAwOCwtMC43NTM3MyAxLjA4MjI3OCwwIDEuODE2NjgxLDAuNzUzNzMgMC43NTM3MywwLjc1MzcyOSAwLjc1MzczLDEuODM2MDA3IDAsMS4wODIyNzggLTAuNzM0NDA0LDEuODM2MDA4IC0wLjczNDQwMywwLjczNDQwMyAtMS44MzYwMDcsMC43MzQ0MDMgLTEuMTAxNjA1LDAgLTEuODM2MDA4LC0wLjczNDQwMyAtMC43MzQ0MDMsLTAuNzUzNzMgLTAuNzM0NDAzLC0xLjgzNjAwOCB6IG0gMCwtMTIuNjAwODEgcSAwLC0xLjA4MjI3OCAwLjczNDQwMywtMS44MTY2ODEgMC43NTM3MywtMC43NTM3MyAxLjgzNjAwOCwtMC43NTM3MyAxLjEwMTYwNCwwIDEuODM2MDA3LDAuNzM0NDAzIDAuNzM0NDA0LDAuNzM0NDAzIDAuNzM0NDA0LDEuODM2MDA4IDAsMS4xMDE2MDQgLTAuNzM0NDA0LDEuODM2MDA4IC0wLjczNDQwMywwLjczNDQwMyAtMS44MzYwMDcsMC43MzQ0MDMgLTEuMDgyMjc4LDAgLTEuODM2MDA4LC0wLjczNDQwMyAtMC43MzQ0MDMsLTAuNzUzNzMgLTAuNzM0NDAzLC0xLjgzNjAwOCB6Ii8+CgkJCQk8cGF0aCBpZD0icDgiIHN0eWxlPSJmaWxsOiMyMjIyMjI7c3Ryb2tlLXdpZHRoOjAuNTQ5NzI4NjMiIGQ9Im0gNjUuOTk4NSwyMy4wODc1MjggaCAtMS44NzQ2NjEgcSAtMC4wMTkzMywtMS40NDk0NzkgLTAuODMxMDM1LC0yLjIwMzIwOSAtMC43OTIzODIsLTAuNzUzNzI5IC0yLjMxOTE2NywtMC43NTM3MjkgLTEuOTkwNjE5LDAgLTIuODAyMzI4LDEuMTAxNjA0IC0wLjgxMTcwOCwxLjA4MjI3OCAtMC44MTE3MDgsMy44ODQ2MDYgdiAyLjY0NzcxNiBoIDUuNzM5OTM5IHYgMi4wNjc5MjUgaCAtNS43Mzk5MzkgdiAxNi40Mjc0MzYgaCA0LjU2MTAyOSB2IDIuMDQ4NTk4IEggNTAuNDAyMDk4IHYgLTIuMDQ4NTk4IGggMy40MDE0NDYgViAyOS44MzI0NDEgaCAtMy40MDE0NDYgdiAtMi4wNjc5MjUgaCAzLjQwMTQ0NiB2IC0yLjU3MDQxIHEgMCwtMy40NDAwOTkgMS43NzgwMjgsLTUuMTk4ODAxIDEuNzk3MzU1LC0xLjc1ODcwMiA1LjI1Njc4LC0xLjc1ODcwMiAxLjI5NDg2OSwwIDIuNTg5NzM3LDAuMjMxOTE3IDEuMjk0ODY5LDAuMjMxOTE2IDIuNTcwNDExLDAuNzE1MDc2IHoiLz4KCQkJPC9nPgoJCTwvZz4KCTwvZz4KPC9zdmc+';
			$svgRaw = (string) \base64_decode((string)$svgB64);
			if((string)\trim((string)$svgRaw) === '') {
				$err = 'Image Detection Failed: Svg B64 Decode';
			} //end if
			$svgUrl = (string) \rawurlencode((string)$svgRaw);
			if((string)\trim((string)$svgUrl) === '') {
				$err = 'Image Detection Failed: Svg Url Encode';
			} //end if
			$svgDataUrlEncB64 = (string) \Smart::DATAURL_PREFIX_SVG.\Smart::DATAURL_ENC_B64_SEGMENT.$svgB64;
			$svgDataUrlEncUrl = (string) \Smart::DATAURL_PREFIX_SVG.\Smart::DATAURL_ENC_URL_SEGMENT.$svgUrl;
			$svgHttpHeaders = (string) \SmartMarkersTemplating::render_template(
				(string) $tplSampleHeaders,
				[
					'CONTENT-TYPE' => 'image/svg+xml',
				]
			);
			//--
			$gifB64 = 'R0lGODlhgACAAOfDACUhICEjICYiISsiIiwiIzAiJDEiJTUhJjYiJkAhKT0jKUIiK0ciLUgjLUkkLk8jLE4jMFcjL10jMmIiNGkhNnMjN3khOXQkOHsjO4EiPXwkO4MiOYkgO4IjPoohPJIgQIUlO40kP6QgRJYlQ5gmP58kQskYQa4gSagkR8IdPssaQrkgSswcQ8QfP7oiS8sdTbMlSM0eRNYbSMUhQLQmSLskS98ZTMYiQc4gRdcdSeEbTcYkTNgfSdAiRs8iUNEjRtcgVNkhSuIeTuEeU+scWNojS+MgT+IgVNojUNEmUu0eVOQiUOwfWeQiVe4gVeUkUeUkVu4hWu8iVuYmV+8jW/AlXPEnXe0wYu4yY/AzZPE1ZfE2a+49a+8+bPBAbfJDdO9JdfFLdvJMd/NNePROefFTefFUf/JWgPNXgfFcgvJdg/NehPZhhvVhi/Fli/JmjPNnjfRojvVpj/NukPRvkfZxk/N1lPV3lfZ4lvZ5nfN9nvR+n/V/oPaAofOEovWFo/iJpvSLpvWNp/aOqPiQqvqRq/WUq/aVrPiWrfmYtfieuPWiuvaju/mmvfqnvvaqv/irwPmswfqtwvuuw/eyxPmzxfq0xvu1x/y2yPi6yfm7yvu8zPy9zfnBz/rC0PvD0f3E0vnI0/vK1f3M1/7N2PnP2PrQ2fvR2v3T3P7U3f/V3vvY3/3a4f/c4/vf5P3i5v/j6P/k6fvn6vzo6/7p7P/q7f/r7v/t7/zw8P7x8f/y8v/z9P/09fz39v749//5+P/6+f/8+v/9+////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////yH5BAEKAP8ALAAAAACAAIAAAAj+AP8JHEiwoMGDCBMqXMiwocOHECNKnEixosWLGDNq3Mixo8ePIEOKHEmypMmTKFOqXFnQCZOXMGPKZOKEpU2ITlzO3MkTZs2bQAdK6Um0KMygK40qXfoTqUidS6MudeqRitSrUqlmxMr1qlaKXcN6/fpQrNmoZBlCPcu2aFqEVtvKdft24Ny7Suvi3Uv3K9+/Pf0CHjyTKuHDMpEiXnz0JuPHTGxChpx0MmWUli2fzJy5JOfMUkh+7ixydGYqIU1/Bqma88fWqznCHi17NtspMDRIgJCgQYQKI14Q3cjVC50+hRQtMuTnDhkso6d8MBCguvXrCDIk2Yl6a1Q1lmr+BRtPvjwwWJb2hJk85MH19+8z8PSuVM6q8vjzk68V6Y0VxEcs8B4CE1RAgQLxBXaRUlhYot+DD+oyyWEVXDdACTKhQIB18s1nEYOm5FcLJHqwUQYZacQxyCa+PPgLYTu8J8JOJ3A4XEVGUQEKfrXUEddOWPiRS34vDmbBdQ30xEB1HXoIVlGC4HeKFkp5gQp+RQJWwHUg9IQBkzdOZBQWLZIHC5VLaQFLeVny5cN7NPREQgEFeNBXREYNgt8dV6HB5mAivOfDWU8SFeJ+P0blCXlt7hXCe0cQKtFaQP5SniVczcHoYB2815ZERrmBXyFcYWFpMI3idaR1AnyKZ1H+eODHR1enjJfqXRWy6mpZRgGC3x5dSWLrYLlW1ypbTTU0VFGI4DdIV3RcckklxF53LFsQKaVnedTaFlOxAVwrqUNK8YEfLYmaxkEG7GbQwHUAtCtvBhtgla1RcuQ3x2xbwuevtfY6lC5PXuRHC3St9fvvv+Iy5RClPFGBS36obJHwwgs3rFR3DEUFiX613DHwZDW4YLILElh78somc0XuUmdAeEocI2cGrsZivbxUJxAG44ogXOw1hA1LSHXzXDpXWSaEv3hyB8JnTWFCClTjENXRciWtFBtL9/wLJ0+LpcTUVFMtw1JY77oQVmwM2XN5vkByRldFlG032gBn3VD+caO8nZ8qcGD1g91lR2pU2tjuzRUVd6zpd3mjiCEVDoRTbYRSiI+7dlhU5JHK4+T5MutSPFSeQtGH5622QmyV4cjEoCuy1BKVm4C3rnp33BYVb0yiy+PPKiUD4Zdjrnrius9lxRybnOriGEo5UUQMM+CAuvG4r57QX1sAQguEpQCWuVla42WFHuLpBz1f4+es+GBYZKLfIn+1H5ZDyw5GBSUU13+8WcnaHGGw8D02/Wcv9nMZrw4TJfx4gX3/c1/5/vKF/EgOgRG830PyRxRKOMIRceBc14IxNwxmT3PJKwowxtMIsTiOPOsxobHaEsAU9mSFwciEWFiBH4vJMFz+2rMhT3C4CrGkjzwHxEsCx4ITo+AQGFC7ChWcFwxa+O+EErwXUXAYjMBxxU/l2cQVZ4jCBd6QPJ3oSiLwo4elICEIRoBYT5aIFjGpkDzAWJ9UsPC70KGJKEaYQdlioITbkZF8hRpieVoRxRw5qDyQUIog7XY27B1Sg4ncCRfHA4pG9oQKi8CPLnxIlLpVzpBARGQmZ7LJ8cCCZkURQynywyejDK5yQ7BkKrNoR0XqxxWGaIMWfoSFM/iBFPoxxFIoh0ueOEAB0FTAhqwDgGhaEwh1/FBPClHAnukiF1TEUh+iUrrKPYEnCsPYdbazMfpw5w3NA11+RBHDpTyhdj3mSac6q8NOo2iEQXFwxAvfpgtJoIEr5aTaDK43k2da86EQVQA2jRKaf0ZlC2rwAyQ2EYpUwAIVoMAEI/AQhpotRQc4MMEPpnAZi3prMh0x6Uv58pqZIoY1NiUMx6qS07/stKY9xQtJZBrUrpSEqEXNikmSirylMhWTmHlqwCoj1ak4pqr+DApWw6TVrRZGK16NSVrC+lOtIPWlZSWLVOtikKSmla3/6ClcFXJWzcxVgKqp6F0bUlfAvHWvrCMNYFf5lxoOFkd8MexhM5ITZC12M1L562MnS9nKWvaymM2sZjfL2c5eNiAAOw==';
			$gifRaw = (string) \base64_decode((string)$gifB64);
			if((string)\trim((string)$gifRaw) === '') {
				$err = 'Image Detection Failed: Gif B64 Decode';
			} //end if
			$gifDataUrlEncB64 = (string) \SmartDetectImages::DATAURL_PREFIX_GIF.\Smart::DATAURL_ENC_B64_SEGMENT.$gifB64;
			$gifHttpHeaders = (string) \SmartMarkersTemplating::render_template(
				(string) $tplSampleHeaders,
				[
					'CONTENT-TYPE' => 'image/gif',
				]
			);
			//--
			$pngB64 = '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';
			$pngRaw = (string) \base64_decode((string)$pngB64);
			if((string)\trim((string)$pngRaw) === '') {
				$err = 'Image Detection Failed: Png B64 Decode';
			} //end if
			$pngDataUrlEncB64 = (string) \SmartDetectImages::DATAURL_PREFIX_PNG.\Smart::DATAURL_ENC_B64_SEGMENT.$pngB64;
			$pngHttpHeaders = (string) \SmartMarkersTemplating::render_template(
				(string) $tplSampleHeaders,
				[
					'CONTENT-TYPE' => 'image/png',
				]
			);
			//--
			$jpgB64 = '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';
			$jpgRaw = (string) \base64_decode((string)$jpgB64);
			if((string)\trim((string)$jpgRaw) === '') {
				$err = 'Image Detection Failed: Jpeg B64 Decode';
			} //end if
			$jpgDataUrlEncB64 = (string) \SmartDetectImages::DATAURL_PREFIX_JPEG.\Smart::DATAURL_ENC_B64_SEGMENT.$jpgB64;
			$jpgHttpHeaders = (string) \SmartMarkersTemplating::render_template(
				(string) $tplSampleHeaders,
				[
					'CONTENT-TYPE' => 'image/jpeg',
				]
			);
			//--
			$wbpB64 = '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';
			$wbpRaw = (string) \base64_decode((string)$wbpB64);
			if((string)\trim((string)$wbpRaw) === '') {
				$err = 'Image Detection Failed: Webp B64 Decode';
			} //end if
			$wbpDataUrlEncB64 = (string) \SmartDetectImages::DATAURL_PREFIX_WEBP.\Smart::DATAURL_ENC_B64_SEGMENT.$wbpB64;
			$wbpHttpHeaders = (string) \SmartMarkersTemplating::render_template(
				(string) $tplSampleHeaders,
				[
					'CONTENT-TYPE' => 'image/webp',
				]
			);
			//--
			if((string)$err === '') {
				$the_test = 'Image Detection Tests: isSVG';
				$tests[] = $the_test;
				if(
					(\SmartDetectImages::is_svg((string)$svgRaw) !== true)
					OR
					(\SmartDetectImages::is_svg((string)$svgRaw, true) !== true)
					OR
					(\SmartDetectImages::is_svg((string)$svgRaw, false) !== true)
				) {
					$err = 'Image Detection Failed: isSVG';
				} //end if
			} //end if
			//--
			if((string)$err === '') {
				$the_test = 'Image SVG Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				if(
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$svgRaw) !== '.svg')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$svgRaw, false, false) !== '.svg')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$svgRaw, true, false) !== '.svg')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$svgRaw, false, true) !== '.svg') // + svg validation
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$svgRaw, true, true) !== '.svg') // + svg validation
				) {
					$err = 'Image Detection Failed: Image SVG Guess Extension by Image Content';
				} //end if
			} //end if
			if((string)$err === '') {
				$the_test = 'Image SVG.DataURL.B64 Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				$arrDetectImg = (array) \SmartDetectImages::guess_image_extension_by_url_head((string)$svgDataUrlEncB64, true); // return raw content
				$imgExt = (string) ($arrDetectImg['extension'] ?? null);
				$imgRawContent = (string) ($arrDetectImg['raw-content'] ?? null);
				if(
					((string)$imgExt !== '.svg')
					OR
					((string)\base64_encode((string)$imgRawContent) !== (string)$svgB64)
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$imgRawContent, true, false) !== '.svg')
				) {
					$err = 'Image Detection Failed: Image SVG.DataURL.B64 Guess Extension by Image Content';
				} //end if
			} //end if
			if((string)$err === '') {
				$the_test = 'Image SVG.DataURL.URL Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				$arrDetectImg = (array) \SmartDetectImages::guess_image_extension_by_url_head((string)$svgDataUrlEncUrl, true); // return raw content
				$imgExt = (string) ($arrDetectImg['extension'] ?? null);
				$imgRawContent = (string) ($arrDetectImg['raw-content'] ?? null);
				if(
					((string)$imgExt !== '.svg')
					OR
					((string)\rawurlencode((string)$imgRawContent) !== (string)$svgUrl)
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$imgRawContent, true, false) !== '.svg')
				) {
					$err = 'Image Detection Failed: Image SVG.DataURL.URL Guess Extension by Image Content';
				} //end if
			} //end if
			if((string)$err === '') {
				$the_test = 'Image SVG.Http-Head Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				$arrDetectImg = (array) \SmartDetectImages::guess_image_extension_by_url_head((string)$svgHttpHeaders, true); // cannot return raw content, headers do not contain it
				$imgExt = (string) ($arrDetectImg['extension'] ?? null);
				if(
					((string)$imgExt !== '.svg')
				) {
					$err = 'Image Detection Failed: Image SVG.Http-Head Guess Extension by Image Content';
				} //end if
			} //end if
			//--
			if((string)$err === '') {
				$the_test = 'Image GIF Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				if(
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$gifRaw) !== '.gif')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$gifRaw, false, false) !== '.gif')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$gifRaw, true, false) !== '.gif')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$gifRaw, false, true) !== '.gif') // + gif validation
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$gifRaw, true, true) !== '.gif') // + gif validation
				) {
					$err = 'Image Detection Failed: Image GIF Guess Extension by Image Content';
				} //end if
			} //end if
			if((string)$err === '') {
				$the_test = 'Image GIF.DataURL.B64 Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				$arrDetectImg = (array) \SmartDetectImages::guess_image_extension_by_url_head((string)$gifDataUrlEncB64, true); // return raw content
				$imgExt = (string) ($arrDetectImg['extension'] ?? null);
				$imgRawContent = (string) ($arrDetectImg['raw-content'] ?? null);
				if(
					((string)$imgExt !== '.gif')
					OR
					((string)\base64_encode((string)$imgRawContent) !== (string)$gifB64)
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$imgRawContent, true, false) !== '.gif')
				) {
					$err = 'Image Detection Failed: Image GIF.DataURL.B64 Guess Extension by Image Content';
				} //end if
			} //end if
			if((string)$err === '') {
				$the_test = 'Image GIF.Http-Head Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				$arrDetectImg = (array) \SmartDetectImages::guess_image_extension_by_url_head((string)$gifHttpHeaders, true); // cannot return raw content, headers do not contain it
				$imgExt = (string) ($arrDetectImg['extension'] ?? null);
				if(
					((string)$imgExt !== '.gif')
				) {
					$err = 'Image Detection Failed: Image GIF.Http-Head Guess Extension by Image Content';
				} //end if
			} //end if
			//--
			if((string)$err === '') {
				$the_test = 'Image PNG Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				if(
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$pngRaw) !== '.png')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$pngRaw, false, false) !== '.png')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$pngRaw, true, false) !== '.png')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$pngRaw, false, true) !== '.png') // + png validation
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$pngRaw, true, true) !== '.png') // + png validation
				) {
					$err = 'Image Detection Failed: Image PNG Guess Extension by Image Content';
				} //end if
			} //end if
			if((string)$err === '') {
				$the_test = 'Image PNG.DataURL.B64 Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				$arrDetectImg = (array) \SmartDetectImages::guess_image_extension_by_url_head((string)$pngDataUrlEncB64, true); // return raw content
				$imgExt = (string) ($arrDetectImg['extension'] ?? null);
				$imgRawContent = (string) ($arrDetectImg['raw-content'] ?? null);
				if(
					((string)$imgExt !== '.png')
					OR
					((string)\base64_encode((string)$imgRawContent) !== (string)$pngB64)
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$imgRawContent, true, false) !== '.png')
				) {
					$err = 'Image Detection Failed: Image PNG.DataURL.B64 Guess Extension by Image Content';
				} //end if
			} //end if
			if((string)$err === '') {
				$the_test = 'Image PNG.Http-Head Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				$arrDetectImg = (array) \SmartDetectImages::guess_image_extension_by_url_head((string)$pngHttpHeaders, true); // cannot return raw content, headers do not contain it
				$imgExt = (string) ($arrDetectImg['extension'] ?? null);
				if(
					((string)$imgExt !== '.png')
				) {
					$err = 'Image Detection Failed: Image PNG.Http-Head Guess Extension by Image Content';
				} //end if
			} //end if
			//--
			if((string)$err === '') {
				$the_test = 'Image JPEG Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				if(
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$jpgRaw) !== '.jpg')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$jpgRaw, false, false) !== '.jpg')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$jpgRaw, true, false) !== '.jpg')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$jpgRaw, false, true) !== '.jpg') // + jpg validation
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$jpgRaw, true, true) !== '.jpg') // + jpg validation
				) {
					$err = 'Image Detection Failed: Image JPEG Guess Extension by Image Content';
				} //end if
			} //end if
			if((string)$err === '') {
				$the_test = 'Image JPEG.DataURL.B64 Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				$arrDetectImg = (array) \SmartDetectImages::guess_image_extension_by_url_head((string)$jpgDataUrlEncB64, true); // return raw content
				$imgExt = (string) ($arrDetectImg['extension'] ?? null);
				$imgRawContent = (string) ($arrDetectImg['raw-content'] ?? null);
				if(
					((string)$imgExt !== '.jpg')
					OR
					((string)\base64_encode((string)$imgRawContent) !== (string)$jpgB64)
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$imgRawContent, true, false) !== '.jpg')
				) {
					$err = 'Image Detection Failed: Image JPEG.DataURL.B64 Guess Extension by Image Content';
				} //end if
			} //end if
			if((string)$err === '') {
				$the_test = 'Image JPEG.Http-Head Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				$arrDetectImg = (array) \SmartDetectImages::guess_image_extension_by_url_head((string)$jpgHttpHeaders, true); // cannot return raw content, headers do not contain it
				$imgExt = (string) ($arrDetectImg['extension'] ?? null);
				if(
					((string)$imgExt !== '.jpg')
				) {
					$err = 'Image Detection Failed: Image JPEG.Http-Head Guess Extension by Image Content';
				} //end if
			} //end if
			//--
			if((string)$err === '') {
				$the_test = 'Image WEBP Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				if(
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$wbpRaw) !== '.webp')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$wbpRaw, false, false) !== '.webp')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$wbpRaw, true, false) !== '.webp')
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$wbpRaw, false, true) !== '.webp') // + webp validation
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$wbpRaw, true, true) !== '.webp') // + webp validation
				) {
					$err = 'Image Detection Failed: Image WEBP Guess Extension by Image Content';
				} //end if
			} //end if
			if((string)$err === '') {
				$the_test = 'Image WEBP.DataURL.B64 Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				$arrDetectImg = (array) \SmartDetectImages::guess_image_extension_by_url_head((string)$wbpDataUrlEncB64, true); // return raw content
				$imgExt = (string) ($arrDetectImg['extension'] ?? null);
				$imgRawContent = (string) ($arrDetectImg['raw-content'] ?? null);
				if(
					((string)$imgExt !== '.webp')
					OR
					((string)\base64_encode((string)$imgRawContent) !== (string)$wbpB64)
					OR
					(\SmartDetectImages::guess_image_extension_by_img_content((string)$imgRawContent, true, false) !== '.webp')
				) {
					$err = 'Image Detection Failed: Image WEBP.DataURL.B64 Guess Extension by Image Content';
				} //end if
			} //end if
			if((string)$err === '') {
				$the_test = 'Image WEBP.Http-Head Guess Extension by Image Content Tests';
				$tests[] = $the_test;
				$arrDetectImg = (array) \SmartDetectImages::guess_image_extension_by_url_head((string)$wbpHttpHeaders, true); // cannot return raw content, headers do not contain it
				$imgExt = (string) ($arrDetectImg['extension'] ?? null);
				if(
					((string)$imgExt !== '.webp')
				) {
					$err = 'Image Detection Failed: Image WEBP.Http-Head Guess Extension by Image Content';
				} //end if
			} //end if
			//--
		} //end if
		//--

		//-- Lib Robot Security
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #1';
			$tests[] = $the_test;
			$url_trusted_ref = (string) 'http://test.loc/admin.php?abc=def';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== 'no')
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'no')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #2';
			$tests[] = $the_test;
			$url_trusted_ref = (string) 'https://test.loc/admin.php?abc=def';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== 'no')
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'no')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #3';
			$tests[] = $the_test;
			$url_trusted_ref = (string) 'admin.php?';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			$allow_cred_trusted_ref = (string) ((\SmartEnvironment::isAdminArea() === true) ? 'yes' : 'no');
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)\SmartUtils::get_server_current_url().$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== (string)$allow_cred_trusted_ref)
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'yes')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #4';
			$tests[] = $the_test;
			$url_trusted_ref = (string) 'task.php?';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			$allow_cred_trusted_ref = (string) (((\SmartEnvironment::isAdminArea() === true) AND (\SmartEnvironment::isTaskArea() === true)) ? 'yes' : 'no');
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)\SmartUtils::get_server_current_url().$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== (string)$allow_cred_trusted_ref)
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'yes')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #5';
			$tests[] = $the_test;
			$url_trusted_ref = (string) 'index.php?';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			$allow_cred_trusted_ref = (string) ((\SmartEnvironment::isAdminArea() !== true) ? 'yes' : 'no');
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)\SmartUtils::get_server_current_url().$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== (string)$allow_cred_trusted_ref)
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'yes')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #6';
			$tests[] = $the_test;
			$url_trusted_ref = (string) '?';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			$allow_cred_trusted_ref = (string) ((\SmartEnvironment::isAdminArea() !== true) ? 'yes' : 'no');
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)\SmartUtils::get_server_current_url().$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== (string)$allow_cred_trusted_ref)
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'yes')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #7';
			$tests[] = $the_test;
			$url_trusted_ref = (string) \SmartUtils::get_server_current_url().'admin.php?';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			$allow_cred_trusted_ref = (string) ((\SmartEnvironment::isAdminArea() === true) ? 'yes' : 'no');
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== (string)$allow_cred_trusted_ref)
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'yes')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #8';
			$tests[] = $the_test;
			$url_trusted_ref = (string) \SmartUtils::get_server_current_url().'task.php?';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			$allow_cred_trusted_ref = (string) (((\SmartEnvironment::isAdminArea() === true) AND (\SmartEnvironment::isTaskArea() === true)) ? 'yes' : 'no');
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== (string)$allow_cred_trusted_ref)
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'yes')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #9';
			$tests[] = $the_test;
			$url_trusted_ref = (string) \SmartUtils::get_server_current_url().'index.php?';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			$allow_cred_trusted_ref = (string) ((\SmartEnvironment::isAdminArea() !== true) ? 'yes' : 'no');
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== (string)$allow_cred_trusted_ref)
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'yes')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #10';
			$tests[] = $the_test;
			$url_trusted_ref = (string) \SmartUtils::get_server_current_url().'?';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			$allow_cred_trusted_ref = (string) ((\SmartEnvironment::isAdminArea() !== true) ? 'yes' : 'no');
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== (string)$allow_cred_trusted_ref)
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'yes')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #11';
			$tests[] = $the_test;
			$url_trusted_ref = (string) 'test.php';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)\SmartUtils::get_server_current_url().$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== 'no')
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'no')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #12';
			$tests[] = $the_test;
			$url_trusted_ref = (string) \SmartUtils::get_server_current_url().'test.php';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== 'no')
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'no')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #13';
			$tests[] = $the_test;
			$url_trusted_ref = (string) 'test.php?';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)\SmartUtils::get_server_current_url().$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== 'no')
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'no')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #14';
			$tests[] = $the_test;
			$url_trusted_ref = (string) \SmartUtils::get_server_current_url().'test.php?';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== 'no')
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'no')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #15';
			$tests[] = $the_test;
			$url_trusted_ref = (string) 'abc/def/';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)\SmartUtils::get_server_current_url().$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== 'no')
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'no')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//--
		if((string)$err === '') {
			$the_test = 'URL Trust Reference Test #16';
			$tests[] = $the_test;
			$url_trusted_ref = (string) \SmartUtils::get_server_current_url().'abc/def/';
			$arr_trusted_ref = (array) \SmartRobot::get_url_or_path_trust_reference((string)$url_trusted_ref);
			if(
				((string)$arr_trusted_ref['url-or-path-fixed'] !== (string)$url_trusted_ref)
				OR
				((string)$arr_trusted_ref['url-or-path-type'] !== 'url')
				OR
				((string)$arr_trusted_ref['allow-credentials'] !== 'no')
				OR
				((string)$arr_trusted_ref['trust-headers'] !== 'no')
			) {
				$err = 'ERROR: '.$the_test.' FAILED ...';
			} //end if
		} //end if
		//-- #end lib robot security

		//--
		$time = 'TOTAL TIME was: '.(\microtime(true) - $time);
		//--
		$end_tests = '===== END TESTS ... '.$time.' sec. =====';
		//--

		//--
		$img_check = 'modules/mod-samples/libs/templates/testunit/img/test-strings.svg';
		if((string)$err === '') {
			$img_sign  = 'lib/framework/img/sign-info.svg';
			$text_main = '<span style="color:#83B953;">Test OK: PHP Unicode Strings.</span>';
			$text_info = '<h2><span style="color:#83B953;">All</span> the SmartFramework Unicode String <span style="color:#83B953;">Tests PASSED on PHP</span><hr></h2><span style="font-size:14px;">'.\Smart::nl_2_br(\Smart::escape_html(\implode("\n".'* ', $tests)."\n".$end_tests)).'</span>';
		} else {
			$img_sign  = 'lib/framework/img/sign-error.svg';
			$text_main = '<span style="color:#FF5500;">An ERROR occured ... PHP Unicode Strings Test FAILED !</span>';
			$text_info = '<h2><span style="color:#FF5500;">A test FAILED</span> when testing Unicode String Tests.<span style="color:#FF5500;"><hr>FAILED Test Details</span>:</h2><br><h5 class="inline">'.\Smart::escape_html($tests[\Smart::array_size($tests)-1]).'</h5><br><span style="font-size:14px;"><pre>'.\Smart::escape_html($err).'</pre></span>';
		} //end if else
		//--
		$test_info = 'Unicode String Test Suite for SmartFramework: PHP';
		//--
		$test_heading = 'SmartFramework Unicode Strings Tests: DONE ...';
		//--

		//--
		return (string) \SmartMarkersTemplating::render_file_template(
			'modules/mod-samples/libs/templates/testunit/partials/test-dialog.inc.htm',
			[
				//--
				'TEST-HEADING' 		=> (string) $test_heading,
				//--
				'DIALOG-WIDTH' 		=> '725',
				'DIALOG-HEIGHT' 	=> '425',
				'IMG-SIGN' 			=> (string) $img_sign,
				'IMG-CHECK' 		=> (string) $img_check,
				'TXT-MAIN-HTML' 	=> (string) $text_main,
				'TXT-INFO-HTML' 	=> (string) $text_info,
				'TEST-INFO' 		=> (string) $test_info
				//--
			]
		);
		//--

	} //END FUNCTION
	//============================================================


} //END CLASS


//=====================================================================================
//===================================================================================== CLASS END
//=====================================================================================


// end of php code
