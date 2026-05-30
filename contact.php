<?php
$servername="localhost";
$username="root";
$password="";
$databasename="project";
$con=mysqli_connect($servername,$username,$password,$databasename);
if(!$con)
{
    die("connection failed".mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DGcom - Web Design Agency HTML Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">

</head>
<style>
    .float{
	position:fixed;
	width:60px;
	height:60px;
	bottom:40px;
	right:40px;
	background-color:#25d366;
	color:#FFF;
	border-radius:50px;
	text-align:center;
  font-size:30px;
	box-shadow: 2px 2px 3px #999;
  z-index:100;
}

.my-float{
	margin-top:15px;
}
</style>
<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border position-relative text-primary" style="width: 6rem; height: 6rem;" role="status"></div>
        <i class="fa fa-laptop-code fa-2x text-primary position-absolute top-50 start-50 translate-middle"></i>
    </div>
    <!-- Spinner End -->






   <!-- Navbar Start -->
   <nav class="navbar navbar-expand-lg  navbar-dark sticky-top py-lg-0 px-lg-5 wow fadeIn" data-wow-delay="0.1s"style="background-color:orange;">
    <a href="#" class="navbar-brand ms-3 d-lg-none"><img src="img/logo.png"style="width:50px; height:50px;"class=" btn-light rounded-circle py-2 px-3 d-md-block"></a>
    <button type="button" class="navbar-toggler me-3" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse nav navbar-nav navbar-right" id="navbarCollapse">
        <div class="navbar-nav me-auto p-3 p-lg-0 ">
            <img src="img/logo.png"style="width:100px; height:100px;"class=" btn-light rounded-circle py-2 px-3 d-md-block">
        </div>
            <a href="index.html" class="nav-item nav-link  ">Home</a>
            <a href="about.html" class="nav-item nav-link ">About Us</a>
            <a href="service.html" class="nav-item nav-link ">Services</a>
            <a href="contact.php" class="nav-item nav-link active ">Contact Us</a>
        <a href="contact.php" class="btn btn-sm btn-light rounded-pill py-2 px-4 d-none d-lg-block">Get Started</a>
    </div>
</nav>
<!-- Navbar End -->



    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <h1 class="display-4 text-white animated slideInDown mb-3">Contact</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                    <li class="breadcrumb-item  active" aria-current="page"style="color:orange;">Contact</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Contact Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;"style="background-color:orange;">
                <h6 class="section-title bg-white text-center  px-3"style="color:orange;">Contact Us</h6>
                <h1 class="display-6 mb-4">If You Have Any Query, Please Feel Free Contact Us</h1>
            </div>
            <div class="row g-0 justify-content-center">
                <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.5s">
                    <p class="text-center mb-4"></p>
                    <form method="post">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="name" placeholder="Your Name" name="name">
                                    <label for="name">Your Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" placeholder="Your Email" name="email">
                                    <label for="email">Your Email</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="subject" placeholder="Subject" name="subject">
                                    <label for="subject">Subject</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" placeholder="Leave a message here" id="message" name="message" style="height: 200px"></textarea>
                                    <label for="message">Message</label>
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                <button class="btn  rounded-pill py-3 px-5 text-white" name="submit" type="submit"style="background-color:orange;">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
    <?php
     if(isset($_POST['submit']))
     {
       
        $name=$_POST['name'];
        $email=$_POST['email']; 
        $sub=$_POST['subject'];
        $msg=$_POST['message'];
       
       
       
        // $query='insert into students(name,email,date,course,quali,gender,user,pass)values("$name","$email","$date","$course","$quali","$gender","$user","$pass")';
        $query="INSERT INTO `sarthak`(`name`, `email`, `sub`, `msg`) VALUES ('$name','$email','$sub','$msg')";
        $result=mysqli_query($con,$query);
        {
            echo"inserted data";
        }
     }
     ?>

    <!-- Google Map Start -->
    <div class="container-xxl pt-5 px-0 wow fadeIn" data-wow-delay="0.1s">
        <iframe class="w-100 mb-n2" style="height: 450px;"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d29773.74333497506!2d79.08731423955076!3d21.123809400000013!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bd4c0aa176c6605%3A0x7788d649c6e4497b!2sTukdoji%20Putla%20Bus%20Stop!5e0!3m2!1sen!2sin!4v1652274919560!5m2!1sen!2sin"
            frameborder="0" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
    </div>
    <!-- Google Map End -->

   <!-- Footer Start -->
   <div class="container-fluid bg-dark text-body footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5">
        <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                <h5 class="text-light mb-4"></h5>
                <img src="img/logo.png"style="width:100px; margin-left:60px;"class=" btn-light rounded-circle py-2 px-3 d-md-block">
                <p class="text-light">You can make changes to your documents or create new ones with a few clicks.</p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class=" mb-4"><font color="orange">Quick Links</font></h5>
                <a class="btn btn-link text-light" href="">Home</a>
                <a class="btn btn-link text-light" href="">About Us</a>
                <a class="btn btn-link text-light" href="">Our Services</a>
                <a class="btn btn-link text-light" href="">Contact Us</a>
                <a class="btn btn-link text-light" href="">Support</a>
            </div>
                <div class="col-lg-3 col-md-6">
                <h5 class="text-light mb-4"><font color="orange">Address</font></h5>
                <p class="mb-2 text-light"><i class="fa fa-map-marker-alt me-3 text-light"></i>Shop No. 09, Padode Hall, Near Radha Krishna Temple, Mahalgi Nagar 440034</p>
                <p class="mb-2 text-light"><i class="fa fa-phone-alt me-3 text-light"></i>08421333791</p>
                <p class="mb-2 text-light"><i class="fa fa-envelope me-3 text-light"></i>cscsaarthak@gmail.com</p>
                <div class="d-flex pt-2">
                    <a class="btn btn-square btn-outline-warning rounded-circle me-1" href=""><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-square btn-outline-warning rounded-circle me-1" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-square btn-outline-warning rounded-circle me-1" href=""><i class="fab fa-youtube"></i></a>
                    <a class="btn btn-square btn-outline-warning rounded-circle me-0" href=""><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="text-light mb-4 "><font color="orange">Newsletter</font></h5>
                <p class="text-light">Dolor amet sit justo amet elitr clita ipsum elitr est.</p>
                <div class="position-relative mx-auto" style="max-width: 400px;">
                    <input class="form-control bg-transparent border-secondary w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                    <button type="button" class="btn  py-2 position-absolute top-0 end-0 mt-2 me-2 text-light" style="background-color:orange;">SignUp</button>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid copyright">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a href="#">Copyright2023 Sarthak DIgital Services</a>, All Right Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                    Designed By <a href="https://htmlcodex.com">Psk Technologies Pvt.Ltd</a>
                    
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Footer End -->


    <!-- Back to Top -->
    <a href="https://api.whatsapp.com/send?phone=08421333791&text=SarthakDigitalServices" class="float" target="_blank">
        <i class="fa fa-whatsapp my-float"></i>
        </a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>