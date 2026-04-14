
<?php

include ('./conn.php');


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="stylesheet" href="register.css">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500&display=swap" rel="stylesheet">
</head>

<?php

if(isset($_POST['submit'])){
 
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = $_POST['password'];
$cpassword = $_POST['cpassword'] ;


$query = "insert into users 
          (fullname, email, password, cpassword)
          values ('$fullname', '$email', '$password', '$cpassword')";

if(mysqli_query($connection, $query)){
  echo "
      <script>
      alert('Registered Successfully')
      window.location.href = './adminlogin.php'
      </script> 
  
  ";
}

else{
  echo "form does'nt regsitered" . mysqli_error($connection);
}

}

?>

<body>

<main class="form-wrapper">

    <h2 class="title">REGISTER</h2>

    <form method="post">
        
        <div class="field">
            <label for="fullname">FULL NAME</label>
            <input type="text"id="fullname" name="fullname" placeholder="FULL NAME" required>
        </div>

        <div class="field">
            <label for="email">EMAIL</label>
            <input type="email" id="email" name="email" placeholder="EMAIL" required>
        </div>

        <div class="field">
            <label for="password">PASSWORD</label>
            <input type="password" id="password" name="password" placeholder="PASSWORD" required onkeyup="checkStrength()">
        </div>

        <div class="field">
            <label for="confirmPassword">CONFIRM PASSWORD</label>
            <input type="password" id="confirmPassword" placeholder="CONFIRM PASSWORD" name="cpassword" required>
        </div>

        <button type="submit" name="submit">REGISTER</button>

        <p class="login-text">
            ALREADY HAVE AN ACCOUNT? <a href="./adminlogin.php">LOGIN</a>
        </p>

    </form>
</main>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</html>