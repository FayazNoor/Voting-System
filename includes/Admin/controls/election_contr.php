<?php
declare(strict_types=1);

function is_input_empty($start,$announce)
{
    if (empty($start) || empty($announce) ) {
        return true;
    } else {
        return false;
    }
}

function check_election($pdo)
{
    date_default_timezone_set('Asia/Karachi');
    $query = "SELECT ENDING_TIME 
              FROM election 
              ORDER BY ENDING_TIME DESC
              LIMIT 1";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $ending_time = strtotime($result['ENDING_TIME']);
        $current_time = time();
        if ($ending_time > $current_time) {
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }
}


function add_election($pdo, $start, $announce)
{
    try {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $query_admin = "INSERT INTO `election` (`STARTING_TIME`, `ENDING_TIME`, `STARTED_BY_ADMIN`) VALUES (:start, :announce, :admin_id)";
        
        $stmt_admin = $pdo->prepare($query_admin);
        $stmt_admin->bindParam(":start", $start);
        $stmt_admin->bindParam(":announce", $announce);
        $stmt_admin->bindParam(":admin_id", $_SESSION["user_id"]);
        $stmt_admin->execute();
        
        echo "Election successfully added.";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}

