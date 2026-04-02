<?php
require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/db.php';
require_once '../includes/mailer.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $error = "Please enter your email.";
    } else {
        $stmt = $dbh->prepare("SELECT id, name FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user) {
            $token = bin2hex(random_bytes(32)); // Generate secure random token
            
            // Delete any existing reset tokens
            $stmt = $dbh->prepare("DELETE FROM password_resets WHERE email = :email");
            $stmt->execute(['email' => $email]);

            // Insert new token
            $stmt = $dbh->prepare("INSERT INTO password_resets (email, token) VALUES (:email, :token)");
            $stmt->execute(['email' => $email, 'token' => $token]);

            $reset_link = "http://" . $_SERVER['HTTP_HOST'] . "/Expance management system/expense-management-system/auth/reset_password.php?token=" . $token;

            $subject = "Password Reset Request";
            $body = "<h2>Hello " . htmlspecialchars($user['name']) . ",</h2>
                     <p>We received a request to reset your password. Click the link below to set a new password:</p>
                     <p><a href='$reset_link' style='padding: 10px 20px; background-color: #111827; color: white; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px 0;'>Reset Password</a></p>
                     <p>If you did not request this, please ignore this email.</p>
                     <br><small>If the button doesn't work, copy and paste this link: $reset_link</small>";

            if (sendEmail($email, $subject, $body)) {
                $success = "A password reset link has been sent to your email address.";
            } else {
                $error = "Failed to send the email. Please try again later.";
            }
        } else {
            // Do not reveal if email exists or not strictly for security
            $success = "If that email exists in our system, a password reset link has been sent.";
        }
    }
}
?>

<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <div class="absolute inset-0 z-0 bg-gray-50"></div>
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>

    <div class="max-w-md w-full space-y-8 bg-white/80 backdrop-blur-md p-10 rounded-2xl shadow-xl z-10 border border-gray-100">
        <div>
            <h2 class="mt-2 text-center text-3xl font-extrabold text-gray-900 tracking-tight">
                Reset Password
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Enter your email and we'll send you a link to get back into your account.
            </p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-md">
                <div class="flex">
                    <div class="ml-3"><p class="text-sm text-red-700"><?php echo $error; ?></p></div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-md">
                <div class="flex">
                    <div class="ml-3"><p class="text-sm text-green-700"><?php echo $success; ?></p></div>
                </div>
            </div>
        <?php else: ?>
            <form class="mt-8 space-y-6" action="forgot_password.php" method="POST">
                <div>
                    <label for="email" class="sr-only">Email address</label>
                    <input id="email" name="email" type="email" required class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-shadow sm:text-sm" placeholder="Registered Email address">
                </div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-gray-900 hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-colors shadow-lg shadow-gray-400/50">
                        Send Reset Link
                    </button>
                </div>
            </form>
        <?php endif; ?>
        
        <div class="text-center mt-4">
            <a href="login.php" class="font-medium text-sm text-gray-600 hover:text-gray-900 transition-colors">Return to login</a>
        </div>
    </div>
</div>

<style>
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob { animation: blob 7s infinite; }
</style>

<?php require_once '../includes/footer.php'; ?>
