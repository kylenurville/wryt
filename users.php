<?php
session_start();
require_once 'connection.php';

function getUsers() {
    $conn = dbConnect();

    $sql = "SELECT accounts.account_id, accounts.username,
                   accounts.role,
                   users.first_name, users.last_name,
                   users.address, users.contact_number,
                   users.avatar,
                   CASE
                       WHEN accounts.role = 'U' THEN 'User'
                       WHEN accounts.role = 'A' THEN 'Admin'
                       ELSE 'Unknown'
                   END AS `role`
            FROM accounts
            INNER JOIN users
            ON accounts.account_id = users.account_id
            ORDER BY users.first_name ASC";

    if ($result = $conn->query($sql)) {
        return $result;
    } else {
        die("Error retrieving users: " . $conn->error);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Wryt | Users</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <header>
        <!-- Navbar -->
        <?php include 'admin-menu.php'; ?>

        <!-- Page Title -->
        <div class="bg-sky-600 text-white">
            <div class="max-w-7xl mx-auto px-4 py-8">
                <h2 class="text-5xl font-thin"><i class="fa-solid fa-users"></i> User</h2>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-12">
        <table class="w-full border border-gray-200">
            <thead class="bg-slate-900 text-white text-xs font-bold uppercase">
                <th></th>
                <th class="py-4">Name</th>
                <th class="py-4">Username</th>
                <th class="py-4">Address</th>
                <th class="py-4">Contact Number</th>
                <th class="py-4">Role</th>
            </thead>
            <tbody class="divide-y divide-gray-200 text-center">
                <?php
                $all_users = getUsers();

                if ($all_users->num_rows > 0) {
                    while ($user = $all_users->fetch_assoc()) {
                ?>
                    <tr class="hover:bg-gray-100">
                        <td class="p-2">
                            <?php if (empty($user['avatar'])) { ?>
                                <div class="w-16 h-16 mx-auto flex items-center justify-center">
                                    <i class="fa-solid fa-user text-5xl text-sky-600"></i>
                                </div>
                            <?php } else { ?>
                                <img src="images/<?= $user['avatar'] ?>" class="w-16 h-16 mx-auto object-cover">
                            <?php } ?>
                        </td>
                        <td class="p-2"><?= $user['first_name'] . " " . $user['last_name'] ?></td>
                        <td class="p-2"><?= $user['username'] ?></td>
                        <td class="p-2 text-left text-gray-500"><?= $user['address'] ?></td>
                        <td class="p-2 text-left text-gray-500"><?= $user['contact_number'] ?></td>
                        <td class="p-2 text-gray-500"><?= $user['role'] ?></td>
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
                <?php } ?>
            </tbody>
        </table>
    </main>
</body>
</html>