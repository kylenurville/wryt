<?php
session_start();
require_once 'connection.php';

function getPosts(){
    $conn = dbConnect();
    $sql = "SELECT * FROM posts 
            INNER JOIN categories 
            ON posts.category_id = categories.category_id 
            INNER JOIN accounts 
            ON posts.account_id = accounts.account_id 
            ORDER BY date_posted DESC";

    if($result = $conn->query($sql)){
        return $result;
    } else {
        die("Error getting all posts: " . $conn->error);
    }
}

function countPosts() {
    $conn = dbConnect();
    $sql = "SELECT COUNT(post_id) AS post_count FROM posts";

    if($result = $conn->query($sql)){
        $result_assoc = $result->fetch_assoc();
        return $result_assoc['post_count'];
    } else {
        die("Error: " . $conn->error);
    }
}

function countCategories(){
    $conn = dbConnect();
    $sql = "SELECT COUNT(category_id) AS category_count FROM categories";

    if($result = $conn->query($sql)){
        $result_assoc = $result->fetch_assoc();
        return $result_assoc['category_count'];
    } else {
        die("Error: " . $conn->error);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Wryt | Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <header>
        <!-- Navbar -->
        <?php include 'admin-menu.php'; ?>

        <!-- Page Title -->
        <div class="bg-indigo-700 text-white">
            <div class="max-w-7xl mx-auto px-4 py-8">
                <h2 class="text-5xl font-thin"><i class="fa-solid fa-user-cog"></i> Dashboard</h2>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="bg-gray-100">
            <div class="max-w-7xl mx-auto px-4 py-8 flex gap-8">
                <a class="w-1/2 border-2 border-amber-600 text-amber-600 text-center font-bold px-4 py-2 rounded-md hover:bg-amber-600 hover:text-white" href="add-post.php"><i class="fa-solid fa-plus-circle"></i> Create Post</a>

                <a class="w-1/2 border-2 border-teal-600 text-teal-600 text-center font-bold px-4 py-2 rounded-md hover:bg-teal-600 hover:text-white" href="categories.php"><i class="fa-solid fa-folder-plus"></i> Create Category</a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-12">

        <h3 class="mb-4 text-xl text-slate-800 font-light uppercase">All Posts</h3>

        <div class="flex gap-6">
            <div class="w-3/4">
                <table class="w-full border border-gray-200">
                    <thead class="bg-slate-900 text-white text-xs font-bold uppercase">
                        <th class="py-4">Title</th>
                        <th class="py-4">Author</th>
                        <th class="py-4">Category</th>
                        <th class="py-4">Date Posted</th>
                        <th></th>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-center">
                        <?php
                        $all_posts = getPosts();

                        if($all_posts->num_rows > 0) {
                            while($post = $all_posts->fetch_assoc()) {
                        ?>
                            <tr>
                                <td class="p-2 text-left"><?= $post['title'] ?></td>
                                <td class="p-2"><?= $post['username'] ?></td>
                                <td class="p-2"><?= $post['category_name'] ?></td>
                                <td class="p-2"><?= date("M d, Y", strtotime($post['date_posted'])) ?></td>
                                <!-- 2026-09-03 14:30:05 -->
                                <td class="p-2">
                                    <a href="show-post.php?post_id=<?= $post['post_id'] ?>" class="border border-slate-900 rounded-md px-4 py-1 inline-block hover:bg-slate-900 hover:text-white"><i class="fa-solid fa-angle-double-right"></i> View</a>
                                </td>
                            </tr>
                        <?php
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="5" class="text-center italic font-bold p-2">
                                    No Records Found
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div> 
            <div class="w-1/4">
                <div class="bg-amber-600 text-white text-center rounded-md p-8 mb-8 space-y-2">
                    <h4 class="text-xl">Posts</h4>
                    <p class="text-3xl font-bold"><i class="fa-solid fa-pen-nib"></i> <?= countPosts(); ?></p>
                    <a href="posts.php" class="border-2 border-white px-4 py-2 uppercase rounded-md inline-block hover:bg-white hover:text-amber-600">View</a>
                </div>
                
                <div class="bg-teal-600 text-white text-center rounded-md p-8 mb-4 space-y-2">
                    <h4 class="text-xl">Categories</h4>
                    <p class="text-3xl font-bold"><i class="far fa-folder"></i> <?= countCategories();?></p>
                    <a href="categories.php" class="border-2 border-white px-4 py-2 uppercase rounded-md inline-block hover:bg-white hover:text-teal-600">View</a>
                </div>
            </div>
        </div>
    </main>
</body>

</html>
