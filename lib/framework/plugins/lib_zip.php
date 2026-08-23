<?php
// [LIB - Smart.Framework / Plugins / ZIP Archiver]
// (c) 2008-present unix-world.org - all rights reserved
// r.8.7 / smart.framework.v.8.7

//----------------------------------------------------- PREVENT SEPARATE EXECUTION WITH VERSION CHECK
if((!defined('SMART_FRAMEWORK_VERSION')) || ((string)SMART_FRAMEWORK_VERSION !== 'smart.framework.v.8.7')) {
	@http_response_code(500);
	die('Invalid Framework Version in PHP Script: '.@basename(__FILE__).' ...');
} //end if
//-----------------------------------------------------

// [===]+[!==] ready

//======================================================
// ZIP Archive and UnArchive
//======================================================


//=====================================================================================
//===================================================================================== CLASS START
//=====================================================================================


/**
 * Class: SmartZipArchive - Generates a ZIP Archive.
 *
 * @usage  		dynamic object: (new Class())->method() - This class provides only DYNAMIC methods
 *
 * @depends 	extensions: PHP ZLIB
 * @version 	v.20260807
 * @package 	extralibs:Archivers
 *
 */
final class SmartZipArchive {

	// ->


	//================================================= PRIV VARS
	private array $datazip = [];      // store compressed data
	private array $dirszip = [];      // central directory
	private int   $old_offset = 0;    // Last offset position
	private bool  $log_errors = true; // log errors or not
	private bool  $unix_mode = true;  // if TRUE use Unix mode ; otherwise use Fat mode
	private bool  $have_zlib = false; // needs PHP ZLib
	//=================================================
	private const ZIP_FLAG_CTRL_DIR_EOF = "\x50\x4b\x05\x06\x00\x00\x00\x00";
	private const ZIP_FLAG_HDR_DIR      = "\x50\x4b\x01\x02";
	private const ZIP_FLAG_HDR_FILE     = "\x50\x4b\x03\x04";
	private const ZIP_FLAG_NULL         = "\x00\x00"; // general purpose null
	private const ZIP_FLAG_COMPRES_METH = "\x08\x00"; // compression method
	private const ZIP_FLAG_VER_REQUIRED = "\x14\x00"; // version required to extract
	private const ZIP_FLAG_MODE_FAT     = "\x00\x00";
	private const ZIP_FLAG_MODE_UNIX    = "\x00\x03";
	//=================================================


	//=====================================================================
	public function __construct(bool $log_errors=true, bool $unix_mode=true) {

		//--
		$this->datazip = [];
		$this->dirszip = [];
		$this->old_offset = 0;
		//--
		$this->log_errors = (bool) $log_errors;
		$this->unix_mode  = (bool) $unix_mode;
		//--

		//--
		$this->have_zlib = (bool) function_exists('gzdeflate');
		if($this->have_zlib !== true) {
			Smart::log_warning(__METHOD__.'() / PHP ZLib extension is missing ! ...'); // this must be logged always
		} //end if
		//--

	} //END FUNCTION
	//=====================================================================


