<?php
/**
 * index.php
 * ──────────
 * Main landing page of the portfolio.
 * Sections: Hero, About & Skills, Projects Grid, Contact Form
 */

session_start();

/* ══════════════════════════════════════════════════════════
   PROJECTS DATA — Loaded from shared file
   ══════════════════════════════════════════════════════════ */
require_once 'components/projects-data.php';

/* ══════════════════════════════════════════════════════════
   CERTIFICATIONS DATA — Hardcoded credentials
   ══════════════════════════════════════════════════════════ */
$certificates = [
    [
        'id'                => 1,
        'title'             => 'Python Essentials 1',
        'issuer'            => 'Cisco Networking Academy & Python Institute',
        'year'              => '2025',
        'credential_id'     => 'Verified student credential',
        'image'             => 'assets/images/cert_python.jpg',
        'verification_link' => 'assets/images/cert_python_achievement.jpg',
        'image_theme'       => 'theme-blue',
        'image_icon'        => '🐍',
        'skills'            => ['Python 3', 'Computer Programming', 'Algorithms', 'Debugging'],
    ],
    [
        'id'                => 2,
        'title'             => 'Startup Sundayag Pitch Festival',
        'issuer'            => 'Davao del Norte State College',
        'year'              => '2024',
        'credential_id'     => 'Certificate of Participation',
        'image'             => 'assets/images/cert_sundayag.jpg',
        'verification_link' => 'assets/images/cert_sundayag.jpg',
        'image_theme'       => 'theme-purple',
        'image_icon'        => '🚀',
        'skills'            => ['Pitching', 'Business Modeling', 'Information Systems', 'Collaboration'],
    ],
    [
        'id'                => 3,
        'title'             => 'Pag-hiusa sa Lente Multimedia Festival',
        'issuer'            => 'Davao del Norte State College',
        'year'              => '2022',
        'credential_id'     => 'Certificate of Participation',
        'image'             => 'assets/images/cert_multimedia.jpg',
        'verification_link' => 'assets/images/cert_multimedia.jpg',
        'image_theme'       => 'theme-teal',
        'image_icon'        => '🎬',
        'skills'            => ['Multimedia Production', 'Creative Design', 'Digital Media'],
    ],
    [
        'id'                => 4,
        'title'             => 'GCash Forest Tree Planting Certificate',
        'issuer'            => 'GCash / Alipay',
        'year'              => '2026',
        'credential_id'     => 'PSOSNR520757494',
        'image'             => 'assets/images/cert_gcash.jpg',
        'verification_link' => 'assets/images/cert_gcash.jpg',
        'image_theme'       => 'theme-blue',
        'image_icon'        => '🌳',
        'skills'            => ['Environmental Stewardship', 'Social Responsibility', 'Community Engagement'],
    ],
];

/* ══════════════════════════════════════════════════════════
   FLASH MESSAGE — Read & clear session messages from
   contact-handler.php
   ══════════════════════════════════════════════════════════ */
$contact_status  = $_SESSION['contact_status']  ?? null;
$contact_message = $_SESSION['contact_message'] ?? null;
$contact_errors  = $_SESSION['contact_errors']  ?? [];
$contact_old     = $_SESSION['contact_old']      ?? [];

// Clear session flash data
unset(
    $_SESSION['contact_status'],
    $_SESSION['contact_message'],
    $_SESSION['contact_errors'],
    $_SESSION['contact_old']
);

/* ── Page Meta ───────────────────────────────────────────── */
$page_title       = 'Ayessa C. Egnio — Data Analyst & Information Systems Graduate';
$meta_description = 'Hi, I\'m Ayessa C. Egnio — a passionate Data Analyst and BS Information Systems graduate specializing in data analysis, visualization, and modern web technologies. Explore my projects and get in touch.';
$active_page      = 'home';

/* ── Include Header ──────────────────────────────────────── */
require_once 'components/header.php';
?>

<!-- ══════════════════════════════════════════════════════════
     SECTION 1: HERO
     ══════════════════════════════════════════════════════════ -->
