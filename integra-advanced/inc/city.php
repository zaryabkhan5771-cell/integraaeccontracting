<?php
/* Shared city-page template. City pages set: $city, $intro, $note (plus $pageTitle/$pageDesc/$active). */
include __DIR__ . '/header.php';
?>
<main>

  <!-- ===================== PAGE HERO ===================== -->
  <section class="page-hero">
    <div class="ph-bg" style="background-image:url('<?php echo $heroImage; ?>')"></div>
    <div class="container">
      <div class="breadcrumb"><a href="index.php">Home</a> / <?php echo $city; ?></div>
      <h1>Office Fit-Out &amp; Turnkey Contractor in <?php echo $city; ?></h1>
      <p><?php echo $intro; ?></p>
    </div>
  </section>

  <!-- ===================== SERVICES IN CITY ===================== -->
  <section class="section">
    <div class="container">
      <div class="section-head reveal">
        <span class="kicker center">Our Services in <?php echo $city; ?></span>
        <h2 class="section-title">What we deliver in <?php echo $city; ?></h2>
        <p class="section-sub">One accountable team for civil, MEP and interior fit-out scope — from site survey and itemised quotation to execution and handover.</p>
      </div>

      <div class="grid grid-4">
        <article class="card svc reveal">
          <div class="thumb" style="background-image:url('assets/img/original/service-office.jpg')"></div>
          <div class="body">
            <h3>Corporate Office Fit-Outs in <?php echo $city; ?></h3>
            <p>Modern workspaces designed for productivity, comfort and brand presence — from layout to final handover.</p>
            <a href="services.php#office" class="more">Learn More <span class="btn-arrow">&rarr;</span></a>
          </div>
        </article>
        <article class="card svc reveal" data-d="1">
          <div class="thumb" style="background-image:url('assets/img/original/service-bank.jpg')"></div>
          <div class="body">
            <h3>Banking Sector Fit-Outs in <?php echo $city; ?></h3>
            <p>Secure, functional and premium banking environments, delivered with the discipline banking projects demand.</p>
            <a href="services.php#banking" class="more">Learn More <span class="btn-arrow">&rarr;</span></a>
          </div>
        </article>
        <article class="card svc reveal" data-d="2">
          <div class="thumb" style="background-image:url('assets/img/original/service-commercial.jpg')"></div>
          <div class="body">
            <h3>Commercial Buildings in <?php echo $city; ?></h3>
            <p>Complete construction solutions for commercial developments, managed end to end under one roof.</p>
            <a href="services.php#commercial" class="more">Learn More <span class="btn-arrow">&rarr;</span></a>
          </div>
        </article>
        <article class="card svc reveal" data-d="3">
          <div class="thumb" style="background-image:url('assets/img/original/service-mep.jpg')"></div>
          <div class="body">
            <h3>Turnkey Civil &amp; MEP in <?php echo $city; ?></h3>
            <p>Complete civil works and MEP systems delivered seamlessly — one partner, one point of responsibility.</p>
            <a href="services.php#mep" class="more">Learn More <span class="btn-arrow">&rarr;</span></a>
          </div>
        </article>
      </div>

      <p style="text-align:center;color:var(--muted);font-size:16px;margin-top:40px;max-width:760px;margin-left:auto;margin-right:auto"><?php echo $note; ?></p>
    </div>
  </section>

  <!-- ===================== STATS ===================== -->
  <section class="section alt" style="padding:0">
    <div class="container">
      <div class="stats reveal">
        <div class="stat"><b data-count="4">4</b><span>Core Service Lines</span></div>
        <div class="stat"><b data-count="3">3</b><span>Cities — Karachi, Lahore, Islamabad</span></div>
        <div class="stat"><b>AEC&middot;MEP</b><span>Civil &amp; MEP Under One Roof</span></div>
        <div class="stat"><b data-count="1">1</b><span>Turnkey Partner, Start to Handover</span></div>
      </div>
    </div>
  </section>

  <!-- ===================== CTA ===================== -->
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
<?php include __DIR__ . '/footer.php'; ?>
