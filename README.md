# IPT 2 Week 3 Lab: Mini User Directory from a Public API

- **Name:** Knight Wayne Bagtang
- **Section:** [Your Section]

## Part 3: Error & Edge Case Test Results

| Test | How to do it | Result Shown on Page |
| :--- | :--- | :--- |
| **Wrong URL** | Changed `/users` to `/userz` in `users.php` | `Error: Could not load users (HTTP Status: 404). Please check your URL or internet connection.` |
| **No internet** | Turned off Wi-Fi and reloaded `users.php` | `Error: Could not load users (HTTP Status: 0). Please check your URL or internet connection.` |
| **User with no posts** | Opened `posts.php?userId=999` | `This user has no posts.` |
| **No userId** | Opened `posts.php` without a query parameter | `No user selected.` with a `← Back to Users` link |

## Screenshots

### 1. `users.php` (User Directory with Company column and links)
![users.php](screenshots/users.png)

### 2. `posts.php?userId=1` (Posts for User 1)
![posts.php user 1](screenshots/posts_user1.png)

### 3. `posts.php?userId=999` (User with no posts)
![posts.php user 999](screenshots/posts_user999.png)

### 4. `newpost.php` (Successful POST showing 201 Created)
![newpost.php 201](screenshots/newpost_201.png)

### 5. Friendly Error Message (Part 3)
![Friendly Error Message](screenshots/error_test.png)
