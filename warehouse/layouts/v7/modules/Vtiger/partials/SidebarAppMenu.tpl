{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.1
* ("License"); You may not use this file except in compliance with the License
* The Original Code is: vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
************************************************************************************}

<div class="app-menu hide" id="app-menu">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-2 col-xs-2 cursorPointer app-switcher-container">
				<div class="row app-navigator">
					<span id="menu-toggle-action" class="app-icon fa fa-bars"></span>
				</div>
			</div>
		</div>
		{assign var=USER_PRIVILEGES_MODEL value=Users_Privileges_Model::getCurrentUserPrivilegesModel()}
		{assign var=HOME_MODULE_MODEL value=Vtiger_Module_Model::getInstance('Home')}
		{assign var=DASHBOARD_MODULE_MODEL value=Vtiger_Module_Model::getInstance('Dashboard')}
		<div class="app-list row">
			{if $USER_PRIVILEGES_MODEL->hasModulePermission($DASHBOARD_MODULE_MODEL->getId())}
				<div class="menu-item app-item dropdown-toggle" data-default-url="{$HOME_MODULE_MODEL->getDefaultUrl()}">
					<div class="menu-items-wrapper">
						<span class="app-icon-list fa fa-dashboard" style="font-size:20px"></span>
						<span class="app-name textOverflowEllipsis" style="font-size:16px"> {vtranslate('LBL_DASHBOARD',$MODULE)}</span>
					</div>
				</div>
			{/if}
			{assign var=APP_GROUPED_MENU value=Settings_MenuEditor_Module_Model::getAllVisibleModules()}
			{assign var=APP_LIST value=Vtiger_MenuStructure_Model::getAppMenuList()}
			<div class="dropdown app-modules-dropdown-container" id="desktopAppsDropdown">
				<div class="menu-item app-item dropdown-toggle app-item-color-ALL_APPS" data-app-name="ALL_APPS" id="ALL_APPS_modules_dropdownMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" data-default-url="#">
					<div class="menu-items-wrapper app-menu-items-wrapper">
						<span class="app-icon-list fa fa-th-large" style="margin-left:5px; font-size:20px"></span>
						<span class="app-name textOverflowEllipsis" style="font-size:16px"> Apps</span>
						<span class="fa fa-chevron-right pull-right"></span>
					</div>
				</div>
				<ul style="width:260px" class="dropdown-menu app-modules-dropdown apps-dropdown" aria-labelledby="ALL_APPS_modules_dropdownMenu">
					{foreach item=APP_NAME from=$APP_LIST}
						{if !empty($APP_GROUPED_MENU.$APP_NAME)}
							<li class="apps-submenu">
								<a tabindex="-1" href="#" class="apps-static">
									<span class="app-icon-list fa {$APP_IMAGE_MAP.$APP_NAME}" style="font-size:20px"></span>
									<span class="app-name" style="font-size:16px">{vtranslate("LBL_$APP_NAME")}</span>
								</a>
								<ul class="dropdown-menu app-modules-dropdown" style="margin-left:255px; width:255px">
									{foreach item=moduleModel key=moduleName from=$APP_GROUPED_MENU[$APP_NAME]}
									{assign var='translatedModuleLabel' value=vtranslate($moduleModel->get('label'),$moduleName)}
									<li>
										{if $moduleName == 'SigatokaAssessment'}
											<a href="https://sigatoka.geniustech.ph/" target="_blank" title="{$translatedModuleLabel}">
												<span class="module-icon" style="font-size:20px">{$moduleModel->getModuleIcon()}</span>
												<span class="module-name textOverflowEllipsis" style="font-size:16px">{$translatedModuleLabel}</span>
											</a>
										{else if $moduleName == 'OperationsAnalytics'}
											<a href="https://ascoperations.geniustech.ph/" target="_blank" title="{$translatedModuleLabel}">
												<span class="module-icon" style="font-size:20px">{$moduleModel->getModuleIcon()}</span>
												<span class="module-name textOverflowEllipsis" style="font-size:16px">{$translatedModuleLabel}</span>
											</a>
										{else if $moduleName == 'Dispatch'}
											<a href="https://flightcheck.geniustech.ph/" target="_blank" title="{$translatedModuleLabel}">
												<span class="module-icon" style="font-size:20px">{$moduleModel->getModuleIcon()}</span>
												<span class="module-name textOverflowEllipsis" style="font-size:16px">{$translatedModuleLabel}</span>
											</a>
										{else}
											<a href="{$moduleModel->getDefaultUrl()}&app={$APP_NAME}" title="{$translatedModuleLabel}">
												<span class="module-icon" style="font-size:20px">{$moduleModel->getModuleIcon()}</span>
												<span class="module-name textOverflowEllipsis" style="font-size:16px">{$translatedModuleLabel}</span>
											</a>
										{/if}
									</li>
									{/foreach}
								</ul>
							</li>
						{/if}
					{/foreach}
				</ul>
			</div>
			<div style="display:none" id="mobileAppsMenuToggle" class="menu-item app-item dropdown-toggle app-item-color-ALL_APPS" data-app-name="ALL_APPS" id="ALL_APPS_modules_dropdownMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" data-default-url="#">
				<div class="menu-items-wrapper app-menu-items-wrapper">
					<span class="app-icon-list fa fa-th-large" style="margin-left:5px; font-size:20px"></span>
					<span class="app-name textOverflowEllipsis" style="font-size:16px"> Apps</span>
					<span class="fa fa-chevron-right pull-right"></span>
				</div>
			</div>
			<div class="app-list-divider"></div>
			<div id="mobileAppsDropdown">
				{foreach item=APP_NAME from=$APP_LIST}
					{if !empty($APP_GROUPED_MENU.$APP_NAME)}
						<div class="menu-item app-item app-item-misc">
							<div class="apps-submenu menu-items-wrapper">
								<span class="app-icon-list fa {$APP_IMAGE_MAP.$APP_NAME}" style="font-size:20px; margin-left:-10px"></span>
								<span class="app-name textOverflowEllipsis" style="font-size:16px; margin-left:5px">{vtranslate("LBL_$APP_NAME")}</span>
								<ul class="dropdown-menu app-modules-dropdown" style="margin-left:-50px; width:180px">
									{foreach item=moduleModel key=moduleName from=$APP_GROUPED_MENU[$APP_NAME]}
									{assign var='translatedModuleLabel' value=vtranslate($moduleModel->get('label'),$moduleName)}
									<li style="margin-left:-15px">
										{if $moduleName == 'SigatokaAssessment'}
										<a href="https://sigatoka.geniustech.ph/" target="_blank" title="{$translatedModuleLabel}">
											<span class="module-icon" style="font-size:16px">{$moduleModel->getModuleIcon()}</span>
											<span class="module-name textOverflowEllipsis" style="font-size:14px">{$translatedModuleLabel}</span>
										</a>
										{else if $moduleName == 'OperationsAnalytics'}
										<a href="https://ascoperations.geniustech.ph/" target="_blank" title="{$translatedModuleLabel}">
											<span class="module-icon" style="font-size:16px">{$moduleModel->getModuleIcon()}</span>
											<span class="module-name textOverflowEllipsis" style="font-size:14px">{$translatedModuleLabel}</span>
										</a>
										{else}
										<a href="{$moduleModel->getDefaultUrl()}&app={$APP_NAME}" title="{$translatedModuleLabel}">
											<span class="module-icon" style="font-size:16px">{$moduleModel->getModuleIcon()}</span>
											<span class="module-name textOverflowEllipsis" style="font-size:14px">{$translatedModuleLabel}</span>
										</a>
										{/if}
									</li>
									{/foreach}
								</ul>
							</div>
						</div>
					{/if}
				{/foreach}
			</div>
			<div class="app-list-divider"></div>
			{assign var=MAILMANAGER_MODULE_MODEL value=Vtiger_Module_Model::getInstance('MailManager')}
			{if $USER_PRIVILEGES_MODEL->hasModulePermission($MAILMANAGER_MODULE_MODEL->getId())}
				<div class="menu-item app-item app-item-misc" data-default-url="index.php?module=MailManager&view=List">
					<div class="menu-items-wrapper">
						<span class="app-icon-list fa" style="font-size:20px">{$MAILMANAGER_MODULE_MODEL->getModuleIcon()}</span>
						<span class="app-name textOverflowEllipsis" style="font-size:16px"> {vtranslate('MailManager')}</span>
					</div>
				</div>
			{/if}
			{assign var=DOCUMENTS_MODULE_MODEL value=Vtiger_Module_Model::getInstance('Documents')}
			{if $USER_PRIVILEGES_MODEL->hasModulePermission($DOCUMENTS_MODULE_MODEL->getId())}
				<div class="menu-item app-item app-item-misc" data-default-url="index.php?module=Documents&view=List">
					<div class="menu-items-wrapper">
						<span class="app-icon-list fa" style="font-size:20px">{$DOCUMENTS_MODULE_MODEL->getModuleIcon()}</span>
						<span class="app-name textOverflowEllipsis" style="font-size:16px"> {vtranslate('Documents')}</span>
					</div>
				</div>
			{/if}
			{if $USER_MODEL->isAdminUser()}
				<div class="dropdown app-modules-dropdown-container dropdown-compact">
					<div class="menu-item app-item dropdown-toggle app-item-misc" data-app-name="TOOLS" id="TOOLS_modules_dropdownMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" data-default-url="#">
						<div class="menu-items-wrapper app-menu-items-wrapper">
							<span class="app-icon-list fa fa-cog" style="font-size:20px"></span>
							<span class="app-name textOverflowEllipsis" style="font-size:16px"> {vtranslate('LBL_SETTINGS', 'Settings:Vtiger')}</span>
							{if $USER_MODEL->isAdminUser()}
								<span class="fa fa-chevron-right pull-right"></span>
							{/if}
						</div>
					</div>
					<ul class="dropdown-menu app-modules-dropdown dropdown-modules-compact" aria-labelledby="{$APP_NAME}_modules_dropdownMenu" data-height="0.27">
						<li>
							<a href="?module=Vtiger&parent=Settings&view=Index">
								<span class="fa fa-cog module-icon" style="font-size:20px"></span>
								<span class="module-name textOverflowEllipsis" style="font-size:16px"> {vtranslate('LBL_CRM_SETTINGS','Vtiger')}</span>
							</a>
						</li>
						<li>
							<a href="?module=Users&parent=Settings&view=List">
								<span class="fa fa-user module-icon" style="font-size:20px"></span>
								<span class="module-name textOverflowEllipsis" style="font-size:16px"> {vtranslate('LBL_MANAGE_USERS','Vtiger')}</span>
							</a>
						</li>
					</ul>
				</div>
			{/if}
			{if $USER_MODEL->isAdminUser()}
				{if vtlib_isModuleActive('ExtensionStore')}
					<div class="menu-item app-item app-item-misc" data-default-url="index.php?module=ExtensionStore&parent=Settings&view=ExtensionStore">
						<div class="menu-items-wrapper">
							<span class="app-icon-list fa fa-shopping-cart" style="font-size:20px"></span>
							<span class="app-name textOverflowEllipsis" style="font-size:16px"> {vtranslate('LBL_EXTENSION_STORE', 'Settings:Vtiger')}</span>
						</div>
					</div>
				{/if}
			{/if}
		</div>
	</div>
