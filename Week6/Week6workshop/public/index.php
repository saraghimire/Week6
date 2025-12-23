<?php include 'db.php'; ?>  
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management Sysstem</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Add New Book</h2>
    <form action='add_book.php' method='post'>
        <input type='text' name='title' placeholder='Title'>
        <input type='text' name='author' placeholder='Author'>
        <input type='text' name='category' placeholder='Category'>
        <input type='number' name='quantity' placeholder='Quantity'>
        <button>Add Book</button>
    </form>

<hr>
<h2>Search Books By category</h2>
    <form action='search.php' method='get'>
        <input type='text' name='category' placeholder='Search by category'>
        <button type='submit'> Search</button>
    </form>
<hr>

<h2>Book List</h2>
    <table border='1'>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Actions</th>
        </tr>
        <?php
        $sql = "SELECT * FROM books";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                    <td>{$row['book_id']}</td>
                    <td>{$row['title']}</td>
                    <td>{$row['author']}</td>
                    <td>{$row['category']}</td>
                    <td>{$row['quantity']}</td>
                    <td>
                        <a href='delete_book.php?id={$row['book_id']}'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>