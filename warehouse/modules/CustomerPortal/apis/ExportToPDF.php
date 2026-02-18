<?php

class CustomerPortal_ExportToPDF extends CustomerPortal_API_Abstract {

    /**
     * Returns the Vtiger_Record_Model for a given recordId
     */
    function process(CustomerPortal_API_Request $request) {
        $response = new CustomerPortal_API_Response();

        $recordId = $request->get('recordId');
        if (preg_match('/x(\d+)$/', $recordId, $matches)) {
            $recordId = $matches[1];
        }
        $module = $request->get('module');

        if ($module == 'Quotes') {
            vimport('~~/modules/Quotes/QuotePDFController.php');
        }
        elseif ($module == 'Invoice') {
            vimport('~~/modules/Invoice/InvoicePDFController.php');
        }

        $_GET['module'] = $module;
		$_GET['record'] = $recordId;

        global $currentModule; 
        $currentModule = $module;

        $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $module);
		$result = $recordModel->getPortalPDF();

        $pdfData = $result['pdfData'];
        $fileName = $result['fileName'];

        // Encode so it can go through JSON
        $pdfBase64 = base64_encode($pdfData);

        $response->setResult([
            'pdf' => $pdfBase64,
            'fileName' => $fileName
        ]);

        return $response;
    }
}
