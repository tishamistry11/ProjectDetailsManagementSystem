<?php
    include('config.php');
    if(isset($_POST['fupdate'])){
        $eid=$_GET['editid'];
        $fname=$_POST['fname'];
        $femail=$_POST['femail'];
        $degree=$_POST['degree'];
        $fmob=$_POST['fmob'];
        $gender=$_POST['gender'];
        $query=mysqli_query($conn,"update faculty set fname='$fname' ,femail='$femail' ,degree='$degree' ,fmob='$fmob' , gender='$gender' where fid='$eid'");
        if($query){
            echo "<script>alert('You have successfully update the data');</script>";
            echo "<script type='text/javascript'> document.location = '../admin/faculty.php';</script>";
        }else{
            echo "<script>alert('Something went wrong');</script>";
        }
    }
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Update</title>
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
                        <h3 class="text-center">Faculty Update</h3>
                        <form class="requires-validation "action="" method="POST" novalidate>
                        <?php
                        $eid=$_GET['editid'];
                        $ret=mysqli_query($conn,"select fname,femail,fmob,degree,gender from faculty where fid= '$eid'");
                        while ($row=mysqli_fetch_array($ret)){
                        ?>
                            <div class="col-md-12">
                               <input class="form-control" type="text" name="fname" value="<?php echo $row['fname'];?>" required>
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="email" name="femail" value="<?php echo $row['femail'];?>" required>
                                 <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="text" name="fmob" value="<?php echo $row['fmob'];?>" pattern="[0-9]{10}" required>
                                 <div class="valid-feedback">Moblie Number field is valid!</div>
                                 <div class="invalid-feedback">Moblie Number field is invalid!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="text" name="degree" value="<?php echo $row['degree'];?>" required>
                                 <div class="valid-feedback">Degree field is valid!</div>
                                 <div class="invalid-feedback">Degree field cannot be blank!</div>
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
                            <?php
                        }?>
                            <div class="form-button mt-3 text-center">
                                <button id="fupdate" name="fupdate" type="submit" class="btn btn-primary ">Update</button>
                                <button id="fcancel" name="fcancel" type="button" class="btn btn-primary "> <a href="../admin/faculty.php" style="text-decoration : none; color: white;">Cancel</a></button>                                                            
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