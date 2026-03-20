<?php
$db = new Database();
$user_controller = new UserController($db->getConnection());

$error = '';
if ($_POST) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $result = $user_controller->login($username, $password);
    
    if ($result['success']) {
        $user_data = $result['user'];
        $_SESSION['user_id'] = $user_data['user_id'];
        $_SESSION['username'] = $user_data['username'];
        $_SESSION['role'] = $user_data['role'];
        header('Location: index.php?page=dashboard');
        exit();
    } else {
        $error = $result['message'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PoultryPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .form-focus {
            transition: all 0.3s ease;
        }
        .form-focus:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(34, 197, 94, 0.15);
        }
        .btn-hover {
            transition: all 0.3s ease;
        }
        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(34, 197, 94, 0.3);
        }
    </style>
</head>
<body class="min-h-screen relative overflow-hidden">
    <!-- Background with farm theme -->
    <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-green-900 to-black"></div>
    
    <!-- Subtle farm pattern overlay -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\'%3E%3Cpath d=\'M30 0l30 30-30 30L0 30z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    
    <!-- Enhanced background elements -->
    <div class="absolute inset-0 bg-gradient-to-r from-green-900/20 to-transparent"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-green-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-yellow-500/10 rounded-full blur-3xl"></div>
    
    <!-- Floating farm icons -->
    <div class="absolute top-20 left-20 floating-animation">
        <i class="fas fa-feather text-4xl text-green-400/30"></i>
    </div>
    <div class="absolute top-40 right-32 floating-animation" style="animation-delay: 2s;">
        <i class="fas fa-egg text-3xl text-yellow-400/30"></i>
    </div>
    <div class="absolute bottom-32 left-32 floating-animation" style="animation-delay: 4s;">
        <i class="fas fa-leaf text-3xl text-green-400/30"></i>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            <!-- Logo and Header -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center space-x-3 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-feather text-white text-xl"></i>
                    </div>
                    <span class="text-3xl font-bold bg-gradient-to-r from-green-400 to-green-600 bg-clip-text text-transparent">
                        PoultryPro
                    </span>
                </div>
                <h1 class="text-2xl font-bold text-white mb-2">Welcome Back</h1>
                <p class="text-gray-300">Sign in to access your farm dashboard</p>
            </div>

            <!-- Login Form Card -->
            <div class="bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 shadow-2xl">
                <?php if ($error): ?>
                    <div class="bg-red-500/20 border border-red-400/30 text-red-200 px-4 py-3 rounded-xl mb-6 backdrop-blur-sm">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-6">
                    <div>
                        <label for="username" class="block text-sm font-semibold text-white mb-3">
                            <i class="fas fa-user mr-2 text-green-400"></i>Username
                        </label>
                        <input type="text" id="username" name="username" required 
                               class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-4 text-white placeholder-gray-300 focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-400/20 form-focus backdrop-blur-sm"
                               placeholder="Enter your username">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-white mb-3">
                            <i class="fas fa-lock mr-2 text-green-400"></i>Password
                        </label>
                        <input type="password" id="password" name="password" required 
                               class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-4 text-white placeholder-gray-300 focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-400/20 form-focus backdrop-blur-sm"
                               placeholder="Enter your password">
                    </div>

                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-4 px-6 rounded-xl font-bold text-lg btn-hover border border-green-400/20">
                        <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                    </button>
                </form>

                <!-- Links Section -->
                <div class="mt-8 space-y-4">
                    <div class="text-center">
                        <p class="text-gray-300">
                            Don't have an account? 
                            <a href="index.php?page=register" class="text-green-400 hover:text-green-300 font-semibold transition-colors duration-200 underline decoration-green-400/50 hover:decoration-green-300">
                                Sign up here
                            </a>
                        </p>
                    </div>

                    <div class="text-center">
                        <a href="index.php" class="text-gray-400 hover:text-white text-sm transition-colors duration-200">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Home
                        </a>
                    </div>
                </div>
            </div>

            <!-- Demo Credentials -->
            <div class="mt-8 text-center">
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20">
                    <p class="text-gray-300 text-sm font-medium mb-2">Demo Credentials</p>
                    <div class="space-y-1 text-xs text-gray-400">
                        <p><span class="text-green-400">Username:</span> admin</p>
                        <p><span class="text-green-400">Password:</span> admin123</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
