<?php

/* +**********************************************************************************

 * The contents of this file are subject to the vtiger CRM Public License Version 1.1

 * ("License"); You may not use this file except in compliance with the License

 * The Original Code is: vtiger CRM Open Source

 * The Initial Developer of the Original Code is vtiger.

 * Portions created by vtiger are Copyright (C) vtiger.

 * All Rights Reserved.

 * ***********************************************************************************/



class CustomerPortal_FetchAnnouncement extends CustomerPortal_API_Abstract {


	function process(CustomerPortal_API_Request $request) {

		global $adb;

		$response = new CustomerPortal_API_Response();

		$current_user = $this->getActiveUser();

		if ($current_user) {

			$customerId = $this->getActiveCustomer()->id;
			$contactWebserviceId = vtws_getWebserviceEntityId('Contacts', $customerId);
			$accountId = $this->getParent($contactWebserviceId);

			$pos = strpos($accountId, 'x');
			$accountId = substr($accountId, $pos + 1);

			$sql = "SELECT DISTINCT subject, description, MIN(createdtime) AS createdtime FROM vtiger_customerportal_announcements WHERE accountid = ? or accountid = 1 GROUP BY announcementid ORDER BY sequence ASC";
			$pquery = $adb->pquery($sql, array($accountId));
			//Fetch all announcements from the result set
			$announcements = array();
			while ($announcement = $adb->fetchByAssoc($pquery)) {
				$announcements[] = $announcement;
			}

			$response->setResult(array('announcements' => $announcements));

		}

		return $response;

	}

}

