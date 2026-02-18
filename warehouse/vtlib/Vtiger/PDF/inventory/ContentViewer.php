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


class Vtiger_PDF_InventoryContentViewer extends Vtiger_PDF_ContentViewer {

	public $headerRowHeight = 8;
	protected $onSummaryPage   = false;

	function __construct() {
		// NOTE: General A4 PDF width ~ 189 (excluding margins on either side)
		
		if ($_GET['module'] == 'WorkOrder') {

			$this->headerRowHeight = 11;

			$this->cells = array( // Name => Width
				'Code'    => 30,
				'Name'    => 50,
				'Quantity'=> 25,
				'Price'   => 30,
				'Duration'=> 25, 
				'Total'   => 30
			);
		}
		else if ($_GET['module'] == 'PurchaseOrder') {
			$this->cells = array( // Name => Width
				'Code'    => 30,
				'Name'    => 55,
				'Class'   => 19,
				'Quantity'=> 20,
				'Price'   => 20,
				'U/M'     => 16,
				'Total'   => 30
			);
		}
		else {
			$this->cells = array( // Name => Width
				'Code'    => 30,
				'Name'    => 55,
				'Quantity'=> 20,
				'Price'   => 20,
				'Discount'=> 19,
				'Tax'     => 16,
				'Total'   => 30
			);
		}
	}
	
	function initDisplay($parent) {

		$pdf = $parent->getPDF();
		$contentFrame = $parent->getContentFrame();
		
		//Display the Table Only as Big as the Data
		$NumberOfCellData = count($this->contentModels);

		$module = $_GET['module'];
		$recordId = $_GET['record'];

		$this->totalHeightBeforePageNo = $parent->totalHeightBeforePageNo;

		$pdf->MultiCell($contentFrame->w, $contentFrame->h, "", 1, 'L', 0, 1, $contentFrame->x, $contentFrame->y);
		
		// Defer drawing the cell border later.
		if(!$parent->onLastPage()) {
			$this->displayWatermark($parent);
		}
		
		// Header	
		$offsetX = 0;
		$pdf->SetFont('','B');
		foreach($this->cells as $cellName => $cellWidth) {
			if ($cellName == "Price") {
				$cellLabel = "Unit Price";
			}
			else {
				$cellLabel = ($this->labelModel)? $this->labelModel->get($cellName, $cellName) : $cellName;
			}
			$pdf->MultiCell($cellWidth, $this->headerRowHeight, $cellLabel, 1, 'C', 0, 1, $contentFrame->x+$offsetX, $contentFrame->y);
			$offsetX += $cellWidth;
		}
		$pdf->SetFont('','');
		//Reset the y to use
		$contentFrame->y += $this->headerRowHeight;
	}
	
	function drawCellBorder($parent, $cellHeights=False) {		
		$pdf = $parent->getPDF();
		$contentFrame = $parent->getContentFrame();
		
		if(empty($cellHeights)) $cellHeights = array();

		$offsetX = 0;
		foreach($this->cells as $cellName => $cellWidth) {
			$cellHeight = isset($cellHeights[$cellName])? $cellHeights[$cellName] : $contentFrame->h;

			$offsetY = $contentFrame->y-$this->headerRowHeight;			
			
			$pdf->MultiCell($cellWidth, $cellHeight, "", 1, 'L', 0, 1, $contentFrame->x+$offsetX, $offsetY);
			$offsetX += $cellWidth;
		}
	}

	function display($parent) {
		$this->displayPreLastPage($parent);
		$this->displayLastPage($parent);
	}

	function displayPurchaseOrder($parent) {
		$pdf = $parent->getPDF();
		$parent->createPage();
		$headerFrame = $parent->getHeaderFrame();
		$recordModel = $parent->recordModel;
		$recordId = $recordModel->getId();

		global $adb;

		// Set font
		$pdf->SetFont('freeserif', 'B', 11);

		$cellWidth = $parent->totalWidth - 140;
		$cellHeight = 7;

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $parent->totalHeightHeader + 1; // Adjust this to your desired starting Y position

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Description', 1, 'C', 1, 1, $startX, $startY);

		// Set initial X and Y positions
		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = 25;
		$cellHeight = 7;

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Class', 1, 'C', 1, 1, $startX, $startY);

		// Set initial X and Y positions
		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = 30;
		$cellHeight = 7;

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Qty', 1, 'C', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = 30;
		$cellHeight = 7;

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Price', 1, 'C', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = 25;
		$cellHeight = 7;

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'U/M', 1, 'C', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth; // Adjust this to your desired starting X position
		$startY = $startY; // Adjust this to your desired starting Y position

		$cellWidth = 30;
		$cellHeight = 7;

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'Total', 1, 'C', 1, 1, $startX, $startY);

