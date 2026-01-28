<footer class="bg-gradient bg-dark text-white pt-5 pb-4">
  <div class="container">
    <div class="row">

      <div class="col-md-4 mb-4">
        <h4 class="fw-bold text-uppercase">🎓 Staff Control</h4>
        <p class="text">Votre partenaire pour la gestion intelligente des employés et des plannings.</p>
      </div>

      <div class="col-md-4 mb-4">
        <h5 class="text-uppercase mb-3">Liens rapides</h5>
        <ul class="list-unstyled">
          <li><a href="dasboard.php" class="footer-link"><i class="fa fa-home"></i> Dashboard</a></li>
          <li><a href="forum.php" class="footer-link"><i class="fas fa-comments me-2"></i>Forum</a></li>
          <li><a href="conge.php" class="footer-link"><i class="fas fa-calendar-check me-2"></i>Congé</a></li>
          <li><a href="planning_admi.php" class="footer-link"><i class="fas fa-calendar-alt me-2"></i>Planning</a></li>
        </ul>
      </div>

      <div class="col-md-4 mb-4">
        <h5 class="text-uppercase mb-3">Contact</h5>
        <a href="mailto:dollarsfc952@gmail.com"class="footer-link"><i class="fas fa-envelope me-2"></i> dollarsjunior499@gmail.com</a>
        <p><i class="fas fa-phone me-2"></i> +237 653 55 92 63<br>
          <i class="fas fa-phone me-2"></i> +237 691 27 31 94<br>
          <i class="fas fa-phone me-2"></i> +237 652 05 18 06
        </p>
        <div class="d-flex gap-3 mt-3">
          <a href="#" class="social-icon text-white"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-icon text-white"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-icon text-white"><i class="fab fa-instagram"></i></a>
        </div>
      </div>

    </div>
    <hr class="bg-light">
    <p class="texte">&copy; <?php echo date("Y"); ?> Application de Pointage. Tous droits réservés.</p>
     <p class="texte">&copy; Développé par Junior Dollars 💻</p>
  </div>
</footer>
<style>
  .footer-link {
    color: #ffffffff;
    text-decoration: none;
    display: block;
    border-bottom: none;
    margin-bottom: 8px;
    transition: color 0.3s ease;
  }

  .footer-link:hover {
    color: #0d6efd;
  }

  .texte {
    color: #fff;
    text-align: center;
  }

  .text {
    color: #fff;
  }

  .social-icon {
    font-size: 1.2rem;
    width: 40px;
    height: 40px;
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s ease, transform 0.3s ease;
  }

  .fab{
    border-bottom: none;
  }

  .social-icon:hover {
    background-color: #0d6efd;
    transform: scale(1.1);
  }
</style>