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
{if $VIEW != 'Edit'}
	<div id="createFuelPORequestModal" class="fuel-po-modal" style="display: none;">
		<div id="createFuelPORequestModalContent" class="fuel-po-modal-content">
			<!-- Modal Header -->
			<div class="fuel-po-header">
				<h3 id="modalTitle">{vtranslate('LBL_CREATE', $MODULE)} {vtranslate($MODULE, $MODULE)}</h3>
				<span id="createFuelPORequestCloseModal" class="fuel-po-close">&times;</span>
			</div>
			
			<form id="EditView" method="POST" action="index.php?module=FleetPORequest&action=CreateFleetPORequest" enctype="multipart/form-data" style="margin-top: 0px;">
				<div class="fuel-po-body">
					<table style="width: 100%; border-collapse: separate; border-spacing: 0;">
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
							<tr>
								<td colspan="2" style="padding: 0;">
									<div class="fuel-po-field-row">
										<label class="fuel-po-label">
											{$FIELD_MODEL->get('label')}:{if $FIELD_INFO["mandatory"] eq true}<span class="redColor">*</span>{/if}
										</label>
										<div class="fuel-po-input-wrap">
											<div class="referencefield-wrapper {if $FIELD_VALUE neq 0} selected {/if}">
												<input name="popupReferenceModule" type="hidden" value="{$FIELD_INFO['referencemodules'][0]}" />
												{assign var="displayId" value=$FIELD_VALUE}
												<div class="input-group">
													<input name="{$FIELD_MODEL->getFieldName()}" type="hidden"
														value="{$FIELD_VALUE}" class="sourceField"
														data-displayvalue='{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}'
														{if $AUTOFILL_VALUE} data-autofill={Zend_Json::encode($AUTOFILL_VALUE)} {/if}/>
	
													<input id="{$FIELD_NAME}_display" name="{$FIELD_MODEL->getFieldName()}_display"
														data-fieldname="{$FIELD_MODEL->getFieldName()}"
														data-fieldtype="reference" type="text"
														class="autoComplete inputElement"
														value="{$FIELD_MODEL->getEditViewDisplayValue($displayId)}"
														placeholder="{vtranslate('LBL_TYPE_SEARCH',$MODULE)}"
														{if $displayId neq 0}disabled="disabled"{/if}
														{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" data-rule-reference_required="true" {/if}
														{if php7_count($FIELD_INFO['validator'])} 
															data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
														{/if} />
	
													<a href="#" class="clearReferenceSelection {if $FIELD_VALUE eq 0}hide{/if}"
														style="padding: 5px; text-align: center;">x</a>
	
													<span class="input-group-addon relatedPopup cursorPointer"
														title="{vtranslate('LBL_SELECT', $MODULE)}">
														<i id="{$MODULE}_editView_fieldName_{$FIELD_NAME}_select" class="fa fa-search"></i>
													</span>
	
													{if Users_Privileges_Model::isPermitted($FIELD_INFO['referencemodules'][0], 'Create')}
													<span class="input-group-addon createReferenceRecord cursorPointer clearfix"
														title="{vtranslate('LBL_CREATE', $MODULE)}">
														<i id="{$MODULE}_editView_fieldName_{$FIELD_NAME}_create" class="fa fa-plus"></i>
													</span>
													{/if}
												</div>
											</div>
										</div>
									</div>
								</td>
							</tr>
							<tr><td colspan="2" style="height: 15px;"></td></tr>
						{else if $CREATE_FIELD_MODEL->get('fieldDataType') == 'date'}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var="dateFormat" value=$USER_MODEL->get('date_format')}
							{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
							<tr>
								<td colspan="2" style="padding: 0;">
									<div class="fuel-po-field-row">
										<label class="fuel-po-label">
											{$FIELD_MODEL->get('label')}:{if $FIELD_INFO["mandatory"] eq true}<span class="redColor">*</span>{/if}
										</label>
										<div class="fuel-po-input-wrap">
											<div class="input-group">
												<input id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" 
													class="dateField form-control {if $IGNOREUIREGISTRATION}ignore-ui-registration{/if}" 
													data-fieldname="{$FIELD_NAME}" data-fieldtype="date" name="{$FIELD_NAME}" 
													data-date-format="{$dateFormat}" 
													value="{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}" 
													{if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
													{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
													{if php7_count($FIELD_INFO['validator'])}
														data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
													{/if}  data-rule-date="true" />
												<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
											</div>
										</div>
									</div>
								</td>
							</tr>
							<tr><td colspan="2" style="height: 15px;"></td></tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 16 || $CREATE_FIELD_MODEL->get('uitype') == 15}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var=PICKLIST_VALUES value=$FIELD_INFO['editablepicklistvalues']}
							<tr>
								<td colspan="2" style="padding: 0;">
									<div class="fuel-po-field-row">
										<label class="fuel-po-label">
											{$FIELD_MODEL->get('label')}:{if $FIELD_INFO["mandatory"] eq true}<span class="redColor">*</span>{/if}
										</label>
										<div class="fuel-po-input-wrap">
											<select data-fieldname="{$FIELD_MODEL->getFieldName()}" data-fieldtype="picklist" 
												class="select2 inputElement" name="{$FIELD_MODEL->getFieldName()}" 
												{if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if} 
												data-selected-value='{$FIELD_MODEL->get('fieldvalue')}'
												{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
												{if php7_count($FIELD_INFO['validator'])}
													data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
												{/if}>
												{if $FIELD_MODEL->isEmptyPicklistOptionAllowed()}<option value="">{vtranslate('LBL_SELECT_OPTION','Vtiger')}</option>{/if}
												{foreach item=PICKLIST_VALUE key=PICKLIST_NAME from=$PICKLIST_VALUES}
													<option value="{Vtiger_Util_Helper::toSafeHTML($PICKLIST_NAME)}" {if trim(decode_html($FIELD_MODEL->get('fieldvalue'))) eq trim($PICKLIST_NAME)} selected {/if}>{$PICKLIST_VALUE}</option>
												{/foreach}
											</select>
										</div>
									</div>
								</td>
							</tr>
							<tr><td colspan="2" style="height: 15px;"></td></tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 11 || $CREATE_FIELD_MODEL->get('uitype') == 7}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
							<tr>
								<td colspan="2" style="padding: 0;">
									<div class="fuel-po-field-row">
										<label class="fuel-po-label">
											{$FIELD_MODEL->get('label')}:{if $FIELD_INFO["mandatory"] eq true}<span class="redColor">*</span>{/if}
										</label>
										<div class="fuel-po-input-wrap">
											<input id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="inputElement" name="{$FIELD_NAME}"
												value="{$FIELD_MODEL->get('fieldvalue')}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
												{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
												{if php7_count($FIELD_INFO['validator'])}
													data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
												{/if} />
										</div>
									</div>
								</td>
							</tr>
							<tr><td colspan="2" style="height: 15px;"></td></tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 19}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
							<tr>
								<td colspan="2" style="padding: 0;">
									<div class="fuel-po-field-row">
										<label class="fuel-po-label">
											{$FIELD_MODEL->get('label')}:{if $FIELD_INFO["mandatory"] eq true}<span class="redColor">*</span>{/if}
										</label>
										<div class="fuel-po-input-wrap">
											<textarea rows="3" id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" 
												class="inputElement textAreaElement" name="{$FIELD_NAME}" 
												{if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
												{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}>{purifyHtmlEventAttributes($FIELD_MODEL->get('fieldvalue'),true)|regex_replace:"/(?!\w)\&nbsp;(?=\w)/":" "}</textarea>
										</div>
									</div>
								</td>
							</tr>
							<tr><td colspan="2" style="height: 15px;"></td></tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 53}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var=ALL_ACTIVEUSER_LIST value=$FIELD_INFO['picklistvalues'][vtranslate('LBL_USERS')]}
							{assign var=ALL_ACTIVEGROUP_LIST value=$FIELD_INFO['picklistvalues'][vtranslate('LBL_GROUPS')]}
							{assign var=ASSIGNED_USER_ID value=$FIELD_MODEL->get('name')}
							{assign var=CURRENT_USER_ID value=$USER_MODEL->get('id')}
							<tr>
								<td colspan="2" style="padding: 0;">
									<div class="fuel-po-field-row">
										<label class="fuel-po-label">
											{$FIELD_MODEL->get('label')}:{if $FIELD_INFO["mandatory"] eq true}<span class="redColor">*</span>{/if}
										</label>
										<div class="fuel-po-input-wrap">
											<select class="inputElement select2" data-fieldname="{$ASSIGNED_USER_ID}" name="{$ASSIGNED_USER_ID}" {if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}>
												{if $MODULE eq 'FleetPORequest' && $FIELD_MODEL->get('name') eq 'approved_by'} <option value="0">Not Yet Approved</option> {/if}
												<optgroup label="{vtranslate('LBL_USERS')}">
													{foreach key=OWNER_ID item=OWNER_NAME from=$ALL_ACTIVEUSER_LIST}
															<option value="{$OWNER_ID}" {if $FIELD_MODEL->get('fieldvalue') eq $OWNER_ID} selected {/if}>{$OWNER_NAME}</option>
													{/foreach}
												</optgroup>
												<optgroup label="{vtranslate('LBL_GROUPS')}">
													{foreach key=OWNER_ID item=OWNER_NAME from=$ALL_ACTIVEGROUP_LIST}
														<option value="{$OWNER_ID}" {if $FIELD_MODEL->get('fieldvalue') eq $OWNER_ID} selected {/if}>{$OWNER_NAME}</option>
													{/foreach}
												</optgroup>
											</select>
										</div>
									</div>
								</td>
							</tr>
							<tr><td colspan="2" style="height: 15px;"></td></tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 71}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
							<tr>
								<td colspan="2" style="padding: 0;">
									<div class="fuel-po-field-row">
										<label class="fuel-po-label">
											{$FIELD_MODEL->get('label')}:{if $FIELD_INFO["mandatory"] eq true}<span class="redColor">*</span>{/if}
										</label>
										<div class="fuel-po-input-wrap">
											<div class="input-group">
												<span class="input-group-addon">{$USER_MODEL->get('currency_symbol')}</span>
												<input id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="inputElement currencyField" name="{$FIELD_NAME}"
												value="{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}" 
												{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if} data-rule-currency='true' />
											</div>
										</div>
									</div>
								</td>
							</tr>
							<tr><td colspan="2" style="height: 15px;"></td></tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 105}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							<tr>
								<td colspan="2" style="padding: 0;">
									<div class="fuel-po-field-row">
										<label class="fuel-po-label">
											{$FIELD_MODEL->get('label')}:
										</label>
										<div class="fuel-po-input-wrap">
											<div class="fileUploadContainer">
												<div class="fileUploadBtn btn btn-default">
													<span><i class="fa fa-upload"></i> {vtranslate('LBL_UPLOAD', $MODULE)}</span>
													<input type="file" class="inputElement" name="{$FIELD_MODEL->getFieldName()}[]" />
												</div>
												<div class="uploadedFileDetails">
													<div class="uploadedFileSize"></div>
													<div class="uploadedFileName"></div>
												</div>
											</div>
										</div>
									</div>
								</td>
							</tr>
							<tr><td colspan="2" style="height: 15px;"></td></tr>
						{else if $CREATE_FIELD_MODEL->get('uitype') == 107}
							{assign var="FIELD_MODEL" value=$CREATE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="UI_TYPE_MODEL" value=$FIELD_MODEL->getUITypeModel()}
							{assign var="COMPANIES" value=$UI_TYPE_MODEL->getCompanies()}
							<tr>
								<td colspan="2" style="padding: 0;">
									<div class="fuel-po-field-row">
										<label class="fuel-po-label">
											{$FIELD_MODEL->get('label')}:{if $FIELD_INFO["mandatory"] eq true}<span class="redColor">*</span>{/if}
										</label>
										<div class="fuel-po-input-wrap">
											<select class="inputElement select2" name="{$FIELD_MODEL->getFieldName()}" {if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if} >
												{foreach $COMPANIES as $company}
													<option value="{$company['id']}" {if $FIELD_MODEL->get('fieldvalue') == $company['id']}selected{/if}>{$company['name']}</option>
												{/foreach}
											</select>
										</div>
									</div>
								</td>
							</tr>
						{/if}
					{/foreach}
					</table>
				</div>
				<div class="fuel-po-footer">
					<button type="submit" form="EditView" class="btn fuel-po-save">{vtranslate('LBL_SAVE', $MODULE)}</button>
				</div>
			</form>
		</div>
	</div>
{/if}
{/strip}


