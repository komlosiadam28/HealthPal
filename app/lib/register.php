<?php
require_once LIB_PATH . 'Database.php';
require_once MODEL_PATH . 'UserModel.php';
require_once MODEL_PATH . 'GenderModel.php';
require_once MODEL_PATH . 'ActivityModel.php';
require_once MODEL_PATH . 'GoalModel.php';

$database = new Database();
$user = new User();
$genderModel = new Gender();
$activityModel = new Activity();
$goalModel = new Goal();

function error($message)
{
    echo "<script type='text/javascript'>
        alert('$message');
        window.location.href = '/';
        </script>";
    exit();
}

function success()
{
    echo "<script type='text/javascript'>
        alert('Sikeres regisztráció!');
        window.location.href = '/bejelentkezes';
        </script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['birthday']) && isset($_POST['gender']) && isset($_POST['password']) && isset($_POST['passwordConfirmation']) && isset($_POST['height']) && isset($_POST['weight']) && isset($_POST['exerciseFrequency']) && isset($_POST['goal']) && isset($_POST['allergy']) && isset($_POST['medAllergies']) && isset($_POST['medications']) && isset($_POST['healthConditions']) && isset($_POST['chronicDisease']) && isset($_POST['terms']) && isset($_POST['data_protection']) && isset($_POST['newsletter'])) {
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
        $newsletter = $_POST['newsletter'];

        if ($username != null && $username != "" && strlen($username) < 3 || strlen($username) > 255) {
            error('A felhasználónévnek 3 és 255 karakter között kell lennie!');
        } else if ($email != null && $email != "" && strlen($email) < 5 || strlen($email) > 320 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            error('Az email címnek valós email címnek kell lennie!');
        } else if ($birthday != null && $birthday != "") {
            $birthdayDate = new DateTime($birthday);
            $today = new DateTime();
            $minDate = clone $today;
            $minDate->modify('-100 years');

            if ($birthdayDate > $today || $birthdayDate < $minDate) {
                error('A születési dátumnak nem lehet a jövőben vagy 100 évvel ezelőtt!');
            } else if ($gender != null && $gender != "" && $gender != "male" && $gender != "female") {
                error('A nem csak [férfi/nő] lehet!');
            } else if ($password != null && $password != "" && strlen($password) < 8 || strlen($password) > 255) {
                error('A jelszónak legalább 8 karakter hosszúnak és maximum 255 karakter hosszúnak kell lennie!');
            } else if ($passwordConfirmation != null && $passwordConfirmation != "" && (strlen($passwordConfirmation) < 8 || strlen($passwordConfirmation) > 255)) {
                error('A jelszónak legalább 8 karakter hosszúnak és maximum 255 karakter hosszúnak kell lennie!');
            } else if ($height != null && $height != "" && $height < 40 || $height > 250) {
                error('A magasságnak 40 és 250 között kell lennie!');
            } else if ($weight != null && $weight != "" && $weight < 3 || $weight > 350) {
                error('A súlynak 3 és 350 között kell lennie!');
            } else if ($exerciseFrequency != null && $exerciseFrequency != "" && $exerciseFrequency != "never" && $exerciseFrequency != "occasionally" && $exerciseFrequency != "regularly") {
                error('Az edzés gyakorisága csak [kevés/ormál/magas] lehet!');
            } else if ($goal != null && $goal != "" && $goal != "lose" && $goal != "monitoring" && $goal != "gain_weight") {
                error('A cél csak [fogyni/figyelni/hízni] lehet!');
            } else if ($allergy != null && $allergy != "" && $allergy != "yes" && $allergy != "no") {
                error('Az ételallergia csak [igen/nem] lehet!');
            } else if ($medAllergies != null && $medAllergies != "" && $medAllergies != "yes" && $medAllergies != "no" && $medAllergies != "not_sure") {
                error('Az orvosságallergia csak [igen/nem/nem tudom] lehet!');
            } else if ($medications != null && $medications != "" && $medications != "yes" && $medications != "no" && $medications != "occasionally") {
                error('A gyógyszerek csak [igen/nem/ritkán] lehetnek!');
            } else if ($healthConditions != null && $healthConditions != "" && $healthConditions != "yes" && $healthConditions != "no" && $healthConditions != "previously") {
                error('Az egészségi állapot csak [igen/nem/korábban] lehet!');
            } else if ($chronicDisease != null && $chronicDisease != "" && $chronicDisease != "yes" && $chronicDisease != "no") {
                error('A krónikus betegség csak [igen/nem] lehet!');
            } else if ($terms != "on") {
                error('Kérjük elfogadja a szolgáltatásokat!');
            } else if ($data_protection != "on") {
                error('Kérjük fogadja el az adatvédelmi irányelveket!');
            } else if ($newsletter != "on") {
                error('Kérjük iratkozzon fel a hírlevélre!');
            } else {
                if ($password != $passwordConfirmation) {
                    error('A jelszavak nem egyeznek!');
                } else if (!$user->isEmailUniqueByEmail($email)) {
                    error('Az email cím már foglalt!');
                } else {
                    $genderId = $genderModel->getGenderIdByName($gender == "male" ? "Férfi" : "Nő");
                    $activityId = $activityModel->getActivityIdByName($exerciseFrequency == "never" ? "Kevés" : ($exerciseFrequency == "occasionally" ? "Normál" : "Magas"));
                    $goalId = $goalModel->getGoalIdByName($goal == "lose" ? "Fogyás" : ($goal == "monitoring" ? "Csak nyomonkövetés" : "Tömegnövelés"));

                    if ($genderId == -1) {
                        error('Hiba történt a nem meghatározása során!');
                    } else if ($activityId == -1) {
                        error('Hiba történt az aktivitás meghatározása során!');
                    } else if($goalId == -1) {
                        //error('Hiba történt a cél meghatározása során!');
                    } else {
                        $allergy = ($_POST['allergy'] == "yes") ? 1 : 0;
                        $medAllergies = ($_POST['medAllergies'] == "yes") ? 1 : ($_POST['medAllergies'] == "not_sure" ? 2 : 0);
                        $medications = ($_POST['medications'] == "yes") ? 1 : ($_POST['medications'] == "occasionally" ? 2 : 0);
                        $healthConditions = ($_POST['healthConditions'] == "yes") ? 1 : ($_POST['healthConditions'] == "previously" ? 2 : 0);
                        $chronicDisease = ($_POST['chronicDisease'] == "yes") ? 1 : 0;
                        $terms = ($_POST['terms'] == "on") ? 1 : 0;
                        $data_protection = ($_POST['data_protection'] == "on") ? 1 : 0;
                        $newsletter = ($_POST['newsletter'] == "on") ? 1 : 0;
                        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
                        if ($user->registerUser($username, $email, $birthday, $hashedPassword, $height, $allergy, $medAllergies, $medications, $healthConditions, $chronicDisease, 0, $genderId, $activityId, $weight, $goalId)) {
                            success();
                        } else {
                            //error('Hiba történt a regisztráció során!');
                        }
                    }
                }
            }
        } else {
            error('Kérjük töltsd ki az összes mezőt!');
        }
    }
}
