<?php
session_start();
include('../INCLUDES/db.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: ../AUTH/login.php');
    exit();
}

// Get user data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    <style>
        :root {
            --primary: #2C3639;
            --gold: #C8A951;
        }
        .card-header {
        background: linear-gradient(135deg, var(--primary), #3a4549);
        color: var(--gold);
        border-bottom: 2px solid var(--gold);
        padding: 1.5rem;
        }

        .card-header i {
            color: var(--gold);
            font-size: 1.2rem;
        }

        .profile-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .profile-header {
            background: linear-gradient(45deg, #2C3639, #3a4549);
            color: var(--gold);
            padding: 30px;
            border-radius: 15px 15px 0 0;
            border-bottom: 2px solid var(--gold);
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid var(--gold);
            padding: 3px;
        }

        .btn-edit {
            background: linear-gradient(135deg, #B8860B, #DAA520);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
        }

        .btn-edit:hover {
            background: linear-gradient(135deg, #DAA520, #B8860B);
            color: white;
        }
        .form-control {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1px solid rgba(200, 169, 81, 0.2);
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 0.2rem rgba(200, 169, 81, 0.25);
        }
        .back-btn {
    background: linear-gradient(135deg, var(--primary), #3a4549);
    color: white;
    min-width: 180px;
}
        @media (max-width: 768px) {
    .btn-login {
        width: 100%;
        min-width: unset;
    }
    
    .login-card {
        margin: 0 15px;
    }
}
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="profile-card card">
            <div class="profile-header text-center">
                <h4 class="mb-1"><?php echo htmlspecialchars($user['username']); ?></h4>
                <p class="mb-0"><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
            
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Pribadi</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="update_profile.php">
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($user['username']); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nomor Telepon</label>
                                        <input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Alamat</label>
                                        <textarea class="form-control" name="address" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-edit">
                                        <i class="fas fa-save me-2"></i>Simpan Perubahan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="mb-0"><i class="fas fa-lock me-2"></i>Ubah Password</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="update_password.php">
                                    <div class="mb-3">
                                        <label class="form-label">Password Lama</label>
                                        <input type="password" class="form-control" name="old_password" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password Baru</label>
                                        <input type="password" class="form-control" name="new_password" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Konfirmasi Password Baru</label>
                                        <input type="password" class="form-control" name="confirm_password" required>
                                    </div>
                                    <button type="submit" class="btn btn-edit">
                                        <i class="fas fa-key me-2"></i>Ubah Password
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="dashboard.php" class="btn btn-light">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>