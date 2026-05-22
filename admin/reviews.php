<?php
require_once '../config.php';

if(!isAdmin()) {
    redirect(SITE_URL . '/admin/login.php');
}

// Handle status update
if(isset($_POST['update_status'])) {
    $review_id = (int)$_POST['review_id'];
    $status = $_POST['status'];
    
    if(in_array($status, ['pending', 'approved', 'rejected'])) {
        $pdo->prepare("UPDATE reviews SET status = ? WHERE id = ?")
            ->execute([$status, $review_id]);
        
        $_SESSION['success'] = "Review status updated!";
    }
    redirect('reviews.php');
}

// Handle delete
if(isset($_GET['delete'])) {
    $review_id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM reviews WHERE id = ?")->execute([$review_id]);
    $_SESSION['success'] = "Review deleted!";
    redirect('reviews.php');
}

// Get all reviews with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$total_stmt = $pdo->query("SELECT COUNT(*) as total FROM reviews");
$total = $total_stmt->fetch()['total'];
$total_pages = ceil($total / $limit);

$stmt = $pdo->prepare("SELECT r.*, u.name as user_name, u.email as user_email, 
                              p.name as product_name, p.id as product_id
                       FROM reviews r 
                       JOIN users u ON r.user_id = u.id 
                       JOIN products p ON r.product_id = p.id 
                       ORDER BY r.created_at DESC
                       LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$reviews = $stmt->fetchAll();

$page_title = 'Manage Reviews';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - <?php echo SITE_NAME; ?></title>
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
        <h2 class="mb-4">Manage Reviews</h2>
        
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Statistics -->
        <div class="row g-4 mb-4">
            <?php
            $pending = $pdo->query("SELECT COUNT(*) as count FROM reviews WHERE status = 'pending'")->fetch()['count'];
            $approved = $pdo->query("SELECT COUNT(*) as count FROM reviews WHERE status = 'approved'")->fetch()['count'];
            $rejected = $pdo->query("SELECT COUNT(*) as count FROM reviews WHERE status = 'rejected'")->fetch()['count'];
            ?>
            <div class="col-md-3">
                <div class="glass-card">
                    <h6 class="text-muted mb-2">Total Reviews</h6>
                    <h3 style="color: var(--emerald-green);"><?php echo $total; ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card">
                    <h6 class="text-muted mb-2">Pending</h6>
                    <h3 style="color: #ffc107;"><?php echo $pending; ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card">
                    <h6 class="text-muted mb-2">Approved</h6>
                    <h3 style="color: #28a745;"><?php echo $approved; ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-card">
                    <h6 class="text-muted mb-2">Rejected</h6>
                    <h3 style="color: #dc3545;"><?php echo $rejected; ?></h3>
                </div>
            </div>
        </div>
        
        <!-- Reviews Table -->
        <div class="glass-card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Product</th>
                            <th>Rating</th>
                            <th>Review</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($reviews) > 0): ?>
                            <?php $sr = $offset + 1; ?>
                            <?php foreach($reviews as $review): ?>
                            <tr>
                               <td><?php echo $sr++; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($review['user_name']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($review['user_email']); ?></small>
                                </td>
                                <td>
                                    <a href="<?php echo SITE_URL; ?>/product.php?id=<?php echo $review['product_id']; ?>" 
                                       target="_blank">
                                        <?php echo htmlspecialchars($review['product_name']); ?>
                                    </a>
                                </td>
                                <td>
                                    <div style="color: var(--gold);">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <i class="fas fa-star<?php echo $i <= $review['rating'] ? '' : '-o'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <small class="text-muted"><?php echo $review['rating']; ?>/5</small>
                                </td>
                                <td>
                                    <div style="max-width: 300px;">
                                        <?php 
                                        $text = htmlspecialchars($review['review_text']);
                                        echo strlen($text) > 100 ? substr($text, 0, 100) . '...' : $text; 
                                        ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $review['status'] === 'approved' ? 'success' : 
                                            ($review['status'] === 'rejected' ? 'danger' : 'warning'); 
                                    ?>">
                                        <?php echo ucfirst($review['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($review['created_at'])); ?></td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                                        <select name="status" class="form-select form-select-sm mb-2" 
                                                style="width: 120px;" onchange="this.form.submit()">
                                            <option value="pending" <?php echo $review['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="approved" <?php echo $review['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                            <option value="rejected" <?php echo $review['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                    <a href="?delete=<?php echo $review['id']; ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Delete this review permanently?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No reviews yet</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if($total_pages > 1): ?>
            <nav>
                <ul class="pagination justify-content-center">
                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
