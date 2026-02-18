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


class Vtiger_PDF_RepairReceivingReportContentViewer extends Vtiger_PDF_ContentViewer {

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

		$fields = $this->contentModels;

		$pdf = $parent->getPDF();

		$parent->createPage();

		// Set font
		$pdf->SetFont('freeserif', '', 12);
		// Cell dimensions
		$cellWidth = 70; // Adjust this to your desired cell width
		$cellHeight = 7; // Adjust this to your desired cell height

		// Set initial X and Y positions
		$startX = 130; // Adjust this to your desired starting X position
		$startY = 10; // Adjust this to your desired starting Y position

		$pdf->MultiCell($cellWidth, $cellHeight, 'RRR No: ' . $fields['repairreceivingreport_no']['displayvalue'], 1, 'L', 0, 1, $startX, $startY);

		// Set font
		$pdf->SetFont('freeserif', 'B', 29);
		// Cell dimensions
		$cellWidth = 90; // Adjust this to your desired cell width
		$cellHeight = 25; // Adjust this to your desired cell height

		// Set initial X and Y positions
		$startX = 78; // Adjust this to your desired starting X position
		$startY = $pdf->GetY() + 7; // Adjust this to your desired starting Y position

		// Create the Document Type Title
		$pdf->MultiCell($cellWidth, $cellHeight, 'Repair Receiving Report', 0, 'C', 0, 1, $startX, $startY);

		// Set font
		$pdf->SetFont('freeserif', '', 12);

		// Cell dimensions
		$cellWidth = 95; // Adjust this to your desired cell width
		$cellHeight = 10; // Adjust this to your desired cell height

		// Set initial X and Y positions
		$startX = 10; // Adjust this to your desired starting X position
		$startY = 59; // Adjust this to your desired starting Y position

		if ($parent->totalHeightHeader > $startY) {
			$startY = $parent->totalHeightHeader - 3;
		}

		// Create the first cell header
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, $fields['subject']['fieldlabel'] . ': ' . $fields['subject']['displayvalue'], 0, 'L', 'M');

		// Calculate the X position for the second cell
		$secondCellX = $startX + $cellWidth;

		// Create the second cell header
		$pdf->SetXY($secondCellX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Date: ' . $fields['form_date']['displayvalue'], 0, 'L', 'M');

		// Move to the next row
		$startY += $cellHeight;

		$tableData = [
			[$fields['technician_name']['fieldlabel'] . ': ' . $fields['technician_name']['displayvalue'], $fields['incident_investigation_no']['fieldlabel'] . ': ' . $fields['incident_investigation_no']['displayvalue']],
			[$fields['asset_name']['fieldlabel'] . ': ' . $fields['asset_name']['displayvalue'], $fields['asset_number']['fieldlabel'] . ': ' . $fields['asset_number']['displayvalue']],
			[$fields['product_name']['fieldlabel'] . ': ' . $fields['asset_name']['displayvalue'], $fields['repair_date']['fieldlabel'] . ': ' . $fields['repair_date']['displayvalue']],
			[$fields['asset_assigned_to_name']['fieldlabel'] . ': ' . $fields['asset_assigned_to_name']['displayvalue'], 'Email: ' . $fields['asset_assigned_to_email_address']['displayvalue']],
			['', 'Contact No: ' . $fields['asset_assigned_to_contact_no']['displayvalue']]
		];

		// Loop through the data and create the cells
		foreach ($tableData as $rowData) {
			// Create the first cell
			$pdf->SetXY($startX, $startY);
			$pdf->Cell($cellWidth, $cellHeight, $rowData[0], 1, 'L', 'M');

			// Calculate the X position for the second cell
			$secondCellX = $startX + $cellWidth;

			// Create the second cell
			$pdf->SetXY($secondCellX, $startY);
			$pdf->Cell($cellWidth, $cellHeight, $rowData[1], 1, 'L', 'M');

			// Move to the next row
			$startY += $cellHeight;
		}

		// Create the Category cell header
		$pdf->SetFillColor(205, 201, 201);
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth * 2, $cellHeight, $fields['cf_963']['fieldlabel'], 1, 'L', 'M', 1);

		$startY += $cellHeight;

		// Create the Category cell
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth * 2, $cellHeight, $fields['cf_963']['displayvalue'], 1, 'L', 'M');

		$startY += $cellHeight;

		//Create the Required Drone Repairs Cell Header
		$pdf->SetFillColor(205, 201, 201);
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth * 2, $cellHeight, $fields['asset_repairs']['fieldlabel'], 1, 'L', 'M', 1);

		$startY += $cellHeight;

		//Create the Required Drone Repairs Cell
		$assetRepairsText = $fields['asset_repairs']['displayvalue'];
		$pdf->SetXY($startX, $startY);
		$pdf->MultiCell($cellWidth * 2, $cellHeight, $assetRepairsText, 1, 'L', 0, 1, '', '', true);

		$assetRepairsTextHeight = $pdf->getStringHeight($assetRepairsText, $cellWidth * 2);

		$startY += $assetRepairsTextHeight;

		//Create the Required Genset Repairs Cell Header
		$pdf->SetFillColor(205, 201, 201);
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth * 2, $cellHeight, $fields['description']['fieldlabel'], 1, 'L', 'M', 1);

		$startY += $cellHeight;

		//Create the Required Genset Repairs Cell
		$descriptionText = $fields['description']['displayvalue'];
		$pdf->SetXY($startX, $startY);
		$pdf->MultiCell($cellWidth * 2, $cellHeight, $descriptionText, 1, 'L', 0, 1, '', '', true);

		$descriptionTextHeight = $pdf->getStringHeight($descriptionText, $cellWidth * 2);

		$startY += $descriptionTextHeight;

		// Check if the content exceeds the available space on the current page
		if ($startY > $pdf->getPageHeight() - 50) {
			$pdf->AddPage(); // Start a new page if needed
			$startY = 20;   // Reset the Y position to the top of the new page
			$pageNo += 1;
		}

		$startY = $pdf->GetY() + 5;

		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, $fields['received_by']['fieldlabel'] . ': ' . $fields['received_by']['displayvalue'], 0, 'L', 'M');

		$secondCellX = $startX + $cellWidth;

		$pdf->SetXY($secondCellX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, $fields['submitted_by']['fieldlabel'] . ': ' . $fields['submitted_by']['displayvalue'], 0, 'L', 'M');

		$startY += 6;

		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, '(Encoder/Documentation Staff)', 0, 'L', 'M');

		$secondCellX = $startX + $cellWidth;

		$pdf->SetXY($secondCellX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, '(Asset Owner/Handler)', 0, 'L', 'M');

		$startY += 6;

		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, $fields['received_by_date']['fieldlabel'] . ': ' . $fields['received_by_date']['displayvalue'], 0, 'L', 'M');

		$secondCellX = $startX + $cellWidth;

		$pdf->SetXY($secondCellX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, $fields['submitted_by_date']['fieldlabel'] . ': ' . $fields['submitted_by_date']['displayvalue'], 0, 'L', 'M');

		// Check if the content exceeds the available space on the current page
		if ($pageNo > 1) {
			$parent->pagerViewer->display($parent);
		}
			
	}

	function displayLastPage($parent) {
		// Add last page to take care of footer display
		if($parent->createLastPage()) {
			$this->onSummaryPage = false;
		}
	}

	function drawStatusWaterMark($parent) {
		
	}
}