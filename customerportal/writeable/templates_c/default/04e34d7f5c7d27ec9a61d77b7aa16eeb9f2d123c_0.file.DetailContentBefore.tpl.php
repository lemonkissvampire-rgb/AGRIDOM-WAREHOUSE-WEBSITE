<?php
/* Smarty version 3.1.39, created on 2025-10-13 05:40:27
  from 'C:\xampp\htdocs\customerportal\layouts\default\templates\HelpDesk\partials\DetailContentBefore.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_68ec74ab098c04_68510058',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '04e34d7f5c7d27ec9a61d77b7aa16eeb9f2d123c' => 
    array (
      0 => 'C:\\xampp\\htdocs\\customerportal\\layouts\\default\\templates\\HelpDesk\\partials\\DetailContentBefore.tpl',
      1 => 1760326824,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68ec74ab098c04_68510058 (Smarty_Internal_Template $_smarty_tpl) {
?>
<div class="detail-header-row row">
  <div class="col-lg-12 col-md-12 col-sm-8 col-xs-8">
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <h3 class="fsmall">
          <detail-navigator>
            <span>
              <a ng-click="navigateBack(module)" style="font-size:small;margin-left:15px">{{ptitle}}</a>
            </span>
          </detail-navigator>
          {{record[header]}}
        </h3>
      </div>
    </div>
    <br>
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="float:right; margin-right:15px">
        <button class="btn btn-success close-ticket" ng-if="!(isClosed)" ng-click="closeTicket()">Mark as Closed</button>
        <button class="btn btn-primary attach-files-ticket" ng-click="attachDocument()">Attach Document</button>
        <button class="btn btn-primary attach-files-ticket" ng-if="!(isClosed)" ng-click="createTicket()">Edit Ticket</button>
      </div>
    </div>
  </div>
</div>


<hr class="hrHeader">
<div class="container-fluid">
  <?php echo '<script'; ?>
 type="text/javascript" src="<?php echo portal_componentjs_file('Documents');?>
"><?php echo '</script'; ?>
>
  <?php $_smarty_tpl->_subTemplateRender(portal_template_resolve('Documents',"partials/IndexContentAfter.tpl"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
</div>
<?php }
}
