<?php 
session_start();
include 'config.php';

// Redirect to login if not logged in
if (!isset($_SESSION['voter_id'])) {
    header("Location: index.php");
    exit();
}

$voter_id = $_SESSION['voter_id'];

// Fetch voter details
$voter_query = "SELECT * FROM voters WHERE voter_id = '$voter_id'";
$voter_result = mysqli_query($conn, $voter_query);
$voter = mysqli_fetch_assoc($voter_result);

// Check if voter has already voted
$has_voted = ($voter['has_voted'] == 1);

// Fetch candidates
$candidates_query = "SELECT * FROM candidates";
$candidates_result = mysqli_query($conn, $candidates_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voter Dashboard - E-Voting System</title>

    <!-- Font Awesome for Social Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f5ff;
            margin: 0;
            padding: 0;
        }

        .dashboard-container {
            width: 80%;
            margin: 50px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 30px;
            text-align: center;
        }

        h1 {
            color: #2c3e50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: center;
        }

        th {
            background: #3498db;
            color: white;
        }

        .vote-btn {
            background: #27ae60;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        .vote-btn:disabled {
            background: gray;
            cursor: not-allowed;
        }

        .logout-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .voted {
            color: green;
            font-weight: bold;
        }

        .not-voted {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body class="dashboard">

    <div class="dashboard-container">
        <h1>Welcome, <?php echo htmlspecialchars($voter['voter_name']); ?> 👋</h1>
        <p><strong>Voter ID:</strong> <?php echo htmlspecialchars($voter['voter_nid']); ?></p>
        <p><strong>Status:</strong> 
           <?php if ($has_voted): ?>   
    <span class="voted">You have already voted</span>
<?php else: ?>
    <span class="not-voted">You have not voted yet</span>
<?php endif; ?>        </p>

        <h2>Candidate List 🗳️</h2>
        <table>
            <tr>
                <th>Candidate Name</th>
                <th>Party</th>
                <th>Action</th>
            </tr>

            <?php while ($candidate = mysqli_fetch_assoc($candidates_result)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($candidate['candidate_name']); ?></td>
                    <td><?php echo htmlspecialchars($candidate['party_name']); ?></td>
                    <td>
                        <?php if (!$has_voted) { ?>
                            <form action="vote_process.php" method="POST">
                                <input type="hidden" name="candidate_id" value="<?php echo $candidate['candidate_id']; ?>">
                                <button type="submit" class="vote-btn">Vote</button>
                            </form>
                        <?php } else { ?>
                            <button class="vote-btn" disabled>Already Voted</button>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
<br>
       <button class="logout-btn"><a href="logout.php">Logout</a></button>
    </div>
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
    background-color: #3498db;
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
