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
        <h4>List of Aircrafts</h4>
        <table class="table table-bordered lineItemsTable" style = "margin-top:15px">
            <thead>
             <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Aircraft Type
            </th>
            <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Aircraft Serial No
            </th>
            <th colspan="{$COL_SPAN2}" class="lineItemBlockHeader">
               Activation Date
            </th>
            <th colspan="{$COL_SPAN3}" class="lineItemBlockHeader">
                RPU No
            </th>
            <th colspan="{$COL_SPAN2}" class="lineItemBlockHeader">
               Registration Date
            </th>
            <th colspan="{$COL_SPAN2}" class="lineItemBlockHeader">
               Insurance Date
            </th>
            </thead>
            <tbody>
                {foreach $CUSTOMER_ASSETS as $asset}
                <tr>
                     <td class="lineItemFieldName">
                        <h5>{$asset["aircraft_type"]}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$asset["aircraft_serial_no"]}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$asset["activation_date"]}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$asset["rpu_no"]}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$asset["registration_date"]}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$asset["insurance_date"]}</h5>
                    </td>
                </tr>
                {/foreach}
            </tbody>
        </table>
    </div>
</div>

<div class="details block">
    <div class="lineItemTableDiv">
        <h4>List of Chemicals</h4>
        <table class="table table-bordered lineItemsTable" style = "margin-top:15px">
            <thead>
             <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Chemical Name
            </th>
            <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Rate per Hectare
            </th>
            </thead>
            <tbody>
                {foreach $CUSTOMER_CHEMICALS as $chemical}
                <tr>
                     <td class="lineItemFieldName">
                        <h5>{$chemical["name"]}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$chemical["rate_per_hectare"]}</h5>
                    </td>
                </tr>
                {/foreach}
            </tbody>
        </table>
    </div>
</div>
</form>