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


class Vtiger_PDF_InvoiceDeliveryReceiptContentViewer extends Vtiger_PDF_ContentViewer {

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

		// Set font
		$pdf->SetFont('freeserif', 'B', 11);

		$cellWidth = 40;
		$cellHeight = 7;

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $parent->totalHeightHeader + 1; // Adjust this to your desired starting Y position

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'QUANTITY', 1, 'C', 1, 1, $startX, $startY);

		$cellWidth = 40;
		$cellHeight = 7;

		// Set initial X and Y positions
		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'UNIT', 1, 'C', 1, 1, $startX, $startY);

		// Set initial X and Y positions
		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = $parent->totalWidth - $startX;
		$cellHeight = 7;

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'DESCRIPTION', 1, 'C', 1, 1, $startX, $startY);

		$pdf->SetFont('freeserif', '', 11);

		$relatedProducts = [];
		foreach ($parent->relatedProducts as $number => $field) {
			$relatedProducts[$number]['qty' . $number] = $parent->relatedProducts[$number]['qty' . $number];
			$relatedProducts[$number]['unit_of_measure' . $number] = $parent->relatedProducts[$number]['unit_of_measure' . $number];
			$relatedProducts[$number]['productName' . $number] = $parent->relatedProducts[$number]['productName' . $number];
		}

		$previousRowGreatestHeight = 7;
		foreach ($relatedProducts as $number => $field) {
			
			$currentRowGreatestHeight = 7;
			$currentDisplayValue = $field['qty' . $number] >= 0 ? number_format($field['qty' . $number]) : '';
			if ($pdf->getStringHeight($currentDisplayValue, 40) > $currentRowGreatestHeight) {
				$currentRowGreatestHeight = $pdf->getStringHeight($currentDisplayValue, 40);
			}
			$currentDisplayValue = $field['unit_of_measure' . $number] ? $field['unit_of_measure' . $number] : '';
			if ($pdf->getStringHeight($currentDisplayValue, 40) > $currentRowGreatestHeight) {
				$currentRowGreatestHeight = $pdf->getStringHeight($currentDisplayValue, 40);
			}
			$currentDisplayValue = $field['productName' . $number] ? $field['productName' . $number] : '';
			if ($pdf->getStringHeight($currentDisplayValue, $parent->totalWidth - (40 *2)) > $currentRowGreatestHeight) {
				$currentRowGreatestHeight = $pdf->getStringHeight($currentDisplayValue, $parent->totalWidth - (40 * 2));
			}

			foreach ($field as $fieldName => $fieldValue) {
				if (($fieldName == 'qty' . $number)
				|| ($fieldName == 'unit_of_measure' . $number)
				|| ($fieldName == 'productName' . $number)) {
					$displayValue = '';

					if ($number == 1 && $fieldName == 'qty' . $number) {
						$startY = $startY + 7;
					}
					else if ($number >= 2 && $fieldName == 'qty' . $number) {
						$startY = $startY + $previousRowGreatestHeight;
					}
					
					if ($fieldName == 'qty' . $number) {
						$startX = $headerFrame->x;
						$displayValue = $fieldValue >= 0 ? number_format($fieldValue) : '';
						$cellWidth = 40;
					}
					else if ($fieldName == 'unit_of_measure' . $number) {
						$startX = $startX + $cellWidth;
						$displayValue = $fieldValue ? $fieldValue : '';
						$cellWidth = 40;
					}
					else if ($fieldName == 'productName' . $number) {
						$startX = $startX + $cellWidth;
						$displayValue = $fieldValue ? $fieldValue : '';
						$cellWidth = $parent->totalWidth - $startX;
					}

					$cellHeight = $currentRowGreatestHeight;

					if ($startY >= $parent->totalHeightBeforePageNo - 85) {
						$pdf->AddPage();
						$parent->headerViewer->display($parent);
						$parent->pagerViewer->display($parent);

						// Set font
						$pdf->SetFont('freeserif', 'B', 11);
		
						$headerCellWidth = 40;
						$headerCellHeight = 7;
		
						// Set initial X and Y positions
						$headerStartX = $headerFrame->x; // Adjust this to your desired starting X position
						$headerStartY = $parent->totalHeightHeader + 1; // Adjust this to your desired starting Y position
		
						// Create the Document Version Details
						$pdf->SetFillColor(205, 201, 201);
						$pdf->MultiCell($headerCellWidth, $headerCellHeight, 'QUANTITY', 1, 'C', 1, 1, $headerStartX, $headerStartY);
		
						$headerCellWidth = 40;
						$headerCellHeight = 7;
		
						// Set initial X and Y positions
						$headerStartX = $headerStartX + $headerCellWidth; // Adjust this to your desired starting X position
						$headerStartY = $headerStartY; // Adjust this to your desired starting Y position
		
						// Create the Document Version Details
						$pdf->SetFillColor(205, 201, 201);
						$pdf->MultiCell($headerCellWidth, $headerCellHeight, 'UNIT', 1, 'C', 1, 1, $headerStartX, $headerStartY);
		
						// Set initial X and Y positions
						$headerStartX = $headerStartX + $headerCellWidth; // Adjust this to your desired starting X position
						$headerStartY = $headerStartY; // Adjust this to your desired starting Y position
		
						$headerCellWidth = $parent->totalWidth - $headerStartX;
						$headerCellHeight = 7;
		
						// Create the Document Version Details
						$pdf->SetFillColor(205, 201, 201);
						$pdf->MultiCell($headerCellWidth, $headerCellHeight, 'DESCRIPTION', 1, 'C', 1, 1, $headerStartX, $headerStartY);
		
						$pdf->SetFont('freeserif', '', 11);

						$startY = $headerStartY + $headerCellHeight;
					}

					$pdf->MultiCell($cellWidth, $cellHeight, $displayValue, 1, 'C', 0, 1, $startX, $startY);

					$previousRowGreatestHeight = $currentRowGreatestHeight;
				}
			}
		}

		$column = 1;
		for ($i = 1; $i < 99; $i++) {

			if ($startY >= $parent->totalHeightBeforePageNo - 90) {
				break;
			}
			
			$cellHeight = 7;
			$displayValue = '';

			if ($i == 1) {
				$startY = $startY + $previousRowGreatestHeight;
			}
			else {
				$startY = $startY + 7;
			}
			
			$startX = $headerFrame->x;
			$cellWidth = 40;

			$pdf->MultiCell($cellWidth, $cellHeight, $displayValue, 1, 'C', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$cellWidth = 40;

			$pdf->MultiCell($cellWidth, $cellHeight, $displayValue, 1, 'C', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$cellWidth = $parent->totalWidth - $startX;

			$pdf->MultiCell($cellWidth, $cellHeight, $displayValue, 1, 'C', 0, 1, $startX, $startY);
		}

	}

	function displayLastPage($parent) {
		// Take care of footer display
		if($parent->createLastPage()) {
			$this->onSummaryPage = false;
		}
	}

	function drawStatusWaterMark($parent) {
		
	}
}