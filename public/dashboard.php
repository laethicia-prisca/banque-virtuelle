<?php
require_once '../config/config.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$accountModel = new Account();
$transactionModel = new Transaction();

$account = $accountModel->getPrimaryAccount($user_id);
$recent_transactions = [];
if ($account) {
    $recent_transactions = $transactionModel->getTransactionsByAccountId($account['id'], 5);
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include '../app/views/partials/navbar.php'; ?>

    <div class="container my-4">
        <?php if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show">
                <?php echo $flash['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <h2 class="mb-4">Bienvenue, <?php echo htmlspecialchars($_SESSION['full_name']); ?> !</h2>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card dashboard-card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Solde du compte</h6>
                                <h3 class="mb-0"><?php echo $account ? formatCurrency($account['balance']) : '0,00 €'; ?></h3>
                            </div>
                            <div class="stat-icon bg-primary text-white">
                                <i class="bi bi-wallet2"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card dashboard-card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Numéro de compte</h6>
                                <h5 class="mb-0"><?php echo $account ? $account['account_number'] : 'N/A'; ?></h5>
                            </div>
                            <div class="stat-icon bg-success text-white">
                                <i class="bi bi-credit-card"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card dashboard-card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Statut du compte</h6>
                                <h5 class="mb-0">
                                    <span class="badge status-<?php echo $account['status'] ?? 'active'; ?>">
                                        <?php echo ucfirst($account['status'] ?? 'Actif'); ?>
                                    </span>
                                </h5>
                            </div>
                            <div class="stat-icon bg-info text-white">
                                <i class="bi bi-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Actions rapides</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="deposit.php" class="btn btn-primary w-100 mb-3">
                                <i class="bi bi-arrow-down-circle"></i> Dépôt
                            </a>
                            <a href="withdraw.php" class="btn btn-outline-primary w-100 mb-3">
                                <i class="bi bi-arrow-up-circle"></i> Retrait
                            </a>
                            <a href="transfer.php" class="btn btn-outline-primary w-100 mb-3">
                                <i class="bi bi-arrow-left-right"></i> Virement
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Transactions récentes</h5>
                        <a href="transactions.php" class="btn btn-sm btn-outline-primary">Voir tout</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recent_transactions)): ?>
                            <p class="text-muted text-center my-3">Aucune transaction récente</p>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recent_transactions as $txn): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <span class="badge transaction-<?php echo $txn['transaction_type']; ?>">
                                                    <?php echo ucfirst($txn['transaction_type']); ?>
                                                </span>
                                                <small class="text-muted"><?php echo strftime('%d %B %Y à %H:%M', strtotime($txn['created_at'])); ?></small>
                                            </div>
                                            <strong><?php echo formatCurrency($txn['amount']); ?></strong>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>