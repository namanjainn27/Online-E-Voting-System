<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['voter_name'];
    $email = $_POST['voter_email'];
    $nid = $_POST['voter_nid'];
    $password = $_POST['password'];
    $dob = $_POST['dob'];  // ✅ Get DOB

    // ✅ AGE VALIDATION (18+ only)
    $age = date_diff(date_create($dob), date_create('today'))->y;

    if ($age < 18) {
        echo "<script>
                alert('You are below 18. Not eligible to vote.');
                window.location.href='register.php';
              </script>";
        exit();
    }

    // Check if voter already exists
    $check = $conn->prepare("SELECT * FROM voters WHERE voter_email = ? OR voter_nid = ?");
    $check->bind_param("ss", $email, $nid);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {

        echo "<script>
                alert('Voter already registered! Please login.');
                window.location.href='index.php';
              </script>";

    } else {

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // ✅ Insert including DOB
        $insert = $conn->prepare("INSERT INTO voters (voter_name, voter_email, voter_nid, password, dob) VALUES (?, ?, ?, ?, ?)");
        $insert->bind_param("sssss", $name, $email, $nid, $hashed_password, $dob);

        if ($insert->execute()) {
            echo "<script>
                    alert('Registration successful! You can now login.');
                    window.location.href='index.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Error during registration. Try again.');
                    window.location.href='register.php';
                  </script>";
        }
    }

    $check->close();
    $conn->close();
}
?>