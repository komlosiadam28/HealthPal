<?php
require_once LIB_PATH . 'Database.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Nincs bejelentkezve']);
    exit;
}

$user_id = $_SESSION['user_id'];
$db = new Database();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $query = "SHOW TABLES";
    $result = $db->query($query);
    $tables = [];
    
    if ($result) {
        while ($row = $result->fetch_row()) {
            $tables[] = $row[0];
        }
    }
   
    $userTable = 'users'; 
    
    foreach ($tables as $table) {
        if (strpos($table, 'user') !== false) {
            $userTable = $table;
            break;
        }
    }
    
    $query = "SELECT 
              user_id,
              user_name,
              user_email,
              user_birthday,
              user_height,
              user_is_allergic,
              user_is_allergic_to_medicines,
              user_is_taking_medicine,
              user_is_have_health_problem,
              user_is_have_chronic_illness,
              user_is_doctor,
              gender_id,
              activity_id
          FROM
              $userTable
          WHERE
              user_id = ?";
    
    $result = $db->query($query, [$user_id]);
    
    if ($result && $result->num_rows > 0) {
        $userData = $result->fetch_assoc();
        echo json_encode(['data' => $userData]);
    } else {
        echo json_encode(['error' => 'Felhasználó nem található vagy táblázat hibás']);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userTable = 'users';
    
    $fields = [
        'user_name', 
        'user_email', 
        'user_birthday',
        'user_height', 
        'user_is_allergic',
        'user_is_allergic_to_medicines', 
        'user_is_taking_medicine', 
        'user_is_have_health_problem',
        'user_is_have_chronic_illness', 
        'user_is_doctor', 
        'gender_id', 
        'activity_id'
    ];
    
    $updateData = [];
    $params = [];
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            $updateData[] = "$field = ?";
            $params[] = $_POST[$field];
        }
    }
    
    if (empty($updateData)) {
        echo json_encode(['error' => 'Nincsenek frissítendő mezők']);
        exit;
    }

    $params[] = $user_id;
    
    $query = "UPDATE $userTable SET " . implode(', ', $updateData) . " WHERE user_id = ?";
    
    $result = $db->query($query, $params);
    
    if ($result !== false) {
        echo json_encode(['success' => true, 'message' => 'Felhasználói adatok sikeresen frissítve']);
    } else {
        echo json_encode(['error' => 'Hiba történt a felhasználói adatok frissítése során']);
    }
    exit;
}