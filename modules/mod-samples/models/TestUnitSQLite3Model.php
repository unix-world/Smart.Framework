<?php
// [MODEL - Smart.Framework / Samples / SQLite3 Model]
// (c) 2006-2021 unix-world.org - all rights reserved
// r.8.7 / smart.framework.v.8.7

// Class: \SmartModDataModel\Samples\TestUnitSQLite3Model
// Type: Module Data Model
// Info: this class integrates with the default Smart.Framework modules autoloader so does not need anything else to be setup

namespace SmartModDataModel\Samples;

//----------------------------------------------------- PREVENT DIRECT EXECUTION (Namespace)
if(!\defined('\\SMART_FRAMEWORK_RUNTIME_READY')) { // this must be defined in the first line of the application
	@\http_response_code(500);
	die('Invalid Runtime Status in PHP Script: '.@\basename(__FILE__).' ...');
} //end if
//-----------------------------------------------------


//======================================================
// Sample Model / SQLite3 (Samples Module)
// DEPENDS:
//	* SmartUnicode::
//	* Smart::
//	* SmartSQliteDb->
//======================================================


//=====================================================================================
//===================================================================================== CLASS START [OK: NAMESPACE]
//=====================================================================================


/**
 * SQLite3 Sample Model (for Testing)
 *
 * @access 		private
 * @internal
 *
 * @version 	v.20260728
 *
 */
final class TestUnitSQLite3Model {

	// ->

	private $connection = null;

	//============================================================
	public function __construct() {

		//--
		$this->connection = new \SmartSQliteDb('tmp/#test-db/testunit.sqlite'); // {{{SYNC-TMP-TEST-DB-PATH}}}
		//--
		$this->connection->open();
		//--

		//-- init (create) the sample tables if they do not exist
		$this->init_table_main_samples();
		$this->init_table_samples_countries();
		//--

		//--
		$this->custom_functions_tests();
		//--

	} //END FUNCTION
	//============================================================


	//============================================================
	public function __destruct() {

		//--
		if(!$this->connection instanceof \SmartSQliteDb) {
			return;
		} //end if
		//--
		$this->connection->close(); // clean shutdown
		//--

	} //END FUNCTION
	//============================================================


	//============================================================
	public function getConnection() {
		//--
		return $this->connection;
		//--
	} //END FUNCTION
	//============================================================


	//============================================================
	public function getListDataAutocomplete($src, $limit) {

		//--
		$where = '';
		if((string)$src != '') {
			$where = ' WHERE name LIKE \''.$this->connection->escape_str((string)$src, 'likes').'%\' ESCAPE \''.$this->connection->likes_escaper().'\'';
		} //end if else
		//--

		//--
		return (array) $this->connection->read_adata('SELECT iso, name FROM sample_countries'.$where.' ORDER BY name ASC LIMIT '.(int)$limit.' OFFSET 0');
		//--

	} //END FUNCTION
	//============================================================


	//============================================================
	public function getCountDataTable($src) {

		//--
		$where = (string) $this->buildWhereForDataTable($src);
		//--

		//--
		return (int) $this->connection->count_data('SELECT COUNT(1) FROM sample_countries'.$where);
		//--

	} //END FUNCTION
	//============================================================


	//============================================================
	public function getListDataTable($src, $limit, $ofs, $sortby, $sortdir) {

		//--
		$where = (string) $this->buildWhereForDataTable($src);
		//--

		//--
		if((string)\strtoupper((string)$sortdir) == 'DESC') {
			$syntax_sort_dir = 'DESC';
		} else {
			$syntax_sort_dir = 'ASC';
		} //end if else
		//--
		$syntax_sort_mode = '';
		switch((string)\strtolower((string)$sortby)) {
			case 'id':
				$syntax_sort_mode = ' ORDER BY `id` '.$syntax_sort_dir;
				break;
			case 'iso':
				$syntax_sort_mode = ' ORDER BY `iso` '.$syntax_sort_dir;
				break;
			case 'name':
				$syntax_sort_mode = ' ORDER BY `name` '.$syntax_sort_dir;
				break;
			default:
				$syntax_sort_mode = '';
		} //end switch
		//--

		//-- special escaping testing: ` or no escaping is mandatory field ; " is optional field
		return (array) $this->connection->read_adata('SELECT id, `iso`, name, "uuid" FROM `sample_countries`'.$where.$syntax_sort_mode.' LIMIT '.(int)$limit.' OFFSET '.(int)$ofs);
		//--

	} //END FUNCTION
	//============================================================


