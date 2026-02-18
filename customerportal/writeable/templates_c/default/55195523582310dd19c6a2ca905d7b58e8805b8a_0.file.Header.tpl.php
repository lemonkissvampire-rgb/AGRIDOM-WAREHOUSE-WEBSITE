<?php
/* Smarty version 3.1.39, created on 2026-02-18 08:23:07
  from 'C:\xampp\htdocs\main\customerportal\layouts\default\templates\Header.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_699568db90f872_65461646',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '55195523582310dd19c6a2ca905d7b58e8805b8a' => 
    array (
      0 => 'C:\\xampp\\htdocs\\main\\customerportal\\layouts\\default\\templates\\Header.tpl',
      1 => 1771392240,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_699568db90f872_65461646 (Smarty_Internal_Template $_smarty_tpl) {
?><!doctype>
<html ng-app="portalapp">
	<head>
		<meta charset="UTF-8">
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

		<!-- Core UI Libraries -->
		<link rel="stylesheet" href="libraries/bootstrap/css/bootstrap.min.css" type="text/css" media="screen" />
		<link rel="stylesheet" href="libraries/bootstrap/css/daterangepicker.css" type="text/css" media="screen" />
		<link rel="stylesheet" href="libraries/fontawesome/css/all.min.css" type="text/css" media="screen" />

		<!-- Angular UI Components -->
		<link rel="stylesheet" href="libraries/angularuiaddons/ui-select-master/src/select.css" type="text/css" media="screen" />
		<link rel="stylesheet" href="libraries/angularjsaddons/ngProgress/ngProgress.css" type="text/css" media="screen" />
		<link rel="stylesheet" href="libraries/angularjsaddons/angular-xeditable/css/xeditable.css" type="text/css" media="screen" />

		<!-- Application Layout & Theme -->
		<link rel="stylesheet" href="layouts/<?php echo portal_layout();?>
/resources/application.css" type="text/css" media="screen" />
		<link rel="stylesheet" href="layouts/<?php echo portal_layout();?>
/skins/default/styles.css" type="text/css" media="screen" />

		<!-- jQuery (Bootstrap dependency) -->
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/jquery/jquery.min.js"><?php echo '</script'; ?>
>

		<!-- jQuery Addons -->
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/jqueryaddons/purl.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/jqueryaddons/slimscroll/jquery.slimscroll.min.js"><?php echo '</script'; ?>
>

		<!-- Bootstrap 3 -->
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/bootstrap/js/bootstrap.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/bootstrap/js/moment.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/bootstrap/js/daterangepicker.js"><?php echo '</script'; ?>
>

		<!-- AngularJS Core -->
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjs/angular.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjs/angular-sanitize.min.js"><?php echo '</script'; ?>
>

		<!-- Angular UI + Addons -->
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularui/ui-utils.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularui/ui-bootstrap-tpls-0.12.0.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularui/ui-tinymce.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularuiaddons/ui-select-master/src/select.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjsaddons/ngProgress/ngProgress.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjsaddons/elastic/elastic.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjsaddons/angular-xeditable/js/xeditable.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjsaddons/angularjs-translate/angular-translate.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjs/directives/modelOptions/ngModelOptions.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjsaddons/angular-translate-loader-partial/angular-translate-loader-partial.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjsaddons/ngCsv/ng-csv.js"><?php echo '</script'; ?>
>

		<!-- Optional Libraries -->
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/jsdelivr/chart.js"><?php echo '</script'; ?>
>

		<!-- Application Logic -->
		<?php echo '<script'; ?>
 type="text/javascript" src="layouts/<?php echo portal_layout();?>
/resources/application.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="layouts/<?php echo portal_layout();?>
/resources/components/main.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="layouts/<?php echo portal_layout();?>
/resources/components/home.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="layouts/<?php echo portal_layout();?>
/resources/components/Portal.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo portal_componentjs_file($_smarty_tpl->tpl_vars['MODULE']->value);?>
"><?php echo '</script'; ?>
>

		<style type="text/css">
			{
				literal
			}
			
			[ng\:cloak],
			[ng-cloak],
			[data-ng-cloak],
			[x-ng-cloak],
			.ng-cloak,
			.x-ng-cloak {
				display: none !important;
			}
			
			{
				/literal
			}

			/* 🌿 AgriDOM Navbar Theme — Deep Green & Soft Gold Accent */
			.navbar.navbar-static-top {
				background-color: #1b3d2f; /* Deep earthy green */
				border: none;
			}

			/* --- Menu Links --- */
			.navbar .nav > li > a {
				color: #ffffff !important; /* white text */
				background-color: transparent !important; /* prevent white flash */
				transition: color 0.3s ease, background-color 0.3s ease;
			}

			.navbar .nav > li > a:hover,
			.navbar .nav > li.active > a,
			.navbar .nav > li.open > a {
				color: #e0c15a !important; /* soft gold accent */
				background-color: transparent !important; /* no white square */
				box-shadow: none !important;
			}

			/* --- Profile Dropdown (User Menu) --- */
			.navbar .dropdown-menu {
				background-color: #1b3d2f; /* Match navbar */
				border: none;
				box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3); /* subtle depth */
			}

			.navbar .dropdown-menu > li > a {
				color: #ffffff !important;
				padding: 8px 15px;
				background-color: transparent !important;
				transition: background-color 0.3s ease, color 0.3s ease;
			}

			.navbar .dropdown-menu > li > a:hover,
			.navbar .dropdown-menu > li > a:focus {
				background-color: #163325 !important; /* darker green hover */
				color: #e0c15a !important; /* soft gold */
			}

			/* --- Dropdown Toggle (Profile Button) --- */
			.navbar .dropdown-toggle {
				background-color: transparent !important;
				color: #ffffff !important;
				box-shadow: none !important;
				transition: color 0.3s ease;
			}

			.navbar .dropdown-toggle:hover,
			.navbar .dropdown.open > a,
			.navbar .dropdown-toggle:focus {
				color: #e0c15a !important; /* soft gold */
				background-color: transparent !important;
				box-shadow: none !important;
			}

			/* --- User Icon (Font Awesome 4.4) --- */
			.navbar .fa-user {
				color: #ffffff !important; /* bright white */
				font-size: 20px;
				vertical-align: middle;
				margin-right: 4px;
				text-shadow: 0 0 2px rgba(0, 0, 0, 0.7); /* visibility boost */
				transition: color 0.3s ease, text-shadow 0.3s ease;
			}

			.navbar .dropdown.open .fa-user,
			.navbar .dropdown-toggle:hover .fa-user {
				color: #e0c15a !important; /* soft gold hover */
				text-shadow: 0 0 4px rgba(224, 193, 90, 0.4);
			}

			/* --- Caret (Dropdown Arrow) --- */
			.navbar .dropdown-toggle .caret {
				border-top-color: #ffffff;
				border-bottom-color: #ffffff;
				transition: border-color 0.3s ease;
			}

			.navbar .dropdown.open .caret,
			.navbar .dropdown-toggle:hover .caret {
				border-top-color: #e0c15a;
				border-bottom-color: #e0c15a;
			}

			/* --- Profile Image (if using user.png) --- */
			.navbar .dropdown.open > a img,
			.navbar .dropdown-toggle img {
				background: none !important;
				box-shadow: none !important;
				border-radius: 50%;
				vertical-align: middle;
			}

			/* --- Mobile Menu (Hamburger Button) --- */
			.navbar-toggle {
				border: 1px solid transparent;
				transition: border-color 0.3s ease;
			}

			.navbar-toggle .icon-bar {
				background-color: #ffffff !important; /* white bars for contrast */
				transition: background-color 0.3s ease;
			}

			.navbar-toggle:hover .icon-bar,
			.navbar-toggle:focus .icon-bar {
				background-color: #e0c15a !important; /* gold hover effect */
			}

			.navbar-toggle:hover,
			.navbar-toggle:focus {
				background-color: transparent !important;
				border-color: #e0c15a !important; /* gold border on hover */
			}

			/* --- Prevent white background on all nav interactions --- */
			.navbar .nav > li > a:focus,
			.navbar .nav > li > a:active,
			.navbar .dropdown-toggle:active,
			.navbar .dropdown-toggle:focus {
				background-color: transparent !important;
				box-shadow: none !important;
				outline: none !important;
			}

		</style>
		<title>AgriDOM Customer Portal</title>
	</head>

	<body ng-controller="MainController" ng-cloak>
		<nav class="navbar navbar-static-top" ng-if="loginUser">
			<div class="container-fluid col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<!-- Logo / Brand -->
				<div class="navbar-header">
					<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#portal-navbar-collapse" aria-expanded="false">
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
					<div class="col-lg-2 col-md-2 col-sm-3 col-xs-3">&nbsp;</div>
					<a class="col-lg-2 col-md-2 col-sm-2 col-xs-2" href="index.php" title="logo.png" style="margin-top:5px">
						<img src="<?php echo get_logo();?>
