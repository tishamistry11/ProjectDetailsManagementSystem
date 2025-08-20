<?php  
session_start();  
if(!isset($_SESSION["user"]))
{
 header("location:login.php");
}
include ('config.php');
?>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Project Data</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="dashboard.php">Admin Panel</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i
                class="fas fa-bars"></i></button>
        <!-- Navbar Search-->
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group">
            <a class="navbar-brand" href="dashboard.php"> <?php echo $_SESSION["user"]; ?> </a>
            </div>
        </form>
        <!-- Navbar-->
        <!-- <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="ad_update.php">Settings</a></li>
                    <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                </ul>
            </li>
        </ul> -->
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Core</div>
                        <a class="nav-link" href="dashboard.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        <div class="sb-sidenav-menu-heading">Users</div>
                        <a class="nav-link" href="faculty.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-user"></i></div>
                            Faculty
                        </a>
                        <a class="nav-link" href="student.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-graduation-cap"></i></div>
                            Student
                        </a>
                        <div class="sb-sidenav-menu-heading">Addons</div>
                        <a class="nav-link" href="project.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-book"></i></div>
                            Project
                        </a>
                        <a class="nav-link" href="notice.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                            Notice
                        </a>
                        <div class="sb-sidenav-menu-heading">Activity</div>
                            <a class="nav-link" href="contact.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-address-book"></i></div>
                                Contact
                            </a>
                            <a class="nav-link" href="logout.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                                Log Out
                            </a>
                    </div>
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Project Information</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Project Information</li>
                    </ol>
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-table me-1"></i>
                            Project Data
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered" id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th>Group No</th>
                                        <th>Project Title</th>
                                        <th>Project Type</th>
                                        <th>Group Members</th>
                                        <th>Student's Name</th>
                                        <th>Email Address</th>
                                        <th>Contact No</th>
                                        <th>Guide Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?PHP
                                    $ret=mysqli_query($conn,"select * from tblproject");
                                    $cnt=1;
                                    $row=mysqli_num_rows($ret);
                                    if($row>0){
                                        while($row=mysqli_fetch_array($ret)){
                                            ?>
                                            <tr>
                                                <td><?php echo htmlentities($row['pid']);?></td>
                                                <td><?php echo $row['title'];?></td>
                                                <td><?php echo $row['type'];?></td>
                                                <td><?php echo $row['gmember'];?></td>
                                                <td><?php echo $row['mname1'];?> <br> <?php echo $row['mname2'];?> <br> <?php echo $row['mname3'];?> <br> <?php echo $row['mname4'];?></td>
                                                <td><?php echo $row['memail1'];?> <br> <?php echo $row['memail2'];?> <br> <?php echo $row['memail3'];?> <br> <?php echo $row['memail4'];?></td>
                                                <td><?php echo $row['mmob1'];?> <br> <?php echo $row['mmob2'];?> <br> <?php echo $row['mmob3'];?> <br> <?php echo $row['mmob4'];?></td>
                                                <td><?php echo $row['guide'];?></td>
                                                <td><a href="prj_edit.php?eid=<?php echo htmlentities($row['pid']);?>"><i class="fas fa-edit"></i></a></td>
                                            </tr>
                                            <?php
                                            $cnt = $cnt+1;
                                        }
                                    }else{
                                        ?>
                                        <tr>
                                            <th>No records Found</th>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.minjs"crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
</body>
</html>