<?php
include("connection.php");
session_start();

$book_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = "SELECT * FROM books WHERE book_id = $book_id";
$result = mysqli_query($conn, $query);
$book = mysqli_fetch_assoc($result);

if (!$book) {
    echo "Book not found.";
    exit;
}

// Calculate available copies
$res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM reservation WHERE book_id = $book_id AND status = 'borrowed'");
$row = mysqli_fetch_assoc($res);
$available = $book['total_copies'] - $row['total'];
?>

<!DOCTYPE html>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<a href="javascript:history.back()" class="back-arrow"><i class="fas fa-arrow-left"></i></a>

<html>
<head>
    <title>Book Details</title>
    <style>
        .container {
            display: flex;
            gap: 20px;
            max-width: 900px;
            margin: 90px auto;
            font-family: Arial, sans-serif;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .image-box {
            flex: 1;
            max-width: 250px;
        }
        .image-box img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }
        .details {
            flex: 2;
            text-align: center;
        }
        .details h2 {
            margin-top: 0;
            font-size: 30px;
            color: #ff2600ff;
        }
        button {
            padding: 10px 15px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }
        button:hover {
            background-color: #0056b3;
        }
        p {
            line-height: 1.5;
        }
        .not-available {
            color: red;
            font-weight: bold;
        }
          .back-arrow {
    position: fixed;
    top: 120px;
    right: 50px;
    width: 45px;
    height: 45px;
    background-color: #003dadff;
    color: white;
    border-radius: 50%;
    text-decoration: none;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease, transform 0.2s ease;
    
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}


.back-arrow:hover {
    background-color: #4338ca;
    transform: scale(1.1);
    color: whitesmoke;
}

.header-bar {
    display: flex;
    justify-content: space-between; /* This is causing the title to be pushed to the side */
    align-items: center;
    background: linear-gradient(90deg, #4A00E0, #8E2DE2);
    color: white;
    padding: 15px 30px;
    font-size: 20px;
    border-bottom: 4px solid #ddd;
    font-family: 'Segoe UI', sans-serif;
}

.page-title {
 
    flex-grow: 1; 
    text-align: center;
    font-weight: bold;
    font-size: 45px;
    text-shadow: 1px 1px 2px #00000044;
}

.header-bar a {
    color: white;
    text-decoration: none;
    font-size: 22px;
    transition: transform 0.2s ease, color 0.3s ease;
}

.header-bar a:hover {
    transform: scale(1.2);
    color: #d1d5db;
}




    </style>
</head>
<body>
    <!-- Header Section -->
<div class="header-bar">
    <a href="Login/profile.php" title="Profile"><i class="fas fa-user"></i></a>
    <span class="page-title">Book Details</span>
   
</div>

    <a href="shop.php" class="back-arrow" title="Back">
    <i class="fas fa-arrow-left"></i>
</a>
    <div class="container">
        <div class="image-box">
            <?php
            $imageFile = htmlspecialchars($book['image']);
            $imagePath = "image/" . $imageFile;
            if (!empty($book['image']) && file_exists($imagePath)): ?>
                <img src="<?= $imagePath ?>" alt="Cover image of <?= htmlspecialchars($book['title']) ?>">
            <?php else: ?>
                <img src="image/default-book.png" alt="No image available">
            <?php endif; ?>
        </div>

        <div class="details">
            <h2><?= htmlspecialchars($book['title']) ?></h2>
            <p><strong>Author:</strong> <?= htmlspecialchars($book['author']) ?></p>
            <p><strong>Section:</strong> <?= htmlspecialchars($book['section']) ?></p>
            <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($book['discrip'])) ?></p>
            <p><strong>Available Copies:</strong> <?= $available ?></p>

            <?php if ($available > 0): ?>
                <form method="get" action="borrow.php">
                    <input type="hidden" name="book_id" value="<?= $book_id ?>">
                    <button type="submit">Borrow</button>
                </form>
            <?php else: ?>
                <p class="not-available">Not available now</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
