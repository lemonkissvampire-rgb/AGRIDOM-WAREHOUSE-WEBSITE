<?php
/* Smarty version 3.1.39, created on 2025-10-14 04:43:19
  from 'C:\xampp\htdocs\customerportal\layouts\default\templates\HelpDesk\partials\DetailContent.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_68edb8c77dbce7_91514984',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '06cc4cbfde13204d795c440b9e1e40a620812606' => 
    array (
      0 => 'C:\\xampp\\htdocs\\customerportal\\layouts\\default\\templates\\HelpDesk\\partials\\DetailContent.tpl',
      1 => 1760409796,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68edb8c77dbce7_91514984 (Smarty_Internal_Template $_smarty_tpl) {
?>

    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 leftEditContent">
        <div class="container-fluid">
            <div class="row detailRow" ng-repeat="field in recordData">
                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3" style="margin-left:20px">
                    <label class="fieldLabel"> {{field['label']}} </label>
                </div>
                <div class="col-lg-8 col-md-8 col-sm-5 col-xs-5">
                    <span style="white-space: pre-line;" class="value detail-break">{{field['value']}}</span>
                </div>
            </div>
        </div>
    </div>
<?php }
}
