{*<!--
/*********************************************************************************
  ** The contents of this file are subject to the vtiger CRM Public License Version 1.0
   * ("License"); You may not use this file except in compliance with the License
   * The Original Code is: vtiger CRM Open Source
   * The Initial Developer of the Original Code is vtiger.
   * Portions created by vtiger are Copyright (C) vtiger.
   * All Rights Reserved.
  *
 ********************************************************************************/
-->*}
{strip}
{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
{if $FIELD_MODEL->get('uitype') eq '53'}
	{assign var=ALL_ACTIVEUSER_LIST value=$FIELD_INFO['picklistvalues'][vtranslate('LBL_USERS')]}
	{assign var=ALL_ACTIVEGROUP_LIST value=$FIELD_INFO['picklistvalues'][vtranslate('LBL_GROUPS')]}
	{assign var=ASSIGNED_USER_ID value=$FIELD_MODEL->get('name')}
        {assign var=CURRENT_USER_ID value=$USER_MODEL->get('id')}
	{assign var=FIELD_VALUE value=$FIELD_MODEL->get('fieldvalue')}

	{assign var=ACCESSIBLE_USER_LIST value=$USER_MODEL->getAccessibleUsersForModule($MODULE)}
	{assign var=ACCESSIBLE_GROUP_LIST value=$USER_MODEL->getAccessibleGroupForModule($MODULE)}

	{if $MODULE eq 'Invoice' && $FIELD_VALUE eq ''}
		{assign var=FIELD_VALUE value=''}
	{else if $MODULE eq 'AssetAccountability' && $FIELD_VALUE eq '' && ($FIELD_MODEL->get('name') neq 'issued_by_employee_name' && $FIELD_MODEL->get('name') neq 'approved_by')}
		{assign var=FIELD_VALUE value=''}
	{else if $MODULE eq 'PurchaseOrder' && $FIELD_VALUE eq '' && ($FIELD_MODEL->get('name') eq 'reviewed_by')}
		{assign var=FIELD_VALUE value=''}
	{else if $MODULE eq 'CashAdvance' && $FIELD_VALUE eq '' && ($FIELD_MODEL->get('name') eq 'requestor_name' || $FIELD_MODEL->get('name') eq 'supervisor_name' || $FIELD_MODEL->get('name') eq 'manager_name')}
		{assign var=FIELD_VALUE value=''}
	{else if $MODULE eq 'Liquidation' && $FIELD_VALUE eq '' && ($FIELD_MODEL->get('name') eq 'prepared_by_name' || $FIELD_MODEL->get('name') eq 'reviewed_by_name' || $FIELD_MODEL->get('name') eq 'recommending_by_name')}
		{assign var=FIELD_VALUE value=''}
	{else if $FIELD_VALUE eq ''}
		{assign var=FIELD_VALUE value=$CURRENT_USER_ID}
	{/if}
	<select class="inputElement select2" type="owner" data-fieldtype="owner" data-fieldname="{$ASSIGNED_USER_ID}" data-name="{$ASSIGNED_USER_ID}" name="{$ASSIGNED_USER_ID}" 
            {if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
            {if php7_count($FIELD_INFO['validator'])} 
                data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
            {/if}
            >

		{if $MODULE eq 'ServiceContracts' && $FIELD_MODEL->get('name') eq 'acknowledged_by'} <option value="0">Not Yet Acknowledged</option> {/if}
		{if $MODULE eq 'ServiceContracts' && $FIELD_MODEL->get('name') eq 'noted_by'} <option value="0">Not Yet Noted</option> {/if}
		{if ($MODULE eq 'FleetPORequest' || $MODULE eq 'ServiceContracts' || $MODULE eq 'PurchaseOrder' || $MODULE eq 'AssetAccountability' || $MODULE eq 'StockTransfer') && $FIELD_MODEL->get('name') eq 'approved_by'} <option value="0">Not Yet Approved</option> {/if}
		{if $MODULE eq 'FleetPORequest' && $FIELD_MODEL->get('name') eq 'driverid'} <option value="0">No Assignee</option> {/if}
		{if $MODULE eq 'Assets' && $FIELD_MODEL->get('name') eq 'assigned_user_id'} <option value="0">No Assignee</option> {/if}
		{if $MODULE eq 'AssetAccountability' && ($FIELD_MODEL->get('name') neq 'issued_by_employee_name' && $FIELD_MODEL->get('name') neq 'approved_by')} <option value="0">No Assignee</option> {/if}
		{if $MODULE eq 'PurchaseOrder' && ($FIELD_MODEL->get('name') eq 'reviewed_by')} <option value="0">No Assignee</option> {/if}
		{if $MODULE eq 'CashAdvance' && ($FIELD_MODEL->get('name') eq 'requestor_name' || $FIELD_MODEL->get('name') eq 'supervisor_name' || $FIELD_MODEL->get('name') eq 'manager_name')} <option value="0">No Assignee</option> {/if}
		{if $MODULE eq 'Liquidation' && ($FIELD_MODEL->get('name') eq 'prepared_by_name' || $FIELD_MODEL->get('name') eq 'reviewed_by_name' || $FIELD_MODEL->get('name') eq 'recommending_by_name')} <option value="0">No Assignee</option> {/if}
		{if $FIELD_MODEL->isCustomField() || $VIEW_SOURCE eq 'MASSEDIT' || $MODULE eq 'Invoice'} <option value="">{vtranslate('LBL_SELECT_OPTION','Vtiger')}</option> {/if}
		<optgroup label="{vtranslate('LBL_USERS')}">
			{foreach key=OWNER_ID item=OWNER_NAME from=$ALL_ACTIVEUSER_LIST}
                    <option value="{$OWNER_ID}" data-picklistvalue= '{$OWNER_NAME}' {if $FIELD_VALUE eq $OWNER_ID && $VIEW_SOURCE neq 'MASSEDIT'} selected {/if}
						{if array_key_exists($OWNER_ID, $ACCESSIBLE_USER_LIST)} data-recordaccess=true {else} data-recordaccess=false {/if}
						data-userId="{$CURRENT_USER_ID}">
                    {$OWNER_NAME}
                    </option>
			{/foreach}
		</optgroup>
		<optgroup label="{vtranslate('LBL_GROUPS')}">
			{foreach key=OWNER_ID item=OWNER_NAME from=$ALL_ACTIVEGROUP_LIST}
				<option value="{$OWNER_ID}" data-picklistvalue= '{$OWNER_NAME}' {if $FIELD_MODEL->get('fieldvalue') eq $OWNER_ID} selected {/if}
					{if array_key_exists($OWNER_ID, $ACCESSIBLE_GROUP_LIST)} data-recordaccess=true {else} data-recordaccess=false {/if} >
				{$OWNER_NAME}
				</option>
			{/foreach}
		</optgroup>
	</select>
{/if}
{* TODO - UI type 52 needs to be handled *}
{/strip}
