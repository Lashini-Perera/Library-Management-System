<?php


include_once("../connection.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Success</title>
 
    <style>
        body {
            background-color: #f4f7f9; 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .success-box {
            background-color: #ffffff; 
            padding: 50px 60px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1); 
            max-width: 500px;
        }
        
        .success-box .icon {
            color: #28a745;
            font-size: 60px;
            margin-bottom: 20px;
        }

        .success-box h2 {
            font-size: 28px;
            color: #333;
            margin: 0 0 10px 0;
        }

        .success-box p {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
        }

        .success-box a {
            display: inline-block;
            margin: 0 10px;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .view-books-btn {
            background-color: #569eebff;
            color: #ffffff;
            font-size: 18px;
        }

        .view-books-btn:hover {
            background-color: #006bddff;
            transform: translateY(-3px);
        }
        
        .add-another-book-btn {
            background-color: #a728a1ff;
            color: #ffffff;
             font-size: 18px;
        }

        .add-another-book-btn:hover {
            background-color: #ec69d7ff;
            transform: translateY(-3px);
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="success-box">
        <div class="icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h2>Success!</h2>
        <p>The book was successfully added to your library system.</p>

        <a class="view-books-btn" href="book_list.php">View All Books</a>
        <a class="add-another-book-btn" href="products.php">Add Another Book</a>
    </div>
</body>
</html>