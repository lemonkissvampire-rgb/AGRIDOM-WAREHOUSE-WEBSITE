<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/


include_once dirname(__FILE__) . '/../viewers/ContentViewer.php';


class Vtiger_PDF_DroneLicenseRenewalContentViewer extends Vtiger_PDF_ContentViewer {

	protected $headerRowHeight = 8;
	protected $onSummaryPage   = false;

	function __construct() {

	}
	
	function initDisplay($parent) {


	}
	
	function drawCellBorder($parent, $cellHeights=False) {		
		
	}

	function display($parent) {
		$this->displayPreLastPage($parent);
		$this->displayLastPage($parent);
	}

	function ordinal($number) {
		$suffixes = ['th','st','nd','rd','th','th','th','th','th','th'];

		// Handle special cases: 11, 12, 13
		if ($number % 100 >= 11 && $number % 100 <= 13) {
			return $number . 'th';
		}

		return $number . $suffixes[$number % 10];
	}

	function displayPreLastPage($parent) {
		$module = $_GET['module'];
		$record = $_GET['record'];
		$recordModel = Vtiger_Record_Model::getInstanceById($record, $module);

		global $adb;

		$pdf = new FPDI();

		// Load the PDF
		$pageCount = $pdf->setSourceFile('layouts/v7/resources/Images/CAAP_REG_FORM_1028.pdf');

		// Import page and get its size
		$tplIdx = $pdf->importPage(1);
		$size = $pdf->getTemplateSize($tplIdx);

		// Create a page with the same size
		$pdf->AddPage('', 'Legal');

		// Now place the template
		$pdf->useTemplate($tplIdx);

		// Overlay your content
		$pdf->SetFont('freeserif', '', 10);

		$formDate = $recordModel->get('form_date');
        $formDate = date("F j, Y", strtotime($formDate));
		$pdf->Text(155, 42, $formDate);

		$applicationType = $recordModel->get('dronelicenserenewalapplicationtype');
		$pdf->Text(50, 52, $applicationType);

		$droneRpuNo = $recordModel->get('drone_rpu_no');
		$droneRpuNo = preg_replace('/^.*?-/', '', $droneRpuNo);
		$pdf->Text(155, 52, $droneRpuNo);

		$operatorName = strip_tags($recordModel->getDisplayValue('operator_name'));
		$pdf->Text(80, 63, $operatorName);

		$operatorAddress = $recordModel->get('operator_address');
		$pdf->Text(75, 67.5, $operatorAddress);

		$operatorCitizenship = $recordModel->get('dronelicenserenewaloperatorcitizenship');
		$pdf->Text(80, 72.3, $operatorCitizenship);

		$limitString = 'Partnership of Joint Enterprise Partnership of Joint Enterprise';
		$limitLength = strlen($limitString);

		$partnership = $recordModel->get('partnership_of_joint_enterprise');
		if (strlen($partnership) > $limitLength) {
			$firstPart = substr($partnership, 0, $limitLength);
			$pdf->Text(115, 76.1, $firstPart);

			$remaining = substr($partnership, $limitLength);
			$pdf->Text(115, 83, $remaining);
		} else {
			$firstPart = $partnership;
			$pdf->Text(115, 76.1, $firstPart);
		}

		$droneManufacturer = strip_tags($recordModel->getDisplayValue('drone_manufacturer'));
		$pdf->Text(90, 92, $droneManufacturer);

		$pdf->SetFont('freeserif', '', 8);

		$droneManufacturerAddress = $recordModel->get('manufacturer_address');
		$pdf->Text(90, 96, $droneManufacturerAddress);

		$droneManufacturedDate = $recordModel->get('drone_manufactured_date');
		$droneManufacturedDate = date("F j, Y", strtotime($droneManufacturedDate));
		$pdf->Text(90, 100.4, $droneManufacturedDate);

		$droneHowAcquired = $recordModel->get('dronelicenserenewalhowacquired');
		$pdf->Text(90, 104.6, $droneHowAcquired);

		$droneModel = $recordModel->get('dronelicenserenewaldronemodel');
		$pdf->Text(172, 96, $droneModel);

		$droneSerialNumber = $recordModel->get('drone_serial_number');
		$pdf->Text(172, 100.4, $droneSerialNumber);

		$droneGrossWeight = $recordModel->get('drone_gross_weight');
		$pdf->Text(172, 104.6, $droneGrossWeight);

		$pdf->SetFont('freeserif', '', 10);

		$engineManufacturer = strip_tags($recordModel->getDisplayValue('engine_manufacturer'));
		$pdf->Text(80, 146, $engineManufacturer);

		$engineType = $recordModel->getDisplayValue('dronelicenserenewalenginetype');
		$pdf->Text(80, 150.5, $engineType);

		$engineModel = $recordModel->getDisplayValue('dronelicenserenewalenginemodel');
		$pdf->Text(80, 154.8, $engineModel);

		$pdf->SetFont('freeserif', '', 8);

		$engineSerialNumber1 = $recordModel->get('engine_sn_1');
		$pdf->Text(87, 159, $engineSerialNumber1);

		$engineSerialNumber2 = $recordModel->get('engine_sn_2');
		$pdf->Text(145, 159, $engineSerialNumber2);

		$engineSerialNumber3 = $recordModel->get('engine_sn_3');
		$pdf->Text(87, 163, $engineSerialNumber3);

		$engineSerialNumber4 = $recordModel->get('engine_sn_4');
		$pdf->Text(145, 163, $engineSerialNumber4);

		$pdf->SetFont('freeserif', '', 9);

		$propellerManufacturer = strip_tags($recordModel->getDisplayValue('propeller_manufacturer'));
		$pdf->Text(92, 172, $propellerManufacturer);

		$pdf->SetFont('freeserif', '', 8);

		$propellerMain = $recordModel->get('dronelicenserenewalpropellermain');
		$pdf->Text(165, 172, $propellerMain);

		$propellerTail = $recordModel->get('dronelicenserenewalpropellertail');
		$pdf->Text(165, 176, $propellerTail);

		$pdf->SetFont('freeserif', '', 10);

		$propellerTailModel = $recordModel->get('dronelicenserenewalpropellermodel');
		$pdf->Text(55, 180, $propellerTailModel);

		$pdf->SetFont('freeserif', '', 7);

		$propellerSerialNumber1 = $recordModel->get('propeller_sn_1');
		$pdf->Text(76, 183.5, $propellerSerialNumber1);

		$propellerSerialNumber2 = $recordModel->get('propeller_sn_2');
		$pdf->Text(110.5, 183.5, $propellerSerialNumber2);

		$propellerSerialNumber3 = $recordModel->get('propeller_sn_3');
		$pdf->Text(142, 183.5, $propellerSerialNumber3);

		$propellerSerialNumber4 = $recordModel->get('propeller_sn_4');
		$pdf->Text(178.5, 183.5, $propellerSerialNumber4);

		$pdf->SetFont('freeserif', '', 8);

		$propellerMainRotor = $recordModel->get('dronelicenserenewalpropellermainrotor');
		$pdf->Text(60, 187.5, $propellerMainRotor);

		$propellerTailRotor = $recordModel->get('dronelicenserenewalpropellertailrotor');
		$pdf->Text(60, 191.5, $propellerTailRotor);

		$pdf->SetFont('freeserif', '', 9);

		$registrationFee = $recordModel->get('registration_fee');
		$pdf->Text(70, 202.5, $registrationFee);

		$registrationFeeOrNumber = $recordModel->get('registration_fee_or_number');
		$pdf->Text(128, 202.5, $registrationFeeOrNumber);

		$registrationFeeOrDate = $recordModel->get('registration_fee_or_date');
		$registrationFeeOrDate = date("F j, Y", strtotime($registrationFeeOrDate));
		$pdf->Text(173, 202.5, $registrationFeeOrDate);

		$energyTax = $recordModel->get('energy_tax');
		$pdf->Text(70, 206.5, $energyTax);

		$energyTaxOrNumber = $recordModel->get('energy_tax_or_number');
		$pdf->Text(128, 206.5, $energyTaxOrNumber);

		$energyTaxOrDate = $recordModel->get('energy_tax_or_date');
		$energyTaxOrDate = date("F j, Y", strtotime($energyTaxOrDate));
		$pdf->Text(173, 206.5, $energyTaxOrDate);

		$penaltyFee = $recordModel->get('penalty_fee');
		$pdf->Text(70, 210.5, $penaltyFee);

		$penaltyFeeOrNumber = $recordModel->get('penalty_fee_or_number');
		$pdf->Text(128, 210.5, $penaltyFeeOrNumber);

		$penaltyFeeOrDate = $recordModel->get('penalty_fee_or_date');
		$penaltyFeeOrDate = date("F j, Y", strtotime($penaltyFeeOrDate));
		$pdf->Text(173, 210.5, $penaltyFeeOrDate);

		$transferFee = $recordModel->get('transfer_fee');
		$pdf->Text(70, 214.5, $transferFee);

		$transferFeeOrNumber = $recordModel->get('transfer_fee_or_number');
		$pdf->Text(128, 214.5, $transferFeeOrNumber);

		$transferFeeOrDate = $recordModel->get('transfer_fee_or_date');
		$transferFeeOrDate = date("F j, Y", strtotime($transferFeeOrDate));
		$pdf->Text(173, 214.5, $transferFeeOrDate);

		$recordationFee = $recordModel->get('recordation_fee');
		$pdf->Text(70, 218.5, $recordationFee);

		$recordationFeeOrNumber = $recordModel->get('recordation_fee_or_number');
		$pdf->Text(128, 218.5, $recordationFeeOrNumber);

		$recordationFeeOrDate = $recordModel->get('recordation_fee_or_date');
		$recordationFeeOrDate = date("F j, Y", strtotime($recordationFeeOrDate));
		$pdf->Text(173, 218.5, $recordationFeeOrDate);

		$ownerId = $recordModel->get('owner_representative_name');
		$ownerName = strip_tags($recordModel->getDisplayValue('owner_representative_name'));
		$words = preg_split('/\s+/', trim($ownerName));
		$wordCount = count($words);

		if ($wordCount <= 2) {
			$pdf->Text(164, 236, $ownerName);
		}
		else {
			$pdf->Text(159, 236, $ownerName);
		}

		$pdf->SetFont('freeserif', '', 8);

		$ownerSignDate = $recordModel->get('owner_sign_date');
		$ownerSignDate = date("F j, Y", strtotime($ownerSignDate));
		$pdf->Text(180, 232, $ownerSignDate);

		if ($ownerId > 0) {
			$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($ownerId);
			$userRoleName = $userRecordModel->getUserRoleName();

			if ($userRecordModel->get('esign_photo') > 0) {
				$sql = "SELECT path, storedname 
				FROM vtiger_attachments 
				WHERE attachmentsid = ?";
				$params = array($userRecordModel->get('esign_photo'));
				$result = $adb->pquery($sql, $params);

				if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
					$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

					$EsignStartX = $startX;
					$EsignStartY = $startY - 12;
			
					$EsignCellWidth = 20;
					$EsignCellHeight = 10;

					$pdf->Image($esignPhotoPath, 161, 225, $EsignCellWidth, $EsignCellHeight);
				}
			}
		}

