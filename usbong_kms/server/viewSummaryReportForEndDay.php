<!--
  Copyright 2020~2026 SYSON, MICHAEL B.
  Licensed under the Apache License, Version 2.0 (the "License"); you may not use this file except in compliance with the License. You ' may obtain a copy of the License at
  http://www.apache.org/licenses/LICENSE-2.0
  Unless required by applicable law or agreed to in writing, software distributed under the License is distributed on an "AS IS" BASIS, ' WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the License for the specific language governing ' permissions and limitations under the License.
 
  @company: USBONG
  @author: SYSON, MICHAEL B.
  @date created: 20200522
  @date updated: 20261228; from 20261130
  
  Input:
  1) Summary Worksheet with counts and amounts in .csv (comma-separated value) file at the Accounting/Cashier Unit
  Output:
  1) Summary Worksheet (End Day Report) that is viewable on a Computer Web Browser  
  
  Note:
  1) We can reuse this set of instructions with other .csv files that need to be viewable on a Computer Web Browser.
  2) We can auto-generate the .csv files using Microsoft EXCEL and LibreOffice CALC.
	
  Computer Web Browser Address (Example):
  1) http://localhost/usbong_kms/server/viewSummaryReportForEndDay.php   
-->
<?php
//defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
  <head>
 	<!-- edited by Mike, 20200811 -->
   <!-- <meta charset="utf-8"> -->
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <!-- Reference: Apache Friends Dashboard index.html -->
    <!-- "Always force latest IE rendering engine or request Chrome Frame" -->
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	
    <style type="text/css">
	/**/
	                    body
                        {
							font-family: Arial;
							font-size: 12pt;


							width: 860px;
/*							
							transform: scale(0.80);
							transform-origin: 0 0;							
*/							
                        }
						
						div.copyright
						{
							text-align: center;
						}
						
						img.Image-companyLogo {
							max-width: 60%;
							height: auto;
							float: left;
							text-align: center;
							padding-left: 20px;
							padding-top: 10px;
						}

						img.Image-moscLogo {
							max-width: 20%;
							height: auto;
							float: left;
							text-align: center;
						}
						
						table.imageTable
						{
							width: 100%;
<!--							border: 1px solid #ab9c7d;		
-->
						}						

						td.tableHeaderColumn
						{
							background-color: #00ff00; <!--#93d151; lime green-->
							border: 1pt solid #00ff00;		
							text-align: center;
							font-weight: bold;
						}						

						td.column
						{
							border: 1px dotted #ab9c7d;		
							text-align: center;
						}	

						td.columnTotal
						{
							border-top: 2px solid #111111; /*#ab9c7d;*/
							text-align: right;
						}

						td.columnDirectPaymentTotal
						{
							border-top: 2px solid #111111;		
							border-bottom: 2px solid #111111; /*#ab9c7d;*/		
							text-align: right;
						}
						
						td.columnGrandTotal
						{
							border-bottom: 2px solid #111111; /*#ab9c7d;*/		
							text-align: right;
						}

						td.columnBorderBottom
						{
							border: 1px dotted #ab9c7d;		
							border-bottom: 4px double black;
							text-align: center;
						}						

						td.columnBorderBottomDotted
						{
							border: 1px dotted #ab9c7d;		
							border-bottom: 2px dotted black;
							text-align: center;
						}						

						td.columnBorderTopBottom
						{
							border: 1px dotted #ab9c7d;		
							border-top: 2px solid black;
							border-bottom: 4px double black;
							text-align: center;
						}						
						
						td.imageColumn
						{
							width: 40%;
							display: inline-block;
						}						

						td.pageNameColumn
						{
							width: 50%;
							display: inline-block;
							text-align: right;
						}			

						input.inputAnswer
						{
							width: 60px;
							height: 20px;
/*							
							margin-top: 2px;
							margin-bottom: 4px;
*/						
							margin: 0;
							padding: 0;
							
							font-family: Arial;
							font-size: 1rem;

							text-align: right;
						}		
    /**/
    </style>
    <title>
      Summary Report for the End Day (MOSC)
    </title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <style type="text/css">
    </style>
  </head>
	  <script>
		function onLoad() {
			for (iRowCount=2; iRowCount<=17; iRowCount++) {
				processdirectPaymentInput(iRowCount);
			}
			
			document.body.onkeydown = function(e){
				const focusedElement = document.activeElement;

				//alert("e.keyCode: "+e.keyCode);

				if (e.keyCode==38) { //key up
//reference; Google AI Overview; stackoverflow
					//if active element is INPUT;
					if (focusedElement && focusedElement.tagName === "INPUT") {
						var iCurrIndex = Number(focusedElement.id.substring(focusedElement.id.indexOf("Id")+2));
						
						iCurrIndex-=1;

						if (iCurrIndex<2) {
							iCurrIndex=2;
						}
						
						var directPaymentInput = document.getElementById("directPaymentInputId"+(iCurrIndex));	
						
						directPaymentInput.focus();
					}				
				}
				//else if (e.keyCode==40) { //key down
				else if ((e.keyCode==40) || (e.keyCode==13)) { //key down OR ENTER
					//reference; Google AI Overview; stackoverflow
					//if active element is INPUT;
					if (focusedElement && focusedElement.tagName === "INPUT") {
						//alert(focusedElement.id);						//alert(focusedElement.id.substring(focusedElement.id.indexOf("Id")+2));
						
						var iCurrIndex = Number(focusedElement.id.substring(focusedElement.id.indexOf("Id")+2));
						
						//alert(iCurrIndex);
						
						iCurrIndex+=1;

						if (iCurrIndex>17) {
							iCurrIndex=17;
						}

						//alert(">>"iCurrIndex);
						
						var directPaymentInput = document.getElementById("directPaymentInputId"+(iCurrIndex));
						
						directPaymentInput.focus();
					}
				}			
			}			
		}

		function processdirectPaymentInput(iRowCount) {
			//alert(iRowCount);
			var directPaymentInput = document.getElementById("directPaymentInputId"+iRowCount);			
			var comAnswer = document.getElementById("comId"+iRowCount);
			var pfCell = document.getElementById("pfId"+iRowCount);

			var grossTotal = document.getElementById("grossTotalId");
			var directPaymentTotal = document.getElementById("directPaymentTotalId");
			var grandTotal = document.getElementById("grandTotalId");
			
			//alert(pfCell.innerHTML);
			
			if (Number.isNaN(Number(directPaymentInput.value))) {
				directPaymentInput.value="0";
			}
			
			fOutput = (Number(pfCell.innerHTML)-Number(directPaymentInput.value)).toFixed(2);
			
			comAnswer.innerHTML=fOutput;//directPaymentInput.value;
			
			//-----------------------------
			//TOTAL PART
			//-----------------------------
			
			//added by Mike, 20260825
			iDirectPaymentTotal=0;
			for (iRowCount=2; iRowCount<=17; iRowCount++) {
				iDirectPaymentTotal += Number(document.getElementById("directPaymentInputId"+iRowCount).value);
			}
			
			//alert(iDirectPaymentTotal);
			
			//add negative
			directPaymentTotal.innerHTML=(iDirectPaymentTotal*(-1)).toFixed(2);
			
			//alert(Number(directPaymentTotal.innerHTML));
						
			grandTotal.innerHTML=(Number(grossTotal.innerHTML)-iDirectPaymentTotal).toFixed(2);
		}
	  </script>
  <body onload="onLoad();">
<?php
	date_default_timezone_set('Asia/Hong_Kong');

/* //removed by Mike, 20210916	
	//edited by Mike, 20200726
	//$sDateToday = (new DateTime())->format('Y-m-d');
	$sDateToday = Date('Y-m-d');
//	$sDateToday = date("Y-m-d", strtotime(date("Y-m-d")."-1 Day"));
*/

	//note: added:additional backslash to be "\\" 
	//Windows 7 Service Pack 1 32-bit Operating System machine
	//XAMPP 1.8.2 [PHP: 5.4.31]
	//edited by Mike, 20210914
//	$filename="C:\\xampp\\htdocs\\usbong_kms\\kasangkapan\\phantomjs-2.1.1-windows\\bin\\templates\\moscReportForTheDayLibreOfficeCalc.csv";

  //edited by Mike, 20230925  
  $filename="C:\\xampp\\htdocs\\usbong_kms\\usbongTemplates\\Cashier\\moscGetSalesReportForEndDayLibreOfficeCalc.csv";

  //note: also correct output; //$filename="C:\\xampp\htdocs\usbong_kms\usbongTemplates\Cashier\moscGetSalesReportForEndDayLibreOfficeCalc.csv";
	
	
	//TO-DO: -add: auto-write values from input files after executing command:  getSalesReportsForTheDay.php 

	//TO-DO: -remove: this
	//added by Mike, 20200524
	//update file location
//	$fileBasePath = "D:\Usbong\MOSC\Forms\Information Desk\output\cashier\\";
	//edited by Mike, 20230925
	//$fileBasePath = "G:\Usbong MOSC\Everyone\Information Desk\output\informationDesk\cashier\\";	
	
	$fileBasePath = "D:\MOSC\KMS\output\informationDesk\cashier\\";	


	//TO-DO: -add: execute instructions in getSalesReportsForTheDay.php
	//use auto-computed values


	//TO-DO: -update: this

//-------
//Note: read input files and put inside non-persistent memory, i.e. Random Access Memory (RAM) container

//	$file = $fileBasePath."SYSON,PEDRO".$sDateToday.".txt";
//	$file = $fileBasePath."SYSON,PETER".$sDateToday.".txt";

	$decodedJSONFileArray = array();
	$decodedJSONFileArrayMaxIndex = 16;
	$decodedJSONFileArray[0][0] = "SYSON,PEDRO";
	$decodedJSONFileArray[1][0] = "xRay";
	$decodedJSONFileArray[2][0] = "medicine";
	$decodedJSONFileArray[3][0] = "nonMedicine";
	$decodedJSONFileArray[4][0] = "lab";
	$decodedJSONFileArray[5][0] = "sss";
	$decodedJSONFileArray[6][0] = "minor";
	$decodedJSONFileArray[7][0] = "REJUSO,CHASTITYAMOR";
	$decodedJSONFileArray[8][0] = "ESPINOSA,JHONSEL";
	$decodedJSONFileArray[9][0] = "DELAPAZ,RODIL";
	$decodedJSONFileArray[10][0] = "LASAM,HONESTO";
	$decodedJSONFileArray[11][0] = "BALCE,GRACIACIELO";
	$decodedJSONFileArray[12][0] = "photocopy";
	$decodedJSONFileArray[13][0] = "SYSON,PETER";
	$decodedJSONFileArray[14][0] = "medicineAsterisk";
	$decodedJSONFileArray[15][0] = "VATForNonMedicine";

//-------
//execute: getSalesReportsForTheDay.php

/*	//removed by Mike, 20201018; due to pop-up notification to accept first before page is auto-opened
	//added: instruction in autoScreenCaptureSummaryReportForTheNoonDay.bat
	echo "<script>
			window.open('getSalesReportsForTheDay.php');
		  </script>";			
*/	

	// connect to the database
	include('usbong-kms-connect.php');

	$mysqli->set_charset("utf8");
/*			
    if (!$mysqli->set_charset("utf8")) {
            printf("Error loading character set utf8: %s\n", $mysqli->error);
    } else {
            printf("Current character set: %s\n", $mysqli->character_set_name());
    }
*/	
	date_default_timezone_set('Asia/Hong_Kong');

	//added by Mike, 20200524
//	$fileBasePath = "D:\Usbong\MOSC\Forms\Information Desk\output\cashier\\";
	
	//removed by Mike, 20230925
	//$fileBasePath = "G:\Usbong MOSC\Everyone\Information Desk\output\informationDesk\cashier\\";
	
