<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/db.php';
require_once '../includes/mailer.php';

if (!isset($_SESSION['user_id'])) {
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
        $error = "Name, Email, and Phone fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format provided.";
    } else {
        // Check uniqueness of email
        $check = $dbh->prepare("SELECT id FROM users WHERE email = :email AND id != :id");
        $check->execute(['email' => $email, 'id' => $user_id]);
        if ($check->fetch()) {
            $error = "The requested email address is already in use by another user.";
        } else {
            // Track exact changes for the security notification
            $changes = [];
            if ($user['name'] !== $name) $changes[] = "Name updated to: <strong>" . htmlspecialchars($name) . "</strong>";
            if ($user['phone'] !== $phone) $changes[] = "Contact Phone updated to: <strong>" . htmlspecialchars($phone) . "</strong>";
            if (!empty($password)) $changes[] = "Your account <strong>Password</strong> was reset";
            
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
                
                // Dispatch notifications if any field was genuinely changed
                if (!empty($changes)) {
                    $subject = "Security Notice: Your Profile Information Changed";
                    $changes_html = "<ul><li>" . implode("</li><li>", $changes) . "</li></ul>";
                    $body = "<h2>Profile Activity Logged</h2>
                             <p>Hello " . htmlspecialchars($name) . ",</p>
                             <p>A recent update was made to your employee account in the Expense Management System. The following details were modified:</p>
                             $changes_html
                             <p>If you did NOT perform these updates, please contact your administrator immediately.</p>";

                    if ($email_changed) {
                        sendEmail($user['email'], $subject, $body); // To old email
                        sendEmail($email, $subject, $body);         // To new email
                    } else {
                        sendEmail($user['email'], $subject, $body); // To current email
                    }
                }

                $success = "Profile updated successfully.";
                $_SESSION['user_name'] = $name; // Update session
                $_SESSION['user_email'] = $email; // Update session
                $user['name'] = $name;
                $user['email'] = $email;
                $user['phone'] = $phone;
            } else {
                $error = "Failed to update profile settings.";
            }
        }
    }
}
?>

<div class="py-10 bg-gray-50 flex-grow">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow sm:rounded-lg border border-gray-100">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-xl leading-6 font-bold text-gray-900 border-b pb-4 border-gray-200">Personal Information</h3>
                <div class="mt-2 text-sm text-gray-500 mb-6">
                    <p>Update your account details and credentials here.</p>
                </div>

                <?php if ($error): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 shadow-sm">
                        <p class="text-sm text-red-700"><?php echo htmlspecialchars($error); ?></p>
                    </div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 shadow-sm">
                        <p class="text-sm text-green-700"><?php echo htmlspecialchars($success); ?></p>
                    </div>
                <?php endif; ?>

                <form class="space-y-6" action="profile_edit.php" method="POST">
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
                            <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                            <input type="text" name="phone" id="phone" required class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md border" value="<?php echo htmlspecialchars($user['phone']); ?>">
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">New Password <span class="text-gray-400 font-normal">(Leave blank to keep active password)</span></label>
                            <input type="password" name="password" id="password" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md border">
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between mt-8 pt-6 border-t border-gray-200">
                        <a href="profile.php" class="text-sm font-medium text-indigo-600 hover:text-indigo-900 transition-colors">&larr; Return to Profile</a>
                        <button type="submit" class="inline-flex items-center justify-center px-6 py-2 border border-transparent shadow-sm font-medium rounded-md text-white bg-gray-900 hover:bg-gray-800 transition-colors text-sm">
                            Save changes
                        </button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
