<nav class="bg-indigo-50 text-indigo-800">
    <div class="max-w-7xl mx-auto p-4">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-8">
                <!-- Brand -->
                <a href="profile.php" class="font-bold text-2xl uppercase">Bloggen</a>

                <!-- Links -->
                <ul class="flex gap-5">
                    <li><a href="posts.php">My Posts</a></li>
                    <li><a href="add-post.php">Create Post</a></li>
                </ul>
            </div>

            <!-- Links -->
            <ul class="flex gap-5">
                <li><a href="profile.php"><i class="fa-solid fa-user"></i> Welcome <?= $_SESSION['full_name'] ?></a></li>
                <li><a href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a></li>
            </ul>
            </div>
        </div>
    </div>
</nav>
