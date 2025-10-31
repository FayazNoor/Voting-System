<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Party Result</title>
    <link rel="stylesheet" href="../../CSS/Dashboard/result_party.css">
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
    if (isset($_SESSION["errors_party"])) {
        $errors = $_SESSION["errors_party"];
        foreach ($errors as $error) {
            echo "<script type='text/javascript'>alert('$error');</script>";
        }
        unset($_SESSION['errors_party']);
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
                    <form action="../../../includes/Voter/result_party.php" method="post">
                        <div class="id">
                            <label for="election_id">Election ID</label>
                            <input type="text" name="election_id">
                        </div>
                        <div class="select_type_province">
                            <div class="select_type_container">
                                <label for="select_type">Select Type</label>
                                <select name="select_type">
                                    <option value="National Assembly">National Assembly</option>
                                    <option value="Provincial Assembly">Provincial Assembly</option>
                                </select>
                            </div>
                            <div class="province">
                                <label for="province">Province</label>
                                <select name="province">
                                    <option value="KPK">KPK</option>
                                    <option value="PUNJAB">PUNJAB</option>
                                    <option value="SINDH">SINDH</option>
                                    <option value="BALOCHISTAN">BALOCHISTAN</option>
                                </select>
                            </div>
                        </div>
                        <div class="submit_button">
                            <button type="submit" class="styled-button">Search</button>
                        </div>
                    </form>
                    <?php
                    if (isset($_SESSION['results'])) {
                        $results = $_SESSION['results'];
                        $rowCount = 1;
                        echo "<div class='table'>
            <table>
                <tr>
                    <th>S.No</th>
                    <th>PARTY NAME</th>
                    <th>TOTAL SEATS</th>
                    <th>TOTAL SEATS WON</th>
                    <th>PERCENTAGE</th>
                </tr>";
                        foreach ($results as $result) {
                            $bgColor = ($rowCount % 2 == 0) ? 'black' : 'white';
                            $textColor = ($rowCount % 2 == 0) ? 'white' : 'black';
                            echo "<tr style='background-color: $bgColor; color: $textColor;'>
                <td>{$rowCount}</td>
                <td>{$result['Party Name']}</td>
                <td>{$result['Total Seats']}</td>
                <td>{$result['Total Seats Won']}</td>
                <td>{$result['Percentage']}</td>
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