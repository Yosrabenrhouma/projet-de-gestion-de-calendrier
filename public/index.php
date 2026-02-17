    <?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
    require '../src/calendar/Month.php';
    require '../src/calendar/Requests.php';
    require '../src/calendar/bootstrap.php';
    
    $pdo=get_pdo();
    $isAdmin = ($_SESSION['role'] ?? 'user') === 'admin';

    // Instanciation correcte
    $requestsManager = new calendar\Requests($pdo);
    $month = new calendar\Month($_GET['month'] ?? null, $_GET['year'] ?? null);
    
    // Calcul des dates
    $start = $month->getStartingDay();
    $start = $start->format('N') === '1' ? $start : (clone $start)->modify('last monday');
    $weeks = $month->getWeeks();
    $end = (clone $start)->modify('+' . (7 * $weeks - 1) . ' days');

    // Récupération des demandes groupés par jour
    $eventsForDays = $requestsManager->getRequestsBetweenByDay($start, $end, $_SESSION['user_id'], $isAdmin);

    $dayLabels = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
    require '../views/header.php';
    ?>

    <div class="d-flex flex-row align-items-center justify-content-between mx-sm-3">
        <h1><?= $month->toString(); ?></h1>
        <div>
            <a href="index.php?month=<?= $month->previousMonth()->month; ?>&year=<?= $month->previousMonth()->year; ?>" class="btn btn-primary">&lt;</a>
            <a href="index.php?month=<?= $month->nextMonth()->month; ?>&year=<?= $month->nextMonth()->year; ?>" class="btn btn-primary">&gt;</a>
            <a href="request.php" class="btn btn-primary">Nouvelle demande</a>
        </div>
    </div>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">La demande a été enregistrée avec succès !</div>
    <?php endif; ?>

    <table class="calendar__table calendar__table--<?= $weeks; ?>weeks table">
        <thead>
            <tr>
                <?php foreach ($dayLabels as $label): ?>
                    <th><div class="calendar__weekday"><?= $label; ?></div></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php for ($i = 0; $i < $weeks; $i++): ?>
                <tr>
                    <?php foreach ($dayLabels as $k => $label): 
                        $currentDate = (clone $start)->modify("+" . ($k + $i * 7) . " days");
                        $dateKey = $currentDate->format('Y-m-d');
                        ?>
                        <td class="<?= $month->withinMonth($currentDate) ? '' : 'calendar__othermonth'; ?>"> 
                            <div class="calendar__day"><?= $currentDate->format('d'); ?></div>
                            
                            <?php if (isset($eventsForDays[$dateKey])): ?>
                                <?php foreach ($eventsForDays[$dateKey] as $request): 
                                    $color = '';
                                    switch ($request['status']) {
                                        case 'validé': $color = 'green'; break;
                                        case 'refusé': $color = 'red'; break;
                                        case 'en cours': $color = 'orange'; break;
                                    }
                                    ?>
                                    <div class="calendar__event" 
                                         style="font-size: 0.8rem; background: <?= $color ?>; color: white; padding: 2px; margin-bottom: 2px; cursor: pointer;"
                                         data-bs-toggle="modal" 
                                         data-bs-target="#requestModal<?= $request['id'] ?>"
                                         title="Cliquez pour voir les détails">
                                        <?= (new DateTime($request['start_date']))->format('H:i') ?> - 
                                        <strong><?= htmlspecialchars($request['title']) ?></strong>
                                        (<?= htmlspecialchars($request['username']) ?>)
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>

    <!-- Modals pour chaque demande -->
    <?php foreach ($eventsForDays as $dayEvents): ?>
        <?php foreach ($dayEvents as $request): ?>
            <?php 
                $isOwner = $request['user_id'] === $_SESSION['user_id'];
                $canModify = $isOwner && $request['status'] === 'en cours';
            ?>
            <div class="modal fade" id="requestModal<?= $request['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><?= htmlspecialchars($request['title']) ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label"><strong>Utilisateur:</strong></label>
                                <p><?= htmlspecialchars($request['username']) ?></p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><strong>Statut:</strong></label>
                                <p>
                                    <span class="badge bg-<?= $request['status'] === 'validé' ? 'success' : ($request['status'] === 'refusé' ? 'danger' : 'warning') ?>">
                                        <?= ucfirst($request['status']) ?>
                                    </span>
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><strong>Description:</strong></label>
                                <p><?= htmlspecialchars($request['description']) ?></p>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label"><strong>Date de début:</strong></label>
                                        <p><?= date('d/m/Y H:i', strtotime($request['start_date'])) ?></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label"><strong>Date de fin:</strong></label>
                                        <p><?= $request['end_date'] ? date('d/m/Y H:i', strtotime($request['end_date'])) : 'Non définie' ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php if ($request['status'] === 'refusé' && $request['refusal_reason']): ?>
                                <div class="alert alert-danger">
                                    <strong>Raison du refus:</strong><br>
                                    <?= htmlspecialchars($request['refusal_reason']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                            <?php if ($isOwner && $canModify): ?>
                                <button type="button" class="btn btn-primary" onclick="editRequestFromModal(<?= $request['id'] ?>, '<?= htmlspecialchars($request['title']) ?>', '<?= htmlspecialchars(str_replace("'", "\\'", $request['description'])) ?>', '<?= $request['start_date'] ?>', '<?= $request['end_date'] ?? '' ?>')">
                                    <i class="fas fa-edit me-2"></i>Modifier
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endforeach; ?>

    <!-- Modal de modification depuis le calendrier -->
    <div class="modal fade" id="editFromCalendarModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2"></i>Modifier la demande
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="post" action="user_requests.php">
                    <div class="modal-body">
                        <input type="hidden" name="edit_request_id" id="editRequestId" value="">
                        <div class="mb-3">
                            <label for="editTitle" class="form-label">Titre</label>
                            <input type="text" class="form-control" id="editTitle" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="editDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="editDescription" name="description" rows="4" required></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editStartDate" class="form-label">Date de début</label>
                                    <input type="datetime-local" class="form-control" id="editStartDate" name="start_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editEndDate" class="form-label">Date de fin</label>
                                    <input type="datetime-local" class="form-control" id="editEndDate" name="end_date">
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

    <script>
        function editRequestFromModal(id, title, description, startDate, endDate) {
            // Remplir les champs
            document.getElementById('editRequestId').value = id;
            document.getElementById('editTitle').value = title;
            document.getElementById('editDescription').value = description;
            document.getElementById('editStartDate').value = startDate.replace(' ', 'T');
            document.getElementById('editEndDate').value = endDate ? endDate.replace(' ', 'T') : '';
            
            // Fermer la première modal et ouvrir la deuxième
            const currentModal = bootstrap.Modal.getInstance(document.querySelector('.modal.show'));
            if (currentModal) currentModal.hide();
            
            setTimeout(() => {
                const editModal = new bootstrap.Modal(document.getElementById('editFromCalendarModal'));
                editModal.show();
            }, 300);
        }
    </script>

    <?php  require '../views/footer.php';  ?>
