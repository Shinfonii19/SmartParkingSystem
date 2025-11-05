               
               
               <?php
                 include "dbconn.php";

                 $pay = $_POST['pay'];
                 $id= $_POST['id'];
                 $aydi= $_POST['aydi'];

                 $sql = "INSERT INTO transac (op_ID, r_ID, payment) VALUES ('$aydi', '$id', $pay)";
                 $result = $conn->query($sql);

                 if ($result==TRUE) {
                     header("Location: a-transact-updatestat.php?id=$id");
                     exit;
                  } else {
                 echo "No results found";
                 }

               ?>