<?php
include 'connection.php';

function login($username, $password){
    $conn = dbConnect();

    $error = "Incorrect Username or Password";

    $sql = "SELECT * FROM accounts WHERE username = '$username'";

    if ($result = $conn->query($sql)) {
        if ($result->num_rows == 1) {
            $user_details = $result->fetch_assoc();
            if (password_verify($password, $user_details['password'])) {
                
                session_start();
                $_SESSION['account_id'] = $user_details['account_id'];
                $_SESSION['role'] = $user_details['role'];
                $_SESSION['full_name'] = getFullName($user_details['account_id']);

                if ($user_details['role'] == 'A') {
                    header("location: dashboard.php");
                } elseif ($user_details['role'] == 'U') {
                    header("location: profile.php");
                }
                exit;
            } else {
                return $error;
            }
        } else {
            return $error;
        }
    } else {
        die("Error retrieving account: " . $conn->error);
    }
}

function getFullName($account_id){
    $conn = dbConnect();
    $sql = "SELECT first_name, last_name FROM users WHERE account_id = $account_id";

    if ($result = $conn->query($sql)) {
        $full_name = $result->fetch_assoc();
        return $full_name['first_name'] . " " . $full_name['last_name'];
    } else {
        die("Error retrieving user: " . $conn->error);
    }
}

$error_message = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $error_message = login($username, $password);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-zCompatible" content="ie=edge">
    <title>Wryt | Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <main class="max-w-md mx-auto px-4 py-24 space-y-12">
        
        <h1 class="text-4xl text-center uppercase font-thin text-indigo-700"><span class="font-black">Wryt</span> Login</h1>
        
        <form action="" method="post" class="space-y-6">
            <?php if($error_message){ ?>
                <p class="text-red-500 text-center font-bold">
                    <i class="fa-regular fa-circle-xmark"></i> <?= $error_message ?>
                </p>
            <?php } ?>

            <input type="text" name="username" class="w-full p-2 border-b-2 focus:outline-none" value="john" placeholder="USERNAME" required autofocus>
            <input type="password" name="password" class="w-full p-2 border-b-2 focus:outline-none" value="john12345" placeholder="PASSWORD" required>

            <button type="submit" name="login" class="w-full bg-indigo-700 text-white font-bold uppercase rounded-md py-2 hover:bg-indigo-800">Enter</button>
        </form>

        <div class="flex justify-between">
            <a href="register.php" class="text-gray-500 underline text-sm">Create an Account</a>
            <a href="recover-account.php" class="text-gray-500 underline text-sm">Recover Account</a>
        </div>
    </main>
</body>

</html>