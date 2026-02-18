<?php
/* Smarty version 3.1.39, created on 2023-07-17 02:45:30
  from 'C:\xampp\htdocs\ssms\customerportal\layouts\default\templates\Products\partials\DetailRelatedContent.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_64b48f2a10f681_31816740',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f830ca33663b0c9a3c165442054bea18444d51fb' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ssms\\customerportal\\layouts\\default\\templates\\Products\\partials\\DetailRelatedContent.tpl',
      1 => 1669294712,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:Portal/partials/UpdatesContent.tpl' => 1,
  ),
),false)) {
function content_64b48f2a10f681_31816740 (Smarty_Internal_Template $_smarty_tpl) {
?>
<div class="col-lg-7 col-md-7 col-sm-12 col-xs-12 rightEditContent">
    
        <ul class="nav nav-tabs" ng-init="tab = 1">
            <li ng-class="{active:tab===1}">
                <a href ng-click="tab = 1"><strong>Updates </strong></a>
            </li>
        </ul>
        
    <br>
    <div class="tab-content">
        <div  ng-show="tab === 1"> 
            <?php $_smarty_tpl->_subTemplateRender("file:Portal/partials/UpdatesContent.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
?>
        </div>
    </div>
</div><?php }
}
