<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class CustomerPortal_FetchRecords extends CustomerPortal_API_Abstract {

	function process(CustomerPortal_API_Request $request) {
		$response = new CustomerPortal_API_Response();
		$current_user = $this->getActiveUser();

		global $adb;

		if ($current_user) {
			$customerId = $this->getActiveCustomer()->id;
			$contactWebserviceId = vtws_getWebserviceEntityId('Contacts', $customerId);
			$accountId = $this->getParent($contactWebserviceId);
			$accountId = substr($accountId, strpos($accountId, 'x') + 1);
			$mode = $request->get('mode');
			$module = $request->get('module');
			$moduleModel = Vtiger_Module::getInstance($module);
			$moduleLabel = $request->get('moduleLabel');
			$fieldsArray = $request->get('fields');
			$orderBy = $request->get('orderBy');
			$order = $request->get('order');

			if ($module == 'HelpDesk' || $module == 'Quotes' || $module == 'Invoice' || $module == 'SprayingReports') {
				$startDate = $request->get('startDate');
				$startDate = explode('T', $startDate)[0];
				$endDate = $request->get('endDate');
				$endDate = explode('T', $endDate)[0];
			}

			if ($module == 'Faq') {
				$sql = "SELECT 
							CONCAT('3x', vtiger_faq.id) as 'id', 
							vtiger_faq.status as 'faqstatus', 
							vtiger_faq.question as 'question', 
							vtiger_faq.answer as 'faq_answer', 
							false as 'is_open'
						FROM vtiger_faq
						INNER JOIN vtiger_faqcf ON vtiger_faq.id = vtiger_faqcf.faqid
						INNER JOIN vtiger_crmentity ON vtiger_faq.id = vtiger_crmentity.crmid
						WHERE vtiger_faq.status = 'Published' AND vtiger_faq.category = 'Customer Portal' 
						ORDER BY vtiger_crmentity.modifiedtime DESC";
				$params = array();
				$result = $adb->pquery($sql, $params);
			} 
			else if ($module == 'Assets') {
				$sql = "SELECT 
						aircraft_type as 'Aircraft Type', 
						aircraft_serial_no as 'Aircraft Serial No', 
						activation_date	as 'Activation Date', 
						rpu_no as 'RPU Number'
						FROM vtiger_customerassets 
						WHERE customerid = ?";
				$params = array($customerId);
				$result = $adb->pquery($sql, $params);
			} 
			else if ($module == 'HelpDesk') {
				$sql = "SELECT 
							DATE(vtiger_crmentity.createdtime) AS 'Date',
							vtiger_troubletickets.ticket_no AS 'Ticket No',
							vtiger_troubletickets.title AS 'Subject',
							vtiger_users.userlabel AS 'Technician',
							vtiger_troubletickets.status AS 'Status',
							vtiger_crmentity.description AS 'Description',
							vtiger_troubletickets.category AS 'Category',
							vtiger_troubletickets.priority AS 'Priority',
							CONCAT('17x', vtiger_crmentity.crmid) AS 'id'
						FROM vtiger_troubletickets
						INNER JOIN vtiger_ticketcf ON vtiger_troubletickets.ticketid = vtiger_ticketcf.ticketid
						INNER JOIN vtiger_crmentity ON vtiger_troubletickets.ticketid = vtiger_crmentity.crmid
						INNER JOIN vtiger_groups ON vtiger_crmentity.smownerid = vtiger_groups.groupid
						LEFT JOIN vtiger_users ON vtiger_crmentity.smownerid = vtiger_users.id
						WHERE vtiger_troubletickets.contact_id = ?
						AND vtiger_crmentity.createdtime BETWEEN ? AND ?";
				$params = array($customerId, $startDate, $endDate);
				$result = $adb->pquery($sql, $params);
			}
			else if ($module == 'Invoice') {
				$sql = "SELECT 							
							DATE(vtiger_crmentity.createdtime) AS 'Date',							
							vtiger_invoice.invoice_no AS 'Invoice No',
							vtiger_invoice.invoicestatus AS 'Status',					
							vtiger_invoicecf.cf_897 AS 'Aircraft Serial No',							
							vtiger_users.userlabel AS 'Technician',			
							ROUND(vtiger_invoice.total, 2) AS 'Grand Total',							
							vtiger_account.accountname AS 'Organization',							
							CONCAT('17x', vtiger_crmentity.crmid) AS 'id'						
							FROM vtiger_invoice
							INNER JOIN vtiger_crmentity ON vtiger_invoice.invoiceid = vtiger_crmentity.crmid
							LEFT JOIN vtiger_invoicecf ON vtiger_invoice.invoiceid = vtiger_invoicecf.invoiceid												
							LEFT JOIN vtiger_groups ON vtiger_crmentity.smownerid = vtiger_groups.groupid
							LEFT JOIN vtiger_users ON vtiger_crmentity.smownerid = vtiger_users.id
							LEFT JOIN vtiger_account ON vtiger_invoice.accountid = vtiger_account.accountid
						WHERE vtiger_invoice.accountid = ?
						AND vtiger_crmentity.createdtime BETWEEN ? AND ?";
				$params = array($accountId, $startDate, $endDate);
				$result = $adb->pquery($sql, $params);
			}
			else if ($module == 'Quotes') {
				$sql = "SELECT					
							DATE(vtiger_crmentity.createdtime) AS 'Date',							
							vtiger_quotes.quote_no AS 'Quote No',							
							vtiger_quotes.quotestage AS 'Status',							
							vtiger_users.userlabel AS 'Technician',			
							ROUND(vtiger_quotes.total, 2) AS 'Grand Total',							
							vtiger_account.accountname AS 'Organization',							
							CONCAT('17x', vtiger_crmentity.crmid) AS 'id'						
							FROM vtiger_quotes
							INNER JOIN vtiger_crmentity ON vtiger_quotes.quoteid = vtiger_crmentity.crmid
							LEFT JOIN vtiger_quotescf ON vtiger_quotes.quoteid = vtiger_quotescf.quoteid						
							LEFT JOIN vtiger_groups ON vtiger_crmentity.smownerid = vtiger_groups.groupid
							LEFT JOIN vtiger_users ON vtiger_crmentity.smownerid = vtiger_users.id
							LEFT JOIN vtiger_account ON vtiger_quotes.accountid = vtiger_account.accountid
						WHERE vtiger_quotes.accountid = ?
						AND vtiger_crmentity.createdtime BETWEEN ? AND ?";
				$params = array($accountId, $startDate, $endDate);
				$result = $adb->pquery($sql, $params);
			}
			else if ($module == 'SprayingReports') {
				$sql = "SELECT 
							vtiger_sprayingreports.date as 'Date', 
							vtiger_sprayingreports.dsfr_no as 'DSFR No', 
							vtiger_users.userlabel as 'Encoded By', 
							vtiger_sprayingreports.sprayingreports_no as 'Spray Report No', 
							CONCAT(vtiger_contactdetails.firstname, ' ', vtiger_contactdetails.lastname) as 'Customer Name', 
							vtiger_sprayingreports.farm_name as 'Farm Name', 
							vtiger_sprayingreports.treatment as 'Treatment', 
							ROUND(vtiger_sprayingreports.total_area_treated, 2) as 'Hectares', 
							ROUND(vtiger_sprayingreports.revenue, 2) as 'Total Amount',
							CONCAT('17x', vtiger_crmentity.crmid) as 'id'
						FROM vtiger_sprayingreports
						INNER JOIN vtiger_crmentity ON vtiger_sprayingreports.sprayingreportsid = vtiger_crmentity.crmid
						LEFT JOIN vtiger_sprayingreportscf ON vtiger_sprayingreports.sprayingreportsid = vtiger_sprayingreportscf.sprayingreportsid
						LEFT JOIN vtiger_users ON vtiger_crmentity.smownerid = vtiger_users.id
						LEFT JOIN vtiger_contactdetails ON vtiger_sprayingreports.contactid = vtiger_contactdetails.contactid
						WHERE vtiger_sprayingreports.accountid = ?
						AND vtiger_sprayingreports.date BETWEEN ? AND ?";
				$params = array($accountId, $startDate, $endDate);
				$result = $adb->pquery($sql, $params);
			}

			$rows = array();
			$numRows = $adb->num_rows($result);
			$resultRecords = [];

			for ($i = 0; $i < $numRows; $i++) {
				$row = $adb->query_result_rowdata($result, $i);
				$row = array_filter($row, 'is_string', ARRAY_FILTER_USE_KEY);
				$resultRecords[] = $row;
			}
			
			$response->setResult($resultRecords);
			$response->addToResult('count', $numRows);
			return $response;
		}
	}

}
