<?php
$responseMessage = '';
$responseJson = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Build PHP array with userId cast to an integer
    $postData = [
        'title'  => $_POST['title'] ?? '',
        'body'   => $_POST['body'] ?? '',
        'userId' => (int)($_POST['userId'] ?? 1)
    ];

    $ch = curl_init('https://jsonplaceholder.typicode.com/posts');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));

    $body = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($status === 201) {
        $responseMessage = "201 Created";
        $responseJson = $body;
    } else {
        $responseMessage = "Error: Failed to create post (HTTP Status: $status).";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create New Post</title>
</head>
<body>
    <p><a href="users.php">&larr; Back to Users</a></p>
    <h1>Create New Post</h1>

    <?php if ($responseMessage !== ''): ?>
        <div>
            <h3><?= htmlspecialchars($responseMessage) ?></h3>
            <?php if ($responseJson !== ''): ?>
                <pre><?= htmlspecialchars($responseJson) ?></pre>
            <?php endif; ?>
        </div>
        <hr>
    <?php endif; ?>

    <form method="POST" action="newpost.php">
        <p>
            <label for="userId">User:</label><br>
            <select name="userId" id="userId" required>
                <?php for ($i = 1; $i <= 10; $i++): ?>
                    <option value="<?= $i ?>">User <?= $i ?></option>
                <?php endfor; ?>
            </select>
        </p>

        <p>
            <label for="title">Title:</label><br>
            <input type="text" name="title" id="title" required size="40">
        </p>

        <p>
            <label for="body">Body:</label><br>
            <textarea name="body" id="body" rows="5" cols="42" required></textarea>
        </p>

        <button type="submit">Submit Post</button>
    </form>
</body>
</html>
