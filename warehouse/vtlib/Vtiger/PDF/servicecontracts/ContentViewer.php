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


class Vtiger_PDF_ServiceContractsContentViewer extends Vtiger_PDF_ContentViewer {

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
		$pdf->SetFont('freeserif', '', 11);

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		// Set initial X and Y positions
		$startX = $headerFrame->x; // Adjust this to your desired starting X position
		$startY = $parent->totalHeightHeader + 4; // Adjust this to your desired starting Y position

		// Create the Document Version Details
		$pdf->SetFillColor(205, 201, 201);
		$pdf->MultiCell($cellWidth, $cellHeight, 'JOB/SERVICE DETAILS', 1, 'C', 1, 1, $startX, $startY);

		$cellWidth = 50;
		$cellHeight = 7;

		$startX = $headerFrame->x;
		$startY += $cellHeight + 0.2;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Name of Service Provider: ', 1, 'L', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth - $cellWidth;
		$cellHeight = $cellHeight;

		$pdf->MultiCell($cellWidth, $cellHeight, strip_tags($recordModel->getModule()->getField('sc_related_to')->getDisplayValue($recordModel->get('sc_related_to'))), 1, 'C', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY += $cellHeight;

		$cellWidth = $parent->totalWidth;
		$cellHeight = $cellHeight;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Address of Service Provider', 1, 'L', 1, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY += $cellHeight + 0.2;

		$cellWidth = $parent->totalWidth;
		$cellHeight = $pdf->getStringHeight($recordModel->get('service_provider_address'), $cellWidth);

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('service_provider_address'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY += $cellHeight;

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Job/Service Reference', 1, 'L', 1, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY += $cellHeight + 0.2;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$sql = "SELECT ticket_no 
				FROM vtiger_troubletickets
				WHERE ticketid IN (
					SELECT relcrmid AS crmids
					FROM vtiger_crmentityrel
					WHERE crmid = ? AND relmodule = 'HelpDesk'
					UNION
					SELECT crmid AS crmids
					FROM vtiger_crmentityrel
					WHERE relcrmid = ? AND module = 'HelpDesk');";
		$params = array($recordId, $recordId);
		$result = $adb->pquery($sql, $params);

		$records = [];
		while ($row = $adb->fetch_array($result)) {
			$records[] = $row['ticket_no'];
		}

		$pdf->MultiCell($cellWidth, $cellHeight, 'Ticket No: ' . implode(", ", $records), 1, 'L', 0, 1, $startX, $startY);

		$startX += $parent->totalWidth / 2;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$sql = "SELECT purchaseorder_no 
				FROM vtiger_purchaseorder
				WHERE purchaseorderid IN (
					SELECT relcrmid AS crmids
					FROM vtiger_crmentityrel
					WHERE crmid = ? AND relmodule = 'PurchaseOrder'
					UNION
					SELECT crmid AS crmids
					FROM vtiger_crmentityrel
					WHERE relcrmid = ? AND module = 'PurchaseOrder');";
		$params = array($recordId, $recordId);
		$result = $adb->pquery($sql, $params);

		$records = [];
		while ($row = $adb->fetch_array($result)) {
			$records[] = $row['purchaseorder_no'];
		}

		$pdf->MultiCell($cellWidth, $cellHeight, 'PO No: ' . implode(", ", $records), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY += $cellHeight + 0.2;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$sql = "SELECT quote_no 
				FROM vtiger_quotes
				WHERE quoteid IN (
					SELECT relcrmid AS crmids
					FROM vtiger_crmentityrel
					WHERE crmid = ? AND relmodule = 'Quotes'
					UNION
					SELECT crmid AS crmids
					FROM vtiger_crmentityrel
					WHERE relcrmid = ? AND module = 'Quotes');";
		$params = array($recordId, $recordId);
		$result = $adb->pquery($sql, $params);

		$records = [];
		while ($row = $adb->fetch_array($result)) {
			$records[] = $row['quote_no'];
		}

		$pdf->MultiCell($cellWidth, $cellHeight, 'Quotation No: ' . implode(", ", $records), 1, 'L', 0, 1, $startX, $startY);

		$startX += $parent->totalWidth / 2;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 2;
		$cellHeight = 7;

		$sql = "SELECT fleetmanagement_no 
				FROM vtiger_fleetmanagement
				WHERE fleetmanagementid IN (
					SELECT relcrmid AS crmids
					FROM vtiger_crmentityrel
					WHERE crmid = ? AND relmodule = 'FleetManagement'
					UNION
					SELECT crmid AS crmids
					FROM vtiger_crmentityrel
					WHERE relcrmid = ? AND module = 'FleetManagement'
				);";
		$params = array($recordId, $recordId);
		$result = $adb->pquery($sql, $params);

		$records = [];
		while ($row = $adb->fetch_array($result)) {
			$records[] = $row['fleetmanagement_no'];
		}

		$pdf->MultiCell($cellWidth, $cellHeight, 'Fleet Monitoring No: ' . implode(", ", $records), 1, 'L', 0, 1, $startX, $startY);

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$startX = $headerFrame->x;
		$startY += $cellHeight;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Type of Job/Service', 1, 'L', 1, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY += $cellHeight + 0.2;

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('servicecontractstypeofservices'), 1, 'C', 0, 1, $startX, $startY);

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$startX = $headerFrame->x;
		$startY += $cellHeight;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Job/Service Description', 1, 'L', 1, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY += $cellHeight + 0.2;

		$cellWidth = $parent->totalWidth;
		$cellHeight = $pdf->getStringHeight($recordModel->get('description'), $cellWidth);

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('description'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY += $cellHeight;

		$cellWidth = $parent->totalWidth / 4;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Date Started: ', 1, 'L', 1, 1, $startX, $startY);

		$startX = $headerFrame->x + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 4;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('start_date'), 1, 'C', 0, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 4;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, 'Date Completed: ', 1, 'L', 1, 1, $startX, $startY);

		$startX = $startX + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 4;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('end_date'), 1, 'C', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY = $startY + $cellHeight + 0.2;

		$cellWidth = 55;
		$cellHeight = $pdf->getStringHeight("Printed Name and Signature\nof the Service Provider's\nAuthorized Representative: ", $cellWidth);

		if($startY + $cellHeight > $parent->totalHeightBeforePageNo) {
			$pdf->AddPage();
			$startY = $headerFrame->y;
			$parent->pagerViewer->display($parent);
		}

		$pdf->MultiCell($cellWidth, $cellHeight, "  Printed Name and Signature\n  of the Service Provider's\n  Authorized Representative: ", 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x + $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth - 55;
		$cellHeight = $pdf->getStringHeight("Printed Name and Signature\nof the Service Provider's\nAuthorized Representative: ", $cellWidth);

		$pdf->MultiCell($cellWidth, $cellHeight, "\n\n" . $recordModel->get('service_provider_representative'), 1, 'C', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY += $cellHeight;

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		if($startY + $cellHeight > $parent->totalHeightBeforePageNo) {
			$pdf->AddPage();
			$startY = $headerFrame->y;
			$parent->pagerViewer->display($parent);
		}

		$pdf->MultiCell($cellWidth, $cellHeight, 'ACKNOWLEDGEMENT', 1, 'C', 1, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY += $cellHeight + 0.2;

		$cellWidth = $parent->totalWidth;
		$cellHeight = $pdf->getStringHeight($recordModel->get('acknowledgement'), $cellWidth);

		if($startY + $cellHeight > $parent->totalHeightBeforePageNo) {
			$pdf->AddPage();
			$startY = $headerFrame->y;
			$parent->pagerViewer->display($parent);
		}

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('acknowledgement'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY += $cellHeight;

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		if($startY + $cellHeight > $parent->totalHeightBeforePageNo) {
			$pdf->AddPage();
			$startY = $headerFrame->y;
			$parent->pagerViewer->display($parent);
		}

		$pdf->MultiCell($cellWidth, $cellHeight, 'Remarks', 1, 'L', 1, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY += $cellHeight + 0.2;

		$cellWidth = $parent->totalWidth;
		$cellHeight = $pdf->getStringHeight($recordModel->get('remarks'), $cellWidth);

		if($startY + $cellHeight > $parent->totalHeightBeforePageNo) {
			$pdf->AddPage();
			$startY = $headerFrame->y;
			$parent->pagerViewer->display($parent);
		}

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->get('remarks'), 1, 'L', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY += $cellHeight;

		$cellWidth = $parent->totalWidth / 3;
		$cellHeight = 7;

		if($startY + $cellHeight > $parent->totalHeightBeforePageNo) {
			$pdf->AddPage();
			$startY = $headerFrame->y;
			$parent->pagerViewer->display($parent);
		}

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->getModule()->getField('acknowledged_by')->get('label') . ': ', 1, 'L', 1, 1, $startX, $startY);

		$startX += $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 3;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->getModule()->getField('noted_by')->get('label') . ': ', 1, 'L', 1, 1, $startX, $startY);

		$startX += $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 3;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, $recordModel->getModule()->getField('approved_by')->get('label') . ': ', 1, 'L', 1, 1, $startX, $startY);
		
		$startX = $headerFrame->x;
		$startY += $cellHeight + 0.2;

		$cellWidth = $parent->totalWidth / 3;
		$cellHeight = 12;

		if($startY + $cellHeight > $parent->totalHeightBeforePageNo) {
			$pdf->AddPage();
			$startY = $headerFrame->y;
			$parent->pagerViewer->display($parent);
		}

		$pdf->MultiCell($cellWidth, $cellHeight, "\n" . strip_tags($recordModel->getModule()->getField('acknowledged_by')->getDisplayValue($recordModel->get('acknowledged_by'))), 1, 'C', 0, 1, $startX, $startY);

		$startX += $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 3;
		$cellHeight = 12;

		$pdf->MultiCell($cellWidth, $cellHeight, "\n" . strip_tags($recordModel->getModule()->getField('noted_by')->getDisplayValue($recordModel->get('noted_by'))), 1, 'C', 0, 1, $startX, $startY);

		$startX += $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 3;
		$cellHeight = 12;

		$pdf->MultiCell($cellWidth, $cellHeight, "\n" . strip_tags($recordModel->getModule()->getField('approved_by')->getDisplayValue($recordModel->get('approved_by'))), 1, 'C', 0, 1, $startX, $startY);

		$startX = $headerFrame->x;
		$startY += $cellHeight;

		$cellWidth = $parent->totalWidth / 3;
		$cellHeight = 8;

		if($startY + $cellHeight > $parent->totalHeightBeforePageNo) {
			$pdf->AddPage();
			$startY = $headerFrame->y;
			$parent->pagerViewer->display($parent);
		}

		$pdf->SetFont('freeserif', '', 7);

		$pdf->MultiCell($cellWidth, $cellHeight, "Requesting Department/Department Head\nSignature Over Printed Name", 1, 'C', 1, 1, $startX, $startY);

		$startX += $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 3;
		$cellHeight = 8;

		$pdf->MultiCell($cellWidth, $cellHeight, "Fleet Manager/Building Admin/Admin Manager\nSignature Over Printed Name", 1, 'C', 1, 1, $startX, $startY);

		$startX += $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 3;
		$cellHeight = 8;

		$pdf->MultiCell($cellWidth, $cellHeight, "VP for Operations/President\nSignature Over Printed Name", 1, 'C', 1, 1, $startX, $startY);

		$pdf->SetFont('freeserif', '', 11);

		$startX = $headerFrame->x;
		$startY += $cellHeight;

		$cellWidth = $parent->totalWidth / 3;
		$cellHeight = 7;

		if($startY + $cellHeight > $parent->totalHeightBeforePageNo) {
			$pdf->AddPage();
			$startY = $headerFrame->y;
			$parent->pagerViewer->display($parent);
		}

		$pdf->MultiCell($cellWidth, $cellHeight, "Date: " . $recordModel->get('acknowledged_by_date') , 1, 'L', 0, 1, $startX, $startY);

		$startX += $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 3;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, "Date: " . $recordModel->get('noted_by_date') , 1, 'L', 0, 1, $startX, $startY);

		$startX += $cellWidth;
		$startY = $startY;

		$cellWidth = $parent->totalWidth / 3;
		$cellHeight = 7;

		$pdf->MultiCell($cellWidth, $cellHeight, "Date: " . $recordModel->get('approved_by_date') , 1, 'L', 0, 1, $startX, $startY);
	}

	function displayLastPage($parent) {
		// Add lat page to take care of footer display
		if($parent->createLastPage()) {
			$this->onSummaryPage = false;
		}
	}

	function drawStatusWaterMark($parent) {
		
	}
}