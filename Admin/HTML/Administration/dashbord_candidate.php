<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashborad candidate</title>
    <link rel="stylesheet" href="../../CSS/Administration/dashboard_candidate.css">
</head>

<body>
    <?php
    require_once "../../../includes/config_session.php";
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../../../first_page.php");
        exit();
    }
    if (isset($_SESSION["errors_registers"])) {
        echo "<script type='text/javascript'>alert('Election is in Progress can\'t Register');</script>";
        unset($_SESSION['errors_registers']);
    }
    if (isset($_SESSION["errors_cand"])) {
        $errors = $_SESSION["errors_cand"];
        foreach ($errors as $error) {
            echo "<script type='text/javascript'>alert('$error');</script>";
        }
        unset($_SESSION['errors_cand']);
    }
    ?>
    <div class="parent_container">
        <div class="container1">
            <div class="adm_ul">
                <h1>Administrator</h1>
                <ul>
                    <a href="./dashbord_candidate.php">
                        <li>Dashboard</li>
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
                <div class="dashboard">
                    <h1>Dashboard</h1>

                </div>
                <div class="candidate_party">
                    <div class="candidate">
                        <a href="./dashbord_candidate.php"><button>Candidate</button></a>
                    </div>
                    <div class="party">
                        <a href="./dashboard_party.php"><button>Party</button></a>
                    </div>
                </div>
                <form action="../../../includes/Admin/dash_cand.php" method="post">
                    <div class="select_type_seat_number">
                        <div class="select_type_conatianer">
                            <label for="select_type">Select Type</label>
                            <select name="select_type" id="select_type">
                                <option value="National Assembly">National Assembly</option>
                                <option value="Provisional Assembly">Provisional Assembly</option>
                            </select>
                        </div>
                        <div class="type_seat_number_contaier">
                            <label for="type_seat_number">Type Seat Number</label>
                            <input type="text" name="type_seat_number" id="type_seat_number">
                        </div>
                        <div class="id">
                            <label for="election_id">Election ID</label>
                            <input type="text" name="election_id">
                        </div>
                    </div>
                    <button type="submit">Search</button>
                </form>
                <?php
                if (isset($_SESSION['results'])) {
                    $results = $_SESSION['results'];
                    $rowCount = 1;
                    echo "<div class='table'>
            <table>
                <tr>
                    <th>S.No</th>
                    <th>CANDIDATE NAME</th>
                    <th>PARTY NAME</th>
                    <th>SIGN</th>
                    <th>VOTES</th>
                </tr>";
                    foreach ($results as $result) {
                        $bgColor = ($rowCount % 2 == 0) ? 'black' : 'white';
                        $textColor = ($rowCount % 2 == 0) ? 'white' : 'black';
                        echo "<tr style='background-color: $bgColor; color: $textColor;'>
                <td>{$rowCount}</td>
                <td>{$result['candidate_name']}</td>
                <td>{$result['party_name']}</td>
                <td>{$result['candidate_sign']}</td>
                <td>{$result['total_votes']}</td>
              </tr>";
                        $rowCount++;
                    }
                    echo "</table>
      </div>";
                    unset($_SESSION['results']);
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>