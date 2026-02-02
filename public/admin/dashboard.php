<?php
require_once '../../config/config.php';
requireAdmin();

$userModel = new User();
$accountModel = new Account();
$transactionModel = new Transaction();

$user_stats = $userModel->getUserStats();
$account_stats = $accountModel->getAccountStats();
$transaction_stats = $transactionModel->getTransactionStats();

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord administrateur - <?php echo APP_NAME; ?></title>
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
        <h2 class="mb-4">Tableau de bord administrateur</h2>
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card dashboard-card shadow-sm text-white bg-primary">
                    <div class="card-body">
                        <h6>Utilisateurs totaux</h6>
                        <h2><?php echo $user_stats['total_users']; ?></h2>
                        <small><?php echo $user_stats['active_users']; ?> Actifs</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card dashboard-card shadow-sm text-white bg-success">
                    <div class="card-body">
                        <h6>Solde total</h6>
                        <h2><?php echo formatCurrency($account_stats['total_balance'] ?? 0); ?></h2>
                        <small><?php echo $account_stats['active_accounts']; ?> Comptes</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card dashboard-card shadow-sm text-white bg-info">
                    <div class="card-body">
                        <h6>Total des transactions</h6>
                        <h2><?php echo $transaction_stats['total_transactions']; ?></h2>
                        <small><?php echo $transaction_stats['today_transactions']; ?> Aujourd'hui</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card dashboard-card shadow-sm text-white bg-warning">
                    <div class="card-body">
                        <h6>Volume des transactions</h6>
                        <h2><?php echo formatCurrency($transaction_stats['today_volume'] ?? 0); ?></h2>
                        <small>Aujourd'hui</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header"><h5 class="mb-0">Actions rapides</h5></div>
                    <div class="card-body">
                        <a href="users.php" class="btn btn-primary me-2"><i class="bi bi-people"></i> Gérer les utilisateurs</a>
                        <a href="accounts.php" class="btn btn-success me-2"><i class="bi bi-wallet2"></i> Gérer les comptes</a>
                        <a href="transactions.php" class="btn btn-info"><i class="bi bi-clock-history"></i> Voir les transactions</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>