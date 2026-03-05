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
    <div class="col-sm-6 col-lg-6 col-md-6">
        <div class="record-header clearfix">
            <div class="recordImage bghelpdesk app-{$SELECTED_MENU_CATEGORY}">
				<div class="name"><span><strong>{$MODULE_MODEL->getModuleIcon()}</strong></span></div>
            </div>
            <div class="recordBasicInfo">
                <div class="info-row">
                    <h4>
                        <span class="recordLabel pushDown" title="{$RECORD->getName()}">
                            {foreach item=NAME_FIELD from=$MODULE_MODEL->getNameFields()}
                                {assign var=FIELD_MODEL value=$MODULE_MODEL->getField($NAME_FIELD)}
                                {if $FIELD_MODEL->getPermissions()}
                                    <span class="{$NAME_FIELD}">{$FIELD_MODEL->getDisplayValue($RECORD->get($NAME_FIELD))}</span>&nbsp;
                                {/if}
                            {/foreach}
                        </span>
                    </h4>
                </div>
                {include file="DetailViewHeaderFieldsView.tpl"|vtemplate_path:$MODULE}
                {*
                {assign var=PRIORITY value=$RECORD->get('technicalpriorities')}
                {if !empty($PRIORITY)}
                    <div class="info-row row">
                         {assign var=FIELD_MODEL value=$MODULE_MODEL->getField('technicalpriorities')}
                         <div class="col-lg-7 fieldLabel">
                        <span class="muted" title="{vtranslate($FIELD_MODEL->get('label'),$MODULE)} : {$RECORD->get('technicalpriorities')}"> 
                        {$RECORD->getDisplayValue('technicalpriorities')}
                         </span>
                         </div>
                    </div>
                {/if}
                *}
            </div>
        </div>
    </div>
{/strip}
<!-- QR Modal Structure -->
<div id="qrModal" class="fuel-po-modal" style="display: none; z-index: 9000;">
    <div id="qrModalContent" class="fuel-po-modal-content" style="max-width: 320px;">
        <div class="fuel-po-header">
            <h3>QR Code</h3>
            <span id="closeModal" class="fuel-po-close">&times;</span>
        </div>
        <div class="fuel-po-body" style="text-align: center;">
            <img id="qrCodeImage" src="" alt="QR Code" style="max-width: 100%; height: auto; border-radius: 4px;">
            <div id="qrDetails" style="margin-top: 20px; font-size: 13px; text-align: left;">
                <div style="margin-bottom: 8px;"><span id="PONo"></span></div>
                <div style="margin-bottom: 8px;"><span id="Item"></span></div>
                <div style="margin-bottom: 8px;"><span id="PODate"></span></div>
                <div style="margin-bottom: 8px;"><span id="PlateNo"></span></div>
                <div style="margin-bottom: 8px;"><span id="FuelStation"></span></div>
                <div style="margin-bottom: 8px;"><span id="Quantity"></span></div>
                <div style="margin-bottom: 8px;"><span id="Description"></span></div>
                <div style="margin-bottom: 8px;"><span id="RequestedBy"></span></div>
                <div style="margin-bottom: 8px;"><span id="ApprovedBy"></span></div>
            </div>
        </div>
    </div>
</div>

