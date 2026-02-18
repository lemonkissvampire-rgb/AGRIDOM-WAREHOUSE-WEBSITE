{*<!--
/*********************************************************************************
** The contents of this file are subject to the vtiger CRM Public License Version 1.0
* ("License"); You may not use this file except in compliance with the License
* The Original Code is: vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
********************************************************************************/
-->*}

{strip}

<div name='editContent'>
	<div class='fieldBlockContainer'>
		<div class="row">
			<div class="col-sm-3">
				<h4 class='fieldBlockHeader' style="margin-top:5px;">Aircraft Details</h4>
			</div>
		</div>
		<div class="lineitemTableContainer">
			<table class="table table-bordered" id="lineItemTabAircrafts">
				<tr>
					<td><strong>TOOLS</strong></td>
					<td class="col-sm-4"><strong>Aircraft Type</strong></td>
					<td class="col-sm-4"><strong>RPU Number</strong></td>
					<td class="col-sm-4"><strong>Total Area Treated</strong></td>
				</tr>
				{assign var=FIELD_MODEL value=$MODULE_MODEL->getField('operationsaircrafttype')}
				{assign var=FIELD_INFO value=$FIELD_MODEL->getFieldInfo()}
				{assign var=PICKLIST_VALUES value=$FIELD_INFO['editablepicklistvalues']}
				<select id="aircraftTypeTemplate" class="inputElement select2" type="picklist" data-selected-value tabindex="-1" style="display:none">
					<option value="">Select an Option</option>
					{foreach from=$PICKLIST_VALUES key=key item=drone_type_option}
						<option value="{$drone_type_option}">{$drone_type_option}</option>
					{/foreach}
				</select>
				{assign var=FIELD_MODEL value=$MODULE_MODEL->getField('operationsaircraftrpuno')}
				{assign var=FIELD_INFO value=$FIELD_MODEL->getFieldInfo()}
				{assign var=PICKLIST_VALUES value=$FIELD_INFO['editablepicklistvalues']}
				<select id="aircraftRpuNoTemplate" class="inputElement select2" type="picklist" data-selected-value tabindex="-1" style="display:none">
					<option value="">Select an Option</option>
					{foreach from=$PICKLIST_VALUES key=key item=drone_rpu_no_option}
						<option value="{$drone_rpu_no_option}">{$drone_rpu_no_option}</option>
					{/foreach}
				</select>
				{if empty($SPRAYREPORT_AIRCRAFTS)}
					<tr>
						<td style="text-align:center;">
							<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
							&nbsp;
							<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
						</td>
						<td>
							{assign var=FIELD_MODEL value=$MODULE_MODEL->getField('operationsaircrafttype')}
							{assign var=FIELD_INFO value=$FIELD_MODEL->getFieldInfo()}
							{assign var=PICKLIST_VALUES value=$FIELD_INFO['editablepicklistvalues']}
							<select class="inputElement select2" type="picklist" data-selected-value tabindex="-1" name="drone_type[]">
								<option value="">Select an Option</option>
								{foreach from=$PICKLIST_VALUES key=key item=drone_type_option}
									<option value="{$drone_type_option}">{$drone_type_option}</option>
								{/foreach}
							</select>
						</td>
						<td>
							{assign var=FIELD_MODEL value=$MODULE_MODEL->getField('operationsaircraftrpuno')}
							{assign var=FIELD_INFO value=$FIELD_MODEL->getFieldInfo()}
							{assign var=PICKLIST_VALUES value=$FIELD_INFO['editablepicklistvalues']}
							<select class="inputElement select2" type="picklist" data-selected-value tabindex="-1" name="drone_rpu_no[]">
								<option value="">Select an Option</option>
								{foreach from=$PICKLIST_VALUES key=key item=drone_rpu_no_option}
									<option value="{$drone_rpu_no_option}">{$drone_rpu_no_option}</option>
								{/foreach}
							</select>
						</td>
						<td>
							<input type="text" class="form-control" name="drone_total_area_treated[]">
						</td>
					</tr>
				{else}
					{foreach $SPRAYREPORT_AIRCRAFTS as $AIRCRAFT}
						<tr>
							<td style="text-align:center;">
								<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
								&nbsp;
								<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
							</td>
							<td>
								{assign var=FIELD_MODEL value=$MODULE_MODEL->getField('operationsaircrafttype')}
								{assign var=FIELD_INFO value=$FIELD_MODEL->getFieldInfo()}
								{assign var=PICKLIST_VALUES value=$FIELD_INFO['editablepicklistvalues']}
								<select class="inputElement select2" type="picklist" data-selected-value tabindex="-1" name="drone_type[]">
									<option value="">Select an Option</option>
									{if !(isset($PICKLIST_VALUES[$AIRCRAFT['aircraft_type']]))}
										<option value="{$AIRCRAFT['aircraft_type']}" selected>{$AIRCRAFT['aircraft_type']}</option>
									{/if}
									{foreach from=$PICKLIST_VALUES key=key item=drone_type_option}
										<option value="{$drone_type_option}" {if $drone_type_option eq $AIRCRAFT['aircraft_type']}selected{/if}>
											{$drone_type_option}
										</option>
									{/foreach}
								</select>
							</td>
							<td>
								{assign var=FIELD_MODEL value=$MODULE_MODEL->getField('operationsaircraftrpuno')}
								{assign var=FIELD_INFO value=$FIELD_MODEL->getFieldInfo()}
								{assign var=PICKLIST_VALUES value=$FIELD_INFO['editablepicklistvalues']}
								<select class="inputElement select2" type="picklist" data-selected-value tabindex="-1" name="drone_rpu_no[]">
									{if !(isset($PICKLIST_VALUES[$AIRCRAFT['rpu_no']]))}
										<option value="{$AIRCRAFT['rpu_no']}" selected>{$AIRCRAFT['rpu_no']}</option>
									{/if}
									<option value="">Select an Option</option>
									{foreach from=$PICKLIST_VALUES key=key item=drone_rpu_no_option}
										<option value="{$drone_rpu_no_option}" {if $drone_rpu_no_option eq $AIRCRAFT['rpu_no']}selected{/if}>{$drone_rpu_no_option}</option>
									{/foreach}
								</select>
							</td>
							<td>
								<input type="text" class="form-control" name="drone_total_area_treated[]" value="{$AIRCRAFT['total_area_treated']}">
							</td>
						</tr>
					{/foreach}
				{/if}
			</table>
		</div>
	</div>
	<br>
	<div>
		<div>
			<div class="btn-toolbar" style="margin-left: 30px;">
				<span class="btn-group">
					<button type="button" class="btn btn-default" id="addAircraft" data-module-name="SprayingReports" >
						<i class="fa fa-plus"></i>&nbsp;&nbsp;<strong>ADD AIRCRAFT</strong>
					</button>
				</span>
			</div>
		</div>
	</div>
	<br>
</div>
<script>
$(document).ready(function() {

	// Enable sorting for the existing rows
	$("#lineItemTabAircrafts tbody").sortable({
		handle: ".drag-handle",
		axis: "y",
		cursor: "grabbing",
		containment: "#lineItemTabAircrafts" // Restrict dragging within the table
	});

	$(document).on("click", ".drag-handle img", function(e) {
		e.stopPropagation();
	});
});
</script>
