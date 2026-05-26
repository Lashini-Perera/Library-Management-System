<?php
include("connection.php");
session_start();

$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
$book_title = "your book";

if ($book_id > 0) {
    $query = "SELECT title FROM books WHERE book_id = $book_id LIMIT 1";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $book_title = htmlspecialchars($row['title']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Success</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Background gradient */
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }

        /* Center container in case JS disabled */
        .no-js-message {
            background: rgba(255, 255, 255, 0.15);
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.3);
            max-width: 400px;
            text-align: center;
        }

        .no-js-message h1 {
            font-size: 2rem;
            margin-bottom: 15px;
            color: #fff;
        }

        .no-js-message p {
            font-size: 1.1rem;
        }

        /* Button fallback style */
        .no-js-message a {
            margin-top: 20px;
            display: inline-block;
            padding: 12px 25px;
            background-color: #4f46e5;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .no-js-message a:hover {
            background-color: #4338ca;
        }
        .swal2-popup {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
    font-size: 1.1rem !important;
    color: #333 !important;
    border-radius: 15px !important;
    padding: 30px !important;
}

.swal2-title {
    font-weight: 700 !important;
    font-size: 1.8rem !important;
    color: #4f46e5 !important;
}

.swal2-html-container {
    margin-top: 10px !important;
    color: #555 !important;
    font-size: 1.1rem !important;
}

    </style>
</head>
<body>
    <noscript>
        <div class="no-js-message">
            <h1>Success!</h1>
            <p>You have successfully reserved: <strong><?= $book_title ?></strong>.</p>
            <a href="shop.php?id=<?= $book_id ?>">Go to Shop</a>
        </div>
    </noscript>

    <script>
       Swal.fire({
  icon: 'success',
  title: '<span style="color:#4f46e5; font-weight:700;">Book Reserved!</span>',
  html: '<p style="font-size:1.1rem; color:#333;">You have successfully reserved: <strong style="color:#2c7a7b; text-transform: capitalize;"><?= $book_title ?></strong></p>',
  confirmButtonColor: '#4f46e5',
  allowOutsideClick: false,
  backdrop: `
    rgba(0,0,0,0.6)
    url('https://media.giphy.com/media/111ebonMs90YLu/giphy.gif')
    center
    no-repeat
  `
}).then(() => {
  window.location.href = 'shop.php?id=<?= $book_id ?>';
});

    </script>
</body>
</html>
