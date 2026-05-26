
<?php
include_once("../admin/header.php");
include_once("../connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PGSLMS-Dashboard</title>
    <link rel="icon" href="../image/281.png" type="image/x-icon">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="dashboard.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <style>
        h2{
            font-family: 'Times New Roman', Times, serif;
            font-size: 35px;
        }
        </style>
</head>
<body>
    <section id="menu">
        <div class="logo">
            <img src="../image/281.png" alt="">
            <h2>PGS LMS</h2>
        </div>
        <br>
        <div class="items">
            <ul>
                <li>
                   <a href="dashboard.php"> <span><i class="fa fa-line-chart"></i></span> <span>Dashboard</span></a>
                   </li>

                
                <li>
                    <a href="book_list.php"><span class="fas fa-book"></span><span>Books</span></a>
                </li>
                <li>
                    <a href="order.php"><span class="las la-clipboard-list"></span><span>Reservations</span></a>
                </li>
                
                <li>
                    <a href="table.php"><span class="fas fa-users"></span><span>Students</span></a>
                </li>
                <li>
                    <a href="Messages.php"><span class="far fa-envelope"></span><span>Messages</span></a>
                </li>
                 <li>
                    <a href="adtable.php"><span class="fas fa-user"></span><span>Account</span></a>
                </li> 
            </ul>
        </div>
    </section>

    <section id="interface">
    <div class="navigation">
            <div class="n1">
                <div>
                    <span id="menu-btn" class="las la-bars"></span>
                </div>
                <div class="search">
                    <span class="las la-search"></span>
                    <input type="text" placeholder="Search">
                </div>
            </div>
        

        <div class="profile">
            <span class="las la-bell"></span>
            <a href="../Login/logout.php">
            <i class="uil uil-sign-out-alt"></i>
            </a>
        </div>
        </div>
    
   
    <script>
        $('#menu-btn').click(function(){
            $('#menu').toggleClass("active");
        })
    </script>
</body>
</html>