<section id="hero" aria-label="Hero introduction">

  <!-- Particle Canvas (JS-driven background dots) -->
  <canvas id="heroCanvas" style="position:absolute;inset:0;width:100%;height:100%;pointer-events:none;z-index:0;"></canvas>

  <div class="container position-relative" style="z-index:1;">
    <div class="row align-items-center min-vh-100 py-5">

      <!-- Left: Text Content -->
      <div class="col-lg-6 col-xl-5">
        <span class="hero-eyebrow animate-fadeInUp delay-1">
          Available for work &mdash; Data Analyst
        </span>

        <h1 class="hero-title animate-fadeInUp delay-2">
          Hi, I'm <span class="gradient-text">Ayessa</span><br>
          Data<br>Analyst
        </h1>

        <p class="hero-subtitle animate-fadeInUp delay-3">
          I transform <strong style="color:var(--text-primary);">raw data into meaningful insights</strong> —
          from data cleaning and analysis to visualization and reporting.
          BS Information Systems graduate, currently open to new opportunities.
          <br><br>
          <span style="font-family:var(--font-code);font-size:0.85rem;color:var(--accent-blue);">&gt;
            <span
              id="typingText"
              data-texts='["Turning data into insights.", "Crafting clear visualizations.", "Analyzing trends & patterns.", "Making data-driven decisions."]'
            ></span><span style="border-right:2px solid var(--accent-blue);animation:blink 0.8s step-end infinite;">&nbsp;</span>
          </span>
        </p>

        <div class="d-flex flex-wrap gap-3 animate-fadeInUp delay-4">
          <a href="#projects" class="btn-primary-custom" id="heroViewWorkBtn">
            <i class="bi bi-grid-3x3-gap-fill"></i>
            View My Work
          </a>
          <a href="#contact" class="btn-outline-custom" id="heroContactBtn">
            <i class="bi bi-send-fill"></i>
            Get In Touch
          </a>
        </div>

      </div><!-- /.col (text) -->

      <!-- Right: Profile Image -->
      <div class="col-lg-6 col-xl-7 animate-fadeInRight delay-3">
        <div class="hero-image-wrap">
          <img
            src="assets/images/hero_illustration.png"
            alt="Developer hero illustration — abstract code and geometric shapes"
            class="hero-img"
            id="heroIllustration"
            loading="eager"
          />
        </div>
      </div><!-- /.col (image) -->

    </div><!-- /.row -->
  </div><!-- /.container -->
</section>
<!-- END HERO -->

<style>
  /* Cursor blink for typing effect */
  @keyframes blink {
    0%, 100% { opacity: 1; }
    50%       { opacity: 0; }
  }
</style>


<!-- ══════════════════════════════════════════════════════════
     SECTION 2: ABOUT ME & SKILLS
     ══════════════════════════════════════════════════════════ -->
