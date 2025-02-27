<?php
require_once LIB_PATH . 'Database.php';
require_once MODEL_PATH . 'UserModel.php';
require_once MODEL_PATH . 'GenderModel.php';
require_once MODEL_PATH . 'ActivityModel.php';
require_once MODEL_PATH . 'GoalModel.php';

class RegistrationHandler {
    private Database $database;
    private User $userModel;
    private Gender $genderModel;
    private Activity $activityModel;
    private Goal $goalModel;
    
    private const USERNAME_MIN_LENGTH = 3;
    private const USERNAME_MAX_LENGTH = 255;
    private const EMAIL_MIN_LENGTH = 5;
    private const EMAIL_MAX_LENGTH = 320;
    private const PASSWORD_MIN_LENGTH = 8;
    private const PASSWORD_MAX_LENGTH = 255;
    private const HEIGHT_MIN = 40;
    private const HEIGHT_MAX = 250;
    private const WEIGHT_MIN = 3;
    private const WEIGHT_MAX = 350;
    private const MAX_AGE_YEARS = 100;
    
    private const VALID_GENDERS = ['male', 'female'];
    private const VALID_ACTIVITY_LEVELS = ['never', 'occasionally', 'regularly'];
    private const VALID_GOALS = ['lose', 'monitoring', 'gain_weight'];
    private const VALID_YES_NO = ['yes', 'no'];
    private const VALID_MED_ALLERGIES = ['yes', 'no', 'not_sure'];
    private const VALID_MEDICATIONS = ['yes', 'no', 'occasionally'];
    private const VALID_HEALTH_CONDITIONS = ['yes', 'no', 'previously'];
    
    private array $formData = [];
    private array $validationErrors = [];
    
    public function __construct() {
        $this->database = new Database();
        $this->userModel = new User();
        $this->genderModel = new Gender();
        $this->activityModel = new Activity();
        $this->goalModel = new Goal();
    }

    public function processRegistration(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
        
        $this->collectFormData();
        
        if (empty($this->formData)) {
            $this->showError('Kérjük töltsd ki az összes mezőt!');
            return;
        }
        
        $this->validateFormData();
        
        if (!empty($this->validationErrors)) {
            $this->showError($this->validationErrors[0]);
            return;
        }
        
        $this->registerUser();
    }

    private function collectFormData(): void {
        $requiredFields = [
            'username', 'email', 'birthday', 'gender', 'password', 
            'passwordConfirmation', 'height', 'weight', 'exerciseFrequency', 
            'goal', 'allergy', 'medAllergies', 'medications', 
            'healthConditions', 'chronicDisease', 'terms', 'data_protection'
        ];
        
        foreach ($requiredFields as $field) {
            if (!isset($_POST[$field]) || (is_string($_POST[$field]) && trim($_POST[$field]) === '')) {
                return;
            }
            $this->formData[$field] = is_string($_POST[$field]) ? trim($_POST[$field]) : $_POST[$field];
        }
 
        $this->formData['newsletter'] = $_POST['newsletter'] ?? '';
    }

    private function validateFormData(): void {
        $this->validateUsername();
        $this->validateEmail();
        $this->validateBirthday();
        $this->validateGender();
        $this->validatePassword();
        $this->validateHeight();
        $this->validateWeight();
        $this->validateExerciseFrequency();
        $this->validateGoal();
        $this->validateEnum('allergy', self::VALID_YES_NO, 'Az ételallergia csak [igen/nem] lehet!');
        $this->validateEnum('medAllergies', self::VALID_MED_ALLERGIES, 'Az orvosságallergia csak [igen/nem/nem tudom] lehet!');
        $this->validateEnum('medications', self::VALID_MEDICATIONS, 'A gyógyszerek csak [igen/nem/ritkán] lehetnek!');
        $this->validateEnum('healthConditions', self::VALID_HEALTH_CONDITIONS, 'Az egészségi állapot csak [igen/nem/korábban] lehet!');
        $this->validateEnum('chronicDisease', self::VALID_YES_NO, 'A krónikus betegség csak [igen/nem] lehet!');
        $this->validateTerms();
    }

    private function validateUsername(): void {
        $username = $this->formData['username'];
        if (strlen($username) < self::USERNAME_MIN_LENGTH || strlen($username) > self::USERNAME_MAX_LENGTH) {
            $this->validationErrors[] = 'A felhasználónévnek 3 és 255 karakter között kell lennie!';
        }
    }

