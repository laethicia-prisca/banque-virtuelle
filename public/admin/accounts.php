<?php
require_once '../../config/config.php';
requireAdmin();

$accountModel = new Account();
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $user_id = (int)$_POST['user_id'];
        
        if ($_POST['action'] === 'suspend') {
            $accountModel->updateStatus($user_id, 'suspended');
            setFlash('success', 'Utilisateur suspendu avec succès');
        } elseif ($_POST['action'] === 'activate') {
            $accountModel->updateStatus($user_id, 'active');
            setFlash('success', 'Utilisateur activé avec succès');
        } elseif ($_POST['action'] === 'delete') {
            $accountModel->deleteUser($user_id);
            setFlash('success', 'Utilisateur supprimé avec succès');
        }
        redirect('admin/accounts.php');
    }
}

$accounts = $accountModel->getAllAccounts($page, 20, $search);
$total = $accountModel->getTotalAccounts($search);
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les comptes - Admin</title>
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
        
        <h2 class="mb-4"><i class="bi bi-people"></i> Gérer les comptes</h2>
        
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Tous les comptes (<?php echo $total; ?>)</h5>
                <form method="GET" class="d-flex">
                    <input type="search" name="search" class="form-control me-2" placeholder="Rechercher des comptes..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary">Rechercher</button>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom d'utilisateur</th>
                                <th>Nom complet</th>
                                <th>Email</th>
                                <th>Statut</th>
                                <th>Date d'inscription</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($accounts as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><span class="badge status-<?php echo $user['status']; ?>"><?php echo ucfirst($user['status']); ?></span></td>
                                    <td><?php echo formatDate($user['created_at']); ?></td>
                                    <td>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr ?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <?php if ($user['status'] === 'active'): ?>
                                                <button type="submit" name="action" value="suspend" class="btn btn-sm btn-warning">Suspendre</button>
                                            <?php else: ?>
                                                <button type="submit" name="action" value="activate" class="btn btn-sm btn-success">Activer</button>
                                            <?php endif; ?>
                                            <button type="submit" name="action" value="delete" class="btn btn-sm btn-danger">Supprimer</button>
                                        </form>
                                    </td>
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