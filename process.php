<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("connection.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_id = intval($_POST['book_id']);
    $st_id = mysqli_real_escape_string($conn, $_POST['st_id']);
    $borrow_date = $_POST['borrow_date'];
    $return_date = $_POST['return_date'];

    // Check if student exists
    $checkStudent = "SELECT * FROM student WHERE st_id = '$st_id'";
    $studentResult = mysqli_query($conn, $checkStudent);

    if (mysqli_num_rows($studentResult) == 0) {
        echo "<script>alert('Error: Student ID \"$st_id\" does not exist. Please check and try again.'); window.history.back();</script>";
        exit;
    }

    // Insert reservation
    $query = "INSERT INTO reservation (book_id, st_id, borrow_date, return_date, due_date, status)
              VALUES ('$book_id', '$st_id', '$borrow_date', '$return_date', '$return_date', 'borrowed')";

    // After successfully inserting reservation
if (mysqli_query($conn, $query)) {
    // Update available count
    $update = mysqli_query($conn, "UPDATE books SET available = available - 1 WHERE book_id = $book_id");
    
    if (!$update) {
        die("Failed to update available copies: " . mysqli_error($conn));
    }
    
    header("Location: msg.php?book_id=$book_id");
    exit;
} else {
    die("Reservation insert failed: " . mysqli_error($conn));
}

} else {
    echo "Invalid request method.";
}
?>
