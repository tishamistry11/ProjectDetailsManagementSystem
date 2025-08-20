<?php
include ('config.php');
if(isset($_POST['pupdate'])){
    $eid=$_GET['eid'];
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
    $guide=$_POST['fname'];
    $query=mysqli_query($conn,"update tblproject set title='$title', type='$type', gmember='$gmember',  mname1='$mname1' ,memail1='$memail1' ,mmob1='$mmob1' ,mname2='$mname2' ,memail2='$memail2' ,mmob2='$mmob2' ,mname3='$mname3' ,memail3='$memail3' ,mmob3='$mmob3', mname4='$mname4' ,memail4='$memail4' ,mmob4='$mmob4' ,guide='$guide' where pid='$eid'");
    if($query){
        echo "<script>alert('You have successfully update the data');</script>";
        echo "<script type='text/javascript'> document.location = 'project.php';</script>";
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
    <title>Project Update</title>
    <script src="https://kit.fontawesome.com/4dbc7fa811.js" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css\style2.css">
</head>
<body>
<div class="form-body">
        <div class="row">
            <div class="form-holder">
                <div class="form-content">
                    <div class="form-items">
                        <h3 class="text-center">Project Details</h3>
                        <form class="requires-validation" method="post" action="" novalidate>
                        <?php
                        $eid=$_GET['eid'];
                        $ret=mysqli_query($conn,"select * from tblproject where pid='$eid'");
                        while ($row=mysqli_fetch_array($ret)){
                        ?>
                            <div class="col-md-12">
                                        <input class="form-control" type="text" name="title" value="<?php echo $row['title'];?>" required placeholder="Project Title"
                                            >
                                        <div class="valid-feedback">Title field is valid!</div>
                                        <div class="invalid-feedback">Title field cannot be blank!</div>
                                    </div>
                            <div class="col-md-12">
                                <select name="gmember" placeholder="select group members" value="<?php echo $row['gmember'];?>"  class="form-control" required>
									<!-- <option value="" >select group members</option> -->
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                </select>
                                <div class="valid-feedback">Group Member field is valid!</div>
                               <div class="invalid-feedback">Please selct group member!</div>
                            </div>
                            <div class="col-md-12">
                                <select name="type" value="<?php echo $row['type'];?>"  class="form-control" required>
									<!-- <option value="" >Select Project Type</option> -->
                                    <option value="web">Web Application</option>
                                    <option value="mobile">Mobile Application</option>
                                    <option value="iot">IOT</option>
                                </select>
                                <div class="valid-feedback">Project Type field is valid!</div>
                               <div class="invalid-feedback">Please select Project Type!</div>
                            </div>
                            <br>
                            <h3 class="text-center">Member-1 Details</h3>
                            <div class="col-md-12">
                               <input class="form-control" type="text" name="mname1" value="<?php echo $row['mname1'];?>" placeholder="Member-1 Full Name" required>
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="email" name="memail1" value="<?php echo $row['memail1'];?>" placeholder="Member-1 E-mail Address" required>
                                 <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="text" name="mmob1" value="<?php echo $row['mmob1'];?>" placeholder="Member-1 Moblie Number" pattern="[0-9]{10}" required>
                                 <div class="valid-feedback">Moblie Number field is valid!</div>
                                 <div class="invalid-feedback">Moblie Number field is invalid!</div>
                            </div>
                            <br>
                            <h3 class="text-center">Member-2 Details</h3>
                            <div class="col-md-12">
                               <input class="form-control" type="text" name="mname2" value="<?php echo $row['mname2'];?>" placeholder="Member-2 Full Name" required>
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="email" name="memail2" value="<?php echo $row['memail2'];?>" placeholder="Member-2 E-mail Address" required>
                                 <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="text" name="mmob2" value="<?php echo $row['mmob2'];?>" placeholder="Member-2 Moblie Number" pattern="[0-9]{10}" required>
                                 <div class="valid-feedback">Moblie Number field is valid!</div>
                                 <div class="invalid-feedback">Moblie Number field is invalid!</div>
                            </div>
                            <br>
                            <h3 class="text-center">Member-3 Details</h3>
                            <div class="col-md-12">
                               <input class="form-control" type="text" name="mname3" value="<?php echo $row['mname3'];?>" placeholder="Member-3 Full Name" required>
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="email" name="memail3" value="<?php echo $row['memail3'];?>" placeholder="Member-3 E-mail Address" required>
                                 <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="text" name="mmob3" value="<?php echo $row['mmob3'];?>" placeholder="Member-3 Moblie Number" pattern="[0-9]{10}" required>
                                 <div class="valid-feedback">Moblie Number field is valid!</div>
                                 <div class="invalid-feedback">Moblie Number field is invalid!</div>
                            </div>
                            <br>
                            <h3 class="text-center">Member-4 Details</h3>
                            <div class="col-md-12">
                               <input class="form-control" type="text" name="mname4" value="<?php echo $row['mname4'];?>" placeholder="Member-4 Full Name">
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="email" name="memail4" value="<?php echo $row['memail4'];?>" placeholder="Member-4 E-mail Address" >
                                 <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field cannot be blank!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="text" name="mmob" value="<?php echo $row['mmob4'];?>" placeholder="Member-4 Moblie Number" pattern="[0-9]{10}" >
                                 <div class="valid-feedback">Moblie Number field is valid!</div>
                                 <div class="invalid-feedback">Moblie Number field is invalid!</div>
                            </div>
                            <h3 class="text-center">Guide Name</h3>
                            <div class="col-md-12">
                                <select name="fname" placeholder="select guide" class="form-control" required>
                                    <option value="">Select Project Guide</option>
                                <?php
                                     $sql=mysqli_query($conn,"select fid,fname from faculty");
                                     while($row=mysqli_fetch_array($sql)){ ?>

                                <option value="<?php echo $row['fname'];?>"> <?php echo $row['fname']; ?></option>
                                <?php } ?>
                                </select>
                                <div class="valid-feedback">Project Guide field is valid!</div>
                               <div class="invalid-feedback">Please select Project Guide!</div>
                            </div>
                            <?php
                        }?>
                        <div class="form-button mt-3 text-center"> 
                        <button id="pupdate" name="pupdate" type="submit" class="btn btn-primary ">Update</button>
                        <button id="pcancel" name="pcancel" type="button" class="btn btn-primary "> <a href="project.php" style="text-decoration : none; color: white;">Cancel</a></button>                                                            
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