<?php
require_once LIB_PATH . 'Database.php';

define('BP_UPPER_MIN', 50);
define('BP_UPPER_MAX', 250);
define('BP_LOWER_MIN', 30);
define('BP_LOWER_MAX', 200);
define('BP_PULSE_MIN', 30);
define('BP_PULSE_MAX', 220);

function addBloodPressureMeasurement(
    $upperValue,
    $lowerValue,
    $pulse,
    $symptoms,
    $notes,
    $date,
    $userId,
    $db
) {
    $query = "INSERT INTO " . DB_PREFIX . "blood_pressure_measurement 
              (blood_pressure_measurement_upper_value, blood_pressure_measurement_lower_value, blood_pressure_measurement_pulse, blood_pressure_measurement_symptoms, blood_pressure_measurement_notes, blood_pressure_measurement_date, user_id) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";

    $params = [
        $upperValue,
        $lowerValue,
        $pulse,
        $symptoms,
        $notes,
        $date,
        $userId
    ];

    try {
        $result = $db->query($query, $params);
        return true;
    } catch (Exception $e) {
        error_log("Hiba a vérnyomás adat mentése közben: " . $e->getMessage());
        throw $e;
    }
}

function validateBloodPressureData($data)
{
    $errors = [];
    $validatedData = [];

    if (!isset($data['systolic']) || !is_numeric($data['systolic'])) {
        $errors[] = "A szisztolés érték kötelező és számnak kell lennie.";
    } elseif ($data['systolic'] < BP_UPPER_MIN || $data['systolic'] > BP_UPPER_MAX) {
        $errors[] = "A szisztolés értéknek " . BP_UPPER_MIN . " és " . BP_UPPER_MAX . " között kell lennie.";
    } else {
        $validatedData['upperValue'] = (int)$data['systolic'];
    }

    if (!isset($data['diastolic']) || !is_numeric($data['diastolic'])) {
        $errors[] = "A diasztolés érték kötelező és számnak kell lennie.";
    } elseif ($data['diastolic'] < BP_LOWER_MIN || $data['diastolic'] > BP_LOWER_MAX) {
        $errors[] = "A diasztolés értéknek " . BP_LOWER_MIN . " és " . BP_LOWER_MAX . " között kell lennie.";
    } else {
        $validatedData['lowerValue'] = (int)$data['diastolic'];
    }

    if (isset($data['pulse']) && $data['pulse'] !== '') {
        if (!is_numeric($data['pulse'])) {
            $errors[] = "A pulzus értéknek számnak kell lennie.";
        } elseif ((int)$data['pulse'] < BP_PULSE_MIN || (int)$data['pulse'] > BP_PULSE_MAX) {
            $errors[] = "A pulzus értéknek " . BP_PULSE_MIN . " és " . BP_PULSE_MAX . " között kell lennie.";
        } else {
            $validatedData['pulse'] = (int)$data['pulse'];
        }
    } else {
        $validatedData['pulse'] = null;
    }

    $validatedData['symptoms'] = isset($data['symptoms']) && trim($data['symptoms']) !== '' ?
        htmlspecialchars(trim($data['symptoms']), ENT_QUOTES, 'UTF-8') : '';

    $validatedData['notes'] = isset($data['notes']) && trim($data['notes']) !== '' ?
        htmlspecialchars(trim($data['notes']), ENT_QUOTES, 'UTF-8') : '';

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

    $validationResult = validateBloodPressureData($_POST);
    $errors = $validationResult['errors'];
    $validatedData = $validationResult['data'];

    if (empty($errors)) {
        $userId = (int)$_SESSION['user_id'];
        $currentDate = date('Y-m-d H:i:s');

        try {
            $result = addBloodPressureMeasurement(
                $validatedData['upperValue'],
                $validatedData['lowerValue'],
                $validatedData['pulse'],
                $validatedData['symptoms'],
                $validatedData['notes'],
                $currentDate,
                $userId,
                $db
            );

            if ($result === true) {
                echo "<script type='text/javascript'>
                    alert('Vérnyomásmérés sikeresen rögzítve!');
                    window.location.href = '/vernyomasnaplo';
                    </script>";
                exit();
            } else {
                $errors[] = "Hiba történt az adatok mentésekor. Kérjük, próbálja újra.";
            }
        } catch (Exception $e) {
            $errors[] = "Váratlan hiba történt: " . $e->getMessage();
            error_log("Vérnyomásmérés mentési hiba: " . $e->getMessage());
        }
    }

    if (!empty($errors)) {
        $errorMessage = addslashes(implode("\\n", $errors));
        echo "<script type='text/javascript'>
    alert('" . $errorMessage . "');
    window.history.back();
    </script>";
        exit();
    }
}
