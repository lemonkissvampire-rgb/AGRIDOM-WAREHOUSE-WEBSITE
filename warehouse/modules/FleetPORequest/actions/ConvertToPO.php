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


class FleetPORequest_ConvertToPO_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        global $adb;
        
        $selected_ids = $request->get('selected_ids') ? explode(",", $request->get('selected_ids')) : [];
        $page_record_ids = $request->get('page_record_ids') ? explode(",", $request->get('page_record_ids')) : [];

        if ($request->get('mode') == 'ConvertCurrentPage') {
            $selected_ids = $page_record_ids;
        }

        $_REQUEST['subtotal'] = 0;
        $subject = '';
        $totalProductCount = 0;

        $poDescription = '';

        foreach ($selected_ids as $selectedId) {
            $totalProductCount = $totalProductCount + 1;

            $FleetPORequestRecordModel = Vtiger_Record_Model::getInstanceById($selectedId, 'FleetPORequest');
            $PurchaseOrderRecordModel = Vtiger_Record_Model::getCleanInstance('PurchaseOrder');

            //Save Purchase Order Details
            $fleetporequest_no = $FleetPORequestRecordModel->get('fleetporequest_no') ? $FleetPORequestRecordModel->getModule()->getField('fleetporequest_no')->get('label') . ": " . $FleetPORequestRecordModel->get('fleetporequest_no') . "\n" : '';
            $fleetporequestDate = $FleetPORequestRecordModel->get('po_request_date') ? $FleetPORequestRecordModel->getModule()->getField('po_request_date')->get('label') . ": " . $FleetPORequestRecordModel->get('po_request_date') . "\n" : '';
            $vehicleName = $FleetPORequestRecordModel->get('vehicle_name') ? $FleetPORequestRecordModel->getModule()->getField('vehicle_name')->get('label') . ": " . strip_tags($FleetPORequestRecordModel->getDisplayValue('vehicle_name')) . "\n" : '';
            $company = $FleetPORequestRecordModel->get('company') ? $FleetPORequestRecordModel->getModule()->getField('company')->get('label') . ": " . strip_tags($FleetPORequestRecordModel->getDisplayValue('company')) . "\n" : '';
            $department = $FleetPORequestRecordModel->get('cf_925') ? $FleetPORequestRecordModel->getModule()->getField('cf_925')->get('label') . ": " . $FleetPORequestRecordModel->get('cf_925') . "\n" : '';
            $fuelStation = $FleetPORequestRecordModel->get('auto_shop_id') ? $FleetPORequestRecordModel->getModule()->getField('auto_shop_id')->get('label') . ": " . strip_tags($FleetPORequestRecordModel->getDisplayValue('auto_shop_id')) . "\n" : '';
            $farmLocation = $FleetPORequestRecordModel->get('fleetporequestfarmlocations') ? $FleetPORequestRecordModel->getModule()->getField('fleetporequestfarmlocations')->get('label') . ": " . $FleetPORequestRecordModel->get('fleetporequestfarmlocations') . "\n" : '';
            $hectares = $FleetPORequestRecordModel->get('hectares') > 0 ? $FleetPORequestRecordModel->getModule()->getField('hectares')->get('label') . ": " . $FleetPORequestRecordModel->get('hectares') . "\n" : '';
            $description = $FleetPORequestRecordModel->get('description') ? $FleetPORequestRecordModel->get('description') . "\n" : '';
            $remarks = $FleetPORequestRecordModel->get('remarks') ? $FleetPORequestRecordModel->get('remarks') . "\n" : '';
            $tempPODescription = $fleetporequest_no . $fleetporequestDate . $vehicleName . $company . $department . $fuelStation . $farmLocation . $hectares . $description . $remarks;
            
            $poDescription = $poDescription ? $poDescription . " " . $FleetPORequestRecordModel->get('fleetporequest_no') : "Fuel PO No: " . $FleetPORequestRecordModel->get('fleetporequest_no');

            $fuelStationId = $FleetPORequestRecordModel->get('auto_shop_id');
            if ($fuelStationId > 0) {
                $PurchaseOrderRecordModel->set('account_id', $fuelStationId);
                $OrganizationRecordModel = Vtiger_Record_Model::getInstanceById($fuelStationId, 'Accounts');

                $street = $OrganizationRecordModel->get('bill_street');
                $city = $OrganizationRecordModel->get('bill_city');
                $state = $OrganizationRecordModel->get('bill_state');
                $postalcode = $OrganizationRecordModel->get('bill_code');
                $country = $OrganizationRecordModel->get('bill_country');

                $addressParts = array_filter([$street, $city, $state, $postalcode, $country]); // Remove empty values
                $vendorAddress = implode(', ', $addressParts);
                $PurchaseOrderRecordModel->set('vendor_address', $vendorAddress);
            }
            $companyId = $FleetPORequestRecordModel->get('company');
            if ($companyId > 0) {
                $PurchaseOrderRecordModel->set('company', $companyId);

                $sql = "SELECT *
                        FROM vtiger_organizationdetails
                        WHERE organization_id = ?";
                $params = array($companyId);
                $result = $adb->pquery($sql, $params);
                $row = $adb->fetch_array($result);

                $address = $row['address'] ? strip_tags($FleetPORequestRecordModel->getDisplayValue('company')) . ', ' . $row['address'] : strip_tags($FleetPORequestRecordModel->getDisplayValue('company'));
                $PurchaseOrderRecordModel->set('bill_street', $address);
                $PurchaseOrderRecordModel->set('bill_city', $row['city']);
                $PurchaseOrderRecordModel->set('bill_state', $row['state']);
                $PurchaseOrderRecordModel->set('bill_code', $row['code']);
                $PurchaseOrderRecordModel->set('bill_country', $row['country']);

                $PurchaseOrderRecordModel->set('ship_street', $address);
                $PurchaseOrderRecordModel->set('ship_city', $row['city']);
                $PurchaseOrderRecordModel->set('ship_state', $row['state']);
                $PurchaseOrderRecordModel->set('ship_code', $row['code']);
                $PurchaseOrderRecordModel->set('ship_country', $row['country']);
            }

            $sql = "SELECT productid
                    FROM vtiger_products
                    WHERE productname = ?";
            $params = array($FleetPORequestRecordModel->get('fleetporequestitems'));
            $result = $adb->pquery($sql, $params);
            $row = $adb->fetch_array($result); // Fetch only the first row
            $productid = $row['productid'] ? $row['productid'] : ''; // Extract productid

            //Save Purchase Order Products Table
            $PurchaseOrderRecordModel->set('region_id', 0);
            $PurchaseOrderRecordModel->set('currency_id', 1);
            $PurchaseOrderRecordModel->set('conversion_rate', 1.00000);

            $_REQUEST['taxtype'] = 'group';
            $_REQUEST['totalProductCount'] = $totalProductCount;

            $_REQUEST['hidtax_row_no0'] = '';
            $_REQUEST['productName0'] = '';
            $_REQUEST['hdnProductId0'] = '';
            $_REQUEST['lineItemType0'] = '';
            $_REQUEST['subproduct_ids0'] = '';
            $_REQUEST['comment0'] = '';
            $_REQUEST['qty0'] = 1;
            $_REQUEST['margin0'] = 0;
            $_REQUEST['listPrice0'] = 0;
            $_REQUEST['discount_type0'] = 'zero';
            $_REQUEST['discount0'] = 'on';
            $_REQUEST['discount_percentage0'] = '';
            $_REQUEST['discount_amount0'] = '';

            $_REQUEST['hidtax_row_no' . $totalProductCount] = '';
            $_REQUEST['hdnProductId' . $totalProductCount] = $productid;
            $_REQUEST['lineItemType' . $totalProductCount] = 'Products';
            $_REQUEST['subproduct_ids' . $totalProductCount] = '';
            $_REQUEST['comment' . $totalProductCount] = $FleetPORequestRecordModel->get('fleetporequest_no') ? $FleetPORequestRecordModel->get('invoice_date') . "\n" . $FleetPORequestRecordModel->get('fleetporequest_no') : '';
            $_REQUEST['class' . $totalProductCount] = $FleetPORequestRecordModel->get('plate_no') ? $FleetPORequestRecordModel->get('plate_no') : '';
            $_REQUEST['qty' . $totalProductCount] = $FleetPORequestRecordModel->get('item_actual_quantity') ? (float) $FleetPORequestRecordModel->get('item_actual_quantity') : 0;
            $_REQUEST['margin' . $totalProductCount] = '';
            $_REQUEST['listPrice' . $totalProductCount] = $FleetPORequestRecordModel->get('item_unit_price') ? (float) $FleetPORequestRecordModel->get('item_unit_price') / 1.12 : 0;
            $_REQUEST['unit_of_measure' . $totalProductCount] = $FleetPORequestRecordModel->get('fleetporequestitemunittype') ? $FleetPORequestRecordModel->get('fleetporequestitemunittype') : '';
            $_REQUEST['discount_type' . $totalProductCount] = 'zero';
            $_REQUEST['discount' . $totalProductCount] = 'on';
            $_REQUEST['discount_percentage' . $totalProductCount] = 0;
            $_REQUEST['discount_amount' . $totalProductCount] = 0;

            $subtotal = $_REQUEST['qty' . $totalProductCount] * round($_REQUEST['listPrice' . $totalProductCount], 2);
            $_REQUEST['subtotal'] = $_REQUEST['subtotal'] + $subtotal;
        }

        $_REQUEST['discount_type_final'] = 'zero';
        $_REQUEST['discount_final'] = 'on';
        $_REQUEST['discount_percentage_final'] = 0;
        $_REQUEST['discount_amount_final'] = 0.00;
        $_REQUEST['shipping_handling_charge'] = 0;
        $_REQUEST['tax1_group_percentage'] = 12;

        $_REQUEST['s_h_percent'] = 0.00;
        $_REQUEST['adjustmentType'] = '+';
        $_REQUEST['adjustment'] = 0;

        $_REQUEST['pre_tax_total'] = $_REQUEST['subtotal'];
        $_REQUEST['tax1_group_amount'] = $_REQUEST['subtotal'] * 0.12;
        $_REQUEST['total'] = $_REQUEST['subtotal'] + $_REQUEST['tax1_group_amount'];

        $PurchaseOrderRecordModel->set('paid', 0.00);
        $PurchaseOrderRecordModel->set('balance', $_REQUEST['total']);

        $PurchaseOrderRecordModel->set('postatus', 'Created');

        $sql = "SELECT tandc
                FROM vtiger_inventory_tandc
                WHERE type = 'PurchaseOrder'";
        $params = array();
        $result = $adb->pquery($sql, $params);
        $row = $adb->fetch_array($result); // Fetch only the first row
        $termsAndConditions = $row['tandc'] ? $row['tandc'] : '';
        $PurchaseOrderRecordModel->set('terms_conditions', $termsAndConditions);

        $PurchaseOrderRecordModel->save();

        $subject = 'Fuel PO: ' . $PurchaseOrderRecordModel->get('purchaseorder_no');
        $PurchaseOrderRecordModel->set('subject', $subject);
        $PurchaseOrderRecordModel->set('mode', 'edit');
        $PurchaseOrderRecordModel->save();

        foreach ($selected_ids as $selectedId) {
            $parentModuleName = 'FleetPORequest';
            $parentModuleModel = Vtiger_Module_Model::getInstance($parentModuleName);
            $parentRecordId = $selectedId;
            $relatedModule = $PurchaseOrderRecordModel->getModule();
            $relatedRecordId = $PurchaseOrderRecordModel->getId();

            $relationModel = Vtiger_Relation_Model::getInstance($parentModuleModel, $relatedModule);
            $relationModel->addRelation($parentRecordId, $relatedRecordId);

            $relatedRecord = Vtiger_Record_Model::getInstanceById($selectedId, 'FleetPORequest');
            $relatedRecord->set('has_purchase_order', '1');
            $relatedRecord->set('mode', 'edit');
            $relatedRecord->save();
        }

        header("Location: index.php?module=PurchaseOrder&view=List&app=INVENTORY");
    }
}
