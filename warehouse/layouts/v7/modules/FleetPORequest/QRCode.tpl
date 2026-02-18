{*<!--
/*********************************************************************************
** The contents of this file are subject to the vtiger CRM Public License Version 1.0
* ("License"); You may not use this file except in compliance with the License
* The Original Code is: vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
*
********************************************************************************/
-->*}
<!-- Modal Structure -->
<div id="qrModal" style="display: flex; position: fixed; z-index: 9000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); justify-content: center; align-items: center;">
    <div id="qrModalContent" style="background-color: #fff; padding: 20px; border: 1px solid #888; width: 80%; max-width: 300px; text-align: center; box-sizing: border-box; overflow-y:auto">
        <h3>PO Request Details</h3>
        <div id="qrDetails" style="margin-top: 20px; margin-bottom: 15px; margin-left: 30px; margin-right: 30px; font-size: 15px; text-align: left; word-wrap: break-word; overflow-wrap: break-word;">
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;">PO No: <span id="PONo">{$PO_REQUEST_DETAILS['poNo']}</span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;">Item: <span id="Item">{$PO_REQUEST_DETAILS['item']}</span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;">Request Date: <span id="PODate">{$PO_REQUEST_DETAILS['poDate']}</span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;">Plate/Serial No: <span id="PlateNo">{$PO_REQUEST_DETAILS['plateNo']}</span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;">Fuel Station: <span id="FuelStation">{$PO_REQUEST_DETAILS['fuelStation']}</span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;">Quantity: <span id="Quantity">{$PO_REQUEST_DETAILS['quantity']}</span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;">Description: <span id="Description">{$PO_REQUEST_DETAILS['description']}</span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;">Requested By: <span id="RequestedBy">{$PO_REQUEST_DETAILS['requestedBy']}</span></div>
            <div style="margin-top: 10px; word-wrap: break-word; overflow-wrap: break-word;">Approved By: <span id="ApprovedBy">{$PO_REQUEST_DETAILS['approvedBy']}</span></div>
        </div>
    </div>
</div>