<!DOCTYPE html>
<html lang="fr">
<?php
include 'forumAction.php';
date_default_timezone_set('Africa/Douala');

$mat = $_SESSION['mat'] ?? null;
$nom = $_SESSION['nom'] ?? null;
if (!$mat || !$nom) {
  header('Location: index.php');
  exit;
}

if (isset($_POST['edit_send']) && !empty(trim($_POST['edit_content'])) && !empty($_POST['edit_id'])) {
  $newContent = trim($_POST['edit_content']);
  $idMessage = (int) $_POST['edit_id'];

  $checkStmt = $bdd->prepare("SELECT mat FROM forum WHERE id = ?");
  $checkStmt->execute([$idMessage]);
  $owner = $checkStmt->fetchColumn();

  if ((string) $owner === (string) $mat) {
    $updateStmt = $bdd->prepare("UPDATE forum SET contenu = ?, date = ? WHERE id = ?");
    $updateStmt->execute([$newContent, date('Y-m-d H:i:s'), $idMessage]);
  }
  header('Location: ' . $_SERVER['PHP_SELF']);
  exit;
}

if (isset($_POST['send']) && !empty(trim($_POST['contenu']))) {
  $contenu = trim($_POST['contenu']);
  $date = date('Y-m-d H:i:s');
  $stmt = $bdd->prepare("INSERT INTO forum (mat, contenu, date, nom, is_read) VALUES (?, ?, ?, ?, 0)");
  $stmt->execute([$mat, $contenu, $date, $nom]);
  header('Location: ' . $_SERVER['PHP_SELF']);
  exit;
}

$forum = $bdd->prepare("
    SELECT f.*, u.libelle
    FROM forum f
    LEFT JOIN profil u ON f.mat = u.mat
    ORDER BY f.id ASC
");
$forum->execute();
$messages = $forum->fetchAll(PDO::FETCH_ASSOC);

$stmt = $bdd->prepare("SELECT libelle FROM profil WHERE mat = ?");
$stmt->execute([$mat]);
$currentUser = $stmt->fetch(PDO::FETCH_ASSOC);
$currentPhoto = $currentUser['libelle'] ?? 'img/default-avatar.png';

$unreadStmt = $bdd->prepare("SELECT COUNT(*) FROM forum WHERE mat != ? AND is_read = 0");
$unreadStmt->execute([$mat]);
$unreadCount = $unreadStmt->fetchColumn();

$markRead = $bdd->prepare("UPDATE forum SET is_read = 1 WHERE mat != ?");
$markRead->execute([$mat]);
?>


<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Forum App</title>
  <link rel="icon" type="image/png" href="logo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body {
      background: #f8f9fa;
      margin: 0;
      display: flex;
      flex-direction: column;
      height: 100vh;
      font-family: "Segoe UI", sans-serif;
    }

    header {
      background: #0d6efd;
      color: #fff;
      padding: 10px 15px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
      flex-wrap: wrap;
    }

    .navbar-brand {
      font-weight: bold;
      font-size: 1.4rem;
    }

    .nav-links {
      display: flex;
      gap: 20px;
      align-items: center;
    }

    .nav-links a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
    }

    .nav-links a:hover {
      color: #d1e7dd;
    }

    .logout {
      color: #ffc107;
      font-weight: bold;
    }

    .logout:hover {
      color: #ffdd57;
    }

    #menu-toggle {
      display: none;
      background: none;
      border: none;
      color: #fff;
      font-size: 1.5rem;
    }

    .chat-container {
      flex: 1;
      overflow-y: auto;
      padding: 20px;
      background: #e9ecef;
      scroll-behavior: smooth;
    }

    .chat-message {
      display: flex;
      align-items: flex-end;
      margin-bottom: 12px;
      flex-wrap: wrap;
    }

    .chat-message.self {
      justify-content: flex-end;
    }

    .chat-message.other {
      justify-content: flex-start;
    }

    img.avatar {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      margin: 0 8px;
      object-fit: cover;
      border: 2px solid #dee2e6;
    }

    .default-icon {
      color: #6c757d;
      font-size: 45px;
      margin: 0 8px;
    }

    .message {
      max-width: 70%;
      padding: 12px 16px;
      border-radius: 18px;
      font-size: 0.95rem;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      word-wrap: break-word;
      overflow-wrap: break-word;
    }

    .message.self {
      background: #d1e7dd;
      border-bottom-right-radius: 6px;
    }

    .message.other {
      background: #fff;
      border-bottom-left-radius: 6px;
    }

    .author {
      font-size: 0.8rem;
      font-weight: bold;
      color: #495057;
      margin-bottom: 4px;
    }

    .time {
      font-size: 0.7rem;
      color: #888;
      margin-top: 3px;
      text-align: right;
    }

    form#sendMessage {
      display: flex;
      gap: 10px;
      padding: 12px;
      background: #fff;
      border-top: 1px solid #dee2e6;
      flex-wrap: wrap;
    }

    textarea {
      resize: none;
      flex-grow: 1;
      border-radius: 20px;
      border: 1px solid #ced4da;
      padding: 10px 15px;
      font-size: 1rem;
      height: 50px;
      min-width: 100px;
    }

    button.send-btn {
      background: #0d6efd;
      border: none;
      color: #fff;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      font-size: 1.2rem;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: 0.3s;
    }

    button.send-btn:hover {
      background: #0b5ed7;
    }

    .edit-btn {
      align-self: center;
      margin-left: 10px;
      font-size: 0.75rem;
    }

    .btn {
      background: transparent;
      border: none;
    }

    .fa-paperclip {
      color: #111;
    }

    /* --- RESPONSIVE --- */
    @media (max-width: 768px) {
      header {
        flex-direction: column;
        align-items: flex-start;
        padding: 10px;
      }

      .nav-links {
        display: none;
        flex-direction: column;
        background: #0d6efd;
        position: absolute;
        top: 60px;
        left: 0;
        width: 100%;
        padding: 10px 0;
        gap: 10px;
        text-align: center;
        z-index: 999;
      }

      .nav-links.show {
        display: flex;
      }

      #menu-toggle {
        display: block;
        align-self: flex-end;
      }

      .chat-container {
        padding: 10px;
      }

      .chat-message img.avatar {
        width: 35px;
        height: 35px;
      }

      .default-icon {
        font-size: 35px;
      }

      .message {
        max-width: 85%;
        font-size: 0.9rem;
        padding: 8px 12px;
      }

      form#sendMessage {
        flex-direction: row;
        gap: 5px;
      }

      form#sendMessage textarea {
        height: 40px;
        font-size: 0.9rem;
        flex: 1;
      }

      button.send-btn {
        width: 40px;
        height: 40px;
        font-size: 1rem;
      }

      .btn.btn-secondary {
        padding: 6px 10px;
      }
    }

    @media (max-width: 480px) {
      .navbar-brand {
        font-size: 1.2rem;
      }

      .message {
        max-width: 90%;
        font-size: 0.85rem;
      }

      textarea {
        height: 38px;
        font-size: 0.85rem;
      }
    }
  </style>