    private function validateEmail(): void {
        $email = $this->formData['email'];
        if (strlen($email) < self::EMAIL_MIN_LENGTH || 
            strlen($email) > self::EMAIL_MAX_LENGTH || 
            !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->validationErrors[] = 'Az email címnek valós email címnek kell lennie!';
        } else if (!$this->userModel->isEmailUniqueByEmail($email)) {
            $this->validationErrors[] = 'Az email cím már foglalt!';
        }
    }

    private function validateBirthday(): void {
        $birthday = $this->formData['birthday'];
        
        try {
            $birthdayDate = new DateTime($birthday);
            $today = new DateTime();
            $minDate = clone $today;
            $minDate->modify('-' . self::MAX_AGE_YEARS . ' years');
            
            if ($birthdayDate > $today || $birthdayDate < $minDate) {
                $this->validationErrors[] = 'A születési dátumnak nem lehet a jövőben vagy 100 évvel ezelőtt!';
            }
        } catch (Exception $e) {
            $this->validationErrors[] = 'Érvénytelen dátumformátum!';
        }
    }

    private function validateGender(): void {
        $this->validateEnum('gender', self::VALID_GENDERS, 'A nem csak [férfi/nő] lehet!');
    }

    private function validatePassword(): void {
        $password = $this->formData['password'];
        $passwordConfirmation = $this->formData['passwordConfirmation'];
        
        if (strlen($password) < self::PASSWORD_MIN_LENGTH || strlen($password) > self::PASSWORD_MAX_LENGTH) {
            $this->validationErrors[] = 'A jelszónak legalább 8 karakter hosszúnak és maximum 255 karakter hosszúnak kell lennie!';
            return;
        }
        
        if ($password !== $passwordConfirmation) {
            $this->validationErrors[] = 'A jelszavak nem egyeznek!';
        }
    }
    
    private function validateHeight(): void {
        $height = (int)$this->formData['height'];
        if ($height < self::HEIGHT_MIN || $height > self::HEIGHT_MAX) {
            $this->validationErrors[] = 'A magasságnak 40 és 250 között kell lennie!';
        }
    }

    private function validateWeight(): void {
        $weight = (int)$this->formData['weight'];
        if ($weight < self::WEIGHT_MIN || $weight > self::WEIGHT_MAX) {
            $this->validationErrors[] = 'A súlynak 3 és 350 között kell lennie!';
        }
    }

    private function validateExerciseFrequency(): void {
        $this->validateEnum('exerciseFrequency', self::VALID_ACTIVITY_LEVELS, 'Az edzés gyakorisága csak [kevés/ormál/magas] lehet!');
    }

    private function validateGoal(): void {
        $this->validateEnum('goal', self::VALID_GOALS, 'A cél csak [fogyni/figyelni/hízni] lehet!');
    }
    
    private function validateEnum(string $field, array $allowedValues, string $errorMessage): void {
        if (!in_array($this->formData[$field], $allowedValues, true)) {
            $this->validationErrors[] = $errorMessage;
        }
    }
    
    private function validateTerms(): void {
        if ($this->formData['terms'] !== 'on') {
            $this->validationErrors[] = 'Kérjük elfogadja a szolgáltatásokat!';
        }
        if ($this->formData['data_protection'] !== 'on') {
            $this->validationErrors[] = 'Kérjük fogadja el az adatvédelmi irányelveket!';
        }
    }

    public function generateRandomSalt() {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $salt = '';
        for ($i = 0; $i < 64; $i++) {
            $salt .= $characters[random_int(0, strlen($characters) - 1)];
        }
        return $salt;
    }