/*
	//edited by Mike, 20210916; note: use to set date
	//added by Mike, 20200902
	//$sDateToday = date("Y-m-d");
	$sDateToday = date("Y-m-d", strtotime(date("Y-m-d")."-2 Day"));
	$sDateTodayTransactionFormat = date("m/d/Y", strtotime(date("Y-m-d")."-2 Day"));
*/	

	$sDateToday = date("Y-m-d", strtotime(date("Y-m-d")));
	$sDateTodayTransactionFormat = date("m/d/Y", strtotime(date("Y-m-d")));
	
	//added by Mike, 20200524
	$responses = [];

	//added by Mike, 20200819
	$iMinorsetQuantityTotalCount = 0;
	
	//added by Mike, 20260824
	$bHasPrevTransactionForPASOR = false;
	
	//medical doctor; SYSON, PEDRO
	//edited by Mike, 20250520
	//if ($selectedMedicalDoctorResultArray = $mysqli->query("select fee, x_ray_fee, lab_fee, med_fee, pas_fee, notes, transaction_id from transaction where transaction_date='".$sDateTodayTransactionFormat."' and medical_doctor_id='1' and notes!='IN-QUEUE; PAID' and ip_address_id!='' and machine_address_id!='' and notes NOT Like '%ONLY%' group by patient_id"))
	if ($selectedMedicalDoctorResultArray = $mysqli->query("select fee, x_ray_fee, lab_fee, med_fee, pas_fee, notes, transaction_id from transaction where transaction_date='".$sDateTodayTransactionFormat."' and medical_doctor_id='1' and notes!='IN-QUEUE; PAID' and ip_address_id!='' and machine_address_id!='' and notes NOT Like '%ONLY%' and transaction_quantity!=0"))
	{
/* //removed by Mike, 20210915		
		//added by Mike, 20200524
		echo "--<br />";
*/
		if ($selectedMedicalDoctorResultArray->num_rows > 0) {

/* //removed by Mike, 20210915					
			//added by Mike, 20200524
			if ($selectedMedicalDoctorResultArray->num_rows == 1) {
				echo "SYSON, PEDRO's transaction for the day.<br /><br />";
			}
			else {
				echo "SYSON, PEDRO's transactions for the day.<br /><br />";
			}
*/			

//						$row = $selectedResult->fetch_array();
			//count total
			$iFeeTotalCount = 0;				
			$iQuantityTotalCount = 0;				

			$iNetFeeTotalCount = 0; //added by Mike, 20200530
			$iDexaQuantityTotalCount = 0; //added by Mike, 20200531
			$iPrivateQuantityTotalCount = 0; //added by Mike, 20200531
			$iNoChargeQuantityTotalCount = 0; //added by Mike, 20200531
			
			//added by Mike, 20201027
			$iMedOnlyQuantityTotalCount = 0;	
			//added by Mike, 20201031
			$iNonMedOnlyQuantityTotalCount = 0;	

			foreach ($selectedMedicalDoctorResultArray as $value) {
//				if (strpos($value['item_name'], "*") === false) {
				//removed by Mike, 20200711
/*				if ($value['fee'] !== "0.00") {
*/	

					$iFeeTotalCount = $iFeeTotalCount + $value['fee'];

					//edited by Mike, 20260828
					if ($value['fee']!=0) {
						$iQuantityTotalCount = $iQuantityTotalCount + 1; //$value['fee_quantity'];
					}
					
					//added by Mike, 20201027; edited by Mike, 20201031
					//note: order/sequence is important
					//if not NC and NET FEE=0, X-RAY=0, LAB=0, MINOR SET=0					
					if ((!strpos($value['notes'],"NC")!==false) and ($value['fee']==0) and ($value['x_ray_fee']==0) and ($value['lab_fee']==0)) {
						//med_fee not 0
						if ($value['med_fee']!=0) { //edited by Mike, 20201031
							$iMedOnlyQuantityTotalCount = $iMedOnlyQuantityTotalCount + 1;
						}
						//pas_fee not 0
						if ($value['pas_fee']!=0) { //edited by Mike, 20201031
							$iNonMedOnlyQuantityTotalCount = $iNonMedOnlyQuantityTotalCount + 1;
						}
					}
					else {
						//added by Mike, 20201106
						//TO-DO: -update: this due to variation in keywords, e.g. "MEDICINE"
						//TO-DO: -update: this due to include snack items
						//note: at present, SQL query does not include these items in the result
						if (strpos($value['notes'],"NON-MED ONLY")!==false) {
							$iNonMedOnlyQuantityTotalCount = $iNonMedOnlyQuantityTotalCount + 1;
						}
						else if (strpos($value['notes'],"MED ONLY")!==false) {
							$iMedOnlyQuantityTotalCount = $iMedOnlyQuantityTotalCount + 1;
						}
					}
					
					//edited by Mike, 20201019
					if (strpos($value['notes'],"PRIVATE")!==false) {
						//removed by Mike, 20201019
						//do not include for DR. PEDRO transaction
//						$iNetFeeTotalCount = $iNetFeeTotalCount + $value['fee'];
						
						//added by Mike, 20200531
						$iPrivateQuantityTotalCount = $iPrivateQuantityTotalCount + 1;						
					}

					if (strpos($value['notes'],"NC")!==false) {
						$iNoChargeQuantityTotalCount = $iNoChargeQuantityTotalCount + 1;
					}
					else if (strpos($value['notes'],"NO CHARGE")!==false) {
						$iNoChargeQuantityTotalCount = $iNoChargeQuantityTotalCount + 1;
					}

/*					//edited by Mike, 20200825
					//added by Mike, 20200819
					if (strpos($value['notes'],"MINORSET")!==false) {
						$iMinorsetQuantityTotalCount = $iMinorsetQuantityTotalCount + 1;
						
						$iFeeTotalCount = $iFeeTotalCount - 500;
						$iQuantityTotalCount = $iQuantityTotalCount - 1;
					}
*/
					if (strpos($value['notes'],"MINORSET")!==false) {
						//edited by Mike, 20201202
						//$iMinorsetQuantityTotalCount = $iMinorsetQuantityTotalCount + 1;						
					
						if (strpos($value['notes'],"MINORSETX2")!==false) {
							$iMinorsetQuantityTotalCount = $iMinorsetQuantityTotalCount + 2;						
						}
						else {
							$iMinorsetQuantityTotalCount = $iMinorsetQuantityTotalCount + 1;						
						}						
					}
					
/*				}					
*/
			}

			//write as .txt file
			$jsonResponse = array(
					"iFeeTotalCount" => $iFeeTotalCount,
					"iQuantityTotalCount" => $iQuantityTotalCount,
					"iNetFeeTotalCount" => $iFeeTotalCount, //$iNetFeeTotalCount //added by Mike, 20200530; edited by Mike, 20200531

					//added by Mike, 20200531
					"iDexaQuantityTotalCount" => $iDexaQuantityTotalCount,
					"iPrivateQuantityTotalCount" => $iPrivateQuantityTotalCount,
					"iNoChargeQuantityTotalCount" => $iNoChargeQuantityTotalCount,
					
					//added by Mike, 20201027
					"iMedOnlyQuantityTotalCount" => $iMedOnlyQuantityTotalCount,
					//added by Mike, 20201031
					"iNonMedOnlyQuantityTotalCount" => $iNonMedOnlyQuantityTotalCount		
			);
			$responses[] = $jsonResponse;
			
			$outputReportMedicalDoctor = json_encode($responses);
							
//			echo $outputReportMedicalDoctor;
							
//				$outputReportMedicine = "FEE:".$iFeeTotalCount."; "."QTY:".$iQuantityTotalCount;

/* //removed by Mike, 20210914			
			//removed by Mike, 20200902
			//$sDateToday = date("Y-m-d");
			//update the file location accordingly
			//edited by Mike, 20200524
			//note: \\nonMedicine due to \n is new line
			//$file = "D:\Usbong\MOSC\Forms\Information Desk\output\cashier\xRay".$sDateToday.".txt";
			$file = $fileBasePath."SYSON,PEDRO".$sDateToday.".txt";
			file_put_contents($file, $outputReportMedicalDoctor, LOCK_EX);				
*/
			//TO-DO: -reuse: technique with remaining parts
//			echo ">>>> DITO";

			$decodedJSONFile = json_decode($outputReportMedicalDoctor);					
			$decodedJSONFileArray[0][1] = $decodedJSONFile[0];

//removed by Mike, 20210915			
//			echo $decodedJSONFileArray[0][1]->iFeeTotalCount;			
		}
		else {
/* //removed by Mike, 20210915					
			echo "There are no SYSON, PEDRO transactions for the day.";
*/
		}
	}		
	// show an error if there is an issue with the database query
	else
	{
			echo "Error: " . $mysqli->error;
	}																
/* //removed by Mike, 20210915		
	echo "<br/>";
*/
	$responses = [];
	

	//x-ray
	//edited by Mike, 20260930; allow multiple transactions for the same patient
	//if ($selectedXRayResultArray = $mysqli->query("select x_ray_fee from transaction where transaction_date='".$sDateTodayTransactionFormat."' and x_ray_fee!='0' and notes!='IN-QUEUE; PAID' and ip_address_id!='' and machine_address_id!='' group by patient_id"))

	if ($selectedXRayResultArray = $mysqli->query("select x_ray_fee from transaction where transaction_date='".$sDateTodayTransactionFormat."' and x_ray_fee!='0' and ip_address_id!='' and machine_address_id!='' and transaction_quantity!='0' group by transaction_id"))	

	//if ($selectedXRayResultArray = $mysqli->query("select x_ray_fee from transaction where transaction_date='".$sDateTodayTransactionFormat."' and x_ray_fee!='0' and notes!='IN-QUEUE; PAID' and ip_address_id!='' and machine_address_id!='' and transaction_quantity!='0' group by patient_id"))	
	{

/* //removed by Mike, 20210915				
		//added by Mike, 20200524
		echo "--<br />";
*/
		if ($selectedXRayResultArray->num_rows > 0) {
/* //removed by Mike, 20210915					
			//added by Mike, 20200524
			if ($selectedXRayResultArray->num_rows == 1) {
				echo "X-Ray transaction for the day.<br /><br />";
			}
			else {
				echo "X-Ray transactions for the day.<br /><br />";
			}
*/			

//						$row = $selectedResult->fetch_array();
			//count total
			$iFeeTotalCount = 0;				
			$iQuantityTotalCount = 0;				

			foreach ($selectedXRayResultArray as $value) {
//				if (strpos($value['item_name'], "*") === false) {
				if ($value['x_ray_fee'] !== "0.00") {
					$iFeeTotalCount = $iFeeTotalCount + $value['x_ray_fee'];
					$iQuantityTotalCount = $iQuantityTotalCount + 1; //$value['fee_quantity'];
				}					
			}

			//write as .txt file
			$jsonResponse = array(
					"iFeeTotalCount" => $iFeeTotalCount,
					"iQuantityTotalCount" => $iQuantityTotalCount,
					"iNetFeeTotalCount" => $iFeeTotalCount //$iNetFeeTotalCount //added by Mike, 20200530					
			);
			$responses[] = $jsonResponse;
			
			$outputReportXRay = json_encode($responses);
			
/*	//removed by Mike, 20210914							
			echo $outputReportXRay;
							
//				$outputReportMedicine = "FEE:".$iFeeTotalCount."; "."QTY:".$iQuantityTotalCount;
			
			//removed by Mike, 20200902
			//$sDateToday = date("Y-m-d");
			//update the file location accordingly
			//edited by Mike, 20200524
			//note: \\nonMedicine due to \n is new line
			//$file = "D:\Usbong\MOSC\Forms\Information Desk\output\cashier\xRay".$sDateToday.".txt";
			$file = $fileBasePath."xRay".$sDateToday.".txt";
			file_put_contents($file, $outputReportXRay, LOCK_EX);				
*/			
			$decodedJSONFile = json_decode($outputReportXRay);					
			$decodedJSONFileArray[1][1] = $decodedJSONFile[0];

//removed by Mike, 20210915
//			echo $decodedJSONFileArray[1][1]->iFeeTotalCount;			
		}
		else {
/* //removed by Mike, 20210915					
			echo "There are no X-Ray item transactions for the day.";
*/
		}
	}		
	// show an error if there is an issue with the database query
	else
	{
/* //removed by Mike, 20210915				
			echo "Error: " . $mysqli->error;
*/
	}																

/* //removed by Mike, 20210915		
	//added by Mike, 20200522
	echo "<br/>";
*/	

	//added by Mike, 20200522
	$responses = [];
	

	if ($selectedMedicineResultArray = $mysqli->query("select t1.item_name, t2.fee, t2.fee_quantity from item as t1 left join transaction as t2 on t1.item_id = t2.item_id where t1.item_type_id=1 and t1.item_id!=0 and t2.transaction_date='".$sDateTodayTransactionFormat."' and t2.notes like '%PAID%' and t2.notes NOT Like '%UNPAID%' and t2.transaction_quantity='0' and t1.item_name!='MINORSET'"))
	{
/* //removed by Mike, 20210915				
		//added by Mike, 20200524
		echo "--<br />";
*/		

		if ($selectedMedicineResultArray->num_rows > 0) {
/* //removed by Mike, 20210915					
			//added by Mike, 20200524
			if ($selectedMedicineResultArray->num_rows == 1) {
				echo "Medicine transaction for the day.<br /><br />";
			}
			else {
				echo "Medicine transactions for the day.<br /><br />";
			}
*/

//						$row = $selectedResult->fetch_array();
			//count total
			$iFeeTotalCount = 0;				
			$iQuantityTotalCount = 0;				

			foreach ($selectedMedicineResultArray as $value) {
				if (strpos($value['item_name'], "*") === false) {
					$iFeeTotalCount = $iFeeTotalCount + $value['fee'];
					$iQuantityTotalCount = $iQuantityTotalCount + $value['fee_quantity'];
				}					
			}

			//write as .txt file
			$jsonResponse = array(
					"iFeeTotalCount" => $iFeeTotalCount,
					"iQuantityTotalCount" => $iQuantityTotalCount,
					"iNetFeeTotalCount" => $iFeeTotalCount //$iNetFeeTotalCount //added by Mike, 20200530					
			);
			$responses[] = $jsonResponse;
			
			$outputReportMedicine = json_encode($responses);
							
/*	//removed by Mike, 20210914							
			echo $outputReportMedicine;
							
//				$outputReportMedicine = "FEE:".$iFeeTotalCount."; "."QTY:".$iQuantityTotalCount;
			
			//removed by Mike, 20200902
			//$sDateToday = date("Y-m-d");
			//update the file location accordingly
			//edited by Mike, 20200524
			//$file = "D:\Usbong\MOSC\Forms\Information Desk\output\cashier\medicine".$sDateToday.".txt";
			$file = $fileBasePath."medicine".$sDateToday.".txt";
			
			file_put_contents($file, $outputReportMedicine, LOCK_EX);				
*/			
			$decodedJSONFile = json_decode($outputReportMedicine);					
			$decodedJSONFileArray[2][1] = $decodedJSONFile[0];

//removed by Mike, 20210915		
//			echo $decodedJSONFileArray[2][1]->iFeeTotalCount;
		}
		else {
/* //removed by Mike, 20210915		
			echo "There are no Medicine item transactions for the day.";
*/			
		}
	}	

