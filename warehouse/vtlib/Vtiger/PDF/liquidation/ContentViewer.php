<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/


include_once dirname(__FILE__) . '/../viewers/ContentViewer.php';


class Vtiger_PDF_LiquidationContentViewer extends Vtiger_PDF_ContentViewer {

	protected $headerRowHeight = 8;
	protected $onSummaryPage   = false;

	function __construct() {

	}
	
	function initDisplay($parent) {


	}
	
	function drawCellBorder($parent, $cellHeights=False) {		
		
	}

	function display($parent) {
		$this->displayPreLastPage($parent);
		$this->displayLastPage($parent);
	}

	function ordinal($number) {
		$suffixes = ['th','st','nd','rd','th','th','th','th','th','th'];

		// Handle special cases: 11, 12, 13
		if ($number % 100 >= 11 && $number % 100 <= 13) {
			return $number . 'th';
		}

		return $number . $suffixes[$number % 10];
	}

	function numberToWords($num) {
		$ones = [
			0 => "zero", 1 => "one", 2 => "two", 3 => "three", 4 => "four",
			5 => "five", 6 => "six", 7 => "seven", 8 => "eight", 9 => "nine",
			10 => "ten", 11 => "eleven", 12 => "twelve", 13 => "thirteen",
			14 => "fourteen", 15 => "fifteen", 16 => "sixteen", 17 => "seventeen",
			18 => "eighteen", 19 => "nineteen"
		];
		$tens = [
			2 => "twenty", 3 => "thirty", 4 => "forty", 5 => "fifty",
			6 => "sixty", 7 => "seventy", 8 => "eighty", 9 => "ninety"
		];
		$scales = ["", "thousand", "million", "billion"];

		if ($num == 0) return "zero";

		// Split integer and decimal parts
		$parts = explode(".", strval($num));
		$integerPart = intval($parts[0]);
		$decimalPart = isset($parts[1]) ? intval($parts[1]) : null;

		$words = [];
		$scale = 0;

		while ($integerPart > 0) {
			$chunk = $integerPart % 1000;
			if ($chunk) {
				$chunkWords = [];
				if ($chunk > 99) {
					$chunkWords[] = $ones[intval($chunk / 100)] . " hundred";
					$chunk %= 100;
				}
				if ($chunk > 19) {
					$chunkWords[] = $tens[intval($chunk / 10)];
					if ($chunk % 10) {
						$chunkWords[] = $ones[$chunk % 10];
					}
				} elseif ($chunk > 0) {
					$chunkWords[] = $ones[$chunk];
				}
				$words[] = implode(" ", $chunkWords) . " " . $scales[$scale];
			}
			$integerPart = intval($integerPart / 1000);
			$scale++;
		}

		$result = implode(" ", array_reverse($words));

		// Handle decimal part as a whole number
		if ($decimalPart !== null) {
			$result .= " point " . $this->numberToWords($decimalPart);
		}

		return trim($result);
	}

