<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/security.php';

$db = null;
$villagesList = [];
$ngosList = [];
$achievementsList = [];
$downloadsList = [];
$archivesList = [];
$fieldworkList = [];

try {
    $db = getDatabaseConnection();
    
    // Fetch Adopted Villages
    $stmt = $db->query("SELECT * FROM villages WHERE deleted_at IS NULL ORDER BY village_name ASC");
    $villagesList = $stmt->fetchAll();
    
    // Fetch fieldwork records grouped by village or general list
    $stmt = $db->query("SELECT fw.*, b.batch_name, f.name AS faculty_name, v.village_name 
                        FROM field_work_records fw 
                        JOIN batches b ON fw.batch_id = b.id 
                        JOIN faculties fac ON fw.supervisor_faculty_id = fac.id 
                        JOIN users f ON fac.user_id = f.id
                        JOIN villages v ON fw.village_id = v.id
                        WHERE fw.deleted_at IS NULL 
                        ORDER BY fw.date DESC");
    $fieldworkList = $stmt->fetchAll();
    
    // Fetch NGOs
    $stmt = $db->query("SELECT n.*, m.start_date, m.end_date, m.mou_pdf_url 
                        FROM ngos n
                        LEFT JOIN ngo_mous m ON n.id = m.ngo_id
                        WHERE n.deleted_at IS NULL 
                        ORDER BY n.ngo_name ASC");
    $ngosList = $stmt->fetchAll();
    
    // Fetch Student Achievements
    $stmt = $db->query("SELECT sa.*, s.name AS student_name, s.roll_no 
                        FROM student_achievements sa 
                        LEFT JOIN students s ON sa.student_id = s.id 
                        ORDER BY sa.date_achieved DESC");
    $achievementsList = $stmt->fetchAll();
    
    // Fetch Downloads
    $stmt = $db->query("SELECT * FROM downloads ORDER BY title ASC");
    $downloadsList = $stmt->fetchAll();
    
    // Fetch Digital Archives
    $stmt = $db->query("SELECT * FROM digital_archives ORDER BY decade DESC, historical_date DESC");
    $archivesList = $stmt->fetchAll();
} catch (Exception $e) {
    error_log("Main index.php database connection error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>P.G. &amp; Research Department of Social Work (Aided) | Sacred Heart College (Autonomous), Tirupattur</title>
<meta name="description" content="Explore MSW specializations, distinguished alumni, recruiter networks, annual reports, and admissions for the P.G. &amp; Research Department of Social Work (Aided), Sacred Heart College (Autonomous), Tirupattur.">
<meta name="keywords" content="Social Work Department, Sacred Heart College, Tirupattur, MSW, PhD, Research, Alumni, Admissions, Social Work Education, Tamil Nadu">
<meta name="author" content="P.G. &amp; Research Department of Social Work (Aided), Sacred Heart College (Autonomous)">
<meta name="robots" content="index, follow">
<meta name="theme-color" content="#0d2340">
<link rel="canonical" href="/">
<meta property="og:title" content="P.G. &amp; Research Department of Social Work (Aided) | Sacred Heart College (Autonomous), Tirupattur">
<meta property="og:description" content="Discover programmes, recruiter networks, alumni achievements, research, and admissions at the P.G. &amp; Research Department of Social Work (Aided), Sacred Heart College, Tirupattur.">
<meta property="og:type" content="website">
<meta property="og:url" content="/">
<meta property="og:image" content="images/logos/department-logo.png">
<meta property="og:image:alt" content="P.G. and Research Department of Social Work logo">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="P.G. &amp; Research Department of Social Work (Aided) | Sacred Heart College (Autonomous), Tirupattur">
<meta name="twitter:description" content="Explore programmes, research, alumni, best practices, and admissions at Sacred Heart College's Department of Social Work.">
<link rel="icon" href="images/logos/department-logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Source+Sans+3:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
<!-- Lenis CSS -->
<style>
  html.lenis, html.lenis body {
    height: auto;
  }
  .lenis-smooth {
    scroll-behavior: auto !important;
  }
  .lenis-smooth [data-lenis-prevent] {
    overscroll-behavior: contain;
  }
  .lenis-stopped {
    overflow: hidden;
  }
  .lenis-scrolling iframe {
    pointer-events: none;
  }
</style>
</head>
<body class="home-active">
<!-- =========== PRELOADER =========== -->
<div id="preloader" class="preloader">
  <div class="preloader-inner">
    <div class="preloader-logo-wrap">
      <img src="images/logos/department-logo.png" alt="Department Logo" class="preloader-logo">
    </div>
    <div class="preloader-progress-wrap">
      <svg class="preloader-progress-circle" viewBox="0 0 100 100">
        <circle cx="50" cy="50" r="45" class="circle-bg"></circle>
        <circle cx="50" cy="50" r="45" class="circle-progress" id="preloader-progress-bar"></circle>
      </svg>
      <div class="preloader-percent" id="preloader-percent">0%</div>
    </div>
    <h2 class="preloader-title">P.G. & Research Department of Social Work (Aided)</h2>
    <p class="preloader-subtitle">Sacred Heart College (Autonomous), Tirupattur</p>
  </div>
</div>
<!-- =========== NAVBAR =========== -->
<nav class="navbar" aria-label="Primary">
  <!-- Reading Progress Bar -->
  <div class="scroll-progress-container">
    <div class="scroll-progress-bar" id="scroll-bar"></div>
  </div>
<div class="nav-shell">
<div class="nav-inner">
  <button class="brand" type="button" onclick="nav('home')" aria-label="Go to home page">
    <div class="brand-group brand-group-left">
      <img src="images/logos/department-logo.png" alt="P.G. and Research Department of Social Work logo">
      <img src="images/college-crest.png" alt="Sacred Heart College crest">
    </div>
    <div class="brand-text">
      <div class="d">P. G. &amp; Research Department of Social Work (Aided)</div>
      <div class="c">Sacred Heart College (Autonomous)</div>
      <div class="l">Tirupattur - 635 601, Tirupattur Dist., Tamil Nadu, India</div>
      <div class="a">NAAC A++ | 5th Cycle | Affiliated to Thiruvalluvar University</div>
    </div>
    <div class="brand-group brand-group-right">
      <img src="images/75th Logo.png" alt="Sacred Heart College 75th anniversary logo">
      <img src="images/IIC logo.png" alt="Institution's Innovation Council logo">
    </div>
  </button>
  <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open navigation menu">
    <span></span><span></span><span></span>
  </button>
</div>
<div class="nav-menu-row">
  <ul class="nav-links" id="primary-navigation">
    <li><button type="button" data-nav-group="home" onclick="nav('home')">Home</button></li>
    <li>
      <button type="button" data-nav-group="about" data-nav-target="about" aria-haspopup="true" aria-expanded="false">About &#9662;</button>
      <div class="dropdown">
        <button type="button" onclick="nav('about')">Who We Are</button>
        <button type="button" onclick="navAboutMilestone()">Milestone</button>
        <button type="button" onclick="nav('recognition')">Recognition &amp; Awards</button>
        <button type="button" onclick="nav('founder')">Our Founder</button>
        <button type="button" onclick="nav('leadership')">Past Leadership</button>
        <button type="button" onclick="nav('faculty')">Our Faculty</button>
      </div>
    </li>
    <li>
      <button type="button" data-nav-group="programmes" data-nav-target="programmes" aria-haspopup="true" aria-expanded="false">Programmes &#9662;</button>
      <div class="dropdown">
        <button type="button" onclick="nav('programmes')">MSW Overview</button>
        <button type="button" onclick="navSpec('hrm')">Human Resource Management</button>
        <button type="button" onclick="navSpec('cd')">Community Development</button>
        <button type="button" onclick="navSpec('yd')">Youth Development</button>
        <button type="button" onclick="navSpec('mp')">Medical &amp; Psychiatric Social Work</button>
        <button type="button" onclick="navSpec('phd')">Ph.D. Programme</button>
      </div>
    </li>
    <li><button type="button" data-nav-group="expertise" onclick="nav('expertise')">Research &amp; Expertise</button></li>
    <li><button type="button" data-nav-group="bestpractices" onclick="nav('bestpractices')">Best Practices</button></li>
    <li><button type="button" data-nav-group="alumni" onclick="nav('alumni')">Alumni</button></li>
    <li>
      <button type="button" data-nav-group="resources" aria-haspopup="true" aria-expanded="false">Resources &#9662;</button>
      <div class="dropdown">
        <button type="button" onclick="nav('placement')">Placement</button>
        <button type="button" onclick="nav('newsletter')">Newsletter</button>
        <button type="button" onclick="nav('annualreport')">Annual Report</button>
        <button type="button" onclick="nav('gallery')">Gallery</button>
        <button type="button" onclick="nav('villages')">Adopted Villages</button>
        <button type="button" onclick="nav('ngos')">NGO Directory</button>
        <button type="button" onclick="nav('achievements')">Student Achievements</button>
        <button type="button" onclick="nav('downloads')">Downloads Center</button>
        <button type="button" onclick="nav('archive')">Digital Archive</button>
      </div>
    </li>
    <li><button type="button" data-nav-group="admissions" onclick="nav('admissions')">Admissions</button></li>
    <li><button type="button" data-nav-group="contact" onclick="nav('contact')" class="nav-cta">Contact Us</button></li>
  </ul>
</div>
</div>
</nav>

<!-- =========== HOME =========== -->
<div id="page-home" class="page active">
<!-- HERO -->
<div class="hero">
  <!-- Gradient Blobs -->
  <div class="hero-blobs">
    <div class="hero-blob hero-blob-1"></div>
    <div class="hero-blob hero-blob-2"></div>
    <div class="hero-blob hero-blob-3"></div>
  </div>
  <!-- Particle Canvas -->
  <canvas id="hero-canvas" class="hero-canvas"></canvas>
  <div class="slides-wrap" id="sw">
    <div class="slide"><img src="assets/images/hero/all-gallery.png" alt="Students"><div class="slide-ov"></div><div class="slide-content">
      <span class="slide-badge">Established 1979 &bull; 45+ Years of Excellence</span>
      <h1 class="slide-title">Empowering Minds,<br><span>Transforming Communities</span></h1>
      <p class="slide-sub">Advancing social work education through field engagement, research, and professional formation.</p>
      <div class="slide-btns"><button class="btn btn-g" onclick="nav('programmes')">Explore Programmes</button><button class="btn btn-ow" onclick="nav('about')">About Us</button></div>
    </div></div>
    <div class="slide"><img src="assets/images/hero/batch-20240916.jpg" alt="Students"><div class="slide-ov"></div><div class="slide-content">
      <span class="slide-badge">NAAC A++ Accredited &bull; CGPA 3.53/4</span>
      <h1 class="slide-title">Where Theory Meets<br><span>Grassroots Practice</span></h1>
      <p class="slide-sub">Integrating social work education with fieldwork, research, and community development since 1979.</p>
      <div class="slide-btns"><button class="btn btn-g" onclick="navSpec('hrm')">Specializations</button><button class="btn btn-ow" onclick="nav('alumni')">Our Alumni</button></div>
    </div></div>
    <div class="slide"><img src="assets/images/hero/five-s-gallery.png" alt="Students"><div class="slide-ov"></div><div class="slide-content">
      <span class="slide-badge">First PG Department &bull; National Pioneer in Youth Development</span>
      <h1 class="slide-title">A Legacy of<br><span>Social Leadership</span></h1>
      <p class="slide-sub">The first department in India to introduce Youth Development as a postgraduate specialization - in 1988.</p>
      <div class="slide-btns"><button class="btn btn-g" onclick="nav('about')">Our Story</button><button class="btn btn-ow" onclick="nav('faculty')">Our Faculty</button></div>
    </div></div>
    <div class="slide"><img src="assets/images/hero/img-20240829-wa0016.jpg" alt="Students"><div class="slide-ov"></div><div class="slide-content">
      <span class="slide-badge">4 Specializations &bull; MSW + Ph.D. Programmes</span>
      <h1 class="slide-title">Advancing Social Work<br><span>Research &amp; Education</span></h1>
      <p class="slide-sub">HRM &bull; Community Development &bull; Youth Development &bull; Medical &amp; Psychiatric Social Work</p>
      <div class="slide-btns"><button class="btn btn-g" onclick="nav('programmes')">View Programmes</button><button class="btn btn-ow" onclick="nav('expertise')">Research</button></div>
    </div></div>
    <div class="slide"><img src="assets/images/hero/biss-block.jpg" alt="Students"><div class="slide-ov"></div><div class="slide-content">
      <span class="slide-badge">Affiliated to Thiruvalluvar University</span>
      <h1 class="slide-title">Shaping Compassionate<br><span>Change-Makers</span></h1>
      <p class="slide-sub">45 years of producing professionals who drive meaningful social transformation across India and the world.</p>
      <div class="slide-btns"><button class="btn btn-g" onclick="nav('contact')">Contact Us</button><button class="btn btn-ow" onclick="navAboutMilestone()">Milestone</button></div>
    </div></div>
  </div>
  <button class="arr" style="left:18px" onclick="prevSl()">&#8249;</button>
  <button class="arr" style="right:18px" onclick="nextSl()">&#8250;</button>
  <div class="dots" id="dots">
    <button class="dot active" onclick="goSl(0)"></button>
    <button class="dot" onclick="goSl(1)"></button>
    <button class="dot" onclick="goSl(2)"></button>
    <button class="dot" onclick="goSl(3)"></button>
    <button class="dot" onclick="goSl(4)"></button>
  </div>
  <!-- Scroll Down Indicator -->
  <div class="hero-scroll-indicator" onclick="scrollToStats()">
    <div class="mouse">
      <div class="wheel"></div>
    </div>
    <div class="arrows">
      <span></span>
      <span></span>
    </div>
  </div>
</div>

<!-- STATS -->
<div class="stats">
  <div class="stats-inner">
    <div><div class="sn">45+</div><div class="sl">Years of Excellence</div></div>
    <div><div class="sn">4</div><div class="sl">MSW Specializations</div></div>
    <div><div class="sn">2000+</div><div class="sl">Alumni Worldwide</div></div>
    <div><div class="sn">A++</div><div class="sl">NAAC Grade</div></div>
  </div>
</div>

<!-- ABOUT SNIPPET -->
<section class="sec">
<div class="wrap">
<div class="g2">
  <div>
    <div class="lbl">About Our Department</div>
    <h2 class="h2">P.G. &amp; Research Department of Social Work (Aided)</h2>
    <div class="div"></div>
    <p style="font-size:16px;color:#555;line-height:1.82;margin-bottom:16px;">Established in 1979, the Post Graduate &amp; Research Department of Social Work (Aided) at Sacred Heart College (Autonomous), Tirupattur stands as a flagship academic centre and the <strong>first Post Graduate Department</strong> of the College.</p>
    <p style="font-size:15.5px;color:#555;line-height:1.82;margin-bottom:16px;">For over four decades, it has shaped professional social work education through innovation, academic rigour, and an unwavering commitment to social transformation - producing generations of professionals who serve communities across India and beyond.</p>
    <p style="font-size:15px;color:#555;line-height:1.82;margin-bottom:28px;">From Community Development (1979) to HRM (1980), Youth Development (1988, a <em>national first</em>), and Medical &amp; Psychiatric Social Work (2024), the Department has continually evolved to meet the needs of society and the profession.</p>
    <div style="display:flex;gap:14px;flex-wrap:wrap;">
      <button class="btn btn-n" onclick="nav('about')">Read Our Full Story &rarr;</button>
      <button class="btn btn-g" onclick="nav('programmes')">Explore Programmes &rarr;</button>
    </div>
  </div>
  <div>
    <img src="assets/images/hero/front-image.jpeg" alt="Department through the years" style="border-radius:14px;width:100%;height:400px;object-fit:cover;box-shadow:0 8px 32px rgba(0,0,0,.15);">
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-top:14px;">
      <div style="background:var(--navy);border-radius:10px;padding:14px;text-align:center;"><div style="font-family:'Playfair Display',serif;font-size:19px;font-weight:700;color:var(--gold);">1979</div><div style="font-size:11px;color:rgba(255,255,255,.6);margin-top:4px;">Year Founded</div></div>
      <div style="background:var(--navy);border-radius:10px;padding:14px;text-align:center;"><div style="font-family:'Playfair Display',serif;font-size:19px;font-weight:700;color:var(--gold);">1988</div><div style="font-size:11px;color:rgba(255,255,255,.6);margin-top:4px;">YD - India First</div></div>
      <div style="background:var(--navy);border-radius:10px;padding:14px;text-align:center;"><div style="font-family:'Playfair Display',serif;font-size:19px;font-weight:700;color:var(--gold);">2000</div><div style="font-size:11px;color:rgba(255,255,255,.6);margin-top:4px;">Ph.D. Launched</div></div>
    </div>
  </div>
</div>
</div>
</section>

<!-- PROGRAMMES CARDS -->
<section class="sec sec-w">
<div class="wrap tc">
  <div class="lbl">Our Programmes</div>
  <h2 class="h2">Four Specializations, One Mission</h2>
  <div class="div div-c"></div>
  <div class="g4" style="text-align:left;margin-top:16px;">
    <div class="card card-tg" style="cursor:pointer;" onclick="navSpec('hrm')"><div class="cb"><div class="ci">&#127970;</div><div class="ct">Human Resource Management</div><p class="cx">Blend social work values with modern HR practices for corporate and developmental organizations.</p><p style="margin-top:12px;font-size:13px;color:var(--gold);font-weight:600;">Learn More &rarr;</p></div></div>
    <div class="card card-tg" style="cursor:pointer;" onclick="navSpec('cd')"><div class="cb"><div class="ci">&#127807;</div><div class="ct">Community Development</div><p class="cx">Holistic development of rural and urban communities through participatory engagement and SDG-aligned practice.</p><p style="margin-top:12px;font-size:13px;color:var(--gold);font-weight:600;">Learn More &rarr;</p></div></div>
    <div class="card card-tg" style="cursor:pointer;" onclick="navSpec('yd')"><div class="cb"><div class="ci">&#127775;</div><div class="ct">Youth Development</div><p class="cx">India's first postgraduate specialization in Youth Development (1988) - a nationally recognized pioneer.</p><p style="margin-top:12px;font-size:13px;color:var(--gold);font-weight:600;">Learn More &rarr;</p></div></div>
    <div class="card card-tg" style="cursor:pointer;" onclick="navSpec('mp')"><div class="cb"><div class="ci">&#127973;</div><div class="ct">Medical &amp; Psychiatric Social Work</div><p class="cx">Integrate social work expertise with healthcare and mental health practice in hospitals and communities.</p><p style="margin-top:12px;font-size:13px;color:var(--gold);font-weight:600;">Learn More &rarr;</p></div></div>
  </div>
</div>
</section>

<!-- FACULTY PREVIEW -->
<section class="sec">
<div class="wrap">
  <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:32px;flex-wrap:wrap;gap:14px;">
    <div><div class="lbl">Our Team</div><h2 class="h2" style="margin-bottom:0;">Meet Our Faculty</h2></div>
    <button class="btn btn-n" onclick="nav('faculty')">View All Faculty &rarr;</button>
  </div>
  <div class="fac-grid">
<div class="fac" onclick="nav('faculty')"><div class="fac-photo"><img src="assets/images/faculty/Dr. C. R. Christy Anandan.jpeg" alt="Dr. C. R. Christi Anandan" loading="lazy" decoding="async"></div><div class="fac-info"><div class="fac-name">Dr. C. R. Christi Anandan</div><div class="fac-role">Head &amp; Associate Professor</div><div class="fac-spec">Human Resource Management</div><p style="font-size:11.5px;color:#777;margin-top:6px;">MSW | M.Phil. | Ph.D. | UGC-NET</p></div></div>
    <div class="fac" onclick="nav('faculty')"><div class="fac-photo"><img src="assets/images/faculty/Faculty new/Andrews.jpeg" alt="Rev. Fr. Andrews Raja" loading="lazy" decoding="async"></div><div class="fac-info"><div class="fac-name">Rev. Fr. J. Andrews Raja</div><div class="fac-role">Assistant Professor</div><div class="fac-spec">Community Development</div><p style="font-size:11.5px;color:#777;margin-top:6px;">B.Com | M.A. Social Work (TISS, Mumbai) | UGC-NET</p></div></div>
    <div class="fac" onclick="nav('faculty')"><div class="fac-photo"><img src="assets/images/faculty/Faculty new/Arockiaraj.jpeg" alt="Dr. K. Arockiaraj" loading="lazy" decoding="async"></div><div class="fac-info"><div class="fac-name">Dr. K. Arockiaraj</div><div class="fac-role">Assistant Professor</div><div class="fac-spec">Youth Development</div><p style="font-size:11.5px;color:#777;margin-top:6px;">MSW | M.Phil. | Ph.D. | MBA (HRM) | UGC-NET</p></div></div>
    <div class="fac" onclick="nav('faculty')"><div class="fac-photo"><img src="assets/images/faculty/clayton.jpg" alt="Dr. Clayton Michael Fonceca" loading="lazy" decoding="async"></div><div class="fac-info"><div class="fac-name">Dr. Clayton Michael Fonceca</div><div class="fac-role">Assistant Professor</div><div class="fac-spec">Human Resource Management</div><p style="font-size:11.5px;color:#777;margin-top:6px;">MSW (HR) | M.Phil. | Ph.D. | PGDJPR | UGC-NET</p></div></div>
  </div>
</div>
</section>

<!-- WHY US -->
<section class="sec sec-w">
<div class="wrap tc">
  <div class="lbl">Why Choose Us</div>
  <h2 class="h2">Why the P.G. &amp; Research Department?</h2>
  <div class="div div-c"></div>
  <div class="g3" style="text-align:left;margin-top:16px;">
    <div class="card"><div class="cb"><div class="ci">&#128218;</div><div class="ct">Holistic Curriculum</div><p class="cx">91+ credits integrating theory, fieldwork, research analytics, SPSS &amp; NVivo training, and a mandatory capstone research project.</p></div></div>
    <div class="card"><div class="cb"><div class="ci">&#129309;</div><div class="ct">Strong Faculty Bond</div><p class="cx">The deep faculty-student relationship is our USP - nurturing students with commitment, compassion, and professional competence.</p></div></div>
    <div class="card"><div class="cb"><div class="ci">&#127757;</div><div class="ct">Global Alumni Network</div><p class="cx">2,000+ alumni in NGOs, corporates, government, healthcare, and international development organizations across India and globally.</p></div></div>
    <div class="card"><div class="cb"><div class="ci">&#128300;</div><div class="ct">Research Leadership</div><p class="cx">Ph.D. programme since 2000. Faculty with Scopus &amp; WoS publications. UGC-recognized Resource Centre for Social Work.</p></div></div>
    <div class="card"><div class="cb"><div class="ci">&#127968;</div><div class="ct">Village Adoption</div><p class="cx">SDG-aligned community engagement in adopted villages - Annadapatti, Karuppanur, Palnankupaam, Mel Achamangalm &amp; Chinna Vengayapalli.</p></div></div>
    <div class="card"><div class="cb"><div class="ci">&#127942;</div><div class="ct">NAAC A++ Accredited</div><p class="cx">Sacred Heart College holds NAAC A++ (5th Cycle, CGPA 3.53/4) - a hallmark of institutional quality and academic excellence.</p></div></div>
  </div>
</div>
</section>
</div><!-- /home -->

<!-- =========== ABOUT =========== -->
<div id="page-about" class="page">
<div class="pg-hdr"><h1>About Us</h1><p>A premier social work department with four decades of excellence, innovation, and social commitment.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span class="cur">About Us</span></div></div>
<section class="sec"><div class="wrap">
<div class="g2">
  <div>
    <div class="lbl">Who We Are</div>
    <h2 class="h2">The Post Graduate &amp; Research Department of Social Work (Aided)</h2>
    <div class="div"></div>
    <p style="font-size:16px;color:#555;line-height:1.82;margin-bottom:16px;">Established in 1979, the Post Graduate &amp; Research Department of Social Work (Aided) at Sacred Heart College (Autonomous), Tirupattur stands as a flagship academic centre and the <strong>first Post Graduate Department</strong> of the College. For over four decades, it has shaped professional social work education through innovation, academic rigour, and an unwavering commitment to social transformation.</p>
    <p style="font-size:15px;color:#555;line-height:1.82;margin-bottom:16px;">Founded on the principles of social justice, human dignity, and community empowerment, the Department began with Community Development (1979), expanded to Human Resource Management (1980), and in 1988 made national academic history by introducing Youth Development as a postgraduate specialization - <em>the first of its kind in India</em>. Autonomous status in 1987 and the Doctoral Programme in 2000 further cemented its academic stature.</p>
    <p style="font-size:15px;color:#555;line-height:1.82;margin-bottom:26px;">A key strength is the strong faculty-student relationship, which plays a vital role in nurturing students with commitment and professional competence. Over 45 years, the Department has produced thousands of trained social workers who serve across India and globally.</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;">
      <button class="btn btn-g" onclick="nav('founder')">Our Founder</button>
      <button class="btn btn-n" onclick="nav('leadership')">Past Leadership</button>
      <button class="btn btn-n" onclick="nav('faculty')">Our Faculty</button>
    </div>
  </div>
  <div>
    <div class="ibox">
      <h3>At a Glance</h3>
      <div class="irow"><span>Established</span><span>1979</span></div>
      <div class="irow"><span>Affiliation</span><span>Thiruvalluvar University</span></div>
      <div class="irow"><span>NAAC Grade</span><span style="color:var(--gold);">A++ (CGPA 3.53/4)</span></div>
      <div class="irow"><span>Programmes</span><span>MSW (4 Specs) + Ph.D.</span></div>
      <div class="irow"><span>Duration</span><span>2 Years (4 Semesters)</span></div>
      <div class="irow"><span>Total Credits</span><span>91 + 4 Value-Added</span></div>
      <div class="irow"><span>UGC Status</span><span style="color:var(--gold);">Resource Centre - Social Work</span></div>
    </div>
    <div style="background:var(--cream);border:1px solid #ddd;border-radius:12px;padding:22px;margin-top:18px;">
      <h4 style="font-family:'Playfair Display',serif;font-size:17px;color:var(--navy);margin-bottom:12px;">Vision &amp; Mission</h4>
      <p style="font-size:14px;color:#555;line-height:1.78;margin-bottom:10px;"><strong style="color:var(--navy);">Vision:</strong> To be a centre of excellence in social work education producing socially committed, professionally competent, and ethically grounded change agents.</p>
      <p style="font-size:14px;color:#555;line-height:1.78;"><strong style="color:var(--navy);">Mission:</strong> To integrate theory, fieldwork, and research in social work education, fostering a commitment to human dignity, social justice, and community empowerment.</p>
    </div>
  </div>
</div>
</div></section>
<section id="about-milestone" class="sec sec-w"><div class="wrap">
  <div class="tc"><div class="lbl">Our Journey</div><h2 class="h2">Milestones &amp; Historic Achievements</h2><div class="div div-c"></div></div>
  <div class="tl" style="max-width:960px;margin:40px auto 0;">
    <div class="tl-line"></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">1979</div><div class="tl-h">Department Founded</div><div class="tl-t">Established by Rev. Fr. Joe Arimpoor SDB as the first PG Department of Sacred Heart College, with Community Development specialization.</div></div></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">1980</div><div class="tl-h">HRM Specialization Added</div><div class="tl-t">Human Resource Management introduced as a second specialization.</div></div></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">1987</div><div class="tl-h">Academic Autonomy</div><div class="tl-t">Autonomous status under University of Madras, enabling curricular innovation and institutional distinction.</div></div></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">1988</div><div class="tl-h">National First - Youth Development</div><div class="tl-t">Youth Development launched as the first postgraduate specialization of its kind in India.</div></div></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">1993</div><div class="tl-h">Co-Education</div><div class="tl-t">Co-education introduced, strengthening diversity and academic inclusion.</div></div></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">2000</div><div class="tl-h">Ph.D. Programme Launched</div><div class="tl-t">Doctoral programme initiated; College awarded Four-Star accreditation by NAAC.</div></div></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">2001</div><div class="tl-h">UGC Resource Centre</div><div class="tl-t">Recognized by UGC as Resource Centre for Updated Curriculum in Social Work.</div></div></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">2004</div><div class="tl-h">Silver Jubilee</div><div class="tl-t">25 Years of academic leadership celebrated.</div></div></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">2010</div><div class="tl-h">M.Phil. Programme</div><div class="tl-t">M.Phil. launched to strengthen research pathways for aspiring scholars.</div></div></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">2016</div><div class="tl-h">Curriculum Transformation</div><div class="tl-t">Restructured course framework aligned with contemporary professional needs.</div></div></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">2019</div><div class="tl-h">Ruby Jubilee</div><div class="tl-t">40 Years of Academic Leadership and Social Commitment celebrated.</div></div></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">2021</div><div class="tl-h">OBE Alignment</div><div class="tl-t">Curriculum aligned with Outcome-Based Education framework.</div></div></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">2023</div><div class="tl-h">TANSCHE Framework</div><div class="tl-t">Curriculum restructured per TANSCHE regulatory framework.</div></div></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">2024</div><div class="tl-h">Medical &amp; Psychiatric Social Work Added</div><div class="tl-t">Medical &amp; Psychiatric Social Work introduced as the fourth specialization.</div></div></div>
    <div class="tl-item"><div class="tl-card"><div class="tl-yr">2025</div><div class="tl-h">Extension Centres Established</div><div class="tl-t">Dedicated Extension Centres launched to strengthen specialization-linked field engagement.</div></div></div>
  </div>
</div></section>
</div><!-- /about -->

<!-- =========== FOUNDER =========== -->
<div id="page-founder" class="page">
<div class="pg-hdr"><h1>Our Founder</h1><p>Rev. Fr. Joe Arimpoor, SDB - The Visionary Who Built a Legacy</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span onclick="nav('about')">About</span><span>&#8250;</span><span class="cur">Our Founder</span></div></div>
<section class="sec"><div class="wrap">
<div class="g2">
  <div>
    <div class="prof-img" style="margin-bottom:18px;text-align:center;max-width:360px;margin-left:auto;margin-right:auto;"><img src="assets/images/our-founder.png" alt="Rev. Fr. Joe Arimpoor SDB" loading="lazy" decoding="async"></div>
    <div class="ibox" style="text-align:center;">
      <div style="font-family:'Playfair Display',serif;font-size:19px;color:var(--gold);font-weight:700;margin-bottom:4px;">Rev. Fr. Joe Arimpoor, SDB</div>
      <div style="font-size:13.5px;color:rgba(255,255,255,.7);">Founder Director (1979-1994)</div>
      <div style="font-size:12.5px;color:rgba(255,255,255,.5);margin-top:10px;padding-top:10px;border-top:1px solid rgba(255,255,255,.12);">University Gold Medalist, Loyola College Chennai (1979)</div>
      <div style="font-size:12px;color:rgba(255,255,255,.45);margin-top:4px;">Ph.D. - Columbia University, USA</div>
    </div>
    <div style="margin-top:18px;background:#efefef;border:1px solid #ddd;border-radius:16px;padding:18px;">
      <svg viewBox="0 0 720 720" role="img" aria-label="Theory, Research, Practice triangle" style="width:100%;height:auto;display:block;">
        <defs>
          <linearGradient id="founder-triangle-a" x1="0%" y1="100%" x2="100%" y2="0%">
            <stop offset="0%" stop-color="#57bf4e"/>
            <stop offset="48%" stop-color="#f2be2e"/>
            <stop offset="100%" stop-color="#2d86d6"/>
          </linearGradient>
        </defs>
        <rect width="720" height="720" fill="#efefef"/>
        <text x="360" y="105" text-anchor="middle" fill="#ea7c2a" font-size="42" font-weight="700" font-family="Arial, sans-serif">THEORY</text>
        <text x="115" y="610" text-anchor="middle" fill="#37a95d" font-size="42" font-weight="700" font-family="Arial, sans-serif">RESEARCH</text>
        <text x="595" y="610" text-anchor="middle" fill="#2d86d6" font-size="42" font-weight="700" font-family="Arial, sans-serif">PRACTICE</text>
        <path d="M360 165 L145 540 L575 540 Z" fill="none" stroke="url(#founder-triangle-a)" stroke-width="10" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </div>
  </div>
  <div>
    <div class="lbl">Visionary Founder</div>
    <h2 class="h2">Who Founded Our Legacy in Social Work Education?</h2>
    <div class="div"></div>
    <p style="font-size:16px;color:#555;line-height:1.82;margin-bottom:16px;">Rev. Fr. Joe Arimpoor, SDB, is the visionary founder of the Post Graduate &amp; Research Department of Social Work (Aided) at Sacred Heart College (Autonomous), Tirupattur. A distinguished educator, researcher, and institution builder, he dedicated over four decades to youth empowerment, professional social work education, and academic leadership.</p>
    <p style="font-size:15.5px;color:#555;line-height:1.82;margin-bottom:16px;">A University Gold Medalist from Loyola College, Chennai (1979), he combined academic excellence with grassroots engagement. In 1979, he founded the Department of Social Work at Sacred Heart College. In <strong>1988, he introduced Youth Development as a postgraduate specialization - the first such academic programme in the country.</strong></p>
    <p style="font-size:15px;color:#555;line-height:1.82;margin-bottom:20px;">He pursued advanced studies in the United States, earning an MS in Clinical Social Work and a Ph.D. in Sociology, with further doctoral research at Columbia University.</p>
    <h3 style="font-family:'Playfair Display',serif;font-size:19px;color:var(--navy);margin-bottom:14px;">His Transformative Legacy</h3>
    <div style="display:grid;gap:10px;margin-bottom:20px;">
      <div style="display:flex;gap:12px;align-items:flex-start;"><div style="width:26px;height:26px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:12px;font-weight:700;color:var(--navy);">&#10003;</div><p style="font-size:15px;color:#555;line-height:1.7;">A pioneering centre for Youth Development studies - first postgraduate specialization in India</p></div>
      <div style="display:flex;gap:12px;align-items:flex-start;"><div style="width:26px;height:26px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:12px;font-weight:700;color:var(--navy);">&#10003;</div><p style="font-size:15px;color:#555;line-height:1.7;">A platform integrating theory, fieldwork, and research</p></div>
      <div style="display:flex;gap:12px;align-items:flex-start;"><div style="width:26px;height:26px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:12px;font-weight:700;color:var(--navy);">&#10003;</div><p style="font-size:15px;color:#555;line-height:1.7;">A hub for academic innovation and curriculum development</p></div>
      <div style="display:flex;gap:12px;align-items:flex-start;"><div style="width:26px;height:26px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:12px;font-weight:700;color:var(--navy);">&#10003;</div><p style="font-size:15px;color:#555;line-height:1.7;">A centre producing socially committed professionals who serve India and the world</p></div>
    </div>
    <div class="qbox">
      <p style="font-style:italic;font-size:15.5px;color:var(--navy);line-height:1.75;">"Social work education must be socially relevant, ethically grounded, research-oriented, and youth-focused."</p>
      <p style="font-size:13px;color:#777;margin-top:8px;">- Rev. Fr. Joe Arimpoor, SDB</p>
    </div>
  </div>
</div>
</div></section>
</div><!-- /founder -->

<!-- =========== LEADERSHIP =========== -->
<div id="page-leadership" class="page">
<div class="pg-hdr"><h1>Leadership Legacy of the Department</h1><p>Visionary academic leaders who shaped the Department across decades.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span onclick="nav('about')">About</span><span>&#8250;</span><span class="cur">Past Leadership</span></div></div>
<section class="sec"><div class="wrap">
  <section class="integrated-section institution-hero" aria-labelledby="institution-legacy-heading">
    <div class="integrated-section-header tc">
      <div class="integrated-eyebrow" style="justify-content:center;">Institutional Heritage</div>
      <h2 class="integrated-heading" id="institution-legacy-heading">Leadership Legacy of the Institution</h2>
      <p class="integrated-copy" style="margin:0 auto;">The wider institutional story of Sacred Heart College is rooted in the Salesian vision of education, where faith, reason, discipline, and compassionate service together shape the life of the academic community.</p>
    </div>
    <div class="institution-image-shell">
      <img src="images/Don Bosco.png" alt="St. John Bosco" loading="lazy">
    </div>
  </section>

  <section class="integrated-section" aria-labelledby="core-values-heading">
    <div class="integrated-section-header">
      <div class="integrated-eyebrow">Salesian Foundation</div>
      <h2 class="integrated-heading" id="core-values-heading">Core Values Inspired by Don Bosco</h2>
      <p class="integrated-copy">These values express the formative spirit that shapes the College's academic culture and continue to influence how leadership, education, and service are understood across the institution.</p>
    </div>
    <div class="value-grid">
      <article class="value-card">
        <h3 class="value-title">Primacy of God</h3>
        <p class="value-text">This value flows from the mission of Sacred Heart College to nurture a sense of the Divine presence in nature and in every human person. It invites both staff and students to cultivate spiritual awareness and live with truth, purity, compassion, and service. By giving primacy to God, the community learns to see God in all people, to serve with humility, and to recognize that service to humanity is truly worship of God.</p>
      </article>
      <article class="value-card">
        <h3 class="value-title">Honesty</h3>
        <p class="value-text">Don Bosco's educational vision emphasized forming young people into honest and responsible citizens. Honesty builds trust, strengthens relationships, and contributes to the development of society. Through this value, the College seeks to form individuals who remain truthful to themselves and respectful toward others, fostering an environment of integrity and mutual respect.</p>
      </article>
      <article class="value-card">
        <h3 class="value-title">Respect for All</h3>
        <p class="value-text">The College strives to create a learning environment where dignity, equality, and mutual respect are upheld. Every student deserves an atmosphere that is safe, supportive, and free from discrimination or fear. Respect for all ensures that positive relationships flourish within the academic community and that every individual has the opportunity to grow and achieve their potential.</p>
      </article>
      <article class="value-card">
        <h3 class="value-title">Being Responsible</h3>
        <p class="value-text">Responsibility empowers individuals to act with accountability and integrity. A responsible person can be trusted to make thoughtful decisions and face challenges without blaming others. Through this value, the College encourages students to develop self-discipline, confidence, and the ability to take ownership of their actions and personal growth.</p>
      </article>
      <article class="value-card">
        <h3 class="value-title">Pursuit of Excellence</h3>
        <p class="value-text">The pursuit of excellence encourages students to discover their potential and strive toward meaningful achievement. It prepares young people to face life's challenges with determination and clarity. By nurturing a culture of excellence, the College inspires students to set high goals, embrace change positively, and continuously improve themselves in both academic and personal life.</p>
      </article>
    </div>
  </section>

  <section class="integrated-section" aria-labelledby="institutional-leadership-heading">
    <div class="integrated-section-header">
      <div class="integrated-eyebrow">Institutional Stewardship</div>
      <h2 class="integrated-heading" id="institutional-leadership-heading">Institutional Leadership</h2>
      <p class="integrated-copy">The Rector and Principal provide the spiritual, academic, and administrative guidance that sustains the College's mission and creates the wider institutional context within which the Department grows.</p>
    </div>
    <div class="institutional-stack">
      <article class="institutional-card">
        <img src="images/leadership/rector.jpeg" alt="Rev. Dr. Praveen Peter, SDB" loading="lazy">
        <div class="institutional-card-body">
          <div class="institutional-role">Rector</div>
          <h3 class="institutional-name">Rev. Dr. Praveen Peter, SDB</h3>
          <p class="institutional-copy">The Rector of Sacred Heart College serves as the spiritual and administrative guide of the institution. Inspired by the Salesian tradition of St. John Bosco, the Rector ensures that the College remains faithful to its mission of holistic education, spiritual growth, and social responsibility. His leadership strengthens the College&apos;s commitment to forming young people who are intellectually competent, morally upright, and socially responsible.</p>
        </div>
      </article>
      <article class="institutional-card">
        <img src="images/leadership/principal.jpeg" alt="Rev. Dr. D. Maria Antony Raj, SDB" loading="lazy">
        <div class="institutional-card-body">
          <div class="institutional-role">Principal</div>
          <h3 class="institutional-name">Rev. Dr. D. Maria Antony Raj, SDB</h3>
          <p class="institutional-copy">The Principal of Sacred Heart College provides academic leadership and strategic direction to the institution. Under the Principal's guidance, the College continues to strengthen its academic programs, research initiatives, and student development opportunities. His leadership ensures that the institution maintains high standards of excellence while nurturing innovation, integrity, and service-oriented learning.</p>
        </div>
      </article>
    </div>
  </section>

  <div class="lbl">Heads of Department</div>
  <h2 class="h2">Leadership Legacy of the Department</h2>
  <div class="div"></div>
  <p class="lead" style="margin-bottom:40px;">The Department&rsquo;s academic journey has been shaped by visionary leaders whose scholarship, administrative foresight, and commitment to social transformation have guided its growth across decades. Their leadership not only strengthened academic foundations but also expanded the Department&rsquo;s engagement with research, professional practice, and community development.</p>
  <section class="integrated-section" aria-labelledby="legacy-leaders-heading">
    <div class="integrated-section-header">
      <div class="integrated-eyebrow">Legacy Leadership</div>
      <h3 class="integrated-heading" id="legacy-leaders-heading">Former Leaders</h3>
      <p class="integrated-copy">Portraits of the academic leaders whose stewardship shaped the Department&rsquo;s direction, identity, and standards across generations.</p>
    </div>
    <div class="legacy-grid" id="legacy-leaders-grid"></div>
  </section>
  <section class="integrated-section" aria-labelledby="leadership-timeline-heading">
    <div class="integrated-section-header">
      <div class="integrated-eyebrow">Leadership Through the Years</div>
      <h3 class="integrated-heading" id="leadership-timeline-heading">Leadership Through the Years</h3>
      <p class="integrated-copy">A concise chronological view of the Department&rsquo;s leadership journey, with each leader connected to the same full profile used in the card grid above.</p>
    </div>
    <div class="tl" id="leadership-timeline-list"></div>
  </section>
</div></section>
</div><!-- /leadership -->

<!-- =========== FACULTY =========== -->
<div id="page-faculty" class="page">
<div class="pg-hdr"><h1>Our Faculty</h1><p>A dedicated team of scholars, researchers, and practitioners committed to excellence in social work education.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span onclick="nav('about')">About</span><span>&#8250;</span><span class="cur">Our Faculty</span></div></div>
<section class="sec"><div class="wrap">
  <div class="tc" style="margin-bottom:40px;"><div class="lbl">Current Faculty</div><h2 class="h2">Meet Our Academic Team</h2><div class="div div-c"></div></div>
  <!-- HoD -->
  <div style="background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.1);margin-bottom:40px;">
    <div style="background:var(--navy);padding:14px 24px;"><h3 style="color:var(--gold);font-family:'Playfair Display',serif;font-size:15px;letter-spacing:.5px;">Head of Department</h3></div>
    <div style="padding:32px;display:flex;gap:28px;align-items:flex-start;flex-wrap:wrap;">
        <img src="assets/images/faculty/Dr. C. R. Christy Anandan.jpeg" alt="Dr. C. R. Christi Anandan" style="width:170px;height:190px;object-fit:cover;object-position:top center;border-radius:12px;border:3px solid var(--gold);flex-shrink:0;display:block;" loading="lazy" decoding="async">
      <div style="flex:1;min-width:250px;">
        <h3 style="font-family:'Playfair Display',serif;font-size:23px;color:var(--navy);margin-bottom:4px;">Dr. C. R. Christi Anandan</h3>
        <div style="color:var(--gold);font-size:14px;font-weight:600;margin-bottom:12px;">Head &amp; Associate Professor - Human Resource Management</div>
        <div style="margin-bottom:16px;"><span class="qtag">MSW</span><span class="qtag">M.Phil.</span><span class="qtag">Ph.D.</span><span class="qtag">UGC-NET</span><span class="qtag">Head of Department</span></div>
        <p style="font-size:15px;color:#555;line-height:1.8;">Dr. C. R. Christi Anandan serves as Head and Associate Professor in the Department of Social Work, specializing in Human Resource Management. A UGC-NET qualified doctoral scholar, his research spans organizational behaviour, emotional intelligence, workforce diversity, employee wellbeing, job satisfaction, HRIS perception, and managerial effectiveness. Beyond teaching, he has led large-scale Skill Development Training Needs Assessments and youth programme impact studies across India and Sri Lanka, generating significant research income and institutional consultancy.</p>
      </div>
    </div>
  </div>
  <!-- Faculty Grid -->
  <h3 style="font-family:'Playfair Display',serif;font-size:22px;color:var(--navy);margin-bottom:24px;padding-bottom:10px;border-bottom:2px solid var(--gold);">Faculty Members</h3>
  <div class="fac-grid">
    <div class="fac"><div class="fac-photo"><img src="assets/images/faculty/Faculty new/Andrews.jpeg" alt="Rev. Fr. Andrews Raja J" loading="lazy" decoding="async"></div><div class="fac-info"><div class="fac-name">Rev. Fr. J. Andrews Raja</div><div class="fac-role">Assistant Professor</div><div class="fac-spec">Community Development</div><p style="font-size:11.5px;color:#777;margin-top:6px;">B.Com | M.A. Social Work (TISS, Mumbai) | UGC-NET</p></div></div>
    <div class="fac"><div class="fac-photo"><img src="assets/images/faculty/Faculty new/Arockiaraj.jpeg" alt="Dr. K. Arockiaraj" loading="lazy" decoding="async"></div><div class="fac-info"><div class="fac-name">Dr. K. Arockiaraj</div><div class="fac-role">Assistant Professor</div><div class="fac-spec">Youth Development</div><p style="font-size:11.5px;color:#777;margin-top:6px;">MSW | M.Phil. | Ph.D. | UGC-NET</p></div></div>
    <div class="fac"><div class="fac-photo"><img src="assets/images/faculty/clayton.jpg" alt="Dr. Clayton Michael Fonceca" loading="lazy" decoding="async"></div><div class="fac-info"><div class="fac-name">Dr. Clayton Michael Fonceca</div><div class="fac-role">Assistant Professor</div><div class="fac-spec">Human Resource Management</div><p style="font-size:11px;color:#777;margin-top:6px;">Double Gold Medalist | Ph.D. | UGC-NET | IELTS 8.0<br>67+ Scopus/WoS articles</p></div></div>
    <div class="fac"><div class="fac-photo"><img src="assets/images/faculty/ambrose.jpg" alt="Rev. Fr. Henry Daniel Ambrose S" loading="lazy" decoding="async"></div><div class="fac-info"><div class="fac-name">Rev. Fr. S. Henry Daniel Ambrose</div><div class="fac-role">Assistant Professor</div><div class="fac-spec">Youth Development</div><p style="font-size:11.5px;color:#777;margin-top:6px;">M.A. | M.Phil. | SET | UGC-NET</p></div></div>
    <div class="fac"><div class="fac-photo"><img src="assets/images/faculty/Faculty new/selvam.jpeg" alt="Dr. T. Selvam" loading="lazy" decoding="async"></div><div class="fac-info"><div class="fac-name">Dr. T. Selvam</div><div class="fac-role">Assistant Professor</div><div class="fac-spec">Community Development</div><p style="font-size:12px;color:#888;margin-top:8px;">MSW | M.Phil. | Ph.D. | UGC-NET Qualified<br>Specialization: Community Development</p></div></div>
    <div class="fac"><div class="fac-photo"><img src="assets/images/faculty/moieeson.jpg" alt="Mr. Moieeson Thairiyam D" loading="lazy" decoding="async"></div><div class="fac-info"><div class="fac-name">Mr. Moieeson Thairiyam D</div><div class="fac-role">Assistant Professor</div><div class="fac-spec">Medical &amp; Psychiatric Social Work</div><p style="font-size:11.5px;color:#777;margin-top:6px;">MSW | M.Phil.</p></div></div>
    <div class="fac"><div class="fac-photo"><img src="assets/images/faculty/preethi.jpg" alt="Ms. M. Preethi" loading="lazy" decoding="async"></div><div class="fac-info"><div class="fac-name">Ms. M. Preethi</div><div class="fac-role">Assistant Professor</div><div class="fac-spec">Medical &amp; Psychiatric Social Work</div><p style="font-size:11.5px;color:#777;margin-top:6px;">MSW | SET | Diploma in Community Mental Health</p></div></div>
  </div>
</div></section>
</div><!-- /faculty -->

<!-- =========== PROGRAMMES =========== -->
<div id="page-programmes" class="page">
<div class="pg-hdr"><h1>Programmes Offered</h1><p>A future-ready MSW programme with four specializations and a Ph.D. programme for advanced research.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span class="cur">Programmes</span></div></div>
<section class="sec"><div class="wrap">
  <div class="stabs" id="stabs">
    <button class="stab active" onclick="sp('overview',this)">MSW Overview</button>
    <button class="stab" onclick="sp('hrm',this)">Human Resource Management</button>
    <button class="stab" onclick="sp('cd',this)">Community Development</button>
    <button class="stab" onclick="sp('yd',this)">Youth Development</button>
    <button class="stab" onclick="sp('mp',this)">Medical &amp; Psychiatric Social Work</button>
    <button class="stab" onclick="sp('phd',this)">Ph.D. Programme</button>
  </div>

  <!-- OVERVIEW -->
  <div class="spanel active" id="sp-overview">
    <div class="g2">
      <div>
        <div class="lbl">Master of Social Work - Aided Programme</div>
        <h2 class="h2">A Future-Ready MSW Programme</h2><div class="div"></div>
        <p style="font-size:15.5px;color:#555;line-height:1.8;margin-bottom:16px;">The MSW Aided Programme (Restructured 2026 onwards) is a professionally designed, four-semester postgraduate degree integrating theory, field immersion, research analytics, policy engagement, and industry specialization - preparing socially responsible and career-ready professionals.</p>
        <p style="font-size:15px;color:#555;line-height:1.8;margin-bottom:22px;">With 91 credits + value-added certifications, continuous fieldwork, research training in SPSS &amp; NVivo, and specialization pathways aligned with emerging societal needs, the programme transforms students into competent, ethical, and innovation-driven social work practitioners.</p>
        <div class="ibox">
          <h3>Programme Structure</h3>
          <div class="irow"><span>Duration</span><span>2 Years (4 Semesters)</span></div>
          <div class="irow"><span>Total Credits</span><span>91 + 4 (NPTEL/DBCSD)</span></div>
          <div class="irow"><span>Total Marks</span><span>3100</span></div>
          <div class="irow"><span>Fieldwork</span><span>All 4 Semesters</span></div>
          <div class="irow"><span>Internship</span><span>Concurrent &amp; Block</span></div>
          <div class="irow"><span>Research Project</span><span>Mandatory Capstone</span></div>
        </div>
      </div>
      <div>
        <h3 style="font-family:'Playfair Display',serif;font-size:20px;color:var(--navy);margin-bottom:18px;">Four Specializations</h3>
        <div style="display:grid;gap:14px;">
          <div style="background:#fff;border-radius:12px;padding:18px;box-shadow:0 2px 10px rgba(0,0,0,.07);border-left:4px solid var(--gold);cursor:pointer;" onclick="sp('hrm',null)"><div style="font-family:'Playfair Display',serif;font-size:15.5px;color:var(--navy);font-weight:700;margin-bottom:5px;">&#127970; Human Resource Management (HRM)</div><div style="font-size:13.5px;color:#555;">Blends social work values with modern HR management for corporate and development sectors.</div></div>
          <div style="background:#fff;border-radius:12px;padding:18px;box-shadow:0 2px 10px rgba(0,0,0,.07);border-left:4px solid var(--navy);cursor:pointer;" onclick="sp('cd',null)"><div style="font-family:'Playfair Display',serif;font-size:15.5px;color:var(--navy);font-weight:700;margin-bottom:5px;">&#127807; Community Development (CD)</div><div style="font-size:13.5px;color:#555;">Holistic development of rural and urban communities through participatory engagement.</div></div>
          <div style="background:#fff;border-radius:12px;padding:18px;box-shadow:0 2px 10px rgba(0,0,0,.07);border-left:4px solid var(--gold);cursor:pointer;" onclick="sp('yd',null)"><div style="font-family:'Playfair Display',serif;font-size:15.5px;color:var(--navy);font-weight:700;margin-bottom:5px;">&#127775; Youth Development (YD) - India's First</div><div style="font-size:13.5px;color:#555;">First postgraduate specialization in Youth Development in India (1988).</div></div>
          <div style="background:#fff;border-radius:12px;padding:18px;box-shadow:0 2px 10px rgba(0,0,0,.07);border-left:4px solid var(--navy);cursor:pointer;" onclick="sp('mp',null)"><div style="font-family:'Playfair Display',serif;font-size:15.5px;color:var(--navy);font-weight:700;margin-bottom:5px;">&#127973; Medical &amp; Psychiatric Social Work (M&amp;P)</div><div style="font-size:13.5px;color:#555;">Integrates social work expertise with healthcare and mental health practice.</div></div>
        </div>
      </div>
    </div>
  </div>

  <!-- HRM -->
  <div class="spanel" id="sp-hrm">
    <div class="lbl">Specialization</div><h2 class="h2">Human Resource Management (HRM)</h2><div class="div"></div>
    <div class="g2 prog-panel-grid" style="grid-template-columns:minmax(0,1.08fr) minmax(380px,.92fr);gap:44px;align-items:start;">
      <div>
        <p style="font-size:15.5px;color:#555;line-height:1.8;margin-bottom:16px;">The MSW-HR programme offers an integrated approach combining core social work values with contemporary human resource management practices, aiming to develop competent HR professionals who can respond effectively to the needs of modern organizations.</p>
        <p style="font-size:15px;color:#555;line-height:1.8;margin-bottom:16px;">The curriculum includes Human Resource Management, Labour Legislation, Industrial Relations, and Corporate Social Responsibility. Emphasis is placed on experiential learning through concurrent fieldwork, block fieldwork, and research projects.</p>
        <p style="font-size:15px;color:#555;line-height:1.8;">Focused training in Skill Matrix &amp; Competency Mapping, data processing using SPSS and NVivo, and HR in the service sector enhances students' professional readiness.</p>
        <div style="background:var(--navy);border-radius:10px;padding:18px;margin-top:20px;"><h4 style="color:var(--gold);font-size:14px;margin-bottom:8px;">Extension Centre</h4><p style="color:rgba(255,255,255,.78);font-size:14px;line-height:1.65;"><strong>Talent Forge</strong> - The HR Extension Centre providing career readiness, employer engagement, and professional development support.</p></div>
      </div>
      <div class="prog-panel-media-wrap" style="padding-top:32px;">
        <div class="prog-panel-media" style="border-radius:18px;overflow:hidden;box-shadow:0 14px 34px rgba(13,35,64,.14);display:flex;align-items:center;justify-content:center;">
          <img src="assets/images/gallery/five-s-gallery.png" alt="Human Resource Management activity" style="display:block;width:100%;height:auto;max-height:420px;object-fit:contain;object-position:center;" loading="lazy" decoding="async">
        </div>
      </div>
    </div>
    <section class="specialization-network" id="programme-network-hrm" aria-labelledby="programme-network-heading-hrm"></section>
  </div>

  <!-- CD -->
  <div class="spanel" id="sp-cd">
    <div class="lbl">Specialization</div><h2 class="h2">Community Development (CD)</h2><div class="div"></div>
    <div class="g2 prog-panel-grid" style="grid-template-columns:minmax(0,1.08fr) minmax(380px,.92fr);gap:44px;align-items:start;">
      <div>
        <p style="font-size:15.5px;color:#555;line-height:1.8;margin-bottom:16px;">The Community Development specialization focuses on the holistic development of both rural and urban communities. It prepares students to take up responsible roles such as Community Development Officers, Programme Coordinators, and Monitoring and Evaluation Officers in government departments, NGOs, and civil society organizations.</p>
        <p style="font-size:15px;color:#555;line-height:1.8;">The specialization provides opportunities in research, training, and corporate social responsibility, enabling students to contribute meaningfully to community welfare and sustainable development initiatives aligned with the SDGs.</p>
        <div style="background:var(--navy);border-radius:10px;padding:18px;margin-top:20px;"><h4 style="color:var(--gold);font-size:14px;margin-bottom:8px;">Extension Centre</h4><p style="color:rgba(255,255,255,.78);font-size:14px;line-height:1.65;"><strong>Centre for Community Building &amp; Good Governance</strong> - Anchoring CD field practice with village adoption and SDG-aligned community interventions.</p></div>
      </div>
      <div class="prog-panel-media-wrap" style="padding-top:32px;">
        <div class="prog-panel-media" style="border-radius:18px;overflow:hidden;box-shadow:0 14px 34px rgba(13,35,64,.14);display:flex;align-items:center;justify-content:center;">
          <img src="assets/images/gallery/community-development.png" alt="Community Development activity" style="display:block;width:100%;height:auto;max-height:420px;object-fit:contain;object-position:center;">
        </div>
      </div>
    </div>
    <section class="specialization-network" id="programme-network-cd" aria-labelledby="programme-network-heading-cd"></section>
  </div>

  <!-- YD -->
  <div class="spanel" id="sp-yd">
    <div class="lbl">Specialization - A National Pioneer Since 1988</div><h2 class="h2">Youth Development (YD)</h2><div class="div"></div>
    <div style="background:rgba(200,150,42,.1);border-left:4px solid var(--gold);border-radius:0 10px 10px 0;padding:14px 18px;margin-bottom:26px;"><p style="font-size:14.5px;color:var(--navy);font-weight:600;">&#127942; National First: Youth Development was introduced as India's first postgraduate specialization of its kind in 1988 - under the founding vision of Rev. Fr. Joe Arimpoor, SDB.</p></div>
    <div class="g2 prog-panel-grid" style="grid-template-columns:minmax(0,1.08fr) minmax(380px,.92fr);gap:44px;align-items:start;">
      <div>
        <p style="font-size:15.5px;color:#555;line-height:1.8;margin-bottom:16px;">The Youth Development specialization concentrates on youth policy, youth development, and youth work, with a strong emphasis on community-based practice. Students are trained to address the developmental needs and challenges of young people through structured interventions and support systems.</p>
        <p style="font-size:15px;color:#555;line-height:1.8;">Graduates find opportunities in NGOs, hospitals, counselling centres, career guidance centres, youth skill training centres, and industries - playing a vital role in empowering young individuals and promoting their overall well-being.</p>
        <div style="background:var(--navy);border-radius:10px;padding:18px;margin-top:20px;"><h4 style="color:var(--gold);font-size:14px;margin-bottom:8px;">Extension Centre</h4><p style="color:rgba(255,255,255,.78);font-size:14px;line-height:1.65;"><strong>Centre for Positive Youth Development</strong> - Driving youth leadership, the Job Box career platform, and community-based youth interventions.</p></div>
      </div>
      <div class="prog-panel-media-wrap" style="padding-top:32px;">
        <div class="prog-panel-media" style="border-radius:18px;overflow:hidden;box-shadow:0 14px 34px rgba(13,35,64,.14);display:flex;align-items:center;justify-content:center;">
          <img src="assets/images/gallery/disaster.png" alt="Youth Development activity" style="display:block;width:100%;height:auto;max-height:420px;object-fit:contain;object-position:center;">
        </div>
      </div>
    </div>
    <section class="specialization-network" id="programme-network-yd" aria-labelledby="programme-network-heading-yd"></section>
  </div>

  <!-- MP -->
  <div class="spanel" id="sp-mp">
    <div class="lbl">Specialization - New in 2024</div><h2 class="h2">Medical &amp; Psychiatric (M&amp;P)</h2><div class="div"></div>
    <div class="g2 prog-panel-grid" style="grid-template-columns:minmax(0,1.08fr) minmax(380px,.92fr);gap:44px;align-items:start;">
      <div>
        <p style="font-size:15.5px;color:#555;line-height:1.8;margin-bottom:16px;">The Medical and Psychiatric Social Work specialization focuses on promoting holistic health and psychosocial well-being by integrating social work principles with healthcare practice. It equips students with the knowledge and skills required to work effectively in hospitals, mental health institutions, rehabilitation centres, counselling settings, and community health programmes.</p>
        <p style="font-size:15px;color:#555;line-height:1.8;margin-bottom:16px;">The curriculum emphasizes understanding medical conditions, mental health disorders, patient care, family counselling, casework, and psychosocial interventions, supported by intensive fieldwork and practical training.</p>
        <div style="background:rgba(200,150,42,.1);border-radius:10px;padding:14px;margin-bottom:16px;"><p style="font-size:14px;color:var(--navy);"><strong>Introduced in 2024</strong> - expanding the Department's contribution to healthcare-integrated social work practice.</p></div>
        <div style="background:var(--navy);border-radius:10px;padding:18px;"><h4 style="color:var(--gold);font-size:14px;margin-bottom:8px;">Extension Centre</h4><p style="color:rgba(255,255,255,.78);font-size:14px;line-height:1.65;"><strong>Centre for Holistic Health and Wellbeing (MNP)</strong> - Mental health advocacy, psychosocial support, and community-based health interventions.</p></div>
      </div>
      <div class="prog-panel-media-wrap" style="padding-top:32px;">
        <div class="prog-panel-media" style="border-radius:18px;overflow:hidden;box-shadow:0 14px 34px rgba(13,35,64,.14);display:flex;align-items:center;justify-content:center;">
          <img src="images/programmes/mnp-pic.jpeg" alt="Medical and Psychiatric Social Work activity" style="display:block;width:100%;height:auto;max-height:420px;object-fit:cover;object-position:center 30%;">
        </div>
      </div>
    </div>
    <section class="specialization-network" id="programme-network-mp" aria-labelledby="programme-network-heading-mp"></section>
  </div>

  <!-- PHD -->
  <div class="spanel" id="sp-phd">
    <div class="lbl">Research Programme</div><h2 class="h2">Ph.D. Programme in Social Work</h2><div class="div"></div>
    <div class="g2">
      <div>
        <p style="font-size:15.5px;color:#555;line-height:1.8;margin-bottom:16px;">The Department offers Ph.D. Programmes in Social Work in both full-time and part-time modes, reflecting its commitment to advancing knowledge and research in social work education since 2000.</p>
        <p style="font-size:15px;color:#555;line-height:1.8;margin-bottom:16px;">Initiated under the leadership of Rev. Dr. Stanislaus Swaminathan, the doctoral programme elevated the Department into a recognized Postgraduate and Research Centre. Doctoral research spans themes including community development, HRM, youth development, mental health, tribal communities, and social policy.</p>
        <p style="font-size:15px;color:#555;line-height:1.8;">The Department also offered an M.Phil. programme (launched 2010) to strengthen research pathways for aspiring scholars.</p>
      </div>
      <div>
        <div class="ibox" style="margin-bottom:16px;">
          <h3>Programme Details</h3>
          <div class="irow"><span>Modes</span><span>Full-time &amp; Part-time</span></div>
          <div class="irow"><span>Launched</span><span>2000</span></div>
          <div class="irow"><span>University</span><span>Thiruvalluvar University</span></div>
          <div class="irow"><span>UGC Status</span><span style="color:var(--gold);">Resource Centre</span></div>
        </div>
        <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 2px 10px rgba(0,0,0,.07);">
          <h4 style="font-family:'Playfair Display',serif;font-size:16px;color:var(--navy);margin-bottom:12px;">Research Focus Areas</h4>
          <div style="display:flex;flex-wrap:wrap;gap:8px;">
            <span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12.5px;font-weight:600;color:var(--navy);">Youth Development</span>
            <span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12.5px;font-weight:600;color:var(--navy);">Community Development</span>
            <span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12.5px;font-weight:600;color:var(--navy);">Human Resources</span>
            <span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12.5px;font-weight:600;color:var(--navy);">Mental Health</span>
            <span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12.5px;font-weight:600;color:var(--navy);">Tribal Communities</span>
            <span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12.5px;font-weight:600;color:var(--navy);">Social Policy</span>
            <span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12.5px;font-weight:600;color:var(--navy);">CSR</span>
            <span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12.5px;font-weight:600;color:var(--navy);">Disaster Management</span>
          </div>
        </div>
      </div>
    </div>
    <div class="integrated-section" aria-labelledby="phd-guides-heading" style="margin-top:34px;">
      <div class="integrated-section-header" style="margin-bottom:18px;">
        <div class="integrated-eyebrow">Research Supervision</div>
        <h3 class="integrated-heading" id="phd-guides-heading">PHD Guides</h3>
        <p class="integrated-copy">Faculty supervisors guiding doctoral scholars through research design, sustained inquiry, and advanced academic mentoring.</p>
      </div>
      <div class="guides-shell">
        <div class="guides-topline"></div>
        <div class="guides-list" id="phd-guides-list"></div>
      </div>
    </div>
  </div>
</div></section>
</div><!-- /programmes -->

<!-- =========== EXPERTISE =========== -->
<div id="page-expertise" class="page">
<div class="pg-hdr"><h1>Research &amp; Expertise</h1><p>Four decades of training, research, consultancy, academic dialogue, and knowledge creation - shaping Social Work education in India.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span class="cur">Research &amp; Expertise</span></div></div>
<section class="stats exp-stats">
  <div class="wrap">
    <div class="tc" style="margin-bottom:24px;">
      <div class="lbl">Academic &amp; Research Output - In Numbers</div>
      <h2 class="h2" style="margin-bottom:6px;">Academic &amp; Research Output - In Numbers</h2>
      <div style="font-size:13px;color:#687287;text-transform:uppercase;letter-spacing:1.4px;">Up to 2026</div>
    </div>
    <div class="stats-inner">
      <div class="exp-stat-card"><div class="sn">68</div><div class="sl">Training Programmes Conducted</div></div>
      <div class="exp-stat-card"><div class="sn">54</div><div class="sl">Conferences, Workshops &amp; Seminars Organized</div></div>
      <div class="exp-stat-card"><div class="sn">16</div><div class="sl">Books Published by Existing Faculty</div></div>
      <div class="exp-stat-card"><div class="sn">150+</div><div class="sl">Research Papers Published by Existing Faculty</div></div>
      <div class="exp-stat-card"><div class="sn">60+</div><div class="sl">Major Research &amp; Consultancy Projects</div></div>
      <div class="exp-stat-card"><div class="sn">59,000</div><div class="sl">Households Covered (Largest Poverty Study)</div></div>
      <div class="exp-stat-card"><div class="sn">53,263</div><div class="sl">Youth Surveyed Across 22 States</div></div>
      <div class="exp-stat-card"><div class="sn">8,012</div><div class="sl">Women Covered in Health Study</div></div>
      <div class="exp-stat-card"><div class="sn">2,204</div><div class="sl">Respondents in 75-Year Institutional Impact Study</div></div>
    </div>
  </div>
</section>
<section class="sec"><div class="wrap">

  <div class="stabs" id="exp-stabs">
    <button class="stab active" onclick="expTab('training',this)">Training &amp; Professional</button>
    <button class="stab" onclick="expTab('consultancy',this)">Research &amp; Consultancy</button>
    <button class="stab" onclick="expTab('academic',this)">Cultivated Academic</button>
    <button class="stab" onclick="expTab('books',this)">Contribute to Knowledge</button>
    <button class="stab" onclick="expTab('journals',this)">Faculty Members Contribute</button>
  </div>

  <div class="spanel active" id="exp-training">
    <div class="lbl">Capacity Building Across India</div>
    <h2 class="h2">Training &amp; Professional Development</h2><div class="div"></div>
    <p style="font-size:15.5px;color:#555;line-height:1.82;margin-bottom:28px;">Faculty members have served as resource persons, trainers, and programme facilitators across leading national institutions, government bodies, NGOs, universities, and industries - delivering structured training in research methodology, youth work, employability, leadership, stress management, SPSS, and community development.</p>
    <div id="expertise-training-list" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:16px;"></div>
  </div>

  <div class="spanel" id="exp-consultancy">
    <div class="lbl">Multi-State Impact Work</div>
    <h2 class="h2">Research &amp; Consultancy Excellence</h2><div class="div"></div>
    <p style="font-size:15.5px;color:#555;line-height:1.82;margin-bottom:28px;">For over four decades, the Department has advanced evidence-based research and field consultancy across India and South Asia - spanning multidimensional poverty assessments, gender studies, CSR evaluations, institutional audits, UNICEF collaborations, and youth programme impact evaluations - covering 59,000+ households and 50,000+ youth.</p>
    <div id="expertise-consultancy-list" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:16px;"></div>
  </div>

  <div class="spanel" id="exp-academic">
    <div class="lbl">Conferences, Workshops &amp; Seminars</div>
    <h2 class="h2">Cultivated Academic Dialogue</h2><div class="div"></div>
    <p style="font-size:15.5px;color:#555;line-height:1.82;margin-bottom:28px;">For over four decades, the Department has actively organized and participated in international, national, and institutional platforms - fostering critical dialogue in youth development, gender justice, governance, mental health, sustainability, and professional social work practice.</p>
    <div class="tl" id="expertise-academic-timeline"></div>
  </div>

  <div class="spanel" id="exp-books">
    <div class="lbl">Faculty Authored &amp; Edited Volumes</div>
    <h2 class="h2">Contribute to Knowledge Through Books</h2><div class="div"></div>
    <p style="font-size:15.5px;color:#555;line-height:1.82;margin-bottom:28px;">The current faculty members of the Department actively contribute to academic scholarship, professional practice, and institutional thought leadership through authored and edited volumes. Their publications reflect expertise in social work practice, youth development, leadership, accreditation, research methodology, psychology, disaster management, and community transformation.</p>
    <div id="faculty-book-years" style="display:flex;flex-direction:column;gap:24px;"></div>
  </div>

  <div class="spanel" id="exp-journals">
    <div class="lbl">Peer-Reviewed Research Publications</div>
    <h2 class="h2">How do the Existing Faculty Members Contribute to Scholarly Research Through Journal Publications?</h2><div class="div"></div>
    <p style="font-size:15.5px;color:#555;line-height:1.82;margin-bottom:12px;">The existing faculty members of the Department actively contribute to national and international scholarship through peer-reviewed research publications. These publications span organizational behaviour, HRM, governance, youth studies, gender justice, employability, CSR, public policy, community development, and social psychology.</p>
    <div style="background:var(--navy);border-radius:12px;padding:20px 24px;margin-bottom:28px;display:flex;flex-wrap:wrap;gap:18px;align-items:center;">
      <div style="text-align:center;padding:0 12px;border-right:1px solid rgba(255,255,255,.2);"><div style="font-size:26px;font-weight:700;color:var(--gold);font-family:'Playfair Display',serif;">67+</div><div style="font-size:11px;color:rgba(255,255,255,.7);letter-spacing:.5px;">Scopus/WoS Articles</div></div>
      <div style="text-align:center;padding:0 12px;border-right:1px solid rgba(255,255,255,.2);"><div style="font-size:26px;font-weight:700;color:var(--gold);font-family:'Playfair Display',serif;">Top 5</div><div style="font-size:11px;color:rgba(255,255,255,.7);letter-spacing:.5px;">Most Cited in TN Social Work</div></div>
      <div style="flex:1;min-width:200px;"><p style="font-size:13.5px;color:rgba(255,255,255,.82);line-height:1.7;">Dr. Clayton Michael Fonceca ranks among the <strong style="color:var(--gold);">top 5 most cited faculty</strong> in Social Work in Tamil Nadu with 67+ articles in Scopus, WoS, and UGC journals. Two Ph.D. scholars have successfully completed under his supervision.</p></div>
    </div>
    <div id="faculty-research-years" style="display:flex;flex-direction:column;gap:24px;"></div>
  </div>

</div></section>
</div><!-- /expertise -->
<!-- =========== BEST PRACTICES =========== -->
<div id="page-bestpractices" class="page">
<div class="pg-hdr"><h1>Best Practices</h1><p>Distinctive academic and community initiatives that define our Department's character and impact.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span class="cur">Best Practices</span></div></div>
<section class="sec"><div class="wrap">
  <div class="bp-grid">
    <div class="bpc"><div class="bpn">01</div><div class="bpt">4G - Go Green, Grow Green</div><p class="bpx">The Department promotes environmental responsibility through its green initiative titled "4G - Go Green, Grow Green," organized in collaboration with the Lions Club of Tirupattur Host. This initiative reflects the institution's commitment to sustainability, ecological awareness, and climate-conscious campus development. By encouraging tree plantation, environmental sensitization, and student participation in eco-friendly practices, the programme nurtures environmental stewardship among young professionals. It reinforces the idea that social work education must respond not only to social issues but also to ecological sustainability and intergenerational responsibility.</p></div>
    <div class="bpc"><div class="bpn">02</div><div class="bpt">5S Practice</div><p class="bpx">Industry-Integrated Experiential Learning (5S Practice) Bridging academia with industry, the Department organizes hands-on skill development initiatives such as the 5S Workshop, delivered by experienced industry professionals including representatives from Gabriel India Ltd., Genau Extrusions Pvt. Ltd., and Calimere Technologies. These sessions provide practical exposure to workplace organization, efficiency systems, and professional discipline. The learning extends beyond theory, as students apply the 5S methodology within academic spaces, demonstrating experiential learning in action. Such industry-academia collaboration enhances employability skills, organizational competence, and professional preparedness.</p></div>
    <div class="bpc"><div class="bpn">03</div><div class="bpt">Rural Camp - Experiential Learning in Community Settings</div><p class="bpx">An annual residential rural camp immerses students in the realities of rural life and community challenges. Students design and implement interventions for health, sanitation, education, women's empowerment, and youth development. This signature practice bridges academic theory with grassroots social work, building professional empathy, cultural sensitivity, and problem-solving capacity.</p></div>
    <div class="bpc"><div class="bpn">04</div><div class="bpt">Village Adoption &amp; Sustainable Community Engagement</div><p class="bpx">By adopting the villages of Annadapatti, Karuppanur, Palnankupaam, Mel Achamangalm, and Chinna Vengayapalli, the Department ensures structured, long-term community partnership. Interventions are aligned with the Sustainable Development Goals (SDGs) - focusing on health awareness, sanitation, educational support, women's empowerment, youth skill development, and environmental conservation.</p></div>
    <div class="bpc"><div class="bpn">05</div><div class="bpt">Job Box - Career Readiness &amp; Employability Support</div><p class="bpx">The Job Box initiative, led by the Centre for Positive Youth Development, serves as a dynamic employability platform connecting students with real-world opportunities. By regularly sharing sector-wise job postings, employer engagement updates, and student success stories, it creates a structured pathway from academic training to professional placement in NGOs, industries, healthcare, and development agencies.</p></div>
    <div class="bpc"><div class="bpn">06</div><div class="bpt">Dedicated Extension Centres (Est. 2025)</div><p class="bpx">In 2025, the Department established three dedicated Extension Centres aligned with its specialization pathways: <strong>Talent Forge</strong> (HRM), <strong>Centre for Holistic Health and Wellbeing</strong> (MNP), and <strong>Centre for Community Building &amp; Good Governance</strong> - anchoring applied learning with societal impact.</p></div>
    <div class="bpc"><div class="bpn">07</div><div class="bpt">Newsletter &amp; Placement Brochure</div><p class="bpx">The Department publishes its own annual Newsletter documenting scholarly initiatives, field innovations, and student achievements - fostering a culture of reflection and knowledge dissemination. A professionally curated Placement Brochure showcases student competencies, internships, research, and career readiness, building strong linkages with NGOs, industries, CSR units, and development agencies.</p></div>
    <div class="bpc"><div class="bpn">08</div><div class="bpt">Faculty-Student Relationship as Unique Selling Point</div><p class="bpx">The Department's unique selling point is the deep faculty-student relationship, which plays a vital role in the transformation of students with commitment and professional capacity. Faculty function not only as instructors but as mentors and role models - nurturing students' personal and professional growth through regular dialogue, academic engagement, and co-curricular collaboration.</p></div>
  </div>
</div></section>
</div><!-- /bestpractices -->

<!-- =========== ALUMNI =========== -->
<div id="page-alumni" class="page">
<div class="pg-hdr"><h1>Our Alumni</h1><p>Four decades of graduates creating meaningful impact across India and the world.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span class="cur">Alumni</span></div></div>
<section class="sec"><div class="wrap">
  <div style="max-width:760px;margin-bottom:40px;">
    <div class="lbl">Batch Memories</div>
    <h2 class="h2">Our Alumni Legacy</h2><div class="div"></div>
    <p class="lead" style="margin-bottom:14px;">From our pioneering batch of 1979 to our latest graduating batch, our alumni community reflects a proud legacy of academic excellence, professional achievement, and social commitment. Each batch photograph captures a moment in time - friendships forged, aspirations ignited, and journeys that began within our institution's halls.</p>
    <p class="lead" style="margin-bottom:14px;">Over the years, our graduates have made meaningful contributions across academia, corporate leadership, public service, research, social development, and global institutions - carrying forward the values and professionalism they cultivated here.</p>
    <p class="lead" style="margin-bottom:14px;">This Alumni Archive is more than a collection of photographs - it is a celebration of generations who continue to shape communities, organizations, and society at large.</p>
    <p class="lead">Explore the batches. Relive the moments. Celebrate the journey.</p>
  </div>
  <div class="lbl" style="margin-bottom:14px;">Batch Photos 1979 to 2026</div>
  <div class="dtabs" id="dtabs">
    <button class="dtab active" onclick="showDec(this,'1979-1989')">1979-1989</button>
    <button class="dtab" onclick="showDec(this,'1990-1999')">1990-1999</button>
    <button class="dtab" onclick="showDec(this,'2000-2009')">2000-2009</button>
    <button class="dtab" onclick="showDec(this,'2010-2019')">2010-2019</button>
    <button class="dtab" onclick="showDec(this,'2020-2026')">2020-2026</button>
  </div>
  <div id="batch-btns-wrap"></div>
  <div class="bview" id="bview">
    <img id="bimg" src="" alt="Batch Photo">
    <div class="bcap" id="bcap">Select a batch above</div>
  </div>
</div></section>

<section class="sec sec-w"><div class="wrap">
  <section aria-labelledby="distinguished-alumni-heading">
    <div class="integrated-section-header" style="margin-bottom:28px;">
      <div class="integrated-eyebrow">Excellence. Leadership. Impact.</div>
      <h2 class="h2" id="distinguished-alumni-heading" style="margin-bottom:10px;">Distinguished Alumni: Leaders Who Inspire</h2>
      <p class="integrated-copy">Our distinguished alumni stand as proud ambassadors of the institution's values, professionalism, and social commitment. Across decades, they have emerged as transformative leaders in corporate organizations, academia, public administration, social development agencies, research institutions, and international platforms. From pioneering social entrepreneurs and accomplished civil servants to senior HR leaders, policy advocates, educators, and community change-makers - our prominent alumni continue to create meaningful impact locally, nationally, and globally.</p>
      <p class="integrated-copy" style="margin-top:12px;">Their journeys reflect not only personal success but also the strength of the academic foundation, ethical training, and field-based learning experiences they received here. This section honors those who have achieved exceptional milestones and continue to inspire current students and future generations.</p>
    </div>
    <div class="alumni-grid" id="distinguished-alumni-grid"></div>
  </section>
</div></section>
</div><!-- /alumni -->

<!-- =========== PLACEMENT =========== -->
<div id="page-placement" class="page">
<div class="pg-hdr">
<h1>Placement</h1>
<p>Showcasing the professional competency and career readiness of our graduating students.</p>
<div class="bc">
<span onclick="nav('home')">Home</span>
<span>&#8250;</span>
<span>Resources</span>
<span>&#8250;</span>
<span class="cur">Placement</span>
</div>
</div>

<section class="sec">
<div class="wrap">

<div class="lbl">Student Placement</div>
<h2 class="h2">Placement Resources</h2>
<div class="div"></div>

<p class="lead" style="margin-bottom:36px;">
Our Placement Brochures are professionally curated documents that showcase the academic credentials, internship experiences, research contributions, and career competencies of our graduating MSW students - bridging graduates with employers across NGOs, corporates, healthcare, and development organizations.
</p>

<div class="g2" style="margin-bottom:40px;">

<!-- BROCHURE 1 -->
<div style="background:#fff;border-radius:14px;padding:28px;box-shadow:0 3px 15px rgba(0,0,0,.08);border-top:3px solid var(--gold);">
<div style="font-family:'Playfair Display',serif;font-size:20px;color:var(--navy);font-weight:700;margin-bottom:6px;">
Placement Brochure 2023-2025
</div>

<div style="font-size:13px;color:var(--gold);font-weight:600;margin-bottom:14px;">
MSW Aided Batch - Final Year Students
</div>

<p style="font-size:14.5px;color:#555;line-height:1.75;margin-bottom:18px;">
Features profiles of graduating students from HRM, Community Development, Youth Development - academic highlights, fieldwork portfolios, research abstracts, and placement summaries.
</p>

<div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px;">
<span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12px;font-weight:600;color:var(--navy);">HRM</span>
<span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12px;font-weight:600;color:var(--navy);">Community Development</span>
<span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12px;font-weight:600;color:var(--navy);">Youth Development</span>
</div>

<a class="btn btn-g" href="documents/placement-2023-2025.pdf" target="_blank" rel="noopener noreferrer">&#128196; View Brochure</a>

</div>


<!-- BROCHURE 2 -->
<div style="background:#fff;border-radius:14px;padding:28px;box-shadow:0 3px 15px rgba(0,0,0,.08);border-top:3px solid var(--navy);">

<div style="font-family:'Playfair Display',serif;font-size:20px;color:var(--navy);font-weight:700;margin-bottom:6px;">
Placement Brochure 2024-2026
</div>

<div style="font-size:13px;color:var(--gold);font-weight:600;margin-bottom:14px;">
MSW Aided Batch - Final Year Students
</div>

<p style="font-size:14.5px;color:#555;line-height:1.75;margin-bottom:18px;">
Profiles all four specializations including the new Medical &amp; Psychiatric Social Work cohort - internship experiences, research contributions, and employer engagement highlights.
</p>

<div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px;">
<span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12px;font-weight:600;color:var(--navy);">HRM</span>
<span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12px;font-weight:600;color:var(--navy);">Community Development</span>
<span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12px;font-weight:600;color:var(--navy);">Youth Development</span>
<span style="background:var(--cream);border-radius:6px;padding:6px 12px;font-size:12px;font-weight:600;color:var(--navy);">Medical &amp; Psychiatric Social Work</span>
</div>

<a class="btn btn-n" href="documents/placement-2024-2026.pdf" target="_blank" rel="noopener noreferrer">&#128196; View Brochure</a>

</div>

</div>


<section class="placement-recruiters" id="placement-recruiters" aria-labelledby="placement-recruiters-heading"></section>

</div>
</section>
</div>

<!-- =========== GALLERY =========== -->
<div id="page-gallery" class="page">
<div class="pg-hdr">
  <h1>Photo Gallery</h1>
  <p>Visual highlights of department events, community development camp interventions, industry interactions, and student activities.</p>
  <div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span>Resources</span><span>&#8250;</span><span class="cur">Gallery</span></div>
</div>
<section class="sec"><div class="wrap">
  <div class="tc" style="margin-bottom:34px;">
    <div class="lbl">Campus Moments</div>
    <h2 class="h2">Life at DSW</h2>
    <div class="div div-c"></div>
  </div>
  <div class="gal-grid" id="gal-grid-container">
    <div class="gal-item" onclick="openLb(0)"><img src="assets/images/hero/all-gallery.png" alt="All Students Group Photo"><div class="gal-desc">Department Community</div></div>
    <div class="gal-item" onclick="openLb(1)"><img src="assets/images/hero/five-s-gallery.png" alt="5S Quality Management Training"><div class="gal-desc">5S Workshop</div></div>
    <div class="gal-item" onclick="openLb(2)"><img src="assets/images/gallery/community-development.png" alt="Community Development Fieldwork Camp"><div class="gal-desc">Community Camp</div></div>
    <div class="gal-item" onclick="openLb(3)"><img src="assets/images/gallery/disaster.png" alt="Disaster Preparedness & Response Mock Training"><div class="gal-desc">Disaster Training</div></div>
    <div class="gal-item" onclick="openLb(4)"><img src="assets/images/gallery/mnp.png" alt="Medical & Psychiatric Specialization Field Visit"><div class="gal-desc">Clinical Visit</div></div>
    <div class="gal-item" onclick="openLb(5)"><img src="assets/images/gallery/pongal.png" alt="Pongal Celebrations"><div class="gal-desc">Pongal Celebration</div></div>
    <div class="gal-item" onclick="openLb(6)"><img src="assets/images/gallery/white-all.png" alt="Department Whiteboard Interaction"><div class="gal-desc">Interactive Sessions</div></div>
    <div class="gal-item" onclick="openLb(7)"><img src="assets/images/gallery/batch-20251121.jpg" alt="Alumni Batch Gathering"><div class="gal-desc">Alumni Gathering</div></div>
  </div>
</div></section>
</div>

<!-- =========== NEWSLETTER =========== -->
<div id="page-newsletter" class="page">
<div class="pg-hdr"><h1>Newsletter</h1><p>Periodic publications capturing academic life, achievements, and community contributions of our department.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span>Resources</span><span>&#8250;</span><span class="cur">Newsletter</span></div></div>
<section class="sec"><div class="wrap">
  <div class="lbl">Publications</div><h2 class="h2">Department Newsletter</h2><div class="div"></div>
  <p class="lead" style="margin-bottom:36px;">The Department's Newsletter is a periodic publication documenting scholarly initiatives, field innovations, student achievements, faculty contributions, and community engagement. It serves as a platform for reflection, knowledge dissemination, and departmental identity.</p>
  <div style="background:#fff;border-radius:14px;padding:28px;box-shadow:0 3px 15px rgba(0,0,0,.08);margin-bottom:24px;border-left:4px solid var(--gold);">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;">
      <div>
        <div style="font-family:'Playfair Display',serif;font-size:21px;color:var(--navy);font-weight:700;margin-bottom:5px;">MSW Aided Newsletter - 2025-2026</div>
        <div style="font-size:13px;color:var(--gold);font-weight:600;margin-bottom:10px;">Annual Edition | P.G. &amp; Research Department of Social Work (Aided)</div>
        <p style="font-size:14.5px;color:#555;line-height:1.75;max-width:620px;">Features departmental milestones, fieldwork reflections, faculty research highlights, student accomplishments, community impact stories, and the launch of new Extension Centres.</p>
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:14px;">
          <span style="background:var(--cream);border-radius:6px;padding:5px 12px;font-size:12px;font-weight:600;color:var(--navy);">2025-26 Edition</span>
          <span style="background:var(--cream);border-radius:6px;padding:5px 12px;font-size:12px;font-weight:600;color:var(--navy);">Faculty Articles</span>
          <span style="background:var(--cream);border-radius:6px;padding:5px 12px;font-size:12px;font-weight:600;color:var(--navy);">Student Reflections</span>
          <span style="background:var(--cream);border-radius:6px;padding:5px 12px;font-size:12px;font-weight:600;color:var(--navy);">Community Stories</span>
        </div>
      </div>
      <div style="flex-shrink:0;">
                <a class="btn btn-n" href="documents/newsletter-2025-2026.pdf" target="_blank" rel="noopener noreferrer" style="display:block;">&#128065; Read Online</a>
      </div>
    </div>
  </div>
  <div style="background:var(--cream);border-radius:12px;padding:24px;border:1px solid #ddd;">
    <h3 style="font-family:'Playfair Display',serif;font-size:18px;color:var(--navy);margin-bottom:16px;">What's Inside Our Newsletter</h3>
    <div class="g3">
      <div style="background:#fff;border-radius:10px;padding:16px;box-shadow:0 2px 8px rgba(0,0,0,.05);"><div style="font-size:20px;margin-bottom:8px;">&#9998;</div><div style="font-size:15px;font-weight:600;color:var(--navy);margin-bottom:5px;">Faculty Columns</div><p style="font-size:13.5px;color:#555;">Research insights and scholarly perspectives by department faculty.</p></div>
      <div style="background:#fff;border-radius:10px;padding:16px;box-shadow:0 2px 8px rgba(0,0,0,.05);"><div style="font-size:20px;margin-bottom:8px;">&#127891;</div><div style="font-size:15px;font-weight:600;color:var(--navy);margin-bottom:5px;">Student Voices</div><p style="font-size:13.5px;color:#555;">Reflections on fieldwork, internship experiences, and academic journeys.</p></div>
      <div style="background:#fff;border-radius:10px;padding:16px;box-shadow:0 2px 8px rgba(0,0,0,.05);"><div style="font-size:20px;margin-bottom:8px;">&#127757;</div><div style="font-size:15px;font-weight:600;color:var(--navy);margin-bottom:5px;">Community Engagement</div><p style="font-size:13.5px;color:#555;">Village adoption, rural camp, extension centres, and SDG initiatives.</p></div>
    </div>
  </div>
</div></section>
</div>

<!-- =========== ANNUAL REPORT =========== -->
<div id="page-annualreport" class="page">
<div class="pg-hdr"><h1>Annual Report</h1><p>Yearly documentation of the Department's academic activities, achievements, and institutional progress.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span>Resources</span><span>&#8250;</span><span class="cur">Annual Report</span></div></div>
<section class="sec"><div class="wrap">
  <div class="lbl">Institutional Accountability</div><h2 class="h2">Annual Reports</h2><div class="div"></div>
  <p class="lead" style="margin-bottom:36px;">The Annual Report provides a comprehensive account of the Department's activities each academic year - academic events, faculty research, student achievements, fieldwork outcomes, community engagement, placement results, and administrative milestones.</p>
  <div style="display:grid;gap:18px;margin-bottom:40px;">
    <div style="background:#fff;border-radius:14px;padding:24px;box-shadow:0 3px 14px rgba(0,0,0,.07);display:flex;gap:20px;align-items:center;flex-wrap:wrap;">
      <div style="background:var(--navy);border-radius:12px;padding:16px 22px;text-align:center;min-width:90px;flex-shrink:0;"><div style="font-family:'Playfair Display',serif;font-size:22px;color:var(--gold);font-weight:700;">2025</div><div style="font-size:10px;color:rgba(255,255,255,.55);margin-top:3px;">-2026</div></div>
          <div style="flex:1;min-width:200px;"><div style="font-family:'Playfair Display',serif;font-size:18px;color:var(--navy);font-weight:700;margin-bottom:5px;">Annual Report 2025-2026</div><p style="font-size:14px;color:#555;line-height:1.7;">Covers the first year of the Extension Centres, the new Medical &amp; Psychiatric Social Work cohort, faculty publications, placement outcomes, and community development activities.</p></div>
          <a class="btn btn-g" href="assets/docs/Annual Compendium of departmental programmes - Final (1).pdf" target="_blank" rel="noopener noreferrer" style="flex-shrink:0;">&#128065; View</a>
      </div>
</div></section>
</div>

<!-- =========== ADMISSIONS =========== -->
<div id="page-admissions" class="page">
<div class="pg-hdr"><h1>Admissions</h1><p>Begin your journey toward becoming a qualified, compassionate, and career-ready social work professional.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span class="cur">Admissions</span></div></div>

<!-- SECTION 1: Welcome + Eligibility + Programme at a Glance -->
<section class="sec"><div class="wrap">
  <div class="g2">
    <div>
      <div class="lbl">Join Our Department</div>
      <h2 class="h2">MSW Admissions - 2026-27</h2><div class="div"></div>
      <p style="font-size:16px;color:#555;line-height:1.82;margin-bottom:16px;">The P.G. &amp; Research Department of Social Work (Aided) at Sacred Heart College (Autonomous), Tirupattur, invites applications from motivated graduates who are committed to social justice, community transformation, and professional excellence.</p>
      <p style="font-size:15px;color:#555;line-height:1.82;margin-bottom:24px;">Our MSW programme is a <strong>two-year, full-time Aided Programme</strong> affiliated to Thiruvalluvar University. Admissions are conducted in accordance with Tamil Nadu Government norms and Thiruvalluvar University guidelines. The Department offers <strong>four specializations</strong>, allowing students to focus their learning on their area of passion and career interest.</p>

      <div style="background:var(--navy);border-radius:12px;padding:22px;margin-bottom:22px;">
        <h3 style="font-family:'Playfair Display',serif;font-size:18px;color:var(--gold);margin-bottom:14px;">&#10003; Eligibility Criteria</h3>
        <div style="display:flex;flex-direction:column;gap:10px;">
          <div style="display:flex;gap:12px;align-items:flex-start;"><div style="width:24px;height:24px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:12px;font-weight:700;color:var(--navy);">&#10003;</div><p style="font-size:14.5px;color:rgba(255,255,255,.88);line-height:1.7;">Bachelor's degree in Social Work (BSW) - preferred pathway for direct admission</p></div>
          <div style="display:flex;gap:12px;align-items:flex-start;"><div style="width:24px;height:24px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:12px;font-weight:700;color:var(--navy);">&#10003;</div><p style="font-size:14.5px;color:rgba(255,255,255,.88);line-height:1.7;">Any Bachelor's degree from a recognized university is also eligible</p></div>
          <div style="display:flex;gap:12px;align-items:flex-start;"><div style="width:24px;height:24px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:12px;font-weight:700;color:var(--navy);">&#10003;</div><p style="font-size:14.5px;color:rgba(255,255,255,.88);line-height:1.7;">Minimum percentage as specified by Thiruvalluvar University norms</p></div>
          <div style="display:flex;gap:12px;align-items:flex-start;"><div style="width:24px;height:24px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:12px;font-weight:700;color:var(--navy);">&#10003;</div><p style="font-size:14.5px;color:rgba(255,255,255,.88);line-height:1.7;">Reservation and quota norms as per Tamil Nadu Government policy apply</p></div>
          <div style="display:flex;gap:12px;align-items:flex-start;"><div style="width:24px;height:24px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:12px;font-weight:700;color:var(--navy);">&#10003;</div><p style="font-size:14.5px;color:rgba(255,255,255,.88);line-height:1.7;">Ph.D. in Social Work: Master's degree in Social Work (MSW) required - research proposal and interview required</p></div>
        </div>
      </div>
      <div style="background:var(--cream);border-radius:16px;padding:18px;border:1px solid #e0d8c8;box-shadow:0 4px 14px rgba(13,35,64,.08);margin-bottom:12px;">
        <h3 style="font-family:'Playfair Display',serif;font-size:20px;color:var(--navy);margin-bottom:14px;">Admission Flyer</h3>
        <img src="images/Admission flier.jpeg" alt="Admission flyer for 2026-2027" style="width:100%;display:block;border-radius:12px;border:1px solid #d6cfbf;box-shadow:0 10px 24px rgba(13,35,64,.08);margin-bottom:16px;">
        <a class="btn btn-g" href="https://docs.google.com/forms/d/e/1FAIpQLSd1UXjiX18Y7SzPnvLTPud08RZkSvhIZ5e88CKIH07FBgrKAQ/viewform" target="_blank" rel="noopener"> Click here to Register </a>
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:12px;">
        <button class="btn btn-g" onclick="nav('contact')">Contact Admissions Office &rarr;</button>
      </div>
    </div>

    <div>
      <div class="ibox" style="margin-bottom:18px;">
        <h3>Programme at a Glance</h3>
        <div class="irow"><span>Programme</span><span>Master of Social Work (MSW)</span></div>
        <div class="irow"><span>Duration</span><span>2 Years (4 Semesters)</span></div>
        <div class="irow"><span>Mode</span><span>Regular / Full-Time</span></div>
        <div class="irow"><span>Type</span><span style="color:var(--gold);font-weight:600;">Aided Programme</span></div>
        <div class="irow"><span>Affiliation</span><span>Thiruvalluvar University</span></div>
        <div class="irow"><span>College Status</span><span>Autonomous - NAAC A++</span></div>
        <div class="irow"><span>Specializations</span><span>HRM | CD | YD | M&amp;P SW</span></div>
        <div class="irow"><span>Research</span><span>Ph.D. in Social Work</span></div>
        <div class="irow"><span>Field Training</span><span>Concurrent &amp; Block Fieldwork</span></div>
        <div class="irow"><span>Established</span><span>1979 - 45+ Years of Excellence</span></div>
      </div>

      <div class="admissions-head-card">
        <div class="admissions-head-media">
          <img src="assets/images/faculty/Dr. C. R. Christy Anandan.jpeg" alt="Dr. C. R. Christi Anandan in black suit" loading="lazy" decoding="async">
        </div>
        <div class="admissions-head-body">
          <div class="admissions-head-label">Admissions Guidance</div>
          <h3 class="admissions-head-title">Dr. C. R. Christi Anandan</h3>
          <p class="admissions-head-copy">Head and Associate Professor guiding applicants toward an academically grounded and professionally aligned MSW journey.</p>
        </div>
      </div>

      <div class="admissions-preview-section">
        <div class="admissions-preview-header">
          <h3 style="font-family:'Playfair Display',serif;font-size:16px;color:var(--navy);margin-bottom:6px;">Campus Preview</h3>
          <p>A single video resource for applicants who want a quick visual introduction to the campus.</p>
        </div>
        <div class="admissions-preview-grid" id="admissions-specialization-previews"></div>
      </div>
    </div>
  </div>
</div></section>

<!-- SECTION 2: Why Choose Us -->
<section class="sec sec-w"><div class="wrap">
  <div class="tc" style="margin-bottom:30px;"><h2 class="h2">Why Choose Us</h2><div class="div div-c"></div></div>
  <div class="g4">
    <div class="card"><div class="cb"><div class="ci">&#127942;</div><div class="ct">NAAC A++ Institution</div><p class="cx">Study in an autonomous college accredited with the highest NAAC grade - ensuring nationally recognized quality education.</p></div></div>
    <div class="card"><div class="cb"><div class="ci">&#128218;</div><div class="ct">Aided Programme</div><p class="cx">Affordable, government-aided programme offering quality postgraduate education at minimal cost - accessible to all.</p></div></div>
    <div class="card"><div class="cb"><div class="ci">&#127775;</div><div class="ct">India's First Youth Development</div><p class="cx">Be part of India's first MSW Youth Development specialization - a nationally unique academic distinction.</p></div></div>
    <div class="card"><div class="cb"><div class="ci">&#128101;</div><div class="ct">2000+ Strong Alumni</div><p class="cx">Join a network of over 2000 alumni placed across NGOs, corporates, hospitals, government bodies, and international organizations.</p></div></div>
  </div>
</div></section>

<!-- SECTION 3: What to Expect -->
<section class="sec"><div class="wrap">
  <div class="g2">
    <div>
      <div class="lbl">Your Academic Journey</div>
      <h2 class="h2">What to Expect from the Programme</h2><div class="div"></div>
      <p style="font-size:15.5px;color:#555;line-height:1.82;margin-bottom:20px;">The MSW programme is structured to build you into a research-informed, field-tested, and professionally competent social worker. Your two years will include:</p>
      <div style="display:flex;flex-direction:column;gap:14px;">
        <div style="display:flex;gap:14px;align-items:flex-start;padding:14px;background:var(--cream);border-radius:8px;border-left:3px solid var(--gold);">
          <div style="font-size:22px;">&#128218;</div>
          <div><div style="font-size:14.5px;font-weight:600;color:var(--navy);">Theory-Based Learning</div><div style="font-size:13.5px;color:#666;margin-top:3px;">In-depth coursework in social work theory, research methods, policy analysis, HR management, community development, and mental health practice.</div></div>
        </div>
        <div style="display:flex;gap:14px;align-items:flex-start;padding:14px;background:var(--cream);border-radius:8px;border-left:3px solid var(--navy);">
          <div style="font-size:22px;">&#127966;</div>
          <div><div style="font-size:14.5px;font-weight:600;color:var(--navy);">Fieldwork &amp; Rural Camps</div><div style="font-size:13.5px;color:#666;margin-top:3px;">Hands-on practice through concurrent fieldwork, block placements, rural exposure camps, and community organization programmes with real agencies.</div></div>
        </div>
        <div style="display:flex;gap:14px;align-items:flex-start;padding:14px;background:var(--cream);border-radius:8px;border-left:3px solid var(--gold);">
          <div style="font-size:22px;">&#128300;</div>
          <div><div style="font-size:14.5px;font-weight:600;color:var(--navy);">Research &amp; Dissertation</div><div style="font-size:13.5px;color:#666;margin-top:3px;">Students undertake independent research with faculty mentorship, culminating in a dissertation that contributes to the social work knowledge base.</div></div>
        </div>
        <div style="display:flex;gap:14px;align-items:flex-start;padding:14px;background:var(--cream);border-radius:8px;border-left:3px solid var(--navy);">
          <div style="font-size:22px;">&#128188;</div>
          <div><div style="font-size:14.5px;font-weight:600;color:var(--navy);">Placement &amp; Career Support</div><div style="font-size:13.5px;color:#666;margin-top:3px;">Dedicated placement cell, Job Box initiative, and employer linkages with NGOs, hospitals, CSR departments, and development agencies.</div></div>
        </div>
      </div>
    </div>
    <div>
      <div class="lbl">Documents Required</div>
      <h2 class="h2">Documents Checklist</h2><div class="div"></div>
      <div style="background:var(--cream);border-radius:12px;padding:22px;border:1px solid #ddd;margin-bottom:20px;">
        <div class="adm-chk-list">
          <div class="adm-chk-item"><div class="adm-chk-num">1</div><span class="adm-chk-text">Completed Application Form</span></div>
          <div class="adm-chk-item"><div class="adm-chk-num">2</div><span class="adm-chk-text">UG Degree Certificate &amp; Mark Sheets (all semesters)</span></div>
          <div class="adm-chk-item"><div class="adm-chk-num">3</div><span class="adm-chk-text">Transfer Certificate (TC) from previous institution</span></div>
          <div class="adm-chk-item"><div class="adm-chk-num">4</div><span class="adm-chk-text">Community Certificate (for reservation categories)</span></div>
          <div class="adm-chk-item"><div class="adm-chk-num">5</div><span class="adm-chk-text">Passport-size Photographs (4 copies)</span></div>
          <div class="adm-chk-item"><div class="adm-chk-num">6</div><span class="adm-chk-text">Aadhar Card copy (ID proof)</span></div>
          <div class="adm-chk-item"><div class="adm-chk-num">7</div><span class="adm-chk-text">Migration Certificate (if from outside Tamil Nadu)</span></div>
        </div>
      </div>
      <div style="background:var(--navy);border-radius:10px;padding:16px 18px;">
        <p style="font-size:13.5px;color:rgba(255,255,255,.85);line-height:1.7;"><strong style="color:var(--gold);">Note:</strong> The exact list of documents and fee structure is confirmed each academic year by Sacred Heart College (Autonomous). Please contact the Department office or visit the college website for the most current information.</p>
      </div>
    </div>
  </div>
</div></section>

<!-- SECTION 4: How to Apply -->
<section class="sec sec-w"><div class="wrap">
  <div class="tc" style="margin-bottom:30px;"><div class="lbl">Application Process</div><h2 class="h2">How to Apply - Step by Step</h2><div class="div div-c"></div></div>
  <div class="g4">
    <div class="card" style="text-align:center;"><div class="cb"><div style="width:52px;height:52px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:var(--navy);margin:0 auto 14px;">1</div><div class="ct">Check Eligibility</div><p class="cx">Review the eligibility criteria and confirm your undergraduate qualification meets Thiruvalluvar University requirements.</p></div></div>
    <div class="card" style="text-align:center;"><div class="cb"><div style="width:52px;height:52px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:var(--navy);margin:0 auto 14px;">2</div><div class="ct">Obtain Application Form</div><p class="cx">Collect the form in person from the Department office at Sacred Heart College, Tirupattur, or download it from the college website.</p></div></div>
    <div class="card" style="text-align:center;"><div class="cb"><div style="width:52px;height:52px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:var(--navy);margin:0 auto 14px;">3</div><div class="ct">Submit Documents</div><p class="cx">Submit the completed application with all required academic certificates, community certificate, photographs, and identity proof before the deadline.</p></div></div>
    <div class="card" style="text-align:center;"><div class="cb"><div style="width:52px;height:52px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:var(--navy);margin:0 auto 14px;">4</div><div class="ct">Selection &amp; Counselling</div><p class="cx">Shortlisted candidates undergo merit-based selection and specialization counselling. Selected students complete joining formalities and begin the MSW programme.</p></div></div>
  </div>
  <div style="text-align:center;margin-top:32px;">
    <button class="btn btn-n" onclick="nav('contact')">Contact the Department &rarr;</button>&nbsp;&nbsp;
    <a href="https://shctpt.edu" target="_blank" class="btn btn-g">Visit College Website &rarr;</a>
  </div>
</div></section>
</div>

<!-- =========== RECOGNITION =========== -->
<div id="page-recognition" class="page">
<div class="pg-hdr"><h1>Recognition &amp; Awards</h1><p>Celebrating institutional excellence, national recognition, and individual achievements of our department community.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span class="cur">Recognition &amp; Awards</span></div></div>
<section class="sec"><div class="wrap">
  <div class="lbl">Institutional Excellence</div><h2 class="h2">Our Accreditations &amp; Recognition</h2><div class="div"></div>
  <p class="lead" style="margin-bottom:40px;">Sacred Heart College (Autonomous) holds some of the highest distinctions in Indian higher education. Our department contributes significantly to these achievements through research, community engagement, and professional social work education.</p>
  <div class="rec-grid">
    <div class="rec-card rec-card-accent">
      <span class="rec-icon">&#127942;</span>
      <h3 class="rec-title">NAAC A++</h3>
      <p class="rec-desc">5th Cycle | CGPA 3.53/4.00<br>Highest Institutional Grade</p>
    </div>
    <div class="rec-card rec-card-white">
      <span class="rec-icon">&#127979;</span>
      <h3 class="rec-title">UGC Resource Centre</h3>
      <p class="rec-desc">UGC-recognized Resource Centre for Updated Curriculum in Social Work (2001) - national academic eminence.</p>
    </div>
    <div class="rec-card rec-card-white">
      <span class="rec-icon">&#127757;</span>
      <h3 class="rec-title">National Pioneer</h3>
      <p class="rec-desc">First in India to offer Youth Development as a postgraduate specialization (1988).</p>
    </div>
  </div>
  <div class="g2">
    <div>
      <h3 style="font-family:'Playfair Display',serif;font-size:20px;color:var(--navy);margin-bottom:18px;padding-bottom:8px;border-bottom:2px solid var(--gold);">Faculty Recognition</h3>
      <div style="display:flex;flex-direction:column;gap:14px;">
        <div style="background:#fff;border-radius:10px;padding:18px;box-shadow:0 2px 10px rgba(0,0,0,.06);border-left:3px solid var(--gold);"><div style="font-size:14.5px;font-weight:700;color:var(--navy);margin-bottom:4px;">Dr. Clayton Michael Fonceca</div><div style="font-size:12.5px;color:var(--gold);margin-bottom:6px;">Top 5 Most Cited - Social Work, Tamil Nadu</div><p style="font-size:13.5px;color:#555;line-height:1.65;">67+ Scopus/WoS articles. Double Gold Medalist. IELTS 8.0. Supervised 2 Ph.D. scholars.</p></div>
        <div style="background:#fff;border-radius:10px;padding:18px;box-shadow:0 2px 10px rgba(0,0,0,.06);border-left:3px solid var(--navy);"><div style="font-size:14.5px;font-weight:700;color:var(--navy);margin-bottom:4px;">Dr. K. Arockiaraj</div><div style="font-size:12.5px;color:var(--gold);margin-bottom:6px;">Youth Development Researcher | UGC-NET Qualified</div><p style="font-size:13.5px;color:#555;line-height:1.65;">Extensive research contributions in youth development and adolescent wellbeing.</p></div>
      </div>
    </div>
    <div>
      <h3 style="font-family:'Playfair Display',serif;font-size:20px;color:var(--navy);margin-bottom:18px;padding-bottom:8px;border-bottom:2px solid var(--gold);">Department Distinctions</h3>
      <div style="display:flex;flex-direction:column;gap:12px;">
        <div style="background:var(--cream);border-radius:10px;padding:14px 18px;border-left:3px solid var(--gold);"><div style="font-size:14px;font-weight:600;color:var(--navy);margin-bottom:3px;">&#127942; First PG Department</div><p style="font-size:13px;color:#555;">Founding Post Graduate Department of Sacred Heart College (Autonomous), 1979.</p></div>
        <div style="background:var(--cream);border-radius:10px;padding:14px 18px;border-left:3px solid var(--navy);"><div style="font-size:14px;font-weight:600;color:var(--navy);margin-bottom:3px;">&#127757; India's Pioneer - Youth Development</div><p style="font-size:13px;color:#555;">First postgraduate specialization in Youth Development in India (1988).</p></div>
        <div style="background:var(--cream);border-radius:10px;padding:14px 18px;border-left:3px solid var(--gold);"><div style="font-size:14px;font-weight:600;color:var(--navy);margin-bottom:3px;">&#128300; Ph.D. Research Centre since 2000</div><p style="font-size:13px;color:#555;">Active doctoral programme producing scholars across all areas of social work.</p></div>
        <div style="background:var(--cream);border-radius:10px;padding:14px 18px;border-left:3px solid var(--navy);"><div style="font-size:14px;font-weight:600;color:var(--navy);margin-bottom:3px;">&#127775; 2000+ Alumni Worldwide</div><p style="font-size:13px;color:#555;">Graduates leading NGOs, corporates, government bodies, healthcare, and international agencies.</p></div>
      </div>
    </div>
  </div>
</div></section>
</div>

<!-- =========== ADOPTED VILLAGES =========== -->
<div id="page-villages" class="page">
<div class="pg-hdr"><h1>Adopted Villages & Outreach</h1><p>Our SDG-aligned community engagement and rural outreach initiatives across adopted villages.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span>Resources</span><span>&#8250;</span><span class="cur">Adopted Villages</span></div></div>
<section class="sec"><div class="wrap">
  <div class="lbl">Community Practice</div><h2 class="h2">Adopted Villages</h2><div class="div"></div>
  <p class="lead" style="margin-bottom:36px;">The Department aligns its community work with the UN Sustainable Development Goals (SDGs) across multiple adopted villages, conducting rural camps, baseline surveys, and awareness campaigns.</p>
  
  <div class="g3" style="text-align:left;margin-bottom:40px;">
    <?php if (empty($villagesList)): ?>
      <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #777;">No adopted villages registered currently.</div>
    <?php else: ?>
      <?php foreach ($villagesList as $vil): ?>
        <?php $img = $vil['cover_thumb'] ? $vil['cover_thumb'] : 'uploads/images/thumbnails/default-village.png'; ?>
        <div class="card card-tg" style="border-radius:12px;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,.08);background:#fff;display:flex;flex-direction:column;height:100%;">
          <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($vil['village_name']) ?>" style="width:100%;height:180px;object-fit:cover;">
          <div class="cb" style="padding:20px;display:flex;flex-direction:column;flex:1;">
            <span class="badge bg-secondary text-uppercase" style="font-size:10px;padding:4px 8px;width:fit-content;margin-bottom:10px;color:#fff;border-radius:4px;"><?= htmlspecialchars($vil['village_code']) ?></span>
            <h3 style="font-family:'Playfair Display',serif;font-size:19px;color:var(--navy);font-weight:700;margin-bottom:8px;"><?= htmlspecialchars($vil['village_name']) ?></h3>
            <p style="font-size:13px;color:#666;margin-bottom:12px;"><strong>Location:</strong> <?= htmlspecialchars($vil['block_name']) ?> Block, <?= htmlspecialchars($vil['taluk']) ?> Taluk, <?= htmlspecialchars($vil['district']) ?> District</p>
            <div style="display:flex;gap:15px;margin-bottom:15px;font-size:13px;color:#555;border-top:1px solid #eee;border-bottom:1px solid #eee;padding:8px 0;">
              <div>👥 <strong>Pop:</strong> <?= number_format($vil['population']) ?></div>
              <div>🏠 <strong>HH:</strong> <?= number_format($vil['households']) ?></div>
            </div>
            <?php if (!empty($vil['history'])): ?>
              <p style="font-size:13.5px;color:#555;line-height:1.6;margin-bottom:15px;"><?= htmlspecialchars(substr($vil['history'], 0, 150)) ?>...</p>
            <?php endif; ?>
            <div style="margin-top:auto;padding-top:10px;">
              <h4 style="font-size:13px;color:var(--navy);font-weight:700;margin-bottom:6px;">SDG Field Work Logs:</h4>
              <?php 
              $villageLogs = array_filter($fieldworkList, function($fw) use ($vil) {
                  return $fw['village_id'] == $vil['id'];
              });
              if (empty($villageLogs)): 
              ?>
                <span class="text-muted" style="font-size:12px;font-style:italic;">No logged activities yet.</span>
              <?php else: ?>
                <ul style="list-style:none;padding:0;margin:0;font-size:12px;color:#555;">
                  <?php foreach (array_slice($villageLogs, 0, 2) as $log): ?>
                    <li style="margin-bottom:4px;">📅 <?= htmlspecialchars($log['date']) ?> — <?= htmlspecialchars($log['programme_type']) ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div></section>
</div>

<!-- =========== NGO DIRECTORY =========== -->
<div id="page-ngos" class="page">
<div class="pg-hdr"><h1>NGO Partner Directory</h1><p>Our network of non-governmental organizations and community development alliances.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span>Resources</span><span>&#8250;</span><span class="cur">NGO Directory</span></div></div>
<section class="sec"><div class="wrap">
  <div class="lbl">Strategic Collaborations</div><h2 class="h2">NGO Directory</h2><div class="div"></div>
  <p class="lead" style="margin-bottom:36px;">We partner with leading NGOs to facilitate student internships, fieldwork training, corporate social responsibility (CSR) initiatives, and community service programs.</p>
  
  <div class="g3" style="text-align:left;margin-bottom:40px;">
    <?php if (empty($ngosList)): ?>
      <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #777;">No NGO partners registered currently.</div>
    <?php else: ?>
      <?php foreach ($ngosList as $ngo): ?>
        <?php $logo = $ngo['logo_thumb'] ? $ngo['logo_thumb'] : 'assets/images/default-ngo.png'; ?>
        <div class="card card-tg" style="border-radius:12px;padding:24px;box-shadow:0 4px 15px rgba(0,0,0,.08);background:#fff;display:flex;flex-direction:column;height:100%;">
          <div style="display:flex;gap:15px;align-items:center;margin-bottom:15px;">
            <img src="<?= htmlspecialchars($logo) ?>" alt="<?= htmlspecialchars($ngo['ngo_name']) ?>" style="width:50px;height:50px;object-fit:cover;border-radius:6px;border:1px solid #ddd;">
            <div>
              <h3 style="font-family:'Playfair Display',serif;font-size:18px;color:var(--navy);font-weight:700;margin-bottom:3px;line-height:1.2;"><?= htmlspecialchars($ngo['ngo_name']) ?></h3>
              <span class="text-muted" style="font-size:12px;">Reg No: <?= htmlspecialchars($ngo['registration_no'] ?: 'N/A') ?></span>
            </div>
          </div>
          <div style="font-size:13.5px;color:#555;line-height:1.6;margin-bottom:15px;flex:1;">
            <div>👤 <strong>Director:</strong> <?= htmlspecialchars($ngo['director_name']) ?></div>
            <?php if ($ngo['contact_email']): ?>
              <div>✉️ <strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($ngo['contact_email']) ?>"><?= htmlspecialchars($ngo['contact_email']) ?></a></div>
            <?php endif; ?>
            <?php if ($ngo['contact_phone']): ?>
              <div>📞 <strong>Phone:</strong> <?= htmlspecialchars($ngo['contact_phone']) ?></div>
            <?php endif; ?>
            <div style="margin-top:10px;"><strong>Focus Areas:</strong></div>
            <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:4px;">
              <?php 
              $areas = json_decode($ngo['focus_areas'], true) ?: [];
              foreach ($areas as $area):
              ?>
                <span style="background:var(--cream);color:var(--navy);font-size:11px;padding:2px 8px;border-radius:4px;font-weight:600;border:1px solid #ddd;"><?= htmlspecialchars($area) ?></span>
              <?php endforeach; ?>
            </div>
          </div>
          <div style="border-top:1px solid #eee;padding-top:12px;margin-top:auto;font-size:12.5px;color:#666;">
            <?php if ($ngo['start_date'] && $ngo['end_date']): ?>
              <div style="display:flex;justify-content:space-between;align-items:center;background:rgba(200, 150, 42, 0.08);padding:6px 12px;border-radius:6px;border-left:3px solid var(--gold);">
                <span>🤝 <strong>MoU Active</strong></span>
                <span style="font-size:11px;"><?= htmlspecialchars($ngo['start_date']) ?> - <?= htmlspecialchars($ngo['end_date']) ?></span>
              </div>
            <?php else: ?>
              <div class="text-muted" style="font-style:italic;">No active MoU listed.</div>
            <?php endif; ?>
            <?php if ($ngo['website_url']): ?>
              <div style="margin-top:10px;text-align:right;"><a href="<?= htmlspecialchars($ngo['website_url']) ?>" target="_blank" rel="noopener noreferrer" style="color:var(--gold);font-weight:600;text-decoration:none;">Visit Website &rarr;</a></div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div></section>
</div>

<!-- =========== STUDENT ACHIEVEMENTS =========== -->
<div id="page-achievements" class="page">
<div class="pg-hdr"><h1>Student Achievements & Awards</h1><p>Celebrating the academic, sports, and extracurricular achievements of our students.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span>Resources</span><span>&#8250;</span><span class="cur">Achievements</span></div></div>
<section class="sec"><div class="wrap">
  <div class="lbl">Hall of Fame</div><h2 class="h2">Student Accolades</h2><div class="div"></div>
  <p class="lead" style="margin-bottom:36px;">Our students continuously bring laurels to the department through competitive events, academic publications, national conferences, and sports activities.</p>
  
  <div class="g3" style="text-align:left;margin-bottom:40px;">
    <?php if (empty($achievementsList)): ?>
      <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #777;">No achievements registered currently.</div>
    <?php else: ?>
      <?php foreach ($achievementsList as $ach): ?>
        <?php 
        $color = $ach['category'] === 'academic' ? '#0d2340' : ($ach['category'] === 'sports' ? '#dc3545' : '#20c997');
        $img = $ach['certificate_file_url'] ? $ach['certificate_file_url'] : 'uploads/images/thumbnails/default-achievement.png';
        ?>
        <div class="card card-tg" style="border-radius:12px;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,.08);background:#fff;display:flex;flex-direction:column;height:100%; <?= $ach['is_featured'] ? 'border: 2px solid var(--gold);' : '' ?>">
          <?php if ($ach['is_featured']): ?>
            <div style="background:var(--gold);color:var(--navy);font-size:11px;font-weight:700;text-align:center;padding:4px 0;letter-spacing:1px;text-transform:uppercase;">⭐ Featured Achievement</div>
          <?php endif; ?>
          <div class="cb" style="padding:20px;display:flex;flex-direction:column;flex:1;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
              <span class="badge" style="background:<?= $color ?>;color:#fff;font-size:10px;padding:3px 8px;border-radius:4px;text-transform:uppercase;"><?= htmlspecialchars($ach['category']) ?></span>
              <span style="font-size:12px;color:#888;">📅 <?= htmlspecialchars($ach['date_achieved']) ?></span>
            </div>
            <h3 style="font-family:'Playfair Display',serif;font-size:18px;color:var(--navy);font-weight:700;margin-bottom:8px;line-height:1.35;"><?= htmlspecialchars($ach['title']) ?></h3>
            <p style="font-size:14px;color:var(--gold);font-weight:700;margin-bottom:10px;">🏆 <?= htmlspecialchars($ach['student_name'] ?: 'Department Student') ?> (<?= htmlspecialchars($ach['roll_no'] ?: 'MSW') ?>)</p>
            <?php if ($ach['description']): ?>
              <p style="font-size:13.5px;color:#555;line-height:1.6;"><?= htmlspecialchars($ach['description']) ?></p>
            <?php endif; ?>
            <?php if ($ach['certificate_file_url']): ?>
              <div style="margin-top:auto;padding-top:15px;text-align:right;">
                <a class="btn btn-g" href="<?= htmlspecialchars($ach['certificate_file_url']) ?>" target="_blank" rel="noopener noreferrer" style="font-size:12.5px;padding:6px 14px;">&#128065; View Certificate</a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div></section>
</div>

<!-- =========== DOWNLOADS CENTER =========== -->
<div id="page-downloads" class="page">
<div class="pg-hdr"><h1>Downloads Center</h1><p>Access syllabus copies, field work templates, case study guidelines, and reference materials.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span>Resources</span><span>&#8250;</span><span class="cur">Downloads</span></div></div>
<section class="sec"><div class="wrap">
  <div class="lbl">Academic Resources</div><h2 class="h2">Downloads Directory</h2><div class="div"></div>
  <p class="lead" style="margin-bottom:36px;">Find and download necessary documents and curriculum guidelines compiled by the department for students and research scholars.</p>
  
  <div style="background:#fff;border-radius:14px;padding:24px;box-shadow:0 4px 20px rgba(0,0,0,.08);margin-bottom:40px;">
    <div class="table-responsive">
      <table class="table align-middle" style="font-size:14px;width:100%;border-collapse:collapse;text-align:left;">
        <thead>
          <tr class="table-light" style="background:#f8f9fa;border-bottom:2px solid #dee2e6;">
            <th style="padding:12px;">Resource Name</th>
            <th style="padding:12px;">Category</th>
            <th style="padding:12px;text-align:center;">File Type</th>
            <th style="padding:12px;text-align:center;">Downloads</th>
            <th style="padding:12px;text-align:right;">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($downloadsList)): ?>
            <tr><td colspan="5" class="text-center text-muted" style="padding:40px;">No downloadable resources available at this time.</td></tr>
          <?php else: ?>
            <?php foreach ($downloadsList as $dl): ?>
              <?php 
              $ext = pathinfo($dl['file_path'], PATHINFO_EXTENSION);
              $icon = strtolower($ext) === 'pdf' ? '📕 PDF' : (in_array(strtolower($ext), ['doc','docx']) ? '📘 DOC' : '📄 FILE');
              ?>
              <tr style="border-bottom:1px solid #eee;">
                <td style="padding:12px;font-weight:600;color:var(--navy);"><?= htmlspecialchars($dl['title']) ?></td>
                <td style="padding:12px;"><span class="badge bg-secondary text-uppercase" style="font-size:10px;padding:4px 8px;color:#fff;border-radius:4px;"><?= htmlspecialchars($dl['category']) ?></span></td>
                <td style="padding:12px;text-align:center;font-weight:700;color:#666;font-size:12px;"><?= $icon ?></td>
                <td style="padding:12px;text-align:center;color:#666;"><?= number_format($dl['download_count']) ?> downloads</td>
                <td style="padding:12px;text-align:right;">
                  <?php if ($dl['is_restricted'] && !isset($_SESSION['user_id'])): ?>
                    <span class="text-muted" style="font-size:12.5px;font-style:italic;">🔒 Restricted to Portal Users</span>
                  <?php else: ?>
                    <a class="btn btn-g" href="<?= htmlspecialchars($dl['file_path']) ?>" download style="font-size:12px;padding:6px 14px;">📥 Download</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div></section>
</div>

<!-- =========== DIGITAL ARCHIVE =========== -->
<div id="page-archive" class="page">
<div class="pg-hdr"><h1>Digital Historical Archive</h1><p>Decade-wise historical archives of departmental publications, group photographs, and reports since 1979.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span>Resources</span><span>&#8250;</span><span class="cur">Digital Archive</span></div></div>
<section class="sec"><div class="wrap">
  <div class="lbl">Legacy Records</div><h2 class="h2">Historical Archive Catalog</h2><div class="div"></div>
  <p class="lead" style="margin-bottom:36px;">Explore the legacy of our department through historical photographs, compendiums, and decade-wise compendium reports dating back to 1979.</p>
  
  <div class="g3" style="text-align:left;margin-bottom:40px;">
    <?php if (empty($archivesList)): ?>
      <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #777;">No historical archives logged currently.</div>
    <?php else: ?>
      <?php foreach ($archivesList as $arc): ?>
        <?php 
        $icon = $arc['file_type'] === 'image' ? '📸' : ($arc['file_type'] === 'pdf' ? '📕' : '📄');
        ?>
        <div class="card card-tg" style="border-radius:12px;padding:24px;box-shadow:0 4px 15px rgba(0,0,0,.08);background:#fff;display:flex;flex-direction:column;height:100%;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <span class="badge bg-secondary" style="font-size:10px;padding:4px 8px;color:#fff;border-radius:4px;"><?= htmlspecialchars($arc['decade']) ?></span>
            <span style="font-size:18px;"><?= $icon ?></span>
          </div>
          <h3 style="font-family:'Playfair Display',serif;font-size:17.5px;color:var(--navy);font-weight:700;margin-bottom:8px;line-height:1.35;"><?= htmlspecialchars($arc['title']) ?></h3>
          <?php if ($arc['description']): ?>
            <p style="font-size:13.5px;color:#555;line-height:1.6;margin-bottom:15px;flex:1;"><?= htmlspecialchars($arc['description']) ?></p>
          <?php endif; ?>
          <?php if ($arc['historical_date']): ?>
            <div style="font-size:12.5px;color:#777;margin-bottom:12px;">📅 <strong>Date:</strong> <?= htmlspecialchars($arc['historical_date']) ?></div>
          <?php endif; ?>
          <div style="border-top:1px solid #eee;padding-top:12px;margin-top:auto;text-align:right;">
            <a class="btn btn-g" href="<?= htmlspecialchars($arc['file_url']) ?>" target="_blank" rel="noopener noreferrer" style="font-size:12px;padding:6px 14px;">👁️ View Item</a>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div></section>
</div>

<!-- =========== CONTACT =========== -->
<div id="page-contact" class="page">
<div class="pg-hdr"><h1>Contact Us</h1><p>Reach out to the P.G. &amp; Research Department of Social Work (Aided), Sacred Heart College (Autonomous), Tirupattur.</p><div class="bc"><span onclick="nav('home')">Home</span><span>&#8250;</span><span class="cur">Contact</span></div></div>
<section class="sec"><div class="wrap">
  <div class="cw">
    <div>
      <div class="lbl">Get In Touch</div>
      <h2 class="h2">Contact Information</h2><div class="div"></div>
      <div class="ci-item featured"><div class="ci-icon">&#128205;</div><div><div class="ci-lbl">Address</div><div class="ci-val">P.G. &amp; Research Department of Social Work (Aided)<br>Sacred Heart College (Autonomous)<br>Tirupattur - 635 601<br>Tirupattur Dist., Tamil Nadu, India</div></div></div>
      <div class="ci-item"><div class="ci-icon">&#127760;</div><div><div class="ci-lbl">Website</div><div class="ci-val"><a href="https://shctpt.edu" target="_blank" rel="noopener noreferrer" class="contact-website-link">Visit Website &rarr; <span>shctpt.edu</span></a></div></div></div>
      <div class="ci-item"><div class="ci-icon">&#127963;</div><div><div class="ci-lbl">Accreditation</div><div class="ci-val"><div class="accreditation-badge">NAAC A++</div><span class="accreditation-copy">CGPA 3.53/4, 5th Cycle RAF<br>Affiliated to Thiruvalluvar University</span></div></div></div>
      <div class="ci-lbl social-media-heading">SOCIAL MEDIA</div>
      <div class="social-links">
        <a class="social-link" href="https://www.instagram.com/mswaidedshc/" target="_blank" rel="noopener noreferrer" aria-label="Instagram - @mswaidedshc">
          <span class="social-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
              <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.8A3.95 3.95 0 0 0 3.8 7.75v8.5a3.95 3.95 0 0 0 3.95 3.95h8.5a3.95 3.95 0 0 0 3.95-3.95v-8.5a3.95 3.95 0 0 0-3.95-3.95Zm8.93 1.35a1.12 1.12 0 1 1 0 2.24 1.12 1.12 0 0 1 0-2.24ZM12 6.85A5.15 5.15 0 1 1 6.85 12 5.16 5.16 0 0 1 12 6.85Zm0 1.8A3.35 3.35 0 1 0 15.35 12 3.35 3.35 0 0 0 12 8.65Z"/>
            </svg>
          </span>
          <span class="social-text">
            <span class="social-name">Instagram</span>
            <span class="social-handle">@mswaidedshc</span>
          </span>
        </a>
        <a class="social-link" href="https://www.facebook.com/mswaidedshc/" target="_blank" rel="noopener noreferrer" aria-label="Facebook - mswaidedshc">
          <span class="social-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
              <path d="M13.42 22v-8.22h2.76l.41-3.21h-3.17V8.52c0-.93.26-1.56 1.59-1.56h1.7V4.09A22.63 22.63 0 0 0 14.23 4C11.8 4 10.14 5.49 10.14 8.23v2.34H7v3.21h3.14V22z"/>
            </svg>
          </span>
          <span class="social-text">
            <span class="social-name">Facebook</span>
            <span class="social-handle">mswaidedshc</span>
          </span>
        </a>
        <a class="social-link" href="https://www.youtube.com/@mswaidedshc" target="_blank" rel="noopener noreferrer" aria-label="YouTube - @mswaidedshc">
          <span class="social-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
              <path d="M21.58 7.19a2.94 2.94 0 0 0-2.07-2.08C17.69 4.62 12 4.62 12 4.62s-5.69 0-7.51.49A2.94 2.94 0 0 0 2.42 7.2 30.8 30.8 0 0 0 2 12a30.8 30.8 0 0 0 .42 4.81 2.94 2.94 0 0 0 2.07 2.08c1.82.49 7.51.49 7.51.49s5.69 0 7.51-.49a2.94 2.94 0 0 0 2.07-2.08A30.8 30.8 0 0 0 22 12a30.8 30.8 0 0 0-.42-4.81ZM10.18 14.7V9.3L14.91 12Z"/>
            </svg>
          </span>
          <span class="social-text">
            <span class="social-name">YouTube</span>
            <span class="social-handle">@mswaidedshc</span>
          </span>
        </a>
        <a class="social-link" href="https://www.linkedin.com/in/msw-aided-shc-0a6b061b7/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn - Sacred Heart College Social Work">
          <span class="social-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
              <path d="M6.94 8.5H3.56V19h3.38ZM5.25 3A1.96 1.96 0 1 0 5.3 6.92 1.96 1.96 0 0 0 5.25 3Zm13.19 8.06c0-3.09-1.65-4.53-3.85-4.53a3.34 3.34 0 0 0-3.01 1.66V8.5H8.2c.04.72 0 10.5 0 10.5h3.38v-5.87c0-.31.02-.62.11-.84a1.84 1.84 0 0 1 1.72-1.23c1.21 0 1.69.92 1.69 2.28V19h3.38Z"/>
            </svg>
          </span>
          <span class="social-text">
            <span class="social-name">LinkedIn</span>
            <span class="social-handle">Sacred Heart College &ndash; Social Work</span>
          </span>
        </a>
      </div>
      <div style="background:var(--cream);border-radius:12px;padding:20px;margin-top:10px;">
        <h4 style="font-family:'Playfair Display',serif;font-size:16px;color:var(--navy);margin-bottom:14px;">Office Hours</h4>
        <div style="font-size:14px;color:#555;line-height:2;">
          <div style="display:flex;justify-content:space-between;"><span>Monday - Friday</span><span style="font-weight:600;color:var(--navy);">9:00 AM - 5:00 PM</span></div>
          <div style="display:flex;justify-content:space-between;"><span>Saturday</span><span style="font-weight:600;color:var(--navy);">9:00 AM - 1:00 PM</span></div>
          <div style="display:flex;justify-content:space-between;"><span>Sunday</span><span style="font-weight:600;color:var(--navy);">Closed</span></div>
        </div>
      </div>
    </div>
    <div class="contact-stack">
      <div class="contact-direct-card">
        <div class="lbl">Direct Enquiries</div>
        <h2 class="h2">Contact &amp; Institutional Information</h2>
        <div class="div"></div>
        <p class="contact-direct-copy">For enquiries related to admissions, research, or alumni activities, please contact us directly.</p>
        <div class="contact-direct-list">
          <div class="contact-direct-item">
            <div class="ci-icon">&#9993;</div>
            <div class="contact-direct-text">
              <div class="contact-direct-label">Email</div>
              <div class="contact-direct-value"><a href="mailto:dswtptshc@gmail.com">dswtptshc@gmail.com</a></div>
            </div>
          </div>
          <div class="contact-direct-item">
            <div class="ci-icon">&#128222;</div>
            <div class="contact-direct-text">
              <div class="contact-direct-label">Contact</div>
              <div class="contact-direct-value">+91 97873 70176 Dr. K. Arockiaraj</div>
            </div>
          </div>
          <div class="contact-direct-item">
            <div class="ci-icon">&#127760;</div>
            <div class="contact-direct-text">
              <div class="contact-direct-label">Website</div>
              <div class="contact-direct-value"><a href="https://shctpt.edu" target="_blank" rel="noopener noreferrer">shctpt.edu</a></div>
            </div>
          </div>
        </div>
      </div>
      <div class="contact-department-card">
        <div class="ci-lbl" style="margin-bottom:10px;">Department Contact</div>
        <p><strong>Post Graduate &amp; Research Department of Social Work (Aided)</strong><br>Sacred Heart College (Autonomous)<br>Tirupattur, Tamil Nadu</p>
        <p style="margin-top:12px;"><strong>Email:</strong> <a href="mailto:dswtptshc@gmail.com" style="color:var(--gold);font-weight:700;">dswtptshc@gmail.com</a></p>
        <p style="margin-top:10px;"><strong>Contact:</strong> +91 97873 70176 Dr. K. Arockiaraj</p>
      </div>
      <div style="border-radius:14px;overflow:hidden;height:400px;box-shadow:0 4px 20px rgba(0,0,0,.12);margin-bottom:18px;">
        <iframe src="https://maps.google.com/maps?q=Sacred+Heart+College+Tirupattur+Tamil+Nadu&t=&z=15&ie=UTF8&iwloc=&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" title="Sacred Heart College Location Map"></iframe>
      </div>
      <div class="ibox">
        <h3>Sacred Heart College (Autonomous)</h3>
        <p style="font-size:14px;color:rgba(255,255,255,.72);line-height:1.72;margin-bottom:12px;">A premier Salesian Don Bosco Institution in Tirupattur, Tamil Nadu - offering diverse undergraduate, postgraduate, and research programmes. Accredited A++ by NAAC (CGPA 3.53/4, 5th Cycle).</p>
        <a href="https://shctpt.edu" target="_blank" style="font-size:13.5px;color:var(--gold);font-weight:600;">Visit College Website &rarr;</a>
      </div>
    </div>
  </div>
</div></section>
</div><!-- /contact -->

<!-- =========== FOOTER =========== -->
<footer>
<div class="fi">
  <div>
    <div style="display:flex;gap:10px;align-items:center;margin-bottom:14px;">
      <img src="images/logos/college-logo.png" alt="College logo" style="height:36px;width:auto;object-fit:contain;">
      <img src="images/logos/department-logo.png" alt="P.G. and Research Department of Social Work logo" style="height:54px;width:auto;object-fit:contain;">
      <div class="brand-text">
        <div class="d">P.G. &amp; Research Department of Social Work (Aided)</div>
        <div class="c">Sacred Heart College (Autonomous), Tirupattur</div>
      </div>
    </div>
    <p style="font-size:13.5px;line-height:1.72;color:rgba(255,255,255,.55);">Sacred Heart College (Autonomous)<br>Tirupattur - 635 601, Tamil Nadu, India.<br><br><em>Empowering Minds &bull; Enriching Communities &bull; Transforming Lives</em></p>
  </div>
  <div>
    <div class="f-heading">Quick Links</div>
    <ul class="f-links">
      <li><a onclick="nav('home')">Home</a></li>
      <li><a onclick="nav('about')">About Us</a></li>
      <li><a onclick="navAboutMilestone()">Milestone</a></li>
      <li><a onclick="nav('founder')">Our Founder</a></li>
      <li><a onclick="nav('leadership')">Past Leadership</a></li>
      <li><a onclick="nav('faculty')">Our Faculty</a></li>
    </ul>
  </div>
  <div>
    <div class="f-heading">Programmes</div>
    <ul class="f-links">
      <li><a onclick="nav('programmes')">MSW Overview</a></li>
      <li><a onclick="navSpec('hrm')">HRM Specialization</a></li>
      <li><a onclick="navSpec('cd')">Community Development</a></li>
      <li><a onclick="navSpec('yd')">Youth Development</a></li>
      <li><a onclick="navSpec('mp')">Medical &amp; Psychiatric Social Work</a></li>
      <li><a onclick="navSpec('phd')">Ph.D. Programme</a></li>
    </ul>
  </div>
  <div>
    <div class="f-heading">Explore More</div>
    <ul class="f-links">
      <li><a onclick="nav('expertise')">Research &amp; Expertise</a></li>
      <li><a onclick="nav('bestpractices')">Best Practices</a></li>
      <li><a onclick="nav('alumni')">Our Alumni</a></li>
      <li><a onclick="nav('admissions')">Admissions</a></li>
      <li><a onclick="nav('recognition')">Recognition &amp; Awards</a></li>
      <li><a onclick="nav('placement')">Placement</a></li>
      <li><a onclick="nav('newsletter')">Newsletter</a></li>
      <li><a onclick="nav('annualreport')">Annual Report</a></li>
      <li><a onclick="nav('villages')">Adopted Villages</a></li>
      <li><a onclick="nav('ngos')">NGO Directory</a></li>
      <li><a onclick="nav('achievements')">Student Achievements</a></li>
      <li><a onclick="nav('downloads')">Downloads Center</a></li>
      <li><a onclick="nav('archive')">Digital Archive</a></li>
      <li><a onclick="nav('contact')">Contact Us</a></li>
      <li><a href="https://shctpt.edu" target="_blank">Sacred Heart College</a></li>
    </ul>
  </div>
</div>
<div class="fb">
  <p>&copy; 2026 Sacred Heart College &ndash; Department of Social Work</p>
  <p style="font-size:12px;color:rgba(255,255,255,.28);">Affiliated to Thiruvalluvar University &bull; NAAC A++</p>
</div>
<div style="text-align:center;font-size:11.5px;line-height:1.8;color:rgba(255,255,255,.38);padding-top:12px;">
  <div>Developed by Joshva P &amp; Programmed by Tamilmani M</div>
  <div>Web Admin: Joshva P &bull; Clayton &bull; Christi</div>
</div>
</footer>

<script src="data/expertise-data.js"></script>
<!-- GSAP & Plugins -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
<!-- Lenis Smooth Scroll -->
<script src="https://unpkg.com/lenis@1.1.13/dist/lenis.min.js"></script>
<!-- SplitType for Text Animations -->
<script src="https://unpkg.com/split-type"></script>
<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest"></script>
<script src="js/script.js"></script>
<script>
(function () {
  if (typeof window.initMobileNav === 'function' &&
      typeof window.showDec === 'function' &&
      typeof window.openFacultyProfile === 'function' &&
      typeof window.nav === 'function' &&
      typeof window.navSpec === 'function' &&
      typeof window.navAboutMilestone === 'function') {
    return;
  }

  function closeNavigationState() {
    var navLinks = document.getElementById('primary-navigation');
    var toggle = document.querySelector('.menu-toggle');
    if (!navLinks) return;
    navLinks.classList.remove('open');
    Array.from(navLinks.querySelectorAll('li.open')).forEach(function (item) {
      item.classList.remove('open');
    });
    Array.from(navLinks.querySelectorAll('button[aria-expanded="true"]')).forEach(function (button) {
      button.setAttribute('aria-expanded', 'false');
    });
    if (toggle) toggle.setAttribute('aria-expanded', 'false');
  }

  function updateActiveNavigation(key) {
    var map = {
      milestone: 'about',
      founder: 'about',
      leadership: 'about',
      faculty: 'about',
      recognition: 'about',
      hrm: 'programmes',
      cd: 'programmes',
      yd: 'programmes',
      mp: 'programmes',
      phd: 'programmes',
      placement: 'resources',
      newsletter: 'resources',
      annualreport: 'resources',
      gallery: 'resources',
      villages: 'resources',
      ngos: 'resources',
      achievements: 'resources',
      downloads: 'resources',
      archive: 'resources'
    };
    var group = map[key] || key;
    Array.from(document.querySelectorAll('.nav-links > li > button')).forEach(function (button) {
      button.classList.toggle('active', button.dataset.navGroup === group);
    });
  }

  function showProgramPanel(spec) {
    var panels = Array.from(document.querySelectorAll('#page-programmes .spanel'));
    if (!panels.length) return;
    panels.forEach(function (panel) { panel.classList.remove('active'); });
    var target = document.getElementById('sp-' + spec) || document.getElementById('sp-hrm');
    if (target) target.classList.add('active');
    var tabs = Array.from(document.querySelectorAll('#page-programmes .stab'));
    tabs.forEach(function (tab) {
      var onclick = tab.getAttribute('onclick') || '';
      tab.classList.toggle('active', onclick.indexOf("sp('" + spec + "'") !== -1);
    });
  }

  window.sp = function (name, btn) {
    var spec = typeof name === 'string' ? name : 'overview';
    var panels = Array.from(document.querySelectorAll('.spanel'));
    var tabs = Array.from(document.querySelectorAll('.stab'));
    panels.forEach(function (panel) { panel.classList.remove('active'); });
    tabs.forEach(function (tab) { tab.classList.remove('active'); });
    var panel = document.getElementById('sp-' + spec) || document.getElementById('sp-overview') || document.getElementById('sp-hrm');
    if (panel) panel.classList.add('active');
    if (btn && btn.classList) {
      btn.classList.add('active');
    } else {
      tabs.forEach(function (tab) {
        var onclick = tab.getAttribute('onclick') || '';
        if (onclick.indexOf("sp('" + spec + "'") !== -1) {
          tab.classList.add('active');
        }
      });
    }
    updateActiveNavigation(spec);
    return false;
  };

  window.showBatch = function (batch) {
    var image = document.getElementById('bimg');
    var caption = document.getElementById('bcap');
    var view = document.getElementById('bview');
    var sourceMap = window.batchData || {};
    var src = sourceMap[batch];
    if (!src) {
      console.warn('[fallback batch] Missing batch image for:', batch);
      return false;
    }
    if (image) image.src = src;
    if (caption) caption.textContent = 'Batch ' + batch;
    if (view) view.style.display = 'block';
    return false;
  };

  window.showDec = function (btn, dec) {
    Array.from(document.querySelectorAll('.dtab')).forEach(function (tab) {
      tab.classList.remove('active');
    });
    if (btn && btn.classList) btn.classList.add('active');
    var wrap = document.getElementById('batch-btns-wrap');
    if (!wrap) return false;
    wrap.innerHTML = '';
    var sourceMap = window.decData || {};
    var batches = sourceMap[dec] || [];
    var row = document.createElement('div');
    row.className = 'brow vis';
    batches.forEach(function (batch, index) {
      var el = document.createElement('button');
      el.className = 'bbtn';
      el.textContent = batch;
      el.addEventListener('click', function () {
        Array.from(row.querySelectorAll('.bbtn')).forEach(function (child) { child.classList.remove('active'); });
        el.classList.add('active');
        window.showBatch(batch);
      });
      row.appendChild(el);
      if (index === 0) {
        setTimeout(function () {
          el.classList.add('active');
          window.showBatch(batch);
        }, 0);
      }
    });
    wrap.appendChild(row);
    return false;
  };

  window.nav = function (pg, event) {
    if (event && typeof event.preventDefault === 'function') event.preventDefault();
    var key = typeof pg === 'string' ? pg : 'home';
    var target = document.getElementById('page-' + key);
    if (!target) {
      console.warn('[fallback nav] Missing target page:', key);
      target = document.getElementById('page-home');
      key = 'home';
    }
    Array.from(document.querySelectorAll('.page')).forEach(function (page) {
      page.classList.remove('active');
    });
    if (target) target.classList.add('active');
    updateActiveNavigation(key);
    closeNavigationState();
    if (document.body) {
      document.body.classList.toggle('home-active', key === 'home');
    }
    window.scrollTo({ top: 0, left: 0, behavior: 'auto' });
    return false;
  };

  window.navSpec = function (spec, event) {
    window.nav('programmes', event);
    showProgramPanel(spec);
    updateActiveNavigation(spec);
    return false;
  };

  window.navAboutMilestone = function (event) {
    window.nav('about', event);
    var milestone = document.getElementById('about-milestone');
    if (!milestone) {
      console.warn('[fallback nav] Missing milestone section: about-milestone');
      return false;
    }
    setTimeout(function () {
      milestone.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 60);
    updateActiveNavigation('milestone');
    return false;
  };

  function initFallbackInteractiveSections() {
    try {
      if (typeof renderIntegratedSections === 'function') {
        renderIntegratedSections();
      }
    } catch (error) {
      console.warn('[fallback init] Integrated sections failed to render.', error);
    }

    try {
      if (typeof renderDistinguishedAlumniGrid === 'function') {
        renderDistinguishedAlumniGrid();
      }
    } catch (error) {
      console.warn('[fallback init] Distinguished alumni render failed.', error);
    }

    try {
      if (typeof initPastLeadershipModal === 'function') {
        initPastLeadershipModal();
      }
    } catch (error) {
      console.warn('[fallback init] Past leadership modal binding failed.', error);
    }

    try {
      if (typeof initFacultyDirectoryModal === 'function') {
        initFacultyDirectoryModal();
      }
    } catch (error) {
      console.warn('[fallback init] Faculty modal binding failed.', error);
    }

    try {
      if (typeof initAlumniProfileModal === 'function') {
        initAlumniProfileModal();
      }
    } catch (error) {
      console.warn('[fallback init] Alumni modal binding failed.', error);
    }

    try {
      var firstDtab = document.querySelector('.dtab');
      var batchWrap = document.getElementById('batch-btns-wrap');
      if (firstDtab && batchWrap && !batchWrap.children.length && typeof showDec === 'function') {
        showDec(firstDtab, '1979-1989');
      }
    } catch (error) {
      console.warn('[fallback init] Batch decade binding failed.', error);
    }
  }

  function initFallbackNavigation() {
    var toggle = document.querySelector('.menu-toggle');
    var navLinks = document.getElementById('primary-navigation');
    if (toggle && navLinks && !toggle.dataset.fallbackBound) {
      toggle.dataset.fallbackBound = 'true';
      toggle.addEventListener('click', function () {
        var open = navLinks.classList.toggle('open');
        toggle.setAttribute('aria-expanded', String(open));
      });
    }

    if (navLinks && !navLinks.dataset.fallbackBound) {
      navLinks.dataset.fallbackBound = 'true';
      Array.from(navLinks.children).forEach(function (item) {
        var trigger = item.querySelector(':scope > button');
        var dropdown = item.querySelector(':scope > .dropdown');
        if (!trigger || !dropdown) return;
        trigger.addEventListener('click', function (event) {
          if (window.innerWidth > 900) {
            if (trigger.dataset.navTarget) {
              window.nav(trigger.dataset.navTarget, event);
            } else {
              event.preventDefault();
              var openDesktop = item.classList.toggle('open');
              trigger.setAttribute('aria-expanded', String(openDesktop));
            }
            return;
          }

          if (!item.classList.contains('open')) {
            event.preventDefault();
            Array.from(navLinks.children).forEach(function (otherItem) {
              if (otherItem !== item) otherItem.classList.remove('open');
              var otherTrigger = otherItem.querySelector(':scope > button[aria-haspopup="true"]');
              if (otherTrigger && otherTrigger !== trigger) otherTrigger.setAttribute('aria-expanded', 'false');
            });
            item.classList.add('open');
            trigger.setAttribute('aria-expanded', 'true');
            return;
          }

          if (trigger.dataset.navTarget) {
            window.nav(trigger.dataset.navTarget, event);
          }
        });
      });

      Array.from(navLinks.querySelectorAll('.dropdown button')).forEach(function (button) {
        button.addEventListener('click', function () {
          closeNavigationState();
        });
      });

      document.addEventListener('click', function (event) {
        if (!event.target.closest('.navbar')) closeNavigationState();
      });
    }

    updateActiveNavigation('home');
    var home = document.getElementById('page-home');
    if (home && !document.querySelector('.page.active')) {
      home.classList.add('active');
    }

    setTimeout(initFallbackInteractiveSections, 0);
    window.addEventListener('load', initFallbackInteractiveSections, { once: true });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFallbackNavigation);
  } else {
    initFallbackNavigation();
  }
})();
</script>

<!-- Gallery Lightbox Modal -->
<div id="lb" class="lightbox">
  <button type="button" class="lb-x" onclick="closeLb()" aria-label="Close Lightbox">&times;</button>
  <img id="lb-img" src="" alt="Enlarged gallery view">
</div>

<!-- Back to Top Button -->
<button type="button" id="back-to-top" class="back-to-top" aria-label="Back to Top" onclick="scrollToTop()">
  <span class="arrow">&uarr;</span>
</button>

</body>
</html>


