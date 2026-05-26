<?php
include_once("../connection.php");
?>
<!DOCTYPE html>
<html lang="en">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<head>
    <meta charset="UTF-8">
    <title>Delete Admin</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <style>
        body {
    font-family: 'Poppins', sans-serif;
    background-color: #f5f7fb;
    margin: 0;
    padding: 0;
}

.delete-container {
    max-width: 700px;
    margin: 120px auto;
    background: #fff;
    padding: 50px;
    border-radius: 15px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    text-align: center;
}

.delete-container h2 {
    color: #e11d48;
    font-size: 30px;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
}

.delete-container h2 i {
    font-size: 24px;
}

.detail-block {
    text-align: justify;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 35px 35px;
    margin-bottom: 30px;
    background-color: #f9fafb;
    font-size: 20px;
    font-family: "Open Sans", sans-serif;
    font-weight: bold;
    line-height: 1.5;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    margin: 20px 0;
    font-size: 18px;
    color: #374151;
    gap: 40px;
}

.detail-row strong {
    color: #2b3674;
    min-width: 150px;
    display: inline-block;
}

form {
    margin-top: 20px;
}

#ok {
    background-color: #4f46e5;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

#ok:hover {
    background-color: #4338ca;
}

    </style>
</head>
<body>

<?php
if (isset($_GET['del'])) {

    $id = (int) $_GET['del']; 

    $sql = "SELECT * FROM student WHERE st_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Delete the record
        $stmt = $conn->prepare("DELETE FROM student WHERE st_id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo "<div class='delete-container'>";
            echo "<h2><i class='fas fa-user-times'></i> Student Deleted</h2>";

            echo "<div class='detail-block'>";
            echo "<div class='detail-row'><strong>Name:</strong> <span>" . htmlspecialchars($row['name']) . "</span></div>";
            echo "<div class='detail-row'><strong>Index Number:</strong> <span>" . htmlspecialchars($row['index_num']) . "</span></div>";
            echo "<div class='detail-row'><strong>Class:</strong> <span>" . htmlspecialchars($row['class']) . "</span></div>";
            echo "<div class='detail-row'><strong>Email:</strong> <span>" . htmlspecialchars($row['email']) . "</span></div>";
            echo "<div class='detail-row'><strong>Phone:</strong> <span>" . htmlspecialchars($row['phnum']) . "</span></div>";
            echo "</div>";

            echo "<form action='table.php' method='get'>";
            echo "<input type='submit' value='OK' id='ok'>";
            echo "</form>";
            echo "</div>";
        } else {
            echo "<p style='color:red;text-align:center;'>Error deleting: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color:red;text-align:center;'>No record found with ID " . htmlspecialchars($id) . "</p>";
    }

    $stmt->close();
    mysqli_close($conn);
}
?>


</body>
</html>