/* //removed by Mike, 20210915			
	//added by Mike, 20200522
	echo "<br/>";
*/	

	//added by Mike, 20200522
	$responses = [];
	
	//non-medicine
	if ($selectedNonMedicineResultArray = $mysqli->query("select distinct t1.item_name, t2.transaction_id, t2.fee, t2.fee_quantity, t2.notes from item as t1 left join transaction as t2 on t1.item_id = t2.item_id where t1.item_type_id=2 and t1.item_id!=0 and t2.transaction_date='".$sDateTodayTransactionFormat."' and t2.notes like '%PAID%' and t2.transaction_quantity='0' and t1.item_name !='MINORSET'"))
	{
/* //removed by Mike, 20210915				
		//added by Mike, 20200524
		echo "--<br />";
*/		

		if ($selectedNonMedicineResultArray->num_rows > 0) {
/* //removed by Mike, 20210915					
			//added by Mike, 20200524
			if ($selectedNonMedicineResultArray->num_rows == 1) {
				echo "Non-medicine transaction for the day.<br /><br />";
			}
			else {
				echo "Non-medicine transactions for the day.<br /><br />";
			}
*/

//						$row = $selectedResult->fetch_array();
			//count total
			$iFeeTotalCount = 0;				
			$iQuantityTotalCount = 0;

			foreach ($selectedNonMedicineResultArray as $value) {	
/*
echo $value['transaction_id']."; ";
echo $value['fee']."<br/>";
*/
//echo $value['fee'];//."<br/>";
//echo "; ".$iFeeTotalCount."<br/>";
			
				//edited by Mike, 20250905; from 20200708
				//identify non-medicine item transaction if with VAT
				if ($selectedNonMedicineTransactionReceiptResultArray = $mysqli->query("select t1.receipt_number, t1.receipt_type_id from receipt as t1 left join transaction as t2 on t1.transaction_id = t2.transaction_id where t2.transaction_id='".$value['transaction_id']."'"))
				{
					//edited by Mike, 20250906
					//TODO: -reverify: this
					$row = $selectedNonMedicineTransactionReceiptResultArray->fetch_assoc(); 
					
					//echo ">>>>".$row['receipt_type_id']."<br/>";

					//edited by Mike, 20250908; from 20250906
					//if ($selectedNonMedicineTransactionReceiptResultArray->num_rows > 0) {
					//if (($selectedNonMedicineTransactionReceiptResultArray->num_rows > 0) and ($row['receipt_type_id']===2)){
					
					//edited by Mike, 20250924; from 20250923
					//if (($selectedNonMedicineTransactionReceiptResultArray->num_rows > 0) and ($row['receipt_number']!==0)){
					
					if (($selectedNonMedicineTransactionReceiptResultArray->num_rows > 0) and ($row['receipt_number']!=="0") and ($row['receipt_type_id']==="2")){

							//TO-DO: -ADD: SC/PWD IN ITEM NOTES
							//echo $value['notes'];
							//edited by Mike, 20201222
	//						if ((strpos($value['notes'],"SC")!==false) or (strpos($value['notes'],"PWD")!==false)) {
							if (strpos($value['notes'],"DISCOUNTED")!==false) {
								//computation equal with "WI"
								$iFeeTotalCount = $iFeeTotalCount + ($value['fee']/(1 + 0.12));
							}
							else if ((strpos($value['notes'],"SC")!==false) or (strpos($value['notes'],"PWD")!==false)) {
								$iFeeTotalCount = $iFeeTotalCount + $value['fee'];
							}
							else {
								$iFeeTotalCount = $iFeeTotalCount + ($value['fee']/(1 + 0.12));
							}

							$iQuantityTotalCount = $iQuantityTotalCount + $value['fee_quantity'];

							//added by Mike, 20200812
							//Reference: https://www.php.net/number_format;
							//last accessed: 20200812
							//Note: Rounding Rules
							//input: 60.00000000000006
							//output: 60.00
							//input: 60.005
							//output: 60.01
							//input: 60.004
							//output: 60.00
							$iFeeTotalCount = floatval(number_format($iFeeTotalCount, 2, '.', ''));
						}
						else {
							$iFeeTotalCount = $iFeeTotalCount + $value['fee'];
							$iQuantityTotalCount = $iQuantityTotalCount + $value['fee_quantity'];
						}
					//}
				}
				// show an error if there is an issue with the database query
				else
				{
						echo "Error: " . $mysqli->error;
				}																
				
/*
//				if (strpos($value['item_name'], "*") === false) {
					$iFeeTotalCount = $iFeeTotalCount + $value['fee'];
					$iQuantityTotalCount = $iQuantityTotalCount + $value['fee_quantity'];
//				}					
*/
			}

			//write as .txt file
			$jsonResponse = array(
					"iFeeTotalCount" => $iFeeTotalCount,
					"iQuantityTotalCount" => $iQuantityTotalCount,
					"iNetFeeTotalCount" => $iFeeTotalCount //$iNetFeeTotalCount //added by Mike, 20200530					
			);
			$responses[] = $jsonResponse;
			
			$outputReportNonMedicine = json_encode($responses);
			
/* //removed by Mike, 20210914							
			echo $outputReportNonMedicine;
							
//				$outputReportMedicine = "FEE:".$iFeeTotalCount."; "."QTY:".$iQuantityTotalCount;
			
			//removed by Mike, 20200902
			//$sDateToday = date("Y-m-d");
			//update the file location accordingly
			//edited by Mike, 20200524
			//note: \\nonMedicine due to \n is new line
			//$file = "D:\Usbong\MOSC\Forms\Information Desk\output\cashier\\nonMedicine".$sDateToday.".txt";
			$file = $fileBasePath."nonMedicine".$sDateToday.".txt";
			file_put_contents($file, $outputReportNonMedicine, LOCK_EX);				
*/
			$decodedJSONFile = json_decode($outputReportNonMedicine);					
			$decodedJSONFileArray[3][1] = $decodedJSONFile[0];

//removed by Mike, 20210915						
//			echo $decodedJSONFileArray[3][1]->iFeeTotalCount;			
		}
		else {
/* //removed by Mike, 20210915					
			echo "There are no Non-medicine item transactions for the day.";
*/			
		}
	}		
	// show an error if there is an issue with the database query
	else
	{
			echo "Error: " . $mysqli->error;
	}																

/* //removed by Mike, 20210915			
	//added by Mike, 20200523
	echo "<br/>";
*/	

	//added by Mike, 20200523
	$responses = [];
		
	//lab
	//edited by Mike, 20211229
	//TO-DO: -reverify: this
	//note: combined transaction CAN still be deleted
//	if ($selectedLabResultArray = $mysqli->query("select lab_fee from transaction where transaction_date='".$sDateTodayTransactionFormat."' and lab_fee!='0' and transaction_quantity!='0' and ip_address_id!='' and machine_address_id!='' group by patient_id"))
	
	//edited by Mike, 20260930; allow multiple transactions for the same patient
	//if ($selectedLabResultArray = $mysqli->query("select lab_fee from transaction where transaction_date='".$sDateTodayTransactionFormat."' and lab_fee!='0' and transaction_quantity='0' and ip_address_id!='' and machine_address_id!='' group by patient_id"))
	
	if ($selectedLabResultArray = $mysqli->query("select lab_fee from transaction where transaction_date='".$sDateTodayTransactionFormat."' and lab_fee!='0' and ip_address_id!='' and machine_address_id!='' and transaction_quantity!='0' group by transaction_id"))	
	{


/* //removed by Mike, 20210915				
		//added by Mike, 20200524
		echo "--<br />";
*/		

		if ($selectedLabResultArray->num_rows > 0) {
/* //removed by Mike, 20210915					
			//added by Mike, 20200524
			if ($selectedLabResultArray->num_rows == 1) {
				echo "Laboratory transaction for the day.<br /><br />";
			}
			else {
				echo "Laboratory transactions for the day.<br /><br />";
			}
*/			

//						$row = $selectedResult->fetch_array();
			//count total
			$iFeeTotalCount = 0;				
			$iQuantityTotalCount = 0;				

			foreach ($selectedLabResultArray as $value) {
//				if (strpos($value['item_name'], "*") === false) {
				if ($value['lab_fee'] !== "0.00") {
					$iFeeTotalCount = $iFeeTotalCount + $value['lab_fee'];
					$iQuantityTotalCount = $iQuantityTotalCount + 1; //$value['fee_quantity'];
				}					
			}

			//write as .txt file
			$jsonResponse = array(
					"iFeeTotalCount" => $iFeeTotalCount,
					"iQuantityTotalCount" => $iQuantityTotalCount,
					"iNetFeeTotalCount" => $iFeeTotalCount //$iNetFeeTotalCount //added by Mike, 20200530					
			);
			$responses[] = $jsonResponse;
			
			$outputReportLab = json_encode($responses);
							
/* //removed by Mike, 20210914							
			echo $outputReportLab;
							
//				$outputReportMedicine = "FEE:".$iFeeTotalCount."; "."QTY:".$iQuantityTotalCount;
			
			//removed by Mike, 20200902
			//$sDateToday = date("Y-m-d");
			//update the file location accordingly
			//edited by Mike, 20200524
			//note: \\nonMedicine due to \n is new line
			//$file = "D:\Usbong\MOSC\Forms\Information Desk\output\cashier\lab".$sDateToday.".txt";
			$file = $fileBasePath."lab".$sDateToday.".txt";
			file_put_contents($file, $outputReportLab, LOCK_EX);				
*/
			$decodedJSONFile = json_decode($outputReportLab);					
			$decodedJSONFileArray[4][1] = $decodedJSONFile[0];

//removed by Mike, 20210915						
//			echo $decodedJSONFileArray[4][1]->iFeeTotalCount;					
		}
		else {
/* //removed by Mike, 20210915					
			echo "There are no Lab, i.e. Laboratory, item transactions for the day.";
*/
		}
	}		
	// show an error if there is an issue with the database query
	else
	{
			echo "Error: " . $mysqli->error;
	}																

/* //removed by Mike, 20210915		
	//added by Mike, 20200614
	echo "<br/>";
*/

	//added by Mike, 20201104
	$responses = [];
	

	//added by Mike, 20201104
	if ($selectedSnackResultArray = $mysqli->query("select t1.item_name, t2.fee, t2.fee_quantity from item as t1 left join transaction as t2 on t1.item_id = t2.item_id where t1.item_type_id=3 and t1.item_id!=0 and t2.transaction_date='".$sDateTodayTransactionFormat."' and t2.notes like '%PAID%' and t2.transaction_quantity='0'"))
	{
/* //removed by Mike, 20210915		
		//added by Mike, 20200524
		echo "--<br />";
*/		
		//edited by Mike, 20201105
		if ($selectedSnackResultArray->num_rows > 0) {
/* //removed by Mike, 20210915					
			//added by Mike, 20200524
			if ($selectedMedicineResultArray->num_rows == 1) {
				echo "Snack transaction for the day.<br /><br />";
			}
			else {
				echo "Snack transactions for the day.<br /><br />";
			}
*/
//						$row = $selectedResult->fetch_array();
			//count total
			$iFeeTotalCount = 0;				
			$iQuantityTotalCount = 0;				

			foreach ($selectedSnackResultArray as $value) {
				if (strpos($value['item_name'], "*") === false) {
					$iFeeTotalCount = $iFeeTotalCount + $value['fee'];
					$iQuantityTotalCount = $iQuantityTotalCount + $value['fee_quantity'];
				}					
			}

			//write as .txt file
			$jsonResponse = array(
					"iFeeTotalCount" => $iFeeTotalCount,
					"iQuantityTotalCount" => $iQuantityTotalCount,
					"iNetFeeTotalCount" => $iFeeTotalCount //$iNetFeeTotalCount //added by Mike, 20200530					
			);
			$responses[] = $jsonResponse;
			
			$outputReportSnack = json_encode($responses);
			
/* //removed by Mike, 20210914							
			echo $outputReportSnack;
							
//				$outputReportMedicine = "FEE:".$iFeeTotalCount."; "."QTY:".$iQuantityTotalCount;
			
			//removed by Mike, 20200902
			//$sDateToday = date("Y-m-d");
			//update the file location accordingly
			//edited by Mike, 20200524
			//$file = "D:\Usbong\MOSC\Forms\Information Desk\output\cashier\medicine".$sDateToday.".txt";
			$file = $fileBasePath."snack".$sDateToday.".txt";
			
			file_put_contents($file, $outputReportSnack, LOCK_EX);				
*/
			$decodedJSONFile = json_decode($outputReportSnack);					
			$decodedJSONFileArray[5][1] = $decodedJSONFile[0];

//removed by Mike, 20210915						
//			echo $decodedJSONFileArray[5][1]->iFeeTotalCount;			
		}
		else {
/* //removed by Mike, 20210915					
			echo "There are no Snack item transactions for the day.";
*/
		}
	}	
	
