<?php
session_start();
include "db.php";

// Redirect if not logged in
if (!isset($_SESSION['librarian'])) {
    header("Location: login.php");
    exit();
}

// Get search & filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

// SQL query
$sql = "SELECT * FROM books WHERE 1";

if ($search != "") {
    $sql .= " AND (title LIKE '%$search%' OR author LIKE '%$search%')";
}

if ($status != "") {
    $sql .= " AND status = '$status'";
}

$sql .= " ORDER BY id DESC";

$result = mysqli_query($conn, $sql);
$total = mysqli_num_rows($result);

// Last updated
$last_query = mysqli_query($conn, "SELECT MAX(created_at) AS last_updated FROM books");
$last_row = mysqli_fetch_assoc($last_query);
$last_updated = $last_row['last_updated'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Book Management</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>Library Book Management</h2>

<a href="insert.php" class="btn primary">+ Add Book</a>
<a href="logout.php" class="btn danger">Logout</a>

<br><br>

<!-- Search -->
<form method="GET">
    <div class="search-bar">
        <input type="text" name="search" placeholder="Search title or author..." value="<?= $search ?>">

        <select name="status">
            <option value="">All Status</option>
            <option value="Available" <?= $status == 'Available' ? 'selected' : '' ?>>Available</option>
            <option value="Borrowed" <?= $status == 'Borrowed' ? 'selected' : '' ?>>Borrowed</option>
        </select>

        <button type="submit">Search</button>
    </div>
</form>

<!-- Table -->
<table>
    <tr>
        <th>Cover</th>
        <th>Title</th>
        <th>Author</th>
        <th>Year</th>
        <th>Genre</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php if ($total == 0): ?>
        <tr>
            <td colspan="7">No books found</td>
        </tr>
    <?php else: ?>
        <?php while ($book = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td>
                <?php if ($book['cover_image'] != "" && file_exists("uploads/" . $book['cover_image'])): ?>
                    <img src="uploads/<?= $book['cover_image'] ?>" class="cover-img">
                <?php else: ?>
                    <div class="no-image">No Image</div>
                <?php endif; ?>
            </td>

            <td><?= $book['title'] ?></td>
            <td><?= $book['author'] ?></td>
            <td><?= $book['year_published'] ?></td>
            <td><?= $book['genre'] ?></td>

            <td>
                <span class="status-badge <?= $book['status'] == 'Available' ? 'status-available' : 'status-borrowed' ?>">
                    <?= $book['status'] ?>
                </span>
            </td>

            <td>
                <a href="view.php?id=<?= $book['id'] ?>" class="btn info">View</a>
                <a href="edit.php?id=<?= $book['id'] ?>" class="btn warn">Edit</a>
                <a href="delete.php?id=<?= $book['id'] ?>" 
                   class="btn danger"
                   onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php endif; ?>
</table>

<br>

<!-- Footer Info -->
<p>Total Books: <b><?= $total ?></b></p>
<p>Last Updated: <?= $last_updated ? $last_updated : 'N/A' ?></p>

</body>
</html>