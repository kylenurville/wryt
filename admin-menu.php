<nav class="bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto p-4">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-8">
                <!-- Brand -->
                <a href="dashboard.php" class="font-bold text-2xl uppercase">Wryt</a>

                <!-- Links -->
                <ul class="flex gap-5">
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="posts.php">Posts</a></li>
                    <li><a href="users.php">Users</a></li>
                    <li><a href="categories.php">Categories</a></li>
                </ul>
            </div>

            <!-- Links -->
            <ul class="flex gap-5">
                <li><a href="profile.php"><i class="fa-solid fa-user"></i> Welcome <?= $_SESSION['full_name'] ?></a></li>
                <li><a href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</nav>