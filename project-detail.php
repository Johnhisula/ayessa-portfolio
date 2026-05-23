<?php
/**
 * project-detail.php
 * ───────────────────
 * Dynamic project detail page.
 * Reads the 'id' GET parameter, finds the matching project,
 * and renders its full details. Redirects to index.php if
 * the project is not found or the ID is invalid.
 */

session_start();

/* ══════════════════════════════════════════════════════════
   PROJECTS DATA — Loaded from shared file
   ══════════════════════════════════════════════════════════ */
require_once 'components/projects-data.php';

/* ══════════════════════════════════════════════════════════
   VALIDATE & FETCH PROJECT
   ══════════════════════════════════════════════════════════ */

// Sanitize the GET parameter — cast to int, default to 0
$requested_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Find the project with matching ID
$project = null;
foreach ($projects as $p) {
    if ((int)$p['id'] === (int)$requested_id) {
        $project = $p;
        break;
    }
}

// If not found, redirect home with a 303 (Post/Redirect/Get safe)
if (!$project) {
    $_SESSION['flash_error'] = 'Project not found. Please select a valid project.';
    header('Location: index.php#projects', true, 303);
    exit;
}

/* ── Find previous/next project for navigation ───────────── */
$project_ids   = array_column($projects, 'id');
$current_index = array_search($project['id'], $project_ids);
$prev_project  = ($current_index > 0) ? $projects[$current_index - 1] : null;
$next_project  = ($current_index < count($projects) - 1) ? $projects[$current_index + 1] : null;

/* ── Page Meta ───────────────────────────────────────────── */
$page_title       = htmlspecialchars($project['title']) . ' — Ayessa Cruz Portfolio';
$meta_description = htmlspecialchars($project['description']);
$active_page      = 'projects';

require_once 'components/header.php';
?>

<!-- ══════════════════════════════════════════════════════════
     DETAIL HERO SECTION
     ══════════════════════════════════════════════════════════ -->
