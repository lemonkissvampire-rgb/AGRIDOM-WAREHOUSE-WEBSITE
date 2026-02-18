<?php



class RepairReceivingReport_getAssetDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        global $adb;

        $assetNameId = $request->get('assetNameId');

        $sql = 'SELECT vtiger_assetscf.cf_963 as "asset_category", vtiger_assetscf.cf_957 as "asset_number", vtiger_assets.product as "product_id", vtiger_products.productname as "product_name", vtiger_crmentity.smownerid as "asset_owner_id", vtiger_users.userlabel as "asset_owner_name", vtiger_users.email1 as "asset_owner_email", vtiger_users.phone_mobile as "asset_owner_contact_no"
        FROM vtiger_assets
        INNER JOIN vtiger_assetscf ON vtiger_assets.assetsid = vtiger_assetscf.assetsid
        INNER JOIN vtiger_crmentity ON vtiger_assets.assetsid = vtiger_crmentity.crmid
        INNER JOIN vtiger_products ON vtiger_assets.product = vtiger_products.productid
        INNER JOIN vtiger_users ON vtiger_crmentity.smownerid = vtiger_users.id
        WHERE vtiger_assets.assetsid = ?';
        $params = array($assetNameId);
        $result = $adb->pquery($sql, $params);

        $assetCategory = $result->fields['asset_category'] ? $result->fields['asset_category'] : "";
        $assetNumber = $result->fields['asset_number'] ? $result->fields['asset_number'] : "";
        $productId = $result->fields['product_id'] ? $result->fields['product_id'] : 0;
        $productName = $result->fields['product_name'] ? $result->fields['product_name'] : "";
        $assetOwnerId = $result->fields['asset_owner_id'] ? $result->fields['asset_owner_id'] : 0;
        $assetOwnerName = $result->fields['asset_owner_name'] ? $result->fields['asset_owner_name'] : "";
        $assetOwnerEmail = $result->fields['asset_owner_email'] ? $result->fields['asset_owner_email'] : "";
        $assetOwnerContactNo = $result->fields['asset_owner_contact_no'] ? $result->fields['asset_owner_contact_no'] : "";

        $response = new Vtiger_Response();
        $response->setResult(array('assetCategory' => $assetCategory,
                                   'assetNumber' => $assetNumber,
                                   'productId' => $productId,
                                   'productName' => $productName,
                                   'assetOwnerId' => $assetOwnerId,
                                   'assetOwnerName' => $assetOwnerName,
                                   'assetOwnerEmail' => $assetOwnerEmail,
                                   'assetOwnerContactNo' => $assetOwnerContactNo));
        $response->emit();
    }

}
