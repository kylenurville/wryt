<?php
session_start();
require_once 'connection.php';

function getPosts() {
    $conn = dbConnect();

    // Only show posts created by the logged-in user.
    // There is no condition if an Admin is logged in.
    $condition = "";

    if ($_SESSION['role'] === 'U') {
        $account_id = $_SESSION['account_id'];
        $condition = "WHERE posts.account_id = $account_id";
    }

    $sql = "SELECT * FROM posts 
            INNER JOIN categories 
            ON posts.category_id = categories.category_id
            INNER JOIN accounts
            ON posts.account_id = accounts.account_id
            $condition
            ORDER BY date_posted DESC";

    if($result = $conn->query($sql)){
        return $result;
    } else {
        die("Error retrieving posts: " . $conn->error);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Wryt | Post</title>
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

    <main class="max-w-7xl mx-auto px-4 py-12">
        <div class="text-right mb-4">
            <a href="add-post.php" class="border-2 border-amber-600 text-amber-600 font-bold rounded-md px-4 py-1 inline-block hover:bg-amber-600 hover:text-white"><i class="fa-solid fa-edit"></i> Create Post</a>
        </div>
        <table class="w-full border border-gray-200">
            <thead class="bg-slate-900 text-white text-xs font-bold uppercase">
                <th class="py-4">#</th>
                <th class="py-4">Title</th>
                <th class="py-4">Author</th>
                <th class="py-4">Category</th>
                <th class="py-4">Date Posted</th>
                <th></th>
            </thead>
            <tbody class="divide-y divide-gray-200 text-center">
                <?php
                $all_posts = getPosts();

                if ($all_posts->num_rows > 0) {
                    while ($post = $all_posts->fetch_assoc()) {
                ?>
                    <tr>
                        <td class="p-2"><?= $post['post_id'] ?></td>
                        <td class="p-2 text-left"><?= $post['title'] ?></td>
                        <td class="p-2"><?= $post['username'] ?></td>
                        <td class="p-2"><?= $post['category_name'] ?></td>
                        <td class="p-2"><?= date("M d, Y", strtotime($post['date_posted'])) ?></td>
                        <td class="p-2">
                            <a href="show-post.php?post_id=<?= $post['post_id'] ?>" class="border border-slate-900 rounded-md px-4 py-1 inline-block hover:bg-slate-900 hover:text-white"><i class="fa-solid fa-angle-double-right"></i> View</a>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="6" class="text-center italic font-bold p-2">
                            No Records Found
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