<?php
require_once 'db.php';
$pdo = get_pdo();

$projects = $pdo->query("SELECT * FROM portfolio ORDER BY id DESC")->fetchAll();
$services = $pdo->query("SELECT * FROM services ORDER BY id ASC")->fetchAll();
$packages = $pdo->query("SELECT * FROM packages ORDER BY id ASC")->fetchAll();

$domain = "www.ara-designstvm.com";
$whatsapp = "919876543210"; // Replace with your WhatsApp number
$email = "aradesignstvm@gmail.com";
$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ARA Designs TVM — Minimalist Websites &amp; Branding</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Noto+Sans+Malayalam:wght@400;500;600;700&family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <nav class="navbar navbar-expand-lg ara-nav fixed-top py-2">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 me-auto me-lg-0" href="#home">
        <span class="ara-logo-mark">A</span>
        <span class="d-flex flex-column lh-1">
          <span class="fw-bold" style="color:var(--brand-green)">ARA <span
              style="color:var(--brand-gold)">•</span></span>
          <small style="font-size:0.6rem;letter-spacing:0.14em;color:var(--text-muted)">DESIGNS TVM</small>
        </span>
      </a>
      <div class="d-flex align-items-center gap-2 order-lg-3">
        <div class="lang-pill">
          <button type="button" id="btn-en" class="active" onclick="setLang('en')">EN</button>
          <button type="button" id="btn-ml" onclick="setLang('ml')">മലയാളം</button>
        </div>
        <button class="navbar-toggler border-0 p-1" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"
          aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>
      <div class="collapse navbar-collapse justify-content-center order-lg-2" id="navMenu">
        <ul class="navbar-nav gap-lg-3 text-center py-3 py-lg-0">
          <li class="nav-item"><a class="nav-link" href="#home" data-en="Home" data-ml="ഹോം">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#portfolio" data-en="Portfolio"
              data-ml="പ്രോജക്റ്റുകൾ">Portfolio</a></li>
          <li class="nav-item"><a class="nav-link" href="#services" data-en="Services" data-ml="സേവനങ്ങൾ">Services</a>
          </li>
          <li class="nav-item"><a class="nav-link" href="#pricing" data-en="Pricing" data-ml="പ്ലാനുകൾ">Pricing</a></li>
          <li class="nav-item"><a class="nav-link" href="#about" data-en="About" data-ml="ഞങ്ങളെക്കുറിച്ച്">About</a>
          </li>
          <li class="nav-item"><a class="nav-link" href="#contact" data-en="Contact" data-ml="ബന്ധപ്പെടാം">Contact</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <?php if ($status === 'success'): ?>
    <div class="container mt-3">
      <div class="alert alert-success alert-dismissible fade show" data-en="Inquiry sent! Aruna A will reach out shortly."
        data-ml="നിങ്ങളുടെ സന്ദേശം ലഭിച്ചു! അരുണ എ ഉടൻ ബന്ധപ്പെടുന്നതാണ്.">
        Inquiry sent! Aruna A will reach out shortly.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    </div>
  <?php elseif ($status === 'error'): ?>
    <div class="container mt-3">
      <div class="alert alert-danger alert-dismissible fade show" data-en="Please enter your name and phone number."
        data-ml="ദയവായി നിങ്ങളുടെ പേരും ഫോൺ നമ്പറും നൽകുക.">
        Please enter your name and phone number.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    </div>
  <?php endif; ?>

  <section class="hero-dark text-center" id="home">
    <div class="container px-3 px-sm-4">
      <span class="hero-loc-pill d-inline-block mb-4" data-en="&#9679; Thiruvananthapuram, Kerala"
        data-ml="&#9679; തിരുവനന്തപുരം, കേരളം">&#9679; Thiruvananthapuram, Kerala</span>
      <h1 class="serif-font hero-title fw-bold mb-3" data-en="Minimalist Websites.<br>Budget-Friendly Pricing."
        data-ml="മികച്ച വെബ്സൈറ്റുകൾ.<br>കുറഞ്ഞ ചിലവിൽ.">Minimalist Websites.<br>Budget-Friendly Pricing.</h1>
      <p class="mx-auto mb-4" style="max-width:580px;color:rgba(255,255,255,0.82)"
        data-en="Clean, mobile-friendly website design and branding crafted to help small businesses, boutiques, and creators grow online—without agency price tags."
        data-ml="വലിയ ഏജൻസി നിരക്കുകളില്ലാതെ, ചെറുകിട ബിസിനസ്സുകൾക്കും ബോട്ടീക്കുകൾക്കും ക്രിയേറ്റർമാർക്കും ഓൺലൈനിൽ വളരാൻ സഹായിക്കുന്ന ആധുനിക വെബ് ഡിസൈനും ബ്രാൻഡിംഗും.">
        Clean, mobile-friendly website design and branding crafted to help small businesses, boutiques, and creators
        grow online—without agency price tags.
      </p>
      <div class="hero-actions d-flex justify-content-center flex-wrap gap-3 mb-5">
        <a href="#pricing" class="btn btn-light fw-semibold px-4 py-3"
          style="border-radius:10px;color:var(--brand-green)" data-en="View Packages" data-ml="പ്ലാനുകൾ കാണാം">View
          Packages</a>
        <a href="https://wa.me/<?= $whatsapp ?>" target="_blank" class="btn btn-gold" data-en="WhatsApp Me"
          data-ml="വാട്സ്ആപ്പ് ചെയ്യാം">WhatsApp Me</a>
      </div>
      <div class="hero-meta-line pt-4 d-flex justify-content-center flex-wrap gap-3 gap-md-4">
        <span data-en="&#10022; Mobile-First Design" data-ml="&#10022; മൊബൈൽ-ഫ്രണ്ട്‌ലി ഡിസൈൻ">&#10022; Mobile-First
          Design</span>
        <span data-en="&#10022; Fast Turnaround" data-ml="&#10022; വേഗത്തിലുള്ള ഡെലിവറി">&#10022; Fast Turnaround</span>
        <span data-en="&#10022; Honest Kerala Pricing" data-ml="&#10022; ബഡ്ജറ്റിനൊതുങ്ങുന്ന നിരക്കുകൾ">&#10022; Honest
          Kerala Pricing</span>
      </div>
    </div>
  </section>

  <section class="py-5 my-2 my-lg-3" id="portfolio">
    <div class="container px-3 px-sm-4">
      <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
          <span class="eyebrow" data-en="Featured Work" data-ml="പ്രധാന വർക്കുകൾ">Featured Work</span>
          <h2 class="serif-font section-title fw-bold mb-1" data-en="Selected Portfolio"
            data-ml="തിരഞ്ഞെടുത്ത പ്രോജക്റ്റുകൾ">Selected Portfolio</h2>
          <p class="text-muted mb-0"
            data-en="Explore sample websites, online stores, and brand identities tailored for growing businesses across Thiruvananthapuram and Kerala."
            data-ml="തിരുവനന്തപുരത്തും കേരളത്തിലുമുള്ള വളർന്നുവരുന്ന ബിസിനസ്സുകൾക്കായി ഒരുക്കിയ സാമ്പിൾ വെബ്സൈറ്റുകളും ബ്രാൻഡ് ഡിസൈനുകളും കാണാം.">
            Explore sample websites, online stores, and brand identities tailored for growing businesses across
            Thiruvananthapuram and Kerala.</p>
        </div>
        <div class="filter-scroll">
          <button class="filter-btn active" onclick="filterPortfolio('all', this)" data-en="All"
            data-ml="എല്ലാം">All</button>
          <button class="filter-btn" onclick="filterPortfolio('business', this)" data-en="Business Sites"
            data-ml="ബിസിനസ് സൈറ്റുകൾ">Business Sites</button>
          <button class="filter-btn" onclick="filterPortfolio('ecommerce', this)" data-en="E-Commerce"
            data-ml="ഇ-കൊമേഴ്സ്">E-Commerce</button>
          <button class="filter-btn" onclick="filterPortfolio('branding', this)" data-en="Logos & Branding"
            data-ml="ലോഗോ & ബ്രാൻഡിംഗ്">Logos &amp; Branding</button>
        </div>
      </div>

      <div class="row g-4">
        <?php foreach ($projects as $idx => $p): ?>
          <div class="col-12 col-md-6 col-lg-4 portfolio-item" data-cat="<?= htmlspecialchars($p['cat']) ?>">
            <div class="portfolio-card">
              <div class="portfolio-stage">
                <div class="mini-browser"
                  style="background:<?= htmlspecialchars($p['bg_color']) ?>;color:<?= htmlspecialchars($p['fg_color']) ?>">
                  <?php if (!empty($p['url'])): ?>
                    <div class="mini-bar">
                      <span class="dot" style="background:#ff5f56"></span>
                      <span class="dot" style="background:#ffbd2e"></span>
                      <span class="dot" style="background:#27c93f"></span>
                      <span class="ms-1 text-truncate"><?= htmlspecialchars($p['url']) ?></span>
                    </div>
                  <?php endif; ?>
                  <div class="p-4">
                    <div style="font-size:0.62rem;letter-spacing:0.14em;opacity:0.75;text-transform:uppercase">
                      <?= htmlspecialchars($p['eyebrow']) ?>
                    </div>
                    <div class="serif-font fw-bold fs-5 mt-1"><?= htmlspecialchars($p['hero_text']) ?></div>
                    <?php if (!empty($p['sub_text'])): ?>
                      <div style="font-size:0.72rem;opacity:0.8"><?= htmlspecialchars($p['sub_text']) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($p['cta_text'])): ?>
                      <span class="d-inline-block mt-3 px-3 py-1 rounded-2"
                        style="font-size:0.7rem;font-weight:600;background:<?= htmlspecialchars($p['cta_bg']) ?>;color:<?= htmlspecialchars($p['cta_fg']) ?>"><?= htmlspecialchars($p['cta_text']) ?></span>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
              <div class="p-4 d-flex flex-column flex-grow-1">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                  <span class="tag-pill" data-en="<?= htmlspecialchars($p['badge']) ?>"
                    data-ml="<?= htmlspecialchars($p['badge_ml']) ?>"><?= htmlspecialchars($p['badge']) ?></span>
                  <small class="text-muted text-end" data-en="<?= htmlspecialchars($p['loc']) ?>"
                    data-ml="<?= htmlspecialchars($p['loc_ml']) ?>"><?= htmlspecialchars($p['loc']) ?></small>
                </div>
                <h3 class="serif-font h5 fw-bold" data-en="<?= htmlspecialchars($p['title']) ?>"
                  data-ml="<?= htmlspecialchars($p['title_ml']) ?>"><?= htmlspecialchars($p['title']) ?></h3>
                <p class="text-muted small flex-grow-1" data-en="<?= htmlspecialchars($p['description']) ?>"
                  data-ml="<?= htmlspecialchars($p['description_ml']) ?>"><?= htmlspecialchars($p['description']) ?></p>
                <button class="btn-details" onclick="openProject(<?= $idx ?>)" data-en="View Details"
                  data-ml="കൂടുതൽ വിവരങ്ങൾ">View Details</button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="py-5" id="services">
    <div class="container px-3 px-sm-4">
      <div class="text-center mb-5">
        <span class="eyebrow" data-en="What We Offer" data-ml="ഞങ്ങളുടെ സേവനങ്ങൾ">What We Offer</span>
        <h2 class="serif-font section-title fw-bold" data-en="Design Services" data-ml="ഡിസൈൻ സേവനങ്ങൾ">Design Services
        </h2>
        <p class="text-muted" data-en="Thoughtful, minimalist digital services crafted to help your business grow."
          data-ml="നിങ്ങളുടെ ബിസിനസ്സ് വളർത്താൻ സഹായിക്കുന്ന ആധുനികവും ലളിതവുമായ ഡിജിറ്റൽ സേവനങ്ങൾ.">Thoughtful,
          minimalist digital services crafted to help your business grow.</p>
      </div>
      <div class="row g-4">
        <?php foreach ($services as $s): ?>
          <div class="col-12 col-md-4">
            <div class="service-card">
              <div class="service-icon"><?= htmlspecialchars($s['icon']) ?></div>
              <h3 class="serif-font h5 fw-bold" data-en="<?= htmlspecialchars($s['title']) ?>"
                data-ml="<?= htmlspecialchars($s['title_ml']) ?>"><?= htmlspecialchars($s['title']) ?></h3>
              <p class="text-muted small mb-0" data-en="<?= htmlspecialchars($s['description']) ?>"
                data-ml="<?= htmlspecialchars($s['description_ml']) ?>"><?= htmlspecialchars($s['description']) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="py-5" id="pricing">
    <div class="container px-3 px-sm-4">
      <div class="text-center mb-5">
        <span class="eyebrow" data-en="Affordable Plans" data-ml="ബഡ്ജറ്റ് പ്ലാനുകൾ">Affordable Plans</span>
        <h2 class="serif-font section-title fw-bold" data-en="Budget-Friendly Packages"
          data-ml="ബഡ്ജറ്റ്-ഫ്രണ്ട്‌ലി പാക്കേജുകൾ">Budget-Friendly Packages</h2>
        <p class="text-muted"
          data-en="Honest, transparent INR pricing crafted for small businesses and creators in Kerala."
          data-ml="കേരളത്തിലെ ചെറുകിട ബിസിനസ്സുകൾക്കും ക്രിയേറ്റർമാർക്കും താങ്ങാനാവുന്ന സുതാര്യമായ നിരക്കുകൾ.">Honest,
          transparent INR pricing crafted for small businesses and creators in Kerala.</p>
      </div>
      <div class="row g-4 align-items-stretch">
        <?php foreach ($packages as $pkg):
          $pop = !empty($pkg['is_popular']); ?>
          <div class="col-12 col-md-6 col-lg-4">
            <div class="price-card <?= $pop ? 'popular mt-3 mt-lg-0' : '' ?> d-flex flex-column">
              <?php if ($pop): ?><span class="popular-badge" data-en="MOST POPULAR"
                  data-ml="കൂടുതൽ പേർ തിരഞ്ഞെടുത്തത്">MOST POPULAR</span><?php endif; ?>
              <h3 class="serif-font h4 fw-bold mb-1" data-en="<?= htmlspecialchars($pkg['title']) ?>"
                data-ml="<?= htmlspecialchars($pkg['title_ml']) ?>"><?= htmlspecialchars($pkg['title']) ?></h3>
              <small class="<?= $pop ? '' : 'text-muted' ?>" style="<?= $pop ? 'color:rgba(255,255,255,0.75)' : '' ?>"
                data-en="<?= htmlspecialchars($pkg['subtitle']) ?>"
                data-ml="<?= htmlspecialchars($pkg['subtitle_ml']) ?>"><?= htmlspecialchars($pkg['subtitle']) ?></small>
              <div class="display-5 fw-bold my-4 pb-3"
                style="<?= $pop ? 'color:var(--brand-gold);border-bottom:1px solid rgba(255,255,255,0.16)' : 'border-bottom:1px solid var(--border-soft)' ?>">
                <?= htmlspecialchars($pkg['price']) ?> <small class="fs-6 fw-normal <?= $pop ? '' : 'text-muted' ?>"
                  style="<?= $pop ? 'color:rgba(255,255,255,0.7)' : '' ?>" data-en="onwards"
                  data-ml="മുതൽ">onwards</small>
              </div>
              <ul class="list-unstyled small flex-grow-1 mb-4" style="<?= $pop ? 'color:rgba(255,255,255,0.9)' : '' ?>">
                <?php
                $feats = array_values(array_filter(array_map('trim', explode("\n", $pkg['features']))));
                $featsMl = array_values(array_filter(array_map('trim', explode("\n", $pkg['features_ml']))));
                foreach ($feats as $i => $f):
                  $fml = $featsMl[$i] ?? $f;
                  ?>
                  <li class="mb-2" data-en="&#10003; <?= htmlspecialchars($f) ?>"
                    data-ml="&#10003; <?= htmlspecialchars($fml) ?>">&#10003; <?= htmlspecialchars($f) ?></li>
                <?php endforeach; ?>
              </ul>
              <button class="btn <?= $pop ? 'btn-gold' : 'btn-outline-success' ?> py-2 fw-semibold"
                style="border-radius:10px" data-bs-toggle="modal" data-bs-target="#inquiryModal"
                onclick="setPlan('<?= htmlspecialchars($pkg['title'], ENT_QUOTES) ?>')" data-en="Choose Plan"
                data-ml="തിരഞ്ഞെടുക്കാം">Choose Plan</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="py-5 my-2 my-lg-3" id="about">
    <div class="container px-3 px-sm-4">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-12 col-lg-5">
          <div class="founder-box">
            <div class="aa-box mb-4">AA</div>
            <h3 class="serif-font h2 fw-bold mb-1">Aruna A</h3>
            <p class="small mb-4 pb-3" style="color:var(--brand-gold);border-bottom:1px solid rgba(255,255,255,0.16)"
              data-en="Founder & Designer • ARA Designs TVM" data-ml="സ്ഥാപക & ഡിസൈനർ • ARA Designs TVM">Founder &amp;
              Designer &bull; ARA Designs TVM</p>
            <div class="founder-row mb-3"><span style="color:rgba(255,255,255,0.65)" data-en="Base"
                data-ml="സ്ഥലം">Base</span><span data-en="Thiruvananthapuram, Kerala"
                data-ml="തിരുവനന്തപുരം, കേരളം">Thiruvananthapuram, Kerala</span></div>
            <div class="founder-row mb-3"><span style="color:rgba(255,255,255,0.65)" data-en="Domain"
                data-ml="വെബ്സൈറ്റ്">Domain</span><span
                style="color:var(--brand-gold)"><?= htmlspecialchars($domain) ?></span></div>
            <div class="founder-row"><span style="color:rgba(255,255,255,0.65)" data-en="Specialty"
                data-ml="പ്രത്യേകത">Specialty</span><span data-en="Web Design & Branding"
                data-ml="വെബ് ഡിസൈൻ & ബ്രാൻഡിംഗ്">Web Design &amp; Branding</span></div>
          </div>
        </div>
        <div class="col-12 col-lg-7">
          <span class="eyebrow" data-en="About the Designer" data-ml="ഡിസൈനറെ കുറിച്ച്">About the Designer</span>
          <h2 class="serif-font section-title fw-bold mt-2 mb-3"
            data-en="Hi, I'm Aruna A — building clean, honest digital homes for local brands."
            data-ml="നമസ്കാരം, ഞാൻ അരുണ എ — പ്രാദേശിക ബ്രാൻഡുകൾക്കായി മനോഹരമായ വെബ്സൈറ്റുകൾ ഒരുക്കുന്നു.">Hi, I'm Aruna
            A — building clean, honest digital homes for local brands.</h2>
          <p class="text-muted fs-6 mb-0"
            data-en="I started ARA Designs TVM with a simple goal: small businesses and creators in Kerala deserve refined, modern websites without heavy agency fees. When you work with me, you collaborate directly with your designer—ensuring clear communication, careful craftsmanship, and fast personal support."
            data-ml="വലിയ ഏജൻസി ഫീസുകളില്ലാതെ തന്നെ കേരളത്തിലെ ചെറുകിട ബിസിനസ്സുകൾക്കും ക്രിയേറ്റർമാർക്കും ആധുനിക വെബ്സൈറ്റുകൾ ലഭ്യമാക്കുക എന്ന ലക്ഷ്യത്തോടെയാണ് ഞാൻ ARA Designs TVM തുടങ്ങിയത്. എന്നോടൊപ്പം പ്രവർത്തിക്കുമ്പോൾ നിങ്ങൾക്ക് ഡിസൈനറുമായി നേരിട്ട് ആശയവിനിമയം നടത്താം.">
            I started ARA Designs TVM with a simple goal: small businesses and creators in Kerala deserve refined,
            modern websites without heavy agency fees. When you work with me, you collaborate directly with your
            designer—ensuring clear communication, careful craftsmanship, and fast personal support.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5" id="contact">
    <div class="container px-3 px-sm-4">
      <div class="cta-banner text-center">
        <h2 class="serif-font section-title fw-bold mb-2" data-en="Ready to launch your website?"
          data-ml="നിങ്ങളുടെ വെബ്സൈറ്റ് തുടങ്ങാൻ തയ്യാറാണോ?">Ready to launch your website?</h2>
        <p class="mb-4 mx-auto" style="max-width:520px;color:rgba(255,255,255,0.82)"
          data-en="Let's chat about your business idea and create a budget-friendly plan that works for you."
          data-ml="നിങ്ങളുടെ ബിസിനസ് ആശയത്തെക്കുറിച്ച് നമുക്ക് സംസാരിക്കാം—ബഡ്ജറ്റിനൊതുങ്ങുന്ന മികച്ചൊരു പ്ലാൻ ഒരുക്കാം.">
          Let's chat about your business idea and create a budget-friendly plan that works for you.</p>
        <div class="cta-actions d-flex justify-content-center flex-wrap gap-3">
          <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#inquiryModal"
            data-en="Send Project Inquiry" data-ml="എൻക്വയറി അയയ്ക്കാം">Send Project Inquiry</button>
          <a href="mailto:<?= htmlspecialchars($email) ?>" class="btn btn-outline-light px-4 py-3 text-break"
            style="border-radius:10px"><?= htmlspecialchars($email) ?></a>
        </div>
      </div>
    </div>
  </section>

  <footer class="slim-footer">
    <div
      class="container px-3 px-sm-4 d-flex flex-column flex-sm-row justify-content-between align-items-center text-center text-sm-start gap-2">
      <span data-en="&copy; <?= date('Y') ?> ARA Designs TVM | Designed by Aruna A"
        data-ml="&copy; <?= date('Y') ?> ARA Designs TVM | ഡിസൈൻ ചെയ്തത് അരുണ എ">&copy; <?= date('Y') ?> ARA Designs TVM
        | Designed by Aruna A</span>
      <div class="d-flex gap-3">
        <a href="#portfolio" data-en="Portfolio" data-ml="പ്രോജക്റ്റുകൾ">Portfolio</a>
        <a href="#services" data-en="Services" data-ml="സേവനങ്ങൾ">Services</a>
        <a href="#pricing" data-en="Pricing" data-ml="പ്ലാനുകൾ">Pricing</a>
      </div>
    </div>
  </footer>

  <div class="modal fade" id="projectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 p-2 p-sm-3">
        <div class="modal-header border-0">
          <h5 class="modal-title serif-font fw-bold" id="pmTitle"></h5><button type="button" class="btn-close"
            data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body pt-0">
          <p class="text-muted" id="pmDesc"></p><small class="text-muted d-block mb-3" id="pmMeta"></small><button
            class="btn btn-gold w-100" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#inquiryModal"
            data-en="Request Similar Website" data-ml="ഇതുപോലൊരു വെബ്സൈറ്റ് വേണം">Request Similar Website</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="inquiryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4 p-2 p-sm-3">
        <div class="modal-header border-0">
          <h5 class="modal-title serif-font fw-bold" data-en="Start a Project" data-ml="ഒരു പ്രോജക്റ്റ് തുടങ്ങാം">Start
            a Project</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form action="contact.php" method="POST">
          <div class="modal-body pt-0">
            <div class="mb-3"><label class="form-label small fw-semibold" data-en="Name *" data-ml="പേര് *">Name
                *</label><input type="text" name="name" class="form-control" required></div>
            <div class="mb-3"><label class="form-label small fw-semibold" data-en="Phone / WhatsApp *"
                data-ml="ഫോൺ / വാട്സ്ആപ്പ് *">Phone / WhatsApp *</label><input type="tel" name="phone"
                class="form-control" required></div>
            <div class="mb-3"><label class="form-label small fw-semibold" data-en="Package"
                data-ml="പാക്കേജ്">Package</label><select name="plan" id="planField"
                class="form-select"><?php foreach ($packages as $pkg): ?>
                  <option value="<?= htmlspecialchars($pkg['title']) ?>"><?= htmlspecialchars($pkg['title']) ?></option>
                <?php endforeach; ?>
              </select></div>
            <div class="mb-2"><label class="form-label small fw-semibold" data-en="Message"
                data-ml="സന്ദേശം">Message</label><textarea name="message" class="form-control" rows="3"></textarea>
            </div>
          </div>
          <div class="modal-footer border-0 pt-0"><button type="submit" class="btn btn-gold w-100"
              data-en="Send Inquiry" data-ml="അയയ്ക്കുക">Send Inquiry</button></div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const projects = <?= json_encode($projects, JSON_UNESCAPED_UNICODE) ?>;
    const projectModal = new bootstrap.Modal(document.getElementById('projectModal'));
    let currentLang = 'en';

    function setLang(lang) {
      currentLang = lang;
      localStorage.setItem('ara_lang', lang);
      document.documentElement.lang = lang;
      document.getElementById('btn-en').classList.toggle('active', lang === 'en');
      document.getElementById('btn-ml').classList.toggle('active', lang === 'ml');
      document.querySelectorAll('[data-en][data-ml]').forEach(el => {
        el.innerHTML = el.getAttribute(lang === 'ml' ? 'data-ml' : 'data-en');
      });
    }

    function filterPortfolio(cat, btn) {
      document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      document.querySelectorAll('.portfolio-item').forEach(item => {
        item.style.display = (cat === 'all' || item.dataset.cat === cat) ? '' : 'none';
      });
    }

    function openProject(id) {
      const p = projects[id];
      const isMl = currentLang === 'ml';
      document.getElementById('pmTitle').textContent = isMl ? (p.title_ml || p.title) : p.title;
      document.getElementById('pmDesc').textContent = isMl ? (p.description_ml || p.description) : p.description;
      document.getElementById('pmMeta').textContent =
        (isMl ? (p.badge_ml || p.badge) : p.badge) + ' • ' + (isMl ? (p.loc_ml || p.loc) : p.loc) + (p.url ? ' • ' + p.url : '');
      projectModal.show();
    }

    function setPlan(name) { document.getElementById('planField').value = name; }

    document.querySelectorAll('#navMenu .nav-link').forEach(link => {
      link.addEventListener('click', () => {
        const nav = document.getElementById('navMenu');
        if (nav.classList.contains('show')) {
          bootstrap.Collapse.getInstance(nav)?.hide();
        }
      });
    });

    const saved = localStorage.getItem('ara_lang');
    if (saved === 'ml') setLang('ml');
  </script>
</body>

</html>