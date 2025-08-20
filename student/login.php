<?php 
 session_start();  
 if(isset($_SESSION["user"]))  
 {  
      header("location:login.php");  
 }  
 ?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Student | Sign In</title>
    <script src="https://kit.fontawesome.com/4dbc7fa811.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css\style.css">
</head>
<body>
<div class="form-body">
        <div class="row">
            <div class="form-holder">
                <div class="form-content">
                    <div class="form-items">
                        <h3 class="text-center">Student Sign In</h3>
                        <form method="post" action="" class="requires-validation" novalidate>
                        <div class="col-md-12">
                               <input class="form-control" type="text" name="sname" placeholder="Full Name" required>
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field cannot be blank!</div>
                            </div>
                           <div class="col-md-12">
                              <input id="pwd" class="form-control" type="password" name="spwd" placeholder="Password" required>
                               <div class="valid-feedback">Password field is valid!</div>
                               <div class="invalid-feedback">Password field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                            <input type="checkbox" onclick="myFunction()"> <span style="color:white;"> Show Password</span>
                            </div>
                            <div class="form-button mt-3 text-center">
                                <button id="submit" name="login" type="submit" class="btn btn-primary ">Sign in</button>
                                <p class="text-center mt-3">Don't have an account ? <a href="register.php">sign Up</a></p>
                                <p class="text-center" style="margin: bottom 0px;">Have you forget password ? <a href="fpassword.php">Click Here</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script src="js/script.js"></script>
<script>
    function myFunction() {
        var x = document.getElementById("pwd");
        if(x.type === "password"){
            x.type = "text";
        }else{
            x.type = "password";
        }
    }
</script>
</html>
<?php
include ('config.php');
if($_SERVER["REQUEST_METHOD"] == "POST"){
$username = mysqli_real_escape_string($conn,$_POST['sname']);
$password = mysqli_real_escape_string($conn,$_POST['spwd']);
$sql = "select sid from student where sname='$username' and spwd='$password'";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_array($result,MYSQLI_ASSOC);
$active = $row['active'];
$count = mysqli_num_rows($result);
if($count == 1){
    $_SESSION['user'] = $username;
    header("location: dashboard.php");
}
else{
    echo '<script>alert("Your Login Name or Password is invalid , please go and  register your name. ") </script>' ;
}
}
?>