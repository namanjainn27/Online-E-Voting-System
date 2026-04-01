<?php
session_start();
include 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['voter_id'])) {
    header("Location: login.php");
    exit();
}

$voter_id = $_SESSION['voter_id'];

// Check election status
$election_query = "SELECT * FROM election_status LIMIT 1";
$election_result = mysqli_query($conn, $election_query);
$election = mysqli_fetch_assoc($election_result);
$status = $election['status'];

if ($status != 'open') {
    echo "<script>alert('Voting is closed.'); window.location='voter_dashboard.php';</script>";
    exit();
}

// ✅ Check if voter has already voted
$vote_check = mysqli_query($conn, "SELECT * FROM votes WHERE voter_id = '$voter_id'");
if (mysqli_num_rows($vote_check) > 0) {
    echo "<script>alert('You have already voted!'); window.location='voter_dashboard.php';</script>";
    exit();
}

// ✅ Fetch voter details
$voter_query = mysqli_query($conn, "SELECT * FROM voters WHERE voter_id = '$voter_id'");
$voter = mysqli_fetch_assoc($voter_query);

// ✅ Handle vote submission
if (isset($_POST['submit_vote'])) {
    $candidate_id = $_POST['candidate'];

    // Insert vote
    $insert_vote = "INSERT INTO votes (voter_id, candidate_id) VALUES ('$voter_id', '$candidate_id')";
    if (mysqli_query($conn, $insert_vote)) {
        // Update candidate's vote count
        mysqli_query($conn, "UPDATE candidates SET total_votes = total_votes + 1 WHERE candidate_id = '$candidate_id'");
        echo "<script>alert('Your vote has been recorded successfully!'); window.location='voter_dashboard.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error submitting vote. Please try again.');</script>";
    }
}

// ✅ Fetch candidates
$candidates = mysqli_query($conn, "SELECT * FROM candidates");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cast Your Vote | E-Voting System</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 0;
    }
    header {
      background: #2c3e50;
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h2 {
      margin: 0;
    }
    .container {
      max-width: 800px;
      margin: 50px auto;
      background: white;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h3 {
      text-align: center;
      color: #333;
    }
    form {
      margin-top: 20px;
      text-align: center;
    }
    .candidate {
      border: 1px solid #ddd;
      border-radius: 10px;
      padding: 15px;
      margin: 10px auto;
      width: 80%;
      transition: 0.3s;
      cursor: pointer;
    }
    .candidate:hover {
      background: #f0f8ff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .candidate input[type="radio"] {
      transform: scale(1.3);
      margin-right: 10px;
    }
    .btn-submit {
      background: #27ae60;
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 20px;
      transition: 0.3s;
    }
    .btn-submit:hover {
      background: #219150;
    }
    .back-btn {
      display: inline-block;
      margin-top: 10px;
      text-decoration: none;
      color: #3498db;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <header>
    <h2>E-Voting System</h2>
    <a href="logout.php" style="color:white; text-decoration:none;">Logout</a>
  </header>

  <div class="container">
    <h3>Hello, <?php echo $voter['voter_name']; ?> 👋</h3>
    <p style="text-align:center;">Please select one candidate below and cast your vote carefully.</p>
    
    <form method="POST">
      <?php while ($row = mysqli_fetch_assoc($candidates)) { ?>
        <label class="candidate">
          <input type="radio" name="candidate" value="<?php echo $row['candidate_id']; ?>" required>
          <b><?php echo $row['candidate_name']; ?></b><br>
          <small><?php echo $row['party_name']; ?></small>
        </label>
      <?php } ?>
      <br>
      <button type="submit" name="submit_vote" class="btn-submit">Submit Vote</button><br>
      <a href="voter_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
    </form>
  </div>
</body>
</html>
