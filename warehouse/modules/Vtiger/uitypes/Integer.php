<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Vtiger_Integer_UIType extends Vtiger_Base_UIType {

	/**
	 * Function to get the Template name for the current UI Type object
	 * @return <String> - Template Name
	 */
	public function getTemplateName() {
		return 'uitypes/Number.tpl';
	}

	public function getDisplayValue($value) {
		if ($value) {
			if ($_REQUEST['view'] == 'List') {
				$value = strip_tags($value);
			}
			
			if ($_REQUEST['module'] == 'FleetPORequest' || $_REQUEST['module'] == 'Reports' || $_REQUEST['module'] == 'SprayingReports'
			|| $_REQUEST['module'] == 'Contacts' || $_REQUEST['module'] == 'Accounts') {
				$value = rtrim(rtrim($value, '0'), '.');
			}
			return $value;
		}
		return null;
	}
}