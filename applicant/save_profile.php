<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role'] ?? '') !== 'applicant') {
    header("Location: ../index.php");
    exit();
}

require_once '../db.php';

$user_id = $_SESSION['user_id'];

// All possible profile fields (must match your database columns)
$fields = [
    'middle_name', 'suffix', 'birth_date', 'birth_place', 'citizenship',
    'civil_status', 'sex', 'blood_type', 'height', 'weight',
    'phone', 'mobile', 'house_no', 'street', 'barangay',
    'city', 'province', 'zip_code',
    'gsis_no', 'pagibig_no', 'philhealth_no', 'sss_no', 'tin_no',
    'professional_profile'
];

$data = [];
foreach ($fields as $field) {
    $data[$field] = $_POST[$field] ?? '';
}

// Check if profile already exists
$stmt = $pdo->prepare("SELECT id FROM applicant_profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$exists = $stmt->fetch();

if ($exists) {
    // Update existing profile
    $sql = "UPDATE applicant_profiles SET 
                middle_name = :middle_name,
                suffix = :suffix,
                birth_date = :birth_date,
                birth_place = :birth_place,
                citizenship = :citizenship,
                civil_status = :civil_status,
                sex = :sex,
                blood_type = :blood_type,
                height = :height,
                weight = :weight,
                phone = :phone,
                mobile = :mobile,
                house_no = :house_no,
                street = :street,
                barangay = :barangay,
                city = :city,
                province = :province,
                zip_code = :zip_code,
                gsis_no = :gsis_no,
                pagibig_no = :pagibig_no,
                philhealth_no = :philhealth_no,
                sss_no = :sss_no,
                tin_no = :tin_no,
                professional_profile = :professional_profile
            WHERE user_id = :user_id";
} else {
    // Insert new profile
    $sql = "INSERT INTO applicant_profiles (
                user_id, middle_name, suffix, birth_date, birth_place,
                citizenship, civil_status, sex, blood_type, height, weight,
                phone, mobile, house_no, street, barangay, city, province, zip_code,
                gsis_no, pagibig_no, philhealth_no, sss_no, tin_no, professional_profile
            ) VALUES (
                :user_id, :middle_name, :suffix, :birth_date, :birth_place,
                :citizenship, :civil_status, :sex, :blood_type, :height, :weight,
                :phone, :mobile, :house_no, :street, :barangay, :city, :province, :zip_code,
                :gsis_no, :pagibig_no, :philhealth_no, :sss_no, :tin_no, :professional_profile
            )";
}

$stmt = $pdo->prepare($sql);
$data['user_id'] = $user_id;

// Convert empty strings to NULL for database
foreach ($data as $key => $value) {
    if ($value === '') {
        $data[$key] = null;
    }
}

if ($stmt->execute($data)) {
    // Redirect back with success flag
    header("Location: myprofile.php?saved=1");
    exit();
} else {
    die("Error saving profile.");
}
?>