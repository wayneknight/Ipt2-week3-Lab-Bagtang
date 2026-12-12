<?php
$ch = curl_init('https://jsonplaceholder.typicode.com/users');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$body = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Check HTTP status before decoding JSON
if ($status !== 200) {
    die("Error: Could not load users (HTTP Status: $status). Please check your URL or internet connection.");
}

$users = json_decode($body, true);
if (!is_array($users)) {
    die("Error: Invalid data received from the server.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Directory</title>
</head>
<body>
    <h1>User Directory</h1>
    
    <!-- Link to create a new post -->
    <p><a href="newpost.php">+ Create New Post</a></p>
    
    <!-- User count -->
    <p><strong><?= count($users) ?> users</strong></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>City</th>
            <th>Company</th>
        </tr>
        <?php foreach ($users as $u): ?>
            <tr>
                <td>
                    <a href="posts.php?userId=<?= (int)$u['id'] ?>">
                        <?= htmlspecialchars($u['name']) ?>
                    </a>
                </td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['address']['city']) ?></td>
                <td><?= htmlspecialchars($u['company']['name']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
