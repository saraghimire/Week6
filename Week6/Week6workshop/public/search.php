<?php
include 'db.php';
$category = $_GET['category'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Books in Category: <?php echo $category; ?></h2>

<table>
<tr>
    <th>Title</th>
    <th>Author</th>
    <th>Quantity</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM books WHERE category='$category'");
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['title']}</td>
            <td>{$row['author']}</td>
            <td>{$row['quantity']}</td>
          </tr>";
}
?>
</table>

<a href="index.php">⬅ Back</a>

</body>
</html>