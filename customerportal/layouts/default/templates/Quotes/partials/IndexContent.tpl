{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.2
* ("License.txt"); You may not use this file except in compliance with the License
* The Original Code is: Vtiger CRM Open Source
* The Initial Developer of the Original Code is Vtiger.
* Portions created by Vtiger are Copyright (C) Vtiger.
* All Rights Reserved.
************************************************************************************}

{literal}
<div class="cp-table-container" ng-show="!(pageInitialized)" style="padding:20px; text-align:center;"> 
  <div class="spinner-border text-primary" role="status"> <span class="sr-only">Loading...</span> </div> <p>Loading records, please wait...</p> 
</div>
<div class="cp-table-container" ng-show="pageInitialized && !(records.length > 0)" style="padding: 5px;">
  <br>
  <div class="alert alert-warning" style="margin:20px;" ng-show="pageInitialized">
    {{'No records found.'|translate}}
  </div>
</div>
<div class="cp-table-container" ng-show="pageInitialized && records.length > 0">
  <div class="row">
    <div class="col-lg-12 col-md-12 col-xs-12 col-sm-12">
      <div class="panel panel-transparent">
        <div class="panel-table-body">
          <div class="table-responsive">
            <div class="dataTables_wrapper form-inline no-footer">
              <table class="table table-hover table-condensed table-detailed dataTable no-footer col-lg-12 col-md-12 col-xs-12 col-sm-12" id="detailedTable" role="grid">
                <thead>
                  <thead>
                    <tr class="listViewHeaders">
                      <th ng-repeat="header in headers|limitTo:10" ng-hide="header=='id'" rowspan="1" colspan="1">
                        <a href="javascript:void(0);"  class="listViewHeaderValues" ng-click="setSortOrder(header)" data-nextsortorderval="ASC" data-columnname="{{header}}">{{header}}&nbsp;</a>           
                        <span class="text-primary" ng-class="{'glyphicon glyphicon-chevron-down':header==OrderBy && !reverse,'glyphicon glyphicon-chevron-up':header==OrderBy && reverse}"></span>
                      </th>
                    </tr>
                  </thead>
                </thead>
                <tbody>
                  <tr class="listViewEntries" ng-repeat="record in getPaginatedRecords() | filter: searchKeyword" total-items="totalPages" current-page="currentPage">
                    <td ng-repeat="header in headers" ng-hide="header=='id'" class="v-align-middle medium" nowrap=" " ng-click="ChangeLocation(record)">
                        <ng-switch ng-if="header != 'grand total'" on="record[header].type">
                            <a ng-href="index.php?module={{module}}&view=Detail&id={{record.id}}"></a>
                            <span title="{{record[header]}}" ng-switch-default>{{record[header] | limitTo:30}}</span>
                        </ng-switch>
                        <ng-switch ng-if="header == 'grand total'" on="record[header].type">
                            <a ng-href="index.php?module={{module}}&view=Detail&id={{record.id}}"></a>
                            <span title="{{record[header]}}" ng-switch-default>Php {{ record[header] | number:2 }}</span>
                        </ng-switch>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
{/literal}
