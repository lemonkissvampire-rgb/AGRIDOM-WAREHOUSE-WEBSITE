<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Invoice_HitPayWebhook_API extends Portal_Default_API {

    public function process(Portal_Request $request) {
        $requestData = $request->getAll();

        foreach ($requestData as $key => $value) {
            if (in_array($key, ['username', 'password', 'AUTHUSERID', 'authenticated_user_id',
								'app_unique_key', 'authenticated_user_language', 'language',
								'contact_id', 'parent_id', 'assigned_user_id'])) {
                $_SESSION[$key] = $value;
            }
        }

        // 1. Get raw payload (query-string style)
        $rawPayload = file_get_contents('php://input');

        // 2. Parse into array
        parse_str($rawPayload, $data);

        // 3. Extract provided HMAC from payload
        $providedHmac = $data['hmac'] ?? '';

        // 4. Remove hmac from data before signing
        unset($data['hmac']);

        // 5. Rebuild HMAC source string
        ksort($data);
        $hmacSource = '';
        foreach ($data as $key => $value) {
            $hmacSource .= $key . $value;
        }

        // 6. Calculate expected HMAC
        $hitpaySalt = 'XvDxBfI0ip9O1Ter6cptn93aU6Fo5F9C6QJSkcVK01mbEFuSoahTGU3zn1s2uRDJ';
        $expectedHmac = hash_hmac('sha256', $hmacSource, $hitpaySalt);

        // 7. Compare
        if (hash_equals($expectedHmac, $providedHmac)) {
            $data['status'] = 'Verified';
        }
        else {
            $data['status'] = 'Invalid';
        }

        // 8. Extract details
        $paymentDetails = [
            'payment_id' => $data['payment_id'] ?? null,
            'payment_request_id' => $data['payment_request_id'] ?? null,
            'phone' => $data['phone'] ?? null,
            'amount' => $data['amount'] ?? null,
            'currency' => $data['currency'] ?? null,
            'status' => $data['status'] ?? null,
            'reference_number' => $data['reference_number'] ?? null,
            'providedHmac' => $providedHmac ?? null,
        ];

        $hitpayStatuses = [];

        // 9. Optionally, update Vtiger Invoice record here
        $recordId = $request->get('recordId');
        $result = Vtiger_Connector::getInstance()->hitPayRedirect($recordId, $hitpayStatuses, $paymentDetails);

        // 10. Acknowledge receipt
        http_response_code(200);
        echo json_encode($result['status']);
    }
}
