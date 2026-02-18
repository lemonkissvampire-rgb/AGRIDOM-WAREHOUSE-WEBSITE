<?php
/* Smarty version 3.1.39, created on 2025-10-13 05:10:38
  from 'C:\xampp\htdocs\customerportal\layouts\default\templates\Quotes\partials\DetailContentBefore.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_68ec6dae08b0c9_20326664',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c03c898932e81527fde0a5688ee5735027935f41' => 
    array (
      0 => 'C:\\xampp\\htdocs\\customerportal\\layouts\\default\\templates\\Quotes\\partials\\DetailContentBefore.tpl',
      1 => 1760325035,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68ec6dae08b0c9_20326664 (Smarty_Internal_Template $_smarty_tpl) {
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
        <button ng-if="quoteStage == ''" translate="Accept Quote" class="btn btn-success close-ticket" ng-click="acceptQuote();"></button>
        <button ng-if="quoteStage == ''" translate="Reject Quote" class="btn btn-success close-ticket" ng-click="rejectQuote();" style="background-color: red; margin-right: 10px"></button>
        <button class="btn btn-primary attach-files-ticket" ng-click="exportToPDF()">Export to PDF</button>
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