	function displayPreLastPage($parent) {
		$pdf = $parent->getPDF();
		$parent->createPage();
		$headerFrame = $parent->getHeaderFrame();
		$recordModel = $parent->recordModel;
		$recordId = $recordModel->getId();

		global $adb;

		$cellWidth = $parent->totalWidth;
		$cellHeight = 7;

		$startX = $headerFrame->x;
		$startY = $parent->totalHeightHeader;

		$liquidationInvoices = $recordModel->getLiquidationInvoices();

		foreach ($liquidationInvoices as $key => $invoice) {

			$pdf->SetFont('freeserif', '', 9);

			$invoiceDate = $invoice['invoice_date'];
			$maxRowHeight = $pdf->getStringHeight($invoiceDate, 20);
			$invoiceNo = $invoice['invoice_no'];
			$maxRowHeight = $pdf->getStringHeight($invoiceNo, 20) > $maxRowHeight ? $pdf->getStringHeight($invoiceNo, 20) : $maxRowHeight;
			$invoiceOrganization = $invoice['invoice_organization_display'];
			$maxRowHeight = $pdf->getStringHeight($invoiceOrganization, 25) > $maxRowHeight ? $pdf->getStringHeight($invoiceOrganization, 25) : $maxRowHeight;
			$invoiceAddress = $invoice['invoice_address'];
			$maxRowHeight = $pdf->getStringHeight($invoiceAddress, 25) > $maxRowHeight ? $pdf->getStringHeight($invoiceAddress, 25) : $maxRowHeight;
			$invoiceDescription = $invoice['invoice_description'];
			$maxRowHeight = $pdf->getStringHeight($invoiceDescription, 25) > $maxRowHeight ? $pdf->getStringHeight($invoiceDescription, 25) : $maxRowHeight;
			$invoicePrice = 'Php ' . number_format($invoice['invoice_price'], 2, '.', ',');
			$maxRowHeight = $pdf->getStringHeight($invoicePrice, 25) > $maxRowHeight ? $pdf->getStringHeight($invoicePrice, 25) : $maxRowHeight;
			$invoiceInputVat = 'Php ' . number_format($invoice['invoice_input_vat'], 2, '.', ',');
			$maxRowHeight = $pdf->getStringHeight($invoiceInputVat, 25) > $maxRowHeight ? $pdf->getStringHeight($invoiceInputVat, 25) : $maxRowHeight;
			$invoiceAmount= 'Php ' . $invoice['invoice_amount_display'];
			$maxRowHeight = $pdf->getStringHeight($invoiceAmount, 25) > $maxRowHeight ? $pdf->getStringHeight($invoiceAmount, 25) : $maxRowHeight;

			$startX = $headerFrame->x;
			$startY = $startY;

			$cellWidth = 20;
			$cellHeight = $maxRowHeight;

			$pdf->MultiCell($cellWidth, $cellHeight, $invoiceDate, 1, 'L', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$startY = $startY;

			$cellWidth = 20;
			$cellHeight = $maxRowHeight;

			$pdf->MultiCell($cellWidth, $cellHeight, $invoiceNo, 1, 'L', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$startY = $startY;

			$cellWidth = 25;
			$cellHeight = $maxRowHeight;

			$pdf->MultiCell($cellWidth, $cellHeight, $invoiceOrganization, 1, 'L', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$startY = $startY;

			$cellWidth = 25;
			$cellHeight = $maxRowHeight;

			$pdf->MultiCell($cellWidth, $cellHeight, $invoiceAddress, 1, 'L', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$startY = $startY;

			$cellWidth = 25;
			$cellHeight = $maxRowHeight;

			$pdf->MultiCell($cellWidth, $cellHeight, $invoiceDescription, 1, 'L', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$startY = $startY;

			$cellWidth = 25;
			$cellHeight = $maxRowHeight;

			$pdf->MultiCell($cellWidth, $cellHeight, $invoicePrice, 1, 'L', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$startY = $startY;

			$cellWidth = 25;
			$cellHeight = $maxRowHeight;

			$pdf->MultiCell($cellWidth, $cellHeight, $invoiceInputVat, 1, 'L', 0, 1, $startX, $startY);

			$startX = $startX + $cellWidth;
			$startY = $startY;

			$cellWidth = 25;
			$cellHeight = $maxRowHeight;

			$pdf->MultiCell($cellWidth, $cellHeight, $invoiceAmount, 1, 'L', 0, 1, $startX, $startY);

			$startY = $startY + $cellHeight;

			if ($startY + $cellHeight >= $parent->totalHeightBeforePageNo - 70) {
				$pdf->AddPage();
				$parent->headerViewer->display($parent);
				$pdf->SetFont('freeserif', '', 10);
				$parent->pagerViewer->display($parent);

				$startY = $parent->totalHeightHeader;
			}
		}
	}

	function displayLastPage($parent) {
		// Add lat page to take care of footer display
		if($parent->createLastPage()) {
			$this->onSummaryPage = false;
		}
	}

	function drawStatusWaterMark($parent) {
		
	}
}