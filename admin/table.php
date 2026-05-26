<?php
include_once("../admin/header.php");
include_once("../connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>students List</title>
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

        .back-arrow {
   position: fixed;
    margin-top: 150px;
    right: 50px;
    width: 45px;
    height: 45px;
    background-color: #4f46e5;
    color: white;
    border-radius: 50%;
    text-align: center;
    line-height: 45px;
    font-size: 18px;
    text-decoration: none;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.back-arrow:hover {
    background-color: #4338ca;
    transform: scale(1.1);
}

        .container {
    max-width: 1000px;
    margin: 100px auto;
    padding: 30px;
    background-color: #ffffff;  
    border-radius: 10px;       
    box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
}


        .container h2 {
            text-align: center;
            color: #2b3674;
            margin-bottom: 20px;
            font-family: Georgia, 'Times New Roman', Times, serif;
            font-size: 50px;
        }

        .p {
            text-align: center;
            font-size: 18px;
            margin-bottom: 20px;
            color: #e11d48;
            font-weight: bold;
        }



        table {
    width: 100%;
    border-collapse: collapse;
    margin: 60px auto 0 auto;
    border: 2px solid #ccc;
    border-radius: 8px;
    overflow: hidden;
    background-color: #ffffff; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}



        th, td {
            padding: 15px 18px;
            text-align: center;
            border: 2px solid #ccc;
            line-height: 2;
        }

        th {
            background-color: #0027d4ff;
            color: white;
        }

        tr:nth-child(odd) {
            background-color: #0400ff0e;
        }

        tr:hover {
            background-color: #c0eef1ff;
        }

        .delete {
            background-color: #ff0000;
            color: #ffffffff;
            font-weight: bold;
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }

        .delete:hover {
            background-color: #be123c;
        }
        .edit {
    background-color: #00dc00;
    color: white;
    font-weight: bold;
    padding: 8px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 16px;
    margin-right: 10px;
    transition: background-color 0.3s ease;
}

.edit:hover {
    background-color: #047857;
}
 .add-wrapper {
    display: flex;
    justify-content: flex-start;
    margin-bottom: 2px;
    margin-top: 70px; 
}

.add {
    padding: 10px 15px;
    border-radius: 8px;
    color: #fff;
    text-decoration: none;
    background-color: #ce2ce3ff;
    font-size: 16px;
    font-weight: bold;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: background-color 0.3s ease;
}

.add:hover {
    background-color: #0891b2;
}


    </style>
</head>
<body>



<div class="container">
    <h2>Student Records</h2>
   <div class="add-wrapper">
    <a href="account.php" class="add"><i class="fas fa-plus"></i><b> Add Students</b></a>
</div>


    <?php
    $sql = "SELECT * FROM student";    
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
       
        echo "<table>
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Index Number</th>
                    <th>Class</th>
                    <th>Email</th>
                    <th>Phone number</th>
                    <th>Edit</th>
                   
                </tr>";
        
        while ($row = mysqli_fetch_array($result)) {
            echo "<tr>";
            echo "<td>" . $row['st_id'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['index_num'] . "</td>";
            echo "<td>" . $row['class'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['phnum'] . "</td>";
            echo "<td>
                   <a href=\"update.php?st_id=" . $row['st_id'] . "\" class='edit'>Edit</a> </td>";
                   
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<div class='p'>No records found.</div>";
    }

    mysqli_close($conn);
    ?>
    </div>
</div>

</body>
</html>
