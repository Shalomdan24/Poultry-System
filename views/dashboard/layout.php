<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Dashboard'; ?> - PoultryPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Sticky Navbar -->
    <nav class="sticky top-0 z-50 bg-gradient-to-r from-[#2E7D32] to-[#4CAF50] text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo Area -->
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold">PoultryPro</h1>
                </div>
                <!-- User Dropdown and Hamburger -->
                <div class="flex items-center space-x-4">
                    <!-- User Dropdown -->
                    <div class="relative">
                        <button id="user-dropdown-btn" class="flex items-center text-sm font-medium text-white hover:text-[#FFD54F] transition focus:outline-none">
                            <span>Welcome, Dani</span>
                            <i class="fas fa-chevron-down ml-2"></i>
                        </button>
                        <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                            <a href="index.php?page=profile" class="block px-4 py-2 text-gray-700 hover:bg-[#4CAF50] hover:text-white transition">Profile</a>
                            <a href="index.php?page=logout" class="block px-4 py-2 text-gray-700 hover:bg-[#4CAF50] hover:text-white transition">Logout</a>
                        </div>
                    </div>
                    <!-- Hamburger Menu for Mobile -->
                    <button id="menu-btn" class="md:hidden text-white focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg">
        <nav class="px-4 py-4 space-y-2">
            <a href="index.php?page=dashboard" 
               class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'dashboard' ? 'bg-[#e6f7ee]' : ''; ?>">
                <i class="fas fa-tachometer-alt w-5 h-5 mr-3 text-[#28a745]"></i>
                Dashboard
            </a>
            <a href="index.php?page=eggs" 
               class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'eggs' ? 'bg-[#e6f7ee]' : ''; ?>">
                <i class="fas fa-egg w-5 h-5 mr-3 text-[#28a745]"></i>
                Egg Production
            </a>
            <a href="index.php?page=flocks" 
               class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'flocks' ? 'bg-[#e6f7ee]' : ''; ?>">
                <i class="fas fa-feather w-5 h-5 mr-3 text-[#28a745]"></i>
                Flocks
            </a>
            <a href="index.php?page=feed" 
               class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'feed' ? 'bg-[#e6f7ee]' : ''; ?>">
                <i class="fas fa-drumstick-bite w-5 h-5 mr-3 text-[#28a745]"></i>
                Feed Inventory
            </a>
            <a href="index.php?page=health" 
               class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'health' ? 'bg-[#e6f7ee]' : ''; ?>">
                <i class="fas fa-heartbeat w-5 h-5 mr-3 text-[#28a745]"></i>
                Health Records
            </a>
            <a href="index.php?page=employees" 
               class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'employees' ? 'bg-[#e6f7ee]' : ''; ?>">
                <i class="fas fa-users w-5 h-5 mr-3 text-[#28a745]"></i>
                Employees
            </a>
            <a href="index.php?page=expenses" 
               class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'expenses' ? 'bg-[#e6f7ee]' : ''; ?>">
                <i class="fas fa-dollar-sign w-5 h-5 mr-3 text-[#28a745]"></i>
                Expenses
            </a>
            <a href="index.php?page=sales" 
               class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'sales' ? 'bg-[#e6f7ee]' : ''; ?>">
                <i class="fas fa-chart-line w-5 h-5 mr-3 text-[#28a745]"></i>
                Sales
            </a>
        </nav>
    </div>

    <!-- Flexbox Container for Sidebar and Main Content -->
    <div class="flex min-h-[calc(100vh-4rem)]">
        <!-- Sidebar -->
        <div class="hidden md:block w-64 bg-white text-[#333333] shadow-lg h-screen overflow-y-auto fixed">
            <nav class="mt-8">
                <div class="px-4 space-y-2">
                    <a href="index.php?page=dashboard" 
                       class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'dashboard' ? 'bg-[#e6f7ee]' : ''; ?>">
                        <i class="fas fa-tachometer-alt w-5 h-5 mr-3 text-[#28a745]"></i>
                        Dashboard
                    </a>
                    <a href="index.php?page=eggs" 
                       class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'eggs' ? 'bg-[#e6f7ee]' : ''; ?>">
                        <i class="fas fa-egg w-5 h-5 mr-3 text-[#28a745]"></i>
                        Egg Production
                    </a>
                    <a href="index.php?page=flocks" 
                       class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'flocks' ? 'bg-[#e6f7ee]' : ''; ?>">
                        <i class="fas fa-feather w-5 h-5 mr-3 text-[#28a745]"></i>
                        Flocks
                    </a>
                    <a href="index.php?page=feed" 
                       class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'feed' ? 'bg-[#e6f7ee]' : ''; ?>">
                        <i class="fas fa-drumstick-bite w-5 h-5 mr-3 text-[#28a745]"></i>
                        Feed Inventory
                    </a>
                    <a href="index.php?page=health" 
                       class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'health' ? 'bg-[#e6f7ee]' : ''; ?>">
                        <i class="fas fa-heartbeat w-5 h-5 mr-3 text-[#28a745]"></i>
                        Health Records
                    </a>
                    <a href="index.php?page=employees" 
                       class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'employees' ? 'bg-[#e6f7ee]' : ''; ?>">
                        <i class="fas fa-users w-5 h-5 mr-3 text-[#28a745]"></i>
                        Employees
                    </a>
                    <a href="index.php?page=expenses" 
                       class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'expenses' ? 'bg-[#e6f7ee]' : ''; ?>">
                        <i class="fas fa-dollar-sign w-5 h-5 mr-3 text-[#28a745]"></i>
                        Expenses
                    </a>
                    <a href="index.php?page=sales" 
                       class="flex items-center px-4 py-3 text-[#333333] hover:bg-[#e6f7ee] rounded-lg transition cursor-pointer <?php echo $page == 'sales' ? 'bg-[#e6f7ee]' : ''; ?>">
                        <i class="fas fa-chart-line w-5 h-5 mr-3 text-[#28a745]"></i>
                        Sales
                    </a>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-6 overflow-y-auto md:ml-64">
            <div class="max-w-7xl mx-auto">
                <?php echo $content ?? ''; ?>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const menuBtn = document.getElementById('menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const userDropdownBtn = document.getElementById('user-dropdown-btn');
            const userDropdown = document.getElementById('user-dropdown');

            // Mobile menu toggle
            if (menuBtn && mobileMenu) {
                menuBtn.addEventListener('click', function(event) {
                    event.stopPropagation();
                    mobileMenu.classList.toggle('hidden');
                });

                // Close mobile menu when clicking outside
                document.addEventListener('click', function(event) {
                    if (!mobileMenu.contains(event.target) && !menuBtn.contains(event.target)) {
                        mobileMenu.classList.add('hidden');
                    }
                });
            }

            // User dropdown toggle
            if (userDropdownBtn && userDropdown) {
                userDropdownBtn.addEventListener('click', function(event) {
                    event.stopPropagation();
                    userDropdown.classList.toggle('hidden');
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(event) {
                    if (!userDropdown.contains(event.target) && !userDropdownBtn.contains(event.target)) {
                        userDropdown.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>