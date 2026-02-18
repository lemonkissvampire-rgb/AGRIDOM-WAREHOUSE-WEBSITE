<div class="modal-header">
  <h3 class="modal-title">{{ documentsModuleLabel || 'Documents' }}</h3>
</div>

<div class="modal-body" ng-if="!documentsLoading && !noDocuments">
  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th class="text-center">File Name</th>
        <th class="text-center">Download</th>
      </tr>
    </thead>
    <tbody>
      <tr ng-repeat="doc in documentsrecords">
        <td class="text-center">{{ doc.title }}</td>
        <td class="text-center">
          <button class="btn btn-sm btn-primary"
                  ng-click="downloadFile('Documents', doc.crmid, faqRecordId)">
            <i class="glyphicon glyphicon-download"></i> Download
          </button>
        </td>
      </tr>
    </tbody>
  </table>
</div>

<!-- Loading State with Inline Spinner -->
<div class="modal-body" ng-if="documentsLoading">
  <div style="text-align: center;">
    <div style="
      border: 4px solid #f3f3f3;
      border-top: 4px solid #3498db;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      animation: spin 2s linear infinite;
      margin: 0 auto;
    "></div>
    <p style="margin-top: 16px;">Loading documents...</p>
  </div>
</div>

<div class="modal-body" ng-if="!documentsLoading && noDocuments">
  <p class="text-muted">No documents found for this FAQ.</p>
</div>

<div class="modal-footer">
  <button class="btn btn-default" ng-click="cancel()">Close</button>
</div>
