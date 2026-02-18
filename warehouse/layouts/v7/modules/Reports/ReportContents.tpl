{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.1
* ("License"); You may not use this file except in compliance with the License
* The Original Code is: vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
************************************************************************************}
{strip}
    {if $PRIMARY_MODULE eq 'SprayingReports' && $TEMPLATE eq 'Crop'}
        <table class=" table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Start Date</th>
                    <th>End Date</th>
                </tr>
            </thead>
            <tr>
                <td>{$CROP_REPORT_START_DATE}</td>
                <td>{$CROP_REPORT_END_DATE}</td>
            </tr>
        </table>
        <table class=" table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Type of Crop</th>
                    <th>Qty</th>
                    <th>Unit</th>
                    <th>Total (VAT Ex)</th>
                </tr>
            </thead>
            {foreach $CROP_STATISTICS as $CROP_STATISTIC_FIELD}
                <tr>
                    <td>{$CROP_STATISTIC_FIELD['Type of Crop']}</td>
                    <td>{$CROP_STATISTIC_FIELD['Qty']}</td>
                    {if $CROP_STATISTIC_FIELD['Unit'] eq 'GRAND TOTAL'}
                        <th class="blockHeader" style="text-align:center; color:#FFFFFF">Grand Total</th>
                    {else if $CROP_STATISTIC_FIELD['Unit'] neq 'GRAND TOTAL'}
                        <td>{$CROP_STATISTIC_FIELD['Unit']}</td>
                    {/if}
                    <td>{$CROP_STATISTIC_FIELD['Total (VAT Ex)']}</td>
                </tr>
            {/foreach}
        </table>
        <table class=" table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Operations Location</th>
                    <th>Type of Crop</th>
                    <th>Type of Service</th>
                    <th>Qty</th>
                    <th>Unit</th>
                    <th>Ave. Price (VAT Ex)</th>
                </tr>
            </thead>
            {foreach $OPERATIONS_TEAM_STATISTICS as $OPERATIONS_TEAM_STATISTIC_FIELD}
                <tr>
                    <td>{$OPERATIONS_TEAM_STATISTIC_FIELD['Operations Location']}</td>
                    <td>{$OPERATIONS_TEAM_STATISTIC_FIELD['Type of Crop']}</td>
                    <td>{$OPERATIONS_TEAM_STATISTIC_FIELD['Type of Service']}</td>
                    <td>{$OPERATIONS_TEAM_STATISTIC_FIELD['Qty']}</td>
                    <td>{$OPERATIONS_TEAM_STATISTIC_FIELD['Unit']}</td>
                    <td>{$OPERATIONS_TEAM_STATISTIC_FIELD['Ave. Price (VAT Ex)']}</td>
                </tr>
            {/foreach}
        </table>
    {else if $PRIMARY_MODULE eq 'SMIAccomplishment' && $TEMPLATE eq 'Weekly'}
        <table class=" table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Start Date</th>
                    <th>End Date</th>
                </tr>
            </thead>
            <tr>
                <td>{$FARMS_WEEKLY_REPORT_START_DATE}</td>
                <td>{$FARMS_WEEKLY_REPORT_END_DATE}</td>
            </tr>
        </table>
        <table class="table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Managed Farm Production</th>
                </tr>
            </thead>
        </table>
        <table class=" table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Farm Name</th>
                    <th>Boxes</th>
                    <th>Stem Weight</th>
                    <th>BSR</th>
                    <th>Waste (%)</th>
                </tr>
            </thead>
            {foreach $FARMS_WEEKLY_REPORT as $PRODUCTION}
                <tr>
                    {foreach $PRODUCTION as $columnLabel => $columnValue}
                        {if $columnLabel == 'farm name' && ($columnValue == 'TOTAL' || $columnValue == 'AVERAGE')}
                            <th class="blockHeader" style="text-align:center; color:#FFFFFF">{$columnValue}</th>
                        {else}
                            <td>{$columnValue}</td>
                        {/if}
                    {/foreach}
                </tr>
            {/foreach}
        </table>
        <table class=" table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Start Date</th>
                    <th>End Date</th>
                </tr>
            </thead>
            <tr>
                <td>{$GROWERS_WEEKLY_REPORT_START_DATE}</td>
                <td>{$GROWERS_WEEKLY_REPORT_END_DATE}</td>
            </tr>
        </table>
        <table class="table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Growers Farm Production</th>
                </tr>
            </thead>
        </table>
        <table class="table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Farm Name</th>
                    <th>Boxes</th>
                    <th>Stem Weight</th>
                    <th>BSR</th>
                    <th>Waste (%)</th>
                </tr>
            </thead>
            {foreach $GROWERS_WEEKLY_REPORT as $PRODUCTION}
                <tr>
                    {foreach $PRODUCTION as $columnLabel => $columnValue}
                        {if $columnLabel == 'farm name' && ($columnValue == 'TOTAL' || $columnValue == 'AVERAGE')}
                            <th class="blockHeader" style="text-align:center; color:#FFFFFF">{$columnValue}</th>
                        {else}
                            <td>{$columnValue}</td>
                        {/if}
                    {/foreach}
                </tr>
            {/foreach}
        </table>
    {else if $PRIMARY_MODULE eq 'FleetPORequest' && $TEMPLATE eq 'Weekly'}
        <table class=" table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Start Date</th>
                    <th>End Date</th>
                </tr>
            </thead>
            <tr>
                <td>{$FUEL_VEHICLE_WEEKLY_REPORT_START_DATE}</td>
                <td>{$FUEL_VEHICLE_WEEKLY_REPORT_END_DATE}</td>
            </tr>
        </table>
        <table class="table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Fuel Vehicles Weekly Report</th>
                </tr>
            </thead>
        </table>
        <table class=" table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Vehicle Name</th>
                    <th>Plate No</th>
                    <th>Total Quantity (Liters)</th>
                    <th>Total Amount</th>
                    <th>Number of Times Fueled</th>
                </tr>
            </thead>
            {foreach $FUEL_VEHICLE_WEEKLY_REPORT as $VEHICLE}
                <tr>
                    {foreach $VEHICLE as $columnLabel => $columnValue}
                        {if $columnValue == 'OVERALL'}
                            <th class="blockHeader" style="text-align:center; color:#FFFFFF">{$columnValue}</th>
                        {else}
                            <td>{$columnValue}</td>
                        {/if}
                    {/foreach}
                </tr>
            {/foreach}
        </table>
        <table class=" table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Start Date</th>
                    <th>End Date</th>
                </tr>
            </thead>
            <tr>
                <td>{$FUEL_STATION_WEEKLY_REPORT_START_DATE}</td>
                <td>{$FUEL_STATION_WEEKLY_REPORT_END_DATE}</td>
            </tr>
        </table>
        <table class="table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Fuel Stations Weekly Report</th>
                </tr>
            </thead>
        </table>
        <table class=" table-bordered table-condensed marginBottom10px" width="100%">
            <thead>
                <tr class="blockHeader">
                    <th>Fuel Station</th>
                    <th>Total Quantity (Liters)</th>
                    <th>Total Amount</th>
                    <th>Number of Vehicles Fueled</th>
                </tr>
            </thead>
            {foreach $FUEL_STATION_WEEKLY_REPORT as $STATION}
                <tr>
                    {foreach $STATION as $columnLabel => $columnValue}
                        {if $columnValue == 'OVERALL'}
                            <th class="blockHeader" style="text-align:center; color:#FFFFFF">{$columnValue}</th>
                        {else}
                            <td>{$columnValue}</td>
                        {/if}
                    {/foreach}
                </tr>
            {/foreach}
        </table>
    {else}
        <div class="contents-topscroll">
            <div class="topscroll-div">
                {if !empty($CALCULATION_FIELDS)}
                    <table class=" table-bordered table-condensed marginBottom10px" width="100%">
                        <thead>
                            <tr class="blockHeader">
                                <th>{vtranslate('LBL_FIELD_NAMES',$MODULE)}</th>
                                <th>{vtranslate('LBL_SUM',$MODULE)}</th>
                                <th>{vtranslate('LBL_AVG',$MODULE)}</th>
                                <th>{vtranslate('LBL_MIN',$MODULE)}</th>
                                <th>{vtranslate('LBL_MAX',$MODULE)}</th>
                            </tr>
                        </thead>
                        {assign var=ESCAPE_CHAR value=array('_SUM','_AVG','_MIN','_MAX')}
                        {foreach from=$CALCULATION_FIELDS item=CALCULATION_FIELD key=index}
                            <tr>
                                {assign var=CALCULATION_FIELD_KEYS value=array_keys($CALCULATION_FIELD)}
                                {assign var=CALCULATION_FIELD_KEYS value=$CALCULATION_FIELD_KEYS|replace:$ESCAPE_CHAR:''}
                                {assign var=FIELD_IMPLODE value=explode('_',$CALCULATION_FIELD_KEYS['0'])}
                                {assign var=MODULE_NAME value=$FIELD_IMPLODE['0']}
                                {assign var=FIELD_LABEL value=" "|implode:$FIELD_IMPLODE}
                                {assign var=FIELD_LABEL value=str_replace($MODULE_NAME, '', $FIELD_LABEL)}
                                <td>{vtranslate($MODULE_NAME,$MODULE_NAME)} {vtranslate(trim($FIELD_LABEL), $MODULE_NAME)}</td>
                                {foreach from=$CALCULATION_FIELD item=CALCULATION_VALUE}
                                    <td width="15%">{$CALCULATION_VALUE}</td>
                                {/foreach}
                            </tr>
                        {/foreach}
                    </table>
                    {if $REPORT_MODEL->isInventoryModuleSelected()}
                        <div class="alert alert-info">
                            {assign var=BASE_CURRENCY_INFO value=Vtiger_Util_Helper::getUserCurrencyInfo()}
                            <i class="fa fa-info-circle"></i>&nbsp;&nbsp;
                            {vtranslate('LBL_CALCULATION_CONVERSION_MESSAGE', $MODULE)} - {$BASE_CURRENCY_INFO['currency_name']} ({$BASE_CURRENCY_INFO['currency_code']})
                        </div>
                    {/if}
                {/if}
            </div>
        </div>
    {/if}
    {if $PRIMARY_MODULE eq 'SprayingReports' && $TEMPLATE eq 'Crop'}
    {else if $PRIMARY_MODULE eq 'SMIAccomplishment' && $TEMPLATE eq 'Weekly'}
    {else if $PRIMARY_MODULE eq 'FleetPORequest' && $TEMPLATE eq 'Weekly'}
    {else}
        <div id="reportDetails" class="contents-bottomscroll">
            <div class="bottomscroll-div">
                <input type="hidden" id="updatedCount" value="{$NEW_COUNT}" />
                {if $DATA neq ''}
                    {assign var=HEADERS value=$DATA[0]}
                    <table class="table table-bordered">
                        <thead>
                            <tr class="blockHeader">
                                {foreach from=$HEADERS item=HEADER key=NAME}
                                    <th nowrap>{$NAME}</th>
                                {/foreach}
                            </tr>
                        </thead>
                        {assign var=REPORTRUN value=$REPORT_RUN_INSTANCE}
                        {assign var=GROUPBYFIELDS value=array_keys($REPORTRUN->getGroupingList($RECORD_ID))}
                        {assign var=GROUPBYFIELDSCOUNT value=php7_count($GROUPBYFIELDS)}
                        {if $GROUPBYFIELDSCOUNT > 0}
                            {assign var=FIELDNAMES value=array()}
                            {for $i=0 to $GROUPBYFIELDSCOUNT-1}
                                {assign var=FIELD value=explode(':',$GROUPBYFIELDS[$i])}
                                {assign var=FIELD_EXPLODE value=explode('_',$FIELD[2])}
                                {for $j=1 to php7_count($FIELD_EXPLODE)-1}
                                    {$FIELDNAMES.$i = $FIELDNAMES.$i|cat:$FIELD_EXPLODE[$j]|cat:" "}
                                {/for}
                            {/for}

                            {if $GROUPBYFIELDSCOUNT eq 1}
                                {assign var=FIRST_FIELD value=vtranslate(trim($FIELDNAMES[0]), $MODULE)}
                            {else if $GROUPBYFIELDSCOUNT eq 2}    
                                {assign var=FIRST_FIELD value=vtranslate(trim($FIELDNAMES[0]),$MODULE)}
                                {assign var=SECOND_FIELD value=vtranslate(trim($FIELDNAMES[1]),$MODULE)}
                            {else if $GROUPBYFIELDSCOUNT eq 3}    
                                {assign var=FIRST_FIELD value=vtranslate(trim($FIELDNAMES[0]),$MODULE)}
                                {assign var=SECOND_FIELD value=vtranslate(trim($FIELDNAMES[1]),$MODULE)}
                                {assign var=THIRD_FIELD value=vtranslate(trim($FIELDNAMES[2]),$MODULE)}
                            {/if}    

                            {assign var=FIRST_VALUE value=" "}
                            {assign var=SECOND_VALUE value=" "}
                            {assign var=THIRD_VALUE value=" "}
                            {foreach from=$DATA item=VALUES}
                                <tr>
                                    {foreach from=$VALUES item=VALUE key=NAME}
                                        <td>{$VALUE}</td>
                                        {if $NAME eq $FIRST_FIELD || $NAME|strstr:$FIRST_FIELD}
                                            {$FIRST_VALUE = $VALUE}
                                        {else if $NAME eq $SECOND_FIELD || $NAME|strstr:$SECOND_FIELD}
                                            {$SECOND_VALUE = $VALUE}
                                        {else if $NAME eq $THIRD_FIELD || $NAME|strstr:$THIRD_FIELD}
                                            {$THIRD_VALUE = $VALUE}
                                        {/if}    
                                    {/foreach}
                                </tr>
                            {/foreach}
                        {else}    
                            {foreach from=$DATA item=VALUES}
                                <tr>
                                    {foreach from=$VALUES item=VALUE key=NAME}
                                        <td>{$VALUE}</td>
                                    {/foreach}
                                </tr>
                            {/foreach}
                        {/if}
                    </table>
                    {if $LIMIT_EXCEEDED}
                        <center>{vtranslate('LBL_LIMIT_EXCEEDED',$MODULE)} <span class="pull-right"><a href="#top" >{vtranslate('LBL_TOP',$MODULE)}</a></span></center>
                            {/if}
                        {else}
                    <div style="text-align: center; border: 1px solid #DDD; padding: 20px; font-size: 15px;">{vtranslate('LBL_NO_DATA_AVAILABLE',$MODULE)}</div>
                {/if}
            </div>
        </div>
    {/if}
    <br>
{/strip}

