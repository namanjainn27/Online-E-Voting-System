<?php
include('config.php');

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $candidate_name = mysqli_real_escape_string($conn, $_POST['candidate_name']);
    $party = mysqli_real_escape_string($conn, $_POST['party']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $election_id = 1; // You can change this later if you manage multiple elections
    $votes = 0;

    // Handle photo upload
    $photo = $_FILES['photo']['name'];
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_file = $target_dir . basename($photo);
    move_uploaded_file($_FILES['photo']['tmp_name'], $target_file);

    // Insert into database
    $insert = "INSERT INTO candidates (election_id, candidate_name, party, description, photo, votes) 
               VALUES ('$election_id', '$candidate_name', '$party', '$description', '$photo', '$votes')";

    if (mysqli_query($conn, $insert)) {
        echo "<script>alert('✅ Candidate added successfully!'); window.location='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('❌ Error adding candidate!'); window.history.back();</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Candidate | Admin</title>

    <!-- Font Awesome for Social Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            background: white;
            margin: 60px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            font-weight: 600;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        button {
            background: #27ae60;
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover {
            background: #219150;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #3498db;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add Candidate</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Candidate Name:</label>
            <input type="text" name="candidate_name" required>

            <label>Party:</label>
            <input type="text" name="party" required>

            <label>Description:</label>
            <textarea name="description" rows="4"></textarea>

            <label>Upload Photo:</label>
            <input type="file" name="photo" accept="image/*" required>

            <button type="submit">Add Candidate</button>
        </form>

        <a href="admin_dashboard.php">⬅ Back to Admin Dashboard</a>
    </div>

</body>
</html>
