<?php
require_once '../includes/header.php';
require_once '../includes/db.php';
require_once '../includes/mailer.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$error = '';
$success = '';

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['expense_id']) && isset($_POST['status'])) {
    $expense_id = $_POST['expense_id'];
    $status = $_POST['status'];
    
    // Valid statuses from enum
    $allowed_statuses = ['pending', 'approved', 'rejected', 'paid'];
    if (in_array($status, $allowed_statuses)) {
        $stmt = $dbh->prepare("UPDATE expenses SET status = :status WHERE id = :id");
        if ($stmt->execute(['status' => $status, 'id' => $expense_id])) {
            $success = "Expense status updated to " . ucfirst($status) . ".";
            
            // Send email to user
            $stmt = $dbh->prepare("SELECT e.title, e.amount, u.name, u.email FROM expenses e JOIN users u ON e.user_id = u.id WHERE e.id = :id");
            $stmt->execute(['id' => $expense_id]);
            $details = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($details) {
                $subject = "Expense Update: " . htmlspecialchars($details['title']);
                $body = "<h2>Hello " . htmlspecialchars($details['name']) . ",</h2>
                         <p>The status of your expense request has been updated.</p>
                         <p><strong>Expense:</strong> " . htmlspecialchars($details['title']) . "</p>
                         <p><strong>Amount:</strong> $" . number_format($details['amount'], 2) . "</p>
                         <p><strong>New Status:</strong> " . ucfirst($status) . "</p>";
                sendEmail($details['email'], $subject, $body);
            }
        } else {
            $error = "Failed to update expense status.";
        }
    }
}

// Handle Filter
$filter = $_GET['filter'] ?? 'all';
$allowed_filters = ['all', 'pending', 'approved', 'rejected', 'paid'];
if (!in_array($filter, $allowed_filters)) {
    $filter = 'all';
}

$params = [];
$query = "SELECT e.id, e.title, e.amount, e.bill_date, e.status, e.created_at, e.bill_file, u.name as user_name FROM expenses e JOIN users u ON e.user_id = u.id";

if ($filter !== 'all') {
    $query .= " WHERE e.status = :status";
    $params['status'] = $filter;
}
$query .= " ORDER BY e.created_at DESC";

$stmt = $dbh->prepare($query);
$stmt->execute($params);
$expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getStatusBadgeClass($status) {
    switch ($status) {
        case 'approved': return 'bg-blue-100 text-blue-800';
        case 'rejected': return 'bg-red-100 text-red-800';
        case 'paid': return 'bg-green-100 text-green-800';
        default: return 'bg-yellow-100 text-yellow-800'; // pending
    }
}
?>

<div class="flex h-screen bg-gray-100 font-sans">
    <?php require_once '../includes/admin_sidebar.php'; ?>

    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4">
                <h1 class="text-2xl font-bold leading-tight text-gray-900">Manage Expense Requests</h1>
                <form method="GET" class="flex items-center gap-2 bg-gray-50 p-2 rounded-lg border border-gray-200">
                    <label for="filter" class="text-sm font-medium text-gray-700 whitespace-nowrap">Filter Status:</label>
                    <select name="filter" id="filter" onchange="this.form.submit()" class="block w-40 pl-3 pr-10 py-1.5 text-sm border-gray-300 focus:outline-none focus:ring-gray-900 focus:border-gray-900 rounded-md border bg-white cursor-pointer shadow-sm">
                        <option value="all" <?php echo $filter == 'all' ? 'selected' : ''; ?>>All Expenses</option>
                        <option value="pending" <?php echo $filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="approved" <?php echo $filter == 'approved' ? 'selected' : ''; ?>>Approved</option>
                        <option value="rejected" <?php echo $filter == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        <option value="paid" <?php echo $filter == 'paid' ? 'selected' : ''; ?>>Paid</option>
                    </select>
                </form>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
            <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
                
                <?php if ($error): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4 shadow-sm">
                        <p class="text-sm text-red-700"><?php echo htmlspecialchars($error); ?></p>
                    </div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4 shadow-sm">
                        <p class="text-sm text-green-700"><?php echo htmlspecialchars($success); ?></p>
                    </div>
                <?php endif; ?>

                <!-- Expenses Table -->
                <div class="flex flex-col">
                    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                        <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                            <div class="shadow overflow-hidden border border-gray-200 sm:rounded-lg">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Employee</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Title/Date</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Amount</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Proof</th>
                                            <th scope="col" class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">Manage Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <?php if(empty($expenses)): ?>
                                            <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500 font-medium">No expense requests found based on current filter.</td></tr>
                                        <?php else: foreach ($expenses as $exp): ?>
                                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                    <?php echo htmlspecialchars($exp['user_name']); ?>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm text-gray-900 font-semibold"><?php echo htmlspecialchars($exp['title']); ?></div>
                                                    <div class="text-sm text-gray-500"><?php echo date('M d, Y', strtotime($exp['bill_date'])); ?></div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">
                                                    $<?php echo number_format($exp['amount'], 2); ?>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?php echo getStatusBadgeClass($exp['status']); ?> shadow-sm">
                                                        <?php echo ucfirst(htmlspecialchars($exp['status'])); ?>
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600">
                                                    <a href="../assets/uploads/bills/<?php echo htmlspecialchars($exp['bill_file']); ?>" target="_blank" class="hover:text-blue-800 underline flex items-center gap-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                        View
                                                    </a>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                    <form method="POST" action="manage_expenses.php?filter=<?php echo htmlspecialchars($filter); ?>" class="inline-block">
                                                        <input type="hidden" name="expense_id" value="<?php echo $exp['id']; ?>">
                                                        <select name="status" onchange="this.form.submit()" class="block w-full pl-3 pr-8 py-1.5 text-sm border-gray-300 focus:outline-none focus:ring-gray-900 focus:border-gray-900 rounded-md border bg-white cursor-pointer hover:border-gray-400 transition-colors shadow-sm font-medium text-gray-700">
                                                            <option value="pending" <?php echo $exp['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                            <option value="approved" <?php echo $exp['status'] == 'approved' ? 'selected' : ''; ?>>Approved</option>
                                                            <option value="rejected" <?php echo $exp['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                                            <option value="paid" <?php echo $exp['status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                                        </select>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>
<?php require_once '../includes/validation_scripts.php'; ?>
</body>
</html>
