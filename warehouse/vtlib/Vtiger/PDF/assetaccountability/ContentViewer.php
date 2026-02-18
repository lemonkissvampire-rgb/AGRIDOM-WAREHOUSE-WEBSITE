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


class Vtiger_PDF_AssetAccountabilityContentViewer extends Vtiger_PDF_ContentViewer {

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

	function displayPreLastPage($parent) {
		$pdf = $parent->getPDF();
		$parent->createPage();
		$headerFrame = $parent->getHeaderFrame();
		$recordModel = $parent->recordModel;
		$recordId = $recordModel->getId();

		global $adb;

		$footerStartY = $parent->totalHeightBeforePageNo - 120;

		// Set font
		$pdf->SetFont('freeserif', 'B', 9);

		$cellWidth = $parent->totalWidth;
		$cellHeight = 6;

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $parent->totalHeightHeader + 4; // Adjust this to your desired starting Y position

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'ASSET INFORMATION:', 1, 'L', 1, 1, $startX, $startY);

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		$pdf->SetFont('freeserif', '', 9);

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Asset Name:', 1, 'L', 1, 1, $startX, $startY);

		// Set initial X and Y positions
		$startX = $cellWidth + $startX; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = $parent->totalWidth - $cellWidth;
		$cellHeight = 6;

