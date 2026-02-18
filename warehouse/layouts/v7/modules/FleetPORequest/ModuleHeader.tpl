{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.1
* ("License"); You may not use this file except in compliance with the License
* The Original Code is: vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
*************************************************************************************}

{strip}
	<input type="hidden" id="currentUserId" value="{$CURRENT_USER_ID}">
	<input type="hidden" id="currentDate" value="{$CURRENT_DATE}">
	<input type="hidden" id="viewMode" value="{$VIEW}">
	<input type="hidden" id="isSelfApprove" value="{$MODULE_UTILITY_PERMISSIONS[16]}">
	<input type="hidden" id="vehicleGreatestOdometer" value="0">
	<div class="col-sm-11 col-xs-10 padding0 module-action-bar clearfix coloredBorderTop">
		<div class="module-action-content clearfix {$MODULE}-module-action-content">
			<div class="col-lg-7 col-md-6 col-sm-5 col-xs-11 padding0 module-breadcrumb module-breadcrumb-{$smarty.request.view} transitionsAllHalfSecond">
				{assign var=MODULE_MODEL value=Vtiger_Module_Model::getInstance($MODULE)}
				{if $MODULE_MODEL->getDefaultViewName() neq 'List'}
					{assign var=DEFAULT_FILTER_URL value=$MODULE_MODEL->getDefaultUrl()}
				{else}
					{assign var=DEFAULT_FILTER_ID value=$MODULE_MODEL->getDefaultCustomFilter()}
					{if $DEFAULT_FILTER_ID}
						{assign var=CVURL value="&viewname="|cat:$DEFAULT_FILTER_ID}
						{assign var=DEFAULT_FILTER_URL value=$MODULE_MODEL->getListViewUrl()|cat:$CVURL}
					{else}
						{assign var=DEFAULT_FILTER_URL value=$MODULE_MODEL->getListViewUrlWithAllFilter()}
					{/if}
				{/if}
				<a title="{vtranslate($MODULE, $MODULE)}" href='{$DEFAULT_FILTER_URL}&app={$SELECTED_MENU_CATEGORY}'><h4 class="module-title pull-left text-uppercase"> {vtranslate($MODULE, $MODULE)} </h4>&nbsp;&nbsp;</a>
                                {if isset($smarty.session.lvs) && isset($smarty.session.lvs.$MODULE) && isset($smarty.session.lvs.$MODULE.viewname)}
					{assign var=VIEWID value=$smarty.session.lvs.$MODULE.viewname}
				{/if}
				{if isset($VIEWID) && $VIEWID}
					{foreach item=FILTER_TYPES from=$CUSTOM_VIEWS}
						{foreach item=FILTERS from=$FILTER_TYPES}
							{if $FILTERS->get('cvid') eq $VIEWID}
								{assign var=CVNAME value=$FILTERS->get('viewname')}
								{break}
							{/if}
						{/foreach}
					{/foreach}
					<p class="current-filter-name filter-name pull-left cursorPointer" title="{$CVNAME}"><span class="fa fa-angle-right pull-left" aria-hidden="true"></span><a href='{$MODULE_MODEL->getListViewUrl()}&viewname={$VIEWID}&app={$SELECTED_MENU_CATEGORY}'>&nbsp;&nbsp;{$CVNAME}&nbsp;&nbsp;</a> </p>
				{/if}
				{assign var=SINGLE_MODULE_NAME value='SINGLE_'|cat:$MODULE}
				{foreach item=NAME_FIELD from=$MODULE_MODEL->getNameFields()}
					{assign var=FIELD_MODEL value=$MODULE_MODEL->getField($NAME_FIELD)}
					{if $FIELD_MODEL->getPermissions()}
						{if isset($RECORD) && $RECORD and $smarty.request.view eq 'Edit'}
							<p class="current-filter-name filter-name pull-left "><span class="fa fa-angle-right pull-left" aria-hidden="true"></span><a title="{$FIELD_MODEL->getDisplayValue($RECORD->get($NAME_FIELD))}">&nbsp;&nbsp;{vtranslate('LBL_EDITING', $MODULE)} : &nbsp;{$FIELD_MODEL->getDisplayValue($RECORD->get($NAME_FIELD))} &nbsp;&nbsp;</a></p>
						{else if $smarty.request.view eq 'Edit'}
							<p class="current-filter-name filter-name pull-left "><span class="fa fa-angle-right pull-left" aria-hidden="true"></span><a>&nbsp;&nbsp;{vtranslate('LBL_ADDING_NEW', $MODULE)}&nbsp;&nbsp;</a></p>
						{/if}
						{if $smarty.request.view eq 'Detail'}
							<p class="current-filter-name filter-name pull-left"><span class="fa fa-angle-right pull-left" aria-hidden="true"></span><a title="{$FIELD_MODEL->getDisplayValue($RECORD->get($NAME_FIELD))}">&nbsp;&nbsp;{$FIELD_MODEL->getDisplayValue($RECORD->get($NAME_FIELD))} &nbsp;&nbsp;</a></p>
						{/if}
					{/if}
				{/foreach}
			</div>
			<div class="col-lg-5 col-md-6 col-sm-7 col-xs-1 padding0 pull-right">
				<div id="appnav" class="navbar-right">
					<nav class="navbar navbar-inverse border0 margin0">
						{if $MODULE_BASIC_ACTIONS|@count gt 0}
						<div class="container-fluid">
							<div class="navbar-header bg-white marginTop5px">
								<button type="button" class="navbar-toggle collapsed margin0" data-toggle="collapse" data-target="#appnavcontent" aria-expanded="false">
									<i class="fa fa-ellipsis-v"></i>
								</button>
							</div>

							<div class="navbar-collapse collapse" id="appnavcontent" aria-expanded="false" style="height: 1px;">
								<ul class="nav navbar-nav">
									{foreach item=BASIC_ACTION from=$MODULE_BASIC_ACTIONS}
										{if $BASIC_ACTION->getLabel() == 'LBL_IMPORT'}
											<li>
												<button id="{$MODULE}_basicAction_{Vtiger_Util_Helper::replaceSpaceWithUnderScores($BASIC_ACTION->getLabel())}" type="button" class="btn addButton btn-default module-buttons"
														{if stripos($BASIC_ACTION->getUrl(), 'javascript:')===0}
													onclick='{$BASIC_ACTION->getUrl()|substr:strlen("javascript:")};'
														{else}
													onclick="Vtiger_Import_Js.triggerImportAction('{$BASIC_ACTION->getUrl()}')"
														{/if}>
													<div class="fa {$BASIC_ACTION->getIcon()}" aria-hidden="true"></div>&nbsp;&nbsp;
													{vtranslate($BASIC_ACTION->getLabel(), $MODULE)}
												</button>
											</li>
										{else}
											<li>
												<button id="createFleetPORequest" type="button" class="btn addButton btn-default module-buttons">
													<div class="fa {$BASIC_ACTION->getIcon()}" aria-hidden="true"></div>&nbsp;&nbsp;
													{vtranslate($BASIC_ACTION->getLabel(), $MODULE)}
												</button>
											</li>
										{/if}
									{/foreach}
									{if $MODULE_SETTING_ACTIONS|@count gt 0}
										<li>
											<div class="settingsIcon">
												<button type="button" class="btn btn-default module-buttons dropdown-toggle" data-toggle="dropdown" aria-expanded="false" title="{vtranslate('LBL_SETTINGS', $MODULE)}">
													<span class="fa fa-wrench" aria-hidden="true"></span>&nbsp;{vtranslate('LBL_CUSTOMIZE', 'Reports')}&nbsp; <span class="caret"></span>
												</button>
												<ul class="detailViewSetting dropdown-menu">
													{foreach item=SETTING from=$MODULE_SETTING_ACTIONS}
														<li id="{$MODULE_NAME}_listview_advancedAction_{$SETTING->getLabel()}"><a href={$SETTING->getUrl()}>{vtranslate($SETTING->getLabel(), $MODULE_NAME ,vtranslate($MODULE_NAME, $MODULE_NAME))}</a></li>
													{/foreach}
												</ul>
											</div>
										</li>
									{/if}
								</ul>

							</div><!-- /.navbar-collapse -->
						</div><!-- /.container-fluid -->
						{/if}
					</nav>
				</div>
			</div>
		</div>
		{if $FIELDS_INFO neq null}
			<script type="text/javascript">
				var uimeta = (function () {
					var fieldInfo = {$FIELDS_INFO};
					return {
						field: {
							get: function (name, property) {
								if (name && property === undefined) {
									return fieldInfo[name];
								}
								if (name && property) {
									return fieldInfo[name][property]
								}
							},
							isMandatory: function (name) {
								if (fieldInfo[name]) {
									return fieldInfo[name].mandatory;
								}
								return false;
							},
							getType: function (name) {
								if (fieldInfo[name]) {
									return fieldInfo[name].type
								}
								return false;
							}
						},
					};
				})();
			</script>
		{/if}
	</div>
