<?php

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = $_POST["party_name"];
    $sign = $_POST["party_sign"];
    $chairman = $_POST["chairman"];
    $HQ = $_POST["headquarter"];
    $date = $_POST["date_created"];
    try {
        require_once '../dbh.php';
        require_once 'controls/party_contr.php';
        require_once "../config_session.php";
        $errors = [];
        if ($name != "IND") {
            // Error handling

            if (is_input_empty($name, $sign, $chairman, $HQ, $date)) {
                $errors["empty_input"] = 'Some inputs are empty';
                echo "1";
            } else if (is_Party_available($pdo, $name)) {
                $errors['party_error'] = 'Party is already registered';
                echo "2";
            }

            if ($errors) {
                $_SESSION["errors_party"] = $errors;
                header("Location: ../../Admin/HTML/Administration/register_party.php");
            } else {
                add_party($pdo, $name, $sign, $chairman, $HQ, $date);
                header("Location: ../../Admin/HTML/Administration/register_party.php?register=success");
                $pdo = null;
                $stmt = null;
            }

        } else {
            if (is_Party_available($pdo, $name)) {
                $errors['party_error'] = 'Party is already registered';
                echo "2";
            }
            if ($errors) {
                $_SESSION["errors_party"] = $errors;
                header("Location: ../../Admin/HTML/Administration/register_party.php");
            } else {

                $sign = null;
                $chairman = null;
                $HQ = null;
                $date = null;
                add_party($pdo, $name, $sign, $chairman, $HQ, $date);
                header("Location: ../../Admin/HTML/Administration/register_party.php?register=success");
                $pdo = null;
                $stmt = null;
            }
        }
        die();
    } catch (PDOException $e) {
        die('Query failed:' . $e->getMessage());
    }
} else {
    header("Location: ../../Admin/HTML/register.php");
    die();
}