<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile — <?php echo htmlspecialchars($user['username']); ?></title>
    <link rel="stylesheet" href="css/profile.css">
</head>
<body>

<div class="nav">
    <a href="dashboard.php">← Dashboard</a>
    <a href="logout.php">Logout</a>
</div>

<div class="profile-card">

    <!-- AVATAR + NAME HEADER -->
    <div class="profile-header">
        <img src="<?php echo $avatarUrl; ?>" alt="Avatar" class="avatar">
        <div class="profile-header-info">
            <h2><?php echo htmlspecialchars($user['full_name'] ?: $user['username']); ?></h2>
            <p class="username">@<?php echo htmlspecialchars($user['username']); ?></p>
            <p class="member-since">Member since <?php echo $memberSince; ?></p>
            <?php if ($mode === 'view'): ?>
                <a href="profile.php?edit=1" class="btn-edit">Edit Profile</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($success): ?>
        <p class="alert success"><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>
    <?php foreach ($errors as $e): ?>
        <p class="alert error"><?php echo htmlspecialchars($e); ?></p>
    <?php endforeach; ?>

    <!-- VIEW MODE -->
    <?php if ($mode === 'view'): ?>

        <?php if ($user['bio']): ?>
        <div class="section">
            <h3>About</h3>
            <p><?php echo nl2br(htmlspecialchars($user['bio'])); ?></p>
        </div>
        <?php endif; ?>

        <div class="section">
            <h3>Details</h3>
            <div class="details-grid">
                <div class="detail-item">
                    <span class="label">Email</span>
                    <span><?php echo htmlspecialchars($user['email']); ?></span>
                </div>
                <?php if ($user['phone']): ?>
                <div class="detail-item">
                    <span class="label">Phone</span>
                    <span><?php echo htmlspecialchars($user['phone']); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($user['location']): ?>
                <div class="detail-item">
                    <span class="label">Location</span>
                    <span><?php echo htmlspecialchars($user['location']); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($dob): ?>
                <div class="detail-item">
                    <span class="label">Date of Birth</span>
                    <span><?php echo $dob; ?></span>
                </div>
                <?php endif; ?>
                <?php if ($user['gender']): ?>
                <div class="detail-item">
                    <span class="label">Gender</span>
                    <span><?php echo ucfirst(str_replace('_', ' ', $user['gender'])); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($user['website']): ?>
                <div class="detail-item">
                    <span class="label">Website</span>
                    <a href="<?php echo htmlspecialchars($user['website']); ?>" target="_blank">
                        <?php echo htmlspecialchars($user['website']); ?>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($user['twitter'] || $user['instagram'] || $user['linkedin']): ?>
        <div class="section">
            <h3>Social</h3>
            <div class="social-links">
                <?php if ($user['twitter']): ?>
                    <a href="https://twitter.com/<?php echo htmlspecialchars($user['twitter']); ?>" target="_blank" class="social-btn twitter">Twitter / X</a>
                <?php endif; ?>
                <?php if ($user['instagram']): ?>
                    <a href="https://instagram.com/<?php echo htmlspecialchars($user['instagram']); ?>" target="_blank" class="social-btn instagram">Instagram</a>
                <?php endif; ?>
                <?php if ($user['linkedin']): ?>
                    <a href="https://linkedin.com/in/<?php echo htmlspecialchars($user['linkedin']); ?>" target="_blank" class="social-btn linkedin">LinkedIn</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

    <!-- EDIT MODE -->
    <?php else: ?>

    <form method="POST" action="profile.php?edit=1" enctype="multipart/form-data">

        <div class="section">
            <h3>Profile Photo</h3>
            <div class="avatar-wrap">
                <img id="avatarPreview" src="<?php echo $avatarUrl; ?>" alt="Avatar">
                <div>
                    <label for="avatarInput" class="upload-label">Choose new photo</label>
                    <input type="file" id="avatarInput" name="avatar" accept="image/*"
                        onchange="document.getElementById('avatarPreview').src = window.URL.createObjectURL(this.files[0])">
                    <p class="hint">JPG, PNG, GIF or WEBP · max 2MB</p>
                </div>
            </div>
        </div>

        <div class="section">
            <h3>Basic Info</h3>
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" placeholder="Your full name">
            </div>
            <div class="form-group">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="form-group">
                <label>Bio</label>
                <textarea name="bio" placeholder="Tell readers about yourself..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
            </div>
        </div>

        <div class="section">
            <h3>Personal Details</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="+27 12 345 6789">
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" value="<?php echo htmlspecialchars($user['location'] ?? ''); ?>" placeholder="City, Country">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="date_of_birth" value="<?php echo htmlspecialchars($user['date_of_birth'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender">
                        <option value="">Prefer not to say</option>
                        <?php
                        $genders = ['male' => 'Male', 'female' => 'Female', 'other' => 'Other', 'prefer_not_to_say' => 'Prefer not to say'];
                        foreach ($genders as $val => $label):
                        ?>
                        <option value="<?php echo $val; ?>" <?php echo ($user['gender'] === $val) ? 'selected' : ''; ?>>
                            <?php echo $label; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Website</label>
                <input type="text" name="website" value="<?php echo htmlspecialchars($user['website'] ?? ''); ?>" placeholder="https://yoursite.com">
            </div>
        </div>

        <div class="section">
            <h3>Social Media</h3>
            <div class="form-group">
                <label>Twitter / X username</label>
                <div class="input-prefix"><span>@</span><input type="text" name="twitter" value="<?php echo htmlspecialchars($user['twitter'] ?? ''); ?>" placeholder="username"></div>
            </div>
            <div class="form-group">
                <label>Instagram username</label>
                <div class="input-prefix"><span>@</span><input type="text" name="instagram" value="<?php echo htmlspecialchars($user['instagram'] ?? ''); ?>" placeholder="username"></div>
            </div>
            <div class="form-group">
                <label>LinkedIn username</label>
                <div class="input-prefix"><span>in/</span><input type="text" name="linkedin" value="<?php echo htmlspecialchars($user['linkedin'] ?? ''); ?>" placeholder="username"></div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">Save Changes</button>
            <a href="profile.php" class="btn-cancel">Cancel</a>
        </div>

    </form>
    <?php endif; ?>

</div><!-- /profile-card -->

</body>
</html>