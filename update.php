<?php

include('./conn.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Update Profile</title>

  <link rel="stylesheet" href="./register.css">


</head>

<?php

$id = $_GET['id'];
// echo $id;


$sql = "select * from `loginregister`.`users` where id=$id";
$result = mysqli_query($connection, $sql);
$row = mysqli_fetch_assoc($result);

$fullname = $row['fullname'];
$email = $row['email'];
$password = $row['password'];

if (isset($_POST['submit'])) {

  $fullname = $_POST['fullname'];
  $email = $_POST['email'];
  $password = $_POST['password'];



  $query = "update `loginregister`.`users` set 

  `fullname` = '$fullname',
  `email` = '$email',
  `password` = '$password'
  where `users`.`id` = '$id'

";

  if (mysqli_query($connection, $query)) {
    echo "
      <script>
      alert('Update data Successfully')
      window.location.href = './preview.php'
      </script> 
  
  ";
  } else {
    echo "form does'nt regsitered" . mysqli_error($connection);
  }
}



?>

<body>

  <main class="form-wrapper">

    <h2 class="title">UPDATE ACCOUNT</h2>

    <form method="post">

        <div class="field">
            <label>FULL NAME</label>
            <input type="text" name="fullname" value="<?php echo $fullname ?>" required>
        </div>

        <div class="field">
            <label>EMAIL</label>
            <input type="email" name="email" value="<?php echo $email ?>" required>
        </div>

        <div class="field">
            <label>PASSWORD</label>
            <input type="password" name="password" value="<?php echo $password ?>" required>
        </div>

        <button type="submit" name="submit">UPDATE NOW</button>

        <p class="login-text">
            BACK TO <a href="./preview.php">DASHBOARD</a>
        </p>
    </form>

</main>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>