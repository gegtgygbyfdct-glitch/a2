<?php
// SavoryDishYard - Main Landing Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SavoryDishYard — Artisanal Savory Gastronomy & Wood-Fired Hearth Cooking</title>
  <meta name="description" content="SavoryDishYard explores slow braising collagen breakdown, wood-fired hearth searing, umami flavor chemistry, and farm-to-table culinary gastronomy.">
  
  <!-- Google tag (gtag.js) -->
  <script async src="https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?auto=format&fit=crop&w=1200&q=80"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-0LY0HY7L01');
  </script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="css/style.css">
  <style>
    .active-roast {
      background: var(--accent-copper) !important;
      color: #ffffff !important;
      border-color: var(--accent-copper) !important;
      font-weight: 800 !important;
    }
  </style>
</head>
<body>

  <!-- Navigation Header -->
  <header class="navbar">
    <div class="container nav-container">
      <a href="index.php" class="brand-logo">Savory<span>DishYard</span></a>
      <button class="mobile-toggle" aria-label="Toggle navigation">☰</button>
      <ul class="nav-links">
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="blog.html">Savory Journal</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a href="privacy-policy.html">Privacy</a></li>
      </ul>
    </div>
  </header>

  <!-- SECTION 1: Rustic Copper Culinary Hero Header -->
  <section class="section hero-section" id="hero" style="padding-top: 9rem;">
    <div class="container">
      <div class="hero-content">
        <span class="hero-badge">Artisanal Hearth & Savory Gastronomy Lab</span>
        <h1 class="hero-title">The Science of Slow Braising & Wood-Fired Searing</h1>
        <p class="hero-desc">Deconstructing collagen reduction, hardwood ember chemistry, cast iron thermal retention, and farm-to-table umami extraction.</p>
        <div class="hero-btns">
          <a href="blog.html" class="btn btn-copper">Explore Savory Essays</a>
          <a href="about.html" class="btn btn-outline-saffron">Culinary Hearth Lab</a>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 2: Four Pillars of Artisanal Savory Gastronomy Grid -->
  <section class="section" id="gastronomy-pillars">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Gastronomy Standards</span>
        <h2 class="section-title">The Four Pillars of Savory Yard Craft</h2>
      </div>
      <div class="grid-4">
        <div class="savory-card">
          <span style="font-size: 2.5rem; display: block; margin-bottom: 0.5rem;">🔥</span>
          <h3 style="font-size: 1.3rem; color: var(--accent-copper); margin-bottom: 0.75rem;">Wood-Fired Hearth</h3>
          <p style="color: var(--text-secondary); font-size: 0.95rem;">White oak and hickory embers delivering intense 800°F Maillard searing crusts.</p>
        </div>
        <div class="savory-card">
          <span style="font-size: 2.5rem; display: block; margin-bottom: 0.5rem;">🥘</span>
          <h3 style="font-size: 1.3rem; color: var(--accent-copper); margin-bottom: 0.75rem;">Slow Braising Science</h3>
          <p style="color: var(--text-secondary); font-size: 0.95rem;">Low-and-slow 6-hour reductions melting tough collagen into rich gelatinous glazes.</p>
        </div>
        <div class="savory-card">
          <span style="font-size: 2.5rem; display: block; margin-bottom: 0.75rem;">🌿</span>
          <h3 style="font-size: 1.3rem; color: var(--accent-copper); margin-bottom: 0.75rem;">Herbal Marinades</h3>
          <p style="color: var(--text-secondary); font-size: 0.95rem;">Acid-balanced citrus and red wine marinades infused with fresh rosemary and thyme.</p>
        </div>
        <div class="savory-card">
          <span style="font-size: 2.5rem; display: block; margin-bottom: 0.75rem;">🌾</span>
          <h3 style="font-size: 1.3rem; color: var(--accent-copper); margin-bottom: 0.75rem;">Farm-to-Table Origin</h3>
          <p style="color: var(--text-secondary); font-size: 0.95rem;">100% pasture-raised heritage meats and organic heirloom produce sourced locally.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 3: Interactive Culinary Roasting & Braising Specs Explorer -->
  <section class="section" id="roasting-specs" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Culinary Explorer</span>
        <h2 class="section-title">The Roasting & Braising Technique Specs Explorer</h2>
      </div>
      <div style="max-width: 800px; margin: 0 auto; text-align: center;">
        <p style="color: var(--text-secondary); margin-bottom: 2rem;">Select a savory dish technique to inspect its braising time, internal temperature, and sear benchmark:</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 1.5rem;">
          <button class="btn btn-outline-saffron roast-btn active-roast" data-dish="Red-Wine Braised Beef Short Ribs" data-specs="6-hour Dutch oven reduction in Cabernet Sauvignon stock withmirepoix and fresh bay leaves." data-temp="203°F (Collagen Dissolution Point)">Braised Short Ribs</button>
          <button class="btn btn-outline-saffron roast-btn" data-dish="Wood-Fired Cast Iron Ribeye Steak" data-specs="Hardwood oak sear in heavy 12-inch seasoned cast iron skillet with garlic rosemary butter baste." data-temp="132°F (Medium Rare Precision)">Cast Iron Ribeye</button>
          <button class="btn btn-outline-saffron roast-btn" data-dish="Slow-Roasted Heritage Pork Shoulder" data-specs="12-hour dry-rubbed hickory wood smoking with apple cider vinegar mop sauce." data-temp="198°F (Tender Shredding Target)">Roasted Pork Shoulder</button>
          <button class="btn btn-outline-saffron roast-btn" data-dish="Pan-Seared Line-Caught Wild Salmon" data-specs="Skin-down sear in clarified butter finished with lemon thyme reduction." data-temp="125°F (Succulent Flake Texture)">Wild Seared Salmon</button>
        </div>
        <div id="roast-detail">
          <div class="savory-card" style="border-left: 4px solid var(--accent-copper);">
            <h3 style="color: var(--accent-copper); font-size: 1.5rem; margin-bottom: 0.5rem;">Red-Wine Braised Beef Short Ribs Technique Specification</h3>
            <p style="color: var(--text-secondary); margin-bottom: 1rem;">6-hour Dutch oven reduction in Cabernet Sauvignon stock with mirepoix and fresh bay leaves.</p>
            <strong style="color: var(--accent-saffron); font-size: 0.95rem;">Optimal Internal Cooking Temperature: 203°F (Collagen Dissolution Point)</strong>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 4: Farm-to-Table Sourcing & Wood-Fired Hearth Metallurgy Spotlight -->
  <section class="section" id="hearth-spotlight">
    <div class="container">
      <div class="grid-2">
        <div>
          <span class="section-subtitle" style="display:block; text-align:left;">Atelier Hearth Chemistry</span>
          <h2 class="section-title" style="text-align:left; margin-bottom: 1.5rem;">Cast Iron Thermal Retention & Maillard Sear Physics</h2>
          <p style="color: var(--text-secondary); margin-bottom: 1.25rem; line-height: 1.8;">
            Boiling or microwaving meats destroys surface amino acids. At SavoryDishYard, we analyze high-heat Maillard reactions occurring above 300°F on seasoned cast iron.
          </p>
          <ul style="list-style: none; color: var(--text-secondary); margin-bottom: 2rem;">
            <li style="margin-bottom: 0.75rem;">🔥 <strong style="color:var(--text-primary);">Thermal Inertia:</strong> Heavy cast iron pans maintain heat when cold steaks hit the surface.</li>
            <li style="margin-bottom: 0.75rem;">🥩 <strong style="color:var(--text-primary);">Dry Brining:</strong> Salt coating 24 hours prior to draw moisture out and concentrate umami.</li>
            <li style="margin-bottom: 0.75rem;">🍷 <strong style="color:var(--text-primary);">Pan Deglazing:</strong> Scraping caramelized fond with wine to form velvet pan sauces.</li>
          </ul>
          <a href="about.html" class="btn btn-copper">Our Culinary Manifesto</a>
        </div>
        <div>
          <img src="https://images.unsplash.com/photo-1532550907401-a500c9a57435?auto=format&fit=crop&w=1200&q=80" alt="Savory Dish Hearth Cooking" style="border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 20px 40px rgba(0,0,0,0.7);">
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 5: Interactive Chef Dish Matcher & Flavor Profile Quiz -->
  <section class="section" id="flavor-quiz" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Flavor Diagnostic</span>
        <h2 class="section-title">Chef Dish Matcher Quiz</h2>
      </div>
      <div class="savory-card" style="max-width: 750px; margin: 0 auto;">
        <h3 style="color: var(--accent-copper); margin-bottom: 1rem;">What Is Your Preferred Culinary Atmosphere & Umami Intensity?</h3>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
          <button class="flavor-quiz-btn btn btn-outline-saffron" style="text-align:left; justify-content:flex-start;" data-rec="6-Hour Braised Beef Short Ribs over Creamy Polenta with Red Wine Reduction.">
            A. Deep & Comforting, 6-Hour Slow-Braised Meats & Rich Red Wine Pan Gravies
          </button>
          <button class="flavor-quiz-btn btn btn-outline-saffron" style="text-align:left; justify-content:flex-start;" data-rec="Wood-Fired Cast Iron Ribeye with Garlic Herb Butter & Roasted Root Vegetables.">
            B. Intense & Smoky, Wood-Fired Ember Searing & High-Heat Cast Iron Steaks
          </button>
          <button class="flavor-quiz-btn btn btn-outline-saffron" style="text-align:left; justify-content:flex-start;" data-rec="Pan-Seared Wild Salmon with Lemon Thyme Glaze & Farm-Fresh Herbs.">
            C. Fresh & Herbaceous, Line-Caught Seafood & Farm-to-Table Seasonal Produce
          </button>
        </div>
        <div id="flavor-quiz-result"></div>
      </div>
    </div>
  </section>

  <!-- SECTION 6: Culinary Benchmark Performance Metrics Counter -->
  <section class="section" id="metrics">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Laboratory Benchmarks</span>
        <h2 class="section-title">Savory Dish Yard Research Metrics</h2>
      </div>
      <div class="grid-4">
        <div class="savory-card" style="text-align: center;">
          <h3 class="metric-number text-copper" data-target="12" style="font-size: 3rem; margin-bottom: 0.5rem;">0</h3>
          <p style="color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">Masterclass Essays</p>
        </div>
        <div class="savory-card" style="text-align: center;">
          <h3 class="metric-number text-copper" data-target="800" style="font-size: 3rem; margin-bottom: 0.5rem;">0</h3>
          <p style="color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">°F Wood Hearth Heat</p>
        </div>
        <div class="savory-card" style="text-align: center;">
          <h3 class="metric-number text-copper" data-target="100" style="font-size: 3rem; margin-bottom: 0.5rem;">0</h3>
          <p style="color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">% Pasture-Raised Meats</p>
        </div>
        <div class="savory-card" style="text-align: center;">
          <h3 class="metric-number text-copper" data-target="1500" style="font-size: 3rem; margin-bottom: 0.5rem;">0</h3>
          <p style="color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">Words Per Essay</p>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 7: Executive Chefs & Restaurant Critics Testimonials -->
  <section class="section" id="testimonials" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Culinary Acclaim</span>
        <h2 class="section-title">Endorsements From Executive Chefs & Food Critics</h2>
      </div>
      <div class="grid-3">
        <div class="savory-card">
          <p style="color: var(--text-secondary); font-style: italic; margin-bottom: 1.5rem;">
            "SavoryDishYard offers the definitive scientific breakdown on collagen braising, cast iron thermal retention, and pan deglazing."
          </p>
          <strong style="color: var(--accent-copper); display: block;">— Chef Marco Rossi</strong>
          <span style="color: var(--text-muted); font-size: 0.85rem;">Executive Chef, New York</span>
        </div>
        <div class="savory-card">
          <p style="color: var(--text-secondary); font-style: italic; margin-bottom: 1.5rem;">
            "Their research into wood-fired hearth searing and dry brining umami enhancement is essential reading for serious cooks."
          </p>
          <strong style="color: var(--accent-copper); display: block;">— Eleanor Vance</strong>
          <span style="color: var(--text-muted); font-size: 0.85rem;">Culinary Critic, Chicago</span>
        </div>
        <div class="savory-card">
          <p style="color: var(--text-secondary); font-style: italic; margin-bottom: 1.5rem;">
            "The premier digital publication for farm-to-table gastronomy, mother sauces, and precision temperature cooking."
          </p>
          <strong style="color: var(--accent-copper); display: block;">— David Sterling</strong>
          <span style="color: var(--text-muted); font-size: 0.85rem;">Gastronomy Editor, San Francisco</span>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 8: Recent Savory Dispatches & Article Grid + VIP Savory Gazette Newsletter -->
  <section class="section" id="newsletter">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Savory Dispatches</span>
        <h2 class="section-title">Latest Culinary Essays & Newsletter Signup</h2>
      </div>
      <div class="grid-3" style="margin-bottom: 4rem;">
        <div class="blog-card">
          <div class="blog-img-wrap">
            <img src="https://images.unsplash.com/photo-1505253716362-afaea1d3d1af?auto=format&fit=crop&w=1200&q=80" alt="Slow Braising">
          </div>
          <div class="blog-content">
            <span class="blog-tag">Slow Braising</span>
            <div class="blog-date">August 24, 2026</div>
            <h3 class="blog-title"><a href="blog/the-art-of-slow-braising-collagen-breakdown-and-rich-reductions.html">The Art of Slow Braising</a></h3>
            <p class="blog-excerpt">203°F collagen breakdown, rich gelatin reductions, and mirepoix bases.</p>
            <a href="blog/the-art-of-slow-braising-collagen-breakdown-and-rich-reductions.html" class="read-more">Read Essay →</a>
          </div>
        </div>
        <div class="blog-card">
          <div class="blog-img-wrap">
            <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=1200&q=80" alt="Wood-Fired Hearth">
          </div>
          <div class="blog-content">
            <span class="blog-tag">Wood-Fired Hearth</span>
            <div class="blog-date">August 20, 2026</div>
            <h3 class="blog-title"><a href="blog/wood-fired-hearth-cooking-hardwood-smoke-and-sear-crusts.html">Wood-Fired Hearth Cooking</a></h3>
            <p class="blog-excerpt">Hickory embers, 800°F searing crusts, and smoke ring physics.</p>
            <a href="blog/wood-fired-hearth-cooking-hardwood-smoke-and-sear-crusts.html" class="read-more">Read Essay →</a>
          </div>
        </div>
        <div class="blog-card">
          <div class="blog-img-wrap">
            <img src="https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1920&q=80" alt="Savory Marinades">
          </div>
          <div class="blog-content">
            <span class="blog-tag">Savory Marinades</span>
            <div class="blog-date">August 15, 2026</div>
            <h3 class="blog-title"><a href="blog/mastering-savory-marinades-acid-ratios-herbs-and-protein-tenderizing.html">Mastering Savory Marinades</a></h3>
            <p class="blog-excerpt">Acid ratios, enzymatic tenderizing, and fresh herbal infusions.</p>
            <a href="blog/mastering-savory-marinades-acid-ratios-herbs-and-protein-tenderizing.html" class="read-more">Read Essay →</a>
          </div>
        </div>
      </div>

      <!-- Newsletter Card -->
      <div class="savory-card" style="text-align: center; max-width: 800px; margin: 0 auto; border-color: var(--accent-copper);">
        <span class="section-subtitle">Savory Dispatch</span>
        <h2 class="section-title" style="margin-bottom: 1rem; font-size: 2.2rem;">Subscribe to The Savory Yard Gazette</h2>
        <p style="color: var(--text-secondary); margin-bottom: 2rem;">Receive bi-weekly analyses of slow braising, wood-fired searing, and farm-to-table gastronomy.</p>
        <form onsubmit="event.preventDefault(); alert('Thank you for subscribing to SavoryDishYard Gazette.');" style="display: flex; gap: 1rem; max-width: 550px; margin: 0 auto; flex-wrap: wrap;">
          <input type="email" placeholder="Enter your email address" required style="flex: 1; min-width: 250px; padding: 0.85rem 1.25rem; background: var(--bg-primary); border: 1px solid var(--border-color); color: var(--text-primary); border-radius: 4px;">
          <button type="submit" class="btn btn-copper">Subscribe</button>
        </form>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <a href="index.php" class="brand-logo" style="margin-bottom: 1rem; color: #fff;">Savory<span>DishYard</span></a>
          <p>SavoryDishYard is a premier editorial platform dedicated to artisanal savory gastronomy, wood-fired hearth cooking, braising science, and farm-to-table cuisine.</p>
          <p style="margin-top: 1rem; color: var(--accent-copper);">
            📍 181 Mercer Street, New York, NY 10012, United States<br>
            📞 +1-888-777-5845
          </p>
        </div>
        <div class="footer-col">
          <h4>Navigation</h4>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="blog.html">Savory Journal</a></li>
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
          <h4>Culinary Focus</h4>
          <p>Deconstructing slow braising collagen reduction, wood-fired ember searing, umami chemistry, mother sauces, and farm-to-table gastronomy globally.</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 SavoryDishYard. All rights reserved. Registered Official Headquarters.</p>
        <p>Designed for Artisanal Culinary Excellence.</p>
      </div>
    </div>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>
