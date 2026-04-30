<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        if ($password === $user['password']) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];

            $_SESSION['success'] = "Login successful!";
            header("Location: dashboard.php");
            exit();

        } else {
            $_SESSION['error'] = "Invalid credentials!";
            header("Location: login.php");
            exit();
        }   

    } else {

        $_SESSION['error'] = "Invalid credentials!";
        header("Location: login.php");
        exit();

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .input-group input:focus {
            @apply border-blue-600 ring-4 ring-blue-600 ring-opacity-20;
        }
        .branding-panel {
            background-image: linear-gradient(135deg, #003366 0%, #001f3f 100%);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

<div class="h-screen md:grid md:grid-cols-5">

        <div class="branding-panel hidden md:col-span-3 md:flex flex-col justify-center items-center text-white p-12 shadow-2xl">
            <svg class="w-16 h-16 mb-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
            <h1 class="text-4xl font-extrabold mb-4 tracking-tight">BanKonnect</h1>
            <p class="text-xl font-light text-blue-200 text-center max-w-md">
                Your financial security is our priority. Log in with confidence to access your secure accounts.
            </p>
        </div>

        <div class="flex flex-col justify-center items-center p-6 md:p-12 md:col-span-2">
            
            <div class="w-full max-w-md bg-white p-8 md:p-10 rounded-xl shadow-2xl border border-gray-100">

                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-800 mb-1">Secure Client Login</h1>
                    <p class="text-sm text-gray-500">Access your accounts and services</p>
                </div>

                <form method="POST" class="space-y-6">
                    <div class="input-group">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email
                        </label>
                        <input type="email" name="email" id="email" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none transition duration-150 ease-in-out">
                    </div>

                    <div class="input-group">
                        <label for="password" class="flex justify-between items-center text-sm font-medium text-gray-700 mb-1">
                            <span>Password</span>
                        </label>
                        <input type="password" name="password" id="password" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg text-gray-900 focus:outline-none transition duration-150 ease-in-out">
                    </div>

                    <button type="submit" 
                            class="w-full py-3 px-4 bg-blue-700 text-white font-semibold rounded-lg shadow-lg hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-500 focus:ring-opacity-50 transition duration-300 ease-in-out transform hover:scale-[1.005]">
                        LOG IN SECURELY
                    </button>
                    <div class="text-center mt-4">
                        <p class="text-sm text-gray-600">Dont have an bank account?
                            <a href="register.php" class="text-blue-600 hover:text-blue-700 font-medium">Click here to open bank</a>
                        </p>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        <?php if (isset($_SESSION['success'])): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?php echo $_SESSION['success']; ?>',
            confirmButtonText: 'OK'
        });
        <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '<?php echo $_SESSION['error']; ?>',
            confirmButtonText: 'OK'
        });
        <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
    </script>

</body>
</html>