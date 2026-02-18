{literal}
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
{/literal}

<hr class="hrHeader">
<div class="container-fluid">
  <script type="text/javascript" src="{portal_componentjs_file('Documents')}"></script>
  {include file=portal_template_resolve('Documents', "partials/IndexContentAfter.tpl")}
</div>
