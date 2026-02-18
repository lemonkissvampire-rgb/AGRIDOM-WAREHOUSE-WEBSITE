<?php
/* Smarty version 3.1.39, created on 2023-09-22 04:14:22
  from '/home/agridomc/public_html/customerportal/layouts/default/templates/HelpDesk/partials/IndexContentBefore.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_650d149e784ee8_09366799',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '34dedf5f2a5239a0894a737ebd5c52a9bd062b9d' => 
    array (
      0 => '/home/agridomc/public_html/customerportal/layouts/default/templates/HelpDesk/partials/IndexContentBefore.tpl',
      1 => 1692946924,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_650d149e784ee8_09366799 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="navigation-controls-row ModuleHeaderContainer">
<div ng-if="checkRecordsVisibility(filterPermissions)" class="panel-title col-md-12 module-title">{{ptitle}}
</div>
</div>
    <div class="row portal-controls-row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div ng-if="!checkRecordsVisibility(filterPermissions)" class="panel-title col-md-12 module-title">{{ptitle}}</div>
            <div class="btn-group btn-group-justified" ng-if="checkRecordsVisibility(filterPermissions)" ng-hide="true">
                <div class="btn-group">
                    <button type="button" translate="Mine"
                            ng-class="{'btn btn-default btn-primary':searchQ.onlymine, 'btn btn-default':!searchQ.onlymine}" ng-click="searchQ.onlymine=true">Mine</button>
                </div>
                <div class="btn-group">
                    <button type="button" translate="All"
                            ng-class="{'btn btn-default btn-primary':!searchQ.onlymine, 'btn btn-default':searchQ.onlymine}" ng-click="searchQ.onlymine=false">All</button>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-xs-1"> 
        </div>
        <div class="col-lg-2 hidden-xs">
            <div class="btn-group addbtnContainer" ng-if="isCreatable">
                <button type="button" translate= "New Ticket" class="btn btn-primary" ng-click="create()"></button>
            </div>
        </div>
        <div class="btn-group addbtnContainer row hidden-lg col-xs-1" ng-if="isCreatable" style="margin: -30px 0px 20px 20px;">
            <button type="button" translate= "New Ticket" class="btn btn-primary" ng-click="create()"></button>
        </div>
        <div class="col-lg-3 hidden-xs">
            <div class="row" ng-if="activateStatus">
                <hp-selectric items="ticketStatus" ng-model="searchQ.ticketstatus"></hp-selectric>
            </div>
        </div>
        <div class="row hidden-lg col-xs-8" ng-if="activateStatus" style="margin: 0px 0px 20px 80px;">
            <hp-selectric items="ticketStatus" ng-model="searchQ.ticketstatus"></hp-selectric>
        </div>
        <div class="col-xs-6 hidden-lg"><br></div>
        <div class="col-xs-6 hidden-lg"></div>
        <div class="col-lg-3 col-xs-6 pagination-holder">
            <div class="pull-right">
                <div class="text-center">
                    <pagination
                        total-items="totalPages" max-size="3" ng-model="currentPage" ng-change="pageChanged(currentPage)" boundary-links="true">
                    </pagination>
                </div>
            </div>
        </div>
    </div>
    <!-- <div class="table-header" ng-show="pageInitialized"><h4>Tickets {{searchQ.type}</h4></div> -->
      <input name="visited" type="hidden" ng-init="beforeRefresh='0'" ng-model="beforeRefresh">

<?php }
}
