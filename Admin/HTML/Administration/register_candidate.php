<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Candidate</title>
    <link rel="stylesheet" href="../../CSS/Administration/register_candidate.css">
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
                </div>
                <div class="container">
                    <h1>Registration</h1>
                    <form action="../../../includes/Admin/register_cand.php" method="post">
                        <div class="container_item1">
                            <div class="name">
                                <label for="name">Name</label>
                                <input type="text" name="name">
                            </div>
                          <div class="father_name">
                            <label for="father_name">Father Name</label>
                            <input type="text" name="father_name">
                          </div>
                        </div>
                        <div class="container_item2">
                            <div class="cnic">
                                <label for="cnic">CNIC</label>
                                <input type="text" name="cnic">
                            </div>
                            <div class="phone">
                                <label for="phone">Phone Number</label>
                                <input type="text" name="phone">
                            </div>
                        </div>
                        <div class="container_item3">
                           <div class="address">
                            <label for="address">Address</label>
                            <input type="text" name="address">
                           </div>
                        </div>
                        <div class="container_item4">
                            <div class="password">
                                <label for="date_of_birth">DOB</label>
                                <input type="date" name="date_of_birth" >
                            </div>
                            <div class="confirm_password">
                                <label for="party_id">Party ID</label>
                                <input type="text" name="party_id" id="">
                            </div>
                        </div>
                        <div class="container_item5">
                            <button class="button">Register</button>
                        </div>
                    </form>
                    <div class="container_item6">
                       <a href="./register_candidate_02.php"><button class="button">Next</button></a>
                    </div>
                </div>
        </div>
    </div>
</body>
</html>