<!DOCTYPE html>
<html lang="fr">
<?php
include 'login.php';
$stmt = $bdd->prepare("SELECT * FROM conges");
$stmt->execute();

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
    <title>Gestion des Congés</title>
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
    <button class="btn btn-default" id="menu-toggle"><i class="fa fa-bars"></i></button>

    <div id="wrapper">
        <div class="bg-dark border-end" id="sidebar-wrapper">
            <div class="bg-dark border-end" id="sidebar-wrapper">
                <div class="sidebar-heading">Mon Tableau de Bord</div>
                <div class="list-group list-group-flush">
                    <a href="dashboard.php" class="list-group-item list-group-item-action bg-dark text-white">
                        <i class="fa fa-home"></i> Dashboard
                    </a>
                    <a href="employe.php" class="list-group-item list-group-item-action bg-dark text-white">
                        <i class="fas fa-users me-2"></i> Employés
                    </a>
                    <a href="calcul.php" class="list-group-item list-group-item-action bg-dark text-white">
                        <i class="fas fa-business-time"></i> Calcul des heures
                    </a>
                    <a href="forum.php"
                        class="list-group-item list-group-item-action bg-dark text-white position-relative">
                        <i class="fas fa-bell"></i> Forum
                        <?php if ($unreadCount > 0): ?>
                            <span class="notification-badge"><?= $unreadCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="conge.php" class="list-group-item list-group-item-action bg-primary text-white active">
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
        </div>

        <div id="page-content-wrapper" class="container-fluid">
            <div class="text-center mb-4">
                <h1 class="fw-bold text-primary mt-3">
                    <i class="fas fa-file-alt me-2"></i> Gestion des demandes de congés
                </h1>
                <p class="text-muted">Consultez et gérez les demandes de congés en attente.</p>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fa fa-list me-2"></i> Demandes en attente</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Nom complet</th>
                                    <th>Email</th>
                                    <th>Date de début</th>
                                    <th>Date de fin</th>
                                    <th>Type</th>
                                    <th>Raison</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $hasRows = false;
                                while ($vif = $stmt->fetch(PDO::FETCH_ASSOC)):
                                    $hasRows = true; ?>
                                    <tr>
                                        <td><?= htmlspecialchars($vif['nom']) ?></td>
                                        <td><?= htmlspecialchars($vif['email']) ?></td>
                                        <td><?= htmlspecialchars($vif['datdebut']) ?></td>
                                        <td><?= htmlspecialchars($vif['datfin']) ?></td>
                                        <td><?= htmlspecialchars($vif['types']) ?></td>
                                        <td><?= htmlspecialchars($vif['raison']) ?></td>
                                        <td data-col="statut"><?= htmlspecialchars($vif['statut'] ?? '') ?></td>
                                        <td>
                                            <button class="btn btn-success btn-sm action-btn"
                                                data-id="<?= (int) $vif['id'] ?>" data-action="approve">
                                                <i class="fas fa-check"></i> Approuver
                                            </button>
                                            <button class="btn btn-danger btn-sm action-btn"
                                                data-id="<?= (int) $vif['id'] ?>" data-action="refuse">
                                                <i class="fas fa-times"></i> Refuser
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                                <?php if (!$hasRows): ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">Aucune demande en attente.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        const menuToggle = document.getElementById("menu-toggle");
        const sidebar = document.getElementById("sidebar-wrapper");
        menuToggle.addEventListener("click", () => {
            sidebar.classList.toggle("active");
        });

        document.addEventListener('click', async (e) => {
            const btn = e.target.closest('.action-btn');
            if (!btn) return;

            const id = btn.dataset.id;
            const action = btn.dataset.action;
            const row = btn.closest('tr');
            const statusCell = row.querySelector('[data-col="statut"]');

            if (!id || !action) return;

            if (!confirm(`Confirmer ${action === 'approve' ? "l'approbation" : 'le refus'} ?`)) return;

            btn.disabled = true;

            try {
                const res = await fetch('process_conge.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `id=${encodeURIComponent(id)}&action=${encodeURIComponent(action)}`
                });

                const text = await res.text();
                let data;
                try { data = JSON.parse(text); }
                catch (err) { throw new Error('Réponse non-JSON : ' + text); }

                alert(data.message);

                if (data.statut === 'success' || data.statut === 'partial') {
                    const newStatus = action === 'approve' ? 'Approuvé' : 'Refusé';
                    if (statusCell) statusCell.textContent = newStatus;
                    row.classList.toggle('table-success', action === 'approve');
                    row.classList.toggle('table-danger', action === 'refuse');
                }
            } catch (err) {
                console.error(err);
                alert('Erreur: ' + err.message);
            } finally {
                btn.disabled = false;
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>