		$pdf->SetFont('freeserif', '', 10);

		$swornToDate = $recordModel->get('sworn_to_date');
		$day = (new DateTime($swornToDate))->format('j');
		$pdf->Text(81, 248.5, $this->ordinal($day));
		$month = (new DateTime($swornToDate))->format('F');
		$pdf->Text(108, 248.5, $month);
		$year = (new DateTime($swornToDate))->format('Y');
		$pdf->Text(132, 245, $year);

		$swornToPlace = $recordModel->get('dronelicenserenewalsworntoplace');
		$pdf->Text(149, 248.5, $swornToPlace);

		$pdf->SetFont('freeserif', '', 8);

		$affiantIdCardNo = $recordModel->get('affiant_id_card_no');
		$pdf->Text(70, 252, $affiantIdCardNo);
		
		$issuedAtPlace = $recordModel->get('dronelicenserenewalissuedatplace');
		$pdf->Text(110, 252, $issuedAtPlace);

		$issuedAtDate = $recordModel->get('issued_at_date');
		$issuedAtDate = date("F j, Y", strtotime($issuedAtDate));
		$pdf->Text(148, 252, $issuedAtDate);

		$pdf->SetFont('freeserif', '', 9);

		$docNo = $recordModel->get('doc_no');
		$pdf->Text(40, 272, $docNo);

