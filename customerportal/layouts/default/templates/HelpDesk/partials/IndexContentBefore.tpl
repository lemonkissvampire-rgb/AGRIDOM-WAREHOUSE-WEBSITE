{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.2
* ("License.txt"); You may not use this file except in compliance with the License
* The Original Code is: Vtiger CRM Open Source
* The Initial Developer of the Original Code is Vtiger.
* Portions created by Vtiger are Copyright (C) Vtiger.
* All Rights Reserved.
************************************************************************************}

{literal}
<div class="navigation-controls-row ModuleHeaderContainer col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="panel-title module-title">Tickets</div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-1 col-md-1 hidden-sm hidden-xs">&nbsp;</div>
        <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
            <div class="addbtnContainer">
                <button class="btn btn-primary" ng-click="createTicket()">Create Ticket</button>
            </div>
        </div>
        <div class="hidden-lg hidden-md col-sm-12 col-xs-12">&nbsp;</div>
        <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
            <select class="form-control"
                    ng-model="selectKeyword"
                    ng-options="status for status in ticketStatuses" style="width:225px">
                <option value="">Select Status</option>
            </select>
        </div>
        <div class="hidden-lg hidden-md col-sm-12 col-xs-12">&nbsp;</div>
        <div class="col-lg-1 col-md-1 hidden-sm hidden-xs">&nbsp;</div>
        <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
            <input class="form-control" type="text" ng-model="searchKeyword" placeholder="Type to Filter..." style="width:225px"/>
        </div>
        <div class="hidden-lg hidden-md col-sm-12 col-xs-12">&nbsp;</div>
        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 pagination-holder">
            <div class="pull-right">
                <div class="text-center">
                    <pagination
                        total-items="totalPages" max-size="3" ng-model="currentPage" ng-change="pageChanged(currentPage)" boundary-links="true">
                    </pagination>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row col-lg-12 col-md-12 hidden-sm hidden-xs">&nbsp;</div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">&nbsp;</div>
        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <div class="input-group" style="width:230px">
                <input type="text"
                    class="form-control"
                    id="daterange"
                    placeholder="Select date range"/>

                <span class="input-group-addon">
                    <i class="fa fa-calendar"></i>
                </span>
            </div>
        </div>
        <div class="hidden-lg hidden-md col-sm-12 col-xs-12">&nbsp;</div>
        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <button class="btn btn-success" ng-click="loadRecords(0)">Search</button>
        </div>
    </div>
</div>
{/literal}
