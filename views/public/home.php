<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PoultryPro - Modern Poultry Farm Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        html { scroll-behavior: smooth; }
        .nav-link.active { 
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 0.5rem;
        }
        .hero-glow {
            box-shadow: 0 0 50px rgba(34, 197, 94, 0.3);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body class="font-sans bg-gray-50">

    <!-- Enhanced Navigation Bar -->
    <nav class="bg-white/95 backdrop-blur-md shadow-lg sticky top-0 z-50 border-b border-green-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-feather text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-green-600 to-green-800 bg-clip-text text-transparent">
                        PoultryPro
                    </span>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#hero" class="nav-link px-3 py-2 text-gray-700 hover:text-green-600 transition-colors duration-200 font-medium">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <a href="#features" class="nav-link px-3 py-2 text-gray-700 hover:text-green-600 transition-colors duration-200 font-medium">
                        <i class="fas fa-star mr-2"></i>Features
                    </a>
                    <a href="#stats" class="nav-link px-3 py-2 text-gray-700 hover:text-green-600 transition-colors duration-200 font-medium">
                        <i class="fas fa-chart-bar mr-2"></i>Stats
                    </a>
                    <a href="#contact" class="nav-link px-3 py-2 text-gray-700 hover:text-green-600 transition-colors duration-200 font-medium">
                        <i class="fas fa-envelope mr-2"></i>Contact
                    </a>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center space-x-4">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="index.php?page=dashboard" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors duration-200 font-medium">
                            <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                        </a>
                        <a href="index.php?page=logout" class="text-gray-600 hover:text-red-600 transition-colors duration-200 font-medium">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </a>
                    <?php else: ?>
                        <a href="index.php?page=login" class="text-gray-700 hover:text-green-600 transition-colors duration-200 font-medium">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                        <a href="index.php?page=register" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-2 rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-200 font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="fas fa-user-plus mr-2"></i>Get Started
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button class="text-gray-700 hover:text-green-600 focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="hero" class="bg-gradient-to-br from-gray-900 via-green-900 to-black relative overflow-hidden">
        <!-- Subtle farm pattern overlay -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.1\'%3E%3Cpath d=\'M30 0l30 30-30 30L0 30z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>
        
        <!-- Enhanced background elements -->
        <div class="absolute inset-0 bg-gradient-to-r from-green-900/20 to-transparent"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-green-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-yellow-500/10 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="text-white space-y-8">
                    <div class="space-y-6">
                        <h1 class="text-5xl lg:text-6xl font-bold leading-tight">
                            Modern Poultry
                            <span class="text-yellow-400 bg-gradient-to-r from-yellow-400 to-yellow-300 bg-clip-text text-transparent">Management</span>
                            <span class="block">Made Simple</span>
                        </h1>
                        <p class="text-xl lg:text-2xl text-gray-100 leading-relaxed max-w-2xl">
                            Transform your poultry farm with real-time insights, automated tracking, and data-driven decisions. 
                            Join thousands of farmers who trust PoultryPro.
                        </p>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <?php if (!isset($_SESSION['user_id'])): ?>
                            <a href="index.php?page=register" class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-gray-900 px-8 py-4 rounded-xl hover:from-yellow-300 hover:to-yellow-400 transition-all duration-300 font-bold text-lg shadow-2xl hover:shadow-yellow-400/30 transform hover:-translate-y-1 border border-yellow-300/20">
                                <i class="fas fa-rocket mr-3"></i>Start Free Trial
                            </a>
                            <a href="index.php?page=login" class="border-2 border-white/80 text-white px-8 py-4 rounded-xl hover:bg-white hover:text-gray-900 transition-all duration-300 font-bold text-lg backdrop-blur-sm hover:backdrop-blur-none">
                                <i class="fas fa-sign-in-alt mr-3"></i>Sign In
                            </a>
                        <?php else: ?>
                            <a href="index.php?page=dashboard" class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-gray-900 px-8 py-4 rounded-xl hover:from-yellow-300 hover:to-yellow-400 transition-all duration-300 font-bold text-lg shadow-2xl hover:shadow-yellow-400/30 transform hover:-translate-y-1 border border-yellow-300/20">
                                <i class="fas fa-tachometer-alt mr-3"></i>Go to Dashboard
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Trust Indicators -->
                    <div class="flex flex-wrap items-center gap-6 pt-6">
                        <div class="flex items-center space-x-3 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full border border-white/20">
                            <i class="fas fa-check-circle text-yellow-400"></i>
                            <span class="text-white font-medium">Free Setup</span>
                        </div>
                        <div class="flex items-center space-x-3 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full border border-white/20">
                            <i class="fas fa-check-circle text-yellow-400"></i>
                            <span class="text-white font-medium">24/7 Support</span>
                        </div>
                        <div class="flex items-center space-x-3 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full border border-white/20">
                            <i class="fas fa-check-circle text-yellow-400"></i>
                            <span class="text-white font-medium">Mobile Ready</span>
                        </div>
                    </div>
                </div>

                <!-- Right Content - Enhanced Floating Elements -->
                <div class="relative">
                    <div class="floating-animation">
                        <div class="bg-white/15 backdrop-blur-md rounded-3xl p-8 border border-white/30 shadow-2xl">
                            <div class="text-center text-white">
                                <div class="w-20 h-20 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                                    <i class="fas fa-chart-line text-3xl text-gray-900"></i>
                                </div>
                                <h3 class="text-2xl font-bold mb-2">Real-Time Analytics</h3>
                                <p class="text-gray-200">Monitor your farm performance live</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Enhanced Floating Stats Cards -->
                    <div class="absolute -top-4 -left-4 bg-white rounded-2xl p-4 shadow-2xl border border-gray-100 transform hover:scale-105 transition-transform duration-300">
                        <div class="text-center">
                            <div class="w-10 h-10 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-xl flex items-center justify-center mb-2 mx-auto">
                                <i class="fas fa-egg text-lg text-gray-900"></i>
                            </div>
                            <p class="text-sm font-bold text-gray-800">Egg Production</p>
                            <p class="text-lg font-bold text-green-600">+25%</p>
                        </div>
                    </div>
                    
                    <div class="absolute -bottom-4 -right-4 bg-white rounded-2xl p-4 shadow-2xl border border-gray-100 transform hover:scale-105 transition-transform duration-300">
                        <div class="text-center">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-green-500 rounded-xl flex items-center justify-center mb-2 mx-auto">
                                <i class="fas fa-dollar-sign text-lg text-gray-900"></i>
                            </div>
                            <p class="text-sm font-bold text-gray-800">Revenue</p>
                            <p class="text-lg font-bold text-green-600">+18%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dashboard Highlights Section -->
    <section id="stats" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Farm Performance at a Glance</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Get instant insights into your poultry farm operations with our comprehensive dashboard
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Total Flocks Card -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-2xl p-6 card-hover border border-green-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-600 font-medium">Total Flocks</p>
                            <p class="text-3xl font-bold text-green-800">4</p>
                        </div>
                        <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-feather text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-green-600">
                        <i class="fas fa-arrow-up mr-2"></i>
                        <span class="text-sm font-medium">Active Management</span>
                    </div>
                </div>

                <!-- Egg Production Card -->
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-2xl p-6 card-hover border border-yellow-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-yellow-600 font-medium">Egg Production</p>
                            <p class="text-3xl font-bold text-yellow-800">45K+</p>
                        </div>
                        <div class="w-12 h-12 bg-yellow-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-egg text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-yellow-600">
                        <i class="fas fa-arrow-up mr-2"></i>
                        <span class="text-sm font-medium">Monthly Growth</span>
                    </div>
                </div>

                <!-- Revenue Card -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6 card-hover border border-blue-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-600 font-medium">Total Revenue</p>
                            <p class="text-3xl font-bold text-blue-800">$12.5K</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-blue-600">
                        <i class="fas fa-arrow-up mr-2"></i>
                        <span class="text-sm font-medium">+22% This Month</span>
                    </div>
                </div>

                <!-- Employees Card -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-6 card-hover border border-purple-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-600 font-medium">Team Members</p>
                            <p class="text-3xl font-bold text-purple-800">4</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-purple-600">
                        <i class="fas fa-arrow-up mr-2"></i>
                        <span class="text-sm font-medium">Efficient Team</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Everything You Need to Succeed</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Comprehensive tools designed specifically for modern poultry farming operations
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white rounded-2xl p-8 card-hover shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-chart-line text-2xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Real-Time Analytics</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Monitor egg production, flock health, and financial performance with live dashboards and automated reports.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white rounded-2xl p-8 card-hover shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-yellow-100 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-mobile-alt text-2xl text-yellow-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Mobile First</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Access your farm data anywhere, anytime. Our responsive design works perfectly on all devices.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white rounded-2xl p-8 card-hover shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-shield-alt text-2xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Secure & Reliable</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Enterprise-grade security with automated backups and 99.9% uptime guarantee for your farm data.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-white rounded-2xl p-8 card-hover shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-robot text-2xl text-purple-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Smart Automation</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Automated alerts, inventory management, and predictive analytics to optimize your operations.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-white rounded-2xl p-8 card-hover shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-orange-100 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-file-invoice-dollar text-2xl text-orange-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Financial Management</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Track expenses, revenue, and profitability with detailed financial reports and insights.
                    </p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-white rounded-2xl p-8 card-hover shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-red-100 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-heartbeat text-2xl text-red-600"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Health Monitoring</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Comprehensive health tracking, vaccination schedules, and disease prevention management.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-green-600 to-green-700 relative overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8 relative z-10">
            <h2 class="text-4xl font-bold text-white mb-6">
                Ready to Transform Your Poultry Farm?
            </h2>
            <p class="text-xl text-green-100 mb-8 leading-relaxed">
                Join thousands of successful farmers who have already modernized their operations with PoultryPro. 
                Start your free trial today and see the difference real-time data can make.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="index.php?page=register" class="bg-yellow-400 text-gray-900 px-8 py-4 rounded-xl hover:bg-yellow-300 transition-all duration-200 font-bold text-lg shadow-2xl hover:shadow-yellow-400/25 transform hover:-translate-y-1">
                        <i class="fas fa-rocket mr-3"></i>Start Free Trial
                    </a>
                    <a href="index.php?page=login" class="border-2 border-white text-white px-8 py-4 rounded-xl hover:bg-white hover:text-green-600 transition-all duration-200 font-bold text-lg">
                        <i class="fas fa-sign-in-alt mr-3"></i>Sign In
                    </a>
                <?php else: ?>
                    <a href="index.php?page=dashboard" class="bg-yellow-400 text-gray-900 px-8 py-4 rounded-xl hover:bg-yellow-300 transition-all duration-200 font-bold text-lg shadow-2xl hover:shadow-yellow-400/25 transform hover:-translate-y-1">
                        <i class="fas fa-tachometer-alt mr-3"></i>Go to Dashboard
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Get in Touch</h2>
                <p class="text-xl text-gray-600">
                    Have questions? Our team is here to help you succeed
                </p>
            </div>

            <div class="bg-gray-50 rounded-3xl p-8 lg:p-12 shadow-xl border border-gray-100">
                <div class="grid lg:grid-cols-2 gap-12">
                    <!-- Contact Form -->
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Send us a Message</h3>
                        <form class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                <input type="text" placeholder="John Doe" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input type="email" placeholder="john@example.com" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                                <textarea rows="4" placeholder="Tell us about your farm..." class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-3 px-6 rounded-xl hover:from-green-600 hover:to-green-700 transition-all duration-200 font-bold text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                                <i class="fas fa-paper-plane mr-3"></i>Send Message
                            </button>
                        </form>
                    </div>

                    <!-- Contact Info -->
                    <div class="space-y-8">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-6">Contact Information</h3>
                            <div class="space-y-4">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-map-marker-alt text-green-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Address</p>
                                        <p class="text-gray-600">PoultryPro, 123 Farm Road, Jos, Plateau State, Nigeria</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-phone text-green-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Phone</p>
                                        <p class="text-gray-600">+234 81 300 000 000</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-envelope text-green-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Email</p>
                                        <p class="text-gray-600">support@poultrypro.com</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Social Links -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Follow Us</h4>
                            <div class="flex space-x-4">
                                <a href="#" class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-green-600 hover:bg-green-500 hover:text-white transition-all duration-200">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-green-600 hover:bg-green-500 hover:text-white transition-all duration-200">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-green-600 hover:bg-green-500 hover:text-white transition-all duration-200">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="#" class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-green-600 hover:bg-green-500 hover:text-white transition-all duration-200">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="col-span-2">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-feather text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold">PoultryPro</span>
                    </div>
                    <p class="text-gray-400 leading-relaxed mb-6 max-w-md">
                        Modern poultry farm management system designed to help farmers increase productivity, 
                        reduce costs, and make data-driven decisions for sustainable growth.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center text-gray-400 hover:bg-green-600 hover:text-white transition-all duration-200">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center text-gray-400 hover:bg-green-600 hover:text-white transition-all duration-200">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-xl flex items-center justify-center text-gray-400 hover:bg-green-600 hover:text-white transition-all duration-200">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-6">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="#hero" class="text-gray-400 hover:text-green-400 transition-colors duration-200">Home</a></li>
                        <li><a href="#features" class="text-gray-400 hover:text-green-400 transition-colors duration-200">Features</a></li>
                        <li><a href="#stats" class="text-gray-400 hover:text-green-400 transition-colors duration-200">Statistics</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-green-400 transition-colors duration-200">Contact</a></li>
                        <li><a href="index.php?page=login" class="text-gray-400 hover:text-green-400 transition-colors duration-200">Login</a></li>
                        <li><a href="index.php?page=register" class="text-gray-400 hover:text-green-400 transition-colors duration-200">Register</a></li>
                    </ul>
                </div>

                <!-- Support -->
                <div>
                    <h3 class="text-lg font-semibold mb-6">Support</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-green-400 transition-colors duration-200">Help Center</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-green-400 transition-colors duration-200">Documentation</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-green-400 transition-colors duration-200">API Reference</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-green-400 transition-colors duration-200">Community</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-green-400 transition-colors duration-200">Status</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 text-sm">
                        &copy; 2025 PoultryPro. All rights reserved. Made with ❤️ for farmers.
                    </p>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="#" class="text-gray-400 hover:text-green-400 text-sm transition-colors duration-200">Privacy Policy</a>
                        <a href="#" class="text-gray-400 hover:text-green-400 text-sm transition-colors duration-200">Terms of Service</a>
                        <a href="#" class="text-gray-400 hover:text-green-400 text-sm transition-colors duration-200">Cookie Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript for Navigation -->
    <script>
        // Add active class to navigation links
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            const sections = document.querySelectorAll('section[id]');
            
            function updateActiveLink() {
                const scrollPos = window.scrollY;
                
                sections.forEach(section => {
                    const sectionTop = section.offsetTop - 100;
                    const sectionHeight = section.offsetHeight;
                    const sectionId = section.getAttribute('id');
                    
                    if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
                        navLinks.forEach(link => {
                            link.classList.remove('active');
                            if (link.getAttribute('href') === '#' + sectionId) {
                                link.classList.add('active');
                            }
                        });
                    }
                });
            }
            
            window.addEventListener('scroll', updateActiveLink);
            updateActiveLink();
        });
    </script>

</body>
</html>
