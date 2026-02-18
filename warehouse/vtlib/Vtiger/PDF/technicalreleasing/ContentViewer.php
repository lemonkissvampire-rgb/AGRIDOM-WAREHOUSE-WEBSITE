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


class Vtiger_PDF_TechnicalReleasingContentViewer extends Vtiger_PDF_ContentViewer {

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
		$pdf->SetFont('freeserif', '', 10);

		// Cell dimensions
		$cellWidth = 50; // Adjust this to your desired cell width
		$cellHeight = 7; // Adjust this to your desired cell height

		// Set initial X and Y positions
		$startX = 73; // Adjust this to your desired starting X position
		$startY = 10; // Adjust this to your desired starting Y position

		//Create the Document Subject Title Header
		$pdf->SetFillColor(205, 201, 201);
		$titleSpace = '                      ';
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, $titleSpace . 'Subject', 1, 'C', 'M', 1);

		$startY += $cellHeight;

		//Create the Document Subject Title Content
		$pdf->SetXY($startX, $startY);
		$pdf->MultiCell($cellWidth, $cellHeight, $fields['title'], 1, 'C', 0, 1, '', '', true);

		// Cell dimensions
		$cellWidth = 70; // Adjust this to your desired cell width
		$cellHeight = 7; // Adjust this to your desired cell height

		// Set initial X and Y positions
		$startX = 130; // Adjust this to your desired starting X position
		$startY = 10; // Adjust this to your desired starting Y position

		// Create the Document Version Details
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Document Code: ' . $fields['document_code'], 1, 'L', 'M');

		$startY += $cellHeight;

		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Revision No: ' . $fields['document_revision_no'], 1, 'L', 'M');

		$startY += $cellHeight;

		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Effective Date: ' . $fields['document_effective_date'], 1, 'L', 'M');

		$startY += $cellHeight;

		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Prepared By: ' . $fields['assigned_user_id'], 1, 'L', 'M');

		// Set font
		$pdf->SetFont('freeserif', 'B', 16);

		// Cell dimensions
		$cellWidth = 140; // Adjust this to your desired cell width
		$cellHeight = 25; // Adjust this to your desired cell height

		// Set initial X and Y positions
		$startX = 55; // Adjust this to your desired starting X position
		$startY = $startY + 11; // Adjust this to your desired starting Y position

		// Create the Document Type Title
		$pdf->SetXY($startX, $startY);
		$pdf->MultiCell($cellWidth, $cellHeight, "DRONE & GENSET RELEASE\nCHECKLIST FORM", 0, 'C', 'M');

		
		// Set font
		$pdf->SetFont('freeserif', '', 10);

		// Cell dimensions
		$cellWidth = 95; // Adjust this to your desired cell width
		$cellHeight = 10; // Adjust this to your desired cell height

		// Sample data for the cells in a multidimensional array
		$tableData = [
			['Series No: ' . $fields['technicalreleasing_no'], 'Date of Release: ' . $fields['releasedate']],
			['Drone Model Name: ' . $fields['technicaldronemodelname'], 'Drone Serial No: ' . $fields['cf_897']],
			['Genset Service Type: ' . $fields['technicalcategories'], 'Genset Serial No: ' . $fields['technicalgensetserialno'] ],
			['Pilot Name: ' . $fields['pilot_name'], 'RPAS No: ' . $fields['pilot_rpas_no'] ],
			['', 'RPAS No Exp Date: ' . $fields['pilot_rpas_no_exp_date'] ],
			['Pilot Employer: ' . $fields['employer_name'], 'Contact No: ' . $fields['employer_contact_no'] ],
			['Customer Name: ' . $fields['contact_id'], 'Email: ' . $fields['contact_email_address']],
			['', 'Contact No: ' . $fields['contact_contact_no'] ],
			['Company: ' . $fields['account_id'], 'Technical Support: ' . $fields['technical_support_name'] ],
			// Add more rows as needed
		];

		// Set initial X and Y positions
		$startX = 10; // Adjust this to your desired starting X position
		$startY = $startY + 20; // Adjust this to your desired starting Y position

		if ($parent->totalHeightHeader > $startY) {
			$startY = $parent->totalHeightHeader - 3;
		}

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

		//Create the Test Flight Address Cell Header
		$pdf->SetFillColor(205, 201, 201);
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth * 2, $cellHeight, 'Test Flight Address', 1, 'L', 'M', 1);

		$startY += $cellHeight;

		//Create the Test Flight Address Cell
		$testFlightAddressText = str_replace('|##|', ', ', $fields['technicaltestflightaddress']);
		$testFlightAddressText = empty(trim($testFlightAddressText)) ? ' ' : $testFlightAddressText;
		$pdf->SetXY($startX, $startY);
		$pdf->MultiCell($cellWidth * 2, $cellHeight, $testFlightAddressText, 1, 'L', 0, 1, '', '', true);

		$testFlightAddressTextHeight = $pdf->getStringHeight($testFlightAddressText, $cellWidth * 2);

		$startY += $testFlightAddressTextHeight;

		//Create the Genset Checklist Cell Header
		$pdf->SetFillColor(205, 201, 201);
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth * 2, $cellHeight, 'Genset Checklist', 1, 'L', 'M', 1);

		$startY += $cellHeight;

		//Create the Genset Checklist Cell
		$gensetChecklistText = str_replace('|##|', ', ', $fields['technicalgensetchecklist']);
		$gensetChecklistText = empty(trim($gensetChecklistText)) ? ' ' : $gensetChecklistText;
		$pdf->SetXY($startX, $startY);
		$pdf->MultiCell($cellWidth * 2, $cellHeight, $gensetChecklistText, 1, 'L', 0, 1, '', '', true);

		$gensetChecklistTextHeight = $pdf->getStringHeight($gensetChecklistText, $cellWidth * 2);

		$startY += $gensetChecklistTextHeight;

		//Create the Test Flight Checklist Cell Header
		$pdf->SetFillColor(205, 201, 201);
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth * 2, $cellHeight, 'Test Flight Checklist', 1, 'L', 'M', 1);

		$startY += $cellHeight;

		//Create the Test Flight Checklist Cell
		$testFlightChecklistText = str_replace('|##|', ', ', $fields['technicaltestflightchecklist']);
		$testFlightChecklistText = empty(trim($testFlightChecklistText)) ? ' ' : $testFlightChecklistText;
		$pdf->SetXY($startX, $startY);
		$pdf->MultiCell($cellWidth * 2, $cellHeight, $testFlightChecklistText, 1, 'L', 0, 1, '', '', true);

		$testFlightChecklistTextHeight = $pdf->getStringHeight($testFlightChecklistText, $cellWidth * 2);

		$startY += $testFlightChecklistTextHeight;

		//Create the Remarks Cell Header
		$pdf->SetFillColor(205, 201, 201);
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth * 2, $cellHeight, 'Remarks', 1, 'L', 'M', 1);

		$startY += $cellHeight;

		//Create the Remarks Cell
		$pdf->SetXY($startX, $startY);
		$fields['description'] = empty(trim($fields['description'])) ? ' ' : $fields['description'];
		$pdf->MultiCell($cellWidth * 2, $cellHeight, $fields['description'], 1, 'L', 0, 1, '', '', true);

		$remarksTextHeight = $pdf->getStringHeight($fields['description'], $cellWidth * 2);

		$startY += $remarksTextHeight;

		//Get the Height of the Action Block Text Strings
		$fields['resolve'] = empty(trim($fields['resolve'])) ? ' ' : $fields['resolve'];
		$actionTextHeight = $pdf->getStringHeight($fields['resolve'], $cellWidth * 2);

		$pageNo = 1;
		$actionBlockPage = 1;

		// Check if the content exceeds the available space on the current page
		if ($startY + $actionTextHeight + 10 > $pdf->getPageHeight() - 32) {
			$pdf->AddPage(); // Start a new page if needed
			$startY = 10;
			$pageNo += 1;
			$actionBlockPage += 1;
		}

		//Create the Action Cell Header
		$pdf->SetFillColor(205, 201, 201);
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth * 2, $cellHeight, 'Action', 1, 'L', 'M', 1);

		$startY += $cellHeight;

		//Create the Action Cell
		$pdf->SetXY($startX, $startY);
		$pdf->MultiCell($cellWidth * 2, $actionTextHeight, $fields['resolve'], 1, 'L', 0, 1, '', '', true);

		$startY += $actionTextHeight + 5;

		// Check if the content exceeds the available space on the current page
		if ($startY > $pdf->getPageHeight() - 45) {
			$pdf->AddPage(); // Start a new page if needed
			$startY = 20;
			$pageNo += 1;
		}

		//Create the Released By and Conformed By Fields
		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Released By: ' . $fields['released_by_name'], 0, 'L', 'M');

		$secondCellX = $startX + $cellWidth;

		$pdf->SetXY($secondCellX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, 'Conformed By: ' . $fields['conformed_by_name'], 0, 'L', 'M');

		$startY += 6;

		$pdf->SetXY($startX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, '(Drone Pilot/Technician/Coordinator)', 0, 'L', 'M');

		$secondCellX = $startX + $cellWidth;

		$pdf->SetXY($secondCellX, $startY);
		$pdf->Cell($cellWidth, $cellHeight, '(Customer/Drone Pilot/Employee)', 0, 'L', 'M');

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