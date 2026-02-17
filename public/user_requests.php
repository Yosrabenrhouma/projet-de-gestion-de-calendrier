<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
require '../src/calendar/bootstrap.php';
require '../src/calendar/Requests.php';

$title = 'Mes demandes';
require '../views/header.php';

$pdo = get_pdo();
$requestsManager = new calendar\Requests($pdo);

$errors = [];
$success = false;
$successMessage = '';

// Handle add/create request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_request'])) {
    $titleReq = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';

    if (empty($titleReq)) {
        $errors[] = 'Le titre est requis.';
    }
    if (empty($description)) {
        $errors[] = 'La description est requise.';
    }
    if (empty($startDate)) {
        $errors[] = 'La date de début est requise.';
    }

    if (empty($errors)) {
        if ($requestsManager->createRequest($_SESSION['user_id'], $titleReq, $description, $startDate, $endDate ?: null)) {
            $success = true;
            $successMessage = 'Demande créée avec succès !';
        } else {
            $errors[] = 'Erreur lors de la création de la demande.';
        }
    }
}

// Handle delete request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_request_id'])) {
    $id = intval($_POST['delete_request_id']);
    $userId = intval($_SESSION['user_id']);
    
    // Vérifier que la demande appartient à l'utilisateur actuel
    $stmt = $pdo->prepare('SELECT user_id FROM requests WHERE id = ?');
    $stmt->execute([$id]);
    $request = $stmt->fetch();
    
    if (!$request) {
        $errors[] = 'Demande non trouvée.';
    } elseif ($request['user_id'] !== $userId) {
        $errors[] = 'Vous n\'êtes pas autorisé à supprimer cette demande.';
    } else {
        if ($requestsManager->deleteRequest($id, $userId)) {
            $success = true;
            $successMessage = 'Demande supprimée avec succès !';
        } else {
            $errors[] = 'Erreur lors de la suppression de la demande.';
        }
    }
}

// Handle edit request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_request_id'])) {
    $id = intval($_POST['edit_request_id']);
    $userId = intval($_SESSION['user_id']);
    $titleReq = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';

    // Vérifier que la demande appartient à l'utilisateur actuel
    $stmt = $pdo->prepare('SELECT user_id, status FROM requests WHERE id = ?');
    $stmt->execute([$id]);
    $request = $stmt->fetch();
    
    if (!$request) {
        $errors[] = 'Demande non trouvée.';
    } elseif ($request['user_id'] !== $userId) {
        $errors[] = 'Vous n\'êtes pas autorisé à modifier cette demande.';
    } elseif ($request['status'] !== 'en cours') {
        $errors[] = 'Vous ne pouvez modifier que les demandes en attente.';
    } else {
        if (empty($titleReq) || empty($description) || empty($startDate)) {
            $errors[] = 'Tous les champs sont requis.';
        } else {
            if ($requestsManager->updateRequest($id, $userId, $titleReq, $description, $startDate, $endDate ?: null)) {
                $success = true;
                $successMessage = 'Demande modifiée avec succès !';
            } else {
                $errors[] = 'Erreur lors de la modification.';
            }
        }
    }
}
    


