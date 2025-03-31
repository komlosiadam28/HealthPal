<?php
require_once LIB_PATH . 'Database.php';


define('SYSTOLIC_MIN', 60);  
define('SYSTOLIC_MAX', 250);  
define('DIASTOLIC_MIN', 40);  
define('DIASTOLIC_MAX', 150);  


function validateUpdateBloodPressureData($data) {
    $errors = [];
    $validatedData = [];


    if (!isset($data['id']) || !is_numeric($data['id'])) {
        $errors[] = "Érvénytelen azonosító.";
    } else {
        $validatedData['id'] = (int)$data['id'];
    }


    if (!isset($data['systolic']) || !is_numeric($data['systolic'])) {
        $errors[] = "A szisztolés érték kötelező és számnak kell lennie.";
    } elseif ((int)$data['systolic'] < SYSTOLIC_MIN || (int)$data['systolic'] > SYSTOLIC_MAX) {
        $errors[] = "A szisztolés értéknek " . SYSTOLIC_MIN . " és " . SYSTOLIC_MAX . " között kell lennie.";
    } else {
        $validatedData['systolic'] = (int)$data['systolic'];
    }


    if (!isset($data['diastolic']) || !is_numeric($data['diastolic'])) {
        $errors[] = "A diasztolés érték kötelező és számnak kell lennie.";
    } elseif ((int)$data['diastolic'] < DIASTOLIC_MIN || (int)$data['diastolic'] > DIASTOLIC_MAX) {
        $errors[] = "A diasztolés értéknek " . DIASTOLIC_MIN . " és " . DIASTOLIC_MAX . " között kell lennie.";
    } else {
        $validatedData['diastolic'] = (int)$data['diastolic'];
    }


    if (!isset($data['pulse']) || !is_numeric($data['pulse'])) {
        $errors[] = "A pulzus kötelező és számnak kell lennie.";
    } else {
        $validatedData['pulse'] = (int)$data['pulse'];
    }


    $validatedData['symptoms'] = isset($data['symptoms']) && trim($data['symptoms']) !== '' 
        ? htmlspecialchars(trim($data['symptoms']), ENT_QUOTES, 'UTF-8') 
        : '';


    $validatedData['notes'] = isset($data['notes']) && trim($data['notes']) !== '' 
        ? htmlspecialchars(trim($data['notes']), ENT_QUOTES, 'UTF-8') 
        : '';

    return [
        'data' => $validatedData,
        'errors' => $errors
    ];
}

function updateBloodPressureMeasurement(
    $id,
    $systolic,
    $diastolic,
    $pulse,
    $symptoms,
    $notes,
    $userId,
    $db
) {

    $query = "UPDATE " . DB_PREFIX . "blood_pressure_measurement
              SET blood_pressure_measurement_upper_value = ?, 
                  blood_pressure_measurement_lower_value = ?,
                  blood_pressure_measurement_pulse = ?,
                  blood_pressure_measurement_symptoms = ?,
                  blood_pressure_measurement_notes = ?,
                  blood_pressure_measurement_date = NOW()
              WHERE blood_pressure_measurement_id = ? 
              AND user_id = ?";

    try {

        $result = $db->query($query, [
            $systolic, 
            $diastolic, 
            $pulse, 
            $symptoms, 
            $notes, 
            $id, 
            $userId
        ]);
        
        return true;
    } catch (Exception $e) {
        error_log("Hiba a vérnyomás adat frissítése közben: " . $e->getMessage());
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


        $validationResult = validateUpdateBloodPressureData($_POST);
        $errors = $validationResult['errors'];
        $validatedData = $validationResult['data'];


        if (empty($errors)) {
            $userId = (int)$_SESSION['user_id'];

            $result = updateBloodPressureMeasurement(
                $validatedData['id'],
                $validatedData['systolic'],
                $validatedData['diastolic'],
                $validatedData['pulse'],
                $validatedData['symptoms'],
                $validatedData['notes'],
                $userId,
                $db
            );

            if ($result === true) {

                echo "<script>
                        alert('Vérnyomásmérés sikeresen frissítve!');
                        window.location.href = '/vernyomasnaplo';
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
                    window.location.href = '/vernyomasnaplo';
                  </script>";
            exit();
        }

    } catch (Exception $e) {

        echo "<script>
                alert('Váratlan hiba történt: " . addslashes($e->getMessage()) . "');
                window.location.href = '/vernyomasnaplo';
              </script>";
        error_log("Vérnyomásmérés frissítési hiba: " . $e->getMessage());
        exit();
    }
}
