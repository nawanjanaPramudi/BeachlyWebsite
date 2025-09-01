<?php
   include('./dbcon.php');

   $sql = "SELECT * from products";
   $result = mysqli_query($con,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beachly</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">

</head>
<body>
    <!--NavBar-->
    <header>
        <h1>Beachly</h1>
    <!--links-->
    <ul class="navBar">
        <li> <a href="#home"> Home </a></li>
        <li> <a href="#about"> About us </a></li>
        <li> <a href="#products"> Products</a></li>
        <li> <a href="#customers"> Customers </a></li>
    </ul>
    <!--icons-->
    <div class="header-icon">
        <i class="bx bx-cart"></i>
        <i class="bx bx-search" id="search-icon"></i>
        <i class="bx bx-head"></i>
    </div>
    <!--search box-->
    <div class="search-box">
        <input type="search" placeholder="Search Here.......">
    </div>
    </header>


    <!--home-->
    <section class="home" id="home">
        <div class="home-text">
            <h1>Waves whisper secrets beneath golden sunsets</h1>
            <p>The beach is one of nature’s most peaceful and breathtaking creations. With golden sands stretching endlessly, waves dancing to their own rhythm, and sunsets painting the sky in magical colors, the beach offers both relaxation and inspiration. Its fresh salty breeze, soothing sound of the ocean, and shimmering horizon create a perfect escape where people can connect with nature, find calmness, and enjoy unforgettable moments. </p>

            <a href="#" class="btn"> See More... </a>
        </div>
    <div class="home-img">
        <i class='bx bxl-facebook'></i>
        <i class='bx bxl-whatsapp'></i>
        <i class='bx bxl-instagram'></i>
        <i class='bx bxl-twitter'></i>
    </div>


    </section>
    
    



    <script src="javascript.js">  </script>
</body>
</html>