<?php
function getPartySeatResults($pdo, $seatType, $province = null) {
    // Step 1: Get the latest election ID
    $latestElectionQuery = "SELECT MAX(ELECTION_ID) AS latest_election FROM election";
    $latestElectionStmt = $pdo->query($latestElectionQuery);
    $latestElectionId = $latestElectionStmt->fetch(PDO::FETCH_ASSOC)["latest_election"];

    // Step 2: Count total seats for the specified seat type
    $totalSeatsQuery = "SELECT COUNT(*) AS total_seats FROM seat WHERE TYPE = :seatType";
    if ($province !== null) {
        $totalSeatsQuery .= " AND PLACE = :province";
    }
    $totalSeatsStmt = $pdo->prepare($totalSeatsQuery);
    $totalSeatsStmt->bindValue(':seatType', $seatType, PDO::PARAM_STR);
    if ($province !== null) {
        $totalSeatsStmt->bindValue(':province', $province, PDO::PARAM_STR);
    }
    $totalSeatsStmt->execute();
    $totalSeatsCount = $totalSeatsStmt->fetch(PDO::FETCH_ASSOC)["total_seats"];

    // Step 3: Get all registered parties
    $partiesQuery = "SELECT PARTY_NAME FROM party";
    $partiesStmt = $pdo->query($partiesQuery);
    $parties = $partiesStmt->fetchAll(PDO::FETCH_COLUMN);

    // Step 4: Calculate total seats won by each party
    $partySeatResults = array();
    foreach ($parties as $partyName) {
        // Step 4a: Count total seats won by the party
        $seatsWonQuery = "SELECT COUNT(*) AS seats_won
                          FROM vote v
                          INNER JOIN candidate c ON v.CANDIDATE_CNIC = c.CNIC
                          INNER JOIN party p ON c.PARTY_ID = p.PARTY_ID
                          WHERE v.ELECTION_ID = :electionId
                          AND v.SEAT_NO IN (SELECT SEAT_NO FROM seat WHERE TYPE = :seatType";
        if ($province !== null) {
            $seatsWonQuery .= " AND PLACE = :province)";
        } else {
            $seatsWonQuery .= ")";
        }
        $seatsWonQuery .= " AND p.PARTY_NAME = :partyName";
        $seatsWonStmt = $pdo->prepare($seatsWonQuery);
        $seatsWonStmt->bindValue(':electionId', $latestElectionId, PDO::PARAM_INT);
        $seatsWonStmt->bindValue(':seatType', $seatType, PDO::PARAM_STR);
        if ($province !== null) {
            $seatsWonStmt->bindValue(':province', $province, PDO::PARAM_STR);
        }
        $seatsWonStmt->bindValue(':partyName', $partyName, PDO::PARAM_STR);
        $seatsWonStmt->execute();
        $seatsWon = $seatsWonStmt->fetch(PDO::FETCH_ASSOC)["seats_won"];

        // Step 4b: Store party seat result
        $partySeatResults[] = array(
            "Party Name" => $partyName,
            "Total Seats" => $totalSeatsCount,
            "Total Seats Won" => $seatsWon,
            "Percentage" => $totalSeatsCount > 0 ? (round(($seatsWon / $totalSeatsCount) * 100, 2)) : 0
        );
    }

    // Step 5: Return the party seat results
    return $partySeatResults;
}
function getProvincialAssemblyResults($pdo, $province) {
    // Define seat prefix based on province
    $seatPrefix = '';
    switch ($province) {
        case 'KPK':
            $seatPrefix = 'PK%';
            break;
        case 'SINDH':
            $seatPrefix = 'PS%';
            break;
        case 'PUNJAB':
            $seatPrefix = 'PP%';
            break;
        case 'BALOCHISTAN':
            $seatPrefix = 'PB%';
            break;
        default:
            die("Invalid province");
    }

    // Step 1: Get the latest election ID
    $latestElectionQuery = "SELECT MAX(ELECTION_ID) AS latest_election FROM election";
    $latestElectionStmt = $pdo->query($latestElectionQuery);
    if (!$latestElectionStmt) {
        die("Error executing latest election query: " . implode(", ", $pdo->errorInfo()));
    }
    $latestElectionResult = $latestElectionStmt->fetch(PDO::FETCH_ASSOC);
    if (!$latestElectionResult) {
        die("No election found.");
    }
    $latestElectionId = $latestElectionResult["latest_election"];

    // Step 2: Get all registered parties
    $partiesQuery = "SELECT PARTY_NAME FROM party";
    $partiesStmt = $pdo->query($partiesQuery);
    if (!$partiesStmt) {
        die("Error executing parties query: " . implode(", ", $pdo->errorInfo()));
    }
    $parties = $partiesStmt->fetchAll(PDO::FETCH_COLUMN);
    if (!$parties) {
        die("No parties found.");
    }

    // Step 3: Get total seats for the province
    $totalSeatsQuery = "SELECT COUNT(DISTINCT SEAT_NO) AS total_seats FROM seat WHERE SEAT_NO LIKE :seatPrefix";
    $totalSeatsStmt = $pdo->prepare($totalSeatsQuery);
    $totalSeatsStmt->bindValue(':seatPrefix', $seatPrefix, PDO::PARAM_STR);
    if (!$totalSeatsStmt->execute()) {
        die("Error executing total seats query: " . implode(", ", $totalSeatsStmt->errorInfo()));
    }
    $totalSeatsResult = $totalSeatsStmt->fetch(PDO::FETCH_ASSOC);
    if (!$totalSeatsResult) {
        die("No seats found for the specified province.");
    }
    $totalSeats = $totalSeatsResult["total_seats"];

    // Step 4: Calculate total seats won by each party
    $partySeatResults = array();
    foreach ($parties as $partyName) {
        // Step 4a: Count total seats won by the party
        $seatsWonQuery = "
            SELECT COUNT(DISTINCT v.SEAT_NO) AS seats_won
            FROM vote v
            INNER JOIN (
                SELECT SEAT_NO, CANDIDATE_CNIC, COUNT(*) as VOTE_COUNT
                FROM vote
                WHERE ELECTION_ID = :electionId
                GROUP BY SEAT_NO, CANDIDATE_CNIC
            ) vc ON v.SEAT_NO = vc.SEAT_NO AND v.CANDIDATE_CNIC = vc.CANDIDATE_CNIC
            INNER JOIN candidate c ON v.CANDIDATE_CNIC = c.CNIC
            INNER JOIN party p ON c.PARTY_ID = p.PARTY_ID
            WHERE v.ELECTION_ID = :electionId
            AND v.SEAT_NO LIKE :seatPrefix
            AND p.PARTY_NAME = :partyName
            GROUP BY v.SEAT_NO
            HAVING COUNT(v.CANDIDATE_CNIC) = MAX(vc.VOTE_COUNT)
        ";
        $seatsWonStmt = $pdo->prepare($seatsWonQuery);
        $seatsWonStmt->bindValue(':electionId', $latestElectionId, PDO::PARAM_INT);
        $seatsWonStmt->bindValue(':seatPrefix', $seatPrefix, PDO::PARAM_STR);
        $seatsWonStmt->bindValue(':partyName', $partyName, PDO::PARAM_STR);
        if (!$seatsWonStmt->execute()) {
            die("Error executing seats won query for party $partyName: " . implode(", ", $seatsWonStmt->errorInfo()));
        }
        $seatsWonResult = $seatsWonStmt->fetch(PDO::FETCH_ASSOC);
        $seatsWon = $seatsWonResult ? $seatsWonResult["seats_won"] : 0;

        // Step 4b: Store party seat result
        $partySeatResults[] = array(
            "Party Name" => $partyName,
            "Total Seats" => $totalSeats,
            "Total Seats Won" => $seatsWon,
            "Percentage" => $totalSeats > 0 ? (round(($seatsWon / $totalSeats) * 100, 2)) : 0
        );
    }

    // Step 5: Return the party seat results
    return $partySeatResults;
}

// Example usage:
try {
    $pdo = new PDO("mysql:host=localhost;dbname=voting", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Example for KPK Provincial Assembly seats
    $province = 'KPK';
    $output = getProvincialAssemblyResults($pdo, $province);
    echo "Province: $province<br>";
    foreach ($output as $result) {
        echo "Party Name: " . $result["Party Name"] . "<br>";
        echo "Total Seats: " . $result["Total Seats"] . "<br>";
        echo "Total Seats Won: " . $result["Total Seats Won"] . "<br>";
        echo "Percentage: " . $result["Percentage"] . "%<br><br>";
    }
} catch (PDOException $e) {
    die('Connection failed: ' . $e->getMessage());
}





// Example usage:
try {
    $pdo = new PDO("mysql:host=localhost;dbname=voting", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Example for National Assembly seat type
    $output = getPartySeatResults($pdo, 'National Assembly');
    foreach ($output as $result) {
        echo "Party Name: " . $result["Party Name"] . "<br>";
        echo "Total Seats: " . $result["Total Seats"] . "<br>";
        echo "Total Seats Won: " . $result["Total Seats Won"] . "<br>";
        echo "Percentage: " . $result["Percentage"] . "%<br><br>";
    }
} catch (PDOException $e) {
    die('Connection failed: ' . $e->getMessage());
}
function fetch_candidate_votes($pdo, $seat_no, $election_id)
{
    // Step 1: Select candidates registered for the given seat
    $candidate_query = "SELECT 
                            c.CNIC,
                            c_sign.SIGN AS candidate_sign,
                            u.NAME AS candidate_name,
                            p.PARTY_NAME AS party_name
                        FROM 
                            CANDIDATE c
                        INNER JOIN 
                            USER u ON c.CNIC = u.CNIC
                        INNER JOIN 
                            PARTY p ON c.PARTY_ID = p.PARTY_ID
                        INNER JOIN 
                            CANDIDATE_SEAT c_sign ON c.CNIC = c_sign.CANDIDATE_CNIC
                        WHERE 
                            c_sign.SEAT_NO = :seat_no";

    // Step 2: Select votes for each candidate in the given seat and election
    $vote_query = "SELECT 
                        v.CANDIDATE_CNIC,
                        COUNT(*) AS total_votes
                    FROM 
                        VOTE v
                    WHERE 
                        v.SEAT_NO = :seat_no
                        AND v.ELECTION_ID = :election_id
                    GROUP BY 
                        v.CANDIDATE_CNIC";

    // Step 3: Combine candidate and vote information to get the final result
    $final_query = "SELECT 
                        candidate_info.CNIC,
                        candidate_info.candidate_sign,
                        candidate_info.candidate_name,
                        candidate_info.party_name,
                        COALESCE(vote_info.total_votes, 0) AS total_votes
                    FROM 
                        ($candidate_query) AS candidate_info
                    LEFT JOIN 
                        ($vote_query) AS vote_info ON candidate_info.CNIC = vote_info.CANDIDATE_CNIC";

    // Prepare and execute the final query
    $stmt = $pdo->prepare($final_query);
    $stmt->bindParam(":seat_no", $seat_no);
    $stmt->bindParam(":election_id", $election_id);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return $result;
}

// Usage example:
$pdo = new PDO("mysql:host=localhost;dbname=voting", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$results = fetch_candidate_votes($pdo, 'NA 1', 11);
foreach ($results as $row) {
    echo "CNIC: " . $row['CNIC'] . ", Sign: " . $row['candidate_sign'] . ", Name: " . $row['candidate_name'] . ", Party: " . $row['party_name'] . ", Votes: " . $row['total_votes'] . "\n";
}

?>
