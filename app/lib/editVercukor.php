<?php
require_once LIB_PATH . 'Database.php';


define('BS_MIN', 1.0);  
define('BS_MAX', 30.0);  


const MEASUREMENT_TYPES = [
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


    $validatedData['type'] = isset($data['readingTime']) && isset(MEASUREMENT_TYPES[$data['readingTime']]) 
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

function updateBloodSugarMeasurement(
    $id,
    $value,
    $type,
    $notes,
    $mealInfo,
    $userId,
    $db
) {

    $typeId = MEASUREMENT_TYPES[$type];
    

    $query = "UPDATE " . DB_PREFIX . "blood_glucose_measurement
              SET blood_glucose_measurement_value = ?, 
                  blood_glucose_measurement_type_id = ?,
                  blood_glucose_measurement_eat_infos = ?,
                  blood_glucose_measurement_notes = ?,
                  blood_glucose_measurement_date = NOW()
              WHERE blood_glucose_measurement_id = ? 
              AND user_id = ?";

    try {

        $result = $db->query($query, [
            $value, 
            $typeId, 
            $mealInfo, 
            $notes, 
            $id, 
            $userId
        ]);
        
        return true;
    } catch (Exception $e) {
        error_log("Hiba a vércukor adat frissítése közben: " . $e->getMessage());
        throw $e;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }


    if (!isset($_SESSION['user_id'])) {

        echo "<script>
                alert('A funkció használatához be kell jelentkezni.');
                window.location.href = '/login';
              </script>";
        exit();
    }

    try {

        $db = new Database();


        $validationResult = validateUpdateBloodSugarData($_POST);
        $errors = $validationResult['errors'];
        $validatedData = $validationResult['data'];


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

                echo "<script>
                        alert('Vércukormérés sikeresen frissítve!');
                        window.location.href = '/vercukor';
                      </script>";
                exit();
            } else {
                $errors[] = "Hiba történt az adatok frissítésekor. Kérjük, próbálja újra.";
            }
        }


        if (!empty($errors)) {

            $errorMessage = implode("\\n", $errors);
            

            echo "<script>
                    alert('" . addslashes($errorMessage) . "');
                    window.location.href = '/vercukor';
                  </script>";
            exit();
        }

    } catch (Exception $e) {

        echo "<script>
                alert('Váratlan hiba történt: " . addslashes($e->getMessage()) . "');
                window.location.href = '/vercukor';
              </script>";
        error_log("Vércukormérés frissítési hiba: " . $e->getMessage());
        exit();
    }
}