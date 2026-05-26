<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ</title>
    <link rel="icon" href="image/281.png" type="image/x-icon">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/faq.css">
    <script src="https://kit.fontawesome.com/256e5a61f4.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v2.1.6/css/unicons.css">
    <style>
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
</style>

</head>
<body>
    <!-- header / navbar -->

   <section id="header">
          <a href="home.php"> <img src="image/281.png" class="logo" alt="" width="135px"></a>
          <i class="name">PGS</br>LMS</i>


          <div>
            <ul id="navbar">
                
                <li><a href="about.php">About Us</a></li>
                <li><a href="shop.php">Books</a></li>
                
                <li><a class="active" href="faq.php">FQA</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                

               <?php
session_start();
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
  
   <!-- home banner -->
  <section id="page-header">
  <div class="overlay">
    <h2>FAQ</h2>
    <p>Frequently Asked Questions</p>
  </div>
</section>


   
  <section class="faqs reveal">

        
        <div class="container faqs__container">
            <article class="faq">
                <div class="faq__icon"><i class="uil uil-plus"></i></div>
                <div class="question__answer ">
                    <h4> Can I reserve a book online?</h4>
                    <p>Yes. After finding the book in the system, click the “Reserve” button.</p>
                </div>
            </article>

            <article class="faq">
                <div class="faq__icon"><i class="uil uil-plus"></i></div>
                <div class="question__answer ">
                    <h4> How can I search for a book?</h4>
                    <p>Go to the book shelf page "Search Book" section. You can search by title, author, subject, or category.</p>
                </div>
            </article>

            <article class="faq">
                <div class="faq__icon"><i class="uil uil-plus"></i></div>
                <div class="question__answer ">
                    <h4>What is the borrowing period?</h4>
                    <p>Books can be borrowed for 7 days </p>
                </div>
            </article>

            <article class="faq">
                <div class="faq__icon"><i class="uil uil-plus"></i></div>
                <div class="question__answer ">
                    <h4>How do I return a book?</h4>
                    <p>Bring the book to the librarian and it will be marked as returned in the system.</p>
                </div>
            </article>

            <article class="faq">
                <div class="faq__icon"><i class="uil uil-plus"></i></div>
                <div class="question__answer ">
                    <h4>What happens if I return a book late?</h4>
                    <p>Late returns may result in a fine. Check the system or ask the librarian about the fine details.</p>
                </div>
            </article>

            <article class="faq">
                <div class="faq__icon"><i class="uil uil-plus"></i></div>
                <div class="question__answer ">
                    <h4>Can I donate books to the library?</h4>
                    <p>Yes, book donations are welcome. Please look donate page. </p>
                </div>
            </article>

            <article class="faq">
                <div class="faq__icon"><i class="uil uil-plus"></i></div>
                <div class="question__answer ">
                    <h4> Who should I contact for technical issues?</h4>
                    <p>Please report any login or system-related issues to the school IT support team or the librarian.</p>
                </div>
            </article>

             <article class="faq">
                <div class="faq__icon"><i class="uil uil-plus"></i></div>
                <div class="question__answer ">
                    <h4>How do I update my personal details?</h4>
                    <p>Go to your profile page after logging in. You can edit your contact info or password there.</p>
                </div>
            </article>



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



<script>
        //Animation Scroll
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