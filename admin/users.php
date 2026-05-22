<?php
require_once '../config.php';

if(!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

// Handle delete
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Don't allow deleting yourself
    if($id != $_SESSION['user_id']) {
        $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'")->execute([$id]);
    }
    redirect('users.php');
}

// Get all users
$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

// Get statistics
$total_users = count($users);
$admin_count = count(array_filter($users, function($u) { return $u['role'] === 'admin'; }));
$user_count = $total_users - $admin_count;

$page_title = 'Manage Users';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<?php include 'includes/sidebar.php'; ?>

<div class="admin-content">
    <?php include 'includes/topbar.php'; ?>
    
    <div class="container-fluid p-4">
        <h2 class="mb-4">Manage Users</h2>
        
        <!-- Statistics -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="glass-card text-center">
                    <i class="fas fa-users" style="font-size: 2.5rem; color: var(--gold);"></i>
                    <h3 class="mt-3" style="color: var(--emerald-green);"><?php echo $total_users; ?></h3>
                    <p class="text-muted mb-0">Total Users</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card text-center">
                    <i class="fas fa-user-shield" style="font-size: 2.5rem; color: var(--gold);"></i>
                    <h3 class="mt-3" style="color: var(--emerald-green);"><?php echo $admin_count; ?></h3>
                    <p class="text-muted mb-0">Administrators</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card text-center">
                    <i class="fas fa-user" style="font-size: 2.5rem; color: var(--gold);"></i>
                    <h3 class="mt-3" style="color: var(--emerald-green);"><?php echo $user_count; ?></h3>
                    <p class="text-muted mb-0">Regular Users</p>
                </div>
            </div>
        </div>
        
        <!-- Users Table -->
        <div class="glass-card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach($users as $user): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                                <?php if($user['id'] == $_SESSION['user_id']): ?>
                                    <span class="badge bg-info">You</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                            <td>
                                <?php if($user['role'] === 'admin'): ?>
                                    <span class="badge bg-danger">
                                        <i class="fas fa-shield-alt"></i> Admin
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-primary">
                                        <i class="fas fa-user"></i> User
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <?php if($user['id'] != $_SESSION['user_id'] && $user['role'] !== 'admin'): ?>
                                    <a href="?delete=<?php echo $user['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Delete this user?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
