<?php
require_once LIB_PATH . 'Database.php';

define('BS_MIN', 1.0);  
define('BS_MAX', 30.0);  

function updateBloodSugarMeasurement(
    $id,
    $value,
    $type,
    $notes,
    $userId,
    $db
) {
    $query = "UPDATE " . DB_PREFIX . "blood_glucose_measurement
              SET blood_glucose_measurement_value = ?, 
                  blood_glucose_measurement_eat_infos = ?, 
                  blood_glucose_measurement_notes = ?, 
                  blood_glucose_measurement_type_id = (
                      SELECT blood_glucose_measurement_type_id 
                      FROM " . DB_PREFIX . "blood_glucose_measurement_type 
                      WHERE blood_glucose_measurement_type_name = ?
                  )
              WHERE blood_glucose_measurement_id = ? 
              AND user_id = ?";

    $params = [
        $value,
        $type,
        $notes,
        $type,
        $id,
        $userId
    ];

    try {
        $result = $db->query($query, $params);
        return true;
    } catch (Exception $e) {
        error_log("Hiba a vércukor adat módosítása közben: " . $e->getMessage());
        throw $e;
    }
}

function validateBloodSugarUpdateData($data) {
    $errors = [];
    $validatedData = [];

    if (!isset($data['id']) || !is_numeric($data['id'])) {
        $errors[] = "Érvénytelen rekord azonosító.";
    } else {
        $validatedData['id'] = (int)$data['id'];
    }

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

    $validatedData['notes'] = isset($data['notes']) && trim($data['notes']) !== '' 
        ? htmlspecialchars(trim($data['notes']), ENT_QUOTES, 'UTF-8') 
        : '';

    return [
        'data' => $validatedData,
        'errors' => $errors
    ];
}

if (!defined('DB_PREFIX')) {
    define('DB_PREFIX', '');
}

$errors = [];

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'A funkció használatához be kell jelentkezni.'
    ]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();

    $validationResult = validateBloodSugarUpdateData($_POST);
    $errors = $validationResult['errors'];
    $validatedData = $validationResult['data'];

    if (empty($errors)) {
        $userId = (int)$_SESSION['user_id'];

        try {
            $result = updateBloodSugarMeasurement(
                $validatedData['id'],
                $validatedData['value'],
                $validatedData['type'],
                $validatedData['notes'],
                $userId,
                $db
            );

            if ($result === true) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Vércukormérés sikeresen módosítva!'
                ]);
                exit();
            } else {
                $errors[] = "Hiba történt az adatok módosításakor. Kérjük, próbálja újra.";
            }
        } catch (Exception $e) {
            $errors[] = "Váratlan hiba történt: " . $e->getMessage();
            error_log("Vércukormérés módosítási hiba: " . $e->getMessage());
        }
    }

    if (!empty($errors)) {
        echo json_encode([
            'success' => false, 
            'errors' => $errors
        ]);
        exit();
    }
}