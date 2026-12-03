<?php
session_start();
require_once "connection.php";

function deleteAccount($password) {
    $conn = dbConnect();
    
    $account_id = $_SESSION['account_id'];
    $db_password = getPassword($account_id);

    if (password_verify($password, $db_password)) {
        
        $tables = ['users', 'accounts', 'posts'];

        foreach($tables as $table){
            $sql = "DELETE FROM $table WHERE account_id = $account_id";

            if(!$conn->query($sql)){
                die("Error from $table table: " . $conn->error);
            }
        }

        header("location: logout.php");
        exit;
        
    } else {
        return "Incorrect password.";
    }
}

function getPassword($account_id) {
    $conn = dbConnect();

    $sql = "SELECT `password` FROM accounts WHERE account_id = $account_id";

    if($result = $conn->query($sql)) {
        $row = $result->fetch_assoc();
        return $row['password'];
    }
}

$error_message = "";

if (isset($_POST['btn_delete_account'])) {
    $password = $_POST['password'];
    $error_message = deleteAccount($password);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Wryt | Delete Account</title>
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
        <div class="bg-stone-600 text-white">
            <div class="max-w-7xl mx-auto px-4 py-8">
                <h2 class="text-5xl font-thin"><i class="fa-solid fa-user"></i> Profile</h2>
            </div>
        </div>
    </header>

    <main class="max-w-md mx-auto px-4 py-12 space-y-4">
        
        <div class="space-y-1">
            <h3 class="text-3xl text-center uppercase font-thin"><span class="font-black">Delete</span> Account</h2>
            <p class="text-sm text-gray-500 text-center">This will permanently remove your profile, login account, and all of your blog posts.</p>
        </div>

        <form method="post" class="space-y-4">
            <?php if($error_message){ ?>
                <p class="text-red-500 text-center font-bold">
                    <i class="fa-regular fa-circle-xmark"></i> <?= $error_message ?>
                </p>
            <?php } ?>
                    
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="w-full p-2 border border-gray-300 rounded-md" placeholder="Enter password to confirm" required autofocus>

            <div class="flex gap-4">
                <a href="profile.php" class="w-1/2 text-center border border-stone-600 text-stone-600 font-bold uppercase rounded-md px-4 py-2 hover:bg-stone-700 hover:border-stone-700 hover:text-white">
                    <i class="fa-solid fa-arrow-left"></i> Cancel
                </a>
                
                <button type="submit" name="btn_delete_account" class="w-1/2 bg-stone-600 text-white font-bold uppercase rounded-md px-4 py-2 hover:bg-stone-700"><i class="fa-solid fa-triangle-exclamation"></i> Delete</button>
            </div>
        </form>
    </main>
</body>
</html>