<?php
include 'orderconnect.php'; // Database connection

if (isset($_POST['order'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $add = $_POST['address'];
    $pNumber = $_POST['number'];
    $order_date = $_POST['date'];
    $quantity = $_POST['Quantity'];
    $select_meals = $_POST['meals'];
    $special_request = $_POST['request'];

    // Basic validation
    if(empty($email) || empty($name) || empty($add) || empty($pNumber) || empty($select_meals) || empty($quantity)) {
        header("Location: oder.php");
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
            echo "<script>alert('Email does not exist. Please register first.'); window.location.href='login.php';</script>";
        }

        // Insert booking details
        $stmt = $conn->prepare("INSERT INTO `order` (name, email, address, number, date, quantity, meal, specialRequest) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssisiss", $name, $email, $add, $pNumber, $order_date, $quantity, $select_meals, $special_request);

        if ($stmt->execute()) {
            echo "<script>alert('Order Successful'); window.location.href='index.html';</script>";
            // Redirect or display a success message here
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>
