<?php 
if (isset($_POST['submit'])) {
    include("../connection.php");

    $name = $_POST['name'];
    $email = $_POST['email']; 
    $phnumber = $_POST['phnumber'];
    $subj = $_POST['subject'];
    $msg = $_POST['msg'];

    $sql = "INSERT INTO contact (name, email, phnumber, subj, msg) VALUES ('$name', '$email', '$phnumber', '$subj', '$msg')";
    $results = mysqli_query($conn, $sql);

    if ($results) {
    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Hey!',
            html: 'Your message has been sent successfully!<br><strong>Thank you for contacting us.</strong>',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK'
        });
    </script>";
}
 else {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Something went wrong. Please try again!',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
        </script>";
    }
}
?>







<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help</title>
    <link rel="icon" href="image/281.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/contact.css">
    <script src="https://kit.fontawesome.com/256e5a61f4.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v2.1.6/css/unicons.css">
    <style>
  #header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 60px;
    background-color: #f5f5f5;
  }

  .logo-box {
    display: flex;
    align-items: center;
  }

  .logo-box .name {
    font-size: 35px;
    font-weight: bold;
    margin-left: 10px;
    font-style: normal;
    color: #001aafff;
  }

  #navbar {
    list-style: none;
    padding: 0;
    margin: 0 auto; /* center horizontally */
    display: flex;
    justify-content: center;
    flex: 1;
  }

  #navbar li {
    margin: 0 15px;
  }

  #navbar a {
    text-decoration: none;
    color: #000;
    font-weight: bold;
    font-size: 30px;
  }

  #navbar a.active {
    color: #1134fc;
    border-bottom: 2px solid #1134fc;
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
</style>

</head>

<body>
    <!-- header / navbar -->

    <section id="header">
 <a href="../index.php" class="back-arrow" title="Back">
    <i class="fas fa-arrow-left"></i>
</a>
  <div class="logo-box">
    <a href="home.php"><img src="../image/281.png" class="logo" alt="" width="135px"></a>
    <i class="name">PGS<br>LMS</i>
  </div>
  
  <ul id="navbar">
    <li><a class="active" href="help.php">Help & Support</a></li>
  </ul>
</section>


    <!-- home banner -->
    <section id="page-header">

        <h2>Contact Us</h2>
        

    </section>
   <h1>Get In Touch.</h1>

    <section id="contact-details" class="section-p1">

        <div class="details">
           
            <h2>Visit our  or contact us today</h2>
            <h3>School</h3>
            <div>
                <li>
                    <i class="uil uil-map-marker"></i>
                    <p>No 160/7h, Station road, Dehiwala, Sri Lanka</p>
                </li>
                <li>
                    <i class="uil uil-envelope"></i>
                    <p>support@lms.com</p>
                </li>
                <li>
                    <i class="uil uil-phone"></i>
                    <p>+94 74 119 78 85</p>
                </li>
                
            </div>
        </div>
     
      

        <div class="map">
           <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d60242.09971120701!2d79.83628464146912!3d6.875699789416098!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2597336da4d53%3A0x6c99d145c29e8306!2sPresbyterian%20Girls&#39;%20School!5e1!3m2!1sen!2slk!4v1753022795836!5m2!1sen!2slk" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>
       <div class="open">
            <h2>Opening hours</h2>
            <p><span>Week days</span> at 7.30am - 2.00pm</p>
            <p>Weekend 8.00am - 12.00pm</p>
        </div>


    <section id="form-details">
    <form action="" method="POST">
        <span>LEAVE A MESSAGE</span>
        <h2>We love to hear from you.</h2>

        <?php if (!empty($successMsg)) : ?>
            <p style="color: green; font-weight: bold;"><?= $successMsg ?></p>
        <?php endif; ?>

        <input type="text" placeholder="Your Name" name="name" required>
        <input type="email" placeholder="E-mail" name="email" required>
        <input type="text" placeholder="Phone Number" name="phnumber" required>
        <input type="text" placeholder="Subject" name="subject" required>
        <textarea cols="30" rows="10" name="msg" required placeholder="Your Message"></textarea>
        <button type="submit" name="submit" class="normal">Send Message</button>
    </form>


        <div class="people">
           
            <div>
                <img src="../image/libra.png" alt="">
                <p><span>Sara</span>Librarian <br> Phone: + 94 119
                    78 85  <br>Email: support@lipaaji.com</p>
           
        </div>


    </section>



       <!---- footer ----->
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








    <script src="js/faq.js"> </script>
</body>

</html>