<?php
session_start();
require_once 'controllers/UserController.php';
$controller = new UserController();

// Ellenőrizzük, hogy a felhasználó be van-e jelentkezve
$bejelentkezett = isset($_SESSION['user_id']);

// Fejléc betöltése
include 'views/header.php';
?>

    <div class="container mt-4">
        <div class="jumbotron">
            <h1 class="display-4">Üdvözöljük a Tanulmányi Rendszerben!</h1>
            <p class="lead">Ez a rendszer segít a kurzusok és vizsgák kezelésében hallgatók és oktatók számára egyaránt.</p>
            <?php if (!$bejelentkezett): ?>
                <hr class="my-4">
                <p>A rendszer használatához kérjük, jelentkezzen be vagy regisztráljon!</p>
                <a class="btn btn-primary btn-lg" href="views/login.php" role="button">Bejelentkezés</a>
                <a class="btn btn-secondary btn-lg" href="views/register.php" role="button">Regisztráció</a>
            <?php endif; ?>
        </div>

        <?php if ($bejelentkezett): ?>
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Kurzusaim</h5>
                            <p class="card-text">Tekintse meg felvett kurzusait és jelentkezzen új kurzusokra.</p>
                            <a href="views/course_list.php" class="btn btn-primary">Kurzusok megtekintése</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Vizsgáim</h5>
                            <p class="card-text">Kezelje vizsgajelentkezéseit és tekintse meg eredményeit.</p>
                            <a href="views/exams.php" class="btn btn-primary">Vizsgák kezelése</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Profil</h5>
                            <p class="card-text">Módosítsa személyes adatait és beállításait.</p>
                            <a href="views/profile.php" class="btn btn-primary">Profil megtekintése</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Hallgatóknak</h5>
                            <p class="card-text">Könnyedén kezelheti kurzusait, vizsgáit és tanulmányi előmenetelét.</p>
                            <ul>
                                <li>Kurzusok felvétele és leadása</li>
                                <li>Vizsgajelentkezés és eredmények megtekintése</li>
                                <li>Tanulmányi átlag és kreditek nyomon követése</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Oktatóknak</h5>
                            <p class="card-text">Hatékonyan kezelheti kurzusait és a hallgatók teljesítményét.</p>
                            <ul>
                                <li>Kurzusok létrehozása és kezelése</li>
                                <li>Vizsgák kiírása és jegybeírás</li>
                                <li>Hallgatói statisztikák és jelentések generálása</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

<?php
// Lábléc betöltése
include 'views/footer.php';
?>