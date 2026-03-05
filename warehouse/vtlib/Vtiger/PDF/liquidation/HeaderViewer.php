<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

 include_once dirname(__FILE__) . '/../viewers/HeaderViewer.php';

class Vtiger_PDF_LiquidationHeaderViewer extends Vtiger_PDF_HeaderViewer {

	function totalHeight($parent) {
		return 0;
	}
	
	function display($parent) {
		$pdf = $parent->getPDF();
		$headerFrame = $parent->getHeaderFrame();
		$recordModel = $parent->recordModel;
		$moduleModel = $parent->moduleModel;
		$recordId = $recordModel->getId();

		$pdf->SetFont('freeserif', '', 10);

		if ($this->model) {
			$headerColumnWidth = $headerFrame->w/3.0;
			
			$modelColumns = $this->model->get('columns');
			
			// Column 1
			$offsetX = 5;
			
			$modelColumn0 = $modelColumns[0];

			list($imageWidth, $imageHeight, $imageType, $imageAttr) = $parent->getimagesize(
					$modelColumn0['logo']);
			//division because of mm to px conversion
			$w = $imageWidth/3;
			if($w > 60) {
				$w=60;
			}
			$h = $imageHeight/3;
			if($h > 30) {
				$h = 30;
			}
			$pdf->Image($modelColumn0['logo'], $headerFrame->x + 10, $headerFrame->y + 3, $w, $h);

			$pdf->SetFont('freeserif', 'B');
			$contentHeight = $pdf->GetStringHeight( $modelColumn0['summary'], $headerColumnWidth);
			$pdf->MultiCell($headerColumnWidth, $contentHeight, $modelColumn0['summary'], 0, 'L', 0, 1, 
				$headerFrame->x + 10 + 57, $headerFrame->y);
			
			$pdf->SetFont('freeserif', '');
			$contentHeight = $pdf->GetStringHeight( $modelColumn0['content'], $headerColumnWidth);			
			$pdf->MultiCell($headerColumnWidth, $contentHeight, $modelColumn0['content'], 0, 'L', 0, 1, 
				$headerFrame->x + 10 + 57, $headerFrame->y + 5);
		}

		global $adb;

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$startX = $headerFrame->x;
		$startY = $pdf->GetY() + 4;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'LIQUIDATION OF EXPENSES', 1, 'C', 1, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = 35;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Personnel Name:', 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = 80;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('employee_name')), 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = 35;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Liquidation Date:', 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth - 150;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('liquidation_date'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = 35;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Residence:', 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth - 35;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('employee_address'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = 35;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Liquidation No:', 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = 50;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('liquidation_no'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = 45;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Cash Advance No:', 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth - 130;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('cashadvanceid')), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = 35;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Ticket No:', 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth - 35;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 11);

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

		$pdf->MultiCell($cellWidth, $cellHeight, implode(', ', $records), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = 35;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Department:', 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth - 35;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('cf_925'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = 35;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Category:', 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth - 35;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('cashadvancepurposecategory'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = 35;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Date Needed:', 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = 50;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('date_needed'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = 45;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Date End of Activity:', 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth - 130;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('date_end_of_activity'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, 'DESCRIPTION', 1, 'L', 1, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight;

		$purposeDescription = $recordModel->get('purpose_description');
		$cellWidth = $parent->totalWidth;
		$cellHeight = $pdf->getStringHeight($purposeDescription, $cellWidth);

		$pdf->SetFont('freeserif', '', 11);

		$pdf->MultiCell($cellWidth, $cellHeight, $purposeDescription, 1, 'L', 0, 1, $startX, $startY);

		$pdf->SetFont('freeserif', 'B', 9);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight + 6;

		$cellWidth = 20;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Date', 1, 'C', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = 20;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Invoice No', 1, 'C', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = 25;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Organization', 1, 'C', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = 25;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Address', 1, 'C', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = 25;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Particulars', 1, 'C', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = 25;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Net of VAT', 1, 'C', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = 25;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Input VAT', 1, 'C', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth - 190;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Total Amount', 1, 'C', 1, 1, $startX, $startY);

		$parent->headerViewer->totalHeightHeader = $pdf->GetY();

		$pdf->SetFont('freeserif', 'B', 11);

		$startX = $headerFrame->x;
		$startY = $parent->totalHeightBeforePageNo - 45;

		$cellWidth = 90;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Certified Expenses Incurred and Travel Completed:', 0, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x + 12;
		$startY = $startY + 10;

		$cellWidth = 40;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Prepared By:', 0, 'L', 0, 1, $startX, $startY);

		$startX = $startX + 72;
		$startY = $startY;

		$cellWidth = 40;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Reviewed By:', 0, 'L', 0, 1, $startX, $startY);

		$startX = $startX + 58;
		$startY = $startY;

		$cellWidth = 55;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Recommending Approval:', 0, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight + 10;

		// Define the underline width
		$underlineWidth = 50; // Adjust as needed

		$endX = $startX + $underlineWidth;
		$endY = $startY;

		// Draw the underline (startX + text width, same Y position)
		$pdf->Line($startX, $startY, $endX, $endY);

		$startX = $startX + 70;
		$startY = $startY;

		// Define the underline width
		$underlineWidth = 50; // Adjust as needed

		$endX = $startX + $underlineWidth;
		$endY = $startY;

		// Draw the underline (startX + text width, same Y position)
		$pdf->Line($startX, $startY, $endX, $endY);

		$startX = $startX + 70;
		$startY = $startY;

		// Define the underline width
		$underlineWidth = 50; // Adjust as needed

		$endX = $startX + $underlineWidth;
		$endY = $startY;

		// Draw the underline (startX + text width, same Y position)
		$pdf->Line($startX, $startY, $endX, $endY);

		$pdf->SetFont('freeserif', '', 10);

		$startX = $headerFrame->x;
		$startY = $startY + 1;

		$cellWidth = 50;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Signature Over Printed Name', 0, 'C', 0, 1, $startX, $startY);

		$startX = $startX + 70;
		$startY = $startY;

		$cellWidth = 50;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Signature Over Printed Name', 0, 'C', 0, 1, $startX, $startY);

		$startX = $startX + 70;
		$startY = $startY;

		$cellWidth = 50;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Signature Over Printed Name', 0, 'C', 0, 1, $startX, $startY);

		$pdf->SetFont('freeserif', '', 11);

		$startX = $headerFrame->x;
		$startY = $startY - 7;

		$cellWidth = 50;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('prepared_by_name')), 0, 'C', 0, 1, $startX, $startY);

		if ($recordModel->get('prepared_by_name') > 0) {
			$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('prepared_by_name'));
			$userRoleName = $userRecordModel->getUserRoleName();

			if ($userRecordModel->get('esign_photo') > 0) {
				$sql = "SELECT path, storedname 
				FROM vtiger_attachments 
				WHERE attachmentsid = ?";
				$params = array($userRecordModel->get('esign_photo'));
				$result = $adb->pquery($sql, $params);

				if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
					$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

					$EsignStartX = $startX + 15;
					$EsignStartY = $startY - 7;
			
					$EsignCellWidth = 20;
					$EsignCellHeight = 10;

					$pdf->Image($esignPhotoPath, $EsignStartX, $EsignStartY, $EsignCellWidth, $EsignCellHeight);
				}
			}
		}

