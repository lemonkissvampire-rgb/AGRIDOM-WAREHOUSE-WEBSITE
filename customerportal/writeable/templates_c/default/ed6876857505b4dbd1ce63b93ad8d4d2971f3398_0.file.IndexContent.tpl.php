<?php
/* Smarty version 3.1.39, created on 2025-10-13 07:00:32
  from 'C:\xampp\htdocs\customerportal\layouts\default\templates\Portal\partials\IndexContent.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_68ec8770138932_28099673',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ed6876857505b4dbd1ce63b93ad8d4d2971f3398' => 
    array (
      0 => 'C:\\xampp\\htdocs\\customerportal\\layouts\\default\\templates\\Portal\\partials\\IndexContent.tpl',
      1 => 1760000528,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68ec8770138932_28099673 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="cp-table-container" ng-hide="!pageInitialized || records.length" style="padding: 5px;">
  <div class="alert alert-warning" style="margin: 2px 0;" ng-show="pageInitialized">
    {{'No records found.'|translate}}
  </div>
</div>
<div class="cp-table-container" ng-show="records">
  <div class="row">
    <div class="col-lg-12 col-md-12 col-xs-12 col-sm-12">
      <div class="panel panel-transparent">
        <div class="panel-table-body">
          <div class="table-responsive">
            <div class="dataTables_wrapper form-inline no-footer">
              <table class="table table-hover table-condensed table-detailed dataTable no-footer col-lg-12 col-md-12 col-xs-12 col-sm-12" id="detailedTable" role="grid">
                <thead>
                  <thead>
                    <tr class="listViewHeaders">
                      <th ng-repeat="header in headers|limitTo:10" ng-hide="header=='id'" rowspan="1" colspan="1" ng-if="header!='Billing Address' && header!='Organization Name'">
                        <a href="javascript:void(0);"  class="listViewHeaderValues" ng-click="setSortOrder(header)" data-nextsortorderval="ASC" data-columnname="{{header}}">{{header}}&nbsp;</a>           
                        <span class="text-primary" ng-class="{'glyphicon glyphicon-chevron-down':header==OrderBy && !reverse,'glyphicon glyphicon-chevron-up':header==OrderBy && reverse}"></span>
                      </th>
                      <th ng-if="module == 'Documents'" rowspan="1" colspan="1">
                        <a ng-if="module == 'Documents'" href="javascript:void(0);" translate="Actions" class="listViewHeaderValues" ng-click="sortOrder(Subject)" data-nextsortorderval="ASC" data-columnname="{{header}}">Actions</a>
                      </th>
                    </tr>
                  </thead>
                </thead>
                <tbody>
                  <tr class="listViewEntries" ng-if="module=='Invoice' || module=='Quotes'" ng-repeat="record in getPaginatedRecords() | filter: searchKeyword" total-items="totalPages" current-page="currentPage">
                    <td ng-repeat="header in headers|limitTo:10" ng-hide="header=='id'" class="v-align-middle medium" nowrap = " " ng-click="ChangeLocation(record)" ng-if="header!='Billing Address' && header!='Organization Name'">
                        <ng-switch on="record[header].type" ng-if="header!='Grand Total' && header!='Date'">
                            <a ng-href="index.php?module={{module}}&view=Detail&id={{record.id}} "></a>
                            <span title="{{record[header]}}" ng-switch-default>{{record[header]|limitTo:25}}{{record[header].length > 25 ? '...' :''}}</span>
                        </ng-switch>
                        <ng-switch on="record[header].type" ng-if="header=='Date'">
                            <a ng-href="index.php?module={{module}}&view=Detail&id={{record.id}} "></a>
                            <span title="{{record[header]}}" ng-switch-default>{{record[header] | limitTo: 10}}</span>
                        </ng-switch>
                        <ng-switch on="record[header].type" ng-if="header=='Grand Total'">
                            <a ng-href="index.php?module={{module}}&view=Detail&id={{record.id}} "></a>
                            <span title="{{record[header]}}" ng-switch-default>{{record[header] | currency:'₱'}}</span>
                        </ng-switch>
                        </td>
                    <td ng-if="module=='Documents'">
                        <button ng-if=" module='Documents' && record.Type!=='' && record.documentExists " ng-click="downloadFile(record.id) "class="btn btn-primary ">{{'Download'|translate}}</button>
                    </td>
                  </tr>
                  <tr class="listViewEntries" ng-if="module=='HelpDesk'" ng-repeat="record in records" total-items="totalPages" current-page="currentPage">
                    <td ng-repeat="header in headers|limitTo:10" ng-hide="header=='id'" class="v-align-middle medium" nowrap = " " ng-click="ChangeLocation(record)" ng-if="header!='Billing Address' && header!='Organization Name'">
                        <ng-switch on="record[header].type" ng-if="header!='Grand Total' && header!='Date'">
                            <a ng-href="index.php?module={{module}}&view=Detail&id={{record.id}} "></a>
                            <span title="{{record[header]}}" ng-switch-default>{{record[header]|limitTo:22}}{{record[header].length > 22 ? '...' :''}}</span>
                        </ng-switch>
                        <ng-switch on="record[header].type" ng-if="header=='Date'">
                            <a ng-href="index.php?module={{module}}&view=Detail&id={{record.id}} "></a>
                            <span title="{{record[header]}}" ng-switch-default>{{record[header] | limitTo: 10}}</span>
                        </ng-switch>
                        <ng-switch on="record[header].type" ng-if="header=='Grand Total'">
                            <a ng-href="index.php?module={{module}}&view=Detail&id={{record.id}} "></a>
                            <span title="{{record[header]}}" ng-switch-default>{{record[header] | currency:'₱'}}</span>
                        </ng-switch>
                        </td>
                    <td ng-if="module=='Documents'">
                        <button ng-if=" module='Documents' && record.Type!=='' && record.documentExists " ng-click="downloadFile(record.id) "class="btn btn-primary ">{{'Download'|translate}}</button>
                    </td>
                  </tr>
                  <tr class="listViewEntries" ng-if="module=='Assets'" ng-repeat="record in getPaginatedRecords() | filter: searchKeyword" total-items="totalPages" current-page="currentPage">
                    <td ng-repeat="header in headers|limitTo:10" ng-hide="header=='id'" class="v-align-middle medium" nowrap = " ">
                        <ng-switch on="record[header].type">
                            <span title="{{record[header]}}" ng-switch-default>{{record[header]|limitTo:25}}{{record[header].length > 25 ? '...' :''}}</span>
                        </ng-switch>
                    </td>
                  </tr>
                  </tbody>
                  </table></div>
                    </div>
                </div>
            </div>
        </div></div>
</div>

<?php }
}
