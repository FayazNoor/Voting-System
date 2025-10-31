<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parties</title>
    <link rel="stylesheet" href="../../CSS/Administration/parties.css">
</head>
<body>
    <?php
        require_once "../../../includes/config_session.php";
        require_once "../../../includes/dbh.php";
        if (!isset($_SESSION['user_id'])) {
            header("Location: ../../../first_page.php");
            exit();
        }
        $query = "SELECT * FROM party";
        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <div class="parent_container">
        <div class="container1">
            <div class="adm_ul">
                <h1>Administrator</h1>
                <ul>
                    <a href="./dashbord_candidate.php"><li>Dashboard</li></a>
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
                <h1>Political Parties</h1>
                <div class="table">
                    <table>
                        <tr>
                            <th>Party ID</th>
                            <th>Party Name</th>
                            <th>Sign</th>
                            <th>Chairman</th>
                        </tr>
                        <?php foreach ($results as $result): ?>
                            <?php
                                static $rowCount = 1;
                                $bgColor = ($rowCount % 2 == 0) ? 'black' : 'white';
                                $textColor = ($rowCount % 2 == 0) ? 'white' : 'black';
                            ?>
                            <tr style="background-color: <?php echo $bgColor; ?>; color: <?php echo $textColor; ?>;">
                                <td><?php echo $result['PARTY_ID']; ?></td>
                                <td><?php echo $result['PARTY_NAME']; ?></td>
                                <td><?php echo $result['SIGN']; ?></td>
                                <td><?php echo $result['CHAIRMAN']; ?></td>
                            </tr>
                            <?php $rowCount++; ?>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
