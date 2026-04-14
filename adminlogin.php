
<?php

include ('./conn.php');


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login</title>
  <link rel="stylesheet" href="./register.css">  
</head>

<?php

if(isset($_POST['submit'])){
 

$email = $_POST['email'];
$password = $_POST['password'];



$query = "select * from admin where email = '$email' and password= '$password'  ";

$result = mysqli_query($connection, $query); 

if(mysqli_num_rows($result) > 0 ){
  echo "
      <script>
      alert('Successfully Login')
      window.location.href = './preview.php'
      </script> 
  
  ";
}

else{
  echo "Invalid Details" . mysqli_error($connection);
}

}

?>

<body>

<main class="form-wrapper">

    <h2 class="title">ADMIN LOGIN</h2>

    <form method="POST">

        <div class="field">
            <label for="email">EMAIL</label>
            <input type="email" id="email" name="email" placeholder="EMAIL" required>
        </div>

        <div class="field">
            <label for="password">PASSWORD</label>
            <input type="password" id="password" name="password" placeholder="PASSWORD" required>
        </div>

        <button type="submit" name="submit">LOGIN</button>

        <p class="login-text">
            DON’T HAVE AN ACCOUNT? <a href="index.php">REGISTER</a>
        </p>

    </form>

</main>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
