<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$success = '';
$errors  = [];
$mode    = isset($_GET['edit']) ? 'edit' : 'view';

// fetch current user data
$stmt = $conn->prepare("
    SELECT username, email, full_name, bio, avatar,
           phone, website, location, date_of_birth,
           gender, twitter, instagram, linkedin, created_at
    FROM users WHERE id = ?
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name     = trim($_POST['full_name']);
    $bio           = trim($_POST['bio']);
    $email         = trim($_POST['email']);
    $phone         = trim($_POST['phone']);
    $website       = trim($_POST['website']);
    $location      = trim($_POST['location']);
    $date_of_birth = $_POST['date_of_birth'] ?: null;
    $gender        = $_POST['gender'] ?: null;
    $twitter       = trim($_POST['twitter']);
    $instagram     = trim($_POST['instagram']);
    $linkedin      = trim($_POST['linkedin']);
    $avatar        = $user['avatar'];

    // validate
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if ($website && !filter_var($website, FILTER_VALIDATE_URL)) {
        $errors[] = "Invalid website URL.";
    }
    if ($phone && !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $errors[] = "Invalid phone number.";
    }

    // handle avatar upload
    if (!empty($_FILES['avatar']['name'])) {
        $allowed   = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize   = 2 * 1024 * 1024;
        $uploadDir = __DIR__ . '/uploads/avatars/';
        $fileType  = mime_content_type($_FILES['avatar']['tmp_name']);
        $fileSize  = $_FILES['avatar']['size'];

        if (!in_array($fileType, $allowed)) {
            $errors[] = "Avatar must be JPG, PNG, GIF, or WEBP.";
        } elseif ($fileSize > $maxSize) {
            $errors[] = "Avatar must be under 2MB.";
        } else {
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $ext      = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
            $filename = 'avatar_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $filename)) {
                if ($user['avatar'] && file_exists($uploadDir . $user['avatar'])) {
                    unlink($uploadDir . $user['avatar']);
                }
                $avatar = $filename;
            } else {
                $errors[] = "Failed to upload avatar.";
            }
        }
    }

    if (empty($errors)) {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check->bind_param("si", $email, $_SESSION['user_id']);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $errors[] = "That email is already in use by another account.";
        } else {
            $update = $conn->prepare("
                UPDATE users SET
                    full_name = ?, bio = ?, email = ?, avatar = ?,
                    phone = ?, website = ?, location = ?,
                    date_of_birth = ?, gender = ?,
                    twitter = ?, instagram = ?, linkedin = ?
                WHERE id = ?
            ");
            $update->bind_param(
                "ssssssssssssi",
                $full_name, $bio, $email, $avatar,
                $phone, $website, $location,
                $date_of_birth, $gender,
                $twitter, $instagram, $linkedin,
                $_SESSION['user_id']
            );

            if ($update->execute()) {
                $success = "Profile updated successfully!";
                $user = array_merge($user, compact(
                    'full_name','bio','email','avatar',
                    'phone','website','location',
                    'date_of_birth','gender',
                    'twitter','instagram','linkedin'
                ));
                $mode = 'view';
            } else {
                $errors[] = "Something went wrong. Please try again.";
            }
            $update->close();
        }
        $check->close();
    }
}

$avatarUrl = !empty($user['avatar'])
    ? '/uploads/avatars/' . htmlspecialchars($user['avatar'])
    : 'https://ui-avatars.com/api/?name=' . urlencode($user['username'] ?? 'U') . '&background=2563eb&color=fff&size=128';

$memberSince = date('F Y', strtotime($user['created_at']));
$dob         = $user['date_of_birth'] ? date('d M Y', strtotime($user['date_of_birth'])) : null;

require 'templates/profile_form.php';
?>