		$startX = $startX + 70;
		$startY = $startY;

		$cellWidth = 50;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('reviewed_by_name')), 0, 'C', 0, 1, $startX, $startY);

		if ($recordModel->get('reviewed_by_name') > 0) {
			$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('reviewed_by_name'));
			$userRoleName = $userRecordModel->getUserRoleName();

			if ($userRecordModel->get('esign_photo') > 0) {
				$sql = "SELECT path, storedname 
				FROM vtiger_attachments 
				WHERE attachmentsid = ?";
				$params = array($userRecordModel->get('esign_photo'));
				$result = $adb->pquery($sql, $params);

				if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
					$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

					$EsignStartX = $startX + 15;
					$EsignStartY = $startY - 7;
			
					$EsignCellWidth = 20;
					$EsignCellHeight = 10;

					$pdf->Image($esignPhotoPath, $EsignStartX, $EsignStartY, $EsignCellWidth, $EsignCellHeight);
				}
			}
		}

		$startX = $startX + 70;
		$startY = $startY;

		$cellWidth = 50;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('recommending_by_name')), 0, 'C', 0, 1, $startX, $startY);
	
		if ($recordModel->get('recommending_by_name') > 0) {
			$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('recommending_by_name'));
			$userRoleName = $userRecordModel->getUserRoleName();

			if ($userRecordModel->get('esign_photo') > 0) {
				$sql = "SELECT path, storedname 
				FROM vtiger_attachments 
				WHERE attachmentsid = ?";
				$params = array($userRecordModel->get('esign_photo'));
				$result = $adb->pquery($sql, $params);

				if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
					$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

					$EsignStartX = $startX + 15;
					$EsignStartY = $startY - 7;
			
					$EsignCellWidth = 20;
					$EsignCellHeight = 10;

					$pdf->Image($esignPhotoPath, $EsignStartX, $EsignStartY, $EsignCellWidth, $EsignCellHeight);
				}
			}
		}

		$startX = $headerFrame->x + 75;
		$startY = $parent->totalHeightBeforePageNo - 75;

		$cellWidth = 55;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 12);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Liquidation Amount:', 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth - 130;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 12);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Php ' . $recordModel->getDisplayValue('liquidation_money_amount'), 1, 'C', 0, 1, $startX, $startY);

		$startX = $headerFrame->x + 75;
		$startY = $startY + $cellHeight;

		$cellWidth = 55;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 12);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Cash Advance Amount:', 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth - 130;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 12);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Php ' . $recordModel->getDisplayValue('cashadvance_money_amount'), 1, 'C', 0, 1, $startX, $startY);

		$startX = $headerFrame->x + 75;
		$startY = $startY + $cellHeight;

		$cellWidth = 55;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', 'B', 12);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Reimbursement Amount:', 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth - 130;
		$cellHeight = 7;

		$pdf->SetFont('freeserif', '', 12);

		$pdf->MultiCell($cellWidth, $cellHeight, 'Php ' . $recordModel->getDisplayValue('reimbursement_money_amount'), 1, 'C', 0, 1, $startX, $startY);
	}
}
