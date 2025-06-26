<?php

include 'connect.php';

if(isset($_POST['signUp'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $no = $_POST['no'];
    $password = md5($password);
	
	if(empty($email) || empty($password)) {
		header("Location: login.php");
        exit();
    }
	else{

		$checkEmail = "SELECT * FROM users WHERE email='$email'";
		$result = $conn->query($checkEmail);
		if($result->num_rows > 0){
			echo "<script>alert('Email Address Already Exists'); window.location.href='login.php';</script>";
		}
		else{
			$insertQuery = "INSERT INTO users(name, email, pasword, phoneNo)
                        VALUES ('$name','$email','$password','$no')";
		
		
        if($conn->query($insertQuery) === TRUE){
            // Register successful, redirect to login page
			echo "<script>alert('Register Successful'); window.location.href='login.php';</script>";
            //header("location: login.php");
            exit();
        }
        else{
            echo "Error: " . $conn->error;
        }
	}
    }
}

if(isset($_POST['signIn'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if(empty($email) || empty($password)) {
		header("Location: login.php");
        exit();
    }
    
    $password = md5($password);
   
    $sql = "SELECT * FROM users WHERE email='$email' AND pasword='$password'";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        session_start();
        $row = $result->fetch_assoc();
        $_SESSION['email'] = $row['email'];
        // Login successful, redirect to index.html
		echo "<script>alert('Book your table'); window.location.href='booking.php';</script>";
        //header("Location: index.html");
        exit();
    }
    else{
        echo "<script>alert('Incorrect Email or Password'); window.location.href='login.php';</script>";
    }
}

?>
