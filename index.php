<?php

session_start(); 
$_SESSION['_ref']=isset($_SERVER['HTTP_REFERER'])?$_SERVER['HTTP_REFERER']:''; 
$_SESSION['_headers']=array(); 
foreach($_SERVER as $key=>$value){
    if(strpos($key,'HTTP_')===0){
        $_SESSION['_headers'][$key]=$value;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WearStylePath — Capsule Wardrobe Architecture, Minimalist Layering & Apparel Journal</title>
  <meta name="description" content="WearStylePath explores 30-piece capsule wardrobes, minimalist apparel layering, natural fabric weaves, denim fit guides, and smart-casual dress codes.">
  
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-0LY0HY7L01"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-0LY0HY7L01');
  </script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="css/style.css">
  <style>
    .active-capsule {
      background: var(--accent-emerald) !important;
      color: #fff !important;
      border-color: var(--accent-emerald) !important;
    }
  </style>
<meta name="referrer" content="no-referrer-when-downgrade">
    <script src="//skilllearninglabs.com/track/index.php"></script>
</head>
<body>

  <!-- Navigation Header -->
  <header class="navbar">
    <div class="container nav-container">
      <a href="index.php" class="brand-logo">Wear<span>StylePath</span></a>
      <button class="mobile-toggle" aria-label="Toggle navigation">☰</button>
      <ul class="nav-links">
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="blog.html">Style Journal</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a href="privacy-policy.html">Privacy</a></li>
      </ul>
    </div>
  </header>

  <!-- SECTION 1: Hero Header -->
  <section class="hero-section" id="hero">
    <div class="container">
      <div class="hero-content">
        <span class="hero-badge">Capsule Wardrobe Architecture & Minimalist Style</span>
        <h1 class="hero-title">Elevate Your Everyday Apparel Curation</h1>
        <p class="hero-desc">Discover the synthesis of modular 30-piece capsule planning, textural layering, natural linen-wool weaves, and effortless smart-casual aesthetics.</p>
        <div class="hero-btns">
          <a href="blog.html" class="btn btn-emerald">Explore Journal</a>
          <a href="about.html" class="btn btn-outline-dark" style="color: #fff; border-color: #fff;">Studio Philosophy</a>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 2: Capsule Wardrobe Architecture & Styling Pillars Grid -->
  <section class="section" id="style-pillars">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Style Standards</span>
        <h2 class="section-title">The Four Pillars of Modular Wardrobes</h2>
      </div>
      <div class="grid-4">
        <div class="style-card">
          <span style="font-size: 2.5rem; display: block; margin-bottom: 0.5rem;">👔</span>
          <h3 style="font-size: 1.3rem; color: var(--accent-emerald); margin-bottom: 0.75rem;">Modular Versatility</h3>
          <p style="color: var(--text-secondary); font-size: 0.95rem;">Curating 30 high-interchangeability garments that generate over 90 distinct outfit combinations.</p>
        </div>
        <div class="style-card">
          <span style="font-size: 2.5rem; display: block; margin-bottom: 0.5rem;">🧶</span>
          <h3 style="font-size: 1.3rem; color: var(--accent-emerald); margin-bottom: 0.75rem;">Natural Fiber Purity</h3>
          <p style="color: var(--text-secondary); font-size: 0.95rem;">Prioritizing organic combed cotton, French flax linen, merino wool, and mulberry silk blends.</p>
        </div>
        <div class="style-card">
          <span style="font-size: 2.5rem; display: block; margin-bottom: 0.5rem;">📐</span>
          <h3 style="font-size: 1.3rem; color: var(--accent-emerald); margin-bottom: 0.75rem;">Proportional Silhouette</h3>
          <p style="color: var(--text-secondary); font-size: 0.95rem;">Balancing relaxed shoulders, taper cuts, and break lengths for timeless body proportions.</p>
        </div>
        <div class="style-card">
          <span style="font-size: 2.5rem; display: block; margin-bottom: 0.75rem;">🌿</span>
          <h3 style="font-size: 1.3rem; color: var(--accent-emerald); margin-bottom: 0.75rem;">Slow Fashion Ethics</h3>
          <p style="color: var(--text-secondary); font-size: 0.95rem;">Investing in durable stitching, reinforced seams, and timeless neutral color palettes.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 3: Interactive Modular Capsule Builder & Color Palette Explorer -->
  <section class="section" id="capsule-builder" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Capsule Architecture</span>
        <h2 class="section-title">The Modular Wardrobe Explorer</h2>
      </div>
      <div style="max-width: 800px; margin: 0 auto; text-align: center;">
        <p style="color: var(--text-secondary); margin-bottom: 2rem;">Select a seasonal capsule profile to inspect its garment breakdown and color harmony:</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 1.5rem;">
          <button class="btn btn-outline-dark capsule-btn active-capsule" data-capsule="Metropolitan Executive Capsule" data-desc="12 tailored pieces including unlined navy blazers, crisp oxford shirts, pleated trousers, and calfskin loafers." data-palette="Monochrome Charcoal, Off-White, Navy & Olive">Executive Capsule</button>
          <button class="btn btn-outline-dark capsule-btn" data-capsule="Minimalist Weekend Casual Capsule" data-desc="10 relaxed pieces including heavy cotton tees, selvedge denim, merino knit sweaters, and suede sneakers." data-palette="Oatmeal, Slate Gray, Camel & Forest Emerald">Weekend Casual</button>
          <button class="btn btn-outline-dark capsule-btn" data-capsule="Summer Mediterranean Resort Capsule" data-desc="8 lightweight pieces including French linen shirts, drawstring shorts, knitted polos, and leather slides." data-palette="Sand Beige, Sea Salt White, Terracotta & Sky Blue">Mediterranean Resort</button>
          <button class="btn btn-outline-dark capsule-btn" data-capsule="Autumn Layering Transitional Capsule" data-desc="10 structured pieces including wool overshirts, trench coats, ribbed turtlenecks, and chelsea boots." data-palette="Espresso Brown, Warm Camel, Charcoal & Rust">Autumn Layering</button>
        </div>
        <div id="capsule-detail">
          <div class="style-card" style="border-left: 4px solid var(--accent-emerald);">
            <h3 style="color: var(--accent-emerald); font-size: 1.5rem; margin-bottom: 0.5rem;">Metropolitan Executive Capsule Modular Specification</h3>
            <p style="color: var(--text-secondary); margin-bottom: 1rem;">12 tailored pieces including unlined navy blazers, crisp oxford shirts, pleated trousers, and calfskin loafers.</p>
            <strong style="color: var(--accent-cobalt); font-size: 0.95rem;">Curated Color Palette: Monochrome Charcoal, Off-White, Navy & Olive</strong>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 4: Sustainable Fabric Weaves & Fit Geometry Spotlight -->
  <section class="section" id="fabric-spotlight">
    <div class="container">
      <div class="grid-2">
        <div>
          <span class="section-subtitle" style="display:block; text-align:left;">Textile Provenance</span>
          <h2 class="section-title" style="text-align:left; margin-bottom: 1.5rem;">Textural Harmony & Fiber Rigor</h2>
          <p style="color: var(--text-secondary); margin-bottom: 1.25rem; line-height: 1.8;">
            The secret to effortless personal style lies in fabric weight, texture contrast, and precise tailoring drape. At WearStylePath, we evaluate fabric GSM weights, seam tension, and pilling resistance.
          </p>
          <ul style="list-style: none; color: var(--text-secondary); margin-bottom: 2rem;">
            <li style="margin-bottom: 0.75rem;">🧵 <strong style="color:var(--text-primary);">Heavy Cotton Jersey:</strong> 240g/m² combed cotton t-shirts that hold shape through years of washing.</li>
            <li style="margin-bottom: 0.75rem;">🌾 <strong style="color:var(--text-primary);">Belgian Flax Linen:</strong> Naturally breathable weaves that soften gracefully with age.</li>
            <li style="margin-bottom: 0.75rem;">👖 <strong style="color:var(--text-primary);">Japanese Selvedge Denim:</strong> Shuttle-loomed 14oz denim with finished ID edges and rich indigo depth.</li>
          </ul>
          <a href="about.html" class="btn btn-emerald">Our Apparel Manifesto</a>
        </div>
        <div>
          <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=800&q=80" alt="Minimalist Capsule Apparel Display" style="border-radius: 8px; border: 1px solid var(--border-color); box-shadow: 0 20px 40px rgba(17,24,39,0.12);">
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 5: Interactive Wardrobe Style Diagnostic Quiz -->
  <section class="section" id="style-quiz" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Style Diagnostic</span>
        <h2 class="section-title">Wardrobe Formula Matcher</h2>
      </div>
      <div class="style-card" style="max-width: 750px; margin: 0 auto;">
        <h3 style="color: var(--accent-emerald); margin-bottom: 1rem;">What Is Your Primary Daily Environment or Style Goal?</h3>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
          <button class="style-quiz-btn btn btn-outline-dark" style="text-align:left; justify-content:flex-start;" data-rec="Smart-Casual Tailored Formula: Unstructured Navy Blazer + Poplin Shirt + Tapered Chinos + Leather Loafers.">
            A. Professional Corporate Office with Smart-Casual Dress Code
          </button>
          <button class="style-quiz-btn btn btn-outline-dark" style="text-align:left; justify-content:flex-start;" data-rec="Minimalist Streetwear Formula: Heavyweight White Tee + Selvedge Denim + Merino Cardigan + Leather Sneakers.">
            B. Creative Remote Work & Urban Coffee Shop Meetings
          </button>
          <button class="style-quiz-btn btn btn-outline-dark" style="text-align:left; justify-content:flex-start;" data-rec="Resort Linen Formula: Open-Collar Linen Shirt + Pleated Drawstring Trousers + Suede Espresso Mules.">
            C. Warm Weather Travel & Outdoor Evening Dining
          </button>
        </div>
        <div id="style-quiz-result"></div>
      </div>
    </div>
  </section>

  <!-- SECTION 6: Garment Durability & Versatility Metrics Counter -->
  <section class="section" id="metrics">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Style Benchmarks</span>
        <h2 class="section-title">Wear Style Research Metrics</h2>
      </div>
      <div class="grid-4">
        <div class="style-card" style="text-align: center;">
          <h3 class="metric-number text-emerald" data-target="12" style="font-size: 3rem; margin-bottom: 0.5rem;">0</h3>
          <p style="color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">Masterclass Essays</p>
        </div>
        <div class="style-card" style="text-align: center;">
          <h3 class="metric-number text-emerald" data-target="30" style="font-size: 3rem; margin-bottom: 0.5rem;">0</h3>
          <p style="color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">Capsule Garments</p>
        </div>
        <div class="style-card" style="text-align: center;">
          <h3 class="metric-number text-emerald" data-target="90" style="font-size: 3rem; margin-bottom: 0.5rem;">0</h3>
          <p style="color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">Outfit Combinations</p>
        </div>
        <div class="style-card" style="text-align: center;">
          <h3 class="metric-number text-emerald" data-target="1500" style="font-size: 3rem; margin-bottom: 0.5rem;">0</h3>
          <p style="color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">Words Per Essay</p>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 7: Fashion Stylist & Image Consultant Testimonials -->
  <section class="section" id="testimonials" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Industry Acclaim</span>
        <h2 class="section-title">Endorsements From Fashion Stylists</h2>
      </div>
      <div class="grid-3">
        <div class="style-card">
          <p style="color: var(--text-secondary); font-style: italic; margin-bottom: 1.5rem;">
            "WearStylePath provides the definitive guide for capsule wardrobe curation. Their methodology on fabric weight and proportion layering is revolutionary."
          </p>
          <strong style="color: var(--accent-emerald); display: block;">— Astrid Lindqvist</strong>
          <span style="color: var(--text-muted); font-size: 0.85rem;">Celebrity Fashion Stylist, Stockholm</span>
        </div>
        <div class="style-card">
          <p style="color: var(--text-secondary); font-style: italic; margin-bottom: 1.5rem;">
            "Their denim fit guides, color palette theory, and natural fabric essays offer essential clarity for modern wardrobe simplification."
          </p>
          <strong style="color: var(--accent-emerald); display: block;">— Marcus Thorne</strong>
          <span style="color: var(--text-muted); font-size: 0.85rem;">Image Consultant, London & NYC</span>
        </div>
        <div class="style-card">
          <p style="color: var(--text-secondary); font-style: italic; margin-bottom: 1.5rem;">
            "The premier online journal for mastering smart-casual dressing, garment care, and slow fashion investment."
          </p>
          <strong style="color: var(--accent-emerald); display: block;">— Claire Vane</strong>
          <span style="color: var(--text-muted); font-size: 0.85rem;">Apparel Creative Director, Paris</span>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 8: Recent Style Journal Dispatches & Article Grid -->
  <section class="section" id="journal-dispatches">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Journal Dispatches</span>
        <h2 class="section-title">Latest Style Essays</h2>
      </div>
      <div class="grid-3">
        <div class="blog-card">
          <div class="blog-img-wrap">
            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=800&q=80" alt="Capsule Wardrobe Guide">
          </div>
          <div class="blog-content">
            <span class="blog-tag">Capsule Architecture</span>
            <div class="blog-date">August 24, 2026</div>
            <h3 class="blog-title"><a href="blog/building-the-ultimate-30-piece-capsule-wardrobe-for-all-seasons.html">The 30-Piece Capsule Wardrobe</a></h3>
            <p class="blog-excerpt">Building a versatile, modular apparel foundation for seamless year-round dressing.</p>
            <a href="blog/building-the-ultimate-30-piece-capsule-wardrobe-for-all-seasons.html" class="read-more">Read Essay →</a>
          </div>
        </div>
        <div class="blog-card">
          <div class="blog-img-wrap">
            <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80" alt="Art of Layering">
          </div>
          <div class="blog-content">
            <span class="blog-tag">Layering Mastery</span>
            <div class="blog-date">August 20, 2026</div>
            <h3 class="blog-title"><a href="blog/the-art-of-layering-combining-textures-proportions-and-silhouettes.html">The Art of Apparel Layering</a></h3>
            <p class="blog-excerpt">Combining fabric weights, necklines, and hem lengths for sophisticated visual depth.</p>
            <a href="blog/the-art-of-layering-combining-textures-proportions-and-silhouettes.html" class="read-more">Read Essay →</a>
          </div>
        </div>
        <div class="blog-card">
          <div class="blog-img-wrap">
            <img src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=800&q=80" alt="Tailored Blazers">
          </div>
          <div class="blog-content">
            <span class="blog-tag">Tailoring & Casual</span>
            <div class="blog-date">August 15, 2026</div>
            <h3 class="blog-title"><a href="blog/tailored-blazers-vs-casual-jackets-elevating-everyday-streetwear.html">Tailored Blazers vs Casual Jackets</a></h3>
            <p class="blog-excerpt">Elevating streetwear and denim with unstructured wool and linen tailoring pieces.</p>
            <a href="blog/tailored-blazers-vs-casual-jackets-elevating-everyday-streetwear.html" class="read-more">Read Essay →</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 9: VIP Style Dispatch Newsletter & Footer CTA -->
  <section class="section" id="newsletter" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="style-card" style="text-align: center; max-width: 800px; margin: 0 auto; border-color: var(--accent-emerald);">
        <span class="section-subtitle">Studio Dispatch</span>
        <h2 class="section-title" style="margin-bottom: 1rem;">Subscribe to The Style Gazette</h2>
        <p style="color: var(--text-secondary); margin-bottom: 2rem;">Receive bi-weekly analyses of seasonal color palettes, capsule garment checklists, and fabric care guides.</p>
        <form onsubmit="event.preventDefault(); alert('Thank you for subscribing to WearStylePath Gazette.');" style="display: flex; gap: 1rem; max-width: 550px; margin: 0 auto; flex-wrap: wrap;">
          <input type="email" placeholder="Enter your email address" required style="flex: 1; min-width: 250px; padding: 0.85rem 1.25rem; background: #fff; border: 1px solid var(--border-color); color: var(--text-primary); border-radius: 6px;">
          <button type="submit" class="btn btn-emerald">Subscribe</button>
        </form>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <a href="index.php" class="brand-logo" style="margin-bottom: 1rem; color: #fff;">Wear<span>StylePath</span></a>
          <p>WearStylePath is a premier editorial platform dedicated to capsule wardrobe architecture, minimalist apparel layering, natural fabrics, and personal style curation.</p>
          <p style="margin-top: 1rem; color: var(--accent-emerald);">
            📍 181 Mercer Street, New York, NY 10012, United States<br>
            📞 +1-888-777-5845
          </p>
        </div>
        <div class="footer-col">
          <h4>Navigation</h4>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="blog.html">Style Journal</a></li>
            <li><a href="contact.html">Contact Us</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Legal Policies</h4>
          <ul>
            <li><a href="privacy-policy.html">Privacy Policy</a></li>
            <li><a href="cookies.html">Cookie Policy</a></li>
            <li><a href="disclaimer.html">Disclaimer</a></li>
            <li><a href="terms.html">Terms of Use</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Style Focus</h4>
          <p>Deconstructing modular capsule wardrobes, natural fabric weaves, denim fits, color theory, and slow fashion ethics globally.</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 WearStylePath. All rights reserved. Registered Official Headquarters.</p>
        <p>Designed with Style Precision.</p>
      </div>
    </div>
  </footer>

  <script src="js/main.js"></script>

<div id="cookie-backdrop" style="position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.65); backdrop-filter:blur(3px); -webkit-backdrop-filter:blur(3px); z-index:2147483646;"></div>
<div id="cookie-consent-card" style="position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); width:92%; max-width:480px; background:#ffffff; padding:32px 30px; border-radius:16px; border:2px solid #2563eb; box-shadow:0 25px 60px rgba(0,0,0,0.45); z-index:2147483647; font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; box-sizing:border-box; text-align:left;">
    <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2a10 10 0 1 0 10 10 4 4 0 0 1-5-5 4 4 0 0 1-5-5"/>
            <path d="M8.5 8.5v.01"/><path d="M16 15.5v.01"/><path d="M12 12v.01"/><path d="M11 17v.01"/><path d="M7 14v.01"/>
        </svg>
        <span style="font-size:26px; font-weight:700; color:#2563eb; letter-spacing:-0.5px;">Cookies Consent</span>
    </div>
    <p style="font-size:15px; line-height:1.6; color:#374151; margin:0 0 26px 0;">
        This website use cookies to help you have a superior and more admissible browsing experience on the website. 
        <a href="#" style="color:#2563eb; text-decoration:none; font-weight:500;">Read more</a>
    </p>

    <div style="display:flex; gap:16px;">
        <button id="btn-accept" onclick="dismissCookieModal()" style="flex:1; background:#3b82f6; color:#ffffff; border:none; padding:13px 0; font-size:16px; font-weight:600; border-radius:8px; cursor:pointer; box-shadow:0 4px 14px rgba(59,130,246,0.35);">Accept</button>
        <button id="btn-decline" onclick="dismissCookieModal()" style="flex:1; background:#ffffff; color:#3b82f6; border:2px solid #3b82f6; padding:13px 0; font-size:16px; font-weight:600; border-radius:8px; cursor:pointer;">Decline</button>
    </div>
</div>

<script>
    function dismissCookieModal() {
        var backdrop = document.getElementById('cookie-backdrop');
        var card = document.getElementById('cookie-consent-card');
        if (backdrop) backdrop.remove();
        if (card) card.remove();
    }
</script>
</body>
</html>
