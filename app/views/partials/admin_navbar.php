<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php echo BASE_URL; ?>admin/dashboard.php"><i class="bi bi-shield-check"></i> Panneau d'administration</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>admin/dashboard.php"><i class="bi bi-speedometer2"></i> Tableau de bord</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>admin/users.php"><i class="bi bi-people"></i> Utilisateurs</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>admin/accounts.php"><i class="bi bi-wallet2"></i> Comptes</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>admin/transactions.php"><i class="bi bi-clock-history"></i> Transactions</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>logout.php"><i class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
            </ul>
        </div>
    </div>
</nav>