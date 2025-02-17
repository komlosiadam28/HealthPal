<?php
class Activity {
    private $db;
    private $activityId;
    private $activityActivity;
    private $activityValue;

    public function __construct() {
        $this->db = new Database();
    }

    public function getActivityIdByName($activity) {
        $query = "SELECT activity_id FROM " . DB_PREFIX . "activity WHERE activity_activity = ?";
        $params = [$activity];
        $stmt = $this->db->query($query, $params);
        if ($stmt->num_rows > 0) {
            $row = $stmt->fetch_assoc();
            return $row['activity_id'];
        }
        return -1;
    }    
}
