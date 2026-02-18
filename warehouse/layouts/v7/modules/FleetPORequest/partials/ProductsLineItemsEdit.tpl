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
				<table class="table table-bordered" id="lineItemTabProducts">
					<tr>
						<td class="col-sm-1"><strong>TOOLS</strong></td>
						<td class="col-sm-3"><strong>Product Name</strong></td>
						<td class="col-sm-1"><strong>Product No</strong></td>
						<td class="col-sm-1"><strong>Product Code</strong></td>
						<td class="col-sm-1"><strong>Product Category</strong></td>
						<td class="col-sm-1"><strong>Quantity</strong></td>
						<td class="col-sm-2"><strong>Unit Price</strong></td>
						<td class="col-sm-2"><strong>Amount</strong></td>
					</tr>
					<tr style="display:none">
						<td id="productToolsTemplate" style="text-align:center;">
							<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
							&nbsp;
							<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
						</td>
						<td id="productNameTemplate">
							{assign var="FIELD_MODEL" value=$PRODUCT_NAME_FIELD_MODEL}
							<div class="itemNameDiv form-inline">
								<div class="row">
									<div class="col-lg-10">
										<div class="input-group" style="width:100%">
											<input style="width:190px" type="text" id="{$FIELD_MODEL->getFieldName()}" name="{$FIELD_MODEL->getFieldName()}" value="{$FIELD_MODEL->get('fieldvalue')}" class="productName form-control autoComplete" placeholder="Type to Search"
												 {if !empty($FIELD_MODEL->get('fieldvalue'))} disabled {/if}>
											<span class="input-group-addon cursorPointer clearLineItem" title="{vtranslate('LBL_CLEAR',$MODULE)}">
												<i class="fa fa-times-circle"></i>
											</span>
											<input type="hidden" name="productname_id" class="selectedModuleId"/>
											<input type="hidden" id="sourceField" value="{$FIELD_MODEL->getFieldName()}" />
											<input type="hidden" id="lineItemType" name="lineItemType[]" value="" class="lineItemType"/>
											<div class="col-lg-2">
												<span class="lineItemPopup cursorPointer" data-popup="ProductsPopup" title="{vtranslate('Products',$MODULE)}" data-module-name="Products" data-field-name="productid">{Vtiger_Module_Model::getModuleIconPath('Products')}</span>
											</div>
										</div>
									</div>
								</div>
							</div>
						</td>
						<td id="productNoTemplate" style="text-align:center">
							<input type="hidden" name="product_no">
							<span name="product_no"></span>
						</td>
						<td id="productCodeTemplate">
							{assign var="FIELD_MODEL" value=$PRODUCT_CODE_FIELD_MODEL}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
							<input style="width:140px" id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="inputElement" name="{$FIELD_NAME}"
							value="{$FIELD_MODEL->get('fieldvalue')}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
							{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
							{if php7_count($FIELD_INFO['validator'])}
								data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
							{/if}
							/>
						</td>
						<td id="productCategoryTemplate" style="text-align:center">
							<input type="hidden" name="productcategory">
							<span name="productcategory"></span>
						</td>
						<td id="productQuantityTemplate">
							<input type="text" class="form-control" name="product_quantity" data-rule-integer placeholder="0" value="">
						</td>
						<td id="productUnitPriceTemplate">
							{assign var="FIELD_MODEL" value=$PRODUCT_UNIT_PRICE_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
							<div style="width: 180px; display: flex; align-items: center;">
								<span style="width: 40px; text-align: center;" class="input-group-addon input-group-addon-right">{$USER_MODEL->get('currency_symbol')}</span>
								<input style="max-width: calc(100% - 40px);" placeholder="0.00" id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="inputElement currencyField" name="{$FIELD_NAME}"
								value="{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
								{if $FIELD_INFO["mandatory"] eq true} data-rule-required = "true" {/if} data-rule-currency='true'
								{if php7_count($FIELD_INFO['validator'])}
									data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
								{/if}
								/>
							</div>
						</td>
						<td id="productAmountTemplate">
							{assign var="FIELD_MODEL" value=$PRODUCT_AMOUNT_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
							<div style="width: 180px; display: flex; align-items: center;">
								<span style="width: 40px; text-align: center;" class="input-group-addon input-group-addon-right">{$USER_MODEL->get('currency_symbol')}</span>
								<input style="max-width: calc(100% - 40px);" placeholder="0.00" id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="inputElement currencyField" name="{$FIELD_NAME}"
								value="{$FIELD_MODEL->getEditViewDisplayValue($FIELD_MODEL->get('fieldvalue'))}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
								{if $FIELD_INFO["mandatory"] eq true} data-rule-required = "true" {/if} data-rule-currency='true'
								{if php7_count($FIELD_INFO['validator'])}
									data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
								{/if}
								/>
							</div>
						</td>
					</tr>
					{if !empty($FLEET_PRODUCTS)}
						{foreach $FLEET_PRODUCTS as $PRODUCT}
							<tr class="lineItemRow">
								<td id="productToolsTemplate" style="text-align:center;">
									<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
									&nbsp;
									<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
								</td>
								<td>
									{assign var="FIELD_MODEL" value=$PRODUCT_NAME_FIELD_MODEL}
									<div class="itemNameDiv form-inline">
										<div class="row">
											<div class="col-lg-10">
												<div class="input-group" style="width:100%">
													<input style="width:190px" type="text" id="{$FIELD_MODEL->getFieldName()}" name="{$FIELD_MODEL->getFieldName()}{$PRODUCT['product_sequence']}" value="{$PRODUCT['productname']}" class="productName form-control autoComplete" placeholder="Type to Search"
														{if !empty($PRODUCT['productname'])} disabled {/if}>
													<span class="input-group-addon cursorPointer clearLineItem" title="{vtranslate('LBL_CLEAR',$MODULE)}">
														<i class="fa fa-times-circle"></i>
													</span>
													<input type="hidden" name="productname_id{$PRODUCT['product_sequence']}" class="selectedModuleId"/>
													<input type="hidden" id="sourceField" value="{$FIELD_MODEL->getFieldName()}" />
													<input type="hidden" id="lineItemType" name="lineItemType[]" value="" class="lineItemType"/>
													<div class="col-lg-2">
														<span class="lineItemPopup cursorPointer" data-popup="ProductsPopup" title="{vtranslate('Products',$MODULE)}" data-module-name="Products" data-field-name="productid">{Vtiger_Module_Model::getModuleIconPath('Products')}</span>
													</div>
												</div>
											</div>
										</div>
									</div>
								</td>
								<td style="text-align:center">
									<input type="hidden" name="product_no{$PRODUCT['product_sequence']}" value="{$PRODUCT['product_no']}">
									<span name="product_no{$PRODUCT['product_sequence']}">{$PRODUCT['product_no']}</span>
								</td>
								<td>
									{assign var="FIELD_MODEL" value=$PRODUCT_CODE_FIELD_MODEL}
									{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
									{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
									{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
									<input style="width:140px" id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="inputElement" name="{$FIELD_NAME}{$PRODUCT['product_sequence']}"
									value="{$PRODUCT['productcode']}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
									{if $FIELD_INFO["mandatory"] eq true} data-rule-required="true" {/if}
									{if php7_count($FIELD_INFO['validator'])}
										data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
									{/if}
									/>
								</td>
								<td style="text-align:center">
									<input type="hidden" name="productcategory{$PRODUCT['product_sequence']}" value="{$PRODUCT['productcategory']}">
									<span name="productcategory{$PRODUCT['product_sequence']}">{$PRODUCT['productcategory']}</span>
								</td>
								<td>
									<input type="text" class="form-control" name="product_quantity{$PRODUCT['product_sequence']}" data-rule-integer placeholder="0" value="{ROUND($PRODUCT['product_quantity'],2)}">
								</td>
								<td>
									{assign var="FIELD_MODEL" value=$PRODUCT_UNIT_PRICE_FIELD_MODEL}
									{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
									{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
									{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
									<div style="width: 180px; display: flex; align-items: center;">
										<span style="width: 40px; text-align: center;" class="input-group-addon input-group-addon-right">{$USER_MODEL->get('currency_symbol')}</span>
										<input style="max-width: calc(100% - 40px);" placeholder="0.00" id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="inputElement currencyField" name="{$FIELD_NAME}{$PRODUCT['product_sequence']}"
										value="{ROUND($PRODUCT['product_unit_price'],2)}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
										{if $FIELD_INFO["mandatory"] eq true} data-rule-required = "true" {/if} data-rule-currency='true'
										{if php7_count($FIELD_INFO['validator'])}
											data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
										{/if}
										/>
									</div>
								</td>
								<td>
									{assign var="FIELD_MODEL" value=$PRODUCT_AMOUNT_FIELD_MODEL}
									{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
									{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
									{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
									<div style="width: 180px; display: flex; align-items: center;">
										<span style="width: 40px; text-align: center;" class="input-group-addon input-group-addon-right">{$USER_MODEL->get('currency_symbol')}</span>
										<input style="max-width: calc(100% - 40px);" placeholder="0.00" id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="inputElement currencyField" name="{$FIELD_NAME}{$PRODUCT['product_sequence']}"
										value="{ROUND($PRODUCT['product_amount'],2)}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
										{if $FIELD_INFO["mandatory"] eq true} data-rule-required = "true" {/if} data-rule-currency='true'
										{if php7_count($FIELD_INFO['validator'])}
											data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
										{/if}
										/>
									</div>
								</td>
							</tr>
						{/foreach}
					{/if}
					<tr>
						<td colspan="6"></td>
						<td style="text-align:right; vertical-align:middle"><strong style="margin-right:5px">Total:</strong></td>
						<td>
							{assign var="FIELD_MODEL" value=$PRODUCTS_TOTAL_FIELD_MODEL}
							{assign var="FIELD_INFO" value=$FIELD_MODEL->getFieldInfo()}
							{assign var="SPECIAL_VALIDATOR" value=$FIELD_MODEL->getValidator()}
							{assign var="FIELD_NAME" value=$FIELD_MODEL->getFieldName()}
							<div style="width: 180px; display: flex; align-items: center;">
								<span style="width: 40px; text-align: center;" class="input-group-addon input-group-addon-right">{$USER_MODEL->get('currency_symbol')}</span>
								<input style="max-width: calc(100% - 40px);" placeholder="0.00" id="{$MODULE}_editView_fieldName_{$FIELD_NAME}" type="text" class="inputElement currencyField" name="{$FIELD_NAME}"
								value="{$FLEET_PRODUCTS_TOTAL}" {if !empty($SPECIAL_VALIDATOR)}data-validator='{Zend_Json::encode($SPECIAL_VALIDATOR)}'{/if}
								{if $FIELD_INFO["mandatory"] eq true} data-rule-required = "true" {/if} data-rule-currency='true'
								{if php7_count($FIELD_INFO['validator'])}
									data-specific-rules='{ZEND_JSON::encode($FIELD_INFO["validator"])}'
								{/if}
								/>
							</div>
						</td>
					</tr>
				</table>
			</div>
		</div>
		<br>
		<div>
			<div>
				<div class="btn-toolbar" style="margin-left: 30px;">
					<span class="btn-group">
						<button type="button" class="btn btn-default" id="addProduct" data-module-name="FleetManagement" >
							<i class="fa fa-plus"></i>&nbsp;&nbsp;<strong>ADD PRODUCT</strong>
						</button>
					</span>
				</div>
			</div>
		</div>
		<br>
</div>