<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Portal_FetchRecord_API extends Portal_Default_API {

	public function process(Portal_Request $request) {
		$module = $request->getModule();
		$result = Vtiger_Connector::getInstance()->fetchRecordModel($request->get('id'), $module);
		$recordModel = $result['recordModel']['valueMap']['storage'];

		$response = new Portal_Response();

		if ($module == 'Invoice' || $module == 'Quotes') {
			$response->result['products'] = $result['products'];

			$productsTotals = [];
			$productsTotals['hdnSubTotal'] = (float) $recordModel['hdnSubTotal'] > 0 ? (float) $recordModel['hdnSubTotal'] : 0;
			$productsTotals['hdnDiscountAmount'] = (float) $recordModel['hdnDiscountAmount'] > 0 ? (float) $recordModel['hdnDiscountAmount'] : 0;
			$productsTotals['hdnS_H_Amount'] = (float) $recordModel['hdnS_H_Amount'] > 0 ? (float) $recordModel['hdnS_H_Amount'] : 0;
			$productsTotals['pre_tax_total'] = (float) $recordModel['pre_tax_total'] > 0 ? (float) $recordModel['pre_tax_total'] : 0;
			$productsTotals['tax_amount'] = ((float) $productsTotals['pre_tax_total']) * 0.12 > 0 ? ((float) $productsTotals['pre_tax_total']) * 0.12 : 0;
			$productsTotals['hdnS_H_Percent'] = (float) $recordModel['hdnS_H_Percent'] > 0 ? (float) $recordModel['hdnS_H_Percent'] : 0;
			$productsTotals['txtAdjustment'] = (float) $recordModel['txtAdjustment'] > 0 ? (float) $recordModel['txtAdjustment'] : 0;
			$productsTotals['hdnGrandTotal'] = (float) $recordModel['hdnGrandTotal'] > 0 ? (float) $recordModel['hdnGrandTotal'] : 0;

			foreach ($productsTotals as $key => $value) {
				$productsTotals[$key] = number_format($value, 2, '.', ',');
			}

			$response->result['productsTotals'] = $productsTotals;
		}

		if ($module == 'SprayingReports') {
			$response->result['sprayReportAircrafts'] = $result['sprayReportAircrafts'];
			$response->result['sprayReportChemicals'] = $result['sprayReportChemicals'];
			$response->result['sprayReportTables'] = $result['sprayReportTables'];
			$response->result['sprayReportTablesTotals'] = $result['sprayReportTablesTotals'];
		}

		if ($module == 'Invoice') {
			$response->result['hitpayPaid'] = $recordModel['hitpay_paid'] == '1' ? true : false;
			$response->result['hitpayVerified'] = $recordModel['hitpay_verified'] == '1' ? true : false;
			$response->result['hitpayInvalid'] = $recordModel['hitpay_invalid'] == '1' ? true : false;
		}

		if ($module == 'Quotes') {
			$response->result['quoteStage'] = $recordModel['quotestage'];
		}

		if ($module == 'HelpDesk') {
			$response->result['isClosed'] = $recordModel['ticketstatus'] == 'Closed';
		}

		$response->result['recordData'] = $this->processRecordResponse($recordModel, $module);
		
		return $response;
	}

	public function processRecordResponse($recordModel, $module) {
		$recordData = [];
		$displayFieldNames = [];
		
		if ($module == 'Invoice') {
			$displayFieldNames = ['subject', 'createdtime', 'invoice_no', 'assigned_user_id', 'cf_897', 'invoicestatus'];
		}
		else if ($module == 'Quotes') {
			$displayFieldNames = ['subject', 'createdtime', 'quote_no', 'assigned_user_id', 'cf_983', 'quotestage'];
		}
		else if ($module == 'HelpDesk') {
			$displayFieldNames = ['ticket_title', 'createdtime', 'ticket_no', 'assigned_user_id', 'description', 'ticketstatus', 'ticketcategories', 'ticketpriorities'];
		}
		else if ($module == 'SprayingReports') {
			$displayFieldNames = ['date' => 'Date', 'dsfr_no' => 'DSFR No', 'assigned_user_id' => 'Encoded By', 'time_started' => 'Time Started', 'time_ended' => 'Time Ended',
								 'sprayingreports_no' => 'Spraying Reports No', 'account_id' => 'Organization', 'contact_id' => 'Customer Name', 'farm_name' => 'Farm Name', 
								 'farm_location' => 'Farm Location', 'pilot_name' => 'Pilot Name', 'ground_crew_name' => 'Ground Crew Name', 'aircraft_type' => 'Aircraft Type',
								 'aircraft_rpu_no' => 'Aircraft RPU No', 'genset_used' => 'Genset Used', 'battery_used' => 'Battery Used', 'vehicle_used' => 'Vehicle Used',
								 'ppe' => 'PPE', 'delivery_rate' => 'Delivery Rate', 'treatment' => 'Treatment', 'total_area_treated' => 'Total Area Treated', 'rate' => 'Rate', 
								 'amount' => 'Price', 'vat' => 'VAT', 'revenue' => 'Amount', 'cf_1517' => 'Type of Service', 'cf_1519' => 'Unit', 'cf_1521' => 'Payment Terms (Days)',
								 'cf_1525' => 'Subcon Rate', 'cf_1527' => 'PO Number', 'cf_1638' => 'Class', 'drone_spray_supervisor' => 'Drone Spray Supervisor'];
		}

		$index = 0;
		foreach ($recordModel as $fieldname => $value) {
			if ($module == 'Invoice') {
				if (in_array($fieldname, $displayFieldNames)) {
					$recordData[$index]['fieldname'] = $fieldname;
					$recordData[$index]['value'] = $value;

					if ($fieldname == 'subject') {
						$recordData[$index]['label'] = 'Subject';
					}
					else if ($fieldname == 'createdtime') {
						$invoiceDate = $value ? substr($value, 0, 10) : '';
						$recordData[$index]['value'] = $invoiceDate;
						$recordData[$index]['label'] = 'Date';
					}
					else if ($fieldname == 'invoice_no') {
						$recordData[$index]['label'] = 'Invoice No';
					}
					else if ($fieldname == 'assigned_user_id') {
						$recordData[$index]['label'] = 'Technician';
					}
					else if ($fieldname == 'cf_897') {
						$recordData[$index]['label'] = 'Aircraft Serial No';
					}
					else if ($fieldname == 'invoicestatus') {
						$recordData[$index]['label'] = 'Status';
					}

					$index += 1;
				}
			}
			else if ($module == 'Quotes') {
				if (in_array($fieldname, $displayFieldNames)) {
					$recordData[$index]['fieldname'] = $fieldname;
					$recordData[$index]['value'] = $value;

					if ($fieldname == 'subject') {
						$recordData[$index]['label'] = 'Subject';
					}
					else if ($fieldname == 'createdtime') {
						$invoiceDate = $value ? substr($value, 0, 10) : '';
						$recordData[$index]['value'] = $invoiceDate;
						$recordData[$index]['label'] = 'Date';
					}
					else if ($fieldname == 'quote_no') {
						$recordData[$index]['label'] = 'Quote No';
					}
					else if ($fieldname == 'assigned_user_id') {
						$recordData[$index]['label'] = 'Technician';
					}
					else if ($fieldname == 'cf_983') {
						$recordData[$index]['label'] = 'Aircraft Serial No';
					}
					else if ($fieldname == 'quotestage') {
						$recordData[$index]['label'] = 'Status';
					}

					$index += 1;
				}
			}
			else if ($module == 'HelpDesk') {
				if (in_array($fieldname, $displayFieldNames)) {
					$recordData[$index]['fieldname'] = $fieldname;
					$recordData[$index]['value'] = $value;

					if ($fieldname == 'ticket_title') {
						$recordData[$index]['label'] = 'Subject';
					}
					else if ($fieldname == 'createdtime') {
						$invoiceDate = $value ? substr($value, 0, 10) : '';
						$recordData[$index]['value'] = $invoiceDate;
						$recordData[$index]['label'] = 'Date';
					}
					else if ($fieldname == 'ticket_no') {
						$recordData[$index]['label'] = 'Ticket No';
					}
					else if ($fieldname == 'assigned_user_id') {
						$recordData[$index]['label'] = 'Assigned To';
					}
					else if ($fieldname == 'description') {
						$recordData[$index]['label'] = 'Description';
					}
					else if ($fieldname == 'ticketstatus') {
						$recordData[$index]['label'] = 'Status';
					}
					else if ($fieldname == 'ticketcategories') {
						$recordData[$index]['label'] = 'Category';
					}
					else if ($fieldname == 'ticketpriorities') {
						$recordData[$index]['label'] = 'Priority';
					}

					$index += 1;
				}
			}
			else if ($module == 'SprayingReports') {
				if (isset($displayFieldNames[$fieldname])) {
					$recordData[$index]['fieldname'] = $fieldname;
					$recordData[$index]['value'] = $value;

					$recordData[$index]['label'] = $displayFieldNames[$fieldname];

					$index += 1;
				}
			}
		}
		
		return $recordData;
	}
}