<section id="about" aria-label="About me and skills">
  <div class="container">

    <!-- Section Header -->
    <div class="row justify-content-center mb-5">
      <div class="col-lg-7 text-center">
        <span class="section-label reveal">// about me</span>
        <h2 class="section-title reveal">A Bit About Myself</h2>
        <div class="section-divider mx-auto reveal"></div>
        <p class="section-desc mx-auto reveal">
          I'm a BS Information Systems student with a passion for data analytics, system design,
          and turning complex information into clear, meaningful insights.
        </p>
      </div>
    </div>

    <div class="row g-4">

      <!-- LEFT: Bio + Profile -->
      <div class="col-lg-5 reveal">
        <div class="about-card h-100">

          <!-- Profile Photo -->
          <div class="d-flex align-items-center gap-3 mb-4">
            <img
              src="assets/images/profile_avatar.jpg"
              alt="Ayessa C. Egnio profile photo"
              id="profilePhoto"
              style="width:68px;height:68px;border-radius:50%;object-fit:cover;object-position:top;border:2px solid var(--border-accent);box-shadow:var(--accent-glow-blue);"
              loading="lazy"
            />
            <div>
              <div style="font-weight:700;font-size:1.05rem;color:var(--text-primary);">Ayessa C. Egnio</div>
              <div style="font-size:0.82rem;color:var(--accent-blue);font-family:var(--font-code);">Data Analyst</div>
              <div style="font-size:0.78rem;color:var(--text-muted);margin-top:2px;">
                <i class="bi bi-geo-alt-fill me-1"></i>Prk. 13 Ilang, Davao City
              </div>
            </div>
          </div>

          <p class="about-text">
            I'm <strong>Ayessa C. Egnio</strong>, a <strong>Data Analyst</strong> and graduate of
            <strong>Bachelor of Science in Information Systems</strong> at Davao del Norte State College.
            I have hands-on experience in data analysis, reporting, and visualization gained through my internship.
          </p>
          <p class="about-text">
            I love working with data — from <strong>cleaning and processing datasets</strong> to
            <strong>building dashboards</strong> and uncovering insights that drive better decisions.
          </p>
          <p class="about-text">
            When I'm not analyzing data, you'll find me <strong>learning new tools</strong>,
            exploring data science techniques, or improving my visualization and reporting skills.
          </p>

          <!-- Quick Facts -->
          <div class="mt-4 pt-3" style="border-top:1px solid var(--border-subtle);">
            <div class="row g-2">
              <?php
              $facts = [
                  ['icon' => 'mortarboard-fill',  'label' => 'Degree',     'value' => 'BS Information Systems'],
                  ['icon' => 'briefcase-fill',     'label' => 'Status',     'value' => 'Open to Work'],
                  ['icon' => 'translate',          'label' => 'Languages',  'value' => 'English, Filipino'],
                  ['icon' => 'heart-fill',         'label' => 'Interests',  'value' => 'Data, Analytics, Tech'],
              ];
              foreach ($facts as $fact): ?>
                <div class="col-12 col-sm-6">
                  <div style="background:var(--fact-bg);border:1px solid var(--border-subtle);border-radius:var(--radius-sm);padding:0.7rem 0.9rem;">
                    <div style="font-size:0.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.8px;font-weight:600;margin-bottom:0.2rem;">
                      <i class="bi bi-<?= $fact['icon'] ?> me-1"></i><?= $fact['label'] ?>
                    </div>
                    <div style="font-size:0.82rem;color:var(--text-primary);font-weight:500;"><?= htmlspecialchars($fact['value']) ?></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

        </div><!-- /.about-card -->
      </div><!-- /.col (bio) -->


      <!-- RIGHT: Skills -->
      <div class="col-lg-7">
        <div class="about-card h-100 reveal">

          <h3 style="font-size:1.05rem;font-weight:700;color:var(--text-primary);margin-bottom:1.8rem;">
            My Skills & Tools
          </h3>

          <!-- Data Analysis Badges -->
          <div class="mb-4">
            <div class="skills-category-title">
              <i class="bi bi-bar-chart-fill text-accent-blue me-1"></i> Data Analysis
            </div>
            <div class="d-flex flex-wrap gap-2">
              <?php
              $frontend_skills = ['Microsoft Excel','Google Sheets','Data Cleaning','Data Visualization','Statistical Analysis','Pivot Tables','Dashboards','Reporting'];
              foreach ($frontend_skills as $skill): ?>
                <span class="skill-badge frontend"><?= htmlspecialchars($skill) ?></span>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Database & BI Badges -->
          <div class="mb-4">
            <div class="skills-category-title">
              <i class="bi bi-database-fill text-accent-purple me-1"></i> Database & BI
            </div>
            <div class="d-flex flex-wrap gap-2">
              <?php
              $backend_skills = ['MySQL','SQL Queries','Power BI','Tableau','Google Data Studio','Database Design','MySQL Workbench','Spreadsheet Modeling'];
              foreach ($backend_skills as $skill): ?>
                <span class="skill-badge backend"><?= htmlspecialchars($skill) ?></span>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Tools Badges -->
          <div class="mb-4">
            <div class="skills-category-title">
              <i class="bi bi-tools text-accent-cyan me-1"></i> Tools & Software
            </div>
            <div class="d-flex flex-wrap gap-2">
              <?php
              $tool_skills = ['MS Office Suite','Google Workspace','Canva','PHP','HTML & CSS','Git & GitHub','VS Code','XAMPP'];
              foreach ($tool_skills as $skill): ?>
                <span class="skill-badge tools"><?= htmlspecialchars($skill) ?></span>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Proficiency Progress Bars -->
          <div class="mt-2 pt-3" style="border-top:1px solid var(--border-subtle);">
            <div style="font-size:0.82rem;font-weight:600;color:var(--text-muted);margin-bottom:1.2rem;text-transform:uppercase;letter-spacing:1px;">Proficiency Level</div>
            <?php
            $skill_levels = [
                ['name' => 'Microsoft Excel & Google Sheets', 'pct' => 92],
                ['name' => 'Data Analysis & Reporting',       'pct' => 88],
                ['name' => 'SQL & Database Querying',         'pct' => 85],
                ['name' => 'Data Visualization (Power BI)',   'pct' => 80],
                ['name' => 'PHP & Web Technologies',          'pct' => 75],
            ];
            foreach ($skill_levels as $bar): ?>
              <div class="skill-progress-wrap">
                <div class="skill-progress-label">
                  <span><?= htmlspecialchars($bar['name']) ?></span>
                  <span><?= $bar['pct'] ?>%</span>
                </div>
                <div class="skill-bar">
                  <div
                    class="skill-bar-fill"
                    style="width:<?= $bar['pct'] ?>%;"
                    role="progressbar"
                    aria-valuenow="<?= $bar['pct'] ?>"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-label="<?= htmlspecialchars($bar['name']) ?> proficiency: <?= $bar['pct'] ?>%"
                  ></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

        </div><!-- /.about-card -->
      </div><!-- /.col (skills) -->

    </div><!-- /.row -->
  </div><!-- /.container -->
