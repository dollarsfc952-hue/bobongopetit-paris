<?php
session_start();
include 'login.php'; // Assure-toi que $bdd est défini ici (PDO)

// Récupération des employés
try {
  $stmt = $bdd->query("SELECT id, nom, prenom, mat FROM users ORDER BY nom");
  $employes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
  die("Erreur BD: " . $e->getMessage());
}

// Notifications forum (matricule de la session)
$matSession = $_SESSION['mat'] ?? null;
$unreadCount = 0;
if ($matSession) {
  try {
    $unreadStmt = $bdd->prepare("SELECT COUNT(*) FROM forum WHERE mat != ? AND is_read = 0");
    $unreadStmt->execute([$matSession]);
    $unreadCount = (int) $unreadStmt->fetchColumn();
  } catch (Exception $e) {
    // ne pas bloquer l'affichage si erreur de notif
    $unreadCount = 0;
  }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Calcul des heures</title>
  <link rel="icon" type="image/png" href="logo.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
        body {
            background: #f8f9fa;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        #wrapper {
            display: flex;
            min-height: 100vh;
        }

       

        #sidebar-wrapper .list-group-item {
            border: none;
            color: #fff;
        }

        #sidebar-wrapper .list-group-item:hover {
            background: #343a40;
        }

        #sidebar-wrapper.active {
            margin-left: -250px;
        }

        #page-content-wrapper {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        .content-wrapper {
            flex-grow: 1;
            padding: 30px 15px;
        }

        table th,
        table td {
            vertical-align: middle !important;
        }

        #sidebar-wrapper {
            min-width: 250px;
            max-width: 250px;
            background: #212529;
            color: #fff;
            height: 100vh;
            position: fixed;
            z-index: 1000;
            overflow-y: auto;
            transition: all 0.3s ease;
        }

        #sidebar-wrapper .sidebar-heading {
            font-size: 1.2rem;
            padding: 1rem;
        }

        #menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1050;
        }

        @media (max-width: 991px) {
            #sidebar-wrapper {
                margin-left: -250px;
            }

            #sidebar-wrapper.active {
                margin-left: 0;
            }

            #page-content-wrapper {
                margin-left: 0;
                padding-top: 70px;
            }

            #menu-toggle {
                display: block;
            }

            .btn-default {
                margin-left: 70%;
                border: 1px solid #111;
            }
        }

        @media (max-width: 576px) {
            .table-responsive {
                overflow-x: auto;
            }

            .btn-default {
                margin-left: 70%;
                border: 1px solid #111;
            }
        }
        /* Ajout pour badge notification */
        .notification-badge {
            position: absolute;
            top: 5px;
            right: 15px;
            background: red;
            color: white;
            font-size: 12px;
            padding: 3px 7px;
            border-radius: 50%;
        }
    </style>
</head>

