<?php
include_once("../connection.php");

$msg = "";
$book = null;

// Get book details when ID is provided
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("SELECT * FROM books WHERE book_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $book = $result->fetch_assoc();
    } else {
        $msg = "Book not found or already deleted.";
    }
}

// Handle deletion after confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $id = intval($_POST['book_id']);

    // Check if book has related reservations
    $check = $conn->prepare("SELECT COUNT(*) FROM reservation WHERE book_id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->bind_result($count);
    $check->fetch();
    $check->close();

    if ($count > 0) {
        $msg = "Cannot delete. This book has existing reservations.";
    } else {
        // Proceed to delete
        $stmt = $conn->prepare("DELETE FROM books WHERE book_id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            header("Location: book_list.php?msg=deleted");
            exit();
        } else {
            $msg = "Failed to delete the book. Error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Book</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background-color: #f4f4f4;
        }

        .delete-box {
            background: white;
            border: 1px solid #ddd;
            padding: 20px;
            max-width: 500px;
            margin: 80px auto;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #ccc;
        }

        .delete-box h2 {
            color: #e60000;
            text-align: center;
        }

        .btns {
            margin-top: 20px;
        }

        .btns button, .btns a {
            padding: 10px 20px;
            margin-right: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-delete {
            background-color: #e60000;
            color: white;
        }

        .back-button {
    text-align: center;
    margin-top: 70px;
}

.btn-back {
    background-color: green;
    color: #fff;
    padding: 12px 25px;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    font-size: 16px;
    font-weight: bold;
    box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.btn-back:hover {
    background-color: #333;
    transform: scale(1.05);
}

    </style>
</head>
<body>

<div class="delete-box">
    <?php if ($msg): ?>
        <h2><?= $msg ?></h2>
        <div class="back-button">
    <a href="book_list.php" class="btn-back"> Back</a>
</div>

    <?php elseif ($book): ?>
        <h2>Confirm Delete</h2>
        <p><strong>Title:</strong> <?= htmlspecialchars($book['title']) ?></p>
        <p><strong>Author:</strong> <?= htmlspecialchars($book['author']) ?></p>
        <p><strong>Section:</strong> <?= htmlspecialchars($book['section']) ?></p>
        <p><strong>Image:</strong><br>
            <?php if ($book['image']) : ?>
                <img src="../image/<?= htmlspecialchars($book['image']) ?>" width="120">
            <?php else : ?>
                No Image
            <?php endif; ?>
        </p>
        <form method="POST">
            <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
            <div class="btns">
                <button type="submit" name="confirm_delete" class="btn-delete">Yes, Delete</button>
                <a href="book_list.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    <?php endif; ?>
</div>

</body>
</html>