</section>
<!-- END ABOUT -->


<!-- ══════════════════════════════════════════════════════════
     SECTION 3: PORTFOLIO / PROJECTS GRID
     ══════════════════════════════════════════════════════════ -->
<section id="projects" aria-label="Portfolio projects">
  <div class="container">

    <!-- Section Header -->
    <div class="row justify-content-center mb-5">
      <div class="col-lg-7 text-center">
        <span class="section-label reveal">// portfolio</span>
        <h2 class="section-title reveal">Things I've Built</h2>
        <div class="section-divider mx-auto reveal"></div>
        <p class="section-desc mx-auto reveal">
          A selection of academic and research projects completed during my BS Information Systems degree —
          from system analysis and capstone development to data analytics research, HCI critiques, and
          IT infrastructure planning.
        </p>
      </div>
    </div>

    <!-- Projects Grid — dynamically rendered via PHP foreach -->
    <div class="row g-4" id="projectsGrid">
      <?php foreach ($projects as $project): ?>
        <div class="col-md-6 col-lg-4 reveal" id="projectCard-<?= (int)$project['id'] ?>">
          <article class="project-card h-100" aria-label="Project: <?= htmlspecialchars($project['title']) ?>">

            <!-- Project Thumbnail -->
            <div class="project-img-wrap">
              <?php if (!empty($project['image']) && file_exists($project['image'])): ?>
                <!-- Real image if available -->
                <img
                  src="<?= htmlspecialchars($project['image']) ?>"
                  alt="Screenshot of <?= htmlspecialchars($project['title']) ?>"
                  class="project-img-real"
                  loading="lazy"
                />
              <?php else: ?>
                <!-- CSS placeholder with floating code elements -->
                <div class="project-img-placeholder <?= htmlspecialchars($project['image_theme']) ?>">
                  <!-- Floating background code strings -->
                  <span class="floating-code" style="top:15%;left:10%;animation-delay:0s;">&lt;?php echo $data; ?&gt;</span>
                  <span class="floating-code" style="top:60%;right:8%;animation-delay:2s;">SELECT * FROM db;</span>
                  <span class="floating-code" style="bottom:20%;left:20%;animation-delay:4s;">{ margin: 0 auto; }</span>
                  <!-- Main icon -->
                  <span style="font-size:3rem;position:relative;z-index:1;filter:drop-shadow(0 0 20px rgba(79,142,247,0.5));">
                    <?= $project['image_icon'] ?>
                  </span>
                  <span class="placeholder-label" style="color:var(--text-muted);position:relative;z-index:1;">
                    <?= htmlspecialchars($project['category']) ?> Project
                  </span>
                </div>
              <?php endif; ?>
            </div><!-- /.project-img-wrap -->

            <!-- Card Body -->
            <div class="project-body">
              <div class="project-number"><?= str_pad($project['id'], 2, '0', STR_PAD_LEFT) ?> / <?= str_pad(count($projects), 2, '0', STR_PAD_LEFT) ?></div>

              <h3 class="project-title"><?= htmlspecialchars($project['title']) ?></h3>
              <p class="project-desc"><?= htmlspecialchars($project['description']) ?></p>

              <!-- Technology Badges -->
              <div class="mb-0">
                <?php foreach ($project['technologies'] as $tech): ?>
                  <span class="tech-badge <?= htmlspecialchars($tech['color']) ?>">
                    <?= htmlspecialchars($tech['name']) ?>
                  </span>
                <?php endforeach; ?>
              </div>

              <!-- Action Buttons -->
              <div class="project-actions">
                <a
                  href="project-detail.php?id=<?= (int)$project['id'] ?>"
                  class="btn-card-primary"
                  id="viewProject<?= (int)$project['id'] ?>Btn"
                  aria-label="View details for <?= htmlspecialchars($project['title']) ?>"
                >
                  <i class="bi bi-eye-fill"></i> View Details
                </a>
                <a
                  href="<?= htmlspecialchars($project['github_link']) ?>"
                  class="btn-card-outline"
                  target="_blank"
                  rel="noopener noreferrer"
                  id="githubProject<?= (int)$project['id'] ?>Btn"
                  aria-label="View source code for <?= htmlspecialchars($project['title']) ?>"
                  title="View on GitHub"
                >
                  <i class="bi bi-github"></i>
                </a>
                <a
                  href="<?= htmlspecialchars($project['live_link']) ?>"
                  class="btn-card-outline"
                  target="_blank"
                  rel="noopener noreferrer"
                  id="liveProject<?= (int)$project['id'] ?>Btn"
                  aria-label="View live demo for <?= htmlspecialchars($project['title']) ?>"
                  title="Live Demo"
                >
                  <i class="bi bi-box-arrow-up-right"></i>
                </a>
              </div>

            </div><!-- /.project-body -->
          </article>
        </div><!-- /.col -->
      <?php endforeach; ?>
    </div><!-- /.row (projects grid) -->

    <!-- View More CTA -->
    <div class="text-center mt-5 reveal">
      <a
        href="https://github.com/ayessa"
        target="_blank"
        rel="noopener noreferrer"
        class="btn-outline-custom"
        id="viewMoreProjectsBtn"
      >
        <i class="bi bi-github"></i> See More on GitHub
      </a>
    </div>

  </div><!-- /.container -->
