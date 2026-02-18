<?php
class CustomerPortal_FetchRecordModel extends CustomerPortal_API_Abstract {

    /**
     * Returns the Vtiger_Record_Model for a given recordId
     */
    function process(CustomerPortal_API_Request $request) {
        global $adb;

        $response = new CustomerPortal_API_Response();

        $recordId = $request->get('recordId');
        if (preg_match('/x(\d+)$/', $recordId, $matches)) {
            $recordId = $matches[1]; // 94056
        }
        $module = $request->get('module');

        // Load the record model
        $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $module);

        $response->setResult(array('recordModel' => $recordModel));

        if ($module == 'HelpDesk') {
            $recordModel->set('assigned_user_id', strip_tags($recordModel->getDisplayValue('assigned_user_id')));
        }

        if ($module == 'Invoice' || $module == 'Quotes') {
            $recordModel->set('assigned_user_id', strip_tags($recordModel->getDisplayValue('assigned_user_id')));
            
            $InventoryRecordModel = Inventory_Record_Model::getInstanceById($recordId);
			$products = $InventoryRecordModel->getProducts();

            $cleanProducts = [];

            foreach ($products as $index => $product) {
                $cleaned = [];
                foreach ($product as $fieldname => $value) {
                    // Remove trailing numbers (e.g. productName1 -> productName)
                    $cleanKey = preg_replace('/\d+$/', '', $fieldname);
                    $cleaned[$cleanKey] = $value;
                }
                $cleanProducts[] = $cleaned;
            }

            $response->result['products'] = $cleanProducts;
        }

        if ($module == 'SprayingReports') {

            $sql = "SELECT aircraft_type, rpu_no, total_area_treated
                    FROM vtiger_sprayreportaircrafts
                    WHERE sprayingreportsid = ?";
            $params = array($recordId);
            $result = $adb->pquery($sql, $params);
            $rows = [];
            while ($row = $adb->fetch_array($result)) {
                // Keep only string keys (column names)
                $row = array_filter($row, 'is_string', ARRAY_FILTER_USE_KEY);
                $rows[] = $row;
            }
            $response->result['sprayReportAircrafts'] = $rows;

            $sql = "SELECT name, rate_per_hectare, quantity
                    FROM vtiger_sprayreportchemicals
                    WHERE sprayingreportsid = ?";
            $params = array($recordId);
            $result = $adb->pquery($sql, $params);
            $rows = [];
            while ($row = $adb->fetch_array($result)) {
                // Keep only string keys (column names)
                $row = array_filter($row, 'is_string', ARRAY_FILTER_USE_KEY);
                $rows[] = $row;
            }
            $response->result['sprayReportChemicals'] = $rows;

            $sql = "SELECT srt.load_no, srt.loading_time, srt.take_off_time, srt.landing_time, srt.flying_time, srt.operation_time, srt.actual_sprayed, srt.total_volume_loaded, srt.actual_volume_sprayed_per_load, srt.battery_no
                    FROM vtiger_sprayreporttable srt
                    WHERE srt.sprayingreportsid = ?
                    ORDER BY srt.load_no ASC";
            $params = array($recordId);
            $result = $adb->pquery($sql, $params);
            $rows = [];
            while ($row = $adb->fetch_array($result)) {
                // Keep only string keys (column names)
                $row = array_filter($row, 'is_string', ARRAY_FILTER_USE_KEY);
                $rows[] = $row;
            }
            $response->result['sprayReportTables'] = $rows;

            $sql = "SELECT srtt.loading_time_total, srtt.flying_time_total, srtt.operation_time_total, srtt.actual_sprayed_total, srtt.total_volume_loaded_total, srtt.actual_volume_sprayed_per_load_total
                    FROM vtiger_sprayreporttable_totals srtt
                    WHERE srtt.sprayingreportsid = ?";
            $params = array($recordId);
            $result = $adb->pquery($sql, $params);
            $rows = [];
            while ($row = $adb->fetch_array($result)) {
                // Keep only string keys (column names)
                $row = array_filter($row, 'is_string', ARRAY_FILTER_USE_KEY);
                $rows[] = $row;
            }
            $response->result['sprayReportTablesTotals'] = $rows;

            $recordModel->set('assigned_user_id', strip_tags($recordModel->getDisplayValue('assigned_user_id')));
            $recordModel->set('time_started', $recordModel->getDisplayValue('time_started'));
            $recordModel->set('time_ended', $recordModel->getDisplayValue('time_ended'));
            $recordModel->set('account_id', strip_tags($recordModel->getDisplayValue('account_id')));
            $recordModel->set('contact_id', strip_tags($recordModel->getDisplayValue('contact_id')));

            $pilotName = str_replace('&nbsp', '', strip_tags($recordModel->getDisplayValue('pilot_name')));
            $groundCrewName = str_replace('&nbsp', '', strip_tags($recordModel->getDisplayValue('ground_crew_name')));
            $droneSpraySupervisor = str_replace('&nbsp', '', strip_tags($recordModel->getDisplayValue('drone_spray_supervisor')));
            $pilotName = str_replace(',', ', ', $pilotName);
            $groundCrewName = str_replace(',', ', ', $groundCrewName);
            $droneSpraySupervisor = str_replace(',', ', ', $droneSpraySupervisor);
            $recordModel->set('pilot_name', $pilotName);
            $recordModel->set('ground_crew_name', $groundCrewName);
            $recordModel->set('drone_spray_supervisor', $droneSpraySupervisor);

            $recordModel->set('delivery_rate', number_format((float)$recordModel->get('delivery_rate'), 2, '.', ','));
            $recordModel->set('total_area_treated', number_format((float)$recordModel->get('total_area_treated'), 2, '.', ','));
            $recordModel->set('rate', 'Php ' . number_format((float)$recordModel->get('rate'), 2, '.', ','));
            $recordModel->set('amount', 'Php ' . number_format((float)$recordModel->get('amount'), 2, '.', ','));
            $recordModel->set('revenue', 'Php ' . number_format((float)$recordModel->get('revenue'), 2, '.', ','));
            $recordModel->set('vat', 'Php ' . number_format((float)$recordModel->get('vat'), 2, '.', ','));
            $recordModel->set('cf_1525', 'Php ' . number_format((float)$recordModel->get('cf_1525'), 2, '.', ','));
        }

        return $response;
    }
}
