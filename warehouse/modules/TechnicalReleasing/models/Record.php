<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class TechnicalReleasing_Record_Model extends Vtiger_Record_Model {

	/**
	 * Function to get the Display Name for the record
	 * @return <String> - Entity Display Name for the record
	 */
	public function getDisplayName() {
		return Vtiger_Util_Helper::getRecordName($this->getId());
	}

	/**
	 * Function to get URL for Export the record as PDF
	 * @return <type>
	 */
	public function getExportPDFUrl() {
		return "index.php?module=".$this->getModuleName()."&action=ExportPDF&record=".$this->getId();
	}

	/**
	 * Function to get URL for Convert FAQ
	 * @return <String>
	 */
	public function getConvertServiceUrl() {
		return "index.php?module=".$this->getModuleName()."&action=ConvertService&record=".$this->getId();
	}

	/**
	 * Function to get this record and details as PDF
	 */
	public function getPDF() {
		$recordId = $this->getId();
		$moduleName = $this->getModuleName();

		$controllerClassName = "Vtiger_". $moduleName ."PDFController";

		$controller = new $controllerClassName($moduleName);
		$controller->loadRecord($recordId);

		$fileName = $moduleName.'_'.getModuleSequenceNumber($moduleName, $recordId);
		$controller->Output($fileName.'.pdf', 'D');
	}

	/**
	 * Function to get Comments List of this Record
	 * @return <String>
	 */
	public function getCommentsList() {
		$db = PearDatabase::getInstance();
		$commentsList = array();

		$result = $db->pquery("SELECT commentcontent AS comments FROM vtiger_modcomments WHERE related_to = ?", array($this->getId()));
		$numOfRows = $db->num_rows($result);

		for ($i=0; $i<$numOfRows; $i++) {
			array_push($commentsList, $db->query_result($result, $i, 'comments'));
		}

		return $commentsList;
	}

	/**
	 * Function to get Instance of Technical Releasing Record Model using Technical Receiving RecordModel
	 * @param  TechnicalReceiving_Record_Model
	 * @return TechnicalReleasing_Record_Model
	 */
	public static function getInstanceFromTechnicalReceiving($parentRecordModel) {
		$recordModel = Vtiger_Record_Model::getCleanInstance('TechnicalReleasing');
		$fieldMappingList = TechnicalReleasing_Record_Model::getTechnicalReceivingToTechnicalReleasingMappingFields();

		foreach ($fieldMappingList as $fieldMapping) {
			$technicalreceivingField = $fieldMapping['technicalreceivingField'];
			$technicalreleasingField = $fieldMapping['technicalreleasingField'];
			if (!empty ($technicalreceivingField)) {
				$technicalreleasingData[$technicalreleasingField] = $parentRecordModel->get($technicalreceivingField);
			} else {
				$technicalreleasingData[$technicalreleasingField] = $fieldMapping['defaultValue'];
			}
		}

		$currentDate = date("Y-m-d");
		$technicalreleasingData['releasedate'] = $currentDate;

		$technicalreleasingData['document_code'] = "FRM-SPO-02";
		$technicalreleasingData['document_revision_no'] = 0;

		global $adb;

		$pilotNameId = $technicalreleasingData['pilot_name'];

		if ($pilotNameId) {
			$sql = "SELECT rpas_no, rpas_no_exp_date FROM vtiger_users WHERE id = ?";
			$params = array($pilotNameId);

			$result = $adb->pquery($sql, $params);
			$pilot_rpas_no = $result->fields['rpas_no'] ? $result->fields['rpas_no'] : "";
			$pilot_rpas_no_exp_date = $result->fields['rpas_no_exp_date'] ? $result->fields['rpas_no_exp_date'] : null;

			if ($pilot_rpas_no) {
				$technicalreleasingData['pilot_rpas_no'] = $pilot_rpas_no;
			}
			if ($pilot_rpas_no_exp_date) {
				$technicalreleasingData['pilot_rpas_no_exp_date'] = $pilot_rpas_no_exp_date;
			}
		}

		$recordModel->setData($technicalreleasingData);

		return $recordModel;
	}

	/**
	 * Function get List of Fields which are mapping from Technical Receiving to Service
	 * @return <array>
	 */
	public static function getTechnicalReceivingToTechnicalReleasingMappingFields() {
		return array(
				array('technicalreceivingField'=>'title', 'technicalreleasingField'=>'title', 'defaultValue'=>''),
				array('technicalreceivingField'=>'assigned_user_id', 'technicalreleasingField'=>'assigned_user_id', 'defaultValue'=>''),
				array('technicalreceivingField'=>'assigned_user_id', 'technicalreleasingField'=>'released_by_name', 'defaultValue'=>''),
				array('technicalreceivingField'=>'technicalpriorities', 'technicalreleasingField'=>'technicalpriorities', 'defaultValue'=>''),
				array('technicalreceivingField'=>'technicalseverities', 'technicalreleasingField'=>'technicalseverities', 'defaultValue'=>''),
				array('technicalreceivingField'=>'technicaldronemodelname', 'technicalreleasingField'=>'technicaldronemodelname', 'defaultValue'=>''),
				array('technicalreceivingField'=>'cf_897', 'technicalreleasingField'=>'cf_897', 'defaultValue'=>''),
				array('technicalreceivingField'=>'technicalgensetserialno', 'technicalreleasingField'=>'technicalgensetserialno', 'defaultValue'=>''),
				array('technicalreceivingField'=>'technicalcategories', 'technicalreleasingField'=>'technicalcategories', 'defaultValue'=>''),
				array('technicalreceivingField'=>'asc_pilot_name', 'technicalreleasingField'=>'pilot_name', 'defaultValue'=>''),
				array('technicalreceivingField'=>'description', 'technicalreleasingField'=>'description', 'defaultValue'=>'')
		);
	}

	public function updateTechnicalReceiving() {
		global $adb;

		$recordModel = $this;
		$recordId = $recordModel->getId();

		$sql = "UPDATE vtiger_technicalreceiving
				SET status = 'Closed'
				WHERE technicalreceivingid = (
					SELECT technicalreceivingid
					FROM vtiger_technicalreleasing
					WHERE technicalreleasingid = ?)";
		$params = array($recordId);
		$adb->pquery($sql, $params);
	}
}