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
<!-- Modal Structure -->
<br>
<div id="qrModal" style="display: none; position: fixed; z-index: 9000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); justify-content: center; align-items: center;">
    <div id="qrModalContent" style="background-color: #fff; padding: 20px; border: 1px solid #888; width: 80%; max-width: 300px; text-align: center; box-sizing: border-box; overflow-y:auto">
        <span id="closeModal" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
        <h3>QR Code</h3>
        <img id="qrCodeImage" src="" alt="QR Code" style="max-width: 100%; height: auto;">
        <div id="qrDetails" style="margin-top: 10px; margin-bottom: 10px; margin-left: 30px; margin-right: 30px; font-size: 15px; text-align: left; word-wrap: break-word; overflow-wrap: break-word;">
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;"><span id="PONo"></span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;"><span id="Item"></span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;"><span id="PODate"></span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;"><span id="PlateNo"></span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;"><span id="FuelStation"></span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;"><span id="Quantity"></span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;"><span id="Description"></span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;"><span id="RequestedBy"></span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;"><span id="ApprovedBy"></span></div>
        </div>
    </div>
</div>
<!-- Actual Fuel Modal Structure -->
<br>
<div id="actualFuelModal" style="display: none; position: fixed; z-index: 1100; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); justify-content: center; align-items: center;">
    <input type="hidden" id="updateFuelGreatestOdometer" value="0">
    <div id="actualFuelModalContent" style="background-color: #fff; padding: 20px; border: 1px solid #888; width: 80%; max-width: 325px; max-height: 500px; text-align: center; box-sizing: border-box; overflow-y: auto;">
        <span id="actualFuelCloseModal" style="color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
        <h3>Update Fuel Info</h3>
        <form id="actualFuelForm" method="POST" action="index.php?module=FleetPORequest&action=SaveActualFueled&record={$RECORD->get('id')}" enctype="multipart/form-data" style="margin-top: 20px;">
            <div id="actualFuelDetails" style="margin: 0; font-size: 15px; text-align: left;">
                <div style="display: flex; align-items: center; margin-bottom: 10px;">
                    <span style="width: 140px; text-align: right; margin-right: 10px;">Item:</span>
                    <input class="inputElement" name="modal_item_name" type="text" style="flex-grow: 1; max-width: 140px; margin-right: 20px" disabled>
                </div>
                <div style="display: flex; align-items: center; margin-bottom: 10px;">
                    <span style="width: 140px; text-align: right; margin-right: 10px;">Invoice Date:&nbsp;<span class="redColor">*</span></span>
                    <div style="display: flex; align-items: center; width: 160px;">
                        <input class="dateField form-control " name="modal_invoice_date" type="text" data-fieldtype="date" data-rule-date="true" data-rule-required="true" style="flex-grow: 1; width: 100px; color: #000">
                        <span class="input-group-addon" style="width: 40px; text-align: center; margin-right: 20px"><i class="fa fa-calendar"></i></span>
                    </div>
                </div>
                <div style="display: flex; align-items: center; margin-bottom: 10px;">
                    <span style="width: 140px; text-align: right; margin-right: 10px;">Invoice No:&nbsp;<span class="redColor">*</span></span>
                    <input class="inputElement" name="modal_invoice_no" type="text" style="flex-grow: 1; max-width: 140px; margin-right: 20px" data-rule-required="true">
                </div>
                <div style="display: flex; align-items: center; margin-bottom: 10px;">
                    <span style="width: 140px; text-align: right; margin-right: 10px;">Requested Quantity:</span>
                    <input class="inputElement" name="modal_item_requested_quantity" type="text" style="flex-grow: 1; max-width: 140px; margin-right: 20px" disabled>
                </div>
                <div style="display: flex; align-items: center; margin-bottom: 10px;">
                    <span style="width: 140px; text-align: right; margin-right: 10px;">Actual Quantity:&nbsp;<span class="redColor">*</span></span>
                    <input class="inputElement" name="modal_item_actual_quantity" type="text" style="flex-grow: 1; max-width: 140px; margin-right: 20px" data-rule-required="true" data-rule-integer>
                </div>
                <div style="display: flex; align-items: center; margin-bottom: 10px;">
                    <span style="width: 140px; text-align: right; margin-right: 10px;">Unit Type:</span>
                    <input class="inputElement" name="modal_unit_type" type="text" style="flex-grow: 1; max-width: 140px; margin-right: 20px" disabled>
                </div>
                <div style="display: flex; align-items: center; margin-bottom: 10px;">
                    <span style="width: 140px; text-align: right; margin-right: 10px;">Price:&nbsp;<span class="redColor">*</span></span>
                    <div style="display: flex; align-items: center; width: 160px;">
                        <span class="input-group-addon" style="width: 40px; text-align: center;">Php</span>
                        <input class="inputElement" name="modal_price" type="text" style="flex-grow: 1; width: 100px; margin-right: 20px" data-rule-required="true" data-rule-currency>
                    </div>
                </div>
                <div style="display: flex; align-items: center; margin-bottom: 10px;">
                    <span style="width: 140px; text-align: right; margin-right: 10px;">Amount:&nbsp;<span class="redColor">*</span></span>
                    <div style="display: flex; align-items: center; width: 160px;">
                        <span class="input-group-addon" style="width: 40px; text-align: center;">Php</span>
                        <input class="inputElement" name="modal_amount" type="text" style="flex-grow: 1; width: 100px; margin-right: 20px" data-rule-required="true" data-rule-currency>
                    </div>
                </div>
                <div style="display: flex; align-items: center; margin-bottom: 10px;">
                    <span style="width: 140px; text-align: right; margin-right: 10px;">Actual Odometer:&nbsp;<span class="redColor">*</span></span>
                    <input class="inputElement" name="modal_actual_odometer" type="text" style="flex-grow: 1; max-width: 140px; margin-right: 20px" data-rule-required="true" data-rule-integer>
                </div>
                <div style="display: flex; align-items: center; margin-bottom: 10px;">
                    <span style="width: 140px; text-align: right; margin-right: 10px;">Invoice Copy:&nbsp;<span class="redColor">*</span></span>
                    <div class="fileUploadContainer" style="flex-direction: column; margin-right: 20px;">
                        <div id="invoiceCopyDiv" class="fileUploadBtn btn btn-primary" style="margin-top: 5px; width: 140px">
                            <span><i class="fa fa-laptop"></i> {vtranslate('LBL_UPLOAD', $MODULE)}</span>
                            <input class="inputElement" name="invoice_copy[]" type="file" style="max-width: 100%;" data-rule-required="true">
                        </div>
                        <div class="uploadedFileDetails">
                            <div class="uploadedInvoiceCopyFileName" style="max-width: 140px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis"></div>
                        </div>
                        <div>
                            <input type="hidden" name="invoiceCopyIsDeleted">
                            <span class="col-lg-1"><input type="button" id="deleteInvoiceCopy" value="{vtranslate('LBL_DELETE','Vtiger')}" class="imageDelete"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div style="margin-top: 20px; text-align: center;">
                <button type="submit" class="btn btn-success saveButton">Submit</button>
            </div>
        </form>
    </div>
</div>
