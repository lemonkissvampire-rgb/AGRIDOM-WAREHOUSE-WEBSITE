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


class ServiceContracts_getServiceProviderDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        global $adb;

        $selectedRecordId = $request->get('selectedRecordId');
		$selectedName = $request->get('selectedName');
		$source_module = $request->get('source_module');

        $serviceProviderAddress = '';

        if ($source_module == 'Contacts') {
            $sql = "SELECT cf_1126 
                    FROM vtiger_contactscf 
                    WHERE contactid = ?";
            $params = array($selectedRecordId);
            $result = $adb->pquery($sql, $params);

            $serviceProviderAddress = $adb->query_result($result, 0, 'cf_1126') ? $adb->query_result($result, 0, 'cf_1126') : '';
        }
        else if ($source_module == 'Accounts') {
            $sql = 'SELECT bill_street
                    FROM vtiger_accountbillads
                    WHERE accountaddressid = ?';
            $params = array($selectedRecordId);
            $result = $adb->pquery($sql, $params);

            $serviceProviderAddress = $adb->query_result($result, 0, 'bill_street') ? $adb->query_result($result, 0, 'bill_street') : '';
        }

        $response = new Vtiger_Response();
        $response->setResult(array('serviceProviderAddress' => $serviceProviderAddress));
        $response->emit();
    }

}
