<?php
session_start();
include 'config.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Voting System | Register</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #00c6ff, #007bff);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .register-box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      width: 400px;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
      text-align: center;
    }
    h2 {
      color: #007bff;
      margin-bottom: 20px;
    }
    input[type="text"], input[type="email"], input[type="password"] {
      width: 90%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    button {
      width: 95%;
      background-color: #007bff;
      color: white;
      border: none;
      padding: 10px;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
    }
    button:hover {
      background-color: #0056b3;
    }
    p {
      margin-top: 10px;
      font-size: 14px;
    }
    a {
      color: #007bff;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="register-box">
    <h2>Voter Registration</h2>
    <form action="register_process.php" method="POST">
      <input type="text" name="voter_name" placeholder="Full Name" required><br>
      <input type="email" name="voter_email" placeholder="Email" required><br>
      <input type="text" name="voter_nid" placeholder="Voter ID / Aadhar No" required><br>
      <label>Date of Birth:</label>
      <input type="date" name="dob" id="dob" required>
      <p id="ageMsg" style="color:red; font-weight:bold;"></p>
      <input type="password" name="password" placeholder="Create Password" required><br>
      <button type="submit">Register</button>
    </form>
    <p>Already registered? <a href="index.php">Login Here</a></p>
  </div>

<script>
document.getElementById('dob').addEventListener('change', function () {
    let dob = new Date(this.value);
    let today = new Date();
    let age = today.getFullYear() - dob.getFullYear();
    let m = today.getMonth() - dob.getMonth();

    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
        age--;
    }

    if (age < 18) {
        document.getElementById("ageMsg").innerHTML = "❌ You are below 18. You are not eligible to vote.";
    } else {
        document.getElementById("ageMsg").innerHTML = "✔ You are eligible to vote.";
    }
});
</script>

</body>
</html>
