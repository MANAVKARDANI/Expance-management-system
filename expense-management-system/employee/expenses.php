<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'employee') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$search = $_GET['q'] ?? '';

// Build query
$query = "SELECT * FROM expenses WHERE user_id = :user_id";
$params = ['user_id' => $user_id];

if ($search) {
    $query .= " AND title LIKE :search";
    $params['search'] = "%$search%";
}

$query .= " ORDER BY created_at DESC";

$stmt = $dbh->prepare($query);
$stmt->execute($params);
$expenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getStatusBadge($status) {
    switch ($status) {
        case 'approved': return '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">Approved</span>';
        case 'rejected': return '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Rejected</span>';
        case 'paid': return '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Paid</span>';
        default: return '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>';
    }
}
?>

<div class="py-10 bg-gray-50 flex-grow">
    <header class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8 flex flex-col md:flex-row md:items-center justify-between">
        <h1 class="text-3xl font-bold leading-tight text-gray-900 mb-4 md:mb-0">
            My Expenses
        </h1>
        <form action="" method="GET" class="flex">
            <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by title..." class="shadow-sm focus:ring-gray-900 focus:border-gray-900 block w-full sm:text-sm border-gray-300 rounded-l-md px-4 py-2 border">
            <button type="submit" class="-ml-px relative inline-flex items-center space-x-2 px-4 py-2 border border-gray-300 text-sm font-medium rounded-r-md text-gray-700 bg-gray-50 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-gray-900 focus:border-gray-900">
                Search
            </button>
        </form>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col">
            <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
                <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                    <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Title</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Date</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Amount</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Attachment</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php if(empty($expenses)): ?>
                                    <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No expenses found matching your query.</td></tr>
                                <?php else: foreach($expenses as $exp): ?>
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($exp['title']); ?></div>
                                            <div class="text-xs text-gray-500 truncate max-w-xs" title="<?php echo htmlspecialchars($exp['description']); ?>"><?php echo htmlspecialchars($exp['description']); ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo date('M d, Y', strtotime($exp['bill_date'])); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">$<?php echo number_format($exp['amount'], 2); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap"><?php echo getStatusBadge($exp['status']); ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 hover:underline">
                                            <a href="../assets/uploads/bills/<?php echo htmlspecialchars($exp['bill_file']); ?>" target="_blank">View File</a>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php require_once '../includes/footer.php'; ?>
