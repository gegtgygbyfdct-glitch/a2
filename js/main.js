/* SavoryDishYard - Main Interactive JavaScript */
document.addEventListener('DOMContentLoaded', () => {
  // Mobile menu toggle
  const mobileToggle = document.querySelector('.mobile-toggle');
  const navLinks = document.querySelector('.nav-links');

  if (mobileToggle && navLinks) {
    mobileToggle.addEventListener('click', () => {
      navLinks.classList.toggle('active');
      mobileToggle.setAttribute('aria-expanded', navLinks.classList.contains('active'));
    });
  }

  // Sticky Navbar shadow on scroll
  const navbar = document.querySelector('.navbar');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      navbar?.classList.add('scrolled');
    } else {
      navbar?.classList.remove('scrolled');
    }
  });

  // Animated metric counters
  const counters = document.querySelectorAll('.metric-number');
  if (counters.length > 0) {
    const observerOptions = { threshold: 0.5 };
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const target = +entry.target.getAttribute('data-target');
          let count = 0;
          const speed = target / 50;
          const updateCount = () => {
            count += speed;
            if (count < target) {
              entry.target.innerText = Math.ceil(count);
              setTimeout(updateCount, 25);
            } else {
              entry.target.innerText = target;
            }
          };
          updateCount();
          obs.unobserve(entry.target);
        }
      });
    }, observerOptions);

    counters.forEach(counter => observer.observe(counter));
  }

  // Interactive Culinary Roasting & Braising Specs Explorer
  const roastButtons = document.querySelectorAll('.roast-btn');
  const roastDisplay = document.getElementById('roast-detail');

  if (roastButtons.length > 0 && roastDisplay) {
    roastButtons.forEach(btn => {
      btn.addEventListener('click', function() {
        roastButtons.forEach(b => b.classList.remove('active-roast'));
        this.classList.add('active-roast');
        const dishName = this.getAttribute('data-dish');
        const specs = this.getAttribute('data-specs');
        const temp = this.getAttribute('data-temp');

        roastDisplay.innerHTML = `
          <div class="savory-card" style="border-left: 4px solid var(--accent-copper); margin-top: 1.5rem;">
            <h3 style="color: var(--accent-copper); font-size: 1.5rem; margin-bottom: 0.5rem;">${dishName} Technique Specification</h3>
            <p style="color: var(--text-secondary); margin-bottom: 1rem;">${specs}</p>
            <strong style="color: var(--accent-saffron); font-size: 0.95rem;">Optimal Internal Cooking Temperature: ${temp}</strong>
          </div>
        `;
      });
    });
  }

  // Interactive Chef Dish Matcher & Flavor Profile Quiz
  const flavorQuizButtons = document.querySelectorAll('.flavor-quiz-btn');
  const flavorQuizResult = document.getElementById('flavor-quiz-result');

  if (flavorQuizButtons.length > 0 && flavorQuizResult) {
    flavorQuizButtons.forEach(btn => {
      btn.addEventListener('click', function() {
        flavorQuizButtons.forEach(b => b.style.opacity = '0.7');
        this.style.opacity = '1';
        const recommendation = this.getAttribute('data-rec');
        flavorQuizResult.innerHTML = `
          <div class="savory-card" style="background: var(--bg-secondary); margin-top: 1rem; border-color: var(--accent-copper);">
            <h4 style="color: var(--accent-copper); margin-bottom: 0.5rem;">Your Curated Savory Dish Recommendation</h4>
            <p style="color: var(--text-primary); font-weight: 600;">${recommendation}</p>
          </div>
        `;
      });
    });
  }
});
