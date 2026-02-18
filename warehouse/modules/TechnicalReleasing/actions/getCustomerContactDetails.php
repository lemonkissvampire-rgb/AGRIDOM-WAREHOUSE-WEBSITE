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


class TechnicalReleasing_getCustomerContactDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        $contactNameId = $request->get('contactNameId');

        $db = PearDatabase::getInstance();
        $sql = "SELECT email, mobile 
                FROM vtiger_contactdetails 
                WHERE contactid = ?";

        $result = $db->pquery($sql, array($contactNameId));

        $customerEmail = $result->fields['email'] ? $result->fields['email'] : "";

        $customerMobile = $result->fields['mobile'] ? $result->fields['mobile'] : "";

        $response = new Vtiger_Response();
        $response->setResult(array('customerEmail' => $customerEmail,
                                   'customerMobile' => $customerMobile));
        $response->emit();
    }

}
