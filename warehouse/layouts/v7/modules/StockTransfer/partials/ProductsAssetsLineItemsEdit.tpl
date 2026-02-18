{*<!--
/*********************************************************************************
** The contents of this file are subject to the vtiger CRM Public License Version 1.0
* ("License"); You may not use this file except in compliance with the License
* The Original Code is: vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
********************************************************************************/
-->*}

{strip}

<div name='editContent'>
	<div class='fieldBlockContainer'>
		<div class="row">
			<div class="col-sm-3">
				<h4 class='fieldBlockHeader' style="margin-top:5px;">Item Details</h4>
			</div>
		</div>
		<div class="lineitemTableContainer">
			<table class="table table-bordered" id="lineItemTabProductsAssets">
				<tr>
					<td><strong>TOOLS</strong></td>
					<td class="col-sm-3"><strong>Item Name</strong></td>
					<td class="col-sm-3"><strong>Product/Asset No</strong></td>
					<td class="col-sm-3"><strong>Product Code</strong></td>
					<td class="col-sm-3"><strong>Transfer Quantity</strong></td>
				</tr>
				{if !empty($STOCK_TRANSFER_ITEMS)}
					{foreach $STOCK_TRANSFER_ITEMS as $ITEM}
						<tr>
							<td style="text-align:center;">
								<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
								&nbsp;
								<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
							</td>
							<td>
								{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('item_name')}
								{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
								{assign var=FIELD_NAME value=$FIELD_MODEL->get('name')}
								{assign var=FIELD_VALUE value=$ITEM['item_crmid']}
								{assign var="REFERENCE_LIST" value=[$ITEM['item_module']]}
								{assign var="REFERENCE_LIST_COUNT" value=php7_count($REFERENCE_LIST)}
								{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
								{assign var="AUTOFILL_VALUE" value=$FIELD_MODEL->getAutoFillValue()}
								{assign var="QUICKCREATE_RESTRICTED_MODULES" value=Vtiger_Functions::getNonQuickCreateSupportedModules()}
								<div class="referencefield-wrapper {if $FIELD_VALUE neq 0} selected {/if}">
									{if {$REFERENCE_LIST_COUNT} eq 1}
										<input name="popupReferenceModule" type="hidden" value="{$REFERENCE_LIST[0]}"/>
									{/if}
									{if {$REFERENCE_LIST_COUNT} gt 1}
										{assign var="DISPLAYID" value=$ITEM['item_crmid']}
										{assign var="REFERENCED_MODULE_STRUCT" value=$FIELD_MODEL->getUITypeModel()->getReferenceModule($DISPLAYID)}
										{if !empty($REFERENCED_MODULE_STRUCT)}
											{assign var="REFERENCED_MODULE_NAME" value=$REFERENCED_MODULE_STRUCT->get('name')}
										{/if}
										{if in_array($REFERENCED_MODULE_NAME, $REFERENCE_LIST)}
											<input name="popupReferenceModule" type="hidden" value="{$REFERENCED_MODULE_NAME}" />
										{else}
											<input name="popupReferenceModule" type="hidden" value="{$REFERENCE_LIST[0]}" />
										{/if}
									{/if}
									{assign var="displayId" value=$FIELD_VALUE}
									<div class="input-group">
										<input name="{$FIELD_MODEL->getFieldName()}" type="hidden" value="{$FIELD_VALUE}" class="sourceField" data-displayvalue='{$FIELD_MODEL->getEditViewDisplayValue($ITEM['item_crmid'])}' {if $AUTOFILL_VALUE} data-autofill={Zend_Json::encode($AUTOFILL_VALUE)} {/if}/>
										<input name="item_name_value[]" type="hidden" value="{$ITEM['item_crmid']}">
										<input name="item_module_value[]" type="hidden" value="{$ITEM['item_module']}">
										<input id="{$FIELD_NAME}_display" name="{$FIELD_MODEL->getFieldName()}_display" data-fieldname="{$FIELD_MODEL->getFieldName()}" data-fieldtype="reference" type="text" 
											class="marginLeftZero autoComplete inputElement" 
											value="{$FIELD_MODEL->getEditViewDisplayValue($displayId)}" 
											placeholder="{vtranslate('LBL_TYPE_SEARCH',$MODULE)}"
											{if $displayId neq 0}disabled="disabled"{/if}
											data-rule-required="true" data-rule-reference_required="true"
											{if php7_count($FIELD_INFO['validator'])} 
												data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
											{/if}
											style="margin-right:10px"
											/>
										<span class="input-group-addon cursorPointer clearReferenceSelection {if $FIELD_VALUE eq 0}hide{/if}">
											<i class="fa fa-times text-muted"></i>
										</span>
										<span class="input-group-addon relatedPopup cursorPointer" title="{vtranslate('LBL_SELECT', $MODULE)}">
											<i id="{$MODULE}_editView_fieldName_{$FIELD_NAME}_select">{Vtiger_Module_Model::getModuleIconPath($STOCK_TRANSFER_TYPE)}</i>
										</span>
										{if (($smarty.request.view eq 'Edit') or ($MODULE_NAME eq 'Webforms')) && !in_array($REFERENCE_LIST[0],$QUICKCREATE_RESTRICTED_MODULES)}
											<span class="input-group-addon cursorPointer addReferenceItem">
												<i class="fa fa-plus"></i>
											</span>
										{/if}
									</div>
								</div>
							</td>
							<td style="text-align:center"><h5><b class="item_module_no"><a href="index.php?module={$ITEM['item_module']}&view=Detail&record={$ITEM['item_crmid']}" target="_blank">{$ITEM['item_module_no']}</a></b></h5></td>
							<td style="text-align:center"><h5><b class="item_code">{$ITEM['item_product_code']}</b></h5></td>
							{if $ITEM['item_module'] == 'Assets'}
								<td style="text-align:center"><h5><b class="item_transfer_quantity">1</b></h5></td>
							{else}
								<td>
									{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('item_transfer_quantity')}
									{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
									{assign var="FIELD_NAME" value=$FIELD_MODEL->get('name')}
									{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
									{assign var="FIELD_VALUE" value=$ITEM['item_transfer_quantity']}
									{if (!$FIELD_NAME)}
										{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
									{/if}
									<input name="item_transfer_quantity_value[]" type="hidden" value="{$ITEM['item_transfer_quantity']}">
									<input id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="inputElement" name="{$FIELD_NAME}"
									value="{$FIELD_VALUE}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
									{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
									data-rule-integer
									{if php7_count($FIELD_INFO['validator'])}
										data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
									{/if}
									/>
								</td>
							{/if}
						</tr>
					{/foreach}
				{/if}
			</table>
		</div>
	</div>
	<br>
	<div>
		<div>
			<div class="btn-toolbar" style="margin-left: 30px;">
				{if $STOCK_TRANSFER_TYPE == 'Products'}
					<span class="btn-group">
						<button type="button" class="btn btn-default addProductItem" data-module-name="StockTransfer">
							<input class="refModule" type="hidden" value="Products">
							<i class="fa fa-plus"></i>&nbsp;&nbsp;<strong>ADD PRODUCT</strong>
						</button>
					</span>
				{else}
					<span class="btn-group">
						<button type="button" class="btn btn-default addAssetItem" data-module-name="StockTransfer">
							<input class="refModule" type="hidden" value="Assets">
							<i class="fa fa-plus"></i>&nbsp;&nbsp;<strong>ADD ASSET</strong>
						</button>
					</span>
				{/if}
			</div>
		</div>
	</div>
	<br>
</div>
<table style="display:none">
	<tr id="productRowTemplate">
		<td style="text-align:center;">
			<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
			&nbsp;
			<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
		</td>
		<td>
			{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('item_name')}
			{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
			{assign var=FIELD_NAME value=$FIELD_MODEL->get('name')}
			{assign var=FIELD_VALUE value=$FIELD_MODEL->get('fieldvalue')}
			{assign var="REFERENCE_LIST" value=['Products']}
			{assign var="REFERENCE_LIST_COUNT" value=php7_count($REFERENCE_LIST)}
			{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
			{assign var="AUTOFILL_VALUE" value=$FIELD_MODEL->getAutoFillValue()}
			{assign var="QUICKCREATE_RESTRICTED_MODULES" value=Vtiger_Functions::getNonQuickCreateSupportedModules()}
			<div class="referencefield-wrapper {if $FIELD_VALUE neq 0} selected {/if}">
				{if {$REFERENCE_LIST_COUNT} eq 1}
					<input name="popupReferenceModule" type="hidden" value="{$REFERENCE_LIST[0]}"/>
				{/if}
				{if {$REFERENCE_LIST_COUNT} gt 1}
					{assign var="DISPLAYID" value=$FIELD_MODEL->get('fieldvalue')}
					{assign var="REFERENCED_MODULE_STRUCT" value=$FIELD_MODEL->getUITypeModel()->getReferenceModule($DISPLAYID)}
					{if !empty($REFERENCED_MODULE_STRUCT)}
						{assign var="REFERENCED_MODULE_NAME" value=$REFERENCED_MODULE_STRUCT->get('name')}
					{/if}
					{if in_array($REFERENCED_MODULE_NAME, $REFERENCE_LIST)}
						<input name="popupReferenceModule" type="hidden" value="{$REFERENCED_MODULE_NAME}" />
					{else}
						<input name="popupReferenceModule" type="hidden" value="{$REFERENCE_LIST[0]}" />
					{/if}
				{/if}
				{assign var="displayId" value=$FIELD_VALUE}
				<div class="input-group">
					<input name="{$FIELD_MODEL->getFieldName()}" type="hidden" value="{$FIELD_VALUE}" class="sourceField" data-displayvalue='{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}' {if $AUTOFILL_VALUE} data-autofill={Zend_Json::encode($AUTOFILL_VALUE)} {/if}/>
					<input name="item_name_value[]" type="hidden" value="{$FIELD_VALUE}">
					<input name="item_module_value[]" type="hidden" value="{$FIELD_VALUE}">
					<input id="{$FIELD_NAME}_display" name="{$FIELD_MODEL->getFieldName()}_display" data-fieldname="{$FIELD_MODEL->getFieldName()}" data-fieldtype="reference" type="text" 
						class="marginLeftZero autoComplete inputElement" 
						value="{$FIELD_MODEL->getEditViewDisplayValue($displayId)}" 
						placeholder="{vtranslate('LBL_TYPE_SEARCH',$MODULE)}"
						data-rule-required="true" data-rule-reference_required="true"
						{if php7_count($FIELD_INFO['validator'])} 
							data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
						{/if}
						style="margin-right:10px"
						/>
						
					<span class="input-group-addon cursorPointer clearReferenceSelection {if $FIELD_VALUE eq 0}hide{/if}">
						<i class="fa fa-times text-muted"></i>
					</span>
					<span class="input-group-addon relatedPopup cursorPointer" title="{vtranslate('LBL_SELECT', $MODULE)}">
						<i id="{$MODULE}_editView_fieldName_{$FIELD_NAME}_select">{Vtiger_Module_Model::getModuleIconPath('Products')}</i>
					</span>
					{if (($smarty.request.view eq 'Edit') or ($MODULE_NAME eq 'Webforms')) && !in_array($REFERENCE_LIST[0],$QUICKCREATE_RESTRICTED_MODULES)}
						<span class="input-group-addon cursorPointer addReferenceItem">
							<i class="fa fa-plus"></i>
						</span>
					{/if}
				</div>
			</div>
		</td>
		<td style="text-align:center"><h5><b class="item_module_no"></b></h5></td>
		<td style="text-align:center"><h5><b class="item_code"></b></h5></td>
		<td>
			{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('item_transfer_quantity')}
			{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
			{assign var="FIELD_NAME" value=$FIELD_MODEL->get('name')}
			{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
			{assign var="FIELD_VALUE" value=$FIELD_MODEL->getDisplayValue($FIELD_MODEL->get('fieldvalue'))}
			{if (!$FIELD_NAME)}
				{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
			{/if}
			<input name="item_transfer_quantity_value[]" type="hidden" value="">
			<input id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="inputElement" name="{$FIELD_NAME}"
			value="{$FIELD_VALUE}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
			{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
			data-rule-integer
			{if php7_count($FIELD_INFO['validator'])}
				data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
			{/if}
			/>
		</td>
	</tr>
<table>

<table style="display:none">
	<tr id="assetRowTemplate">
		<td style="text-align:center;">
			<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
			&nbsp;
			<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
		</td>
		<td>
			{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('item_name')}
			{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
			{assign var=FIELD_NAME value=$FIELD_MODEL->get('name')}
			{assign var=FIELD_VALUE value=$FIELD_MODEL->get('fieldvalue')}
			{assign var="REFERENCE_LIST" value=['Assets']}
			{assign var="REFERENCE_LIST_COUNT" value=php7_count($REFERENCE_LIST)}
			{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
			{assign var="AUTOFILL_VALUE" value=$FIELD_MODEL->getAutoFillValue()}
			{assign var="QUICKCREATE_RESTRICTED_MODULES" value=Vtiger_Functions::getNonQuickCreateSupportedModules()}
			<div class="referencefield-wrapper {if $FIELD_VALUE neq 0} selected {/if}">
				{if {$REFERENCE_LIST_COUNT} eq 1}
					<input name="popupReferenceModule" type="hidden" value="{$REFERENCE_LIST[0]}"/>
				{/if}
				{if {$REFERENCE_LIST_COUNT} gt 1}
					{assign var="DISPLAYID" value=$FIELD_MODEL->get('fieldvalue')}
					{assign var="REFERENCED_MODULE_STRUCT" value=$FIELD_MODEL->getUITypeModel()->getReferenceModule($DISPLAYID)}
					{if !empty($REFERENCED_MODULE_STRUCT)}
						{assign var="REFERENCED_MODULE_NAME" value=$REFERENCED_MODULE_STRUCT->get('name')}
					{/if}
					{if in_array($REFERENCED_MODULE_NAME, $REFERENCE_LIST)}
						<input name="popupReferenceModule" type="hidden" value="{$REFERENCED_MODULE_NAME}" />
					{else}
						<input name="popupReferenceModule" type="hidden" value="{$REFERENCE_LIST[0]}" />
					{/if}
				{/if}
				{assign var="displayId" value=$FIELD_VALUE}
				<div class="input-group">
					<input name="{$FIELD_MODEL->getFieldName()}" type="hidden" value="{$FIELD_VALUE}" class="sourceField" data-displayvalue='{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}' {if $AUTOFILL_VALUE} data-autofill={Zend_Json::encode($AUTOFILL_VALUE)} {/if}/>
					<input name="item_name_value[]" type="hidden" value="{$FIELD_VALUE}">
					<input name="item_module_value[]" type="hidden" value="{$FIELD_VALUE}">
					<input id="{$FIELD_NAME}_display" name="{$FIELD_MODEL->getFieldName()}_display" data-fieldname="{$FIELD_MODEL->getFieldName()}" data-fieldtype="reference" type="text" 
						class="marginLeftZero autoComplete inputElement" 
						value="{$FIELD_MODEL->getEditViewDisplayValue($displayId)}" 
						placeholder="{vtranslate('LBL_TYPE_SEARCH',$MODULE)}"
						data-rule-required="true" data-rule-reference_required="true"
						{if php7_count($FIELD_INFO['validator'])} 
							data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
						{/if}
						style="margin-right:10px"
						/>
					<span class="input-group-addon cursorPointer clearReferenceSelection {if $FIELD_VALUE eq 0}hide{/if}">
						<i class="fa fa-times text-muted"></i>
					</span>
					<span class="input-group-addon relatedPopup cursorPointer" title="{vtranslate('LBL_SELECT', $MODULE)}">
						<i id="{$MODULE}_editView_fieldName_{$FIELD_NAME}_select">{Vtiger_Module_Model::getModuleIconPath('Assets')}</i>
					</span>
					{if (($smarty.request.view eq 'Edit') or ($MODULE_NAME eq 'Webforms')) && !in_array($REFERENCE_LIST[0],$QUICKCREATE_RESTRICTED_MODULES)}
						<span class="input-group-addon cursorPointer addReferenceItem">
							<i class="fa fa-plus"></i>
						</span>
					{/if}
				</div>
			</div>
		</td>
		<td style="text-align:center"><h5><b class="item_module_no"></b></h5></td>
		<td style="text-align:center"><h5><b class="item_code"></b></h5></td>
		<td style="text-align:center"><h5><b class="item_transfer_quantity">1</b></h5></td>
	</tr>
<table>
