<?php
// [LIB - Smart.Framework / Samples / Test (1D & 2D) Barcodes]
// (c) 2006-2021 unix-world.org - all rights reserved
// r.8.7 / smart.framework.v.8.7

// Class: \SmartModExtLib\Samples\TestUnitBarcodes
// Type: Module Library
// Info: this class integrates with the default Smart.Framework modules autoloader so does not need anything else to be setup

namespace SmartModExtLib\Samples;

//----------------------------------------------------- PREVENT DIRECT EXECUTION (Namespace)
if(!\defined('\\SMART_FRAMEWORK_RUNTIME_READY')) { // this must be defined in the first line of the application
	@\http_response_code(500);
	die('Invalid Runtime Status in PHP Script: '.@\basename(__FILE__).' ...');
} //end if
//-----------------------------------------------------


//=====================================================================================
//===================================================================================== CLASS START [OK: NAMESPACE]
//=====================================================================================


/**
 * Test (1D & 2D) Barcodes
 *
 * @access 		private
 * @internal
 *
 * @version 	v.20261130
 *
 */
final class TestUnitBarcodes {

	// ::


	//============================================================
	public static function test2dBarcodeQRMiniCode() : string {
		//--
		$str = (string) 'Current Date.Time is #'."\n".\date('Y-m-d H:i:s O');
		//--
		return (string) '<span title="'.\Smart::escape_html((string)$str).'">'.(new \SmartQR2DBarcode('M'))->renderAsSVG((string)$str, ['cm'=>'#555555','wq'=>0]).'</span>';
		//--
	} //END FUNCTION
	//============================================================


	//============================================================
	public static function test2dBarcodeQRCode() : string {
		//--
		if(!\class_exists('\\SmartModExtLib\\Barcodes\\SmartBarcodes2D')) {
			return 'Barcode Module is missing';
		} //end if
		//--
		$date = (string) \date('Y-m-d H:i:s');
		//--
		$str = 'Smart スマート // Cloud Application Platform クラウドアプリケーションプラットフォーム áâãäåāăąÁÂÃÄÅĀĂĄćĉčçĆĈČÇďĎèéêëēĕėěęÈÉÊËĒĔĖĚĘĝģĜĢĥħĤĦìíîïĩīĭȉȋįÌÍÎÏĨĪĬȈȊĮĳĵĲĴķĶĺļľłĹĻĽŁñńņňÑŃŅŇòóôõöōŏőøœÒÓÔÕÖŌŎŐØŒŕŗřŔŖŘșşšśŝßȘŞŠŚŜțţťȚŢŤùúûüũūŭůűųÙÚÛÜŨŪŬŮŰŲŵŴẏỳŷÿýẎỲŶŸÝźżžŹŻŽ " <p></p> ? & * ^ $ @ ! ` ~ % () [] {} | \ / + - _ : ; , . #0.97900300';
		//--
		return (string) \SmartModExtLib\Barcodes\SmartBarcodes2D::getBarcode((string)$str."\n".$date, 'qrcode', (string)self::getBarCodeOutputFormat(), 2, '#333333', 'M');
		//--
	} //END FUNCTION
	//============================================================


	//============================================================
	public static function test2dBarcodeAztec() : string {
		//--
		if(!\class_exists('\\SmartModExtLib\\Barcodes\\SmartBarcodes2D')) {
			return 'Barcode Module is missing';
		} //end if
		//--
		$use_cache = 60; // cache for 60 seconds
		//--
		$str = 'Smart スマート // Cloud Application Platform クラウドアプリケーションプラットフォーム áâãäåāăąÁÂÃÄÅĀĂĄćĉčçĆĈČÇďĎèéêëēĕėěęÈÉÊËĒĔĖĚĘĝģĜĢĥħĤĦìíîïĩīĭȉȋįÌÍÎÏĨĪĬȈȊĮĳĵĲĴķĶĺļľłĹĻĽŁñńņňÑŃŅŇòóôõöōŏőøœÒÓÔÕÖŌŎŐØŒŕŗřŔŖŘșşšśŝßȘŞŠŚŜțţťȚŢŤùúûüũūŭůűųÙÚÛÜŨŪŬŮŰŲŵŴẏỳŷÿýẎỲŶŸÝźżžŹŻŽ " <p></p> ? & * ^ $ @ ! ` ~ % () [] {} | \ / + - _ : ; , . #0.97900300';
		//--
		return (string) \SmartModExtLib\Barcodes\SmartBarcodes2D::getBarcode((string)$str, 'aztec', (string)self::getBarCodeOutputFormat(), 2, '#333333', null, (int)$use_cache);
		//--
	} //END FUNCTION
	//============================================================


	//============================================================
	public static function test2dBarcodeDataMatrix() : string {
		//--
		if(!\class_exists('\\SmartModExtLib\\Barcodes\\SmartBarcodes2D')) {
			return 'Barcode Module is missing';
		} //end if
		//--
		$date = (string) \date('Y-m-d H:i:s');
		//--
		$str = 'áâãäåāăąÁÂÃÄÅĀĂĄćĉčçĆĈČÇďĎèéêëēĕėěęÈÉÊËĒĔĖĚĘĝģĜĢĥħĤĦìíîïĩīĭȉȋįÌÍÎÏĨĪĬȈȊĮĳĵĲĴķĶĺļľłĹĻĽŁñńņňÑŃŅŇòóôõöōŏőøœÒÓÔÕÖŌŎŐØŒŕŗřŔŖŘșşšśŝßȘŞŠŚŜțţťȚŢŤùúûüũūŭůűųÙÚÛÜŨŪŬŮŰŲŵŴẏỳŷÿýẎỲŶŸÝźżžŹŻŽ " <p></p> ? & * ^ $ @ ! ` ~ % () [] {} | \ / + - _ : ; , . #0.97900300';
		//--
		return (string) \SmartModExtLib\Barcodes\SmartBarcodes2D::getBarcode((string)$str.' '.$date, 'semacode', (string)self::getBarCodeOutputFormat(), 2, '#333333', '');
		//--
	} //END FUNCTION
	//============================================================


