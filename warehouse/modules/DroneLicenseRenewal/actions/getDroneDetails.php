<?php



class DroneLicenseRenewal_getDroneDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        global $adb;

        $droneId = $request->get('droneId') > 0 ? $request->get('droneId') : 0;

        $assetType = '';
        $rpuNumber = '';
        $serialNumber = '';
        $operatorNameValue = '';
        $operatorNameDisplay = '';
        $operatorAddress = '';
        $productName = '';

        if ($droneId > 0) {
            $assetRecordModel = Vtiger_Record_Model::getInstanceById($droneId, 'Assets');

            $assetType = $assetRecordModel->get('cf_963') ? $assetRecordModel->get('cf_963') : '';
            $rpuNumber = $assetRecordModel->get('cf_957') ? $assetRecordModel->get('cf_957') : '';
            $serialNumber = $assetRecordModel->get('cf_955') ? $assetRecordModel->get('cf_955') : '';
            $operatorNameValue = $assetRecordModel->get('assigned_user_id') ? $assetRecordModel->get('assigned_user_id') : '';
        
            if ($operatorNameValue > 0) {
                $operatorNameDisplay = $assetRecordModel->getDisplayValue('assigned_user_id') ? strip_tags($assetRecordModel->getDisplayValue('assigned_user_id')) : '';

                $userRecordModel = Vtiger_Record_Model::getInstanceById($operatorNameValue, 'Users');

                $operatorStreetAddress = $userRecordModel->get('address_street') ? $userRecordModel->get('address_street') : '';
                $operatorCityAddress = $userRecordModel->get('address_city') ? ', ' . $userRecordModel->get('address_city') : '';
                $operatorStateAddress = $userRecordModel->get('address_state') ? ', ' . $userRecordModel->get('address_state') : '';
                $operatorPostalCodeAddress = $userRecordModel->get('address_postalcode') ? ', ' . $userRecordModel->get('address_postalcode') : '';
                $operatorCountryAddress = $userRecordModel->get('address_country') ? ', ' .$userRecordModel->get('address_country') : '';

                $operatorAddress = $operatorStreetAddress . $operatorCityAddress . $operatorStateAddress . $operatorPostalCodeAddress . $operatorCountryAddress;
                $operatorAddress = preg_replace('/^\s*,\s*/', '', $operatorAddress);
            }

            $productId = $assetRecordModel->get('product') > 0 ? $assetRecordModel->get('product') : 0;

            if ($productId > 0) {
                $productRecordModel = Vtiger_Record_Model::getInstanceById($productId, 'Products');
                $productName = $productRecordModel->get('productname') ? $productRecordModel->get('productname') : '';
            }
        }

        $response = new Vtiger_Response();
        $response->setResult(array(
                                'assetType' => $assetType,
                                'rpuNumber' => $rpuNumber,
                                'serialNumber' => $serialNumber,
                                'operatorNameValue' => $operatorNameValue,
                                'operatorNameDisplay' => $operatorNameDisplay,
                                'operatorAddress' => $operatorAddress,
                                'productName' => $productName
                                 ));
        $response->emit();
    }

}
