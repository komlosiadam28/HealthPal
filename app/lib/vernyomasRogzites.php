<?php
require_once LIB_PATH . 'Database.php';

define('BS_MIN', 1.0);   // Minimum blood sugar level
define('BS_MAX', 30.0);  // Maximum blood sugar level

function getBloodGlucoseMeasurementTypeId($typeName, $db) {
    $query = "SELECT blood_glucose_measurement_type_id 
              FROM " . DB_PREFIX . "blood_glucose_measurement_type 
              WHERE blood_glucose_measurement_type_name = ?";
    
    try {
        $result = $db->query($query, [$typeName]);
        
        if ($result && count($result) > 0) {
            return $result[0]['blood_glucose_measurement_type_id'];
        } else {
            // Fallback to default type if not found
            return 1;
        }
    } catch (Exception $e) {
        error_log("Hiba a vércukor mérési típus lekérdezése közben: " . $e->getMessage());
        // Fallback to default type in case of error
        return 1;
    }
}

function addBloodSugarMeasurement(
    $value,
    $type,
    $notes,
    $date,
    $userId,
    $db
) {
    // Get the type ID dynamically
    $typeId = getBloodGlucoseMeasurementTypeId($type, $db);

    $query = "INSERT INTO " . DB_PREFIX . "blood_glucose_measurement
              (blood_glucose_measurement_value, 
               blood_glucose_measurement_eat_infos, 
               blood_glucose_measurement_notes, 
               blood_glucose_measurement_date, 
               blood_glucose_measurement_type_id, 
               user_id)
              VALUES (?, ?, ?, ?, ?, ?)";

    $params = [
        $value,
        $type,
        $notes,
        $date,
        $typeId,
        $userId
    ];

    try {
        $result = $db->query($query, $params);
        return true;
    } catch (Exception $e) {
        error_log("Hiba a vércukor adat mentése közben: " . $e->getMessage());
        throw $e;
    }
}

function validateBloodSugarData($data) {
    $errors = [];
    $validatedData = [];

    // Validate blood sugar value
    if (!isset($data['bloodSugar']) || !is_numeric($data['bloodSugar'])) {
        $errors[] = "A vércukorszint kötelező és számnak kell lennie.";
    } elseif ((float)$data['bloodSugar'] < BS_MIN || (float)$data['bloodSugar'] > BS_MAX) {
        $errors[] = "A vércukorszintnek " . BS_MIN . " és " . BS_MAX . " között kell lennie.";
    } else {
        $validatedData['value'] = (float)$data['bloodSugar'];
    }

    // Validate reading time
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

    // If readingTime is not set or not in valid times, default to 'Egyéb'
    $validatedData['type'] = isset($data['readingTime']) && in_array($data['readingTime'], $validReadingTimes) 
        ? $data['readingTime'] 
        : 'Egyéb';

    // Optional notes (sanitize if provided)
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
    echo "<script type='text/javascript'>
        alert('A funkció használatához be kell jelentkezni.');
        window.location.href = '/bejelentkezes';
    </script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();

    $validationResult = validateBloodSugarData($_POST);
    $errors = $validationResult['errors'];
    $validatedData = $validationResult['data'];

    if (empty($errors)) {
        $userId = (int)$_SESSION['user_id'];
        $currentDate = date('Y-m-d H:i:s');

        try {
            $result = addBloodSugarMeasurement(
                $validatedData['value'],
                $validatedData['type'],
                $validatedData['notes'],
                $currentDate,
                $userId,
                $db
            );

            if ($result === true) {
                echo "<script type='text/javascript'>
                    alert('Vércukormérés sikeresen rögzítve!');
                    window.location.href = '/vercukor';
                </script>";
                exit();
            } else {
                $errors[] = "Hiba történt az adatok mentésekor. Kérjük, próbálja újra.";
            }
        } catch (Exception $e) {
            $errors[] = "Váratlan hiba történt: " . $e->getMessage();
            error_log("Vércukormérés mentési hiba: " . $e->getMessage());
        }
    }

    if (!empty($errors)) {
        $errorMessage = addslashes(implode("\\n", $errors));
        echo "<script type='text/javascript'>
            alert('" . $errorMessage . "');
            window.location.href='/vercukor';
        </script>";
        exit();
    }
}