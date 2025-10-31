<?php
declare(strict_types=1);

function is_input_empty($type, $seat, $place)
{
    if (empty($type) || empty($seat) || empty($place)) {
        return true;
    } else {
        return false;
    }
}

function is_Seat_available($pdo, $seat)
{
    $query = "SELECT *  FROM seat WHERE SEAT_NO =:seat;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":seat", $seat);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        return true;
    } else {
        return false;
    }
}

function add_seat($pdo, $type,$no,$place)
{
    try {
            $query_admin = "INSERT INTO seat (SEAT_NO, TYPE, PLACE) VALUES (:no,:type,:place)";
            $stmt_admin = $pdo->prepare($query_admin);
            $stmt_admin->bindParam(":no", $no);
            $stmt_admin->bindParam(":type", $type);
            $stmt_admin->bindParam(":place", $place);

            $stmt_admin->execute();


    } catch (Exception $e) {
        // Handle exception
        echo "Error: " . $e->getMessage();
    }
}
