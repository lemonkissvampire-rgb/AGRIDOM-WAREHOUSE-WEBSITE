/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Edit_Js("SprayingReports_Edit_Js", {}, {

	custNonVAT : 0,

	/**
	 * Function which will register event for Reference Fields Selection
	 */
	registerReferenceSelectionEvent: function (container) {
		var self = this;

		jQuery('input[name="contact_id"]', container).on(Vtiger_Edit_Js.referenceSelectionEvent, function (e, data) {
			self.customerReferenceSelectionEventHandler(data, container);
		});
	},

	/**
	 * Reference Fields Selection Event Handler
	 */
	customerReferenceSelectionEventHandler: function (data, container) {
		var self = this;

		if (data['selectedName']) {

			var customerId = data['record'];

			var dataUrl = "index.php?module=SprayingReports&action=getCustomerDetails&contactNameId=" + customerId;
			app.request.get({ 'url': dataUrl }).then(
				function (error, data) {
					if (error == null) {
						SprayingReports_Edit_Js.custNonVAT = parseInt(data.customerNonVAT);
						if (data.customerAccountId > 0) {
							jQuery('input[name="account_id"]', container).val(data.customerAccountId);
							jQuery('input[name="account_id_display"]', container).val(data.customerAccountName);
						}
						else {
							jQuery('input[name="account_id"]', container).val(0);
							jQuery('input[name="account_id_display"]', container).val("");
						}

						if (data.customerIsSubcon == 1) {
							if (data.customerSubconRate > 0) {
								$("#SprayingReports_editView_fieldName_cf_1525").val(data.customerSubconRate);
							}
							else {
								$("#SprayingReports_editView_fieldName_cf_1525").val('');
							}
						}
						else {
							$("#SprayingReports_editView_fieldName_cf_1525").val('');
						}

						if (data.customerFarmName.trim()) {
							$("#SprayingReports_editView_fieldName_farm_name").val(data.customerFarmName);
						}
						else {
							$("#SprayingReports_editView_fieldName_farm_name").val("");
						}

						if (data.customerDeliveryRate > 0) {
							$("#SprayingReports_editView_fieldName_delivery_rate").val(data.customerDeliveryRate);
						}

						if (data.customerRate > 0) {
							$("#SprayingReports_editView_fieldName_rate").val(data.customerRate);

							if ($("#SprayingReports_editView_fieldName_rate").val() > 0 && $("#SprayingReports_editView_fieldName_total_area_treated").val() > 0) {
								var amount = $("#SprayingReports_editView_fieldName_total_area_treated").val() * $("#SprayingReports_editView_fieldName_rate").val();
								var roundedAmount = amount;
								$("#SprayingReports_editView_fieldName_amount").val(roundedAmount);
								var vat = 0;
								var roundedVat = 0;
								if (SprayingReports_Edit_Js.custNonVAT == 0) {
									vat = $("#SprayingReports_editView_fieldName_amount").val() * 0.12;
									roundedVat = vat;
								}
								$("#SprayingReports_editView_fieldName_vat").val(roundedVat);
								var revenue = parseFloat($("#SprayingReports_editView_fieldName_amount").val()) + parseFloat($("#SprayingReports_editView_fieldName_vat").val());
								var roundedRevenue = revenue;
								$("#SprayingReports_editView_fieldName_revenue").val(roundedRevenue);
							}
						}

						if (data.customerAddress.trim()) {
							$("#SprayingReports_editView_fieldName_farm_location").val(data.customerAddress);
						}
						else {
							$("#SprayingReports_editView_fieldName_farm_location").val("");
						}

						// Set the new options HTML to the #chemicalNameOptions select element
						$('#chemicalNameOptions').html('');

						// Iterate through all elements with the name "rate_per_hectare[]"
						$('select#chemicalNameTemplate').each(function (index, element) {
							// Get the text of the currently selected option
							var selectedText = $(this).find(":selected").text();

							// Set the new options HTML to the current select element
							$(this).html("<option selected>" + selectedText + "</option>");
						});

						if (data.customerChemicals.length > 0) {

							// Set the new options HTML to the #chemicalNameOptions select element
							$('#chemicalNameOptions').html(self.getSelectOptions(data.customerChemicals, data.customerChemicals[0].name));

							// Iterate through all elements with the name "rate_per_hectare[]"
							$('select#chemicalNameTemplate').each(function (index, element) {
								// Get the text of the currently selected option
								var selectedText = $(this).find(":selected").text();

								// Set the new options HTML to the current select element
								$(this).html(self.getSelectOptions(data.customerChemicals, selectedText));
							});

							var message = "Overwrite the Spray Report Chemicals with the Default Customer Chemicals?"
							app.helper.showConfirmationBox({ 'message': message }).then(function (e) {

								// Clear existing rows except the header row
								$('#lineItemTabChemicals tbody tr:not(:first-child)').remove();

								// Iterate through the chemicals array and append rows to the table
								for (var i = 0; i < data.customerChemicals.length; i++) {
									var chemical = data.customerChemicals[i];

									var newRow = $('<tr>');

									newRow.append('<td style="text-align:center;">' +
										'<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>' +
										'&nbsp' +
										'<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">' +
										'</td>');

									newRow.append('<td>' +
										'<select id="chemicalNameTemplate" class="inputElement select2" type="picklist" data-selected-value tabindex="-1" name="chemical_name[]">' +
										self.getSelectOptions(data.customerChemicals, chemical.name) + // Populate options based on chemical names
										'</select>' +
										'</td>');

									newRow.append('<td><input type="text" class="form-control" name="rate_per_hectare[]" value="' + chemical.rate_per_hectare + '"></td>');

									var fieldSize = $('input[name="total_area_treated"]').val();

									// Use a regular expression to separate the numeric and letter parts
									var matches = chemical.rate_per_hectare.match(/([\d.]+)([^\d]*)/);
									var rateNumber = matches[1];
									var rateLetter = matches[2];

									// Calculate the quantity and check if it has more than 2 decimal places
									var calculatedQuantity = fieldSize * rateNumber;

									// Check if calculatedQuantity has more than 2 decimal places
									var decimalPlaces = (calculatedQuantity.toString().split('.')[1] || []).length;

									if (decimalPlaces > 2) {
										calculatedQuantity = calculatedQuantity;
									}

									// Append the rateLetter afterwards
									calculatedQuantity += rateLetter;

									newRow.append('<td><input type="text" class="form-control" name="quantity[]" value="' + calculatedQuantity + '"></td>');

									$('#lineItemTabChemicals tbody').append(newRow);

									// Initialize Select2 for the new select element
									$('#lineItemTabChemicals tbody').find('select.select2').select2({
										createSearchChoice: function (term, data) {
											// Your custom implementation of createSearchChoice for this specific instance
											var createdChoice = {
												id: term,
												text: term
											};

											return createdChoice;
										}
									});

									$('#lineItemTabChemicals tbody').find('select.select2').on('change', function (event) {
										// Fetch existing options and store them in an array
										var existingOptions = [];
										$(this).find('option').each(function () {
											existingOptions.push($(this).val());
										});

										// Check if the selected option is not in the existingOptions array
										if (!existingOptions.includes(event.added['text'])) {
											// Use the values as needed
											var newOption = '<option selected>' + event.added['text'] + '</option>';
											$(this).append(newOption);
										}
									});

									$('input[name="rate_per_hectare[]"]').on('change', function (event) {

										var fieldSize = $('input[name="total_area_treated"]').val();

										// Use a regular expression to separate the numeric and letter parts
										var matches = $(this).val().match(/([\d.]+)([^\d]*)/);
										var rateNumber = matches[1];
										var rateLetter = matches[2];

										// Calculate the quantity and check if it has more than 2 decimal places
										var calculatedQuantity = fieldSize * rateNumber;

										// Check if calculatedQuantity has more than 2 decimal places
										var decimalPlaces = (calculatedQuantity.toString().split('.')[1] || []).length;

										if (decimalPlaces > 2) {
											calculatedQuantity = calculatedQuantity;
										}

										// Append the rateLetter afterwards
										calculatedQuantity += rateLetter;

										$(this).closest('tr').find('input[name="quantity[]"]').val(calculatedQuantity);
									});

									$('input[name="quantity[]"]').on('change', function (event) {

										var fieldSize = $('input[name="total_area_treated"]').val();

										// Use a regular expression to separate the numeric and letter parts
										var matches = $(this).val().match(/([\d.]+)([^\d]*)/);
										var quantityNumber = matches[1];
										var quantityLetter = matches[2];

										// Calculate the rate per hectare and check if it has more than 2 decimal places
										var calculatedRatePerHectare = (quantityNumber / fieldSize);

										// Check if calculatedRatePerHectare has more than 2 decimal places
										var decimalPlaces = (calculatedRatePerHectare.toString().split('.')[1] || []).length;

										if (decimalPlaces > 2) {
											calculatedRatePerHectare = calculatedRatePerHectare;
										}

										// Append the quantityLetter afterwards
										calculatedRatePerHectare += quantityLetter;

										$(this).closest('tr').find('input[name="rate_per_hectare[]"]').val(calculatedRatePerHectare);
									});
								}
							},
								function (error, err) { });
						}
					}
				},
				function (error, err) {

				}
			);

		}
	},

	/**
	 * Dynamically Create Select Chemical Options
	 */
	getSelectOptions: function (selectOptions, selectedValue) {
		var options = '';

		if (selectedValue != '') {
			options += '<option value="">Select an Option</option>';
			options += '<option value="' + selectedValue + '" selected>' + selectedValue + '</option>';
		}
		else {
			options += '<option value="" selected>Select an Option</option>';
		}

		for (var j = 0; j < selectOptions.length; j++) {
			if (selectOptions[j].name != selectedValue) {
				option = '<option value="' + selectOptions[j].name + '">' + selectOptions[j].name + '</option>';
			}
			options += option;
		}

		return options;
	},

	registerBasicEvents: function (container) {
		this._super(container);
		this.registerReferenceSelectionEvent(this.getForm());

		var self = this;

		SprayingReports_Edit_Js.custNonVAT = 0;

		$(document).on('change', 'input[name="rate"]', function () {

			if ($("#SprayingReports_editView_fieldName_rate").val() > 0) {

				var rate = parseFloat($("#SprayingReports_editView_fieldName_rate").val());
				var roundedRate = rate;
				$("#SprayingReports_editView_fieldName_rate").val(roundedRate);

				if ($("#SprayingReports_editView_fieldName_total_area_treated").val() > 0) {
					var amount = $("#SprayingReports_editView_fieldName_total_area_treated").val() * $("#SprayingReports_editView_fieldName_rate").val();
					var roundedAmount = amount;
					$("#SprayingReports_editView_fieldName_amount").val(roundedAmount);
					var vat = 0;
					var roundedVat = 0;
					if (SprayingReports_Edit_Js.custNonVAT == 0) {
						vat = $("#SprayingReports_editView_fieldName_amount").val() * 0.12;
						roundedVat = vat;
					}
					$("#SprayingReports_editView_fieldName_vat").val(roundedVat);
					var revenue = parseFloat($("#SprayingReports_editView_fieldName_amount").val()) + parseFloat($("#SprayingReports_editView_fieldName_vat").val());
					var roundedRevenue = revenue;
					$("#SprayingReports_editView_fieldName_revenue").val(roundedRevenue);
				}
			}

		});

		$(document).on('change', 'input[name="total_area_treated"]', function () {

			if (!($("#SprayingReports_editView_fieldName_rate").val() > 0)) {
				$("#SprayingReports_editView_fieldName_rate").val(0);
			}

			var rate = parseFloat($("#SprayingReports_editView_fieldName_rate").val());
			var roundedRate = rate;
			$("#SprayingReports_editView_fieldName_rate").val(roundedRate);

			var amount = $("#SprayingReports_editView_fieldName_total_area_treated").val() * $("#SprayingReports_editView_fieldName_rate").val();
			var roundedAmount = amount;
			$("#SprayingReports_editView_fieldName_amount").val(roundedAmount);
			var vat = 0;
			var roundedVat = 0;
			if (SprayingReports_Edit_Js.custNonVAT == 0) {
				vat = $("#SprayingReports_editView_fieldName_amount").val() * 0.12;
				roundedVat = vat;
			}
			$("#SprayingReports_editView_fieldName_vat").val(roundedVat);
			var revenue = parseFloat($("#SprayingReports_editView_fieldName_amount").val()) + parseFloat($("#SprayingReports_editView_fieldName_vat").val());
			var roundedRevenue = revenue;
			$("#SprayingReports_editView_fieldName_revenue").val(roundedRevenue);

			// Get the common field size
			var fieldSize = $('input[name="total_area_treated"]').val();

			// Iterate through all elements with the name "rate_per_hectare[]"
			$('input[name="rate_per_hectare[]"]').each(function (index, element) {
				// Use a regular expression to separate the numeric and letter parts
				var matches = $(this).val().match(/([\d.]+)([^\d]*)/);
				var rateNumber = matches[1];
				var rateLetter = matches[2];

				// Calculate the quantity and check if it has more than 2 decimal places
				var calculatedQuantity = fieldSize * rateNumber;

				// Check if calculatedQuantity has more than 2 decimal places
				var decimalPlaces = (calculatedQuantity.toString().split('.')[1] || []).length;

				if (decimalPlaces > 2) {
					calculatedQuantity = calculatedQuantity;
				}

				// Append the rateLetter afterwards
				calculatedQuantity += rateLetter;

				$(element).closest('tr').find('input[name="quantity[]"]').val(calculatedQuantity);
			});

			// Iterate through all elements with the name "quantity[]"
			$('input[name="quantity[]"]').each(function (index, element) {
				// Use a regular expression to separate the numeric and letter parts
				var matches = $(element).val().match(/([\d.]+)([^\d]*)/);
				var quantityNumber = matches[1];
				var quantityLetter = matches[2];

				// Calculate the rate per hectare and check if it has more than 2 decimal places
				var calculatedRatePerHectare = (quantityNumber / fieldSize);

				// Check if calculatedRatePerHectare has more than 2 decimal places
				var decimalPlaces = (calculatedRatePerHectare.toString().split('.')[1] || []).length;

				if (decimalPlaces > 2) {
					calculatedRatePerHectare = calculatedRatePerHectare;
				}

				// Append the quantityLetter afterwards
				calculatedRatePerHectare += quantityLetter;

				$(element).closest('tr').find('input[name="rate_per_hectare[]"]').val(calculatedRatePerHectare);
			});

		});

		$('#addAircraft').on('click', function () {

			// Clone the hidden select element
			var clonedAircraftTypeOptions = $('select[name="drone_type[]"]').html();
			var clonedAircraftRpuNoOptions = $('select[name="drone_rpu_no[]"]').html();

			// Construct the new row with the populated <select> options for chemicals
			var newRow = '<tr>' +
				'<td style="text-align:center;">' +
				'<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>' +
				'&nbsp;' +
				'<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">' +
				'</td>' +
				'<td>' +
				'<select class="inputElement select2" type="picklist" data-selected-value tabindex="-1" name="drone_type[]">' +
					clonedAircraftTypeOptions +
				'</select>' +
				'</td>' +
				'<td>' +
				'<select class="inputElement select2" type="picklist" data-selected-value tabindex="-1" name="drone_rpu_no[]">' +
					clonedAircraftRpuNoOptions +
				'</select>' +
				'</td>' +
				'<td><input type="text" class="form-control" name="drone_total_area_treated[]"></td>' +
				'</tr>';

			// Append the new row to the table
			$('#lineItemTabAircrafts tbody').append(newRow);

			vtUtils.applyFieldElementsView($('#lineItemTabAircrafts'));

			// Event listener for the "Delete" icon
			$('#lineItemTabAircrafts tbody').on('click', '.deleteRow', function() {
				var val = parseFloat($(this).closest('tr').find('input[name="drone_total_area_treated[]"]').val());
				if (isNaN(val)) val = 0;

				var total = parseFloat($('input[name="total_area_treated"]').val());
				if (isNaN(total)) total = 0;

				total -= val;
				if (total < 0) total = 0;

				$('input[name="total_area_treated"]').val(total).trigger('change');

				$(this).closest('tr').remove();
			});

			// Initialize Select2 for the new select element
			$('#lineItemTabAircrafts tbody').find('select[name="drone_type[]"]').select2({
				createSearchChoice: function (term, data) {
					// Your custom implementation of createSearchChoice for this specific instance
					var createdChoice = {
						id: term,
						text: term
					};

					return createdChoice;
				}
			});

			$('#lineItemTabAircrafts tbody').find('select[name="drone_type[]"]').on('change', function (event) {
				// Fetch existing options and store them in an array
				var existingOptions = [];
				$(this).find('option').each(function () {
					existingOptions.push($(this).val());
				});

				// Check if event.added is defined and has a 'text' property
				if (event.added && event.added.text) {
					// Check if the selected option is not in the existingOptions array
					if (!existingOptions.includes(event.added.text)) {
						// Use the values as needed
						var newOption = '<option selected>' + event.added.text + '</option>';
						$(this).append(newOption);
					}
				}
			});

			// Initialize Select2 for the new select element
			$('#lineItemTabAircrafts tbody').find('select[name="drone_rpu_no[]"]').select2({
				createSearchChoice: function (term, data) {
					// Your custom implementation of createSearchChoice for this specific instance
					var createdChoice = {
						id: term,
						text: term
					};

					return createdChoice;
				}
			});

			$('#lineItemTabAircrafts tbody').find('select[name="drone_rpu_no[]"]').on('change', function (event) {
				// Fetch existing options and store them in an array
				var existingOptions = [];
				$(this).find('option').each(function () {
					existingOptions.push($(this).val());
				});

				// Check if event.added is defined and has a 'text' property
				if (event.added && event.added.text) {
					// Check if the selected option is not in the existingOptions array
					if (!existingOptions.includes(event.added.text)) {
						// Use the values as needed
						var newOption = '<option selected>' + event.added.text + '</option>';
						$(this).append(newOption);
					}
				}
			});

			$('#lineItemTabAircrafts tbody').find('input[name="drone_total_area_treated[]"]').on('change', function (event) {

				// Loop through and calculate total
				var total = 0;

				$('input[name="drone_total_area_treated[]"]').each(function() {
					var val = parseFloat($(this).val());

					if (isNaN(val)) {
						val = 0;  // treat empty or invalid as 0
					}

					total += val;
				});

				// Set total into the target input
				$('input[name="total_area_treated"]').val(total);
				$('input[name="total_area_treated"]').trigger('change');
			});
		});

		// Event listener for the "Delete" icon
		$('#lineItemTabAircrafts tbody').on('click', '.deleteRow', function() {
			var val = parseFloat($(this).closest('tr').find('input[name="drone_total_area_treated[]"]').val());
			if (isNaN(val)) val = 0;

			var total = parseFloat($('input[name="total_area_treated"]').val());
			if (isNaN(total)) total = 0;

			total -= val;
			if (total < 0) total = 0;

			$('input[name="total_area_treated"]').val(total).trigger('change');

			$(this).closest('tr').remove();
		});

		// Initialize Select2 for the new select element
		$('#lineItemTabAircrafts tbody').find('select[name="drone_type[]"]').select2({
			createSearchChoice: function (term, data) {
				// Your custom implementation of createSearchChoice for this specific instance
				var createdChoice = {
					id: term,
					text: term
				};

				return createdChoice;
			}
		});

		$('#lineItemTabAircrafts tbody').find('select[name="drone_type[]"]').on('change', function (event) {
			// Fetch existing options and store them in an array
			var existingOptions = [];
			$(this).find('option').each(function () {
				existingOptions.push($(this).val());
			});

			// Check if event.added is defined and has a 'text' property
			if (event.added && event.added.text) {
				// Check if the selected option is not in the existingOptions array
				if (!existingOptions.includes(event.added.text)) {
					// Use the values as needed
					var newOption = '<option selected>' + event.added.text + '</option>';
					$(this).append(newOption);
				}
			}
		});

		// Initialize Select2 for the new select element
		$('#lineItemTabAircrafts tbody').find('select[name="drone_rpu_no[]"]').select2({
			createSearchChoice: function (term, data) {
				// Your custom implementation of createSearchChoice for this specific instance
				var createdChoice = {
					id: term,
					text: term
				};

				return createdChoice;
			}
		});

		$('#lineItemTabAircrafts tbody').find('select[name="drone_rpu_no[]"]').on('change', function (event) {
			// Fetch existing options and store them in an array
			var existingOptions = [];
			$(this).find('option').each(function () {
				existingOptions.push($(this).val());
			});

			// Check if event.added is defined and has a 'text' property
			if (event.added && event.added.text) {
				// Check if the selected option is not in the existingOptions array
				if (!existingOptions.includes(event.added.text)) {
					// Use the values as needed
					var newOption = '<option selected>' + event.added.text + '</option>';
					$(this).append(newOption);
				}
			}
		});

		$('#lineItemTabAircrafts tbody').find('input[name="drone_total_area_treated[]"]').on('change', function (event) {

			// Loop through and calculate total
			var total = 0;

			$('input[name="drone_total_area_treated[]"]').each(function() {
				var val = parseFloat($(this).val());

				if (isNaN(val)) {
					val = 0;  // treat empty or invalid as 0
				}

				total += val;
			});

			// Set total into the target input
			$('input[name="total_area_treated"]').val(total);
			$('input[name="total_area_treated"]').trigger('change');
		});

		$('#addChemical').on('click', function () {

			// Clone the hidden select element
			var clonedChemicalNamesOptions = $('#chemicalNameOptions').html();

			// Construct the new row with the populated <select> options for chemicals
			var newRow = '<tr>' +
				'<td style="text-align:center;">' +
				'<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>' +
				'&nbsp;' +
				'<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">' +
				'</td>' +
				'<td>' +
				'<select id="chemicalNameTemplate" class="inputElement select2" type="picklist" data-selected-value tabindex="-1" name="chemical_name[]">' +
				clonedChemicalNamesOptions +
				'</select>' +
				'</td>' +
				'<td><input type="text" class="form-control" name="rate_per_hectare[]"></td>' +
				'<td><input type="text" class="form-control" name="quantity[]"></td>' +
				'</tr>';

			// Append the new row to the table
			$('#lineItemTabChemicals tbody').append(newRow);

			// Initialize Select2 for the new select element
			$('#lineItemTabChemicals tbody').find('select#chemicalNameTemplate').select2({
				createSearchChoice: function (term, data) {
					// Your custom implementation of createSearchChoice for this specific instance
					var createdChoice = {
						id: term,
						text: term
					};

					return createdChoice;
				}
			});

			$('#lineItemTabChemicals tbody').find('select#chemicalNameTemplate').on('change', function (event) {
				// Fetch existing options and store them in an array
				var existingOptions = [];
				$(this).find('option').each(function () {
					existingOptions.push($(this).val());
				});

				// Check if the selected option is not in the existingOptions array
				if (!existingOptions.includes(event.added['text'])) {
					// Use the values as needed
					var newOption = '<option selected>' + event.added['text'] + '</option>';
					$(this).append(newOption);
				}
			});

			$('#lineItemTabChemicals tbody').find('input[name="rate_per_hectare[]"]').on('change', function (event) {

				var fieldSize = $('input[name="total_area_treated"]').val();

				// Use a regular expression to separate the numeric and letter parts
				var matches = $(this).val().match(/([\d.]+)([^\d]*)/);
				var rateNumber = matches[1];
				var rateLetter = matches[2];

				// Calculate the quantity and check if it has more than 2 decimal places
				var calculatedQuantity = fieldSize * rateNumber;

				// Check if calculatedQuantity has more than 2 decimal places
				var decimalPlaces = (calculatedQuantity.toString().split('.')[1] || []).length;

				if (decimalPlaces > 2) {
					calculatedQuantity = calculatedQuantity;
				}

				// Append the rateLetter afterwards
				calculatedQuantity += rateLetter;

				$(this).closest('tr').find('input[name="quantity[]"]').val(calculatedQuantity);
			});

			$('#lineItemTabChemicals tbody').find('input[name="quantity[]"]').on('change', function (event) {

				var fieldSize = $('input[name="total_area_treated"]').val();

				// Use a regular expression to separate the numeric and letter parts
				var matches = $(this).val().match(/([\d.]+)([^\d]*)/);
				var quantityNumber = matches[1];
				var quantityLetter = matches[2];

				// Calculate the rate per hectare and check if it has more than 2 decimal places
				var calculatedRatePerHectare = (quantityNumber / fieldSize);

				// Check if calculatedRatePerHectare has more than 2 decimal places
				var decimalPlaces = (calculatedRatePerHectare.toString().split('.')[1] || []).length;

				if (decimalPlaces > 2) {
					calculatedRatePerHectare = calculatedRatePerHectare;
				}

				// Append the quantityLetter afterwards
				calculatedRatePerHectare += quantityLetter;

				$(this).closest('tr').find('input[name="rate_per_hectare[]"]').val(calculatedRatePerHectare);
			});
		});

		// Loop from 1 to 14 to generate the options
		for (var i = 1; i <= 14; i++) {
			// Create a new option element with the value and text set to the current loop iteration
			var option = $('<option>', {
				value: i,
				text: i
			});

			// Append the option to the select element for cycle_interval
			$('select[name="cycle_interval"]').append(option.clone());
			// Append a new option element to the select element for cycle_day
			$('select[name="cycle_day"]').append(option.clone());
		}

		$('select#chemicalNameTemplate, select[name="aircraft_type"], select[name="aircraft_rpu_no"], select[name="genset_used"], select[name="vehicle_used"], select[name="battery_used"]').select2({
			createSearchChoice: function (term, data) {
				// Your custom implementation of createSearchChoice for this specific instance
				var createdChoice = {
					id: term,
					text: term
				};

				return createdChoice;
			}
		});

		$('select#chemicalNameTemplate, select[name="aircraft_type"], select[name="aircraft_rpu_no"], select[name="genset_used"], select[name="vehicle_used"], select[name="battery_used"]').on('change', function (event) {
			// Fetch existing options and store them in an array
			var existingOptions = [];
			$(this).find('option').each(function () {
				existingOptions.push($(this).val());
			});

			// Check if event.added is defined and has a 'text' property
			if (event.added && event.added.text) {
				// Check if the selected option is not in the existingOptions array
				if (!existingOptions.includes(event.added.text)) {
					// Use the values as needed
					var newOption = '<option selected>' + event.added.text + '</option>';
					$(this).append(newOption);
				}
			}
		});

		$('input[name="rate_per_hectare[]"]').on('change', function (event) {

			var fieldSize = $('input[name="total_area_treated"]').val();

			// Use a regular expression to separate the numeric and letter parts
			var matches = $(this).val().match(/([\d.]+)([^\d]*)/);
			var rateNumber = matches[1];
			var rateLetter = matches[2];

			// Calculate the quantity and check if it has more than 2 decimal places
			var calculatedQuantity = fieldSize * rateNumber;

			// Check if calculatedQuantity has more than 2 decimal places
			var decimalPlaces = (calculatedQuantity.toString().split('.')[1] || []).length;

			if (decimalPlaces > 2) {
				calculatedQuantity = calculatedQuantity;
			}

			// Append the rateLetter afterwards
			calculatedQuantity += rateLetter;

			$(this).closest('tr').find('input[name="quantity[]"]').val(calculatedQuantity);
		});

		$('input[name="quantity[]"]').on('change', function (event) {

			var fieldSize = $('input[name="total_area_treated"]').val();

			// Use a regular expression to separate the numeric and letter parts
			var matches = $(this).val().match(/([\d.]+)([^\d]*)/);
			var quantityNumber = matches[1];
			var quantityLetter = matches[2];

			// Calculate the rate per hectare and check if it has more than 2 decimal places
			var calculatedRatePerHectare = (quantityNumber / fieldSize);

			// Check if calculatedRatePerHectare has more than 2 decimal places
			var decimalPlaces = (calculatedRatePerHectare.toString().split('.')[1] || []).length;

			if (decimalPlaces > 2) {
				calculatedRatePerHectare = calculatedRatePerHectare;
			}

			// Append the quantityLetter afterwards
			calculatedRatePerHectare += quantityLetter;

			$(this).closest('tr').find('input[name="rate_per_hectare[]"]').val(calculatedRatePerHectare);
		});

		$('select[name="ground_crew_name[]"]').on('change', function (event) {

			var groundCrewNameIds = $(this).val();

			var dataUrl = "index.php?module=SprayingReports&action=getGroundCrewAssets&groundCrewNameIds=" + groundCrewNameIds;
			app.request.get({ 'url': dataUrl }).then(
				function (error, data) {
					if (error == null) {

						// Get the text of the currently selected option
						var selectedGensetUsed = $('select[name="genset_used"]').val();

						if (data.groundCrewGensets.length > 0) {
							$('select[name="genset_used"]').html(self.getSelectOptions(data.groundCrewGensets, selectedGensetUsed)).trigger('change');
						}

						// Get the text of the currently selected option
						var selectedVehicleUsed = $('select[name="vehicle_used"]').val();

						if (data.groundCrewVehicles.length > 0) {
							$('select[name="vehicle_used"]').html(self.getSelectOptions(data.groundCrewVehicles, selectedVehicleUsed)).trigger('change');
						}

						// Get the text of the currently selected option
						var selectedBatteryUsed = $('select[name="battery_used"]').val();

						if (data.groundCrewBatteries.length > 0) {
							$('select[name="battery_used"]').html(self.getSelectOptions(data.groundCrewBatteries, selectedBatteryUsed)).trigger('change');
						}
					}
				}
			);
		});

		$('select[name="pilot_name[]"]').on('change', function (event) {

			var pilotNameId = $(this).val();

			var dataUrl = "index.php?module=SprayingReports&action=getPilotAssets&pilotNameId=" + pilotNameId;
			app.request.get({ 'url': dataUrl }).then(
				function (error, data) {
					if (error == null) {

						// Get the text of the currently selected option
						var selectedAircraftType = $('select[name="aircraft_type"]').val();
						var selectedAircraftRPUNo = $('select[name="aircraft_rpu_no"]').val();

						if (data.pilotAircraftTypes.length > 0) {
							$('select[name="aircraft_type"]').html(self.getSelectOptions(data.pilotAircraftTypes, selectedAircraftType)).trigger('change');
							$('select[name="aircraft_rpu_no"]').html(self.getSelectOptions(data.pilotAircraftRPUNos, selectedAircraftRPUNo)).trigger('change');

							$('#lineItemTabAircrafts')
							.find('select[name="drone_type[]"]')
							.each(function(index, element) {
								var currentSelected = $(this).val();
								$(this).html(self.getSelectOptions(data.pilotAircraftTypes, currentSelected)).trigger('change');
							});

							$('#lineItemTabAircrafts')
							.find('select[name="drone_rpu_no[]"]')
							.each(function(index, element) {
								var currentSelected = $(this).val();
								$(this).html(self.getSelectOptions(data.pilotAircraftRPUNos, currentSelected)).trigger('change');
							});
						}	

						if (data.pilotGroundCrews.length > 0) {

							$('select[name="ground_crew_name[]"]')
							.closest('td')
							.find('.select2-container')
							.find('.select2-choices')
							.find('li.select2-search-choice')
							.remove();

							// Deselect all options
							$('select[name="ground_crew_name[]"] option').prop('selected', false);

							$.each(data.pilotGroundCrews, function(index, element) {
								// Accessing the key-value pair directly
								var crewId = Object.keys(element)[0]; // The key
								var crewName = element[crewId]; // The value

								var newLiElement = $('<li>', {
									class: 'select2-search-choice',
									html: '<div>' + crewName + '</div><a href="#" class="select2-search-choice-close" tabindex="-1"></a>'
								});

								var ulElement = $('select[name="ground_crew_name[]"]')
								.closest('td')
								.find('.select2-container')
								.find('.select2-choices')
								.find('li.select2-search-field').first();

								// Insert the new <li> element immediately after the <ul> element and before the first <li> element with class 'select2-search-field'
								newLiElement.insertBefore(ulElement);

								$('select[name="ground_crew_name[]"] option[value="' + crewId + '"]').prop('selected', true);
								$('select[name="ground_crew_name[]"]').trigger("change");
							});
						}
					}
				}
			);
		});

		$('select[name="pilot_name[]"]').trigger("change");

		$('#addSprayReportTableEntry').on('click', function () {
			// Construct the new row
			var newRow = '<tr>' +
				'<td style="text-align:center;">' +
				'<i class="fa fa-trash deleteRow cursorPointer" title="Delete"></i>' +
				'&nbsp;' +
				'<img src="layouts/v7/skins/images/drag.png" border="0" title="Drag" class="drag-handle">' +
				'</td>' +
				'<td style="text-align:center;padding-top:12px"><strong name="load_no1">1</strong><input type="hidden" name="input_load_no1" value="1"></td>' +
				'<td> <input type="text" class="form-control" data-rule-integer value="" name="loading_time1"> </td>' +
				'<td>' +
				'<div style="width: 130px; display: flex; align-items: center;">' +
				'<input type="text" data-format="12" class="timepicker-default form-control ui-timepicker-input new-timepicker" value="" data-rule-time="true" autocomplete="off" style="max-width: calc(100% - 30px);" name="take_off_time1">' +
				'<span class="input-group-addon" style="width: 30px; text-align: center;"><i class="fa fa-clock-o"></i></span>' +
				'</div>' +
				'</td>' +
				'<td>' +
				'<div style="width: 130px; display: flex; align-items: center;">' +
				'<input type="text" data-format="12" class="timepicker-default form-control ui-timepicker-input new-timepicker" value="" data-rule-time="true" autocomplete="off" style="max-width: calc(100% - 30px);" name="landing_time1">' +
				'<span class="input-group-addon" style="width: 30px; text-align: center;"><i class="fa fa-clock-o"></i></span>' +
				'</div>' +
				'</td>' +
				'<td> <input type="text" class="form-control" data-rule-integer value="" name="flying_time1"> </td>' +
				'<td> <input type="text" class="form-control" data-rule-integer value="" name="operation_time1"> </td>' +
				'<td> <input type="text" class="form-control" data-rule-integer value="" name="actual_sprayed1"> </td>' +
				'<td style="text-align: center; vertical-align: middle;"> <input type="checkbox" value="" name="actual_sprayed_include_adding1"></td>' +
				'<td> <input type="text" class="form-control" data-rule-integer value="" name="total_volume_loaded1"> </td>' +
				'<td> <input type="text" class="form-control" data-rule-integer value="" name="actual_volume_sprayed_per_load1"> </td>' +
				'<td> <input type="text" class="form-control" value="" name="battery_no1"> </td>' +
				'</tr>';
		
			// Append the new row before the last row (totals row)
			$('#lineItemTabSprayReportTable tbody tr:last').before(newRow);
		
			// Reinitialize timepicker for the new rows
			$('.new-timepicker').timepicker({
				'timeFormat' : 'h:i A',
				'className'  : 'timePicker'
			});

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

			$('input[name^="loading_time"]').not('input[name="loading_time_total"]').on('change', function() {
				var loadingTimeValue = parseFloat($(this).val());
				var parentRow = $(this).closest('tr');
			
				var flyingTimeValue = parseFloat(parentRow.find('input[name^="flying_time"]').val());
				var operationTimeInput = parentRow.find('input[name^="operation_time"]');
				
				// Check if loadingTimeValue and flyingTimeValue are valid numbers
				if (!isNaN(loadingTimeValue) && !isNaN(flyingTimeValue)) {
					// Perform arithmetic addition
					var operationTimeValue = loadingTimeValue + flyingTimeValue;
					// Set the result as the value of the operation_time input
					operationTimeInput.val(operationTimeValue);
				} else {
					// If either value is not a valid number, set the operation_time input value to 0
					operationTimeInput.val(0);
				}
	
				operationTimeInput.trigger('change');
	
				var total = 0;
				var number = 0;
	
				// Iterate through all elements with the name "quantity[]"
				$('input[name^="loading_time"]').not('input[name="loading_time_total"]').each(function (index, element) {
					 number = parseFloat($(element).val());
	
					if (!isNaN(number)) {
						total += number;
					}
					else {
						total += 0;
					}
				});
	
				$('input[name="loading_time_total"]').val(total);
			});
	
			$('input[name^="take_off_time"]').not('input[name="take_off_time_total"]').on('change', function() {
				var takeOffTimeValue = $(this).val();
				var parentRow = $(this).closest('tr');
				var landingTimeValue = parentRow.find('input[name^="landing_time"]').val();
			
				// Convert time strings to Date objects
				var takeOffTimeDate = new Date("January 1, 2000 " + takeOffTimeValue);
				var landingTimeDate = new Date("January 1, 2000 " + landingTimeValue);
	
				// Set the difference in minutes as the value of flying_time input
				var flyingTimeInput = parentRow.find('input[name^="flying_time"]');
			
				// Check if landing time is greater than take off time
				if (landingTimeDate >= takeOffTimeDate) {
					// Calculate the difference in milliseconds
					var differenceInMilliseconds = landingTimeDate.getTime() - takeOffTimeDate.getTime();
					
					// Convert milliseconds to minutes
					var differenceInMinutes = differenceInMilliseconds / (1000 * 60);
	
					flyingTimeInput.val(differenceInMinutes);
				}
				else {
					flyingTimeInput.val(0);
				}
	
				flyingTimeInput.trigger('change');
			});
	
			$('input[name^="landing_time"]').not('input[name="landing_time_total"]').on('change', function() {
				var landingTimeValue = $(this).val();
				var parentRow = $(this).closest('tr');
				var takeOffTimeValue = parentRow.find('input[name^="take_off_time"]').val();
			
				// Convert time strings to Date objects
				var takeOffTimeDate = new Date("January 1, 2000 " + takeOffTimeValue);
				var landingTimeDate = new Date("January 1, 2000 " + landingTimeValue);
	
				// Set the difference in minutes as the value of flying_time input
				var flyingTimeInput = parentRow.find('input[name^="flying_time"]');
			
				// Check if landing time is greater than take off time
				if (landingTimeDate >= takeOffTimeDate) {
					// Calculate the difference in milliseconds
					var differenceInMilliseconds = landingTimeDate.getTime() - takeOffTimeDate.getTime();
					
					// Convert milliseconds to minutes
					var differenceInMinutes = differenceInMilliseconds / (1000 * 60);
	
					flyingTimeInput.val(differenceInMinutes);
				}
				else {
					flyingTimeInput.val(0);
				}
	
				flyingTimeInput.trigger('change');
			});
	
			$('input[name^="flying_time"]').not('input[name="flying_time_total"]').on('change', function() {
				var flyingTimeValue = parseFloat($(this).val());
				var parentRow = $(this).closest('tr');
			
				var loadingTimeValue = parseFloat(parentRow.find('input[name^="loading_time"]').val());
				var operationTimeInput = parentRow.find('input[name^="operation_time"]');
				
				// Check if loadingTimeValue and flyingTimeValue are valid numbers
				if (!isNaN(flyingTimeValue) && !isNaN(loadingTimeValue)) {
					// Perform arithmetic addition
					var operationTimeValue = flyingTimeValue + loadingTimeValue;
					// Set the result as the value of the operation_time input
					operationTimeInput.val(operationTimeValue);
				} else {
					// If either value is not a valid number, set the operation_time input value to 0
					operationTimeInput.val(0);
				}
	
				operationTimeInput.trigger('change');
	
				var total = 0;
				var number = 0;
	
				// Iterate through all elements with the name "quantity[]"
				$('input[name^="flying_time"]').not('input[name="flying_time_total"]').each(function (index, element) {
					number = parseFloat($(element).val());
	
					if (!isNaN(number)) {
						total += number;
					}
					else {
						total += 0;
					}
				});
	
				$('input[name="flying_time_total"]').val(total);
			});
	
			$('input[name^="operation_time"]').not('input[name="operation_time_total"]').on('change', function() {
	
				var total = 0;
				var number = 0;
	
				// Iterate through all elements with the name "quantity[]"
				$('input[name^="operation_time"]').not('input[name="operation_time_total"]').each(function (index, element) {
					number = parseFloat($(element).val());
	
					if (!isNaN(number)) {
						total += number;
					}
					else {
						total += 0;
					}
				});
	
				$('input[name="operation_time_total"]').val(total);
			});
	
			$('input[name^="actual_sprayed"]').not('input[name="actual_sprayed_total"]').on('change', function() {
				var totalLoadNos = 0;
				var checkedLoadNos = [];
				
				// Iterate through all elements with the name "quantity[]"
				$('input[name^="actual_sprayed_include_adding"]').each(function(index, element) {
					// Check if the element is checked
					if ($(element).is(":checked")) {
						checkedLoadNos.push(index + 1); // Push the value into the array
					}
					totalLoadNos = totalLoadNos + 1;
				});
				
				var total = 0;
				var loadNo = 0;
				var number = 0;
				
				// Iterate through all elements with the name "quantity[]"
				$('input[name^="actual_sprayed"]').not('input[name="actual_sprayed_total"]').not('input[name^="actual_sprayed_include_adding"]').each(function (index, element) {
					loadNo = index + 1;
					
					if (loadNo == totalLoadNos || checkedLoadNos.includes(loadNo)) { // Check if loadNo exists in checkedLoadNos
						number = parseFloat($(element).val());
						
						if (!isNaN(number)) {
							total += number;
						} else {
							total += 0;
						}
					}
				});
				
				$('input[name="actual_sprayed_total"]').val(total);
			});
			$('input[name^="actual_sprayed"]').trigger("change");
	
			$('input[name^="total_volume_loaded"]').not('input[name="total_volume_loaded_total"]').on('change', function() {
	
				var total = 0;
				var number = 0;
	
				// Iterate through all elements with the name "quantity[]"
				$('input[name^="total_volume_loaded"]').not('input[name="total_volume_loaded_total"]').each(function (index, element) {
					number = parseFloat($(element).val());
	
					if (!isNaN(number)) {
						total += number;
					}
					else {
						total += 0;
					}
				});
	
				$('input[name="total_volume_loaded_total"]').val(total);
			});
	
			$('input[name^="actual_volume_sprayed_per_load"]').not('input[name="actual_volume_sprayed_per_load_total"]').on('change', function() {
	
				var total = 0;
				var number = 0;
	
				// Iterate through all elements with the name "quantity[]"
				$('input[name^="actual_volume_sprayed_per_load"]').not('input[name="actual_volume_sprayed_per_load_total"]').each(function (index, element) {
					number = parseFloat($(element).val());
	
					if (!isNaN(number)) {
						total += number;
					}
					else {
						total += 0;
					}
				});
	
				$('input[name="actual_volume_sprayed_per_load_total"]').val(total);
			});

		});

		$('input[name^="loading_time"]').not('input[name="loading_time_total"]').on('change', function() {
			var loadingTimeValue = parseFloat($(this).val());
			var parentRow = $(this).closest('tr');
		
			var flyingTimeValue = parseFloat(parentRow.find('input[name^="flying_time"]').val());
			var operationTimeInput = parentRow.find('input[name^="operation_time"]');
			
			// Check if loadingTimeValue and flyingTimeValue are valid numbers
			if (!isNaN(loadingTimeValue) && !isNaN(flyingTimeValue)) {
				// Perform arithmetic addition
				var operationTimeValue = loadingTimeValue + flyingTimeValue;
				// Set the result as the value of the operation_time input
				operationTimeInput.val(operationTimeValue);
			} else {
				// If either value is not a valid number, set the operation_time input value to 0
				operationTimeInput.val(0);
			}

			operationTimeInput.trigger('change');

			var total = 0;
			var number = 0;

			// Iterate through all elements with the name "quantity[]"
			$('input[name^="loading_time"]').not('input[name="loading_time_total"]').each(function (index, element) {
				 number = parseFloat($(element).val());

				if (!isNaN(number)) {
					total += number;
				}
				else {
					total += 0;
				}
			});

			$('input[name="loading_time_total"]').val(total);
		});

		$('input[name^="take_off_time"]').not('input[name="take_off_time_total"]').on('change', function() {
			var takeOffTimeValue = $(this).val();
			var parentRow = $(this).closest('tr');
			var landingTimeValue = parentRow.find('input[name^="landing_time"]').val();
		
			// Convert time strings to Date objects
			var takeOffTimeDate = new Date("January 1, 2000 " + takeOffTimeValue);
			var landingTimeDate = new Date("January 1, 2000 " + landingTimeValue);

			// Set the difference in minutes as the value of flying_time input
			var flyingTimeInput = parentRow.find('input[name^="flying_time"]');
		
			// Check if landing time is greater than take off time
			if (landingTimeDate >= takeOffTimeDate) {
				// Calculate the difference in milliseconds
				var differenceInMilliseconds = landingTimeDate.getTime() - takeOffTimeDate.getTime();
				
				// Convert milliseconds to minutes
				var differenceInMinutes = differenceInMilliseconds / (1000 * 60);

				flyingTimeInput.val(differenceInMinutes);
			}
			else {
				flyingTimeInput.val(0);
			}

			flyingTimeInput.trigger('change');
		});

		$('input[name^="landing_time"]').not('input[name="landing_time_total"]').on('change', function() {
			var landingTimeValue = $(this).val();
			var parentRow = $(this).closest('tr');
			var takeOffTimeValue = parentRow.find('input[name^="take_off_time"]').val();
		
			// Convert time strings to Date objects
			var takeOffTimeDate = new Date("January 1, 2000 " + takeOffTimeValue);
			var landingTimeDate = new Date("January 1, 2000 " + landingTimeValue);

			// Set the difference in minutes as the value of flying_time input
			var flyingTimeInput = parentRow.find('input[name^="flying_time"]');
		
			// Check if landing time is greater than take off time
			if (landingTimeDate >= takeOffTimeDate) {
				// Calculate the difference in milliseconds
				var differenceInMilliseconds = landingTimeDate.getTime() - takeOffTimeDate.getTime();
				
				// Convert milliseconds to minutes
				var differenceInMinutes = differenceInMilliseconds / (1000 * 60);

				flyingTimeInput.val(differenceInMinutes);
			}
			else {
				flyingTimeInput.val(0);
			}

			flyingTimeInput.trigger('change');
		});

		$('input[name^="flying_time"]').not('input[name="flying_time_total"]').on('change', function() {
			var flyingTimeValue = parseFloat($(this).val());
			var parentRow = $(this).closest('tr');
		
			var loadingTimeValue = parseFloat(parentRow.find('input[name^="loading_time"]').val());
			var operationTimeInput = parentRow.find('input[name^="operation_time"]');
			
			// Check if loadingTimeValue and flyingTimeValue are valid numbers
			if (!isNaN(flyingTimeValue) && !isNaN(loadingTimeValue)) {
				// Perform arithmetic addition
				var operationTimeValue = flyingTimeValue + loadingTimeValue;
				// Set the result as the value of the operation_time input
				operationTimeInput.val(operationTimeValue);
			} else {
				// If either value is not a valid number, set the operation_time input value to 0
				operationTimeInput.val(0);
			}

			operationTimeInput.trigger('change');

			var total = 0;
			var number = 0;

			// Iterate through all elements with the name "quantity[]"
			$('input[name^="flying_time"]').not('input[name="flying_time_total"]').each(function (index, element) {
				number = parseFloat($(element).val());

				if (!isNaN(number)) {
					total += number;
				}
				else {
					total += 0;
				}
			});

			$('input[name="flying_time_total"]').val(total);
		});

		$('input[name^="operation_time"]').not('input[name="operation_time_total"]').on('change', function() {

			var total = 0;
			var number = 0;

			// Iterate through all elements with the name "quantity[]"
			$('input[name^="operation_time"]').not('input[name="operation_time_total"]').each(function (index, element) {
				number = parseFloat($(element).val());

				if (!isNaN(number)) {
					total += number;
				}
				else {
					total += 0;
				}
			});

			$('input[name="operation_time_total"]').val(total);
		});

		$('input[name^="actual_sprayed"]').not('input[name="actual_sprayed_total"]').on('change', function() {
			var totalLoadNos = 0;
			var checkedLoadNos = [];
			
			// Iterate through all elements with the name "quantity[]"
			$('input[name^="actual_sprayed_include_adding"]').each(function(index, element) {
				// Check if the element is checked
				if ($(element).is(":checked")) {
					checkedLoadNos.push(index + 1); // Push the value into the array
				}
				totalLoadNos = totalLoadNos + 1;
			});
			
			var total = 0;
			var loadNo = 0;
			var number = 0;
			
			// Iterate through all elements with the name "quantity[]"
			$('input[name^="actual_sprayed"]').not('input[name="actual_sprayed_total"]').not('input[name^="actual_sprayed_include_adding"]').each(function (index, element) {
				loadNo = index + 1;
				
				if (loadNo == totalLoadNos || checkedLoadNos.includes(loadNo)) { // Check if loadNo exists in checkedLoadNos
					number = parseFloat($(element).val());
					
					if (!isNaN(number)) {
						total += number;
					} else {
						total += 0;
					}
				}
			});
			
			$('input[name="actual_sprayed_total"]').val(total);
		});

		$('input[name^="total_volume_loaded"]').not('input[name="total_volume_loaded_total"]').on('change', function() {

			var total = 0;
			var number = 0;

			// Iterate through all elements with the name "quantity[]"
			$('input[name^="total_volume_loaded"]').not('input[name="total_volume_loaded_total"]').each(function (index, element) {
				number = parseFloat($(element).val());

				if (!isNaN(number)) {
					total += number;
				}
				else {
					total += 0;
				}
			});

			$('input[name="total_volume_loaded_total"]').val(total);
		});

		$('input[name^="actual_volume_sprayed_per_load"]').not('input[name="actual_volume_sprayed_per_load_total"]').on('change', function() {

			var total = 0;
			var number = 0;

			// Iterate through all elements with the name "quantity[]"
			$('input[name^="actual_volume_sprayed_per_load"]').not('input[name="actual_volume_sprayed_per_load_total"]').each(function (index, element) {
				number = parseFloat($(element).val());

				if (!isNaN(number)) {
					total += number;
				}
				else {
					total += 0;
				}
			});

			$('input[name="actual_volume_sprayed_per_load_total"]').val(total);
		});
	}
})