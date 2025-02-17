<?php
class Goal {
    private $db;
    private $goalId;
    private $goalGoal;

    public function __construct() {
        $this->db = new Database();
    }

    public function getGoalIdByName($goal) {
        $query = "SELECT goal_id FROM " . DB_PREFIX . "goal WHERE goal_goal = ?";
        $params = [$goal];
        $stmt = $this->db->query($query, $params);
        if ($stmt->num_rows > 0) {
            $row = $stmt->fetch_assoc();
            return $row['goal_id'];
        }
        return -1;
    }
}
