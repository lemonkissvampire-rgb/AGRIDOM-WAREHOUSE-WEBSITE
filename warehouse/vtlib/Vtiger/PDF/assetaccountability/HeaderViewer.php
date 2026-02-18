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

class Vtiger_PDF_AssetAccountabilityHeaderViewer extends Vtiger_PDF_HeaderViewer {

	function totalHeight($parent) {
		return 0;
	}
	
	function display($parent) {
		$pdf = $parent->getPDF();
		$headerFrame = $parent->getHeaderFrame();
		$recordModel = $parent->recordModel;
		$moduleModel = $parent->moduleModel;

		global $adb;

		if($this->model) {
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
			$pdf->Image($modelColumn0['logo'], $headerFrame->x, $headerFrame->y, $w, $h);
			$imageHeightInMM = 30;

			$pdf->SetFont('freeserif', 'B', 25);
			$pdf->MultiCell(160, 10, "Asset Accountability Form", 0, 'C', 0, 1, $headerFrame->x + 30, $headerFrame->y + 2);

			$pdf->SetFont('freeserif', '', 9);

			$parent->headerViewer->totalHeightHeader = $pdf->GetY();

			$startY = $parent->totalHeightBeforePageNo - 125;

			// Set font
			$pdf->SetFont('freeserif', 'B', 9);

			// Set initial X and Y positions
			$startX = $headerFrame->x; // Adjust this to your desired starting X position
			$startY = $startY + $cellHeight + 5; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth;
			$cellHeight = 6;

			// Create the Document Version Details
			$pdf->SetFillColor(205, 201, 201);
			$pdf->MultiCell($cellWidth, $cellHeight, 'ASSET SIGNATURES:', 1, 'L', 1, 1, $startX, $startY);

			// Set font
			$pdf->SetFont('freeserif', '', 9);

			// Set initial X and Y positions
			$startX = $headerFrame->x; // Adjust this to your desired starting X position
			$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 14;

			$text = "I acknowledge that I have received, read, and understood this Asset Accountability Form. I confirm that I have allowed the listed employee to temporarily use the specified asset.";

			$pdf->MultiCell($cellWidth, $cellHeight, $text, 1, 'L', 0, 1, $startX, $startY);

			// Set initial X and Y positions
			$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
			$startY = $startY; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 14;

			$text = "I confirm that the employee has been issued the equipment following company policies. I have checked its condition and approved it for temporary use.";

			$pdf->MultiCell($cellWidth, $cellHeight, $text, 1, 'L', 0, 1, $startX, $startY);

			// Set initial X and Y positions
			$startX = $headerFrame->x; // Adjust this to your desired starting X position
			$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position
			$lenderSignatureStartY = $startY;

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 18;

			$pdf->MultiCell($cellWidth, $cellHeight, '', 1, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', 'B', 9);

			$startX = $headerFrame->x; // Adjust this to your desired starting X position
			$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Date: ', 1, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', '', 9);

			$startX = $headerFrame->x + 9; // Adjust this to your desired starting X position
			$startY = $startY; // Adjust this to your desired starting Y position

			$cellWidth = ($parent->totalWidth / 2) - 9;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('issued_by_employee_sign_date'), 0, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', 'I', 9);

			// Set initial X and Y positions
			$startX = $headerFrame->x; // Adjust this to your desired starting X position
			$startY = $lenderSignatureStartY + 12; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Signature of Lender Over Printed Name', 0, 'C', 0, 1, $startX, $startY);

			$startX = $headerFrame->x + 5;
			$startY = $startY;

			// Define the underline width
			$underlineWidth = $cellWidth - 10; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$pdf->SetFont('freeserif', '', 9);

			// Set initial X and Y positions
			$startX = $headerFrame->x; // Adjust this to your desired starting X position
			$startY = $startY - 6; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('issued_by_employee_name')), 0, 'C', 0, 1, $startX, $startY);
			
			if ($recordModel->get('issued_by_employee_name') > 0) {
				$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('issued_by_employee_name'));
				$userRoleName = $userRecordModel->getUserRoleName();