	//============================================================
	public static function test2dBarcodePdf417() : string {
		//--
		if(!\class_exists('\\SmartModExtLib\\Barcodes\\SmartBarcodes2D')) {
			return 'Barcode Module is missing';
		} //end if
		//--
		$date = (string) \date('Y-m-d H:i:s');
		//--
		$str = '1234567890 abcdefghij klmnopqrst uvwxzy 234DSKJFH23YDFKJHaS AbcdeFghij KlmnopQrsT uvWxZy 234D-SKJFH23YDFKJHaS';
		//--
		return (string) \SmartModExtLib\Barcodes\SmartBarcodes2D::getBarcode((string)$str.' '.$date, 'pdf417', (string)self::getBarCodeOutputFormat(), 1, '#333333', 2);
		//--
	} //END FUNCTION
	//============================================================


	//============================================================
	public static function test1dBarcode128B() : string {
		//--
		if(!\class_exists('\\SmartModExtLib\\Barcodes\\SmartBarcodes1D')) {
			return 'Barcode Module is missing';
		} //end if
		//--
		$str = (string) self::generateCodeForBarcode1D();
		//--
		return (string) \SmartModExtLib\Barcodes\SmartBarcodes1D::getBarcode((string)$str, '128', (string)self::getBarCodeOutputFormat(), 1, 20, '#333333', true);
		//--
	} //END FUNCTION
	//============================================================


	//============================================================
	public static function test1dBarcode93() : string {
		//--
		if(!\class_exists('\\SmartModExtLib\\Barcodes\\SmartBarcodes1D')) {
			return 'Barcode Module is missing';
		} //end if
		//--
		$str = (string) self::generateCodeForBarcode1D();
		//--
		return (string) \SmartModExtLib\Barcodes\SmartBarcodes1D::getBarcode((string)$str, '93', (string)self::getBarCodeOutputFormat(), 1, 20, '#333333', true);
		//--
	} //END FUNCTION
	//============================================================


	//============================================================
	public static function test1dBarcode39() : string {
		//--
		if(!\class_exists('\\SmartModExtLib\\Barcodes\\SmartBarcodes1D')) {
			return 'Barcode Module is missing';
		} //end if
		//--
		$str = (string) self::generateCodeForBarcode1D();
		//--
		return (string) \SmartModExtLib\Barcodes\SmartBarcodes1D::getBarcode((string)$str, '39', (string)self::getBarCodeOutputFormat(), 1, 20, '#333333', true);
		//--
	} //END FUNCTION
	//============================================================


	//============================================================
	public static function test1dBarcodeRms() : string {
		//--
		if(!\class_exists('\\SmartModExtLib\\Barcodes\\SmartBarcodes1D')) {
			return 'Barcode Module is missing';
		} //end if
		//--
		$str = (string) self::generateCodeForBarcode1D();
		//--
		return (string) \SmartModExtLib\Barcodes\SmartBarcodes1D::getBarcode((string)$str, 'RMS', (string)self::getBarCodeOutputFormat(), 2, 20, '#333333', true);
		//--
	} //END FUNCTION
	//============================================================


	//============================================================
	public static function test1dBarcodeMsi() : string {
		//--
		if(!\class_exists('\\SmartModExtLib\\Barcodes\\SmartBarcodes1D')) {
			return 'Barcode Module is missing';
		} //end if
		//--
		$str = (string) \Smart::uuid_10_num();
		//--
		return (string) \SmartModExtLib\Barcodes\SmartBarcodes1D::getBarcode((string)$str, 'MSI', (string)self::getBarCodeOutputFormat(), 1, 20, '#333333', true);
		//--
	} //END FUNCTION
	//============================================================


	//============================================================
	public static function test1dBarcodeEanUpc() : string {
		//--
		if(!\class_exists('\\SmartModExtLib\\Barcodes\\SmartBarcodes1D')) {
			return 'Barcode Module is missing';
		} //end if
		//--
		$str = '123456789012'; // fixed length of 12 digits
		//--
		$use_cache = 60; // cache for 60 seconds
		//--
		return (string) \SmartModExtLib\Barcodes\SmartBarcodes1D::getBarcode((string)$str, 'EANUPC', (string)self::getBarCodeOutputFormat(), 1, 20, '#333333', true, (int)$use_cache);
		//--
	} //END FUNCTION
	//============================================================


	//===== PRIVATES


	//============================================================
	private static function generateCodeForBarcode1D() : string {
		//--
		return (string) \Smart::uuid_10_str();
		//--
	} //END FUNCTION
	//============================================================


	//============================================================
	private static function getBarCodeOutputFormat() : string {
		//--
		$format = 'html-svg';
		if(\SmartEnvironment::isAdminArea() === true) {
			$format = 'html-png';
		} //end if
		//--
		return (string) $format;
		//--
	} //END FUNCTION
	//============================================================


} //END CLASS


//=====================================================================================
//===================================================================================== CLASS END
//=====================================================================================


// end of php code
