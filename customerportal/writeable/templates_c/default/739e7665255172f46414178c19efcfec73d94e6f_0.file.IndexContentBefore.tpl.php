<?php
/* Smarty version 3.1.39, created on 2025-12-19 03:57:12
  from 'C:\xampp\htdocs\customerportal\layouts\default\templates\Invoice\partials\IndexContentBefore.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6944bf08f22c04_46913924',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '739e7665255172f46414178c19efcfec73d94e6f' => 
    array (
      0 => 'C:\\xampp\\htdocs\\customerportal\\layouts\\default\\templates\\Invoice\\partials\\IndexContentBefore.tpl',
      1 => 1766113027,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6944bf08f22c04_46913924 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="navigation-controls-row ModuleHeaderContainer">
    <div class="panel-title col-md-12 module-title">{{ptitle}}
</div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12">&nbsp;</div>
        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <b><span class="text-primary" style="color:red;">Total Repair & Maintenance Cost: </span><u>{{ filteredRecordsTotal | currency:'₱'}}</u></b>
        </div>
        <div class="hidden-lg hidden-md col-sm-12 col-xs-12">&nbsp;</div>
        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
            <input type="text" class="form-control" ng-model="searchKeyword" placeholder="Type to Filter..." style="width:225px"/>
        </div>
        <div class="hidden-lg hidden-md col-sm-12 col-xs-12">&nbsp;</div>
        <div class="col-lg-1 col-md-1 col-sm-12 col-xs-12">
            <button class="btn btn-primary" ng-csv="exportRecords(module)" csv-header="csvHeaders" add-bom="true" filename="{{filename}}.csv">Export List</button>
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
        <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">&nbsp;</div>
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
        <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
            <button class="btn btn-success" ng-click="loadRecords(0)">Search</button>
        </div>
    </div>
</div>

<?php }
}
