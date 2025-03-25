<?php
require_once LIB_PATH . 'Database.php';

define('BS_MIN', 1.0);
define('BS_MAX', 30.0);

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

function addBloodSugarMeasurement(
    $value,
    $type,
    $mealInfo,
    $notes,
    $date,
    $userId,
    $db
) {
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
        $mealInfo,
        $notes,
        $date,
        $typeId,
        $userId
    ];

    try {
        $result = $db->query($query, $params);
        return true;
    } catch (Exception $e) {
        throw $e;
    }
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
                $validatedData['mealInfo'],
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

foreach ($validReadingTimes as $index => $time) {
    $typeId = $index + 1;
    echo "<option value=\"" . htmlspecialchars($time) . "\" data-type-id=\"{$typeId}\">" . htmlspecialchars($time) . "</option>";
}
?>