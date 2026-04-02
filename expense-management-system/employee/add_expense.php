<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'employee') {
    header("Location: ../auth/login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $bill_date = $_POST['bill_date'];
    $amount = $_POST['amount'];
    
    // File upload handle
    if (isset($_FILES['bill_file']) && $_FILES['bill_file']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
        $filename = $_FILES['bill_file']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid('bill_', true) . '.' . $ext;
            $destination = '../assets/uploads/bills/' . $new_filename;
            
            if (move_uploaded_file($_FILES['bill_file']['tmp_name'], $destination)) {
                $stmt = $dbh->prepare("INSERT INTO expenses (user_id, title, description, bill_date, amount, bill_file, status) VALUES (:user_id, :title, :description, :bill_date, :amount, :bill_file, 'pending')");
                if ($stmt->execute([
                    'user_id' => $_SESSION['user_id'],
                    'title' => $title,
                    'description' => $description,
                    'bill_date' => $bill_date,
                    'amount' => $amount,
                    'bill_file' => $new_filename
                ])) {
                    $success = "Expense request submitted successfully!";
                } else {
                    $error = "Failed to submit expense request to database.";
                }
            } else {
                $error = "Failed to move uploaded file.";
            }
        } else {
            $error = "Invalid file type. Only JPG, PNG, and PDF are allowed.";
        }
    } else {
        $error = "Please upload a bill file.";
    }
}
?>

<div class="py-10 bg-gray-50 flex-grow">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow px-4 py-5 sm:rounded-lg sm:p-6 border border-gray-100">
            <div class="md:grid md:grid-cols-3 md:gap-6">
                <div class="md:col-span-1">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Add New Expense</h3>
                    <p class="mt-1 text-sm text-gray-500">Provide details of your expense for reimbursement.</p>
                </div>
                <div class="mt-5 md:mt-0 md:col-span-2">
                    <?php if ($error): ?>
                        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
                            <p class="text-sm text-red-700"><?php echo $error; ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4">
                            <p class="text-sm text-green-700"><?php echo $success; ?></p>
                        </div>
                    <?php endif; ?>

                    <form action="add_expense.php" method="POST" enctype="multipart/form-data">
                        <div class="grid grid-cols-6 gap-6">
                            <div class="col-span-6 sm:col-span-4">
                                <label for="title" class="block text-sm font-medium text-gray-700">Expense Title</label>
                                <input type="text" name="title" id="title" required class="mt-1 focus:ring-gray-900 focus:border-gray-900 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md py-2 px-3 border">
                            </div>

                            <div class="col-span-6">
                                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea id="description" name="description" rows="3" required class="mt-1 focus:ring-gray-900 focus:border-gray-900 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md py-2 px-3 border"></textarea>
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="bill_date" class="block text-sm font-medium text-gray-700">Date of Bill</label>
                                <input type="date" name="bill_date" id="bill_date" required class="mt-1 focus:ring-gray-900 focus:border-gray-900 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md py-2 px-3 border">
                            </div>

                            <div class="col-span-6 sm:col-span-3">
                                <label for="amount" class="block text-sm font-medium text-gray-700">Amount ($)</label>
                                <input type="number" step="0.01" name="amount" id="amount" required class="mt-1 focus:ring-gray-900 focus:border-gray-900 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md py-2 px-3 border">
                            </div>

                            <div class="col-span-6 relative">
                                <label class="block text-sm font-medium text-gray-700">Attach Bill File (JPG, PNG, PDF)</label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                    <div class="space-y-1 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <div class="flex text-sm text-gray-600 justify-center">
                                            <label for="bill_file" class="relative cursor-pointer bg-white rounded-md font-medium text-gray-900 hover:text-gray-700 focus-within:outline-none">
                                                <span>Upload a file</span>
                                                <input id="bill_file" name="bill_file" type="file" class="sr-only" required accept=".jpeg,.jpg,.png,.pdf">
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end">
                            <a href="dashboard.php" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 mr-3">Cancel</a>
                            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-gray-900 hover:bg-gray-800">Submit Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
