<?php
/* Smarty version 3.1.39, created on 2025-12-19 04:24:06
  from 'C:\xampp\htdocs\customerportal\layouts\default\templates\HelpDesk\partials\IndexContentBefore.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6944c5564a9aa4_80875674',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '696bc30867677981386c6b64f5be4d4e42563dff' => 
    array (
      0 => 'C:\\xampp\\htdocs\\customerportal\\layouts\\default\\templates\\HelpDesk\\partials\\IndexContentBefore.tpl',
      1 => 1766114644,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6944c5564a9aa4_80875674 (Smarty_Internal_Template $_smarty_tpl) {
?>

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

<?php }
}