		$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('asset_name')), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Asset Type:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = ($parent->totalWidth - $cellWidth - $cellWidth) / 2;
		$cellHeight = 6;

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('cf_963'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Asset Number:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = ($parent->totalWidth - $cellWidth - $cellWidth) / 2;
		$cellHeight = 6;

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('asset_number'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Asset Location:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = $parent->totalWidth - $cellWidth;
		$cellHeight = 6;

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('cf_965'), 1, 'L', 0, 1, $startX, $startY);

		// Set font
		$pdf->SetFont('freeserif', 'B', 9);

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = $parent->totalWidth;
		$cellHeight = 6;

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'ISSUED BY:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		// Set font
		$pdf->SetFont('freeserif', '', 9);

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Employee Name:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = ($parent->totalWidth - $cellWidth - $cellWidth) / 2;
		$cellHeight = 6;

		$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('issued_by_employee_name')), 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Company:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = ($parent->totalWidth - $cellWidth - $cellWidth) / 2;
		$cellHeight = 6;

		$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('asset_current_company')), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Position:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = ($parent->totalWidth - $cellWidth - $cellWidth) / 2;
		$cellHeight = 6;

		if ($recordModel->get('issued_by_employee_name') > 0) {
			$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('issued_by_employee_name'));
			$userRoleName = $userRecordModel->getUserRoleName();
		}
		else {
			$userRoleName = '';
		}

		$pdf->MultiCell($cellWidth, $cellHeight, $userRoleName, 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Department:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = ($parent->totalWidth - $cellWidth - $cellWidth) / 2;
		$cellHeight = 6;

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('cf_925'), 1, 'L', 0, 1, $startX, $startY);

		// Set font
		$pdf->SetFont('freeserif', 'B', 9);

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = $parent->totalWidth;
		$cellHeight = 6;

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'ISSUED TO:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		// Set font
		$pdf->SetFont('freeserif', '', 9);

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Employee Name:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = ($parent->totalWidth - $cellWidth - $cellWidth) / 2;
		$cellHeight = 6;

		$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('issued_to_employee_name')), 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Company:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = ($parent->totalWidth - $cellWidth - $cellWidth) / 2;
		$cellHeight = 6;

		$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('asset_new_company')), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Position:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = ($parent->totalWidth - $cellWidth - $cellWidth) / 2;
		$cellHeight = 6;

		if ($recordModel->get('issued_to_employee_name') > 0) {
			$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('issued_to_employee_name'));
			$userRoleName = $userRecordModel->getUserRoleName();
		}
		else {
			$userRoleName = '';
		}

		$pdf->MultiCell($cellWidth, $cellHeight, $userRoleName, 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Department:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = ($parent->totalWidth - $cellWidth - $cellWidth) / 2;
		$cellHeight = 6;

		$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('assetaccountabilitydepartment')), 1, 'L', 0, 1, $startX, $startY);

		// Set font
		$pdf->SetFont('freeserif', 'B', 9);

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = $parent->totalWidth;
		$cellHeight = 6;

		$currElementEndY = $startY + $cellHeight + $pdf->getStringHeight($recordModel->get('asset_description'), $parent->totalWidth);
		if ($currElementEndY > $footerStartY) {
			$pdf->AddPage();
			$parent->headerViewer->display($parent);
			$parent->pagerViewer->display($parent);

			$startY = $parent->totalHeightHeader + 4;
		}

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'ASSET DESCRIPTION', 1, 'L', 1, 1, $startX, $startY);

		// Set font
		$pdf->SetFont('freeserif', 'I', 9);

		// Set initial X and Y positions
		$startX = $headerFrame->x + 35; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = $parent->totalWidth - 35;
		$cellHeight = 6;

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, '[Provide a brief description of the asset, including any relevant details such as specifications, brand, and model]:', 0, 'L', 0, 1, $startX, $startY);

		// Set font
		$pdf->SetFont('freeserif', '', 9);

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$text = $recordModel->get('asset_description');

		$cellWidth = $parent->totalWidth;
		$cellHeight = $pdf->getStringHeight($text, $cellWidth);

		$pdf->MultiCell($cellWidth, $cellHeight, $text, 1, 'L', 0, 1, $startX, $startY);

		// Set font
		$pdf->SetFont('freeserif', 'B', 9);

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = $parent->totalWidth;
		$cellHeight = 6;

		$currElementEndY = $startY + $cellHeight;
		if ($currElementEndY > $footerStartY) {
			$pdf->AddPage();
			$parent->headerViewer->display($parent);
			$parent->pagerViewer->display($parent);

			$startY = $parent->totalHeightHeader + 4;
		}

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'ASSET USAGE:', 1, 'L', 1, 1, $startX, $startY);

		// Set font
		$pdf->SetFont('freeserif', '', 9);

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		$currElementEndY = $startY + $cellHeight;
		if ($currElementEndY > $footerStartY) {
			$pdf->AddPage();
			$parent->headerViewer->display($parent);
			$parent->pagerViewer->display($parent);

			$startY = $parent->totalHeightHeader + 4;
		}

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Date of Issuance:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = $parent->totalWidth - $cellWidth;
		$cellHeight = 6;

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('asset_date_of_issuance'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		$currElementEndY = $startY + $cellHeight;
		if ($currElementEndY > $footerStartY) {
			$pdf->AddPage();
			$parent->headerViewer->display($parent);
			$parent->pagerViewer->display($parent);

			$startY = $parent->totalHeightHeader + 4;
		}

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Intended Use:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = $parent->totalWidth - $cellWidth;
		$cellHeight = 6;

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('assetaccountabilityassetintendeduse'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		$currElementEndY = $startY + $cellHeight;
		if ($currElementEndY > $footerStartY) {
			$pdf->AddPage();
			$parent->headerViewer->display($parent);
			$parent->pagerViewer->display($parent);

			$startY = $parent->totalHeightHeader + 4;
		}

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Asset Condition:', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = $parent->totalWidth - $cellWidth;
		$cellHeight = 6;

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('assetaccountabilityassetcondition'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 6;

		$text = $recordModel->get('asset_usage_guidelines');
		if ($pdf->getStringHeight($text, $parent->totalWidth - $cellWidth) > $cellHeight) {
			$cellHeight = $pdf->getStringHeight($text, $parent->totalWidth - $cellWidth);
		}

		$currElementEndY = $startY + $cellHeight;
		if ($currElementEndY > $footerStartY) {
			$pdf->AddPage();
			$parent->headerViewer->display($parent);
			$parent->pagerViewer->display($parent);

			$startY = $parent->totalHeightHeader + 4;
		}

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, "Usage Guidelines:", 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = $parent->totalWidth - $cellWidth;

		$pdf->MultiCell($cellWidth, $cellHeight, $text, 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $startY + $cellHeight; // Adjust this to your desired starting Y position

		$cellWidth = 26;
		$cellHeight = 10;

		$text = $recordModel->get('asset_maintenance_service');
		if ($pdf->getStringHeight($text, $parent->totalWidth - $cellWidth) > $cellHeight) {
			$cellHeight = $pdf->getStringHeight($text, $parent->totalWidth - $cellWidth);
		}

		$currElementEndY = $startY + $cellHeight;
		if ($currElementEndY > $footerStartY) {
			$pdf->AddPage();
			$parent->headerViewer->display($parent);
			$parent->pagerViewer->display($parent);

			$startY = $parent->totalHeightHeader + 4;
		}

		$pdf->SetFillColor(230, 228, 228);
		$pdf->MultiCell($cellWidth, $cellHeight, "Maintenance and Service:", 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = $parent->totalWidth - $cellWidth;

		$pdf->MultiCell($cellWidth, $cellHeight, $text, 1, 'L', 0, 1, $startX, $startY);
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