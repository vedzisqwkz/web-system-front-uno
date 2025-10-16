<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Fetch user info from session
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Skol Portal</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-gray-100 font-poppins">

<div class="max-w-4xl mx-auto p-8">
    <h1 class="text-3xl font-bold mb-4">Welcome, <?php echo htmlspecialchars($user_name); ?>!</h1>
    <p class="text-gray-700 mb-6">Role: <strong><?php echo htmlspecialchars($user_role); ?></strong></p>

    <div class="flex gap-4">
        <a href="logout.php" class="px-6 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">Logout</a>
    </div>

    <div class="mt-10">
        <h2 class="text-2xl font-semibold mb-4">Dashboard Content</h2>
        <p class="text-gray-600">You can customize this dashboard to display user-specific content, analytics, or other features based on your portal.</p>
    </div>
</div>

</body>
</html>