<section class="detail-hero" aria-label="Project hero: <?= htmlspecialchars($project['title']) ?>">
  <div class="container">

    <!-- Back Navigation -->
    <a href="index.php#projects" class="btn-back" id="backToPortfolioBtn">
      <i class="bi bi-arrow-left-circle-fill"></i>
      Back to Portfolio
    </a>

    <div class="row align-items-center g-5">

      <!-- Left: Project Info -->
      <div class="col-lg-6">

        <!-- Category + Year Badge -->
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="tech-badge purple" style="font-size:0.75rem;padding:0.3rem 0.8rem;">
            <i class="bi bi-tag-fill me-1"></i><?= htmlspecialchars($project['category']) ?>
          </span>
          <span class="tech-badge cyan" style="font-size:0.75rem;padding:0.3rem 0.8rem;">
            <i class="bi bi-calendar3 me-1"></i><?= htmlspecialchars($project['year']) ?>
          </span>
        </div>

        <h1 class="section-title mb-3" style="font-size:clamp(1.6rem,4vw,2.4rem);">
          <?= htmlspecialchars($project['title']) ?>
        </h1>

        <p style="color:var(--text-secondary);font-size:1rem;line-height:1.8;margin-bottom:2rem;">
          <?= htmlspecialchars($project['long_description']) ?>
        </p>

        <!-- Project Meta Grid -->
        <div class="row g-3 mb-3">
          <?php
          $meta_items = [
              ['icon' => 'person-fill',   'label' => 'Role',     'value' => $project['role']],
              ['icon' => 'calendar-week', 'label' => 'Duration', 'value' => $project['duration']],
              ['icon' => 'folder-fill',   'label' => 'Category', 'value' => $project['category']],
              ['icon' => 'calendar3',     'label' => 'Year',     'value' => $project['year']],
          ];
          foreach ($meta_items as $m): ?>
            <div class="col-12 col-sm-6">
              <div style="background:var(--bg-card);border:1px solid var(--border-subtle);border-radius:var(--radius-sm);padding:0.9rem 1rem;">
                <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);font-weight:600;margin-bottom:0.3rem;">
                  <i class="bi bi-<?= $m['icon'] ?> me-1" style="color:var(--accent-blue);"></i><?= $m['label'] ?>
                </div>
                <div style="font-size:0.9rem;color:var(--text-primary);font-weight:600;"><?= htmlspecialchars($m['value']) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- CTA Buttons -->
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a
            href="<?= htmlspecialchars($project['live_link']) ?>"
            class="btn-primary-custom"
            target="_blank"
            rel="noopener noreferrer"
            id="detailLiveDemoBtn"
          >
            <i class="bi bi-box-arrow-up-right"></i> Live Demo
          </a>
          <a
            href="<?= htmlspecialchars($project['github_link']) ?>"
            class="btn-outline-custom"
            target="_blank"
            rel="noopener noreferrer"
            id="detailGithubBtn"
          >
            <i class="bi bi-github"></i> View Source
          </a>
        </div>

      </div><!-- /.col (info) -->

      <!-- Right: Project Thumbnail -->
      <div class="col-lg-6">
        <div class="detail-img-wrap">
          <?php if (!empty($project['image']) && file_exists($project['image'])): ?>
            <img
              src="<?= htmlspecialchars($project['image']) ?>"
              alt="Screenshot of <?= htmlspecialchars($project['title']) ?>"
              class="img-fluid w-100"
              style="display:block;"
              loading="eager"
            />
          <?php else: ?>
            <!-- Styled CSS placeholder for missing project image -->
            <div
              class="project-img-placeholder <?= htmlspecialchars($project['image_theme']) ?>"
              style="height:340px;border-radius:0;"
            >
              <span class="floating-code" style="top:12%;left:8%;">&lt;?php $project-&gt;render(); ?&gt;</span>
              <span class="floating-code" style="top:55%;right:6%;animation-delay:1.5s;">SELECT * FROM projects;</span>
              <span class="floating-code" style="bottom:18%;left:15%;animation-delay:3s;">const app = new App();</span>
              <span style="font-size:5rem;position:relative;z-index:1;filter:drop-shadow(0 0 30px rgba(79,142,247,0.6));">
                <?= $project['image_icon'] ?>
              </span>
              <span class="placeholder-label" style="color:var(--text-secondary);position:relative;z-index:1;font-size:0.85rem;">
                <?= htmlspecialchars($project['title']) ?>
              </span>
            </div>
          <?php endif; ?>
        </div>
      </div><!-- /.col (image) -->

    </div><!-- /.row -->
  </div><!-- /.container -->
</section>
<!-- END DETAIL HERO -->


<!-- ══════════════════════════════════════════════════════════
     DETAIL CONTENT SECTION
     ══════════════════════════════════════════════════════════ -->
