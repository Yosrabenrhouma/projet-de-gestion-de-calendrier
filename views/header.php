<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? h($title): 'Mon calendrier'; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/calendar.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm modern-navbar">
        <div class="container-fluid px-4">
            <a href="index.php" class="navbar-brand d-flex align-items-center fw-bold">
                <i class="fas fa-calendar-alt me-2 text-primary" style="font-size: 1.5rem;"></i>
                <span class="d-none d-md-inline">Mon Calendrier</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" 
                    aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <div class="navbar-nav ms-auto d-flex align-items-center gap-2">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="d-flex align-items-center gap-3">
                            <span class="navbar-text fw-500">
                                <i class="fas fa-user-circle me-2 text-primary"></i>
                                <?= htmlspecialchars($_SESSION['username']); ?>
                            </span>
                            <?php if (($_SESSION['role'] ?? 'user') === 'admin'): ?>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" id="adminMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-cog me-2"></i>Gérer
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="adminMenu">
                                        <li><a class="dropdown-item" href="manage.php"><i class="fas fa-users me-2"></i>Gérer les utilisateurs</a></li>
                                        <li><a class="dropdown-item" href="manage_requests.php"><i class="fas fa-tasks me-2"></i>Gérer les demandes</a></li>
                                    </ul>
                                </div>
                            <?php endif; ?>
                            <a href="logout.php" class="nav-link btn btn-danger btn-sm text-white">
                                <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="login.php" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-sign-in-alt me-1"></i>Connexion
                            </a>
                            <a href="admin_login.php" class="btn btn-outline-warning btn-sm">
                                <i class="fas fa-lock me-1"></i>Admin
                            </a>
                            <a href="signup.php" class="btn btn-primary btn-sm text-white">
                                <i class="fas fa-user-plus me-1"></i>S'inscrire
                            </a>
                            <a href="admin_signup.php" class="btn btn-warning btn-sm">
                                <i class="fas fa-user-check me-1"></i>Admin Sign up
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
