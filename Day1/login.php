<?php
$logged=0;
$invalid=0;
if($_SERVER['REQUEST_METHOD']=='POST')
{
  include'file.php';
  $email=$_POST['email'];
  $password=$_POST['password'];
  $sql="SELECT*FROM signup WHERE email='$email'AND password='$password'";
  $result=mysqli_query($con,$sql);
  if($result)
  {
    $num=mysqli_num_rows($result);
    if($num>0)
    {
      $logged=1;
    }
    else{
      
        $invalid=1;
      }
    
    }
  }

?>
<html>
<head>
  <title>Login-PawsnPalms</title>
  <link rel="icon" href="logo.jpg" type="image/x-icon" />
  <script>
    function formValidation()
    {
      let x=document.forms["form2"]["email"].value;
      if(x=="")
    {
      alert("email must be filled out");
      return false;
    }
    }
    </script>
<style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: url('https://static4.depositphotos.com/1009397/296/i/450/depositphotos_2961654-Dog-paw-and-hand-shaking.jpg') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items:center;
      height: 100vh;
    }

.login-box {
      background: #FFFFFF; /* Light pastel blue */
      padding: 40px;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      text-align: center;
    }
    .login-box h2 {
      margin-bottom: 25px;
      color: #333;
    }
        .login-box input[type="text"],
    .login-box input[type="password"] {
      padding: 12px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 16px;
    }
    .login-box button {
      padding: 12px;
      background-color: #007BFF;
      border: none;
      border-radius: 5px;
      color: white;
      font-size: 16px;
      cursor: pointer;
    }


</style>
</head>
<body>
<div class="login-box">

<h2>Login</h2>
<form action="login.php" method="post">
<input type="text" name="email" placeholder="Email">
<br><br>
<input type="password" name="password" placeholder="Password" s>
<br><br>
<button type="submit">Login</button>
<br>
<br>
 <center>
  <a href="signup.php">New to Paws n Palms?Sign up</a>
</center>
<?php
      if($invalid)
      {
        echo "Error please register";
      }
      ?>
      <?php
      if($logged)
      {
        echo "Sucessfully logged";
      }
      ?>  
 </form>
</body>
</html>