</div>

<style>
/* HIDE MOBILE DROPDOWN BY DEFAULT ON DESKTOP */
#mobileAppsDropdown {
	display: none;
}

@media (max-width: 767px) {
  #desktopAppsDropdown {
    display: none !important;
  }

  #mobileAppsDropdown {
    width: 100%;
    background-color: #2c3b49;
    border: 1px solid #444;
    padding: 10px;
    border-radius: 6px;
    position: static !important;
    z-index: 1;
  }

  .module-name {
	display: inline-block;
	max-width: 135px !important;
	overflow: hidden;
	white-space: nowrap;
	text-overflow: ellipsis;
	vertical-align: middle;
  }

  #mobileAppsMenuToggle {
	display: block !important;
  }
}
</style>

<script>
document.querySelectorAll('.apps-submenu').forEach(function (submenu) {
  let timeout;

  const link = submenu.querySelector('a');
  const dropdown = submenu.querySelector('ul');

  // Ensure submenu is hidden initially
  if (dropdown) dropdown.style.display = 'none';

  submenu.addEventListener('mouseenter', function () {
    clearTimeout(timeout);
    if (dropdown) dropdown.style.display = 'block';
  });

  submenu.addEventListener('mouseleave', function () {
    timeout = setTimeout(function () {
      if (dropdown) dropdown.style.display = 'none';
    }, 200);
  });

  if (dropdown) {
    dropdown.addEventListener('mouseenter', function () {
      clearTimeout(timeout);
    });

    dropdown.addEventListener('mouseleave', function () {
      timeout = setTimeout(function () {
        dropdown.style.display = 'none';
      }, 200);
    });
  }
});

document.querySelectorAll('.apps-submenu > .apps-static').forEach(el => {
    el.addEventListener('click', function(e) {
        e.preventDefault(); // Prevent default anchor behavior
        e.stopPropagation(); // Stop the event from bubbling up (which would close the dropdown)
    });
});

document.addEventListener('DOMContentLoaded', function () {
  const appsToggle = document.getElementById('mobileAppsMenuToggle');
  const mobileDropdown = document.getElementById('mobileAppsDropdown');
  const desktopDropdown = document.getElementById('desktopAppsDropdown');

  function isMobile() {
    return window.innerWidth <= 767;
  }

  if (appsToggle) {
    appsToggle.addEventListener('click', function (e) {
      if (isMobile()) {
        e.preventDefault();

        // Hide desktop dropdown if visible
        if (desktopDropdown) {
          desktopDropdown.style.display = 'none';
        }

        // Toggle mobile dropdown
        if (mobileDropdown) {
          if (mobileDropdown.style.display === 'none' || mobileDropdown.style.display === '') {
            mobileDropdown.style.display = 'block';
          } else {
            mobileDropdown.style.display = 'none';
          }
        }
      }
    });

	appsToggle.style.display = 'none';
  }
});
</script>