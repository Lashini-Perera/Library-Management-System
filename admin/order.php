<?php
include_once("../admin/header.php");
include("../connection.php");

// SQL query to get all reservations (both borrowed and returned)
$sql = "SELECT r.id, r.book_id, r.st_id, r.borrow_date, r.due_date, r.return_date, r.status, 
               b.title, b.image, s.name
        FROM reservation r
        JOIN books b ON r.book_id = b.book_id
        JOIN student s ON r.st_id = s.st_id
        ORDER BY r.due_date ASC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// Helper function to calculate fine
function calculateFine($due, $returned) {
    $finePerDay = 10;
    $dueDate = new DateTime($due);
    $returnDate = $returned ? new DateTime($returned) : new DateTime();
    $diff = $dueDate->diff($returnDate);
    $daysLate = $returnDate > $dueDate ? $diff->days : 0;
    return $daysLate * $finePerDay;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Borrowed Books - Librarian Panel</title>
    <link rel="stylesheet" href="../css/contact.css">
<link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
@import url('https://fonts.googleapis.com/css2?family=Berkshire+Swash&family=Dancing+Script:wght@400..700&family=Edu+AU+VIC+WA+NT+Hand:wght@400..700&family=Great+Vibes&family=Libertinus+Mono&family=Lobster&family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Pacifico&family=Playwrite+BE+VLG:wght@100..400&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Sevillana&family=TikTok+Sans:opsz,wght@12..36,300..900&display=swap');
</style>
     <style>
      
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f3f8;
            margin: 0;
            padding: 0;
            color: #333;
        }
        h2.tb {
            text-align: center;
            margin: 150px 0 30px;
            font-weight: 600;
            color: #5c2a9d;
            font-size: 2.8rem;
            letter-spacing: 1px;
        }
        .container {
            width: 90%;
            margin: 0 auto 80px;
            background: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(92, 42, 157, 0.15);
        }
        /* Search button */
        .search1 {
            display: inline-block;
            padding: 12px 28px;
            background-color: #5c2a9d;
            color: white;
            text-decoration: none;
            font-weight: 600;
            border-radius: 50px;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 6px 12px rgba(92, 42, 157, 0.3);
            margin-bottom: 25px;
            user-select: none;
        }
        .search1:hover {
            background-color: #7a3fcf;
            box-shadow: 0 8px 18px rgba(122, 63, 207, 0.5);
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px; 
        }
        th, td {
            padding: 14px 18px;
            text-align: center;
            font-size: 1rem;
            color: #4a4a4a;
        }
        th {
            background-color: #5c2a9d;
            color: #fff;
            font-weight: 600;
            letter-spacing: 0.03em;
            border-radius: 12px 12px 0 0;
            user-select: none;
        }
        /* Table body row styling */
        tbody tr {
            background-color: #f7f8fc;
            box-shadow: 0 2px 8px rgba(92, 42, 157, 0.07);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 12px;
        }
        tbody tr:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(92, 42, 157, 0.15);
            background-color: #eae4fa;
        }
        /* Round corners for first and last td in each row */
        tbody tr td:first-child {
            border-top-left-radius: 12px;
            border-bottom-left-radius: 12px;
        }
        tbody tr td:last-child {
            border-top-right-radius: 12px;
            border-bottom-right-radius: 12px;
        }
        /* Images */
        img {
            width: 60px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        /* Status badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.9rem;
            user-select: none;
        }
        .on-time {
            background-color: #d4edda;
            color: #2f8132;
            box-shadow: 0 0 8px rgba(47, 129, 50, 0.3);
        }
        .late {
            background-color: #ffe1b3;
            color: #a06b00;
            box-shadow: 0 0 8px rgba(160, 107, 0, 0.3);
        }
        .overdue {
            background-color: #f8d7da;
            color: #a71d2a;
            box-shadow: 0 0 10px rgba(167, 29, 42, 0.4);
        }
        /* Buttons */
        button {
            padding: 8px 18px;
            background-color: #349d2aff;
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 30px;
            cursor: pointer;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            user-select: none;
            font-size: 0.95rem;
            box-shadow: 0 4px 12px rgba(92, 42, 157, 0.3);
        }
        button:hover {
            background-color: #cf793fff;
            box-shadow: 0 6px 16px rgba(122, 63, 207, 0.5);
        }
        /* Fine column styling */
        td:last-child {
            font-weight: 600;
            color: #a71d2a;
        }
        /* Responsive */
        @media (max-width: 950px) {
            table, th, td {
                font-size: 0.85rem;
            }
            img {
                width: 50px;
                height: 70px;
            }
            button, .badge {
                font-size: 0.8rem;
                padding: 6px 14px;
            }
        }
        @media (max-width: 600px) {
            /* Make table horizontally scrollable on small screens */
            .container {
                padding: 20px 15px;
            }
            table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
            th, td {
                padding: 10px 12px;
            }
        }
    </style>
</head>
<body>

<h2 class="tb">Borrowed and Returned Books</h2>

<div class="container">
    <a href="Search.html" class="search1"><i class="fas fa-search"></i> Search</a>


<table>
    <tr>
        <th>Image</th>
        <th>Student Name</th>
        <th>Book Title</th>
        <th>Borrowed Date</th>
        <th>Due Date</th>
        <th>Return Date</th>
        <th>Status</th>
        <th>Fine (LKR)</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) {
        $today = new DateTime();
        $due = new DateTime($row['due_date']);
        $return = $row['return_date'] ? new DateTime($row['return_date']) : null;

        // Determine status
        if ($row['status'] === 'borrowed') {
            if ($today > $due) {
                $status = 'Overdue';
            } else {
                $status = 'Borrowed';
            }
        } elseif ($row['status'] === 'returned') {
            if ($return <= $due) {
                $status = 'Returned on Time';
            } else {
                $status = 'Late Returned';
            }
        } else {
            $status = 'Unknown';
        }

        $fine = calculateFine($row['due_date'], $row['return_date']);
        ?>
        <tr>
            <td>
                <?php if (!empty($row['image'])): ?>
                    <img src="../image/<?= htmlspecialchars($row['image']) ?>" alt="Book Image">
                <?php else: ?>
                    No Image
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['borrow_date']) ?></td>
            <td><?= htmlspecialchars($row['due_date']) ?></td>
            <td><?= $row['return_date'] ? htmlspecialchars($row['return_date']) : '-' ?></td>
            <td><?= $status ?></td>
            <td><?= $fine ?></td>
            <td>
                <?php if ($row['status'] === 'borrowed') { ?>
                    <form action="mark.php" method="POST" onsubmit="return confirm('Mark this book as returned?');">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <input type="hidden" name="book_id" value="<?= $row['book_id'] ?>">
    <button type="submit" name="return">Mark as Returned</button>
</form>

                <?php } else {
                    if ($status === 'Returned on Time') {
                        echo '<span class="badge on-time"><i class="fas fa-check-circle"></i> Returned</span>';
                    } elseif ($status === 'Late Returned') {
                        echo '<span class="badge late"><i class="fas fa-exclamation-circle"></i> Returned Late</span>';
                    } else {
                        echo '-';
                    }
                } ?>
            </td>
        </tr>
    <?php } ?>
            </div>
</table>

</body>
</html>
