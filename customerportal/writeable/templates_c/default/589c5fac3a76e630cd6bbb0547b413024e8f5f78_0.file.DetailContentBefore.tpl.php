<?php
/* Smarty version 3.1.39, created on 2025-10-16 04:07:26
  from 'C:\xampp\htdocs\customerportal\layouts\default\templates\Invoice\partials\DetailContentBefore.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_68f0535e1f83f7_77229143',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '589c5fac3a76e630cd6bbb0547b413024e8f5f78' => 
    array (
      0 => 'C:\\xampp\\htdocs\\customerportal\\layouts\\default\\templates\\Invoice\\partials\\DetailContentBefore.tpl',
      1 => 1760580420,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68f0535e1f83f7_77229143 (Smarty_Internal_Template $_smarty_tpl) {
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
    <div ng-if="recordLoaded" class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <span ng-if="hitpayPaid" class="btn btn-success" style="float:left; margin-left:15px; cursor:default">Paid</span>
        <span ng-if="hitpayPaid && !hitpayVerified && !hitpayInvalid" class="btn btn-warning" style="float:left; margin-left:8px; cursor:default">Verifying Payment</span>
        <span ng-if="hitpayPaid && hitpayVerified && !hitpayInvalid" class="btn btn-info" style="float:left; margin-left:8px; cursor:default">Payment Verified</span>
        <button class="btn btn-primary" ng-click="exportToPDF()" style="float:right; margin-right:15px">Export to PDF</button>
        <button ng-if="!hitpayPaid" class="btn btn-success" ng-click="payOnlineHitPay()" style="float:right; margin-right:8px">Pay Online</button>
      </div>
      <div ng-if="hitpayPaid && !hitpayVerified && hitpayInvalid" class="row" style="margin-top:40px; margin-left: 15px">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
          <span class="btn btn-danger" style="float:left; cursor:default">Payment Verification Failed - Please Contact Support</span>
        </div>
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
