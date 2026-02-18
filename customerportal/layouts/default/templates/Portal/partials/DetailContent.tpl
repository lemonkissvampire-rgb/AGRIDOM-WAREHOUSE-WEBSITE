{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.2
* ("License.txt"); You may not use this file except in compliance with the License
* The Original Code is: Vtiger CRM Open Source
* The Initial Developer of the Original Code is Vtiger.
* Portions created by Vtiger are Copyright (C) Vtiger.
* All Rights Reserved.
************************************************************************************}

{literal}
    <div ng-class="{'col-lg-5 col-md-5 col-sm-12 col-xs-12 leftEditContent':splitContentView, 'col-lg-12 col-md-12 col-sm-12 col-xs-12 leftEditContent nosplit':!splitContentView}">
        <div class="container-fluid">
            <div class="row">
                <div class="row detailRow" ng-repeat="header in headers">
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <label class="fieldLabel" translate="{{header}}"> {{header}} </label>
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12" ng-if="header=='Date'">
                        <span style="white-space: pre-line;" class="value detail-break">{{record[header] | limitTo: 10}}</span>
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12" ng-if="header!='Date'">
                        <span style="white-space: pre-line;" class="value detail-break">{{record[header]}}</span>
                    </div>
                </div>
                <div class="row detailRow" ng-if="module=='Invoice' || module=='Quotes'">
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <label class="fieldLabel"> Details </label>
                    </div>
                </div>
                <div class="row detailRow col-lg-12 col-md-12 col-sm-12 col-xs-8" ng-if="module=='Invoice' || module=='Quotes'">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <table>
                            <tr>
                                <th style="text-align: center; width: 200px; height: 50px; border: 1px solid black;">Item Name</th>
                                <th style="text-align: center; width: 200px; height: 50px; border: 1px solid black;">Quantity</th>
                                <th style="text-align: center; width: 200px; height: 50px; border: 1px solid black;">Unit Cost</th>
                                <th style="text-align: center; width: 200px; height: 50px; border: 1px solid black;">Total</th>
                            </tr>
                            <tr ng-repeat="product in products">
                                <td style="text-align: center; width: 200px; height: 50px; border: 1px solid black;" ng-repeat="(fieldname, value) in product" ng-if="fieldname=='productName' || fieldname=='productQuantity'">{{value}}</td>
                                <td style="text-align: center; width: 200px; height: 50px; border: 1px solid black;" ng-repeat="(fieldname, value) in product" ng-if="fieldname=='productTotal' || fieldname=='productSellingPrice'">{{value | currency:'₱'}}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <th style="text-align: center; width: 200px; height: 50px; border: 1px solid black;">Grand Total</th>
                                <td style="text-align: center; width: 200px; height: 50px; border: 1px solid black;">{{grandTotal | currency:'₱'}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="row detailRow" ng-if="module == 'Documents'">
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <label ng-if="module=='Documents'" class="fieldLabel" translate="Attachments">Attachments</label>
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12" ng-if="documentExists">

                        <button class="btn btn-primary" ng-click="downloadFile(module,id,parentId)" title="Download {{record[header]}}">Download</button>

                    </div>
                </div>
            </div>
        </div>
    </div>
{/literal}