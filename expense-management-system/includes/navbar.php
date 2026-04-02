<?php 
// Ensure session is started in header.php
$base_url = "/Expance management system/expense-management-system";
$is_logged_in = isset($_SESSION['user_id']);
$user_role = $is_logged_in ? $_SESSION['user_role'] : null;
?>
<nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-200" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo and primary nav -->
            <div class="flex">
                <div class="flex-shrink-0 flex items-center">
                    <a href="<?php echo $base_url; ?>/index.php" class="text-2xl font-bold text-gray-900 tracking-tight">ExpManager.</a>
                </div>
                <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                    <a href="<?php echo $base_url; ?>/index.php" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Home</a>
                    <a href="<?php echo $base_url; ?>/about.php" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">About</a>
                    <a href="<?php echo $base_url; ?>/contact.php" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">Contact</a>
                    
                    <?php if($is_logged_in && $user_role === 'employee'): ?>
                        <a href="<?php echo $base_url; ?>/employee/expenses.php" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition-colors">My Expenses</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Search and Auth Links (Right side) -->
            <div class="hidden sm:ml-6 sm:flex sm:items-center sm:space-x-4">
                <!-- Search feature in navbar for guests too, or expenses search? -->
                <div class="relative text-gray-600 mr-2">
                    <form action="<?php echo $is_logged_in && $user_role==='employee' ? $base_url.'/employee/expenses.php' : '#'; ?>" method="GET">
                        <input type="search" name="q" placeholder="Search..." class="bg-gray-100 h-9 px-4 pr-10 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-gray-300 transition-shadow">
                        <button type="submit" class="absolute right-0 top-0 mt-2 mr-3">
                            <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/0m/svg" viewBox="0 0 20 20"><path d="M12.9 14.32a8 8 0 1 1 1.41-1.41l5.35 5.33-1.42 1.42-5.33-5.34zM8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12z"/></svg>
                        </button>
                    </form>
                </div>

                <?php if (!$is_logged_in): ?>
                    <a href="<?php echo $base_url; ?>/auth/login.php" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium transition-colors">Login</a>
                    <a href="<?php echo $base_url; ?>/auth/register.php" class="bg-gray-900 text-white hover:bg-gray-800 px-4 py-2 rounded-md text-sm font-medium transition-colors shadow-sm">Register</a>
                <?php else: ?>
                    <!-- Profile dropdown -->
                    <div class="ml-3 relative" x-data="{ open: false }">
                        <div>
                            <button @click="open = !open" @click.away="open = false" class="bg-white rounded-full flex text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 items-center justify-center h-8 w-8 border border-gray-300 shadow-sm" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                <span class="sr-only">Open user menu</span>
                                <!-- 3 dot icon -->
                                <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                </svg>
                            </button>
                        </div>
                        
                        <!-- Dropdown menu -->
                        <div x-show="open" x-transition.opacity class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
                            <?php if ($user_role === 'admin'): ?>
                                <a href="<?php echo $base_url; ?>/admin/dashboard.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Admin Dashboard</a>
                                <a href="<?php echo $base_url; ?>/admin/profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">My Profile</a>
                            <?php else: ?>
                                <a href="<?php echo $base_url; ?>/employee/dashboard.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Dashboard</a>
                                <a href="<?php echo $base_url; ?>/employee/profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">My Profile</a>
                            <?php endif; ?>
                            <div class="border-t border-gray-100"></div>
                            <a href="<?php echo $base_url; ?>/auth/logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50" role="menuitem">Logout</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Mobile menu button -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-gray-500" aria-controls="mobile-menu" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <!-- Icon when menu is closed -->
                    <svg x-show="!mobileMenuOpen" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <!-- Icon when menu is open -->
                    <svg x-show="mobileMenuOpen" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div x-show="mobileMenuOpen" class="sm:hidden" id="mobile-menu" style="display: none;">
        <div class="pt-2 pb-3 space-y-1">
            <a href="<?php echo $base_url; ?>/index.php" class="border-transparent text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700 block pl-3 pr-4 py-2 border-l-4 text-base font-medium">Home</a>
            <a href="<?php echo $base_url; ?>/about.php" class="border-transparent text-gray-500 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-700 block pl-3 pr-4 py-2 border-l-4 text-base font-medium">About</a>
        </div>
        
        <?php if (!$is_logged_in): ?>
        <div class="pt-4 pb-3 border-t border-gray-200">
            <div class="space-y-1">
                <a href="<?php echo $base_url; ?>/auth/login.php" class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">Login</a>
                <a href="<?php echo $base_url; ?>/auth/register.php" class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">Register</a>
            </div>
        </div>
        <?php else: ?>
        <div class="pt-4 pb-3 border-t border-gray-200">
            <div class="flex items-center px-4 mb-3">
                <div class="ml-3">
                    <div class="text-base font-medium text-gray-800"><?php echo htmlspecialchars($_SESSION['user_name']); ?></div>
                    <div class="text-sm font-medium text-gray-500"><?php echo htmlspecialchars($_SESSION['user_email']); ?></div>
                </div>
            </div>
            <div class="space-y-1">
                <?php if ($user_role === 'admin'): ?>
                    <a href="<?php echo $base_url; ?>/admin/dashboard.php" class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">Admin Dashboard</a>
                    <a href="<?php echo $base_url; ?>/admin/profile.php" class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">My Profile</a>
                <?php else: ?>
                    <a href="<?php echo $base_url; ?>/employee/dashboard.php" class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">Dashboard</a>
                    <a href="<?php echo $base_url; ?>/employee/profile.php" class="block px-4 py-2 text-base font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-100">My Profile</a>
                <?php endif; ?>
                <a href="<?php echo $base_url; ?>/auth/logout.php" class="block px-4 py-2 text-base font-medium text-red-500 hover:text-red-800 hover:bg-gray-100">Logout</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</nav>
