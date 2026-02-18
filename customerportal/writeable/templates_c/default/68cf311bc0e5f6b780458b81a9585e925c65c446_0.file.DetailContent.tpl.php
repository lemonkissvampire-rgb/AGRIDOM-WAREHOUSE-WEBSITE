<?php
/* Smarty version 3.1.39, created on 2025-10-14 04:57:37
  from 'C:\xampp\htdocs\customerportal\layouts\default\templates\Invoice\partials\DetailContent.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_68edbc21d72428_91393332',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '68cf311bc0e5f6b780458b81a9585e925c65c446' => 
    array (
      0 => 'C:\\xampp\\htdocs\\customerportal\\layouts\\default\\templates\\Invoice\\partials\\DetailContent.tpl',
      1 => 1760410644,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_68edbc21d72428_91393332 (Smarty_Internal_Template $_smarty_tpl) {
?>

    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 leftEditContent">
        <div class="container-fluid">
            <div class="row detailRow" ng-repeat="field in recordData">
                <div class="col-lg-4 col-md-4 col-sm-3 col-xs-3" style="margin-left:20px">
                    <label class="fieldLabel"> {{field['label']}} </label>
                </div>
                <div class="col-lg-7 col-md-7 col-sm-4 col-xs-4">
                    <span style="white-space: pre-line;" class="value detail-break">{{field['value']}}</span>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="detailRow">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-left:20px">
                        <label class="fieldLabel"> Details </label>
                    </div>
                </div>
                <div>
                    <div class="col-lg-12 col-md-12 col-sm-8 col-xs-8" style="overflow-x: auto;">
                        <table>
                            <tr>
                                <th style="text-align: center; width: 200px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Item Name
                                </th>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Quantity
                                </th>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Selling Price
                                </th>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Total
                                </th>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Discount
                                </th>
                                <th style="text-align: center; width: 150px; height: 50px; border: 1px solid black; padding: 10px;">
                                    Net Price
                                </th>
                            </tr>

                            <tr ng-repeat="product in products">
                                <td style="text-align: center; width: 200px; border: 1px solid black; padding: 8px; color:#555;">
                                    <b style="font-weight:600; color:#444;">{{product['productName']}}</b>
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    {{product['qty']}}
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    {{ product['listPrice'] | number:2 }}
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    {{ product['productTotal'] | number:2 }}
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    {{ product['discountTotal'] | number:2 }}
                                </td>
                                <td style="text-align: center; width: 150px; border: 1px solid black; padding: 8px;">
                                    {{ product['netPrice'] | number:2 }}
                                </td>
                            </tr>
                            <tr><td>&nbsp;</td></tr>
                            <tr><td>&nbsp;</td></tr>
                            <tr>
                                <td colspan="2"></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;"><b>Items Total</b></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;">{{productsTotals['hdnSubTotal']}}</td>                      
                            </tr>
                            <tr>
                                <td colspan="2"></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;"><b>Overall Discount</b></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;">{{productsTotals['hdnDiscountAmount']}}</td>                      
                            </tr>
                            <tr>
                                <td colspan="2"></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;"><b>Charges</b></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;">{{productsTotals['hdnS_H_Amount']}}</td>                      
                            </tr>
                            <tr>
                                <td colspan="2"></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;"><b>Pre Tax Total</b></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;">{{productsTotals['pre_tax_total']}}</td>                      
                            </tr>
                            <tr>
                                <td colspan="2"></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;"><b>Tax</b></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;">{{productsTotals['tax_amount']}}</td>                      
                            </tr>
                            <tr>
                                <td colspan="2"></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;"><b>Taxes On Charges</b></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;">{{productsTotals['hdnS_H_Percent']}}</td>                      
                            </tr>
                            <tr>
                                <td colspan="2"></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;"><b>Adjustment</b></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;">{{productsTotals['txtAdjustment']}}</td>                      
                            </tr>
                            <tr>
                                <td colspan="2"></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;"><b>Grand Total</b></td>
                                <td colspan="2" style="text-align: right; width: 200px; border: 1px solid black; padding: 8px;"><b>Php {{productsTotals['hdnGrandTotal']}}</b></td>                      
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="row detailRow" ng-if="module == 'Documents'">
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <label ng-if="module=='Documents'" class="fieldLabel" translate="Attachments">Attachments</label>
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12" ng-if="documentExists">
                        <button class="btn btn-primary" ng-click="downloadFile(module,id,parentId)" title="Download {{record[header]}}">Download</button>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
<?php }
}
