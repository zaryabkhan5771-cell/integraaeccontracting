<?php
/* Project detail page — data-driven by ?slug=, using the shared project JSON. */
$projects = json_decode(file_get_contents(__DIR__ . '/inc/projects.json'), true);
$slug = isset($_GET['slug']) ? preg_replace('/[^a-z0-9\-]/', '', $_GET['slug']) : '';
if (!isset($projects[$slug])) { $slug = 'premium-office-fit-out-lahore'; }
$p = $projects[$slug];

$pageTitle = $p['title'] . ' | Projects — INTEGRA AEC CONTRACTING';
$pageDesc  = substr($p['desc'][0], 0, 152) . '...';
$ogImage = $p['img'];
$active = 'projects';
include __DIR__ . '/inc/header.php';

function project_e($value) {
  return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<main>
  <section class="page-hero" style="padding-bottom:40px">
    <div class="container">
      <div class="breadcrumb"><a href="index.php">Home</a> / <a href="projects.php">Projects</a> / <?php echo project_e($p['title']); ?></div>
    </div>
  </section>

  <section class="section" style="padding-top:30px">
    <div class="container">
      <div class="proj-hero reveal">
        <div class="ph" style="background-image:url('<?php echo project_e($p['img']); ?>')"></div>
        <div class="meta">
          <span class="tag"><?php echo project_e($p['cat']); ?> &middot; <?php echo project_e($p['loc']); ?></span>
          <h1><?php echo project_e($p['title']); ?></h1>
        </div>
      </div>

      <div class="proj-detail-grid" style="margin-top:60px">
        <div class="reveal">
          <span class="kicker">Project Details</span>
          <h2 class="section-title" style="font-size:30px"><?php echo project_e($p['role']); ?></h2>
          <?php foreach ($p['desc'] as $paragraph): ?>
          <p style="color:var(--muted);font-size:16.5px;margin-top:16px"><?php echo project_e($paragraph); ?></p>
          <?php endforeach; ?>

          <h3 style="margin-top:34px;font-size:22px">Scope of Work</h3>
          <ul class="scope-list">
            <?php foreach ($p['scope'] as $s): ?>
            <li><span class="ck"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 4 4 10-10"/></svg></span><?php echo project_e($s); ?></li>
            <?php endforeach; ?>
          </ul>

          <?php if (!empty($p['gallery'])): ?>
          <h3 style="margin-top:34px;font-size:22px">Project Gallery</h3>
          <div class="gallery">
            <?php foreach ($p['gallery'] as $g): ?>
            <div class="g" style="background-image:url('<?php echo project_e($g); ?>')"></div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
          <p style="color:var(--muted-2);font-size:13px;margin-top:14px"><?php echo project_e($p['note']); ?></p>
        </div>

        <aside class="reveal" data-d="1">
          <div class="side-card">
            <h4>Project at a Glance</h4>
            <div class="row"><span>Category</span><b><?php echo project_e($p['cat']); ?></b></div>
            <div class="row"><span>Location</span><b><?php echo project_e($p['loc']); ?></b></div>
            <div class="row"><span>Delivery</span><b>Turnkey</b></div>
            <div class="row"><span>Responsibility</span><b>Single point</b></div>
            <a href="contact.php" class="btn btn-gold" style="width:100%;justify-content:center;margin-top:22px">Discuss a Similar Project <span class="btn-arrow">&rarr;</span></a>
            <a href="https://wa.me/923333160916" target="_blank" rel="noopener" class="btn btn-ghost" style="width:100%;justify-content:center;margin-top:12px">WhatsApp Us</a>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <section class="section alt">
    <div class="container">
      <div class="section-head reveal">
        <span class="kicker center">More Project Areas</span>
        <h2 class="section-title">Other Projects</h2>
      </div>
      <div class="grid grid-3">
        <?php
        $i = 0;
        foreach ($projects as $s => $o) {
          if ($s === $slug) continue;
          if ($i >= 6) break;
          $i++;
        ?>
        <a href="project.php?slug=<?php echo project_e($s); ?>" class="proj reveal">
          <div class="ph" style="background-image:url('<?php echo project_e($o['img']); ?>')"></div>
          <div class="meta">
            <span class="tag"><?php echo project_e($o['cat']); ?> &middot; <?php echo project_e($o['loc']); ?></span>
            <h3><?php echo project_e($o['title']); ?></h3>
            <span class="view">View Details <span class="btn-arrow">&rarr;</span></span>
          </div>
        </a>
        <?php } ?>
      </div>
      <div style="text-align:center;margin-top:40px" class="reveal">
        <a href="projects.php" class="btn btn-ghost">View All Projects <span class="btn-arrow">&rarr;</span></a>
      </div>
    </div>
  </section>

  <section class="section" style="padding-top:20px">
    <div class="container">
      <div class="cta reveal">
        <h2>Planning a project in Karachi, Lahore or Islamabad?</h2>
        <p>Talk directly with our team about your office fit-out, banking branch, commercial building or turnkey Civil &amp; MEP requirement.</p>
        <div class="cta-actions">
          <a href="contact.php" class="btn btn-gold">Get a Quote <span class="btn-arrow">&rarr;</span></a>
          <a href="https://wa.me/923333160916" target="_blank" rel="noopener" class="btn btn-ghost">WhatsApp Us</a>
        </div>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/inc/footer.php'; ?>
