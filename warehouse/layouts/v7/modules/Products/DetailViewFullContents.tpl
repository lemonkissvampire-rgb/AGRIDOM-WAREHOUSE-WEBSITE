{*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************}
{* modules/Vtiger/views/Detail.php *}

{* START YOUR IMPLEMENTATION FROM BELOW. Use {debug} for information *}
{strip}
    <form id="detailView" method="POST">
        {include file='DetailViewBlockView.tpl'|@vtemplate_path:$MODULE_NAME RECORD_STRUCTURE=$RECORD_STRUCTURE MODULE_NAME=$MODULE_NAME}
    
        <div class="details block">
            <div class="lineItemTableDiv">
                <h4>Product Storage Locations</h4>
                <table class="table table-bordered lineItemsTable" style="margin-top:15px">
                    <thead>
                        <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                            Storage Location
                        </th>
                        <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                            Quantity
                        </th>
                    </thead>
                    <tbody>
                        {foreach $PRODUCT_STORAGE_LOCATIONS as $LOCATION}
                            <tr>
                                <td class="lineItemFieldName">
                                    <h5>{$LOCATION['cf_859']}</h5>
                                </td>
                                <td class="lineItemFieldName">
                                    <h5>{$LOCATION['qtyinstock']}</h5>
                                </td>
                            </tr>
                        {/foreach}
                            <tr>
                                <th style="text-align:right">
                                    <h5 style="margin-right:15px">Total Qty in Stock:</h5>
                                </th>
                                <td>
                                    <h5>{$TOTAL_QTYINSTOCK}</h5>
                                </td>
                            </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </form>
{/strip}
