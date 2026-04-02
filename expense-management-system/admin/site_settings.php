<?php
require_once '../includes/header.php';
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$error = '';
$success = '';

// Fetch current
$stmt = $dbh->query("SELECT * FROM site_settings LIMIT 1");
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$settings) {
    // Insert dummy if not exist
    $dbh->query("INSERT INTO site_settings (home_title, home_description) VALUES ('Title', 'Desc')");
    $stmt = $dbh->query("SELECT * FROM site_settings LIMIT 1");
    $settings = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['home_title']);
    $description = trim($_POST['home_description']);
    $image_update = "";
    
    // Process image if uploaded
    if (isset($_FILES['home_image']) && $_FILES['home_image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['home_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid('home_', true) . '.' . $ext;
            $destination = '../assets/uploads/home/' . $new_filename;
            
            if (move_uploaded_file($_FILES['home_image']['tmp_name'], $destination)) {
                $image_update = ", home_image = '$new_filename'";
                // Delete old image if tracking needed, skipped for simplicity
            } else {
                $error = "Failed to move uploaded image.";
            }
        } else {
            $error = "Invalid image type. Only JPG, PNG, WEBP are allowed.";
        }
    }

    if (empty($error)) {
        if (empty($title) || empty($description)) {
            $error = "Title and description are required.";
        } else {
            $query = "UPDATE site_settings SET home_title = :title, home_description = :desc" . $image_update . " WHERE id = :id";
            $stmt = $dbh->prepare($query);
            if ($stmt->execute([
                'title' => $title,
                'desc' => $description,
                'id' => $settings['id']
            ])) {
                $success = "Home page updated successfully. Visit Guest Home Page to see changes.";
                // refresh
                $stmt = $dbh->query("SELECT * FROM site_settings LIMIT 1");
                $settings = $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $error = "Failed to update database.";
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
                <h1 class="text-2xl font-bold leading-tight text-gray-900">Landing Page Settings</h1>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
            <div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
                <div class="bg-white shadow px-4 py-5 sm:rounded-lg sm:p-6 mb-8 border border-gray-100">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Dynamic Content Manager</h3>
                    <p class="mt-1 text-sm text-gray-500">Modify the text and image shown on the main login/guest landing page.</p>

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

                    <form action="site_settings.php" method="POST" enctype="multipart/form-data" class="mt-6 space-y-6">
                        <div>
                            <label for="home_title" class="block text-sm font-medium text-gray-700">Headline Title</label>
                            <input type="text" name="home_title" id="home_title" required class="mt-1 focus:ring-gray-900 focus:border-gray-900 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md py-2 px-3 border" value="<?php echo htmlspecialchars($settings['home_title']); ?>">
                        </div>

                        <div>
                            <label for="home_description" class="block text-sm font-medium text-gray-700">Description Text</label>
                            <textarea id="home_description" name="home_description" rows="4" required class="mt-1 focus:ring-gray-900 focus:border-gray-900 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md py-2 px-3 border"><?php echo htmlspecialchars($settings['home_description']); ?></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Current Cover Image</label>
                            <div class="mt-2 mb-6">
                                <?php 
                                $display_image = !empty($settings['home_image']) ? '../assets/uploads/home/' . $settings['home_image'] : 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80';
                                ?>
                                <img src="<?php echo htmlspecialchars($display_image); ?>" class="h-48 w-full object-cover rounded-md border border-gray-200 shadow-sm">
                                <?php if(empty($settings['home_image'])): ?>
                                    <p class="mt-2 text-xs text-gray-500 italic">Currently showing the default stock placeholder. Upload a new image to override it.</p>
                                <?php endif; ?>
                            </div>
                            
                            <label class="block text-sm font-medium text-gray-700 border-t pt-6 border-gray-200">Change Cover Image</label>
                            <input type="file" name="home_image" id="home_image" accept=".jpg,.jpeg,.png,.webp" class="mt-3 block text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100 cursor-pointer transition-colors">
                            <p class="mt-2 text-xs text-gray-500">Leave blank to keep the current image above. Best dimensions are a 16:9 ratio (e.g. 1920x1080).</p>
                        </div>

                        <div class="flex justify-end pt-5 border-t border-gray-200">
                            <button type="submit" class="bg-gray-900 border border-transparent rounded-md shadow-sm py-2 px-6 text-sm font-medium text-white hover:bg-gray-800 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900">
                                Update Home Page
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>
<script>
    // Instant Image Preview
    document.getElementById('home_image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgElement = document.querySelector('img.object-cover');
                if (imgElement) {
                    imgElement.src = e.target.result;
                }
            }
            reader.readAsDataURL(file);
        }
    });
</script>
<?php require_once '../includes/validation_scripts.php'; ?>
</body>
</html>
