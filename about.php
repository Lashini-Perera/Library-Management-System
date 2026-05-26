<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="icon" href="image/281.png" type="image/x-icon">
    <!-- font link -->
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/about.css">
    <link rel="stylesheet" href="css/new.css">
  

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


/*loading page*/
 #loader {
  position: fixed;
  width: 100%;
  height: 100%;
  background-color: #ffffff;
  display: flex;
  flex-direction: column; /* Stack items vertically */
  justify-content: center;
  align-items: center;
  z-index: 9999;
  transition: opacity 0.5s ease;
}

#loader img {
  width: 150px;
  height: 150px;
  object-fit: contain;
}

#loader p {
  font-size: 35px;
 
  font-weight: bold;
  margin-top: 15px;
  font-family: 'Arial', sans-serif;
}


    .loaded #loader {
      opacity: 0;
      pointer-events: none;
    }

    /* Content is hidden until loading is done */
    #content {
      display: none;
      text-align: center;
      padding: 60px;
    }

    .loaded #content {
      display: block;
      animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
</style>

</head>

<body>

<!--loading page
 <div id="loader">
    <img src="./image/gif1.gif" alt="Loading...">
  
    <p>Welcome!</p>
  </div>
  -->


    <!-- header / navbar -->

    
   <section id="header">
          <a href="home.php"> <img src="image/281.png" class="logo" alt="" width="135px"></a>
          <i class="name">PGS</br>LMS</i>


          <div>
            <ul id="navbar">
               
                <li><a class="active"  href="about.php">About Us</a></li>
                <li><a href="shop.php">Books</a></li>
              
                <li><a href="faq.php">FQA</a></li>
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
      <div class="slider">
    <div class="list">
        <div class="item">
            <img src="image/0.jpg">
            <div class="content">
                <div class="main">Welcome!</div>
                <div class="typ">Presbyterian Girls’ School Library!</div>
                
                <div class="button">
                 <button onclick="window.location.href='shop.php';">View Library</button>
                </div>
            </div>

        </div>

       <div class="item">
            <img src="image/w1.jpg">
            <div class="content2">
                <div class="main2">Empowering<br> Lifelong <br>Learning</div>
                <div class="discrip2">At Presbyterian Girls’ School, we foster a love for reading and knowledge to help you grow academically and personally.</div>
                 <div class="button2">
                 <button onclick="window.location.href='shop.php';">Start learning</button>
                </div>
            </div>

        </div>


         <div class="item">
              <img src="image/b.jpg">
            <div class="content3">
                <div class="main3">Easy Borrowing and Management</div>
                <div class="typ3"></div>
                <div class="discrip3">Use our system to quickly search, reserve, and borrow books — making reading convenient and stress-free.</div>
                <div class="button3">
                 <button onclick="window.location.href='about.php';">Manage books</button>
                </div>
            </div>

        </div>

         
        <div class="item">
            <img src="image/home1.jpg">
            <div class="content1">
                <div class="main1">Explore Thousands of Books and Resources</div>
                <div class="discrip1">From classics to modern texts, our digital library collection is vast and always growing to meet your educational needs.</div>
                <p></p>
                <div class="button1">
                 <button onclick="window.location.href='shop.php';">Browse collection</button>
                </div>
            </div>

        </div>

        
    </div>
    <div class="thumbnail">
        <div class="item">
            <img src="image/0.jpg">
        </div>

           <div class="item">
              <img src="image/w1.jpg">
        </div>

           <div class="item">
            <img src="image/b.jpg">
        </div>

           <div class="item">
             <img src="image/home1.jpg">
        </div>
    </div>
    <div class="nextarrow">
        <button class="prev"> < </button>
        <button class="next"> > </button>
            </div>
   </div>




    <section id="about-head" class="section-p1 reveal">

        <img src="image/we4.jpg">
        <div>
            <h2 class="who">Who We Are?</h2>
            <p>We are a dedicated team of educators, developers, and innovators committed to transforming the traditional school library experience into a modern, accessible, and efficient digital system.

Our Library Management System was designed with students and staff in mind — making it easier to search, reserve, borrow, and manage books and educational materials without the hassle of manual processes.<br>

By embracing technology, we aim to create a smarter learning environment where knowledge is always within reach. Whether you're a student seeking information for a project or a teacher looking to enrich your classroom, our system is here to support your academic journey.<br>

At our core, we believe in the power of organized knowledge and the role libraries play in shaping the future of education.</p><br>
            </div>
    </section>

    <marquee scrollamount="7" class="s-message"> "In a world full of distractions, the library helps us focus on what truly matters — knowledge."</marquee>

    <!--vision-->
      <section>
        <h1 >Vision</h1>
        <div class="conten">
          <p>“To empower every student with access to knowledge, inspire lifelong learning, and cultivate a culture of curiosity and intellectual growth through a modern, efficient, and inclusive library environment.”</p>
        </div>
        <p class="line"></p>
        <h2>Mission</h2>
        <div class="content">
          <p>“To provide seamless access to educational resources and reading materials through a user-friendly library management system.”</p>
        </div>
        
      </section>

      <!--team members-->
 
      <h1 class="team"> Our team members.</h1>
       <div class="card">
            <figure>
              <img src="image/sara1.jpg">
              </figure>
              <div class="cont">
              <h3>Hi! I'm Sarah</h3>
             <p>I am the librarian of PGS library, managing the entire team and the day-to-day operations, and I create amazing styles. I enjoy every part of it, because I am passionate about what we create together!</p>
            </div>
          </div>


    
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
  /*
    // Page loader fade-out
    window.addEventListener("load", () => {
      setTimeout(() => {
        document.body.classList.add("loaded");
      }, 3000); // Show loader for 2 seconds
    });
   */

    // Reveal on scroll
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



  <!-- JavaScript -->
 


    <script src="js/faq.js"> </script>
    <script src="js/new.js"></script>
</body>

</html>