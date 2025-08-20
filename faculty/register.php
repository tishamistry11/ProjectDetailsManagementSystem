<?php
include('config.php');
if(isset($_POST['submit'])){
    $fname=$_POST['fname'];
    $femail=$_POST['femail'];
    $fpwd=$_POST['fpwd'];
    $cpass=$_POST['cpass'];
    $degree=$_POST['degree'];
    $fmob=$_POST['fmob'];
    $gender=$_POST['gender'];
    if($fpwd == $cpass){
        $find=mysqli_query($conn,"select * from faculty where fname='$fname' and femail='$femail' and fmob='$fmob' ");
        $count=mysqli_num_rows($find);
        if($count==0)
        {
        $inser=mysqli_query($conn,"insert into faculty (fname,femail,fpwd,degree,fmob,gender) values('$fname','$femail','$fpwd','$degree','$fmob','$gender')");
        if($inser)
        {
            echo '<script>alert("Registration successfull.Press ok and log in with your name and password.");</script>';
            echo '<script>window.location="login.php";</script>';
        }
        else{
            echo '<script>alert("Registration not successfull");</script>';
        }}
        else{
            echo '<script>alert("faculty already exist.");</script>';
        }
    }
    else{
        echo '<script>alert(" password has not same.");</script>';

    }
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="https://kit.fontawesome.com/4dbc7fa811.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css\style2.css">
</head>
<body>
<div class="form-body">
        <div class="row">
            <div class="form-holder ">
                <div class="form-content">
                    <div class="form-items">
                        <h3 class="text-center">Faculty Register</h3>
                        <form class="requires-validation "action="" method="POST" novalidate>
                            <div class="col-md-12">
                               <input class="form-control" type="text" name="fname" placeholder="Full Name" required>
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field invalid !</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="email" name="femail" placeholder="E-mail Address" required>
                                 <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field is invalid !</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="text" name="fmob" placeholder="Moblie Number" pattern="[0-9]{10}" required>
                                 <div class="valid-feedback">Moblie Number field is valid!</div>
                                 <div class="invalid-feedback">Moblie Number field is invalid !</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="text" name="degree" placeholder="degree" required>
                                 <div class="valid-feedback">Degree field is valid!</div>
                                 <div class="invalid-feedback">Degree field is invalid !</div>
                            </div>
                            <div class="col-md-12">
                              <input class="form-control" type="password" name="fpwd" placeholder="Password" required>
                               <div class="valid-feedback">Password field is valid!</div>
                               <div class="invalid-feedback">Password field is invalid !</div>
                           </div>
                           <div class="col-md-12">
                              <input class="form-control" type="password" name="cpass" placeholder=" confirm Password" required>
                               <div class="valid-feedback">confirm Password field is valid!</div>
                               <div class="invalid-feedback">confirm Password field cannot be blank!</div>
                           </div>
                           <div class="col-md-12 mt-3">
                            <label class="mb-3 mr-1" for="gender">Gender: </label>
                            <input type="radio" class="btn-check" name="gender" value="male" id="male" autocomplete="off" required>
                            <label class="btn btn-sm btn-outline-secondary" for="male">Male</label>
                            <input type="radio" class="btn-check" name="gender" value="female" id="female" autocomplete="off" required>
                            <label class="btn btn-sm btn-outline-secondary" for="female">Female</label>
                               <div class="valid-feedback mv-up">You selected a gender!</div>
                                <div class="invalid-feedback mv-up">Please select a gender!</div>
                            </div>
                        <div class="form-check">
                          <input class="form-check-input" type="checkbox" value="" id="invalidCheck" required>
                          <label class="form-check-label">I confirm that all data are correct</label>
                         <div class="invalid-feedback">Please confirm that the entered data are all correct!</div>
                        </div>
                            <div class="form-button mt-3 text-center">
                                <button id="submit" name="submit" type="submit" class="btn btn-primary ">Register</button>
                                <p class="text-center mt-3">Already have an account ? <a href="login.php">Sign In</a></p>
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