<?php
require_once '../controllers/UserController.php';
$controller = new UserController();
$hiba = $controller->bejelentkezesKezeles();
include 'header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">Bejelentkezés</h3>
                </div>
                <div class="card-body">
                    <?php if($hiba): ?>
                        <div class="alert alert-danger"><?php echo $hiba; ?></div>
                    <?php endif; ?>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <div class="mb-3">
                            <label for="felhasznalonev" class="form-label">Felhasználónév</label>
                            <input type="text" class="form-control" id="felhasznalonev" name="felhasznalonev" required>
                        </div>
                        <div class="mb-3">
                            <label for="jelszo" class="form-label">Jelszó</label>
                            <input type="password" class="form-control" id="jelszo" name="jelszo" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Bejelentkezés</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

