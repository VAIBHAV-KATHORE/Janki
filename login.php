<?php
include 'login-1.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <title>Admin Login</title>
  <link rel="stylesheet" href="login.css">


  </style>
</head>

<body>
  <div class="login">
    <img src="login.jpg" alt="login image" class="login__img">
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form onsubmit="return data()" action="" method="POST" class="login__form">
      <h1 class="login__title">login</h1>

      <div class="login__content">
        <div class="login__box">
          <i class="bx bx-lock-alt"></i>
          <div class="login__box-input">
            <input type="text" name="username" required class="login__input" placeholder="">
            <label for="" class="login__label">Username</label>
          </div>
        </div>

        <div class="login__box">
          <i class="ri-lock-2-line login__icon"></i>


          <div class="login__box-input">
            <input type="password" name="password" required class="login__input" id="login-pas" placeholder="">
            <label for="" class="login__label">Password</label>
            <i class="ri-eye-off-line login__eye"></i>
          </div>
        </div>
      </div>

      <div class="login__check">
        <div class="login__check-group">
          <input type="checkbox" class="login__check-input">
          <label for="" class="login__check-label">Remember me</label>
        </div>

        <a href="#" class="login__forgot">Forgot Password?</a>
      </div>

      <button type="submit" class="login__button">Login</button>


    </form>
  </div>


</body>

</html>