</head>

<body>
  <header>
    <span class="navbar-brand">💬 Forum</span>
    <button id="menu-toggle"><i class="fas fa-bars"></i></button>
    <nav class="nav-links" id="navLinks">
      <a href="dashboard.php">Dashboard</a>
      <a href="planning_admi.php">Planning</a>
      <a href="histori.php">Pointages</a>
      <a href="forum.php">
        Forum
        <?php if ($unreadCount > 0): ?>
          <span class="badge bg-danger"><?= $unreadCount ?></span>
        <?php endif; ?>
      </a>
      <a href="deconexion.php" class="logout">Déconnexion</a>
    </nav>
  </header>

  <div class="chat-container" id="chatContainer">
    <?php foreach ($messages as $msg):
      $isSelf = ($msg['mat'] == $mat);
      $photo_path = !empty($msg['libelle']) ? htmlspecialchars($msg['libelle']) : 'default-avatar.png';
      ?>
      <div class="chat-message <?= $isSelf ? 'self' : 'other' ?>">
        <?php if (!$isSelf): ?>
          <!-- Message reçu -->
          <img src="../img/<?= $photo_path ?>" alt="Avatar" class="avatar"
            onerror="this.style.display='none'; this.insertAdjacentHTML('afterend', '<i class=\'fas fa-user-circle default-icon\'></i>');" />
        <?php endif; ?>

        <div class="message <?= $isSelf ? 'self' : 'other' ?>">
          <?php if (!$isSelf): ?>
            <div class="author"><?= htmlspecialchars($msg['nom']) ?></div><?php endif; ?>
          <div class="content"><?= nl2br(htmlspecialchars($msg['contenu'])) ?></div>
          <div class="time"><?= date("H:i", strtotime($msg['date'])) ?></div>

          <?php
          if (!empty($msg['fichier'])) {
            $mimetype = $msg['mimetype'];
            $filename = htmlspecialchars($msg['filename'] ?? 'fichier', ENT_QUOTES);
            // URL d'affichage et d'upload (download param)
            $fileUrl = 'display_file.php?id=' . $msg['id'];
            $downloadUrl = $fileUrl . '&download=1';

            echo '<div class="mt-2">';

            if (str_contains($mimetype, 'image')) {
              echo '<img src="' . $fileUrl . '" alt="' . $filename . '" class="img-fluid rounded shadow-sm" style="max-height:250px;">';

            } elseif (str_contains($mimetype, 'video')) {

              echo '<video controls class="rounded shadow-sm" style="max-width:100%; height:auto;"> <source src="' . $fileUrl . '" type="' . $mimetype . '"> Votre navigateur ne supporte pas la lecture vidéo. </video>';

            } elseif (str_contains($mimetype, 'audio')) {

              echo '<audio controls style="width:100%;">
                <source src="' . htmlspecialchars($fileUrl, ENT_QUOTES) . '" type="' . htmlspecialchars($mimetype, ENT_QUOTES) . '">
                Votre navigateur ne supporte pas la lecture audio.
              </audio>';
            } elseif (str_contains($mimetype, 'pdf')) {

              echo '<div class="pdf-preview border rounded p-2 bg-light d-flex align-items-center justify-content-between">';
              echo '  <div class="d-flex align-items-center">';
              echo '    <i class="fas fa-file-pdf fa-2x text-danger me-2"></i>';
              echo '    <span class="fw-bold">' . $filename . '</span>';
              echo '  </div>';
              echo '  <a href="' . htmlspecialchars($fileUrl) . '" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary" title="Voir le fichier">';
              echo '    <i class="fas fa-eye"></i>';
              echo '  </a>';
              echo '  <a href="' . htmlspecialchars($downloadUrl) . '" class="btn btn-sm btn-outline-success" title="Télécharger le fichier">';
              echo '    <i class="fas fa-download"></i>';
              echo '  </a>';

              echo '</div>';
            } else {

              echo '<div class="file-preview border rounded p-2 bg-light d-flex align-items-center justify-content-between">';
              echo '  <div class="d-flex align-items-center">';
              echo '    <i class="fas fa-file-alt fa-2x text-secondary me-2"></i>';
              echo '    <span>' . $filename . '</span>';
              echo '  </div>';
              echo '  <a href="' . htmlspecialchars($fileUrl, ENT_QUOTES) . '" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i> Ouvrir / 											Télécharger</a>';
              echo '</div>';
            }

            echo '</div>';
          }
          ?>



        </div>

        <?php if ($isSelf): ?>
          <button class="edit-btn btn btn-sm btn-outline-secondary" data-id="<?= $msg['id'] ?>">Modifier</button>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <form method="POST" id="sendMessage" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
    <textarea name="contenu" placeholder="Écrire un message..."></textarea>
    <input type="file" name="fichier" id="fichier">
    <label for="fichier" class="btn btn-secondary mb-0">
      <i class="fas fa-paperclip"></i>
    </label>
    <button type="submit" name="send" class="send-btn"><i class="fas fa-paper-plane"></i></button>
  </form>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const menuToggle = document.getElementById("menu-toggle");
    const navLinks = document.getElementById("navLinks");
    menuToggle.addEventListener("click", () => navLinks.classList.toggle("show"));

    // Gestion modification inline
    document.querySelectorAll(".edit-btn").forEach((button) => {
      button.addEventListener("click", () => {
        const chatMessage = button.closest(".chat-message");
        const messageContentDiv = chatMessage.querySelector(".message .content");
        const originalText = messageContentDiv.innerText;
        const messageId = button.getAttribute("data-id");

        // Remplacer le contenu par un formulaire de modification
        messageContentDiv.innerHTML = `
          <form method="POST" class="edit-form" >
            <textarea name="edit_content" required style="width: 100%; height: 80px;">${originalText}</textarea>
            <input type="hidden" name="edit_id" value="${messageId}">
            <button type="submit" name="edit_send" class="btn btn-sm btn-primary mt-2">Enregistrer</button>
            <button type="button" class="btn btn-sm btn-secondary mt-2 cancel-edit">Annuler</button>
          </form>
        `;

        // Gestion du bouton Annuler
        chatMessage.querySelector(".cancel-edit").addEventListener("click", () => {
          messageContentDiv.textContent = originalText;
        });
      });
    });
  </script>
</body>

</html>