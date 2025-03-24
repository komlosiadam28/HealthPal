<?php
require_once LIB_PATH . 'Database.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Nincs bejelentkezve']);
    exit;
}

$user_id = $_SESSION['user_id'];
$db = new Database();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = "SELECT user_weight_id, user_weight_weight, user_weight_date, user_id 
          FROM " . CONFIG["db_prefix"] . "user_weight 
          WHERE user_id = ? 
          ORDER BY user_weight_date DESC 
          LIMIT 1";
    
    $result = $db->query($query, [$user_id]);
    
    if ($result) {
        $weightData = [];
        while ($row = $result->fetch_assoc()) {
            $weightData[] = $row;
        }
        echo json_encode(['data' => $weightData]);
    } else {
        echo json_encode(['error' => 'Súlyadatok lekérdezése sikertelen']);
    }
    exit;
} else {
    echo json_encode(['error' => 'Csak GET kérés engedélyezett']);
    exit;
}