	//=====================================================================
	/**
	 * Adds a file to zip archive
	 *
	 * @param  string   name of the file in the archive (may contains the path)
	 * @param  string   file contents
	 * @param  integer  the current timestamp (optional)
	 *
	 * @access public
	 */
	public function add_file(?string $name, ?string $data, int $time=0) : bool {

		//--
		if($this->have_zlib !== true) {
			if($this->log_errors === true) {
				Smart::log_warning(__METHOD__.'() / PHP ZLib extension is missing ! ...');
			} //end if
			return false;
		} //end if
		//--

		//--
		$name = (string) trim((string)$name);
		if((string)$name === '') {
			if($this->log_errors === true) {
				Smart::log_warning(__METHOD__.'() / FileName: is Empty ! ...');
			} //end if
			return false;
		} //end if
		//--
		$name = (string) Smart::normalize_spaces((string)$name);
		$name = (string) strtr((string)$name, [ '\\' => '/', ':' => '/' ]);
		//--

		//--
		$data = (string) $data;
		//--
		$dtime = (string) dechex((int)$this->unix_2_dos_time((int)$time));
		//--

		//--
		$hexdtime = (string) '\x'.$dtime[6].$dtime[7].'\x'.$dtime[4].$dtime[5].'\x'.$dtime[2].$dtime[3].'\x'.$dtime[0].$dtime[1];
		$hexdtime = (string) hex2bin((string)str_replace('\x', '', (string)$hexdtime));
		//--

		//--
		$fr = ''; // init
		//--
		$fr .= (string) self::ZIP_FLAG_HDR_FILE;
		$fr .= (string) self::ZIP_FLAG_VER_REQUIRED; // ver needed to extract
		$fr .= (string) self::ZIP_FLAG_NULL; // gen purpose bit flag
		$fr .= (string) self::ZIP_FLAG_COMPRES_METH; // compression method
		//--
		$fr .= (string) $hexdtime; // last mod time and date
		//--

		//-- local file header segment
		$unc_len 	= (int) strlen((string)$data);
		$crc 		= (string) crc32((string)$data);
		//--
		$zdata 		= gzdeflate((string)$data); // do not cast ; {{{SYNC-ZIP-ZLIB-METHODS}}}
		$data 		= ''; // free mem
		//-- check for possible zlib-pack errors
		if($zdata === false) {
			if($this->log_errors === true) {
				Smart::log_warning(__METHOD__.'() / FileName: ['.$name.'] / Zlib GZ-Deflate ERROR ! ...');
			} //end if
			return false;
		} //end if
		//--
		$len_arch = (int) strlen((string)$zdata);
		if((int)$len_arch > 0) {
			$ratio = (float) ((int)$unc_len / (int)$len_arch);
		} else {
			$ratio = 0;
		} //end if
		/* not applied, can be a file with an empty content
		if((float)$ratio <= 0) { // check for empty input / output !
			if($this->log_errors === true) {
				Smart::log_warning(__METHOD__.'() / FileName: ['.$name.'] / ZLib Data Ratio is zero ! ...');
			} //end if
			return false;
		} //end if
		*/
		if((float)$ratio > 32768) { // check for this bug in ZLib {{{SYNC-GZ-ARCHIVE-ERR-CHECK}}}
			if($this->log_errors === true) {
				Smart::log_warning(__METHOD__.'() / FileName: ['.$name.'] / ZLib Data Ratio is higher than 32768 ! ...');
			} //end if
			return false;
		} //end if
		//--

		//--
		$fr .= (string) pack('V', (string)$crc);               // crc32
		$fr .= (string) pack('V', (int)$len_arch);             // compressed filesize
		$fr .= (string) pack('V', (int)$unc_len);              // uncompressed filesize
		$fr .= (string) pack('v', (int)strlen((string)$name)); // length of filename
		$fr .= (string) pack('v', 0);                          // extra field length
		$fr .= (string) $name;                                 // name
		$fr .= (string) $zdata;                                // compressed data
		//--
		$this->datazip[] = (string) $fr; // add this entry to array
		//--

		//-- now add to central directory record
		$cdrec = ''; // init
		//--
		$cdrec .= (string) self::ZIP_FLAG_HDR_DIR;
		if($this->unix_mode === true) {
			$cdrec .= (string) self::ZIP_FLAG_MODE_UNIX;          // version made by : UNIX
		} else {
			$cdrec .= (string) self::ZIP_FLAG_MODE_FAT;           // version made by : FAT
		} //end if else
		$cdrec .= (string) self::ZIP_FLAG_VER_REQUIRED;           // version needed to extract
		$cdrec .= (string) self::ZIP_FLAG_NULL;                   // gen purpose bit flag
		$cdrec .= (string) self::ZIP_FLAG_COMPRES_METH;           // compression method
		$cdrec .= (string) $hexdtime;                             // last mod time & date
		$cdrec .= (string) pack('V', (string)$crc);               // crc32
		$cdrec .= (string) pack('V', (int)$len_arch);             // compressed filesize
		$cdrec .= (string) pack('V', (int)$unc_len);              // uncompressed filesize
		$cdrec .= (string) pack('v', (int)strlen((string)$name)); // length of filename
		$cdrec .= (string) pack('v', 0);                          // extra field length
		$cdrec .= (string) pack('v', 0);                          // file comment length
		$cdrec .= (string) pack('v', 0);                          // disk number start
		$cdrec .= (string) pack('v', 0);                          // internal file attributes
		if($this->unix_mode === true) {
			$cdrec .= (string) pack('V', 0100644 << 16);          // external file attributes - 'archive' bit set ; unix mode: 0100644 << 16
		} else {
			$cdrec .= (string) pack('V', 32);                     // external file attributes - 'archive' bit set ; fat mode: 32
		} //end if else
		//--
		$cdrec .= (string) pack('V', (int)$this->old_offset);     // relative offset of local header
		$this->old_offset += (int) strlen((string)$fr);
		//--
		$cdrec .= (string) $name;
		//--

		//-- optional extra field, file comment goes here :: save to central directory
		$this->dirszip[] = (string) $cdrec;
		//--

		//--
		return true;
		//--

	} //END FUNCTION
	//=====================================================================


