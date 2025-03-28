<?php
require_once LIB_PATH . 'Database.php';


define('BS_MIN', 1.0);  
define('BS_MAX', 30.0);  


function validateUpdateBloodSugarData($data) {
    $errors = [];
    $validatedData = [];


    if (!isset($data['id']) || !is_numeric($data['id'])) {
        $errors[] = "Érvénytelen azonosító.";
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


    $validatedData['mealInfo'] = isset($data['mealInfo']) && trim($data['mealInfo']) !== '' 
        ? htmlspecialchars(trim($data['mealInfo']), ENT_QUOTES, 'UTF-8') 
        : '';

    return [
        'data' => $validatedData,
        'errors' => $errors
    ];
}


function getBloodGlucoseMeasurementTypeId($type, $db) {
    $query = "SELECT blood_glucose_measurement_type_id 
              FROM " . DB_PREFIX . "blood_glucose_measurement_type 
              WHERE blood_glucose_measurement_type_type = ?";
    
    try {
        $stmt = $db->query($query, [$type]);
        
        // Check if the statement was successful and fetch the result
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row) {
            return $row['blood_glucose_measurement_type_id'];
        } else {
            // If no exact match, try to get the default 'Egyéb' type
            $defaultQuery = "SELECT blood_glucose_measurement_type_id 
                             FROM " . DB_PREFIX . "blood_glucose_measurement_type 
                             WHERE blood_glucose_measurement_type_type = 'Egyéb'";
            
            $defaultStmt = $db->query($defaultQuery);
            $defaultRow = $defaultStmt->fetch(PDO::FETCH_ASSOC);
            
            if ($defaultRow) {
                return $defaultRow['blood_glucose_measurement_type_id'];
            } else {
                throw new Exception("Nem található vércukormérési típus");
            }
        }
    } catch (Exception $e) {
        error_log("Hiba a vércukormérési típus lekérdezése során: " . $e->getMessage());
        throw $e;
    }
}


function updateBloodSugarMeasurement(
    $id,
    $value,
    $type,
    $notes,
    $mealInfo,
    $userId,
    $db
) {
    $typeId = getBloodGlucoseMeasurementTypeId($type, $db);

    $query = "UPDATE " . DB_PREFIX . "blood_glucose_measurement
              SET blood_glucose_measurement_value = ?, 
                  blood_glucose_measurement_type_id = ?,
                  blood_glucose_measurement_eat_infos = ?,
                  blood_glucose_measurement_notes = ?,
                  blood_glucose_measurement_date = NOW()
              WHERE blood_glucose_measurement_id = ? 
              AND user_id = ?";

    $params = [
        $value,
        $typeId,
        $mealInfo,
        $notes,
        $id,
        $userId
    ];

    try {
        $result = $db->query($query, $params);
        return $result !== false;
    } catch (Exception $e) {
        error_log("Hiba a vércukor adat frissítése közben: " . $e->getMessage());
        throw $e;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_SESSION['user_id'])) {
        echo "<script type='text/javascript'>
            alert('A funkció használatához be kell jelentkezni.');
            window.location.href = '/bejelentkezes';
        </script>";
        exit();
    }

    $db = new Database();
    $errors = [];


    $validationResult = validateUpdateBloodSugarData($_POST);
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
                $validatedData['mealInfo'],
                $userId,
                $db
            );

            if ($result === true) {
                echo "<script type='text/javascript'>
                    alert('Vércukormérés sikeresen frissítve!');
                    window.location.href = '/vercukor';
                </script>";
                exit();
            } else {
                $errors[] = "Hiba történt az adatok frissítésekor. Kérjük, próbálja újra.";
            }
        } catch (Exception $e) {
            $errors[] = "Váratlan hiba történt: " . $e->getMessage();
            error_log("Vércukormérés frissítési hiba: " . $e->getMessage());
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