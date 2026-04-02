<?php
$base_url = "/Expance management system/expense-management-system";
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="hidden md:flex md:flex-shrink-0">
    <div class="flex flex-col w-64 bg-gray-800 border-r border-gray-700">
        <div class="flex items-center justify-center h-16 bg-gray-900 border-b border-gray-700">
            <span class="text-white text-lg font-bold tracking-wider">Admin Panel</span>
        </div>
        <div class="flex flex-col flex-1 overflow-y-auto">
            <nav class="flex-1 px-2 py-4 space-y-2">
                <a href="<?php echo $base_url; ?>/admin/dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white'; ?> group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors">
                    <svg class="mr-3 h-5 w-5 <?php echo $current_page == 'dashboard.php' ? 'text-gray-300' : 'text-gray-400 group-hover:text-gray-300'; ?>" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

                <a href="<?php echo $base_url; ?>/admin/manage_expenses.php" class="<?php echo strpos($current_page, 'manage_expenses') !== false ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white'; ?> group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5 <?php echo strpos($current_page, 'manage_expenses') !== false ? 'text-gray-300' : 'text-gray-400 group-hover:text-gray-300'; ?>" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                    Manage Requests
                </a>

                <a href="<?php echo $base_url; ?>/admin/paid_expenses.php" class="<?php echo $current_page == 'paid_expenses.php' ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white'; ?> group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5 <?php echo $current_page == 'paid_expenses.php' ? 'text-gray-300' : 'text-gray-400 group-hover:text-gray-300'; ?>" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Paid Expenses
                </a>
                
                <a href="<?php echo $base_url; ?>/admin/manage_users.php" class="<?php echo strpos($current_page, 'manage_users') !== false ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white'; ?> group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5 <?php echo strpos($current_page, 'manage_users') !== false ? 'text-gray-300' : 'text-gray-400 group-hover:text-gray-300'; ?>" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    Manage Users
                </a>

                <a href="<?php echo $base_url; ?>/admin/site_settings.php" class="<?php echo $current_page == 'site_settings.php' ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white'; ?> group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5 <?php echo $current_page == 'site_settings.php' ? 'text-gray-300' : 'text-gray-400 group-hover:text-gray-300'; ?>" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Home Details
                </a>

                <a href="<?php echo $base_url; ?>/admin/profile.php" class="<?php echo strpos($current_page, 'profile') !== false ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white'; ?> group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors">
                    <svg class="mr-3 flex-shrink-0 h-5 w-5 <?php echo strpos($current_page, 'profile') !== false ? 'text-gray-300' : 'text-gray-400 group-hover:text-gray-300'; ?>" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Profile
                </a>
            </nav>
        </div>
        <div class="flex-shrink-0 flex bg-gray-900 p-4 border-t border-gray-700 justify-center">
            <a href="<?php echo $base_url; ?>/auth/logout.php" class="flex items-center text-sm font-medium text-red-500 hover:text-red-400 transition-colors">
                <svg class="mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Logout
            </a>
        </div>
    </div>
</div>
