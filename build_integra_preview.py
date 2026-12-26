from pathlib import Path
import html
import json
import re
import shutil

ROOT = Path('/home/user/integra-advanced')
OUT = ROOT / 'preview'
SITE = 'https://www.integraaeccontracting.pk/'

if OUT.exists():
    shutil.rmtree(OUT)
OUT.mkdir(parents=True)
shutil.copytree(ROOT / 'assets', OUT / 'assets')
projects = json.loads((ROOT / 'inc/projects.json').read_text())


def strip_initial_php(source):
    return re.sub(r'\A\s*<\?php.*?\?>', '', source, count=1, flags=re.S)


def php_vars(path):
    source = path.read_text()
    values = {}
    for key in ('pageTitle', 'pageDesc', 'active', 'heroImage', 'city', 'intro', 'note'):
        match = re.search(r'^\$' + re.escape(key) + r'\s*=\s*"(.*)";', source, re.M)
        if match:
            value = match.group(1)
            values[key] = value.replace('\\"', '"').replace('\\\\', '\\')
    return values


def render_header(title, desc, active, page_url, og_image='assets/img/original/hero-office.jpg'):
    source = strip_initial_php((ROOT / 'inc/header.php').read_text())
    replacements = {
        '<?php echo htmlspecialchars($pageTitle); ?>': html.escape(title, quote=True),
        '<?php echo htmlspecialchars($pageDesc); ?>': html.escape(desc, quote=True),
        '<?php echo htmlspecialchars($pageUrl); ?>': html.escape(page_url, quote=True),
        '<?php echo $siteUrl; ?>': SITE,
        '<?php echo htmlspecialchars($siteUrl . $ogImage); ?>': html.escape(SITE + og_image, quote=True),
    }
    for old, new in replacements.items():
        source = source.replace(old, new)
    for key in ('home', 'about', 'services', 'projects', 'contact'):
        old = "<?php echo $active=='" + key + "'?'active':''; ?>"
        source = source.replace(old, 'active' if active == key else '')
    if '<?php' in source:
        raise RuntimeError('Unrendered PHP in header')
    return source


def render_footer():
    source = strip_initial_php((ROOT / 'inc/footer.php').read_text())
    if '<?php' in source:
        raise RuntimeError('Unrendered PHP in footer')
    return source


def rewrite_links(source):
    def replace(match):
        url = match.group(1)
        if url.startswith(('http://', 'https://', 'mailto:', 'tel:', '#')):
            return match.group(0)
        match_project = re.fullmatch(r'project\.php\?slug=([a-z0-9-]+)', url)
        if match_project:
            url = 'project-' + match_project.group(1) + '.html'
        else:
            url = url.replace('.php', '.html')
        return 'href="' + url + '"'
    return re.sub(r'href="([^"]+)"', replace, source)


def write_page(filename, source):
    source = rewrite_links(source)
    (OUT / filename).write_text(source)


def render_regular(filename):
    path = ROOT / filename
    values = php_vars(path)
    body = strip_initial_php(path.read_text())
    body = body.replace("<?php include __DIR__ . '/inc/footer.php'; ?>", '')
    if '<?php' in body:
        raise RuntimeError(f'Unrendered PHP in {filename}')
    page_url = SITE if filename == 'index.php' else SITE + filename
    source = render_header(values['pageTitle'], values['pageDesc'], values.get('active', ''), page_url)
    source += body + render_footer()
    write_page(filename.replace('.php', '.html'), source)


for filename in ('index.php', 'services.php', 'projects.php', 'about.php', 'contact.php', 'privacy.php'):
    render_regular(filename)


def render_city(filename):
    values = php_vars(ROOT / filename)
    source = strip_initial_php((ROOT / 'inc/city.php').read_text())
    source = source.replace("<?php include __DIR__ . '/footer.php'; ?>", '')
    replacements = {
        '<?php echo $heroImage; ?>': values['heroImage'],
        '<?php echo $city; ?>': html.escape(values['city']),
        '<?php echo $intro; ?>': values['intro'],
        '<?php echo $note; ?>': values['note'],
    }
    for old, new in replacements.items():
        source = source.replace(old, new)
    if '<?php' in source:
        raise RuntimeError(f'Unrendered PHP in city template for {filename}')
    page_url = SITE if filename == 'index.php' else SITE + filename
    output = render_header(values['pageTitle'], values['pageDesc'], values.get('active', ''), page_url)
    output += source + render_footer()
    write_page(filename.replace('.php', '.html'), output)


for filename in ('karachi.php', 'lahore.php', 'islamabad.php'):
    render_city(filename)


def e(value):
    return html.escape(str(value), quote=True)


