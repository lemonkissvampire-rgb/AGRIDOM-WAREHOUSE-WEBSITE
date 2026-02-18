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
					<h4 class='fieldBlockHeader' style="margin-top:5px;">Spray Report Table</h4>
				</div>
			</div>
			<div class="lineitemTableContainer">
				<table class="table table-bordered" id="lineItemTabSprayReportTable">
					<tr>
						<td style="text-align:center"><strong>TOOLS</strong></td>
						<td class="col-sm-1" style="text-align:center"><strong>Load No</strong></td>
						<td class="col-sm-1" style="text-align:center"><strong>Loading Time</strong></td>
						<td class="col-sm-1" style="text-align:center"><strong>Take-Off Time</strong></td>
						<td class="col-sm-1" style="text-align:center"><strong>Landing Time</strong></td>
						<td class="col-sm-1" style="text-align:center"><strong>Flying Time</strong></td>
						<td class="col-sm-1" style="text-align:center"><strong>Operation Time</strong></td>
						<td class="col-sm-1" style="text-align:center"><strong>Actual Sprayed (Running Total-Has)</strong></td>
						<td class="col-sm-1" style="text-align:center; width:10px"><strong>Include Adding (Actual Sprayed)</strong></td>
						<td class="col-sm-1" style="text-align:center"><strong>Total Volume Loaded</strong></td>
						<td class="col-sm-1" style="text-align:center"><strong>Actual Volume Sprayed per Load</strong></td>
						<td class="col-sm-1" style="text-align:center"><strong>Battery No</strong></td>
					</tr>
					{if empty($SPRAYREPORT_TABLE)}
						<tr>
							<td style="text-align:center;">
								<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
								&nbsp;
								<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
							</td>
							<td style="text-align:center;padding-top:12px"><strong name="load_no1">1</strong><input type="hidden" name="input_load_no1" value="1"></td>
							<td> <input type="text" class="form-control" data-rule-integer value="" name="loading_time1"> </td>
							<td>
								<div style="width: 130px; display: flex; align-items: center;">
									<input type="text" data-format="12" class="timepicker-default form-control ui-timepicker-input" value="" data-rule-time="true" autocomplete="off" style="max-width: calc(100% - 30px);" name="take_off_time1">
									<span class="input-group-addon" style="width: 30px; text-align: center;"><i class="fa fa-clock-o"></i></span>
								</div>
							</td>
							<td>
								<div style="width: 130px; display: flex; align-items: center;">
									<input type="text" data-format="12" class="timepicker-default form-control ui-timepicker-input" value="" data-rule-time="true" autocomplete="off" style="max-width: calc(100% - 30px);" name="landing_time1">
									<span class="input-group-addon" style="width: 30px; text-align: center;"><i class="fa fa-clock-o"></i></span>
								</div>
							</td>
							<td> <input type="text" class="form-control" data-rule-integer value="" name="flying_time1"> </td>
							<td> <input type="text" class="form-control" data-rule-integer value="" name="operation_time1"> </td>
							<td> <input type="text" class="form-control" data-rule-integer value="" name="actual_sprayed1"></td>
							<td style="text-align: center; vertical-align: middle;"> <input type="checkbox" name="actual_sprayed_include_adding1"></td>
							<td> <input type="text" class="form-control" data-rule-integer value="" name="total_volume_loaded1"> </td>
							<td> <input type="text" class="form-control" data-rule-integer value="" name="actual_volume_sprayed_per_load1"> </td>
							<td> <input type="text" class="form-control" value="" name="battery_no1"> </td>
						</tr>
					{else}
						{foreach $SPRAYREPORT_TABLE as $row}
						<tr>
							<td style="text-align:center;">
								<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
								&nbsp;
								<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
							</td>
							<td style="text-align:center;padding-top:12px"><strong name="load_no{$row['load_no']}">{$row['load_no']}</strong><input type="hidden" name="input_load_no{$row['load_no']}" value="{$row['load_no']}"></td>
							<td> <input type="text" class="form-control" data-rule-integer value="{$row['loading_time']}" name="loading_time{$row['load_no']}"></td>
							<td>
								<div style="width: 130px; display: flex; align-items: center;">
									<input type="text" data-format="12" class="timepicker-default form-control ui-timepicker-input" value="{$row['take_off_time']}" data-rule-time="true" autocomplete="off" style="max-width: calc(100% - 30px);" name="take_off_time{$row['load_no']}">
									<span class="input-group-addon" style="width: 30px; text-align: center;"><i class="fa fa-clock-o"></i></span>
								</div>
							</td>
							<td>
								<div style="width: 130px; display: flex; align-items: center;">
									<input type="text" data-format="12" class="timepicker-default form-control ui-timepicker-input" value="{$row['landing_time']}" data-rule-time="true" autocomplete="off" style="max-width: calc(100% - 30px);" name="landing_time{$row['load_no']}">
									<span class="input-group-addon" style="width: 30px; text-align: center;"><i class="fa fa-clock-o"></i></span>
								</div>
							</td>
							<td> <input type="text" class="form-control" data-rule-integer value="{$row['flying_time']}" name="flying_time{$row['load_no']}"> </td>
							<td> <input type="text" class="form-control" data-rule-integer value="{$row['operation_time']}" name="operation_time{$row['load_no']}"> </td>
							<td> <input type="text" class="form-control" data-rule-integer value="{$row['actual_sprayed']}" name="actual_sprayed{$row['load_no']}"> </td>
							<td style="text-align: center; vertical-align: middle;"> <input type="checkbox" {if $row['actual_sprayed_include_adding'] == '1'}checked{/if} name="actual_sprayed_include_adding{$row['load_no']}"></td>
							<td> <input type="text" class="form-control" data-rule-integer value="{$row['total_volume_loaded']}" name="total_volume_loaded{$row['load_no']}"> </td>
							<td> <input type="text" class="form-control" data-rule-integer value="{$row['actual_volume_sprayed_per_load']}" name="actual_volume_sprayed_per_load{$row['load_no']}"> </td>
							<td> <input type="text" class="form-control" value="{$row['battery_no']}" name="battery_no{$row['load_no']}"> </td>
						</tr>
						{/foreach}
					{/if}
					{if empty($SPRAYREPORT_TABLE_TOTALS)}
						<tr id="lineItemTabSprayReportTableTotals">
							<td style="text-align:center;"></td>
							<td style="text-align:center;padding-top:12px"><strong>TOTAL</strong></td>
							<td> <input type="text" class="form-control" data-rule-integer readonly value="" name="loading_time_total"> </td>
							<td></td>
							<td></td>
							<td> <input type="text" class="form-control" data-rule-integer readonly value="" name="flying_time_total"> </td>
							<td> <input type="text" class="form-control" data-rule-integer readonly value="" name="operation_time_total"> </td>
							<td> <input type="text" class="form-control" data-rule-integer readonly value="" name="actual_sprayed_total"> </td>
							<td> </td>
							<td> <input type="text" class="form-control" data-rule-integer readonly value="" name="total_volume_loaded_total"> </td>
							<td> <input type="text" class="form-control" data-rule-integer readonly value="" name="actual_volume_sprayed_per_load_total"> </td>
							<td> </td>
						</tr>
					{else}
						{foreach $SPRAYREPORT_TABLE_TOTALS as $total}
						<tr id="lineItemTabSprayReportTableTotals">
							<td style="text-align:center;"></td>
							<td style="text-align:center;padding-top:12px"><strong>TOTAL</strong></td>
							<td> <input type="text" class="form-control" data-rule-integer readonly value="{$total['loading_time_total']}" name="loading_time_total"> </td>
							<td></td>
							<td></td>
							<td> <input type="text" class="form-control" data-rule-integer readonly value="{$total['flying_time_total']}" name="flying_time_total"> </td>
							<td> <input type="text" class="form-control" data-rule-integer readonly value="{$total['operation_time_total']}" name="operation_time_total"> </td>
							<td> <input type="text" class="form-control" data-rule-integer readonly value="{$total['actual_sprayed_total']}" name="actual_sprayed_total"> </td>
							<td> </td>
							<td> <input type="text" class="form-control" data-rule-integer readonly value="{$total['total_volume_loaded_total']}" name="total_volume_loaded_total"> </td>
							<td> <input type="text" class="form-control" data-rule-integer readonly value="{$total['actual_volume_sprayed_per_load_total']}" name="actual_volume_sprayed_per_load_total"> </td>
							<td> </td>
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
						<button type="button" class="btn btn-default" id="addSprayReportTableEntry" data-module-name="SprayingReports" >
							<i class="fa fa-plus"></i>&nbsp;&nbsp;<strong>ADD ENTRY</strong>
						</button>
					</span>
				</div>
			</div>
		</div>
		<br>
