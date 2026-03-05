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

<form id="detailView" method="POST">
    {include file='DetailViewBlockView.tpl'|@vtemplate_path:'Vtiger' RECORD_STRUCTURE=$RECORD_STRUCTURE MODULE_NAME=$MODULE_NAME}

<div class="details block">
    <div class="lineItemTableDiv">
        <h4>List of Liquidation Invoices</h4>
        <table class="table table-bordered lineItemsTable" style = "margin-top:15px">
            <thead>
                <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                    Date
                </th>
                <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                    Invoice No
                </th>
                <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                    Organization
                </th>
                <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                    Address
                </th>
                <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                    Description (Items)
                </th>
                <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                    Price (Ex. VAT)
                </th>
                <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                    Input VAT
                </th>
                <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                    Total Amount
                </th>
            </thead>
            <tbody>
                {foreach $LIQUIDATION_INVOICES as $INVOICE}
                    <tr>
                        <td class="lineItemFieldName">
                            <h5>{$INVOICE['invoice_date']}</h5>
                        </td>
                        <td class="lineItemFieldName">
                            <h5>{$INVOICE['invoice_no']}</h5>
                        </td>
                        <td class="lineItemFieldName">
                            <h5><a href="index.php?module=Accounts&view=Detail&record={$INVOICE['invoice_organization_value']}" target="_blank">{$INVOICE['invoice_organization_display']}</a></h5>
                        </td>
                        <td class="lineItemFieldName">
                            <h5>{$INVOICE['invoice_address']}</h5>
                        </td>
                        <td class="lineItemFieldName">
                            <h5>{$INVOICE['invoice_description']}</h5>
                        </td>
                        <td class="lineItemFieldName">
                            <h5>Php {$INVOICE.invoice_price|number_format:2:'.':','}</h5>
                        </td>
                        <td class="lineItemFieldName">
                            <h5>Php {$INVOICE.invoice_input_vat|number_format:2:'.':','}</h5>
                        </td>
                        <td class="lineItemFieldName">
                            <h5>Php {$INVOICE.invoice_amount_value|number_format:2:'.':','}</h5>
                        </td>
                    </tr>
                {/foreach}
            </tbody>
        </table>
        <br>
        <table class="table table-bordered col-lg-12" id="lineItemTabTotals">
            <tr>
                <td class="col-lg-8"></td>
                <td class="col-lg-2" style="text-align:left"><b><h5>Liquidation Amount:</h5></b></td>
                <td class="col-lg-2" style="text-align:left">
                    <h5>Php {$LIQUIDATION_MONEY_AMOUNT}</h5>
                </td>
            </tr>
            <tr>
                <td class="col-lg-8"></td>
                <td class="col-lg-2" style="text-align:left"><b><h5>Cash Advance Amount:</h5></b></td>
                <td class="col-lg-2" style="text-align:left">
                    <h5>Php {$CASHADVANCE_MONEY_AMOUNT}</h5>
                </td>
            </tr>
            <tr>
                <td class="col-lg-8"></td>
                <td class="col-lg-2" style="text-align:left"><b><h5>Reimbursement Amount:</h5></b></td>
                <td class="col-lg-2" style="text-align:left">
                    <h5>Php {$REIMBURSEMENT_MONEY_AMOUNT}</h5>
                </td>
            </tr>
        </table>
    </div>
</div>

</form>