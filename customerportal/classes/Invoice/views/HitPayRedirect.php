<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Invoice_HitPayRedirect_View extends Portal_Default_View {

    public function preProcess(Portal_Request $request, $display = true) {
        // Do nothing — prevent header
    }

    public function postProcess(Portal_Request $request) {
        // Do nothing — prevent footer
    }

    public function process(Portal_Request $request) {
		$recordId = $request->data['id'];
        $module = $request->data['module'];

		$customerPortalUrl = Portal_Config_Data::get('portal.url');
		$goBackUrl = $customerPortalUrl . '/index.php?module=Invoice&view=Detail&id=' . $recordId;

        $viewer = $this->getViewer($request);

		$viewer->assign('GO_BACK_URL', $goBackUrl);

        $viewer->display('Invoice/partials/HitPayRedirect.tpl');
    }

}
