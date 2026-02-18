<?php



class DroneLicenseRenewal_getDroneManufacturerDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        global $adb;

        $droneManufacturerId = $request->get('droneManufacturerId') > 0 ? $request->get('droneManufacturerId') : 0;

        $address = '';

        if ($droneManufacturerId > 0) {
            $droneManufacturerRecordModel = Vtiger_Record_Model::getInstanceById($droneManufacturerId, 'Accounts');
            
            $billStreet = $droneManufacturerRecordModel->get('bill_street') ? $droneManufacturerRecordModel->get('bill_street') : '';
            $billPOBox= $droneManufacturerRecordModel->get('bill_pobox') ? ', ' . $droneManufacturerRecordModel->get('bill_pobox') : '';
            $billCity = $droneManufacturerRecordModel->get('bill_city') ? ', ' . $droneManufacturerRecordModel->get('bill_city') : '';
            $billState = $droneManufacturerRecordModel->get('bill_state') ? ', ' . $droneManufacturerRecordModel->get('bill_state') : '';
            $billCode = $droneManufacturerRecordModel->get('bill_code') ? ', ' . $droneManufacturerRecordModel->get('bill_code') : '';
            $billCountry = $droneManufacturerRecordModel->get('bill_country') ? ', ' . $droneManufacturerRecordModel->get('bill_country') : '';
            
            $address = $billStreet . $billPOBox . $billCity . $billState . $billCode . $billCountry;
            $address = preg_replace('/^\s*,\s*/', '', $address);
        }

        $response = new Vtiger_Response();
        $response->setResult(array(
                                'address' => $address
                                 ));
        $response->emit();
    }

}
