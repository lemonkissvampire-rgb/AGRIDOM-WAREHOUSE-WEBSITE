<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Vtiger_Company_UIType extends Vtiger_Base_UIType {

	/**
	 * Function to get the Template name for the current UI Type object
	 * @return <String> - Template Name
	 */
	public function getTemplateName() {
		return 'uitypes/Company.tpl';
	}

	/**
	 * Function to get the Display Value, for the current field type with given DB Insert Value
	 * @param <Object> $value
	 * @return <Object>
	 */
	public function getDisplayValue($value, $record=false, $recordInstance=false) {

		global $adb;

		$sql = "SELECT organizationname
				FROM vtiger_organizationdetails
				WHERE organization_id = ?";
		$params = array($value);
		$result = $adb->pquery($sql, $params);

		$companyName = $result->fields[0] ? $result->fields[0] : '';

		return $companyName;
	}

	public static function getCompanies() {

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

		return $companies;
	}
    
}