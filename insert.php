<?php
session_start();

// Security (given)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION['librarian'])) {
    header("Location: login.php");
    exit();
}

include "db.php";

// INSERT PROCESS
if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $author = $_POST['author'];
    $year = $_POST['year_published'];
    $genre = $_POST['genre'];
    $isbn = $_POST['isbn'];
    $publisher = $_POST['publisher'];
    $location = $_POST['location'];
    $status = $_POST['status'];

    // IMAGE UPLOAD
    $cover_name = $_FILES['cover']['name'];
    $cover_tmp = $_FILES['cover']['tmp_name'];

    if ($cover_name != "") {
        move_uploaded_file($cover_tmp, "uploads/" . $cover_name);
    }

    // INSERT QUERY
    $sql = "INSERT INTO books 
            (title, author, year_published, genre, isbn, publisher, location, status, cover_image, created_at)
            VALUES 
            ('$title','$author','$year','$genre','$isbn','$publisher','$location','$status','$cover_name', NOW())";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Book</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="wrapper">

    <!-- HEADER -->
    <div class="header">
        <h2>Add New Book</h2>
        <div class="header-actions">
            <a class="btn" href="index.php">&larr; Back</a>
        </div>
    </div>

    <div class="card">

        <!-- FORM -->
        <form method="post" enctype="multipart/form-data" class="form-grid">

            <div class="form-field">
                <label>Title</label>
                <input type="text" name="title" required placeholder="e.g. Clean Code">
            </div>

            <div class="form-field">
                <label>Author</label>
                <input type="text" name="author" required placeholder="e.g. Robert C. Martin">
            </div>

            <div class="form-field">
                <label>Year Published</label>
                <input type="text" name="year_published" required placeholder="e.g. 2008">
            </div>

            <div class="form-field">
                <label>Genre</label>
                <input type="text" name="genre" required placeholder="e.g. Technology">
            </div>

            <div class="form-field">
                <label>ISBN</label>
                <input type="text" name="isbn" required placeholder="e.g. 978-967-232-1234">
            </div>

            <div class="form-field">
                <label>Publisher</label>
                <input type="text" name="publisher" required placeholder="e.g. Pearson">
            </div>

            <div class="form-field">
                <label>Location / Shelf</label>
                <input type="text" name="location" required placeholder="e.g. R1-S3-A12">
            </div>

            <div class="form-field">
                <label>Status</label>
                <select name="status">
                    <option value="Available">Available</option>
                    <option value="Borrowed">Borrowed</option>
                </select>
            </div>

            <div class="form-field" style="grid-column:1/-1">
                <label>Book Cover</label>
                <input type="file" name="cover">
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" class="btn primary">Save</button>
                <a href="index.php" class="btn">Cancel</a>
            </div>

        </form>

    </div>

</div>

</body>
</html>