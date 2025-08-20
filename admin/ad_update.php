<?php
    include('config.php');
    if(isset($_POST['update'])){
        $eid=$_GET['editid'];
        $username=$_POST['username'];
        $email=$_POST['email'];

        $query=mysqli_query($conn,"update admin set username='$username' ,email='$email' where id='$eid'");

        if($query){
            echo "<script>alert('You have successfully update the data');</script>";
            echo "<script type='text/javascript'> document.location = 'settings.php';</script>";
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
    <title>Admin | Update</title>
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
                        <h3 class="text-center">Admin Update</h3>
                        <form class="requires-validation "action="" method="POST" novalidate>
                        <?php
                        $eid=$_GET['editid'];
                        $ret=mysqli_query($conn,"select username,email from admin where id= '$eid'");
                        while ($row=mysqli_fetch_array($ret)){
                        ?>
                            <div class="col-md-12">
                               <input class="form-control" type="text" name="username" value="<?php echo $row['username'];?>" required>
                               <div class="valid-feedback">Username field is valid!</div>
                               <div class="invalid-feedback">Username field is invalid!</div>
                            </div>
                            <div class="col-md-12">
                                <input class="form-control" type="email" name="email" value="<?php echo $row['email'];?>" required>
                                 <div class="valid-feedback">Email field is valid!</div>
                                 <div class="invalid-feedback">Email field is invalid!</div>
                            </div>
                            <?php
                        }?>
                            <div class="form-button mt-3 text-center">
                                <button id="fupdate" name="update" type="submit" class="btn btn-primary ">Update</button>
                                <button id="fcancel" name="cancel" type="button" class="btn btn-primary "> <a href="settings.php" style="text-decoration : none; color: white;">Cancel</a></button>                                                            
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