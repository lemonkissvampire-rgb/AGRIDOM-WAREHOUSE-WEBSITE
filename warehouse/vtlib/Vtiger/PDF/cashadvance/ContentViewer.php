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


class Vtiger_PDF_CashAdvanceContentViewer extends Vtiger_PDF_ContentViewer {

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

	function numberToWords($num) {
		$ones = [
			0 => "zero", 1 => "one", 2 => "two", 3 => "three", 4 => "four",
			5 => "five", 6 => "six", 7 => "seven", 8 => "eight", 9 => "nine",
			10 => "ten", 11 => "eleven", 12 => "twelve", 13 => "thirteen",
			14 => "fourteen", 15 => "fifteen", 16 => "sixteen", 17 => "seventeen",
			18 => "eighteen", 19 => "nineteen"
		];
		$tens = [
			2 => "twenty", 3 => "thirty", 4 => "forty", 5 => "fifty",
			6 => "sixty", 7 => "seventy", 8 => "eighty", 9 => "ninety"
		];
		$scales = ["", "thousand", "million", "billion"];

		if ($num == 0) return "zero";

		// Split integer and decimal parts
		$parts = explode(".", strval($num));
		$integerPart = intval($parts[0]);
		$decimalPart = isset($parts[1]) ? intval($parts[1]) : null;

		$words = [];
		$scale = 0;

		while ($integerPart > 0) {
			$chunk = $integerPart % 1000;
			if ($chunk) {
				$chunkWords = [];
				if ($chunk > 99) {
					$chunkWords[] = $ones[intval($chunk / 100)] . " hundred";
					$chunk %= 100;
				}
				if ($chunk > 19) {
					$chunkWords[] = $tens[intval($chunk / 10)];
					if ($chunk % 10) {
						$chunkWords[] = $ones[$chunk % 10];
					}
				} elseif ($chunk > 0) {
					$chunkWords[] = $ones[$chunk];
				}
				$words[] = implode(" ", $chunkWords) . " " . $scales[$scale];
			}
			$integerPart = intval($integerPart / 1000);
			$scale++;
		}

		$result = implode(" ", array_reverse($words));

		// Handle decimal part as a whole number
		if ($decimalPart !== null) {
			$result .= " point " . $this->numberToWords($decimalPart);
		}

		return trim($result);
	}

	function displayPreLastPage($parent) {
		$pdf = $parent->getPDF();
		$parent->createPage();
		$headerFrame = $parent->getHeaderFrame();
		$recordModel = $parent->recordModel;
		$recordId = $recordModel->getId();

		global $adb;

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $parent->totalHeightHeader + 4; // Adjust this to your desired starting Y position

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'CASH ADVANCE (SUBJECT TO LIQUIDATION) REQUEST', 1, 'C', 1, 1, $startX, $startY);

		$pdf->SetFont('freeserif', '', 11);

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$pdf->MultiCell($cellWidth, $cellHeight, 'Date of Request: ' . $recordModel->get('request_date'), 1, 'L', 0, 1, $startX, $startY);

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$pdf->MultiCell($cellWidth, $cellHeight, 'Cash Advance No: ' . $recordModel->get('cashadvance_no'), 1, 'L', 0, 1, $startX, $startY);

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$sql = "SELECT ticket_no 
				FROM vtiger_troubletickets
				WHERE ticketid IN (
					SELECT relcrmid AS crmids
					FROM vtiger_crmentityrel
					WHERE crmid = ? AND relmodule = 'HelpDesk'
					UNION
					SELECT crmid AS crmids
					FROM vtiger_crmentityrel
					WHERE relcrmid = ? AND module = 'HelpDesk');";
		$params = array($recordId, $recordId);
		$result = $adb->pquery($sql, $params);

		$records = [];
		while ($row = $adb->fetch_array($result)) {
			$records[] = $row['ticket_no'];
		}

