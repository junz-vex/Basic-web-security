<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../product/product3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>My Profile</title>
    <style>
        .activity-log {
            margin-top: 30px;
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .activity-log h3 {
            margin-bottom: 15px;
            color: #333;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
        }
        
        .activity-item {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-action {
            font-weight: 500;
            color: #333;
        }
        
        .activity-details {
            color: #666;
            font-size: 0.9em;
        }
        
        .activity-time {
            color: #888;
            font-size: 0.85em;
            text-align: right;
        }
        
        .activity-meta {
            display: flex;
            gap: 15px;
            font-size: 0.8em;
            color: #999;
        }
        
        .no-activity {
            text-align: center;
            color: #888;
            padding: 30px;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }
        
        .pagination a {
            padding: 5px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-decoration: none;
            color: #333;
        }
        
        .pagination a.active {
            background: #4CAF50;
            color: white;
            border-color: #4CAF50;
        }
    </style>
</head>
<body>
    <main class="main-content">
        <header class="content-header">
            <h2><i class="fas fa-user"></i> My Profile</h2>
            <a href="../php/home.php" class="back-btn">← Back</a>
        </header>
        
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="profile-info">
                    <h3><?php echo htmlspecialchars($_SESSION['username']); ?></h3>
                    <p><i class="fas fa-envelope"></i> 
                        <?php 
                        // Get email from database
                        require '../php/db_connection.php';
                        $stmt = $conn->prepare("SELECT email FROM users WHERE id = ?");
                        $stmt->bind_param("i", $_SESSION['user_id']);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        if ($row = $result->fetch_assoc()) {
                            echo htmlspecialchars($row['email']);
                        } else {
                            echo "Email not found";
                        }
                        ?>
                    </p>
                    <span class="role">Inventory Manager</span>
                </div>
            </div>
            
            <div class="profile-actions">
                <button class="btn btn-outline" onclick="window.location.href='edit_profile.php'">
                    <i class="fas fa-edit"></i> Edit Profile
                </button>
                <button class="btn btn-primary" onclick="window.location.href='../html/change_password.html'">
                    <i class="fas fa-key"></i> Change Password
                </button> 
                <button class="btn btn-danger" onclick="confirmDelete()">
                    <i class="fas fa-trash-alt"></i> Delete Account
                </button>
                <button class="btn btn-secondary" onclick="window.location.href='../php/logout.php'">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
        </div>
        
        <!-- Activity Log Section -->
        <div class="activity-log">
            <h3><i class="fas fa-history"></i> Recent Activity</h3>
            <?php
            require '../php/db_connection.php';
            
            // Pagination
            $limit = 10;
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $offset = ($page - 1) * $limit;
            
            // Get total count
            $countStmt = $conn->prepare("SELECT COUNT(*) as total FROM activity_log WHERE user_id = ?");
            $countStmt->bind_param("i", $_SESSION['user_id']);
            $countStmt->execute();
            $countResult = $countStmt->get_result();
            $totalRows = $countResult->fetch_assoc()['total'];
            $totalPages = ceil($totalRows / $limit);
            
            // Get activities
            $stmt = $conn->prepare("SELECT action, details, ip_address, created_at 
                                   FROM activity_log 
                                   WHERE user_id = ? 
                                   ORDER BY created_at DESC 
                                   LIMIT ? OFFSET ?");
            $stmt->bind_param("iii", $_SESSION['user_id'], $limit, $offset);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                while ($activity = $result->fetch_assoc()) {
                    $time = strtotime($activity['created_at']);
                    $formattedTime = date('M d, Y h:i A', $time);
                    $timeAgo = timeAgo($time);
                    
                    echo "<div class='activity-item'>";
                    echo "<div>";
                    echo "<div class='activity-action'>{$activity['action']}</div>";
                    if ($activity['details']) {
                        echo "<div class='activity-details'>{$activity['details']}</div>";
                    }
                    echo "<div class='activity-meta'>";
                    echo "<span><i class='fas fa-globe'></i> IP: {$activity['ip_address']}</span>";
                    echo "</div>";
                    echo "</div>";
                    echo "<div class='activity-time'>";
                    echo "<div>{$formattedTime}</div>";
                    echo "<div>{$timeAgo}</div>";
                    echo "</div>";
                    echo "</div>";
                }
                
                // Pagination links
                if ($totalPages > 1) {
                    echo "<div class='pagination'>";
                    for ($i = 1; $i <= $totalPages; $i++) {
                        $active = $i == $page ? 'active' : '';
                        echo "<a href='?page={$i}' class='{$active}'>{$i}</a>";
                    }
                    echo "</div>";
                }
            } else {
                echo "<div class='no-activity'>No activity found</div>";
            }
            
            // Helper function for time ago
            function timeAgo($time) {
                $timeDiff = time() - $time;
                
                if ($timeDiff < 60) {
                    return "just now";
                } elseif ($timeDiff < 3600) {
                    $minutes = floor($timeDiff / 60);
                    return $minutes . " minute" . ($minutes > 1 ? "s" : "") . " ago";
                } elseif ($timeDiff < 86400) {
                    $hours = floor($timeDiff / 3600);
                    return $hours . " hour" . ($hours > 1 ? "s" : "") . " ago";
                } elseif ($timeDiff < 604800) {
                    $days = floor($timeDiff / 86400);
                    return $days . " day" . ($days > 1 ? "s" : "") . " ago";
                } else {
                    return date('M d, Y', $time);
                }
            }
            ?>
        </div>
    </main>
    
    <script>
    function confirmDelete() {
        if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
            // You would typically redirect to a delete account script
            // window.location.href = 'delete_account.php';
            alert('Account deletion feature coming soon.');
        }
    }
    </script>
</body>
</html>