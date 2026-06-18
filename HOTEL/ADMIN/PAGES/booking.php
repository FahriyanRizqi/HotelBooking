<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include('../INCLUDES/db.php');

// Query untuk mengambil data bookings dengan prepared statement
$query = "SELECT b.id, b.guest_name, r.type AS room_type, 
        b.check_in, b.check_out, b.total_price, 
        b.payment_status, b.booking_status
        FROM bookings b
        JOIN rooms r ON b.room_id = r.id
        ORDER BY b.id DESC";

$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemesanan</title>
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
            margin: 2px;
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

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 500;
        }

        .status-paid {
            background-color: #4CAF50;
            color: white;
        }

        .status-pending {
            background-color: #FFC107;
            color: black;
        }

        .status-checked-out {
            background-color: #9E9E9E;
            color: white;
        }

        .status-active {
            background-color: #2196F3;
            color: white;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <?php include('../INCLUDES/sidebar.php'); ?>

        <!-- Main Content -->
        <div class="flex-grow-1 p-4">
            <div class="container">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-list me-2"></i>Data Pemesanan
                        </h4>
                        <button class="btn btn-light" onclick="location.reload()">
                            <i class="fas fa-sync-alt me-2"></i>Refresh
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama Tamu</th>
                                        <th>Tipe Kamar</th>
                                        <th>Check-In</th>
                                        <th>Check-Out</th>
                                        <th>Total</th>
                                        <th>Status Pembayaran</th>
                                        <th>Status Booking</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($result && $result->num_rows > 0): ?>
                                        <?php while ($row = $result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo $row['id']; ?></td>
                                                <td><?php echo htmlspecialchars($row['guest_name']); ?></td>
                                                <td><?php echo htmlspecialchars($row['room_type']); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($row['check_in'])); ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($row['check_out'])); ?></td>
                                                <td>Rp <?php echo number_format($row['total_price'], 0, ',', '.'); ?></td>
                                                <td>
                                                    <span class="status-badge <?php echo $row['payment_status'] == 'Paid' ? 'status-paid' : 'status-pending'; ?>">
                                                        <?php echo htmlspecialchars($row['payment_status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="status-badge <?php echo $row['booking_status'] == 'Checked-Out' ? 'status-checked-out' : 'status-active'; ?>">
                                                        <?php echo htmlspecialchars($row['booking_status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button class="btn btn-sm btn-danger btn-action delete-booking" 
                                                                data-id="<?php echo $row['id']; ?>" 
                                                                title="Hapus Pemesanan">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                        <?php if ($row['booking_status'] != 'Checked-Out'): ?>
                                                            <button class="btn btn-sm btn-success btn-action check-out" 
                                                                    data-id="<?php echo $row['id']; ?>"
                                                                    title="Check-Out Tamu">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="9" class="text-center py-4">
                                                <i class="fas fa-inbox me-2"></i>Tidak ada data pemesanan
                                            </td>
                                        </tr>
                                    <?php endif; ?>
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
    <script>
        $(document).ready(function() {
            // Function untuk menangani delete booking
            $('.delete-booking').click(function() {
                const bookingId = $(this).data('id');
                Swal.fire({
                    title: 'Hapus Data?',
                    text: `Apakah Anda yakin ingin menghapus booking ID ${bookingId}?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: 'delete_booking.php',
                            type: 'POST',
                            data: { id: bookingId },
                            success: function(response) {
                                const data = JSON.parse(response);
                                if (data.success) {
                                    Swal.fire({
                                        title: 'Berhasil!',
                                        text: 'Data pemesanan berhasil dihapus',
                                        icon: 'success'
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire('Error!', data.message || 'Terjadi kesalahan saat menghapus data', 'error');
                                }
                            },
                            error: function() {
                                Swal.fire('Error!', 'Terjadi kesalahan pada server', 'error');
                            }
                        });
                    }
                });
            });

            // Function untuk menangani check-out
            $('.check-out').click(function() {
                const bookingId = $(this).data('id');
                Swal.fire({
                    title: 'Check-Out Tamu?',
                    text: `Apakah Anda yakin ingin check-out tamu dengan ID ${bookingId}?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Check-Out',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: 'update_checkout.php',
                            type: 'POST',
                            data: { id: bookingId },
                            success: function(response) {
                                const data = JSON.parse(response);
                                if (data.success) {
                                    Swal.fire({
                                        title: 'Berhasil!',
                                        text: 'Status check-out berhasil diperbarui',
                                        icon: 'success'
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire('Error!', data.message || 'Terjadi kesalahan saat memperbarui status', 'error');
                                }
                            },
                            error: function() {
                                Swal.fire('Error!', 'Terjadi kesalahan pada server', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>