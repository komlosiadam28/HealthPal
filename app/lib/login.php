<?php
require_once LIB_PATH . 'Database.php';
require_once MODEL_PATH . 'UserModel.php';

class LoginHandler {
    private Database $database;
    private User $userModel;
    
    private const EMAIL_MIN_LENGTH = 5;
    private const EMAIL_MAX_LENGTH = 320;
    private const PASSWORD_MIN_LENGTH = 8;
    private const PASSWORD_MAX_LENGTH = 255;
    
    private array $formData = [];
    private array $validationErrors = [];
    
    public function __construct() {
        $this->database = new Database();
        $this->userModel = new User();
    }

    public function processLogin(): void {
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
        
        $this->authenticateUser();
    }

    private function collectFormData(): void {
        $requiredFields = ['email', 'password'];
        
        foreach ($requiredFields as $field) {
            if (!isset($_POST[$field]) || (is_string($_POST[$field]) && trim($_POST[$field]) === '')) {
                return;
            }
            $this->formData[$field] = is_string($_POST[$field]) ? trim($_POST[$field]) : $_POST[$field];
        }
    }

    private function validateFormData(): void {
        $this->validateEmail();
        $this->validatePassword();
    }

    private function validateEmail(): void {
        $email = $this->formData['email'];
        if (strlen($email) < self::EMAIL_MIN_LENGTH || 
            strlen($email) > self::EMAIL_MAX_LENGTH || 
            !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->validationErrors[] = 'Az email címnek valós email címnek kell lennie!';
        }
    }

    private function validatePassword(): void {
        $password = $this->formData['password'];
        
        if (strlen($password) < self::PASSWORD_MIN_LENGTH || 
            strlen($password) > self::PASSWORD_MAX_LENGTH) {
            $this->validationErrors[] = 'A jelszónak legalább 8 karakter hosszúnak és maximum 255 karakter hosszúnak kell lennie!';
        }
    }

    private function authenticateUser(): void {
        $email = $this->formData['email'];
        $password = $this->formData['password'];

        $userDetails = $this->userModel->getUserByEmail($email);
        
        if ($userDetails === -1) {
            $this->showError('Érvénytelen bejelentkezési adatok!');
            return;
        }
        
        if (!password_verify($password, $userDetails['user_password'])) {
            $this->logFailedLoginAttempt($email);
            $this->showError('Érvénytelen bejelentkezési adatok!');
            return;
        }

        $this->startUserSession($userDetails);
    }

    private function logFailedLoginAttempt(string $email): void {
        $query = "INSERT INTO " . DB_PREFIX . "login_attempts 
                  (login_attempt_email, login_attempt_timestamp, login_attempt_ip) 
                  VALUES (?, NOW(), ?)";
        
        $params = [
            $email,
            $_SERVER['REMOTE_ADDR']
        ];
        
        try {
            $this->database->query($query, $params);
        } catch (Exception $e) {
            error_log("Failed to log login attempt: " . $e->getMessage());
        }
    }

    private function startUserSession(array $userDetails): void {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_id'] = $userDetails['user_id'];
        $_SESSION['user_name'] = $userDetails['user_name'];
        $_SESSION['user_email'] = $userDetails['user_email'];
        
        echo "<script type='text/javascript'>
            window.location.href = '/home';
            </script>";
        exit();
    }

    private function showError(string $message): void {
        echo "<script type='text/javascript'>
            alert('$message');
            window.location.href = '/bejelentkezes';
            </script>";
        exit();
    }
}

$handler = new LoginHandler();
$handler->processLogin();