</div>

<script>

$(document).ready(function() {

	// Event listener for the "Delete" icon
	$(document).on('click', '.deleteRow', function() {
		$(this).closest('tr').remove();

		// Increment existing loadNo ids
		var index = 0;
		$('td strong[name^="load_no"]').each(function() {
			index++;
			// Increment loadNo ids
			$(this).text(index);
			$(this).attr('name', 'load_no' + index);

			var trElement = $(this).closest('tr');

			// Set the name attribute of the input elements
			trElement.find('input[name^="input_load_no"]').attr('name', 'input_load_no' + index);
			trElement.find('input[name^="input_load_no"]').val(index);

			trElement.find('input[name^="loading_time"]').attr('name', 'loading_time' + index);
			trElement.find('input[name^="take_off_time"]').attr('name', 'take_off_time' + index);
			trElement.find('input[name^="landing_time"]').attr('name', 'landing_time' + index);
			trElement.find('input[name^="flying_time"]').attr('name', 'flying_time' + index);
			trElement.find('input[name^="operation_time"]').attr('name', 'operation_time' + index);
			trElement.find('input[name^="actual_sprayed"]').attr('name', function(i, attr) {
				if (attr.startsWith('actual_sprayed_include_adding')) {
					return 'actual_sprayed_include_adding' + index;
				} else if (attr.startsWith('actual_sprayed')) {
					return 'actual_sprayed' + index;
				}
			});
			trElement.find('input[name^="total_volume_loaded"]').attr('name', 'total_volume_loaded' + index);
			trElement.find('input[name^="actual_volume_sprayed_per_load"]').attr('name', 'actual_volume_sprayed_per_load' + index);
			trElement.find('input[name^="battery_no"]').attr('name', 'battery_no' + index);
		});

		$('input[name^="loading_time"]').trigger("change");
		$('input[name^="flying_time"]').trigger("change");
		$('input[name^="operation_time"]').trigger("change");
		$('input[name^="actual_sprayed"]').trigger("change");
		$('input[name^="total_volume_loaded"]').trigger("change");
		$('input[name^="actual_volume_sprayed_per_load"]').trigger("change");
	});

	// Enable sorting for the existing rows
	$("#lineItemTabSprayReportTable tbody").sortable({
		handle: ".drag-handle",
		axis: "y",
		cursor: "grabbing",
		containment: "#lineItemTabSprayReportTable", // Restrict dragging within the table
		update: function(event, ui) {
			// Increment existing loadNo ids
			var index = 0;
			$('td strong[name^="load_no"]').each(function() {
				index++;
				// Increment loadNo ids
				$(this).text(index);
				$(this).attr('name', 'load_no' + index);

				var trElement = $(this).closest('tr');

				// Set the name attribute of the input elements
				trElement.find('input[name^="input_load_no"]').attr('name', 'input_load_no' + index);
				trElement.find('input[name^="input_load_no"]').val(index);

				trElement.find('input[name^="loading_time"]').attr('name', 'loading_time' + index);
				trElement.find('input[name^="take_off_time"]').attr('name', 'take_off_time' + index);
				trElement.find('input[name^="landing_time"]').attr('name', 'landing_time' + index);
				trElement.find('input[name^="flying_time"]').attr('name', 'flying_time' + index);
				trElement.find('input[name^="operation_time"]').attr('name', 'operation_time' + index);
				trElement.find('input[name^="actual_sprayed"]').attr('name', function(i, attr) {
					if (attr.startsWith('actual_sprayed_include_adding')) {
						return 'actual_sprayed_include_adding' + index;
					} else if (attr.startsWith('actual_sprayed')) {
						return 'actual_sprayed' + index;
					}
				});
				trElement.find('input[name^="total_volume_loaded"]').attr('name', 'total_volume_loaded' + index);
				trElement.find('input[name^="actual_volume_sprayed_per_load"]').attr('name', 'actual_volume_sprayed_per_load' + index);
				trElement.find('input[name^="battery_no"]').attr('name', 'battery_no' + index);

				$('input[name^="actual_sprayed"]').trigger("change");
			});
		}
	});

	$(document).on("click", ".drag-handle img", function(e) {
		e.stopPropagation();
	});
});

</script>