<section class="detail-section" aria-label="Project details" style="background:var(--bg-secondary);">
  <div class="container">
    <div class="row g-4">

      <!-- LEFT: Key Highlights -->
      <div class="col-lg-7">

        <!-- Key Highlights -->
        <div class="detail-card reveal">
          <div class="detail-card-title">
            <i class="bi bi-stars me-2" style="color:var(--accent-blue);"></i>Key Highlights
          </div>
          <ul class="list-unstyled mb-0">
            <?php foreach ($project['highlights'] as $i => $highlight): ?>
              <li class="d-flex align-items-start gap-3 mb-3 <?= $i < count($project['highlights']) - 1 ? 'pb-3' : '' ?>"
                  style="<?= $i < count($project['highlights']) - 1 ? 'border-bottom:1px solid var(--border-subtle);' : '' ?>">
                <span style="
                  width:24px;height:24px;
                  border-radius:50%;
                  background:var(--accent-gradient);
                  display:flex;align-items:center;justify-content:center;
                  flex-shrink:0;
                  font-size:0.7rem;font-weight:700;color:#fff;
                  margin-top:2px;
                ">
                  <?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?>
                </span>
                <span style="color:var(--text-secondary);font-size:0.92rem;line-height:1.65;">
                  <?= htmlspecialchars($highlight) ?>
                </span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Challenges & Solutions -->
        <div class="detail-card reveal">
          <div class="detail-card-title">
            <i class="bi bi-puzzle-fill me-2" style="color:var(--accent-purple);"></i>Challenges & Solutions
          </div>
          <div style="
            background:rgba(168,85,247,0.06);
            border:1px solid rgba(168,85,247,0.2);
            border-radius:var(--radius-sm);
            padding:1.2rem 1.4rem;
          ">
            <p style="color:var(--text-secondary);font-size:0.92rem;line-height:1.75;margin:0;">
              <?= htmlspecialchars($project['challenges']) ?>
            </p>
          </div>
        </div>

      </div><!-- /.col (highlights) -->

      <!-- RIGHT: Sidebar info -->
      <div class="col-lg-5">

        <!-- Technologies Used -->
        <div class="detail-card reveal">
          <div class="detail-card-title">
            <i class="bi bi-code-slash me-2" style="color:var(--accent-cyan);"></i>Technologies Used
          </div>
          <div class="d-flex flex-wrap gap-2">
            <?php foreach ($project['technologies'] as $tech): ?>
              <span class="tech-badge <?= htmlspecialchars($tech['color']) ?>"
                    style="font-size:0.82rem;padding:0.4rem 0.85rem;">
                <?= htmlspecialchars($tech['name']) ?>
              </span>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Project Links -->
        <div class="detail-card reveal">
          <div class="detail-card-title">
            <i class="bi bi-link-45deg me-2" style="color:var(--accent-blue);"></i>Project Links
          </div>
          <div class="d-flex flex-column gap-2">
            <a
              href="<?= htmlspecialchars($project['live_link']) ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="d-flex align-items-center gap-3 text-decoration-none p-3"
              style="background:rgba(79,142,247,0.07);border:1px solid var(--border-accent);border-radius:var(--radius-sm);transition:all 0.2s;"
              id="detailSidebarLiveBtn"
              onmouseover="this.style.background='rgba(79,142,247,0.14)'"
              onmouseout="this.style.background='rgba(79,142,247,0.07)'"
            >
              <span style="width:36px;height:36px;background:var(--accent-gradient);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-globe2 text-white"></i>
              </span>
              <div>
                <div style="font-size:0.82rem;font-weight:600;color:var(--text-primary);">Live Demo</div>
                <div style="font-size:0.73rem;color:var(--text-muted);font-family:var(--font-code);">View running application</div>
              </div>
              <i class="bi bi-arrow-right ms-auto" style="color:var(--accent-blue);"></i>
            </a>

            <a
              href="<?= htmlspecialchars($project['github_link']) ?>"
              target="_blank"
              rel="noopener noreferrer"
              class="d-flex align-items-center gap-3 text-decoration-none p-3"
              style="background:rgba(219,39,119,0.03);border:1px solid var(--border-subtle);border-radius:var(--radius-sm);transition:all 0.2s;"
              id="detailSidebarGithubBtn"
              onmouseover="this.style.background='rgba(219,39,119,0.06)'"
              onmouseout="this.style.background='rgba(219,39,119,0.03)'"
            >
              <span style="width:36px;height:36px;background:rgba(219,39,119,0.08);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="bi bi-github" style="color:var(--text-primary);"></i>
              </span>
              <div>
                <div style="font-size:0.82rem;font-weight:600;color:var(--text-primary);">GitHub Repository</div>
                <div style="font-size:0.73rem;color:var(--text-muted);font-family:var(--font-code);">Browse source code</div>
              </div>
              <i class="bi bi-arrow-right ms-auto" style="color:var(--text-muted);"></i>
            </a>
          </div>
        </div>

        <!-- Share Project -->
        <div class="detail-card reveal">
          <div class="detail-card-title">
            <i class="bi bi-share-fill me-2" style="color:var(--accent-blue);"></i>Share This Project
          </div>
          <div class="d-flex gap-2">
            <?php
            $share_url  = urlencode('http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $_SERVER['REQUEST_URI']);
            $share_text = urlencode($project['title'] . ' — A project by Ayessa Cruz');
            $share_links = [
                ['icon' => 'twitter-x',  'label' => 'X (Twitter)', 'url' => "https://twitter.com/intent/tweet?text={$share_text}&url={$share_url}"],
                ['icon' => 'linkedin',   'label' => 'LinkedIn',    'url' => "https://linkedin.com/sharing/share-offsite/?url={$share_url}"],
                ['icon' => 'facebook',   'label' => 'Facebook',    'url' => "https://facebook.com/sharer/sharer.php?u={$share_url}"],
            ];
            foreach ($share_links as $share): ?>
              <a
                href="<?= $share['url'] ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="social-btn"
                aria-label="Share on <?= $share['label'] ?>"
                title="Share on <?= $share['label'] ?>"
              ><i class="bi bi-<?= $share['icon'] ?>"></i></a>
            <?php endforeach; ?>
          </div>
        </div>

      </div><!-- /.col (sidebar) -->

    </div><!-- /.row (detail content) -->
  </div><!-- /.container -->
</section>
<!-- END DETAIL CONTENT -->


<!-- ══════════════════════════════════════════════════════════
     PROJECT NAVIGATION — Previous / Next
     ══════════════════════════════════════════════════════════ -->
<?php if ($prev_project || $next_project): ?>
<section aria-label="Navigate to other projects" style="background:var(--bg-primary);padding:3rem 0;">
  <div class="container">
    <div class="row g-3">

      <!-- Previous -->
      <div class="col-md-6 col-12">
        <?php if ($prev_project): ?>
          <a
            href="project-detail.php?id=<?= (int)$prev_project['id'] ?>"
            class="d-flex align-items-center gap-3 text-decoration-none p-4"
            style="background:var(--bg-card);border:1px solid var(--border-subtle);border-radius:var(--radius-md);transition:all 0.3s;height:100%;"
            id="prevProjectBtn"
            onmouseover="this.style.borderColor='var(--border-accent)';this.style.transform='translateX(-4px)';"
            onmouseout="this.style.borderColor='var(--border-subtle)';this.style.transform='';"
          >
            <i class="bi bi-arrow-left-circle-fill fs-3" style="color:var(--accent-blue);flex-shrink:0;"></i>
            <div>
              <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);font-weight:600;">Previous</div>
              <div style="font-size:0.9rem;font-weight:600;color:var(--text-primary);margin-top:0.2rem;"><?= htmlspecialchars($prev_project['title']) ?></div>
            </div>
          </a>
        <?php endif; ?>
      </div>

      <!-- Next -->
      <div class="col-md-6 col-12">
        <?php if ($next_project): ?>
          <a
            href="project-detail.php?id=<?= (int)$next_project['id'] ?>"
            class="d-flex align-items-center justify-content-end gap-3 text-decoration-none p-4"
            style="background:var(--bg-card);border:1px solid var(--border-subtle);border-radius:var(--radius-md);transition:all 0.3s;height:100%;"
            id="nextProjectBtn"
            onmouseover="this.style.borderColor='var(--border-accent)';this.style.transform='translateX(4px)';"
            onmouseout="this.style.borderColor='var(--border-subtle)';this.style.transform='';"
          >
            <div class="text-end">
              <div style="font-size:0.72rem;text-transform:uppercase;letter-spacing:1px;color:var(--text-muted);font-weight:600;">Next</div>
              <div style="font-size:0.9rem;font-weight:600;color:var(--text-primary);margin-top:0.2rem;"><?= htmlspecialchars($next_project['title']) ?></div>
            </div>
            <i class="bi bi-arrow-right-circle-fill fs-3" style="color:var(--accent-blue);flex-shrink:0;"></i>
          </a>
        <?php endif; ?>
      </div>

    </div><!-- /.row -->

    <!-- Back to all projects -->
    <div class="text-center mt-4">
      <a href="index.php#projects" class="btn-outline-custom" id="backToAllProjectsBtn">
        <i class="bi bi-grid-3x3-gap-fill"></i> View All Projects
      </a>
    </div>

  </div><!-- /.container -->
</section>
<?php endif; ?>
<!-- END PROJECT NAVIGATION -->

<?php require_once 'components/footer.php'; ?>
