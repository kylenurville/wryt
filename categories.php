<?php
session_start();
require_once 'connection.php';

function getCategories() {
    $conn = dbConnect();
    $sql = "SELECT * FROM categories";
    
    if($result = $conn->query($sql)){
        return $result;
    } else {
        die("Error retrieving categories: " . $conn->error);
    }
}

function addCategory($category_name) {
    $conn = dbConnect();
    $sql = "INSERT INTO categories (category_name) VALUES ('$category_name')";

    if($conn->query($sql)) {
        return true;
    } else {
        die("Error adding a new category: " . $conn->error);
    }
}

function deleteCategory($category_id) {
    $conn = dbConnect();
    $sql = "DELETE FROM categories WHERE category_id = $category_id";

    if ($conn->query($sql)) {
        return true;
    } else {
        die("Error deleting the category: " . $conn->error);
    }
}

// To show feedback message if the category has been saved or deleted successfully.
$success_message = "";

if(isset($_POST['btn_add'])) {
    $category_name = $_POST['category_name'];

    if (addCategory($category_name)) {
        $success_message = "<i class='fa-solid fa-check'></i> Category added successfully.";
    }
}

if (isset($_POST['btn_delete'])) {
    $category_id = $_POST['btn_delete'];

    if (deleteCategory($category_id)) {
        $success_message = "<i class='fa-regular fa-trash-can'></i> Category deleted successfully.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Wryt | Category</title>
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

    <main class="max-w-md mx-auto px-4 py-12 space-y-12">
        <!-- Success Message -->
        <?php if($success_message){ ?>
            <p class="text-teal-600 text-center font-bold">
                <?= $success_message ?>
            </p>
        <?php } ?>

        <!-- Form -->
        <form method="post" class="flex items-center justify-center gap-4">
            <label for="category-name">Category Name</label>
            <input type="text" name="category_name" id="category-name" class="border border-gray-300 p-2 rounded-md" required autofocus>
            <button type="submit" name="btn_add" class="bg-teal-600 text-white font-bold uppercase px-4 py-2 rounded-md hover:bg-teal-700">Add</button>
        </form>
        
        <!-- Table -->
        <table class="w-full border border-gray-200">
            <thead class="bg-slate-900 text-white text-xs font-bold uppercase">
                <th class="py-4">Category ID</th>
                <th class="py-4">Category Name</th>
                <th></th>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php
                $all_categories = getCategories();
                if($all_categories->num_rows > 0) {
                    while($category = $all_categories->fetch_assoc()){
                ?>

                    <tr>
                        <td class="p-2 text-center"><?= $category['category_id'] ?></td>
                        <td class="p-2"><?= $category['category_name'] ?></td>
                        <td class="p-2 flex justify-center gap-2">
                            <a href="edit-category.php?cat_id=<?= $category['category_id'] ?>" class="border border-teal-600 text-teal-600 rounded-md px-4 py-1 inline-block hover:bg-teal-600 hover:text-white">Edit</a>
                        
                            <form action="" method="post">
                                <button type="submit" class="border border-teal-600 text-teal-600 rounded-md px-4 py-1 inline-block hover:bg-teal-600 hover:text-white" name="btn_delete" value="<?= $category['category_id'] ?>" onclick="return confirm('Are you sure you want to delete <?= $category['category_name'] ?>?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                
                <?php
                    }
                } else {
                ?>

                    <tr>
                        <td colspan="3">
                            <p class="text-center italic font-bold p-2">No Records Found</p>
                        </td>
                    </tr>

                <?php
                }
                ?>
            </tbody>
        </table>
    </main>
</body>

</html>