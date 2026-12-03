<?php
session_start();
require_once 'connection.php';
 
function changePassword($current_password, $new_password, $confirm_new){
    $conn = dbConnect();
    
    $account_id = $_SESSION['account_id'];
    $db_password = getPassword($account_id);

    if (password_verify($current_password, $db_password)) {
        if ($new_password === $confirm_new) {
            if($current_password !== $new_password) {
                $new_password = password_hash($new_password, PASSWORD_DEFAULT);
    
                $sql = "UPDATE accounts SET `password` = '$new_password' WHERE account_id = $account_id";
                
                if($conn->query($sql)){
                    header("location: profile.php");
                    exit;
                } else {
                    die("Error updating password: " . $conn->error);
                }
            } else {
                return "The new password must not match the old password.";
            }
        } else {
            return "New Password and Confirm Password do not match.";
        }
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

if (isset($_POST['btn_update_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_new = $_POST['confirm_new'];

    $error_message = changePassword($current_password, $new_password, $confirm_new);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Wryt | Change Password</title>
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

        <h3 class="text-3xl text-center uppercase font-thin"><span class="font-black">Change</span> Password</h2>
        
        <form method="post" class="space-y-4">
            <?php if($error_message){ ?>
                <p class="text-red-500 text-center font-bold mb-4">
                    <i class='fa-regular fa-circle-xmark'></i> <?= $error_message ?>
                </p>
            <?php } ?>

            <label for="current-password">Current Password</label>
            <input type="password" name="current_password" id="current-password" class="w-full p-2 border border-gray-300 rounded-md" required autofocus>
            
            <label for="new-password">New Password</label>
            <input type="password" name="new_password" id="new-password" class="w-full p-2 border border-gray-300 rounded-md" minlength="8" required>
            
            <label for="conf-new">Confirm New Password</label>
            <input type="password" name="confirm_new" id="conf-new" class="w-full p-2 border border-gray-300 rounded-md" minlength="8" required>
            
            <div class="flex gap-4">
                <a href="profile.php" class="w-1/2 text-center border border-stone-600 text-stone-600 font-bold uppercase rounded-md px-4 py-2 hover:bg-stone-700 hover:border-stone-700 hover:text-white">
                    <i class="fa-solid fa-arrow-left"></i> Cancel
                </a>
                <button type="submit" name="btn_update_password" class="w-1/2 bg-stone-600 text-white font-bold uppercase rounded-md px-4 py-2 hover:bg-stone-700"><i class="fa-solid fa-key"></i> Update</button>
            </div>
        </form>
    </main>
</body>
</html>