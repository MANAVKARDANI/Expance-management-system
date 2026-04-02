<?php
require_once '../includes/header.php';
require_once '../includes/db.php';
require_once '../includes/mailer.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Fetch current
$stmt = $dbh->prepare("SELECT name, email, phone FROM users WHERE id = :id");
$stmt->execute(['id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    if (empty($name) || empty($email) || empty($phone)) {
        $error = "Name, Email, and Phone cannot be empty.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please provide a valid email format.";
    } else {
        // Check uniqueness of email
        $check = $dbh->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
        $check->execute(['email' => $email, 'id' => $user_id]);
        if ($check->fetch()) {
            $error = "This email address is already in use by another account.";
        } else {
            // Track specific changes to report in the email
            $changes = [];
            if ($user['name'] !== $name) $changes[] = "Name updated to: <strong>" . htmlspecialchars($name) . "</strong>";
            if ($user['phone'] !== $phone) $changes[] = "Phone updated to: <strong>" . htmlspecialchars($phone) . "</strong>";
            if (!empty($password)) $changes[] = "Your secure <strong>Password</strong> was reset";
            
            $email_changed = ($user['email'] !== $email);
            if ($email_changed) $changes[] = "Email Address updated from <strong>" . htmlspecialchars($user['email']) . "</strong> to <strong>" . htmlspecialchars($email) . "</strong>";

            if (!empty($password)) {
                $stmt = $dbh->prepare("UPDATE users SET name = :name, email = :email, phone = :phone, password = :password WHERE id = :id");
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $params = ['name' => $name, 'email' => $email, 'phone' => $phone, 'password' => $hashed, 'id' => $user_id];
            } else {
                $stmt = $dbh->prepare("UPDATE users SET name = :name, email = :email, phone = :phone WHERE id = :id");
                $params = ['name' => $name, 'email' => $email, 'phone' => $phone, 'id' => $user_id];
            }
            
            if ($stmt->execute($params)) {
                
                // Dispatch notification emails if fields were changed
                if (!empty($changes)) {
                    $subject = "Security Alert: Profile Details Updated";
                    $changes_html = "<ul><li>" . implode("</li><li>", $changes) . "</li></ul>";
                    $body = "<h2>Profile Update Confirmation</h2>
                             <p>Hello " . htmlspecialchars($name) . ",</p>
                             <p>Your administration profile has just been modified. The following changes were securely recorded:</p>
                             $changes_html
                             <p>If you did not authorize these changes, please notify our main system administrator immediately.</p>";

                    if ($email_changed) {
                        sendEmail($user['email'], $subject, $body); // To old email
                        sendEmail($email, $subject, $body);         // To new email
                    } else {
                        sendEmail($user['email'], $subject, $body); // To current email
                    }
                }

                $success = "Profile updated successfully.";
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $user['name'] = $name;
                $user['email'] = $email;
                $user['phone'] = $phone;
            } else {
                $error = "Failed to update profile.";
            }
        }
    }
}
?>

<div class="flex h-screen bg-gray-100 font-sans">
    <?php require_once '../includes/admin_sidebar.php'; ?>

    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-bold leading-tight text-gray-900">Edit Admin Profile</h1>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
            <div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
                
                <div class="bg-white shadow px-4 py-5 sm:rounded-lg sm:p-6 border border-gray-100">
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

                    <form action="profile_edit.php" method="POST" class="space-y-6">
                        <div class="grid grid-cols-1 gap-y-6 sm:grid-cols-2 sm:gap-x-8">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                                <input type="text" name="name" id="name" required class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md border" value="<?php echo htmlspecialchars($user['name']); ?>">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                                <input type="email" name="email" id="email" required class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md border" value="<?php echo htmlspecialchars($user['email']); ?>">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                                <input type="text" name="phone" id="phone" required class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md border" value="<?php echo htmlspecialchars($user['phone']); ?>">
                            </div>
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700">New Password <span class="text-gray-400 font-normal">(Leave blank to keep current)</span></label>
                                <input type="password" name="password" id="password" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md border" placeholder="Enter new password">
                            </div>
                        </div>

                        <div class="flex justify-end pt-5 border-t border-gray-200 mt-6 gap-3">
                            <a href="profile.php" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 text-center">Cancel</a>
                            <button type="submit" class="bg-gray-900 border border-transparent rounded-md shadow-sm py-2 px-6 text-sm font-medium text-white hover:bg-gray-800 transition-colors">
                                Save Profile
                            </button>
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
