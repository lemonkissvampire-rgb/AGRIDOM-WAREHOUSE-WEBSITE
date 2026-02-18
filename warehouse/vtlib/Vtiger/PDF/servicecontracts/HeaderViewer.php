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

class Vtiger_PDF_ServiceContractsHeaderViewer extends Vtiger_PDF_HeaderViewer {

	function totalHeight($parent) {
		return 0;
	}
	
	function display($parent) {
		$pdf = $parent->getPDF();
		$headerFrame = $parent->getHeaderFrame();
		$recordModel = $parent->recordModel;
		$moduleModel = $parent->moduleModel;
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

			$pdf->SetFont('freeserif', 'B');
			$contentHeight = $pdf->GetStringHeight( $modelColumn0['summary'], $headerColumnWidth);
			$pdf->MultiCell($headerColumnWidth, $contentHeight, $modelColumn0['summary'], 0, 'L', 0, 1, 
				$headerFrame->x, $imageHeightInMM-2);
			
			$pdf->SetFont('freeserif', '');
			$contentHeight = $pdf->GetStringHeight( $modelColumn0['content'], $headerColumnWidth);			
			$pdf->MultiCell($headerColumnWidth, $contentHeight, $modelColumn0['content'], 0, 'L', 0, 1, 
				$headerFrame->x, $pdf->GetY());

			$parent->headerViewer->totalHeightHeader = $pdf->GetY();

			$pdf->SetFont('freeserif', '');
			$pdf->MultiCell(60, 7, ' ' . Vtiger_Field_Model::getInstance('contract_no', $moduleModel)->get('label')
			. ': ' . $recordModel->get('contract_no'), 1, 'L', 0, 1, 130, $headerFrame->y);

			$pdf->SetFont('freeserif', '');
			$pdf->MultiCell(60, 7, ' Date: ' . $recordModel->get('form_date'), 1, 'L', 0, 1, 130, $pdf->GetY());

			$pdf->SetFont('freeserif', 'B', 25);
			$pdf->MultiCell(110, 10, "Service Completion and\nAcceptance Report", 0, 'C', 0, 1, 70, $pdf->GetY() + 5);
			$pdf->SetFont('freeserif', '', 10);
		}	
	}
}
