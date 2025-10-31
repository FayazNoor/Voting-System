<?php
declare(strict_types=1);

function getCandidateDetails($pdo, $seat, $type)
{
  try {
    $query = "
          SELECT 
              u.NAME as candidate_name, 
              p.PARTY_NAME as party_name, 
              cs.SIGN as candidate_sign
          FROM 
              candidate_seat cs
          JOIN 
              candidate c ON cs.CANDIDATE_CNIC = c.CNIC
          JOIN 
              user u ON c.CNIC = u.CNIC
          JOIN 
              party p ON c.PARTY_ID = p.PARTY_ID
          JOIN 
              seat s ON cs.SEAT_NO = s.SEAT_NO
          WHERE 
              cs.SEAT_NO = :seat_no
              AND s.TYPE = :seat_type;
      ";
    $stmt = $pdo->prepare($query);

    $stmt->bindParam(":seat_no", $seat);
    $stmt->bindParam(":seat_type", $type);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $result;
  } catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    return false;
  }
}
function add_user($pdo, $name, $fname, $cnic, $phone, $address, $dob, $na, $pa, $email, $password)
{
  try {
    // Check if CNIC already exists in USER table
    $check_query = "SELECT COUNT(*) AS count FROM USER WHERE CNIC = :cnic";
    $check_stmt = $pdo->prepare($check_query);
    $check_stmt->bindParam(":cnic", $cnic);
    $check_stmt->execute();
    $result = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if ($result['count'] > 0) {
      // CNIC already exists in USER table

      $query_admin = "INSERT INTO voter (CNIC, EMAIL, PASSWORD, NA_SEAT_NO, PA_SEAT_NO) VALUES (:cnic,:email, :hashed_pwd, :na,:pa);";

      $stmt_admin = $pdo->prepare($query_admin);
      $stmt_admin->bindParam(":cnic", $cnic);
      $stmt_admin->bindParam(":email", $email);
      $stmt_admin->bindParam(":hashed_pwd", $password);
      $stmt_admin->bindParam(":na", $na);
      $stmt_admin->bindParam(":pa", $pa);

      $stmt_admin->execute();
    } else {
      // CNIC does not exist, proceed with insertion
      $query = "INSERT INTO USER (CNIC, NAME, FATHER_NAME, PHONE_NO, DOB, ADDRESS)
                      VALUES (:cnic, :name, :fname, :phone, :dob, :address)";
      $stmt = $pdo->prepare($query);

      $stmt->bindParam(":cnic", $cnic);
      $stmt->bindParam(":name", $name);
      $stmt->bindParam(":fname", $fname);
      $stmt->bindParam(":phone", $phone);
      $stmt->bindParam(":address", $address);
      $stmt->bindParam(":dob", $dob);

      $stmt->execute();

      // Now insert into ADMIN table
      $query_admin = "INSERT INTO voter (CNIC, EMAIL, PASSWORD, NA_SEAT_NO, PA_SEAT_NO) VALUES (:cnic,:email, :hashed_pwd, :na,:pa);";
      $stmt_admin = $pdo->prepare($query_admin);
      $stmt_admin->bindParam(":cnic", $cnic);
      $stmt_admin->bindParam(":email", $email);
      $stmt_admin->bindParam(":hashed_pwd", $password);
      $stmt_admin->bindParam(":na", $na);
      $stmt_admin->bindParam(":pa", $pa);

      $stmt_admin->execute();

    }


  } catch (Exception $e) {
    // Handle exception
    echo "Error: " . $e->getMessage();
  }
}

function add_vote($pdo, $cnic, $na, $nasign, $pa, $pasign)
{
  if(!check_election($pdo)) 
        {
           return; 
        }
        else
        {
          try {
            // Retrieve the most recent election ID
            $electionQuery = "SELECT ELECTION_ID FROM election ORDER BY ELECTION_ID DESC LIMIT 1";
            $electionStmt = $pdo->prepare($electionQuery);
            $electionStmt->execute();
            $electionId = $electionStmt->fetchColumn();
        
            // Insert votes for both NA and PA candidates
            $voteQuery = "
                  INSERT INTO vote (VOTER_CNIC, CANDIDATE_CNIC, ELECTION_ID, SEAT_NO)
                  SELECT :voter_cnic, CANDIDATE_CNIC, :election_id, SEAT_NO
                  FROM candidate_seat
                  WHERE (SEAT_NO = :na_seat_no AND SIGN = :na_sign)
                     OR (SEAT_NO = :pa_seat_no AND SIGN = :pa_sign)
              ";
        
            $voteStmt = $pdo->prepare($voteQuery);
            $voteStmt->bindParam(":voter_cnic", $cnic);
            $voteStmt->bindParam(":election_id", $electionId);
            $voteStmt->bindParam(":na_seat_no", $na);
            $voteStmt->bindParam(":na_sign", $nasign);
            $voteStmt->bindParam(":pa_seat_no", $pa);
            $voteStmt->bindParam(":pa_sign", $pasign);
            $voteStmt->execute();
        ;
          } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
          }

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
function has_already_voted($pdo, $voter_cnic) {

  $query = "SELECT ELECTION_ID 
            FROM election 
            WHERE STARTING_TIME <= NOW() AND ENDING_TIME >= NOW()
            ORDER BY ENDING_TIME DESC 
            LIMIT 1";
  $stmt = $pdo->prepare($query);
  $stmt->execute();
  $result = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$result) {
      return false;
  }

  $current_election_id = $result['ELECTION_ID'];

  $query = "SELECT COUNT(*) as vote_count
            FROM vote
            WHERE VOTER_CNIC = :voter_cnic AND ELECTION_ID = :election_id";
  $stmt = $pdo->prepare($query);
  $stmt->execute([
      ':voter_cnic' => $voter_cnic,
      ':election_id' => $current_election_id
  ]);
  $result = $stmt->fetch(PDO::FETCH_ASSOC);

  return $result['vote_count'] > 0;
}