// Get user's requests
$stmt = $pdo->prepare('SELECT * FROM requests WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$requests = $stmt->fetchAll();
?>

<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Mes demandes de travail</h2>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addRequestModal">
                <i class="fas fa-plus me-2"></i>Nouvelle demande
            </button>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?= $successMessage ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <script>
            setTimeout(function() {
                location.reload();
            }, 1500);
        </script>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= h($error); ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Modal Ajouter une demande -->
    <div class="modal fade" id="addRequestModal" tabindex="-1" aria-labelledby="addRequestLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="addRequestLabel">
                        <i class="fas fa-plus me-2"></i>Ajouter une nouvelle demande
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="post">
                    <div class="modal-body">
                        <input type="hidden" name="add_request" value="1">
                        <div class="mb-3">
                            <label for="add_title" class="form-label">Titre de la demande</label>
                            <input type="text" class="form-control" id="add_title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="add_description" class="form-label">Description</label>
                            <textarea class="form-control" id="add_description" name="description" rows="4" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="add_start_date" class="form-label">Date de début</label>
                                    <input type="datetime-local" class="form-control" id="add_start_date" name="start_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="add_end_date" class="form-label">Date de fin (optionnel)</label>
                                    <input type="datetime-local" class="form-control" id="add_end_date" name="end_date">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check me-2"></i>Ajouter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Liste des demandes -->
    <?php if (empty($requests)): ?>
        <div class="alert alert-info text-center mt-5">
            <i class="fas fa-info-circle me-2"></i>
            <p>Vous n'avez pas encore soumis de demandes.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRequestModal">
                Créer votre première demande
            </button>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($requests as $request): 
                $color = '';
                $icon = '';
                switch ($request['status']) {
                    case 'validé': 
                        $color = 'success'; 
                        $icon = 'fa-check-circle';
                        break;
                    case 'refusé': 
                        $color = 'danger'; 
                        $icon = 'fa-times-circle';
                        break;
                    case 'en cours': 
                        $color = 'warning'; 
                        $icon = 'fa-clock';
                        break;
                }
            ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-<?= $color ?> shadow-sm">
                        <div class="card-header bg-<?= $color ?> text-white">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="card-title mb-1">
                                        <i class="fas <?= $icon ?> me-2"></i><?= htmlspecialchars($request['title']) ?>
                                    </h6>
                                    <small class="badge bg-light text-<?= $color ?>"><?= ucfirst($request['status']) ?></small>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="card-text"><strong>Description:</strong> <?= htmlspecialchars($request['description']) ?></p>
                            <p class="card-text"><small><strong>Début:</strong> <?= date('d/m/Y H:i', strtotime($request['start_date'])) ?></small></p>
                            <?php if ($request['end_date']): ?>
                                <p class="card-text"><small><strong>Fin:</strong> <?= date('d/m/Y H:i', strtotime($request['end_date'])) ?></small></p>
                            <?php endif; ?>
                            <?php if ($request['status'] === 'refusé' && $request['refusal_reason']): ?>
                                <div class="alert alert-danger alert-sm p-2 mt-2 mb-0">
                                    <small><strong>Raison du refus:</strong> <?= htmlspecialchars($request['refusal_reason']) ?></small>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer bg-light">
                            <div class="btn-group d-flex" role="group" style="gap: 5px;">
                                <?php 
                                    $canModify = $request['status'] === 'en cours';
                                    $canDelete = true;
                                ?>
                                <button type="button" class="btn btn-sm btn-primary flex-grow-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editModal<?= $request['id'] ?>"
                                        <?php if (!$canModify): ?>disabled title="Vous ne pouvez modifier que les demandes en attente"<?php endif; ?>>
                                    <i class="fas fa-edit me-1"></i>Modifier
                                </button>
                                <form method="post" class="flex-grow-1" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette demande ?');" style="display: flex;">
                                    <input type="hidden" name="delete_request_id" value="<?= $request['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger w-100" 
                                            <?php if (!$canDelete): ?>disabled title="Vous ne pouvez pas supprimer cette demande"<?php endif; ?>>
                                        <i class="fas fa-trash me-1"></i>Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Modifier -->
                    <div class="modal fade" id="editModal<?= $request['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title">
                                        <i class="fas fa-edit me-2"></i>Modifier la demande
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="post">
                                    <div class="modal-body">
                                        <input type="hidden" name="edit_request_id" value="<?= $request['id'] ?>">
                                        <div class="mb-3">
                                            <label for="edit_title_<?= $request['id'] ?>" class="form-label">Titre</label>
                                            <input type="text" class="form-control" id="edit_title_<?= $request['id'] ?>" name="title" value="<?= htmlspecialchars($request['title']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="edit_description_<?= $request['id'] ?>" class="form-label">Description</label>
                                            <textarea class="form-control" id="edit_description_<?= $request['id'] ?>" name="description" rows="4" required><?= htmlspecialchars($request['description']) ?></textarea>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="edit_start_date_<?= $request['id'] ?>" class="form-label">Date de début</label>
                                                    <input type="datetime-local" class="form-control" id="edit_start_date_<?= $request['id'] ?>" name="start_date" value="<?= date('Y-m-d\TH:i', strtotime($request['start_date'])) ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="edit_end_date_<?= $request['id'] ?>" class="form-label">Date de fin</label>
                                                    <input type="datetime-local" class="form-control" id="edit_end_date_<?= $request['id'] ?>" name="end_date" value="<?= $request['end_date'] ? date('Y-m-d\TH:i', strtotime($request['end_date'])) : '' ?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Sauvegarder
                                        </button>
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

<?php require '../views/footer.php'; ?>