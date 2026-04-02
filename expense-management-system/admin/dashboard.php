<?php
require_once '../includes/header.php';
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch stats
$stmt = $dbh->query("SELECT COUNT(*) as cnt FROM users WHERE role='employee'");
$totalEmployees = $stmt->fetch()['cnt'];

$stmt = $dbh->query("SELECT COUNT(*) as cnt FROM expenses WHERE status='pending'");
$pendingReqs = $stmt->fetch()['cnt'];

$stmt = $dbh->query("SELECT SUM(amount) as total FROM expenses WHERE status='paid'");
$paidTotal = $stmt->fetch()['total'] ?? 0;

$stmt = $dbh->query("SELECT SUM(amount) as total FROM expenses WHERE status='approved'");
$approvedTotal = $stmt->fetch()['total'] ?? 0;
?>

<div class="flex h-screen bg-gray-100 font-sans">
    <?php require_once '../includes/admin_sidebar.php'; ?>

    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <h1 class="text-2xl font-bold leading-tight text-gray-900">Admin Dashboard</h1>
                <div class="flex items-center">
                    <span class="text-gray-500 text-sm">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
            <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
                
                <div class="mt-4">
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-100">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-blue-50 rounded-md p-3">
                                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dt class="text-sm font-medium text-gray-500 truncate">Total Employees</dt>
                                        <dd class="flex items-baseline"><div class="text-2xl font-semibold text-gray-900"><?php echo $totalEmployees; ?></div></dd>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-100">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-yellow-50 rounded-md p-3">
                                        <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dt class="text-sm font-medium text-gray-500 truncate">Pending Requests</dt>
                                        <dd class="flex items-baseline"><div class="text-2xl font-semibold text-gray-900"><?php echo $pendingReqs; ?></div></dd>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-100">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-green-50 rounded-md p-3">
                                        <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dt class="text-sm font-medium text-gray-500 truncate">Approved Unpaid</dt>
                                        <dd class="flex items-baseline"><div class="text-2xl font-semibold text-gray-900">$<?php echo number_format($approvedTotal, 2); ?></div></dd>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white overflow-hidden shadow rounded-lg border border-gray-100">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 bg-indigo-50 rounded-md p-3">
                                        <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dt class="text-sm font-medium text-gray-500 truncate">Total Payouts</dt>
                                        <dd class="flex items-baseline"><div class="text-2xl font-semibold text-gray-900">$<?php echo number_format($paidTotal, 2); ?></div></dd>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick access chart / graph placeholder or recent users list -->
                <div class="mt-8">
                    <h2 class="text-lg leading-6 font-medium text-gray-900 mb-4">Quick Links</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="manage_expenses.php" class="bg-white border text-center border-gray-200 rounded-lg p-6 hover:shadow-md hover:bg-gray-50 transition-all font-semibold text-gray-700">Review Pending Expenses</a>
                        <a href="site_settings.php" class="bg-white border text-center border-gray-200 rounded-lg p-6 hover:shadow-md hover:bg-gray-50 transition-all font-semibold text-gray-700">Update Home Page Content</a>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