/* //removed by Mike, 20210915			
	//added by Mike, 20200522
	echo "<br/>";
*/

	//added by Mike, 20200614
	$responses = [];
	
	//added by Mike, 20200614
	//TO-DO: re-verify: this
	//get all the medical doctors in the list
	if ($selectedMedicalDoctorList = $mysqli->query("select medical_doctor_id, medical_doctor_name from medical_doctor where medical_doctor_id>3")) //3 is SUMMARY
	{
		//added by Mike, 20210914
		$iMedicalDoctorDecodedJSONFileCount=0;
		
		foreach ($selectedMedicalDoctorList as $listValue) {
			//added by Mike, 20200713
			$responses = [];
			
			//edited by Mike, 20250520
			//if ($selectedMedicalDoctorResultArray = $mysqli->query("select fee, notes, transaction_id from transaction where transaction_date='".$sDateTodayTransactionFormat."' and medical_doctor_id='".$listValue['medical_doctor_id']."' and notes!='IN-QUEUE; PAID' and ip_address_id!='' and machine_address_id!='' and notes NOT Like '%ONLY%' group by patient_id"))
				
			//edited by Mike, 20251029
			//reverify this
			//if ($selectedMedicalDoctorResultArray = $mysqli->query("select fee, notes, transaction_id from transaction where transaction_date='".$sDateTodayTransactionFormat."' and medical_doctor_id='".$listValue['medical_doctor_id']."' and notes!='IN-QUEUE; PAID' and ip_address_id!='' and machine_address_id!='' and notes NOT Like '%ONLY%' and transaction_quantity!=0 order by transaction_id ASC"))
				
			if ($selectedMedicalDoctorResultArray = $mysqli->query("select patient_id, fee, notes, transaction_id from transaction where transaction_date='".$sDateTodayTransactionFormat."' and medical_doctor_id='".$listValue['medical_doctor_id']."' and notes!='IN-QUEUE; PAID' and ip_address_id!='' and machine_address_id!='' and notes NOT Like '%ONLY%' and transaction_quantity!=0 order by transaction_id ASC"))
				
			{
/* //removed by Mike, 20210915						
				echo "--<br />";
*/

				//echo $selectedMedicalDoctorResultArray->num_rows."<br/>";

				if ($selectedMedicalDoctorResultArray->num_rows > 0) {

/* //removed by Mike, 20210915							
					//added by Mike, 20200524
					if ($selectedMedicalDoctorResultArray->num_rows == 1) {
						echo strtoupper($listValue['medical_doctor_name'])."'s transaction for the day.<br /><br />";
					}
					else {
						echo strtoupper($listValue['medical_doctor_name'])."'s transactions for the day.<br /><br />";
					}
*/
					//count total
					$iFeeTotalCount = 0;				
					$iQuantityTotalCount = 0;				

					$iNetFeeTotalCount = 0; //added by Mike, 20200530
					$iDexaQuantityTotalCount = 0; //added by Mike, 20200531
					$iPrivateQuantityTotalCount = 0; //added by Mike, 20200531
					$iNoChargeQuantityTotalCount = 0; //added by Mike, 20200531

					//added by Mike, 20201217
//					$iTransactionQuantity = 0;

					foreach ($selectedMedicalDoctorResultArray as $value) {
/*
						echo $value['transaction_id'].": ";
						echo $value['fee']."<br/>";
*/
						
		//				if (strpos($value['item_name'], "*") === false) {
						//removed by Mike, 20200712
/*	
						if ($value['fee'] !== "0.00") {
*/					
							//edited by Mike, 20200530

							$iFeeTotalCount = $iFeeTotalCount + $value['fee'];
							$iQuantityTotalCount = $iQuantityTotalCount + 1; //$value['fee_quantity'];
							

/*
							if (strpos($value['notes'],"PRIVATE")!==false) {
								//edited by Mike, 20201026
								//$iNetFeeTotalCount = $iNetFeeTotalCount + $value['fee'];
								
								$myNetFeeValue=$value['fee'];
								
								//added by Mike, 20200531
								$iPrivateQuantityTotalCount = $iPrivateQuantityTotalCount + 1;
								
								//TO-DO: -reverify: if +DEXA
							}
							//added by Mike, 20201026
							else {
								//TO-DO: -reverify: this
								//edited by Mike, 20200910
								//$iNetFeeTotalCount = $iNetFeeTotalCount + $value['fee']*0.70;
								$myNetFeeValue = $value['fee']*0.70;
							}								
			
*/

					$iCurrExtraFeeValue=0;
					
					if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT")!==false) {
						//edited by Mike, 20241029
						if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT0")!==false) {
							$iCurrExtraFeeValue = 0;
						}									
						else if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT3")!==false) {
							if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT3X2")!==false) {
								//$iNetFeeTotalCount = $iNetFeeTotalCount + (300*2)*.30;
								
								$iCurrExtraFeeValue+=300*2;
							}
							//added by Mike, 20250219
							else if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT3X3")!==false) {
								$iCurrExtraFeeValue+=300*3;
							}
							else {
								//$iNetFeeTotalCount = $iNetFeeTotalCount + 300*.30;
																		
								$iCurrExtraFeeValue+=300;
							}
						}
						//edited by Mike, 20260515; from 20251106
						//TODO: -update: so that the number after "MEDCERT" is used;
						else if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT6")!==false) {	
							$iCurrExtraFeeValue+=300*2;
						}
						else {	
							if ((strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT2")!==false) ||
								(strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERTX2")!==false)) {
									
								if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT2X2")!==false) {
									//$iNetFeeTotalCount = $iNetFeeTotalCount + (200*2)*.30;
									$iCurrExtraFeeValue+=200*2;
								}
								else if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT2X3")!==false) {
									$iCurrExtraFeeValue+=200*3;
								}								
								else {
									$iCurrExtraFeeValue+=200;
								}
							}
							//added by Mike, 20250219
							else if ((strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERTX3")!==false) ||
								(strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT2X3")!==false)) {
								$iCurrExtraFeeValue+=200*3;
							}
							else {
								//$iNetFeeTotalCount = $iNetFeeTotalCount + 200*.30;
								
								$iCurrExtraFeeValue+=200;										
							}
						}
					}
					
					
					//echo "iCurrExtraFeeValue: ".$iCurrExtraFeeValue."<br/>";

							
							
/*							
							echo $myNetFeeValue." : ".$value['patient_id']."<br/>";
*/
							
							//removed by Mike, 20251124
							//$iNetFeeTotalCount = $iNetFeeTotalCount + $myNetFeeValue;										
							
						
						
					if (strpos($value['notes'],"PRIVATE")!==false) {
						//removed by Mike, 20200829
						//$iNetFeeTotalCount = $iNetFeeTotalCount + $value['fee'];
						
						//added by Mike, 20200531
						$iPrivateQuantityTotalCount = $iPrivateQuantityTotalCount + 1;
						
						//TO-DO: -reverify; use number after DEXA
						
						if (strpos($value['notes'],"DEXA")!==false) {						

							if ((strpos(strtoupper($value['notes']), "DEXA2")!==false) ||
								(strpos(strtoupper($value['notes']), "DEXAX2")!==false)){								
								$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500*2)*0.70 + 500*2;

								$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 2;
							}
							else if ((strpos(strtoupper($value['notes']), "DEXA3")!==false) ||
								(strpos(strtoupper($value['notes']), "DEXAX3")!==false)){								
								$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500*3)*0.70 + 500*3;

								$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 3;
							}
							else if ((strpos(strtoupper($value['notes']), "DEXA4")!==false) ||
								(strpos(strtoupper($value['notes']), "DEXAX4")!==false)){								
								$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500*4)*0.70 + 500*4;

								$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 4;
							}							
							else {
								$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500)*0.70 + 500;
								
								//added by Mike, 20200531
								$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 1;
							}	
						}
						else {
							$iNetFeeTotalCount = $iNetFeeTotalCount + $value['fee'];
						}						
					}
					else {
						

							//TO-DO: -reverify: this
							if (strpos($value['notes'],"DEXA")!==false) {
/*								edited by Mike, 20251124
								$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500)*0.70 + 500;
								
								//added by Mike, 20200531
								$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 1;
*/								
								
								if ((strpos(strtoupper($value['notes']), "DEXA2")!==false) ||
									(strpos(strtoupper($value['notes']), "DEXAX2")!==false)){								
									$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500*2)*0.70 + 500*2;

									$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 2;
								}
								else if ((strpos(strtoupper($value['notes']), "DEXA3")!==false) ||
									(strpos(strtoupper($value['notes']), "DEXAX3")!==false)){								
									$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500*3)*0.70 + 500*3;

									$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 3;
								}
								else if ((strpos(strtoupper($value['notes']), "DEXA4")!==false) ||
									(strpos(strtoupper($value['notes']), "DEXAX4")!==false)){								
									$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500*4)*0.70 + 500*4;

									$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 4;
								}							
								else {
									$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500)*0.70 + 500;
									
									//added by Mike, 20200531
									$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 1;
								}

							
							}
							else if (strpos($value['notes'],"NC")!==false) {
								$iNoChargeQuantityTotalCount = $iNoChargeQuantityTotalCount + 1;
							}
							else if (strpos($value['notes'],"NO CHARGE")!==false) {
								$iNoChargeQuantityTotalCount = $iNoChargeQuantityTotalCount + 1;
							}
							//edited by Mike, 20251124
							else {

								
								
								
								
							if (strpos($listValue['medical_doctor_name'],"HONESTO")!==false) {
//										echo $value['notes'];
										//echo "DR HONESTO: ".$value['transaction_id'];

								//edited by Mike, 20251029
								//TODO: -reverify: this
								$iTransactionId = $value['transaction_id'];
									
								if ($receiptArray = $mysqli->query("select receipt_type_id, receipt_number from receipt where transaction_id='".$iTransactionId."'")) {
									$receiptArrayRowValue = mysqli_fetch_assoc($receiptArray);
									
									//echo ">>>>".$iTransactionId;

									//echo "dito".$receiptArrayRowValue['receipt_number'];

									//edited by Mike, 20260107
/*
									if($receiptArrayRowValue) {
										if ($receiptArrayRowValue['receipt_number']!=0) {
*/
									if (($receiptArrayRowValue) && ($receiptArrayRowValue['receipt_number']!=0)) {

											//echo "RECEIPT!!!: ".$iTransactionId."<br/>";
/*											
											echo "fee: ".$value['fee']."<br/>";
											echo ">>>ExtraFee: ".$iCurrExtraFeeValue."<br/>";
*/											
											//edited by Mike, 20260515
											//$myNetFeeValue = $value['fee']*0.70 - $value['fee']*.12;
											
											$myNetFeeValue = ($value['fee']-$iCurrExtraFeeValue)*0.70+ $iCurrExtraFeeValue - ($value['fee'])*.12;
/*
											echo ">>>myNetFeeValue: ".$myNetFeeValue."<br/>";
*/											
											$iNetFeeTotalCount = $iNetFeeTotalCount + $myNetFeeValue;
/*											
										}
*/										
									}
									else {
										
										//echo "NET FEE: ".($value['fee']*0.70)."<br/>";
										
										//edited by Mike, 20260901
										//$iNetFeeTotalCount = $iNetFeeTotalCount + $value['fee']*0.70 + ($iCurrExtraFeeValue*.30);	
										
										if ($value['fee']<=0) {
										}
										else {
											$iNetFeeTotalCount = $iNetFeeTotalCount + $value['fee']*0.70 + ($iCurrExtraFeeValue*.30);	
										}
									}

									// free result set
									mysqli_free_result($receiptArray);											
								}
								// show an error if there is an issue with the database query
								else
								{
									echo "Error: " . $mysqli->error;
								}
							}
							else {
								//edited by Mike, 20260901
								//$iNetFeeTotalCount = $iNetFeeTotalCount + $value['fee']*0.70 + ($iCurrExtraFeeValue*.30);	
								
								if ($value['fee']<=0) {
								}
								else {
									$iNetFeeTotalCount = $iNetFeeTotalCount + $value['fee']*0.70 + ($iCurrExtraFeeValue*.30);	
								}
							}
								
							}	
							
							if (strpos($value['notes'],"MINORSET")!==false) {
								$iMinorsetQuantityTotalCount = $iMinorsetQuantityTotalCount + 1;						
							}
					}
							
/*
						}					
*/						


					//}
					
					
			

					}
					
					//echo "iNetFeeTotalCount: ".$iNetFeeTotalCount."<br/>";

					//write as .txt file
					$jsonResponse = array(
							"iFeeTotalCount" => $iFeeTotalCount,
							"iQuantityTotalCount" => $iQuantityTotalCount,
							"iNetFeeTotalCount" => $iNetFeeTotalCount,
							
							//added by Mike, 20200531
							"iDexaQuantityTotalCount" => $iDexaQuantityTotalCount,
							"iPrivateQuantityTotalCount" => $iPrivateQuantityTotalCount,
							"iNoChargeQuantityTotalCount" => $iNoChargeQuantityTotalCount
					);
					$responses[] = $jsonResponse;
					
					$outputReportMedicalDoctor = json_encode($responses);
					
