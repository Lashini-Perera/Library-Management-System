<?php
include_once("../admin/header.php");
include_once("../connection.php");

// Fetch librarians from DB
$sql = "SELECT * FROM librarian";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Librarian Records</title>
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
  max-width: 900px;
  margin: 100px auto 0 auto; 
  text-align: center;
}




    h2 {
      margin-bottom: 20px;
      font-size: 35px;
      color: #333;
    }

   .add-btn {
  display: block;
  margin-bottom: 30px;
  padding: 10px 20px;
  background-color: #4f46e5;
  color: white;
  text-decoration: none; 
  border-radius: 6px;
  transition: background 0.3s;
  float: left;

  outline: none; 
}

.add-btn:hover {
  background-color: #3730a3;
  text-decoration: none;
}

.add-btn:focus {
  outline: none; 
}



    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    table th, table td {
      padding: 12px 15px;
      border: 1px solid #ddd;
      text-align: center;
    }

    table th {
      background-color: #4f46e5;
      color: white;
    }

    table tr:hover {
      background-color: #f1f1f1;
    }

    .no-data {
      text-align: center;
      margin-top: 20px;
      font-size: 18px;
      color: #555;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Librarian Records</h2>

    <!-- Add Librarian Button -->
    <a href="admin.php" class="add-btn"><i class="fas fa-plus"></i> Add Librarian</a>

    <?php if (mysqli_num_rows($result) > 0): ?>
      <table>
        <tr>
          <th>ID</th>
          <th>Username</th>
          <th>Email</th>
          <th>Phone</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $row['lib_id'] ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
          </tr>
        <?php endwhile; ?>
      </table>
    <?php else: ?>
      <p class="no-data">No librarians found in the database.</p>
    <?php endif; ?>
  </div>

</body>
</html>
