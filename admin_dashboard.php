<?php
session_start();
include 'config.php';

// Redirect to login if not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch total stats
$voter_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM voters"))['total'];
$candidate_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM candidates"))['total'];
$votes_cast = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM votes"))['total'];

// Fetch results
$results = mysqli_query($conn, "
SELECT candidates.candidate_name, candidates.party_name, COUNT(votes.vote_id) AS total_votes
FROM candidates
LEFT JOIN votes ON candidates.candidate_id = votes.candidate_id
GROUP BY candidates.candidate_id
ORDER BY total_votes DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | E-Voting System</title>

    <!-- Font Awesome for Social Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body { font-family: 'Poppins', sans-serif; background: #f4f6f8; }
    header {
      background: #2c3e50;
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    table {
      border-collapse: collapse;
      width: 80%;
      margin: 30px auto;
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: center;
    }
    th {
      background: #34495e;
      color: white;
    }
    .stats {
      text-align: center;
      margin: 20px;
    }
    .btn {
      background: #27ae60;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      text-decoration: none;
      margin: 10px;
    }
  </style>
</head>
<body>
  <header>
    <h2>Admin Dashboard</h2>
    <a href="logout.php" style="color:white; text-decoration:none;">Logout</a>
  </header>

  <div class="stats">
    <h3>📊 System Summary</h3>
    <p><b>Total Voters:</b> <?php echo $voter_count; ?></p>
    <p><b>Total Candidates:</b> <?php echo $candidate_count; ?></p>
    <p><b>Votes Cast:</b> <?php echo $votes_cast; ?></p>
    <a href="add_candidate.php" class="btn">➕ Add New Candidate</a>
  </div>

  <h3 style="text-align:center;">🏆 Current Results</h3>
  <table>
    <tr>
      <th>Candidate</th>
      <th>Party</th>
      <th>Votes</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($results)) { ?>
      <tr>
        <td><?php echo $row['candidate_name']; ?></td>
        <td><?php echo $row['party_name']; ?></td>
        <td><?php echo $row['total_votes']; ?></td>
      </tr>
    <?php } ?>
  </table>
<br>
<br>
<footer class="site-footer">
    <p><b>&copy; 2025 Online E-Voting System | Designed By Naman Jain |</b></p>

    <div class="social-icons">
        <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
        <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
        <a href="https://youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
    </div>
    <style>
    .site-footer {
    background-color: #f3f5ff;
    padding: 20px;
    text-align: center;
    margin-top: 40px;
    font-family: Arial, sans-serif;
}

.site-footer p {
    margin: 0;
    font-size: 16px;
}

.social-icons {
    margin-top: 10px;
}

.social-icons a {
    margin: 0 10px;
    font-size: 20px;
}

.site-footer {
    background-color: #34495e;
    color: hsla(0, 0%, 100%, 1.00);
}

.social-icons a {
    color: lab(96.29% 0.51 -0.37);
}

.social-icons a:hover {
    color: hsl(123, 70%, 53%);
}
    </style>
</footer>

</body>
</html>
