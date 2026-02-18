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
    <input type="hidden" id="numOfItems" value="{$NUMBER_OF_ITEMS}">
    <div class="lineItemTableDiv">
        <h4>List of Stock Transfer Items</h4>
        <table class="table table-bordered lineItemsTable" style = "margin-top:15px">
            <thead>
                <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                    Item Name
                </th>
                <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                    Product/Asset No
                </th>
                <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                    Product Code
                </th>
                <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                    Transfer Quantity
                </th>
            </thead>
            <tbody>
                {foreach $STOCK_TRANSFER_ITEMS as $ITEM}
                    <tr>
                        <td class="lineItemFieldName">
                            <h5><a href="index.php?module={$ITEM['item_module']}&view=Detail&record={$ITEM['item_crmid']}" target="_blank">{$ITEM['item_name_display']}</a></h5>
                        </td>
                        <td class="lineItemFieldName">
                            <h5>{$ITEM['item_module_no']}</h5>
                        </td>
                        <td class="lineItemFieldName">
                            <h5>{$ITEM['item_product_code']}</h5>
                        </td>
                        <td class="lineItemFieldName">
                            <h5>{$ITEM['item_transfer_quantity']}</h5>
                        </td>
                    </tr>
                {/foreach}
            </tbody>
        </table>
    </div>
</div>

</form>