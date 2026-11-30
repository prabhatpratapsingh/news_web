<?php
require_once "connection.php";

$query = "SELECT * FROM `admin` ORDER BY id ASC";
$result = mysqli_query($connection, $query);

if(isset($_POST["search"])){
    $search = $_POST["search"];

    $query = "SELECT * FROM `admin` WHERE sname LIKE '%$search%' OR email LIKE '%$search%' 
    OR  id LIKE '%$search%' ORDER BY id ASC";
    $result = mysqli_query($connection, $query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Users - The Daily News</title>
    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <style>
       
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Arial', sans-serif;
    background: #f7f7f7;
    color: #222;
    min-height: 100vh;
    padding: 55px 30px;
}

/* Page Heading */
h1 {
    text-align: center;
    font-family: Georgia, serif;
    font-size: 32px;
    font-weight: bold;
    letter-spacing: 1px;
    color: #111;
    margin-bottom: 40px;
}

h1::after {
    content: "";
    display: block;
    width: 65px;
    height: 4px;
    background: #d71920;
    margin: 15px auto 0;
    border-radius: 5px;
}

/* Table Container */
.table-container {
    max-width: 1200px;
    margin: 0 auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    overflow-x: auto;
    border: 1px solid #eee;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

/* Table Header */
th {
    background: #111;
    color: #fff;
    padding: 18px 20px;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    white-space: nowrap;
}

th:first-child {
    border-radius: 6px 0 0 6px;
}

th:last-child {
    border-radius: 0 6px 6px 0;
}

/* Table Data */
td {
    padding: 15px 20px;
    font-size: 15px;
    color: #444;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

/* Row Hover */
tbody tr {
    transition: background 0.2s ease;
}

tbody tr:hover {
    background: #fff5f5;
}

/* Profile Image */
.profile {
    width: 43px;
    height: 43px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #eee;
    display: block;
}

/* Action Buttons */
.delete-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: #d71920;
    color: white;
    text-decoration: none;
    border-radius: 7px;
    font-size: 17px;
    transition: all 0.25s ease;
    margin-right: 5px;
}

.delete-button:hover {
    background: #111;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(215, 25, 32, 0.2);
}

/* Empty Table */
.empty {
    text-align: center;
    padding: 35px;
    color: #888;
    font-size: 15px;
}

/* Responsive Design */
@media (max-width: 768px) {
    body {
        padding: 30px 12px;
    }

    h1 {
        font-size: 23px;
        margin-bottom: 25px;
    }

    .table-container {
        padding: 12px;
    }

    th, td {
        padding: 12px;
        font-size: 13px;
    }

    .delete-button {
        width: 35px;
        height: 35px;
    }
}
/* Top Navigation */
.top-bar {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* Home Button */
.home-button {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 11px 20px;
    background: #111;
    color: white;
    text-decoration: none;
    border-radius: 7px;
    font-size: 14px;
    font-weight: bold;
    transition: 0.3s;
}

.home-button:hover {
    background: #d71920;
    transform: translateY(-2px);
}

/* Search Box */
.search-box {
    display: flex;
    align-items: center;
    background: white;
    border: 1px solid #ddd;
    border-radius: 7px;
    overflow: hidden;
    width: 280px;
    transition: 0.3s;
}

.search-box:focus-within {
    border-color: #d71920;
    box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.08);
}

.search-box input {
    width: 100%;
    padding: 12px 14px;
    border: none;
    outline: none;
    font-size: 14px;
    background: transparent;
}

.search-button {
    height: 42px;
    width: 45px;
    flex-shrink: 0;
    border: none;
    background: #d71920;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.search-button:hover {
    background: #111;
}

/* Mobile */
@media(max-width: 500px) {
    .top-bar {
        gap: 10px;
    }

    .home-button {
        padding: 11px 13px;
    }

    .search-box {
        width: 210px;
    }
}

    </style>
</head>

<body>
   
   
<div class="top-bar">

   
    <a href="front.php" class="home-button">
        <i class="bi bi-house-door-fill"></i>
        Home
    </a>
     <a href="register.php" class="home-button">
        <i class="bi bi-house-door-fill"></i>
        Add new
    </a>
     <a href="admin_panel.php" class="home-button">
        <i class=""></i>
        Refresh
    </a>
  <form method="POST" action="" class="search-box">
     
    <div class="search-box">
        <input type="text" id="searchInput" name="search" placeholder="Search admins...">
        <button type="submit" class="search-button">
            <i class="bi bi-search"></i>
        </button>
         <br> 
    </div>
   


</form> 
</div>  

    <h1>THE DAILY NEWS - REGISTERED ADMINS</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Profile Image</th>
                    <th>Full Name</th>
                    <th>Email</th>
                      <th>Action</th>
                      <th>About</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($row['id']) ?>
                            </td>

                           <td>
    <?php if (!empty($row['image']) && file_exists($row['image'])): ?>

        <img
            class="profile"
            src="<?= htmlspecialchars($row['image']) ?>"
            alt="Admin Profile">

    <?php else: ?>

        <img
            class="profile"
            src="./images/image.png"
            alt="Default Profile">

    <?php endif; ?>
</td>

                            <td>
                                <?= htmlspecialchars($row['sname']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['email']) ?>
                            </td>
                             <td>
                               <a
                href="delete_admins.php?id=<?= htmlspecialchars($row['id']) ?>"
                class="delete-button">

                <i class="bi bi-trash"> </i>

            </a>
            <!-- <a
                href="edit_admins.php?id=<?= htmlspecialchars($row['id']) ?>"
                class="delete-button"> edit

                <i class="bi bi-pencil"></i>

            </a> -->
                            </td>
                             <td>
                              <a
                href="view_admins.php?id=<?= htmlspecialchars($row['id']) ?>"
                class="delete-button">

                <i class="bi bi-eye"></i>

            </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="4" class="empty">
                            No records found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>

</html>