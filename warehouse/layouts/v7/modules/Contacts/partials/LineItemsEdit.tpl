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
					<h4 class='fieldBlockHeader' style="margin-top:5px;">List of Aircrafts</h4>
				</div>
			</div>
			<div class="lineitemTableContainer" style="overflow-x: hidden; max-width: 100%;">
				<table class="table table-bordered" id="lineItemTabAircrafts">
					<tr>
						<td><strong>TOOLS</strong></td>
						<td><strong>Aircraft Type</strong></td>
						<td><strong>Aircraft Serial No</strong></td>
						<td><strong>Activation Date</strong></td>
						<td><strong>RPU No</strong></td>
						<td><strong>Registration Date</strong></td>
						<td><strong>Insurance Date</strong></td>
					</tr>
					<select id="aircraftTypeOptions" class="inputElement select2" type="picklist" data-selected-value tabindex="-1" style="display:none;">
						{foreach from=$AIRCRAFT_TYPES key=key item=aircraftType}
							<option>{$aircraftType["aircraft_type"]}</option>
						{/foreach}
					</select>
					{if empty($CUSTOMER_ASSETS)}
						<tr>
							<td style="text-align:center;">
								<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
								&nbsp;
								<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
							</td>
							<td style="max-width:170px">
								<select style="width:160px" id="aircraftTypeTemplate" class="inputElement select2" type="picklist" data-selected-value tabindex="-1" name="aircraft_type[]">
									{foreach from=$AIRCRAFT_TYPES key=key item=aircraftType}
										<option>{$aircraftType["aircraft_type"]}</option>
									{/foreach}
								</select>
							</td>
							<td><input type="text" class="form-control" name="aircraft_serial_no[]"></td>
							<td style="max-width:170px">
								<div class="input-group" style="display: flex; align-items: left; text-align: left;">
									<input style="width:130px" type="text" class="dateField form-control" name="activation_date[]">
									<span style="width:30px" class="input-group-addon">
										<i class="fa fa-calendar"></i>
									</span>
								</div>
							</td>
							<td><input type="text" class="form-control" name="rpu_no[]"></td>
							<td style="max-width:170px">
								<div class="input-group" style="display: flex; align-items: left; text-align: left;">
									<input style="width:130px" type="text" class="dateField form-control" name="registration_date[]">
									<span style="width:30px" class="input-group-addon">
										<i class="fa fa-calendar"></i>
									</span>
								</div>
							</td>
							<td style="max-width:170px">
								<div class="input-group" style="display: flex; align-items: left; text-align: left;">
									<input style="width:130px" type="text" class="dateField form-control" name="insurance_date[]">
									<span style="width:30px" class="input-group-addon">
										<i class="fa fa-calendar"></i>
									</span>
								</div>
							</td>
						</tr>
					{else}
						{foreach $CUSTOMER_ASSETS as $asset}
						<tr>
							<td style="text-align:center;">
								<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
								&nbsp
								<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
							</td>
							<td style="max-width:170px">
							<select style="width:160px" id="aircraftTypeTemplate" class="inputElement select2" type="picklist" tabindex="-1" name="aircraft_type[]">
								{foreach from=$AIRCRAFT_TYPES key=key item=aircraftType}
									<option{if $aircraftType["aircraft_type"] == $asset["aircraft_type"]} selected{/if}>
										{$aircraftType["aircraft_type"]}
									</option>
								{/foreach}
							</select>
							</td>
							<td><input type="text" class="form-control" name="aircraft_serial_no[]" value="{$asset["aircraft_serial_no"]}"></td>
							<td style="max-width:170px">
								<div class="input-group" style="display: flex; align-items: left; text-align: left;">
									<input style="width:130px" type="text" class="dateField form-control" name="activation_date[]" value="{$asset["activation_date"]}">
									<span style="width:30px" class="input-group-addon">
										<i class="fa fa-calendar">
										</i>
									</span>
								</div>
							</td>
							<td><input type="text" class="form-control" name="rpu_no[]" value="{$asset["rpu_no"]}"></td>
							<td style="max-width:170px">
								<div class="input-group" style="display: flex; align-items: left; text-align: left;">
									<input style="width:130px" type="text" class="dateField form-control" name="registration_date[]" value="{$asset["registration_date"]}">
									<span style="width:30px" class="input-group-addon">
										<i class="fa fa-calendar">
										</i>
									</span>
								</div>
							</td>
							<td style="max-width:170px">
								<div class="input-group" style="display: flex; align-items: left; text-align: left;">
									<input style="width:130px" type="text" class="dateField form-control" name="insurance_date[]" value="{$asset["insurance_date"]}">
									<span style="width:30px" class="input-group-addon">
										<i class="fa fa-calendar">
										</i>
									</span>
								</div>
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
						<button type="button" class="btn btn-default" id="addAircraft" data-module-name="Products" >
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

	var count = 0;
	var clonedAircraftTypeOptions = $('#aircraftTypeOptions').html();

	// Assuming your datepicker input has the class 'dateField'
	var dateFormat = $(".dateField").data('date-format');

	// Event listener for the "Delete" icon
	$(document).on('click', '.deleteRow', function() {
		$(this).closest('tr').remove();
	});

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

	$('#addAircraft').on('click', function() {

		// Construct the new row with the populated <select> options
		var newRow = '<tr>' +
		'<td style="text-align:center;">' +
		'<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>' +
		'&nbsp;' +
		'<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">' +
		'</td>' +
		'<td style="max-width:170px">' +
		'<select style="width:160px" class="inputElement select2" type="picklist" data-selected-value tabindex="-1" name="aircraft_type[]">' +
		clonedAircraftTypeOptions +
		'</select>' +
		'</td>' +
		'<td><input type="text" class="form-control" name="aircraft_serial_no[]"></td>' +
		'<td style="max-width:170px">' +
		'<div class="input-group" style="display: flex; align-items: left; text-align: left;">' +
		'<input style="width:130px" type="text" class="dateField form-control" name="activation_date[]">' +
		'<span style="width:30px" class="input-group-addon">' +
		'<i class="fa fa-calendar"></i>' +
		'</span>' +
		'</div>' +
		'</td>' +
		'<td><input type="text" class="form-control" name="rpu_no[]"></td>' +
		'<td style="max-width:170px">' +
		'<div class="input-group" style="display: flex; align-items: left; text-align: left;">' +
		'<input style="width:130px" type="text" class="dateField form-control" name="registration_date[]">' +
		'<span style="width:30px" class="input-group-addon">' +
		'<i class="fa fa-calendar"></i>' +
		'</span>' +
		'</div>' +
		'</td>' +
		'<td style="max-width:170px">' +
		'<div class="input-group" style="display: flex; align-items: left; text-align: left;">' +
		'<input style="width:130px" type="text" class="dateField form-control" name="insurance_date[]">' +
		'<span style="width:30px" class="input-group-addon">' +
		'<i class="fa fa-calendar"></i>' +
		'</span>' +
		'</div>' +
		'</td>' +
		'</tr>';

		// Append the new row to the table
		$('#lineItemTabAircrafts tbody').append(newRow);

		// Initialize Select2 for the new select element
		$('#lineItemTabAircrafts tbody').find('select.select2').select2();

		// Initialize Bootstrap-datepicker on elements with class 'dateField'
		$(".dateField").datepicker({
			todayHighlight: true,
			todayBtn: true,
			clearBtn: true,
			format: dateFormat
		});

	});
});

</script>