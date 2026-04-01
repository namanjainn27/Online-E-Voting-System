<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nid = $_POST['voter_nid'];
    $password = $_POST['password'];

    // Fetch voter by voter_nid
    $stmt = $conn->prepare("SELECT * FROM voters WHERE voter_nid = ?");
    $stmt->bind_param("s", $nid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['voter_id'] = $row['voter_id'];
            $_SESSION['voter_name'] = $row['voter_name'];
            $_SESSION['has_voted'] = $row['has_voted'];

            header("Location: voter_dashboard.php");
            exit;
        } else {
            echo "<script>alert('Invalid password!'); window.location.href='index.php';</script>";
        }
    } else {
        echo "<script>alert('Voter ID not found!'); window.location.href='index.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
