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


class FleetManagement_getDriverDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {
        global $site_URL;
        global $adb;

        $driverNameId = $request->get('driverNameId');

		if ($driverNameId) {
			$query = "SELECT vtiger_attachments.attachmentsid, vtiger_attachments.path, vtiger_attachments.name FROM vtiger_attachments
                        LEFT JOIN vtiger_salesmanattachmentsrel ON vtiger_salesmanattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid
                        WHERE vtiger_salesmanattachmentsrel.smid=?";

			$result = $adb->pquery($query, array($driverNameId));

			$imageId = $adb->query_result($result, 0, 'attachmentsid');
			$imagePath = $adb->query_result($result, 0, 'path');
			$imageName = $adb->query_result($result, 0, 'name');
            $url = \Vtiger_Functions::getFilePublicURL($imageId, $imageName);

            if($url) {
                $url = $site_URL.$url;
            }

            $query = "SELECT vtiger_users.userlabel, REPLACE(vtiger_profile.profilename, '+Profile', '') AS profilename, vtiger_users.rpas_no, vtiger_users.rpas_no_exp_date, vtiger_users.drivers_license_no, vtiger_users.drivers_license_no_exp_date
                        FROM vtiger_users
                        LEFT JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid
                        LEFT JOIN vtiger_role2profile ON vtiger_user2role.roleid = vtiger_role2profile.roleid
                        LEFT JOIN vtiger_profile ON vtiger_role2profile.profileid = vtiger_profile.profileid
                        WHERE vtiger_users.id = ?";
            $params = array($driverNameId);
            $result = $adb->pquery($query, $params);
            $driverName = $adb->query_result($result, 0, 'userlabel') ? $adb->query_result($result, 0, 'userlabel') : '';
            $driverRole = $adb->query_result($result, 0, 'profilename') ? $adb->query_result($result, 0, 'profilename') : '';
            $driverRPASNo = $adb->query_result($result, 0, 'rpas_no') ? $adb->query_result($result, 0, 'rpas_no') : '';
            $driverRPASNoExpDate = $adb->query_result($result, 0, 'rpas_no_exp_date') ? $adb->query_result($result, 0, 'rpas_no_exp_date') : '';
            $driverLicenseNo = $adb->query_result($result, 0, 'drivers_license_no') ? $adb->query_result($result, 0, 'drivers_license_no') : '';
            $driverLicenseNoExpDate = $adb->query_result($result, 0, 'drivers_license_no_exp_date') ? $adb->query_result($result, 0, 'drivers_license_no_exp_date') : '';
		}

        $response = new Vtiger_Response();
        $response->setResult(array('driverImageUrl' => $url,
                                   'driverName' => $driverName,
                                   'driverRole' => $driverRole,
                                   'driverRPASNo' => $driverRPASNo,
                                   'driverRPASNoExpDate' => $driverRPASNoExpDate,
                                   'driverLicenseNo' => $driverLicenseNo,
                                   'driverLicenseNoExpDate' => $driverLicenseNoExpDate));
        $response->emit();
    }

}
