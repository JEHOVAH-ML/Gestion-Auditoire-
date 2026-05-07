<?php
function afficher_planning($planning) {
    $jours = array("Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi");
    $creneaux = array(
        array("debut" => "08:00", "fin" => "12:00"),
        array("debut" => "13:00", "fin" => "17:00")
    );

    echo "<table class='planning'>";
    echo "<tr><th>Créneau</th>";

    foreach ($jours as $j) echo "<th>$j</th>";

    echo "</tr>";

    foreach ($creneaux as $c) {
        echo "<tr>";
        echo "<td><strong>".$c["debut"]." - ".$c["fin"]."</strong></td>";

        foreach ($jours as $j) {
            echo "<td>";
            $trouve = false;

            foreach ($planning as $p) {
                if ($p["jour"] == $j && $p["debut"] == $c["debut"] && $p["fin"] == $c["fin"]) {
                    $trouve = true;

                    echo "<div class='cours-box'>";
                    echo "<span class='badge'>" . htmlspecialchars($p["id_salle"]) . "</span>";
                    echo "<strong>" . htmlspecialchars($p["code_cours"]) . "</strong>";
                    echo "<small>" . htmlspecialchars($p["id_groupe"]) . " · " . htmlspecialchars($p["mode"]) . "</small>";
                    echo "<form method='post' onsubmit=\"return confirm('Retirer cette affectation ?')\">";
                    echo "<input type='hidden' name='action' value='retirer_affectation'>";
                    echo "<input type='hidden' name='jour' value='".htmlspecialchars($p["jour"])."'>";
                    echo "<input type='hidden' name='debut' value='".htmlspecialchars($p["debut"])."'>";
                    echo "<input type='hidden' name='fin' value='".htmlspecialchars($p["fin"])."'>";
                    echo "<input type='hidden' name='id_salle' value='".htmlspecialchars($p["id_salle"])."'>";
                    echo "<input type='hidden' name='code_cours' value='".htmlspecialchars($p["code_cours"])."'>";
                    echo "<button class='mini-delete'>".svg_icon("trash")."</button>";
                    echo "</form>";
                    echo "</div>";
                }
            }

            if (!$trouve) echo "<span class='vide'>Libre</span>";

            echo "</td>";
        }

        echo "</tr>";
    }

    echo "</table>";
}

function afficher_salles($salles) {
    echo "<table><tr><th>ID</th><th>Désignation</th><th>Capacité</th><th>Action</th></tr>";

    foreach ($salles as $s) {
        echo "<tr>";
        echo "<td>".htmlspecialchars($s["id"])."</td>";
        echo "<td>".htmlspecialchars($s["designation"])."</td>";
        echo "<td>".htmlspecialchars($s["capacite"])."</td>";
        echo "<td><form method='post' onsubmit=\"return confirm('Supprimer cette salle ?')\">";
        echo "<input type='hidden' name='action' value='supprimer_salle'>";
        echo "<input type='hidden' name='id_salle' value='".htmlspecialchars($s["id"])."'>";
        echo "<button class='icon-btn'>".svg_icon("trash")."</button>";
        echo "</form></td>";
        echo "</tr>";
    }

    echo "</table>";
}

function afficher_cours($cours) {
    echo "<table><tr><th>Code</th><th>Intitulé</th><th>Volume</th><th>Type</th><th>Groupe</th><th>Action</th></tr>";

    foreach ($cours as $c) {
        echo "<tr>";
        echo "<td>".htmlspecialchars($c["id"])."</td>";
        echo "<td>".htmlspecialchars($c["intitule"])."</td>";
        echo "<td>".htmlspecialchars($c["volume"])."h</td>";
        echo "<td>".htmlspecialchars($c["type"])."</td>";
        echo "<td>".htmlspecialchars($c["groupe"])."</td>";
        echo "<td><form method='post' onsubmit=\"return confirm('Supprimer ce cours ?')\">";
        echo "<input type='hidden' name='action' value='supprimer_cours'>";
        echo "<input type='hidden' name='id_cours' value='".htmlspecialchars($c["id"])."'>";
        echo "<button class='icon-btn'>".svg_icon("trash")."</button>";
        echo "</form></td>";
        echo "</tr>";
    }

    echo "</table>";
}
?>
