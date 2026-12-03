<?php
session_start();
include "connection.php";
    
$user = getUser($_SESSION['account_id']);

function updateProfile($first_name, $last_name, $address, $contact_number, $username, $avatar_name, $avatar_tmp){
    $conn = dbConnect();
    $account_id = $_SESSION['account_id'];

    // Update profile
    $sql = "UPDATE accounts INNER JOIN users ON users.account_id = accounts.account_id
            SET users.first_name = '$first_name',
                users.last_name = '$last_name',
                users.address = '$address',
                users.contact_number = '$contact_number',
                accounts.username = '$username'
            WHERE accounts.account_id = $account_id";

    if($conn->query($sql)) {
        // Update session variable
        $_SESSION['full_name'] = "$first_name $last_name";

        // New avatar
        if(!empty($avatar_name)) {
            $destination = "images/$avatar_name";
            move_uploaded_file($avatar_tmp, $destination);
            
            $sql_avatar = "UPDATE users SET avatar = '$avatar_name' WHERE account_id = $account_id";
            if(!$conn->query($sql_avatar)){
                die("Error updating the avatar: " . $conn->error);
            }
        }

        return true;

    } else {
        die("Error updating profile: " . $conn->error);
    }
}

function deleteAvatar(){
    $conn = dbConnect();
    $account_id = $_SESSION['account_id'];

    // Get current avatar filename
    $sql = "SELECT avatar FROM users WHERE account_id = $account_id";

    if ($result = $conn->query($sql)) {
        $user = $result->fetch_assoc();
        $avatar_path = "images/" . $user['avatar'];

        // Delete avatar file
        if (!empty($user['avatar']) && file_exists($avatar_path)) {
            unlink($avatar_path);
        }

        // Remove avatar from database
        $sql = "UPDATE users SET avatar = NULL WHERE account_id = $account_id";
        if ($conn->query($sql)) {
            return true;
        } else {
            die("Error deleting avatar: " . $conn->error);
        }
        
    } else {
        die("Error retrieving avatar: " . $conn->error);    
    }
}

function getUser($account_id){
    $conn = dbConnect();
    $sql = "SELECT * FROM accounts 
            INNER JOIN users 
            ON accounts.account_id = users.account_id 
            WHERE accounts.account_id = $account_id";

    if($result = $conn->query($sql)) {
        return $result->fetch_assoc();
    } else {
        die("Error retrieving user: " . $conn->error);
    }
}

$success_message = "";

if (isset($_POST['btn_update'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $address = $_POST['address'];
    $contact_number = $_POST['contact_number'];
    $username = $_POST['username'];

    $avatar_name = $_FILES['avatar']['name'];
    $avatar_tmp = $_FILES['avatar']['tmp_name'];

    if (updateProfile($first_name, $last_name, $address, $contact_number, $username, $avatar_name, $avatar_tmp)){
        $success_message = "Profile updated successfully.";
    }
}

if (isset($_POST['btn_delete_avatar'])) {
    if (deleteAvatar()) {
        $success_message = "Avatar deleted successfully.";
        $user = getUser($_SESSION['account_id']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wryt | Profile</title>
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
        <div class="bg-stone-600 text-white">
            <div class="max-w-7xl mx-auto px-4 py-8">
                <h2 class="text-5xl font-thin"><i class="fa-solid fa-user"></i> Profile</h2>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="bg-gray-100">
            <div class="max-w-7xl mx-auto px-4 py-8 flex gap-8">
                <a class="w-1/2 border-2 border-stone-600 text-stone-600 text-center font-bold py-2 rounded-md hover:bg-stone-600 hover:text-white" href="change-password.php">
                    <i class="fa-solid fa-key"></i> Change Password
                </a>

                <a class="w-1/2 border-2 border-stone-600 text-stone-600 text-center font-bold py-2 rounded-md hover:bg-stone-600 hover:text-white" href="delete-account.php">
                    <i class="me-1 fa-solid fa-trash-alt"></i> Delete Account
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-12 space-y-12">
        <!-- Success Message -->
        <?php if($success_message){ ?>
            <p class="text-green-600 text-center font-bold">
                <i class="fa-solid fa-check"></i> <?= $success_message ?>
            </p>
        <?php } ?>

        <form method="post" enctype="multipart/form-data">
            <div class="flex gap-8">
                <div class="w-2/3 space-y-4">
                    <div class="flex gap-6">
                        <div class="w-1/2">
                            <label for="first-name">First Name</label>
                            <input type="text" name="first_name" id="first-name" class="w-full p-2 border border-gray-300 rounded-md" required autofocus value="<?= $user['first_name'] ?>">
                        </div>
                        <div class="w-1/2">
                            <label for="last-name">Last Name</label>
                            <input type="text" name="last_name" id="last-name" class="w-full p-2 border border-gray-300 rounded-md" required value="<?= $user['last_name'] ?>">
                        </div>
                    </div>
                    
                    <label for="address">Address</label>
                    <input type="text" name="address" id="address" class="w-full p-2 border border-gray-300 rounded-md" required value="<?= $user['address'] ?>">
                    
                    <label for="contact-number">Contact Number</label>
                    <input type="text" name="contact_number" id="contact-number" class="w-full p-2 border border-gray-300 rounded-md" required value="<?= $user['contact_number'] ?>">
                    
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="w-full p-2 border border-gray-300 rounded-md" maxlength="15" required value="<?= $user['username'] ?>">

                    <button type="submit" name="btn_update" class="w-full bg-stone-600 text-white font-bold uppercase rounded-md py-2 hover:bg-stone-700">Update</button>
                </div>
                <div class="w-1/3 space-y-4">
                    <div class="flex justify-center">
                        <?php if (empty($user['avatar'])) { ?>
                            <div class="w-48 h-48 flex justify-center items-center border-5 border-stone-300">
                                <i class="fa-solid fa-user text-9xl text-stone-300"></i>
                            </div>
                        <?php } else { ?>
                            <img src="images/<?= $user['avatar'] ?>" class="w-48 h-48 object-cover border-5 border-stone-300">
                        <?php } ?>
                    </div>
                    <input type="file" name="avatar" accept="image/*" class="w-full p-2 border border-gray-300 rounded-md 
                    file:mr-4
                    file:px-4
                    file:py-2
                    file:border-0
                    file:bg-stone-600
                    file:text-white
                    file:rounded-md
                    hover:file:bg-stone-700">

                    <?php if (!empty($user['avatar'])) { ?>
                    <button type="submit" name="btn_delete_avatar" 
                        class="w-full border-2 border-red-500 text-red-500 font-bold rounded-md py-2 hover:bg-red-500 hover:text-white"
                        onclick="return confirm('Are you sure you want to delete your avatar?')">
                        <i class="fa-solid fa-trash"></i> Remove Avatar
                    </button>
                    <?php } ?>
                </div>
            </div>
        </form>
    </main>
</body>
</html>