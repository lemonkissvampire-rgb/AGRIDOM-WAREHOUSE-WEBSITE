<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class Faq_FetchRecords_API extends Portal_Default_API {

	public function process(Portal_Request $request) {
		$module = $request->getModule();
		$language = $request->getLanguage();
		$params = $request->get('q');
		$pageNo = $params['page'];
		if ($params['field'] == 'faqcategories' && empty($params['value']) && isset($params['value'])) {
			$params['value'] = 'NULL';
		}
		$filter = array($params['field'] => $params['value']);

		if (empty($pageNo))
			$pageNo = 0;
		$pageLimit = $params['pageLimit'];
		if (empty($pageLimit))
			$pageLimit = 10;
		$filter = array_filter($filter);
		if (!empty($filter)) {
			$params['fields'] = json_encode($filter);
		}
		$result = Vtiger_Connector::getInstance()->fetchRecords($module, $request->get('label'), $request->get('q', array()), $params['fields'], $pageNo, $pageLimit);

		$response = new Portal_Response();
		$response->setResult($this->processRecordsResponse($result, $module, $language));
		return $response;
	}

	public function processRecordsResponse($result, $module, $language) {
		$records = $result['records'];
		$result['headers'] = '';
		$result['records'] = $records;
		$result['edits'] = '';
		$result['pageLimit'] = 10;
		return $result;
	}

}
