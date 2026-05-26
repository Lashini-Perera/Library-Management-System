<?php
session_start();

include_once("../connection.php");
?>

<?php 
if(isset($_POST['update'])){
    $st_id = $_POST['st_id'];
    $name = $_POST['name'];
    $index_num = $_POST['index_num'];
    $email = $_POST['email'];
    $class = $_POST['class'];
    $phnum = $_POST['phnum'];
    
 $sql = "UPDATE student SET name='$name', index_num='$index_num', email='$email', class='$class', phnum='$phnum' WHERE st_id='$st_id'";

 if ($conn->query($sql) === TRUE) {
    echo "<script>
            alert('Student record updated successfully!');
            window.location.href='table.php';
          </script>";
    exit();
} else {
    echo "Error updating record: " . $conn->error;
}

 
 exit();
 }

 if (isset($_GET['st_id'])){
    $st_id = $_GET['st_id'];
    $sql = "SELECT * FROM student WHERE st_id='$st_id'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
       $row = $result->fetch_assoc();
 }
}

?>

<html>
    <head>
        <titlt></titlt>
    </head>
    <body>

    <div class="u">
        <a href="table.php" class="add">Not want to Edit</a>
        </div>
        <section>
           
        <h2>Edit Details</h2>
            
        <form method="post" action="update.php">
            <input type="hidden" name="st_id" value="<?php echo $row['st_id'];?>" > 
            <label>Name:</label>
            <input type="text" name="name" value="<?php echo $row['name'];?>" required>
            <br/>
            <label>Index Number:</label>
             <input type="text" name="index_num" value="<?php echo $row['index_num'];?>" required>
            <br/>
            <label>Class:</label>
            <input type="text" name="class" value="<?php echo $row['class'];?>" required>
            <br/>
            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $row['email'];?>" required>
            <br/>
            <label>Phone Number:</label>
            <input type="text" name="phnum" value="<?php echo $row['phnum'];?>" required>
            <br/>

            <input type="submit" name="update" value="Update" id="update">

        </form>
        </section>





        <style>
        

        body {
           
            min-height: 100vh;  
            padding-bottom: 50px;
            background-color: #fff;
        }
        section{
         display: flex;
        flex-direction: column;
        justify-content: flex-start;
        text-align: center;
        width: 380px;
        height: 450px;
        overflow: hidden;
        margin: auto;
        padding: 50px;
        background: #da8ee7;
        border-radius: 15px ;
        line-height: 3;
        margin-top: 5rem;
        position: relative;
       
        }
        h2{

            margin: 0;
            position: absolute;
            top: 0;
            left: 5;
            font-size: 2rem;
            background: #fff;
            color: #000;;
            padding: 0px 10px;
            border-radius: 5px;
            width: calc(100% - 30px);
            text-align: center;
            margin-top: 5px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.5);
            
           
        }
       
        label{
            font-size: 1.2rem;
            font-family: Georgia, 'Times New Roman', Times, serif;
            font-weight: 400;
           
        }
        input{
            height: 2rem;
            font-size: 1rem;
            box-sizing: border-box;
            border: 1px solid white;
            border-radius: 3px;
            
        }
        form{
            margin-top: 6rem;
        }
        #update{
            margin-top: 2rem;
            font-weight: bold;
            color: #fff;
            background-color: #000;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        #update:hover {
            background-color: #c40606ff;
        }

        .add{
        padding: 5px 10px;
        border-radius: 3px;
        color: white;
        text-decoration: none;
        background-color: #06c46f;
        font-size: 1.2rem;
        font-weight: bold;
        margin-left: 10rem;
        margin-top: 7rem;
        
    }

    .u{
        margin-top: 4rem;

    }
      


        </style>

    </body>
</html>