		$pdf->SetFont('freeserif', '', 11);

		$relatedProducts = [];
		foreach ($parent->relatedProducts as $number => $field) {
			$relatedProducts[$number]['productName' . $number] = $parent->relatedProducts[$number]['productName' . $number];
			$relatedProducts[$number]['comment' . $number] = $parent->relatedProducts[$number]['comment' . $number];
			$relatedProducts[$number]['class' . $number] = $parent->relatedProducts[$number]['class' . $number];
			$relatedProducts[$number]['qty' . $number] = $parent->relatedProducts[$number]['qty' . $number];
			$relatedProducts[$number]['listPrice' . $number] = $parent->relatedProducts[$number]['listPrice' . $number];
			$relatedProducts[$number]['unit_of_measure' . $number] = $parent->relatedProducts[$number]['unit_of_measure' . $number];
			$relatedProducts[$number]['netPrice' . $number] = $parent->relatedProducts[$number]['netPrice' . $number];
		}

		$previousRowGreatestHeight = 7;
		foreach ($relatedProducts as $number => $field) {
			
			$currentRowGreatestHeight = 7;
			$currentDisplayValue = $field['productName' . $number] ? $field['productName' . $number] : '';
			$currentDisplayValue = $field['comment' . $number] ? $currentDisplayValue . "\n\n" . $field['comment' . $number] : $currentDisplayValue;
			if ($pdf->getStringHeight($currentDisplayValue, $parent->totalWidth - 140) > $currentRowGreatestHeight) {
				$currentRowGreatestHeight = $pdf->getStringHeight($currentDisplayValue, $parent->totalWidth - 140);
			}
			$currentDisplayValue = $field['class' . $number] ? $field['class' . $number] : '';
			if ($pdf->getStringHeight($currentDisplayValue, 25) > $currentRowGreatestHeight) {
				$currentRowGreatestHeight = $pdf->getStringHeight($currentDisplayValue, 25);
			}
			$currentDisplayValue = $field['qty' . $number] ? $field['qty' . $number] : '';
			if ($pdf->getStringHeight($currentDisplayValue, 30) > $currentRowGreatestHeight) {
				$currentRowGreatestHeight = $pdf->getStringHeight($currentDisplayValue, 30);
			}
			$currentDisplayValue = $field['listPrice' . $number] ? $field['listPrice' . $number] : '';
			if ($pdf->getStringHeight($currentDisplayValue, 30) > $currentRowGreatestHeight) {
				$currentRowGreatestHeight = $pdf->getStringHeight($currentDisplayValue, 30);
			}
			$currentDisplayValue = $field['unit_of_measure' . $number] ? $field['unit_of_measure' . $number] : '';
			if ($pdf->getStringHeight($currentDisplayValue, 25) > $currentRowGreatestHeight) {
				$currentRowGreatestHeight = $pdf->getStringHeight($currentDisplayValue, 25);
			}
			$currentDisplayValue = $field['netPrice' . $number] ? $field['netPrice' . $number] : '';
			if ($pdf->getStringHeight($currentDisplayValue, 30) > $currentRowGreatestHeight) {
				$currentRowGreatestHeight = $pdf->getStringHeight($currentDisplayValue, 30);
			}

			foreach ($field as $fieldName => $fieldValue) {
				if (($fieldName == 'productName' . $number)
				|| ($fieldName == 'class' . $number)
				|| ($fieldName == 'qty' . $number)
				|| ($fieldName == 'listPrice' . $number)
				|| ($fieldName == 'unit_of_measure' . $number)
				|| ($fieldName == 'netPrice' . $number)) {
					$displayValue = '';

					if ($number == 1 && $fieldName == 'productName' . $number) {
						$startY = $startY + 7;
					}
					else if ($number >= 2 && $fieldName == 'productName' . $number) {
						$startY = $startY + $previousRowGreatestHeight;
					}
					
					if ($fieldName == 'productName' . $number) {
						$startX = $headerFrame->x;
						$displayValue = $fieldValue ? $fieldValue : '';
						$displayValue = $field['comment' . $number] ? $displayValue . "\n\n" . $field['comment' . $number] : $displayValue;
						$cellWidth = $parent->totalWidth - 140;
					}
					else if ($fieldName == 'class' . $number) {
						$startX = $startX + $cellWidth;
						$displayValue = $fieldValue ? $fieldValue : '';
						$cellWidth = 25;
					}
					else if ($fieldName == 'qty' . $number) {
						$startX = $startX + $cellWidth;
						$displayValue = $fieldValue >= 0 ? number_format($fieldValue) : '';
						$cellWidth = 30;
					}
					else if ($fieldName == 'listPrice' . $number) {
						$startX = $startX + $cellWidth;
						$displayValue = $fieldValue >= 0 ? number_format($fieldValue, 2) : '';
						$cellWidth = 30;
					}
					else if ($fieldName == 'unit_of_measure' . $number) {
						$startX = $startX + $cellWidth;
						$displayValue = $fieldValue ? $fieldValue : '';
						$cellWidth = 25;
					}
					else if ($fieldName == 'netPrice' . $number) {
						$startX = $startX + $cellWidth;
						$displayValue = $fieldValue >= 0 ? number_format($fieldValue, 2) : '';
						$cellWidth = 30;
					}

					$cellHeight = $currentRowGreatestHeight;

					if ($startY + $cellHeight >= $parent->totalHeightBeforePageNo - 108) {
						$pdf->AddPage();
						$parent->headerViewer->displayPurchaseOrderHeader($parent);
						$parent->pagerViewer->display($parent);

						// Set font
						$pdf->SetFont('freeserif', 'B', 10);
		
						$headerCellWidth = $parent->totalWidth - 140;
						$headerCellHeight = 7;
		
						// Set initial X and Y positions
						$headerStartX = $headerFrame->x; // Adjust this to your desired starting X position
						$headerStartY = $parent->totalHeightHeader + 1; // Adjust this to your desired starting Y position
		
						// Create the Document Version Details
						$pdf->SetFillColor(205, 201, 201);
						$pdf->MultiCell($headerCellWidth, $headerCellHeight, 'Description', 1, 'C', 1, 1, $headerStartX, $headerStartY);
		
						// Set initial X and Y positions
						$headerStartX = $headerStartX + $headerCellWidth; // Adjust this to your desired starting X position
						$headerStartY = $headerStartY; // Adjust this to your desired starting Y position

						$headerCellWidth = 25;
						$headerCellHeight = 7;
		
						// Create the Document Version Details
						$pdf->SetFillColor(205, 201, 201);
						$pdf->MultiCell($headerCellWidth, $headerCellHeight, 'Class', 1, 'C', 1, 1, $headerStartX, $headerStartY);
		
						// Set initial X and Y positions
						$headerStartX = $headerStartX + $headerCellWidth; // Adjust this to your desired starting X position
						$headerStartY = $headerStartY; // Adjust this to your desired starting Y position
		
						$headerCellWidth = 30;
						$headerCellHeight = 7;
		
						$pdf->SetFillColor(205, 201, 201);
						$pdf->MultiCell($headerCellWidth, $headerCellHeight, 'Qty', 1, 'C', 1, 1, $headerStartX, $headerStartY);

						$headerStartX = $headerStartX + $headerCellWidth;
						$headerStartY = $headerStartY;
		
						$headerCellWidth = 30;
						$headerCellHeight = 7;
		
						$pdf->SetFillColor(205, 201, 201);
						$pdf->MultiCell($headerCellWidth, $headerCellHeight, 'Price', 1, 'C', 1, 1, $headerStartX, $headerStartY);

						$headerStartX = $headerStartX + $headerCellWidth;
						$headerStartY = $headerStartY;
		
						$headerCellWidth = 25;
						$headerCellHeight = 7;
		
						$pdf->SetFillColor(205, 201, 201);
						$pdf->MultiCell($headerCellWidth, $headerCellHeight, 'U/M', 1, 'C', 1, 1, $headerStartX, $headerStartY);

						$headerStartX = $headerStartX + $headerCellWidth;
						$headerStartY = $headerStartY;
		
						$headerCellWidth = 30;
						$headerCellHeight = 7;
		
						$pdf->SetFillColor(205, 201, 201);
						$pdf->MultiCell($headerCellWidth, $headerCellHeight, 'Total', 1, 'C', 1, 1, $headerStartX, $headerStartY);
		
						$pdf->SetFont('freeserif', '', 10);

						$startY = $headerStartY + $headerCellHeight;
					}

					$pdf->MultiCell($cellWidth, $cellHeight, $displayValue, 1, 'C', 0, 1, $startX, $startY);

					$previousRowGreatestHeight = $currentRowGreatestHeight;
				}
			}
		}
	}

	function displayPreLastPage($parent) {

		$module = $_GET['module'];
		$recordId = $_GET['record'];
		$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $module);

		$models = $this->contentModels;

		$headerViewer = $parent->headerViewer;
		$headerFrame = $parent->getHeaderFrame();
		$totalModels = php7_count($models);
		$pdf = $parent->getPDF();

		$parent->createPage();
		$pageNumber = $pdf->getPage();
		$contentFrame = $parent->getContentFrame();

		$contentLineX = $contentFrame->x; $contentLineY = $contentFrame->y;
		$overflowOffsetH = 8; // This is offset used to detect overflow to next page
		for ($index = 0; $index < $totalModels; ++$index) {
			$model = $models[$index];
			
			$contentHeight = 1;
			
			// Determine the content height to use
			foreach($this->cells as $cellName => $cellWidth) {
				$contentString = $model->get($cellName);
				if(empty($contentString)) continue;
				$contentStringHeight = $pdf->GetStringHeight($contentString, $cellWidth);
				if ($contentStringHeight > $contentHeight) $contentHeight = $contentStringHeight;
			}
			
			// Are we overshooting the height?
			if(ceil($contentLineY + $contentHeight + $overflowOffsetH) > ceil($contentFrame->h+$contentFrame->y)) {
			
				$this->drawCellBorder($parent);
				$parent->createPage();

				$contentFrame = $parent->getContentFrame();
				$contentLineX = $contentFrame->x; $contentLineY = $contentFrame->y;
			}

			$offsetX = 0;
			foreach($this->cells as $cellName => $cellWidth) {
				if ($cellName == "Name") {
					$pdf->MultiCell($cellWidth, $contentHeight, $model->get($cellName), 0, 'L', 0, 1, $contentLineX+$offsetX, $contentLineY);
				}
				else {
					$pdf->MultiCell($cellWidth, $contentHeight, $model->get($cellName), 0, 'C', 0, 1, $contentLineX+$offsetX, $contentLineY);
				}
				$offsetX += $cellWidth;
			}
			
			$contentLineY = $pdf->GetY();
			
			$commentContent = $model->get('Comment');
			
			if (!empty($commentContent)) {
				$commentCellWidth = $this->cells['Name'];
				$offsetX = $this->cells['Code'];
				
				$contentHeight = $pdf->GetStringHeight($commentContent, $commentCellWidth);			
				if(ceil($contentLineY + $contentHeight + $overflowOffsetH) > ceil($contentFrame->h+$contentFrame->y)) {
					
					$this->drawCellBorder($parent);
					$parent->createPage();

					$contentFrame = $parent->getContentFrame();
					$contentLineX = $contentFrame->x; $contentLineY = $contentFrame->y;
				}			
				$pdf->MultiCell($commentCellWidth, $contentHeight, $model->get('Comment'), 0, 'L', 0, 1, $contentLineX+$offsetX,
					 $contentLineY);
					 
				$contentLineY = $pdf->GetY();
			}
		}

		// Summary
		$cellHeights = array();
		
		if ($this->contentSummaryModel) {
			$summaryCellKeys = $this->contentSummaryModel->keys(); $summaryCellCount = php7_count($summaryCellKeys);
		
			$summaryCellLabelWidth = $this->cells['Quantity'] + $this->cells['Price'] + $this->cells['Discount'] + $this->cells['Tax'];
			if ($module == 'PurchaseOrder') {
				$summaryCellLabelWidth = $this->cells['Quantity'] + $this->cells['Price'] + $this->cells['Class'] + $this->cells['Unit'];
			}
			$summaryCellHeight = $pdf->GetStringHeight("TEST", $summaryCellLabelWidth); // Pre-calculate cell height
		
			$summaryTotalHeight = ceil(($summaryCellHeight * $summaryCellCount));
	
			if (($contentFrame->h+$contentFrame->y) - ($contentLineY+$overflowOffsetH)  < $summaryTotalHeight) { //$overflowOffsetH is added so that last Line Item is not overlapping
				$this->drawCellBorder($parent);
				$parent->createPage();
					
				$contentFrame = $parent->getContentFrame();
				$contentLineX = $contentFrame->x; $contentLineY = $contentFrame->y;
			}
				
			$summaryLineX = $contentLineX + $this->cells['Code'] + $this->cells['Name'];		
			$summaryLineY = ($contentFrame->h+$contentFrame->y-$this->headerRowHeight)-$summaryTotalHeight;

			if ($module == 'WorkOrder') {
				$pdf->SetFont('','B');
				$pdf->MultiCell(80, $summaryCellHeight, 'Types of Services', 1, 'L', 1, 1, $contentLineX, $summaryLineY);
				$pdf->SetFont('','');

				$typesOfServices = $headerViewer->model->values['columns'][2]['Types of Services'];
				$allTypesOfServices = $typesOfServices['All Types of Services'];
				$selectedTypesOfServices = $typesOfServices['Selected Types of Services'];

				$servicesString = '';
				foreach ($allTypesOfServices as $service) {
					if (in_array($service, $selectedTypesOfServices)) {
						$servicesString .= '☑ '. $service;
					}
					else {
						$servicesString .= '☐ ' . $service;
					}

					$servicesString .= "\n";
				}

				$pdf->MultiCell(80, $summaryCellHeight, $servicesString, 0, 'L', 0, 1, $contentLineX, $pdf->GetY());
				$summaryCellHeight = $summaryCellHeight + 0.2;
			}

			foreach($summaryCellKeys as $key) {	
				$pdf->MultiCell($summaryCellLabelWidth, $summaryCellHeight, $key, 1, 'L', 0, 1, $summaryLineX, $summaryLineY);
				$pdf->MultiCell($contentFrame->w-$summaryLineX+10-$summaryCellLabelWidth, $summaryCellHeight, 
					$this->contentSummaryModel->get($key), 1, 'R', 0, 1, $summaryLineX+$summaryCellLabelWidth, $summaryLineY);
				$summaryLineY = $pdf->GetY();
			}

			$cellIndex = 0;
			foreach($this->cells as $cellName=>$cellWidth) {
				if ($cellIndex < 2) $cellHeights[$cellName] = $contentFrame->h;
				else $cellHeights[$cellName] = $contentFrame->h - $summaryTotalHeight;
				++$cellIndex;
			}
		}

		if ($module == 'WorkOrder') {
			$cellHeights['Code'] = $cellHeights['Code'] - 33;
			$cellHeights['Name'] = $cellHeights['Name'] - 33;
		}
		
		$this->onSummaryPage = true;
		$this->drawCellBorder($parent, $cellHeights);

		$termsOffsetY = 0;
		if ($module == 'WorkOrder') {
			$termsOffsetY = 32;
		}
		else {
			$termsOffsetY = 50;
		}

		//Terms and Conditions
		$footerViewer = $parent->footerViewer;
		$termsAndConditionString = $footerViewer->model->values["__TANDC__DATA__"];
		$termsAndConditionHeight = $termsAndConditionString ? $pdf->GetStringHeight($termsAndConditionString, 189.99) : $pdf->GetStringHeight('s', 189.99);

		$footerY = ceil($termsOffsetY + $pdf->GetY() + 15 + $termsAndConditionHeight);
		// Are we overshooting the height?
		if($footerY > $this->totalHeightBeforePageNo) {
			$pdf->AddPage();
			$contentLineY = $pdf->GetY();
		}
		else {
			$contentLineY = $pdf->GetY() + $termsOffsetY;
		}

		$pdf->SetFillColor(205,201,201);
		$pdf->MultiCell(189.99, 7, "Terms & Conditions", 1, 'L', 1, 1,
			$pdf->GetX(), $contentLineY);
		$pdf->MultiCell(189.99, $termsAndConditionHeight, $termsAndConditionString,1, 'L', 0, 1,
			$pdf->GetX(), $pdf->GetY());

		if ($module == 'WorkOrder') {
			$agreementString = 'By signing below, I acknowledge that the work detailed in this work order meets my expectations and requirements.';
			$agreementHeight = $agreementString ? $pdf->GetStringHeight($agreementString, 150) : $pdf->GetStringHeight('s', 150);

			$footerY = ceil($pdf->GetY() + $agreementHeight + 11);
			// Are we overshooting the height?
			if($footerY > $this->totalHeightBeforePageNo) {
				$pdf->AddPage();
			}

			$pdf->SetFont('freeserif', '', 12);
			$pdf->MultiCell(150, 7, $agreementString, 0, 'C', 0, 1, 30, $pdf->GetY() + 5);
		}

		//Quotes Conforme
		if ($module == 'Quotes' || $module == 'WorkOrder'
		 || $module == "MaterialsReceivingReport" || $module == "Invoice"
		 || $module == "SalesOrder") {
			$createdByString = $footerViewer->model->values["__CREATEDBY__DATA__"];
			$preparedByString = "Prepared By: ";

			// Calculate total text width
			if ($module == 'Quotes' || $module == "MaterialsReceivingReport" || $module == "Invoice" || $module == "SalesOrder") {
				$createdByStringWidth = $pdf->GetStringWidth($createdByString) + 8;
				$preparedByStringWidth = $pdf->GetStringWidth($preparedByString);
			}
			else {
				$createdByStringWidth = $pdf->GetStringWidth($createdByString) + 2;
				$preparedByStringWidth = $pdf->GetStringWidth($preparedByString);
			}

			if ($module == "MaterialsReceivingReport") {
				$conformeString = "Received By: ";
			}
			else if ($module == "Invoice") {
				$conformeString = "Released By: ";
			}
			else if ($module == "SalesOrder") {
				$conformeString = "Approved By: ";
			}
			else {
				$conformeString = "Conformed By: ";
			}

			$createdBySpace = "";
			$preparedByXPos = 0;

			if ($createdByStringWidth > 37) {
				$createdBySpace = "                     ";
				$preparedByXPos = 34;
			}
			else {
				$createdBySpace = "                               ";
				$preparedByXPos = 39;
			}

			if ($module == "Invoice" || $module == "SalesOrder") {
				if ($module == "Invoice") {
					$conformedByString = $footerViewer->model->values["RELEASED_BY_NAME"];
				}
				else if ($module == "SalesOrder") {
					$conformedByString = $footerViewer->model->values["APPROVED_BY_NAME"];
				}
				$receivedByString = $footerViewer->model->values["RECEIVED_BY_NAME"];

				$conformedByStringWidth = $pdf->GetStringWidth($conformedByString) > 0 ? $pdf->GetStringWidth($conformedByString) + 7 : 40;
				$conformeStringWidth = $pdf->GetStringWidth($conformeString);

				$receivedByStringWidth = $pdf->GetStringWidth($receivedByString) > 0 ? $pdf->GetStringWidth($receivedByString) + 7 : 40;
				$conformeReceivedStringWidth = $pdf->GetStringWidth("Received By: ");

				if ($createdByStringWidth > 37) {
					$conformedByStringWidth = $conformedByStringWidth + 1;
					$conformeStringWidth = $conformeStringWidth + 2;

					if (($pdf->GetStringWidth($conformedByString)) > 0 && $conformedByStringWidth > 37) {
						$conformedByStringWidth = $conformedByStringWidth + 1;
						$receivedByStringWidth = $receivedByStringWidth + 2;
					}
				}
				else {
					if (($pdf->GetStringWidth($conformedByString)) > 0 && $conformedByStringWidth > 37) {
						$conformedByStringWidth = $conformedByStringWidth + 2;
						$receivedByStringWidth = $receivedByStringWidth + 2;
					}
				}
			}
			else if ($module == "MaterialsReceivingReport") {
				$conformedByString = $footerViewer->model->values["RECEIVED_BY_NAME"];

				$conformedByStringWidth = $pdf->GetStringWidth($conformedByString) > 0 ? $pdf->GetStringWidth($conformedByString) + 7 : 40;
				$conformeStringWidth = $pdf->GetStringWidth($conformeString);

				if ($createdByStringWidth > 37) {
					$conformedByStringWidth = $conformedByStringWidth + 1;
					$conformeStringWidth = $conformeStringWidth + 2;

					if (($pdf->GetStringWidth($conformedByString)) > 0 && $conformedByStringWidth > 37) {
						$conformedByStringWidth = $conformedByStringWidth + 1;
					}
				}
				else if (($pdf->GetStringWidth($conformedByString)) > 0 && $conformedByStringWidth > 37) {
					$conformedByStringWidth = $conformedByStringWidth + 2;
				}
			}
			else if ($module == "Quotes" || $module == "WorkOrder") {
				$conformedByString = $footerViewer->model->values["CONFORMED_BY_NAME"];

				$conformedByStringWidth = $pdf->GetStringWidth($conformedByString) > 0 ? $pdf->GetStringWidth($conformedByString) + 7 : 40;
				$conformeStringWidth = $pdf->GetStringWidth($conformeString);

				if ($module == "Quotes") {
					if ($createdByStringWidth > 37) {
						$conformedByStringWidth = $conformedByStringWidth + 1;
						$conformeStringWidth = $conformeStringWidth + 3;
					}
					else if ($pdf->GetStringWidth($conformedByString) > 0) {
						$conformedByStringWidth = $conformedByStringWidth + 2;
					}
				}
				else if ($module == "WorkOrder") {
					if ($createdByStringWidth > 37) {
						$conformedByStringWidth = $conformedByStringWidth - 5;
						$conformeStringWidth = $conformeStringWidth + 3;
					}
					else if ($pdf->GetStringWidth($conformedByString) > 0) {
						$conformedByStringWidth = $conformedByStringWidth - 5;
						$conformeStringWidth = $conformeStringWidth + 1;
					}
					else {
						$conformeStringWidth = $conformeStringWidth + 1;
					}
				}
			}

			$footerY = ceil($pdf->GetY() + 10 + 7 + 5);
			// Are we overshooting the height?
			if($footerY > $this->totalHeightBeforePageNo) {
				$pdf->AddPage();
			}

			$contentLineY = $pdf->GetY() + 10;

			$pdf->SetFont('freeserif', '', 12);
			// Output the prepared by text
			$pdf->MultiCell(180, 7, $preparedByString . $createdByString . $createdBySpace . $conformeString . $conformedByString, 0, 'L', 0, 1, $preparedByXPos, $contentLineY);

			// Get current position after MultiCell
			$x = $pdf->GetX();
			$y = $pdf->GetY();

			$preparedBySpaceWidth = $pdf->GetStringWidth($createdBySpace);

			if ($createdByStringWidth > 37) {
				$preparedByXPos = 38;
			}
			else {
				$preparedByXPos = 43;
			}

			if ($module == "WorkOrder") {
				if ($createdByStringWidth > 37) {
					$preparedByXPos = 34;
					$preparedBySpaceWidth = $preparedBySpaceWidth - 5;
				}
				else {
					$preparedByXPos = 39;
					$preparedBySpaceWidth = $preparedBySpaceWidth - 3;
				}
			}

			// Draw Prepared By Underline
			$pdf->SetLineWidth(0.1);
			$pdf->SetDrawColor(0, 0, 0); // Black color for the line
			$pdf->Line($preparedByXPos+$preparedByStringWidth, $y-1, $preparedByXPos+$preparedByStringWidth+$createdByStringWidth, $y-1);

			// Draw Conformed By Underline
			$pdf->SetLineWidth(0.1);
			$pdf->SetDrawColor(0, 0, 0); // Black color for the line
			$pdf->Line($preparedByXPos+$preparedByStringWidth+$createdByStringWidth+$preparedBySpaceWidth+$conformeStringWidth, $y-1, $preparedByXPos+$preparedByStringWidth+$createdByStringWidth+$preparedBySpaceWidth+$conformeStringWidth+$conformedByStringWidth, $y-1);

			if ($module == "Invoice" || $module == "SalesOrder") {
				$footerY = ceil($pdf->GetY() + 10 + 7 + 5);
				// Are we overshooting the height?
				if($footerY > $this->totalHeightBeforePageNo) {
					$pdf->AddPage();
				}

				$contentLineY = $pdf->GetY() + 10;

				$receivedByXPos = 75;

				// Output the prepared by text
				$pdf->MultiCell(180, 7, 'Received By: ' . $receivedByString, 0, 'L', 0, 1, $receivedByXPos, $contentLineY);

				$receivedByXPos = 79;

				// Get current position after MultiCell
				$x = $pdf->GetX();
				$y = $pdf->GetY();

				// Draw Received By Underline
				$pdf->SetLineWidth(0.1);
				$pdf->SetDrawColor(0, 0, 0); // Black color for the line
				$pdf->Line($receivedByXPos+$conformeReceivedStringWidth, $y-1, $receivedByXPos+$conformeReceivedStringWidth+$receivedByStringWidth, $y-1);
			}
		}

		if ($module == 'PurchaseOrder') {
			$startX = $headerFrame->x + 20;
			$startY = $pdf->GetY() + 8;

			$cellWidth = 25;
			$cellHeight = 10;

			$footerY = ceil($startY + 15);
			// Are we overshooting the height?
			if($footerY > $this->totalHeightBeforePageNo) {
				$pdf->AddPage();
				$startY = $pdf->GetY() + 5;
			}

			$pdf->SetFont('freeserif', '', 12);
			$pdf->MultiCell($cellWidth, $cellHeight, 'Prepared By: ', 0, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x + 20 + $cellWidth - 1;
			$startY = $startY + $cellHeight - 4;

			// Define the underline width
			$underlineWidth = 50; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$cellWidth = $underlineWidth;
			$cellHeight = $cellHeight;

			$startX = $startX;
			$startY = $startY - $cellHeight + 4;

			$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getModule()->getField('smcreatorid')->getDisplayValue($recordModel->get('smcreatorid'))), 0, 'C', 0, 1, $startX, $startY);

			$startX = $endX + 15;
			$startY = $startY;

			$cellWidth = 29;
			$cellHeight = 10;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Approved By: ', 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth - 3;
			$startY = $startY + $cellHeight - 4;

			// Define the underline width
			$underlineWidth = 50; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$cellWidth = $underlineWidth;
			$cellHeight = $cellHeight;

			$startX = $startX;
			$startY = $startY - $cellHeight + 4;

			$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getModule()->getField('approved_by')->getDisplayValue($recordModel->get('approved_by'))), 0, 'C', 0, 1, $startX, $startY);

			$startX = $headerFrame->x + 20;
			$startY = $pdf->GetY() + 5;

			$cellWidth = 25;
			$cellHeight = 10;

			$footerY = ceil($startY + 15);
			// Are we overshooting the height?
			if($footerY > $this->totalHeightBeforePageNo) {
				$pdf->AddPage();
				$startY = $pdf->GetY() + 5;
			}

			$pdf->MultiCell($cellWidth, $cellHeight, 'Received By: ', 0, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x + 20 + $cellWidth - 1;
			$startY = $startY + $cellHeight - 4;

			// Define the underline width
			$underlineWidth = 50; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$cellWidth = $underlineWidth;
			$cellHeight = $cellHeight;

			$startX = $startX;
			$startY = $startY - $cellHeight + 4;

			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('received_by'), 0, 'C', 0, 1, $startX, $startY);

			$startX = $endX + 15;
			$startY = $startY;

			$cellWidth = 30;
			$cellHeight = 10;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Received Date: ', 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth - 3;
			$startY = $startY + $cellHeight - 4;

			// Define the underline width
			$underlineWidth = 50; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$cellWidth = $underlineWidth;
			$cellHeight = $cellHeight;

			$startX = $startX;
			$startY = $startY - $cellHeight + 4;

			$receivedDate = $recordModel->get('cf_929') ? date('Y-m-d', strtotime($recordModel->get('cf_929'))) : '';
			$pdf->MultiCell($cellWidth, $cellHeight, $receivedDate, 0, 'C', 0, 1, $startX, $startY);
		}
	}

	function displayLastPage($parent) {
		// Add last page to take care of footer display
		if($parent->createLastPage()) {
			$this->onSummaryPage = false;
		}
	}

	function drawStatusWaterMark($parent) {
		$pdf = $parent->getPDF();

		$waterMarkPositions=array("30","180");
		$waterMarkRotate=array("45","50","180");

		$pdf->SetFont('Arial','B',50);
		$pdf->SetTextColor(230,230,230);
		$pdf->Rotate($waterMarkRotate[0], $waterMarkRotate[1], $waterMarkRotate[2]);
		$pdf->Text($waterMarkPositions[0], $waterMarkPositions[1], 'created');
		$pdf->Rotate(0);
		$pdf->SetTextColor(0,0,0);
	}
}