</section>
<!-- END PROJECTS -->


<!-- ══════════════════════════════════════════════════════════
     SECTION: CERTIFICATIONS
     ══════════════════════════════════════════════════════════ -->
<section id="certificates" aria-label="Featured Certifications" style="background: var(--bg-secondary);">
  <div class="container">

    <!-- Section Header -->
    <div class="row justify-content-center mb-5">
      <div class="col-lg-7 text-center">
        <span class="section-label reveal">// credentials</span>
        <h2 class="section-title reveal">Featured Certifications</h2>
        <div class="section-divider mx-auto reveal"></div>
        <p class="section-desc mx-auto reveal">
          A collection of certificates earned through academic seminars, data analytics training,
          and community engagement programs during my college years.
        </p>
      </div>
    </div>

    <!-- Certificates Grid -->
    <div class="row g-4 justify-content-center">
      <?php foreach ($certificates as $cert): ?>
        <div class="col-md-6 col-lg-4 reveal" id="certCard-<?= (int)$cert['id'] ?>">
          <article class="certificate-card h-100" aria-label="Certificate: <?= htmlspecialchars($cert['title']) ?>">
            
            <!-- Icon/Theme Header -->
            <div class="cert-header-wrap">
              <?php if (!empty($cert['image']) && file_exists($cert['image'])): ?>
                <img
                  src="<?= htmlspecialchars($cert['image']) ?>"
                  alt="Certificate for <?= htmlspecialchars($cert['title']) ?>"
                  class="cert-img-real"
                  loading="lazy"
                />
              <?php else: ?>
                <div class="cert-img-placeholder <?= htmlspecialchars($cert['image_theme']) ?>">
                  <span class="floating-code" style="top:15%;left:10%;animation-delay:0s;">VERIFY_CREDENTIAL</span>
                  <span class="floating-code" style="top:65%;right:8%;animation-delay:2.5s;">ID: <?= htmlspecialchars($cert['credential_id']) ?></span>
                  <span style="font-size:3rem;position:relative;z-index:1;filter:drop-shadow(0 0 20px rgba(236,72,153,0.3));">
                    <?= $cert['image_icon'] ?>
                  </span>
                </div>
              <?php endif; ?>
            </div>

            <!-- Card Body -->
            <div class="cert-body">
              <div class="cert-issuer-wrap">
                <span class="cert-issuer"><?= htmlspecialchars($cert['issuer']) ?></span>
                <span class="cert-year"><?= htmlspecialchars($cert['year']) ?></span>
              </div>
              
              <h3 class="cert-title"><?= htmlspecialchars($cert['title']) ?></h3>
              
              <!-- Skills tags -->
              <div class="cert-skills mb-4">
                <?php foreach ($cert['skills'] as $skill): ?>
                  <span class="skill-badge-sm">
                    <?= htmlspecialchars($skill) ?>
                  </span>
                <?php endforeach; ?>
              </div>

              <!-- Verification Link -->
              <div class="cert-actions mt-auto">
                <a
                  href="<?= htmlspecialchars($cert['verification_link']) ?>"
                  class="btn-cert-verify w-100"
                  target="_blank"
                  rel="noopener noreferrer"
                  id="verifyCert<?= (int)$cert['id'] ?>Btn"
                  aria-label="Verify credential for <?= htmlspecialchars($cert['title']) ?>"
                >
                  <?php if (str_starts_with($cert['verification_link'], 'assets/')): ?>
                    <i class="bi bi-eye-fill me-1"></i> View Certificate
                  <?php else: ?>
                    <i class="bi bi-patch-check-fill me-1"></i> Verify Credential
                  <?php endif; ?>
                </a>
              </div>
            </div>

          </article>
        </div>
      <?php endforeach; ?>
    </div>

  </div><!-- /.container -->
