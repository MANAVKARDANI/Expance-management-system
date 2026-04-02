<footer class="bg-gray-800 text-white py-12 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-2">
                <span class="text-xl font-bold tracking-tight text-white mb-4 block">Expense Management System</span>
                <p class="text-gray-400 text-sm mb-4">
                    Simplify your corporate expenses. Easily add, track, and manage all incoming expense requests from employees in one intuitive dashboard.
                </p>
            </div>
            <div>
                <h3 class="text-sm font-semibold tracking-wider uppercase mb-4">Quick Links</h3>
                <ul class="space-y-2">
                    <li><a href="/Expance management system/expense-management-system/index.php" class="text-gray-400 hover:text-white transition-colors">Home</a></li>
                    <li><a href="/Expance management system/expense-management-system/about.php" class="text-gray-400 hover:text-white transition-colors">About Us</a></li>
                    <li><a href="/Expance management system/expense-management-system/contact.php" class="text-gray-400 hover:text-white transition-colors">Contact</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-sm font-semibold tracking-wider uppercase mb-4">Portal</h3>
                <ul class="space-y-2">
                    <li><a href="/Expance management system/expense-management-system/auth/login.php" class="text-gray-400 hover:text-white transition-colors">Login</a></li>
                    <li><a href="/Expance management system/expense-management-system/auth/register.php" class="text-gray-400 hover:text-white transition-colors">Register</a></li>
                </ul>
            </div>
        </div>
        <div class="mt-8 pt-8 border-t border-gray-700 flex flex-col md:flex-row justify-between items-center">
            <p class="text-sm text-gray-400">&copy; <?php echo date('Y'); ?> Expense Management System. All rights reserved.</p>
        </div>
    </div>
</footer>
<!-- Alpine.js for interactive drop-downs/modals if needed -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<?php require_once 'validation_scripts.php'; ?>
</body>
</html>
