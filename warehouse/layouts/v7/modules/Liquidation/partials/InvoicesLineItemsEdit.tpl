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

<input type="hidden" id="maxInvoiceRowIndex" value="{$MAX_INVOICE_ROW_INDEX}">
<div name='editContent'>
	<div class='fieldBlockContainer'>
		<div class="row">
			<div class="col-sm-3">
				<h4 class='fieldBlockHeader' style="margin-top:5px;">List of Liquidation Invoices</h4>
			</div>
		</div>
		<div class="lineitemTableContainer">
			<table class="table table-bordered" id="lineItemTabInvoices">
				<tr>
					<td><strong>TOOLS</strong></td>
					<td class="col-lg-1 col-md-1 col-sm-1 col-xs-1"><strong>Date</strong></td>
					<td class="col-lg-1 col-md-1 col-sm-1 col-xs-1"><strong>Invoice No</strong></td>
					<td class="col-lg-1 col-md-1 col-sm-1 col-xs-1"><strong>Organization</strong></td>
					<td class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><strong>Address</strong></td>
					<td class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><strong>Description (Items)</strong></td>
					<td class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><strong>Price (Ex. VAT)</strong></td>
					<td class="col-lg-1 col-md-1 col-sm-1 col-xs-1"><strong>Input VAT</strong></td>
					<td class="col-lg-2 col-md-2 col-sm-2 col-xs-2"><strong>Total Amount</strong></td>
				</tr>
				{if !empty($LIQUIDATION_INVOICES)}
					{foreach $LIQUIDATION_INVOICES as $KEY => $INVOICE}
						<tr class="invoiceRow">
							<td style="text-align:center;">
								<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
								&nbsp;
								<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
							</td>
							<td style="max-width:155px">
								{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_date')}
								{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
								{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
								{assign var="dateFormat" value=$USER_MODEL->get('date_format')}
								{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()|cat:'['|cat:$KEY|cat:']'}
								<div class="input-group tableField" style="margin-bottom: 3px">
									<input id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="dateField form-control {if $IGNOREUIREGISTRATION}ignore-ui-registration{/if}" data-fieldname="{$FIELD_NAME}" data-fieldtype="date" name="{$FIELD_NAME}" data-date-format="yyyy-mm-dd"
										{if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
										{if $MODE eq 'edit' && $FIELD_NAME eq 'due_date'} data-user-changed-time="true" {/if}
										{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
										{if php7_count($FIELD_INFO['validator'])}
											data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
										{/if}  data-rule-dateISO="true"
										style="width:107px"
										value="{$INVOICE['invoice_date']}"
										"/>
									<span class="input-group-addon" style="width:30px;float:left"><i class="fa fa-calendar "></i></span>
								</div>
							</td>
							<td>
								{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_no')}
								{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
								{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
								{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()|cat:'['|cat:$KEY|cat:']'}
								<input type="text" class="inputElement" name="{$FIELD_NAME}"
								{if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
								{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
								{if php7_count($FIELD_INFO['validator'])}
									data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
								{/if}
								style="width:120px"
								value="{$INVOICE['invoice_no']}"
								/>
							</td>
							<td style="max-width:255px">
								{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_organization')}
								{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
								{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
								{assign var=FIELD_VALUE value=$FIELD_MODEL->get('fieldvalue')}
								{assign var="REFERENCE_LIST" value=$FIELD_MODEL->getReferenceList()}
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
										<input type="hidden" name="invoice_organization_value[{$KEY}]" value="{$INVOICE.invoice_organization_value}">
										<input name="{$FIELD_NAME}" type="hidden" class="sourceField" data-displayvalue="{$FIELD_MODEL->getEditViewDisplayValue($INVOICE['invoice_organization_value'])}" {if $AUTOFILL_VALUE} data-autofill={Zend_Json::encode($AUTOFILL_VALUE)} {/if}/>
										<input name="{$FIELD_MODEL->getFieldName()}_display" data-fieldname="{$FIELD_MODEL->getFieldName()}" data-fieldtype="reference" type="text"
											class="marginLeftZero autoComplete inputElement"
											value="{$FIELD_MODEL->getEditViewDisplayValue($INVOICE['invoice_organization_value'])}"
											{if $INVOICE['invoice_organization_value'] > 0}disabled="disabled"{/if}
											{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" data-rule-reference_required="true" {/if}
											{if php7_count($FIELD_INFO['validator'])}
												data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
											{/if}
											style="width:160px"
											/>
										<a href="#" class="clearReferenceSelection {if !($INVOICE['invoice_organization_value'] > 0)}hide{/if}"> x </a>
										<span style="width:30px" class="input-group-addon relatedPopup cursorPointer" title="{vtranslate('LBL_SELECT', $MODULE)}">
											<i id="{$MODULE}_editView_fieldName_{$FIELD_NAME}_select" class="fa fa-search"></i>
										</span>
										{if (($smarty.request.view eq 'Edit') or ($MODULE_NAME eq 'Webforms')) && !in_array($REFERENCE_LIST[0],$QUICKCREATE_RESTRICTED_MODULES)}
											<span style="width:30px" class="input-group-addon createReferenceRecord cursorPointer clearfix" title="{vtranslate('LBL_CREATE', $MODULE)}">
											<i id="{$MODULE}_editView_fieldName_{$FIELD_NAME}_create" class="fa fa-plus"></i>
										</span>
										{/if}
									</div>
								</div>
							</td>
							<td style="width:185px">
								{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_address')}
								{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
								{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
								{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()|cat:'['|cat:$KEY|cat:']'}
								{if $FIELD_MODEL->get('uitype') eq '19' || $FIELD_MODEL->get('uitype') eq '20'}
									<textarea rows="3" id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" class="inputElement textAreaElement col-lg-12 {if $FIELD_MODEL->isNameField()}nameField{/if}" name="{$FIELD_NAME}" {if $FIELD_NAME eq "notecontent"}id="{$FIELD_NAME}"{/if} {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
										{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
										{if php7_count($FIELD_INFO['validator'])}
											data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
										{/if}
										>
									{purifyHtmlEventAttributes($FIELD_MODEL->get('fieldvalue'),true)|regex_replace:"/(?!\w)\&nbsp;(?=\w)/":" "}
									</textarea>
								{else}
									<textarea rows="5" class="inputElement {if $FIELD_MODEL->isNameField()}nameField{/if}" name="{$FIELD_NAME}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
										{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
										{if php7_count($FIELD_INFO['validator'])}
											data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
										{/if}
										style="width:170px"
										>{$INVOICE['invoice_address']}</textarea>
								{/if}
							</td>
							<td style="width:185px">
								{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_description')}
								{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
								{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
								{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()|cat:'['|cat:$KEY|cat:']'}
								{if $FIELD_MODEL->get('uitype') eq '19' || $FIELD_MODEL->get('uitype') eq '20'}
									<textarea rows="3" id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" class="inputElement textAreaElement col-lg-12 {if $FIELD_MODEL->isNameField()}nameField{/if}" name="{$FIELD_NAME}" {if $FIELD_NAME eq "notecontent"}id="{$FIELD_NAME}"{/if} {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
										{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
										{if php7_count($FIELD_INFO['validator'])}
											data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
										{/if}
										>
									{purifyHtmlEventAttributes($FIELD_MODEL->get('fieldvalue'),true)|regex_replace:"/(?!\w)\&nbsp;(?=\w)/":" "}
									</textarea>
								{else}
									<textarea rows="5" class="inputElement {if $FIELD_MODEL->isNameField()}nameField{/if}" name="{$FIELD_NAME}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
										{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
										{if php7_count($FIELD_INFO['validator'])}
											data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
										{/if}
										style="width:170px"
										>{$INVOICE['invoice_description']}</textarea>
								{/if}
							</td>
							<td style="max-width:185px">
								{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_price')}
								{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
								{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
								{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()|cat:'['|cat:$KEY|cat:']'}
								{if $FIELD_MODEL->get('uitype') eq '71'}
								<div class="input-group tableField">
									<span class="input-group-addon input-group-addon-right">{$USER_MODEL->get('currency_symbol')}</span>
									<input type="text" class="inputElement currencyField" name="{$FIELD_NAME}"
									{if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
									{if $FIELD_INFO["mandatory"] eq true} data-rule-required = "true" {/if} data-rule-currency='true'
									{if php7_count($FIELD_INFO['validator'])}
										data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
									{/if}
									style="width:134px"
									value="{$INVOICE['invoice_price']}"
									/>
								</div>
								{else if ($FIELD_MODEL->get('uitype') eq '72') && ($FIELD_NAME eq 'unit_price')}
									<div class="input-group inputElement" style="float:none;">
										<span class="input-group-addon input-group-addon-right" id="baseCurrencySymbol">{$BASE_CURRENCY_SYMBOL}</span>
										<input id="{$MODULE}-editview-fieldname-{$FIELD_NAME}"  type="text" class="inputElement unitPrice currencyField" name="{$FIELD_NAME}"
											value="{$FIELD_MODEL->getDisplayValue($FIELD_MODEL->get('fieldvalue'))}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
											data-decimal-separator='{$USER_MODEL->get('currency_decimal_separator')}' data-group-separator='{$USER_MODEL->get('currency_grouping_separator')}' data-number-of-decimal-places='{$USER_MODEL->get('no_of_currency_decimals')}'
											{if $FIELD_INFO["mandatory"] eq true} data-rule-required = "true" {/if} data-rule-currency='true'
											{if php7_count($FIELD_INFO['validator'])}
												data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
											{/if}
										/>
										<input type="hidden" name="base_currency" value="{$BASE_CURRENCY_NAME}">
										<input type="hidden" name="cur_{$BASE_CURRENCY_ID}_check" value="on">
										<input type="hidden" id="requstedUnitPrice" name="{$BASE_CURRENCY_NAME}" value="">
									</div>
									{if $smarty.request.view eq 'Edit'}
									<div class="clearfix">
										<a id="moreCurrencies" class="span cursorPointer">{vtranslate('LBL_MORE_CURRENCIES', $MODULE)}>></a>
										<span id="moreCurrenciesContainer" class="hide"></span>
									</div>
									{/if}
								{else}
									<div class="input-group">
										<span class="input-group-addon" id="basic-addon1">{$USER_MODEL->get('currency_symbol')}</span>
										<input type="text" class="input-lg currencyField" name="{$FIELD_NAME}"
											value="{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}" {if !empty($SPECIAL_VALIDATOR)}data-validator={Zend_Json::encode($SPECIAL_VALIDATOR)}{/if}
											{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if} data-rule-currency='true'
											{if php7_count($FIELD_INFO['validator'])}
												data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
											{/if}
											/>
									</div>
								{/if}
							</td>
							<td style="max-width:185px">
								{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_input_vat')}
								{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
								{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
								{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()|cat:'['|cat:$KEY|cat:']'}
								{if $FIELD_MODEL->get('uitype') eq '71'}
								<div class="input-group tableField">
									<span class="input-group-addon input-group-addon-right">{$USER_MODEL->get('currency_symbol')}</span>
									<input type="text" class="inputElement currencyField" name="{$FIELD_NAME}"
									{if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
									{if $FIELD_INFO["mandatory"] eq true} data-rule-required = "true" {/if} data-rule-currency='true'
									{if php7_count($FIELD_INFO['validator'])}
										data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
									{/if}
									style="width:130px"
									value="{$INVOICE['invoice_input_vat']}"
									/>
								</div>
								{else if ($FIELD_MODEL->get('uitype') eq '72') && ($FIELD_NAME eq 'unit_price')}
									<div class="input-group inputElement" style="float:none;">
										<span class="input-group-addon input-group-addon-right" id="baseCurrencySymbol">{$BASE_CURRENCY_SYMBOL}</span>
										<input id="{$MODULE}-editview-fieldname-{$FIELD_NAME}"  type="text" class="inputElement unitPrice currencyField" name="{$FIELD_NAME}"
											value="{$FIELD_MODEL->getDisplayValue($FIELD_MODEL->get('fieldvalue'))}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
											data-decimal-separator='{$USER_MODEL->get('currency_decimal_separator')}' data-group-separator='{$USER_MODEL->get('currency_grouping_separator')}' data-number-of-decimal-places='{$USER_MODEL->get('no_of_currency_decimals')}'
											{if $FIELD_INFO["mandatory"] eq true} data-rule-required = "true" {/if} data-rule-currency='true'
											{if php7_count($FIELD_INFO['validator'])}
												data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
											{/if}
										/>
										<input type="hidden" name="base_currency" value="{$BASE_CURRENCY_NAME}">
										<input type="hidden" name="cur_{$BASE_CURRENCY_ID}_check" value="on">
										<input type="hidden" id="requstedUnitPrice" name="{$BASE_CURRENCY_NAME}" value="">
									</div>
									{if $smarty.request.view eq 'Edit'}
									<div class="clearfix">
										<a id="moreCurrencies" class="span cursorPointer">{vtranslate('LBL_MORE_CURRENCIES', $MODULE)}>></a>
										<span id="moreCurrenciesContainer" class="hide"></span>
									</div>
									{/if}
								{else}
									<div class="input-group">
										<span class="input-group-addon" id="basic-addon1">{$USER_MODEL->get('currency_symbol')}</span>
										<input type="text" class="input-lg currencyField" name="{$FIELD_NAME}"
											value="{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}" {if !empty($SPECIAL_VALIDATOR)}data-validator={Zend_Json::encode($SPECIAL_VALIDATOR)}{/if}
											{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if} data-rule-currency='true'
											{if php7_count($FIELD_INFO['validator'])}
												data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
											{/if}
											/>
									</div>
								{/if}
							</td>
							<td>
								{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_amount')}
								{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()|cat:'['|cat:$KEY|cat:']'}
								<input type="hidden" name="{$FIELD_NAME}" value="{$INVOICE['invoice_amount_value']}">
								<span class="invoice_amount">Php {$INVOICE['invoice_amount_display']}</span>
							</td>
						</tr>
					{/foreach}
				{/if}
			</table>
			<br>
			<div>
				<div>
					<div class="btn-toolbar" style="margin-left: 30px;">
					<span class="btn-group">
						<button type="button" class="btn btn-default addInvoice">
							<i class="fa fa-plus"></i>&nbsp;&nbsp;<strong>ADD INVOICE</strong>
						</button>
					</span>
					</div>
				</div>
			</div>
			<br>
			<table class="table table-bordered col-lg-12" id="lineItemTabTotals">
				<tr>
					<td class="col-lg-8"></td>
					<td class="col-lg-2" style="text-align:left"><b><h5>Liquidation Amount:</h5></b></td>
					<td class="col-lg-2" style="text-align:left">
						<input type="hidden" name="liquidation_money_amount">
						<h5 id="liquidation_money_amount_display"></h5>
					</td>
				</tr>
				<tr>
					<td class="col-lg-8"></td>
					<td class="col-lg-2" style="text-align:left"><b><h5>Cash Advance Amount:</h5></b></td>
					<td class="col-lg-2" style="text-align:left">
						<h5 id="cashadvance_money_amount_display"></h5>
					</td>
				</tr>
				<tr>
					<td class="col-lg-8"></td>
					<td class="col-lg-2" style="text-align:left"><b><h5>Reimbursement Amount:</h5></b></td>
					<td class="col-lg-2" style="text-align:left">
						<input type="hidden" name="reimbursement_money_amount">
						<h5 id="reimbursement_money_amount_display">Php 0.00</h5>
					</td>
				</tr>
			</table>
		</div>
	</div>
	<br>
</div>
<table style="display:none">
	<tr id="invoiceRowTemplate">
		<td style="text-align:center;">
			<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
			&nbsp;
			<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
		</td>
		<td style="max-width:155px">
			{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_date')}
			{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
			{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
			{assign var="dateFormat" value=$USER_MODEL->get('date_format')}
			{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()|cat:'[]'}
			<div class="input-group tableField" style="margin-bottom: 3px">
				<input type="text" class="dateField form-control {if $IGNOREUIREGISTRATION}ignore-ui-registration{/if}" data-fieldname="{$FIELD_NAME}" data-fieldtype="date" name="{$FIELD_NAME}" data-date-format="yyyy-mm-dd"
					{if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
					{if $MODE eq 'edit' && $FIELD_NAME eq 'due_date'} data-user-changed-time="true" {/if}
					{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
					{if php7_count($FIELD_INFO['validator'])}
						data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
					{/if}  data-rule-dateISO="true"
					style="width:107px"
					"/>
				<span class="input-group-addon" style="width:30px;float:left"><i class="fa fa-calendar "></i></span>
			</div>
		</td>
		<td>
			{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_no')}
			{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
			{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
			{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()|cat:'[]'}
			<input type="text" class="inputElement" name="{$FIELD_NAME}"
			{if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
			{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
			{if php7_count($FIELD_INFO['validator'])}
				data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
			{/if}
			style="width:120px"
			/>
		</td>
		<td style="max-width:255px">
			{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_organization')}
			{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
			{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
			{assign var=FIELD_VALUE value=$FIELD_MODEL->get('fieldvalue')}
			{assign var="REFERENCE_LIST" value=$FIELD_MODEL->getReferenceList()}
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
					<input type="hidden" name="invoice_organization_value[]">
					<input name="{$FIELD_NAME}" type="hidden" class="sourceField" data-displayvalue='{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}' {if $AUTOFILL_VALUE} data-autofill={Zend_Json::encode($AUTOFILL_VALUE)} {/if}/>
					<input name="{$FIELD_MODEL->getFieldName()}_display" data-fieldname="{$FIELD_MODEL->getFieldName()}" data-fieldtype="reference" type="text"
						class="marginLeftZero autoComplete inputElement"
						{if $displayId neq 0}disabled="disabled"{/if}
						{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" data-rule-reference_required="true" {/if}
						{if php7_count($FIELD_INFO['validator'])}
							data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
						{/if}
						style="width:160px"
						/>
					<a href="#" class="clearReferenceSelection {if $FIELD_VALUE eq 0}hide{/if}"> x </a>
					<span style="width:30px" class="input-group-addon relatedPopup cursorPointer" title="{vtranslate('LBL_SELECT', $MODULE)}">
						<i id="{$MODULE}_editView_fieldName_{$FIELD_NAME}_select" class="fa fa-search"></i>
					</span>
					{if (($smarty.request.view eq 'Edit') or ($MODULE_NAME eq 'Webforms')) && !in_array($REFERENCE_LIST[0],$QUICKCREATE_RESTRICTED_MODULES)}
						<span style="width:30px" class="input-group-addon createReferenceRecord cursorPointer clearfix" title="{vtranslate('LBL_CREATE', $MODULE)}">
						<i id="{$MODULE}_editView_fieldName_{$FIELD_NAME}_create" class="fa fa-plus"></i>
					</span>
					{/if}
				</div>
			</div>
		</td>
		<td style="width:185px">
			{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_address')}
			{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
			{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
			{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()|cat:'[]'}
			{if $FIELD_MODEL->get('uitype') eq '19' || $FIELD_MODEL->get('uitype') eq '20'}
				<textarea rows="3" id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" class="inputElement textAreaElement col-lg-12 {if $FIELD_MODEL->isNameField()}nameField{/if}" name="{$FIELD_NAME}" {if $FIELD_NAME eq "notecontent"}id="{$FIELD_NAME}"{/if} {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
					{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
					{if php7_count($FIELD_INFO['validator'])}
						data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
					{/if}
					>
				{purifyHtmlEventAttributes($FIELD_MODEL->get('fieldvalue'),true)|regex_replace:"/(?!\w)\&nbsp;(?=\w)/":" "}
				</textarea>
			{else}
				<textarea rows="5" class="inputElement {if $FIELD_MODEL->isNameField()}nameField{/if}" name="{$FIELD_NAME}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
					{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
					{if php7_count($FIELD_INFO['validator'])}
						data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
					{/if}
					style="width:170px"
					>
				</textarea>
			{/if}
		</td>
		<td style="width:185px">
			{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_description')}
			{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
			{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
			{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()|cat:'[]'}
			{if $FIELD_MODEL->get('uitype') eq '19' || $FIELD_MODEL->get('uitype') eq '20'}
				<textarea rows="3" id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" class="inputElement textAreaElement col-lg-12 {if $FIELD_MODEL->isNameField()}nameField{/if}" name="{$FIELD_NAME}" {if $FIELD_NAME eq "notecontent"}id="{$FIELD_NAME}"{/if} {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
					{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
					{if php7_count($FIELD_INFO['validator'])}
						data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
					{/if}
					>
				{purifyHtmlEventAttributes($FIELD_MODEL->get('fieldvalue'),true)|regex_replace:"/(?!\w)\&nbsp;(?=\w)/":" "}
				</textarea>
			{else}
				<textarea rows="5" class="inputElement {if $FIELD_MODEL->isNameField()}nameField{/if}" name="{$FIELD_NAME}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
					{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
					{if php7_count($FIELD_INFO['validator'])}
						data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
					{/if}
					style="width:170px"
					>
				</textarea>
			{/if}
		</td>
		<td style="max-width:185px">
			{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_price')}
			{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
			{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
			{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()|cat:'[]'}
			{if $FIELD_MODEL->get('uitype') eq '71'}
			<div class="input-group tableField">
				<span class="input-group-addon input-group-addon-right">{$USER_MODEL->get('currency_symbol')}</span>
				<input type="text" class="inputElement currencyField" name="{$FIELD_NAME}"
				{if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
				{if $FIELD_INFO["mandatory"] eq true} data-rule-required = "true" {/if} data-rule-currency='true'
				{if php7_count($FIELD_INFO['validator'])}
					data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
				{/if}
				style="width:134px"
				/>
			</div>
			{else if ($FIELD_MODEL->get('uitype') eq '72') && ($FIELD_NAME eq 'unit_price')}
				<div class="input-group" style="float:none;">
					<span class="input-group-addon input-group-addon-right" id="baseCurrencySymbol">{$BASE_CURRENCY_SYMBOL}</span>
					<input id="{$MODULE}-editview-fieldname-{$FIELD_NAME}"  type="text" class="inputElement unitPrice currencyField" name="{$FIELD_NAME}"
						value="{$FIELD_MODEL->getDisplayValue($FIELD_MODEL->get('fieldvalue'))}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
						data-decimal-separator='{$USER_MODEL->get('currency_decimal_separator')}' data-group-separator='{$USER_MODEL->get('currency_grouping_separator')}' data-number-of-decimal-places='{$USER_MODEL->get('no_of_currency_decimals')}'
						{if $FIELD_INFO["mandatory"] eq true} data-rule-required = "true" {/if} data-rule-currency='true'
						{if php7_count($FIELD_INFO['validator'])}
							data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
						{/if}
					/>
					<input type="hidden" name="base_currency" value="{$BASE_CURRENCY_NAME}">
					<input type="hidden" name="cur_{$BASE_CURRENCY_ID}_check" value="on">
					<input type="hidden" id="requstedUnitPrice" name="{$BASE_CURRENCY_NAME}" value="">
				</div>
				{if $smarty.request.view eq 'Edit'}
				<div class="clearfix">
					<a id="moreCurrencies" class="span cursorPointer">{vtranslate('LBL_MORE_CURRENCIES', $MODULE)}>></a>
					<span id="moreCurrenciesContainer" class="hide"></span>
				</div>
				{/if}
			{else}
				<div class="input-group">
					<span class="input-group-addon" id="basic-addon1">{$USER_MODEL->get('currency_symbol')}</span>
					<input type="text" class="input-lg currencyField" name="{$FIELD_NAME}"
						value="{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}" {if !empty($SPECIAL_VALIDATOR)}data-validator={Zend_Json::encode($SPECIAL_VALIDATOR)}{/if}
						{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if} data-rule-currency='true'
						{if php7_count($FIELD_INFO['validator'])}
							data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
						{/if}
						/>
				</div>
			{/if}
		</td>
		<td style="max-width:185px">
			{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_input_vat')}
			{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
			{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
			{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()|cat:'[]'}
			{if $FIELD_MODEL->get('uitype') eq '71'}
			<div class="input-group tableField">
				<span class="input-group-addon input-group-addon-right">{$USER_MODEL->get('currency_symbol')}</span>
				<input type="text" class="inputElement currencyField" name="{$FIELD_NAME}"
				{if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
				{if $FIELD_INFO["mandatory"] eq true} data-rule-required = "true" {/if} data-rule-currency='true'
				{if php7_count($FIELD_INFO['validator'])}
					data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
				{/if}
				style="width:130px"
				/>
			</div>
			{else if ($FIELD_MODEL->get('uitype') eq '72') && ($FIELD_NAME eq 'unit_price')}
				<div class="input-group inputElement" style="float:none;">
					<span class="input-group-addon input-group-addon-right" id="baseCurrencySymbol">{$BASE_CURRENCY_SYMBOL}</span>
					<input id="{$MODULE}-editview-fieldname-{$FIELD_NAME}"  type="text" class="inputElement unitPrice currencyField" name="{$FIELD_NAME}"
						value="{$FIELD_MODEL->getDisplayValue($FIELD_MODEL->get('fieldvalue'))}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
						data-decimal-separator='{$USER_MODEL->get('currency_decimal_separator')}' data-group-separator='{$USER_MODEL->get('currency_grouping_separator')}' data-number-of-decimal-places='{$USER_MODEL->get('no_of_currency_decimals')}'
						{if $FIELD_INFO["mandatory"] eq true} data-rule-required = "true" {/if} data-rule-currency='true'
						{if php7_count($FIELD_INFO['validator'])}
							data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
						{/if}
					/>
					<input type="hidden" name="base_currency" value="{$BASE_CURRENCY_NAME}">
					<input type="hidden" name="cur_{$BASE_CURRENCY_ID}_check" value="on">
					<input type="hidden" id="requstedUnitPrice" name="{$BASE_CURRENCY_NAME}" value="">
				</div>
				{if $smarty.request.view eq 'Edit'}
				<div class="clearfix">
					<a id="moreCurrencies" class="span cursorPointer">{vtranslate('LBL_MORE_CURRENCIES', $MODULE)}>></a>
					<span id="moreCurrenciesContainer" class="hide"></span>
				</div>
				{/if}
			{else}
				<div class="input-group">
					<span class="input-group-addon" id="basic-addon1">{$USER_MODEL->get('currency_symbol')}</span>
					<input type="text" class="input-lg currencyField" name="{$FIELD_NAME}"
						value="{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}" {if !empty($SPECIAL_VALIDATOR)}data-validator={Zend_Json::encode($SPECIAL_VALIDATOR)}{/if}
						{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if} data-rule-currency='true'
						{if php7_count($FIELD_INFO['validator'])}
							data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
						{/if}
						/>
				</div>
			{/if}
		</td>
		<td>
			{assign var="FIELD_MODEL" value=$MODULE_MODEL->getField('invoice_amount')}
			{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()|cat:'[]'}
			<input type="hidden" name="{$FIELD_NAME}">
			<span class="invoice_amount"></span>
		</td>
	</tr>
<table>