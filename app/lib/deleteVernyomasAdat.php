<?php
require_once LIB_PATH . 'Database.php';

if (!defined('DB_PREFIX')) {
    define('DB_PREFIX', '');
}

function deleteBloodPressureMeasurement($measurementId, $userId, $db) {
    $query = "DELETE FROM " . DB_PREFIX . "blood_pressure_measurement 
              WHERE blood_pressure_measurement_id = ? AND user_id = ?";
    
    $params = [
        $measurementId,
        $userId
    ];

    try {
        $result = $db->query($query, $params);
        
        return true;
    } catch (Exception $e) {
        error_log("Hiba a vérnyomás adat törlése közben: " . $e->getMessage());
        throw $e;
    }
}

if (!isset($_SESSION['user_id'])) {
    echo "<script type='text/javascript'>
        alert('A funkció használatához be kell jelentkezni.');
        window.location.href = '/bejelentkezes';
        </script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $userId = (int)$_SESSION['user_id'];
    $errors = [];
    
    if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
        $errors[] = "Érvénytelen mérés azonosító." . $_POST['id'];
    } else {
        $measurementId = (int)$_POST['id'];
        
        try {
            $result = deleteBloodPressureMeasurement($measurementId, $userId, $db);
            if ($result === true) {
                echo "<script type='text/javascript'>
                    alert('Vérnyomásmérés sikeresen törölve!');
                    window.location.href = '/vernyomasnaplo';
                    </script>";
                exit();
            } else {
                $errors[] = "A megadott azonosítójú mérés nem található vagy nem az Ön adatai közé tartozik.";
            }
        } catch (Exception $e) {
            $errors[] = "Váratlan hiba történt: " . $e->getMessage();
            error_log("Vérnyomásmérés törlési hiba: " . $e->getMessage());
        }
    }

    if (!empty($errors)) {
        $errorMessage = addslashes(implode("\\n", $errors));
        echo "<script type='text/javascript'>
            alert('" . $errorMessage . "');
            window.location.href = '/vernyomasnaplo';
            </script>";
        exit();
    }
}
?>