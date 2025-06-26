<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>YUMMYfeelz</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&family=Pacifico&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <style>
        .reservation-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; /* Full viewport height */
            background-color: #0F172B; /* Same background as the form container */
        }

        .reservation-form {
            background-color: #05102c;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px; /* Maximum width of the form */
            margin: 0 20px; /* Margin to prevent overflow on smaller screens */
        }

        @media (max-width: 768px) {
            .reservation-form {
                max-width: 90%; /* Smaller width on mobile devices */
            }
        }
    </style>
</head>

<body>
    <div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->

        <!-- Navbar & Hero Start -->
        <div class="container-xxl position-relative p-0">
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 px-lg-5 py-3 py-lg-0">
                <a href="index.html" class="navbar-brand p-0">
                    <h1 class="text-primary m-0"><i class="fa fa-utensils me-3"></i>YUMMYfeelz</h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
				<div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0 pe-4">
                        <a href="index.html" class="nav-item nav-link">Home</a>
                        <a href="about.html" class="nav-item nav-link ">About</a>
                        <a href="service.html" class="nav-item nav-link">Service</a>
                        <a href="menu.html" class="nav-item nav-link active">Menu</a>
                        <a href="booking.php" class="nav-item nav-link">Booking</a>
                        
                        <a href="testimonial.html" class="nav-item nav-link ">Reviews</a>
                    </div>
                </div>
            </nav>

            <div class="container-xxl py-5 bg-dark hero-header mb-5">
                <div class="container text-center my-5 pt-5 pb-4">
                    <h1 class="display-3 text-white mb-3 animated slideInDown">Order Your Meals</h1>
                </div>
            </div>
        </div>
        <!-- Navbar & Hero End -->

        <!-- Reservation Start -->
        <div class="reservation-container">
            <div class="reservation-form p-5 wow fadeInUp" data-wow-delay="0.2s">
                <h5 class="section-title ff-secondary text-start text-primary fw-normal">Reservation</h5>
                <h1 class="text-white mb-4">Order Your Meals</h1>
                <form action="orderdb.php" method="post">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="name" class="form-control" id="name" placeholder="Your Name">
                                <label for="name">Your Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" name="email" class="form-control" id="email" placeholder="Your Email">
                                <label for="email">Your Email</label>
                            </div>
                        </div>
						
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="address" class="form-control" id="address" placeholder="Your Address">
                                <label for="address">Your Address</label>
                            </div>
                        </div>
						<div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="number" class="form-control" id="number" placeholder="Your Phone Number">
                                <label for="">Phone Number</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating date" id="date3" data-target-input="nearest">
                                <input type="text" name="date" class="form-control datetimepicker-input" id="datetime" placeholder="Date & Time" data-target="#date3" data-toggle="datetimepicker" />
                                <label for="datetime">Date & Time</label>
                            </div>
                        </div>
						<div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" name="Quantity" class="form-control" id="Quantity" placeholder="Quantity of Iteam">
                                <label for="">Quantity of Iteam</label>
                            </div>
                        </div>
						
                        <div class="col-md-6">
                            <div class="form-floating">
                                <select class="form-select" id="select1" name="meals">
                                    <option value="Sliced Fried Fish">Sliced Fried Fish</option>
                                    <option value="Thai Chilli Prawns">Thai Chilli Prawns</option>
                                    <option value="Sweet & Sour Prawns">Sweet & Sour Prawns</option>
                                    <option value="Hot Roasted Garlic Fish">Hot Roasted Garlic Fish </option>
                                    <option value="Hot Butter Prawns">Hot Butter Prawns</option>
                                    <option value="Dragon's Devilled Prawns">Dragon's Devilled Prawns</option>
                                    <option value="Hot Roasted Garlic Prawns">Hot Roasted Garlic Prawns</option>
                                    <option value="Sweet & Sour Fish">Sweet & Sour Fish</option>
                                    
                                </select>
                                <label for="select1">Select Meals</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" placeholder="Special Request" id="message" style="height: 100px" name="request"></textarea>
                                <label for="message">Special Request</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary w-100 py-3" type="submit" name="order">Order</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- Reservation End. -->
        

        <!-- Footer Start.. -->
        <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Company</h4>
                        <a class="btn btn-link" href="https://www.youtube.com/watch?v=A91yUNwkQGc&pp=ygURY2hpbmVzZSByZXN0dXJhbnQ%3D">About Us</a>
                        <a class="btn btn-link" href="https://www.youtube.com/watch?v=A91yUNwkQGc&pp=ygURY2hpbmVzZSByZXN0dXJhbnQ%3D">Contact Us</a>
                        <a class="btn btn-link" href="https://www.youtube.com/watch?v=A91yUNwkQGc&pp=ygURY2hpbmVzZSByZXN0dXJhbnQ%3D">Reservation</a>
                        <a class="btn btn-link" href="https://www.youtube.com/watch?v=A91yUNwkQGc&pp=ygURY2hpbmVzZSByZXN0dXJhbnQ%3D">Privacy Policy</a>
                        <a class="btn btn-link" href="https://www.youtube.com/watch?v=A91yUNwkQGc&pp=ygURY2hpbmVzZSByZXN0dXJhbnQ%3D">Terms & Condition</a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Contact</h4>
                        <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>No.80, Kandy RD, Yakkala.</p>
                        <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+9476 2525255</p>
                        <p class="mb-2"><i class="fa fa-envelope me-3"></i>yummyfeelz24@gmail.com</p>
                        <div class="d-flex pt-2">
                            <a class="btn btn-outline-light btn-social" href="https://www.twitch.tv/directory/category/the-story-of-a-chinese-restaurant"><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-light btn-social" href="https://web.facebook.com/peach786"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light btn-social" href="https://www.youtube.com/watch?v=A91yUNwkQGc&pp=ygURY2hpbmVzZSByZXN0dXJhbnQ%3D"><i class="fab fa-youtube"></i></a>
                            <a class="btn btn-outline-light btn-social" href="https://www.instagram.com/rahumaniya_chinese_restaurant?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Opening</h4>
                        <h5 class="text-light fw-normal">Monday - Saturday</h5>
                        <p>2PM - 12PM</p>
                        <h5 class="text-light fw-normal">Sunday</h5>
                        <p>11AM - 10PM</p>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Use QR Code</h4>
                        <p><center><img class="flex-shrink-0 img-fluid rounded" src="img/qrcode.jpg" alt="" style="width: 160px;"></center></p>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="copyright">
                    <div class="row">
                        <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                            &copy; <a class="border-bottom" href="index.html">YUMMYfeelz</a>, All Right Reserved. 
							
							
                        </div>
                        <div class="col-md-6 text-center text-md-end">
                            <div class="footer-menu">
                                <a href="index.html">Home</a>
                                |Cookies
                                |Help
                                |FQAs
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>