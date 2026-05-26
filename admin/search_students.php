<?php
include_once("../admin/header.php");
include_once("../connection.php");

// Get search query safely
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($search == '') {
    $error = "Please enter a search term.";
} else {
    // Use prepared statements to avoid SQL injection
    $sql = "SELECT s.st_id, s.name, s.index_num, s.class, s.email, s.phnum,
                    r.id as reservation_id, r.borrow_date, r.due_date, r.return_date, r.status, r.fine_amount,
                    b.book_id, b.title, b.author
            FROM student s
            LEFT JOIN reservation r ON s.st_id = r.st_id
            LEFT JOIN books b ON r.book_id = b.book_id
            WHERE s.name LIKE ? OR s.index_num LIKE ? 
            ORDER BY s.name, r.borrow_date DESC";

    $stmt = $conn->prepare($sql);
    $like_search = "%".$search."%";
    $stmt->bind_param("ss", $like_search, $like_search);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $error = "No students found matching '" . htmlspecialchars($search) . "'.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Search Results</title>
    <link rel="stylesheet" href="../css/contact.css" />
    <link rel="stylesheet" href="../css/dashboard.css" />
    <link rel="stylesheet" href="style.css" /> <style>
        /* Add a modern font and clean background */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
        }

        /* Container to center and constrain content */
        .results-container {
            margin: 150px auto;
            width: 90%;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Styling for the main heading */
        .results-container h2 {
            text-align: center;
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        /* Styling for student information sections */
        .student-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            background-color: #fafafa;
        }

        .student-card h3 {
            color: #004896ff;
            margin-top: 15px;
            margin-bottom: 10px;
            font-family: 'Times New Roman', Times, serif;
            font-size: 2rem;
            text-align: center;
        }

        .student-details p{
            font-size: 1.2rem;
            color: #555;
            line-height: 2;
            margin-bottom: 15px;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }

        /* Styling for the borrowing records table */
        .borrow-table {
             border-collapse: separate;
             width: 85%;
             margin: 70px auto;
             box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
             border: double 2px #333;
             border-spacing: 5px;
        }

        .borrow-table th{
            text-transform: none;
            padding: 10px;
            border: double 2px #333;
            background-color: #bae8ebf3;
            font-weight: bold;
            text-align: center;
  

        }
        
        .borrow-table td {
            padding: 12px;
    border: double 2px #333;
    text-align: center;
    font-family: 'roboto' , sans-serif;
    
    font-size: 1.2rem;
        }

        .borrow-table th {
            background-color: #0028adff;
            color: #ffffffff;
            font-weight: bold;
            line-height: 1.5;
            
        }

        .borrow-table tbody tr:nth-child(even) {
            background-color: #a9eacd78;
        }

        .borrow-table tbody tr:hover {
            background-color: #f1f1f1;
        }

        /* Styling for no records message */
        .no-records {
            text-align: center;
            padding: 15px;
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
            border-radius: 4px;
        }

        /* Styling for the error message */
        .error-message {
            color: red;
            font-weight: bold;
            text-align: center;
            padding: 15px;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
        }


         .back-arrow {
   position: fixed;
   top: 100px;
    right: 100px;
    width: 45px;
    height: 45px;
    background-color: #4f46e5;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    text-align: center;
    justify-content: center;
    line-height: 45px;
    font-size: 18px;
    text-decoration: none;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.back-arrow:hover {
    background-color: #4338ca;
    transform: scale(1.1);
}
    </style>
</head>
<body>
     <a href="order.php" class="back-arrow" title="Back">
    <i class="fas fa-arrow-left"></i>
</a>
    <div class="results-container">
        <?php
        if (isset($error)) {
            echo "<p class='error-message'>" . $error . "</p>";
        } else {
            echo "<h2> </h2>";

            $current_student = null;
            $has_borrowing_records = false;

            while ($row = $result->fetch_assoc()) {
                if ($current_student !== $row['st_id']) {
                    // Close the previous student's section if it existed
                    if ($current_student !== null) {
                        if (!$has_borrowing_records) {
                             echo "<tr><td colspan='7'><div class='no-records'>No borrowing records.</div></td></tr>";
                        }
                        echo "</tbody></table></div>";
                    }

                    // Start a new student section
                    $current_student = $row['st_id'];
                    $has_borrowing_records = ($row['reservation_id'] !== null);

                    echo "<div class='student-card'>";
                    echo "<h3>" . htmlspecialchars($row['name']) . " <small>(ID: " . $row['st_id'] . ")</small></h3>";
                    echo "<div class='student-details'>";
                    echo "<p><strong>Index:</strong> " . htmlspecialchars($row['index_num']) . "</p>";
                    echo "<p><strong>Class:</strong> " . htmlspecialchars($row['class']) . "</p>";
                    echo "<p><strong>Email:</strong> " . htmlspecialchars($row['email']) . "</p>";
                    echo "<p><strong>Phone:</strong> " . htmlspecialchars($row['phnum']) . "</p>";
                    echo "</div>";

                    echo "<div class='table-container'>";
                    echo "<table class='borrow-table'>";
                    echo "<thead>";
                    echo "<tr>";
                    echo "<th>Book Title</th>";
                    echo "<th>Author</th>";
                    echo "<th>Borrow Date</th>";
                    echo "<th>Due Date</th>";
                    echo "<th>Return Date</th>";
                    echo "<th>Status</th>";
                    echo "<th>Fine Amount</th>";
                    echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                }
                
                // Display borrowing records
                if ($row['reservation_id'] !== null) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['author']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['borrow_date']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['due_date']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['return_date']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                    echo "<td>" . htmlspecialchars(number_format($row['fine_amount'], 2)) . "</td>";
                    echo "</tr>";
                }
            }

            // Close the final student's section
            if ($current_student !== null) {
                if (!$has_borrowing_records) {
                     echo "<tr><td colspan='7'><div class='no-records'>No borrowing records.</div></td></tr>";
                }
                echo "</tbody></table></div>";
            }

            $stmt->close();
            $conn->close();
        }
        ?>
    </div>
</body>
</html>