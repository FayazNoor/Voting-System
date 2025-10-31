<?php
function check_election($pdo)
{
    date_default_timezone_set('Asia/Karachi');
    $query = "SELECT ENDING_TIME 
              FROM election 
              ORDER BY ENDING_TIME DESC
              LIMIT 1";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $ending_time = strtotime($result['ENDING_TIME']);
        $current_time = time();
        if ($ending_time > $current_time) {
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }
}
function getPartySeatResults($pdo, $seatType,$eid, $province = null) {
    // Step 1: Get the latest election ID
    $latestElectionId = $eid;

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
function declareResults($pdo, $province = null) {
    date_default_timezone_set('Asia/Karachi');
    // Get the latest election ID
    $latestElectionQuery = "SELECT ELECTION_ID FROM election ORDER BY ELECTION_ID DESC LIMIT 1";
    $latestElectionStmt = $pdo->query($latestElectionQuery);
    $latestElectionId = $latestElectionStmt->fetch(PDO::FETCH_ASSOC)['ELECTION_ID'];

    // Get party seat results for National Assembly
    $seatType = 'National Assembly';
    $partySeatResults = getPartySeatResults($pdo, $seatType, $latestElectionId, $province);

    usort($partySeatResults, function($a, $b) {
        return $b['Total Seats Won'] - $a['Total Seats Won'];
    });

    // Get the winning party
    $winningParty = $partySeatResults[0]['Party Name'];

    // Update the election table with the winner and current time as end time
    $currentTime = date('Y-m-d H:i:s');
    $updateQuery = "UPDATE election SET RESULT = :winner, ENDING_TIME = :currentTime WHERE ELECTION_ID = :electionId";
    $updateStmt = $pdo->prepare($updateQuery);
    $updateStmt->bindValue(':winner', $winningParty, PDO::PARAM_STR);
    $updateStmt->bindValue(':currentTime', $currentTime, PDO::PARAM_STR);
    $updateStmt->bindValue(':electionId', $latestElectionId, PDO::PARAM_INT);
    $updateStmt->execute();
    
}