	//===== PRIVATES


	//============================================================
	private function buildWhereForDataTable($src) {

		//--
		$src = (string) $src;
		//--

		//--
		$where = '';
		//--
		if((string)$src != '') {
			if(\is_numeric($src)) {
				$where = $this->connection->prepare_param_query(' WHERE `id` = ?', array((int)$src));
			} elseif(\strlen((string)$src) == 2) {
				$where = $this->connection->prepare_param_query(' WHERE iso = ?', array(\SmartUnicode::str_toupper($src)));
			} elseif((\strlen((string)$src) == 10) AND (preg_match('/^[A-Z0-9]+$/', (string)$src))) {
				$where = $this->connection->prepare_param_query(' WHERE uuid = ?', array(\SmartUnicode::str_toupper($src)));
			} else {
				$where = $this->connection->prepare_param_query(' WHERE "name" LIKE ?', array($src.'%'));
			} //end if else
		} //end if
		//--

		//--
		return (string) $where;
		//--

	} //END FUNCTION
	//============================================================


	//============================================================
	private function init_table_main_samples() {

		//-- create table has a built-in check to avoid run if table is already created
		$this->connection->create_table('table_main_sample', "id character varying(10) PRIMARY KEY NOT NULL, name character varying(100) NOT NULL, description text NOT NULL");
		//--

	} //END FUNCTION
	//============================================================


