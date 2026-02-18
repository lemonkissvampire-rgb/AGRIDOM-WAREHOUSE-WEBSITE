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


class StockTransfer_validateStockTransfer_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {
        global $adb;

        $response = new Vtiger_Response();
        $errorMessage = '';

        $formData = [];
        $dataString = $request->get('data') ? $request->get('data') : '';
        parse_str($dataString, $formData);

        $recordId = $formData['record'] ? $formData['record'] : 0;

        $isApproved = $formData['approve'] == 'on' ? true : false;

        $oldStorageLocation = $formData['old_storage_location'] ? $formData['old_storage_location'] : '';
        $newStorageLocation = $formData['new_storage_location'] ? $formData['new_storage_location'] : '';

		$item_name_values = $formData['item_name_value'] ? $formData['item_name_value'] : [];
		$item_module_values = $formData['item_module_value'] ? $formData['item_module_value'] : [];
		$item_transfer_quantity_values = $formData['item_transfer_quantity_value'] ? $formData['item_transfer_quantity_value'] : [];

        array_pop($item_name_values);
        array_pop($item_name_values);
		array_pop($item_module_values);
        array_pop($item_module_values);
		array_pop($item_transfer_quantity_values);

        $itemsToSave = [];
        $itemCrmIds = [];
        $hasDuplicates = false;
        $duplicatedCrmId = '';
        $duplicatedCrmModule = '';

		for ($i = 0; $i < count($item_name_values); $i++) {
			if ($item_name_values[$i] > 0) {
                // Check duplicate BEFORE inserting
                if (in_array($item_name_values[$i], $itemCrmIds)) {
                    // duplicate found
                    $duplicatedCrmId = $item_name_values[$i];
                    $duplicatedCrmModule = $item_module_values[$i];
                    $hasDuplicates = true;
                    break;
                }
                // Save tracking
                $itemCrmIds[] = $item_name_values[$i];

				$itemsToSave[$i]['stocktransferid'] = $recordId ? $recordId : 0;
				$itemsToSave[$i]['item_crmid'] = $item_name_values[$i] ? $item_name_values[$i] : 0;
				$itemsToSave[$i]['item_module'] = $item_module_values[$i] ? $item_module_values[$i] : '';
				$itemsToSave[$i]['item_transfer_quantity'] = $item_transfer_quantity_values[$i] ? $item_transfer_quantity_values[$i] : 0;
			}
		}

        if ($hasDuplicates) {
            $referenceRecordModel = Vtiger_Record_Model::getInstanceById($duplicatedCrmId, $duplicatedCrmModule);

            $item_module_no = '';
            if ($duplicatedCrmModule == 'Products') {
                $item_module_no = $referenceRecordModel->get('product_no');
            }
            else if ($duplicatedCrmModule == 'Assets') {
                $item_module_no = $referenceRecordModel->get('asset_no');
            }

            $errorMessage = 'Duplicate Item Detected: ' . $item_module_no;
        }
        else if (count($itemsToSave) > 0) {
            foreach ($itemsToSave as $item) {
                $item_crmid = $item['item_crmid'];
                $item_module = $item['item_module'];
                $item_transfer_quantity = $item['item_transfer_quantity'];

                $referenceRecordModel = Vtiger_Record_Model::getInstanceById($item_crmid, $item_module);
                $item_module_no = '';
                $item_product_code = '';

                if ($item_module == 'Products') {
                    $item_module_no = $referenceRecordModel->get('product_no');
                    $item_product_code = $referenceRecordModel->get('productcode');

                    $sql = "SELECT pls.qtyinstock
                            FROM vtiger_products_locations_quantities pls
                            WHERE pls.productid = ? AND pls.cf_859 = ?";
                    $params = array($item_crmid, $oldStorageLocation);
                    $resultQuantity = $adb->pquery($sql, $params);

                    $item_old_storage_quantity = $adb->query_result($resultQuantity, 0, 'qtyinstock') > 0 ? $adb->query_result($resultQuantity, 0, 'qtyinstock') : 0;
                }
                else if ($item_module == 'Assets') {
                    $item_module_no = $referenceRecordModel->get('asset_no');
                    $item_product_code = $referenceRecordModel->get('cf_957') ? $referenceRecordModel->get('cf_957') : '';
                    if ($item_product_code == '') {
                        $item_product_code = $referenceRecordModel->get('cf_955') ? $referenceRecordModel->get('cf_955') : '';
                    }

                    if ($referenceRecordModel->get('cf_965') == $oldStorageLocation) {
                        $item_old_storage_quantity = 1;
                    }
                    else {
                        $item_old_storage_quantity = 0;
                    }
                }

                if ($item_module == 'Products' && !($item_transfer_quantity > 0)) {
                    $errorMessage = 'Item Transfer Quantity Must be Greater than 0 for ' . $item_module_no;
                    break;
                }
                else if ($item_module == 'Products' && !($item_old_storage_quantity > 0)) {
                    $errorMessage = 'Quantity is 0 in Old Storage Location for ' . $item_module_no;
                    break;
                }
                else if ($item_module == 'Assets' && !($item_old_storage_quantity > 0)) {
                    $errorMessage = 'Item Not in Old Storage Location for ' . $item_module_no;
                    break;
                }
                else if ($item_module == 'Products' && $item_old_storage_quantity < $item_transfer_quantity) {
                    $errorMessage = 'Transfer Quantity ' . $item_transfer_quantity . ' Exceeds Stock Quantity ' . $item_old_storage_quantity . ' in Old Storage Location for ' . $item_module_no;
                    break;
                }
            }
        }
        else if ($isApproved) {
            $errorMessage = 'You Need To Add Items to the Stock Transfer';
        }
        
        $response->setResult(['errorMessage' => $errorMessage]);
        $response->emit();
    }
}
