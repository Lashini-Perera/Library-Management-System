<?php
include_once("../admin/header.php");
include_once("../connection.php");

// Function to safely get query result or default value
function get_single_value($conn, $query, $column, $default = 0) {
    $result = mysqli_query($conn, $query);
    if ($result && $row = mysqli_fetch_assoc($result)) {
        return $row[$column] ?? $default;
    }
    return $default;
}

// 1. Total Books
$total_books = get_single_value($conn, "SELECT SUM(total_copies) AS total_books FROM books", 'total_books');

// 2. Borrowed Books
$borrowed_books = get_single_value($conn, "SELECT COUNT(*) AS borrowed_books FROM reservation WHERE status = 'borrowed'", 'borrowed_books');

// 3. Available Books
$available_books = get_single_value($conn, "SELECT SUM(available) AS available_books FROM books", 'available_books');

// 4. Total Students
$total_students = get_single_value($conn, "SELECT COUNT(*) AS total_students FROM student", 'total_students');

// 5. Total Fines
$total_fines = get_single_value($conn, "SELECT SUM(fine_amount) AS total_fines FROM reservation", 'total_fines');

// 6. Top Borrowing Student
$top_student = [
    'name' => 'N/A',
    'class' => 'N/A',
    'index_num' => 'N/A',
    'total_borrowed' => 0
];
$top_student_result = mysqli_query($conn, "
    SELECT s.st_id, s.name, s.class, s.index_num, COUNT(r.id) AS total_borrowed
    FROM reservation r
    JOIN student s ON r.st_id = s.st_id
    GROUP BY s.st_id
    ORDER BY total_borrowed DESC
    LIMIT 1
");
if ($top_student_result && mysqli_num_rows($top_student_result) > 0) {
    $top_student = mysqli_fetch_assoc($top_student_result);
}

// 7. Most Borrowed Book
$top_book = [
    'title' => 'N/A',
    'author' => 'N/A',
    'times_borrowed' => 0,
    'student_count' => 0
];
$top_book_result = mysqli_query($conn, "
    SELECT b.book_id, b.title, b.author, COUNT(r.id) AS times_borrowed
    FROM reservation r
    JOIN books b ON r.book_id = b.book_id
    GROUP BY b.book_id
    ORDER BY times_borrowed DESC
    LIMIT 1
");
if ($top_book_result && mysqli_num_rows($top_book_result) > 0) {
    $top_book = mysqli_fetch_assoc($top_book_result);
    $book_id = $top_book['book_id'];

    $unique_students_result = mysqli_query($conn, "
        SELECT COUNT(DISTINCT st_id) AS student_count
        FROM reservation
        WHERE book_id = $book_id
    ");
    if ($unique_students_result && $row = mysqli_fetch_assoc($unique_students_result)) {
        $top_book['student_count'] = $row['student_count'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <title>Document</title>
    <style>
    .dashboard-cards {
    margin-top: 80px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 35px;
    padding: 60px 30px;
}


.card {
    position: relative;
    padding: 20px 25px;
    background: linear-gradient(to right, #f8f9fa, #e0eafc);
    border-radius: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
}

.card i {
    font-size: 30px;
    color: #ffffff;
    position: absolute;
    top: -20px;
    right: -20px;
    background: #4e54c8;
    padding: 15px;
    border-radius: 50%;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.card h3 {
    font-size: 18px;
    color: #333;
    margin-bottom: 10px;
    font-weight: 600;
}

.card p {
    font-size: 22px;
    font-weight: bold;
    color: #222;
}
/*moey*/
.card1 {
    position: relative;
    padding: 20px 25px;
    background: linear-gradient(to right, #8bff8bff, #eefcedff);
    border-radius: 20px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.card1:hover {
    transform: translateY(-5px);
}

.card1 i {
    font-size: 30px;
    color: #ffffff;
    position: absolute;
    top: -20px;
    right: -20px;
    background: #04d35aff;
    padding: 15px;
    border-radius: 50%;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.card1 h3 {
    font-size: 18px;
    color: #333;
    margin-bottom: 10px;
    font-weight: 600;
}

.card1 p {
    font-size: 22px;
    font-weight: bold;
    color: #222;
}

/**/ 
.card.highlight {
    background: linear-gradient(to right, #6fc5ffff, #ffffffff);
    color: white;
    line-height: 2;
}

.card.highlight p {
    color: black;
    font-size: 18px;
}

.card.highlight h3{
    font-family: 'Times New Roman', Times, serif;
    font-size: 25px;
}

.card.highlight i {
    background: #2edefdff;
}

/*card2*/

.card.highlight2 {
    background: linear-gradient(to right, #e656e6ff, #fafaf7ff);
    color: white;
    line-height: 2;
}

.card.highlight2 p{
    color: black;
    font-size: 18px;
}

.card.highlight2 h3{
    color: black;
    font-family: 'Times New Roman', Times, serif;
    font-size: 25px;
}

.card.highlight2 i {
    background: #fde82eff;
}


</style>


</head>
<body>
    <div class="dashboard-cards">
  <div class="card">
    <i class="fa fa-book"></i>
    <h3>Total Books</h3>
    <p><?= $total_books ?></p>
  </div>

  <div class="card">
    <i class="fa fa-book-reader"></i>
    <h3>Borrowed Books</h3>
    <p><?= $borrowed_books ?></p>
  </div>

  <div class="card">
    <i class="fa fa-book-open"></i>
    <h3>Available Books</h3>
    <p><?= $available_books ?></p>
  </div>

  <div class="card">
    <i class="fa fa-users"></i>
    <h3>Total Students</h3>
    <p><?= $total_students ?></p>
  </div>


  <div class="card1">
    <i id="icon" class="fa fa-money-bill-wave"></i>
    <h3>Total Fines</h3>
    <p>Rs. <?= number_format($total_fines, 2) ?></p>

  </div>


<br>
<br>

  <div class="card highlight">
    <i class="fa fa-user-graduate"></i>
    <h3>Top Borrowing Student</h3>
    <p><strong>Name:</strong> <?= $top_student['name'] ?></p>
    <p><strong>Class:</strong> <?= $top_student['class'] ?></p>
    <p><strong>Index:</strong> <?= $top_student['index_num'] ?></p>
    <p><strong>Total Borrowed:</strong> <?= $top_student['total_borrowed'] ?></p>
  </div>

  <div class="card highlight2">
  <i class="fa fa-star"></i>
  <h3>Most Borrowed Book</h3>
  <p><strong>Title:</strong> <?= $top_book['title'] ?></p>
  <p><strong>Author:</strong> <?= $top_book['author'] ?></p>
  <p><strong>Times Borrowed:</strong> <?= $top_book['times_borrowed'] ?></p>
  <p><strong>Students Borrowed:</strong> <?= $top_book['student_count'] ?></p> 
</div>





</body>
</html>