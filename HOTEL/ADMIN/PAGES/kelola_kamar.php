<?php
include '../INCLUDES/db.php';
session_start();

// Set active menu
$active_menu = 'room';

// Get all rooms
$query = "SELECT * FROM rooms ORDER BY id DESC";
$result = $conn->query($query);

// Handle delete action
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM rooms WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) {
        $_SESSION['success'] = "Kamar berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus kamar!";
    }
    header("Location: kelola_kamar.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kamar</title>
    <link rel="icon" type="image/png" href="../ASSETS/pagelogo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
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
        <?php include '../INCLUDES/sidebar.php'; ?>
        
        <div class="flex-grow-1 p-4">
            <div class="container">
                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-bed me-2"></i>Kelola Kamar</h4>
                        <a href="tambah_kamar.php" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-2"></i>Tambah Kamar
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Gambar</th>
                                        <th>Tipe</th>
                                        <th>Harga/Malam</th>
                                        <th>Kapasitas</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($room = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $room['id']; ?></td>
                                        <td>
                                            <img src="<?php echo '../uploads/' . $room['image']; ?>" 
                                                alt="Room Image" 
                                                style="width: 100px; height: 60px; object-fit: cover; border-radius: 5px;">
                                        </td>
                                        <td><?php echo htmlspecialchars($room['type']); ?></td>
                                        <td>Rp <?php echo number_format($room['price'], 0, ',', '.'); ?></td>
                                        <td><?php echo $room['capacity']; ?> Orang</td>
                                        <td>
                                            <?php if($room['available']): ?>
                                                <span class="badge bg-success">Tersedia</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Tidak Tersedia</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="edit_kamar.php?id=<?php echo $room['id']; ?>" 
                                            class="btn btn-info btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-danger btn-sm delete-room" 
                                                    data-id="<?php echo $room['id']; ?>"
                                                    data-type="<?php echo htmlspecialchars($room['type']); ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $('.delete-room').click(function() {
            const id = $(this).data('id');
            const type = $(this).data('type');
            
            Swal.fire({
                title: 'Hapus Kamar?',
                text: `Anda yakin ingin menghapus kamar ${type}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `kelola_kamar.php?delete=${id}`;
                }
            });
        });
    </script>
</body>
</html>