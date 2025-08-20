<?php
include ('config.php');
session_start();
$_SESSION['semail']=$_POST['semail'];
$semail=$_SESSION['semail'];
if(isset($_POST['fpass'])){
    $sname = $_POST['sname'];
    $semail = $_POST['semail'];
    
    $find=mysqli_query($conn,"select * from student where sname = '$sname' and semail = '$semail'");
    $count=mysqli_num_rows($find);
    if($count==0){
        echo '<script>alert("Username or E-mail Address is invalid !");</script>';
    }else{
        echo '<script>window.location="resetpass.php";</script>';
    }
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student | Forget Password</title>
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
                        <h3 class="text-center">Forget Password</h3>        
                        <form class="requires-validation" method="post" action=" " novalidate>
                        <div class="col-md-12">
                               <input class="form-control" type="text" name="sname" placeholder="Full Name" required>
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="email" name="semail" placeholder="E-mail Address" required>
                                 <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field cannot be blank!</div>
                            </div>            
                            <div class="form-button mt-3 text-center">
                                <button id="fpass" name="fpass" type="submit" class="btn btn-primary ">Reset Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script src="js/script.js"></script>
</html>