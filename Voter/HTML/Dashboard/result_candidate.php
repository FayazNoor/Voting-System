<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidate Result</title>
    <link rel="stylesheet" href="../../CSS/Dashboard/result_candidate.css">
</head>

<body>
    <?php
    require_once "../../../includes/config_session.php";
    require_once "../../../includes/dbh.php";
    require_once "../../../includes/Voter/controls/result_cand_contr.php";

    if (check_election($pdo)) {
        $_SESSION["errors_election"] = "Election is in Progress can't Register";
        header("Location: dashboard.php");
            exit();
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
                <h1>Voter Name</h1>
                <ul>
                    <a href="./dashboard.php">
                        <li>Dashborad</li>
                    </a>
                    <a href="./voting.php">
                        <li>Vote</li>
                    </a>
                    <a href="./candidate.php">
                        <li>Candidates</li>
                    </a>
                    <a href="./result_candidate.php">
                        <li>Result</li>
                    </a>
                </ul>
                <a href="../../../first_page.php">
                    <h1 class="sign_out">Sign Out</h1>
                </a>
            </div>
        </div>
        <div class="container2">
            <div class="inner_container">
                <h1>Result</h1>
                <div class="candidate_party">
                    <div class="candidate">
                        <a href="./result_candidate.php"><button>Candidate</button></a>
                    </div>
                    <div class="party">
                        <a href="./result_party.php"><button>Party</button></a>
                    </div>
                </div>
                <form action="../../../includes/Voter/result_cand.php" method="post">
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
    </div>
</body>

</html>