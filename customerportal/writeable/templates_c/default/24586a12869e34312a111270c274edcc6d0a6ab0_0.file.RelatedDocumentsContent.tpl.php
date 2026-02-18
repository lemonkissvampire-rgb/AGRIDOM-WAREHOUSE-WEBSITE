<?php
/* Smarty version 3.1.39, created on 2025-10-14 04:42:16
  from 'C:\xampp\htdocs\customerportal\layouts\default\templates\Documents\partials\RelatedDocumentsContent.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_68edb8880a3544_26143461',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '24586a12869e34312a111270c274edcc6d0a6ab0' => 
    array (
      0 => 'C:\\xampp\\htdocs\\customerportal\\layouts\\default\\templates\\Documents\\partials\\RelatedDocumentsContent.tpl',
      1 => 1760409734,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68edb8880a3544_26143461 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="cp-table-container col-lg-12 col-md-12 col-sm-8 col-xs-8" ng-if="documentsrecords.length > 0">
    <div class="table-responsive">
        <table class="table table-hover table-condensed table-detailed dataTable no-footer">
            <thead>
                <tr class="listViewHeaders">

                    <th ng-hide="documentsheader=='id' || documentsheader=='Assigned To' || documentsheader=='File Name'" ng-repeat="documentsheader in documentsheaders" nowrap="" class="medium">
                        <a href="javascript:void(0);" class="listViewHeaderValues" translate="{{documentsheader}}">{{documentsheader}}</a>
                    </th>
                    <th ng-hide="header=='id'" class="medium">
                        <a class="listViewHeaderValues">{{'Actions'|translate}}</a>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr class="listViewEntries" ng-repeat="documentrecord in documentsrecords">

                    <td ng-hide="documentsheader=='id' || documentsheader=='Assigned To' || documentsheader=='File Name'" ng-repeat="documentsheader in documentsheaders" class="listViewEntryValue medium" ng-click="ChangeLocation('Documents',documentrecord.id)">
            <ng-switch on="documentrecord[documentsheader].type">
                <a ng-href="index.php?module=Documents&view=Detail&id={{documentrecord.id}}"></a>
                <span ng-switch-default>{{documentrecord[documentsheader]}}</span>
            </ng-switch>
            </td>
            <td ng-hide="documentsheader=='id'" class="listViewEntryValue medium" nowrap="" style='cursor: pointer;'>
                <span ng-if="documentrecord.documentExists" class="btn btn-primary" ng-click="downloadFile('Documents',documentrecord.id,id)">{{'Download'|translate}}</span>
            </td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
<a ng-if="!documentsLoaded && (documentsrecords.length > 0)" ng-click="loadDocumentsPage(documentsPageNo)">{{'more'|translate}}...</a>
<p ng-if="!(documentsrecords.length > 0)" class="text-muted">&nbsp;&nbsp; No Documents</p>

<?php }
}
