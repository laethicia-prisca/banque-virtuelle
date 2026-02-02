<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php echo BASE_URL; ?>"><i class="bi bi-bank2"></i> <?php echo APP_NAME; ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>dashboard.php"><i class="bi bi-house"></i> Tableau de bord</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>deposit.php"><i class="bi bi-wallet2"></i> Dépôt</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>withdraw.php"><i class="bi bi-cash-coin"></i> Retrait</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>transfer.php"><i class="bi bi-arrow-left-right"></i> Virement</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>transactions.php"><i class="bi bi-clock-history"></i> Historique</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>profile.php"><i class="bi bi-person"></i> Profil</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>logout.php"><i class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
            </ul>
        </div>
    </div>
</nav>