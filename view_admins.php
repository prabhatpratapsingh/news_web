
<?php

require_once 'connection.php';

if (isset($_GET['id'])) {

    $admin_id = (int) $_GET['id'];

    $query = "SELECT * FROM `admin` WHERE `id` = $admin_id";
    $result = mysqli_query($connection, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
    } else {
        die("Admin not found.");
    }

} else {
    die("No admin selected.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Profile | The Daily News</title>

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            color: #222;
            padding: 30px 20px;
            min-height: 100vh;
        }

        /* Page Heading */

        .page-title {
            text-align: center;
            margin: 15px 0 30px;
            font-family: Georgia, serif;
            color: #111827;
            font-size: 30px;
        }

        /* Main Container */

        .profile-container {
            max-width: 850px;
            width: 100%;
            margin: auto;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }

        /* Profile Header */

        .profile-header {
            background: linear-gradient(135deg, #111827, #374151);
            color: white;
            padding: 40px 25px;
            text-align: center;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        /* Circular Profile Image */

        .profile-image {
            width: 140px;
            height: 140px;
            min-width: 140px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center;
            border: 5px solid white;
            margin-bottom: 18px;
            display: block;
            background: #f3f5f9;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.25);
        }

        /* Admin Name */

        .profile-header h2 {
            font-size: 27px;
            margin-bottom: 8px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        /* Email */

        .profile-header p {
            color: #d1d5db;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        /* Admin Badge */

        .admin-badge {
            display: inline-block;
            margin-top: 15px;
            padding: 7px 16px;
            border-radius: 20px;
            background: #dcfce7;
            color: #166534;
            font-size: 12px;
            font-weight: bold;
        }

        /* Profile Body */

        .profile-body {
            padding: 35px;
        }

        /* Section Heading */

        .section-title {
            font-size: 19px;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #eee;
            color: #111827;
        }

        /* Information Grid */

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        /* Information Cards */

        .detail-card {
            padding: 20px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            min-width: 0;
            transition: 0.3s;
        }

        .detail-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }

        .detail-card .label {
            display: block;
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .detail-card .value {
            font-size: 16px;
            font-weight: bold;
            overflow-wrap: anywhere;
            color: #1f2937;
            line-height: 1.6;
        }

        .detail-card i {
            color: #2563eb;
            margin-right: 7px;
        }

        /* About Section */

        .about-section {
            margin-top: 30px;
        }

        .about-text {
            line-height: 1.8;
            color: #555;
            background: #f8fafc;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
        }

        /* Action Buttons */

        .actions {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            transition: 0.2s;
        }

        .back-btn {
            color: #374151;
            border: 1px solid #d1d5db;
            background: white;
        }

        .edit-btn {
            color: white;
            background: #2563eb;
        }

        .btn:hover {
            opacity: 0.85;
            transform: translateY(-2px);
        }

        /* Responsive Design */

        @media (max-width: 600px) {

            body {
                padding: 15px 10px;
            }

            .page-title {
                font-size: 24px;
                margin-bottom: 22px;
            }

            .profile-header {
                padding: 30px 18px;
            }

            .profile-image {
                width: 120px;
                height: 120px;
                min-width: 120px;
            }

            .profile-header h2 {
                font-size: 23px;
            }

            .profile-body {
                padding: 22px 16px;
            }

            .details-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .detail-card {
                padding: 16px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

        }

    </style>

</head>

<body>

    <h1 class="page-title">THE DAILY NEWS</h1>

    <div class="profile-container">

        <!-- Profile Header -->

        <div class="profile-header">

              
    <?php if (!empty($row['image']) && file_exists($row['image'])): ?>

        <img
            class="profile-image"
            src="<?= htmlspecialchars($row['image']) ?>"
            alt="Admin Profile">

    <?php else: ?>

        <img
            class="profile-image"
            src="./images/image.png"
            alt="Default Profile">

    <?php endif; ?>


            <h2>
                <?= htmlspecialchars($row['sname']) ?>
            </h2>

            <p>
                <?= htmlspecialchars($row['email']) ?>
            </p>

            <span class="admin-badge">
                <i class="bi bi-patch-check-fill"></i>
                Registered Admin
            </span>

        </div>

        <!-- Profile Information -->

        <div class="profile-body">

            <h3 class="section-title">
                <i class="bi bi-person-vcard"></i>
                Personal Information
            </h3>

            <div class="details-grid">

                <!-- Admin ID -->

                <div class="detail-card">

                    <span class="label">Admin ID</span>

                    <div class="value">
                        <i class="bi bi-hash"></i>
                        <?= htmlspecialchars($row['id']) ?>
                    </div>

                </div>

                <!-- Full Name -->

                <div class="detail-card">

                    <span class="label">Full Name</span>

                    <div class="value">
                        <i class="bi bi-person"></i>
                        <?= htmlspecialchars($row['sname']) ?>
                    </div>

                </div>

                <!-- Email -->

                <div class="detail-card">

                    <span class="label">Email Address</span>

                    <div class="value">
                        <i class="bi bi-envelope"></i>
                        <?= htmlspecialchars($row['email']) ?>
                    </div>

                </div>

                <!-- Password -->

                <div class="detail-card">

                    <span class="label">Password</span>

                    <div class="value">
                        <i class="bi bi-shield-check"></i>
                        ********
                    </div>

                </div>

            </div>

            <!-- About Section -->

            <div class="about-section">

              

            </div>

            <!-- Action Buttons -->

            <div class="actions">

                <a href="admin_panel.php" class="btn back-btn">

                    <i class="bi bi-arrow-left"></i>
                    Back to Admins

                </a>

                <a href="edit_admins.php?id=<?= htmlspecialchars($row['id']) ?>"
                   class="btn edit-btn">

                    <i class="bi bi-pencil-square"></i>
                    Edit Profile

                </a>

            </div>

        </div>

    </div>

</body>

</html>