				if ($userRecordModel->get('esign_photo') > 0) {
					$sql = "SELECT path, storedname 
					FROM vtiger_attachments 
					WHERE attachmentsid = ?";
					$params = array($userRecordModel->get('esign_photo'));
					$result = $adb->pquery($sql, $params);

					if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
						$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

						$EsignStartX = $startX + (($parent->totalWidth / 2) / 2);
						$EsignStartX = $EsignStartX - 10;
						$EsignStartY = $startY - 7;
				
						$EsignCellWidth = 20;
						$EsignCellHeight = 10;

						$pdf->Image($esignPhotoPath, $EsignStartX, $EsignStartY, $EsignCellWidth, $EsignCellHeight);
					}
				}
			}

			// Set initial X and Y positions
			$startX = $headerFrame->x + $cellWidth; // Adjust this to your desired starting X position
			$startY = $lenderSignatureStartY; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 18;

			$pdf->MultiCell($cellWidth, $cellHeight, '', 1, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', 'B', 9);

			$startX = $startX; // Adjust this to your desired starting X position
			$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Date: ', 1, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', '', 9);

			$startX = $startX + 9; // Adjust this to your desired starting X position
			$startY = $startY; // Adjust this to your desired starting Y position

			$cellWidth = ($parent->totalWidth / 2) - 9;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('issued_by_superior_sign_date'), 0, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', 'I', 9);

			// Set initial X and Y positions
			$startX = $startX - 9; // Adjust this to your desired starting X position
			$startY = $lenderSignatureStartY + 12; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Signature of Immediate Superior Over Printed Name', 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX + 5;
			$startY = $startY;

			// Define the underline width
			$underlineWidth = $cellWidth - 10; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$pdf->SetFont('freeserif', '', 9);

			// Set initial X and Y positions
			$startX = $startX; // Adjust this to your desired starting X position
			$startY = $startY - 6; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('issued_by_superior_name')), 0, 'C', 0, 1, $startX, $startY);

			if ($recordModel->get('issued_by_superior_name') > 0) {
				$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('issued_by_superior_name'));
				$userRoleName = $userRecordModel->getUserRoleName();

				if ($userRecordModel->get('esign_photo') > 0) {
					$sql = "SELECT path, storedname 
					FROM vtiger_attachments 
					WHERE attachmentsid = ?";
					$params = array($userRecordModel->get('esign_photo'));
					$result = $adb->pquery($sql, $params);

					if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
						$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

						$EsignStartX = $startX + (($parent->totalWidth / 2) / 2);
						$EsignStartX = $EsignStartX - 10;
						$EsignStartY = $startY - 7;
				
						$EsignCellWidth = 20;
						$EsignCellHeight = 10;

						$pdf->Image($esignPhotoPath, $EsignStartX, $EsignStartY, $EsignCellWidth, $EsignCellHeight);
					}
				}
			}

			// Set font
			$pdf->SetFont('freeserif', '', 9);

			// Set initial X and Y positions
			$startX = $headerFrame->x; // Adjust this to your desired starting X position
			$lenderSignatureStartY = $lenderSignatureStartY + 18 + 6;
			$startY = $lenderSignatureStartY; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 18;

			$text = "I acknowledge receiving and understanding this Asset Accountability Form. I will use, care for, and keep the asset safe, reporting any damage or loss immediately. I agree to return it when requested or upon leaving the company.";

			$pdf->MultiCell($cellWidth, $cellHeight, $text, 1, 'L', 0, 1, $startX, $startY);

			// Set initial X and Y positions
			$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
			$startY = $startY; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 18;

			$text = "I confirm that the equipment has been issued to the employee per company policies. The employee is responsible for its proper use and return.";

			$pdf->MultiCell($cellWidth, $cellHeight, $text, 1, 'L', 0, 1, $startX, $startY);

			// Set initial X and Y positions
			$startX = $headerFrame->x; // Adjust this to your desired starting X position
			$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position
			$lenderSignatureStartY = $startY;

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 18;

			$pdf->MultiCell($cellWidth, $cellHeight, '', 1, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', 'B', 9);

			$startX = $headerFrame->x; // Adjust this to your desired starting X position
			$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Date: ', 1, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', '', 9);

			$startX = $headerFrame->x + 9; // Adjust this to your desired starting X position
			$startY = $startY; // Adjust this to your desired starting Y position

			$cellWidth = ($parent->totalWidth / 2) - 9;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('issued_to_employee_sign_date'), 0, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', 'I', 9);

			// Set initial X and Y positions
			$startX = $headerFrame->x; // Adjust this to your desired starting X position
			$startY = $lenderSignatureStartY + 12; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Signature of Borrower Over Printed Name', 0, 'C', 0, 1, $startX, $startY);

			$startX = $headerFrame->x + 5;
			$startY = $startY;

			// Define the underline width
			$underlineWidth = $cellWidth - 10; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$pdf->SetFont('freeserif', '', 9);

			// Set initial X and Y positions
			$startX = $headerFrame->x; // Adjust this to your desired starting X position
			$startY = $startY - 6; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('issued_to_employee_name')), 0, 'C', 0, 1, $startX, $startY);

			if ($recordModel->get('issued_to_employee_name') > 0) {
				$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('issued_to_employee_name'));
				$userRoleName = $userRecordModel->getUserRoleName();

				if ($userRecordModel->get('esign_photo') > 0) {
					$sql = "SELECT path, storedname 
					FROM vtiger_attachments 
					WHERE attachmentsid = ?";
					$params = array($userRecordModel->get('esign_photo'));
					$result = $adb->pquery($sql, $params);

					if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
						$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

						$EsignStartX = $startX + (($parent->totalWidth / 2) / 2);
						$EsignStartX = $EsignStartX - 10;
						$EsignStartY = $startY - 7;
				
						$EsignCellWidth = 20;
						$EsignCellHeight = 10;

						$pdf->Image($esignPhotoPath, $EsignStartX, $EsignStartY, $EsignCellWidth, $EsignCellHeight);
					}
				}
			}
			
			// Set initial X and Y positions
			$startX = $headerFrame->x + $cellWidth; // Adjust this to your desired starting X position
			$startY = $lenderSignatureStartY; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 18;

			$pdf->MultiCell($cellWidth, $cellHeight, '', 1, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', 'B', 9);

			$startX = $startX; // Adjust this to your desired starting X position
			$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Date: ', 1, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', '', 9);

			$startX = $startX + 9; // Adjust this to your desired starting X position
			$startY = $startY; // Adjust this to your desired starting Y position

			$cellWidth = ($parent->totalWidth / 2) - 9;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('issued_to_superior_sign_date'), 0, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', 'I', 9);

			// Set initial X and Y positions
			$startX = $startX - 9; // Adjust this to your desired starting X position
			$startY = $lenderSignatureStartY + 12; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Signature of Immediate Superior Over Printed Name', 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX + 5;
			$startY = $startY;

			// Define the underline width
			$underlineWidth = $cellWidth - 10; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$pdf->SetFont('freeserif', '', 9);

			// Set initial X and Y positions
			$startX = $startX; // Adjust this to your desired starting X position
			$startY = $startY - 6; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('issued_to_superior_name')), 0, 'C', 0, 1, $startX, $startY);

			if ($recordModel->get('issued_to_superior_name') > 0) {
				$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('issued_to_superior_name'));
				$userRoleName = $userRecordModel->getUserRoleName();

				if ($userRecordModel->get('esign_photo') > 0) {
					$sql = "SELECT path, storedname 
					FROM vtiger_attachments 
					WHERE attachmentsid = ?";
					$params = array($userRecordModel->get('esign_photo'));
					$result = $adb->pquery($sql, $params);

					if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
						$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

						$EsignStartX = $startX + (($parent->totalWidth / 2) / 2);
						$EsignStartX = $EsignStartX - 10;
						$EsignStartY = $startY - 7;
				
						$EsignCellWidth = 20;
						$EsignCellHeight = 10;

						$pdf->Image($esignPhotoPath, $EsignStartX, $EsignStartY, $EsignCellWidth, $EsignCellHeight);
					}
				}
			}

			// Set initial X and Y positions
			$startX = $headerFrame->x; // Adjust this to your desired starting X position
			$lenderSignatureStartY = $lenderSignatureStartY + 18 + 6 + 5;
			$startY = $lenderSignatureStartY; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 18;

			$pdf->MultiCell($cellWidth, $cellHeight, '', 1, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', '', 9);

			$startX = $headerFrame->x + 9; // Adjust this to your desired starting X position
			$startY = $startY; // Adjust this to your desired starting Y position

			$cellWidth = ($parent->totalWidth / 2) - 9;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, '', 0, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', 'I', 9);

			// Set initial X and Y positions
			$startX = $headerFrame->x; // Adjust this to your desired starting X position
			$startY = $lenderSignatureStartY + 12; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, '', 0, 'C', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', '', 9);

			// Set initial X and Y positions
			$startX = $headerFrame->x; // Adjust this to your desired starting X position
			$startY = $startY - 6; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, '', 0, 'C', 0, 1, $startX, $startY);
			
			// Set initial X and Y positions
			$startX = $headerFrame->x + $cellWidth; // Adjust this to your desired starting X position
			$startY = $lenderSignatureStartY; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 18;

			$pdf->MultiCell($cellWidth, $cellHeight, '', 1, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', '', 9);

			$startX = $startX + 9; // Adjust this to your desired starting X position
			$startY = $startY; // Adjust this to your desired starting Y position

			$cellWidth = ($parent->totalWidth / 2) - 9;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Approved by:', 0, 'L', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', 'I', 9);

			// Set initial X and Y positions
			$startX = $startX - 9; // Adjust this to your desired starting X position
			$startY = $lenderSignatureStartY + 12; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Signature of Asset Custodian Over Printed Name', 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX + 5;
			$startY = $startY;

			// Define the underline width
			$underlineWidth = $cellWidth - 10; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$pdf->SetFont('freeserif', '', 9);

			// Set initial X and Y positions
			$startX = $startX; // Adjust this to your desired starting X position
			$startY = $startY - 6; // Adjust this to your desired starting Y position

			$cellWidth = $parent->totalWidth / 2;
			$cellHeight = 5;

			$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('approved_by')), 0, 'C', 0, 1, $startX, $startY);

			if ($recordModel->get('approved_by') > 0) {
				$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('approved_by'));
				$userRoleName = $userRecordModel->getUserRoleName();

				if ($userRecordModel->get('esign_photo') > 0) {
					$sql = "SELECT path, storedname 
					FROM vtiger_attachments 
					WHERE attachmentsid = ?";
					$params = array($userRecordModel->get('esign_photo'));
					$result = $adb->pquery($sql, $params);

					if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
						$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

						$EsignStartX = $startX + (($parent->totalWidth / 2) / 2);
						$EsignStartX = $EsignStartX - 10;
						$EsignStartY = $startY - 7;
				
						$EsignCellWidth = 20;
						$EsignCellHeight = 10;

						$pdf->Image($esignPhotoPath, $EsignStartX, $EsignStartY, $EsignCellWidth, $EsignCellHeight);
					}
				}
			}
		}	
	}
}
