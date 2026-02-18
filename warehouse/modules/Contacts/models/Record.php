<?php

/*+***********************************************************************************

 * The contents of this file are subject to the vtiger CRM Public License Version 1.0

 * ("License"); You may not use this file except in compliance with the License

 * The Original Code is:  vtiger CRM Open Source

 * The Initial Developer of the Original Code is vtiger.

 * Portions created by vtiger are Copyright (C) vtiger.

 * All Rights Reserved.

 *************************************************************************************/



class Contacts_Record_Model extends Vtiger_Record_Model {



	/**

	 * Function returns the url for create event

	 * @return <String>

	 */

	function getCreateEventUrl() {

		$calendarModuleModel = Vtiger_Module_Model::getInstance('Calendar');

		return $calendarModuleModel->getCreateEventRecordUrl().'&contact_id='.$this->getId();

	}



	/**

	 * Function returns the url for create todo

	 * @return <String>

	 */

	function getCreateTaskUrl() {

		$calendarModuleModel = Vtiger_Module_Model::getInstance('Calendar');

		return $calendarModuleModel->getCreateTaskRecordUrl().'&contact_id='.$this->getId();

	}


	/**
	 * Function to get Images Data
	 * @return <Array> list of Image names and paths
	 */
	public function getImageDetails() {
        global $site_URL;
		$db = PearDatabase::getInstance();

		$imageDetails = array();
		$recordId = $this->getId();

		if ($recordId) {
                        // Not a good approach to get all the fields if not required(May lead to Performance issue)
			$query = "SELECT vtiger_attachments.attachmentsid, vtiger_attachments.path, vtiger_attachments.name FROM vtiger_attachments
                                  LEFT JOIN vtiger_salesmanattachmentsrel ON vtiger_salesmanattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid
                                  WHERE vtiger_salesmanattachmentsrel.smid=?";

			$result = $db->pquery($query, array($recordId));

			$imageId = $db->query_result($result, 0, 'attachmentsid');
			$imagePath = $db->query_result($result, 0, 'path');
			$imageName = $db->query_result($result, 0, 'name');
            $url = \Vtiger_Functions::getFilePublicURL($imageId, $imageName);

			//decode_html - added to handle UTF-8 characters in file names
			$imageOriginalName = urlencode(decode_html($imageName));
            if($url) {
                $url = $site_URL.$url;
            }

			$imageDetails[] = array(
					'id' => $imageId,
					'orgname' => $imageOriginalName,
					'path' => $imagePath.$imageId,
					'name' => $imageName,
                    'url'  => $url
			);
		}
		return $imageDetails;
	}



	/**

	 * Function to get List of Fields which are related from Contacts to Inventory Record

	 * @return <array>

	 */

	public function getInventoryMappingFields() {

		return array(

				array('parentField'=>'account_id', 'inventoryField'=>'account_id', 'defaultValue'=>''),



				//Billing Address Fields

				array('parentField'=>'mailingcity', 'inventoryField'=>'bill_city', 'defaultValue'=>''),

				array('parentField'=>'mailingstreet', 'inventoryField'=>'bill_street', 'defaultValue'=>''),

				array('parentField'=>'mailingstate', 'inventoryField'=>'bill_state', 'defaultValue'=>''),

				array('parentField'=>'mailingzip', 'inventoryField'=>'bill_code', 'defaultValue'=>''),

				array('parentField'=>'mailingcountry', 'inventoryField'=>'bill_country', 'defaultValue'=>''),

				array('parentField'=>'mailingpobox', 'inventoryField'=>'bill_pobox', 'defaultValue'=>''),



				//Shipping Address Fields

				array('parentField'=>'otherstreet', 'inventoryField'=>'ship_street', 'defaultValue'=>''),

				array('parentField'=>'othercity', 'inventoryField'=>'ship_city', 'defaultValue'=>''),

				array('parentField'=>'otherstate', 'inventoryField'=>'ship_state', 'defaultValue'=>''),

				array('parentField'=>'otherzip', 'inventoryField'=>'ship_code', 'defaultValue'=>''),

				array('parentField'=>'othercountry', 'inventoryField'=>'ship_country', 'defaultValue'=>''),

				array('parentField'=>'otherpobox', 'inventoryField'=>'ship_pobox', 'defaultValue'=>'')

		);

	}



}