def render_project(slug):
    p = projects[slug]
    paragraphs = '\n'.join(
        f'          <p style="color:var(--muted);font-size:16.5px;margin-top:16px">{e(paragraph)}</p>'
        for paragraph in p['desc']
    )
    scope = '\n'.join(
        '            <li><span class="ck"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12 4 4 10-10"/></svg></span>' + e(item) + '</li>'
        for item in p['scope']
    )
    gallery = ''
    if p['gallery']:
        images = '\n'.join(
            f'            <div class="g" style="background-image:url(\'{e(image)}\')"></div>'
            for image in p['gallery']
        )
        gallery = f'''          <h3 style="margin-top:34px;font-size:22px">Project Gallery</h3>
          <div class="gallery">
{images}
          </div>'''
    other_cards = []
    for other_slug, other in projects.items():
        if other_slug == slug:
            continue
        if len(other_cards) >= 6:
            break
        other_cards.append(f'''        <a href="project.php?slug={e(other_slug)}" class="proj reveal">
          <div class="ph" style="background-image:url('{e(other['img'])}')"></div>
          <div class="meta">
            <span class="tag">{e(other['cat'])} &middot; {e(other['loc'])}</span>
            <h3>{e(other['title'])}</h3>
            <span class="view">View Details <span class="btn-arrow">&rarr;</span></span>
          </div>
        </a>''')
    body = f'''<main>
  <section class="page-hero" style="padding-bottom:40px">
    <div class="container"><div class="breadcrumb"><a href="index.php">Home</a> / <a href="projects.php">Projects</a> / {e(p['title'])}</div></div>
  </section>
  <section class="section" style="padding-top:30px">
    <div class="container">
      <div class="proj-hero reveal">
        <div class="ph" style="background-image:url('{e(p['img'])}')"></div>
        <div class="meta"><span class="tag">{e(p['cat'])} &middot; {e(p['loc'])}</span><h1>{e(p['title'])}</h1></div>
      </div>
      <div class="proj-detail-grid" style="margin-top:60px">
        <div class="reveal">
          <span class="kicker">Project Details</span>
          <h2 class="section-title" style="font-size:30px">{e(p['role'])}</h2>
{paragraphs}
          <h3 style="margin-top:34px;font-size:22px">Scope of Work</h3>
          <ul class="scope-list">
{scope}
          </ul>
{gallery}
          <p style="color:var(--muted-2);font-size:13px;margin-top:14px">{e(p['note'])}</p>
        </div>
        <aside class="reveal" data-d="1">
          <div class="side-card">
            <h4>Project at a Glance</h4>
            <div class="row"><span>Category</span><b>{e(p['cat'])}</b></div>
            <div class="row"><span>Location</span><b>{e(p['loc'])}</b></div>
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
      <div class="section-head reveal"><span class="kicker center">More Project Areas</span><h2 class="section-title">Other Projects</h2></div>
      <div class="grid grid-3">
{chr(10).join(other_cards)}
      </div>
      <div style="text-align:center;margin-top:40px" class="reveal"><a href="projects.php" class="btn btn-ghost">View All Projects <span class="btn-arrow">&rarr;</span></a></div>
    </div>
  </section>
  <section class="section" style="padding-top:20px">
    <div class="container"><div class="cta reveal"><h2>Planning a project in Karachi, Lahore or Islamabad?</h2><p>Talk directly with our team about your office fit-out, banking branch, commercial building or turnkey Civil &amp; MEP requirement.</p><div class="cta-actions"><a href="contact.php" class="btn btn-gold">Get a Quote <span class="btn-arrow">&rarr;</span></a><a href="https://wa.me/923333160916" target="_blank" rel="noopener" class="btn btn-ghost">WhatsApp Us</a></div></div></div>
  </section>
</main>
'''
    output = render_header(p['title'] + ' | Projects — INTEGRA AEC CONTRACTING', p['desc'][0][:152] + '...', 'projects', SITE + 'project.php?slug=' + slug, p['img'])
    output += body + render_footer()
    write_page('project-' + slug + '.html', output)


for slug in projects:
    render_project(slug)

# A static admin preview makes the login design inspectable; authentication requires PHP hosting.
admin = OUT / 'admin'
admin.mkdir()
(admin / 'index.html').write_text('''<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Admin Login — INTEGRA Admin</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="admin-body"><main class="admin-wrap"><img src="../assets/img/logo-icon.png" alt="INTEGRA AEC CONTRACTING" style="width:58px;height:58px;object-fit:contain;margin:0 auto 22px;filter:grayscale(1) brightness(1.65)"><span class="kicker center">INTEGRA Admin</span><h1>Admin Login</h1><p>Manage your website content, services, projects and SEO.</p><div class="admin-error">Static preview only. PHP authentication is required on your hosting server.</div><form class="form" onsubmit="return false"><div class="field"><label for="f-login">Username or email</label><input id="f-login" type="text"></div><div class="field"><label for="f-password">Password</label><input id="f-password" type="password"></div><button class="btn btn-gold" type="button" style="width:100%;justify-content:center">Log In</button></form><p class="form-note" style="margin-top:18px"><a href="../index.html">Back to website preview</a></p></main></body></html>''')

for name in ('robots.txt', 'sitemap.xml'):
    shutil.copy2(ROOT / name, OUT / name)

print('Static mirror created:', OUT)
print('HTML pages:', len(list(OUT.rglob('*.html'))))
