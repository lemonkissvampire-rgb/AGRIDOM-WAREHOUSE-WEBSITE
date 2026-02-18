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

class Vtiger_PDF_TechnicalReleasingHeaderViewer extends Vtiger_PDF_HeaderViewer {

	function totalHeight($parent) {
		$height = 100;
		
		if($this->onEveryPage) return $height;
		if($this->onFirstPage && $parent->onFirstPage()) $height;
		return 0;
	}
	
	function display($parent) {
		$pdf = $parent->getPDF();
		$headerFrame = $parent->getHeaderFrame();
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

			$pdf->SetFont('freeserif', 'B', 10);
			$contentHeight = $pdf->GetStringHeight( $modelColumn0['summary'], $headerColumnWidth);
			$pdf->MultiCell($headerColumnWidth, $contentHeight, $modelColumn0['summary'], 0, 'L', 0, 1, 
				$headerFrame->x, $imageHeightInMM-5);
			
			$pdf->SetFont('freeserif', '', 9);
			$contentHeight = $pdf->GetStringHeight( $modelColumn0['content'], $headerColumnWidth);			
			$pdf->MultiCell($headerColumnWidth, $contentHeight, $modelColumn0['content'], 0, 'L', 0, 1, 
				$headerFrame->x, $pdf->GetY());

			$this->totalHeightHeader = $pdf->GetY();
		}
				
			/*
			// Column 2
			$offsetX = 5;
			$offsetY = 13;
			$pdf->SetY($headerFrame->y);

			$modelColumn1 = $modelColumns[1];
			
			
			foreach($modelColumn1 as $label => $value) {

				if(!empty($value) && $label != "Contact Name") {
					$pdf->SetFont('freeserif', 'B');
					$pdf->SetFillColor(205,201,201);
					if ($label == "Customer Name")
						$pdf->MultiCell($headerColumnWidth-$offsetX, 7, $label, 1, 'C', 1, 1, $headerFrame->x+$headerColumnWidth+$offsetX, $pdf->GetY());
					else
						$pdf->MultiCell($headerColumnWidth-$offsetX, 7, $label, 1, 'C', 1, 1, $headerFrame->x+$headerColumnWidth+$offsetX, $pdf->GetY()+$offsetY);

					$pdf->SetFont('freeserif', '');
					$pdf->MultiCell($headerColumnWidth-$offsetX, 7, $value, 1, 'C', 0, 1, $headerFrame->x+$headerColumnWidth+$offsetX, $pdf->GetY());
					$offsetY = 2;
				}
			}

			$modelColumn2 = $modelColumns[2];

			foreach($modelColumn2 as $label => $value) {
				if(!empty($value)) {
					if($label=='Billing Address')	{
					$pdf->SetFont('freeserif', 'B');
					$pdf->SetFillColor(205,201,201);
					$pdf->MultiCell($headerColumnWidth-$offsetX, 7, $label, 1, 'C', 1, 1, $headerFrame->x+$headerColumnWidth+$offsetX, $pdf->GetY()+$offsetY);
					
					$pdf->SetFont('freeserif', '');
					$pdf->MultiCell($headerColumnWidth-$offsetX, 7, trim($value), 1, 'C', 0, 1, $headerFrame->x+$headerColumnWidth+$offsetX, $pdf->GetY());
					$offsetY = 2;
					}
				}
			}

			if (stripos($this->model->get('title'), "Quote") !== false) {
				$pdf->SetFont('freeserif', 'B', 30);
				$pdf->MultiCell(55, 35, "Quotation", 0, 'C', 0, 1, $headerFrame->x+$headerColumnWidth+$offsetX, $pdf->GetY() + 10);
				$pdf->SetFont('freeserif', '', 10);
			}
			else if (stripos($this->model->get('title'), "Material Issuance") !== false) {
				$pdf->SetFont('freeserif', 'B', 30);
				$pdf->MultiCell(110, 35, "Material Issuance Slip", 0, 'C', 0, 1, 50, $pdf->GetY()+1);
				$pdf->SetFont('freeserif', '', 10);
			}

			// Column 3
			$offsetX = 5;
			$offsetY = 4;
			
			$modelColumn2 = $modelColumns[2];
			
			$pdf->SetFont('freeserif', '');
			$pdf->MultiCell($headerColumnWidth-$offsetX, 7, str_replace("Material Issuance Slip","MIS No",$this->model->get('title')), 1, 'L', 0, 1, $headerFrame->x+$headerColumnWidth*2.0+$offsetX,
					10);

			foreach($modelColumn2 as $label => $value) {
				$pdf->SetFont('freeserif', '');
				if($label == "Quote Stage") {
					$pdf->MultiCell($headerColumnWidth-$offsetX, 7, "Status" . ": " . $value, 1, 'L', 0, 1, $headerFrame->x+$headerColumnWidth*2.0+$offsetX, $pdf->GetY());
				}
				if(is_array($value)) {
					foreach($value as $l => $v) {
						if($l == "Issued Date")
							$pdf->MultiCell($headerColumnWidth-$offsetX, 7, $l . ": " . $v, 1, 'L', 0, 1, $headerFrame->x+$headerColumnWidth*2.0+$offsetX, $pdf->GetY());
					}
				}
			} 
			
			$footerViewer = $parent->footerViewer;
			$descriptionString = $footerViewer->model->values["__DES__DATA__"];
			$descriptionHeight = $pdf->GetStringHeight($descriptionString, $headerFrame->w);
			$pdf->SetFont('freeserif', 'B');
			$pdf->MultiCell($headerColumnWidth-$offsetX, 7, "Notes", 1, 'C', 1, 1, $headerFrame->x+$headerColumnWidth*2.0+$offsetX, $pdf->GetY()+5);
			$pdf->SetFont('freeserif', '');
			$pdf->MultiCell($headerColumnWidth-$offsetX, $descriptionHeight, $descriptionString, 1, 'C', 0, 1, $headerFrame->x+$headerColumnWidth*2.0+$offsetX, $pdf->GetY());

			$pdf->setFont('freeserif', '');

			// Add the border cell at the end
			// This is required to reset Y position for next write
			$pdf->MultiCell($headerFrame->w, $headerFrame->h-$headerFrame->y, "", 0, 'L', 0, 1, $headerFrame->x, $headerFrame->y);
		}	
		*/
	}
	
}