    public function register($userName, $userEmail, $userBirthday, $userPassword, $userHeight, $userIsAllergic, $userIsAllergicToMedicines, $userIsTakingMedicine, $userIsHaveHealthProblem, $userIsHaveChronicIllness, $userIsDoctor, $genderId, $activityId, $userWeight, $goalId)
    {
        $userPasswordSalt = $this->generateRandomSalt();

        $query = "INSERT INTO " . DB_PREFIX . "user 
          (user_name, user_email, user_birthday, user_password, user_password_salt, user_height, user_is_allergic, user_is_allergic_to_medicines, user_is_taking_medicine, user_is_have_health_problem, user_is_have_chronic_illness, user_is_doctor, gender_id, activity_id)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $params = [
            $userName,
            $userEmail,
            $userBirthday,
            $userPassword,
            $userPasswordSalt,
            $userHeight,
            $userIsAllergic,
            $userIsAllergicToMedicines,
            $userIsTakingMedicine,
            $userIsHaveHealthProblem,
            $userIsHaveChronicIllness,
            $userIsDoctor,
            $genderId,
            $activityId,
        ];

        try {
            $this->database->query($query, $params);

            $userId = $this->userModel->getUserIdByEmail($userEmail);
            $date = (new DateTime('now', new DateTimeZone('UTC')))->format('Y-m-d');
            $query2 = "INSERT INTO " . DB_PREFIX . "user_weight 
              (user_weight_weight, user_weight_date, user_id)
              VALUES (?, ?, ?)";
            $params2 = [
                $userWeight,
                $date,
                $userId,
            ];
            $this->database->query($query2, $params2);

            $goalId = 1;
            $query3 = "INSERT INTO " . DB_PREFIX . "user_goal 
              (goal_id, user_id)
              VALUES (?, ?)";
            $params3 = [
                $goalId,
                $userId,
            ];
            $this->database->query($query3, $params3);
            return true;
        } catch (Exception $e) {
            echo "Hiba: " . $e->getMessage();
            return false;
        }
    }
    
    private function registerUser(): void {
        $genderMapping = [
            'male' => 'Férfi',
            'female' => 'Nő'
        ];
        
        $activityMapping = [
            'never' => 'Kevés',
            'occasionally' => 'Normál',
            'regularly' => 'Magas'
        ];
        
        $goalMapping = [
            'lose' => 'Fogyás',
            'monitoring' => 'Csak nyomonkövetés',
            'gain_weight' => 'Tömegnövelés'
        ];

        $genderId = $this->genderModel->getGenderIdByName($genderMapping[$this->formData['gender']]);
        $activityId = $this->activityModel->getActivityIdByName($activityMapping[$this->formData['exerciseFrequency']]);
        $goalId = $this->goalModel->getGoalIdByName($goalMapping[$this->formData['goal']]);

        if ($genderId === -1) {
            $this->showError('Hiba történt a nem meghatározása során!');
            return;
        }
        
        if ($activityId === -1) {
            $this->showError('Hiba történt az aktivitás meghatározása során!');
            return;
        }
        
        if ($goalId === -1) {
            $this->showError('Hiba történt a cél meghatározása során!');
            return;
        }
        
        $userData = [
            'username' => $this->formData['username'],
            'email' => $this->formData['email'],
            'birthday' => $this->formData['birthday'],
            'password' => password_hash($this->formData['password'], PASSWORD_BCRYPT),
            'height' => (int)$this->formData['height'],
            'weight' => (int)$this->formData['weight'],
            'allergy' => $this->formData['allergy'] === 'yes' ? 1 : 0,
            'medAllergies' => $this->getBooleanValue($this->formData['medAllergies'], ['yes' => 1, 'not_sure' => 2, 'no' => 0]),
            'medications' => $this->getBooleanValue($this->formData['medications'], ['yes' => 1, 'occasionally' => 2, 'no' => 0]),
            'healthConditions' => $this->getBooleanValue($this->formData['healthConditions'], ['yes' => 1, 'previously' => 2, 'no' => 0]),
            'chronicDisease' => $this->formData['chronicDisease'] === 'yes' ? 1 : 0,
            'is_admin' => 0,
            'genderId' => $genderId,
            'activityId' => $activityId,
            'goalId' => $goalId,
            'newsletter' => isset($this->formData['newsletter']) && $this->formData['newsletter'] === 'on' ? 1 : 0
        ];

        if ($this->register(
            $userData['username'],
            $userData['email'],
            $userData['birthday'],
            $userData['password'],
            $userData['height'],
            $userData['allergy'],
            $userData['medAllergies'],
            $userData['medications'],
            $userData['healthConditions'],
            $userData['chronicDisease'],
            $userData['is_admin'],
            $userData['genderId'],
            $userData['activityId'],
            $userData['weight'],
            $userData['goalId']
        )) {
            $this->showSuccess();
        } else {
            $this->showError('Hiba történt a regisztráció során!');
        }
    }

    private function getBooleanValue(string $value, array $mapping): int {
        return $mapping[$value] ?? 0;
    }

    private function showError(string $message): void {
        echo "<script type='text/javascript'>
            alert('$message');
            window.location.href = '/';
            </script>";
        exit();
    }
    
    private function showSuccess(): void {
        echo "<script type='text/javascript'>
            alert('Sikeres regisztráció!');
            window.location.href = '/bejelentkezes';
            </script>";
        exit();
    }
}

$handler = new RegistrationHandler();
$handler->processRegistration();
