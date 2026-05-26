<?php
include_once("../admin/header.php");
include_once("../connection.php");

$msg = ""; // SweetAlert

// Flag to know when to trigger SweetAlert
$alert = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['Add'])) {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $index_num = isset($_POST['index_num']) ? trim($_POST['index_num']) : '';
    $class = isset($_POST['class']) ? trim($_POST['class']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $phnum = isset($_POST['phnum']) ? trim($_POST['phnum']) : '';

    if (empty($name) || empty($email)  || empty($class) || empty($email) || empty($password) || empty($phnum)) {
        $alert = [
            'icon' => 'error',
            'title' => 'Oops...',
            'text' => 'Please fill out all fields before submitting.'
        ];
    } else {
        // Check for duplicate index number
        $check_stmt = $conn->prepare("SELECT st_id FROM student WHERE index_num = ?");
        $check_stmt->bind_param("s", $index_num);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $alert = [
                'icon' => 'error',
                'title' => 'Duplicate Index Number',
                'text' => 'The index number already exists. Please use a unique one.'
            ];
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert data into database
            $stmt = $conn->prepare("INSERT INTO student (name, index_num, class, email, password, phnum) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $name, $index_num, $class, $email, $hashed_password, $phnum);

            if ($stmt->execute()) {
                $alert = [
                    'icon' => 'success',
                    'title' => 'Success!',
                    'text' => 'Student added successfully.'
                ];
            } else {
                $alert = [
                    'icon' => 'error',
                    'title' => 'Error',
                    'text' => 'Something went wrong. Please try again.'
                ];
            }
            $stmt->close();
        }
        $check_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Admin</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
       body {
    font-family: 'Poppins', sans-serif;
    background-color: #f5f7fb;
    margin: 0;
    padding: 0;
   
}



        .container {
            margin: 150px auto;
            padding: 40px;
            background: #fff;
            max-width: 500px;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.05);
             background: url(../image/4.jpg) no-repeat ;
             background-position: 50px;
             
           
        }
        

        h2 {
            text-align: center;
            color: #2b3674;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            font-weight: bold;
            padding: 5px 2px;
            
        }

        .form-group label{
            display: block;
            margin-bottom: 8px;
            font-size: 15px;
            color: #374151;
        }

        /* Style all input fields the same way */
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            font-size: 16px;
            background-color: #f9fafb;
            transition: border 0.3s ease;
            box-sizing: border-box;
        }

        input:focus {
            border-color: #4f46e5;
            outline: none;
        }

        .normal {
            width: 100%;
            padding: 12px;
            background-color: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .normal:hover {
            background-color:rgb(30, 194, 79);
        }

        .back-arrow {
    position: fixed;
    margin-top: 150px;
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




    </style>
</head>
<body>
    <a href="table.php" class="back-arrow" title="Back">
    <i class="fas fa-arrow-left"></i>
</a>

    <div class="container">
        <h2>Add Students</h2>
        <!-- You can keep this if you want fallback message -->
        <!-- <?php if (!empty($msg)) echo $msg; ?> -->
        <form method="post" novalidate>
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name"  required>
            </div>

             <div class="form-group">
                <label>Index Number:</label>
                <input type="text" name="index_num" placeholder="123456" required>
            </div>

            <div class="form-group">
                <label>Class</label>
                <input type="text" name="class" placeholder="ex:1-A" required>
            </div>

            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" placeholder="student@gmail.com" required>
            </div>

            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" placeholder="******" required>
            </div>

            <div class="form-group">
                <label>Phone Number:</label>
                <input type="text" name="phnum" required>
            </div>

            <input type="submit" class="normal" name="Add" value="Add Admin">
        </form>
    </div>

    <?php if ($alert): ?>
    <script>
        Swal.fire({
            icon: '<?php echo $alert['icon']; ?>',
            title: '<?php echo $alert['title']; ?>',
            text: '<?php echo $alert['text']; ?>',
            confirmButtonColor: '#4f46e5'
        });
    </script>
    <?php endif; ?>
</body>
</html>
