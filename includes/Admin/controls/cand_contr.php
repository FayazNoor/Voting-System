<?php
declare(strict_types=1);

function is_input_empty($name, $fname, $cnic, $phone, $address, $dob, $pid)
{
    if (empty($name) || empty($fname) || empty($cnic) || empty($phone) || empty($address) || empty($dob) || empty($pid)) {
        return true;
    } else {
        return false;
    }
}
function is_inpt_empty($cnic,$type,$seat, $sign)
{
    if (empty($cnic) || empty($type) || empty($seat) || empty($sign) ) {
        return true;
    } else {
        return false;
    }
}

function is_cnic_taken($pdo, $cnic)
{
    $query = "SELECT CNIC  FROM candidate WHERE CNIC = :cnic;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":cnic", $cnic);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        return true;
    } else {
        return false;
    }
}
function check_cnic($pdo, $cnic,$seat)
{
    $query = "SELECT * FROM candidate_seat WHERE CANDIDATE_CNIC = :cnic AND SEAT_NO = :seat;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":cnic", $cnic);
    $stmt->bindParam(":seat", $seat);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        return true;
    } else {
        return false;
    }
}
function check_sign($pdo, $sign,$seat)
{
    $query = "SELECT * FROM candidate_seat WHERE SIGN = :sign AND SEAT_NO = :seat;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":sign", $sign);
    $stmt->bindParam(":seat", $seat);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        return true;
    } else {
        return false;
    }
}
function  check_ind($pdo, $cnic)
{
    $query = "SELECT * FROM candidate INNER join party on candidate.PARTY_ID = party.PARTY_ID WHERE CNIC :cnic;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":cnic", $cnic);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result["PARTY_NAME"] == "IND") {
        return true;
    } else {
        return false;
    }

}
function  fetch_sign($pdo, $cnic)
{
    $query = "SELECT * FROM candidate INNER join party on candidate.PARTY_ID = party.PARTY_ID WHERE CNIC :cnic;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":cnic", $cnic);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        return $result["SIGN"];
    } else {
        return null;
    }

}
function is_Party_available($pdo, $pid)
{
    $query = "SELECT *  FROM party WHERE PARTY_ID LIKE :pid;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":pid", $pid);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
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

function add_cand($pdo, $name, $fname, $cnic, $phone, $address, $dob, $pid)
{
    try {
        // Check if CNIC already exists in USER table
        $check_query = "SELECT COUNT(*) AS count FROM USER WHERE CNIC = :cnic";
        $check_stmt = $pdo->prepare($check_query);
        $check_stmt->bindParam(":cnic", $cnic);
        $check_stmt->execute();
        $result = $check_stmt->fetch(PDO::FETCH_ASSOC);

        if ($result['count'] > 0) {
            // CNIC already exists in USER table
            $query_admin = "INSERT INTO candidate (CNIC, PARTY_ID) VALUES (:cnic,:pid);";
            $stmt_admin = $pdo->prepare($query_admin);

            $stmt_admin->bindParam(":cnic", $cnic);
            $stmt_admin->bindParam(":pid", $pid);

            $stmt_admin->execute();
        }
        else
        {
            // CNIC does not exist, proceed with insertion
            $query = "INSERT INTO USER (CNIC, NAME, FATHER_NAME, PHONE_NO, DOB, ADDRESS)
                      VALUES (:cnic, :name, :fname, :phone, :dob, :address)";
            $stmt = $pdo->prepare($query);
    
            $stmt->bindParam(":cnic", $cnic);
            $stmt->bindParam(":name", $name);
            $stmt->bindParam(":fname", $fname);
            $stmt->bindParam(":phone", $phone);
            $stmt->bindParam(":address", $address);
            $stmt->bindParam(":dob", $dob);
    
            $stmt->execute();
    
            // Now insert into Candidate table
            $query_admin = "INSERT INTO candidate (CNIC, PARTY_ID) VALUES (:cnic,:pid);";
            $stmt_admin = $pdo->prepare($query_admin);

            $stmt_admin->bindParam(":cnic", $cnic);
            $stmt_admin->bindParam(":pid", $pid);

            $stmt_admin->execute();

        }


    } catch (Exception $e) {
        // Handle exception
        echo "Error: " . $e->getMessage();
    }
}

function add_candSeat($pdo,$cnic,$seat, $sign)
{
    try {
            $query_admin = "INSERT INTO candidate_seat (CANDIDATE_CNIC, SEAT_NO, SIGN) VALUES (:cnic, :seat, :sign);
            ";
            $stmt_admin = $pdo->prepare($query_admin);
            $stmt_admin->bindParam(":cnic", $cnic);
            $stmt_admin->bindParam(":seat", $seat);
            $stmt_admin->bindParam(":sign", $sign);

            $stmt_admin->execute();


    } catch (Exception $e) {
        // Handle exception
        echo "Error: " . $e->getMessage();
    }
}
