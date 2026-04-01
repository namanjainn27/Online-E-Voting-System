<?php
session_start();
include 'config.php';

// If voter not logged in
if (!isset($_SESSION['voter_id'])) {
    header("Location: index.php");
    exit();
}

$voter_id = $_SESSION['voter_id'];

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['candidate_id'])) {
    $candidate_id = $_POST['candidate_id'];

    // Check if voter already voted
    $check_vote = mysqli_query($conn, "SELECT * FROM votes WHERE voter_id = '$voter_id'");
    if (mysqli_num_rows($check_vote) > 0) {
        echo "<script>alert('You have already voted yet!'); window.location.href='voter_dashboard.php';</script>";
        exit();
    }

    // Insert the vote
    $insert_vote = mysqli_query($conn, "INSERT INTO votes (voter_id, candidate_id, vote_time) VALUES ('$voter_id', '$candidate_id', NOW())");

    if ($insert_vote) {
        echo "<script>alert('✅ Your vote has been successfully recorded!'); window.location.href='voter_dashboard.php';</script>";
    } else {
        echo "<script>alert('❌ Error recording your vote. Please try again.'); window.location.href='voter_dashboard.php';</script>";
    }
} else {
    header("Location: voter_dashboard.php");
    exit();
}
?>
