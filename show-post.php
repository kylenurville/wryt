<?php
session_start();
require_once 'connection.php';

$post = getPost($_GET['post_id']);

function getPost($post_id){
    $conn = dbConnect();
    
    $sql = "SELECT * FROM posts 
            INNER JOIN categories 
            ON categories.category_id = posts.category_id 
            INNER JOIN users 
            ON users.account_id = posts.account_id 
            WHERE post_id = $post_id";

    if($result = $conn->query($sql)){
        return $result->fetch_assoc();
    } else {
        die("Error retrieving post: ". $conn->error);
    }        
}

function deletePost($post_id) {
    $conn = dbConnect();
    $sql = "DELETE FROM posts WHERE post_id = $post_id";

    if ($conn->query($sql)) {
        header("location: posts.php");
        exit;
    } else {
        die("Error deleting the post: " . $conn->error);
    }
}

if (isset($_POST['btn_delete'])) {
    deletePost($_GET['post_id']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Wryt | <?= $post['title'] ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <header>
        <!-- Navbar -->
        <?php 
        if($_SESSION['role'] == "U") {
            include 'user-menu.php';
        } else {
            include 'admin-menu.php';
        }
        ?>

        <!-- Page Title -->
        <div class="bg-amber-600 text-white">
            <div class="max-w-7xl mx-auto px-4 py-8">
                <h2 class="text-5xl font-thin"><i class="fa-solid fa-pen-nib"></i> Post</h2>
            </div>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 py-12 space-y-4">
        <!-- Action buttons -->
        <div class="flex justify-between">
            <a href="posts.php" class=" border border-amber-600 text-amber-600 rounded-md px-4 py-2 hover:bg-amber-600 hover:text-white"><i class="fa-solid fa-arrow-left"></i> Posts</a>

            <div class="flex gap-4">
            <?php if ($post['account_id'] == $_SESSION['account_id']) { ?>
            <a href="edit-post.php?post_id=<?= $_GET['post_id'] ?>" class="border border-amber-600 text-amber-600 rounded-md px-4 py-2 hover:bg-amber-600 hover:text-white">Edit</a>
            
            <form action="" method="post" class="d-inline">
                <button type="submit" class="border border-amber-600 text-amber-600 rounded-md px-4 py-2 hover:bg-amber-600 hover:text-white" name="btn_delete" onclick="return confirm('Are you sure you want to delete this post?')">Delete</button>
            </form>
            <?php } ?>
            </div>
        </div>

        <article class="bg-slate-100 rounded-md p-6">
            <h3 class="text-5xl text-slate-800 font-serif mb-2"><?= $post['title'] ?></h1>

            <div class="flex justify-start gap-6 text-sm text-slate-500 mb-8">
                <p><?= $post['first_name']." ".$post['last_name'] ?></p>

                <p><?= date("F d, Y", strtotime($post['date_posted'])) ?></p>

                <?= $post['category_name'] ?>
            </div>

            <p class="text-lg text-slate-800 text-justify"><?= nl2br($post['message']) ?></p>
        </article>
    </main>
</body>

</html>