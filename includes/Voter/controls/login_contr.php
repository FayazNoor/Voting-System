<?php
declare(strict_types= 1);

function is_input_empty($email, $password)
{
    if ( empty($email) || empty($password)) {
        return true;
    } else {
        return false;
    }
}
function check_email($pdo,$email)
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
function get_user($pdo,$email)
{
    $query = "SELECT * FROM voter INNER JOIN user ON voter.CNIC=user.CNIC Where EMAIL = :email;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":email", $email);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result;
}
function password_matching($pdo,$password,$email)
{
    $result = get_user($pdo,$email);
    $hashed_pwd = $result["PASSWORD"];
    if (password_verify($password,$hashed_pwd)) {
        return true;
    } else {
        return false;
    }

}