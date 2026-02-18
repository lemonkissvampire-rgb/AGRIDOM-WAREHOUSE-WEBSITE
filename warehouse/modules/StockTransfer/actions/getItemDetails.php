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


class StockTransfer_getItemDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {
        global $adb;

        $module = $request->get('module');
        $itemId = $request->get('itemId') ? $request->get('itemId') : 0;
        $refModule = $request->get('refModule') ? $request->get('refModule') : '';

        $referenceRecordModel = '';

        $itemModuleNo = '';
        $itemProductCode = '';
        if ($refModule == 'Products' && $itemId > 0) {
            $referenceRecordModel = Vtiger_Record_Model::getInstanceById($itemId, $refModule);
            $itemModuleNo = $referenceRecordModel->get('product_no') ? $referenceRecordModel->get('product_no') : '';
            $itemProductCode = $referenceRecordModel->get('productcode') ? $referenceRecordModel->get('productcode') : '';
            $oldStorageLocation = '';
        }
        else if ($refModule == 'Assets' && $itemId > 0) {
            $referenceRecordModel = Vtiger_Record_Model::getInstanceById($itemId, $refModule);
            $itemModuleNo = $referenceRecordModel->get('asset_no') ? $referenceRecordModel->get('asset_no') : '';

            $assetType = $referenceRecordModel->get('cf_963') ? $referenceRecordModel->get('cf_963') : '';

            $itemProductCode = $referenceRecordModel->get('cf_957') ? $referenceRecordModel->get('cf_957') : '';

            if ($itemProductCode == '') {
                $itemProductCode = $referenceRecordModel->get('cf_955') ? $referenceRecordModel->get('cf_955') : '';
            }

            $oldStorageLocation = $referenceRecordModel->get('cf_965') ? $referenceRecordModel->get('cf_965') : '';
        }

        $response = new Vtiger_Response();
        $response->setResult(array('itemModuleNo' => $itemModuleNo,  
                                   'itemProductCode' => $itemProductCode,
                                   'oldStorageLocation' => $oldStorageLocation));
        $response->emit();
    }

}
