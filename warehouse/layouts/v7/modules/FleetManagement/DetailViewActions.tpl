{*<!--
/*********************************************************************************
** The contents of this file are subject to the vtiger CRM Public License Version 1.0
* ("License"); You may not use this file except in compliance with the License
* The Original Code is: vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
*
********************************************************************************/
-->*}
{strip}
    <div class="col-lg-6 detailViewButtoncontainer">
        <div class="pull-right btn-toolbar">
            <div class="btn-group">
            {assign var=STARRED value=$RECORD->get('starred')}
            {if $MODULE_MODEL->isStarredEnabled()}
                <button class="btn btn-default markStar {if $STARRED} active {/if}" id="starToggle" style="width:100px;">
                    <div class='starredStatus' title="{vtranslate('LBL_STARRED', $MODULE)}">
                        <div class='unfollowMessage'>
                            <i class="fa fa-star-o"></i> &nbsp;{vtranslate('LBL_UNFOLLOW',$MODULE)}
                        </div>
                        <div class='followMessage'>
                            <i class="fa fa-star active"></i> &nbsp;{vtranslate('LBL_FOLLOWING',$MODULE)}
                        </div>
                    </div>
                    <div class='unstarredStatus' title="{vtranslate('LBL_NOT_STARRED', $MODULE)}">
                        {vtranslate('LBL_FOLLOW',$MODULE)}
                    </div>
                </button>
            {/if}
            {foreach item=DETAIL_VIEW_BASIC_LINK from=$DETAILVIEW_LINKS['DETAILVIEWBASIC']}
                <button class="btn btn-default" id="{$MODULE_NAME}_detailView_basicAction_{Vtiger_Util_Helper::replaceSpaceWithUnderScores($DETAIL_VIEW_BASIC_LINK->getLabel())}"
                        {if $DETAIL_VIEW_BASIC_LINK->isPageLoadLink()}
                            onclick="window.location.href = '{$DETAIL_VIEW_BASIC_LINK->getUrl()}&app={$SELECTED_MENU_CATEGORY}'"
                        {else}
                            onclick="{$DETAIL_VIEW_BASIC_LINK->getUrl()}"
                        {/if}
                        {if $MODULE_NAME eq 'Documents' && $DETAIL_VIEW_BASIC_LINK->getLabel() eq 'LBL_VIEW_FILE'}
                            data-filelocationtype="{$DETAIL_VIEW_BASIC_LINK->get('filelocationtype')}" data-filename="{$DETAIL_VIEW_BASIC_LINK->get('filename')}"
                        {/if}>
                    {vtranslate($DETAIL_VIEW_BASIC_LINK->getLabel(), $MODULE_NAME)}
                </button>
            {/foreach}
            {if !empty($DETAILVIEW_LINKS['DETAILVIEW']) && ($DETAILVIEW_LINKS['DETAILVIEW']|@count gt 0)}
                <button class="btn btn-default dropdown-toggle" data-toggle="dropdown" href="javascript:void(0);">
                   {vtranslate('LBL_MORE', $MODULE_NAME)}&nbsp;&nbsp;<i class="caret"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-right">
                    {foreach item=DETAIL_VIEW_LINK from=$DETAILVIEW_LINKS['DETAILVIEW']}
                        {if $DETAIL_VIEW_LINK->getLabel() eq ""} 
                            <li class="divider"></li>	
                            {else}
                            <li id="{$MODULE_NAME}_detailView_moreAction_{Vtiger_Util_Helper::replaceSpaceWithUnderScores($DETAIL_VIEW_LINK->getLabel())}">
                                {if $DETAIL_VIEW_LINK->getUrl()|strstr:"javascript"} 
                                    <a href='{$DETAIL_VIEW_LINK->getUrl()}'>{vtranslate($DETAIL_VIEW_LINK->getLabel(), $MODULE_NAME)}</a>
                                {else}
                                    <a href='{$DETAIL_VIEW_LINK->getUrl()}&app={$SELECTED_MENU_CATEGORY}' >{vtranslate($DETAIL_VIEW_LINK->getLabel(), $MODULE_NAME)}</a>
                                {/if}
                            </li>
                        {/if}
                    {/foreach}
                </ul>
            {/if}
            </div>
            {if !{$NO_PAGINATION}}
            <div class="btn-group pull-right">
                <button class="btn btn-default " id="detailViewPreviousRecordButton" {if empty($PREVIOUS_RECORD_URL)} disabled="disabled" {else} onclick="window.location.href = '{$PREVIOUS_RECORD_URL}&app={$SELECTED_MENU_CATEGORY}'" {/if} >
                    <i class="fa fa-chevron-left"></i>
                </button>
                <button class="btn btn-default  " id="detailViewNextRecordButton"{if empty($NEXT_RECORD_URL)} disabled="disabled" {else} onclick="window.location.href = '{$NEXT_RECORD_URL}&app={$SELECTED_MENU_CATEGORY}'" {/if}>
                    <i class="fa fa-chevron-right"></i>
                </button>
            </div>
            {/if}
            <br>
            <div class="pull-right" style="padding-top: 25px; padding-right: 30px; margin-bottom:-20px">
                <button id="toggleButton" style="
                    font-size: 14px; 
                    padding: 8px 9px; 
                    cursor: pointer;
                    color: #444; 
                    border: 1px solid #ccc;
                ">
                    <i class="fa fa-user" style="margin-right:1px"></i> Driver Credentials
                </button>
                <div id="slidePanel" style="
                    position: fixed;
                    top: 0;
                    right: -240px; /* Initially hidden to the right */
                    width: 240px; /* Width to display credentials */
                    height: 100%;
                    color: #f5f5f5;
                    background-color: #444444;
                    padding: 20px;
                    box-sizing: border-box;
                    border-left: 2px solid #444444;
                    z-index: 1; /* Ensures it's the top-most element */
                    transition: right 0.3s ease; /* Add transition for smooth sliding */
                ">
                    <img id="driverPicture" style="margin-top: 80px; padding-bottom: 15px;" height="110" width="110" src="">
                    <div id="noDriverPicture" style="margin-top: 80px; margin-bottom: 15px; background-color: #999; height:100px; width:100px; padding-top:10px; padding-left:10px">
                        <i class="vicon-vtigeruser" style="color:white; font-size: 80px"></i>
                    </div>
                    <h2 style="margin-top: 0; font-size: 18px;"><span id="driverName"></span></h2>
                    <p style="margin-top: 0; font-size: 12px; border-top: 1px solid #555; padding-top: 10px;"><strong>Role: </strong><span id="driverRole"></span></p>
                    <h2 style="margin-top: 0; font-size: 12px; border-top: 1px solid #555; padding-top: 10px;"><strong>Drone Pilot Credentials</strong></h2>
                    <p><strong>RPAS No: </strong><span id="driverRPASNo"></span></p>
                    <p><strong>RPAS Exp Date: </strong><span id="driverRPASNoExpDate"></span></p>
                    <h2 style="margin-top: 0; font-size: 12px; border-top: 1px solid #555; padding-top: 10px;"><strong>Driver Credentials</strong></h2>
                    <p><strong>License No: </strong><span id="driverLicenseNo"></span></p>
                    <p><strong>License Exp Date: </strong><span id="driverLicenseNoExpDate"></span></p>
                    <button id="closeButton" style="
                        background-color: #999;
                        border: none;
                        padding: 8px 16px;
                        cursor: pointer;
                        margin-top: 12px;
                        border-radius: 5px;
                        font-size: 14px;
                        box-shadow: 1px 1px 4px rgba(0, 0, 0, 0.2);
                        transition: background-color 0.3s, box-shadow 0.3s;
                    ">Close</button>
                </div>
            </div>
        </div>
        <input type="hidden" name="record_id" value="{$RECORD->getId()}">
    </div>
{strip}
