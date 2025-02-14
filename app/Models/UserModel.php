<?php
class User {
    private $db;
    private $userId;
    private $userName;
    private $userEmail;
    private $userBirthday;
    private $userPassword;
    private $userHeight;
    private $userIsAllergic;
    private $userIsAllergicToMedicines;
    private $userIsTakingMedicine;
    private $userIsHaveHealthProblem;
    private $userIsHaveChronicIllness;
    private $userIsDoctor;
    private $genderId;
    private $activityId;

    public function __construct() {
        $this->db = new Database();
    }

    public function isEmailUniqueByEmail($email) {
        $query = "SELECT user_id FROM " . DB_PREFIX . "user WHERE user_email = ?";
        $params = [$email];
        $stmt = $this->db->query($query, $params);
        if ($stmt->num_rows > 0) {
            return false;
        }
        return true;
    }

    public function registerUser($userName, $userEmail, $userPassword, $userBirthday, $userHeight, $userIsAllergic, $userIsAllergicToMedicines, $userIsTakingMedicine, $userIsHaveHealthProblem, $userIsHaveChronicIllness, $userIsDoctor, $genderId, $activityId) {
        $query = "INSERT INTO " . DB_PREFIX . "user 
          (user_name, user_email, user_birthday, user_password, user_height, user_is_allergic, user_is_allergic_to_medicines, user_is_taking_medicine, user_is_have_health_problem, user_is_have_chronic_illness, user_is_doctor, gender_id, activity_id)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
        $params = [
            $userName, 
            $userEmail, 
            $userPassword, 
            $userBirthday, 
            $userHeight, 
            $userIsAllergic, 
            $userIsAllergicToMedicines, 
            $userIsTakingMedicine, 
            $userIsHaveHealthProblem, 
            $userIsHaveChronicIllness, 
            $userIsDoctor, 
            $genderId, 
            $activityId
        ];
        
    
        try {
            $this->db->query($query, $params);
            return true;
        } catch (Exception $e) {
            echo "Hiba: " . $e->getMessage();
            return false;
        }
    }
}
