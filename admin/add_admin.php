<?php
include('config.php');
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Add</title>
    <script src="https://kit.fontawesome.com/4dbc7fa811.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css\style.css">
</head>
<body>
<div class="form-body">
        <div class="row">
            <div class="form-holder ">
                <div class="form-content">
                    <div class="form-items">
                        <h3 class="text-center">Add New Admin</h3>
                        <form class="requires-validation "action="" method="POST" novalidate>
                        <div class="col-md-12">
                               <input class="form-control" type="text" name="username" placeholder="Enter Full Name" required>
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field is invalid!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="email" name="email" placeholder="Enter E-mail Address" required>
                                 <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field is invalid!</div>
                            </div>
                            <div class="col-md-12">
                              <input class="form-control" type="password" name="password" placeholder="Enter Password" required>
                               <div class="valid-feedback">Password field is valid!</div>
                               <div class="invalid-feedback">Password field cannot be blank!</div>
                           </div>
                           <div class="col-md-12">
                              <input class="form-control" type="password" name="cpass" placeholder=" Confirm Password" required>
                               <div class="valid-feedback">confirm Password field is valid!</div>
                               <div class="invalid-feedback">confirm Password field cannot be blank!</div>
                           </div>
                            <div class="form-button mt-3 text-center">
                                <button id="submit" name="submit" type="submit" class="btn btn-primary ">Submit</button>
                                <button type="button" class="btn btn-primary "><a href="settings.php" style="text-decoration:none;color:white;">Cancel</a></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</body>
<?php
	if(isset($_POST['submit']))
	{	
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $cpass = $_POST['cpass'];
        if($password == $cpass){
            $find=mysqli_query($conn,"select * from admin where username='$username' and email='$email' ");
            $count=mysqli_num_rows($find);
            if($count==0)
            {
            $inser=mysqli_query($conn,"insert into admin (username,email,password) values('$username','$email','$password')");
            if($inser)
            {
                echo '<script>alert("admin add successfully added.");</script>';
                echo '<script>window.location="settings.php";</script>';
            }
            else{
                echo '<script>alert("admin can not successfull added.");</script>';
            }}
            else{
                echo '<script>alert("admin already exist.");</script>';
            }
        }
        else{
            echo '<script>alert(" password has not same.");</script>';
    
        }
    }
?>
<script src="js/script.js"></script>
</html>