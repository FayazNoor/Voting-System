<?php
declare(strict_types=1);

function is_input_empty($name, $fname, $cnic, $phone, $address, $dob,$na,$pa, $email, $password, $password2)
{
    if (empty($name) || empty($fname) || empty($cnic) || empty($phone) || empty($address) || empty($dob) || empty($na)|| empty($pa) || empty($email) || empty($password) || empty($password2)) {
        return true;
    } else {
        return false;
    }
}

function is_email_invalid($email)
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return true;
    } else {
        return false;
    }
}

function is_cnic_taken($pdo, $cnic)
{
    $query = "SELECT CNIC FROM voter WHERE CNIC = :cnic;";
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
function is_email_taken($pdo, $email)
{
    $query = "SELECT EMAIL FROM voter WHERE EMAIL = :email;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":email", $email);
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

function add_user($pdo, $name, $fname, $cnic, $phone, $address, $dob,$na,$pa, $email, $password)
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

            $query_admin = "INSERT INTO voter (CNIC, EMAIL, PASSWORD, NA_SEAT_NO, PA_SEAT_NO) VALUES (:cnic,:email, :hashed_pwd, :na,:pa);";
                        
            $stmt_admin = $pdo->prepare($query_admin);

            $options = [
                "cost" => 12
            ];
            $hashed_pwd = password_hash($password, PASSWORD_BCRYPT, $options);
            
            $stmt_admin->bindParam(":cnic", $cnic);
            $stmt_admin->bindParam(":email", $email);
            $stmt_admin->bindParam(":hashed_pwd", $hashed_pwd);
            $stmt_admin->bindParam(":na", $na);
            $stmt_admin->bindParam(":pa", $pa);
            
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
    
            // Now insert into ADMIN table
            $query_admin = "INSERT INTO voter (CNIC, EMAIL, PASSWORD, NA_SEAT_NO, PA_SEAT_NO) VALUES (:cnic,:email, :hashed_pwd, :na,:pa);";
            $stmt_admin = $pdo->prepare($query_admin);
    
            $options = [
                "cost" => 12
            ];
            $hashed_pwd = password_hash($password, PASSWORD_BCRYPT, $options);
    
            $stmt_admin->bindParam(":cnic", $cnic);
            $stmt_admin->bindParam(":email", $email);
            $stmt_admin->bindParam(":hashed_pwd", $hashed_pwd);
            $stmt_admin->bindParam(":na", $na);
            $stmt_admin->bindParam(":pa", $pa);
    
            $stmt_admin->execute();

        }


    } catch (Exception $e) {
        // Handle exception
        echo "Error: " . $e->getMessage();
    }
}
