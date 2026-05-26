<?php
include("../connection.php");

if (isset($_POST['return'])) {
    $reservation_id = $_POST['id'];
    $book_id = $_POST['book_id']; //  update available copies

    // Get due date from reservation
    $query = "SELECT due_date FROM reservation WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $reservation_id);
    $stmt->execute();
    $stmt->bind_result($due_date);
    $stmt->fetch();
    $stmt->close();

    $return_date = date('Y-m-d');
    $due = new DateTime($due_date);
    $return = new DateTime($return_date);

    // Calculate fine
    $fine = 0;
    if ($return > $due) {
        $diff = $due->diff($return);
        $daysLate = $diff->days;
        $fine = $daysLate * 10; // LKR 10 per day
    }

    // Update reservation table
    $update = "UPDATE reservation 
               SET status = 'returned', return_date = ?, fine_amount = ?
               WHERE id = ?";
    $stmt = $conn->prepare($update);
    $stmt->bind_param("sdi", $return_date, $fine, $reservation_id);
    $success1 = $stmt->execute();
    $stmt->close();

    // Update books table: increase available count
    $updateBook = "UPDATE books SET available = available + 1 WHERE book_id = ?";
    $stmt2 = $conn->prepare($updateBook);
    $stmt2->bind_param("i", $book_id);
    $success2 = $stmt2->execute();
    $stmt2->close();

    if ($success1 && $success2) {
        header("Location: order.php?success=1");
        exit();
    } else {
        echo "Error updating reservation or book availability.";
    }
}
?>
