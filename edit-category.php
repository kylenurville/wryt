<?php
session_start();
require_once 'connection.php';
    
function getCategory($category_id) {
    $conn = dbConnect();
    $sql = "SELECT * FROM categories WHERE category_id = $category_id";
    
    if($result = $conn->query($sql)) {
        return $result->fetch_assoc();
    } else {
        die("Error retrieving category: " . $conn->error);
    }
}

function updateCategory($category_id, $category_name){
    $conn = dbConnect();
    $sql = "UPDATE categories SET category_name = '$category_name' WHERE category_id = $category_id";
    
    if($conn->query($sql)) {
        header("location: categories.php");
        exit;
    } else {
        die("Error updating category: " . $conn->error);
    }
}

// Get ID from the URL then query the database.
$category = getCategory($_GET['cat_id']);

if (isset($_POST['btn_update'])) {
    updateCategory($_GET['cat_id'], $_POST['category_name']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Wryt | Update Category</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <header>
        <!-- Navbar -->
        <?php include 'admin-menu.php'; ?>

        <!-- Page Title -->
        <div class="bg-teal-600 text-white">
            <div class="max-w-7xl mx-auto px-4 py-8">
                <h2 class="text-5xl font-thin"><i class="fa-solid fa-folder"></i> Category</h2>
            </div>
        </div>
    </header>

    <main class="max-w-md mx-auto px-4 py-12">
        <!-- Form -->
        <form method="post" class="flex items-center justify-center gap-4">
            <label for="category-name" class="shrink-0">Category Name</label>
            <input type="text" name="category_name" id="category-name" class="border border-gray-300 p-2 rounded-md" value="<?= $category['category_name'] ?>" required autofocus>
            <button type="submit" name="btn_update" class="bg-teal-600 text-white font-bold uppercase px-4 py-2 rounded-md hover:bg-teal-700">Update</button>
        </form>
    </main>
</body>

</html>