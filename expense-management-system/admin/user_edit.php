<?php
require_once '../includes/header.php';
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$error = '';
$success = '';
$edit_id = $_GET['id'] ?? null;

if (!$edit_id) {
    header("Location: manage_users.php");
    exit();
}

// Fetch user
$stmt = $dbh->prepare("SELECT id, name, email, phone, role FROM users WHERE id = :id");
$stmt->execute(['id' => $edit_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: manage_users.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $role = $_POST['role'];

    if (empty($name) || empty($phone) || empty($role)) {
        $error = "All fields except password are required.";
    } else {
        $query = "UPDATE users SET name = :name, phone = :phone, role = :role WHERE id = :id";
        $params = ['name' => $name, 'phone' => $phone, 'role' => $role, 'id' => $edit_id];

        if (!empty($_POST['password'])) {
            $query = "UPDATE users SET name = :name, phone = :phone, role = :role, password = :password WHERE id = :id";
            $params['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }

        $stmt = $dbh->prepare($query);
        if ($stmt->execute($params)) {
            $success = "User updated successfully.";
            // Refetch user
            $stmt = $dbh->prepare("SELECT id, name, email, phone, role FROM users WHERE id = :id");
            $stmt->execute(['id' => $edit_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $error = "Failed to update user.";
        }
    }
}
?>

<div class="flex h-screen bg-gray-100 font-sans">
    <?php require_once '../includes/admin_sidebar.php'; ?>

    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-bold leading-tight text-gray-900">Edit User: <?php echo htmlspecialchars($user['name']); ?></h1>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
            <div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
                <div class="bg-white shadow px-4 py-5 sm:rounded-lg sm:p-6 mb-8 border border-gray-100">
                    <?php if ($error): ?>
                        <div class="mt-4 bg-red-50 border-l-4 border-red-500 p-4 mb-4">
                            <p class="text-sm text-red-700"><?php echo htmlspecialchars($error); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="mt-4 bg-green-50 border-l-4 border-green-500 p-4 mb-4">
                            <p class="text-sm text-green-700"><?php echo htmlspecialchars($success); ?></p>
                        </div>
                    <?php endif; ?>

                    <form action="user_edit.php?id=<?php echo $edit_id; ?>" method="POST" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Email Address (Read-only)</label>
                            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled class="mt-1 block w-full bg-gray-100 shadow-sm sm:text-sm border-gray-300 rounded-md py-2 px-3 border cursor-not-allowed text-gray-500">
                        </div>

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input type="text" name="name" id="name" required value="<?php echo htmlspecialchars($user['name']); ?>" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md py-2 px-3 border">
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                            <input type="text" name="phone" id="phone" required value="<?php echo htmlspecialchars($user['phone']); ?>" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md py-2 px-3 border">
                        </div>

                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                            <select id="role" name="role" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md border bg-white">
                                <option value="employee" <?php echo $user['role'] == 'employee' ? 'selected' : ''; ?>>Employee</option>
                                <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">New Password (leave blank to keep current)</label>
                            <input type="password" name="password" id="password" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md py-2 px-3 border">
                        </div>

                        <div class="flex justify-end gap-3 mt-6">
                            <a href="manage_users.php" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</a>
                            <button type="submit" class="bg-gray-900 border border-transparent rounded-md shadow-sm py-2 px-4 text-sm font-medium text-white hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
<?php require_once '../includes/validation_scripts.php'; ?>
</body>
</html>
