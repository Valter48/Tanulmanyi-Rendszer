<?php
session_start();
require_once "../includes/db_connect.php";

if (!isset($_SESSION["user_id"])) {
    header("location: login.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();

// 1. Lekérdezés: Kurzusok és jelentkezett hallgatók száma szemeszterenként
function getKurzusStatisztika($db) {
    $lekerdezes = "
        SELECT k.szemeszter, k.kod, k.cim, COUNT(DISTINCT vj.hallgato_id) AS jelentkezett_hallgatok
        FROM kurzusok k
        LEFT JOIN vizsgak v ON k.kurzus_id = v.kurzus_id
        LEFT JOIN vizsga_jelentkezesek vj ON v.vizsga_id = vj.vizsga_id
        GROUP BY k.szemeszter, k.kod, k.cim
        HAVING COUNT(DISTINCT vj.hallgato_id) > 0
        ORDER BY k.szemeszter DESC, jelentkezett_hallgatok DESC";

    $stmt = $db->prepare($lekerdezes);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 2. Lekérdezés: Oktatók terhelése
function getOktatoTerheles($db) {
    $lekerdezes = "
        SELECT f.felhasznalonev, f.nev,
               COUNT(DISTINCT ko.kurzus_id) AS oktatott_kurzusok,
               COUNT(DISTINCT v.vizsga_id) AS meghirdetett_vizsgak
        FROM felhasznalok f
        JOIN oktatok o ON f.felhasznalo_id = o.oktato_id
        LEFT JOIN kurzus_oktatok ko ON o.oktato_id = ko.oktato_id
        LEFT JOIN vizsgak v ON ko.kurzus_id = v.kurzus_id
        GROUP BY f.felhasznalonev, f.nev
        HAVING oktatott_kurzusok > 0 OR meghirdetett_vizsgak > 0
        ORDER BY oktatott_kurzusok DESC, meghirdetett_vizsgak DESC";

    $stmt = $db->prepare($lekerdezes);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 3. Lekérdezés: Szabad termek keresése adott időpontban (allekérdezéssel)
function getSzabadTermek($db, $idopont) {
    $lekerdezes = "
        SELECT t.*
        FROM termek t
        WHERE t.terem_id NOT IN (
            SELECT DISTINCT v.terem_id
            FROM vizsgak v
            WHERE v.idopont = :idopont
            UNION
            SELECT DISTINCT kt.terem_id
            FROM kurzus_termek kt
            JOIN kurzusok k ON kt.kurzus_id = k.kurzus_id
            WHERE k.szemeszter = (
                SELECT szemeszter
                FROM kurzusok
                WHERE szemeszter <= :idopont
                ORDER BY szemeszter DESC
                LIMIT 1
            )
        )
        ORDER BY t.ferohely DESC";

    $stmt = $db->prepare($lekerdezes);
    $stmt->bindParam(":idopont", $idopont);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$kurzusStatisztikak = getKurzusStatisztika($db);
$oktatoTerheles = getOktatoTerheles($db);
$szabadTermek = getSzabadTermek($db, date('Y-m-d H:i:s')); // Jelenlegi időpont

include 'header.php';
?>

<div class="container mt-5">
    <h2>Statisztikai Jelentések</h2>

    <!-- Kurzus statisztikák -->
    <div class="card mb-4">
        <div class="card-header">Kurzus Statisztikák</div>
        <div class="card-body">
            <table class="table">
                <thead>
                <tr>
                    <th>Szemeszter</th>
                    <th>Kurzus kód</th>
                    <th>Kurzus név</th>
                    <th>Jelentkezett hallgatók</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($kurzusStatisztikak as $stat): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($stat['szemeszter']); ?></td>
                        <td><?php echo htmlspecialchars($stat['kod']); ?></td>
                        <td><?php echo htmlspecialchars($stat['cim']); ?></td>
                        <td><?php echo htmlspecialchars($stat['jelentkezett_hallgatok']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Oktatók terhelése -->
    <div class="card mb-4">
        <div class="card-header">Oktatók Terhelése</div>
        <div class="card-body">
            <table class="table">
                <thead>
                <tr>
                    <th>Felhasználónév</th>
                    <th>Név</th>
                    <th>Oktatott kurzusok</th>
                    <th>Meghirdetett vizsgák</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($oktatoTerheles as $terheles): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($terheles['felhasznalonev']); ?></td>
                        <td><?php echo htmlspecialchars($terheles['nev']); ?></td>
                        <td><?php echo htmlspecialchars($terheles['oktatott_kurzusok']); ?></td>
                        <td><?php echo htmlspecialchars($terheles['meghirdetett_vizsgak']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Szabad termek -->
    <div class="card">
        <div class="card-header">Szabad Termek (Jelenlegi időpontban)</div>
        <div class="card-body">
            <table class="table">
                <thead>
                <tr>
                    <th>Terem neve</th>
                    <th>Emelet</th>
                    <th>Ajtó</th>
                    <th>Férőhely</th>
                    <th>Jelleg</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($szabadTermek as $terem): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($terem['nev']); ?></td>
                        <td><?php echo htmlspecialchars($terem['emelet']); ?></td>
                        <td><?php echo htmlspecialchars($terem['ajto']); ?></td>
                        <td><?php echo htmlspecialchars($terem['ferohely']); ?></td>
                        <td><?php echo htmlspecialchars($terem['jelleg']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

