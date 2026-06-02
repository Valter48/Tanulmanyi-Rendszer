<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'views/header.php';

require_once 'controllers/UserController.php';
$controller = new UserController();

// Kurzusok lekérdezése az adatbázisból
$query = "SELECT * FROM kurzusok ORDER BY cim ASC";
$stmt = $controller->prepare($query);
$stmt->execute();
$kurzusok = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

    <div class="container">
        <h2 class="mb-4">Kurzuslista</h2>

        <div class="row">
            <?php foreach($kurzusok as $kurzus): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($kurzus['cim']); ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted">Kód: <?php echo htmlspecialchars($kurzus['kod']); ?></h6>
                            <p class="card-text">
                                Férőhely: <?php echo htmlspecialchars($kurzus['ferohely']); ?><br>
                                Jelleg: <?php echo htmlspecialchars($kurzus['jelleg']); ?><br>
                                Heti óraszám: <?php echo htmlspecialchars($kurzus['heti_oraszam']); ?>
                            </p>
                            <a href="course_details.php?id=<?php echo $kurzus['kurzus_id']; ?>" class="btn btn-primary">Részletek</a>
                            <?php if($_SESSION['tipus'] == 'hallgató'): ?>
                                <a href="course_register.php?id=<?php echo $kurzus['kurzus_id']; ?>" class="btn btn-success">Jelentkezés</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php include 'views/footer.php'; ?>