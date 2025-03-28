<?php
// Ensure required constants and includes are defined
if (!defined('LIB_PATH')) {
    define('LIB_PATH', '../lib/');
}
require_once LIB_PATH . 'Database.php';

// Blood Sugar Value Constants
define('BS_MIN', 1.0);  
define('BS_MAX', 30.0);  

/**
 * Validate and sanitize blood sugar update data
 * 
 * @param array $data Input data to validate
 * @return array Validated data and potential errors
 */
function validateUpdateBloodSugarData($data) {
    $errors = [];
    $validatedData = [];

    // Validate ID
    if (!isset($data['id']) || !is_numeric($data['id'])) {
        $errors[] = "Érvénytelen azonosító.";
    } else {
        $validatedData['id'] = (int)$data['id'];
    }

    // Validate Blood Sugar Value
    if (!isset($data['bloodSugar']) || !is_numeric($data['bloodSugar'])) {
        $errors[] = "A vércukorszint kötelező és számnak kell lennie.";
    } elseif ((float)$data['bloodSugar'] < BS_MIN || (float)$data['bloodSugar'] > BS_MAX) {
        $errors[] = "A vércukorszintnek " . BS_MIN . " és " . BS_MAX . " között kell lennie.";
    } else {
        $validatedData['value'] = (float)$data['bloodSugar'];
    }

    // Valid Reading Times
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

    // Validate Reading Time
    $validatedData['type'] = isset($data['readingTime']) && in_array($data['readingTime'], $validReadingTimes) 
        ? $data['readingTime'] 
        : 'Egyéb';

    // Validate and Sanitize Notes
    $validatedData['notes'] = isset($data['notes']) && trim($data['notes']) !== '' 
        ? htmlspecialchars(trim($data['notes']), ENT_QUOTES, 'UTF-8') 
        : '';

    // Validate and Sanitize Meal Info
    $validatedData['mealInfo'] = isset($data['mealInfo']) && trim($data['mealInfo']) !== '' 
        ? htmlspecialchars(trim($data['mealInfo']), ENT_QUOTES, 'UTF-8') 
        : '';

    return [
        'data' => $validatedData,
        'errors' => $errors
    ];
}

/**
 * Get Blood Glucose Measurement Type ID
 * 
 * @param string $type Measurement type
 * @param mysqli $db Database connection
 * @return int|null Measurement type ID
 */
function getBloodGlucoseMeasurementTypeId($type, mysqli $db) {
    // Prepare statement for type lookup
    $query = "SELECT blood_glucose_measurement_type_id 
              FROM " . DB_PREFIX . "blood_glucose_measurement_type 
              WHERE blood_glucose_measurement_type_type = ?";
    
    try {
        $stmt = $db->prepare($query);
        $stmt->bind_param("s", $type);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            return $row['blood_glucose_measurement_type_id'];
        } else {
            // Fallback to a default type if not found
            return null;
        }
    } catch (Exception $e) {
        error_log("Hiba a vércukormérési típus lekérdezése során: " . $e->getMessage());
        throw $e;
    }
}

/**
 * Update Blood Sugar Measurement
 * 
 * @param int $id Measurement ID
 * @param float $value Blood sugar value
 * @param string $type Measurement type
 * @param string $notes Additional notes
 * @param string $mealInfo Meal information
 * @param int $userId User ID
 * @param mysqli $db Database connection
 * @return bool Success status
 */
function updateBloodSugarMeasurement(
    $id,
    $value,
    $type,
    $notes,
    $mealInfo,
    $userId,
    $db
) {
    // Get type ID, with error handling
    $typeId = getBloodGlucoseMeasurementTypeId($type, $db);
    
    // Fallback if type not found
    if ($typeId === null) {
        error_log("Ismeretlen vércukormérési típus: $type");
        return false;
    }

    // Prepare update query with prepared statement
    $query = "UPDATE " . DB_PREFIX . "blood_glucose_measurement
              SET blood_glucose_measurement_value = ?, 
                  blood_glucose_measurement_type_id = ?,
                  blood_glucose_measurement_eat_infos = ?,
                  blood_glucose_measurement_notes = ?,
                  blood_glucose_measurement_date = NOW()
              WHERE blood_glucose_measurement_id = ? 
              AND user_id = ?";

    try {
        // Use prepared statement for better security
        $stmt = $db->prepare($query);
        $stmt->bind_param(
            "disisi", 
            $value, 
            $typeId, 
            $mealInfo, 
            $notes, 
            $id, 
            $userId
        );
        
        $result = $stmt->execute();
        return $result;
    } catch (Exception $e) {
        error_log("Hiba a vércukor adat frissítése közben: " . $e->getMessage());
        throw $e;
    }
}

// Main script execution
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Start session if not already started
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // Check user authentication
    if (!isset($_SESSION['user_id'])) {
        http_response_code(403);
        die(json_encode([
            'status' => 'error',
            'message' => 'A funkció használatához be kell jelentkezni.'
        ]));
    }

    try {
        // Initialize database connection
        $db = new Database();

        // Validate input data
        $validationResult = validateUpdateBloodSugarData($_POST);
        $errors = $validationResult['errors'];
        $validatedData = $validationResult['data'];

        // Process if no validation errors
        if (empty($errors)) {
            $userId = (int)$_SESSION['user_id'];

            $result = updateBloodSugarMeasurement(
                $validatedData['id'],
                $validatedData['value'],
                $validatedData['type'],
                $validatedData['notes'],
                $validatedData['mealInfo'],
                $userId,
                $db
            );

            if ($result === true) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Vércukormérés sikeresen frissítve!'
                ]);
                exit();
            } else {
                $errors[] = "Hiba történt az adatok frissítésekor. Kérjük, próbálja újra.";
            }
        }

        // Handle errors
        if (!empty($errors)) {
            http_response_code(400);
            echo json_encode([
                'status' => 'error',
                'errors' => $errors
            ]);
            exit();
        }

    } catch (Exception $e) {
        // Catch any unexpected errors
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Váratlan hiba történt: ' . $e->getMessage()
        ]);
        error_log("Vércukormérés frissítési hiba: " . $e->getMessage());
        exit();
    }
}