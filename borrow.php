<?php
include("connection.php");


$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
$query = "SELECT * FROM books WHERE book_id = $book_id";
$result = mysqli_query($conn, $query);
$book = mysqli_fetch_assoc($result);

if (!$book) {
    echo "Book not found.";
    exit;
}

$borrow_date = date("Y-m-d");
$return_date = date("Y-m-d", strtotime("+7 days"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Borrow Book</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(120deg, #a6c0fe 0%, #f68084 100%);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .borrow-container {
            background-color: white;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            max-width: 450px;
            width: 100%;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        p {
            font-size: 16px;
            margin: 10px 0;
            color: #555;
        }

        .borrow-date {
            color: #2c7a7b; 
            font-weight: 600;
        }

        .return-date {
            color: #c53030; 
            font-weight: 600;
        }

        label {
            display: block;
            margin-top: 20px;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            margin-top: 8px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus {
            border-color: #4f46e5;
            outline: none;
        }

        button {
            margin-top: 25px;
            width: 100%;
            padding: 12px;
            background-color: #4f46e5;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        button:hover {
            background-color: #4338ca;
            transform: scale(1.03);
            font-weight: bold;
            color: #fff;
        }
        #st{
            font-size: 1.2rem;
            font-weight: bold;
            text-align: center;
        }

     
/* List style reset for nav */
#navbar li {
  list-style: none;
  margin: 0 10px;
  font-family: Arial, sans-serif;
}

/* Style for user welcome message */
.user-welcome a {
  color: #1134fc;
  font-weight: bold;
  text-decoration: none;
  font-size: 15px;
  display: block;
  line-height: 1.2;
  padding: 6px 10px;
  border-radius: 8px;
  background-color: #f0f8ff;
  transition: background-color 0.3s ease;
}

.user-welcome a:hover {
  background-color: #dbeaff;
}

/* Style for login icon */
.login-icon a {
  color: #333;
  font-size: 20px;
  padding: 6px 10px;
  border-radius: 8px;
  background-color: #eee;
  transition: background-color 0.3s ease;
  display: inline-block;
}

.login-icon a:hover {
  background-color: #ccc;
}

.cancel-button {
    display: inline-block;
    text-align: center;
    margin-top: 15px;
    width: 100%;
    padding: 12px;
    background-color: #e53e3e; 
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    text-decoration: none;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.cancel-button:hover {
    background-color: #c53030;
    transform: scale(1.03);
    font-weight: bold;
}


    </style>
</head>
<body>
 


          


    <div class="borrow-container">
        <h2>Book Name: <?= htmlspecialchars($book['title']) ?></h2>
        <form method="post" action="process.php">
            <input type="hidden" name="book_id" value="<?= $book_id ?>">

            <p class="borrow-date"><strong>Borrow Date:</strong> <?= $borrow_date ?></p>
            <p class="return-date"><strong>Return Date:</strong> <?= $return_date ?></p>

            <input type="hidden" name="borrow_date" value="<?= $borrow_date ?>">
            <input type="hidden" name="return_date" value="<?= $return_date ?>">

            <label for="st_id" id="st">Student ID</label>
            <input type="text" id="st_id" name="st_id" required>

            <button type="submit" name="submit">Confirm Borrow</button>
            <br>
            <a class="cancel-button" href="shop.php">Cancel</a>

        </form>
    </div>
</body>
</html>
