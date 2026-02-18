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

class TechnicalReceiving_getASCPilotContactDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        $ascPilotNameId = $request->get('ascPilotNameId');

        $db = PearDatabase::getInstance();
        $sql = "SELECT email1, phone_mobile
                FROM vtiger_users
                WHERE id = ?";

        $result = $db->pquery($sql, array($ascPilotNameId));

        $ascPilotEmailAddress = $result->fields['email1'] ? $result->fields['email1'] : "";

        $ascPilotContactNo = $result->fields['phone_mobile'] ? $result->fields['phone_mobile'] : "";

        $response = new Vtiger_Response();
        $response->setResult(array('ascPilotEmailAddress' => $ascPilotEmailAddress,
                                   'ascPilotContactNo' => $ascPilotContactNo));
        $response->emit();
    }

}
