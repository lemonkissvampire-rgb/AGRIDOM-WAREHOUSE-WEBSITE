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


class Invoice_getVehicleDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        global $adb;

        $driverNameId = $request->get('driverNameId');
        $driverName = $request->get('driverName');

        $sql = "SELECT cf_957
                FROM vtiger_assets
                INNER JOIN vtiger_crmentity ON vtiger_assets.assetsid = vtiger_crmentity.crmid
                LEFT JOIN vtiger_assetscf ON vtiger_assets.assetsid = vtiger_assetscf.assetsid
                WHERE vtiger_assetscf.cf_963 = 'Service Vehicles' AND vtiger_crmentity.smownerid = ?";
        $params = array($driverNameId);
        $result = $adb->pquery($sql, $params);

        $vehiclePlateNo = $result->fields[0] ? $result->fields[0] : '';

        $response = new Vtiger_Response();
        $response->setResult(array('vehiclePlateNo' => $vehiclePlateNo));
        $response->emit();
    }

}
