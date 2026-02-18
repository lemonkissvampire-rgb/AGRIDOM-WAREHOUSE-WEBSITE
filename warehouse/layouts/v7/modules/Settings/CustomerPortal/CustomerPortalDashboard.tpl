{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.1
* ("License"); You may not use this file except in compliance with the License
* The Original Code is: vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
*************************************************************************************}

{strip}
	<div class="row col-lg-12">
		<div class="portal-annoucement-widget-container">
			<div class="portal-annoucement-widget" >
				<h5>Announcements</h5>
			</div>
			<div class="portal">
				<table class="table table-bordered" id="lineItemTab">
					<tr>
						<td class="col-lg-1"><strong>TOOLS</strong></td>
						<td class="col-lg-3"><strong>Subject</strong></td>
						<td class="col-lg-4"><strong>Description</strong></td>
						<td class="col-lg-3"><strong>Organizations</strong></td>
						<td class="col-lg-1" style="text-align: center;"><strong>All</strong></td>
					</tr>
					{if empty($ANNOUNCEMENTS)}
						<tr id="announcement_row_1">
							<td style="text-align:center;">
								<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
								&nbsp;
								<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
							</td>
							<td>
								<textarea class="inputElement portal" style="resize: vertical;" name="subject[]"></textarea>
							</td>
							<td>
								<textarea class="inputElement portal" style="resize: vertical;" name="description[]"></textarea>
							</td>
							<td>
								<select id="organizationsSelect" multiple class="select2 columnsSelect col-lg-12 select2-offscreen" name="organization[][selected]">
									{foreach from=$ORGANIZATIONS key=key item=organization}
										<option value="{$organization["accountid"]}">{$organization["accountname"]}</option>
									{/foreach}
								</select>
							</td>
							<td style="text-align: center;">
								<input type="checkbox" name="all[]">
							</td>
						</tr>
					{else}
						{foreach $ANNOUNCEMENTS as $announcement}
						<tr id="announcement_row_{$announcement["announcementId"]}">
							<td style="text-align:center;">
								<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
								&nbsp;
								<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
							</td>
							<td>
								<textarea class="inputElement portal" style="resize: vertical;" name="subject[]">{$announcement["subject"]}</textarea>
							</td>
							<td>
								<textarea class="inputElement portal" style="resize: vertical;" name="description[]">{$announcement["description"]}</textarea>
							</td>
							<td>
								<select id="organizationsSelect" multiple class="select2 columnsSelect col-lg-12 select2-offscreen" name="organization[][selected]">
									{foreach from=$ORGANIZATIONS key=key item=organization}
										<option value="{$organization.accountid}" {if in_array($organization.accountid, array_column($announcement["organizations"], 'accountid'))}selected{/if}>{$organization.accountname}</option>
									{/foreach}
								</select>
							</td>
							<td style="text-align: center;">
								<input type="checkbox" name="all[]" {if $announcement["allOrgsCheckbox"]}checked{/if}>
							</td>
						</tr>
						{/foreach}
					{/if}
				</table>
				<div class="text-right">
					<button type="button" class="btn btn-default" id="addAnnouncementButton">
						<i class="fa fa-plus"></i>&nbsp;&nbsp;<strong>ADD ANNOUNCEMENT</strong>
					</button>
				</div>
			</div>
		</div><br>
	</div>
	<div class="col-lg-6" style="margin-left:-15px;">
		{if $WIDGETS_MODULE_LIST['HelpDesk'] eq 1 || $WIDGETS_MODULE_LIST['Documents'] eq 1}
			<div class="portal-annoucement-widget-container" >
				<div class="portal-shortcuts-header" >
					<h5>{vtranslate('LBL_SHORTCUTS',$QUALIFIED_MODULE)}</h5>
				</div>
				<div class="portal-shortcuts-content" >
					<input type="hidden" name="defaultShortcuts" value='{$DEFAULT_SHORTCUTS}' />
					<div id="portal-shortcutsContainer">
						<ul class="nav nav-tabs nav-stacked" id="shortcutItems">
							{assign var="SHORT" value=json_decode($DEFAULT_SHORTCUTS,true)}
							{foreach from=$SHORT key=key item=value}
								{if isset($WIDGETS_MODULE_LIST[$key])}
									{foreach from=$value key=key1 item=value1}
										{if $value1 == 1}
											<li class="portal-shortcut-list" data-field="{$key1}">&nbsp;<div class="btn btn-large">{vtranslate({$key1},$QUALIFIED_MODULE)}&nbsp;&nbsp; {*{if $key neq 'HelpDesk'}<span class="deleteShortcut">X</span>{/if}*}</div></li>
										{/if}
									{/foreach}
								{/if}
							{/foreach}
						</ul>
					</div>
				</div>
			</div>
		{/if}
	</div>
	<div class="col-lg-6" style="margin-right:-15px">
		{foreach from=$WIDGETS['widgets'] key=module item=status}
			{if $module eq 'HelpDesk' && isset($WIDGETS_MODULE_LIST['HelpDesk'])}
				<div class="portal-record-widget-container" >
					<div class="portal-helpdesk-widget-header" >
						<h5>{vtranslate('LBL_RECENT',$QUALIFIED_MODULE)} {vtranslate({$module},'Vtiger')} {vtranslate('LBL_REC_WIDGET',$QUALIFIED_MODULE)}</h5>
					</div>

					<div class="portal-record-control-container">
						<div class="checkbox label-checkbox" style="padding: 10px 5px;">
							<label>
								<input id="{$module}" type="checkbox" class="widgetsInfo" value="{$status}" name="widgets[]" {if $status}checked{/if}/>
								&nbsp;&nbsp;Enable
							</label>
						</div>
					</div>
				</div>
			{/if}
		{/foreach}
		{foreach from=$WIDGETS['widgets'] key=module item=status}
		{if $module neq 'HelpDesk' && isset($WIDGETS_MODULE_LIST[$module])}
			<div class="portal-record-widget-container">
				<div class="portal-helpdesk-widget-header" >
						<h5>{vtranslate('LBL_RECENT',$QUALIFIED_MODULE)} {vtranslate({$module},'Vtiger')} {vtranslate('LBL_REC_WIDGET',$QUALIFIED_MODULE)}</h5>
					</div>
					<div class="portal-record-control-container">
						<div class="checkbox label-checkbox" style="padding: 10px 5px;">
							<label>
								<input class="widgetsInfo" id="{$module}" type="checkbox" value="{$status}" name="widgets[]" {if $status}checked{/if}/>
								&nbsp;&nbsp;Enable
							</label>
						</div>
					</div>
				</div>
			{/if}
			{/foreach}
		</div>
{/strip}
