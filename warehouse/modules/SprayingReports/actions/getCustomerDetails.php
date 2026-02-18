<?php

/**
 * VGS Related Field Generator Module
 *
 *
 * @package        VGSRelatedFields Module
 * @author         Conrado Maggi - www.vgsglobal.com
 * @license        vTiger Public License.
 * @version        Release: 1.0
 */


class SprayingReports_getCustomerDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        $contactNameId = $request->get('contactNameId');

        $db = PearDatabase::getInstance();
        $sql = "SELECT accountid, farm_name, delivery_rate, rate, non_vat
                FROM vtiger_contactdetails 
                WHERE contactid = ?";

        $fields = $db->pquery($sql, array($contactNameId))->fields;

        $customerNonVAT = $fields['non_vat'];

        $customerAccountId = $fields['accountid'];
        $customerAccountName = "";

        if ($customerAccountId > 0) {
            $sql = "SELECT accountname, subcon_rate FROM vtiger_account WHERE accountid = ?";
            $result = $db->pquery($sql, array($customerAccountId))->fields;
            $customerAccountName = $result['accountname'] ? $result['accountname'] : "";
            $customerSubconRate = $result['subcon_rate'] ? rtrim(rtrim($result['subcon_rate'], '0'), '.') : "";

            $sql = "SELECT cf_987
                    FROM vtiger_accountscf
                    WHERE accountid = ?";
            $params = array($customerAccountId);
            $result = $db->pquery($sql, $params)->fields;
            $customerIsSubcon = $result['cf_987'] == 1 ? 1 : 0;
        }

        $customerFarmName = $fields['farm_name'] ? $fields['farm_name'] : "";

        if (trim($customerFarmName) !== "") {
            $customerFarmName = trim($customerFarmName);
        }

        $customerRate = $fields['rate'] ? $fields['rate'] : "";

        if ($customerRate > 0) {
            $customerRate = rtrim(rtrim($customerRate, '0'), '.');
        }

        $customerDeliveryRate = ($fields['delivery_rate'] > 0) ? $fields['delivery_rate'] : "";

        $sql = 'SELECT cf_1128 FROM vtiger_contactscf WHERE contactid = ?';
        $params = array($contactNameId);

        $fields = $db->pquery($sql, array($contactNameId))->fields;

        $customerAddress = $fields[0] ? $fields[0] : "";

        global $adb;

        $sql = "SELECT *, IF(vtiger_customerchemicals.name IN (SELECT operationschemicalnames FROM vtiger_operationschemicalnames), true, false) AS in_picklist
		FROM vtiger_customerchemicals
		WHERE vtiger_customerchemicals.customerid = ?;";
		$params = array($contactNameId);

		$pquery = $adb->pquery($sql, $params);
		// Fetch all rows from the result set
		$customerChemicals = array();
		while ($chemical = $adb->fetchByAssoc($pquery)) {
			$customerChemicals[] = $chemical;
		}

        $response = new Vtiger_Response();
        $response->setResult(array('customerAccountId' => $customerAccountId,
                                   'customerAccountName' => $customerAccountName,
                                   'customerFarmName' => $customerFarmName,
                                   'customerDeliveryRate' => $customerDeliveryRate,
                                   'customerRate' => $customerRate,
                                   'customerAddress' => $customerAddress,
                                   'customerChemicals' => $customerChemicals,
                                   'customerNonVAT' => $customerNonVAT,
                                   'customerIsSubcon' => $customerIsSubcon,
                                   'customerSubconRate' => $customerSubconRate));
        $response->emit();
    }

}
