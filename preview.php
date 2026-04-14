<?php
include('./conn.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Users Table</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>

/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* BODY */
body {
    background: #f5f5f3;
    font-family: 'Montserrat', sans-serif;
    overflow-x: hidden;
}

/* DASHBOARD */
.dashboard {
    display: flex;
}

/* SIDEBAR */
.sidebar {
    width: 220px;
    height: 100vh;
    background: #000;
    color: #fff;
    padding: 30px 20px;

    position: fixed;
    top: 0;
    left: 0;
    z-index: 1000;

    display: flex;
    flex-direction: column;
}

/* SIDEBAR TITLE */
.sidebar h4 {
    font-size: 12px;
    letter-spacing: 4px;
    margin-bottom: 40px;
    text-transform: uppercase;
}

.sidebar h4::after {
    content: "";
    display: block;
    width: 60px;
    height: 1px;
    background: #fff;
    margin-top: 8px;
}

/* SIDEBAR LINKS */
.sidebar a {
    display: block;
    color: #fff !important;
    text-decoration: none;
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 20px;
    transition: 0.3s;
    position: relative;
}

.sidebar a:hover {
    opacity: 0.6;
    transform: translateX(4px);
}

.sidebar a::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -4px;
    width: 0;
    height: 1px;
    background: #fff;
    transition: 0.3s;
}

.sidebar a:hover::after {
    width: 40px;
}

/* BOTTOM BUTTON */
.sidebar-bottom {
    margin-top: auto;
}

.sidebar-bottom .btn-back {
    width: 100%;
    color: #fff !important;
    border: 1px solid #fff !important;
    border-radius: 0 !important; /* sharp */
}

.sidebar-bottom .btn-back:hover {
    background: #fff !important;
    color: #000 !important;
}

/* MAIN CONTENT */
.main-content {
    margin-left: 220px;
    width: calc(100% - 220px);
    padding: 40px;
}

/* CARD */
.card {
    border: none;
    background: transparent;
    animation: fadeIn 0.6s ease;
}

/* TITLE WITH UNDERLINE */
h3 {
    font-size: 13px;
    letter-spacing: 4px;
    font-weight: 500;
    position: relative;
    margin-bottom: 25px;
}

h3::after {
    content: "";
    display: block;
    width: 70px;
    height: 1px;
    background: #000;
    margin-top: 6px;
}

/* TABLE */
.table {
    border-collapse: collapse;
}

/* HEADER */
.table thead th {
    background: #000 !important;
    color: #fff !important;
    font-size: 10px;
    letter-spacing: 2px;
    border: none !important;
    padding: 14px;
}

/* BODY */
.table tbody td {
    font-size: 11px;
    padding: 14px;
    border-bottom: 1px solid #ddd;
}

.table tbody tr:hover {
    background: #f2f2f2;
}

/* BUTTONS (SHARP + CLEAN) */
.btn-warning,
.btn-danger {
    background: transparent !important;
    border: 1px solid #000 !important;
    color: #000 !important;
    font-size: 10px;
    letter-spacing: 2px;
    padding: 6px 12px;
    border-radius: 0 !important; /* 🔥 SHARP EDGES */
    transition: 0.25s ease;
}

.btn-warning:hover,
.btn-danger:hover {
    background: #000 !important;
    color: #fff !important;
    transform: translateY(-2px);
}

/* SMALL BUTTON */
.btn-sm {
    font-size: 10px !important;
    letter-spacing: 1px;
    padding: 6px 10px;
}

/* ICON FIX */
.bi {
    margin-right: 5px;
}

/* ANIMATION */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

</style>

</head>

<?php
$query = "select * from loginregister.users";
$result = mysqli_query($connection, $query);
?>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div>
            <h4>DASHBOARD</h4>

            <a href="#"><i class="bi bi-house"></i> HOME</a>
            <a href="#"><i class="bi bi-people"></i> USERS</a>
            <a href="./index.php"><i class="bi bi-person-plus"></i> ADD USERS</a>
            <a href="#"><i class="bi bi-gear"></i> SETTINGS</a>
        </div>

        <div class="sidebar-bottom">
            <a href="./index.php" class="btn btn-back">
                REGISTER
            </a>

            <a href="./adminlogin.php" class="btn btn-back">
                LOGIN
            </a>
        </div>
    </div>

    <!-- MAIN -->
    <div class="main-content">

        <div class="card p-4">

            <h3>ALL USERS DATA</h3>

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>FULL NAME</th>
                            <th>EMAIL</th>
                            <th>PASSWORD</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>

<?php
while ($row = mysqli_fetch_assoc($result)) {
echo "
<tr>
<td>{$row['id']}</td>
<td>{$row['fullname']}</td>
<td>{$row['email']}</td>
<td>{$row['password']}</td>

<td>
<a href='./update.php?id={$row['id']}' class='btn btn-sm btn-warning bi-pencil'>Edit</a>

<a href='./delete.php?deleteid={$row['id']}' 
class='btn btn-sm btn-danger bi-trash '
onclick='return confirm(\"Delete user?\")'>
Delete
</a>
</td>
</tr>
";
}
?>

                    </tbody>
                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>