</section>
<!-- END CERTIFICATIONS -->


<!-- ══════════════════════════════════════════════════════════
     SECTION 4: CONTACT FORM
     ══════════════════════════════════════════════════════════ -->
<section id="contact" aria-label="Contact me">
  <div class="container">

    <!-- Section Header -->
    <div class="row justify-content-center mb-5">
      <div class="col-lg-7 text-center">
        <span class="section-label reveal">// contact</span>
        <h2 class="section-title reveal">Let's Work Together</h2>
        <div class="section-divider mx-auto reveal"></div>
        <p class="section-desc mx-auto reveal">
          Have a project in mind? Want to collaborate, or just say hi?
          Drop me a message and I'll get back to you within 24 hours.
        </p>
      </div>
    </div>

    <div class="row g-4">

      <!-- LEFT: Contact Info -->
      <div class="col-lg-4 reveal">
        <div class="contact-info-card">

          <h3 style="font-size:1rem;font-weight:700;color:var(--text-primary);margin-bottom:1.5rem;">
            Contact Information
          </h3>

          <?php
          $contact_info = [
              ['icon' => 'envelope-fill',   'label' => 'Email',    'value' => 'egnio.ayessa@dnsc.edu.ph', 'href' => 'mailto:egnio.ayessa@dnsc.edu.ph'],
              ['icon' => 'telephone-fill',  'label' => 'Phone',    'value' => '09914894028',               'href' => 'tel:+639914894028'],
              ['icon' => 'geo-alt-fill',    'label' => 'Location', 'value' => 'Prk. 13 Ilang, Davao City','href' => null],
              ['icon' => 'clock-fill',      'label' => 'Response', 'value' => 'Within 24 hours',           'href' => null],
          ];
          foreach ($contact_info as $item): ?>
            <div class="contact-info-item">
              <div class="contact-icon-wrap">
                <i class="bi bi-<?= $item['icon'] ?> text-white"></i>
              </div>
              <div>
                <div class="contact-info-label"><?= htmlspecialchars($item['label']) ?></div>
                <?php if ($item['href']): ?>
                  <a href="<?= htmlspecialchars($item['href']) ?>"
                     class="contact-info-value text-decoration-none"
                     style="color:var(--text-primary);"
                  ><?= htmlspecialchars($item['value']) ?></a>
                <?php else: ?>
                  <div class="contact-info-value"><?= htmlspecialchars($item['value']) ?></div>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>

          <!-- Social links repeated in contact -->
          <div class="mt-4 pt-3" style="border-top:1px solid var(--border-subtle);">
            <div style="font-size:0.75rem;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:1rem;">Follow Me</div>
            <div class="d-flex gap-2">
              <a href="https://github.com/"   target="_blank" rel="noopener" class="social-btn" id="contactGithub"   aria-label="GitHub"><i class="bi bi-github"></i></a>
              <a href="https://linkedin.com/" target="_blank" rel="noopener" class="social-btn" id="contactLinkedIn" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
              <a href="https://twitter.com/"  target="_blank" rel="noopener" class="social-btn" id="contactTwitter"  aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
              <a href="https://dribbble.com/" target="_blank" rel="noopener" class="social-btn" id="contactDribbble" aria-label="Dribbble"><i class="bi bi-dribbble"></i></a>
            </div>
          </div>

        </div><!-- /.contact-info-card -->
      </div><!-- /.col (info) -->


      <!-- RIGHT: Contact Form -->
      <div class="col-lg-8 reveal">
        <div class="contact-form-card">

          <!-- Flash messages from contact-handler.php -->
          <?php if ($contact_status === 'success' && $contact_message): ?>
            <div class="alert-custom alert-success-custom auto-dismiss mb-4" role="alert" id="contactSuccessAlert">
              <i class="bi bi-check-circle-fill fs-5"></i>
              <div>
                <strong>Message Sent!</strong><br>
                <span style="font-size:0.88rem;"><?= htmlspecialchars($contact_message) ?></span>
              </div>
            </div>
          <?php elseif ($contact_status === 'error' && isset($contact_errors['general'])): ?>
            <div class="alert-custom alert-error-custom auto-dismiss mb-4" role="alert" id="contactErrorAlert">
              <i class="bi bi-exclamation-triangle-fill fs-5"></i>
              <div><?= htmlspecialchars($contact_errors['general']) ?></div>
            </div>
          <?php endif; ?>

          <!-- The Contact Form -->
          <form
            method="POST"
            action="contact-handler.php"
            id="contactForm"
            novalidate
            aria-label="Contact form"
          >
            <!-- Honeypot anti-spam (hidden from humans) -->
            <div style="display:none;" aria-hidden="true">
              <label for="website">Leave this blank</label>
              <input type="text" name="website" id="website" tabindex="-1" autocomplete="off" />
            </div>

            <div class="row g-3">

              <!-- Name -->
              <div class="col-sm-6">
                <label for="contactName" class="form-label-custom">
                  Full Name <span style="color:var(--accent-blue);">*</span>
                </label>
                <input
                  type="text"
                  class="form-control form-control-custom <?= isset($contact_errors['name']) ? 'is-invalid' : '' ?>"
                  id="contactName"
                  name="name"
                  placeholder="Ayessa Cruz"
                  value="<?= htmlspecialchars($contact_old['name'] ?? '') ?>"
                  required
                  minlength="2"
                  maxlength="80"
                  autocomplete="name"
                />
                <?php if (isset($contact_errors['name'])): ?>
                  <div class="invalid-feedback" style="color:#fca5a5;font-size:0.8rem;margin-top:0.3rem;">
                    <i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($contact_errors['name']) ?>
                  </div>
                <?php else: ?>
                  <div class="invalid-feedback">Please enter your full name.</div>
                <?php endif; ?>
              </div>

              <!-- Email -->
              <div class="col-sm-6">
                <label for="contactEmail" class="form-label-custom">
                  Email Address <span style="color:var(--accent-blue);">*</span>
                </label>
                <input
                  type="email"
                  class="form-control form-control-custom <?= isset($contact_errors['email']) ? 'is-invalid' : '' ?>"
                  id="contactEmail"
                  name="email"
                  placeholder="you@example.com"
                  value="<?= htmlspecialchars($contact_old['email'] ?? '') ?>"
                  required
                  maxlength="254"
                  autocomplete="email"
                />
                <?php if (isset($contact_errors['email'])): ?>
                  <div class="invalid-feedback" style="color:#fca5a5;font-size:0.8rem;margin-top:0.3rem;">
                    <i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($contact_errors['email']) ?>
                  </div>
                <?php else: ?>
                  <div class="invalid-feedback">Please enter a valid email address.</div>
                <?php endif; ?>
              </div>

              <!-- Subject -->
              <div class="col-12">
                <label for="contactSubject" class="form-label-custom">
                  Subject <span style="color:var(--accent-blue);">*</span>
                </label>
                <input
                  type="text"
                  class="form-control form-control-custom <?= isset($contact_errors['subject']) ? 'is-invalid' : '' ?>"
                  id="contactSubject"
                  name="subject"
                  placeholder="Project Inquiry / Collaboration / Just Saying Hi…"
                  value="<?= htmlspecialchars($contact_old['subject'] ?? '') ?>"
                  required
                  maxlength="150"
                />
                <?php if (isset($contact_errors['subject'])): ?>
                  <div class="invalid-feedback" style="color:#fca5a5;font-size:0.8rem;margin-top:0.3rem;">
                    <i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($contact_errors['subject']) ?>
                  </div>
                <?php else: ?>
                  <div class="invalid-feedback">Please provide a subject.</div>
                <?php endif; ?>
              </div>

              <!-- Message -->
              <div class="col-12">
                <label for="contactMessage" class="form-label-custom">
                  Message <span style="color:var(--accent-blue);">*</span>
                </label>
                <textarea
                  class="form-control form-control-custom <?= isset($contact_errors['message']) ? 'is-invalid' : '' ?>"
                  id="contactMessage"
                  name="message"
                  rows="5"
                  placeholder="Tell me about your project, idea, or just drop a hello…"
                  required
                  minlength="10"
                  maxlength="3000"
                ><?= htmlspecialchars($contact_old['message'] ?? '') ?></textarea>
                <?php if (isset($contact_errors['message'])): ?>
                  <div class="invalid-feedback" style="color:#fca5a5;font-size:0.8rem;margin-top:0.3rem;">
                    <i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($contact_errors['message']) ?>
                  </div>
                <?php else: ?>
                  <div class="invalid-feedback">Please write a message (at least 10 characters).</div>
                <?php endif; ?>
                <!-- Character counter -->
                <div style="font-size:0.75rem;color:var(--text-muted);text-align:right;margin-top:0.4rem;" id="charCounter">0 / 3000</div>
              </div>

              <!-- Submit -->
              <div class="col-12 d-flex align-items-center gap-3 pt-1">
                <button
                  type="submit"
                  class="btn-primary-custom"
                  id="contactSubmitBtn"
                  style="border:none;cursor:pointer;"
                >
                  <i class="bi bi-send-fill"></i> Send Message
                </button>
                <span style="font-size:0.8rem;color:var(--text-muted);">
                  <i class="bi bi-shield-lock-fill me-1" style="color:var(--accent-blue);"></i>
                  Your data is safe and never shared.
                </span>
              </div>

            </div><!-- /.row (form fields) -->
          </form><!-- /#contactForm -->

        </div><!-- /.contact-form-card -->
      </div><!-- /.col (form) -->

    </div><!-- /.row -->
  </div><!-- /.container -->
</section>
<!-- END CONTACT -->

<!-- Inline script for character counter -->
<script>
  (function() {
    const msg     = document.getElementById('contactMessage');
    const counter = document.getElementById('charCounter');
    if (!msg || !counter) return;
    const update = () => {
      const len = msg.value.length;
      counter.textContent = len + ' / 3000';
      counter.style.color = len > 2800 ? 'var(--accent-purple)' : 'var(--text-muted)';
    };
    msg.addEventListener('input', update);
    update();
  })();
</script>

<?php require_once 'components/footer.php'; ?>
