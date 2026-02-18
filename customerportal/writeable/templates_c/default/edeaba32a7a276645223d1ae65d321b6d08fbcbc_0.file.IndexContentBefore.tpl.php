<?php
/* Smarty version 3.1.39, created on 2023-08-01 10:57:53
  from 'C:\xampp\htdocs\ssms\customerportal\layouts\default\templates\Portal\partials\IndexContentBefore.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_64c8c9119fa260_81012663',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'edeaba32a7a276645223d1ae65d321b6d08fbcbc' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ssms\\customerportal\\layouts\\default\\templates\\Portal\\partials\\IndexContentBefore.tpl',
      1 => 1690880271,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_64c8c9119fa260_81012663 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="navigation-controls-row">
<div ng-if="checkRecordsVisibility(filterPermissions)" class="panel-title col-md-12 module-title">{{ptitle}}
</div>
</div>
    <div class="row portal-controls-row">
        <div class="col-lg-2 col-md-2 col-sm-8 col-xs-8">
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
        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
          &nbsp;
        </div>
        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4" ng-if="module=='Quotes' || module=='Assets'">
            <span class="text-primary"></span>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4" ng-if="module=='Invoice'">
            <b><span class="text-primary" style="color:red;">Total Repair & Maintenance Cost: </span><u>{{ filteredRecordsTotal | currency:'₱'}}</u></b>
        </div>
        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
            <input type="text" ng-model="searchKeyword" placeholder="Type to Filter..." />
        </div>
        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2" ng-if="module!='Assets'">
          <button class="btn btn-primary" ng-csv="exportRecords(module)" csv-header="csvHeaders" add-bom="true" filename="{{filename}}.csv">Export List</button>
        </div>
        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2 pagination-holder">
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
