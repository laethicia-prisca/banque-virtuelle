<?php
require_once '../../config/config.php';
requireAdmin();

$transactionModel = new Transaction();
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $user_id = (int)$_POST['user_id'];
        
        if ($_POST['action'] === 'suspend') {
            $transactionModel->updateStatus($user_id, 'suspended');
            setFlash('success', 'User suspended successfully');
        } elseif ($_POST['action'] === 'activate') {
            $transactionModel->updateStatus($user_id, 'active');
            setFlash('success', 'User activated successfully');
        } elseif ($_POST['action'] === 'delete') {
            $transactionModel->deleteUser($user_id);
            setFlash('success', 'User deleted successfully');
        }
        redirect('admin/transactions.php');
    }
}

$transactions = $transactionModel->getAllTransactions($page, 20, $search);
$total = $transactionModel->getTotalTransactions($search);
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les transactions - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include '../../app/views/partials/admin_navbar.php'; ?>
    <div class="container my-4">
        <?php if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show">
                <?php echo $flash['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <h2 class="mb-4"><i class="bi bi-people"></i> Gérer les transactions</h2>
        
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Toutes les transactions (<?php echo $total; ?>)</h5>
                <form method="GET" class="d-flex">
                    <input type="search" name="search" class="form-control me-2" placeholder="Rechercher des transactions..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Rechercher</button>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Référence transaction</th>
                                <th>Compte émetteur</th>
                                <th>Compte destinataire</th>
                                <th>Type</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo htmlspecialchars($user['transaction_ref']); ?></td>
                                    <td><?php echo htmlspecialchars($user['from_account_number'] . ' (' . $user['from_user'] . ')'); ?></td>
                                    <td><?php echo htmlspecialchars(($user['to_account_number'] ?? 'N/A') . ' (' . ($user['to_user'] ?? 'Externe') . ')'); ?></td>
                                    <td><?php echo ucfirst(htmlspecialchars($user['transaction_type'])); ?></td>
                                    <td><?php echo formatCurrency($user['amount']); ?></td>
                                    <td><span class="badge status-<?php echo $user['status']; ?>"><?php echo ucfirst($user['status']); ?></span></td>
                                    <td><?php echo formatDate($user['created_at']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>