	//============================================================
	private function custom_functions_tests() {

		//-- Test encoding
		$test = (array) $this->connection->read_asdata('SELECT ? AS test', ['abc']);
		$encoding = (string) \SmartUnicode::detect_encoding((string)$test['test']);
		if((string)$encoding != (string)\SMART_FRAMEWORK_CHARSET) {
			\Smart::raise_error('Invalid SQLite3 Encoding Test (1): `'.$encoding.'` instead of `'.\SMART_FRAMEWORK_CHARSET.'`');
		} //end if
		//--

		//--
		if((string)$this->connection->json_encode([]) != '[]') {
			\Smart::raise_error('Invalid SQLite3 Test: JSON-ENCODE []');
		} //end if
		//--

		//--
		$this->connection->register_sql_function('md5', 1, 'mymd5');
		$test = (array) $this->connection->read_asdata('SELECT custom_fx_mymd5(\''.$this->connection->escape_str('123', 'likes').'\') AS test'); // escape likes is for test only
		if((string)$test['test'] != (string)\md5('123')) {
			\Smart::raise_error('Invalid SQLite3 Test: Custom-MD5()');
		} //end if
		//--

		//-- Test Custom Default Registered Functions
		$test = (array) $this->connection->read_asdata('SELECT smart_crc32b(?) AS test', ['abc']);
		if((string)$test['test'] != (string)\SmartSQliteFunctions::crc32b('abc')) {
			\Smart::raise_error('Invalid SQLite3 Test: CRC32B()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_md5(?) AS test', ['abc']);
		if((string)$test['test'] != (string)\SmartSQliteFunctions::md5('abc')) {
			\Smart::raise_error('Invalid SQLite3 Test: MD5()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_sha1(?) AS test', ['abc']);
		if((string)$test['test'] != (string)\SmartSQliteFunctions::sha1('abc')) {
			\Smart::raise_error('Invalid SQLite3 Test: SHA1()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_sha512(?) AS test', ['abc']);
		if((string)$test['test'] != (string)\SmartSQliteFunctions::sha512('abc')) {
			\Smart::raise_error('Invalid SQLite3 Test: SHA512()');
		} //end if
		//--
		$test = (array) $this->connection->read_asdata('SELECT smart_base64_encode(?) AS test', ['șȘțȚăĂîÎâÂ']);
		if((string)$test['test'] != (string)\SmartSQliteFunctions::base64_encode('șȘțȚăĂîÎâÂ')) {
			\Smart::raise_error('Invalid SQLite3 Test: BASE64_ENCODE()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_base64_decode(?) AS test', ['yJnImMibyJrEg8SCw67DjsOiw4I=']);
		if((string)$test['test'] != (string)\SmartSQliteFunctions::base64_decode('yJnImMibyJrEg8SCw67DjsOiw4I=')) {
			\Smart::raise_error('Invalid SQLite3 Test: BASE64_DECODE()');
		} //end if
		//--
		$test = (array) $this->connection->read_asdata('SELECT smart_bin2hex(?) AS test', ['șȘțȚăĂîÎâÂ']);
		if((string)$test['test'] != (string)\SmartSQliteFunctions::bin2hex('șȘțȚăĂîÎâÂ')) {
			\Smart::raise_error('Invalid SQLite3 Test: BIN2HEX()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_hex2bin(?) AS test', ['c899c898c89bc89ac483c482c3aec38ec3a2c382']);
		if((string)$test['test'] != (string)\SmartSQliteFunctions::hex2bin('c899c898c89bc89ac483c482c3aec38ec3a2c382')) {
			\Smart::raise_error('Invalid SQLite3 Test: HEX2BIN()');
		} //end if
		//--
		$test = (array) $this->connection->read_asdata('SELECT smart_strlen(?) AS test', ['șȘțȚăĂîÎâÂ']);
		if(((int)$test['test'] != (int)\SmartSQliteFunctions::strlen('șȘțȚăĂîÎâÂ')) OR ((int)$test['test'] != 20)) {
			\Smart::raise_error('Invalid SQLite3 Test: STRLEN()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_charlen(?) AS test', ['șȘțȚăĂîÎâÂ']);
		if(((int)$test['test'] != (int)\SmartSQliteFunctions::charlen('șȘțȚăĂîÎâÂ')) OR ((int)$test['test'] != 10)) {
			\Smart::raise_error('Invalid SQLite3 Test: CHARLEN()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_str_wordcount(?) AS test', ['șȘțȚăĂîÎâÂ this is ']);
		if(((int)$test['test'] != (int)\SmartSQliteFunctions::str_wordcount('șȘțȚăĂîÎâÂ this is ')) OR ((int)$test['test'] != 3)) {
			\Smart::raise_error('Invalid SQLite3 Test: STR_WORDCOUNT()');
		} //end if
		//--
		$test = (array) $this->connection->read_asdata('SELECT smart_time() AS test');
		if((int)$test['test'] <= 0) {
			\Smart::raise_error('Invalid SQLite3 Test: TIME()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_date(\'Y-m-d\') AS test');
		if((string)$test['test'] != (string)\date('Y-m-d')) {
			\Smart::raise_error('Invalid SQLite3 Test: DATE()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_date_diff(?, ?) AS test', ['2019-01-07 08:00:00', '2019-01-05 07:30:59']);
		if((int)$test['test'] != 2) {
			\Smart::raise_error('Invalid SQLite3 Test: DATE_DIFF()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_period_diff(?, ?) AS test', ['2019-03-07 08:59:59', '2017-04-07 07:30:59']);
		if((int)$test['test'] != 23) {
			\Smart::raise_error('Invalid SQLite3 Test: PERIOD_DIFF()'.$test['test']);
		} //end if
		//--
		$test = (array) $this->connection->read_asdata('SELECT smart_strtotime(?) AS test', [(string)\date('Y-m-d')]);
		if((string)$test['test'] != (string)\SmartSQliteFunctions::strtotime((string)\date('Y-m-d'))) {
			\Smart::raise_error('Invalid SQLite3 Test: STRTOTIME()');
		} //end if
		//--
		$test = (array) $this->connection->read_asdata('SELECT smart_strip_tags(?) AS test', ['<a><b>abc</b></a>']);
		if((string)$test['test'] != 'abc') {
			\Smart::raise_error('Invalid SQLite3 Test: STRIP_TAGS()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_strip_tags(?, ?) AS test', ['<a><b>abc</b></a>', '<a>']);
		if((string)$test['test'] != '<a>abc</a>') {
			\Smart::raise_error('Invalid SQLite3 Test: STRIP_TAGS(<a>)');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_striptags(?) AS test', ['<a><b>a&apos;b&quot;c&nbsp;&lt;d&gt;</b></a>']);
		if((string)$test['test'] != 'a\'b"c <d>') {
			\Smart::raise_error('Invalid SQLite3 Test: STRIPTAGS()');
		} //end if

		$test = (array) $this->connection->read_asdata('SELECT smart_deaccent_str(?) AS test', ['Querty, șȘțȚăĂîÎâÂ ...']);
		if((string)$test['test'] != 'Querty, sStTaAiIaA ...') {
			\Smart::raise_error('Invalid SQLite3 Test: DEACCENT_STR()');
		} //end if

		//--
		$test = (array) $this->connection->read_asdata('SELECT smart_json_arr_contains(?, ?) AS test', [$this->connection->json_encode(['a', 'b', 'c']), 'b']);
		if((string)$test['test'] != 1) {
			\Smart::raise_error('Invalid SQLite3 Test: JSON_ARR_CONTAINS()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_json_arr_contains(?, ?) AS test', [$this->connection->json_encode(['a', 'b', 'c']), 'd']);
		if((string)$test['test'] == 1) {
			\Smart::raise_error('Invalid SQLite3 Test: !JSON_ARR_CONTAINS()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_json_obj_contains(?, ?, ?) AS test', [$this->connection->json_encode(['a' => 1, 'b' => 2, 'c' => 3]), 'b', 2]);
		if((string)$test['test'] != 1) {
			\Smart::raise_error('Invalid SQLite3 Test: JSON_OBJ_CONTAINS()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_json_obj_contains(?, ?, ?) AS test', [$this->connection->json_encode(['a' => 1, 'b' => 2, 'c' => 3]), 'b', 3]);
		if((string)$test['test'] == 1) {
			\Smart::raise_error('Invalid SQLite3 Test: !JSON_OBJ_CONTAINS()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_json_obj_contains(?, ?, ?) AS test', [$this->connection->json_encode(['a' => 1, 'b' => 2, 'c' => 3]), 'd', 1]);
		if((string)$test['test'] == 1) {
			\Smart::raise_error('Invalid SQLite3 Test: !JSON_OBJ_CONTAINS()!');
		} //end if
		//--
		$test = (array) $this->connection->read_asdata('SELECT smart_json_arr_delete(?, ?) AS test', [$this->connection->json_encode(['a', 'b', 'c']), 'b']);
		if((string)$test['test'] != (string)$this->connection->json_encode(['a', 'c'])) {
			\Smart::raise_error('Invalid SQLite3 Test: JSON_ARR_DELETE()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_json_arr_delete(?, ?) AS test', [$this->connection->json_encode(['a', 'b', 'c']), 'd']);
		if((string)$test['test'] != (string)$this->connection->json_encode(['a', 'b', 'c'])) {
			\Smart::raise_error('Invalid SQLite3 Test: !JSON_ARR_DELETE()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_json_obj_delete(?, ?, ?) AS test', [$this->connection->json_encode(['a' => 1, 'b' => 2, 'c' => 3]), 'b', 2]);
		if((string)$test['test'] != (string)$this->connection->json_encode(['a' => 1, 'c' => 3])) {
			\Smart::raise_error('Invalid SQLite3 Test: JSON_OBJ_DELETE()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_json_obj_delete(?, ?, ?) AS test', [$this->connection->json_encode(['a' => 1, 'b' => 2, 'c' => 3]), 'b', 3]);
		if((string)$test['test'] != (string)$this->connection->json_encode(['a' => 1, 'b' => 2, 'c' => 3])) {
			\Smart::raise_error('Invalid SQLite3 Test: !JSON_OBJ_DELETE()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_json_obj_delete(?, ?, ?) AS test', [$this->connection->json_encode(['a' => 1, 'b' => 2, 'c' => 3]), 'd', 1]);
		if((string)$test['test'] != (string)$this->connection->json_encode(['a' => 1, 'b' => 2, 'c' => 3])) {
			\Smart::raise_error('Invalid SQLite3 Test: !JSON_OBJ_DELETE()!');
		} //end if
		//--
		$test = (array) $this->connection->read_asdata('SELECT smart_json_arr_append(?, ?) AS test', [$this->connection->json_encode(['a', 'b', 'c']), $this->connection->json_encode('d')]);
		if((string)$test['test'] != (string)$this->connection->json_encode(['a', 'b', 'c', 'd'])) {
			\Smart::raise_error('Invalid SQLite3 Test: JSON_ARR_APPEND()');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_json_arr_append(?, ?) AS test', [$this->connection->json_encode(['a', 'b', 'c']), $this->connection->json_encode(['d'])]);
		if((string)$test['test'] != (string)$this->connection->json_encode(['a', 'b', 'c', 'd'])) {
			\Smart::raise_error('Invalid SQLite3 Test: JSON_ARR_APPEND()[]');
		} //end if
		$test = (array) $this->connection->read_asdata('SELECT smart_json_obj_append(?, ?) AS test', [$this->connection->json_encode(['a' => 1, 'b' => 2, 'c' => 3]), $this->connection->json_encode(['d' => '4'])]);
		if((string)$test['test'] != (string)$this->connection->json_encode(['a' => 1, 'b' => 2, 'c' => 3, 'd' => '4'])) {
			\Smart::raise_error('Invalid SQLite3 Test: JSON_OBJ_APPEND()');
		} //end if
		//--

	} //END FUNCTION
	//============================================================


	//============================================================
	private function init_table_samples_countries() {

		//--
		if($this->connection->check_if_table_exists('sample_countries') == 1) {
			return; // prevent execution if the table has been already created
		} //end if
		//--

		//--
		$arrCountries = (array) \SmartModExtLib\Countries\Countries::getList(false); // EN
		if((int)\Smart::array_size($arrCountries) <= 0) {
			\Smart::log_warning(__METHOD__.' :: Countries have No Data');
			return;
		} //end if
		//--
		$rows = [];
		foreach($arrCountries as $key => $val) {
			$rows[] = [
				'iso'	=> (string) $key,
				'name'	=> (string) $val,
				'uuid' 	=> '', // will be updated later
			];
		} //end foreach
		//--

		//--
		if(!$this->connection->check_if_table_exists('sample_countries')) { // better check here and make create table in a transaction if does not exists ; if not check here the create_table() will anyway check
			$this->connection->write_data('BEGIN'); // start transaction
			$this->connection->create_table(
				'sample_countries',
				'id integer PRIMARY KEY AUTOINCREMENT NOT NULL, iso character varying(2) NOT NULL, name character varying(128) NOT NULL, uuid character varying(10) NOT NULL',
				[ // indexes
					// id: not necessary, is PRIMARY KEY
					'sample_countries_iso' 		=> [ 'mode' => 'unique', 'index' => 'iso' ],
					'sample_countries_name' 	=> 'name ASC',
					'sample_countries_uuid' 	=> [ 'mode' => 'unique', 'index' => 'uuid' ],
				]
			);
			$testWr = $this->connection->write_data('UPDATE `sample_countries` '.$this->connection->prepare_statement((array)$rows[0], 'update').' WHERE (`iso` IS NULL)'); // test
			if((int)$testWr[1] === 0) {
				$iterator = 0;
				foreach($rows as $key => $row) {
					$row['uuid'] = (string) $this->connection->new_safe_id('uid10seq', 'uuid', 'sample_countries');
					$wr = (array) $this->connection->write_data(
						'INSERT INTO `sample_countries` '.$this->connection->prepare_statement($row, 'insert')
					);
					$iterator++;
					if((int)$wr[1] === 1) {
						if((int)$wr[2] !== (int)$iterator) {
							\Smart::log_warning(__METHOD__.' :: Invalid LastInsertID at cycle #'.(int)$iterator.' is: '.(int)$wr[2]);
						} //end if
					} else {
						\Smart::log_warning(__METHOD__.' :: Failed to Insert Row #'.(int)$iterator.', result is: '.(int)$wr[1]);
					} //end if else
				} //end foreach
			} else {
				\Smart::log_warning(__METHOD__.' :: Update returned a wrong result: '.(int)$testWr[1]);
			} //end if else
			$this->connection->write_data('COMMIT');
		} //end if
		//--
		$this->connection->read_data('SELECT * FROM sample_countries WHERE (iso '.$this->connection->prepare_statement([ 'GB', 7, null ], 'in-select').')');
		//--

	} //END FUNCTION
	//============================================================


} //END CLASS


//=====================================================================================
//===================================================================================== CLASS END
//=====================================================================================


// end of php code