<body>
  <div id="wrapper">
    <div class="bg-dark border-end" id="sidebar-wrapper">
      <div class="sidebar-heading">Mon Tableau de Bord</div>
      <div class="list-group list-group-flush">
        <a href="dashboard.php" class="list-group-item list-group-item-action bg-dark text-white"><i
            class="fa fa-home"></i> Dashboard</a>
        <a href="employe.php" class="list-group-item list-group-item-action bg-dark text-white"><i
            class="fas fa-users me-2"></i> Employés</a>
        <a href="calcul.php" class="list-group-item list-group-item-action bg-primary text-white active"><i
            class="fas fa-business-time"></i> Calcul des heures</a>
        <a href="forum.php" class="list-group-item list-group-item-action bg-dark text-white position-relative">
          <i class="fas fa-bell"></i> Forum
          <?php if ($unreadCount > 0): ?>
            <span class="notification-badge"><?= htmlspecialchars($unreadCount) ?></span>
          <?php endif; ?>
        </a>
        <a href="conge.php" class="list-group-item list-group-item-action bg-dark text-white"><i
            class="fas fa-file-alt"></i> Congés</a>
        <a href="planning_admi.php" class="list-group-item list-group-item-action bg-dark text-white"><i
            class="fas fa-calendar-week"></i> Plannings Employes</a>
        <a href="histori.php" class="list-group-item list-group-item-action bg-dark text-white"><i
            class="fa fa-history"></i> Historique</a>
        <a href="deconnexion.php" class="list-group-item list-group-item-action bg-dark text-white"><i
            class="fas fa-sign-out-alt me-2"></i> Déconnexion</a>
      </div>
    </div>

    <div id="page-content-wrapper" class="w-100">
      <div class="container my-5">
        <h1 class="fw-bold text-primary mt-3 text-center"><i class="fas fa-business-time"></i> Calcul des heures</h1>
        <p class="text-muted text-center">Calcul des heures travaillées d'un employé</p>

        <div class="card p-4 mb-4 shadow-sm">
          <form method="POST" action="">
            <div class="mb-3">
              <label for="employe" class="form-label">Choisir un employé :</label>
              <select name="employe_id" id="employe" class="form-select" required>
                <option value="">-- Sélectionner --</option>
                <?php foreach ($employes as $emp): ?>
                  <option value="<?= (int) $emp['id'] ?>">
                    <?= htmlspecialchars($emp['nom'] . ' ' . $emp['prenom'] . ' (Mat : ' . $emp['mat'] . ')') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="mois" class="form-label">Mois :</label>
                <select name="mois" id="mois" class="form-select" required>
                  <?php
                  for ($m = 1; $m <= 12; $m++) {
                    $selected = ($m == date('m')) ? 'selected' : '';
                    echo "<option value='{$m}' {$selected}>" . date('F', mktime(0, 0, 0, $m, 10)) . "</option>";
                  }
                  ?>
                </select>
              </div>

              <div class="col-md-6 mb-3">
                <label for="annee" class="form-label">Année :</label>
                <select name="annee" id="annee" class="form-select" required>
                  <?php
                  $annee_actuelle = date('Y');
                  for ($a = $annee_actuelle - 2; $a <= $annee_actuelle + 1; $a++) {
                    $selected = ($a == $annee_actuelle) ? 'selected' : '';
                    echo "<option value='{$a}' {$selected}>{$a}</option>";
                  }
                  ?>
                </select>
              </div>
            </div>

            <button type="submit" class="btn btn-primary">Calculer</button>
          </form>
        </div>

        <?php
        // TRAITEMENT DU FORMULAIRE : seulement ici
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          // validation minimale et nettoyage
          $employe_id = isset($_POST['employe_id']) ? (int) $_POST['employe_id'] : 0;
          $mois = isset($_POST['mois']) ? (int) $_POST['mois'] : 0;
          $annee = isset($_POST['annee']) ? (int) $_POST['annee'] : 0;

          if ($employe_id <= 0 || $mois < 1 || $mois > 12 || $annee < 2000) {
            echo '<div class="alert alert-danger">Données invalides. Vérifie le formulaire.</div>';
          } else {
            // Récupérer l'employé
            $stmt = $bdd->prepare("SELECT mat, nom, prenom FROM users WHERE id = ?");
            $stmt->execute([$employe_id]);
            $emp = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$emp) {
              echo '<div class="alert alert-danger">Employé introuvable.</div>';
            } else {
              $mat = $emp['mat'];

              // Récupérer les pointages
              $stmt = $bdd->prepare("
                    SELECT date_jour, heure_arrivee, heure_depart,
                           TIMESTAMPDIFF(MINUTE, heure_arrivee, heure_depart)/60 AS heures_travaillees
                    FROM pointages
                    WHERE mat = ? AND MONTH(date_jour) = ? AND YEAR(date_jour) = ?
                          AND heure_arrivee IS NOT NULL
                          AND heure_depart IS NOT NULL
                    ORDER BY date_jour ASC
                  ");
              $stmt->execute([$mat, $mois, $annee]);
              $pointages = $stmt->fetchAll(PDO::FETCH_ASSOC);

              if (!$pointages) {
                echo '<div class="alert alert-warning">Aucun pointage trouvé pour cet employé ce mois.</div>';
              } else {
                echo "<h4 class='mb-3'>Employé : " . htmlspecialchars($emp['nom']) . " " . htmlspecialchars($emp['prenom']) . " | Mois : {$mois}/{$annee}</h4>";

                echo '<div class="table-responsive">';
                echo '<table class="table table-bordered table-striped">';
                echo '<thead class="table-dark">
                              <tr>
                                  <th>Date</th>
                                  <th>Heure arrivée</th>
                                  <th>Heure départ</th>
                                  <th>Heures travaillées</th>
                              </tr>
                            </thead><tbody>';

                $total = 0.0;
                foreach ($pointages as $p) {
                  $heures = (float) $p['heures_travaillees'];
                  $total += $heures;
                  echo "<tr>
                                  <td>" . htmlspecialchars($p['date_jour']) . "</td>
                                  <td>" . htmlspecialchars($p['heure_arrivee']) . "</td>
                                  <td>" . htmlspecialchars($p['heure_depart']) . "</td>
                                  <td><strong>" . number_format($heures, 2) . " h</strong></td>
                                </tr>";
                }

                echo "</tbody></table></div>";

                echo "<div class='alert alert-success mt-3'>
                              <h5>Total heures du mois : <strong>" . number_format($total, 2) . " h</strong></h5>
                            </div>";

                // === ENREGISTREMENT EN BASE : ne s'exécute que si $total est défini (ici > 0) ===
                try {
                  // Si tu veux enregistrer aussi les totaux à 0, enlève la condition $total > 0
                  if ($total >= 0) {
                    $saveStmt = $bdd->prepare("
                                  INSERT INTO heures_mensuelles (mat, mois, annee, total_heures)
                                  VALUES (?, ?, ?, ?)
                                  ON DUPLICATE KEY UPDATE total_heures = VALUES(total_heures)
                              ");
                    $saveStmt->execute([$mat, $mois, $annee, $total]);

                    echo "<div class='alert alert-info mt-2'>✅ Total d'heures enregistré dans la base de données !</div>";
                  }
                } catch (PDOException $ex) {
                  // Affiche un message simple; en prod logge l'erreur au lieu de l'afficher
                  echo "<div class='alert alert-danger'>Erreur enregistrement: " . htmlspecialchars($ex->getMessage()) . "</div>";
                }
              }
            }
          }
        }
        ?>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>