<?php
class User
{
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

    public function __construct()
    {
        $this->db = new Database();
    }

    public function isEmailUniqueByEmail($email)
    {
        $query = "SELECT user_id FROM " . DB_PREFIX . "user WHERE user_email = ?";
        $params = [$email];
        $stmt = $this->db->query($query, $params);
        if ($stmt->num_rows > 0) {
            return false;
        }
        return true;
    }

    public function getUserByEmail($email)
    {
        $query = "SELECT * FROM " . DB_PREFIX . "user WHERE user_email = ?";
        $params = [$email];
        $stmt = $this->db->query($query, $params);

        if ($stmt->num_rows > 0) {
            $row = $stmt->fetch_assoc();
            return $row;
        }
        return -1;
    }

    public function getUserIdByEmail($email)
    {
        $query = "SELECT user_id FROM " . DB_PREFIX . "user WHERE user_email = ?";
        $params = [$email];
        $stmt = $this->db->query($query, $params);

        if ($stmt->num_rows > 0) {
            $row = $stmt->fetch_assoc();
            return $row['user_id'];
        }
        return -1;
    }
}
