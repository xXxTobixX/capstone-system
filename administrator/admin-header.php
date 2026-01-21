<?php
session_start();

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - Admin Dashboard' : 'Admin Dashboard'; ?></title>

    <!-- Custom fonts for this template-->
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    
    <!-- Custom Notification Styles -->
    <style>
        .notification-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            width: 350px;
        }
        
        .notification {
            position: relative;
            padding: 15px 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s ease;
        }
        
        .notification.show {
            opacity: 1;
            transform: translateX(0);
        }
        
        .notification.hide {
            opacity: 0;
            transform: translateX(100%);
        }
        
        .notification-success {
            background-color: #d4edda;
            border-left: 4px solid #28a745;
            color: #155724;
        }
        
        .notification-error {
            background-color: #f8d7da;
            border-left: 4px solid #dc3545;
            color: #721c24;
        }
        
        .notification-info {
            background-color: #d1ecf1;
            border-left: 4px solid #17a2b8;
            color: #0c5460;
        }
        
        .notification-warning {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            color: #856404;
        }
        
        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 5px;
        }
        
        .notification-title {
            font-weight: bold;
            font-size: 14px;
        }
        
        .notification-close {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: inherit;
            padding: 0;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .notification-body {
            font-size: 13px;
        }
        
        .notification-timer {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background-color: rgba(255,255,255,0.5);
            width: 100%;
        }
        
        .notification-timer-fill {
            height: 100%;
            background-color: rgba(255,255,255,0.7);
            width: 100%;
            transition: width 5s linear;
        }
    </style>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

    <!-- Notification Container -->
    <div class="notification-container" id="notificationContainer"></div>

    <script>
        // Notification system
        function showNotification(message, type = 'info', title = null) {
            const container = document.getElementById('notificationContainer');
            
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            
            // Set up the content
            const notificationId = 'notification_' + Date.now();
            notification.id = notificationId;
            
            const notificationTitle = title || (type.charAt(0).toUpperCase() + type.slice(1));
            
            notification.innerHTML = `
                <div class="notification-header">
                    <div class="notification-title">${notificationTitle}</div>
                    <button class="notification-close" onclick="closeNotification('${notificationId}')">&times;</button>
                </div>
                <div class="notification-body">${message}</div>
                <div class="notification-timer">
                    <div class="notification-timer-fill"></div>
                </div>
            `;
            
            // Add to container
            container.appendChild(notification);
            
            // Trigger show animation
            setTimeout(() => {
                notification.classList.add('show');
            }, 10);
            
            // Auto remove after 5 seconds
            const timer = setTimeout(() => {
                closeNotification(notificationId);
            }, 5000);
            
            // Add timer fill animation
            const timerFill = notification.querySelector('.notification-timer-fill');
            setTimeout(() => {
                timerFill.style.width = '0%';
            }, 10);
        }
        
        function closeNotification(notificationId) {
            const notification = document.getElementById(notificationId);
            if (notification) {
                notification.classList.add('hide');
                
                // Remove from DOM after animation completes
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }
        }
        
        // Check for session messages on page load
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (isset($_SESSION['success_message'])): ?>
                showNotification('<?php echo addslashes($_SESSION['success_message']); ?>', 'success', 'Success');
                <?php unset($_SESSION['success_message']); // Clear the message after displaying ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error_message'])): ?>
                showNotification('<?php echo addslashes($_SESSION['error_message']); ?>', 'error', 'Error');
                <?php unset($_SESSION['error_message']); // Clear the message after displaying ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['info_message'])): ?>
                showNotification('<?php echo addslashes($_SESSION['info_message']); ?>', 'info', 'Info');
                <?php unset($_SESSION['info_message']); // Clear the message after displaying ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['warning_message'])): ?>
                showNotification('<?php echo addslashes($_SESSION['warning_message']); ?>', 'warning', 'Warning');
                <?php unset($_SESSION['warning_message']); // Clear the message after displaying ?>
            <?php endif; ?>
        });
    </script>