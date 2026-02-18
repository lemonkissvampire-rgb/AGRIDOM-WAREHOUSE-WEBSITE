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

class Vtiger_PDF_InventoryHeaderViewer extends Vtiger_PDF_HeaderViewer {

	function totalHeight($parent) {
		$height = 100;
		
		if($this->onEveryPage) return $height;
		if($this->onFirstPage && $parent->onFirstPage()) $height;
		return 0;
	}
	
	function display($parent) {
		$module = $_GET['module'];
		$recordId = $_GET['record'];
		$recordModel = $parent->recordModel;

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

			$pdf->SetFont('freeserif', 'B');
			$contentHeight = $pdf->GetStringHeight( $modelColumn0['summary'], $headerColumnWidth);
			$pdf->MultiCell($headerColumnWidth, $contentHeight, $modelColumn0['summary'], 0, 'L', 0, 1, 
				$headerFrame->x, $imageHeightInMM-2);
			
			$pdf->SetFont('freeserif', '');
			$contentHeight = $pdf->GetStringHeight( $modelColumn0['content'], $headerColumnWidth);			
			$pdf->MultiCell($headerColumnWidth, $contentHeight, $modelColumn0['content'], 0, 'L', 0, 1, 
				$headerFrame->x, $pdf->GetY());

			$this->totalHeightHeader = $pdf->GetY();
				
			// Column 2
			$offsetX = 5;
			$offsetY = 13;
			$pdf->SetY($headerFrame->y);

			$modelColumn1 = $modelColumns[1];
			
			foreach($modelColumn1 as $label => $value) {

				if(!empty($value) && $label != "Contact Name") {
					$pdf->SetFont('freeserif', 'B');
					$pdf->SetFillColor(205,201,201);
					if ($label == "Customer Name" || $label == 'Vendor Name')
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
					if($label=='Billing Address' || $label=='Ship To')	{
					$pdf->SetFont('freeserif', 'B');
					$pdf->SetFillColor(205,201,201);
					$pdf->MultiCell($headerColumnWidth-$offsetX, 7, $label, 1, 'C', 1, 1, $headerFrame->x+$headerColumnWidth+$offsetX, $pdf->GetY()+$offsetY);
					
					$pdf->SetFont('freeserif', '');
					$pdf->MultiCell($headerColumnWidth-$offsetX, 7, trim($value), 1, 'C', 0, 1, $headerFrame->x+$headerColumnWidth+$offsetX, $pdf->GetY());
					$offsetY = 2;
					}
				}
			}

			if ($this->totalHeightHeader < $pdf->GetY()) {
				$this->totalHeightHeader = $pdf->GetY();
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
				if($label == "Payment Terms" || $label == "Date Start" || $label == "Sales Personnel") {
					$pdf->MultiCell($headerColumnWidth-$offsetX, 7, $label . ": " . $value, 1, 'L', 0, 1, $headerFrame->x+$headerColumnWidth*2.0+$offsetX, $pdf->GetY());
				}
				if(is_array($value)) {
					foreach($value as $l => $v) {
						if($l == "Issued Date")
							$pdf->MultiCell($headerColumnWidth-$offsetX, 7, $l . ": " . $v, 1, 'L', 0, 1, $headerFrame->x+$headerColumnWidth*2.0+$offsetX, $pdf->GetY());
					}
				}
			}

			if ($module == 'PurchaseOrder') {
				$pdf->MultiCell($headerColumnWidth-$offsetX, 7, "Issued Date: " . date('Y-m-d'), 1, 'L', 0, 1, $headerFrame->x+$headerColumnWidth*2.0+$offsetX, $pdf->GetY());
				$pdf->MultiCell($headerColumnWidth-$offsetX, 7, "Requested Date: " . date('Y-m-d', strtotime($recordModel->get('createdtime'))), 1, 'L', 0, 1, $headerFrame->x+$headerColumnWidth*2.0+$offsetX, $pdf->GetY());
				$pdf->MultiCell($headerColumnWidth-$offsetX, 7, "Terms: " . $recordModel->get('purchaseorderterms'), 1, 'L', 0, 1, $headerFrame->x+$headerColumnWidth*2.0+$offsetX, $pdf->GetY());
				$deliveryDueDate = $recordModel->get('duedate') ? date('Y-m-d', strtotime($recordModel->get('duedate'))) : '';
				$pdf->MultiCell($headerColumnWidth-$offsetX, 7, "Delivery Due Date: " . $deliveryDueDate, 1, 'L', 0, 1, $headerFrame->x+$headerColumnWidth*2.0+$offsetX, $pdf->GetY());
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

			if ($module == 'Quotes') {
				$pdf->SetFont('freeserif', 'B', 25);
				$pdf->MultiCell(55, 10, "Quotation", 0, 'C', 0, 1, $headerFrame->x+$headerColumnWidth+$offsetX, $this->totalHeightHeader + 1);
				$pdf->SetFont('freeserif', '', 10);
			}
			else if ($module == 'Invoice') {
				$pdf->SetFont('freeserif', 'B', 25);
				$pdf->MultiCell(110, 10, "Material Issuance Slip", 0, 'C', 0, 1, 50, $this->totalHeightHeader + 1);
				$pdf->SetFont('freeserif', '', 10);
			}
			else if ($module == 'WorkOrder') {
				$pdf->SetFont('freeserif', 'B', 25);
				$pdf->MultiCell(100, 10, "Service Work Order", 0, 'C', 0, 1, $headerFrame->x+45, $this->totalHeightHeader + 1);
				$pdf->SetFont('freeserif', '', 10);
			}
			else if ($module == 'MaterialsReceivingReport') {
				$pdf->SetFont('freeserif', 'B', 25);
				$pdf->MultiCell(140, 10, "Materials Receiving Report", 0, 'C', 0, 1, 35, $this->totalHeightHeader + 1);
				$pdf->SetFont('freeserif', '', 10);
			}
			else if ($module == 'PurchaseOrder') {
				$pdf->SetFont('freeserif', 'B', 25);
				$pdf->MultiCell(140, 10, "Purchase Order", 0, 'C', 0, 1, $headerFrame->x+29, $this->totalHeightHeader + 1);
				$pdf->SetFont('freeserif', '', 10);
			}

			if ($this->totalHeightHeader < $pdf->GetY()) {
				$this->totalHeightHeader = $pdf->GetY();
			}

			$pdf->setFont('freeserif', '');

			// Add the border cell at the end
			// This is required to reset Y position for next write
			$pdf->MultiCell($headerFrame->w, $headerFrame->h-$headerFrame->y, "", 0, 'L', 0, 1, $headerFrame->x, $headerFrame->y);
		}	
	}

