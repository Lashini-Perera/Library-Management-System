<?php
session_start();

include("connection.php");

// Set default values for variables to avoid 'undefined variable' errors
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

// --- Main Query for Books ---
// Base query
$query = "SELECT * FROM books";
$conditions = [];
$params = [];
$types = '';

// Add search condition
if ($search !== '') {
    $conditions[] = "(title LIKE ? OR author LIKE ?)";
    $params[] = "%" . $search . "%";
    $params[] = "%" . $search . "%";
    $types .= 'ss';
}

// Add category condition
if ($category !== '') {
    // have a column named 'section' in your database, but the code is using 'category'.
    // I will assume you want to use the 'section' column for categorization.
    //  have a 'category' column, replace 'section' with 'category'.
    $conditions[] = "section = ?"; 
    $params[] = $category;
    $types .= 's';
}

// Combine conditions
if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

// Prepare and execute the statement
$stmt = $conn->prepare($query);
if ($stmt === false) {
    die("Prepare failed: " . htmlspecialchars($conn->error));
}
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// --- Query for Categories (Sections) ---
// Fetch distinct sections for the navigation links
// I'm using the 'section' column name based on your database structure
$category_query = "SELECT DISTINCT section FROM books ORDER BY section";
$category_result = mysqli_query($conn, $category_query);

if (!$category_result) {
    die("Category query failed: " . mysqli_error($conn));
}

