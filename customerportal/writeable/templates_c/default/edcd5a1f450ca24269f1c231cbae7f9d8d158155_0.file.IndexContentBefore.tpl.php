<?php
/* Smarty version 3.1.39, created on 2023-09-22 02:41:06
  from '/home/agridomc/public_html/customerportal/layouts/default/templates/Portal/partials/IndexContentBefore.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_650cfec25a5b20_06477902',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'edcd5a1f450ca24269f1c231cbae7f9d8d158155' => 
    array (
      0 => '/home/agridomc/public_html/customerportal/layouts/default/templates/Portal/partials/IndexContentBefore.tpl',
      1 => 1692948185,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_650cfec25a5b20_06477902 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="navigation-controls-row ModuleHeaderContainer">
<div ng-if="checkRecordsVisibility(filterPermissions)" class="panel-title col-md-12 module-title">{{ptitle}}
</div>
</div>
    <div class="row portal-controls-row">
        <div class="col-lg-2 col-xs-12">
		<div ng-if="!checkRecordsVisibility(filterPermissions)" class="panel-title col-md-12 module-title">{{ptitle}}</div>
            <div class="btn-group btn-group-justified" ng-if="checkRecordsVisibility(filterPermissions)" ng-hide="true">
                <div class="btn-group">
                    <button type="button" translate="Mine"
                            ng-class="{'btn btn-default btn-primary':searchQ.onlymine, 'btn btn-default':!searchQ.onlymine}" ng-click="searchQ.onlymine=true"></button>
                </div>
                <div class="btn-group">
                    <button type="button" translate = "All"
                            ng-class="{'btn btn-default btn-primary':!searchQ.onlymine, 'btn btn-default':searchQ.onlymine}" ng-click="searchQ.onlymine=false"></button>
                </div>
            </div>         
        </div>
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="addbtnContainer" ng-if="isCreatable">
                <button class="btn btn-primary" ng-click="createRecord(module)">New {{ptitle}}</button>
            </div>
        </div>
        <div class="col-lg-1 col-xs-1">
          &nbsp;
        </div>
        <div class="col-lg-4 hidden-xs" ng-if="module=='Quotes' || module=='Assets'">
            <span class="text-primary"></span>
        </div>
        <div class="col-lg-4 hidden-xs" ng-if="module=='Invoice'">
            <b><span class="text-primary" style="color:red;">Total Repair & Maintenance Cost: </span><u>{{ filteredRecordsTotal | currency:'₱'}}</u></b>
        </div>
        <div class="row hidden-lg col-xs-7" ng-if="module=='Invoice'" style="margin: -30px 0px 14px 30px;">
            <b><span class="text-primary" style="color:red;">Total Repair & Maintenance Cost: </span><u>{{ filteredRecordsTotal | currency:'₱'}}</u></b>
        </div>
        <div class="col-lg-2 hidden-xs">
            <input type="text" ng-model="searchKeyword" placeholder="Type to Filter..." />
        </div>
        <div class="row hidden-lg col-xs-12" ng-style="getCustomStyles(module)">
            <input type="text" ng-model="searchKeyword" placeholder="Type to Filter..." />
        </div>
        <div class="col-lg-2 hidden-xs" ng-if="module!='Assets'">
          <button class="btn btn-primary" ng-csv="exportRecords(module)" csv-header="csvHeaders" add-bom="true" filename="{{filename}}.csv">Export List</button>
        </div>
        <div class="row hidden-lg col-xs-7" ng-if="module=='Invoice'" style="margin: 0px 0px 10px 140px;">
          <button class="btn btn-primary" ng-csv="exportRecords(module)" csv-header="csvHeaders" add-bom="true" filename="{{filename}}.csv">Export List</button>
        </div>
        <div class="row hidden-lg col-xs-7" ng-if="module=='Quotes'" style="margin: -10px 0px 10px 140px;">
          <button class="btn btn-primary" ng-csv="exportRecords(module)" csv-header="csvHeaders" add-bom="true" filename="{{filename}}.csv">Export List</button>
        </div>
        <div class="col-lg-2 hidden-xs pagination-holder" ng-hide="module=='Assets'">
            <div class="pull-right">
                <div class="text-center">
                    <pagination
                        total-items="totalPages" max-size="3" ng-model="currentPage" ng-change="pageChanged(currentPage)" boundary-links="true">
                    </pagination>
                </div>
            </div>
        </div>
        <div class="row hidden-lg col-xs-7 pagination-holder" ng-hide="module=='Assets'" style="margin: 0px 0px 0px 120px;">
            <div class="pull-right">
                <div class="text-center">
                    <pagination
                        total-items="totalPages" max-size="3" ng-model="currentPage" ng-change="pageChanged(currentPage)" boundary-links="true">
                    </pagination>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-xs-7 pagination-holder" ng-hide="module!='Assets'" style="margin: -10px 0px 0px 120px;">
            <div class="pull-right">
                <div class="text-center">
                    <pagination
                        total-items="totalPages" max-size="3" ng-model="currentPage" ng-change="pageChanged(currentPage)" boundary-links="true">
                    </pagination>
                </div>
            </div>
        </div>
    </div>

<?php }
}
