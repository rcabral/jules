<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow">
        <div class="container mx-auto px-4 py-6">
            <h1 class="text-2xl font-bold">Class Manager</h1>
        </div>
    </header>

    <main class="container mx-auto px-4 py-6">
        <?php
        if (isset($_SESSION['flash_message'])) {
            echo '<div class="bg-blue-100 border-t border-b border-blue-500 text-blue-700 px-4 py-3" role="alert">
                    <p class="font-bold">Info</p>
                    <p class="text-sm">' . $_SESSION['flash_message'] . '</p>
                  </div>';
            unset($_SESSION['flash_message']);
        }
        ?>
        <?php include $content; ?>
    </main>

    <footer class="bg-white shadow mt-6">
        <div class="container mx-auto px-4 py-6 text-center">
            &copy; 2025 Class Manager
        </div>
    </footer>
</body>
</html>
