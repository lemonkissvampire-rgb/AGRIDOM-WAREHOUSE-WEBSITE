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


class Vtiger_PDF_TechnicalReceivingContentViewer extends Vtiger_PDF_ContentViewer {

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
		$cellWidth = 50; // Adjust this to your desired cell width
		$cellHeight = 7; // Adjust this to your desired cell height

		// Set initial X and Y positions
		$startX = 73; // Adjust this to your desired starting X position
		$startY = 10; // Adjust this to your desired starting Y position

		//Create the Document Subject Title Header
		$pdf->SetFillColor(205, 201, 201);
		$titleSpace = '                 ';
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, $titleSpace . 'Subject', 1, 'C', 'M', 1);

		$startY += $cellHeight;

		//Create the Document Subject Title Content
		$pdf->SetXY($startX, $startY);
		$pdf->MultiCell($cellWidth, $cellHeight, $fields['Title'], 1, 'C', 0, 1, '', '', true);

		// Cell dimensions
		$cellWidth = 70; // Adjust this to your desired cell width
		$cellHeight = 7; // Adjust this to your desired cell height

		// Set initial X and Y positions
		$startX = 130; // Adjust this to your desired starting X position
		$startY = 10; // Adjust this to your desired starting Y position

		// Create the Document Version Details
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Document Code: ' . $fields['Document Code'], 1, 'L', 'M');

		$startY += $cellHeight;

		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Revision No: ' . $fields['Document Revision No'], 1, 'L', 'M');

		$startY += $cellHeight;

		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Effective Date: ' . $fields['Document Effective Date'], 1, 'L', 'M');

		// Set font
		$pdf->SetFont('freeserif', 'B', 20);

		// Cell dimensions
		$cellWidth = 100; // Adjust this to your desired cell width
		$cellHeight = 25; // Adjust this to your desired cell height

		// Set initial X and Y positions
		$startX = 78; // Adjust this to your desired starting X position
		$startY = $startY + 12; // Adjust this to your desired starting Y position

		// Create the Document Type Title
		$pdf->SetXY($startX, $startY);
		$pdf->MultiCell($cellWidth, $cellHeight, "DRONE REPAIR RECEIVING\nINSPECTION FORM", 0, 'C', 'M');

		// Set font
		$pdf->SetFont('freeserif', '', 12);

		// Cell dimensions
		$cellWidth = 95; // Adjust this to your desired cell width
		$cellHeight = 10; // Adjust this to your desired cell height

		// Sample data for the cells in a multidimensional array
		$tableData = [
			['Technician Name: ' . $fields['Technician Name'], 'RC Serial No: ' . $fields['RC Serial No']],
			['Incident Investigation No: ' . $fields['Incident Investigation No'], 'RC Battery SN: ' . $fields['RC Battery Serial No']],
			['Drone Model Name: ' . $fields['Drone Model Name'], 'Genset Model Name: ' . $fields['Genset Model Name']],
			['Drone Serial No: ' . $fields['Drone Serial No'], 'Genset Serial No: ' . $fields['Genset Serial No']],
			['Date of Repair: ' . $fields['Date of Repair'], ' '],
			['ASC Pilot Name: ' . $fields['ASC Pilot Name'], 'Email: ' . $fields['ASC Pilot Email Address']],
			[' ', 'Contact No: ' . $fields['ASC Pilot Contact No']],
			['Client Pilot Name: ' . $fields['Client/Sub-Con Pilot Name'], 'Email: ' . $fields['Client/Sub-Con Pilot Email Address']],
			[' ', 'Contact No: ' . $fields['Client/Sub-Con Pilot Contact No']],
			// Add more rows as needed
		];

		// Set initial X and Y positions
		$startX = 10; // Adjust this to your desired starting X position
		$startY = 59; // Adjust this to your desired starting Y position

		if ($parent->totalHeightHeader > $startY) {
			$startY = $parent->totalHeightHeader - 3;
		}

		// Create the first cell header
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Series No: ' . $fields['Technical Receiving No'], 0, 'L', 'M');

		// Calculate the X position for the second cell
		$secondCellX = $startX + $cellWidth;

		// Create the second cell header
		$pdf->SetXY($secondCellX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Date: ' . $fields['Form Date'], 0, 'L', 'M');

		// Move to the next row
		$startY += $cellHeight;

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
		$pdf->Cell($cellWidth * 2, $cellHeight, 'Category', 1, 'L', 'M', 1);

		$startY += $cellHeight;

		// Create the Category cell
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth * 2, $cellHeight, $fields['Category'], 1, 'L', 'M');

		$startY += $cellHeight;

		//Create the Required Drone Repairs Cell Header
		$pdf->SetFillColor(205, 201, 201);
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth * 2, $cellHeight, 'Drone Repairs Required', 1, 'L', 'M', 1);

		$startY += $cellHeight;

		//Create the Required Drone Repairs Cell
		$droneRepairsRequiredText = str_replace('|##|', ', ', $fields['Drone Repairs Required']);
		$pdf->SetXY($startX, $startY);
		$pdf->MultiCell($cellWidth * 2, $cellHeight, $droneRepairsRequiredText, 1, 'L', 0, 1, '', '', true);

		$droneRepairsRequiredTextHeight = $pdf->getStringHeight($droneRepairsRequiredText, $cellWidth * 2);

		$startY += $droneRepairsRequiredTextHeight;

		//Create the Required Genset Repairs Cell Header
		$pdf->SetFillColor(205, 201, 201);
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth * 2, $cellHeight, 'Genset Repairs Required', 1, 'L', 'M', 1);

		$startY += $cellHeight;

		//Create the Required Genset Repairs Cell
		$gensetRepairsRequiredText = str_replace('|##|', ', ', $fields['Genset Repairs Required']);
		$pdf->SetXY($startX, $startY);
		$pdf->MultiCell($cellWidth * 2, $cellHeight, $gensetRepairsRequiredText, 1, 'L', 0, 1, '', '', true);

		$gensetRepairsRequiredTextHeight = $pdf->getStringHeight($gensetRepairsRequiredText, $cellWidth * 2);

		$startY += $gensetRepairsRequiredTextHeight;

		//Get the Height of the Assessment Block Text Strings
		$assessmentBlockTextHeight = $pdf->getStringHeight($fields['Initial Assessment'], $cellWidth * 2);

		$pageNo = 1;
		$assessmentBlockPage = 1;

		// Check if the content exceeds the available space on the current page
		if ($startY + $assessmentBlockTextHeight + 10 > $pdf->getPageHeight() - 32) {
			$pdf->AddPage(); // Start a new page if needed
			$startY = 10;   // Reset the Y position to the top of the new page
			$pageNo += 1;
			$assessmentBlockPage += 1;
		}

		//Create the Initial Assessment Cell Header
		$pdf->SetFillColor(205, 201, 201);
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth * 2, $cellHeight, 'Initial Assessment', 1, 'L', 'M', 1);

		$startY += $cellHeight;

		//Create the Initial Assessment Cell
		$pdf->SetXY($startX, $startY);
		$pdf->MultiCell($cellWidth * 2, $cellHeight, $fields['Initial Assessment'], 1, 'L', 0, 1, '', '', true);

		$startY += $assessmentBlockTextHeight + 9;

		// Check if the content exceeds the available space on the current page
		if ($startY > $pdf->getPageHeight() - 50) {
			$pdf->AddPage(); // Start a new page if needed
			$startY = 20;   // Reset the Y position to the top of the new page
			$pageNo += 1;
		}

		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Received By: ' . $fields['Received By'], 0, 'L', 'M');

		$secondCellX = $startX + $cellWidth;

		$pdf->SetXY($secondCellX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Submitted By: ' . $fields['Submitted By'], 0, 'L', 'M');

		$startY += 6;

		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, '(Encoder/Documentation Staff)', 0, 'L', 'M');

		$secondCellX = $startX + $cellWidth;

		$pdf->SetXY($secondCellX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, '(Pilot/Ground Crew)', 0, 'L', 'M');

		$startY += 6;

		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Date: ' . $fields['Received Date'], 0, 'L', 'M');

		$secondCellX = $startX + $cellWidth;

		$pdf->SetXY($secondCellX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Date: ' . $fields['Submitted Date'], 0, 'L', 'M');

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