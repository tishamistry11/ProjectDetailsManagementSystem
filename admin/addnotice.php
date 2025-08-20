<?php
include('config.php');
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notice | Add</title>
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
                        <h3 class="text-center">Add Notice</h3>
                        <form method="post" action="" class="requires-validation" novalidate>
                            <div class="col-md-12">
                               <input class="form-control" type="text" name="title" placeholder="Title of Notice" required >
                               <div class="valid-feedback">Title field is valid!</div>
                               <div class="invalid-feedback">Title field cannot be blank!</div>
                            </div>
                            <br>
                           <div class="col-md-12">
                              <!-- <input class="form-control" type="text" name="msg" placeholder="Message of Notice" required> -->
                              <textarea class="form-control" name="msg" id="" cols="30" rows="10" placeholder="Message of the Notice" required></textarea>
                               <div class="valid-feedback">Message field is valid!</div>
                               <div class="invalid-feedback">Message field cannot be blank!</div>
                            </div>
                            <div class="form-button mt-3 text-center">
                                <button id="addno" name="addno" type="submit" class="btn btn-primary " style="background-color: #6C757D;">Add Notice</button>
                                <button id="cancelno" name="cancelno" type="button" class="btn btn-primary " style="background-color: #6C757D;"><a href="notice.php" style="text-decoration:none;color:white;">Cancel</a></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</body>
<script src="js/script.js"></script>
<?php
	if(isset($_POST['addno']))
	{	
		$log = mysqli_query($conn,"insert into tblnotice (title,msg) values ('$_POST[title]','$_POST[msg]')");
		if($log)
        {
			echo '<script>alert("New Notice Added") </script>' ;
            echo '<script>window.location="notice.php";</script>';
											
		}
         else
        {
             echo '<script> alert("Notice can not added ") </script>';
        }
								
    }
?>
</html>