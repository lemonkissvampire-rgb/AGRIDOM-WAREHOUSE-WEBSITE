<div class="modal-header">
	<div class="row">
		<div class="col-lg-9 col-md-9 col-sm-9 col-xs-9">
			<h3 class="modal-title">Create Ticket</h3>
		</div>
		<div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close" ng-click="cancel()">
				<span aria-hidden="true">x</span>
				<span>&nbsp;</span>
			</button>
		</div>
	</div>
</div>

<div class="modal-body" ng-if="!scope.loadingTicket">
	<form class="form col-lg-12 col-md-12 col-sm-12 col-xs-12" name="ticketForm">
		<div class="row">
			<!-- Subject -->
			<div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<label>Subject <span class="text-danger">*</span></label>
				<input type="text" class="form-control" ng-model="data.ticketSubject" placeholder="Company - Issue (Ex: AgriDOM - T50 Repair)" required>
			</div>
		</div>

		<div class="row">
			<!-- Priority -->
			<div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-6">
				<label>Priority <span class="text-danger">*</span></label>
				<select class="form-control" ng-model="data.ticketPriority" ng-options="priority for priority in ticketPriorities track by priority" required>
					<option value="">Select Priority</option>
				</select>
			</div>

			<!-- Category -->
			<div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-6">
				<label>Category <span class="text-danger">*</span></label>
				<select class="form-control" ng-model="data.ticketCategory" ng-options="category for category in ticketCategories track by category" required>
					<option value="">Select Category</option>
				</select>
			</div>
		</div>

		<div class="row">
			<!-- Description -->
			<div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
				<label>Description <span class="text-danger">*</span></label>
				<textarea class="form-control" ng-model="data.ticketDescription" required rows="4" 
					placeholder="Enter detailed description">
				</textarea>
			</div>
		</div>
		
		<div class="form-group text-right col-lg-12 col-md-12 col-sm-12 col-xs-12">
			<button type="submit" class="btn btn-primary" ng-click="saveTicket(data)" ng-disabled="ticketForm.$invalid">Submit</button>
			<button class="btn btn-default" ng-click="cancel()" style="margin-left:5px">Cancel</button>
		</div>
	</form>
</div>
