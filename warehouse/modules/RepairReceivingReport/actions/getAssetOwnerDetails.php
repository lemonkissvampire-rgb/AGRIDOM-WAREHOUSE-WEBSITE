<?php



class RepairReceivingReport_getAssetOwnerDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        global $adb;

        $assetOwnerId = $request->get('assetOwnerId');

        $sql = 'SELECT vtiger_users.email1 as "asset_owner_email", vtiger_users.phone_mobile as "asset_owner_contact_no"
        FROM vtiger_users
        WHERE vtiger_users.id = ?';
        $params = array($assetOwnerId);
        $result = $adb->pquery($sql, $params);

        $assetOwnerEmail = $result->fields['asset_owner_email'] ? $result->fields['asset_owner_email'] : "";
        $assetOwnerContactNo = $result->fields['asset_owner_contact_no'] ? $result->fields['asset_owner_contact_no'] : "";

        $response = new Vtiger_Response();
        $response->setResult(array('assetOwnerEmail' => $assetOwnerEmail,
                                   'assetOwnerContactNo' => $assetOwnerContactNo));
        $response->emit();
    }

}