		$pdf->MultiCell($cellWidth, $cellHeight, 'Ticket No: ' . implode(", ", $records), 1, 'L', 0, 1, $startX, $startY);

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$pdf->MultiCell($cellWidth, $cellHeight, 'Employee Name: ' . strip_tags($recordModel->getDisplayValue('employee_name')), 1, 'L', 0, 1, $startX, $startY);

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$pdf->MultiCell($cellWidth, $cellHeight, 'Department: ' . $recordModel->get('cf_925'), 1, 'L', 0, 1, $startX, $startY);

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$startX = $headerFrame->x + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$pdf->MultiCell($cellWidth, $cellHeight, 'Position: ' . $recordModel->get('employee_role'), 1, 'L', 0, 1, $startX, $startY);

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$pdf->MultiCell($cellWidth, $cellHeight, 'Contact Number: ' . $recordModel->get('employee_contact_number'), 1, 'L', 0, 1, $startX, $startY);

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'PURPOSE of Cash Advance:', 1, 'L', 1, 1, $startX, $startY);

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$pdf->SetFont('freeserif', '', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('cashadvancepurposecategory'), 1, 'L', 0, 1, $startX, $startY);

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'DESCRIPTION', 1, 'L', 1, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$pdf->SetFont('freeserif', '', 11);

		$purposeDescription = $recordModel->get('purpose_description') ? $recordModel->get('purpose_description') : ' ';
		$cellWidth = $parent->totalWidth;
		$cellHeight = $pdf->getStringHeight($purposeDescription, $cellWidth);

		$pdf->MultiCell($cellWidth, $cellHeight, $purposeDescription, 1, 'L', 0, 1, $startX, $startY);

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'AMOUNT REQUESTED:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Amount in Figures: Php ' . $recordModel->getDisplayValue('money_amount'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$amountInWords = $recordModel->get('money_amount') >= 0 ? $this->numberToWords($recordModel->get('money_amount')) . ' pesos' : '';

		$pdf->MultiCell($cellWidth, $cellHeight, 'Amount in Words: ' . $amountInWords, 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Proposed Date Needed: ' . $recordModel->get('date_needed'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Proposed Date End of Activity: ' . $recordModel->get('date_end_of_activity'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'LIQUIDATION UNDERTAKING (TO BE ACCOMPLISHED BY REQUESTOR)', 1, 'L', 1, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$agreement = "I hereby certify that:\n";
		$agreement .= "The cash advance requested shall be used solely for the purpose stated above.\n";
		$agreement .= "I shall submit a complete liquidation report with official receipts and supporting documents within";
		$agreement .= " five (5) working days from the completion of the activity or receipt of funds, in accordance with";
		$agreement .= " company policy.\n";
		$agreement .= "Any unliquidated, excess, or unauthorized amount shall be immediately refunded to the Company.\n";
		$agreement .= "I understand that failure to liquidate on time may result in salary deduction, withholding of future"; 
		$agreement .= " cash advances, and/or administrative action as provided under company rules.";

		$cellWidth = $parent->totalWidth;
		$cellHeight = $pdf->getStringHeight($agreement, $cellWidth);;

		$pdf->SetFont('freeserif', '', 11);

		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, $agreement, 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, "Requestor's Signature: ", 1, 'L', 0, 1, $startX, $startY);

		if ($recordModel->get('requestor_name') > 0) {
			$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('requestor_name'));
			$userRoleName = $userRecordModel->getUserRoleName();

			if ($userRecordModel->get('esign_photo') > 0) {
				$sql = "SELECT path, storedname 
				FROM vtiger_attachments 
				WHERE attachmentsid = ?";
				$params = array($userRecordModel->get('esign_photo'));
				$result = $adb->pquery($sql, $params);

				if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
					$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

					$EsignStartX = $startX + 40;
					$EsignStartY = $startY - 2;
			
					$EsignCellWidth = 20;
					$EsignCellHeight = 10;

					$pdf->Image($esignPhotoPath, $EsignStartX, $EsignStartY, $EsignCellWidth, $EsignCellHeight);
				}
			}
		}
		else {
			$userRoleName = '';
		}

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, "Printed Name: " . strip_tags($recordModel->getDisplayValue('requestor_name')), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, "Date: " . $recordModel->get('requestor_approved_date'), 1, 'L', 0, 1, $startX, $startY);
	
		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 13;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, "RECOMMENDING APPROVAL:\n(Immediate Supervisor)", 1, 'L', 1, 1, $startX, $startY);

		$startX = $headerFrame->x + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 13;

		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, "RECOMMENDING APPROVAL:\n(Department Manager)", 1, 'L', 1, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, "Signature: ", 1, 'L', 0, 1, $startX, $startY);

		$supervisorUserRoleName = '';
		if ($recordModel->get('supervisor_name') > 0) {
			$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('supervisor_name'));
			$supervisorUserRoleName = $userRecordModel->getUserRoleName();

			if ($userRecordModel->get('esign_photo') > 0) {
				$sql = "SELECT path, storedname 
				FROM vtiger_attachments 
				WHERE attachmentsid = ?";
				$params = array($userRecordModel->get('esign_photo'));
				$result = $adb->pquery($sql, $params);

				if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
					$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

					$EsignStartX = $startX + 20;
					$EsignStartY = $startY - 2;
			
					$EsignCellWidth = 20;
					$EsignCellHeight = 10;

					$pdf->Image($esignPhotoPath, $EsignStartX, $EsignStartY, $EsignCellWidth, $EsignCellHeight);
				}
			}
		}

		$startX = $headerFrame->x + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, "Signature: ", 1, 'L', 0, 1, $startX, $startY);

		$managerUserRoleName = '';
		if ($recordModel->get('manager_name') > 0) {
			$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('manager_name'));
			$managerUserRoleName = $userRecordModel->getUserRoleName();

			if ($userRecordModel->get('esign_photo') > 0) {
				$sql = "SELECT path, storedname 
				FROM vtiger_attachments 
				WHERE attachmentsid = ?";
				$params = array($userRecordModel->get('esign_photo'));
				$result = $adb->pquery($sql, $params);

				if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
					$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

					$EsignStartX = $startX + 20;
					$EsignStartY = $startY - 2;
			
					$EsignCellWidth = 20;
					$EsignCellHeight = 10;

					$pdf->Image($esignPhotoPath, $EsignStartX, $EsignStartY, $EsignCellWidth, $EsignCellHeight);
				}
			}
		}

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, "Name: " . strip_tags($recordModel->getDisplayValue('supervisor_name')), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, "Name: " . strip_tags($recordModel->getDisplayValue('manager_name')), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, "Position: " . $supervisorUserRoleName, 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, "Position: " . $managerUserRoleName, 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, "Date: " . $recordModel->get('supervisor_approved_date'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, "Date: " . $recordModel->get('manager_approved_date'), 1, 'L', 0, 1, $startX, $startY);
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