<!-- Actual Fuel Modal Structure -->
<div id="actualFuelModal" class="fuel-po-modal" style="display: none; z-index: 1100;">
    <input type="hidden" id="updateFuelGreatestOdometer" value="0">
    <div id="actualFuelModalContent" class="fuel-po-modal-content" style="max-width: 350px;">
        <div class="fuel-po-header">
            <h3>Update Fuel Info</h3>
            <span id="actualFuelCloseModal" class="fuel-po-close">&times;</span>
        </div>
        <form id="actualFuelForm" method="POST" action="index.php?module=FleetPORequest&action=SaveActualFueled&record={$RECORD->get('id')}" enctype="multipart/form-data">
            <div class="fuel-po-body">
                <div class="fuel-po-field-row">
                    <label class="fuel-po-label">Item:</label>
                    <div class="fuel-po-input-wrap">
                        <input class="inputElement" name="modal_item_name" type="text" disabled>
                    </div>
                </div>
                
                <div class="fuel-po-field-row">
                    <label class="fuel-po-label">Invoice Date: <span class="redColor">*</span></label>
                    <div class="input-group">
                        <input class="dateField form-control" name="modal_invoice_date" type="text" data-fieldtype="date" data-rule-date="true" data-rule-required="true" style="color: #000">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                </div>

                <div class="fuel-po-field-row">
                    <label class="fuel-po-label">Invoice No: <span class="redColor">*</span></label>
                    <div class="fuel-po-input-wrap">
                        <input class="inputElement" name="modal_invoice_no" type="text" data-rule-required="true">
                    </div>
                </div>

                <div class="fuel-po-field-row">
                    <label class="fuel-po-label">Requested Quantity:</label>
                    <div class="fuel-po-input-wrap">
                        <input class="inputElement" name="modal_item_requested_quantity" type="text" disabled>
                    </div>
                </div>

                <div class="fuel-po-field-row">
                    <label class="fuel-po-label">Actual Quantity: <span class="redColor">*</span></label>
                    <div class="fuel-po-input-wrap">
                        <input class="inputElement" name="modal_item_actual_quantity" type="text" data-rule-required="true" data-rule-integer>
                    </div>
                </div>

                <div class="fuel-po-field-row">
                    <label class="fuel-po-label">Unit Type:</label>
                    <div class="fuel-po-input-wrap">
                        <input class="inputElement" name="modal_unit_type" type="text" disabled>
                    </div>
                </div>

                <div class="fuel-po-field-row">
                    <label class="fuel-po-label">Price: <span class="redColor">*</span></label>
                    <div class="input-group">
                        <span class="input-group-addon">Php</span>
                        <input class="inputElement" name="modal_price" type="text" data-rule-required="true" data-rule-currency>
                    </div>
                </div>

                <div class="fuel-po-field-row">
                    <label class="fuel-po-label">Amount: <span class="redColor">*</span></label>
                    <div class="input-group">
                        <span class="input-group-addon">Php</span>
                        <input class="inputElement" name="modal_amount" type="text" data-rule-required="true" data-rule-currency>
                    </div>
                </div>

                <div class="fuel-po-field-row">
                    <label class="fuel-po-label">Actual Odometer: <span class="redColor">*</span></label>
                    <div class="fuel-po-input-wrap">
                        <input class="inputElement" name="modal_actual_odometer" type="text" data-rule-required="true" data-rule-integer>
                    </div>
                </div>

                <div class="fuel-po-field-row">
                    <label class="fuel-po-label">Invoice Copy: <span class="redColor">*</span></label>
                    <div class="fileUploadContainer">
                        <div id="invoiceCopyDiv" class="fileUploadBtn btn btn-primary">
                            <span><i class="fa fa-laptop"></i> {vtranslate('LBL_UPLOAD', $MODULE)}</span>
                            <input class="inputElement" name="invoice_copy[]" type="file" data-rule-required="true">
                        </div>
                        <div class="uploadedFileDetails">
                            <div class="uploadedInvoiceCopyFileName" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis"></div>
                        </div>
                        <div style="margin-top: 10px;">
                            <input type="hidden" name="invoiceCopyIsDeleted">
                            <input type="button" id="deleteInvoiceCopy" value="{vtranslate('LBL_DELETE','Vtiger')}" class="btn btn-sm btn-danger">
                        </div>
                    </div>
                </div>
            </div>
            <div class="fuel-po-footer">
                <button type="submit" class="fuel-po-save">Submit Form</button>
            </div>
        </form>
    </div>
</div>
