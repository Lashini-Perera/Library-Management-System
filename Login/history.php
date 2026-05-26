<?php
session_start();
include_once("../connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$st_id = $_SESSION['user_id'];

$query = "
    SELECT r.*, b.image
    FROM reservation r
    JOIN books b ON r.book_id = b.book_id
    WHERE r.st_id = ?
";

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->bind_param("i", $st_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Borrow History</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
        background: linear-gradient(to right, #f0f4f8, #d9e2ec);
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 30px 40px;
        background-color: #ffffff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .header img {
        height: 60px;
    }

    .top-back-link {
        font-size: 16px;
        text-decoration: none;
        color: #007bff;
        background-color: #eaf1ff;
        padding: 8px 16px;
        border-radius: 10px;
        transition: background-color 0.3s ease;
    }

    .top-back-link i {
        margin-right: 6px;
    }

    .top-back-link:hover {
        background-color: #cfe0ff;
    }

    .container {
        max-width: 1000px;
        margin: 40px auto 60px auto;
        background: #fff;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        transform: translateX(40px);
    }

    h2 {
        text-align: center;
        color: #1e3a8a;
        margin-bottom: 30px;
    }

    table {
        border-collapse: collapse;
        width: 100%;
        overflow: hidden;
        border-radius: 12px;
    }

    thead {
        background-color: #007bff;
        color: white;
    }

    th, td {
        padding: 12px 15px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    tbody tr:hover {
        background-color: #f1f1f1;
    }

    .returned-on-time {
        color: green;
        font-weight: bold;
    }

    .returned-late {
        color: red;
        font-weight: bold;
    }

    .no-data {
        text-align: center;
        font-style: italic;
        color: #555;
        padding: 20px;
    }

    img {
        border-radius: 6px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
</style>
</head>
<body>

<div class="header">
    <img src="../image/281.png" alt="School Logo">
    <a class="top-back-link" href="profile.php"><i class="fas fa-arrow-left"></i> Back to Profile</a>
</div>

<div class="container">
    <h2><i class="fas fa-book-reader"></i> Borrow History</h2>

    <?php if ($result->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Book ID</th>
                <th>Book Image</th>
                <th>Borrowed On</th>
                <th>Due Date</th>
                <th>Returned On</th>
                <th>Status</th>
                <th>Fine (Rs.)</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <?php
                $returnDate = $row['return_date'];
                $dueDate = $row['due_date'];
                $isLate = $returnDate && $returnDate > $dueDate;
            ?>
            <tr>
                <td><?= htmlspecialchars($row['book_id']) ?></td>
                <td data-label="Book Image">
                    <?php if (!empty($row['image'])): ?>
                        <img src="../image/<?= htmlspecialchars($row['image']) ?>" width="60" alt="Book Image">
                    <?php else: ?>
                        No Image
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['borrow_date']) ?></td>
                <td><?= htmlspecialchars($row['due_date']) ?></td>
                <td class="<?= $returnDate ? ($isLate ? 'returned-late' : 'returned-on-time') : '' ?>">
                    <?= $returnDate ? htmlspecialchars($returnDate) : '-' ?>
                </td>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= number_format((float)$row['fine_amount'], 2) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p class="no-data">No borrow history found.</p>
    <?php endif; ?>
</div>

</body>
</html>
