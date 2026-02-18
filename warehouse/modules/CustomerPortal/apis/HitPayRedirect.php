<?php
class CustomerPortal_HitPayRedirect extends CustomerPortal_API_Abstract {

    /**
     * Returns the Vtiger_Record_Model for a given recordId
     */
    function process(CustomerPortal_API_Request $request) {
        $response = new CustomerPortal_API_Response();
        $hitpayStatuses = $request->get('hitpayStatuses');
        $paymentDetails = $request->get('paymentDetails');

        global $adb;

        $module = 'Invoice';
        $recordId = $request->get('recordId');
        if (preg_match('/x(\d+)$/', $recordId, $matches)) {
            $recordId = $matches[1]; // 94056
        }

        $sql = "UPDATE vtiger_invoice 
                    SET hitpay_paid = ?
                    WHERE invoiceid = ?";
        $params = array('1', $recordId);
        $adb->pquery($sql, $params);

        if ($paymentDetails) {
            $sql = 'INSERT INTO vtiger_hitpay_webhook_transactions (crmid, module, payment_id, payment_request_id, phone, amount, currency, status, reference_number, providedHmac)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
            $params = array($recordId, 'Invoice', $paymentDetails['payment_id'], $paymentDetails['payment_request_id'], $paymentDetails['phone'], $paymentDetails['amount'], $paymentDetails['currency'], $paymentDetails['status'], $paymentDetails['reference_number'], $paymentDetails['providedHmac']);
            $adb->pquery($sql, $params);

            if ($paymentDetails['status'] == 'Verified') {
                $sql = "UPDATE vtiger_invoice 
                        SET hitpay_verified = ?, hitpay_invalid = ? 
                        WHERE invoiceid = ?";
                $params = array('1', '0', $recordId);
                $adb->pquery($sql, $params);
            }
            else if ($paymentDetails['status'] == 'Invalid') {
                $sql = "UPDATE vtiger_invoice 
                        SET hitpay_verified = ?, hitpay_invalid = ? 
                        WHERE invoiceid = ?";
                $params = array('0', '1', $recordId);
                $adb->pquery($sql, $params);
            }
        }

        $response->result['status'] = 'ok';

        return $response;
    }
}