/*	//removed by Mike, 20210914									
					echo $outputReportMedicalDoctor;
									
		//				$outputReportMedicine = "FEE:".$iFeeTotalCount."; "."QTY:".$iQuantityTotalCount;
					
					//removed by Mike, 20200902
					//$sDateToday = date("Y-m-d");
					//update the file location accordingly
					//edited by Mike, 20200524
					//note: \\nonMedicine due to \n is new line
					//$file = "D:\Usbong\MOSC\Forms\Information Desk\output\cashier\xRay".$sDateToday.".txt";
					//$file = $fileBasePath."SYSON,PETER".$sDateToday.".txt";
					//edited by Mike, 20200614
					$file = $fileBasePath.strtoupper(str_replace(" ","",$listValue['medical_doctor_name'])).$sDateToday.".txt";
					file_put_contents($file, $outputReportMedicalDoctor, LOCK_EX);				
*/					
					//note: DR. CHASTITY starts count
//					$iMedicalDoctorDecodedJSONFileCount=0;
					
					if (strpos($listValue['medical_doctor_name'],"CHASTITY")!==false) {
						$iMedicalDoctorDecodedJSONFileCount=7;			
					}
					else {
						//edited by Mike, 20210915
//						$iMedicalDoctorDecodedJSONFileCount++;			
						$iMedicalDoctorDecodedJSONFileCount=$listValue['medical_doctor_id']+4;			

					}
/*					
					echo "listValue: ".$listValue['medical_doctor_id']."<br/>";
					
					echo "iMedicalDoctorDecodedJSONFileCount: ".$iMedicalDoctorDecodedJSONFileCount."<br/>";
*/					
					$decodedJSONFile = json_decode($outputReportMedicalDoctor);					
					$decodedJSONFileArray[$iMedicalDoctorDecodedJSONFileCount][1] = $decodedJSONFile[0];
	
//removed by Mike, 20210915				
//					echo $decodedJSONFileArray[$iMedicalDoctorDecodedJSONFileCount][1]->iFeeTotalCount;
				}
				else {
/* //removed by Mike, 20210915							
					echo "There are no ".strtoupper($listValue['medical_doctor_name'])." transactions for the day.";
*/
				}
			}		
			// show an error if there is an issue with the database query
			else
			{
					echo "Error: " . $mysqli->error;
			}

/* //removed by Mike, 20210915					
			//added by Mike, 20200615
			echo "<br/>";
*/			
		}
	}
	// show an error if there is an issue with the database query
	else
	{
			echo "Error: " . $mysqli->error;
	}																


	//removed by Mike, 20200708
	//added by Mike, 20200524
	//echo "<br/>";

	//added by Mike, 20200524
	$responses = [];
	
	//medical doctor; SYSON, PETER
	//edited by Mike, 20250520
	//if ($selectedMedicalDoctorResultArray = $mysqli->query("select fee, notes, transaction_id from transaction where transaction_date='".$sDateTodayTransactionFormat."' and medical_doctor_id='2' and notes!='IN-QUEUE; PAID' and ip_address_id!='' and machine_address_id!='' and notes NOT Like '%ONLY%' group by patient_id"))
	if ($selectedMedicalDoctorResultArray = $mysqli->query("select fee, notes, transaction_id from transaction where transaction_date='".$sDateTodayTransactionFormat."' and medical_doctor_id='2' and notes!='IN-QUEUE; PAID' and ip_address_id!='' and machine_address_id!='' and notes NOT Like '%ONLY%' and transaction_quantity!=0"))
	{
/* //removed by Mike, 20210915				
		//added by Mike, 20200524
		echo "--<br />";
*/		

		if ($selectedMedicalDoctorResultArray->num_rows > 0) {
/* //removed by Mike, 20210915					
			//added by Mike, 20200524
			if ($selectedMedicalDoctorResultArray->num_rows == 1) {
				echo "SYSON, PETER's transaction for the day.<br /><br />";
			}
			else {
				echo "SYSON, PETER's transactions for the day.<br /><br />";
			}
*/			

//						$row = $selectedResult->fetch_array();
			//count total
			$iFeeTotalCount = 0;				
			$iQuantityTotalCount = 0;				

			$iNetFeeTotalCount = 0; //added by Mike, 20200530
			$iDexaQuantityTotalCount = 0; //added by Mike, 20200531
			$iPrivateQuantityTotalCount = 0; //added by Mike, 20200531
			$iNoChargeQuantityTotalCount = 0; //added by Mike, 20200531

			foreach ($selectedMedicalDoctorResultArray as $value) {
//				if (strpos($value['item_name'], "*") === false) {
				//removed by Mike, 20200712
/*	
				if ($value['fee'] !== "0.00") {
*/					
					//edited by Mike, 20200530

					$iFeeTotalCount = $iFeeTotalCount + $value['fee'];
					$iQuantityTotalCount = $iQuantityTotalCount + 1; //$value['fee_quantity'];
				

					//added by Mike, 20251106
					//TODO: -reverify: this
					$iCurrExtraFeeValue=0;
					
					if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT")!==false) {
						//edited by Mike, 20241029
						if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT0")!==false) {
							$iCurrExtraFeeValue = 0;
						}									
						else if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT3")!==false) {
							if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT3X2")!==false) {
								//$iNetFeeTotalCount = $iNetFeeTotalCount + (300*2)*.30;
								
								$iCurrExtraFeeValue+=300*2;
							}
							//added by Mike, 20250219
							else if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT3X3")!==false) {
								$iCurrExtraFeeValue+=300*3;
							}
							else {
								//$iNetFeeTotalCount = $iNetFeeTotalCount + 300*.30;
																		
								$iCurrExtraFeeValue+=300;
							}
						}
						//added by Mike, 20251106
						//TODO: -update: so that the number after "MEDCERT" is used;
						else if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT6")!==false) {	
							$iCurrExtraFeeValue+=300*2;
						}
						else {
							//edited by Mike, 20261130; from 20251124
/*							
							if ((strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERTX2")!==false) ||
								(strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT2X2")!==false)||
								(strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT2")!==false)) {
								//$iNetFeeTotalCount = $iNetFeeTotalCount + (200*2)*.30;
																																				$iCurrExtraFeeValue+=200*2;
							}
*/							
							if ((strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERTX2")!==false) || (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT2X2")!==false)) {
								$iCurrExtraFeeValue+=200*2;
							}
							else if (strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT2")!==false) {
								$iCurrExtraFeeValue+=200;
							}
							//added by Mike, 20250219
							else if ((strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERTX3")!==false) ||
								(strpos(str_replace(" ","",strtoupper($value['notes'])), "MEDCERT2X3")!==false)) {
								$iCurrExtraFeeValue+=200*3;
							}
							else {
								//$iNetFeeTotalCount = $iNetFeeTotalCount + 200*.30;
								
								$iCurrExtraFeeValue+=200;										
							}
						}
					}
						
					if (strpos($value['notes'],"PRIVATE")!==false) {
						//removed by Mike, 20200829
						//$iNetFeeTotalCount = $iNetFeeTotalCount + $value['fee'];
						
						//added by Mike, 20200531
						$iPrivateQuantityTotalCount = $iPrivateQuantityTotalCount + 1;
						
						//TO-DO: -reverify; use number after DEXA
						//edited by Mike, 20251108; from 20200829
/*
						if (strpos($value['notes'],"DEXA")!==false) {
							$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500)*0.70 + 500;
							
							//added by Mike, 20200531
							$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 1;
						}
						else {
							$iNetFeeTotalCount = $iNetFeeTotalCount + $value['fee'];
						}
*/

						if (strpos($value['notes'],"DEXA")!==false) {

							if ((strpos(strtoupper($value['notes']), "DEXA2")!==false) ||
								(strpos(strtoupper($value['notes']), "DEXAX2")!==false)){
								//edited by Mike, 20261201								
								//$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500*2)*0.70 + 500*2;

								$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-1000*2)*0.70 + 1000*2;

								$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 2;
							}
							else if ((strpos(strtoupper($value['notes']), "DEXA3")!==false) ||
								(strpos(strtoupper($value['notes']), "DEXAX3")!==false)){
								//edited by Mike, 20261201								
								//$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500*3)*0.70 + 500*3;

								$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-1000*3)*0.70 + 1000*3;

								$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 3;
							}
							else if ((strpos(strtoupper($value['notes']), "DEXA4")!==false) ||
								(strpos(strtoupper($value['notes']), "DEXAX4")!==false)){
								//edited by Mike, 20261201								
								//$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500*4)*0.70 + 500*4;

								$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-1000*4)*0.70 + 1000*4;

								$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 4;
							}							
							else {
								//edited by Mike, 20261201								
								//$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500)*0.70 + 500;								

								$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-1000)*0.70 + 1000;								
								
								//added by Mike, 20200531
								$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 1;
							}	
						}
						else {
							$iNetFeeTotalCount = $iNetFeeTotalCount + $value['fee'];
						}
					}
					else {
						//edited by Mike, 20251108; from 20251106
						if (strpos($value['notes'],"DEXA")!==false) {
/*
							$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500)*0.70 + 500;
							
							//added by Mike, 20200531
							$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 1;
*/							
							
							if ((strpos(strtoupper($value['notes']), "DEXA2")!==false) ||
								(strpos(strtoupper($value['notes']), "DEXAX2")!==false)){
								//edited by Mike, 20261201								
								//$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500*2)*0.70 + 500*2;
								$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-1000*2)*0.70 + 1000*2;

								$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 2;
							}
							else if ((strpos(strtoupper($value['notes']), "DEXA3")!==false) ||
								(strpos(strtoupper($value['notes']), "DEXAX3")!==false)){
								//edited by Mike, 20261201								
								//$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500*3)*0.70 + 500*3;
								$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-1000*3)*0.70 + 1000*3;

								$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 3;
							}
							else if ((strpos(strtoupper($value['notes']), "DEXA4")!==false) ||
								(strpos(strtoupper($value['notes']), "DEXAX4")!==false)){
								//edited by Mike, 20261201								
								//$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500*4)*0.70 + 500*4;

								$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-1000*4)*0.70 + 1000*4;

								$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 4;
							}							
							else {
								//edited by Mike, 20261201								
								//$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-500)*0.70 + 500;

								$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-1000)*0.70 + 1000;
								
								//added by Mike, 20200531
								$iDexaQuantityTotalCount = $iDexaQuantityTotalCount + 1;
							}	
						}
						else if (strpos($value['notes'],"NC")!==false) {
							$iNoChargeQuantityTotalCount = $iNoChargeQuantityTotalCount + 1;
						}
						else if (strpos($value['notes'],"NO CHARGE")!==false) {
							$iNoChargeQuantityTotalCount = $iNoChargeQuantityTotalCount + 1;
						}
						else {
							
							//edited by Mike, 20251106
							//$iNetFeeTotalCount = $iNetFeeTotalCount + $value['fee']*0.70;
							
							//edited by Mike, 20250527; from 20250522
							//due to med cert3; not private;
							//TODO: -reverify this
/*							
							//edited by Mike, 20260901
							$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-$iCurrExtraFeeValue)*0.70+$iCurrExtraFeeValue;
*/													
							if ($value['fee']<=0) {
							}
							else {
								//edited by Mike, 20261130
								//note MD medcert not shared with clinic; 70/30;
								
								$iNetFeeTotalCount = $iNetFeeTotalCount + ($value['fee']-$iCurrExtraFeeValue)*0.70+$iCurrExtraFeeValue;
							}
						}
					}
										
					if (strpos($value['notes'],"MINORSET")!==false) {
						$iMinorsetQuantityTotalCount = $iMinorsetQuantityTotalCount + 1;						
					}					
/*				}	
*/				
			}

			//write as .txt file
			$jsonResponse = array(
					"iFeeTotalCount" => $iFeeTotalCount,
					"iQuantityTotalCount" => $iQuantityTotalCount,
					
					//edited by Mike, 20260822
					//"iNetFeeTotalCount" => $iNetFeeTotalCount,
					"iNetFeeTotalCount" => ($iFeeTotalCount-$iNetFeeTotalCount),
					
					//added by Mike, 20200531
					"iDexaQuantityTotalCount" => $iDexaQuantityTotalCount,
					"iPrivateQuantityTotalCount" => $iPrivateQuantityTotalCount,
					"iNoChargeQuantityTotalCount" => $iNoChargeQuantityTotalCount
			);
			$responses[] = $jsonResponse;
			
			$outputReportMedicalDoctor = json_encode($responses);

/*	//removed by Mike, 20210914														
			echo $outputReportMedicalDoctor;
//				$outputReportMedicine = "FEE:".$iFeeTotalCount."; "."QTY:".$iQuantityTotalCount;
			
			//removed by Mike, 20200902
			//$sDateToday = date("Y-m-d");
			//update the file location accordingly
			//edited by Mike, 20200524
			//note: \\nonMedicine due to \n is new line
			//$file = "D:\Usbong\MOSC\Forms\Information Desk\output\cashier\xRay".$sDateToday.".txt";
			$file = $fileBasePath."SYSON,PETER".$sDateToday.".txt";
			file_put_contents($file, $outputReportMedicalDoctor, LOCK_EX);				
*/			
			$decodedJSONFile = json_decode($outputReportMedicalDoctor);					
			$decodedJSONFileArray[13][1] = $decodedJSONFile[0];

//removed by Mike, 20210915						
//			echo $decodedJSONFileArray[$iMedicalDoctorDecodedJSONFileCount][1]->iFeeTotalCount;

		}
		else {
/* //removed by Mike, 20210915					
			echo "There are no SYSON, PETER transactions for the day.";
*/
		}
	}		
	// show an error if there is an issue with the database query
	else
	{
			echo "Error: " . $mysqli->error;
	}																

