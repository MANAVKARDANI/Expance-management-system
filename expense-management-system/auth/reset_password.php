<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/db.php';

$error = '';
$success = '';
$email = $_GET['email'] ?? $_POST['email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $otp = trim($_POST['otp'] ?? '');
    $new_password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($email) || empty($otp) || empty($new_password) || empty($confirm_password)) {
        $error = "All fields are required.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Validate OTP
        $stmt = $dbh->prepare("SELECT email FROM password_resets WHERE email = :email AND token = :token");
        $stmt->execute(['email' => $email, 'token' => $otp]);
        $reset = $stmt->fetch();

        if (!$reset) {
            $error = "Invalid OTP or email.";
        } else {
            // Update password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $dbh->prepare("UPDATE users SET password = :password WHERE email = :email");
            $stmt->execute(['password' => $hashed_password, 'email' => $email]);

            // Delete token
            $stmt = $dbh->prepare("DELETE FROM password_resets WHERE email = :email");
            $stmt->execute(['email' => $email]);

            $success = "Password updated successfully. You can now login.";
        }
    }
}
?>

<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <div class="absolute inset-0 z-0 bg-gray-50"></div>
    <div class="max-w-md w-full space-y-8 bg-white/80 backdrop-blur-md p-10 rounded-2xl shadow-xl z-10 border border-gray-100">
        <div>
            <h2 class="mt-2 text-center text-3xl font-extrabold text-gray-900 tracking-tight">
                Create New Password
            </h2>
            <?php if (empty($success)): ?>
            <p class="mt-2 text-center text-sm text-gray-600">
                Please enter the OTP sent to your email along with your new password.
            </p>
            <?php endif; ?>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-md">
                <div class="ml-3"><p class="text-sm text-red-700"><?php echo $error; ?></p></div>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-md">
                <div class="ml-3"><p class="text-sm text-green-700"><?php echo $success; ?></p></div>
            </div>
            <div class="text-center mt-4">
                <a href="login.php" class="inline-flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-gray-900 hover:bg-gray-800 transition-colors shadow-lg w-full">Go to Login</a>
            </div>
        <?php else: ?>
            <form class="mt-8 space-y-6" action="reset_password.php" method="POST">
                <div class="space-y-4">
                    <div>
                        <label for="email" class="sr-only">Email Address</label>
                        <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($email); ?>" readonly class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 bg-gray-100 text-gray-500 focus:outline-none sm:text-sm" placeholder="Email Address">
                    </div>
                    <div>
                        <label for="otp" class="sr-only">OTP</label>
                        <input id="otp" name="otp" type="text" required class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow sm:text-sm" placeholder="6-digit OTP" maxlength="6">
                    </div>
                    <div>
                        <label for="password" class="sr-only">New Password</label>
                        <input id="password" name="password" type="password" required class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow sm:text-sm" placeholder="New Password">
                    </div>
                    <div>
                        <label for="confirm_password" class="sr-only">Confirm Password</label>
                        <input id="confirm_password" name="confirm_password" type="password" required class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow sm:text-sm" placeholder="Confirm Password">
                    </div>
                </div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-gray-900 hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-colors shadow-lg shadow-gray-400/50">
                        Update Password
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
