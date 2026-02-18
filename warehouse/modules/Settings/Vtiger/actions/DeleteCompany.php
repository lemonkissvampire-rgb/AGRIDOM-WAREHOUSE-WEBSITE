<?php

/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ********************************************************************************** */

class Settings_Vtiger_DeleteCompany_Action extends Settings_Vtiger_Basic_Action {

	public function process(Vtiger_Request $request) {

		global $adb;

		$companyid = $request->get('companyid');

		$sql = "DELETE FROM vtiger_organizationdetails
				WHERE organization_id = ?";
		$params = array($companyid);
		$adb->pquery($sql, $params);

		return '';
	}
}