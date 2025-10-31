<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election</title>
    <link rel="stylesheet" href="../../CSS/Administration/election.css">
</head>

<body>
<?php
    require_once "../../../includes/config_session.php";
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../../../first_page.php");
        exit();
    }
    if (isset($_SESSION["errors_elections"])) {
        $errors = $_SESSION["errors_elections"];
        foreach ($errors as $error) {
            echo "<script type='text/javascript'>alert('$error');</script>";
        }
        unset($_SESSION['errors_elections']);
    }
    if(isset($_GET["register"]) && $_GET["register"] ==="success")
    {
        echo "<script type='text/javascript'>alert('Election is Started');</script>";
    }
    if(isset($_GET["declare"]) && $_GET["declare"] ==="success")
    {
        echo "<script type='text/javascript'>alert('Election is Ended');</script>";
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
                <h1>Election</h1>
                <form action="../../../includes/Admin/election.php" method="POST">
                    <div class="form">
                        <div class="input">
                            <div class="input_container1">
                                <label for="start">Starting Time</label>
                                <input type="datetime-local" name="start" id="start" onchange="updateAnnouncementMin()">
                            </div>
                            <div class="input_container2">
                                <label for="announce">Announcement Time</label>
                                <input type="datetime-local" name="announce" id="announce">
                            </div>
                            <div class="input_container3">
                                <button type="submit">Start</button>
                                
                            
                    </div>
                </form>

                <form action="../../../includes/Admin/declare.php" method="post">
                </div>
                            <button href="" type="submit">Declare Result</button>
                        </div>
                </form>
                <script>
                    function updateAnnouncementMin() {
                        var startDateTime = new Date(document.getElementById('start').value);
                        var announceInput = document.getElementById('announce');

                        // Set the minimum value for the Announcement Time input field
                        announceInput.min = startDateTime.toISOString().slice(0, 16); // Truncate milliseconds and time zone
                        announceInput.value = ''; // Clear the input value to enforce the new minimum
                    }

                    window.onload = function () {
                        // Display a warning if the Announcement Time is before the Starting Time
                        document.getElementById('announce').addEventListener('change', function () {
                            var startDateTime = new Date(document.getElementById('start').value);
                            var announceDateTime = new Date(this.value);

                            if (announceDateTime < startDateTime) {
                                alert('Announcement Time must be after Starting Time.');
                                this.value = ''; // Clear the input value
                            }
                        });
                    };
                </script>

            </div>
        </div>
    </div>
</body>

</html>