$categories = [];
while ($row = mysqli_fetch_assoc($category_result)) {
    // Add each section name to the categories array
    $categories[] = $row['section'];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Shelf</title>
    <link rel="icon" href="image/281.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v2.1.6/css/unicons.css">

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/about.css">
    
    <style>
        .book-card h4 {
            font-size: 1.25rem;
            margin-bottom: 8px;
            color: #9c00aaff;
            font-weight: 700;
            text-transform: capitalize;
            line-height: 2;
        }

        .book-card p {
            font-size: 0.9rem;
            margin: 6px 0;
            color: #555;
            font-weight: bold;
            text-align: left;
            display: block;
            line-height: 2;
        }

        .book-card p strong {
            display: block;
            color: #0056b3;
            margin-bottom: 4px;
        }

        /* Add icons before text using FontAwesome */
        .book-card p.author::before {
          
          
            font-weight: 900;
            margin-right: 6px;
            color: #0056b3;
        }

        .book-card p.category::before {
        
            font-weight: 900;
            margin-right: 6px;
            color: #0056b3;
        }

        .book-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            padding: 30px;
        }

        .book-card {
            border: 1px solid #ccc;
            border-radius: 10px;
            width: 250px;
            text-align: center;
            padding: 15px;
            transition: 0.3s;
        }

        .book-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .book-card img:hover {
            transform: scale(1.1);
        }

        .book-card:hover {
            box-shadow: 0 0 10px #888;
        }

        .search-bar {
            text-align: center;
            padding: 20px;
        }

        .search-bar input {
            width: 400px;
            padding: 12px 15px;
            font-size: 16px;
            border: 2px solid #999;
            border-radius: 25px;
            outline: none;
            transition: 0.3s;
        }

        .search-bar input:focus {
            border-color: #0056b3;
            box-shadow: 0 0 8px rgba(0, 86, 179, 0.5);
        }

        .search-bar button {
            padding: 12px 18px;
            font-size: 16px;
            margin-left: 10px;
            background-color: #0056b3;
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .search-bar button:hover {
            background-color: #003f7f;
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
        
        /* New styles for category navigation */
        .category-nav {
            text-align: center;
            padding: 20px;
            background-color: #f9f9f9;
            border-bottom: 1px solid #ddd;
        }

        .category-nav h3 {
            margin-bottom: 15px;
            color: #333;
        }

        .category-nav a {
            display: inline-block;
            padding: 10px 15px;
            margin: 5px;
            text-decoration: none;
            color: #fff;
            background-color: #4bce00ff;
            border-radius: 20px;
            transition: background-color 0.3s, transform 0.2s;
            font-weight: bold;
            text-transform: capitalize;
        }

        .category-nav a:hover,
        .category-nav a.active {
            background-color: #003f7f;
            transform: translateY(-2px);
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .category-section {
            padding: 20px;
            border-bottom: 1px solid #eee;
        }

        .category-section h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 2em;
            color: #333;
            text-transform: capitalize;
            border-bottom: 2px solid #0056b3;
            display: inline-block;
            padding-bottom: 5px;
            margin-left: auto;
            margin-right: auto;
            display: block;
            width: fit-content;
        }
    </style>
    <script src="https://kit.fontawesome.com/256e5a61f4.js" crossorigin="anonymous"></script>
</head>

<body>
    <section id="header">
        <a href="home.php"> <img src="image/281.png" class="logo" alt="" width="135px"></a>
        <i class="name">PGS<br>LMS</i>
        <div>
            <ul id="navbar">
                <li><a href="about.php">About Us</a></li>
                <li><a class="active" href="shop.php">Books</a></li>
                <li><a href="faq.php">FQA</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <?php
                if (isset($_SESSION['user_name'])) {
                    echo '<li class="user-welcome"><a href="./Login/profile.php">Welcome!<br>' . htmlspecialchars($_SESSION['user_name']) . '</a></li>';
                } else {
                    echo '<li class="login-icon"><a href="./Login/index.php"><i class="fas fa-user"></i></a></li>';
                }
                ?>
                <a href="#" id="close"><i class="uil uil-times"></i></a>
            </ul>
        </div>
        <div id="mobile">
            <i id="bar" class="fas fa-outdent"></i>
        </div>
    </section>

    <section id="page-header">
        <img src="image/ab.jpg" alt="Banner" width="100%">
        <div class="text">
            <h2 class="title">Book Shelf</h2>
        </div>
    </section>

    <section class="search-bar">
        <form method="GET" action="">
            <input type="text" name="search" placeholder="Search by title or author..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit"><i class="fas fa-search"></i></button>
            <button type="button" onclick="window.location='shop.php'">Clear</button>
        </form>
    </section>

    <section class="category-nav">
        <h3>Jump to a Category</h3>
        <a href="shop.php" class="all-books-link <?= empty($category) ? 'active' : '' ?>">All Books</a>
        <?php foreach ($categories as $cat) : ?>
            <a href="shop.php?category=<?= urlencode($cat) ?>" class="<?= ($category === $cat) ? 'active' : '' ?>">
                <?= htmlspecialchars($cat) ?>
            </a>
        <?php endforeach; ?>
    </section>

    <section class="category-section">
        <?php if (!empty($category)) : ?>
            <h2 id="<?= htmlspecialchars(str_replace(' ', '-', $category)) ?>">
                <?= htmlspecialchars($category) ?>
            </h2>
        <?php elseif (!empty($search)) : ?>
            <h2>Search Results for "<?= htmlspecialchars($search) ?>"</h2>
        <?php else: ?>
            <h2>All Books</h2>
        <?php endif; ?>

        <div class="book-container">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <div class="book-card">
                        <a href="details.php?id=<?= $row['book_id'] ?>">
                            <img src="image/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>" onerror="this.onerror=null;this.src='image/default.png';">
                        </a>
                        <h4><?= htmlspecialchars($row['title']) ?></h4>
                        <p class="author"><strong>Author:</strong> <?= htmlspecialchars($row['author']) ?></p>
                       
                        <p><strong>Description:</strong> <?= htmlspecialchars($row['discrip']) ?></p>
                    </div>
                <?php } ?>
            <?php else: ?>
                <div style="text-align: center; font-size: 18px; color: #555; width: 100%;">
                    No books found for "<strong><?= htmlspecialchars($search) ?></strong>".
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="footer">
        <h4>LMS</h4>
        <div class="para">
            <p>The Presbyterian Girls' School Library Management System empowers every student to explore, learn, and succeed.<br> Access resources anytime, anywhere. Read smarter. Learn deeper. Grow stronger.</p>
        </div>
        <div class="icons">
            <i class="fab fa-facebook-f"></i>
            <i class="fab fa-instagram"></i>
            <i class="fab fa-tiktok"></i>
            <i class="fab fa-whatsapp"></i>
        </div>
        <p></p>
        <div class="copyright">
            <p> ©2025 - Presbyterian Girls’ School | Library Management System</p>
        </div>
    </section>

    <script>
        // Animation Scroll
        function reveal() {
            var reveals = document.querySelectorAll(".reveal");
            for (var i = 0; i < reveals.length; i++) {
                var windowHeight = window.innerHeight;
                var elementTop = reveals[i].getBoundingClientRect().top;
                var elementVisible = 150;
                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add("active");
                } else {
                    reveals[i].classList.remove("active");
                }
            }
        }
        window.addEventListener("scroll", reveal);
    </script>
    <script src="js/faq.js"> </script>
</body>
</html>