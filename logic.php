<?php
function id_existe($liste, $id) {
    foreach ($liste as $item) {
        if (isset($item["id"]) && strtoupper($item["id"]) == strtoupper($id)) {
            return true;
        }
    }
    return false;
}

function generer_creneaux() {
    $jours = array("Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi");
    $heures = array(
        array("debut" => "08:00", "fin" => "12:00"),
        array("debut" => "13:00", "fin" => "17:00")
    );

    $creneaux = array();

    foreach ($jours as $jour) {
        foreach ($heures as $heure) {
            $creneaux[] = array(
                "jour" => $jour,
                "debut" => $heure["debut"],
                "fin" => $heure["fin"]
            );
        }
    }

    return $creneaux;
}

function trouver_cours($cours, $id) {
    foreach ($cours as $c) {
        if ($c["id"] == $id) return $c;
    }
    return null;
}

function trouver_effectif_groupe($groupe, $promotions, $options) {
    foreach ($promotions as $p) {
        if ($p["id"] == $groupe) return intval($p["effectif"]);
    }

    foreach ($options as $o) {
        if ($o["id"] == $groupe) return intval($o["effectif"]);
    }

    return 0;
}

function salle_disponible($planning, $salle, $jour, $debut, $fin) {
    foreach ($planning as $p) {
        if ($p["id_salle"] == $salle && $p["jour"] == $jour && $p["debut"] == $debut && $p["fin"] == $fin) {
            return false;
        }
    }
    return true;
}

function groupe_disponible($planning, $groupe, $jour, $debut, $fin) {
    foreach ($planning as $p) {
        if ($p["id_groupe"] == $groupe && $p["jour"] == $jour && $p["debut"] == $debut && $p["fin"] == $fin) {
            return false;
        }
    }
    return true;
}

function capacite_suffisante($salles, $id_salle, $effectif) {
    foreach ($salles as $s) {
        if ($s["id"] == $id_salle) {
            return $effectif <= intval($s["capacite"]);
        }
    }
    return false;
}

function ajouter_affectation($planning, $salles, $promotions, $options, $cours, $id_cours, $id_salle, $jour, $debut, $fin, $mode) {
    $cour = trouver_cours($cours, $id_cours);

    if ($cour == null) {
        return array("ok" => false, "message" => "Cours introuvable.");
    }

    $groupe = $cour["groupe"];
    $effectif = trouver_effectif_groupe($groupe, $promotions, $options);

    if (!salle_disponible($planning, $id_salle, $jour, $debut, $fin)) {
        return array("ok" => false, "message" => "La salle est déjà occupée sur ce créneau.");
    }

    if (!groupe_disponible($planning, $groupe, $jour, $debut, $fin)) {
        return array("ok" => false, "message" => "Ce groupe a déjà un cours sur ce créneau.");
    }

    if (!capacite_suffisante($salles, $id_salle, $effectif)) {
        return array("ok" => false, "message" => "La capacité de la salle est insuffisante.");
    }

    $planning[] = array(
        "jour" => $jour,
        "debut" => $debut,
        "fin" => $fin,
        "id_salle" => $id_salle,
        "code_cours" => $cour["id"],
        "intitule_cours" => $cour["intitule"],
        "id_groupe" => $groupe,
        "effectif" => $effectif,
        "mode" => $mode
    );

    return array("ok" => true, "planning" => $planning, "message" => "Affectation enregistrée avec succès.");
}

function generer_planning_auto($salles, $promotions, $options, $cours) {
    $planning = array();
    $creneaux = generer_creneaux();
    $non_affectes = array();

    foreach ($cours as $c) {
        $fait = false;

        foreach ($creneaux as $creneau) {
            foreach ($salles as $salle) {
                $res = ajouter_affectation(
                    $planning,
                    $salles,
                    $promotions,
                    $options,
                    $cours,
                    $c["id"],
                    $salle["id"],
                    $creneau["jour"],
                    $creneau["debut"],
                    $creneau["fin"],
                    "auto"
                );

                if ($res["ok"]) {
                    $planning = $res["planning"];
                    $fait = true;
                    break 2;
                }
            }
        }

        if (!$fait) {
            $non_affectes[] = $c["id"] . " - " . $c["intitule"];
        }
    }

    return array("planning" => $planning, "non_affectes" => $non_affectes);
}

function detecter_conflits($planning) {
    $conflits = array();

    for ($i = 0; $i < count($planning); $i++) {
        for ($j = $i + 1; $j < count($planning); $j++) {
            $a = $planning[$i];
            $b = $planning[$j];

            $meme = ($a["jour"] == $b["jour"] && $a["debut"] == $b["debut"] && $a["fin"] == $b["fin"]);

            if ($meme && $a["id_salle"] == $b["id_salle"]) {
                $conflits[] = "Conflit de salle : " . $a["id_salle"] . " le " . $a["jour"];
            }

            if ($meme && $a["id_groupe"] == $b["id_groupe"]) {
                $conflits[] = "Conflit de groupe : " . $a["id_groupe"] . " le " . $a["jour"];
            }
        }
    }

    return $conflits;
}

function rapport_occupation($planning, $salles) {
    $total = count(generer_creneaux());
    $lignes = array();

    foreach ($salles as $s) {
        $occ = 0;

        foreach ($planning as $p) {
            if ($p["id_salle"] == $s["id"]) $occ++;
        }

        $libres = $total - $occ;
        $taux = $total > 0 ? round(($occ / $total) * 100, 2) : 0;

        $lignes[] = $s["id"] . " | Occupés : " . $occ . " | Libres : " . $libres . " | Taux : " . $taux . "%";
    }

    return implode(PHP_EOL, $lignes);
}
?>
