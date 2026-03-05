<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
include_once dirname(__FILE__) . '/TCPDF.php';
include_once dirname(__FILE__) . '/Frame.php';

class Vtiger_PDF_Generator {
	public $headerViewer = false, $footerViewer = false, $contentViewer = false, $pagerViewer = false;
	public $headerFrame, $footerFrame, $contentFrame;
	
	public $pdf;
	
	private $isFirstPage = false;
	private $isLastPage = false;
	public $totalWidth = 0;
	public $totalHeight = 0;
	
	function __construct() {
		$this->pdf = new Vtiger_PDF_TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT);

		$this->pdf->setPrintHeader(false);
		$this->pdf->setPrintFooter(false);
	}

	function setHeaderViewer($viewer) {
		$this->headerViewer = $viewer;
	}
	function setFooterViewer($viewer) {
		$this->footerViewer = $viewer;
	}
	function setContentViewer($viewer) {
		$this->contentViewer = $viewer;
	}
	function setPagerViewer($viewer) {
		$this->pagerViewer = $viewer;
	}

	function getHeaderFrame() {
		return $this->headerFrame;
	}
	function getFooterFrame() {
		return $this->footerFrame;
	}	
	function getContentFrame() {
		return $this->contentFrame;
	}

	function getPDF() {
		return $this->pdf;
	}
	
	function onLastPage() {
		return $this->isLastPage;
	}
	
	function onFirstPage() {
		return $this->isFirstPage;
	}
	
	function getTotalWidth() {
		return $this->totalWidth;
	}
	
	function getTotalHeight() {
		return $this->totalHeight;
	}
	
	function createLastPage() {
		return false;
		// Detect if there is a last page already.
		if($this->isLastPage) return false;
		// Check if the last page is required for adding footer
		if(!$this->footerViewer || !$this->footerViewer->onLastPage()) return false;
		
		$pdf = $this->pdf;
		
		// Create a new page
		$pdf->AddPage();
		
		$this->isFirstPage = false;
		$this->isLastPage = true;
		
		$margins = $pdf->getMargins();
		$totalHeightFooter = $this->footerViewer? $this->footerViewer->totalHeight($this) : 0;

		if ($totalHeightFooter) {
			$this->footerFrame = new Vtiger_PDF_Frame();
			$this->footerFrame->x = $pdf->GetX();
			$this->footerFrame->y = $margins['top'];
			$this->footerFrame->h = $totalHeightFooter;
			$this->footerFrame->w = $this->totalWidth;
			
			$this->footerViewer->initDisplay($this);
			$this->footerViewer->display($this);
		}
		if($this->pagerViewer) {
			$this->pagerViewer->display($this);
		}
		return true;
	}
	
	function createPage($isLastPage = false) {
		$pdf = $this->pdf;
		
		// Create a new page
		$pdf->AddPage();

		$module = $_GET['module'];
		$record = $_GET['record'];
		$this->moduleModel = Vtiger_Module_Model::getInstance($module);
		$this->recordModel = Vtiger_Record_Model::getInstanceById($record, $module);
		if ($_REQUEST['action'] == 'ExportDeliveryReceipt' || $module == 'PurchaseOrder') {
			$this->recordModel = Inventory_Record_Model::getInstanceById($record);
			$this->relatedProducts = $this->recordModel->getProducts();
		}
		$pageNumber = $pdf->getPage();
		
		if($isLastPage) {
			$this->isFirstPage = false;
			$this->isLastPage = true;
		} else {
			if($pdf->getPage() > 1) $this->isFirstPage = false;
			else $this->isFirstPage = true;
		}
	
		$margins = $pdf->getMargins();
		
		$this->totalWidth  = $pdf->getPageWidth()-$margins['left']-$margins['right'];
		
		if ($_REQUEST['action'] == 'ExportDeliveryReceipt') {
			$this->totalWidth = $this->totalWidth + 10;
		}
		
		$this->totalHeight = $totalHeight = $pdf->getPageHeight() - $margins['top'] - $margins['bottom'];
		$this->totalHeightBeforePageNo = $pdf->getPageHeight() - $margins['bottom'];
		$totalHeightHeader = $this->headerViewer? $this->headerViewer->totalHeight($this) : 0;
		$totalHeightFooter = $this->footerViewer? $this->footerViewer->totalHeight($this) : 0;

		$this->headerFrame = new Vtiger_PDF_Frame();
		$this->headerFrame->x = $pdf->GetX();
		$this->headerFrame->y = $pdf->GetY();
		$this->headerFrame->h = $totalHeightHeader;
		$this->headerFrame->w = $this->totalWidth;

		$this->headerViewer->initDisplay($this);
		if ($module == 'PurchaseOrder') {
			$this->headerViewer->displayPurchaseOrderHeader($this);
		}
		else {
			$this->headerViewer->display($this);
		}

		$totalHeightHeader = $this->headerViewer->totalHeightHeader;
		if ($module == 'ServiceContracts' || $module == 'CashAdvance' || $module == 'Liquidation') {
			$this->totalHeight = $this->totalHeight - 5;
			$this->totalHeightBeforePageNo = $this->totalHeightBeforePageNo - 8;
		}
		else if ($_REQUEST['action'] == 'ExportDeliveryReceipt') {
			$this->totalHeight = $this->totalHeight - 5;
		}
		else if ($module == 'PurchaseOrder' || $module == 'AssetAccountability') {
			$this->totalHeight = $this->totalHeight - 5;
			$this->totalHeightBeforePageNo = $this->totalHeightBeforePageNo - 5; 
		}
		else {
			$totalHeightHeader = $totalHeightHeader + 3;
		}
		$this->totalHeightHeader = $totalHeightHeader;
		$totalHeightContent = $totalHeight - $totalHeightHeader;
		$this->totalHeightContent = $totalHeightContent;
		$totalHeightFooter = 0;
		//$totalHeightContent= $this->contentViewer->totalHeight($this);
		//if ($totalHeightContent === 0) 
		
		if ($module != 'TechnicalReceiving' && $module != 'TechnicalReleasing'
		 && $module != 'RepairReceivingReport') {
			$contentTableNamesString = '';
			$contentTableNamesStringHeight = 0;
			foreach ($this->contentViewer->contentModels as $index) {
				foreach ($index as $values) {
					foreach ($values as $key => $value) {
						if ($key == 'Name') {
							$contentTableNamesString .= $value . "\n";

							if (round($pdf->getStringWidth($value), 0) <= 55) {
								$contentTableNamesString .= "\n";
							}
						}
						else if ($key == 'Comment' && !empty($value)) {
							$contentTableNamesString .= $value . "\n";
						}
					}
				}
			}

			$pdf->SetFontSize(11.7);
			$pdf->setPageUnit('px');
			$contentTableNamesStringHeight = $pdf->getStringHeight($contentTableNamesString, 55);
			$pdf->SetFontSize(10);
			$pdf->setPageUnit('mm');

			$contentFrameHeights = [];
			$contentTableNamesStringHeight = round($contentTableNamesStringHeight, 0);
			$totalHeightContent = round($totalHeightContent, 0);

			if ($contentTableNamesStringHeight <= $totalHeightContent) {
				$contentTableNamesStringHeight = $contentTableNamesStringHeight + 65;
				$contentFrameHeights[1] = $contentTableNamesStringHeight;
				if ($contentTableNamesStringHeight > $totalHeightContent) {
					$contentFrameHeights[1] = $totalHeightContent;
					$contentFrameHeights[2] = $contentTableNamesStringHeight - $totalHeightContent;
				}
			}
			else {
				$contentTableNamesStringHeight = $contentTableNamesStringHeight + $totalHeightContent;
				for ($i = 1; $contentTableNamesStringHeight > $totalHeightContent; $i++) {
					$contentTableNamesStringHeight = $contentTableNamesStringHeight - $totalHeightContent;
					
					if ($contentTableNamesStringHeight >= $totalHeightContent){
						$contentFrameHeights[$i] = $totalHeightContent;
					}
					else {
						$contentTableNamesStringHeight = $contentTableNamesStringHeight + 65;
						$contentFrameHeights[$i] = $contentTableNamesStringHeight;
						if ($contentTableNamesStringHeight > $totalHeightContent) {
							$contentFrameHeights[$i] = $totalHeightContent;
							$contentFrameHeights[$i + 1] = $contentTableNamesStringHeight - $totalHeightContent;
						}
					}
				}
			}

			$totalHeightContent = $contentFrameHeights[$pageNumber];
		}
		
		// ContentViewer
		$this->contentFrame = new Vtiger_PDF_Frame();
		$this->contentFrame->x = $pdf->GetX();
		$this->contentFrame->y = $this->headerViewer->totalHeightHeader + 2;
		
		$this->contentFrame->h = $totalHeightContent;
		$this->contentFrame->w = $this->totalWidth;

		if ($module != 'PurchaseOrder') {
			$this->contentViewer->initDisplay($this);
		}
		
		if ($totalHeightFooter) {
			$this->footerFrame = new Vtiger_PDF_Frame();
			$this->footerFrame->x = $pdf->GetX();
			$this->footerFrame->y = $totalHeight+$margins['top']-$totalHeightFooter;
			$this->footerFrame->h = $totalHeightFooter;
			$this->footerFrame->w = $this->totalWidth;

			$this->footerViewer->initDisplay($this);
			$this->footerViewer->display($this);
		}
		
		if($this->pagerViewer) {
			$this->pagerViewer->display($this);
		}
	}
	
	function generate($name, $outputMode='D') {
		$module = $_GET['module'];
		$record = $_GET['record'];

		if ($module == 'PurchaseOrder') {
			$this->contentViewer->displayPurchaseOrder($this);
		}
		else {
			$this->contentViewer->display($this);
		}

		if ($module != 'DroneLicenseRenewal') {
			if ($outputMode == 'S') {
				return $this->pdf->Output($name, $outputMode);
			}
			else {
				$this->pdf->Output($name, $outputMode);
			}
		}
	}

	function getImageSize($file) {
		// get image dimensions
		$imsize = @getimagesize($file);
		if ($imsize === FALSE) {
			// encode spaces on filename
			$file = str_replace(' ', '%20', $file);
			$imsize = @getimagesize($file);
			if ($imsize === FALSE) {
				//TODO handle error better.
				//values here are consistent with one that should be max size of logo.
				return array(60, 30, null, null);
			}
		}
		return $imsize;
	}

}

?>
