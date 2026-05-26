<?php
error_reporting(0);
ini_set('display_errors', 0);
include_once("../admin/header.php");
include_once("../connection.php");

if (isset($_POST['submit'])) {
    if (
        empty($_POST['title']) || empty($_POST['author']) || empty($_POST['section']) ||
        empty($_POST['total_copies']) || empty($_POST['discrip']) || empty($_FILES['image']['name'])
    ) {
        $msg = "<div class='msg-box error'>All fields are required.</div>";
    } else {
        $title = $_POST['title'];
        $author = $_POST['author'];
        $section = $_POST['section'];
        $total_copies = $_POST['total_copies'];
        $discrip = $_POST['discrip'];

        $image = $_FILES['image']['name'];
        $image_temp = $_FILES['image']['tmp_name'];
        $img_folder = '../image/' . $image;

        if (move_uploaded_file($image_temp, $img_folder)) {
            $sql = "INSERT INTO books (title, author, section, total_copies, available, discrip, image)
                    VALUES ('$title','$author','$section','$total_copies','$total_copies','$discrip','$image')";

            if ($conn->query($sql) === TRUE) {
                header("Location: ss.php?success=1");
                exit();
            } else {
                $msg = "<div class='msg-box error'>Failed: " . $conn->error . "</div>";
            }
        } else {
            $msg = "<div class='msg-box error'>Failed to upload image. Error: " . $_FILES['image']['error'] . "</div>";
        }
    }
}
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

    .back-arrow {
    position: fixed;
 
    right: 350px;
    transform: translateY(-50%);
    width: 45px;
    height: 45px;
    background-color: #4f46e5;
    color: white;
    border-radius: 50%;
    display: flex;              /* enable flexbox */
    align-items: center;        /* vertical centering */
    justify-content: center;    /* horizontal centering */
    font-size: 18px;
    text-decoration: none;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.back-arrow:hover {
    background-color: #4338ca;
    transform: translateY(-50%) scale(1.1);
}

     #form-details {
        max-width: 600px;
        margin: 120px auto;
        padding: 30px;
        background-image: url('../image/26.jpg');
        border-radius: 10px;
        border: 1px solid #ccc;
    }

    #form-details h2 {
        text-align: center;
        margin-bottom: 25px;
        font-size: 24px;
        color: #333;
    }

    input[type="text"],
    input[type="file"],
    input[type="number"],
    textarea {
        width: 100%;
        padding: 10px;
        font-size: 16px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        background-color: #fff;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    .normal {
        width: 100%;
        padding: 12px;
        background-color: #28a745;
        color: white;
        font-size: 17px;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        margin-top: 10px;
    }

  

    .normal:hover {
        background-color: #0056b3;
    }

    .msg-box {
        text-align: center;
        font-weight: 600;
        padding: 12px;
        margin-bottom: 20px;
        border-radius: 6px;
        color: #ffffffff;
        background-color: #ff0000ff;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section id="form-details">
    <form action="" method="POST" enctype="multipart/form-data">
        <!--- <span>LEAVE A MESSAGE</span>-->
        <h2>Add New Book</h2>
<form method="POST">
        <?php if (isset($msg)) echo $msg; ?>
        <input type="text" placeholder="Title" name="title">
        <input type="text" placeholder="Author" name="author">
        <input type="text" placeholder="Category" name="section">
        <input type="number" placeholder="Total Copies" name="total_copies">
        <textarea id="" cols="30" rows="5" name="discrip" placeholder="Description"></textarea>
        <input type="file" id="product_img" name="image">
      
        <button type="submit" name="submit" class="normal" id="">Add Books</button>
    </form>
    <a href="book_list.php" class="back-arrow" title="Back">
    <i class="fas fa-arrow-left"></i>
</a>


</section>