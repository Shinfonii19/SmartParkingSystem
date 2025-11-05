<?php
          // Database connection parameters
          $servername = "localhost";
          $username = "root";
          $password = "";
          $dbname = "parktb"; // Replace with your database name

          try {
              // Create a new PDO instance
              $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
              // Set the PDO error mode to exception
              $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

              // SQL query
              $sql = "SELECT user_ID, user_EID, user_name, user_role, user_time FROM usertb WHERE user_status = 'Pending'";
              // Prepare the statement
              $stmt = $conn->prepare($sql);
              // Execute the statement
              $stmt->execute();

              // Check if there are results
              if ($stmt->rowCount() > 0) {
                  // Output data of each row
                  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                      echo "<tr>
                              <td>" . htmlspecialchars($row["user_ID"]) . "</td>
                              <td>" . htmlspecialchars($row["user_EID"]) . "</td>
                              <td>" . htmlspecialchars($row["user_name"]) . "</td>
                              <td>" . htmlspecialchars($row["user_role"]) . "</td>
                              <td>" . htmlspecialchars($row["user_time"]) . "</td>
                              <td class='action-icons'>
                                <i class='fas fa-check' onclick='approveUser(" . htmlspecialchars($row["user_ID"]) . ")'></i>
                                <i class='fas fa-times' onclick='rejectUser(" . htmlspecialchars($row["user_ID"]) . ")'></i>
                              </td>
                            </tr>";
                  }
              } else {
                  echo "<tr><td colspan='5'>No results found</td></tr>";
              }
          } catch(PDOException $e) {
              echo "Error: " . $e->getMessage();
          }

          // Close the connection
          $conn = null;
        ?>