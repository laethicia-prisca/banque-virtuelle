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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Requête invalide.';
    } else {
        $to_account = sanitize($_POST['to_account'] ?? '');
        $amount = filter_var($_POST['amount'] ?? 0, FILTER_VALIDATE_FLOAT);
        $description = sanitize($_POST['description'] ?? '');
        
        if (empty($to_account)) {
            $error = 'Veuillez saisir le numéro de compte bénéficiaire.';
        } elseif ($amount === false || $amount < MIN_TRANSFER) {
            $error = 'Montant invalide. Le virement minimum est de ' . formatCurrency(MIN_TRANSFER);
        } elseif ($to_account === $account['account_number']) {
            $error = 'Impossible d\'effectuer un virement vers le même compte.';
        } else {
            $transactionModel = new Transaction();
            $result = $transactionModel->transfer($account['id'], $to_account, $amount, $description, $user_id);
            
            if ($result) {
                setFlash('success', 'Virement effectué avec succès ! ID de transaction : ' . $result);
                redirect('dashboard.php');
            } else {
                $error = 'Le virement a échoué. Vérifiez le numéro de compte et votre solde.';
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
    <title>Virement - <?php echo APP_NAME; ?></title>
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
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0"><i class="bi bi-arrow-left-right"></i> Effectuer un virement</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong>Solde disponible :</strong> <?php echo formatCurrency($account['balance']); ?>
                        </div>
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            <div class="mb-3">
                                <label class="form-label">Numéro de compte bénéficiaire</label>
                                <input type="text" class="form-control" name="to_account" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Montant (Ar)</label>
                                <input type="number" class="form-control" name="amount" step="0.01" min="<?php echo MIN_TRANSFER; ?>" max="<?php echo $account['balance']; ?>" required>
                                <small class="text-muted">Minimum : <?php echo formatCurrency(MIN_TRANSFER); ?></small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Libellé (optionnel)</label>
                                <textarea class="form-control" name="description" rows="3"></textarea>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-info btn-lg"><i class="bi bi-send"></i> Effectuer le virement</button>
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