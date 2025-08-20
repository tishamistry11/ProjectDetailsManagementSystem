<?php 
session_start();  
$id=$_SESSION['user'];
if(!isset($_SESSION["user"]))
{
 header("location:login.php");
} 
include ('config.php');
if(isset($_POST['next'])){
    $gmember = $_POST['gmember'];
    $title=$_POST['title'];
    $type=$_POST['type'];
//members name
    $mname1=$_POST['mname1'];
    $mname2=$_POST['mname2'];
    $mname3=$_POST['mname3'];
    $mname4=$_POST['mname4'];
//members email
    $memail1=$_POST['memail1'];
    $memail2=$_POST['memail2'];
    $memail3=$_POST['memail3'];
    $memail4=$_POST['memail4'];
//members mob
    $mmob1=$_POST['mmob1'];
    $mmob2=$_POST['mmob2'];
    $mmob3=$_POST['mmob3'];
    $mmob4=$_POST['mmob4'];
//insertion Code
    $find=mysqli_query($conn,"select * from tblproject where mname1='$id' or mname2='$id' or mname3='$id' or mname4='$id'");
    $count=mysqli_num_rows($find);
    if($count==0){
        $sql="insert into tblproject (title,type,gmember,mname1,memail1,mmob1,mname2,memail2,mmob2,mname3,memail3,mmob3,mname4,memail4,mmob4) values ('$title','$type','$gmember','$mname1','$memail1','$mmob1','$mname2','$memail2','$mmob2','$mname3','$memail3','$mmob3','$mname4','$memail4','$mmob4')";
        $result=mysqli_query($conn,$sql); 
        if($result){
            echo '<script>alert("Your project details is successesfully inserted.");</script>';
            echo '<script>window.location="project.php"</script>';
        }else{
            echo '<script>alert("Something went wrong , please try agai later.");</script>';
        }
    }else{
        echo '<script>alert("You have alredy submitted this form you can not submit it more than once.");</script>';
    }
    // header("Location: members.php");
}
?>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Project Data</title>
    <script src="https://kit.fontawesome.com/4dbc7fa811.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css\style.css">
</head>
<body>
<div class="form-body mt-5 mb-5">
        <div class="row">
            <div class="form-holder">
                <div class="form-content">
                    <div class="form-items">
                        <h3 class="text-center">Project Information</h3>
                        <form class="requires-validation" method="post" action="" novalidate>
                            <div class="col-md-12">
                                        <input class="form-control" type="text" name="title"  placeholder="Project Title" required>
                                        <div class="valid-feedback">Title field is valid!</div>
                                        <div class="invalid-feedback">Title field cannot be blank!</div>
                                    </div>
                            <div class="col-md-12">
                                <select id="gmember" name="gmember" placeholder="select group members" class="form-control" required>
									<option value="">Select Group Members</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                </select>
                                <div class="valid-feedback">Group Member field is valid!</div>
                               <div class="invalid-feedback">Group Member field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <select name="type"  class="form-control" required>
									<option value="" >Select Project Type</option>
                                    <option value="web">Web Application</option>
                                    <option value="mobile">Mobile Application</option>
                                    <option value="iot">IOT</option>
                                </select>
                                <div class="valid-feedback">Project Type field is valid!</div>
                               <div class="invalid-feedback">Project Type field cannot be blank!</div>
                            </div>
                        <br>
                            <h3 class="text-center">Member-1 Details</h3>
                            <div class="col-md-12">
                               <input class="form-control" type="text" name="mname1" placeholder="Member-1 Full Name" required>
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field cannot be blank!</div>
                            </div>

                            <div class="col-md-12">
                                <input class="form-control" type="email" name="memail1" placeholder="Member-1 E-mail Address" required>
                                 <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field cannot be blank!</div>
                            </div>

                            <div class="col-md-12">
                                <input class="form-control" type="text" name="mmob1" placeholder="Member-1 Moblie Number" pattern="[0-9]{10}" required>
                                 <div class="valid-feedback">Moblie Number field is valid!</div>
                                 <div class="invalid-feedback">Moblie Number field is invalid !</div>
                            </div>
<br>
                            <h3 class="text-center">Member-2 Details</h3>
                            <div class="col-md-12">
                               <input class="form-control" type="text" name="mname2" placeholder="Member-2 Full Name" required>
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field cannot be blank!</div>
                            </div>

                            <div class="col-md-12">
                                <input class="form-control" type="email" name="memail2" placeholder="Member-2 E-mail Address" required>
                                 <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field cannot be blank!</div>
                            </div>

                            <div class="col-md-12">
                                <input class="form-control" type="text" name="mmob2" placeholder="Member-2 Moblie Number" pattern="[0-9]{10}" required>
                                 <div class="valid-feedback">Moblie Number field is valid!</div>
                                 <div class="invalid-feedback">Moblie Number field is invalid!</div>
                            </div>
                            <br>
                            <h3 class="text-center">Member-3 Details</h3>
                            <div class="col-md-12">
                               <input class="form-control" type="text" name="mname3" placeholder="Member-3 Full Name" required>
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="email" name="memail3" placeholder="Member-3 E-mail Address" required>
                                 <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="text" name="mmob3" placeholder="Member-3 Moblie Number" pattern="[0-9]{10}" required>
                                 <div class="valid-feedback">Moblie Number field is valid!</div>
                                 <div class="invalid-feedback">Moblie Number field is invalid !</div>
                            </div>
                            <br>
                            <h3 class="text-center">Member-4 Details</h3>
                            <div class="col-md-12">
                               <input id="mname4" class="form-control" type="text" name="mname4" placeholder="Member-4 Full Name" required>
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input id="memail4" class="form-control" type="email" name="memail4" placeholder="Member-4 E-mail Address" required>
                                 <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input id="mmob4" class="form-control" type="text" name="mmob4" placeholder="Member-4 Moblie Number" pattern="[0-9]{10}" required>
                                 <div class="valid-feedback">Moblie Number field is valid!</div>
                                 <div class="invalid-feedback">Moblie Number field is invalid !</div>
                            </div>
                        <div class="form-button mt-3 text-center"> 
                            <input id="submit" name="next" type="submit" value="Submit"  class="btn btn-primary"/>
                            <button type="button" class="btn btn-primary "><a href="project.php" style="text-decoration:none;color:white;">Cancel</a></button>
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
    document.getElementById('gmember').onchange = function(){
    if(this.value == '3'){
        document.getElementById("mname4").disabled = true;
        document.getElementById("memail4").disabled = true;
        document.getElementById("mmob4").disabled = true;
    }else{
        document.getElementById("mname4").disabled = false;
        document.getElementById("memail4").disabled = false;
        document.getElementById("mmob4").disabled = false;
    }
}
</script>
</html>