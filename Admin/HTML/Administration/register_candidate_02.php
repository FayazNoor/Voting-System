<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Candidate</title>
    <link rel="stylesheet" href="../../CSS/Administration/register_candidate_02.css">
</head>
<body>
<?php
    require_once "../../../includes/config_session.php";
    require_once "../../../includes/dbh.php";
    require_once "../../../includes/Admin/controls/checking_contr.php";
    if (check_election($pdo)) {
        $_SESSION["errors_registers"] = "Election is in Progress can't Register";
        header("Location: dashbord_candidate.php");
        exit();
    }
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../../../first_page.php");
        exit();
    }
    if (isset($_SESSION["errors_cand"])) {
        $errors = $_SESSION["errors_cand"];
        foreach ($errors as $error) {
            echo "<script type='text/javascript'>alert('$error');</script>";
        }
        unset($_SESSION['errors_cand']);
    }
    if(isset($_GET["register"]) && $_GET["register"] ==="success")
    {
        echo "<script type='text/javascript'>alert('Registration Successful');</script>";
    }
    ?>
    <div class="parent_container">
        <div class="container1">
            <div class="adm_ul">
                <h1>Administrator</h1>
                <ul>
                    <a href="./dashbord_candidate.php"><li>Dashborad</li></a>
                    <a href="./votes.php"><li>Votes</li></a>
                    <a href="./candidate.php"><li>Candidates</li></a>
                    <a href="./parties.php"><li>Parties</li></a>
                    <a href="./register_seat.php"><li>Register</li></a>
                    <a href="./election.php"><li>Election</li></a> 
                </ul>
                <a href="../../../includes/Admin/logout.php"><h1 class="sign_out">Sign Out</h1></a>
            </div>
        </div>
        <div class="container2">
            <div class="inner_container">
                <h1>Register</h1>
                    <div class="seat_conatainer">
                        <div class="seat">
                            <a href="./register_seat.php"><button>Seat</button></a>
                        </div>
                        <div class="party">
                            <a href="./register_party.php"><button>Party</button></a>
                        </div>
                        <div class="candidate">
                            <a href="./register_candidate.php"><button>Candidate</button></a>
                        </div>
                    </div>
                    <form action="../../../includes/Admin/register_candseat.php" method="post">
                        <div class="form">
                            <div class="input">
                                <div class="input_container1">
                                    <label for="candidate_cnic">Candidate CNIC</label>
                                    <input type="text" name="candidate_cnic">
                                </div>
                                <div class="input_container2">
                                    <div class="input_container1">
                                        <label for="select_type">Select Type</label>
                                        <select name="select_type">
                                            <option value="National Assembly">National Assembly</option>
                                            <option value="Provisional Assembly">Provisional Assembly</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="input_container3">
                                    <label for="type_seat_no">Type Seat.no</label>
                                    <input type="text" name="type_seat_no">
                                </div>
                                <div class="input_container4">
                                    <label for="sign">Sign</label>
                                    <input type="text" name="sign">
                                </div>
                                <div class="input_container4">
                                    <a href=""><button>Register</button></a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
        </div>
    </div>
</body>
</html>