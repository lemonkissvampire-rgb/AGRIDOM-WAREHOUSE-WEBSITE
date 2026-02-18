<?php
/* Smarty version 3.1.39, created on 2023-08-14 05:49:20
  from '/home/agridomc/public_html/customerportal/layouts/default/templates/HelpDesk/partials/DetailContentBefore.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_64d9c060cf7ae2_43664253',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '32e51a7104ccc022f93117d48bf353a9bed4dded' => 
    array (
      0 => '/home/agridomc/public_html/customerportal/layouts/default/templates/HelpDesk/partials/DetailContentBefore.tpl',
      1 => 1691976704,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_64d9c060cf7ae2_43664253 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ticket-detail-header-row ">
  <h3 class="fsmall">
    <detail-navigator>
      <span>
        <a ng-click="navigateBack(module)" style="font-size:small;">{{ptitle}}</a>
      </span>
    </detail-navigator>
      {{record[header]}}
    <h3>
      <button ng-if="(closeButtonDisabled && HelpDeskIsStatusEditable && isEditable)" translate="Mark as closed" class="btn btn-success close-ticket" ng-click="close();"></button>
      <button ng-if="closeButtonDisabled && documentsEnabled" translate="Attach" class="btn btn-primary attach-files-ticket hidden-lg" ng-click="attachDocument('Documents','LBL_ADD_DOCUMENT')"></button>
      <button ng-if="closeButtonDisabled && documentsEnabled" translate="Attach Document" class="btn btn-primary attach-files-ticket hidden-xs" ng-click="attachDocument('Documents','LBL_ADD_DOCUMENT')"></button>
      <button translate="Edit Ticket" class="btn btn-primary attach-files-ticket" ng-if="isEditable" ng-click="edit(module,id)"></button>
    </h3>
  </h3>
</div>
</div>
<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
  
  <?php echo '<script'; ?>
 type="text/javascript" src="<?php echo portal_componentjs_file('Documents');?>
"><?php echo '</script'; ?>
>
  <?php $_smarty_tpl->_subTemplateRender(portal_template_resolve('Documents',"partials/IndexContentAfter.tpl"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
}
}