	//=====================================================================
	/**
	 * Dumps out file
	 *
	 * @return  string  the zipped file
	 *
	 * @access public
	 */
	public function output() : ?string {

		//--
		if($this->have_zlib !== true) {
			if($this->log_errors === true) {
				Smart::log_warning(__METHOD__.'() / PHP ZLib extension is missing ! ...'); // this must be logged always
			} //end if
			return null;
		} //end if
		//--

		//--
		$data    = (string) implode('', (array)$this->datazip);
		$ctrldir = (string) implode('', (array)$this->dirszip);
		//--

		//--
		return (string) $data.
			(string) $ctrldir.
			(string) self::ZIP_FLAG_CTRL_DIR_EOF.
			(string) pack('v', (int)count((array)$this->dirszip)).   // total # of entries "on this disk"
			(string) pack('v', (int)count((array)$this->dirszip)).   // total # of entries overall
			(string) pack('V', (int)strlen((string)$ctrldir)).       // size of central dir
			(string) pack('V', (int)strlen((string)$data)).          // offset to start of central dir
			(string) self::ZIP_FLAG_NULL;                            // .zip file comment length
		//--

	} //END FUNCTION
	//=====================================================================


	//=====================================================================
	/**
	 * Converts an Unix timestamp to a four byte DOS date and time format (date
	 * in high two bytes, time in low two bytes allowing magnitude comparison).
	 *
	 * @param  integer  the current Unix timestamp
	 *
	 * @return integer  the current date in a four byte DOS format
	 *
	 * @access private
	 */
	private function unix_2_dos_time(int $unixtime) : int {

		//--
		$timearray = (array) (((int)$unixtime <= 0) ? getdate() : getdate((int)$unixtime));
		//--
		if((int)$timearray['year'] < 1980) {
			$timearray['year']    = 1980;
			$timearray['mon']     = 1;
			$timearray['mday']    = 1;
			$timearray['hours']   = 0;
			$timearray['minutes'] = 0;
			$timearray['seconds'] = 0;
		} // end if
		//--

		//--
		return (int) ((((int)$timearray['year'] - 1980) << 25) | ((int)$timearray['mon'] << 21) | ((int)$timearray['mday'] << 16) | ((int)$timearray['hours'] << 11) | ((int)$timearray['minutes'] << 5) | ((int)$timearray['seconds'] >> 1));
		//--

	} //END FUNCTION
	//=====================================================================


} //END CLASS


/*** SAMPLE USAGE
$zip = new SmartZipArchive();
$zip->add_file('file1.txt', 'This is file 1');
$zip->add_file('file2.txt', 'This is file 2');
echo $zip->output();
***/

//=====================================================================================
//===================================================================================== CLASS END
//=====================================================================================


/**
 * Class: SmartZipUnArchive - Unzip a ZIP Archive.
 *
 * @usage       static object: Class::method() - This class provides only STATIC methods
 *
 * @depends 	extensions: PHP ZLIB
 * @version 	v.20260807
 * @package 	extralibs:Archivers
 *
 */
final class SmartZipUnArchive {

	// ::

	private const METHOD_STORE = 0;     // no compression
	private const METHOD_DEFLATED = 8;  // main for all zips
	private const METHOD_DEFLATE64 = 9; // not supported by zlib

	private const LOCAL_HEAD_LENGTH = 30;
	private const LOCAL_HEAD_PARAMS = 'Vsig/vver/vflag/vmethod/vmodTime/vmodDate/Vcrc/VcompSize/VrawSize/vnameLen/vextrasLen';

	private const CENTRAL_DIR_LENGTH = 46;
	private const CENTRAL_DIR_PARAMS = 	'Vsig/vverMadeBy/vverToExtract/vflag/vmethod/vmodTime/vmodDate/Vcrc/VcompSize/VrawSize/'.
										'vnameLen/vextrasLen/vcommLen/vdiskNumStart/vintFileAttr/VextFileAttr/VoffsetLocalHead';


