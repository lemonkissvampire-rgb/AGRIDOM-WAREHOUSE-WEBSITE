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


class TechnicalReleasing_getPilotRPASDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        $pilotNameId = $request->get('pilotNameId');

        $db = PearDatabase::getInstance();
        $sql = "SELECT rpas_no, rpas_no_exp_date
                FROM vtiger_users
                WHERE id = ?";

        $result = $db->pquery($sql, array($pilotNameId));

        $pilotRPASNo = $result->fields['rpas_no'] ? $result->fields['rpas_no'] : "";

        $pilotRPASNoExpDate = $result->fields['rpas_no_exp_date'] ? $result->fields['rpas_no_exp_date'] : null;

        // Get the current user's date format preference
        $currentUser = Users_Record_Model::getCurrentUserModel();
        $currentUserDateFormat = $currentUser->get('date_format');

        if ($pilotRPASNoExpDate) {
            // Convert the MySQL date string to a Unix timestamp
            $timestamp = strtotime($pilotRPASNoExpDate);
            // Format the timestamp based on the desired format
            $formattedRPASNoExpDate = date(str_replace(["mm", "dd", "yyyy"], ["m", "d", "Y"], $currentUserDateFormat), $timestamp);
        }

        $response = new Vtiger_Response();
        $response->setResult(array('pilotRPASNo' => $pilotRPASNo,
                                   'pilotRPASNoExpDate' => $formattedRPASNoExpDate));
        $response->emit();
    }

}
