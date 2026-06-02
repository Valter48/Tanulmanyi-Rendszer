<?php
require_once 'controllers/UserController.php';
$controller = new UserController();
$hiba = $controller->regisztracioKezeles();
include 'views/header.php';
?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">Regisztráció</h3>
                </div>
                <div class="card-body">
                    <?php if($hiba): ?>
                        <div class="alert alert-danger"><?php echo $hiba; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="felhasznalonev" class="form-label">Felhasználónév</label>
                            <input type="text" class="form-control" id="felhasznalonev" name="felhasznalonev" required>
                        </div>
                        <div class="mb-3">
                            <label for="jelszo" class="form-label">Jelszó</label>
                            <input type="password" class="form-control" id="jelszo" name="jelszo" required>
                        </div>
                        <div class="mb-3">
                            <label for="nev" class="form-label">Teljes név</label>
                            <input type="text" class="form-control" id="nev" name="nev" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail cím</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="tipus" class="form-label">Típus</label>
                            <select class="form-control" id="tipus" name="tipus">
                                <option value="hallgató">Hallgató</option>
                                <option value="oktató">Oktató</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Regisztráció</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php include 'views/footer.php'; ?>