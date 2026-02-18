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
                RPU No
            </th>
            <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Total Area Treated
            </th>
            </thead>
            <tbody>
                {foreach $SPRAYREPORT_AIRCRAFTS as $AIRCRAFT}
                <tr>
                     <td class="lineItemFieldName">
                        <h5>{$AIRCRAFT["aircraft_type"]}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$AIRCRAFT["rpu_no"]}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$AIRCRAFT["total_area_treated"]}</h5>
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
            <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Quantity
            </th>
            </thead>
            <tbody>
                {foreach $SPRAYREPORT_CHEMICALS as $chemical}
                <tr>
                     <td class="lineItemFieldName">
                        <h5>{$chemical["name"]}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$chemical["rate_per_hectare"]}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$chemical["quantity"]}</h5>
                    </td>
                </tr>
                {/foreach}
            </tbody>
        </table>
    </div>
</div>
<div class="details block">
    <div class="lineItemTableDiv">
        <h4>Spray Report Table</h4>
        <table class="table table-bordered lineItemsTable" style = "margin-top:15px">
            <thead>
             <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Load No
            </th>
            <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Loading Time
            </th>
            <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Take-Off Time
            </th>
            <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Landing Time
            </th>
            <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Flying Time
            </th>
            <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Operation Time
            </th>
            <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Actual Sprayed <br> (Running <br> Total-Has)
            </th>
            <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Include <br> Adding <br> (Actual <br> Sprayed)
            </th>
            <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Total Volume <br> Loaded
            </th>
            <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Actual Volume <br> Sprayed per Load
            </th>
            <th colspan="{$COL_SPAN1}" class="lineItemBlockHeader">
                Battery No
            </th>
            </thead>
            <tbody>
                {foreach $SPRAYREPORT_TABLE as $row}
                <tr>
                    <td class="lineItemFieldName">
                        <h5>{$row['load_no']}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$row['loading_time']}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$row['take_off_time']}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$row['landing_time']}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$row['flying_time']}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$row['operation_time']}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$row['actual_sprayed']}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        {if $row['actual_sprayed_include_adding'] == 1}
                            <h5><i class="fa fa-check"></i></h5>
                        {/if}
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$row['total_volume_loaded']}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$row['actual_volume_sprayed_per_load']}</h5>
                    </td>
                    <td class="lineItemFieldName">
                        <h5>{$row['battery_no']}</h5>
                    </td>
                </tr>
                {/foreach}
                {foreach $SPRAYREPORT_TABLE_TOTALS as $total}
                <tr>
                    <td class="lineItemFieldName" style="vertical-align: middle;">
                        <h5 style="font-size: 13px;"><strong>TOTAL</strong></h5>
                    </td>
                    <td class="lineItemFieldName" style="vertical-align: middle;">
                        <h5 style="font-size: 13px;"><strong>{$total['loading_time_total']}</strong></h5>
                    </td>
                    <td class="lineItemFieldName" style="vertical-align: middle;"></td>
                    <td class="lineItemFieldName" style="vertical-align: middle;"></td>
                    <td class="lineItemFieldName" style="vertical-align: middle;">
                        <h5 style="font-size: 13px;"><strong>{$total['flying_time_total']}</strong></h5>
                    </td>
                    <td class="lineItemFieldName" style="vertical-align: middle;">
                        <h5 style="font-size: 13px;"><strong>{$total['operation_time_total']}</strong></h5>
                    </td>
                    <td class="lineItemFieldName" style="vertical-align: middle;">
                        <h5 style="font-size: 13px;"><strong>{$total['actual_sprayed_total']}</strong></h5>
                    </td>
                    <td class="lineItemFieldName" style="vertical-align: middle;"></td>
                    <td class="lineItemFieldName" style="vertical-align: middle;">
                        <h5 style="font-size: 13px;"><strong>{$total['total_volume_loaded_total']}</strong></h5>
                    </td>
                    <td class="lineItemFieldName" style="vertical-align: middle;">
                        <h5 style="font-size: 13px;"><strong>{$total['actual_volume_sprayed_per_load_total']}</strong></h5>
                    </td>
                    <td class="lineItemFieldName" style="vertical-align: middle;"></td>
                </tr>
                {/foreach}
            </tbody>
        </table>
    </div>
</div>
</form>