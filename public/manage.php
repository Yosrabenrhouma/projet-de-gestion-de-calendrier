<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit();
}
require '../src/calendar/bootstrap.php';
require '../src/calendar/Requests.php';

$title = 'Gérer les demandes';
require '../views/header.php';

$pdo = get_pdo();
$requestsManager = new calendar\Requests($pdo);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'], $_POST['status'])) {
    $reason = $_POST['refusal_reason'] ?? null;
    $requestsManager->updateStatus($_POST['request_id'], $_POST['status'], $reason);
    header('Location: manage.php');
    exit();
}

// Handle new admin creation
$adminErrors = [];
$adminSuccess = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_admin_username'])) {
    $adminUsername = trim($_POST['new_admin_username'] ?? '');
    $adminEmail = trim($_POST['new_admin_email'] ?? '');
    $adminPassword = $_POST['new_admin_password'] ?? '';

    if (empty($adminUsername) || empty($adminEmail) || empty($adminPassword)) {
        $adminErrors[] = 'Tous les champs sont requis.';
    } elseif (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
        $adminErrors[] = 'Email invalide.';
    } elseif (strlen($adminPassword) < 6) {
        $adminErrors[] = 'Le mot de passe doit contenir au moins 6 caractères.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$adminEmail]);
        if ($stmt->fetch()) {
            $adminErrors[] = 'Cet email est déjà utilisé.';
        } else {
            $hashedPassword = md5($adminPassword);
            $stmt = $pdo->prepare('INSERT INTO users (username, email, password, role, email_verified) VALUES (?, ?, ?, ?, ?)');
            if ($stmt->execute([$adminUsername, $adminEmail, $hashedPassword, 'admin', true])) {
                $adminSuccess = true;
            } else {
                $adminErrors[] = 'Erreur lors de la création de l\'admin.';
            }
        }
    }
}

// Get all requests
$stmt = $pdo->query('SELECT r.*, u.username FROM requests r JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC');
$requests = $stmt->fetchAll();
?>

<div class="manage-container">
    <div class="manage-header">
        <h1>Tableau de Bord Admin</h1>
        <p class="manage-subtitle">Gérez les demandes de travail et les administrateurs</p>
    </div>

    <!-- Section Nouvel Administrateur -->
    <div class="manage-section">
        <div class="section-header">
            <h2>Ajouter un Administrateur</h2>
        </div>

        <?php if ($adminSuccess): ?>
            <div class="notification-modern success">
                <i class="fas fa-check-circle"></i>
                <span>Administrateur créé avec succès !</span>
            </div>
        <?php endif; ?>

        <?php if (!empty($adminErrors)): ?>
            <div class="notification-modern error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Erreur</strong>
                    <ul class="error-list">
                        <?php foreach ($adminErrors as $error): ?>
                            <li><?= h($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <form method="post" class="admin-form">
            <div class="form-row-modern">
                <div class="form-group-modern">
                    <label for="username">Nom d'utilisateur</label>
                    <input type="text" id="username" name="new_admin_username" class="input-modern" placeholder="Jean Dupont" required>
                </div>
                <div class="form-group-modern">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="new_admin_email" class="input-modern" placeholder="admin@example.com" required>
                </div>
                <div class="form-group-modern">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="new_admin_password" class="input-modern" placeholder="••••••" required>
                </div>
                <div class="form-group-modern form-group-button">
                    <button type="submit" class="btn-modern btn-modern-primary">
                        <i class="fas fa-plus"></i> Créer Admin
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Section Demandes -->
    <div class="manage-section">
        <div class="section-header">
            <h2>Gestion des Demandes</h2>
            <span class="badge-modern"><?= count($requests); ?> demande(s)</span>
        </div>

        <?php if (empty($requests)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>Aucune demande pour le moment</p>
            </div>
        <?php else: ?>
            <div class="requests-grid">
                <?php foreach ($requests as $request): ?>
                    <div class="request-card">
                        <div class="card-header">
                            <div class="card-title">
                                <h3><?= htmlspecialchars($request['title']); ?></h3>
                                <span class="user-badge">
                                    <i class="fas fa-user"></i>
                                    <?= htmlspecialchars($request['username']); ?>
                                </span>
                            </div>
                            <div class="card-id">ID: <?= $request['id']; ?></div>
                        </div>

                        <div class="card-body">
                            <p class="description"><?= htmlspecialchars($request['description']); ?></p>
                            <div class="date-info">
                                <i class="fas fa-calendar-alt"></i>
                                <span><?= $request['start_date']; ?></span>
                            </div>
                        </div>

                        <form method="post" class="card-form">
                            <input type="hidden" name="request_id" value="<?= $request['id']; ?>">
                            
                            <div class="form-group-modern">
                                <label>Statut</label>
                                <select name="status" class="select-modern">
                                    <option value="en cours" <?= $request['status'] === 'en cours' ? 'selected' : '' ?>>En cours</option>
                                    <option value="validé" <?= $request['status'] === 'validé' ? 'selected' : '' ?>>Validé</option>
                                    <option value="refusé" <?= $request['status'] === 'refusé' ? 'selected' : '' ?>>Refusé</option>
                                </select>
                            </div>

                            <div class="form-group-modern">
                                <label>Raison du refus (optionnel)</label>
                                <textarea name="refusal_reason" class="textarea-modern" placeholder="Expliquez le refus...">
<?= htmlspecialchars($request['refusal_reason'] ?? ''); ?></textarea>
                            </div>

                            <button type="submit" class="btn-modern btn-modern-secondary btn-small">
                                <i class="fas fa-save"></i> Mettre à jour
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require '../views/footer.php'; ?>