	function displayPurchaseOrderHeader($parent) {
		$module = $_GET['module'];
		$recordId = $_GET['record'];
		$recordModel = $parent->recordModel;

		global $adb;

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

			$startX = $headerFrame->x;
			$startY = $headerFrame->y;
	
			$cellWidth = 70;
			$cellHeight = 20;

			$pdf->Image($modelColumn0['logo'], $startX, $startY, $cellWidth, $cellHeight);

			$startX = $startX + $cellWidth + 5;
			$startY = $startY;

			$cellWidth = 110;
			$cellHeight = 7;

			$pdf->MultiCell($cellWidth, $cellHeight, $modelColumn0['address'], 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + $cellHeight + 3;

			$cellWidth = $cellWidth;
			$cellHeight = $cellHeight;

			$pdf->MultiCell($cellWidth, $cellHeight, $modelColumn0['contact_info'], 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 6;

			$cellWidth = $cellWidth;
			$cellHeight = $cellHeight;

			$pdf->MultiCell($cellWidth, $cellHeight, $modelColumn0['ids'], 0, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x;
			$startY = $headerFrame->y + 20 + 10;

			$cellWidth = 70;
			$cellHeight = 20;

			$pdf->SetFont('freeserif', 'B', 25);
			$pdf->MultiCell($cellWidth, $cellHeight, "Purchase Order", 0, 'L', 0, 1, $startX, $startY);
			$pdf->SetFont('freeserif', '', 10);

			$startX = $parent->totalWidth - 50;
			$startY = $startY - 3;

			$cellWidth = 30;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', 'B', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, "Date", 1, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + $cellHeight;

			$cellWidth = 30;
			$cellHeight = 7;

			$dt = new DateTime('now', new DateTimeZone('Asia/Manila'));

			$pdf->SetFont('freeserif', '', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, $dt->format('m/d/Y'), 1, 'C', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$startY = $startY - $cellHeight;

			$cellWidth = 30;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', 'B', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, "PO. No.", 1, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + $cellHeight;

			$cellWidth = 30;
			$cellHeight = 7;

			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('purchaseorder_no'), 1, 'C', 0, 1, $startX, $startY);

			$startX = $headerFrame->x;
			$startY = $startY + $cellHeight + 2;

			$cellWidth = 15;
			$cellHeight = 7;

			$pdf->MultiCell($cellWidth, $cellHeight, "Vendor", 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 5 + 5;

			$cellWidth = 70;
			$cellHeight = 30;

			$pdf->SetFont('freeserif', '', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('vendor_address'), 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX + 110;
			$startY = $startY - 5 - 5;

			$cellWidth = 15;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', 'B', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, "Ship To", 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 5 + 5;

			$cellWidth = 70;
			$cellHeight = 15;

			$shippingAddress = '';
			$shipStreet = $recordModel->get('ship_street') ? $recordModel->get('ship_street') : '';
			$shipPOBox = $recordModel->get('ship_pobox') ? ', ' . $recordModel->get('ship_pobox') : '';
			$shipCity = $recordModel->get('ship_city') ? ', ' . $recordModel->get('ship_city') : '';
			$shipPostalCode = $recordModel->get('ship_code') ? ', ' . $recordModel->get('ship_code') : '';
			$shipState = $recordModel->get('ship_state') ? ' ' . $recordModel->get('ship_state') : '';
			$shipCountry = $recordModel->get('ship_country') ? ', ' . $recordModel->get('ship_country') : '';
			$shippingAddress = $shipStreet . $shipPOBox . $shipCity . $shipPostalCode . $shipState . $shipCountry;

			$pdf->SetFont('freeserif', '', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, $shippingAddress, 0, 'L', 0, 1, $startX, $startY);

			$startX = $parent->totalWidth - 95;
			$startY = $startY + $cellHeight + 5;

			$cellWidth = 35;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', 'B', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, "Date Requested", 1, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + $cellHeight;

			$cellWidth = 35;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', '', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, date('m/d/Y', strtotime($recordModel->get('createdtime'))), 1, 'C', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$startY = $startY - $cellHeight;

			$cellWidth = 35;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', 'B', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, "Terms", 1, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + $cellHeight;

			$cellWidth = 35;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', '', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('purchaseorderterms'), 1, 'C', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$startY = $startY - $cellHeight;

			$cellWidth = 35;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', 'B', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, "Delivery Due Date", 1, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + $cellHeight;

			$cellWidth = 35;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', '', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, date('m/d/Y', strtotime($recordModel->get('duedate'))), 1, 'C', 0, 1, $startX, $startY);

			$startX = $headerFrame->x;
			$startY = $startY;

			$cellWidth = 10;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', 'B', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, "TIN", 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$startY = $startY;

			$cellWidth = 70;
			$cellHeight = 7;

			$vendorTIN = '';
			if ($recordModel->get('vendor_id') > 0) {
				$vendorRecordModel = Vtiger_Record_Model::getInstanceById($recordModel->get('vendor_id'), 'Vendors');
				$vendorTIN = $vendorRecordModel->get('tin');
			}

			$pdf->SetFont('freeserif', '', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, $vendorTIN, 0, 'L', 0, 1, $startX, $startY);

			$this->totalHeightHeader = $startY + 10;

			$startX = $headerFrame->x + 2;
			$startY = $parent->totalHeightBeforePageNo - 102;

			$cellWidth = 15;
			$cellHeight = 5;

			$pdf->SetFont('freeserif', 'B', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, 'Notes:', 0, 'C', 0, 1, $startX, $startY);

			$startX = $headerFrame->x + $cellWidth;
			$startY = $startY;

			$cellWidth = 120 - 15;
			$cellHeight = 5;

			$notes = $recordModel->get('description');
			if (strlen($notes) > 60) {
				$notes = substr($notes, 0, 57) . '...';
			}

			$pdf->SetFont('freeserif', '', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, $notes, 0, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x + 120 + 20;
			$startY = $startY;

			$cellWidth = 20;
			$cellHeight = 5;

			$pdf->SetFont('freeserif', 'B', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, 'Input VAT:', 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth - 1;
			$startY = $startY;

			$cellWidth = $parent->totalWidth - 120 - 24 - $cellWidth;
			$cellHeight = 5;

			$taxAmount = (float) $recordModel->get('pre_tax_total') * (((float) $recordModel->get('tax1')) / 100);
			$pdf->SetFont('freeserif', '', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, number_format($taxAmount, 2), 0, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x;
			$startY = $parent->totalHeightBeforePageNo - 95;

			$cellWidth = 120;
			$cellHeight = 62;

			$pdf->SetFont('freeserif', 'B', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, 'TERMS AND CONDITIONS:', 1, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x;
			$startY = $startY + 7;

			$cellWidth = 120;
			$cellHeight = 40;

			$pdf->SetFont('freeserif', '', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('terms_conditions'), 0, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x + $cellWidth;
			$startY = $parent->totalHeightBeforePageNo - 95;

			$cellWidth = $parent->totalWidth - $cellWidth;
			$cellHeight = 15;

			$pdf->SetFont('freeserif', 'B', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, "\nTOTAL:  PHP " . number_format($recordModel->get('hdnGrandTotal'), 2), 1, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + $cellHeight;

			$cellWidth = $cellWidth;
			$cellHeight = 62 - $cellHeight;

			$pdf->SetFont('freeserif', '', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, '', 1, 'C', 0, 1, $startX, $startY);

			$startX = $startX + 2;
			$startY = $startY + 5;

			$cellWidth = 25;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', '', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, 'Prepared By:', 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$startY = $startY - 2;

			$cellWidth = $parent->totalWidth - 120 - $cellWidth;
			$cellHeight = 7;

			$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('smcreatorid')), 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 6;

			$cellWidth = $cellWidth;
			$cellHeight = 7;

			if ($recordModel->get('smcreatorid') > 0) {
				$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('smcreatorid'));
				$userRoleName = $userRecordModel->getUserRoleName();

				if ($userRecordModel->get('esign_photo') > 0) {
					$sql = "SELECT path, storedname 
					FROM vtiger_attachments 
					WHERE attachmentsid = ?";
					$params = array($userRecordModel->get('esign_photo'));
					$result = $adb->pquery($sql, $params);

					if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
						$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

						$EsignStartX = $startX;
						$EsignStartY = $startY - 12;
				
						$EsignCellWidth = 20;
						$EsignCellHeight = 10;

						$pdf->Image($esignPhotoPath, $EsignStartX, $EsignStartY, $EsignCellWidth, $EsignCellHeight);
					}
				}
			}
			else {
				$userRoleName = '';
			}

			$pdf->SetFont('freeserif', '', 9);
			$pdf->MultiCell($cellWidth, $cellHeight, $userRoleName, 0, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x + 120 + 2;
			$startY = $startY + 10;

			$cellWidth = 25;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', '', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, 'Reviewed By:', 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$startY = $startY - 2;

			$cellWidth = $parent->totalWidth - 120 - $cellWidth;
			$cellHeight = 7;

			$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('reviewed_by')), 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 6;

			$cellWidth = $cellWidth;
			$cellHeight = 7;

			if ($recordModel->get('reviewed_by') > 0) {
				$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('reviewed_by'));
				$userRoleName = $userRecordModel->getUserRoleName();

				if ($userRecordModel->get('esign_photo') > 0) {
					$sql = "SELECT path, storedname 
					FROM vtiger_attachments 
					WHERE attachmentsid = ?";
					$params = array($userRecordModel->get('esign_photo'));
					$result = $adb->pquery($sql, $params);

					if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
						$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

						$EsignStartX = $startX;
						$EsignStartY = $startY - 12;
				
						$EsignCellWidth = 20;
						$EsignCellHeight = 10;

						$pdf->Image($esignPhotoPath, $EsignStartX, $EsignStartY, $EsignCellWidth, $EsignCellHeight);
					}
				}
			}
			else {
				$userRoleName = '';
			}

			$pdf->SetFont('freeserif', '', 9);
			$pdf->MultiCell($cellWidth, $cellHeight, $userRoleName, 0, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x + 120 + 2;
			$startY = $startY + 10;

			$cellWidth = 25;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', '', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, 'Approved By:', 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$startY = $startY - 2;

			$cellWidth = $parent->totalWidth - 120 - $cellWidth;
			$cellHeight = 7;

			$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getDisplayValue('approved_by')), 0, 'L', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 6;

			$cellWidth = $cellWidth;
			$cellHeight = 7;

			if ($recordModel->get('approved_by') > 0) {
				$userRecordModel = Users_Record_Model::getInstanceFromPreferenceFile($recordModel->get('approved_by'));
				$userRoleName = $userRecordModel->getUserRoleName();

				if ($userRecordModel->get('esign_photo') > 0) {
					$sql = "SELECT path, storedname 
					FROM vtiger_attachments 
					WHERE attachmentsid = ?";
					$params = array($userRecordModel->get('esign_photo'));
					$result = $adb->pquery($sql, $params);

					if ($result->fields['path'] != '' && $result->fields['storedname'] != '') {
						$esignPhotoPath = $result->fields['path'] . $userRecordModel->get('esign_photo') . '_' . $result->fields['storedname'];

						$EsignStartX = $startX;
						$EsignStartY = $startY - 12;
				
						$EsignCellWidth = 20;
						$EsignCellHeight = 10;

						$pdf->Image($esignPhotoPath, $EsignStartX, $EsignStartY, $EsignCellWidth, $EsignCellHeight);
					}
				}
			}
			else {
				$userRoleName = '';
			}

			$pdf->SetFont('freeserif', '', 9);
			$pdf->MultiCell($cellWidth, $cellHeight, $userRoleName, 0, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x;
			$startY = $parent->totalHeightBeforePageNo - 95 + 62;

			$cellWidth = $parent->totalWidth;
			$cellHeight = 5;

			$dotLine = '.................................................................................................................................................................................................';

			$pdf->SetFont('freeserif', '', 11);
			$pdf->MultiCell($cellWidth, $cellHeight, $dotLine, 0, 'L', 0, 1, $startX, $startY);

			$startX = $headerFrame->x + 5;
			$startY = $startY + $cellHeight + 3;

			$cellWidth = 25;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', 'B', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, 'Received By:', 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth - 1;
			$startY = $startY + 6;

			$underlineWidth = 75;

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			$pdf->Line($startX, $startY, $endX, $endY);

			$startX = $startX;
			$startY = $startY - 6;

			$cellWidth = $underlineWidth;
			$cellHeight = 7;

			$pdf->SetFont('freeserif', '', 10);
			$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('received_by'), 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 6;

			$cellWidth = $underlineWidth;
			$cellHeight = 7;

			$pdf->MultiCell($cellWidth, $cellHeight, "Vendor's Authorized Representative", 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX + $underlineWidth + 7;
			$startY = $startY;

			$underlineWidth = 40;

			$endX = $startX + $underlineWidth;
			$endY = $startY;

			$pdf->Line($startX, $startY, $endX, $endY);

			$startX = $startX;
			$startY = $startY - 6;

			$cellWidth = $underlineWidth;
			$cellHeight = 7;

			$pdf->MultiCell($cellWidth, $cellHeight, date('m/d/Y', strtotime($recordModel->get('cf_929'))), 0, 'C', 0, 1, $startX, $startY);

			$startX = $startX;
			$startY = $startY + 6;

			$cellWidth = $underlineWidth;
			$cellHeight = 7;

			$pdf->MultiCell($cellWidth, $cellHeight, 'Date Received:', 0, 'C', 0, 1, $startX, $startY);

		}
		
		if ($recordModel->get('postatus') == 'Received in Full') {
			// --- 1. Prepare watermark style ---
			// make it very light: 0 = fully transparent, 1 = opaque
			$pdf->SetAlpha(0.2);

			// choose a large, bold font
			$pdf->SetFont('helvetica', 'B', 30);

			// black text
			$pdf->SetTextColor(0, 0, 0);

			// --- 2. Rotate and draw watermark ---
			$pdf->StartTransform();
			// rotate 45° around the center point
			$x = 80;
			$y = 60;
			$pdf->Rotate(35, $x, $y);
			$pdf->Text($x, $y, "RECEIVED", false, false, true, 0, 0, 'C', 'C');
			$pdf->StopTransform();

			$pdf->StartTransform();
			// rotate 45° around the center point
			$x = $x + 10;
			$y = $y + 5;
			$pdf->Rotate(35, $x, $y);
			$pdf->Text($x, $y, "IN FULL", false, false, true, 0, 0, 'C', 'C');
			$pdf->StopTransform();
			
			// reset transparency for any further content
			$pdf->SetAlpha(1);
			$pdf->SetFont('freeserif', '', 10);
		}
	}
}
