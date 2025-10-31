<?php
declare(strict_types=1);

function is_inpt_empty($type, $seat,$eid)
{
    if (empty($type) || empty($seat) || empty($eid)) {
        return true;
    } else {
        return false;
    }
}

function is_Seat_available($pdo, $seat)
{
    $query = "SELECT *  FROM seat WHERE SEAT_NO =:seat;";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":seat", $seat);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($result) {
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
function check_election($pdo) {
    date_default_timezone_set('Asia/Karachi');
    $query = "SELECT STARTING_TIME, ENDING_TIME 
              FROM election 
              ORDER BY ENDING_TIME DESC 
              LIMIT 1";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
  
    if ($result) {
        $starting_time = strtotime($result['STARTING_TIME']);
        $ending_time = strtotime($result['ENDING_TIME']);
        $current_time = time();
        if ($current_time >= $starting_time && $current_time <= $ending_time) {
            return true;
        } else {
            return false;
        }
    } else {
        return false;
    }
  }
function fetch_candidate_votes($pdo, $seat_no, $election_id)
{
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

    
    $stmt = $pdo->prepare($final_query);
    $stmt->bindParam(":seat_no", $seat_no);
    $stmt->bindParam(":election_id", $election_id);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if ($result === null) {
      return []; 
  }
    usort($result, function($a, $b) {
      return $b['total_votes'] - $a['total_votes'];
  });
    
    return $result;
}






