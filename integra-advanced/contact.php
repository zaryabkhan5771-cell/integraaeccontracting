<?php
$pageTitle = "Get a Quote | Contact INTEGRA AEC CONTRACTING — Karachi";
$pageDesc  = "Get a quote for your office fit-out, banking fit-out, commercial building or turnkey Civil & MEP project in Karachi, Lahore or Islamabad. WhatsApp 0333 3160916.";
$active = "contact";
include __DIR__ . '/inc/header.php';
?>
<main>
  <section class="page-hero">
    <div class="ph-bg" style="background-image:url('assets/img/original/hero-office.jpg')"></div>
    <div class="container">
      <div class="breadcrumb"><a href="index.php">Home</a> / Contact</div>
      <h1>Get a Quote</h1>
      <p>Tell us about your project — we respond on WhatsApp and email during business hours.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="contact-grid">
        <div class="reveal">
          <div class="form-success" id="formSuccess">✓ Your enquiry is ready. Complete the WhatsApp or email action to send it.</div>
          <form class="form" id="quote-form" data-wa="923333160916" data-email="Integraaeccontracting@gmail.com" novalidate>
            <h2 style="font-size:1.6rem;margin-bottom:8px">Request a Quote</h2>
            <p style="color:var(--muted);margin-bottom:24px">Fill the form and send it directly to our WhatsApp or email.</p>
            <div class="row">
              <div class="field"><label for="f-name">Your Name *</label><input id="f-name" name="name" required placeholder="Full name"><span class="err">Please enter your name.</span></div>
              <div class="field"><label for="f-phone">Phone / WhatsApp *</label><input id="f-phone" name="phone" type="tel" required placeholder="03XX XXXXXXX"><span class="err">Please enter a contact number.</span></div>
            </div>
            <div class="field"><label for="f-email">Email</label><input id="f-email" name="email" type="email" placeholder="you@company.com"><span class="err">Please enter a valid email.</span></div>
            <div class="row">
              <div class="field"><label for="f-service">Service Required *</label><select id="f-service" name="service" required><option value="">Select a service</option><option>Corporate Office Fit-Outs</option><option>Banking Sector Fit-Outs</option><option>Commercial Buildings</option><option>Turnkey Civil &amp; MEP</option><option>Other</option></select><span class="err">Please select a service.</span></div>
              <div class="field"><label for="f-city">Project City *</label><select id="f-city" name="city" required><option value="">Select city</option><option>Karachi</option><option>Lahore</option><option>Islamabad</option><option>Other</option></select><span class="err">Please select a city.</span></div>
            </div>
            <div class="field"><label for="f-msg">Project Details *</label><textarea id="f-msg" name="message" rows="5" required placeholder="Project type, approximate area (sq. ft.), location and timeline..."></textarea><span class="err">Please enter your project details.</span></div>
            <div class="form-btns"><button type="submit" class="btn btn-gold">Send via WhatsApp</button><button type="button" class="btn btn-ghost" id="send-email">Send via Email</button></div>
            <p class="form-note">By sending this form you agree that we may contact you about your project enquiry. See our <a href="privacy.php">Privacy Policy</a>.</p>
          </form>
        </div>

        <div class="info-card reveal" data-d="1">
          <div class="info-row"><span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 21s7-6.3 7-11a7 7 0 1 0-14 0c0 4.7 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><div><h4>Office Address</h4><p>Plot 189A, Sector 6G, Mehran Town, Korangi Industrial Area, Karachi, Pakistan</p></div></div>
          <div class="info-row"><span class="ico"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 0 0 4.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2zm5.8 14.13c-.24.68-1.42 1.31-1.96 1.36-.5.05-1.14.07-1.84-.12-.42-.13-.97-.31-1.66-.61-2.92-1.27-4.82-4.21-4.97-4.41-.15-.2-1.21-1.61-1.21-3.07 0-1.46.76-2.18 1.03-2.48.27-.3.59-.37.79-.37.2 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.83 2 .9 2.15.07.15.12.32.02.52-.1.2-.15.32-.3.49-.15.17-.31.38-.45.51-.15.15-.3.31-.13.6.17.3.77 1.27 1.66 2.06 1.14 1.01 2.1 1.32 2.4 1.47.3.15.48.12.65-.08.17-.2.71-.83.9-1.11.19-.29.38-.24.64-.14.26.1 1.65.78 1.93.92.29.14.48.21.55.33.07.12.07.69-.17 1.37z"/></svg></span><div><h4>WhatsApp</h4><a href="https://wa.me/923333160916" target="_blank" rel="noopener">0333 3160916</a><p style="color:var(--muted);font-size:13.5px">Fastest way to reach us</p></div></div>
          <div class="info-row"><span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span><div><h4>Call Us</h4><a href="tel:+923213381083">0321 3381083</a></div></div>
          <div class="info-row"><span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span><div><h4>Email</h4><a href="mailto:Integraaeccontracting@gmail.com">Integraaeccontracting@gmail.com</a></div></div>
          <div class="info-row" style="border-top:1px solid var(--line);padding-top:20px"><span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M9 3 3 6v15l6-3 6 3 6-3V3l-6 3-6-3Z"/><path d="M9 3v15M15 6v15"/></svg></span><div><h4>Service Areas</h4><p>Karachi &middot; Lahore &middot; Islamabad</p></div></div>
        </div>
      </div>
    </div>
  </section>

  <section class="section alt">
    <div class="container">
      <div class="section-head reveal"><span class="kicker center">Common Questions</span><h2 class="section-title">Frequently Asked Questions</h2></div>
      <div class="faq reveal">
        <div class="faq-item"><button class="faq-q">What services does INTEGRA AEC CONTRACTING offer? <span class="pm">+</span></button><div class="faq-a"><p>INTEGRA AEC CONTRACTING offers four core services: corporate office fit-outs, banking sector fit-outs, commercial building construction, and turnkey Civil &amp; MEP contracting. All civil, MEP and interior scope is managed by one accountable team, from site survey to final handover.</p></div></div>
        <div class="faq-item"><button class="faq-q">Which cities do you serve? <span class="pm">+</span></button><div class="faq-a"><p>We are based in Korangi Industrial Area, Karachi, and deliver projects in Karachi, Lahore and Islamabad.</p></div></div>
        <div class="faq-item"><button class="faq-q">How is the cost of an office or banking fit-out calculated? <span class="pm">+</span></button><div class="faq-a"><p>Fit-out cost depends on the covered area, scope of civil and MEP work, materials and finishing level. We first survey your site, then prepare a clear, itemised quotation for your approval before any work begins — so you know exactly what you are paying for.</p></div></div>
        <div class="faq-item"><button class="faq-q">How long does a fit-out project take? <span class="pm">+</span></button><div class="faq-a"><p>The timeline depends on the size and complexity of the project. After the site survey we agree a realistic schedule with you and execute in supervised stages, with quality checks at every stage and a clean, ready-to-use handover.</p></div></div>
        <div class="faq-item"><button class="faq-q">What does turnkey Civil &amp; MEP mean? <span class="pm">+</span></button><div class="faq-a"><p>Turnkey means one contractor takes complete responsibility for your project — civil works, electrical, plumbing, HVAC and finishes — and hands over a ready-to-use space. With INTEGRA you have a single point of responsibility instead of coordinating multiple vendors yourself.</p></div></div>
        <div class="faq-item"><button class="faq-q">How do I get a quote for my project? <span class="pm">+</span></button><div class="faq-a"><p>Message us on WhatsApp at 0333 3160916, call 0321 3381083, or fill the Get a Quote form on our contact page with your project type, city and approximate area. We will discuss your requirement and arrange a site survey.</p></div></div>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/inc/footer.php'; ?>
