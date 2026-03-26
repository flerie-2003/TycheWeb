<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Redirect if not logged in or not applicant
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'applicant') {
    header("Location: ../index.php");
    exit();
}

require_once '../db.php';

$user_id = $_SESSION['user_id'];

// Fetch user data
$stmt = $pdo->prepare("SELECT first_name, last_name FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found in database.");
}

$first_name = $user['first_name'];
$last_name  = $user['last_name'];
$initials   = strtoupper(substr($first_name, 0, 1) . substr($last_name, 0, 1));

// Fetch profile data
// Fetch profile data
$stmt = $pdo->prepare("SELECT * FROM applicant_profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

// If no profile exists, create an empty array
if (!$profile) {
    $profile = [];
}

// Helper function to safely output form values
function p($profile, $key) {
    return htmlspecialchars($profile[$key] ?? '');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <style>
        /* Basic styling – replace with your own CSS later */
        body { font-family: sans-serif; padding: 20px; background: #f5f7fa; }
        .container { max-width: 800px; margin: 0 auto; }
        h1 { margin-bottom: 5px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .form-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        textarea { height: 100px; }
        .btn-primary { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-primary:hover { background: #0056b3; }
    </style>
</head>
<body>
<div class="container">
    <h1>My Profile (<?php echo htmlspecialchars($first_name . ' ' . $last_name); ?>)</h1>

    <?php if (isset($_GET['saved'])): ?>
        <div class="success">✅ Profile saved successfully!</div>
    <?php endif; ?>

    <form action="save_profile.php" method="POST">
        <!-- Basic Information -->
        <div class="form-card">
            <h2>Basic Information</h2>
            <div class="form-grid">
                <div class="form-group">
                    <label>Middle Name</label>
                    <input type="text" name="middle_name" value="<?php echo p($profile, 'middle_name'); ?>">
                </div>
                <div class="form-group">
                    <label>Suffix</label>
                    <input type="text" name="suffix" value="<?php echo p($profile, 'suffix'); ?>">
                </div>
                <div class="form-group">
                    <label>Birth Date</label>
                    <input type="date" name="birth_date" value="<?php echo p($profile, 'birth_date'); ?>">
                </div>
                <div class="form-group">
                    <label>Birth Place</label>
                    <input type="text" name="birth_place" value="<?php echo p($profile, 'birth_place'); ?>">
                </div>
                <div class="form-group">
                    <label>Citizenship</label>
                    <input type="text" name="citizenship" value="<?php echo p($profile, 'citizenship'); ?>">
                </div>
                <div class="form-group">
                    <label>Civil Status</label>
                    <select name="civil_status">
                        <option value="">-- Select --</option>
                        <?php foreach(['Single','Married','Widowed','Separated','Divorced'] as $opt): ?>
                            <option value="<?php echo $opt; ?>" <?php echo p($profile,'civil_status')==$opt?'selected':''; ?>><?php echo $opt; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Sex</label>
                    <select name="sex">
                        <option value="">-- Select --</option>
                        <option value="Male" <?php echo p($profile,'sex')=='Male'?'selected':''; ?>>Male</option>
                        <option value="Female" <?php echo p($profile,'sex')=='Female'?'selected':''; ?>>Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Blood Type</label>
                    <select name="blood_type">
                        <option value="">-- Select --</option>
                        <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt): ?>
                            <option value="<?php echo $bt; ?>" <?php echo p($profile,'blood_type')==$bt?'selected':''; ?>><?php echo $bt; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Height (cm)</label>
                    <input type="number" name="height" value="<?php echo p($profile, 'height'); ?>">
                </div>
                <div class="form-group">
                    <label>Weight (kg)</label>
                    <input type="number" name="weight" value="<?php echo p($profile, 'weight'); ?>">
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="form-card">
            <h2>Contact Information</h2>
            <div class="form-grid">
                <div class="form-group"><label>Phone</label><input type="text" name="phone" value="<?php echo p($profile,'phone'); ?>"></div>
                <div class="form-group"><label>Mobile</label><input type="text" name="mobile" value="<?php echo p($profile,'mobile'); ?>"></div>
                <div class="form-group"><label>House No.</label><input type="text" name="house_no" value="<?php echo p($profile,'house_no'); ?>"></div>
                <div class="form-group"><label>Street</label><input type="text" name="street" value="<?php echo p($profile,'street'); ?>"></div>
                <div class="form-group"><label>Barangay</label><input type="text" name="barangay" value="<?php echo p($profile,'barangay'); ?>"></div>
                <div class="form-group"><label>City/Municipality</label><input type="text" name="city" value="<?php echo p($profile,'city'); ?>"></div>
                <div class="form-group"><label>Province</label><input type="text" name="province" value="<?php echo p($profile,'province'); ?>"></div>
                <div class="form-group"><label>Zip Code</label><input type="text" name="zip_code" value="<?php echo p($profile,'zip_code'); ?>"></div>
            </div>
        </div>

        <!-- Government IDs -->
        <div class="form-card">
            <h2>Government IDs</h2>
            <div class="form-grid">
                <div class="form-group"><label>GSIS No.</label><input type="text" name="gsis_no" value="<?php echo p($profile,'gsis_no'); ?>"></div>
                <div class="form-group"><label>Pag-IBIG No.</label><input type="text" name="pagibig_no" value="<?php echo p($profile,'pagibig_no'); ?>"></div>
                <div class="form-group"><label>PhilHealth No.</label><input type="text" name="philhealth_no" value="<?php echo p($profile,'philhealth_no'); ?>"></div>
                <div class="form-group"><label>SSS No.</label><input type="text" name="sss_no" value="<?php echo p($profile,'sss_no'); ?>"></div>
                <div class="form-group"><label>TIN No.</label><input type="text" name="tin_no" value="<?php echo p($profile,'tin_no'); ?>"></div>
            </div>
        </div>

        <!-- Professional Profile -->
        <div class="form-card">
            <h2>Professional Profile</h2>
            <div class="form-group">
                <label>Professional Summary</label>
                <textarea name="professional_profile"><?php echo p($profile,'professional_profile'); ?></textarea>
            </div>
        </div>

        <!-- Submit -->
        <div class="form-card">
            <button type="submit" class="btn-primary">💾 Save Profile</button>
        </div>
    </form>
</div>
</body>
</html>