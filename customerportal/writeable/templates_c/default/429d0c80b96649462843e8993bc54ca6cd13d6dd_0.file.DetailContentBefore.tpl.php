<?php
/* Smarty version 3.1.39, created on 2023-08-15 06:31:16
  from '/home/agridomc/public_html/customerportal/layouts/default/templates/Portal/partials/DetailContentBefore.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_64db1bb44d0df4_84896161',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '429d0c80b96649462843e8993bc54ca6cd13d6dd' => 
    array (
      0 => '/home/agridomc/public_html/customerportal/layouts/default/templates/Portal/partials/DetailContentBefore.tpl',
      1 => 1692081073,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_64db1bb44d0df4_84896161 (Smarty_Internal_Template $_smarty_tpl) {
?>

    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 detail-header detail-header-row">
      <h3 class="fsmall">
        <detail-navigator>
          <span>
            <a ng-click="navigateBack(module)" style="font-size:small;">{{ptitle}}
            </a>
            </span>
        </detail-navigator>{{record[header]}}
        <h3>
          <button ng-if="documentsEnabled" translate="Attach document to this ticket" class="btn btn-primary attach-files-ticket" ng-click="attachDocument('Documents','LBL_ADD_DOCUMENT')"></button>
          <button class="btn btn-primary attach-files-ticket" ng-click="exportToPDF()">Export to PDF</button>
        </h3>
      </h3>
    </div>
</div>

<hr class="hrHeader">
<div class="container-fluid">
  
  <?php echo '<script'; ?>
 type="text/javascript" src="<?php echo portal_componentjs_file('Documents');?>
"><?php echo '</script'; ?>
>
  <?php $_smarty_tpl->_subTemplateRender(portal_template_resolve('Documents',"partials/IndexContentAfter.tpl"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
}
}
