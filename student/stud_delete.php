<?php
include ('config.php');
if(isset($_GET['did']))
{
$rid=intval($_GET['did']);
$sql=mysqli_query($conn,"delete from student where sid=$rid");
echo "<script>alert('data deleted');</script>";
echo "<script> window.location.href ='../admin/student.php'</script>";
}
?>