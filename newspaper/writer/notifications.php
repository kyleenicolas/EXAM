<?php
require_once 'classloader.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$notifications = $articleObj->getNotificationsByUser($user_id);


$articleObj->markNotificationsAsRead($user_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Notifications</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <style>
        
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #0f172a; 
            min-height: 100vh;
            color: #e5e7eb; 
        }

        .container {
            padding-top: 30px;
            padding-bottom: 40px;
        }

        h2 {
            color: #f8fafc;
            font-weight: 700;
            padding: 15px;
            background: linear-gradient(135deg, #1e293b, #0f172a);
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.6);
            text-align: center;
        }

      
        .list-group-item {
            border-radius: 10px;
            margin-bottom: 12px;
            background: #111827;
            color: #e5e7eb;
            border: 1px solid #1e293b;
            box-shadow: 0 3px 8px rgba(0,0,0,0.4);
            transition: 0.3s;
        }

        .list-group-item:hover {
            transform: translateY(-2px);
            border-color: #2563eb;
            box-shadow: 0 4px 12px rgba(37,99,235,0.4);
        }

        .notification-unread {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            font-weight: bold;
            border-left: 5px solid #2563eb;
        }

        .timestamp {
            font-size: 0.8rem;
            color: #9ca3af;
        }

        .alert-info {
            background: #1e293b;
            border: 1px solid #2563eb;
            color: #93c5fd;
            border-radius: 10px;
            text-align: center;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.5);
        }
    </style>
</head>
<body>
<?php include 'includes/navbar.php'; ?>

<div class="container">
    <h2>Notifications</h2>

    <?php if (!empty($notifications)): ?>
        <div class="list-group">
            <?php foreach ($notifications as $note): ?>
                <div class="list-group-item <?php echo $note['is_read'] == 0 ? 'notification-unread' : ''; ?>">
                    <p class="mb-1"><?php echo htmlspecialchars($note['message']); ?></p>
                    <small class="timestamp"><?php echo $note['created_at']; ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No notifications yet.</div>
    <?php endif; ?>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc3+ogpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
</body>
</html>