		$pageNo = $recordModel->get('page_no');
		$pdf->Text(40, 276.5, $pageNo);

		$bookNo = $recordModel->get('book_no');
		$pdf->Text(40, 281, $bookNo);

		$seriesOf = $recordModel->get('series_of');
		$pdf->Text(40, 285.5, $seriesOf);

		$pdf->SetFont('freeserif', '', 18);

		$droneCondition = $recordModel->get('dronelicenserenewaldronecondition');
		if ($droneCondition == 'New') {
			$pdf->Text(14.6, 24.9, '✓');
		}
		else if ($droneCondition == 'Used') {
			$pdf->Text(14.6, 29.6, '✓');
		}
		else if ($droneCondition == 'Repaired') {
			$pdf->Text(14.6, 34.2, '✓');
		}

		$droneWingType = $recordModel->get('dronelicenserenewaldronewingtype');
		if ($droneWingType == 'Fixed Wing') {
			$pdf->Text(170.7, 21.4, '✓');
		}
		else if ($droneWingType == 'Rotary Wing') {
			$pdf->Text(170.7, 25.6, '✓');
		}
		else if ($droneWingType == 'Balloon') {
			$pdf->Text(170.7, 29.8, '✓');
		}
		else if ($droneWingType == 'Others') {
			$pdf->Text(170.7, 34, '✓');
		}

		$droneIntendedUse = $recordModel->get('dronelicenserenewalintendeduse');
		if ($droneIntendedUse == 'General Aviation') {
			$pdf->Text(90, 111.5, '✓');
		}
		else if ($droneIntendedUse == 'Commercial Air Transport') {
			$pdf->Text(90, 116.5, '✓');
		}
		else if ($droneIntendedUse == 'Aerial Works') {
			$pdf->Text(90, 121.2, '✓');
		}

        $res = $adb->pquery("SELECT dronelicenserenewal_no FROM vtiger_dronelicenserenewal WHERE dronelicenserenewalid = ?", array($record));
        $moduleSeqNo = $adb->query_result($res, 0, 'dronelicenserenewal_no');

        $fileName = 'DroneLicenseRenewal_' . $moduleSeqNo . '.pdf';

        // Output
		$pdf->Output($fileName, 'D');
	}

	function displayLastPage($parent) {
		// Add lat page to take care of footer display
		if($parent->createLastPage()) {
			$this->onSummaryPage = false;
		}
	}

	function drawStatusWaterMark($parent) {
		
	}
}