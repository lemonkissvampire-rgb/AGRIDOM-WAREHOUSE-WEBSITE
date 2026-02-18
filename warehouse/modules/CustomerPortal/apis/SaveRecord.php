<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class CustomerPortal_SaveRecord extends CustomerPortal_FetchRecord {

	protected $recordValues = false;
	protected $mode = 'edit';

	protected function isNewRecordRequest(CustomerPortal_API_Request $request) {
		$recordid = $request->get('recordId');
		return (preg_match("/([0-9]+)x0/", $recordid));
	}

	function process(CustomerPortal_API_Request $request) {
		$response = new CustomerPortal_API_Response();
		global $current_user, $adb;
		$current_user = $this->getActiveUser();

		if ($current_user) {
			$module = $request->get('module');
			$recordId = $request->get('recordId');

			if (!CustomerPortal_Utils::isModuleActive($module)) {
				throw new Exception("Module not accessible", 1412);
				exit;
			}

			if ($module == 'HelpDesk') {
				$recordId = $request->get('recordId');
				$values = $request->get('values') ? $request->get('values') : [];

				if ($recordId == '') {
					$recordModel = Vtiger_Record_Model::getCleanInstance('HelpDesk');
				}
				else {
					$recordId = preg_replace('/^\d+x/', '', $recordId);
					$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $module);
				}

				if (!($recordId == '') && $values['isClosed']) {
					$recordModel->set('ticketstatus', 'Closed');
					$recordModel->set('mode', 'edit');
					$recordModel->save();
				}
				else {
					$ticket_title = $values['ticketSubject'];
					$ticketpriorities = $values['ticketPriority'];
					$ticketcategories = $values['ticketCategory'];

					// Set Assigned User Group by Ticket Category
					$assigned_user_id = "0";
					if ($values['ticketCategory'] == "Material Request")
						$assigned_user_id = "82";
					else if ($values['ticketCategory'] == "Payment Request")
						$assigned_user_id = "83";
					else if ($values['ticketCategory'] == "For Preventive Maintenance" || $values['ticketCategory'] == "For Repair")
						$assigned_user_id = "4";
					else if ($values['ticketCategory'] == "Other Concerns" || $values['ticketCategory'] == "Request for Final Payment Approval")
						$assigned_user_id = "84";
					else if ($values['ticketCategory'] == "System Concerns")
						$assigned_user_id = "8";

					$description = $values['ticketDescription'];

					$contact_id = vtws_getWebserviceEntityId('Contacts', $this->getActiveCustomer()->id);
					$contact_id = $contact_id ? preg_replace('/^\d+x/', '', $contact_id) : 0;

					$from_portal = true;
					
					$accountId = $this->getParent($contact_id);
					$parent_id = $accountId ? preg_replace('/^\d+x/', '', $accountId) : 0;

					$recordModel->set('ticket_title', $ticket_title);
					$recordModel->set('ticketcategories', $ticketcategories);
					$recordModel->set('ticketpriorities', $ticketpriorities);
					$recordModel->set('assigned_user_id', $assigned_user_id);
					$recordModel->set('description', $description);

					if ($recordId == '') {
						$recordModel->set('ticketstatus', 'Open');
						$recordModel->set('contact_id', $contact_id);
						$recordModel->set('from_portal', $from_portal);
						$recordModel->set('parent_id', $parent_id);
						$recordModel->set('source', 'CUSTOMER PORTAL');
					}

					if ($recordId == '') {
						$recordModel->set('mode', '');
						$recordModel->save();

						$recordId = $recordModel->getId();
					}
					else {
						$recordModel->set('mode', 'edit');
						$recordModel->save();
					}
				}

				$response->result['recordId'] = $recordId;
			}
			else if (in_array($module, array('Documents', 'Assets', 'Quotes', 'Contacts', 'Accounts'))) {
				$recordId = $request->get('recordId');
				$valuesJSONString = $request->get('values', '', false);
				$values = "";

				if (!empty($valuesJSONString) && is_string($valuesJSONString)) {
					$values = Zend_Json::decode($valuesJSONString);
				} else {
					$values = $valuesJSONString; // Either empty or already decoded.
				}

				//Avoiding fetching fields from customerportal_fields for Accounts and Contacts
				if ($module !== 'Contacts' && $module !== 'Accounts') {
					//get active fieids with read , write permissions 
					$activeFields = CustomerPortal_Utils::getActiveFields($module, true);
					$editableFields = array();

					foreach ($activeFields as $key => $value) {
						if ($value == 1)
							$editableFields[] = $key;
					}
					if ($module == 'Quotes') {
						$editableFields[] = 'quotestage';
					}

					if (!empty($values)) {
						foreach ($values as $key => $value) {
							if (!in_array($key, $editableFields)) {
								throw new Exception("Specified fields not editable", 1412);
								exit;
							}
						}
					}
				}

				try {
					if (vtws_recordExists($recordId)) {
						// Retrieve or Initalize
						if (!empty($recordId) && !$this->isNewRecordRequest($request)) {
							$this->recordValues = vtws_retrieve($recordId, $current_user);
						}

						// Set the modified values
						if (!empty($values)) {
							foreach ($values as $name => $value) {
								$this->recordValues[$name] = $value;
							}
						}

						if ($module == 'Documents' && php7_count($_FILES)) {
							$file = $_FILES['file'];
							$this->recordValues['notes_title'] = $request->get('filename');
							$this->recordValues['filelocationtype'] = 'I'; // location type is internal
							$this->recordValues['filestatus'] = '1'; //status always active
							$this->recordValues['filename'] = $file['name'];
							$this->recordValues['filetype'] = $file['type'];
							$this->recordValues['filesize'] = $file['size'];
						}

						// Setting missing mandatory fields for record.
						$describe = vtws_describe($module, $current_user);
						$mandatoryFields = CustomerPortal_Utils:: getMandatoryFields($describe);
						foreach ($mandatoryFields as $fieldName => $type) {
							if (!isset($this->recordValues[$fieldName])) {
								if ($type['name'] == 'reference') {
									$crmId = Vtiger_Util_Helper::fillMandatoryFields($fieldName, $module);
									$wsId = vtws_getWebserviceEntityId($type['refersTo'][0], $crmId);
									$this->recordValues[$fieldName] = $wsId;
								} else {
									$this->recordValues[$fieldName] = Vtiger_Util_Helper::fillMandatoryFields($fieldName, $module);
								}
							}
						}
						// Update or Create
						if (isset($this->recordValues['id'])) {
							if ($module == 'Contacts' || $module == 'Accounts') {
								$updatedStatus = vtws_update($this->recordValues, $current_user);
								if ($updatedStatus['id'] == $recordId) {
									$response = new CustomerPortal_API_Response();
									$response->setResult($updatedStatus);
								} else {
									$response->setError("RECORD_NOT_FOUND", "Record does not exist");
								}
								return $response;
							}
							foreach ($mandatoryFields as $fieldName => $type) {
								if (!isset($this->recordValues[$fieldName]) || empty($this->recordValues[$fieldName])) {
									if ($type['name'] !== 'reference') {
										$this->recordValues[$fieldName] = Vtiger_Util_Helper::fillMandatoryFields($fieldName, $module);
									}
								}
							}

							$this->recordValues["cf_933"] = $this->recordValues["cf_933"] === " " ? "" : $this->recordValues["cf_933"];
							$this->recordValues["cf_925"] = $this->recordValues["cf_925"] == " " ? "" : $this->recordValues["cf_925"];

							$this->recordValues = vtws_update($this->recordValues, $current_user);
						} else {
							$this->mode = 'create';

							$this->recordValues["cf_933"] = $this->recordValues["cf_933"] === " " ? "" : $this->recordValues["cf_933"];
							$this->recordValues["cf_925"] = $this->recordValues["cf_925"] == " " ? "" : $this->recordValues["cf_925"];

							//Setting source to customer portal
							$this->recordValues['source'] = 'CUSTOMER PORTAL';
							$this->recordValues = vtws_create($module, $this->recordValues, $current_user);
						}

						// Update the record id
						$request->set('recordId', $this->recordValues['id']);
						$idComponents = explode('x', $this->recordValues['id']);
						$recordId = $idComponents[1];

						if ($module == 'Documents') {
							$contact = new Contacts();
							$contact->save_related_module('Contacts', $this->getActiveCustomer()->id, 'Documents', array($recordId));

							//relate Document with a Ticket OR Project
							$parentId = $request->get('parentId');

							if (!empty($parentId) && $this->isRecordAccessible($parentId)) {
								$focus = CRMEntity::getInstance('Documents');
								$parentIdComponents = explode('x', $parentId);
								$focus->insertintonotesrel($parentIdComponents[1], $recordId);
							}
						}

						if (php7_count($_FILES)) {
							$_FILES = Vtiger_Util_Helper::transformUploadedFiles($_FILES, true);
							$attachmentType = $request->get('attachmentType');
							$focus = CRMEntity::getInstance($module);
							$focus->uploadAndSaveFile($recordId, $module, $_FILES['file'], $attachmentType);
						}

						// Gather response with full details
						$response = parent::process($request);
					} else {
						$response->setError("RECORD_NOT_FOUND", "Record does not exist");
					}
				} catch (Exception $e) {
					$response->setError($e->getCode(), $e->getMessage());
				}
			} else {
				$response->setError(1404, 'save operation not supported for this module');
			}
			return $response;
		}
	}
}
