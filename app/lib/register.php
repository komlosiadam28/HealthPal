<?php
require_once LIB_PATH . 'Database.php';

$database = new Database();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['birthday']) && isset($_POST['gender']) && isset($_POST['password']) && isset($_POST['passwordConfirmation']) && isset($_POST['height']) && isset($_POST['weight']) && isset($_POST['exerciseFrequency']) && isset($_POST['goal']) && isset($_POST['allergy']) && isset($_POST['medAllergies']) && isset($_POST['medications']) && isset($_POST['healthConditions']) && isset($_POST['chronicDisease']) && isset($_POST['terms']) && isset($_POST['data_protection'])) {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $birthday = $_POST['birthday'];
        $gender = $_POST['gender'];
        $password = $_POST['password'];
        $passwordConfirmation = $_POST['passwordConfirmation'];
        $height = $_POST['height'];
        $weight = $_POST['weight'];
        $exerciseFrequency = $_POST['exerciseFrequency'];
        $goal = $_POST['goal'];
        $allergy = $_POST['allergy'];
        $medAllergies = $_POST['medAllergies'];
        $medications = $_POST['medications'];
        $healthConditions = $_POST['healthConditions'];
        $chronicDisease = $_POST['chronicDisease'];
        $terms = $_POST['terms'];
        $data_protection = $_POST['data_protection'];
        echo "asd";
    } else {
        echo "<script type='text/javascript'>
        alert('Sikertelen regisztráció! Kérjük próbáld újra.');
        window.location.href = '/regisztracio'; // Visszairányítás
      </script>";
        exit();
    }
}
