<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include('../INCLUDES/db.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    try {
        $bookingId = (int)$_POST['id'];
        
        // Begin transaction
        $conn->begin_transaction();
        
        // Get room_id before deleting the booking
        $stmtRoom = $conn->prepare("SELECT room_id FROM bookings WHERE id = ?");
        $stmtRoom->bind_param("i", $bookingId);
        $stmtRoom->execute();
        $roomResult = $stmtRoom->get_result();
        $roomData = $roomResult->fetch_assoc();
        
        if ($roomData) {
            // Delete the booking
            $stmtDelete = $conn->prepare("DELETE FROM bookings WHERE id = ?");
            $stmtDelete->bind_param("i", $bookingId);
            
            if ($stmtDelete->execute()) {
                // Update room status to available
                $stmtUpdateRoom = $conn->prepare("UPDATE rooms SET status = 'Available' WHERE id = ?");
                $stmtUpdateRoom->bind_param("i", $roomData['room_id']);
                $stmtUpdateRoom->execute();
                
                $conn->commit();
                echo json_encode(['success' => true]);
            } else {
                throw new Exception($conn->error);
            }
        } else {
            throw new Exception("Booking not found");
        }
    } catch (Exception $e) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>