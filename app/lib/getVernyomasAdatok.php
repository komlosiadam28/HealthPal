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
    $query = "SELECT 
             blood_pressure_measurement_id,
             blood_pressure_measurement_upper_value AS systolic,
             blood_pressure_measurement_lower_value AS diastolic,
             blood_pressure_measurement_pulse AS pulse,
             blood_pressure_measurement_symptoms AS symptoms,
             blood_pressure_measurement_notes AS notes,
             blood_pressure_measurement_date AS date
          FROM
             r6n53_blood_pressure_measurement
          WHERE
             user_id = ?
           AND
             blood_pressure_measurement_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)
          ORDER BY
             blood_pressure_measurement_date ASC";
    
    $result = $db->query($query, [$user_id]);
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $required = ['systolic', 'diastolic'];
    foreach ($required as $field) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            echo json_encode(['error' => 'Hiányzó kötelező mező: ' . $field]);
            exit;
        }
    }
    
    $systolic = (int)$_POST['systolic'];
    $diastolic = (int)$_POST['diastolic'];
    $pulse = isset($_POST['pulse']) ? (int)$_POST['pulse'] : null;
    $symptoms = isset($_POST['symptoms']) ? $_POST['symptoms'] : '';
    $notes = isset($_POST['notes']) ? $_POST['notes'] : '';
    
    if ($systolic < 60 || $systolic > 250 || $diastolic < 40 || $diastolic > 150) {
        echo json_encode(['error' => 'Érvénytelen vérnyomásértékek']);
        exit;
    }
    
    $query = "INSERT INTO r6n53_blood_pressure_measurement (
             blood_pressure_measurement_upper_value,
             blood_pressure_measurement_lower_value,
             blood_pressure_measurement_pulse,
             blood_pressure_measurement_symptoms,
             blood_pressure_measurement_notes,
             blood_pressure_measurement_date,
             user_id
          ) VALUES (?, ?, ?, ?, ?, NOW(), ?)";
    
    $result = $db->query($query, [$systolic, $diastolic, $pulse, $symptoms, $notes, $user_id]);
    
    if ($result !== false) {
        echo json_encode(['success' => true, 'message' => 'Mérés sikeresen rögzítve']);
    } else {
        echo json_encode(['error' => 'Hiba történt a mérés rögzítése során']);
    }
    exit;
}