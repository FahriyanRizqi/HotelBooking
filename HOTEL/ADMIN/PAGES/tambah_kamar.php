<?php
include '../INCLUDES/db.php';
session_start();

// Set active menu
$active_menu = 'room';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['type'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];
    $size = $_POST['size'];
    $bed_type = $_POST['bed_type'];
    $features = isset($_POST['features']) ? explode("\n", $_POST['features']) : [];
    $features = array_map('trim', $features);
    $features = array_filter($features);
    $features_json = json_encode($features);
    $available = isset($_POST['available']) ? 1 : 0;

    // Handle image upload
    $image = '';
    if (isset($_FILES['room_image']) && $_FILES['room_image']['error'] == 0) {
        $target_dir = "../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $imageFileType = strtolower(pathinfo($_FILES["room_image"]["name"], PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        // Validate file type and size
        if (!in_array($imageFileType, $allowed_types)) {
            $_SESSION['error'] = "Jenis file tidak valid. Hanya JPG, JPEG, PNG, dan GIF yang diperbolehkan.";
        } elseif ($_FILES['room_image']['size'] > 2000000) {
            $_SESSION['error'] = "Ukuran file terlalu besar. Maksimal 2MB.";
        } else {
            $target_file = $target_dir . uniqid() . '.' . $imageFileType;
            if (move_uploaded_file($_FILES["room_image"]["tmp_name"], $target_file)) {
                $image = $target_file;
            } else {
                $_SESSION['error'] = "Gagal mengunggah gambar.";
            }
        }
    }

    $sql = "INSERT INTO rooms (type, price, capacity, size, bed_type, features, available, image) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisssis", $type, $price, $capacity, $size, $bed_type, $features_json, $available, $image);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Kamar baru berhasil ditambahkan!";
        header("Location: tambah_kamar.php");
        exit();
    } else {
        $_SESSION['error'] = "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kamar</title>
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    :root {
        --primary-color: #424242;
        --primary-hover: #616161;
        --primary-light: #f8f9fa;
        --primary-border: #e0e0e0;
    }

    body {
        font-family: 'Roboto', sans-serif;
        background-color: var(--primary-light);
    }

    .sidebar {
        min-height: 100vh;
        background: linear-gradient(45deg, #424242, #616161);
        box-shadow: 2px 0 15px rgba(0,0,0,0.2);
    }

    .nav-link {
        padding: 12px 20px;
        margin: 8px 0;
        border-radius: 50px;
        transition: all 0.3s;
        color: rgba(255,255,255,0.8) !important;
    }

    .nav-link:hover, .nav-link.active {
        background: rgba(255,255,255,0.1);
        color: #fff !important;
        transform: translateX(5px);
    }

    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .card-header {
        background: linear-gradient(45deg, #424242, #616161);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 20px;
    }

    .table th {
        background: linear-gradient(45deg, #424242, #616161);
        color: white;
        font-weight: 500;
    }

    .btn-action {
        padding: 5px 10px;
        border-radius: 50px;
        transition: all 0.3s;
    }

    .btn-action:hover {
        transform: translateY(-2px);
    }

    .btn-light {
        background: #fff;
        border: 1px solid #e0e0e0;
        color: #424242;
    }

    .btn-light:hover {
        background: #f8f9fa;
        border-color: #424242;
    }

    .form-select {
        border-radius: 10px;
        padding: 8px 12px;
        border-color: #e0e0e0;
    }

    .form-select:focus {
        border-color: #424242;
        box-shadow: 0 0 0 0.2rem rgba(66, 66, 66, 0.25);
    }

    .table-hover tbody tr:hover {
        background-color: rgba(66, 66, 66, 0.05);
    }

    .badge {
        padding: 8px 12px;
        border-radius: 50px;
        font-weight: 500;
    }

    .btn-info {
        background: #424242;
        border: none;
        color: white;
    }

    .btn-info:hover {
        background: #616161;
    }

    .btn-danger {
        background: #d32f2f;
        border: none;
    }

    .btn-danger:hover {
        background: #b71c1c;
    }
</style>
</head>
<body>
    <div class="d-flex">
        <!-- Include Sidebar -->
        <?php include '../INCLUDES/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="flex-grow-1 p-4">
            <div class="container">
                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php 
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php 
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Kamar Baru</h4>
                    </div>
                    <div class="card-body">
                        <form method="post" action="" enctype="multipart/form-data" class="needs-validation" novalidate>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tipe Kamar</label>
                                    <input type="text" class="form-control" name="type" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Harga per Malam</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" class="form-control" name="price" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kapasitas Tamu</label>
                                    <input type="number" class="form-control" name="capacity" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Ukuran Kamar</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="size" required>
                                        <span class="input-group-text">m²</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tipe Tempat Tidur</label>
                                    <select class="form-select" name="bed_type" required>
                                        <option value="">Pilih tipe tempat tidur</option>
                                        <option value="Single">Single</option>
                                        <option value="Double">Double</option>
                                        <option value="Twin">Twin</option>
                                        <option value="Queen">Queen</option>
                                        <option value="King">King</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Foto Kamar</label>
                                    <input type="file" class="form-control" name="room_image" accept="image/*">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Fitur Kamar</label>
                                    <textarea class="form-control" name="features" rows="4" 
                                            placeholder="Masukkan fitur kamar (satu per baris)" required></textarea>
                                </div>
                                <div class="col-12 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="available" id="available" checked>
                                        <label class="form-check-label" for="available">
                                            Kamar tersedia untuk dipesan
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Simpan Kamar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).on('submit', '#add-room-form', function (event) {
        event.preventDefault(); 

    const formData = new FormData(this);

    Swal.fire({
        title: 'Tambah Kamar?',
        text: 'Apakah Anda yakin ingin menambahkan kamar baru dengan data yang diinput?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Tambahkan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'tambah_kamar.php', 
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (response) {
                    if (response.status === 'success') {
                        Swal.fire('Sukses!', response.message, 'success')
                            .then(() => location.reload());
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function () {
                    Swal.fire('Error!', 'Terjadi kesalahan server.', 'error');
                }
            });
        }
    });
});

    </script>
</body>
</html>