<?php
declare(strict_types=1);

function is_inpt_empty($type, $pro,$eid)
{
    if (empty($type) || empty($pro) || empty($eid)) {
        return true;
    } else {
        return false;
    }
}

function is_Election_Available($pdo, $eid)
{
    $query = "SELECT * FROM election WHERE ELECTION_ID = :election_id;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":election_id", $eid, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
        return true;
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
function getProvincialAssemblyResults($pdo, $province,$eid) {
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

    $latestElectionId = $eid;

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
function fetch_data($pdo, $type, $pro, $eid)
{
    $result = null;

    if ($type == "Provincial Assembly") {
        $result = getProvincialAssemblyResults($pdo, $pro, $eid);
    } else {
        $result = getPartySeatResults($pdo, $type, $eid);
    }

    // Sort the result array by Percentage
    usort($result, function($a, $b) {
        return $b['Percentage'] <=> $a['Percentage'];
    });

    return $result;
}
