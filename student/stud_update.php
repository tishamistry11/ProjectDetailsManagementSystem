<?php
    include('config.php');
    if(isset($_POST['supdate'])){
        $eid=$_GET['editid'];
        $sname=$_POST['sname'];
        $semail=$_POST['semail'];
        $smob=$_POST['smob'];
        $dob=$_POST['dob'];
        $gender=$_POST['gender'];
        $address=$_POST['address'];
        $query=mysqli_query($conn,"update student set sname='$sname' ,semail='$semail' ,smob='$smob' , dob='$dob' ,gender='$gender' ,address='$address' where sid='$eid'");
        if($query){
            echo "<script>alert('You have successfully update the data');</script>";
            echo "<script type='text/javascript'> document.location = '../admin/student.php';</script>";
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
    <title>Student Update</title>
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
                        <h3 class="text-center">Student Update</h3>
                        <form class="requires-validation "action="" method="POST" novalidate>
                        <?php
                        $eid=$_GET['editid'];
                        $ret=mysqli_query($conn,"select sname,semail,smob,dob,gender,address from student where sid=$eid");
                        while ($row=mysqli_fetch_array($ret)){
                        ?>
                            <div class="col-md-12">
                               <input class="form-control" type="text" name="sname" value="<?php echo $row['sname'];?>" required>
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="email" name="semail" value="<?php echo $row['semail'];?>" required>
                                 <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="text" name="smob" value="<?php echo $row['smob'];?>" pattern="[0-9]{10}" required>
                                 <div class="valid-feedback">Moblie Number field is valid!</div>
                                 <div class="invalid-feedback">Moblie Number field is invalid!</div>
                            </div>
                            <div class="col-md-12 mt-3 text-secondary">
                                <input class="form-control" type="date" name="dob" id="dob" value="<?php echo $row['dob'];?>" max="2003-05-31" required>
                                 <div class="valid-feedback">Birth Date field is valid!</div>
                                 <div class="invalid-feedback">Birth Date field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="text" name="address" value="<?php echo $row['address'];?>" required>
                                 <div class="valid-feedback">Address field is valid!</div>
                                 <div class="invalid-feedback">Address field cannot be blank!</div>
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
                                <button id="supdate" name="supdate" type="submit" class="btn btn-primary ">Update</button>
                                <button id="scancel" name="scancel" type="button" class="btn btn-primary "> <a href="../admin/student.php" style="text-decoration : none; color: white;">Cancel</a></button>                                                            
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