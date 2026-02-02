<?php
require_once '../config/config.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$accountModel = new Account();
$transactionModel = new Transaction();

$account = $accountModel->getPrimaryAccount($user_id);
$transactions = [];

if ($account) {
    $transactions = $transactionModel->getTransactionsByAccountId($account['id'], 50);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des transactions - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
    <!-- jsPDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
</head>
<body>
    <?php include '../app/views/partials/navbar.php'; ?>
    <div class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0"><i class="bi bi-clock-history"></i> Historique des transactions</h2>
            <button onclick="generatePDF()" class="btn btn-danger">
                <i class="bi bi-file-pdf"></i> Exporter en PDF
            </button>
        </div>
        <div class="card shadow">
            <div class="card-body">
                <?php if (empty($transactions)): ?>
                    <p class="text-center text-muted my-4">Aucune transaction trouvée</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Référence</th>
                                    <th>Description</th>
                                    <th class="text-end">Montant</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transactions as $txn): ?>
                                    <tr>
                                        <td><?php echo formatDate($txn['created_at']); ?></td>
                                        <td><span class="badge transaction-<?php echo $txn['transaction_type']; ?>"><?php 
                                            $type = [
                                                'deposit' => 'Dépôt',
                                                'withdraw' => 'Retrait',
                                                'transfer' => 'Virement',
                                                'fee' => 'Frais',
                                                'interest' => 'Intérêts'
                                            ];
                                            echo $type[$txn['transaction_type']] ?? ucfirst($txn['transaction_type']); 
                                        ?></span></td>
                                        <td><small><?php echo $txn['transaction_ref']; ?></small></td>
                                        <td><?php echo htmlspecialchars($txn['description'] ?? '-'); ?></td>
                                        <td class="text-end"><strong><?php echo formatCurrency($txn['amount']); ?></strong></td>
                                        <td><span class="badge bg-success"><?php 
                                            $status = [
                                                'completed' => 'Terminé',
                                                'pending' => 'En attente',
                                                'failed' => 'Échoué',
                                                'cancelled' => 'Annulé'
                                            ];
                                            echo $status[$txn['status']] ?? ucfirst($txn['status']); 
                                        ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/transactions.js"></script>
</body>
</html>