/* //removed by Mike, 20210915		
	//added by Mike, 20200522
	echo "<br/>";
*/	

	//added by Mike, 20200522
	$responses = [];
	
	//medicine asterisk, i.e. Glucosamine Sulphate and Calcium with Vitamin D
	if ($selectedMedicineAsteriskResultArray = $mysqli->query("select t1.item_name, t2.fee, t2.fee_quantity from item as t1 left join transaction as t2 on t1.item_id = t2.item_id where t1.item_type_id=1 and t1.item_id!=0 and t2.transaction_date='".$sDateTodayTransactionFormat."' and t2.notes like '%PAID%' and t2.transaction_quantity='0'"))
	{
/* //removed by Mike, 20210915				
		//added by Mike, 20200524
		echo "--<br />";
*/		

		if ($selectedMedicineAsteriskResultArray->num_rows > 0) {
/* //removed by Mike, 20210915			
			//added by Mike, 20200524
			if ($selectedMedicineResultArray->num_rows == 1) {
				echo "Medicine (Asterisk), i.e. Glucosamine Sulphate and Calcium with Vitamin D, transaction for the day.<br /><br />";
			}
			else {
				echo "Medicine (Asterisk), i.e. Glucosamine Sulphate and Calcium with Vitamin D, transactions for the day.<br /><br />";
			}
*/			

//						$row = $selectedResult->fetch_array();
			//count total
			$iFeeTotalCount = 0;				
			$iQuantityTotalCount = 0;				

			foreach ($selectedMedicineAsteriskResultArray as $value) {
				if (strpos($value['item_name'], "*") === false) {
				}
				else {
					$iFeeTotalCount = $iFeeTotalCount + $value['fee'];
					$iQuantityTotalCount = $iQuantityTotalCount + $value['fee_quantity'];
				}					
			}

			//write as .txt file
			$jsonResponse = array(
					"iFeeTotalCount" => $iFeeTotalCount,
					"iQuantityTotalCount" => $iQuantityTotalCount,
					"iNetFeeTotalCount" => $iFeeTotalCount //$iNetFeeTotalCount //added by Mike, 20200530					
			);
			$responses[] = $jsonResponse;
			
			$outputReportMedicineAsterisk = json_encode($responses);
			
/* //removed by Mike, 20210914							
			echo $outputReportMedicineAsterisk;
							
//				$outputReportMedicine = "FEE:".$iFeeTotalCount."; "."QTY:".$iQuantityTotalCount;
			
			//removed by Mike, 20200902
			//$sDateToday = date("Y-m-d");
			//update the file location accordingly
			//edited by Mike, 20200524
			//$file = "D:\Usbong\MOSC\Forms\Information Desk\output\cashier\medicineAsterisk".$sDateToday.".txt";
			$file = $fileBasePath."medicineAsterisk".$sDateToday.".txt";
			file_put_contents($file, $outputReportMedicineAsterisk, LOCK_EX);
*/			
			$decodedJSONFile = json_decode($outputReportMedicineAsterisk);					
			$decodedJSONFileArray[14][1] = $decodedJSONFile[0];
			
//removed by Mike, 20210915						
//			echo $decodedJSONFileArray[14][1]->iFeeTotalCount;
		}
		else {
/* //removed by Mike, 20210915					
			echo "There are no Medicine item (Asterisk), i.e. Glucosamine Sulphate and Calcium with Vitamin D,  transactions for the day.";
*/
		}				
	}		
	// show an error if there is an issue with the database query
	else
	{
			echo "Error: " . $mysqli->error;
	}																

/* //removed by Mike, 20210915			
	//added by Mike, 20200708
	echo "<br/>";
*/	

	//added by Mike, 20200709	
	$responses = [];

	//edited by Mike, 20251201
	//if ($selectedNonMedicineResultArray = $mysqli->query("select t1.item_name, t2.transaction_id, t2.fee, t2.fee_quantity, t2.notes from item as t1 left join transaction as t2 on t1.item_id = t2.item_id where t1.item_type_id=2 and t1.item_id!=0 and t2.transaction_date='".$sDateTodayTransactionFormat."' and t2.notes like '%PAID' and t2.transaction_quantity='0'"))

	//edited by Mike, 20251202	
	//includes when ACK+ used to add the PAS official receipt 
	if ($selectedNonMedicineResultArray = $mysqli->query("select transaction_id, pas_fee, fee_quantity, notes, patient_id from transaction where transaction_date='".$sDateTodayTransactionFormat."' and notes like '%PAID%' and transaction_quantity='0'"))	
	{
/* //removed by Mike, 20210915				
		//added by Mike, 20200524
		echo "--<br />";
*/		

		if ($selectedNonMedicineResultArray->num_rows > 0) {
/* //removed by Mike, 20210915					
			//added by Mike, 20200524
			if ($selectedNonMedicineResultArray->num_rows == 1) {
				echo "VAT for Non-medicine transaction for the day.<br /><br />";
			}
			else {
				echo "VAT for Non-medicine transactions for the day.<br /><br />";
			}
*/			

//						$row = $selectedResult->fetch_array();
			//count total
			$iFeeTotalCount = 0;				
			$iQuantityTotalCount = 0;
			$bHasPrevTransactionForPASOR = false; //added by Mike, 20260218

			foreach ($selectedNonMedicineResultArray as $value) {
/*				//edited by Mike, 20250923; from 20201120
				if ($selectedNonMedicineTransactionReceiptResultArray = $mysqli->query("select t1.receipt_number from receipt as t1 left join transaction as t2 on t1.transaction_id = t2.transaction_id where t2.transaction_id='".$value['transaction_id']."'"))
				{
*/
				
				//edited by Mike, 20251201
				//if ($selectedNonMedicineTransactionReceiptResultArray = $mysqli->query("select t1.receipt_number, t1.receipt_type_id from receipt as t1 left join transaction as t2 on t1.transaction_id = t2.transaction_id where t2.transaction_id='".$value['transaction_id']."'"))
					
				//identify non-medicine item transaction if with VAT
				//edited by Mike, 20260218
				//if ($selectedNonMedicineTransactionReceiptResultArray = $mysqli->query("select t1.receipt_number, t1.receipt_type_id from receipt as t1 left join transaction as t2 on t1.transaction_id = t2.transaction_id where t2.transaction_id='".$value['transaction_id']."' and t1.receipt_type_id='2'"))
				if ($selectedNonMedicineTransactionReceiptResultArray = $mysqli->query("select t1.receipt_number, t1.receipt_type_id from receipt as t1 left join transaction as t2 on t1.transaction_id = t2.transaction_id where t2.transaction_id='".$value['transaction_id']."' and t1.receipt_type_id='2' and t2.pas_fee!='0'"))					
				{
					
					//echo $value['item_name']."<br/>";
					//echo "dito".$value['transaction_id']."<br/>";

					$row = $selectedNonMedicineTransactionReceiptResultArray->fetch_assoc();

/*
					echo ">>>>".$value['transaction_id']."<br/>";

					echo ">>>>".$row['receipt_type_id']."<br/>";
					echo ">>>>".$row['receipt_number']."<br/>";
					echo ">>>>".$selectedNonMedicineTransactionReceiptResultArray->num_rows."<br/>";
*/
					//edited by Mike, 20250924; from 20250923
					//if ($selectedNonMedicineTransactionReceiptResultArray->num_rows > 0) {						
					//if (($selectedNonMedicineTransactionReceiptResultArray->num_rows > 0) and ($row['receipt_number']!=="0") and ($row['receipt_type_id']==="2")){
					
					if (($selectedNonMedicineTransactionReceiptResultArray->num_rows > 0) and ($row['receipt_number']!=="0") and ($row['receipt_type_id']==="2")){
	
/*						
					echo $value['item_name'];
					echo ">>>>dito".$value['transaction_id']."<br/>";
*/						
					//echo ">>>>dito".$value['transaction_id']."<br/>";

						//echo ">>>>DITO!";
						
						//edited by Mike, 20201223
						if (strpos($value['notes'],"DISCOUNTED")!==false) {
							//TODO: -reverify: this
							
							//edited by Mike, 20251201; from 20210301							
							//$iFeeTotalCount = $iFeeTotalCount + ($value['fee'] - ($value['fee']/(1 + 0.12)));
							$iFeeTotalCount = $iFeeTotalCount + ($value['pas_fee'] - ($value['pas_fee']/(1 + 0.12)));							
							
							$iQuantityTotalCount = $iQuantityTotalCount + $value['fee_quantity'];							
						}
						else if ((strpos($value['notes'],"SC")!==false) or (strpos($value['notes'],"PWD")!==false)) {
						}
						else {

//added by Mike, 20210116
//note: if PAS OR# not yet added to KMS after transaction, add by hand 12% to all non-med items 
//ECHO $iFeeTotalCount."<BR/>";

							//edited by Mike, 20251201
							//$iFeeTotalCount = $iFeeTotalCount + ($value['fee'] - ($value['fee']/(1 + 0.12)));
							$iFeeTotalCount = $iFeeTotalCount + ($value['pas_fee'] - ($value['pas_fee']/(1 + 0.12)));

							//TODO: -update: if $value['fee_quantity']==0 due to "PAID; TRANSACTION 12/01/2025" in notes; must find the transaction of the patient with the non-med items (id not 0) and then add their fee quantities;
/*
							if ($iQuantityTotalCount==0) {
								$iQuantityTotalCount=1;
							}
*/
							if ($value['fee_quantity']==0) {
								
								//echo $sDateTodayTransactionFormat;
								
								if ($selectedNonMedItemsResultArray = $mysqli->query("select fee_quantity from transaction where transaction_date='".$sDateTodayTransactionFormat."' and patient_id='".$value['patient_id']."' and fee_quantity!='0'"))	
								{
									$rowNonMedItems = $selectedNonMedItemsResultArray->fetch_assoc();
									
									//echo ">>>".$selectedNonMedItemsResultArray->num_rows."<br/>";

									//edited by Mike, 20260218
									if ($selectedNonMedItemsResultArray->num_rows > 0) {
										
										$iQuantityTotalCount = $iQuantityTotalCount + $rowNonMedItems['fee_quantity'];
										
										//echo $rowNonMedItems['fee_quantity']."<br/>";
									}
									//edited by Mike, 20260218
									else {
										//example: PAS OR added at a later date
										if ($selectedNonMedItemsResultArray = $mysqli->query("select transaction_id from transaction where transaction_date='".$sDateTodayTransactionFormat."' and patient_id='".$value['patient_id']."' and fee_quantity='0' and notes Like '%TRANSACTION%'"))	{
											//echo "DITO!!";
										
											$iQuantityTotalCount = $iQuantityTotalCount + 1;
											$bHasPrevTransactionForPASOR=true;
										}
									}
								}
							}							
							else {
								//echo $value['transaction_id']."<br/>";
								
								//edited by Mike, 20260218
								$iQuantityTotalCount = $iQuantityTotalCount + $value['fee_quantity'];
							}

							
						
/*	//removed by Mike, 20210104
						echo $value['item_name'];
						echo "dito".$value['transaction_id']."<br/>";
*/
							//Note: fee_quantity can be 6, albeit in cash register, it is 1
							//This is due to several non-med items are combined into 1 transaction in Cash Register
							//TO-DO: -update: this
	//echo "fee_quantity: ".$value['fee_quantity'];

							//added by Mike, 20200812
							//Reference: https://www.php.net/number_format;
							//last accessed: 20200812
							//Rounding Rules
							//input: 60.00000000000006
							//output: 60.00
							//input: 60.005
							//output: 60.01
							//input: 60.004
							//output: 60.00
							$iFeeTotalCount = floatval(number_format($iFeeTotalCount, 2, '.', ''));
							
	/*						//removed by Mike, 20200708
							$iFeeTotalCount = $iFeeTotalCount + ($value['fee']/(1 + 0.12));
							$iQuantityTotalCount = $iQuantityTotalCount + $value['fee_quantity'];
*/
						}
					}
					//removed by Mike, 20200708
/*					else {
						$iFeeTotalCount = $iFeeTotalCount + $value['fee'];
						$iQuantityTotalCount = $iQuantityTotalCount + $value['fee_quantity'];
					}
*/					
				}
				// show an error if there is an issue with the database query
				else
				{
						echo "Error: " . $mysqli->error;
				}																
				
/*
//				if (strpos($value['item_name'], "*") === false) {
					$iFeeTotalCount = $iFeeTotalCount + $value['fee'];
					$iQuantityTotalCount = $iQuantityTotalCount + $value['fee_quantity'];
//				}					
*/
			}

			//write as .txt file
			$jsonResponse = array(
					"iFeeTotalCount" => $iFeeTotalCount,
					"iQuantityTotalCount" => $iQuantityTotalCount,
					"iNetFeeTotalCount" => $iFeeTotalCount //$iNetFeeTotalCount //added by Mike, 20200530					
			);
			$responses[] = $jsonResponse;
			
			$outputReportVATForNonMedicine = json_encode($responses);

/* //removed by Mike, 20210914							
			echo $outputReportVATForNonMedicine;
							
//				$outputReportMedicine = "FEE:".$iFeeTotalCount."; "."QTY:".$iQuantityTotalCount;
			
			//removed by Mike, 20200902
			//$sDateToday = date("Y-m-d");
			//update the file location accordingly
			//edited by Mike, 20200524
			//note: \\nonMedicine due to \n is new line
			//$file = "D:\Usbong\MOSC\Forms\Information Desk\output\cashier\\nonMedicine".$sDateToday.".txt";
			$file = $fileBasePath."VATForNonMedicine".$sDateToday.".txt";
			file_put_contents($file, $outputReportVATForNonMedicine, LOCK_EX);
*/			
			$decodedJSONFile = json_decode($outputReportVATForNonMedicine);					
			$decodedJSONFileArray[15][1] = $decodedJSONFile[0];
	
//removed by Mike, 20210915				
//			echo $decodedJSONFileArray[15][1]->iFeeTotalCount;
		}
		else {
/* //removed by Mike, 20210915					
			echo "There are no VAT for Non-medicine item transactions for the day.";
*/
		}
	}		
	// show an error if there is an issue with the database query
	else
	{
			echo "Error: " . $mysqli->error;
	}																

