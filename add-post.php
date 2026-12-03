<?php
session_start();
require_once 'connection.php';

function getCategories() {
    $conn = dbConnect();
    $sql = "SELECT * FROM categories ORDER BY category_name";
    
    if($result = $conn->query($sql)){
        return $result;
    } else {
        die("Error retrieving categories: " . $conn->error);
    }
}

function addPost($author_id, $title, $date_posted, $category_id, $message) {
    $conn = dbConnect();
    
    // Optional: If $title or $message contains single quotes or double quotes.
    $title = $conn->real_escape_string($title);
    $message = $conn->real_escape_string($message);

    $sql = "INSERT INTO posts (title, `message`, date_posted, category_id, account_id) VALUES ('$title','$message', '$date_posted', $category_id, $author_id)";
    
    if($conn->query($sql)){
        // Redirect to show-post.
        $post_id = $conn->insert_id;
        header("location: show-post.php?post_id=$post_id");
        exit;
    }else{
        die("Error creating post: " . $conn->error);
    }
}


if(isset($_POST['btn_post'])) {
    $author_id      = $_SESSION['account_id'];
    $title          = $_POST['title'];
    $date_posted    = $_POST['date_posted'];
    $category_id    = $_POST['category_id'];
    $message        = $_POST['message'];

    addPost($author_id, $title, $date_posted, $category_id, $message);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Wryt | Create Post</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <header>
        <!-- Navbar -->
        <?php
        if($_SESSION['role'] == 'U') {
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

    <main class="max-w-md mx-auto px-4 py-12">
        <h3 class="text-3xl text-center uppercase mb-4 font-thin"><span class="font-black">Create</span> Post</h3>
        
        <!-- Form -->
        <form method="post" class="space-y-4">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="w-full p-2 border border-gray-300 rounded-md" required autofocus>

            <label for="date-posted">Date Posted</label>
            <input type="date" name="date_posted" id="date-posted" class="w-full p-2 border border-gray-300 rounded-md" required>

            <label for="category">Category</label>
            <select name="category_id" id="category" class="w-full p-2 border border-gray-300 rounded-md" required>
                <?php
                $all_categories = getCategories();

                if($all_categories->num_rows > 0) {
                ?>
                    <option value="" hidden>Select category</option>
                    <?php while($category = $all_categories->fetch_assoc()) { ?>
                        <option value="<?= $category['category_id'] ?>">
                            <?= $category['category_name'] ?>
                        </option>
                    <?php } ?>
                <?php
                } else {
                ?>
                    <option value="" hidden>No Category Found</option>
                <?php
                }
                ?>
            </select>

            <label for="message">Message</label>
            <textarea name="message" id="message" class="w-full p-2 border border-gray-300 rounded-md" rows="7" placeholder="Write here..."></textarea>
            
            <div class="flex gap-4">
                <a href="posts.php" class="w-1/2 text-center border border-amber-600 text-amber-600 font-bold uppercase rounded-md px-4 py-2 hover:bg-amber-700 hover:border-amber-700 hover:text-white"><i class="fa-solid fa-arrow-left"></i> Cancel</a>
                <button type="submit" name="btn_post" class="w-1/2 bg-amber-600 text-white font-bold uppercase rounded-md px-4 py-2 hover:bg-amber-700">Post</button>
            </div>

        </form>
    </main>
</body>

</html>