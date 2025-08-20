<?php
session_start();
if(!isset($_SESSION['semail'])){
    header('Location: fpassword.php');
}
$semail=$_SESSION['semail'];
?>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student | Reset Password</title>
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
                        <h3 class="text-center">Reset Password</h3>
                        <form method="post" action="" class="requires-validation" novalidate>
                        <div class="col-md-12">
                              <input class="form-control" type="password" name="spwd" placeholder="Password" required>
                               <div class="valid-feedback">Password field is valid!</div>
                               <div class="invalid-feedback">Password field cannot be blank!</div>
                           </div>
                           <div class="col-md-12">
                              <input class="form-control" type="password" name="cpass" placeholder=" confirm Password" required>
                               <div class="valid-feedback">confirm Password field is valid!</div>
                               <div class="invalid-feedback">confirm Password field cannot be blank!</div>
                           </div>
                            <div class="form-button mt-3 text-center">
                                <button id="reset" name="reset" type="submit" class="btn btn-primary ">Reset Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<?php
include ('config.php');
if(isset($_POST['reset'])){
    $spwd = $_POST['spwd'];
    $cpass = $_POST['cpass'];
    if($spwd == $cpass){
        $inser=mysqli_query($conn,"update student set spwd='$spwd' where semail='$semail'");
        if($inser){
            echo "<script>alert('You have successfully update your password');</script>";
            echo "<script type='text/javascript'> document.location = 'login.php';</script>";
        }
    }else{
        echo "<script>alert('Created password and Confirmed password should be same.');</script>";
    }
}
?>
<script src="js/script.js"></script>
</html>