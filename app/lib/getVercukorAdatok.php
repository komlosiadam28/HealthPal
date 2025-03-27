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
               blood_glucose_measurement_id AS id,
               blood_glucose_measurement_value AS value,
               blood_glucose_measurement_type_id AS type_id,
               blood_glucose_measurement_eat_infos AS meal_info,
               blood_glucose_measurement_notes AS notes,
               blood_glucose_measurement_date AS date
           FROM 
               " . DB_PREFIX . "blood_glucose_measurement
           WHERE 
               user_id = ?
           AND 
               blood_glucose_measurement_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)
           ORDER BY 
               blood_glucose_measurement_date ASC";
    
    $result = $db->query($query, [$user_id]);
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    
    echo json_encode(['success' => true, 'data' => $data]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $required = ['bloodSugar'];
    foreach ($required as $field) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            echo json_encode(['error' => 'Hiányzó kötelező mező: ' . $field]);
            exit;
        }
    }

    $validationResult = validateBloodSugarData($_POST);
    
    if (!empty($validationResult['errors'])) {
        echo json_encode(['error' => $validationResult['errors']]);
        exit;
    }

    $validatedData = $validationResult['data'];

    $query = "INSERT INTO " . DB_PREFIX . "blood_glucose_measurement (
               blood_glucose_measurement_value,
               blood_glucose_measurement_eat_infos,
               blood_glucose_measurement_notes,
               blood_glucose_measurement_date,
               blood_glucose_measurement_type_id,
               user_id
           ) VALUES (?, ?, ?, NOW(), ?, ?)";

    $typeId = getBloodGlucoseMeasurementTypeId($validatedData['type'], $db);

    $result = $db->query($query, [
        $validatedData['value'],
        $validatedData['mealInfo'],
        $validatedData['notes'],
        $typeId,
        $user_id
    ]);

    if ($result !== false) {
        echo json_encode(['success' => true, 'message' => 'Vércukormérés sikeresen rögzítve']);
    } else {
        echo json_encode(['error' => 'Hiba történt a mérés rögzítése során']);
    }
    exit;
}

function validateBloodSugarData($data) {
    $errors = [];
    $validatedData = [];

    if (!isset($data['bloodSugar']) || !is_numeric($data['bloodSugar'])) {
        $errors[] = "A vércukorszint kötelező és számnak kell lennie.";
    } elseif ((float)$data['bloodSugar'] < BS_MIN || (float)$data['bloodSugar'] > BS_MAX) {
        $errors[] = "A vércukorszintnek " . BS_MIN . " és " . BS_MAX . " között kell lennie.";
    } else {
        $validatedData['value'] = (float)$data['bloodSugar'];
    }

    $validReadingTimes = [
        'Éhgyomri', 
        'Reggeli Előtt', 
        'Reggeli Után (2ó)', 
        'Ebéd Előtt', 
        'Ebéd Után (2ó)', 
        'Vacsora Előtt', 
        'Vacsora Után (2ó)', 
        'Lefekvés Előtt', 
        'Éjszaka', 
        'Egyéb'
    ];

    $validatedData['type'] = isset($data['readingTime']) && in_array($data['readingTime'], $validReadingTimes) 
        ? $data['readingTime'] 
        : 'Egyéb';

    $validatedData['mealInfo'] = isset($data['mealInfo']) 
        ? htmlspecialchars(trim($data['mealInfo']), ENT_QUOTES, 'UTF-8')
        : '';

    $validatedData['notes'] = isset($data['notes']) && trim($data['notes']) !== '' 
        ? htmlspecialchars(trim($data['notes']), ENT_QUOTES, 'UTF-8') 
        : '';

    return [
        'data' => $validatedData,
        'errors' => $errors
    ];
}

function getBloodGlucoseMeasurementTypeId($typeName, $db) {
    $validReadingTimes = [
        'Éhgyomri' => 1, 
        'Reggeli Előtt' => 2, 
        'Reggeli Után (2ó)' => 3, 
        'Ebéd Előtt' => 4, 
        'Ebéd Után (2ó)' => 5, 
        'Vacsora Előtt' => 6, 
        'Vacsora Után (2ó)' => 7, 
        'Lefekvés Előtt' => 8, 
        'Éjszaka' => 9,
        'Egyéb' => 10
    ];

    if (isset($validReadingTimes[$typeName])) {
        return $validReadingTimes[$typeName];
    }

    return 10;
}

if (!defined('BS_MIN')) {
    define('BS_MIN', 1.0);
}
if (!defined('BS_MAX')) {
    define('BS_MAX', 30.0);
}
if (!defined('DB_PREFIX')) {
    define('DB_PREFIX', '');
}
?>