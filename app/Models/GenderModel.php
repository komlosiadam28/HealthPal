<?php
class Gender {
    private $db;
    private $genderId;
    private $genderGender;

    public function __construct() {
        $this->db = new Database();
    }

    public function getGenderIdByName($gender) {
        $query = "SELECT gender_id FROM " . DB_PREFIX . "gender WHERE gender_gender = ?";
        $params = [$gender];
        $stmt = $this->db->query($query, $params);
        if ($stmt->num_rows > 0) {
            $row = $stmt->fetch_assoc();
            return $row['gender_id'];
        }
        return -1;
    }
}
