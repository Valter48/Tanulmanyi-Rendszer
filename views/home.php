<?php
session_start();
include 'views/header.php';
?>

    <div class="jumbotron">
        <h1 class="display-4">Üdvözöljük a Tanulmányi Rendszerben!</h1>
        <p class="lead">Ez a rendszer segít a kurzusok és vizsgák kezelésében.</p>
        <?php if(!isset($_SESSION['user_id'])): ?>
            <hr class="my-4">
            <p>A rendszer használatához kérjük, jelentkezzen be vagy regisztráljon!</p>
            <a class="btn btn-primary btn-lg" href="login.php" role="button">Bejelentkezés</a>
            <a class="btn btn-secondary btn-lg" href="register.php" role="button">Regisztráció</a>
        <?php endif; ?>
    </div>

<?php if(isset($_SESSION['user_id'])): ?>
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Kurzusaim</h5>
                    <p class="card-text">Tekintse meg felvett kurzusait és jelentkezzen új kurzusokra.</p>
                    <a href="course_list.php" class="btn btn-primary">Kurzusok megtekintése</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Vizsgáim</h5>
                    <p class="card-text">Kezelje vizsgajelentkezéseit és tekintse meg eredményeit.</p>
                    <a href="exams.php" class="btn btn-primary">Vizsgák kezelése</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Profil</h5>
                    <p class="card-text">Módosítsa személyes adatait és beállításait.</p>
                    <a href="profile.php" class="btn btn-primary">Profil megtekintése</a>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include 'views/footer.php'; ?>