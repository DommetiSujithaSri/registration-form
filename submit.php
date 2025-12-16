<?php
    // DB connection
    $conn = new mysqli("localhost", "root", "", "registration_db");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $studentName = $_POST['studentName'];
    $studentID   = $_POST['studentID'];
    $phone       = $_POST['phone'];
    $email       = $_POST['email'];
    $dob         = $_POST['dob'];
    $gender      = $_POST['gender'];
    $university  = $_POST['university'];
    $year        = $_POST['year'];
    $course      = $_POST['course'];
    $comments    = $_POST['comments'];

    // SQL insert
    $sql = "INSERT INTO registrations (studentName, studentID, phone, email, dob, gender, university, year, course, comments)
            VALUES ('$studentName', '$studentID', '$phone', '$email', '$dob', '$gender', '$university', '$year', '$course', '$comments')";

    if ($conn->query($sql) === TRUE) {
        header("Location: register.html");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
?>