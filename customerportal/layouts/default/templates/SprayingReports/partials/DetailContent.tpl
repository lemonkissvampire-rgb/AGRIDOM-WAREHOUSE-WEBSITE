{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.2
* ("License.txt"); You may not use this file except in compliance with the License
* The Original Code is: Vtiger CRM Open Source
* The Initial Developer of the Original Code is Vtiger.
* Portions created by Vtiger are Copyright (C) Vtiger.
* All Rights Reserved.
************************************************************************************}

{literal}
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="container-fluid">
            <div class="row detailRow hidden-sm hidden-xs" ng-repeat="pair in recordData" style="margin-right: 15px; margin-left: 15px; margin-top: 5px; margin-bottom: 0px">
                <div class="col-lg-3 col-md-3 col-sm-4 col-xs-4">
                    <label class="fieldLabel">{{pair[0].label}}</label>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-4 col-xs-4">
                    <span class="value detail-break">{{pair[0].value}}</span>
                </div>

                <div class="col-lg-3 col-md-3 col-sm-4 col-xs-4" ng-if="pair[1]">
                    <label class="fieldLabel">{{pair[1].label}}</label>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-4 col-xs-4" ng-if="pair[1]">
                    <span class="value detail-break">{{pair[1].value}}</span>
                </div>
            </div>
            <div class="hidden-lg hidden-md col-sm-12 col-xs-12" ng-repeat="pair in recordData" style="margin-right: 15px; margin-left: 15px; margin-top: 5px; margin-bottom: 0px">
                <div class="row detailRow" >
                    <div class="col-sm-4 col-xs-4">
                        <label class="fieldLabel">{{pair[0].label}}</label>
                    </div>
                    <div class="col-sm-4 col-xs-4">
                        <span class="value detail-break">{{pair[0].value}}</span>
                    </div>
                </div>

                <div class="row detailRow" >
                    <div class="col-sm-4 col-xs-4" ng-if="pair[1]">
                        <label class="fieldLabel">{{pair[1].label}}</label>
                    </div>
                    <div class="col-sm-4 col-xs-4" ng-if="pair[1]">
                        <span class="value detail-break">{{pair[1].value}}</span>
                    </div>
                </div>
            </div>
            <div class="row" style="margin-right: 15px; margin-left: 15px; margin-top: 25px; margin-bottom: 0px">
                <div class="detailRow">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-left:20px">
                        <label class="fieldLabel"> List of Aircrafts </label>
                    </div>
                </div>
                <div>
                    <div class="col-lg-12 col-md-12 col-sm-8 col-xs-8" style="overflow-x: auto;">
                        <table>
                            <tr>
                                <th style="text-align: center; width: 300px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Aircraft Type
                                </th>
                                <th style="text-align: center; width: 300px; height: 50px; border: 1px solid black; padding: 10px;">
                                    RPU Number
                                </th>
                                <th style="text-align: center; width: 300px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Total Area Treated
                                </th>
                            </tr>
                            <tr ng-repeat="sprayReportAircraft in sprayReportAircrafts">
                                <td style="text-align: center; width: 300px; height: 50px; border: 1px solid black; padding: 10px;">
                                    {{sprayReportAircraft['aircraft_type']}}
                                </td>
                                <td style="text-align: center; width: 300px; height: 50px; border: 1px solid black; padding: 10px;">
                                    {{sprayReportAircraft['rpu_no']}}
                                </td>
                                <td style="text-align: center; width: 300px; height: 50px; border: 1px solid black; padding: 10px;">
                                    {{sprayReportAircraft['total_area_treated']}}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row" style="margin-right: 15px; margin-left: 15px; margin-top: 25px; margin-bottom: 0px">
                <div class="detailRow">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-left:20px">
                        <label class="fieldLabel"> List of Chemicals </label>
                    </div>
                </div>
                <div>
                    <div class="col-lg-12 col-md-12 col-sm-8 col-xs-8" style="overflow-x: auto;">
                        <table>
                            <tr>
                                <th style="text-align: center; width: 300px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Chemical Name
                                </th>
                                <th style="text-align: center; width: 300px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Rate per Hectare
                                </th>
                                <th style="text-align: center; width: 300px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Quantity
                                </th>
                            </tr>
                            <tr ng-repeat="sprayReportChemical in sprayReportChemicals">
                                <td style="text-align: center; width: 300px; height: 50px; border: 1px solid black; padding: 10px;">
                                    {{sprayReportChemical['name']}}
                                </td>
                                <td style="text-align: center; width: 300px; height: 50px; border: 1px solid black; padding: 10px;">
                                    {{sprayReportChemical['rate_per_hectare']}}
                                </td>
                                <td style="text-align: center; width: 300px; height: 50px; border: 1px solid black; padding: 10px;">
                                    {{sprayReportChemical['quantity']}}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row" style="margin-right: 15px; margin-left: 15px; margin-top: 30px; margin-bottom: 0px">
                <div class="detailRow">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-left:20px">
                        <label class="fieldLabel"> Spray Report Table </label>
                    </div>
                </div>
                <div>
                    <div class="col-lg-12 col-md-12 col-sm-8 col-xs-8" style="overflow-x: auto;">
                        <table>
                            <tr>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Load No
                                </th>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Loading Time
                                </th>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Take-Off Time
                                </th>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Landing Time
                                </th>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Flying Time
                                </th>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Operation Time
                                </th>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Actual Sprayed (Running Total-Has)
                                </th>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Total Volume Loaded
                                </th>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Actual Volume Sprayed per Load
                                </th>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Battery No
                                </th>
                            </tr>
                            <tr ng-repeat="sprayReportTable in sprayReportTables">
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px; color:#555;">
                                    <b style="font-weight:600; color:#444;">{{sprayReportTable['load_no']}}</b>
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    {{sprayReportTable['loading_time']}}
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    {{sprayReportTable['take_off_time']}}
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    {{sprayReportTable['landing_time']}}
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    {{sprayReportTable['flying_time']}}
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    {{sprayReportTable['operation_time']}}
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    {{sprayReportTable['actual_sprayed']}}
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    {{sprayReportTable['total_volume_loaded']}}
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    {{sprayReportTable['actual_volume_sprayed_per_load']}}
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    {{sprayReportTable['battery_no']}}
                                </td>
                            </tr>
                            <tr ng-repeat="sprayReportTablesTotal in sprayReportTablesTotals">
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px; color:#555;">
                                    <b style="font-weight:600; color:#444;">TOTAL</b>
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    <b style="font-weight:600; color:#444;">{{sprayReportTablesTotal['loading_time_total']}}</b>
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    <b style="font-weight:600; color:#444;">{{sprayReportTablesTotal['flying_time_total']}}</b>
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    <b style="font-weight:600; color:#444;">{{sprayReportTablesTotal['operation_time_total']}}</b>
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    <b style="font-weight:600; color:#444;">{{sprayReportTablesTotal['actual_sprayed_total']}}</b>
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    <b style="font-weight:600; color:#444;">{{sprayReportTablesTotal['total_volume_loaded_total']}}</b>
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    <b style="font-weight:600; color:#444;">{{sprayReportTablesTotal['actual_volume_sprayed_per_load_total']}}</b>
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                </div>
            </div>
        </div>
    </div>
{/literal}