<?php 
require '../src/calendar/Month.php';
require '../src/calendar/Events.php';
require '../src/calendar/bootstrap.php';
require '../src/calendar/event.php';


// 1. Connexion à la BDD (indispensable pour que Events fonctionne)
$pdo=get_pdo();

$events = new calendar\events($pdo);

// 2. Vérification de l'ID
if (!isset($_GET['id'])) {
    header('location: /404.php');
    exit;
}
try{
    $event=$events->find($_GET['id']);
}catch(\Exception $e){
    e404();
}

$errors = [];
$data = [
    'name' => $event->getname(),
    'description' => $event->getdescription(),
    'start' => $event->getstart()->format('Y-m-d\TH:i'),
    'end' => $event->getend()->format('Y-m-d\TH:i')
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $events->delete($event->getid());
        header('Location: index.php?success=1');
        exit;
    }
    
    $data = $_POST;
    
    // Validation simple
    if (empty($data['name'])) { $errors['name'] = "Le titre est obligatoire"; }
    if (empty($data['start'])) { $errors['start'] = "La date de début est obligatoire"; }
    if (empty($data['end'])) { $errors['end'] = "La date de fin est obligatoire"; }
    
    if (empty($errors)) {
        $events->update($event->getid(), [
            'name' => $data['name'],
            'description' => $data['description'],
            'start' => $data['start'],
            'end' => $data['end']
        ]);
        header('Location: index.php?success=1');
        exit;
    }
}

render('header',['title'=> $event->getname()]);
?>

<div class="container">
    <h1>Éditer l'événement : <?= h($event->getname()); ?></h1>

    <form action="" method="post" class="form">
        <div class="row">
            <div class="col-sm-6">
                <div class="form-group mb-3">
                    <label for="name">Titre</label>
                    <input id="name" type="text" name="name" class="form-control" value="<?= isset($data['name']) ? h($data['name']) : ''; ?>">
                    <?php if (isset($errors['name'])): ?>
                        <small class="text-danger"><?= $errors['name']; ?></small>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group mb-3">
                    <label for="start">Date et heure de début</label>
                    <input id="start" type="datetime-local" name="start" class="form-control" value="<?= isset($data['start']) ? h($data['start']) : ''; ?>">
                    <?php if (isset($errors['start'])): ?>
                        <small class="text-danger"><?= $errors['start']; ?></small>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group mb-3">
                    <label for="end">Date et heure de fin</label>
                    <input id="end" type="datetime-local" name="end" class="form-control" value="<?= isset($data['end']) ? h($data['end']) : ''; ?>">
                    <?php if (isset($errors['end'])): ?>
                        <small class="text-danger"><?= $errors['end']; ?></small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="form-group mb-3">
            <label for="description">Description</label>
            <textarea id="description" name="description" class="form-control"><?= isset($data['description']) ? h($data['description']) : ''; ?></textarea>
        </div>
        <button class="btn btn-primary">Modifier</button>
        <a href="index.php" class="btn btn-secondary">Annuler</a>
        <button type="submit" name="delete" value="1" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ?')">Supprimer</button>
    </form>
</div>

<?php require '../views/footer.php'; ?>