<?php
/* Smarty version 3.1.39, created on 2023-07-31 04:58:13
  from 'C:\xampp\htdocs\ssms\customerportal\layouts\default\templates\Quotes\partials\DetailContentBefore.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_64c723452975b0_11841513',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '2ebf5d3f151ccce12dffeffdb6ddae972be99358' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ssms\\customerportal\\layouts\\default\\templates\\Quotes\\partials\\DetailContentBefore.tpl',
      1 => 1690772166,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_64c723452975b0_11841513 (Smarty_Internal_Template $_smarty_tpl) {
?>

<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ticket-detail-header-row ">
  <h3 class="fsmall">
    <detail-navigator>
      <span>
        <a ng-click="navigateBack(module)" style="font-size:small;">{{ptitle}}</a>
      </span>
    </detail-navigator>
      {{record[header]}}
    <button ng-if="quoteStatus!='Accepted' && quoteStatus!='Rejected'" translate="Accept Quote" class="btn btn-success close-ticket" ng-click="acceptQuote();"></button>
    <button ng-if="quoteStatus!='Accepted' && quoteStatus!='Rejected'" style="background-color: red; margin-right: 10px" translate="Reject Quote" class="btn btn-success close-ticket" ng-click="rejectQuote();"></button>
    <button class="btn btn-primary attach-files-ticket" ng-click="exportToPDF()">Export to PDF</button>
    <button ng-if="documentsEnabled" translate="Attach document to this ticket" class="btn btn-primary attach-files-ticket" ng-click="attachDocument('Documents','LBL_ADD_DOCUMENT')"></button>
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
