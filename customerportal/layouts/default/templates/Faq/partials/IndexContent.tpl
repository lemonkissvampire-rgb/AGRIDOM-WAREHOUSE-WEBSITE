{*+**********************************************************************************
* Better FAQ IndexContent Template
************************************************************************************}
{literal}
<div style="margin:40px">
	<div class="faq-container container-fluid">
		<div class="row">
			<div class="input-group col-lg-8 col-md-8 col-sm-8 col-xs-8">
				<input type="text"
						ng-model="searchQ.keyword"
						class="form-control"
						placeholder="Search">

				<!-- Decorative magnifying glass -->
				<span class="input-group-addon">
					<i class="glyphicon glyphicon-search"></i>
				</span>
				<span class="input-group-btn" style="margin-left:10px">
					<button class="btn btn-default" type="button" ng-click="refreshFaqs()">
						Refresh
					</button>
				</span>
			</div>
		</div>

		<br><br>
		<div class="row">
			<div class="col-lg-12 col-md-12 col-sm-8 col-xs-8">
				<hr class="hrHeader">
			</div>
		</div>
		<br>

		<div class="row">
			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<h4 class="mb-3">Top Questions</h4>
			</div>				
		</div>
		<br>
		<div class="row">
			<div class="panel-group col-lg-9 col-md-9 col-sm-8 col-xs-8">
				<accordion close-others="true">
					<accordion-group ng-repeat="record in faqRecords"
									is-open="record.isOpen">
						<accordion-heading>
							<b class="text-primary" id="{{record.id}}">{{record.question}}</b>
						</accordion-heading>
						<div class="faq-answer">
							<p style="white-space:pre-line;">{{record.faq_answer}}</p>
							<div class="faq-actions text-right">
								<a class="text-primary" ng-click="fetchDocuments(record.id)">{{documentsModuleLabel}}</a>
								<span ng-if="record.hasComments">
									&nbsp;|&nbsp;
									<a class="text-primary" ng-click="fetchComments(record.id)" translate="ModComments"></a>
								</span>
							</div>
						</div>
					</accordion-group>
				</accordion>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-12 col-md-12 col-sm-8 col-xs-8">
				<a ng-if="moreRecords" ng-click="loadFaqPage(faqPageNo)" class="btn btn-link">{{'More FAQs'|translate}}...</a>
				<p ng-if="noFaq" class="text-muted">{{'No FAQs found'|translate}}</p>
			</div>
		</div>
		</div>
		</div>
	</div>
</div>
{/literal}
