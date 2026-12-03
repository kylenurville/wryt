<?php
include 'connection.php';

function register($first_name, $last_name, $address, $contact_number, $username, $password){
    $conn = dbConnect();

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql_accounts = "INSERT INTO accounts (username, `password`) VALUES ('$username', '$password')";

    if ($conn->query($sql_accounts)) {
        // insert_id gets the last ID generated from the previous query (see line 9)
        $account_id = $conn->insert_id;

        $sql_users = "INSERT INTO users (first_name, last_name, `address`, contact_number, account_id) VALUES ('$first_name', '$last_name', '$address','$contact_number', $account_id)";

        if ($conn->query($sql_users)) {
            header("location: ../wryt");
            exit;
        } else {
            die("Error creating new user: " . $conn->error);
        }
    } else {
        die("Error creating new account: " . $conn->error);
    }
}

if(isset($_POST['register'])){
    $first_name     = $_POST['first_name'];
    $last_name      = $_POST['last_name'];
    $address        = $_POST['address'];
    $contact_number = $_POST['contact_number'];
    $username       = $_POST['username'];
    $password       = $_POST['password'];

    register($first_name, $last_name, $address, $contact_number, $username, $password);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Wryt | Register</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <main class="max-w-md mx-auto px-4 py-24 space-y-12">

        <h1 class="text-4xl text-center uppercase font-thin text-indigo-700"><span class="font-black">Wryt</span> Register</h1>
        
        <form action="" method="post" class="space-y-4">
            <div class="flex gap-6">
                <div class="w-1/2">
                    <label for="first-name">First Name <span class="text-red-500">*</span></label>
                    <input type="text" name="first_name" id="first_name" class="w-full p-2 border border-gray-300 rounded-md" required autofocus>
                </div>
                <div class="w-1/2">
                    <label for="last-name">Last Name <span class="text-red-500">*</span></label>
                    <input type="text" name="last_name" id="last-name" class="w-full p-2 border border-gray-300 rounded-md" required>
                </div>
            </div>
            
            <label for="address">Address <span class="text-red-500">*</span></label>
            <input type="text" name="address" id="address" class="w-full p-2 border border-gray-300 rounded-md">
            
            <label for="contact-number">Contact Number <span class="text-red-500">*</span></label>
            <input type="text" name="contact_number" id="contact-number" class="w-full p-2 border border-gray-300 rounded-md" maxlength="20" required>
            
            <label for="username">Username <span class="text-red-500">*</span></label>
            <input type="text" name="username" id="username" class="w-full p-2 border border-gray-300 rounded-md" maxlength="15" required>
            
            <label for="password">Password <span class="text-red-500">*</span></label>
            <input type="password" name="password" id="password" class="w-full p-2 border border-gray-300 rounded-md" minlength="8" required>

            <button type="submit" name="register" class="w-full bg-indigo-700 text-white font-bold uppercase rounded-md py-2 hover:bg-indigo-800">Register</button>
        </form>

        <p class="text-gray-500 text-sm text-center">Have an account? <a href="../wryt/" class="underline">Login here</a></p>

    </main>
</body>
</html>
