<?php
/* Smarty version 3.1.39, created on 2026-02-18 08:23:27
  from 'C:\xampp\htdocs\main\customerportal\layouts\default\templates\Portal\Home.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_699568ef3cbe16_00076669',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'a1887e94dd70cbd69def778050da80afe0a958ef' => 
    array (
      0 => 'C:\\xampp\\htdocs\\main\\customerportal\\layouts\\default\\templates\\Portal\\Home.tpl',
      1 => 1771392240,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_699568ef3cbe16_00076669 (Smarty_Internal_Template $_smarty_tpl) {
?>

    <div ng-controller="Home_Component" class="container-fluid main-container col-xs-8 col-sm-12 col-md-12 col-lg-12">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="row">
                    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-12 WelcomeContainer" ng-if="profileFetched">
                        <h2 title="{{org}}" class="portal-welcome">Welcome to AgriDOM Customer Portal</h2>
                    </div>
                    <div ng-if="supportNotification" class="pull-right col-md-3 col-lg-3 col-sm-3 col-xs-3">
                        <div class="alert alert-danger alert-dismissible portal-alert" role="alert">
                            <button type="button" class="close support-notification-close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <strong class="support-notification">{{'Your support ends on' | translate}}&nbsp;{{notification}}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row hidden-lg">
            <div class="col-xs-12">
                <div>
                    <canvas id="myPieChartSmall" width="200" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="row hidden-lg">&nbsp</div>
        <div class="row">
            <div class="col-lg-4 col-md-9 col-sm-12 col-xs-6">
                <div class="hidden-xs">
                    <h3 title="{{org}}" class="portal-welcome">Bulletin Board / Announcements</h3>
                </div>
                <div class="hidden-lg">
                    <h4 title="{{org}}" class="portal-welcome">Bulletin Board / Announcements</h3>
                </div>
                <div ng-if="announcementExists" class="alert alert-warning portal-announcement button p-4" ng-repeat="announcement in announcements" ng-click="showAnnouncementModal(announcement)">
                    <p style="color: #777;">{{ announcement.subject }}</p>
                    <p style="color: #777;">{{ announcement.createdtime }}</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-9 col-sm-12 hidden-xs">
                <div>
                    <canvas id="myPieChart" width="300" height="300"></canvas>
                </div>
                <div class="col-lg-12 col-md-3 col-sm-12 col-xs-12 shortcut-container">
                    <div class="panel panel-default" ng-repeat="(module,values) in recentRecords" ng-if="ifNotTickets(module) && isObj(values) && module!=='Documents' && module!=='PieChart'">
                        <div class="panel-heading separator">
                            <div class="panel-title" >{{'Recent'|translate}} {{module|translate}}
                            </div>
                        </div>
                        <div class="shortcut panel-body" >
                            <div class="row" >
                                <div class="col-lg-12 recent-list">

                                    <ul class="nav">
                                        <li ng-repeat="value in values"><a ng-if="module!=='Faq'" ng-click="loadRecentRecord(module,value.id)">{{value.label}}</a></li>
                                        <li ng-repeat="value in values"><a ng-if="module==='Faq'" ng-click="loadRecentRecord(module,value.id)">{{value.label}}</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-9 col-sm-12 col-xs-6">
                <div class="row">
                    <div class="panel panel-default" ng-if="showShortcuts">
                        <div class="panel-heading separator">
                            <div class="panel-title">{{'What would you like to do ?' | translate}}
                            </div>
                        </div>
                        <div class="support panel-body">
                            <div class="row">
                                <div class="col-lg-12 shortcut-done">
                                    <h5>Tickets</h5>
                                    <div class="col-lg-12 shortcut-button" ng-class-even="'even-button'" style="margin-bottom:10px">
                                        <button ng-click="createTicket()" class="btn btn-default">Create Ticket</button>
                                    </div>
                                    <div class="col-lg-12 shortcut-button" ng-class-even="'even-button'">
                                        <button ng-click="triggerFilterOpen()" class="btn btn-default">View Open Tickets</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row tickets-panel-container" ng-if="activateRecentTickets">
                    <div class="panel-heading separator"><div class="tickets panel-title">{{'Recent'|translate}} Tickets</div></div>
                    <div ng-repeat="recentTicket in recentTickets" ng-if="recentTickets.length>0">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                            <div class="panel panel-default tickets-panel-content col-xs-12">
                                <div class="tickets-panel-heading separator col-xs-12">
                                    <div class="ticket-panel-title" ng-class='{"first-ticket-panel-title":$index==0}'><a ng-click="loadRecentRecord('HelpDesk',recentTicket.id)">{{recentTicket.label}}</a>


                                        <strong class="text-primary pull-right"><span class="label" ng-class="determineStatus(recentTicket.status)">{{recentTicket.statuslabel}}</span></strong>

                                    </div>
                                </div>
                                <div class="panel-body tickets-panel-body col-xs-12" ng-if="recentTicket.description">
                                    <p style="white-space: pre-line;">{{recentTicket.description}}</p>
                                </div>
                                <hr ng-show="!$last">
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
            <div class="hidden-lg col-md-3 col-sm-12 col-xs-12 shortcut-container">
                <div class="panel panel-default" ng-repeat="(module,values) in recentRecords" ng-if="ifNotTickets(module) && isObj(values) && module!=='Documents' && module!=='PieChart'">
                    <div class="panel-heading separator">
                        <div class="panel-title" >{{'Recent'|translate}} {{module|translate}}
                        </div>
                    </div>
                    <div class="shortcut panel-body" >
                        <div class="row" >
                            <div class="col-lg-12 recent-list">

                                <ul class="nav">
                                    <li ng-repeat="value in values"><a ng-if="module!=='Faq'" ng-click="loadRecentRecord(module,value.id)">{{value.label}}</a></li>
                                    <li ng-repeat="value in values"><a ng-if="module==='Faq'" ng-click="loadRecentRecord(module,value.id)">{{value.label}}</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                <div class="row charts-container">
                    <div ng-repeat="(name,value) in enabledCharts" ng-if="name!='language' && name!='count'">
                        <ng-switch on="value.type">
                            <div ng-class="applyChartClass($index)">
                                <div ng-switch-when="spline"><div class="panel panel-default"><div class="panel-heading separator"> <div class="panel-title" translate="{{name}}">{{name}}</div></div>
                                        <cp-line items="value.data"></cp-line></div></div>
                                <div ng-switch-when="pie"><div class="panel panel-default"><div class="panel-heading separator"> <div class="panel-title" translate="{{name}}">{{name}}</div></div>
                                        <cp-pie items="value.data"></cp-pie></div></div>
                            </div>

                    </div>
                </div>

            <!-- Modal -->
            <div class="modal fade" id="announcementModal" tabindex="-1" role="dialog" aria-labelledby="announcementModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <h5 class="modal-title" id="announcementModalLabel" style="white-space: pre-line;"><strong>{{ selectedAnnouncement.subject }}</strong></h5>
                        </div>
                        <div class="modal-body">
                            <p style="white-space: pre-line;">{{ selectedAnnouncement.description }}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
    <?php echo '<script'; ?>
 type="text/javascript" src="<?php echo portal_componentjs_file('HelpDesk');?>
"><?php echo '</script'; ?>
>
    <?php $_smarty_tpl->_subTemplateRender(portal_template_resolve('HelpDesk',"partials/IndexContentAfter.tpl"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
    <?php echo '<script'; ?>
 type="text/javascript" src="<?php echo portal_componentjs_file('Documents');?>
"><?php echo '</script'; ?>
>
    <?php $_smarty_tpl->_subTemplateRender(portal_template_resolve('Documents',"partials/IndexContentAfter.tpl"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</div>


<?php }
}
