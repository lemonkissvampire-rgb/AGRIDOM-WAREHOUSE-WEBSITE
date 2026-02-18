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


class SprayingReports_getGroundCrewAssets_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        $groundCrewNameIds = explode(",", $request->get('groundCrewNameIds'));

        $groundCrewGensets = array();
        $groundCrewVehicles = array();
        $groundCrewBatteries = array();

        global $adb;

        foreach ($groundCrewNameIds as $groundCrewNameId) {
            $sql = "SELECT TRIM(vtiger_assets.assetname) as genset_used
                FROM vtiger_assets
                INNER JOIN vtiger_assetscf ON vtiger_assets.assetsid = vtiger_assetscf.assetsid
                INNER JOIN vtiger_crmentity ON vtiger_assetscf.assetsid = vtiger_crmentity.crmid
                WHERE vtiger_assetscf.cf_963 = 'Gensets' AND vtiger_assets.assetstatus = 'In Service' AND NOW() >= vtiger_assets.dateinservice AND vtiger_crmentity.smownerid = ?
                ORDER BY vtiger_assets.dateinservice DESC";
            $params = array($groundCrewNameId);

            $pquery = $adb->pquery($sql, $params);
            // Fetch all rows from the result set
            while ($genset = $adb->fetchByAssoc($pquery)) {
                $groundCrewGensets[] = array('name' => $genset['genset_used']);
            }

            $sql = "SELECT TRIM(vtiger_assets.assetname) as vehicle_used
                    FROM vtiger_assets
                    INNER JOIN vtiger_assetscf ON vtiger_assets.assetsid = vtiger_assetscf.assetsid
                    INNER JOIN vtiger_crmentity ON vtiger_assetscf.assetsid = vtiger_crmentity.crmid
                    WHERE vtiger_assetscf.cf_963 = 'Service Vehicles' AND vtiger_assets.assetstatus = 'In Service' AND NOW() >= vtiger_assets.dateinservice AND vtiger_crmentity.smownerid = ?
                    ORDER BY vtiger_assets.dateinservice DESC";
            $params = array($groundCrewNameId);

            $pquery = $adb->pquery($sql, $params);
            // Fetch all rows from the result set
            while ($vehicle = $adb->fetchByAssoc($pquery)) {
                $groundCrewVehicles[] = array('name' => $vehicle['vehicle_used']);
            }

            $sql = "SELECT TRIM(vtiger_assets.assetname) as battery_used
            FROM vtiger_assets
            INNER JOIN vtiger_assetscf ON vtiger_assets.assetsid = vtiger_assetscf.assetsid
            INNER JOIN vtiger_crmentity ON vtiger_assetscf.assetsid = vtiger_crmentity.crmid
            WHERE vtiger_assetscf.cf_963 = 'Drone Batteries' AND vtiger_assets.assetstatus = 'In Service' AND NOW() >= vtiger_assets.dateinservice AND vtiger_crmentity.smownerid = ?
            ORDER BY vtiger_assets.dateinservice DESC";
            $params = array($groundCrewNameId);

            $pquery = $adb->pquery($sql, $params);
            // Fetch all rows from the result set
            while ($battery = $adb->fetchByAssoc($pquery)) {
                $groundCrewBatteries[] = array('name' => $battery['battery_used']);
            }
        }

        $response = new Vtiger_Response();
        $response->setResult(array('groundCrewGensets' => $groundCrewGensets,
                                   'groundCrewVehicles' => $groundCrewVehicles,
                                   'groundCrewBatteries' => $groundCrewBatteries));
        $response->emit();
    }

}
