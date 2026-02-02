<?php
require_once '../config/config.php';

if (isLoggedIn()) {
    redirect(isAdmin() ? 'admin/dashboard.php' : 'dashboard.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Requête invalide.';
    } else {
        $username = sanitize($_POST['username'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $full_name = sanitize($_POST['full_name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        
        if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
            $error = 'Veuillez remplir tous les champs obligatoires.';
        } elseif (!validateEmail($email)) {
            $error = 'Adresse email invalide.';
        } elseif (strlen($password) < 6) {
            $error = 'Le mot de passe doit contenir au moins 6 caractères.';
        } elseif ($password !== $confirm_password) {
            $error = 'Les mots de passe ne correspondent pas.';
        } else {
            $userModel = new User();
            $userModel->username = $username;
            $userModel->email = $email;
            $userModel->password = $password;
            $userModel->full_name = $full_name;
            $userModel->phone = $phone;
            $userModel->address = $address;
            $userModel->role = 'user';
            $userModel->status = 'active';
            
            $user_id = $userModel->register();
            
            if ($user_id) {
                $accountModel = new Account();
                $accountModel->user_id = $user_id;
                $accountModel->account_type = 'savings';
                $accountModel->create();
                
                $success = 'Inscription réussie ! Veuillez vous connecter.';
            } else {
                $error = 'Le nom d\'utilisateur ou l\'email existe déjà.';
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
    <title>Inscription - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center my-5">
            <div class="col-md-8">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-bank2 text-primary" style="font-size: 3rem;"></i>
                            <h3 class="mt-2">Créer un compte</h3>
                            <p class="text-muted">Rejoignez <?php echo APP_NAME; ?> dès aujourd'hui</p>
                        </div>

                        <?php if ($error): ?>
                            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?></div>
                        <?php endif; ?>
                        <?php if ($success): ?>
                            <div class="alert alert-success"><i class="bi bi-check-circle"></i> <?php echo $success; ?> <a href="login.php">Se connecter maintenant</a></div>
                        <?php endif; ?>

                        <form method="POST" action="register.php">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom d'utilisateur *</label>
                                    <input type="text" class="form-control" name="username" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nom complet *</label>
                                <input type="text" class="form-control" name="full_name" required>
                                <label class="form-label">Mot de passe *</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text">Minimum 6 caractères</div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Téléphone</label>
                                    <input type="tel" class="form-control" name="phone" placeholder="+33 6 12 34 56 78">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Adresse</label>
                                    <textarea class="form-control" name="address" rows="2" placeholder="Votre adresse complète"></textarea>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirmer le mot de passe *</label>
                                    <input type="password" class="form-control" name="confirm_password" required placeholder="Retapez votre mot de passe">
                                </div>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-person-plus"></i> Créer un compte
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-3">
                            Vous avez déjà un compte ? <a href="login.php">Se connecter maintenant</a>
                        </div>
                        <a href="index.php" class="text-muted"><i class="bi bi-arrow-left"></i> Retour à l'accueil</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
