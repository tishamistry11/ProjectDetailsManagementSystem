<?php
include ('config.php');
?>
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Admin Data</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="bg-dark">
<div class="container-fluid px-4">
<h1 class="mt-4 text-white">Admin Information</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active text-white"><a href="settings.php"> Admin Information</a></li>
                    </ol>
<div class="card mt-4 mb-4">
<div class="card-header">
    <i class="fas fa-table me-1"></i>
       Admin Information
    </div>
<div class="card-body">
<table cellpadding="1px" cellspacing="2px" border="1" class="display table table-bordered" id="hidden-table-info">
    <tbody>
        <?php 
        $vid=$_GET['viewid'];
        $ret=mysqli_query($conn,"select username,email from admin where id=$vid");
        $cnt=1;
        while($row=mysqli_fetch_array($ret)){
        ?>
        <tr>
            <th>Name</th>
            <td><?php echo $row['username'];?></td>
        </tr>
        <tr>
            <th>E-Mail</th>
            <td><?php echo $row['email'];?></td>
        </tr>
        <?php
        $cnt=$cnt+1;
        }?>
    </tbody>
</table>
    </div>
    </div>
    </div>
</body>