<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Invoice_PayOnlineHitPay_API extends Portal_Default_API {

	public function process(Portal_Request $request) {
		$module = $request->getModule();
		$recordId = $request->get('recordId');

		$customerEmail = $_SESSION['username'];

		$recordModel = Vtiger_Connector::getInstance()->fetchRecordModel($recordId, $module);
		$recordModel = $recordModel['recordModel']['valueMap']['storage'];

		$invoiceNumber = $recordModel['invoice_no'] ? $recordModel['invoice_no'] : '';
		$invoiceGrandTotal = $recordModel['hdnGrandTotal'] > 0 
							? number_format((float)$recordModel['hdnGrandTotal'], 2, '.', '') 
							: "0.00";

		$client = new Vtiger_Net_Client('https://api.hit-pay.com/v1/payment-requests');

		$customerPortalUrl = Portal_Config_Data::get('portal.url');

		$redirectUrl = $customerPortalUrl . '/index.php?module=Invoice&view=HitPayRedirect&id=' . $recordId;
		$webhookUrl  = $customerPortalUrl . '/index.php?module=Invoice&api=HitPayWebhook&recordId=' . $recordId;

		foreach ($_SESSION as $key => $value) {
			if (in_array($key, ['username', 'password', 'AUTHUSERID', 'authenticated_user_id',
								'app_unique_key', 'authenticated_user_language', 'language',
								'contact_id', 'parent_id', 'assigned_user_id'])) {
				$webhookUrl = $webhookUrl . '&' . $key . '=' . $value;
			}
		}

		// Build form data as URL-encoded string
		$postFields = http_build_query(array(
			'email' => $customerEmail,
			'redirect_url' => $redirectUrl,
			'reference_number' => $invoiceNumber,
			'webhook' => $webhookUrl,
			'currency' => 'PHP',
			'payment_methods' => ['card', 'gcash'],
			'amount' => $invoiceGrandTotal
		));

		$client->setHeaders(array(
			'X-BUSINESS-API-KEY' => '2bee5ef2e5b9ab2034110b73112c2eb69d166646d92508f8647dd855f08d6dfd',
			'Content-Type' => 'application/x-www-form-urlencoded',
			'X-Requested-With' => 'XMLHttpRequest',
		));

		// Send POST request with headers
		$response = $client->doPost($postFields);

		$responseData = json_decode($response, true);

		if (isset($responseData['url'])) {
			header("Location: " . $responseData['url']);
			exit;
		} 
		else {
			echo "Error: No redirect URL in response.";
		}
	}
}
