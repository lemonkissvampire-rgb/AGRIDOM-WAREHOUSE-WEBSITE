<?php
/* Smarty version 3.1.39, created on 2025-10-14 04:39:25
  from 'C:\xampp\htdocs\customerportal\layouts\default\templates\Portal\partials\UpdatesContent.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_68edb7dd9dc613_30198202',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6dbc4fc1ba331f7dfa7dc3357d24b2b48ad48282' => 
    array (
      0 => 'C:\\xampp\\htdocs\\customerportal\\layouts\\default\\templates\\Portal\\partials\\UpdatesContent.tpl',
      1 => 1760409563,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68edb7dd9dc613_30198202 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="row">
	<div class="container-fluid updatesContainer col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="row" ng-show="updates === ''">
			<span class="value">No Updates Found.</span>
		</div>
		<div class="row update-row" ng-repeat="update in updates" ng-if="isLanguage(update)">
			<div class="col-lg-11 col-md-11 col-sm-8 col-xs-8" ng-repeat="(fieldname,value) in update" ng-if="isLanguage(update)">
				<p ng-if="value.updateStatus=='updated'" style="margin-left:10px">
					<span class="update-bullet">&nbsp;</span>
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
				<p ng-if="value.updateStatus=='created'" style="margin-left:10px">
					<span class="update-bullet">&nbsp;&nbsp;</span>
					<span ng-if="module=='HelpDesk'"><strong>Ticket</strong>&nbsp;{{'created'|translate}}</span>
					<span ng-if="module=='Invoice'"><strong>MIS</strong>&nbsp;{{'created'|translate}}</span>
					<span ng-if="module=='Quotes'"><strong>Quote</strong>&nbsp;{{'created'|translate}}</span>
					<small class="text-muted update-time">{{update.modifiedtime}}</small>
				</p>
			</div>
		</div>
		<a ng-if="!updatesLoaded && !noUpdates  && created" ng-click="loadHistoryPage(historyPageNo)">{{'more'|translate}}...</a>
		<p ng-if="updatesLoaded && !noUpdates" class="text-muted">{{'No more updates'|translate}}</p>
		<p ng-if="!updatesLoaded && noUpdates" class="text-muted">{{'No updates'|translate}}</p>
	</div>
</div>

<?php }
}
