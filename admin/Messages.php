<?php
include_once("../admin/header.php");
include_once("../connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Messages</title>
    <link rel="stylesheet" href="../css/dashboard.css" />
    <style>

      h3.i-name {
    
    text-align: center;
    font-family: "Berkshire Swash", serif;
    color: blue;
    margin-top: 95px;
    font-size: 50px;
}



table {
    width: 90%;
    margin: 5rem auto;
    border-collapse: collapse;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: transparent;
    box-shadow: 0 1px 4px 8px rgba(120, 109, 223, 0.2);
}

td{
    padding: 12px;
    text-align: left;
    border: 2px solid #000000;
    font-family: 'roboto' , sans-serif;
}


th {
    padding: 10px;
    text-align: center;
    border: 2px solid #080404;
    background-color: #870ae0;
    font-size: 1.3rem;
    font-weight: bold;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #fff;
}

tbody tr:nth-child(even) {
    background-color: #7fa2e849;
    color: black; 
}

tbody tr:nth-child(odd) {
    background-color: #ffffffff;
    color: #000; 
}

.products {
   
    background-color: transparent;
}



    </style>

</head>
<body>
<h3 class="i-name">Customer Inquries.</h3>
<div class="products">
    <table width="100%">
        
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Subject</th>
                <th>Message</th>

            </tr>
      
        <tbody>
            <?php
            $sql = "SELECT * FROM contact ";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
            ?>
                    
                    <?php
                    
                    echo '<tr>
                    <td>' . $row['name'] . ' </td>
                    <td>' . $row['email'] . ' </td>
                    <td>' . $row['phnumber'] . ' </td>
                    <td>' . $row['subj'] . ' </td>
                    <td>' . $row['msg'] . ' </td>
                    </tr>   ';
                } ?>



        </tbody>
    </table>
<?php }
            if (isset($_REQUEST['delete'])) {
                $sql = "DELETE FROM product WHERE id={$_REQUEST['id']}";
                if ($conn->query($sql) == TRUE) {
                    echo '<meta http-equiv="refresh" content="0;URL=?deleted"/>';
                } else {
                    echo "Deleted Failed";
                }
            } ?>

</div>

</body>
</html>