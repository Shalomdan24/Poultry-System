<?php
// This page should only be accessed through the main router
// Direct access will not work properly
if (!defined('SYSTEM_LOADED')) {
    header('Location: index.php?page=register');
    exit();
}

try {
    $db = new Database();
    $user_controller = new UserController($db->getConnection());
} catch (Exception $e) {
    echo "Error initializing: " . $e->getMessage();
    exit;
}

$errors = [];
$success_message = '';
$form_data = [];

if ($_POST) {
    $form_data = [
        'full_name' => $_POST['full_name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'username' => $_POST['username'] ?? '',
        'password' => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? ''
    ];
    
    $result = $user_controller->register($form_data);
    
    if ($result['success']) {
        $success_message = $result['message'];
        // Clear form data on success
        $form_data = [];
    } else {
        $errors = $result['errors'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PoultryPro</title>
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
        .success-glow {
            animation: successPulse 2s ease-in-out infinite;
        }
        @keyframes successPulse {
            0%, 100% { box-shadow: 0 0 20px rgba(34, 197, 94, 0.3); }
            50% { box-shadow: 0 0 30px rgba(34, 197, 94, 0.6); }
        }
    </style>
</head>
<body class="min-h-screen relative overflow-y-auto">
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
    <div class="absolute top-60 left-1/2 floating-animation" style="animation-delay: 1s;">
        <i class="fas fa-seedling text-2xl text-green-400/30"></i>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 flex flex-col items-center justify-start min-h-screen p-4 pt-12 pb-12">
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
                <h1 class="text-2xl font-bold text-white mb-2">Join the Farm</h1>
                <p class="text-gray-300">Create your account and start managing your poultry farm</p>
            </div>

            <!-- Success Message -->
            <?php if ($success_message): ?>
                <div class="bg-green-500/20 border border-green-400/30 text-green-200 px-6 py-4 rounded-2xl mb-6 backdrop-blur-sm success-glow">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-2xl text-green-400"></i>
                        <div>
                            <p class="font-semibold"><?php echo htmlspecialchars($success_message); ?></p>
                            <div class="mt-2">
                                <a href="index.php?page=login" class="text-green-300 hover:text-green-200 underline font-medium transition-colors duration-200">
                                    <i class="fas fa-sign-in-alt mr-2"></i>Click here to login
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Error Messages -->
            <?php if (!empty($errors)): ?>
                <div class="bg-red-500/20 border border-red-400/30 text-red-200 px-6 py-4 rounded-2xl mb-6 backdrop-blur-sm">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-exclamation-triangle text-xl text-red-400 mt-1"></i>
                        <div>
                            <p class="font-semibold mb-2">Please fix the following errors:</p>
                            <ul class="list-disc list-inside space-y-1 text-sm">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Registration Form Card -->
            <div class="bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 shadow-2xl">
                <form method="POST" class="space-y-6">
                    <div>
                        <label for="full_name" class="block text-sm font-semibold text-white mb-3">
                            <i class="fas fa-user mr-2 text-green-400"></i>Full Name
                        </label>
                        <input type="text" id="full_name" name="full_name" required 
                               value="<?php echo htmlspecialchars($form_data['full_name'] ?? ''); ?>"
                               class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-4 text-white placeholder-gray-300 focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-400/20 form-focus backdrop-blur-sm"
                               placeholder="Enter your full name">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-white mb-3">
                            <i class="fas fa-envelope mr-2 text-green-400"></i>Email Address
                        </label>
                        <input type="email" id="email" name="email" required 
                               value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>"
                               class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-4 text-white placeholder-gray-300 focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-400/20 form-focus backdrop-blur-sm"
                               placeholder="Enter your email address">
                    </div>

                    <div>
                        <label for="username" class="block text-sm font-semibold text-white mb-3">
                            <i class="fas fa-at mr-2 text-green-400"></i>Username
                        </label>
                        <input type="text" id="username" name="username" required 
                               value="<?php echo htmlspecialchars($form_data['username'] ?? ''); ?>"
                               class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-4 text-white placeholder-gray-300 focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-400/20 form-focus backdrop-blur-sm"
                               placeholder="Choose a username">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-white mb-3">
                            <i class="fas fa-lock mr-2 text-green-400"></i>Password
                        </label>
                        <input type="password" id="password" name="password" required 
                               class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-4 text-white placeholder-gray-300 focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-400/20 form-focus backdrop-blur-sm"
                               placeholder="Create a strong password">
                    </div>

                    <div>
                        <label for="confirm_password" class="block text-sm font-semibold text-white mb-3">
                            <i class="fas fa-shield-alt mr-2 text-green-400"></i>Confirm Password
                        </label>
                        <input type="password" id="confirm_password" name="confirm_password" required 
                               class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-4 text-white placeholder-gray-300 focus:outline-none focus:border-green-400 focus:ring-2 focus:ring-green-400/20 form-focus backdrop-blur-sm"
                               placeholder="Confirm your password">
                    </div>

                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-yellow-400 to-yellow-500 text-gray-900 py-4 px-6 rounded-xl font-bold text-lg btn-hover border border-yellow-300/20">
                        <i class="fas fa-user-plus mr-2"></i>Create Account
                    </button>
                </form>

                <!-- Links Section -->
                <div class="mt-8 space-y-4">
                    <div class="text-center">
                        <p class="text-gray-300">
                            Already have an account? 
                            <a href="index.php?page=login" class="text-green-400 hover:text-green-300 font-semibold transition-colors duration-200 underline decoration-green-400/50 hover:decoration-green-300">
                                Sign in here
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

            <!-- Features Preview -->
            <div class="mt-8 text-center">
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/20">
                    <p class="text-gray-300 text-sm font-medium mb-3">What you'll get:</p>
                    <div class="grid grid-cols-2 gap-3 text-xs text-gray-400">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-chart-line text-green-400"></i>
                            <span>Real-time Analytics</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-mobile-alt text-green-400"></i>
                            <span>Mobile Access</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-shield-alt text-green-400"></i>
                            <span>Secure Data</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-headset text-green-400"></i>
                            <span>24/7 Support</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
