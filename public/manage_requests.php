<?php
session_start();

// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: admin_login.php');
    exit();
}

require '../src/calendar/bootstrap.php';
require '../src/calendar/Requests.php';

$title = 'Gestion des demandes';
require '../views/header.php';

$pdo = get_pdo();
$requestsManager = new calendar\Requests($pdo);
$errors = [];
$success = false;

// Handle approve request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'approve') {
    $id = $_POST['request_id'];
    if ($requestsManager->updateStatus($id, 'validé')) {
        $success = true;
    } else {
        $errors[] = 'Erreur lors de la validation de la demande.';
    }
}

// Handle refuse request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'refuse') {
    $id = $_POST['request_id'];
    $reason = trim($_POST['refusal_reason'] ?? '');
    
    if (empty($reason)) {
        $errors[] = 'La raison du refus est obligatoire.';
    } else {
        if ($requestsManager->updateStatus($id, 'refusé', $reason)) {
            $success = true;
        } else {
            $errors[] = 'Erreur lors du refus de la demande.';
        }
    }
}

// Get all pending requests
$stmt = $pdo->prepare('
    SELECT r.*, u.username, u.email 
    FROM requests r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.status = ?
    ORDER BY r.created_at ASC
');
$stmt->execute(['en cours']);
$pendingRequests = $stmt->fetchAll();

// Get all approved requests
$stmt = $pdo->prepare('
    SELECT r.*, u.username, u.email 
    FROM requests r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.status = ?
    ORDER BY r.created_at DESC
    LIMIT 50
');
$stmt->execute(['validé']);
$approvedRequests = $stmt->fetchAll();

// Get all refused requests
$stmt = $pdo->prepare('
    SELECT r.*, u.username, u.email 
    FROM requests r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.status = ?
    ORDER BY r.created_at DESC
    LIMIT 50
');
$stmt->execute(['refusé']);
$refusedRequests = $stmt->fetchAll();
?>

<div class="container mt-5">
    <h2 class="mb-4">Gestion des demandes de travail</h2>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Demande traitée avec succès !
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= h($error); ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                En attente <span class="badge bg-warning"><?= count($pendingRequests) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved" type="button" role="tab">
                Validées <span class="badge bg-success"><?= count($approvedRequests) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="refused-tab" data-bs-toggle="tab" data-bs-target="#refused" type="button" role="tab">
                Refusées <span class="badge bg-danger"><?= count($refusedRequests) ?></span>
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Pending Requests -->
        <div class="tab-pane fade show active" id="pending" role="tabpanel">
            <?php if (empty($pendingRequests)): ?>
                <p class="text-muted">Aucune demande en attente.</p>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($pendingRequests as $request): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card border-warning">
                                <div class="card-header bg-warning text-dark">
                                    <strong><?= htmlspecialchars($request['title']) ?></strong>
                                </div>
                                <div class="card-body">
                                    <p><strong>Utilisateur:</strong> <?= htmlspecialchars($request['username']) ?> (<?= htmlspecialchars($request['email']) ?>)</p>
                                    <p><strong>Description:</strong> <?= htmlspecialchars($request['description']) ?></p>
                                    <p><strong>Date de début:</strong> <?= $request['start_date'] ?></p>
                                    <?php if ($request['end_date']): ?>
                                        <p><strong>Date de fin:</strong> <?= $request['end_date'] ?></p>
                                    <?php endif; ?>
                                    <p><strong>Soumise le:</strong> <?= $request['created_at'] ?></p>
                                </div>
                                <div class="card-footer">
                                    <div class="btn-group w-100" role="group">
                                        <form method="post" style="flex: 1;">
                                            <input type="hidden" name="action" value="approve">
                                            <input type="hidden" name="request_id" value="<?= $request['id'] ?>">
                                            <button type="submit" class="btn btn-success w-100">Valider</button>
                                        </form>
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#refuseModal<?= $request['id'] ?>">Refuser</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Refuse Modal -->
                            <div class="modal fade" id="refuseModal<?= $request['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Refuser la demande</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="post">
                                            <div class="modal-body">
                                                <input type="hidden" name="action" value="refuse">
                                                <input type="hidden" name="request_id" value="<?= $request['id'] ?>">
                                                <div class="mb-3">
                                                    <label for="refusal_reason" class="form-label">Raison du refus</label>
                                                    <textarea class="form-control" id="refusal_reason" name="refusal_reason" rows="3" required></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-danger">Refuser</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Approved Requests -->
        <div class="tab-pane fade" id="approved" role="tabpanel">
            <?php if (empty($approvedRequests)): ?>
                <p class="text-muted">Aucune demande validée.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Utilisateur</th>
                                <th>Date de début</th>
                                <th>Date de fin</th>
                                <th>Soumise le</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($approvedRequests as $request): ?>
                                <tr>
                                    <td><?= htmlspecialchars($request['title']) ?></td>
                                    <td><?= htmlspecialchars($request['username']) ?></td>
                                    <td><?= $request['start_date'] ?></td>
                                    <td><?= $request['end_date'] ?? '-' ?></td>
                                    <td><?= $request['created_at'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Refused Requests -->
        <div class="tab-pane fade" id="refused" role="tabpanel">
            <?php if (empty($refusedRequests)): ?>
                <p class="text-muted">Aucune demande refusée.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Utilisateur</th>
                                <th>Raison du refus</th>
                                <th>Refusée le</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($refusedRequests as $request): ?>
                                <tr>
                                    <td><?= htmlspecialchars($request['title']) ?></td>
                                    <td><?= htmlspecialchars($request['username']) ?></td>
                                    <td><?= htmlspecialchars($request['refusal_reason']) ?></td>
                                    <td><?= $request['created_at'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require '../views/footer.php'; ?>
