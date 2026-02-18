<?php
/* Smarty version 3.1.39, created on 2025-10-13 07:00:56
  from 'C:\xampp\htdocs\customerportal\layouts\default\templates\Faq\Index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_68ec8788a98566_00048960',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '82bdca2a2043e716be608657f52870f99279a1c8' => 
    array (
      0 => 'C:\\xampp\\htdocs\\customerportal\\layouts\\default\\templates\\Faq\\Index.tpl',
      1 => 1758621822,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68ec8788a98566_00048960 (Smarty_Internal_Template $_smarty_tpl) {
?>
<div class="container-fluid ModuleHeaderContainer"  ng-controller="<?php echo portal_componentjs_class($_smarty_tpl->tpl_vars['MODULE']->value,'IndexView_Component');?>
">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <?php $_smarty_tpl->_subTemplateRender(portal_template_resolve($_smarty_tpl->tpl_vars['MODULE']->value,"partials/IndexContent.tpl"), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
        </div>
    </div>
</div>
<?php }
}
