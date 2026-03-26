<?php
$servername = "127.0.1.15"; 
$username = "root";
$password = ""; 
$dbname = "users"; 
$port = 3306;

$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

$sql = "SELECT full_name, phone_number FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Users</title>
</head>
<body>

<div style="width: 500px;">
    <h2 class="mb-4 text-center">Users List</h2>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Ism</th>
                <th>Telefon</th>
            </tr>
        </thead>
        <tbody>
            <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
    ?>
       <?php
            echo "<tr>";
            echo "<td>".$row['full_name']."</td>"; 
            echo "<td>".$row['phone_number']."</td>";
            echo "</tr>";
        ?>
    <?php
        }
    } 
    ?>
        </tbody>
    </table>
</div>

</body>
</html>
