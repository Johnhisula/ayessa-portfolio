<?php
/**
 * components/footer.php
 * ──────────────────────
 * Reusable page footer component.
 * Includes: Footer markup, Bootstrap 5 JS bundle (CDN),
 *           and the custom main.js script.
 *
 * Call this at the very bottom of every page (before </body>).
 */
?>

<!-- ══════════════════════════════════════════════════════════
     FOOTER
     ══════════════════════════════════════════════════════════ -->
<footer id="pageFooter" aria-label="Site footer">
  <div class="container">
    <div class="row align-items-center gy-3">

      <!-- Brand + tagline -->
      <div class="col-lg-4 text-center text-lg-start">
        <div class="footer-brand mb-1">My Portfolio</div>
        <p class="footer-text mb-0">
          BS Information Systems &mdash; Data Analyst.
        </p>
      </div>

      <!-- Social Links -->
      <div class="col-lg-4 text-center">
        <a
          href="https://github.com/"
          target="_blank"
          rel="noopener noreferrer"
          class="social-btn"
          id="footerGithub"
          aria-label="GitHub Profile"
          title="GitHub"
        ><i class="bi bi-github"></i></a>

        <a
          href="https://linkedin.com/"
          target="_blank"
          rel="noopener noreferrer"
          class="social-btn"
          id="footerLinkedIn"
          aria-label="LinkedIn Profile"
          title="LinkedIn"
        ><i class="bi bi-linkedin"></i></a>

        <a
          href="https://twitter.com/"
          target="_blank"
          rel="noopener noreferrer"
          class="social-btn"
          id="footerTwitter"
          aria-label="Twitter / X Profile"
          title="Twitter / X"
        ><i class="bi bi-twitter-x"></i></a>

        <a
          href="mailto:egnio.ayessa@dnsc.edu.ph"
          class="social-btn"
          id="footerEmail"
          aria-label="Send an email"
          title="Email"
        ><i class="bi bi-envelope-fill"></i></a>

        <a
          href="https://dribbble.com/"
          target="_blank"
          rel="noopener noreferrer"
          class="social-btn"
          id="footerDribbble"
          aria-label="Dribbble Profile"
          title="Dribbble"
        ><i class="bi bi-dribbble"></i></a>
      </div>

      <!-- Nav links + copyright -->
      <div class="col-lg-4 text-center text-lg-end">
        <div class="footer-links mb-2">
          <a href="index.php#hero"     id="footerNavHome">Home</a>
          <a href="index.php#about"    id="footerNavAbout">About</a>
          <a href="index.php#projects" id="footerNavProjects">Projects</a>
          <a href="index.php#contact"  id="footerNavContact">Contact</a>
        </div>
        <p class="footer-text mb-0">
          &copy; <?= date('Y') ?> Ayessa C. Egnio &mdash; All rights reserved.
        </p>
      </div>

    </div><!-- /.row -->
  </div><!-- /.container -->
</footer>
<!-- END FOOTER -->

<!-- ══════════════════════════════════════════════════════════
     SCRIPTS
     Bootstrap 5.3 JS Bundle (Popper included) via CDN
     + Custom main.js
     ══════════════════════════════════════════════════════════ -->

<!-- Bootstrap 5.3 JS Bundle -->
<script
  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-YvpcrYf0tY3lHB60NNkmXc4s9bIOgUxi8T/jzmRXBqeA7tL4nH00tJgB4tXMvCT"
  crossorigin="anonymous"
  defer
></script>

<!-- Custom Scripts -->
<script src="assets/js/main.js" defer></script>

</body>
</html>
