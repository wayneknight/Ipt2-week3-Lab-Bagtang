<?php
// Read and validate userId from URL
$userId = isset($_GET['userId']) ? (int)$_GET['userId'] : 0;

if ($userId <= 0) {
    echo "<p>No user selected.</p>";
    echo '<p><a href="users.php">&larr; Back to Users</a></p>';
    exit;
}

// BONUS (+3): Fetch the user's details to display their name at the top
$userName = "User #$userId";
$chUser = curl_init("https://jsonplaceholder.typicode.com/users/$userId");
curl_setopt($chUser, CURLOPT_RETURNTRANSFER, true);
$userBody = curl_exec($chUser);
$userStatus = curl_getinfo($chUser, CURLINFO_HTTP_CODE);
curl_close($chUser);

if ($userStatus === 200) {
    $userData = json_decode($userBody, true);
    if (isset($userData['name'])) {
        $userName = htmlspecialchars($userData['name']);
    }
}

// Fetch the posts for the selected userId
$ch = curl_init("https://jsonplaceholder.typicode.com/posts?userId=$userId");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$body = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Check status before using data
if ($status !== 200) {
    echo "<p>Error: Could not load posts (HTTP Status: $status).</p>";
    echo '<p><a href="users.php">&larr; Back to Users</a></p>';
    exit;
}

$posts = json_decode($body, true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Posts by <?= $userName ?></title>
</head>
<body>
    <p><a href="users.php">&larr; Back to Users</a></p>
    <h1>Posts by <?= $userName ?></h1>

    <?php if (empty($posts)): ?>
        <p>This user has no posts.</p>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <article>
                <h3><?= htmlspecialchars($post['title']) ?></h3>
                <p><?= nl2br(htmlspecialchars($post['body'])) ?></p>
                <hr>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
