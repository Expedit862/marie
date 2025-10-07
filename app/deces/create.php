<?php
session_start();
if (!isset($_SESSION['id_utilisateur'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once __DIR__ . '/../../config/database.php';

// récupérer les arrondissements si admin
$arrondissements = [];
if (empty($_SESSION['id_arrond'])) {
    $stmt = $pdo->query("SELECT id_arrond, nom_arrond FROM arrondissement ORDER BY id_arrond");
    $arrondissements = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

include_once __DIR__ . '/../common/header.php';
?>

<div class="container mt-5">
  <h2 class="text-center text-danger">Déclarer un Décès</h2>

  <?php if (!empty($_SESSION['global_error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['global_error']); unset($_SESSION['global_error']); ?></div>
  <?php endif; ?>

  <form action="treatment.php" method="POST" class="card p-4 shadow-sm">
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nom du défunt</label>
        <input type="text" name="nom_defunt" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Prénoms</label>
        <input type="text" name="prenoms_defunt" class="form-control">
      </div>

      <div class="col-md-3">
        <label class="form-label">Âge</label>
        <input type="number" min="0" name="age_defunt" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label">Sexe</label>
        <select name="sexe_defunt" class="form-select" required>
          <option value="">--</option>
          <option value="M">M</option>
          <option value="F">F</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Cause du décès</label>
        <input type="text" name="cause_deces" class="form-control">
      </div>

      <div class="col-md-6">
        <label class="form-label">Date du décès</label>
        <input type="date" name="date_deces" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Heure du décès</label>
        <input type="time" name="heure_deces" class="form-control">
      </div>

      <div class="col-12">
        <label class="form-label">Nom du déclarant</label>
        <input type="text" name="nom_declarant" class="form-control">
      </div>

      <!-- Champs cachés -->
      <input type="hidden" name="id_utilisateur" value="<?= htmlspecialchars($_SESSION['id_utilisateur']); ?>">

      <?php if (!empty($_SESSION['id_arrond'])): ?>
        <input type="hidden" name="id_arrond" value="<?= htmlspecialchars($_SESSION['id_arrond']); ?>">
      <?php else: ?>
        <div class="col-md-6">
          <label class="form-label">Arrondissement</label>
          <select name="id_arrond" class="form-select" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($arrondissements as $a): ?>
              <option value="<?= htmlspecialchars($a['id_arrond']); ?>"><?= htmlspecialchars($a['nom_arrond']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endif; ?>

      <div class="col-12">
        <button type="submit" class="btn btn-danger w-100 mt-3">Enregistrer le décès</button>
      </div>
    </div>
  </form>
</div>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
