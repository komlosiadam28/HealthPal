<?php
require_once LIB_PATH . 'Database.php';

function validateCycleData($data) {
    $errors = [];
    $validatedData = [];

    if (!isset($data['periodStart']) || empty($data['periodStart'])) {
        $errors[] = "A periódus kezdete kötelező mező.";
    } else {
        $startDate = date('Y-m-d', strtotime($data['periodStart']));
        if ($startDate === false) {
            $errors[] = "Érvénytelen periódus kezdete dátum.";
        } else {
            $validatedData['startDate'] = $startDate;
        }
    }

    if (!isset($data['periodEnd']) || empty($data['periodEnd'])) {
        $errors[] = "A periódus vége kötelező mező.";
    } else {
        $endDate = date('Y-m-d', strtotime($data['periodEnd']));
        if ($endDate === false) {
            $errors[] = "Érvénytelen periódus vége dátum.";
        } else {
            $validatedData['endDate'] = $endDate;
        }
    }

    if (isset($validatedData['startDate']) && isset($validatedData['endDate'])) {
        if (strtotime($validatedData['endDate']) < strtotime($validatedData['startDate'])) {
            $errors[] = "A periódus vége nem lehet korábbi, mint a periódus kezdete.";
        }
    }

    $validatedData['notes'] = isset($data['notes']) && trim($data['notes']) !== '' 
        ? htmlspecialchars(trim($data['notes']), ENT_QUOTES, 'UTF-8') 
        : '';

    return [
        'data' => $validatedData,
        'errors' => $errors
    ];
}

function addCycle($startDate, $endDate, $userId, $db) {
    $query = "INSERT INTO " . DB_PREFIX . "cycle
              (cycle_start_date, 
               cycle_end_date, 
               user_id)
              VALUES (?, ?, ?)";

    $params = [
        $startDate,
        $endDate,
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

    $validationResult = validateCycleData($_POST);
    $errors = $validationResult['errors'];
    $validatedData = $validationResult['data'];

    if (empty($errors)) {
        $userId = (int)$_SESSION['user_id'];

        try {
            $result = addCycle(
                $validatedData['startDate'],
                $validatedData['endDate'],
                $userId,
                $db
            );

            if ($result === true) {
                echo "<script type='text/javascript'>
                    alert('Ciklus sikeresen rögzítve!');
                    window.location.href = '/ciklusnaplo';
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
            window.location.href='/ciklusnaplo';
        </script>";
        exit();
    }
}
?>