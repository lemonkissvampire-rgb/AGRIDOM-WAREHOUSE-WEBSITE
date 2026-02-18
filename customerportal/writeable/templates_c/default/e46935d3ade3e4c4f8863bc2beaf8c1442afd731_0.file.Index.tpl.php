<?php
/* Smarty version 3.1.39, created on 2023-09-08 10:28:53
  from '/home/agridomc/public_html/customerportal/layouts/default/templates/Faq/Index.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_64faf765e05b44_54575927',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e46935d3ade3e4c4f8863bc2beaf8c1442afd731' => 
    array (
      0 => '/home/agridomc/public_html/customerportal/layouts/default/templates/Faq/Index.tpl',
      1 => 1693441894,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_64faf765e05b44_54575927 (Smarty_Internal_Template $_smarty_tpl) {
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
