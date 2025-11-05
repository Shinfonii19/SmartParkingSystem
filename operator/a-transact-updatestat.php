<?php
 include "dbconn.php";

 $id=$_GET['id'];


  $sql = "UPDATE precord SET status= 'OUT' WHERE r_ID = '$id' ";
   $result = mysqli_query($conn, $sql);

  if ($result) {
    header("Location: a-transact-payment.php?id=$id ");
  } else {
    echo "Failed: " . mysqli_error($conn);
  
}
?>