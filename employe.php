<!DOCTYPE html>
<html lang="fr">
<?php
include 'login.php';



$mat = $_SESSION['mat'] ?? null; // on récupère la variable de session avant usage
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$unreadCount = 0;
if ($mat) {
    $unreadStmt = $bdd->prepare("SELECT COUNT(*) FROM forum WHERE mat != ? AND is_read = 0");
    $unreadStmt->execute([$mat]);
    $unreadCount = $unreadStmt->fetchColumn();
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Employés</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        #wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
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

        #sidebar-wrapper .list-group-item {
            border: none;
            color: #fff;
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

        #menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1050;
        }

        .user-card img {
            width: 90%;
            margin-left: 14px;
            margin-top: 10px;
            height: 220px;
            object-fit: cover;
            border-radius: 5px;
        }

        .user-card {
            transition: transform 0.2s;
        }

        .user-card:hover {
            transform: scale(1.05);
        }

        .btn-info {
            width: 130px;
            font-size: 1em;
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
            .user-card img {
                height: 180px;
            }

            .btn-info {
                width: 100%;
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

    <button class="btn btn-default" id="menu-toggle"><i class="fas fa-bars"></i></button>
    <div id="wrapper">
        <div class="bg-dark border-end" id="sidebar-wrapper">
            <div class="sidebar-heading">Mon Tableau de Bord</div>
            <div class="list-group list-group-flush">
                <a href="dashboard.php" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fa fa-home"></i> Dashboard
                </a>
                <a href="employe.php" class="list-group-item list-group-item-action bg-primary text-white active">
                    <i class="fas fa-users me-2"></i> Employés
                </a>
                <a href="calcul.php" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fas fa-business-time"></i> Calcul des heures
                </a>
                <a href="forum.php" class="list-group-item list-group-item-action bg-dark text-white position-relative">
                    <i class="fas fa-bell"></i> Forum
                    <?php if ($unreadCount > 0): ?>
                        <span class="notification-badge"><?= $unreadCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="conge.php" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fas fa-file-alt"></i> Congés
                </a>
                <a href="planning_admi.php" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fas fa-calendar-week"></i> Plannings Employes
                </a>
                <a href="histori.php" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fa fa-history"></i> Historique
                </a>
                <a href="deconnexion.php" class="list-group-item list-group-item-action bg-dark text-white">
                    <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                </a>
            </div>
        </div>

        <div id="page-content-wrapper" class="container-fluid">
            <div class="text-center mb-4">
                <h1 class="fw-bold text-primary">
                    <i class="fas fa-users me-2"></i> Gestion des Employés
                </h1>
                <p class="text-muted">Consultez la liste des employés enregistrés.</p>
            </div>

            <form method="GET" class="row mb-4">
                <div class="col-12 col-md-10 mb-2 mb-md-0">
                    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control"
                        placeholder="Rechercher un employé par nom">
                </div>
                <div class="col-12 col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Rechercher
                    </button>
                </div>
            </form>

            <?php if (!empty($search)): ?>
                <div class="mb-3">
                    <p class="text-muted">Résultats pour <strong><?= htmlspecialchars($search) ?></strong></p>
                    <a href="employe.php" class="btn btn-outline-secondary btn-sm">Réinitialiser</a>
                </div>
            <?php endif; ?>

            <div class="row">
                <?php
                if (!empty($search)) {
                    $stm = $bdd->prepare("SELECT * FROM users WHERE nom LIKE :search ORDER BY nom ASC");
                    $stm->execute([':search' => "%$search%"]);
                } else {
                    $stm = $bdd->prepare("SELECT * FROM users ORDER BY nom ASC");
                    $stm->execute();
                }

                if ($stm->rowCount() > 0):
                    while ($emp = $stm->fetch(PDO::FETCH_ASSOC)): ?>
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                            <div class="card shadow-sm user-card">
                                <img src="<?= htmlspecialchars($emp['photo_path'] ?? 'default.png') ?>"
                                    alt="Photo de <?= htmlspecialchars($emp['nom']) ?>">
                                <div class="card-body text-center">
                                    <h5 class="card-title"><?= htmlspecialchars($emp['nom']) ?></h5><br>
                                    <a href="profil.php?mat=<?= urlencode($emp['mat']) ?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> Voir
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile;
                else: ?>
                    <div class="col-12 text-center">
                        <div class="alert alert-warning">Aucun employé trouvé.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        const menuToggle = document.getElementById("menu-toggle");
        const sidebar = document.getElementById("sidebar-wrapper");
        menuToggle.addEventListener("click", () => {
            sidebar.classList.toggle("active");
        });
    </script>

</body>

</html>