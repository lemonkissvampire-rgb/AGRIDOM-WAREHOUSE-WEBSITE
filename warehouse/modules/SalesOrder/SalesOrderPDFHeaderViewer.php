<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
	include_once 'vtlib/Vtiger/PDF/inventory/HeaderViewer.php';

	class SalesOrderPDFHeaderViewer extends Vtiger_PDF_InventoryHeaderViewer {

		function display($parent) {
			$pdf = $parent->getPDF();
			$headerFrame = $parent->getHeaderFrame();
			if($this->model) {
				$headerColumnWidth = $headerFrame->w/3.0;

				$modelColumns = $this->model->get('columns');

				// Column 1
				$offsetX = 5;

				$modelColumnLeft = $modelColumns[0];

				list($imageWidth, $imageHeight, $imageType, $imageAttr) = getimagesize($modelColumnLeft['logo']);
				//division because of mm to px conversion
				$w = $imageWidth/3;
				if($w > 60) {
					$w=60;
				}
				$h = $imageHeight/3;
				if($h > 30) {
					$h = 30;
				}
				$pdf->Image($modelColumnLeft['logo'], $headerFrame->x, $headerFrame->y, $w, $h);
				$imageHeightInMM = 30;

				$pdf->SetFont('freeserif', 'B');
				$contentHeight = $pdf->GetStringHeight( $modelColumnLeft['summary'], $headerColumnWidth);
				$pdf->MultiCell($headerColumnWidth, $contentHeight, $modelColumnLeft['summary'], 0, 'L', 0, 1,
					$headerFrame->x, $imageHeightInMM-2);

				$pdf->SetFont('freeserif', '');
				$contentHeight = $pdf->GetStringHeight( $modelColumnLeft['content'], $headerColumnWidth);
				$pdf->MultiCell($headerColumnWidth, $contentHeight, $modelColumnLeft['content'], 0, 'L', 0, 1,
					$headerFrame->x, $pdf->GetY());
				
				$this->totalHeightHeader = $pdf->GetY();

				if(!empty($modelColumnLeft['fieldvalue'])) {
					$pdf->SetFont('freeserif', 'B');
					$pdf->SetFillColor(205,201,201);
					$height = $pdf->GetStringHeight($modelColumnLeft['fieldlabel'], $headerColumnWidth);
					$pdf->MultiCell($headerColumnWidth, 7, $modelColumnLeft['fieldlabel'], 1, 'C', 1, 1, $headerFrame->x, $pdf->GetY()+2);

					$pdf->SetFont('freeserif', '');
					$height = $pdf->GetStringHeight($modelColumnLeft['fieldvalue'], $headerColumnWidth);
					$pdf->MultiCell($headerColumnWidth, 7, $modelColumnLeft['fieldvalue'], 1, 'C', 0, 1, $headerFrame->x, $pdf->GetY());
				}

				// Column 2
				$offsetX = 5;
				$offsetY = 13;
				$pdf->SetY($headerFrame->y);

				$modelColumnCenter = $modelColumns[1];

				foreach($modelColumnCenter as $label => $value) {

					if(!empty($value)) {
						$pdf->SetFont('freeserif', 'B');
						$pdf->SetFillColor(205,201,201);
						if ($label == "Subject")
							$pdf->MultiCell($headerColumnWidth-$offsetX, 7, $label, 1, 'C', 1, 1, $headerFrame->x+$headerColumnWidth+$offsetX, $pdf->GetY());
						else
							$pdf->MultiCell($headerColumnWidth-$offsetX, 7, $label, 1, 'C', 1, 1, $headerFrame->x+$headerColumnWidth+$offsetX, $pdf->GetY()+$offsetY);

						$pdf->SetFont('freeserif', '');
						$pdf->MultiCell($headerColumnWidth-$offsetX, 7, $value, 1, 'C', 0, 1, $headerFrame->x+$headerColumnWidth+$offsetX, $pdf->GetY());
						$offsetY = 2;
					}
				}

				$modelColumnRight = $modelColumns[2];

				/*
				foreach($modelColumnRight as $label => $value) {
					if(!is_array($value) & $label == "Billing Address") {

					$pdf->SetFont('freeserif', 'B');
					$pdf->SetFillColor(205,201,201);
					$pdf->MultiCell($headerColumnWidth-$offsetX, 7, $label, 1, 'C', 1, 1, $headerFrame->x+$headerColumnWidth+$offsetX,
						$pdf->GetY()+$offsetY);

					$pdf->SetFont('freeserif', '');
					$pdf->MultiCell($headerColumnWidth-$offsetX, 7, $value, 1, 'C', 0, 1, $headerFrame->x+$headerColumnWidth+$offsetX,
						$pdf->GetY());
					}
				}
				*/

				if ($this->totalHeightHeader < $pdf->GetY()) {
					$this->totalHeightHeader = $pdf->GetY();
				}

				// Column 3
				$offsetX = 5;
				$offsetY = 4;

				$modelColumnRight = $modelColumns[2];

				$pdf->SetFont('freeserif', '');
				$pdf->MultiCell($headerColumnWidth-$offsetX, 7, str_replace("Order Slip","OS No",$this->model->get('title')), 1, 'L', 0, 1, $headerFrame->x+$headerColumnWidth*2.0+$offsetX,
					10);

				foreach($modelColumnRight as $label => $value) {
					if(is_array($value)) {
						$pdf->SetFont('freeserif', '');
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

				if ($this->totalHeightHeader < $pdf->GetY()) {
					$this->totalHeightHeader = $pdf->GetY();
				}

				$pdf->SetFont('freeserif', 'B', 25);
				$pdf->MultiCell(55, 10, "Order Slip", 0, 'C', 0, 1, 75, $this->totalHeightHeader + 1);
				$pdf->SetFont('freeserif', '', 10);

				if ($this->totalHeightHeader < $pdf->GetY()) {
					$this->totalHeightHeader = $pdf->GetY();
				}

				$pdf->setFont('freeserif', '');

				// Add the border cell at the end
				// This is required to reset Y position for next write
				$pdf->MultiCell($headerFrame->w, $headerFrame->h-$headerFrame->y, "", 0, 'L', 0, 1, $headerFrame->x, $headerFrame->y);
			}
		}
}
?>