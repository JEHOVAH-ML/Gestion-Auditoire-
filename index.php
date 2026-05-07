<?php
/* AUTHENTIFICATION SGA */
session_start();
if (!isset($_SESSION["connecte"]) || $_SESSION["connecte"] !== true) {
    header("Location: login.php");
    exit();
}
require_once "functions/lecture.php";
require_once "functions/icons.php";
require_once "functions/logic.php";
require_once "functions/affichage.php";

$path_salles = "data/salles.json";
$path_promotions = "data/promotions.json";
$path_options = "data/options.json";
$path_cours = "data/cours.json";
$path_planning = "data/planning.json";
$path_rapport = "data/rapport_occupation.txt";

$salles = charger_json($path_salles);
$promotions = charger_json($path_promotions);
$options = charger_json($path_options);
$cours = charger_json($path_cours);
$planning = charger_json($path_planning);

$message = "";
$type_message = "";
$non_affectes = array();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"];

    if ($action == "ajouter_salle") {
        $id = strtoupper(trim($_POST["id_salle"]));
        $designation = trim($_POST["designation"]);
        $capacite = intval($_POST["capacite"]);

        if ($id == "" || $designation == "" || $capacite <= 0) {
            $message = "Veuillez remplir correctement les champs de la salle.";
            $type_message = "erreur";
        } elseif (id_existe($salles, $id)) {
            $message = "Cette salle existe déjà.";
            $type_message = "erreur";
        } else {
            $salles[] = array("id" => $id, "designation" => $designation, "capacite" => $capacite);
            sauvegarder_json($path_salles, $salles);
            $message = "Salle ajoutée avec succès.";
            $type_message = "succes";
        }
    }

    if ($action == "ajouter_cours") {
        $id = strtoupper(trim($_POST["id_cours"]));
        $intitule = trim($_POST["intitule"]);
        $volume = intval($_POST["volume"]);
        $type = $_POST["type"];
        $groupe = $_POST["groupe"];

        if ($id == "" || $intitule == "" || $volume <= 0) {
            $message = "Veuillez remplir correctement les champs du cours.";
            $type_message = "erreur";
        } elseif (id_existe($cours, $id)) {
            $message = "Ce cours existe déjà.";
            $type_message = "erreur";
        } else {
            $cours[] = array("id" => $id, "intitule" => $intitule, "volume" => $volume, "type" => $type, "groupe" => $groupe);
            sauvegarder_json($path_cours, $cours);
            $message = "Cours ajouté avec succès.";
            $type_message = "succes";
        }
    }

    if ($action == "affecter") {
        $res = ajouter_affectation(
            $planning,
            $salles,
            $promotions,
            $options,
            $cours,
            $_POST["id_cours"],
            $_POST["id_salle"],
            $_POST["jour"],
            $_POST["debut"],
            $_POST["fin"],
            "manuel"
        );

        if ($res["ok"]) {
            $planning = $res["planning"];
            sauvegarder_json($path_planning, $planning);
            file_put_contents($path_rapport, rapport_occupation($planning, $salles));
            $message = $res["message"];
            $type_message = "succes";
        } else {
            $message = $res["message"];
            $type_message = "erreur";
        }
    }

    if ($action == "generer_auto") {
        $res = generer_planning_auto($salles, $promotions, $options, $cours);
        $planning = $res["planning"];
        $non_affectes = $res["non_affectes"];

        sauvegarder_json($path_planning, $planning);
        file_put_contents($path_rapport, rapport_occupation($planning, $salles));
        $message = "Planning automatique généré.";
        $type_message = "succes";
    }

    if ($action == "vider_planning") {
        $planning = array();
        sauvegarder_json($path_planning, $planning);
        file_put_contents($path_rapport, "");
        $message = "Planning vidé.";
        $type_message = "succes";
    }

    if ($action == "supprimer_salle") {
        $id = $_POST["id_salle"];

        $salles = array_values(array_filter($salles, function($s) use ($id) {
            return $s["id"] != $id;
        }));

        $planning = array_values(array_filter($planning, function($p) use ($id) {
            return $p["id_salle"] != $id;
        }));

        sauvegarder_json($path_salles, $salles);
        sauvegarder_json($path_planning, $planning);

        $message = "Salle supprimée avec ses affectations.";
        $type_message = "succes";
    }

    if ($action == "supprimer_cours") {
        $id = $_POST["id_cours"];

        $cours = array_values(array_filter($cours, function($c) use ($id) {
            return $c["id"] != $id;
        }));

        $planning = array_values(array_filter($planning, function($p) use ($id) {
            return $p["code_cours"] != $id;
        }));

        sauvegarder_json($path_cours, $cours);
        sauvegarder_json($path_planning, $planning);

        $message = "Cours supprimé avec ses affectations.";
        $type_message = "succes";
    }

    if ($action == "retirer_affectation") {
        $jour = $_POST["jour"];
        $debut = $_POST["debut"];
        $fin = $_POST["fin"];
        $id_salle = $_POST["id_salle"];
        $code_cours = $_POST["code_cours"];

        $planning = array_values(array_filter($planning, function($p) use ($jour, $debut, $fin, $id_salle, $code_cours) {
            return !(
                $p["jour"] == $jour &&
                $p["debut"] == $debut &&
                $p["fin"] == $fin &&
                $p["id_salle"] == $id_salle &&
                $p["code_cours"] == $code_cours
            );
        }));

        sauvegarder_json($path_planning, $planning);
        file_put_contents($path_rapport, rapport_occupation($planning, $salles));

        $message = "Affectation retirée.";
        $type_message = "succes";
    }
}