" alt="Portal Logo">
					</a>
				</div>
		
				<div class="collapse navbar-collapse" id="portal-navbar-collapse">
					<div class="portalnavbar" ng-if="loginUser">
						<ul class="nav navbar-nav headerLinks menu col-lg-9 col-md-9 col-sm-11 col-xs-11">
							<li ng-class="{'active':isActive('Home')}">
								<a translate="Home" href="index.php"></a>
							</li>
							<li ng-repeat="module in modules" ng-if="module.name=='HelpDesk'" ng-class="{'active':isActive(module.name)}">
								<a translate="{{module.uiLabel}}" href="index.php?module={{module.name}}">
									{{module.uiLabel}}
								</a>
							</li>
							<li ng-repeat="module in modules" ng-if="module.name=='Quotes'" ng-class="{'active':isActive(module.name)}">
								<a translate="{{module.uiLabel}}" href="index.php?module={{module.name}}">
									{{module.uiLabel}}
								</a>
							</li>
							<li ng-repeat="module in modules" ng-if="module.name=='Invoice'" ng-class="{'active':isActive(module.name)}">
								<a translate="{{module.uiLabel}}" href="index.php?module={{module.name}}">
									{{module.uiLabel}}
								</a>
							</li>
							<li ng-repeat="module in modules" ng-if="module.name=='SprayingReports'" ng-class="{'active':isActive(module.name)}">
								<a translate="{{module.uiLabel}}" href="index.php?module={{module.name}}">
									{{module.uiLabel}}
								</a>
							</li>
							<li ng-repeat="module in modules" ng-if="module.name=='Assets'" ng-class="{'active':isActive(module.name)}">
								<a translate="{{module.uiLabel}}" href="index.php?module={{module.name}}">
									{{module.uiLabel}}
								</a>
							</li>
							<li ng-repeat="module in modules" ng-if="module.name=='Faq'" ng-class="{'active':isActive(module.name)}">
								<a translate="{{module.uiLabel}}" href="index.php?module={{module.name}}">
									{{module.uiLabel}}
								</a>
							</li>
							<li class="col-lg-1 col-md-1 hidden-sm hidden-xs">&nbsp;</li>
							<li class="dropdown navbar-right">
								<a href="#" class="dropdown-toggle" data-toggle="dropdown">
									<i class="fa-solid fa-user"></i>
									<span class="caret"></span>
								</a>
								<ul class="dropdown-menu" role="menu">
									<li>
										<a href="index.php?module=PortalProfile&view=MyProfile" translate="Profile">Profile</a>
									</li>
									<li>
										<a href="#" ng-click="changePassword()">Change<br>Password</a>
									</li>
									<li>
										<a ng-click="logout()" translate="Logout">Logout</a>
									</li>
								</ul>
							</li>
						</ul>
					</div>
				</div>
			</div>

			<?php echo '<script'; ?>
 type="text/ng-template" id="changePassword.template">
				<div class="modal-header">
					<button type="button" class="close" ng-click="cancel()" title="Close">&times;</button>
					<h3 class="modal-title">{{'Change Password'|translate}}</h3>
				</div>
				<form class="form-horizontal" role="form">
					<div class="modal-body">
						<div class="form-group">
							<label class="col-sm-4 control-label">{{'Current Password'|translate}}</label>
							<div class="col-sm-5">
								<input ng-model="data.oldPassword" type="password" required class="form-control"></input>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-4 control-label">{{'New Password'|translate}}</label>
							<div class="col-sm-5">
								<input ng-model="data.newPassword" type="password" required class="form-control"></input>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-4 control-label">{{'Confirm Password'|translate}}</label>
							<div class="col-sm-5">
								<input ng-model="data.confirmPassword" type="password" required class="form-control"></input>
								<span class="text-danger" ng-if="data.oldPassword.length && data.newPassword.length && data.confirmPassword.length && (data.newPassword!==data.confirmPassword) && (data.newPassword!==data.oldPassword)">Re-confirm your password</span>
								<span class="text-danger" ng-if="data.oldPassword.length && data.newPassword.length && (data.newPassword==data.oldPassword)">New password cannot be same as current password.Please enter new password.</span>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button ng-if="data.oldPassword.length && data.newPassword.length && data.confirmPassword.length && (data.newPassword==data.confirmPassword) && (data.newPassword!==data.oldPassword)" class="btn btn-danger" type="button" ng-click="cancel()">{{'Cancel'|translate}}</button>
						<button ng-if="data.oldPassword.length && data.newPassword.length && data.confirmPassword.length && (data.newPassword==data.confirmPassword) && (data.newPassword!==data.oldPassword)" class="btn btn-success" type="submit" ng-click="save()">{{'Save'|translate}}</button>
					</div>
				</form>
			<?php echo '</script'; ?>
