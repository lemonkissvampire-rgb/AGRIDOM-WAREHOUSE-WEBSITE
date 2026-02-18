<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Settings_CustomerPortal_Save_Action extends Settings_Vtiger_Index_Action {

	public function process(Vtiger_Request $request) {
		$qualifiedModuleName = $request->getModule(false);
		$enableModules = $request->get('enableModules');
		$defaultAssignee = $request->get('defaultAssignee');
		$response = new Vtiger_Response();

		global $adb;

		//Save Customer Portal Announcements
		$announcements = $request->valuemap["announcements"];
		
		$numberOfAnnouncements = 0;
		if ($announcements) {
			for ($i = 0; $i < count($announcements); $i++) {
				if ($announcements[$i]["subject"] || $announcements[$i]["description"]) {
					$numberOfAnnouncements += 1;
				}
			}
		}

		if ($numberOfAnnouncements > 0) {

			$announcementSequence = 1;

			$existingAnnouncementIds = [];

			for ($i = 0; $i < count($announcements); $i++) {

				array_push($existingAnnouncementIds, $announcements[$i]["announcementId"]);

				$selectedOrgs = $announcements[$i]["selectedOrgs"] ? $announcements[$i]["selectedOrgs"] : [];

				if ($announcements[$i]["allOrgsCheckBox"] == 1) {
					array_unshift($selectedOrgs, "1");
				}

				//Update, Add and Delete Announcements Based on Selected Orgs
				if ($selectedOrgs) {
					foreach ($selectedOrgs as $organization) {
						$sql = "SELECT announcementid FROM vtiger_customerportal_announcements WHERE announcementid = ? AND accountid = ?";
						$params = array($announcements[$i]["announcementId"], $organization);
						$announcementId = $adb->pquery($sql, $params)->fields["announcementid"];
						
						if ($announcementId) { //Update Announcement (Exists)
							$sql = "UPDATE vtiger_customerportal_announcements SET subject = ?, description = ?, sequence = ? WHERE announcementid = ? AND accountid = ?";
							$params = array($announcements[$i]["subject"], $announcements[$i]["description"], $announcementSequence, $announcements[$i]["announcementId"], $organization);
							$adb->pquery($sql, $params);
						}
						else { //Add Announcement
							$sql = "INSERT INTO vtiger_customerportal_announcements VALUES (?, ?, ?, ?, ?, NOW())";
							$params = array($announcements[$i]["announcementId"], $announcements[$i]["subject"], $announcements[$i]["description"], $organization, $announcementSequence);
							$adb->pquery($sql, $params);
						}
					}

					//Remove also Removed Orgs From the Announcement
					$placeholders = implode(',', array_fill(0, count($selectedOrgs), '?'));

					$deleteSql = "DELETE FROM vtiger_customerportal_announcements WHERE announcementid = ? AND accountid NOT IN ($placeholders)";

					$deleteParams = array_merge(array($announcements[$i]["announcementId"]), $selectedOrgs);

					$adb->pquery($deleteSql, $deleteParams);
				}

				$announcementSequence += 1;
			}

			//Remove also Deleted Announcements
			$placeholders = implode(',', array_fill(0, count($existingAnnouncementIds), '?'));

			$deleteSql = "DELETE FROM vtiger_customerportal_announcements WHERE announcementid NOT IN ($placeholders)";

			$deleteParams = $existingAnnouncementIds;

			$adb->pquery($deleteSql, $deleteParams);

		}
		else { //All Announcements Removed (Delete)
			$deleteSql = "DELETE FROM vtiger_customerportal_announcements";
			$deleteParams = array();
			$adb->pquery($deleteSql, $deleteParams);
		}
		
		if ($defaultAssignee && $enableModules) {
			$moduleModel = Settings_CustomerPortal_Module_Model::getInstance($qualifiedModuleName);
			$moduleModel->set('enableModules', $enableModules);
			$moduleModel->set('defaultAssignee', $defaultAssignee);
			$moduleModel->set('moduleSequence', $request->get('portalModulesInfo'));
			$moduleModel->set('support_notification', $request->get('renewalPeriod'));
			$moduleModel->set('announcement', $request->get('announcement'));
			$moduleModel->set('shortcuts', $request->get('defaultShortcuts'));
			$moduleModel->set('moduleFieldsInfo', $request->get('moduleFieldsInfo'));
			$moduleModel->set('relatedModuleList', $request->get('relatedModuleList'));
			$moduleModel->set('widgets', $request->get('activeWidgets'));
			$moduleModel->set('recordsVisible', $request->get('recordsVisible'));
			$moduleModel->set('recordPermissions', $request->get('recordPermissions'));
			$moduleModel->save();
			$response->setResult(array('success' => true));
		} else {
			$response->setResult(array('success' => false));
		}
		$response->emit();
	}

	public function validateRequest(Vtiger_Request $request) {
		$request->validateWriteAccess();
	}
}
	