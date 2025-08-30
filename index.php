<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />

    <title>Complaint Management System</title>
    <!-- Remove Bootstrap CSS -->
    <!-- Add Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-r from-sky-100 to-indigo-100 min-h-screen flex flex-col">

    <!-- Banner -->
    <?php include 'banner.html'; ?>

    

        <!-- Mobile menu -->
       
    

    <!-- Main Content -->
    <main class="flex-grow flex flex-col justify-center items-center text-center px-4 py-20 max-w-4xl mx-auto">
        <h1 class="text-4xl font-extrabold mb-4">
           Efficient Complaint Handling for Users
        </h1>
        <p class="text-lg text-gray-600 mb-8 max-w-xl">
            Track complaints by status
            <br>
            Automated status updates via email
           
        </p>
        <a href="http://localhost/cmspro/users/registration.php" class="bg-sky-900 text-white px-6 py-3 rounded-md font-semibold hover:bg-sky-700 transition">
            Register
        </a>
    </main>

    <!-- Footer -->
    <footer class="bg-white shadow-inner py-6 mt-auto">
        <div class="max-w-4xl mx-auto text-center text-gray-500 text-sm">
            &copy; Complaint Management System 2025
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>

</body>

</html>
