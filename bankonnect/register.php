<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['error'] = "Email already exists!";
        header("Location: register_page.php");
        exit();
    }

    $sql = "INSERT INTO users (fullname, email, password, balance) 
            VALUES (:fullname, :email, :password, 0)";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([
        'fullname' => $fullname,
        'email' => $email,
        'password' => $password
    ])) {
        $_SESSION['success'] = "Account created successfully!";
        header("Location: register.php");
        exit();
    } else {
        $_SESSION['error'] = "Something went wrong!";
        header("Location: register.php");
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
            <svg class="w-16 h-16 mb-4 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
            <h1 class="text-4xl font-extrabold mb-4">BanKonnect</h1>
            <p class="text-xl text-blue-200 max-w-md text-center">
                Open your secure account today and start managing your finances with confidence.
            </p>
        </div>

        <div class="flex flex-col justify-center items-center p-6 md:p-12 md:col-span-2">
            
            <div class="w-full max-w-md bg-white p-8 md:p-10 rounded-xl shadow-2xl border border-gray-100">

                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-800 mb-1">Create Your Account</h1>
                    <p class="text-sm text-gray-500">Fast, simple, and secure signup</p>
                </div>

                <form action="register.php" method="POST" class="space-y-6">

                    <div class="input-group">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="fullname" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    </div>

                    <div class="input-group">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    </div>

                    <div class="input-group">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg">
                    </div>

                    <button type="submit" 
                            class="w-full py-3 bg-blue-700 text-white rounded-lg shadow-lg hover:bg-blue-800">
                        REGISTER ACCOUNT
                    </button>

                    <div class="text-center mt-4">
                        <p class="text-sm text-gray-600">
                            Already have an account? 
                            <a href="login.php" class="text-blue-600 font-medium hover:text-blue-700">
                                Log In Here
                            </a>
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
        <?php unset($_SESSION['success']); endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '<?php echo $_SESSION['error']; ?>',
            confirmButtonText: 'OK'
        });
        <?php unset($_SESSION['error']); endif; ?>
    </script>

</body>
</html>