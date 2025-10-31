<?php
function check_election($pdo) {
    date_default_timezone_set('Asia/Karachi');
    $query = "SELECT STARTING_TIME, ENDING_TIME 
              FROM election 
              ORDER BY ENDING_TIME DESC 
              LIMIT 1";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
  
    if ($result) {
        $starting_time = strtotime($result['STARTING_TIME']);
        $ending_time = strtotime($result['ENDING_TIME']);
        $current_time = time();
        if ($current_time >= $starting_time && $current_time <= $ending_time) {
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }
  }
?>