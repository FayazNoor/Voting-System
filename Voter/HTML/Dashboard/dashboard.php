<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../../CSS/Dashboard/dashboard.css">
</head>
<body>
    <?php
        session_start();
        if (!isset($_SESSION['name'])) {
            header("Location: ../chosing_phase.php");
            exit();
        }
        if (isset($_SESSION["errors_vote"])) {
            $error = $_SESSION["errors_vote"];
            echo "<script type='text/javascript'>alert('$error');</script>";
            
            unset($_SESSION['errors_vote']);
        }
        $voterName = $_SESSION['name'];
        $na = $_SESSION['NA'];
        $pa = $_SESSION['PA'];
        require_once '../../../includes/dbh.php';
        require_once '../../../includes/Voter/controls/dash_contr.php';
        $naresult = getCandidateDetails($pdo, $na, "National Assembly");
        $paresult = getCandidateDetails($pdo, $pa, "Provincial Assembly");
    ?>
    <div class="parent_container">
        <div class="container1">
            <div class="adm_ul">
                <h1><?php echo htmlspecialchars($voterName); ?></h1>
                <ul>
                    <a href="./dashboard.php"><li>Dashboard</li></a>
                    <a href="./voting.php"><li>Vote</li></a>
                    <a href="./candidate.php"><li>Candidates</li></a>
                    <a href="./result_candidate.php"><li>Result</li></a> 
                </ul>
                <a href="../../../includes/Voter/logout.php"><h1 class="sign_out">Sign Out</h1></a>
            </div>
        </div>
        <div class="container2">
            <div class="inner_container">
                <h1>Dashboard</h1>
                <div class="parent_table">
                    <table class="table1">
                        <tr>
                            <h1><?php echo htmlspecialchars($na); ?> Candidates</h1>
                        </tr>
                        <tr>
                            <th>S.No</th>
                            <th>Name</th>
                            <th>Party</th>
                            <th>Sign</th>
                        </tr>
                        <?php if ($naresult): ?>
                            <?php foreach ($naresult as $index => $candidate): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($candidate['candidate_name']); ?></td>
                                    <td><?php echo htmlspecialchars($candidate['party_name']); ?></td>
                                    <td><?php echo htmlspecialchars($candidate['candidate_sign']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4">No candidates found for <?php echo htmlspecialchars($na); ?>.</td>
                            </tr>
                        <?php endif; ?>
                    </table>
                    <table class="table2">
                        <tr>
                            <h1><?php echo htmlspecialchars($pa); ?> Candidates</h1>
                        </tr>
                        <tr>
                            <th>S.No</th>
                            <th>Name</th>
                            <th>Party</th>
                            <th>Sign</th>
                        </tr>
                        <?php if ($paresult): ?>
                            <?php foreach ($paresult as $index => $candidate): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><?php echo htmlspecialchars($candidate['candidate_name']); ?></td>
                                    <td><?php echo htmlspecialchars($candidate['party_name']); ?></td>
                                    <td><?php echo htmlspecialchars($candidate['candidate_sign']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4">No candidates found for <?php echo htmlspecialchars($pa); ?>.</td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
