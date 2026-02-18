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


class SprayingReports_getPilotAssets_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        $pilotNameId = $request->get('pilotNameId');

        global $adb;

        $sql = "SELECT TRIM(vtiger_assets.assetname) as aircraft_type, TRIM(vtiger_assetscf.cf_957) as aircraft_rpu_no
                FROM vtiger_assets
                INNER JOIN vtiger_assetscf ON vtiger_assets.assetsid = vtiger_assetscf.assetsid
                INNER JOIN vtiger_crmentity ON vtiger_assetscf.assetsid = vtiger_crmentity.crmid
                WHERE vtiger_assetscf.cf_963 = 'Drones' AND vtiger_assets.assetstatus = 'In Service' AND NOW() >= vtiger_assets.dateinservice 
                AND vtiger_crmentity.smownerid IN (" . $pilotNameId . ") " .
                "ORDER BY vtiger_assets.dateinservice DESC";
		$params = array();

		$pquery = $adb->pquery($sql, $params);
		// Fetch all rows from the result set
		$pilotAircraftTypes = array();
        $pilotAircraftRPUNos = array();
		while ($aircraft = $adb->fetchByAssoc($pquery)) {
			$pilotAircraftTypes[] = array('name' => $aircraft['aircraft_type']);
            $pilotAircraftRPUNos[] = array('name' => $aircraft['aircraft_rpu_no']);
		}

        $sql = "SELECT assigned_ground_crew
                FROM vtiger_users
                WHERE id = ?";
		$params = array($pilotNameId);

		$pquery = $adb->pquery($sql, $params);
        $assignedGroundCrews = [];
        $result = $pquery->fields[0];
        if ($result) {
            $groundCrews = explode(' |##| ', $result);
            foreach ($groundCrews as $crewId) {
                $sql = "SELECT userlabel
                FROM vtiger_users
                WHERE id = ?";
		        $params = array($crewId);
                $crewName = $adb->pquery($sql, $params)->fields[0];
                $assignedGroundCrews[] = array($crewId => $crewName);
            }
        }

        $response = new Vtiger_Response();
        $response->setResult(array('pilotAircraftTypes' => $pilotAircraftTypes,
                                   'pilotAircraftRPUNos' => $pilotAircraftRPUNos,
                                   'pilotGroundCrews' => $assignedGroundCrews));
        $response->emit();
    }

}
