<?php
session_start();
require_once '../../../includes/dbh.php';
require_once '../../../includes/Voter/controls/dash_contr.php';
if (!check_election($pdo)) {
    $_SESSION["errors_vote"] = "Election not Started";

    header("Location: dashboard.php");
    exit();
}
$isLoggedIn = isset($_SESSION['cnic']) && isset($_SESSION['NA']) && isset($_SESSION['PA']);
$cnic = $isLoggedIn ? $_SESSION['cnic'] : '';
$naSeatNo = $isLoggedIn ? $_SESSION['NA'] : '';
$paSeatNo = $isLoggedIn ? $_SESSION['PA'] : '';
$naresult = getCandidateDetails($pdo, $naSeatNo, "National Assembly");
$paresult = getCandidateDetails($pdo, $paSeatNo, "Provincial Assembly");
if (has_already_voted($pdo, $cnic)) {
    $_SESSION["errors_vote"] = "You have already voted";
    header("Location: dashboard.php");
    exit();
}
if (!$isLoggedIn && isset($_POST['show_candidates'])) {
    $cnic = $_POST['cnic'] ?? '';
    $naSeatNo = $_POST['na_seat_no'] ?? '';
    $paSeatNo = $_POST['pa_seat_no'] ?? '';
    $naresult = getCandidateDetails($pdo, $naSeatNo, "National Assembly");
    $paresult = getCandidateDetails($pdo, $paSeatNo, "Provincial Assembly");
    if (has_already_voted($pdo, $cnic)) {
        $_SESSION["errors_vote"] = "You have already voted";
        header("Location: dashboard.php");
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vote_button'])) {
    $selectedNaCandidate = $_POST['selected_na_candidate'] ?? 'po';
    $selectedNaSign = $_POST['selected_na_sign'] ?? 'po';
    $selectedPaCandidate = $_POST['selected_pa_candidate'] ?? 'po';
    $selectedPaSign = $_POST['selected_pa_sign'] ?? 'po';

    echo $selectedNaCandidate;
    echo $selectedPaSign;
    echo $selectedPaCandidate;
    echo $selectedNaSign;
    if (isset($selectedNaCandidate) && isset($selectedPaCandidate)) {
        if (!$isLoggedIn) {
            add_user($pdo, NULL, NULL, $_POST['cnic'], NULL, NULL, NULL, $_POST['na_seat_no'], $_POST['pa_seat_no'], NULL, NULL);
        }
        add_vote($pdo, $_POST['cnic'], $_POST['na_seat_no'], $selectedNaSign, $_POST['pa_seat_no'], $selectedPaSign);

        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting</title>
    <link rel="stylesheet" href="../../CSS/Dashboard/voting_na.css">
    <style>
        .selected {
            background-color: #d3f8d3;
        }

        .vote-button {
            background-color: #4CAF50;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 10px 2px;
            cursor: pointer;
            border-radius: 12px;
        }

        .show-candidates-button {
            background-color: #008CBA;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="parent_container">
        <div class="header">
            <h1>Voting</h1>
        </div>
        <form action="" method="post" id="voting-form" data-submitted="false">
            <div class="inputs">
                <div class="cnic">
                    <label for="cnic">CNIC</label>
                    <input required type="text" name="cnic" id="cnic" value="<?php echo htmlspecialchars($cnic); ?>"
                        <?php echo $isLoggedIn ? 'readonly' : ''; ?>>
                </div>
                <div class="na_seat_no">
                    <label for="na_seat_no">NA Seat Number</label>
                    <input required type="text" name="na_seat_no" id="na_seat_no"
                        value="<?php echo htmlspecialchars($naSeatNo); ?>" <?php echo $isLoggedIn ? 'readonly' : ''; ?>>
                </div>
                <div class="pa_seat_no">
                    <label for="pa_seat_no">PA Seat Number</label>
                    <input required type="text" name="pa_seat_no" id="pa_seat_no"
                        value="<?php echo htmlspecialchars($paSeatNo); ?>" <?php echo $isLoggedIn ? 'readonly' : ''; ?>>
                </div>
                <button type="submit" name="show_candidates" class="show-candidates-button">Show Candidates</button>
            </div>
            <div class="table">
                <h2>National Assembly Candidates</h2>
                <table class="table1">
                    <tr>
                        <th>S.No</th>
                        <th>Name</th>
                        <th>Party</th>
                        <th>Sign</th>
                        <th>Select</th>
                    </tr>
                    <?php foreach ($naresult as $index => $candidate): ?>
                        <tr data-na-sign="<?php echo htmlspecialchars($candidate['candidate_sign']); ?>" class="na-row">
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo htmlspecialchars($candidate['candidate_name']); ?></td>
                            <td><?php echo htmlspecialchars($candidate['party_name']); ?></td>
                            <td><?php echo htmlspecialchars($candidate['candidate_sign']); ?></td>
                            <td><button type="button" class="select-na">Select</button></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <h2>Provincial Assembly Candidates</h2>
                <table class="table2">
                    <tr>
                        <th>S.No</th>
                        <th>Name</th>
                        <th>Party</th>
                        <th>Sign</th>
                        <th>Select</th>
                    </tr>
                    <?php foreach ($paresult as $index => $candidate): ?>
                        <tr data-pa-sign="<?php echo htmlspecialchars($candidate['candidate_sign']); ?>" class="pa-row">
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo htmlspecialchars($candidate['candidate_name']); ?></td>
                            <td><?php echo htmlspecialchars($candidate['party_name']); ?></td>
                            <td><?php echo htmlspecialchars($candidate['candidate_sign']); ?></td>
                            <td><button type="button" class="select-pa">Select</button></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <div class="footer">
                <button type="submit" name="vote_button" class="vote-button" id="vote-button">Vote</button>
                <input type="hidden" name="selected_na_candidate" id="selected_na_candidate">
                <input type="hidden" name="selected_na_sign" id="selected_na_sign">
                <input type="hidden" name="selected_pa_candidate" id="selected_pa_candidate">
                <input type="hidden" name="selected_pa_sign" id="selected_pa_sign">
            </div>
        </form>
    </div>
    <script>
        document.querySelectorAll('.select-na').forEach(button => {
            button.addEventListener('click', function () {
                document.querySelectorAll('.na-row').forEach(row => row.classList.remove('selected'));
                this.closest('tr').classList.add('selected');
                // Get the NA sign from the fourth cell in the row
                var naSign = this.closest('tr').querySelector('td:nth-child(4)').innerText.trim();
                document.getElementById('selected_na_candidate').value = this.closest('tr').querySelector('td:nth-child(2)').innerText.trim();
                document.getElementById('selected_na_sign').value = naSign;
            });
        });

        document.querySelectorAll('.select-pa').forEach(button => {
            button.addEventListener('click', function () {
                document.querySelectorAll('.pa-row').forEach(row => row.classList.remove('selected'));
                this.closest('tr').classList.add('selected');
                // Get the PA sign from the fourth cell in the row
                var paSign = this.closest('tr').querySelector('td:nth-child(4)').innerText.trim();
                document.getElementById('selected_pa_candidate').value = this.closest('tr').querySelector('td:nth-child(2)').innerText.trim();
                document.getElementById('selected_pa_sign').value = paSign;
            });
        });

        document.getElementById('vote-button').addEventListener('click', function () {
            document.getElementById('voting-form').submit();
        });
    </script>

</body>

</html>