<?php
session_start();
include_once __DIR__ . '/../common/header.php';
?>

<?php if (!empty($_SESSION['global_error'])): ?>
  <div class="alert alert-danger text-center">
    <?= htmlspecialchars($_SESSION['global_error']); unset($_SESSION['global_error']); ?>
  </div>
<?php endif; ?>

<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card shadow-lg p-4" style="max-width: 420px; width: 100%; border-radius: 12px;">
    <h3 class="text-center mb-4 text-primary">🔑 Connexion</h3>

    <form action="treatment.php" method="POST" autocomplete="off">
      <!-- Email -->
      <div class="mb-3">
        <label for="email" class="form-label fw-bold">Adresse Email</label>
        <input
          type="email"
          name="email"
          id="email"
          class="form-control form-control-lg"
          placeholder="exemple@mail.com"
          required>
      </div>

      <!-- Password -->
      <div class="mb-3">
  <label for="password" class="form-label fw-bold">Mot de passe</label>
  <div class="input-group">
    <input type="password" name="password" id="password" class="form-control form-control-lg" placeholder="••••••••" required>
    <button type="button" class="btn btn-outline-secondary" id="togglePassword">
      👁
    </button>
  </div>
</div>


      <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg">Se connecter</button>
      </div>
    </form>
  </div>
</div>

<script>
  const togglePassword = document.getElementById('togglePassword');
  if (togglePassword) {
    togglePassword.addEventListener('click', () => {
      const pwd = document.getElementById('password');
      if (!pwd) return;
      const type = pwd.getAttribute('type') === 'password' ? 'text' : 'password';
      pwd.setAttribute('type', type);
      togglePassword.textContent = type === 'password' ? '👁' : '🙈';
    });
  }
</script>

<?php include_once __DIR__ . '/../common/footer.php'; ?>
