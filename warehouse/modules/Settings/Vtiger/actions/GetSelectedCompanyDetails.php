<?php

/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ********************************************************************************** */

class Settings_Vtiger_GetSelectedCompanyDetails_Action extends Settings_Vtiger_Basic_Action {

	public function process(Vtiger_Request $request) {
		$qualifiedModuleName = $request->getModule(false);

		$companyId = 0;
		if (empty($request->get('companyid'))) {
			$companyId = 1;
		}
		else {
			$companyId = $request->get('companyid');
		}

		$moduleModel = Settings_Vtiger_CompanyDetails_Model::getInstance($companyId);

		$viewer = $this->getViewer($request);

		global $adb;

		$sql = "SELECT organization_id, organizationname
				FROM vtiger_organizationdetails
				ORDER BY organization_id ASC";
		$params = array();
		$result = $adb->pquery($sql, $params);

		$companies = [];
		if ($adb->num_rows($result) > 0) {
			while ($row = $adb->fetch_array($result)) {
				$organization_id = $row['organization_id'];
				$organizationname = $row['organizationname'];

				$companies[] = ['id' => $organization_id, 'name' => $organizationname];
			}
		}
		$viewer->assign('COMPANIES', $companies);
		$viewer->assign('COMPANY_ID', $companyId);

		$viewer->assign('MODULE_MODEL', $moduleModel);
		$viewer->assign('ERROR_MESSAGE', $request->get('error'));
		$viewer->assign('QUALIFIED_MODULE', $qualifiedModuleName);
		$viewer->assign('CURRENT_USER_MODEL', Users_Record_Model::getCurrentUserModel());
		$viewer->view('CompanyDetails.tpl', $qualifiedModuleName);
	}
}