>
			<?php echo '<script'; ?>
 id="template/pagination/pagination.html" type="text/ng-template">
				<ul class="pagination">
					<li ng-if="boundaryLinks && totalPages>'10'" ng-class="{disabled: noPrevious()}" title="First Page"><a href ng-click="selectPage(1)">&laquo;</a></li>
					<li ng-if="directionLinks" ng-class="{disabled: noPrevious()}" title="Previous Page">
						<a href class="page-left" ng-click="selectPage(page - 1)"></a>
					</li>
					<li ng-repeat="page in pages track by $index" ng-class="{active: page.active}"><a href ng-click="selectPage(page.number)">{{page.text}}</a></li>
					<li ng-if="directionLinks" ng-class="{disabled: noNext()}" title="Next Page">
						<a href class="page-right" ng-click="selectPage(page + 1)"></a>
					</li>
					<li ng-if="boundaryLinks && totalPages>'10'" ng-class="{disabled: noNext()}" title="Last Page"><a href ng-click="selectPage(totalPages)">&raquo;</a></li>
				</ul>
			<?php echo '</script'; ?>
>
			<?php echo '<script'; ?>
 id="template/timepicker/popup.html" type="text/ng-template">
				<ul class="dropdown-menu" ng-style="{display: (isOpen && 'block') || 'none', top: position.top+'px', left: position.left+'px'}">
					<li ng-transclude></li>
				</ul>
			<?php echo '</script'; ?>
