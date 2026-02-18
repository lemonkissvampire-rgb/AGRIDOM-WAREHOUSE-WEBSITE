<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Invoice_ExportToPDF_API extends Portal_Default_API {

    public function process(Portal_Request $request) {
        $module = $request->getModule();
        $recordId = $request->get('recordId');

        $result = Vtiger_Connector::getInstance()->exportToPDF($recordId, $module);

        // Decode base64 back into binary PDF data
        $pdfData = base64_decode($result['pdf']);
        $fileName = $result['fileName'];

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $fileName . '"');
        header('Content-Length: ' . strlen($pdfData));

        echo $pdfData;
        exit;
    }
}
