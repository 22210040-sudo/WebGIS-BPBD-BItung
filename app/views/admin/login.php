<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - BPBD Kota Bitung</title>
    <link rel="icon" href="http://localhost/bpbd/public//img/bpbd.jpg" type="image/png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gradient-to-br from-orange-400 via-red-500 to-red-600 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-2xl p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <img src="http://localhost/bpbd/public//img/bpbd.jpg" alt="BPBD Logo" class="w-16 h-16 mx-auto mb-4 rounded-full">
            <h1 class="text-3xl font-bold text-gray-800">Admin Panel</h1>
            <p class="text-gray-600">BPBD Kota Bitung</p>
        </div>

        <form action="<?= BASEURL; ?>admin/cekLogin" method="POST" class="space-y-6">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-person-fill mr-2"></i>Username
                </label>
                <input type="text" id="username" name="username" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all"
                       placeholder="Masukkan username">
            </div>

            <div class="relative">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="bi bi-lock-fill mr-2"></i>Password
                </label>
                <input type="password" id="password" name="password" required
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all pr-12"
                       placeholder="Masukkan password">
                <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 top-7 flex items-center px-4 text-gray-600 hover:text-orange-500">
                    <i id="eyeIcon" class="bi bi-eye-slash-fill"></i>
                </button>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-red-500 text-white py-3 px-4 rounded-lg hover:from-orange-600 hover:to-red-600 focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2 transition-all duration-300 transform hover:scale-105">
                <i class="bi bi-box-arrow-in-right mr-2"></i>Masuk
            </button>
        </form>
    </div>

    <?php Flasher::flash(); ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            togglePassword.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                eyeIcon.classList.toggle('bi-eye-slash-fill');
                eyeIcon.classList.toggle('bi-eye-fill');
            });
        });
    </script>

</body>
</html>