<!-- Create Fuel PO Request Modal Structure -->
<style>
    #createFuelPORequestModalContent::-webkit-scrollbar {
        width: 8px; /* Width of the scrollbar */
    }
    #createFuelPORequestModalContent::-webkit-scrollbar-track {
        background: #f1f1f1; /* Background of the track */
    }
    #createFuelPORequestModalContent::-webkit-scrollbar-thumb {
        background: #666; /* Scrollbar thumb color */
        border-radius: 10px; /* Rounded corners */
    }
    #createFuelPORequestModalContent::-webkit-scrollbar-thumb:hover {
        background: #555; /* Thumb color on hover */
    }
</style>
{if $VIEW != 'Edit'}
	<br>
	<div id="createFuelPORequestModal" style="display: none; position: fixed; z-index: 5; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); justify-content: center; align-items: center;">
		<div id="createFuelPORequestModalContent" style="background-color: #fff; padding-bottom: 20px; padding-right: 20px; padding-left: 20px; border: 1px solid #888; width: 370px; max-height: 85%; text-align: center; box-sizing: border-box; overflow-y: auto;">
			<!-- Sticky Header -->
			<div style="position: sticky; top: 0; background-color: white; z-index: 10; padding-top: 5px; width: 100%; height: 70px;">	
				<span id="createFuelPORequestCloseModal" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; ">&times;</span>
				<br>
				<h3 style="margin: 0;">Create Fuel PO Request</h3>
			</div>
			<form id="EditView" method="POST" action="index.php?module=FleetPORequest&action=CreateFleetPORequest" enctype="multipart/form-data" style="margin-top: 0px;">
					<table>
					{foreach $CREATE_FIELDS as $CREATE_FIELD_MODEL}
						{if $CREATE_FIELD_MODEL->get('uitype') == 102 || $CREATE_FIELD_MODEL->get('uitype') == 73}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var=FIELD_NAME value=$FIELD_MODEL->get('name')}
							{assign var=FIELD_VALUE value=$FIELD_MODEL->get('fieldvalue')}
							{assign var="REFERENCE_LIST" value=$FIELD_MODEL->getReferenceList()}
							{assign var="REFERENCE_LIST_COUNT" value=php7_count($REFERENCE_LIST)}
							{assign var="SPECIAL_VALATOR" value=$FIELD_MODEL->getValidator()}
							{assign var="AUTOFILL_VALUE" value=$FIELD_MODEL->getAutoFillValue()}
							{assign var="QUICKCREATE_RESTRICTED_MODULES" value=Vtiger_Functions::getNonQuickCreateSupportedModules()}
							<tr>
								<td class="colspan=1" style="font-size:15px; width:15px; text-align: center; padding-left: 10px">{$FIELD_MODEL->get('label')}:</td>
								<td class="colspan=1" style="vertical-align: middle; padding-left:15px">
									<div class="referencefield-wrapper {if $FIELD_VALUE neq 0} selected {/if}" 
										style="display: flex; align-items: left; text-align: left;">
										<input name="popupReferenceModule" type="hidden" value="{$FIELD_INFO['referencemodules'][0]}" />
										{assign var="displayId" value=$FIELD_VALUE}
										<div class="input-group" style="display: flex; align-items: left">
											<!-- Hidden field -->
											<input name="{$FIELD_MODEL->getFieldName()}" type="hidden"
												value="{$FIELD_VALUE}" class="sourceField"
												data-displayvalue='{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}'
												{if $AUTOFILL_VALUE} data-autofill={Zend_Json::encode($AUTOFILL_VALUE)} {/if}/>

											<!-- Input textbox -->
											<input id="{$FIELD_NAME}_display" name="{$FIELD_MODEL->getFieldName()}_display"
												data-fieldname="{$FIELD_MODEL->getFieldName()}"
												data-fieldtype="reference" type="text"
												class="marginLeftZero autoComplete inputElement"
												value="{$FIELD_MODEL->getEditViewDisplayValue($displayId)}"
												placeholder="{vtranslate('LBL_TYPE_SEARCH',$MODULE)}"
												style="width: 120px; vertical-align: middle; display: inline-block;"
												{if $displayId neq 0}disabled="disabled"{/if}
												{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" data-rule-reference_required="true" {/if}
												{if php7_count($FIELD_INFO['validator'])} 
													data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
												{/if} />

											<!-- Clear button -->
											<a href="#" class="clearReferenceSelection {if $FIELD_VALUE eq 0}hide{/if}"
												style="display: inline-block; width: 20px; line-height: 18.67px; text-align: center;">
												x
											</a>

											<!-- Search button -->
											<span class="input-group-addon relatedPopup cursorPointer"
												title="{vtranslate('LBL_SELECT', $MODULE)}"
												style="vertical-align: middle; width: 30px; display: inline-block; height: 30px; line-height: 30px; padding: 0;">
												<i id="{$MODULE}_editView_fieldName_{$FIELD_NAME}_select" class="fa fa-search"></i>
											</span>

											<!-- Create button -->
											{if Users_Privileges_Model::isPermitted($FIELD_INFO['referencemodules'][0], 'Create')}
											<span class="input-group-addon createReferenceRecord cursorPointer clearfix"
												title="{vtranslate('LBL_CREATE', $MODULE)}"
												style="vertical-align: middle; width: 30px; display: inline-block; height: 30px; line-height: 30px; padding: 0;">
												<i id="{$MODULE}_editView_fieldName_{$FIELD_NAME}_create" class="fa fa-plus"></i>
											</span>
											{/if}
										</div>
									</div>
								</td>
							</tr>
							<tr>
								<td colspan="2" style="height: 10px;"></td> <!-- Adjust height as needed -->
							</tr>
						{else if $CREATE_FIELD_MODEL->get('fieldDataType') == 'date'}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var="dateFormat" value=$USER_MODEL->get('date_format')}
							{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
							<tr>
								<td class="colspan=1" style="font-size:15px; width:15px; text-align: center; padding-left: 10px">{$FIELD_MODEL->get('label')}:</td>
								<td class="colspan=1" style="vertical-align: middle; padding-left:15px">
									<div class="input-group" style="margin-bottom: 3px" style="display: flex; align-items: left; text-align: left;">
										<input id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="dateField form-control {if $IGNOREUIREGISTRATION}ignore-ui-registration{/if}" data-fieldname="{$FIELD_NAME}" data-fieldtype="date" name="{$FIELD_NAME}" data-date-format="{$dateFormat}"
											value="{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
											{if $MODE eq 'edit' && $FIELD_NAME eq 'due_date'} data-user-changed-time="true" {/if}
											{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
											{if php7_count($FIELD_INFO['validator'])}
												data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
											{/if}  data-rule-date="true" 
											style="width: 150px;; vertical-align: middle; display: inline-block;" />
										<span class="input-group-addon" style="vertical-align: middle; width: 30px; display: inline-block; float:left; height: 30px; line-height: 30px; padding: 0;"><i class="fa fa-calendar "></i></span>
									</div>
								</td>
							</tr>
							<tr>
								<td colspan="2" style="height: 10px;"></td> <!-- Adjust height as needed -->
							</tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 16 || $CREATE_FIELD_MODEL->get('uitype') == 15}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var=PICKLIST_VALUES value=$FIELD_INFO['editablepicklistvalues']}
							{assign var=PICKLIST_COLORS value=$FIELD_INFO['picklistColors']}
							<tr>
								<td class="colspan=1" style="font-size:15px; width:15px; text-align: center; padding-left:{if $FIELD_MODEL->get('name') == 'cf_933'}13px{else if $FIELD_MODEL->get('name') == 'cf_925'}13px{else}10px{/if}">{$FIELD_MODEL->get('label')}:</td>
								<td class="colspan=1" style="vertical-align: middle; padding-left:15px">
									<div style="display: flex; align-items: left; text-align: left;">
										<select style="width:180px" data-fieldname="{$FIELD_MODEL->getFieldName()}" data-fieldtype="picklist" class="select2" type="picklist" name="{$FIELD_MODEL->getFieldName()}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if} data-selected-value='{$FIELD_MODEL->get('fieldvalue')}'
											{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
											{if php7_count($FIELD_INFO['validator'])}
												data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
											{/if}
											>
											{if $FIELD_MODEL->isEmptyPicklistOptionAllowed()}<option value="">{vtranslate('LBL_SELECT_OPTION','Vtiger')}</option>{/if}
											{foreach item=PICKLIST_VALUE key=PICKLIST_NAME from=$PICKLIST_VALUES}
												{assign var=CLASS_NAME value="picklistColor_{$FIELD_MODEL->getFieldName()}_{$PICKLIST_NAME|replace:' ':'_'}"}
												<option value="{Vtiger_Util_Helper::toSafeHTML($PICKLIST_NAME)}" {if isset($PICKLIST_COLORS[$PICKLIST_NAME]) && $PICKLIST_COLORS[$PICKLIST_NAME]}class="{$CLASS_NAME}"{/if} {if trim(decode_html($FIELD_MODEL->get('fieldvalue'))) eq trim($PICKLIST_NAME)} selected {/if}>{$PICKLIST_VALUE}</option>
											{/foreach}

											{if $FIELD_MODEL->get('fieldvalue') neq ''}
												{assign var=SELECTED_VALUE_FOUND value=false}
												{foreach item=PICKLIST_NAME from=$PICKLIST_VALUES}
													{if trim(decode_html($FIELD_MODEL->get('fieldvalue'))) eq trim($PICKLIST_NAME)}
														{assign var=SELECTED_VALUE_FOUND value=true}
													{/if}
												{/foreach}
												{if $SELECTED_VALUE_FOUND eq false}
													<option value="{$FIELD_MODEL->get('fieldvalue')}" selected>{$FIELD_MODEL->get('fieldvalue')}</option>
												{/if}
											{/if}
										</select>
									</div>
								</td>
							</tr>
							<tr>
								<td colspan="2" style="height: 10px;"></td> <!-- Adjust height as needed -->
							</tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 11}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
							<tr>
								<td class="colspan=1" style="font-size:15px; width:15px; text-align: center; padding-left: 10px">{$FIELD_MODEL->get('label')}:</td>
								<td class="colspan=1" style="vertical-align: middle; padding-left:15px">						
									<div style="display: flex; align-items: left; text-align: left;">
										<input id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="inputElement" name="{$FIELD_NAME}"
										value="{$FIELD_MODEL->get('fieldvalue')}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
										{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
										{if php7_count($FIELD_INFO['validator'])}
											data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
										{/if}
										style="width:180px"
										/>
									</div>
								</td>
							</tr>
							<tr>
								<td colspan="2" style="height: 10px;"></td> <!-- Adjust height as needed -->
							</tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 7}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var="FIELD_VALUE" value=$FIELD_MODEL->get('fieldvalue')}
							{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
							<tr>
								<td class="colspan=1" style="font-size:15px; width:15px; text-align: center; padding-left: 10px">{$FIELD_MODEL->get('label')}:</td>
								<td class="colspan=1" style="vertical-align: middle; padding-left:15px">						
									<div style="display: flex; align-items: left; text-align: left;">
										<input id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="inputElement" name="{$FIELD_NAME}"
										value="{$FIELD_VALUE}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
										{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
										{if php7_count($FIELD_INFO['validator'])}
											data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
										{/if}
										style="width:180px"
										/>
									</div>
								</td>
							</tr>
							<tr>
								<td colspan="2" style="height: 10px;"></td> <!-- Adjust height as needed -->
							</tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 19}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
							<tr>
								<td class="colspan=1" style="font-size:15px; width:15px; text-align: center; padding-left: 10px">{$FIELD_MODEL->get('label')}:</td>
								<td class="colspan=1" style="vertical-align: middle; padding-left:15px">						
									<div style="display: flex; align-items: left; text-align: left;">
										<textarea rows="3" id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" class="inputElement textAreaElement col-lg-12 {if $FIELD_MODEL->isNameField()}nameField{/if}" name="{$FIELD_NAME}" {if $FIELD_NAME eq "notecontent"}id="{$FIELD_NAME}"{/if} {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
											{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
											{if php7_count($FIELD_INFO['validator'])}
												data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
											{/if}
											style="width:180px"
											>
										{purifyHtmlEventAttributes($FIELD_MODEL->get('fieldvalue'),true)|regex_replace:"/(?!\w)\&nbsp;(?=\w)/":" "}
										</textarea>
									</div>
								</td>
							</tr>
							<tr>
								<td colspan="2" style="height: 10px;"></td> <!-- Adjust height as needed -->
							</tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 53}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var=ALL_ACTIVEUSER_LIST value=$FIELD_INFO['picklistvalues'][vtranslate('LBL_USERS')]}
							{assign var=ALL_ACTIVEGROUP_LIST value=$FIELD_INFO['picklistvalues'][vtranslate('LBL_GROUPS')]}
							{assign var=ASSIGNED_USER_ID value=$FIELD_MODEL->get('name')}
							{assign var=CURRENT_USER_ID value=$USER_MODEL->get('id')}
							{assign var=FIELD_VALUE value=$FIELD_MODEL->get('fieldvalue')}

							{assign var=ACCESSIBLE_USER_LIST value=$USER_MODEL->getAccessibleUsersForModule($MODULE)}
							{assign var=ACCESSIBLE_GROUP_LIST value=$USER_MODEL->getAccessibleGroupForModule($MODULE)}

							{if $FIELD_VALUE eq ''}
								{assign var=FIELD_VALUE value=$CURRENT_USER_ID}
							{/if}
							<tr>
								<td class="colspan=1" style="font-size:15px; width:15px; text-align: center; padding-left: 10px">{$FIELD_MODEL->get('label')}:</td>
								<td class="colspan=1" style="vertical-align: middle; padding-left:15px">						
									<div style="display: flex; align-items: left; text-align: left;">
										<select style="width:180px" class="inputElement select2" type="owner" data-fieldtype="owner" data-fieldname="{$ASSIGNED_USER_ID}" data-name="{$ASSIGNED_USER_ID}" name="{$ASSIGNED_USER_ID}" 
												{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
												{if php7_count($FIELD_INFO['validator'])} 
													data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
												{/if}
												>
											{if $MODULE eq 'FleetPORequest' && $FIELD_MODEL->get('name') eq 'approved_by'} <option value="0">Not Yet Approved</option> {/if}
											{if $MODULE eq 'FleetPORequest' && $FIELD_MODEL->get('name') eq 'driverid'} <option value="0">No Assignee</option> {/if}
											{if $MODULE eq 'Assets' && $FIELD_MODEL->get('name') eq 'assigned_user_id'} <option value="0">No Assignee</option> {/if}
											{if $FIELD_MODEL->isCustomField() || $VIEW_SOURCE eq 'MASSEDIT'} <option value="">{vtranslate('LBL_SELECT_OPTION','Vtiger')}</option> {/if}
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
									</div>
								</td>
							</tr>
							<tr>
								<td colspan="2" style="height: 10px;"></td> <!-- Adjust height as needed -->
							</tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 71}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
							<tr>
								<td class="colspan=1" style="font-size:15px; width:15px; text-align: center; padding-left: 10px">{$FIELD_MODEL->get('label')}:</td>
								<td class="colspan=1" style="vertical-align: middle; padding-left:15px">						
									<div class="input-group" style="margin-bottom: 3px" style="display: flex; align-items: left; text-align: left;">
										<span style="inline-block; float:left; width:40px" class="input-group-addon input-group-addon-right">{$USER_MODEL->get('currency_symbol')}</span>
										<input id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="inputElement currencyField" name="{$FIELD_NAME}"
										value="{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
										{if $FIELD_INFO["mandatory"] eq true} data-rule-required = "true" {/if} data-rule-currency='true'
										{if php7_count($FIELD_INFO['validator'])}
											data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
										{/if}
										style="width: 140px; vertical-align: middle; display: inline-block; float:left" />
									</div>
								</td>
							</tr>
							<tr>
								<td colspan="2" style="height: 10px;"></td> <!-- Adjust height as needed -->
							</tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 105}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="FIELD_VALUE" value=$FIELD_MODEL->get('fieldvalue')}

							{if $FIELD_VALUE eq ''}
								{assign var="FIELD_VALUE" value=''}
							{/if}
							<tr>
								<td class="colspan=1" style="font-size:15px; width:15px; text-align: center; padding-left:13px">{$FIELD_MODEL->get('label')}:</td>
								<td class="colspan=1" style="vertical-align: middle; padding-left:15px">
									<div class="fileUploadContainer" style="display: flex; flex-direction: column; width: 140px; align-items: left; text-align: left;">
										<div class="fileUploadBtn btn btn-primary">
											<span><i class="fa fa-laptop"></i> {vtranslate('LBL_UPLOAD', $MODULE)}</span>
											<input type="file" class="inputElement" name="{$FIELD_MODEL->getFieldName()}[]" value="{$FIELD_MODEL->get('fieldvalue')}"/>
										</div>
										<div class="uploadedFileDetails">
											<div class="uploadedFileSize"></div>
											<div class="uploadedFileName"></div>
										</div>
									</div>
								</td>
							</tr>
							<tr>
								<td colspan="2" style="height: 10px;"></td> <!-- Adjust height as needed -->
							</tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 107}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="FIELD_VALUE" value=$FIELD_MODEL->get('fieldvalue')}
							{assign var="UI_TYPE_MODEL" value=$FIELD_MODEL->getUITypeModel()}
							{assign var="COMPANIES" value=$UI_TYPE_MODEL->getCompanies()}

							{if $FIELD_VALUE eq ''}
								{assign var="FIELD_VALUE" value=''}
							{/if}
							<tr>
								<td class="colspan=1" style="font-size:15px; width:15px; text-align: center; padding-left:{if $FIELD_MODEL->get('name') == 'cf_933'}13px{else if $FIELD_MODEL->get('name') == 'cf_925'}13px{else}10px{/if}">{$FIELD_MODEL->get('label')}:</td>
								<td class="colspan=1" style="vertical-align: middle; padding-left:15px">
									<div style="display: flex; align-items: left; text-align: left;">
										<select style="width:180px" class="inputElement select2" type="company" data-fieldtype="company" data-fieldname="{$FIELD_MODEL->getFieldName()}" data-name="{$FIELD_MODEL->getFieldName()}" name="{$FIELD_MODEL->getFieldName()}" 
												{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if} >
											{foreach $COMPANIES as $company}
												<option value="{$company['id']}" {if $FIELD_VALUE == $company['id']}selected{/if}>
													{$company['name']}
												</option>
											{/foreach}
										</select>
									</div>
								</td>
							</tr>
							<tr>
								<td colspan="2" style="height: 10px;"></td> <!-- Adjust height as needed -->
							</tr>
						{/if}
					{/foreach}
					</table>
					<div style="text-align: center; margin-top:15px">
						<button type="submit" class="btn btn-success saveButton" style="width: 90px; height: 40px; font-size: 16px;">Save</button>
					</div>
				</div>
			</form>
	</div>
	<script>
		const scrollableElement = document.getElementById('createFuelPORequestModalContent');

		scrollableElement.addEventListener('wheel', function (event) {
			event.preventDefault(); // Prevent default scrolling behavior
			scrollableElement.scrollTop += event.deltaY * 0.1; // Adjust the multiplier for smaller steps
		});
	</script>
{/if}
{/strip}