>
			<?php echo '<script'; ?>
 id="template/timepicker/timepicker.html" type="text/ng-template">
				<table>
					<tbody>
						<tr class="text-center">
							<td>
								<a ng-click="incrementHours()" class="btn btn-link">
									<span class="glyphicon glyphicon-chevron-up"></span>
								</a>
							</td>
							<td>&nbsp;</td>
							<td>
								<a ng-click="incrementMinutes()" class="btn btn-link">
									<span class="glyphicon glyphicon-chevron-up"></span>
								</a>
							</td>
							<td ng-show="showMeridian"></td>
						</tr>
						<tr>
							<td style="width:50px;" class="form-group" ng-class="{'has-error': invalidHours}">
								<input type="text" ng-model="hours" ng-change="updateHours()" class="form-control text-center" ng-mousewheel="incrementHours()" ng-readonly="readonlyInput" maxlength="2">
							</td>
							<td>:</td>
							<td style="width:50px;" class="form-group" ng-class="{'has-error': invalidMinutes}">
								<input type="text" ng-model="minutes" ng-change="updateMinutes()" class="form-control text-center" ng-readonly="readonlyInput" maxlength="2">
							</td>
							<td ng-show="showMeridian">
								<button type="button" class="btn btn-default text-center" ng-click="toggleMeridian()">{{meridian}}</button>
							</td>
						</tr>
						<tr class="text-center">
							<td>
								<a ng-click="decrementHours()" class="btn btn-link">
									<span class="glyphicon glyphicon-chevron-down"></span>
								</a>
							</td>
							<td>&nbsp;</td>
							<td>
								<a ng-click="decrementMinutes()" class="btn btn-link">
									<span class="glyphicon glyphicon-chevron-down"></span>
								</a>
							</td>
							<td ng-show="showMeridian"></td>
						</tr>
					</tbody>
				</table>
			<?php echo '</script'; ?>
>
			<?php echo '<script'; ?>
 type="text/ng-template" id="searchResults.tpl">
				<a tabindex="-1" ng-controller="globalSearchController">
					<!-- <pre>{{match}} -- {{query}}</pre> -->
					<i ng-click="searchItemSelected(match)" bind-html-unsafe="match.model.module.uiLabel" ng-class="getModuleLabelClass(match.model.module)"></i>
					<span ng-click="searchItemSelected(match)">{{match.model.value|limitTo:30}}</span>
				</a>
			<?php echo '</script'; ?>
>
		
		</nav>
		<div class="webapp-page"><?php }
}
