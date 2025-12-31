<?php
$registered=0;
$userexist=0;
if($_SERVER['REQUEST_METHOD']=='POST')
{
  include'file.php';
  $fullname=$_POST['fullname'];
  $email=$_POST['email'];
  $password=$_POST['password'];
  $phone=$_POST['phone'];
  $address=$_POST['address'];
  $sql="SELECT * FROM signup WHERE fullname='$fullname'";
  $result=mysqli_query($con,$sql);
  if($result)
  {
    $num=mysqli_num_rows($result);
    if($num>0)
    {
      $userexist=1;
    }
    else{
      $sql="INSERT INTO signup (fullname,email,password,phone,address) VALUES ('$fullname','$email','$password','$phone','$address')";
      $result=mysqli_query($con,$sql);
      if($result){
        $registered=1;
      }
      else{
        die(mysqli_error($con));
      }
    }
  }

}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
 
  <link rel="icon" href="logo.jpg" type="image/x-icon" />
   <title>Signup-PawsnPalms</title>
  <script>
    function formValidation()
    {
      let x=document.forms["form2"]["fullname"].value;
      if(x=="")
    {
      alert("fullname must be filled out");
      return false;
    }
    }
    </script>
 

  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Aerial', sans-serif;
      background: url('https://www.shutterstock.com/image-photo/dog-paw-on-human-hands-260nw-173170859.jpg') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .signup-box {
      background: rgba(255, 255, 255, 0.85);
      padding: 40px;
      border-radius: 10px;
      max-width: 500px;
      width: 100%;
    }

    .signup-box h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #333;
    }

    .signup-box form {
      display: flex;
      flex-direction: column;
    }

    .signup-box label {
      margin-bottom: 5px;
      font-weight: bold;
      color: #555;
    }

    .signup-box input,
    .signup-box select,
    .signup-box textarea {
      padding: 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 16px;
      width: 100%;
    }

    .signup-box button {
      padding: 12px;
      background-color: #007BFF;
      color: white;
      font-size: 16px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .signup-box button:hover {
      background-color: blue;
    }

   
  </style>
</head>
<body>
  <div class="signup-box">
    <h2>Sign Up for Pet Paradise</h2>
    <form action="signup.php" method="POST" id="form2" name="form" onSubmit="return formValidation()" >
      <label for="fullname">Full Name</label>
      <input type="text" id="fullname" name="fullname">

      <label for="email">Email</label>
      <input type="email" id="email" name="email">

      <label for="password">Password</label>
      <input type="password" id="password" name="password">

      <label for="phone">Phone Number</label>
      <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" placeholder="1234567890">

     
      <label for="address">Address</label>
      <input type="address" name="address">

      <button type="submit">Sign Up</button>
      <br>
      <br>
      <center>
      <a href="login.php">Already an existing user of Paws n Palms?Login.</a>
      </center>
      <?php
      if($userexist)
      {
        echo "<strong>Error</strong>user already exist";
      }
      ?>
      <?php
      if($registered)
      {
        echo "Sucessfully registred";
      }
      ?>
    </form>
  </div>
</body>
</html>

