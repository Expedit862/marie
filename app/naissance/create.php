<?php
session_start();
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../auth/login.php");
    exit;
}

// connexion pour récupérer la liste des arrondissements 
require_once __DIR__ . '/../../config/database.php';

// récupérer la liste des arrondissements (pour les admins qui n'ont pas d'arrondissement)
$arrondissements = [];
try {
    $stmt = $pdo->query("SELECT id_arrond, nom_arrond FROM arrondissement ORDER BY id_arrond");
    $arrondissements = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    // si problème, on laisse la liste vide (mais c'est mieux d'avoir au moins des arrondissements)
}

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5">
  <h2 class="text-center text-success">Déclarer une Naissance</h2>

  <?php if (!empty($_SESSION['global_error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['global_error']); unset($_SESSION['global_error']); ?></div>
  <?php endif; ?>
  <?php if (!empty($_SESSION['global_success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['global_success']); unset($_SESSION['global_success']); ?></div>
  <?php endif; ?>

  <form action="treatment.php" method="POST" class="card p-4 shadow-sm">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nom de l'enfant</label>
        <input type="text" name="nom_enfant" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Prénoms</label>
        <input type="text" name="prenoms_enfant" class="form-control">
      </div>

      <div class="col-md-4">
        <label class="form-label">Sexe</label>
        <select name="sexe_enfant" class="form-select" required>
          <option value="">--</option>
          <option value="M">M</option>
          <option value="F">F</option>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Date de naissance</label>
        <input type="date" name="date_naissance" class="form-control" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Heure de naissance</label>
        <input type="time" name="heure_naissance" class="form-control">
      </div>

      <div class="col-12">
        <label class="form-label">Lieu de naissance</label>
        <input type="text" name="lieu_naissance" class="form-control">
      </div>

      <hr class="my-2 w-100">

      <!-- Père -->
      <div class="col-md-4">
        <label class="form-label">Nom du père</label>
        <input type="text" name="nom_pere" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label">Âge père</label>
        <input type="number" min="0" name="age_pere" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Profession père</label>
        <input type="text" name="profession_pere" class="form-control">
      </div>

      <!-- Mère -->
      <div class="col-md-4">
        <label class="form-label">Nom de la mère</label>
        <input type="text" name="nom_mere" class="form-control">
      </div>
      <div class="col-md-2">
        <label class="form-label">Âge mère</label>
        <input type="number" min="0" name="age_mere" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Profession mère</label>
        <input type="text" name="profession_mere" class="form-control">
      </div>

      <div class="col-12">
        <label class="form-label">Sage-femme</label>
        <input type="text" name="sage_femme" class="form-control">
      </div>

      <!-- Champs cachés / arrondissement -->
      <input type="hidden" name="id_utilisateur" value="<?= htmlspecialchars($_SESSION['id_utilisateur']); ?>">

      <?php if (!empty($_SESSION['id_arrond'])): ?>
        <!-- utilisateur a déjà un arrondissement (superviseur/analyst) -->
        <input type="hidden" name="id_arrond" value="<?= htmlspecialchars($_SESSION['id_arrond']); ?>">
      <?php else: ?>
        <!-- administrateur : doit choisir un arrondissement -->
        <div class="col-md-6">
          <label class="form-label">Arrondissement (à préciser)</label>
          <select name="id_arrond" class="form-select" required>
            <option value="">-- Choisir un arrondissement --</option>
            <?php foreach ($arrondissements as $a): ?>
              <option value="<?= htmlspecialchars($a['id_arrond']); ?>"><?= htmlspecialchars($a['nom_arrond']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endif; ?>

      <div class="col-12">
        <button type="submit" class="btn btn-success w-100 mt-3">Enregistrer la naissance</button>
      </div>
    </div>
  </form>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>