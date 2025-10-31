<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Party</title>
    <link rel="stylesheet" href="../../CSS/Administration/register_party.css">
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
    if (isset($_SESSION["errors_party"])) {
        $errors = $_SESSION["errors_party"];
        foreach ($errors as $error) {
            echo "<script type='text/javascript'>alert('$error');</script>";
        }
        unset($_SESSION['errors_party']);
    }
    if (isset($_GET["register"]) && $_GET["register"] === "success") {
        echo "<script type='text/javascript'>alert('Registration Successful');</script>";
    }
    ?>
    <div class="parent_container">
        <div class="container1">
            <div class="adm_ul">
                <h1>Administrator</h1>
                <ul>
                    <a href="./dashbord_candidate.php">
                        <li>Dashborad</li>
                    </a>
                    <a href="./votes.php">
                        <li>Votes</li>
                    </a>
                    <a href="./candidate.php">
                        <li>Candidates</li>
                    </a>
                    <a href="./parties.php">
                        <li>Parties</li>
                    </a>
                    <a href="./register_seat.php">
                        <li>Register</li>
                    </a>
                    <a href="./election.php">
                        <li>Election</li>
                    </a>
                </ul>
                <a href="../../../includes/Admin/logout.php">
                    <h1 class="sign_out">Sign Out</h1>
                </a>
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
                <form action="../../../includes/Admin/logout.php" method="post">
                    <div class="form">
                        <div class="input">
                            <div class="input_container1">
                                <label for="party_name">Party Name</label>
                                <input type="text" name="party_name">
                            </div>
                            <div class="input_container2">
                                <label for="party_sign">Party Sign</label>
                                <input type="text" name="party_sign">
                            </div>
                            <div class="input_container3">
                                <label for="chairman">Chairman</label>
                                <input type="text" name="chairman">
                            </div>
                            <div class="input_container4">
                                <label for="headquarter">Headquarters</label>
                                <input type="text" name="headquarter">
                            </div>
                            <div class="input_container5">
                                <label for="date_created">Date Created</label>
                                <input type="date" name="date_created">
                            </div>
                            <div class="input_container6">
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