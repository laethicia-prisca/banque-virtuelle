<?php
require_once '../config/config.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$accountModel = new Account();
$account = $accountModel->getPrimaryAccount($user_id);

if (!$account) {
    setFlash('danger', 'Aucun compte actif trouvé.');
    redirect('dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Requête invalide.';
    } else {
        $amount = filter_var($_POST['amount'] ?? 0, FILTER_VALIDATE_FLOAT);
        $description = sanitize($_POST['description'] ?? '');
        
        if ($amount === false || $amount < MIN_WITHDRAW) {
            $error = 'Montant invalide. Le retrait minimum est de ' . formatCurrency(MIN_WITHDRAW);
        } else {
            $transactionModel = new Transaction();
            $result = $transactionModel->withdraw($account['id'], $amount, $description, $user_id);
            
            if ($result) {
                setFlash('success', 'Retrait effectué avec succès ! ID de transaction : ' . $result);
                redirect('dashboard.php');
            } else {
                $error = 'Le retrait a échoué. Veuillez réessayer.';
            }
        }
    }
}

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Retrait - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include '../app/views/partials/navbar.php'; ?>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-wallet2"></i> Effectuer un retrait</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong>Solde actuel :</strong> <?php echo formatCurrency($account['balance']); ?><br>
                            <strong>Compte :</strong> <?php echo $account['account_number']; ?>
                        </div>
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            <div class="mb-3">
                                <label class="form-label">Montant (Ar)</label>
                                <input type="number" class="form-control" name="amount" step="0.01" min="<?php echo MIN_WITHDRAW; ?>" required>
                                <small class="text-muted">Minimum : <?php echo formatCurrency(MIN_WITHDRAW); ?></small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description (optionnel)</label>
                                <textarea class="form-control" name="description" rows="3"></textarea>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-check-circle"></i> Retirer</button>
                                <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>