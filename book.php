<?php
include 'booking_connect.php'; // Database connection

if (isset($_POST['book'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $booking_date = $_POST['date'];
    $number_of_people = $_POST['no_of_people'];
    $special_request = $_POST['request'];

    // Basic validation
    if(empty($email) || empty($name)) {
        header("Location: booking.php");
        exit();
    } else {
        // Check if email exists in Users table
        $stmt = $conn->prepare("SELECT id FROM Users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($id);
        $stmt->fetch();
        $stmt->close();

        // If email doesn't exist, set email to null
        if (empty($id)) {
            echo "<script>alert('Email does not exist.Please register first.'); window.location.href='login.php';</script>";
        }

        // Insert booking details
        $stmt = $conn->prepare("INSERT INTO Booking(name, email, date, noOfPeople, specialRequest) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssis", $name, $email, $booking_date, $number_of_people, $special_request);

        if ($stmt->execute()) {
            echo "<script>alert('Booking Successful'); window.location.href='menu.html';</script>";
            // Redirect or display a success message here
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>