	/**
	 * @see https://stackoverflow.com/questions/15140063/extract-a-file-from-a-zip-string
	 * @see https://users.cs.jmu.edu/buchhofp/forensics/formats/pkzip.html - brief intro
	 * @see https://pkware.cachefly.net/webdocs/APPNOTE/APPNOTE-6.3.9.TXT  - full specs
	 *
	 * Uses ext-zlib
	 *
	 * @param string $zippedContent
	 * @return string[]
	 */
	public static function unzipOnAir(string $zippedContent): array {
		//--
		if(!function_exists('gzinflate')) { // {{{SYNC-ZIP-ZLIB-METHODS}}}
			Smart::log_warning(__METHOD__.' # gzinflate method is N/A, PHP zlib extension is missing !');
			return [];
		} //end if
		//--
		$result = [];
		//--
		$filesInfo = (array) self::getZippedFilesInfoFromCentralDirectoryRecords((string)$zippedContent);
		foreach($filesInfo as $filename => $fileInfo) {
			//--
			$pos = (int) intval($fileInfo['offsetLocalHead']);
			//--
			$head = unpack((string)self::LOCAL_HEAD_PARAMS, (string)substr((string)$zippedContent, (int)$pos, (int)self::LOCAL_HEAD_LENGTH)); // do not cast
			if(!is_array($head)) {
				return []; // error
			} //end if
			//--
			$pos += (int) ((int)self::LOCAL_HEAD_LENGTH + (int)($head['nameLen'] ?? null) + (int)($head['extrasLen'] ?? null)); // take from $head: it differs!
			//--
			$compressedData = (string) substr((string)$zippedContent, (int)$pos, (int)($fileInfo['compSize'] ?? null));
			$unzipped = null;
			switch((string)$fileInfo['method']) {
				case self::METHOD_DEFLATED:
					$unzipped = gzinflate($compressedData); // do not cast, can return false
					break;
				case self::METHOD_STORE:
					$unzipped = (string) $compressedData;
					break;
				case self::METHOD_DEFLATE64:
				default:
					$unzipped = null;
			} //end switch
			//--
			if(is_string($unzipped)) {
				$flen = (int) intval((string)($fileInfo['rawSize'] ?? null));
				if((int)$flen >= 0) {
					if((int)strlen((string)$unzipped) === (int)$flen) { // check uncompressed file size
						$crc32 = (string) trim((string)($fileInfo['crc'] ?? null));
						if((string)$crc32 !== '') {
							if((string)$crc32 === (string)crc32((string)$unzipped)) { // check crc32 of uncompressed file
								$result[(string)$filename] = (string) $unzipped;
							} //end if
						} //end if
					} //end if
				} //end if
			} //end if
			//--
		} //end foreach
		//--
		return (array) $result;
		//--
	} //END FUNCTION


	/**
	 * @see https://users.cs.jmu.edu/buchhofp/forensics/formats/pkzip.html - brief intro
	 * @see https://pkware.cachefly.net/webdocs/APPNOTE/APPNOTE-6.3.9.TXT  - full specs
	 *
	 * @param string $zippedContent
	 * @return array[]
	 */
	private static function getZippedFilesInfoFromCentralDirectoryRecords(string $zippedContent): array {
		//--
		if((string)$zippedContent === '') {
			return [];
		} //end if
		//--
		$centralDirectoryRecordSignature = (string) pack('V', '33639248'); // value is defined in ZIP standard
		//--
		$out = [];
		$pos = 0;
		while((int)$pos <= (int)strlen((string)$zippedContent)) {
			//--
			$pos = strpos((string)$zippedContent, (string)$centralDirectoryRecordSignature, (int)$pos); // do not cast !
			if($pos === false) {
				break;
			} //end if
			//--
			$head = unpack((string)self::CENTRAL_DIR_PARAMS, (string)substr((string)$zippedContent, (int)$pos, (int)self::CENTRAL_DIR_LENGTH)); // do not cast
			if(!is_array($head)) {
				return []; // error
			} //end if
			//--
			$pos += (int) self::CENTRAL_DIR_LENGTH;
			//--
			$filename = (string) substr((string)$zippedContent, (int)$pos, (int)$head['nameLen']);
			$out[(string)$filename] = $head;
			//--
			$pos += (int) ((int)$head['nameLen'] + (int)$head['extrasLen'] + (int)$head['commLen']);
			//--
		} //end while
		//--
		return (array) $out;
		//--
	} //END FUNCTION


} //END CLASS


// end of php code