/* //removed by Mike, 20210915		
	//added by Mike, 20200819
	//Minorset
	echo "<br />";
*/	

	$responses = [];

/* //removed by Mike, 20210915		
	//added by Mike, 20200524
	echo "--<br />";
*/

	//edited by Mike, 20200825
	if ($iMinorsetQuantityTotalCount == 0) {
/* //removed by Mike, 20210915		
		echo "There are no Minorset transactions for the day.<br /><br />";
*/
	}
	else {
/* //removed by Mike, 20210915				
		if ($iMinorsetQuantityTotalCount == 1) {
			echo "Minorset transaction for the day.<br /><br />";
		}
		else {
			echo "Minorset transactions for the day.<br /><br />";
		}
*/		
		$iMinorsetFeeTotalCount = $iMinorsetQuantityTotalCount*500;
		//write as .txt file
		$jsonResponse = array(
				"iFeeTotalCount" => $iMinorsetFeeTotalCount,
				"iQuantityTotalCount" => $iMinorsetQuantityTotalCount,
				"iNetFeeTotalCount" => $iMinorsetFeeTotalCount
		);
		$responses[] = $jsonResponse;
		
		$outputReportMinorset = json_encode($responses);
		
/*	//removed by Mike, 20210914		
		echo $outputReportMinorset;
		//removed by Mike, 20200902
		//$sDateToday = date("Y-m-d");
		//update the file location accordingly
		//edited by Mike, 20200524
		//note: \\nonMedicine due to \n is new line
		//$file = "D:\Usbong\MOSC\Forms\Information Desk\output\cashier\\nonMedicine".$sDateToday.".txt";
		$file = $fileBasePath."Minorset".$sDateToday.".txt";
		file_put_contents($file, $outputReportMinorset, LOCK_EX);				
*/
		$decodedJSONFile = json_decode($outputReportMinorset);					
		//edited by Mike, 20210916
		$decodedJSONFileArray[6][1] = $decodedJSONFile[0];

//removed by Mike, 20210915					
//		echo $decodedJSONFileArray[16][1]->iFeeTotalCount;	
	}
	//echo $outputReportMinorset;
	
	//close database connection
	$mysqli->close();


//------------------------------------------------
	
	//added by Mike, 20201021
	$pfTotal = 0;
	
//	$decodedJSONFileArray[0]
	
//edited by Mike, 20201018
//file_put_contents($file, $outputReportMedicalDoctor, LOCK_EX);				
//$output = file_get_contents($file);
//echo $output;
/*
	if (file_exists($file)) {
		$inputJSONFile = file_get_contents($file);
		echo $inputJSONFile;
		
		$decodedJSONFile = json_decode($inputJSONFile);
				
		foreach($decodedJSONFile as $key=>$value){
			//print_r($value);							
			echo $value->iFeeTotalCount;			
		}
	}
*/
	//TO-DO: -update: this
	$iDexaQuantityTotalCount=0;
	$iPrivateQuantityTotalCount=0;
	$iNoChargeQuantityTotalCount=0;
	
	$iCount=0;
	while ($iCount<$decodedJSONFileArrayMaxIndex) {

/*	//removed by Mike, 20210914
		//$file = $fileBasePath."SYSON,PEDRO".$sDateToday.".txt";
		$file = $fileBasePath.$decodedJSONFileArray[$iCount][0].$sDateToday.".txt";
		if (file_exists($file)) {
			$inputJSONFile = file_get_contents($file);
//			echo $inputJSONFile;
			
			//note: output is an array container with 1 value, i.e. JSON string 
			$decodedJSONFile = json_decode($inputJSONFile);		
//			echo $decodedJSONFile[0]->iFeeTotalCount;
			$decodedJSONFileArray[$iCount][1] = $decodedJSONFile[0];
//			echo $decodedJSONFileArray[$iCount][1]->iFeeTotalCount;
			//added by Mike, 20201019
			if (isset($decodedJSONFileArray[$iCount][1]->iDexaQuantityTotalCount)) {
				$iDexaQuantityTotalCount=$iDexaQuantityTotalCount+$decodedJSONFileArray[$iCount][1]->iDexaQuantityTotalCount;
			}
			if (isset($decodedJSONFileArray[$iCount][1]->iPrivateQuantityTotalCount)) {
				$iPrivateQuantityTotalCount=$iPrivateQuantityTotalCount+$decodedJSONFileArray[$iCount][1]->iPrivateQuantityTotalCount;
			}
			if (isset($decodedJSONFileArray[$iCount][1]->iNoChargeQuantityTotalCount)) {
				$iNoChargeQuantityTotalCount=$iNoChargeQuantityTotalCount+$decodedJSONFileArray[$iCount][1]->iNoChargeQuantityTotalCount;
			}			
		}
*/		
		$iCount++;
	}

/*
	$file = $fileBasePath."SYSON,PEDRO".$sDateToday.".txt";
	if (file_exists($file)) {
		$inputJSONFile = file_get_contents($file);
		echo $inputJSONFile;
		
		//note: output is an array container with 1 value, i.e. JSON string 
		$decodedJSONFileSysonPedro = json_decode($inputJSONFile);		
		echo $decodedJSONFileSysonPedro[0]->iFeeTotalCount;
		$decodedJSONFileArray[0] = $decodedJSONFileSysonPedro[0];
		echo $decodedJSONFileArray[0]->iFeeTotalCount;
	}
*/

	//TO-DO: -add: the rest
	//TO-DO: -add: count in left portion

//------------------------------------------------
	//removed by Mike, 20210915
