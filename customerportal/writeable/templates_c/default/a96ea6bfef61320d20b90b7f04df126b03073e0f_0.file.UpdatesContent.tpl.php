<?php
/* Smarty version 3.1.39, created on 2025-10-13 04:17:01
  from 'C:\xampp\htdocs\customerportal\layouts\default\templates\Invoice\partials\UpdatesContent.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_68ec611dd31730_49034313',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a96ea6bfef61320d20b90b7f04df126b03073e0f' => 
    array (
      0 => 'C:\\xampp\\htdocs\\customerportal\\layouts\\default\\templates\\Invoice\\partials\\UpdatesContent.tpl',
      1 => 1760321778,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68ec611dd31730_49034313 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="row">
	<div class="col-lg-10 col-md-10 col-sm-12 col-xs-12">
		<div ng-show="updates==''">
			<span class="value">No Updates Found.</span>
		</div>
		<div ng-repeat="update in updates" ng-repeat="(fieldname,value) in update">
			<p ng-if="value.updateStatus=='updated'">
				<span class="update-bullet" style="margin-left:50px">&nbsp;</span>
				<strong> {{fieldname}} </strong>
				<span class="value">
					<span ng-if="value.previous!==''">&nbsp;{{'changed from'|translate}}&nbsp;
						<strong class="break" style="white-space:pre-line;">{{value.previous}}&nbsp;</strong>
						<span ng-if="value.current!==''">&nbsp;{{'to'|translate}}&nbsp;</span>
					</span>
				</span>
				<span class="value">
					<span ng-if="value.previous =='' && value.current!==''">&nbsp;{{'changed to'|translate}}&nbsp;</span>
					<strong class="break" style="white-space:pre-line;">{{value.current}}</strong>
				</span>
				<span class="value">
					<span ng-if="value.previous =='' && value.current==''">&nbsp;{{'deleted'|translate}}&nbsp;</span>
				</span>
				<small class="text-muted update-time">{{update.modifiedtime}}</small>
			</p>
			<p ng-if="value.updateStatus=='created'" style="margin-left:50px">
				<span class="update-bullet">&nbsp;</span>
				<span class="update-bullet">&nbsp;</span>
				<span ng-if="module=='HelpDesk'"><strong>Ticket</strong>&nbsp;{{'created'|translate}}</span>
				<span ng-if="module=='Invoice'"><strong>MIS</strong>&nbsp;{{'created'|translate}}</span>
				<span ng-if="module=='Quotes'"><strong>Quote</strong>&nbsp;{{'created'|translate}}</span>
				<small class="text-muted update-time">{{update.modifiedtime}}</small>
			</p>
		</div>
		<a ng-if="!updatesLoaded && !noUpdates  && created" ng-click="loadHistoryPage(historyPageNo)">{{'more'|translate}}...</a>
		<p ng-if="updatesLoaded && !noUpdates" class="text-muted">{{'No more updates'|translate}}</p>
		<p ng-if="!updatesLoaded && noUpdates" class="text-muted">{{'No updates'|translate}}</p>
	</div>
</div>

<?php }
}
