<?php
include_once("../admin/header.php");
include_once("../connection.php");

// Success/Error message from deletion
$message = "";
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') {
        $message = "<p style='text-align:center; color:green; font-weight:bold;'>Book deleted successfully.</p>";
    } elseif ($_GET['msg'] === 'error') {
        $message = "<p style='text-align:center; color:red; font-weight:bold;'>Failed to delete the book.</p>";
    }
}

$result = mysqli_query($conn, "SELECT * FROM books");
?>
<link rel="stylesheet" href="../css/contact.css">
<link rel="stylesheet" href="../css/dashboard.css">
<style>
   body {
    background: #f1f4f8;
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
}

.list h2 {
    margin-top: 140px;
    margin-bottom: 20px;
    text-align: center;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: navy;
    font-size: 3rem;
}

a.add-book {
    display: inline-block;
    margin-bottom: 20px;
    padding: 10px 18px;
    background-color: #28a745; 
    color: white;
    font-weight: 600;
    border-radius: 6px;
    text-decoration: none;
    transition: background-color 0.3s ease;
}

a.add-book:hover {
    background-color: #218838;
}

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px; 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 20px;
}

thead th {
    background-color: #343a40; 
    color: white;
    font-weight: 600;
    padding: 12px 20px;
    text-align: left;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
}

tbody tr {
    background-color: white;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    border-radius: 8px;
    transition: transform 0.2s ease;
}

tbody tr:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

tbody td {
    padding: 14px 20px;
    border-bottom: none;
    border-right: 1px solid #ccc;
    vertical-align: middle;
   
    font-size: 19px;
    font-family:"Poppins", sans-serif;
}

tbody td img {
    border-radius: 6px;
    object-fit: cover;
}

tbody td a {
    color: #000000ff;
    font-weight: 600;
    text-decoration: none;
    margin-right: 10px;
}

tbody td a:hover {
    text-decoration: underline;
}
/* Style for Edit column */

table tr td:nth-child(8){
    background-color: #0cfc44ff;
    color: #155724;
    font-weight: bold;
}


table tr td:nth-child(9){
    background-color: #ffafb5ff;
    color: #721c24;
    font-weight: bold;
}



/* Responsive */
@media (max-width: 768px) {
    table, thead, tbody, th, td, tr {
        display: block;
    }

    thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
    }

    tbody tr {
        margin-bottom: 15px;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        background-color: white;
        padding: 15px;
        transform: none !important;
    }

    tbody td {
        border: none;
        padding: 10px 10px 10px 50%;
        position: relative;
        text-align: left;
        font-size: 14px;
    }

    tbody td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        font-weight: 700;
        color: #555;
        white-space: nowrap;
    }
}


.adbtn {
    text-align: left;
    margin: 20px;
}

.cute-btn {
    display: inline-block;
    background-color: #4f46e5; 
    color: white;
    padding: 12px 24px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: bold;
    text-decoration: none;
    transition: background-color 0.3s ease, transform 0.2s ease;
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
}

.cute-btn:hover {
    background-color: #6366f1;
    transform: translateY(-2px);
}

.cute-btn:active {
    transform: scale(0.98);
}


    </style>
    <div class="list">
    <h2>Book List.</h2>
</div>

<div class="adbtn">
    <a href="products.php" class="cute-btn">Add Books</a>
    
</div>

<!-- Show messages -->
<?= $message ?>

<table>
    <thead>
        <tr>
            <th>Image</th>
            <th>Book ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Total</th>
            <th>Available</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td data-label="Image">
                <?php if (!empty($row['image'])): ?>
                    <img src="../image/<?= htmlspecialchars($row['image']) ?>" width="60" alt="Book Image">
                <?php else: ?>
                    No Image
                <?php endif; ?>
            </td>
            <td data-label="Book ID"><?= htmlspecialchars($row['book_id']) ?></td>
            <td data-label="Title"><?= htmlspecialchars($row['title']) ?></td>
            <td data-label="Author"><?= htmlspecialchars($row['author']) ?></td>
            <td data-label="Category"><?= htmlspecialchars($row['section']) ?></td>
            <td data-label="Total"><?= htmlspecialchars($row['total_copies']) ?></td>
            <td data-label="Available"><?= htmlspecialchars($row['available']) ?></td>
            <td data-label="Edit">
                <a href="edit_book.php?id=<?= $row['book_id'] ?>">Edit</a>
            </td>
            <td data-label="Delete">
                <a href="delete.php?id=<?= $row['book_id'] ?>" onclick="return confirm('Are you sure you want to delete this book?');">Delete</a>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>