//	echo "<br/>";
	echo "<table>";
				
	//TO-DO: -add: auto-identify and update date format to use YYYY-MM-DD
	
	echo '<tr class="row">';

	ini_set('auto_detect_line_endings', true);

	//echo ">>>>>> ".$filename;
	
	//added by Mike, 20200523
	if (!file_exists($filename)) {
		//add the day of the week
		//edited by Mike, 20200726
		//$sDateToday = (new DateTime())->format('Y-m-d, l');
		$sDateToday = Date('Y-m-d, l');

		echo $filename;

		echo "There are no transactions for the day, ".$sDateToday.".";
	}
	else {
		//Reference: https://stackoverflow.com/questions/9139202/how-to-parse-a-csv-file-using-php;
		//answer by: thenetimp, 20120204T0730
		//edited by: thenetimp, 20170823T1704

		$iRowCount = -1; //we later add 1 to make start value zero (0)
		//if (($handle = fopen("test.csv", "r")) !== FALSE) {
		if (($handle = fopen($filename, "r")) !== FALSE) {
		  while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
			$num = count($data) -1; //we add -1 for the computer to not include the excess cell due to the ending \n
		//    echo "<p> $num fields in line $row: <br /></p>\n";
			$iRowCount++;
			for ($iColumnCount=0; $iColumnCount <= $num; $iColumnCount++) {
		//        echo $data[$c] . "<br />\n";
				//edited by Mike, 20200725
				//echo "<td class='column'>".utf8_encode($data[$iColumnCount])."</td>";
				
				//added by Mike, 20200726
				//$cellValue = $data[$iColumnCount];	
				$cellValue = utf8_encode($data[$iColumnCount]);
								
				//$cellValue = utf8_encode($cellValue);
				//$cellValue = mysql_real_escape_string($data[$iColumnCount]);
				
				//added by Mike, 20200811
				//$cellValue = str_replace("�","'",$cellValue); //$data[$iColumnCount]); //$cellValue);
	
				//$cellValue = htmlspecialchars($cellValue, ENT_QUOTES); // Converts double and single quotes

				//added by Mike, 20201018
				$iCount=0;
				while ($iCount<$decodedJSONFileArrayMaxIndex) {
/* //removed by Mike, 20210915
					//$file = $fileBasePath."SYSON,PEDRO".$sDateToday.".txt";
					$file = $fileBasePath.$decodedJSONFileArray[$iCount][0].$sDateToday.".txt";										
					if (file_exists($file)) {						
						$inputJSONFile = file_get_contents($file);
*/
					//added by Mike, 20210915
					if (isset($decodedJSONFileArray[$iCount][1])) {
//						echo "iCount: ".$iCount."<br/>";
						
						//PF Column
						if (($iRowCount==(2+$iCount)) and ($iColumnCount==2)) {
							$cellValue = $decodedJSONFileArray[$iCount][1]->iFeeTotalCount;
							
							//added by Mike, 20201021
							$pfTotal=$pfTotal+$cellValue;
						}
						//Count Column
						else if (($iRowCount==(2+$iCount)) and ($iColumnCount==3)) {
							$cellValue = $decodedJSONFileArray[$iCount][1]->iQuantityTotalCount;
						}
						//MSOC NET PF Column
						else if (($iRowCount==(2+$iCount)) and ($iColumnCount==4)) {
							$cellValue = $decodedJSONFileArray[$iCount][1]->iNetFeeTotalCount;
						}
					}

					$iCount++;
				}

				if (isset($decodedJSONFileArray[1][0])) { //X-RAY
					//PF Column
					if (($iRowCount==12) and ($iColumnCount==0)) {
						//edited by Mike, 20210915
						if (isset($decodedJSONFileArray[1][1])) {
							$cellValue = $decodedJSONFileArray[1][1]->iQuantityTotalCount;
						}
					}
				}

				if (isset($decodedJSONFileArray[4][0])) { //LAB
					//PF Column
					if (($iRowCount==14) and ($iColumnCount==0)) {
						//edited by Mike, 20210915
						if (isset($decodedJSONFileArray[4][1])) {
							$cellValue = $decodedJSONFileArray[4][1]->iQuantityTotalCount;
						}
					}
				}

/* //removed by Mike, 20210915; TO-DO: -add: this
				//NC/NO CHARGE/GRATIS COUNT
				if (($iRowCount==14) and ($iColumnCount==2)) {
					$cellValue = $iNoChargeQuantityTotalCount;
				}
				//DEXA COUNT
				if (($iRowCount==15) and ($iColumnCount==0)) {
					$cellValue = $iDexaQuantityTotalCount;
				}
				//PRIVATE COUNT
				if (($iRowCount==16) and ($iColumnCount==0)) {
					$cellValue = $iPrivateQuantityTotalCount;
				}
*/				
				//added by Mike, 20210915
				if (($iRowCount==18) and ($iColumnCount==2)) {
					$cellValue = $pfTotal;
				}

				//added by Mike, 20260218
				if ($bHasPrevTransactionForPASOR) {
					if (($iRowCount==17) and ($iColumnCount==5)) {
						$cellValue = "INCLUDES PREV TRANS";
					}
				}
				
				
/*				
				if (isset($decodedJSONFileSysonPedro)) {
					//PF Column
					if (($iRowCount==2) and ($iColumnCount==6)) {
						$cellValue = $decodedJSONFileSysonPedro[0]->iFeeTotalCount;
					}
					//Count Column
					else if (($iRowCount==2) and ($iColumnCount==7)) {
						$cellValue = $decodedJSONFileSysonPedro[0]->iQuantityTotalCount;
					}
					//MSOC NET PF Column
					else if (($iRowCount==2) and ($iColumnCount==8)) {
						$cellValue = $decodedJSONFileSysonPedro[0]->iNetFeeTotalCount;
					}
				}
				if (isset($decodedJSONFileSysonPeter)) {
					//PF Column
					if (($iRowCount==15) and ($iColumnCount==6)) {
						$cellValue = $decodedJSONFileSysonPeter[0]->iFeeTotalCount;
					}
					//Count Column
					else if (($iRowCount==15) and ($iColumnCount==7)) {
						$cellValue = $decodedJSONFileSysonPeter[0]->iQuantityTotalCount;
					}
					//MSOC NET PF Column
					else if (($iRowCount==15) and ($iColumnCount==8)) {
						$cellValue = $decodedJSONFileSysonPeter[0]->iNetFeeTotalCount;
					}
				}
				if (isset($decodedJSONFileRejusoChastity)) {
					//PF Column
					if (($iRowCount==9) and ($iColumnCount==6)) {
						$cellValue = $decodedJSONFileRejusoChastity[0]->iFeeTotalCount;
					}
					//Count Column
					else if (($iRowCount==9) and ($iColumnCount==7)) {
						$cellValue = $decodedJSONFileRejusoChastity[0]->iQuantityTotalCount;
					}
					//MSOC NET PF Column
					else if (($iRowCount==9) and ($iColumnCount==8)) {
						$cellValue = $decodedJSONFileRejusoChastity[0]->iNetFeeTotalCount;
					}
				}
				if (isset($decodedJSONFileXRay)) {
					//PF Column
					if (($iRowCount==3) and ($iColumnCount==6)) {
						$cellValue = $decodedJSONFileXRay[0]->iFeeTotalCount;
					}
					//Count Column
					else if (($iRowCount==3) and ($iColumnCount==7)) {
						$cellValue = $decodedJSONFileXRay[0]->iQuantityTotalCount;
					}
					//MSOC NET PF Column
					else if (($iRowCount==3) and ($iColumnCount==8)) {
						$cellValue = $decodedJSONFileXRay[0]->iNetFeeTotalCount;
					}
				}
				if (isset($decodedJSONFileMedicine)) {
					//PF Column
					if (($iRowCount==4) and ($iColumnCount==6)) {
						$cellValue = $decodedJSONFileMedicine[0]->iFeeTotalCount;
					}
					//Count Column
					else if (($iRowCount==4) and ($iColumnCount==7)) {
						$cellValue = $decodedJSONFileMedicine[0]->iQuantityTotalCount;
					}
					//MSOC NET PF Column
					else if (($iRowCount==4) and ($iColumnCount==8)) {
						$cellValue = $decodedJSONFileMedicine[0]->iNetFeeTotalCount;
					}
				}
				if (isset($decodedJSONFileNonMedicine)) {
					//PF Column
					if (($iRowCount==5) and ($iColumnCount==6)) {
						$cellValue = $decodedJSONFileNonMedicine[0]->iFeeTotalCount;
					}
					//Count Column
					else if (($iRowCount==5) and ($iColumnCount==7)) {
						$cellValue = $decodedJSONFileNonMedicine[0]->iQuantityTotalCount;
					}
					//MSOC NET PF Column
					else if (($iRowCount==5) and ($iColumnCount==8)) {
						$cellValue = $decodedJSONFileNonMedicine[0]->iNetFeeTotalCount;
					}
				}
				if (isset($decodedJSONFileLab)) {
					//PF Column
					if (($iRowCount==6) and ($iColumnCount==6)) {
						$cellValue = $decodedJSONFileLab[0]->iFeeTotalCount;
					}
					//Count Column
					else if (($iRowCount==6) and ($iColumnCount==7)) {
						$cellValue = $decodedJSONFileLab[0]->iQuantityTotalCount;
					}
					//MSOC NET PF Column
					else if (($iRowCount==6) and ($iColumnCount==8)) {
						$cellValue = $decodedJSONFileLab[0]->iNetFeeTotalCount;
					}
				}
				if (isset($decodedJSONFileSSS)) {
					//PF Column
					if (($iRowCount==7) and ($iColumnCount==6)) {
						$cellValue = $decodedJSONFileSSS[0]->iFeeTotalCount;
					}
					//Count Column
					else if (($iRowCount==7) and ($iColumnCount==7)) {
						$cellValue = $decodedJSONFileSSS[0]->iQuantityTotalCount;
					}
					//MSOC NET PF Column
					else if (($iRowCount==7) and ($iColumnCount==8)) {
						$cellValue = $decodedJSONFileSSS[0]->iNetFeeTotalCount;
					}
				}
				if (isset($decodedJSONFileMinor)) {
					//PF Column
					if (($iRowCount==7) and ($iColumnCount==6)) {
						$cellValue = $decodedJSONFileMinor[0]->iFeeTotalCount;
					}
					//Count Column
					else if (($iRowCount==7) and ($iColumnCount==7)) {
						$cellValue = $decodedJSONFileMinor[0]->iQuantityTotalCount;
					}
					//MSOC NET PF Column
					else if (($iRowCount==7) and ($iColumnCount==8)) {
						$cellValue = $decodedJSONFileMinor[0]->iNetFeeTotalCount;
					}
				}
				if (isset($decodedJSONFilePhotocopy)) {
					//PF Column
					if (($iRowCount==8) and ($iColumnCount==6)) {
						$cellValue = $decodedJSONFilePhotocopy[0]->iFeeTotalCount;
					}
					//Count Column
					else if (($iRowCount==8) and ($iColumnCount==7)) {
						$cellValue = $decodedJSONFilePhotocopy[0]->iQuantityTotalCount;
					}
					//MSOC NET PF Column
					else if (($iRowCount==8) and ($iColumnCount==8)) {
						$cellValue = $decodedJSONFilePhotocopy[0]->iNetFeeTotalCount;
					}
				}
				if (isset($decodedJSONFileGlucosamine)) {
					//PF Column
					if (($iRowCount==9) and ($iColumnCount==6)) {
						$cellValue = $decodedJSONFileGlucosamine[0]->iFeeTotalCount;
					}
					//Count Column
					else if (($iRowCount==9) and ($iColumnCount==7)) {
						$cellValue = $decodedJSONFileGlucosamine[0]->iQuantityTotalCount;
					}
					//MSOC NET PF Column
					else if (($iRowCount==9) and ($iColumnCount==8)) {
						$cellValue = $decodedJSONFileGlucosamine[0]->iNetFeeTotalCount;
					}
				}
				if (isset($decodedJSONFileVAT)) {
					//PF Column
					if (($iRowCount==10) and ($iColumnCount==6)) {
						$cellValue = $decodedJSONFileVAT[0]->iFeeTotalCount;
					}
					//Count Column
					else if (($iRowCount==10) and ($iColumnCount==7)) {
						$cellValue = $decodedJSONFileVAT[0]->iQuantityTotalCount;
					}
					//MSOC NET PF Column
					else if (($iRowCount==10) and ($iColumnCount==8)) {
						$cellValue = $decodedJSONFileVAT[0]->iNetFeeTotalCount;
					}
				}
*/				
				//TO-DO: -add: the rest
				//TO-DO: -update: to use array container and index

				//added by Mike, 20210914
				if ($iRowCount==0) {
					//PETSA
					if ($iColumnCount==0) {
						$cellValue=$sDateToday;
						echo "<td class='column'><b>PETSA</b></td>";
						echo "<td class='column'>".$cellValue."</td>";
						echo "<td class='column'>".Date('l')."</td>";
					}
				}
				else if (($iRowCount==1)) {// and ($iColumnCount==0)) {
					//edited by Mike, 20200807
//					if (($iColumnCount!=4) and ($iColumnCount!=5) and ($iColumnCount!=9)) {
					//edited by Mike, 20210914
//					if (($iColumnCount!=1) and ($iColumnCount!=5) and ($iColumnCount<9)) {
					//edited by Mike, 20260824
					//if (($iColumnCount>=2) and ($iColumnCount<=4)) {
					if (($iColumnCount>=2) and ($iColumnCount<=6)) {

//						echo $cellValue;
						if (strpos($cellValue,"NET PF")!==false) {
							$cellValue = "MOSC<br/>NET PF";
						}
						else if (strpos($cellValue,"DIRECT")!==false) {
							$cellValue = "DIRECT<br/>PAYMENT";
						}

						//background color green
						echo "<td class='column' bgcolor='#00FF00'><b>".$cellValue."</b></td>";
					}
					else {
						echo "<td class='column'>".$cellValue."</td>";
					}
				}
				//added by Mike, 20260825
				else if (($iRowCount==19) and ($iColumnCount==1)) {
					if (strpos($cellValue,"DIRECT")!==false) {
						$cellValue = "DIRECT<br/>PAYMENT";
					}					
					echo "<td class='column' style='text-align:left'><b>".$cellValue."</b></td>";
				}		
				//added by Mike, 20260825
				//TOTAL
				else if (($iRowCount==18) and ($iColumnCount==2)) {
					echo "<td id='grossTotalId' class='columnTotal'>".number_format($cellValue, 2, '.', '')."</td>";
				}
				//DIRECT PAYMENT TOTAL			
				else if (($iRowCount==19) and ($iColumnCount==2)) {
					echo "<td id='directPaymentTotalId' class='columnDirectPaymentTotal'>0.00</td>";
				}	
				//GRAND TOTAL			
				else if (($iRowCount==20) and ($iColumnCount==2)) {
					echo "<td id='grandTotalId' class='columnGrandTotal'>0.00</td>";
				}					
				//edited by Mike, 20210914
				//"CASH REGISTER RECEIPT" cells; text
				else if (($iRowCount>=2) and ($iRowCount<=18) and ($iColumnCount>=1) and ($iColumnCount<=1)) {					
					echo "<td class='column' style='text-align:left'><b>".$cellValue."</b></td>";
				}
				//added by Mike, 20260824
				else if (($iRowCount>=2) and ($iRowCount<=17) and ($iColumnCount>=5) and ($iColumnCount<=5)) {					
					//echo "<td class='column' style='text-align:left'><b>".$cellValue."</b></td>";
					
					//echo "<td class='column'>"."HALLO"."</td>";
					
					echo "<td class='column'>";

					echo "<input type='text' id='directPaymentInputId".$iRowCount."' class='inputAnswer' value='' min='-99999' max='99999' oninput='processdirectPaymentInput(".$iRowCount.")' autofocus required>";

					echo "</td>";
				}				
				else if (($iRowCount>=2) and ($iRowCount<=17) and ($iColumnCount>=6) and ($iColumnCount<=6)) {					
					echo "<td id='comId".$iRowCount."' class='column' style='text-align:right'>"."0.00"."</td>";
					echo "</td>";
				}				
				else {
					//echo "<td class='column'>".utf8_encode($data[$iColumnCount])."</td>";
					//edited by Mike, 20200726
//					$cellValue = utf8_encode($data[$iColumnCount]);
					if (is_numeric($cellValue)) {
						//added by Mike, 20200812; edited by Mike, 20210914
//						if ($iColumnCount==7) { //COUNT
						if ($iColumnCount==0) { //COUNT
							//integer value
							//added by Mike, 20210914
							$cellValue=($iRowCount-1);
						}
						//added by Mike, 20210914
						else if ($iColumnCount==3) { //COUNT
						}
						//added by Mike, 20200813						
						else if ((strpos(utf8_encode($data[$iColumnCount+1]),"#")!==false)) {
							//integer value
						}						
						else {
							//add two digits after the decimal point
							//Reference: https://www.php.net/number_format;
							//last accessed: 20200812
							//input: 60
							//output: 60.00
							//Note: Rounding Rules
							//input: 60.00000000000006
							//output: 60.00
							//input: 60.005
							//output: 60.01
							//input: 60.004
							//output: 60.00
							$cellValue = number_format($cellValue, 2, '.', '');
						}																					
/* //removed by Mike, 20210914
						//edited by Mike, 20200726
						//echo "<td class='column' style='text-align:right'>".$cellValue."</td>";
						if (($iRowCount==2) and ($iColumnCount==3)) { //ACTUAL TOTAL
							echo "<td class='columnBorderBottom' style='text-align:right'>".$cellValue."</td>";
						}
						else if (($iRowCount==2) and ($iColumnCount<3)) { //ACTUAL TOTAL number value row
							echo "<td class='columnBorderBottomDotted' style='text-align:right'>".$cellValue."</td>";
						}						
						else if (($iColumnCount+1<count($data)) and ((utf8_encode($data[$iColumnCount+1]))=="TOTAL")) {
								echo "<td class='columnBorderTopBottom' style='text-align:right'>".$cellValue."</td>";
						}						
						//CASH REGISTER TOTAL
						else if (($iColumnCount-1>=0) and ((utf8_encode($data[$iColumnCount-1]))=="TOTAL")) {
								//edited by Mike, 20201021
								//echo "<td class='columnBorderTopBottom' style='text-align:right'>".$cellValue."</td>";
								echo "<td class='columnBorderTopBottom' style='text-align:right'>".$pfTotal."</td>";
						}
						else if (($iColumnCount-1>=0) and ((utf8_encode($data[$iColumnCount-1]))=="GRAND TOTAL")) {
								echo "<td class='columnBorderTopBottom' style='text-align:right'>".$cellValue."</td>";
						}
						else {							 
							echo "<td class='column' style='text-align:right'>".$cellValue."</td>";
						}
*/						

						//echo "<td class='column' style='text-align:right'>".$cellValue."</td>";
						
						//PF column
						if (($iRowCount>=2) and ($iRowCount<=17) and ($iColumnCount>=2) and ($iColumnCount<=2)) {	
							echo "<td id='pfId".$iRowCount."' class='column' style='text-align:right'>".$cellValue."</td>";
						}
						else {
							echo "<td class='column' style='text-align:right'>".$cellValue."</td>";
						}
					}
					else {
						//echo "<td class='column'><b>".$cellValue."</b></td>";

/*					//removed by Mike, 20260825					
						//added by Mike, 20200726
						if ($cellValue=="PREV TOTAL") {
							//background color green
							echo "<td class='column' bgcolor='#00FF00'><b>".$cellValue."</b></td>";
						}
						else if ($cellValue=="GRAND TOTAL") {
							//background color yellow
							echo "<td class='column' bgcolor='#FFFF00'><b>".$cellValue."</b></td>";
						}
*/
						if ($cellValue=="GRAND") {
							echo "<td class='column'></td>";
						}
						else {							
							echo "<td class='column'><b>".$cellValue."</b></td>";
						}		
					}															
				}
			}
			echo '</tr><tr class="row">';
		  }
		  echo '</tr>';
		  
		  fclose($handle);
		}
	}

?>
	</table>
	<br />
	<div>***NOTHING FOLLOWS***</div>
	<br />
	<br />
	<div class="copyright">
		<span>© <b>www.usbong.ph</b> 2011~<?php echo date("Y");?>. All rights reserved.</span>
	</div>		 
  </body>
</html>