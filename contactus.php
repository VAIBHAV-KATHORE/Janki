<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <title>Contact Us</title>
  <link rel="stylesheet" href="style/style.css" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
</head>

<body>
  <!--Start Header-->
  <header>
    <div class="phone">
      <p>
        <i class="fa-solid fa-phone"></i> &nbsp; 9113357147
        <span>/</span> 7352676878
      </p>
    </div>
    <div class="email">
      <p>
        <i class="fa-solid fa-envelope"></i> &nbsp;jankiphysio01333@gmail.com
      </p>
    </div>
  </header>
  <!--End Header-->

  <!--Start Nav-->
  <nav>
    <input type="checkbox" name="" id="check" />
    <label for="check" id="checkbtn"><i class="fa fa-bars"></i></label>
    <img class="logo" src="jankilogo.png" alt="jankis logo" />
    <ul>
      <li><a href="index.html">home</a></li>
      <li><a href="about.html">about us</a></li>
      <li><a href="specialities.html">specialities</a></li>
      <li><a class="active" href="contactus.php">contact us</a></li>
    </ul>
    <button class="navbtn" onclick="document.location='contactus.php'">APPOINTMENT</button>
    <button class="navbtn" onclick="document.location='login.php'">ADMIN</button>
  </nav>
  <!--End Navbar-->
  <!--start contactus page-->
  <div class="contactus-container">
    <div class="contactus-form">
      <form onsubmit="return data()" method="post">
        <h1>Get In Touch With Us</h1>
        <div>
          <i class="fa-solid fa-person"></i><label for="fname">Your Name</label><br />
          <input autofocus type="text" name="fname" id="fname">
        </div>
        <br />
        <div>
          <i class="fa-solid fa-phone"></i>
          <label for="phone">Mobile Number</label><br />
          <input type="text" name="phone" id="phone">
        </div>
        <br />
        <div>
          <i class="fa-solid fa-envelope"></i><label for="email">E-mail</label><br />
          <input type="email" name="email" id="email">
        </div>
        <br />
        <div>
          <i class="fa-solid fa-message"></i><label for="message">Message </label><br />
          <textarea name="msg" id="msg"></textarea>
        </div>
        <div class="btn">
          <button class="btn1" name="submit" value="SUBMIT">SUBMIT</button>
          <button class="btn1" value="RESET">RESET</button>
        </div>
      </form>
    </div>
    <br>
    <div class="hr">
      <hr>
      <hr>
    </div>
    <div class="contactus-map">
      <h2>Jankis Location</h2>
      <div class="location">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d3887.003676318416!2d77.56537932507753!3d13.035437637285822!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sjanki%20physiotherapy%20clinic%20bengaluru!5e0!3m2!1smr!2sin!4v1719810839527!5m2!1smr!2sin"
          width="550"
          height="350"
          style="border: 0"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>

  </div>
  <!--end contactus page-->
  <div class="icons">
    <a href="https://wa.me/917352676878" class="whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
    <a href="https://www.instagram.com/janki_physiotherapy_clinic_?utm_source=qr&igsh=c3EzdXpwMG5iYzln" class="instagram"><i class="fa-brands fa-instagram"></i></a>
    <a href="https://www.facebook.com/profile.php?id=61561230216016&mibextid=ZbWKwL" class="facebook"><i class="fa-brands fa-facebook"></i></a>
  </div>
  <!--end icons-->

  <!--start sub footer-->
  <div class="sub-footer">
    <div class="followus responsive">
      <h3>Follow Us</h3>
      <ul>
        <li>
          <a href="https://wa.me/917352676878" title="Whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
        </li>
        <li>
          <a
            href="https://www.instagram.com/janki_physiotherapy_clinic_?utm_source=qr&igsh=c3EzdXpwMG5iYzln"
            title="Instagram">
            <i class="fa-brands fa-instagram"></i></a>
        </li>
        <li>
          <a href="https://www.facebook.com/profile.php?id=61561230216016&mibextid=ZbWKwL" title="Facebook"><i class="fa-brands fa-facebook"></i></a>
        </li>
      </ul>
    </div>
    <div class="usefullinks responsive">
      <h3>Useful Links</h3>
      <p><a href="index.html">HOME</a></p>
      <p><a href="about.html">ABOUT US</a></p>
      <p><a href="specialities.html">SPECIALITIES</a></p>
      <p><a href="contactus.php">CONTACT US</a></p>
    </div>
    <div class="openingtime responsive">
      <h3>Opening Time</h3>
      <p>Monday =&nbsp; 9:00am - 9:00pm</p>
      <p>Tuesday =&nbsp; 9:00am - 9:00pm</p>
      <p>Wensday =&nbsp; 9:00am - 9:00pm</p>
      <p>Thursday =&nbsp; 9:00am - 9:00pm</p>
      <p>Friday =&nbsp;&nbsp;&nbsp; 9:00am - 9:00pm</p>
      <p>Saturday =&nbsp; 9:00am - 9:00pm</p>
      <p>Sunday =&nbsp;9:00am - 9:00pm</p>
      <br />
    </div>
    <div class="contactus responsive">
      <h3>Contact Us</h3>
      <p><i class="fa-solid fa-phone"></i> &nbsp; 9113357147 / 7352676878</p>
      <p>
        <i class="fa-solid fa-envelope"></i> &nbsp;jankiphysio01333@gmail.com
      </p>
      <p>
        <i class="fa-solid fa-home"></i> &nbsp;#17, 1st Floor, 3rd Main, 3rd
        Cross,
      </p>
      <p>R.M.V. 2nd Stage,</p>
      <p>New B.E.L. Road,</p>
      <p>Bangalore - 560 094</p>
    </div>
  </div>
  <!--end sub footer-->
  <!--end Why choose Us-container-->
  <!--start footer-->

  <footer>
    <div class="copyright">
      Janki Physiotherapy &copy; Copyright 2024.All Rights Reserved
    </div>
    <div class="developer">
      Developed By:<a href="https://vaibhavkathore.netlify.app" target="_new">vaibhavkathore.com
      </a>
      Contact: +91 8830762587.
    </div>
  </footer>
  <!--end footer-->

  <script>
    function data() {
      var a = document.getElementById("fname").value;
      var b = document.getElementById("phone").value;
      var c = document.getElementById("email").value;
      var d = document.getElementById("msg").value;

      if (a == "" || b == "" || c == "" || d == "") {
        alert("All Fields are Mandatory");
        return false;
      } else if (b.length < 10 || b.length > 10) {
        alert("Number Should Be 10 Digit's ! Please Enter valid Naumber");
        return false;
      } else if (isNaN(b)) {
        alert("Only Number's are Allowed ! Please Enter valid Naumber");
        return false;
      } else {
        true;
      }
    }

    const textarea = document.querySelector("textarea");
    textarea.removeEventListener("keyup", e => {
      textarea.style.height = "80px";
      let scHeight = e.target.scrollHeight;
      textarea.style.height = `${scHeight}px`;
    });
  </script>
</body>

</html>
<?php

include 'connection.php';

if (isset($_POST['submit'])) {

  $fname = $_POST['fname'];
  $phone = $_POST['phone'];
  $email =  $_POST['email'];
  $msg = $_POST['msg'];;


  $sql = "INSERT INTO `patient` (`fname`, `phone`, `email`, `msg`)
   VALUES ('$fname', '$phone', '$email', '$msg')";

  $result = mysqli_query(mysql: $conn, query: $sql);

  if ($result) {
?>
    <script>
      swal({
        title: "Success!",
        text: "Data inserted",
        icon: "success",
      });
    </script>
<?php
  }
}


?>