$conflits = detecter_conflits($planning);
$total_possible = max(1, count($salles) * count(generer_creneaux()));
$taux = round((count($planning) / $total_possible) * 100, 1);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SGA - Gestion des Auditoires</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="hero" id="accueil">
    <div class="hero-content">
        <h1>Système de Gestion des Auditoires</h1>
        <p>Planification intelligente des salles, cours et horaires</p>

        <nav class="navbar">
            <a href="#accueil"><?php echo svg_icon("home"); ?> Accueil</a>
            <a href="#salles"><?php echo svg_icon("room"); ?> Salles</a>
            <a href="#cours"><?php echo svg_icon("book"); ?> Cours</a>
            <a href="#planning"><?php echo svg_icon("calendar"); ?> Planning</a>
            <a href="#rapports"><?php echo svg_icon("chart"); ?> Rapports</a>
            <a href="logout.php" class="logout-link">↪ Déconnexion</a>
        </nav>
    </div>
</header>

<main class="container">

    <?php if ($message != "") { ?>
        <div class="message <?php echo $type_message; ?>">
            <?php echo svg_icon($type_message == "succes" ? "check" : "trash"); ?>
            <span><?php echo htmlspecialchars($message); ?></span>
        </div>
    <?php } ?>

    <section class="stats">
        <div class="stat-card blue">
            <div class="stat-icon"><?php echo svg_icon("room"); ?></div>
            <span>Salles enregistrées</span>
            <strong><?php echo count($salles); ?></strong>
        </div>

        <div class="stat-card green">
            <div class="stat-icon"><?php echo svg_icon("book"); ?></div>
            <span>Cours enregistrés</span>
            <strong><?php echo count($cours); ?></strong>
        </div>

        <div class="stat-card purple">
            <div class="stat-icon"><?php echo svg_icon("calendar"); ?></div>
            <span>Créneaux occupés</span>
            <strong><?php echo count($planning); ?></strong>
        </div>

        <div class="stat-card gold">
            <div class="stat-icon"><?php echo svg_icon("chart"); ?></div>
            <span>Taux d'occupation</span>
            <strong><?php echo $taux; ?>%</strong>
        </div>
    </section>

    <section class="quick-actions">
        <h2>Accès rapide</h2>
        <div class="actions">
            <form method="post">
                <input type="hidden" name="action" value="generer_auto">
                <button class="btn-primary"><?php echo svg_icon("calendar"); ?> Générer automatiquement</button>
            </form>

            <form method="post">
                <input type="hidden" name="action" value="vider_planning">
                <button class="btn-danger"><?php echo svg_icon("trash"); ?> Vider le planning</button>
            </form>
        </div>
        <p class="hint">Le mode manuel permet de choisir le cours, la salle, le jour et le créneau. Le système vérifie automatiquement les conflits et la capacité.</p>
    </section>

    <div class="grid">
        <section class="card" id="salles">
            <h2><?php echo svg_icon("room"); ?> Ajouter une salle</h2>
            <form method="post">
                <input type="hidden" name="action" value="ajouter_salle">

                <label>Identifiant de la salle</label>
                <input type="text" name="id_salle" placeholder="Ex : AUD-L5" required>

                <label>Désignation</label>
                <input type="text" name="designation" placeholder="Ex : Auditoire Licence 5" required>

                <label>Capacité</label>
                <input type="number" name="capacite" min="1" placeholder="Ex : 120" required>

                <button><?php echo svg_icon("plus"); ?> Ajouter la salle</button>
            </form>
        </section>

        <section class="card" id="cours">
            <h2><?php echo svg_icon("book"); ?> Ajouter un cours</h2>
            <form method="post">
                <input type="hidden" name="action" value="ajouter_cours">

                <label>Code du cours</label>
                <input type="text" name="id_cours" placeholder="Ex : PHP-L2" required>

                <label>Intitulé du cours</label>
                <input type="text" name="intitule" placeholder="Ex : Programmation PHP" required>

                <label>Volume horaire</label>
                <input type="number" name="volume" min="1" value="4" required>

                <label>Type</label>
                <select name="type">
                    <option value="tronc">Tronc commun</option>
                    <option value="option">Option</option>
                </select>

                <label>Groupe concerné</label>
                <select name="groupe">
                    <?php foreach ($promotions as $p) { ?>
                        <option value="<?php echo htmlspecialchars($p["id"]); ?>">
                            <?php echo htmlspecialchars($p["id"] . " - " . $p["libelle"]); ?>
                        </option>
                    <?php } ?>

                    <?php foreach ($options as $o) { ?>
                        <option value="<?php echo htmlspecialchars($o["id"]); ?>">
                            <?php echo htmlspecialchars($o["id"] . " - " . $o["libelle"]); ?>
                        </option>
                    <?php } ?>
                </select>

                <button><?php echo svg_icon("plus"); ?> Ajouter le cours</button>
            </form>
        </section>
    </div>

    <section class="card large">
        <h2><?php echo svg_icon("edit"); ?> Affecter manuellement un cours</h2>
        <form method="post" class="manual-form">
            <input type="hidden" name="action" value="affecter">

            <div>
                <label>Cours</label>
                <select name="id_cours">
                    <?php foreach ($cours as $c) { ?>
                        <option value="<?php echo htmlspecialchars($c["id"]); ?>">
                            <?php echo htmlspecialchars($c["id"] . " - " . $c["intitule"]); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <label>Salle</label>
                <select name="id_salle">
                    <?php foreach ($salles as $s) { ?>
                        <option value="<?php echo htmlspecialchars($s["id"]); ?>">
                            <?php echo htmlspecialchars($s["id"] . " - " . $s["capacite"] . " places"); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <label>Jour</label>
                <select name="jour">
                    <option>Lundi</option>
                    <option>Mardi</option>
                    <option>Mercredi</option>
                    <option>Jeudi</option>
                    <option>Vendredi</option>
                </select>
            </div>

            <div>
                <label>Début</label>
                <select name="debut">
                    <option value="08:00">08:00</option>
                    <option value="13:00">13:00</option>
                </select>
            </div>

            <div>
                <label>Fin</label>
                <select name="fin">
                    <option value="12:00">12:00</option>
                    <option value="17:00">17:00</option>
                </select>
            </div>

            <div>
                <button><?php echo svg_icon("check"); ?> Enregistrer</button>
            </div>
        </form>
    </section>

    <section class="card large" id="planning">
        <h2><?php echo svg_icon("calendar"); ?> Planning hebdomadaire</h2>
        <?php afficher_planning($planning); ?>
    </section>

    <section class="card large" id="rapports">
        <h2><?php echo svg_icon("chart"); ?> Contrôle et rapports</h2>

        <?php if (empty($conflits)) { ?>
            <p class="succes-text">Aucun conflit détecté.</p>
        <?php } else { ?>
            <ul class="erreur-text">
                <?php foreach ($conflits as $conflit) { ?>
                    <li><?php echo htmlspecialchars($conflit); ?></li>
                <?php } ?>
            </ul>
        <?php } ?>

        <?php if (!empty($non_affectes)) { ?>
            <h3>Cours non affectés</h3>
            <ul class="erreur-text">
                <?php foreach ($non_affectes as $na) { ?>
                    <li><?php echo htmlspecialchars($na); ?></li>
                <?php } ?>
            </ul>
        <?php } ?>

        <p class="note">Le rapport d'occupation est généré dans : <strong>data/rapport_occupation.txt</strong></p>
    </section>

    <div class="grid">
        <section class="card">
            <h2><?php echo svg_icon("room"); ?> Liste des salles</h2>
            <?php afficher_salles($salles); ?>
        </section>

        <section class="card">
            <h2><?php echo svg_icon("book"); ?> Liste des cours</h2>
            <?php afficher_cours($cours); ?>
        </section>
    </div>

</main>

<footer class="footer">
    <p>UPC - Projet académique © 2026 | Tous droits réservés</p>
</footer>

<script src="script.js"></script>
</body>
</html>
