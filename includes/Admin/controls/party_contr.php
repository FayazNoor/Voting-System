<?php
declare(strict_types=1);

function is_input_empty($name, $sign, $chairman,$HQ,$date)
{
    if (empty($name) || empty($sign) || empty($chairman) || empty($HQ) || empty($date)) {
        return true;
    } else {
        return false;
    }
}

function is_Party_available($pdo, $name)
{
    $query = "SELECT *  FROM party WHERE PARTY_NAME LIKE :name;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":name", $name);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        return true;
    } else {
        return false;
    }
}

function add_party($pdo, $name,$sign,$chairman,$HQ,$date)
{
    try {
            $query_admin = "INSERT INTO party (PARTY_NAME, SIGN, CHAIRMAN, CREATION_DATE, HEADQUARTER) VALUES (:name,:sign,:chairman,:date,:hq);";
            $stmt_admin = $pdo->prepare($query_admin);
            $stmt_admin->bindParam(":name", $name);
            $stmt_admin->bindParam(":sign", $sign);
            $stmt_admin->bindParam(":chairman", $chairman);
            $stmt_admin->bindParam(":hq", $HQ);
            $stmt_admin->bindParam(":date", $date);

            $stmt_admin->execute();


    } catch (Exception $e) {
        // Handle exception
        echo "Error: " . $e->getMessage();
    }
}
