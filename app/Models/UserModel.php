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

    public function getUserIdByEmail($email) {
        $query = "SELECT user_id FROM " . DB_PREFIX . "user WHERE user_email = ?";
        $params = [$email];
        $stmt = $this->db->query($query, $params);
        
        if ($stmt->num_rows > 0) {
            $row = $stmt->fetch_assoc();
            return $row['user_id'];
        }
        return -1;
    }
    

    public function registerUser($userName, $userEmail, $userPassword, $userBirthday, $userHeight, $userIsAllergic, $userIsAllergicToMedicines, $userIsTakingMedicine, $userIsHaveHealthProblem, $userIsHaveChronicIllness, $userIsDoctor, $genderId, $activityId, $userWeight, $goalId) {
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
            $activityId,
        ];
    
        try {
            $this->db->query($query, $params);

            $userId = $this->getUserIdByEmail($userEmail);
            $date = (new DateTime('now', new DateTimeZone('UTC')))->format('Y-m-d');
            $query2 = "INSERT INTO " . DB_PREFIX . "user_weight 
              (user_weight_weight, user_weight_date, user_id)
              VALUES (?, ?, ?)";
            $params2 = [
                $userWeight,
                $date,
                $userId,
            ];
            $this->db->query($query2, $params2);

            $goalId = 1;
            $query3 = "INSERT INTO " . DB_PREFIX . "user_goal 
              (goal_id, user_id)
              VALUES (?, ?)";
            $params3 = [
                $goalId,
                $userId,
            ];
            $this->db->query($query3, $params3);
            return true;
        } catch (Exception $e) {
            echo "Hiba: " . $e->getMessage();
            return false;
        }
    }
}
