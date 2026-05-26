<?php
include_once("../admin/header.php");
include_once("../connection.php");
$id = $_GET['id'];
$book = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM books WHERE book_id=$id"));

$message = ""; // For success/error messages

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $section = $_POST['section'];
    $total = $_POST['total_copies'];
    $available = $_POST['available'];

    // If new image uploaded
    if ($_FILES['image']['name']) {
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "../image/" . $image);
    } else {
        $image = $book['image'];
    }

    $sql = "UPDATE books SET 
            title='$title', author='$author', section='$section',
            total_copies=$total, available=$available,
            image='$image'
            WHERE book_id=$id";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='success-msg'> Book updated successfully!</div>";
        //  redirect after a short delay
        echo "<meta http-equiv='refresh' content='2;url=book_list.php'>";
    } else {
        $message = "<div class='error-msg'>❌ Error: " . mysqli_error($conn) . "</div>";
    }
}
?>
<link rel="stylesheet" href="../css/contact.css">
<link rel="stylesheet" href="../css/dashboard.css">
<style>
body {
    background: linear-gradient(to bottom, #e3f2fd, #ffffff);
    font-family: 'Segoe UI', sans-serif;
    padding: 0;
    margin: 0;
}

.he h2 {
    text-align: center;
    margin-top: 150px;
    font-size: 40px;
    font-family: 'Times New Roman', Times, serif;
    color: #0d47a1;
}

.edit-book-form {
    max-width: 500px;
    margin: 40px auto;
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 12px rgba(0,0,0,0.1);
}

.edit-book-form label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
    color: #333;
}

.edit-book-form input[type="text"],
.edit-book-form input[type="number"],
.edit-book-form input[type="file"] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

.edit-book-form img {
    margin-top: 15px;
    display: block;
    border-radius: 6px;
}

.submit-btn {
    margin-top: 20px;
    padding: 10px 20px;
    background-color: #1976d2;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    width: 100%;
    font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    font-size: 18px;
    transition: background 0.3s;
}

.submit-btn:hover {
    background-color: #04db33ff;
}

.back-arrow {
    position: fixed;
    margin-bottom: 500px;
    right: 50px;
    width: 45px;
    height: 45px;
    background-color: #4f46e5;
    color: white;
    border-radius: 50%;
    display: flex;              /* flexbox */
    align-items: center;        /* vertical center */
    justify-content: center;    /* horizontal center */
    font-size: 18px;
    text-decoration: none;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.back-arrow:hover {
    background-color: #4338ca;
    transform: scale(1.1);
}

/* Success and Error messages */
.success-msg, .error-msg {
    max-width: 500px;
    margin: 20px auto;
    padding: 12px;
    border-radius: 6px;
    font-size: 18px;
    text-align: center;
    font-weight: bold;
    font-family: 'Times New Roman', Times, serif;
}
.success-msg {
    background-color: #ffffffff;
    color: #155724;
}
.error-msg {
    background-color: #f8d7da;
    color: #721c24;
}
</style>

<div class="he">
<h2>Edit Book</h2>
</div>

<?php if (!empty($message)) echo $message; ?>

<a href="book_list.php" class="back-arrow" title="Back">
    <i class="fas fa-arrow-left"></i>
</a>

<form method="POST" enctype="multipart/form-data" class="edit-book-form">
    <label>Title:</label>
    <input type="text" name="title" value="<?= $book['title'] ?>" required>

    <label>Author:</label>
    <input type="text" name="author" value="<?= $book['author'] ?>" required>

    <label>Category:</label>
    <input type="text" name="section" value="<?= $book['section'] ?>" required>

    <label>Total Copies:</label>
    <input type="number" name="total_copies" value="<?= $book['total_copies'] ?>" required>

    <label>Available Copies:</label>
    <input type="number" name="available" value="<?= $book['available'] ?>" required>

    <label>Book Image:</label>
    <input type="file" name="image" accept="image/*">

    <?php if ($book['image']) { ?>
        <img src="../image/<?= $book['image'] ?>" width="100">
    <?php } ?>

    <input type="submit" value="Update Book" class="submit-btn">
</form>
