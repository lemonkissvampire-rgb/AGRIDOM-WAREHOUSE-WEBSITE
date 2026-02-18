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

class Vtiger_PDF_InvoiceDeliveryReceiptHeaderViewer extends Vtiger_PDF_HeaderViewer {

	function totalHeight($parent) {
		return 0;
	}
	
	function display($parent) {
		$pdf = $parent->getPDF();
		$headerFrame = $parent->getHeaderFrame();
		$recordModel = $parent->recordModel;
		$recordId = $recordModel->getId();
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
			$w = $imageWidth/2.5;
			if($w > 60) {
				$w=60;
			}
			$h = $imageHeight/2.5;
			if($h > 30) {
				$h = 30;
			}

			$cellWidth = $w;
			$cellHeight = $h;

			// Set initial X and Y positions
			$startX = $headerFrame->x + 10; // Adjust this to your desired starting X position
			$startY = $headerFrame->y + 2;

			$pdf->Image($modelColumn0['logo'], $startX, $startY, $cellWidth, $cellHeight);
			$imageHeightInMM = 30;

			$startX = $headerFrame->x + $cellWidth + 5; 
			$startY = $headerFrame->y;

			$cellWidth = $parent->totalWidth - $w - 10;
			$cellHeight = 10;

			$pdf->SetFont('freeserif', 'B', 20);
			$pdf->MultiCell($cellWidth, $cellHeight, $modelColumn0['summary'], 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + $cellHeight;

			$cellWidth = $parent->totalWidth - $w - 10;
			$cellHeight = 20;

			$pdf->SetFont('freeserif', '', 9);
			$pdf->MultiCell($cellWidth, $cellHeight, $modelColumn0['content'], 0, 'C', 0, 1, $startX, $startY);

			$startX = $headerFrame->x;
			$startY = $startY + $cellHeight - 5;

			$cellWidth = 50;
			$cellHeight = 15;

			$pdf->SetFont('freeserif', 'B', 18);
			$pdf->MultiCell($cellWidth, $cellHeight, 'Delivery Receipt', 0, 'L', 0, 1, $startX, $startY);

			$startX = $parent->totalWidth - 60;
			$startY = $startY;

			$cellWidth = 15;
			$cellHeight = 15;

			$pdf->MultiCell($cellWidth, $cellHeight, 'No.', 0, 'L', 0, 1, $startX, $startY);

			$startX = $parent->totalWidth - 48;
			$startY = $startY;

			$cellWidth = 50;
			$cellHeight = 15;

			$pdf->SetTextColor(200, 0, 0);
			$pdf->MultiCell($cellWidth, $cellHeight, str_replace("MIS", "", $recordModel->get('invoice_no')), 0, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x;
			$startY = $startY + 12;

			$cellWidth = 29;
			$cellHeight = 10;

			$pdf->SetTextColor(0, 0, 0);
			$pdf->SetFont('freeserif', '', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, 'DELIVERED to: ', 0, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x + $cellWidth - 1;
			$startY = $startY + $cellHeight - 4;

			// Define the underline width
			$underlineWidth = 90; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$cellWidth = $underlineWidth;
			$cellHeight = $cellHeight;

			$startX = $startX;
			$startY = $startY - $cellHeight + 4;

			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('delivered_to'), 0, 'C', 0, 1, $startX, $startY);

			$cellWidth = 11;
			$cellHeight = $cellHeight;

			$startX = $startX + $underlineWidth + 5;
			$startY = $startY;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Date: ', 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth - 1;
			$startY = $startY + $cellHeight - 4;

			// Define the underline width
			$underlineWidth = ($parent->totalWidth - $startX) + ($cellWidth - 13); // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$cellWidth = $underlineWidth;
			$cellHeight = $cellHeight;

			$startX = $startX;
			$startY = $startY - $cellHeight + 4;

			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('delivery_date'), 0, 'C', 0, 1, $startX, $startY);

			$startX = $headerFrame->x;
			$startY = $startY + 6;

			$cellWidth = 16;
			$cellHeight = 10;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Address: ', 0, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x + $cellWidth - 1;
			$startY = $startY + $cellHeight - 4;

			// Define the underline width
			$underlineWidth = 103; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$cellWidth = $underlineWidth;
			$cellHeight = $cellHeight;

			$startX = $startX;
			$startY = $startY - $cellHeight + 4;

			$billingAddress = '';
			$billingStreet = $recordModel->get('bill_street') ? $recordModel->get('bill_street') : '';
			$billingCity = $recordModel->get('bill_city') ? $recordModel->get('bill_city') : '';
			$billingCountry = $recordModel->get('bill_country') ? $recordModel->get('bill_country') : '';

			if ($billingStreet) {
				$billingAddress = $billingAddress . $billingStreet;
			}
			if ($billingCity) {
				if ($billingAddress) {
					$billingAddress = $billingAddress . ', ' . $billingCity;
				}
				else {
					$billingAddress = $billingAddress . $billingCity;
				}
			}
			if ($billingCountry) {
				if ($billingAddress) {
					$billingAddress = $billingAddress . ', ' . $billingCountry;
				}
				else {
					$billingAddress = $billingAddress . $billingCountry;
				}
			}

			$pdf->MultiCell($cellWidth, $cellHeight, $billingAddress, 0, 'C', 0, 1, $startX, $startY);

			$cellWidth = 13;
			$cellHeight = $cellHeight;

			$startX = $startX + $underlineWidth + 5;
			$startY = $startY;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Terms: ', 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth - 1;
			$startY = $startY + $cellHeight - 4;

			// Define the underline width
			$underlineWidth = ($parent->totalWidth - $startX) + ($cellWidth - 15); // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$cellWidth = $underlineWidth;
			$cellHeight = $cellHeight;

			$startX = $startX;
			$startY = $startY - $cellHeight + 4;

			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('invoicedeliveryreceiptterms'), 0, 'C', 0, 1, $startX, $startY);

			$startX = $headerFrame->x;
			$startY = $startY + 6;

			$cellWidth = 10;
			$cellHeight = 10;

			$pdf->MultiCell($cellWidth, $cellHeight, 'TIN: ', 0, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x + $cellWidth - 1;
			$startY = $startY + $cellHeight - 4;

			// Define the underline width
			$underlineWidth = 109; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$cellWidth = $underlineWidth;
			$cellHeight = $cellHeight;

			$startX = $startX;
			$startY = $startY - $cellHeight + 4;

			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('delivery_tin'), 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX + $underlineWidth + 5;
			$startY = $startY;

			$cellWidth = 16;
			$cellHeight = $cellHeight;

			$pdf->MultiCell($cellWidth, $cellHeight, 'P.O. No: ', 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth - 1;
			$startY = $startY + $cellHeight - 4;

			// Define the underline width
			$underlineWidth = ($parent->totalWidth - $startX) + ($cellWidth - 18); // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$cellWidth = $underlineWidth;
			$cellHeight = $cellHeight;

			$startX = $startX;
			$startY = $startY - $cellHeight + 4;

			$sql = "SELECT GROUP_CONCAT(vtiger_purchaseorder.purchaseorder_no SEPARATOR ', ') AS purchaseorder_nos
					FROM vtiger_crmentity
					INNER JOIN vtiger_crmentityrel ON vtiger_crmentity.crmid = vtiger_crmentityrel.crmid
					INNER JOIN vtiger_purchaseorder ON vtiger_crmentityrel.relcrmid = vtiger_purchaseorder.purchaseorderid
					WHERE vtiger_crmentityrel.crmid = ?";
			$params = array($recordId);
			$result = $adb->pquery($sql, $params);
			$relatedPONos = $result->fields[0] ? $result->fields[0] : '';

			$pdf->MultiCell($cellWidth, $cellHeight, $relatedPONos, 0, 'C', 0, 1, $startX, $startY);

			$parent->headerViewer->totalHeightHeader = $pdf->GetY();

			$startX = $headerFrame->x;
			$startY = $parent->totalHeightBeforePageNo - 75;
			$preparedByStartY = $startY;

			$cellWidth = 40;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', 'B', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, 'Prepared by:', 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 20;

			// Define the underline width
			$underlineWidth = 50; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$startX = $startX;
			$startY = $startY - 7;

			$cellWidth = $underlineWidth;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', '', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('prepared_by')), 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 7;

			$cellWidth = $underlineWidth;
			$cellHeight = 7;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Print name and signature', 0, 'C', 0, 1, $startX, $startY);

			$startX = $headerFrame->x;
			$startY = $startY + 12;

			$cellWidth = 40;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', 'B', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, 'Approved by:', 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 20;

			// Define the underline width
			$underlineWidth = 50; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$startX = $startX;
			$startY = $startY - 7;

			$cellWidth = $underlineWidth;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', '', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('approved_by')), 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 7;

			$cellWidth = $underlineWidth;
			$cellHeight = 7;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Print name and signature', 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX + $endX + 5;
			$startY = $preparedByStartY;

			$cellWidth = 40;
			$cellHeight = 7;		

			$pdf->SetFont('freeserif', 'B', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, 'Delivered by:', 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 20;

			// Define the underline width
			$underlineWidth = 50; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$startX = $startX;
			$startY = $startY - 7;

			$cellWidth = $underlineWidth;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', '', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('delivered_by')), 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 7;

			$cellWidth = $underlineWidth;
			$cellHeight = 7;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Print name and signature', 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 12;

			$cellWidth = 20;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', 'B', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, 'Plate No.', 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth - 3;
			$startY = $startY + 6;

			// Define the underline width
			$underlineWidth = 33; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$startX = $startX;
			$startY = $startY - 7;

			$cellWidth = 33;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', '', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('vehicle_plate_no'), 0, 'C', 0, 1, $startX, $startY);

			$startX = $endX + 12;
			$startY = $parent->totalHeightBeforePageNo - 75;

			$cellWidth = 60;
			$cellHeight = 15;

			$pdf->SetFont('freeserif', 'B', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, "Received the above merchandise in good order and condition.\n\nBy:", 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + $cellHeight + 15;

			// Define the underline width
			$underlineWidth = 60; // Adjust as needed

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			// Draw the underline (startX + text width, same Y position)
			$pdf->Line($startX, $startY, $endX, $endY);

			$startX = $startX;
			$startY = $startY - 7;

			$cellWidth = 60;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', '', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('delivered_to'), 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 7;

			$cellWidth = 60;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', '', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, "Customer Signature over Print Name", 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX - 72;
			$startY = $startY + 15;

			$cellWidth = 130;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', 'B', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, "\"THIS DOCUMENT IS NOT VALID FOR CLAIM OF INPUT TAXES\"", 0, 'R', 0, 1, $startX, $startY);

			$startX = $startX + 15;
			$startY = $startY + 5;

			$cellWidth = 115;
			$cellHeight = 7;

			$pdf->MultiCell($cellWidth, $cellHeight, "THIS DELIVERY RECEIPT SHALL BE VALID FOR FIVE (5) YEARS FROM THE DATE OF ATP", 0, 'R', 0, 1, $startX, $startY);

			$pdf->SetFont('freeserif', '', 11);
		}	
	}
}
