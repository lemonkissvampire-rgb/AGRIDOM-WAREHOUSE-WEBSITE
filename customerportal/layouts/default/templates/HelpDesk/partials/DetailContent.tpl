{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.2
* ("License.txt"); You may not use this file except in compliance with the License
* The Original Code is: Vtiger CRM Open Source
* The Initial Developer of the Original Code is Vtiger.
* Portions created by Vtiger are Copyright (C) Vtiger.
* All Rights Reserved.
************************************************************************************}

{literal}
    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 leftEditContent">
        <div class="container-fluid">
            <div class="row detailRow" ng-repeat="field in recordData">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="margin-left:20px">
                    <label class="fieldLabel"> {{field['label']}} </label>
                </div>
                <div class="col-lg-8 col-md-8 col-sm-5 col-xs-5">
                    <span style="white-space: pre-line;" class="value detail-break">{{field['value']}}</span>
                </div>
            </div>
        </div>
    </div>
{/literal}