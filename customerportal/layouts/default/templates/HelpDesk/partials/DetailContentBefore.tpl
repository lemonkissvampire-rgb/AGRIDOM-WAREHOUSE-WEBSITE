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
    <div class="row">
      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="float:right; margin-right:15px">
        <button class="btn btn-success close-ticket" ng-if="!(isClosed)" ng-click="closeTicket()">Mark as Closed</button>
        <button class="btn btn-primary attach-files-ticket" ng-click="attachDocument()">Attach Document</button>
        <button class="btn btn-primary attach-files-ticket" ng-if="!(isClosed)" ng-click="createTicket()">Edit Ticket</button>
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
