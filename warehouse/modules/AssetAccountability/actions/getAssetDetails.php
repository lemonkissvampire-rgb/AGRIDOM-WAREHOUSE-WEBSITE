<?php




class AssetAccountability_getAssetDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        global $adb;

        $assetId = $request->get('assetId');
        $assetsRecordModel = Vtiger_Record_Model::getInstanceById($assetId, 'Assets');

        $assetType = $assetsRecordModel->get('cf_963');

        $assetNumber = '';
        if ($assetsRecordModel->get('cf_957')) {
            $assetNumber = $assetsRecordModel->get('cf_957');
        }
        else if ($assetsRecordModel->get('cf_955')) {
            $assetNumber = $assetsRecordModel->get('cf_955');
        }

        $assetCompanyId = $assetsRecordModel->get('company');
        if ($assetCompanyId > 0) {
            $sql = "SELECT organizationname
                    FROM vtiger_organizationdetails
                    WHERE organization_id = ?";
            $params = array($assetCompanyId);
            $result = $adb->pquery($sql, $params);
            $assetCompanyName = $result->fields[0] ? $result->fields[0] : '';
        }
        else {
            $assetCompanyName = '';
        }

        $assetDepartment = $assetsRecordModel->get('cf_925');
        $assetStorageLocation = $assetsRecordModel->get('cf_965');
        $assetCondition = $assetsRecordModel->get('assetaccountabilityassetcondition');

        $response = new Vtiger_Response();
        $response->setResult(array('assetType' => $assetType,
                                   'assetNumber' => $assetNumber,
                                   'assetCompanyId' => $assetCompanyId,
                                   'assetCompanyName' => $assetCompanyName,
                                   'assetDepartment' => $assetDepartment,
                                   'assetStorageLocation' => $assetStorageLocation,
                                   'assetCondition' => $assetCondition));
        $response->emit();
    }

}
