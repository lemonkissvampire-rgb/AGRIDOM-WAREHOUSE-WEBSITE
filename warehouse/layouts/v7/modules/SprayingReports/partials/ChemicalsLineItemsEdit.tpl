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
					<h4 class='fieldBlockHeader' style="margin-top:5px;">Chemical Details</h4>
				</div>
			</div>
			<div class="lineitemTableContainer">
				<table class="table table-bordered" id="lineItemTabChemicals">
					<tr>
						<td><strong>TOOLS</strong></td>
						<td class="col-sm-4"><strong>Chemical Name</strong></td>
						<td class="col-sm-4"><strong>Rate per Hectare</strong></td>
						<td class="col-sm-4"><strong>Quantity</strong></td>
					</tr>
					<select id="chemicalNameOptions" class="inputElement select2" type="picklist" data-selected-value tabindex="-1" style="display:none">
						{foreach from=$CHEMICAL_NAMES key=key item=chemical_option}
							<option>{$chemical_option["name"]}</option>
						{/foreach}
					</select>
					{if empty($SPRAYREPORT_CHEMICALS)}
						<tr>
							<td style="text-align:center;">
								<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
								&nbsp;
								<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
							</td>
							<td>
							<select id="chemicalNameTemplate" class="inputElement select2" type="picklist" data-selected-value tabindex="-1" name="chemical_name[]">
								{foreach from=$CHEMICAL_NAMES key=key item=chemical_option}
									<option>{$chemical_option["name"]}</option>
								{/foreach}
							</select>
							</td>
							<td><input type="text" class="form-control" name="rate_per_hectare[]"></td>
							<td><input type="text" class="form-control" name="quantity[]"></td>
						</tr>
					{else}
						{foreach $SPRAYREPORT_CHEMICALS as $chemical}
						<tr>
							<td style="text-align:center;">
								<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>
								&nbsp
								<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">
							</td>
							<td>
							<select id="chemicalNameTemplate" class="inputElement select2" type="picklist" data-selected-value tabindex="-1" name="chemical_name[]">
								{foreach from=$CHEMICAL_NAMES key=key item=chemical_option}
									<option{if $chemical_option["name"] == $chemical["name"]} selected{/if}>
										{$chemical_option["name"]}
									</option>
								{/foreach}
								{if not $chemical["in_picklist"]}
									<option selected>{$chemical["name"]}</option>
								{/if}
							</select>
							</td>
							<td><input type="text" class="form-control" name="rate_per_hectare[]" value="{$chemical["rate_per_hectare"]}"></td>
							<td><input type="text" class="form-control" name="quantity[]" value="{$chemical["quantity"]}"></td>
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
						<button type="button" class="btn btn-default" id="addChemical" data-module-name="SprayingReports" >
							<i class="fa fa-plus"></i>&nbsp;&nbsp;<strong>ADD CHEMICAL</strong>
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
	});

	// Enable sorting for the existing rows
	$("#lineItemTabChemicals tbody").sortable({
		handle: ".drag-handle",
		axis: "y",
		cursor: "grabbing",
		containment: "#lineItemTabChemicals" // Restrict dragging within the table
	});

	$(document).on("click", ".drag-handle img", function(e) {
		e.stopPropagation();
	});
});

</script>