<?php
header('Content-Type: application/json; charset=utf-8');

require_once LIB_PATH . 'Database.php';

if (!defined('DB_PREFIX')) {
    define('DB_PREFIX', '');
}

function getUserCycles($userId, $db, $params = []) {
    $query = "SELECT cycle_id, 
                     cycle_start_date,
                     cycle_end_date 
              FROM " . DB_PREFIX . "cycle 
               WHERE user_id = ?";
    
    $queryParams = [$userId];
    
    if (!empty($params['fromDate'])) {
        $query .= " AND cycle_start_date >= ?";
        $queryParams[] = $params['fromDate'];
    }
    
    if (!empty($params['toDate'])) {
        $query .= " AND cycle_end_date <= ?";
        $queryParams[] = $params['toDate'];
    }
    
    $query .= " ORDER BY cycle_start_date DESC";
    
    if (!empty($params['limit']) && is_numeric($params['limit'])) {
        $query .= " LIMIT " . (int)$params['limit'];
        
        if (!empty($params['offset']) && is_numeric($params['offset'])) {
            $query .= " OFFSET " . (int)$params['offset'];
        }
    }
    
    try {
        $result = $db->query($query, $queryParams);
        $cycles = [];
        
        while ($row = $result->fetch_assoc()) {
            $cycles[] = $row;
        }
        
        return $cycles;
    } catch (Exception $e) {
        throw $e;
    }
}

$response = [
    'success' => false,
    'message' => '',
    'data' => [],
    'errors' => []
];

if (!isset($_SESSION['user_id'])) {
    $response['message'] = 'A funkció használatához be kell jelentkezni.';
    echo json_encode($response);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $db = new Database();
    $userId = (int)$_SESSION['user_id'];
    
    $filterParams = [
        'fromDate' => isset($_GET['from']) ? date('Y-m-d', strtotime($_GET['from'])) : null,
        'toDate' => isset($_GET['to']) ? date('Y-m-d', strtotime($_GET['to'])) : null,
        'limit' => isset($_GET['limit']) ? (int)$_GET['limit'] : null,
        'offset' => isset($_GET['offset']) ? (int)$_GET['offset'] : null
    ];
    
    try {
        $cycles = getUserCycles($userId, $db, $filterParams);
        
        if (is_array($cycles)) {
            $formattedCycles = [];
            foreach ($cycles as $cycle) {
                $formattedCycles[] = [
                    'id' => (int)$cycle['cycle_id'],
                    'startDate' => $cycle['cycle_start_date'],
                    'endDate' => $cycle['cycle_end_date']
                ];
            }
            
            $response['success'] = true;
            $response['data'] = $formattedCycles;
            $response['count'] = count($formattedCycles);
        } else {
            $response['message'] = 'Nem található ciklus adat.';
        }
    } catch (Exception $e) {
        $response['errors'][] = "Váratlan hiba történt: " . $e->getMessage();
    }
} else {
    $response['message'] = 'Csak GET kérések engedélyezettek.';
}

echo json_encode($response, JSON_UNESCAPED_UNICODE);