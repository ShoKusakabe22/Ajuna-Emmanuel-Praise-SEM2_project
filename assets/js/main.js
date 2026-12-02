/**
 * Vitora Holdings 1.3 - Main JavaScript
 * Pure Vanilla JS Implementation
 */

// --- 23. Console Signature ---
console.log(
  '%c VITORA %c HOLDINGS %c 1.3 ',
  'background: #0D1B2A; color: #C8973A; padding: 8px 12px; font-size: 14px; font-weight: bold; border-radius: 4px 0 0 4px;',
  'background: #C8973A; color: #0D1B2A; padding: 8px 12px; font-size: 14px; font-weight: bold;',
  'background: #16283D; color: #E3B563; padding: 8px 12px; font-size: 14px; border-radius: 0 4px 4px 0;'
);

// --- Math Utilities ---
const lerp = (start, end, amt) => (1 - amt) * start + amt * end;
const easeOutQuart = (t) => 1 - Math.pow(1 - t, 4);

document.addEventListener('DOMContentLoaded', () => {
  initThemeToggle();
  // initCustomCursor(); // Disabled: use default browser cursor
  initMobileNav();
  initHeroTitleSplit();
  revealHeroElements();
  initTypedText();
  initParticleCanvas();
  initScrollReveal();
  initStatsCounter();
  init3DTilt();
  initMagneticButtons();
  initPageTransitions();
  initTestimonialMarquee();
  initActiveNavLink();
  initFormInteractions();
  initFAQAccordion();
  initSmoothAnchors();
  initQuoteCartSystem();
  initHeroVideoAlternation();
});

window.addEventListener('load', () => {
  initPreloader();
  initScrollFeatures();
});

// --- 1. Preloader with Counter ---
function initPreloader() {
  const preloader = document.getElementById('preloader');
  const counterText = document.querySelector('.preloader-counter');
  const barFill = document.querySelector('.preloader-bar-fill');
  
  if (!preloader) {
    // If no preloader, trigger reveal elements directly
    revealHeroElements();
    return;
  }

  let startTime = null;
  const duration = 1500; // 1.5s
  
  function animate(currentTime) {
    if (!startTime) startTime = currentTime;
    const progress = Math.min((currentTime - startTime) / duration, 1);
    
    // Ease out for counter
    const easedProgress = easeOutQuart(progress);
    const count = Math.floor(easedProgress * 100);
    
    if (counterText) counterText.textContent = count + '%';
    if (barFill) barFill.style.width = count + '%';
    
    if (progress < 1) {
      requestAnimationFrame(animate);
    } else {
      setTimeout(() => {
        preloader.classList.add('fade-out');
        setTimeout(() => {
          preloader.remove();
          revealHeroElements();
        }, 800);
      }, 300);
    }
  }
  
  requestAnimationFrame(animate);
}

function revealHeroElements() {
  // Trigger Hero Title chars
  const chars = document.querySelectorAll('.hero-title .char');
  chars.forEach((char, index) => {
    setTimeout(() => {
      char.classList.add('revealed');
    }, index * 30);
  });
  
  // Start typed text if exists
  const typedEl = document.getElementById('typed-text');
  if (typedEl && window.startTypedText) {
    setTimeout(() => {
      window.startTypedText();
    }, 500); // 500ms after preloader finishes
  }
}

// --- 2. Custom Cursor --- (DISABLED)
// function initCustomCursor() { ... }

// --- 3, 4, 16, 18. Scroll Features (Nav, Progress Bar, Back to Top, Parallax) ---
function initScrollFeatures() {
  const nav = document.querySelector('nav');
  const scrollProgress = document.querySelector('.scroll-progress');
  const backToTop = document.querySelector('.back-to-top') || document.querySelector('#back-to-top');
  const pageHero = document.querySelector('.page-hero');
  
  let lastScrollY = window.scrollY;
  let ticking = false;

  const onScroll = () => {
    const currentScrollY = window.scrollY;
    
    // Navbar hide/show & glassmorphism
    if (nav) {
      if (currentScrollY > 80) {
        nav.classList.add('nav-scrolled');
      } else {
        nav.classList.remove('nav-scrolled');
      }

      if (currentScrollY > 100 && currentScrollY > lastScrollY) {
        nav.classList.add('nav-hidden');
      } else {
        nav.classList.remove('nav-hidden');
      }
    }
    
    // Scroll Progress
    if (scrollProgress) {
      const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
      const scrollPercent = (currentScrollY / docHeight) * 100;
      scrollProgress.style.width = scrollPercent + '%';
    }
    
    // Back to top visibility
    if (backToTop) {
      if (currentScrollY > 500) {
        backToTop.classList.add('visible');
      } else {
        backToTop.classList.remove('visible');
      }
    }
    
    // Parallax on Page Hero
    if (pageHero) {
      pageHero.style.transform = `translateY(${currentScrollY * 0.3}px)`;
    }
    
    lastScrollY = currentScrollY;
    ticking = false;
  };
  
  window.addEventListener('scroll', () => {
    if (!ticking) {
      requestAnimationFrame(onScroll);
      ticking = true;
    }
  }, { passive: true });
  
  // Initial call
  onScroll();
  
  // Back to top click
  if (backToTop) {
    backToTop.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
}

// --- 5. Dark/Light Mode Toggle ---
function initThemeToggle() {
  const themeToggle = document.getElementById('theme-toggle');
  const root = document.documentElement;
  
  // Respect header.php default ('dark') if no theme is saved yet
  let currentTheme = localStorage.getItem('vitora-theme') || root.getAttribute('data-theme') || 'dark';
  root.setAttribute('data-theme', currentTheme);

  const updateToggleUI = (theme) => {
    if (!themeToggle) return;
    themeToggle.setAttribute('aria-label', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
    themeToggle.setAttribute('title', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
    if (!themeToggle.querySelector('svg')) {
      themeToggle.innerHTML = `
        <svg class="sun-icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="5"></circle>
          <line x1="12" y1="1" x2="12" y2="3"></line>
          <line x1="12" y1="21" x2="12" y2="23"></line>
          <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
          <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
          <line x1="1" y1="12" x2="3" y2="12"></line>
          <line x1="21" y1="12" x2="23" y2="12"></line>
          <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
          <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
        </svg>
        <svg class="moon-icon" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
        </svg>
      `;
    }
  };

  updateToggleUI(currentTheme);
  
  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      document.body.classList.add('theme-transition');
      
      currentTheme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', currentTheme);
      localStorage.setItem('vitora-theme', currentTheme);
      updateToggleUI(currentTheme);
      
      setTimeout(() => {
        document.body.classList.remove('theme-transition');
      }, 500);
    });
  }

  // Auto-sync theme across all pages and tabs
  window.addEventListener('storage', (e) => {
    if (e.key === 'vitora-theme' && e.newValue) {
      root.setAttribute('data-theme', e.newValue);
      updateToggleUI(e.newValue);
    }
  });
}

// --- 6. Mobile Navigation ---
function initMobileNav() {
  const burger = document.getElementById('burger');
  const navLinks = document.getElementById('nav-links');
  const links = document.querySelectorAll('#nav-links a');
  
  if (burger && navLinks) {
    burger.addEventListener('click', (e) => {
      e.stopPropagation();
      navLinks.classList.toggle('open');
      burger.classList.toggle('active');
    });
    
    links.forEach(link => {
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        burger.classList.remove('active');
      });
    });
    
    document.addEventListener('click', (e) => {
      if (!navLinks.contains(e.target) && !burger.contains(e.target)) {
        navLinks.classList.remove('open');
        burger.classList.remove('active');
      }
    });
  }
}

// --- 7. Hero Title Character Animation ---
function initHeroTitleSplit() {
  const heroTitle = document.querySelector('.hero-title');
  if (!heroTitle || heroTitle.classList.contains('splitted')) return;

  // If title contains rich formatting elements like text-gold-shimmer, preserve the HTML
  if (heroTitle.querySelector('.text-gold-shimmer')) {
    heroTitle.classList.add('splitted');
    return;
  }
  
  const text = heroTitle.textContent.trim();
  heroTitle.textContent = '';
  const words = text.split(' ');
  
  words.forEach((word, wordIndex) => {
    const wordSpan = document.createElement('span');
    wordSpan.className = 'word';
    wordSpan.style.display = 'inline-block';
    wordSpan.style.whiteSpace = 'nowrap';
    
    const chars = word.split('');
    chars.forEach(char => {
      const charSpan = document.createElement('span');
      charSpan.className = 'char';
      charSpan.textContent = char;
      wordSpan.appendChild(charSpan);
    });
    
    heroTitle.appendChild(wordSpan);
    
    // Add space after word if not last
    if (wordIndex < words.length - 1) {
      heroTitle.appendChild(document.createTextNode(' '));
    }
  });
  
  heroTitle.classList.add('splitted');
}

// --- 8. Typed Text Effect ---
function initTypedText() {
  const typedEl = document.getElementById('typed-text');
  if (!typedEl) return;
  
  const phrases = ['Building Value.', 'Driving Growth.', 'Creating Impact.'];
  let phraseIndex = 0;
  let charIndex = 0;
  let isDeleting = false;
  
  const typeSpeed = 70;
  const deleteSpeed = 35;
  const pauseEnd = 2000;
  const pauseBetween = 400;
  
  window.startTypedText = function type() {
    const currentPhrase = phrases[phraseIndex];
    
    if (isDeleting) {
      typedEl.textContent = currentPhrase.substring(0, charIndex - 1);
      charIndex--;
    } else {
      typedEl.textContent = currentPhrase.substring(0, charIndex + 1);
      charIndex++;
    }
    
    let speed = isDeleting ? deleteSpeed : typeSpeed;
    
    if (!isDeleting && charIndex === currentPhrase.length) {
      speed = pauseEnd;
      isDeleting = true;
    } else if (isDeleting && charIndex === 0) {
      isDeleting = false;
      phraseIndex = (phraseIndex + 1) % phrases.length;
      speed = pauseBetween;
    }
    
    setTimeout(type, speed);
  };
}

// --- 9. Particle Canvas ---
function initParticleCanvas() {
  const canvas = document.getElementById('hero-canvas');
  if (!canvas) return;
  
  const ctx = canvas.getContext('2d');
  let width, height;
  let particles = [];
  const numParticles = 60;
  const connectionDistance = 120;
  
  function resize() {
    width = canvas.parentElement.offsetWidth || window.innerWidth;
    height = canvas.parentElement.offsetHeight || window.innerHeight;
    canvas.width = width;
    canvas.height = height;
  }
  
  window.addEventListener('resize', resize);
  resize();
  
  class Particle {
    constructor() {
      this.x = Math.random() * width;
      this.y = Math.random() * height;
      this.size = Math.random() * 2 + 1; // 1-3px
      this.vx = (Math.random() - 0.5) * 0.8;
      this.vy = (Math.random() - 0.5) * 0.8;
      this.opacity = Math.random() * 0.5 + 0.1;
    }
    
    update() {
      this.x += this.vx;
      this.y += this.vy;
      
      // Wrap around edges
      if (this.x < 0) this.x = width;
      if (this.x > width) this.x = 0;
      if (this.y < 0) this.y = height;
      if (this.y > height) this.y = 0;
    }
    
    draw() {
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(200, 151, 58, ${this.opacity})`; // Gold color
      ctx.fill();
    }
  }
  
  for (let i = 0; i < numParticles; i++) {
    particles.push(new Particle());
  }
  
  function animate() {
    ctx.clearRect(0, 0, width, height);
    
    for (let i = 0; i < particles.length; i++) {
      particles[i].update();
      particles[i].draw();
      
      // Connect particles
      for (let j = i + 1; j < particles.length; j++) {
        const dx = particles[i].x - particles[j].x;
        const dy = particles[i].y - particles[j].y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        
        if (dist < connectionDistance) {
          ctx.beginPath();
          ctx.moveTo(particles[i].x, particles[i].y);
          ctx.lineTo(particles[j].x, particles[j].y);
          const lineOpacity = 1 - (dist / connectionDistance);
          ctx.strokeStyle = `rgba(200, 151, 58, ${lineOpacity * 0.2})`;
          ctx.lineWidth = 1;
          ctx.stroke();
        }
      }
    }
    
    requestAnimationFrame(animate);
  }
  
  animate();
}

// --- 10. Scroll Reveal ---
function initScrollReveal() {
  const reveals = document.querySelectorAll('.reveal');
  
  const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed');
        observer.unobserve(entry.target);
      }
    });
  }, {
    threshold: 0.12,
    rootMargin: '0px 0px -60px 0px'
  });
  
  reveals.forEach(reveal => {
    observer.observe(reveal);
  });
}

// --- 11. Stats Counter Animation ---
function initStatsCounter() {
  const stats = document.querySelectorAll('.stat-number, .impact-number[data-target]');
  
  const observer = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const target = entry.target;
        const targetValStr = target.getAttribute('data-target') || target.textContent.trim();
        if (!targetValStr) return;
        
        // Parse prefixes (e.g. '$') and suffixes (e.g. '+', '%', 'K+', 'M', 'B')
        const prefix = (targetValStr.match(/^[^\d]*/) || [''])[0];
        const suffix = (targetValStr.match(/[^\d]*$/) || [''])[0];
        const numClean = targetValStr.replace(/,/g, '');
        const numMatch = numClean.match(/\d+(\.\d+)?/);
        const targetNum = numMatch ? parseFloat(numMatch[0]) : 0;
        
        const duration = 2000; // 2s
        let startTimestamp = null;
        
        const step = (timestamp) => {
          if (!startTimestamp) startTimestamp = timestamp;
          const progress = Math.min((timestamp - startTimestamp) / duration, 1);
          const easedProgress = easeOutQuart(progress);
          
          let currentVal = easedProgress * targetNum;
          
          let displayVal = currentVal;
          if (Number.isInteger(targetNum)) {
             displayVal = Math.floor(currentVal);
          } else {
             displayVal = currentVal.toFixed(1);
          }
          
          // Add commas for thousands
          displayVal = displayVal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
          
          target.textContent = prefix + displayVal + suffix;
          
          if (progress < 1) {
            requestAnimationFrame(step);
          } else {
            target.textContent = targetValStr; // Final exact val
            target.style.transform = 'scale(1.05)';
            setTimeout(() => {
              target.style.transform = 'scale(1)';
            }, 150);
          }
        };
        
        requestAnimationFrame(step);
        observer.unobserve(target);
      }
    });
  }, { threshold: 0.2 });
  
  stats.forEach(stat => {
    observer.observe(stat);
  });
}

// --- 12. 3D Tilt Effect on Cards ---
function init3DTilt() {
  if (window.innerWidth <= 768) return; // Disable on mobile
  
  const cards = document.querySelectorAll('.service-card-inner');
  
  cards.forEach(card => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left; // x position within the element
      const y = e.clientY - rect.top;  // y position within the element
      
      const centerX = rect.width / 2;
      const centerY = rect.height / 2;
      
      // Calculate rotation (max 8 degrees)
      const rotateX = ((y - centerY) / centerY) * -8;
      const rotateY = ((x - centerX) / centerX) * 8;
      
      card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
      card.style.transition = 'none';
    });
    
    card.addEventListener('mouseleave', () => {
      card.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)`;
      card.style.transition = 'transform 0.5s ease';
    });
  });
}

// --- 13. Magnetic Buttons ---
function initMagneticButtons() {
  if (window.innerWidth <= 768) return;
  
  const buttons = document.querySelectorAll('.btn-magnetic');
  
  buttons.forEach(btn => {
    btn.addEventListener('mousemove', (e) => {
      const rect = btn.getBoundingClientRect();
      const h = rect.width / 2;
      const w = rect.height / 2;
      const x = e.clientX - rect.left - h;
      const y = e.clientY - rect.top - w;
      
      // Max movement 10px
      const moveX = (x / h) * 10;
      const moveY = (y / w) * 10;
      
      btn.style.transform = `translate(${moveX}px, ${moveY}px)`;
    });
    
    btn.addEventListener('mouseleave', () => {
      btn.style.transform = `translate(0px, 0px)`;
      btn.style.transition = 'transform 0.3s ease';
      setTimeout(() => {
        btn.style.transition = '';
      }, 300);
    });
  });
}

// --- 14. Page Transitions ---
function initPageTransitions() {
  // Add transition overlay if missing
  let overlay = document.querySelector('.page-transition');
  if (!overlay) {
    overlay = document.createElement('div');
    overlay.className = 'page-transition';
    for (let i = 0; i < 4; i++) {
      const bar = document.createElement('div');
      bar.className = 'transition-bar';
      overlay.appendChild(bar);
    }
    document.body.appendChild(overlay);
  }
  
  // On load exit animation
  setTimeout(() => {
    overlay.classList.add('exit');
    setTimeout(() => {
      overlay.classList.remove('active', 'exit');
    }, 600);
  }, 100); // slight delay to ensure DOM is ready
  
  const links = document.querySelectorAll('a');
  links.forEach(link => {
    link.addEventListener('click', (e) => {
      const href = link.getAttribute('href');
      
      // Ignore external links, anchors, mailto, tel, confirmation/action links, or Bootstrap toggles
      if (
        e.defaultPrevented ||
        !href ||
        href.startsWith('#') ||
        href.startsWith('mailto:') ||
        href.startsWith('tel:') ||
        link.target === '_blank' ||
        link.hasAttribute('onclick') ||
        link.hasAttribute('data-bs-toggle')
      ) return;
      
      // Only intercept internal navigation links
      if (link.hostname === window.location.hostname) {
        e.preventDefault();
        overlay.classList.remove('exit');
        overlay.classList.add('active');
        
        setTimeout(() => {
          window.location.href = href;
        }, 250);
      }
    });
  });
}

// --- 15. Testimonial Marquee ---
function initTestimonialMarquee() {
  const tracks = document.querySelectorAll('.marquee-track');
  tracks.forEach(track => {
    // Clone contents to ensure seamless infinite scroll
    const content = track.innerHTML;
    track.innerHTML = content + content;
  });
}

// --- 17. Active Nav Link Highlighter ---
function initActiveNavLink() {
  const currentPath = window.location.pathname;
  const currentFile = currentPath.split('/').pop() || 'index.html';
  
  const navLinks = document.querySelectorAll('#nav-links a');
  navLinks.forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentFile || (href === '/' && currentFile === 'index.html')) {
      link.classList.add('active');
    } else {
      link.classList.remove('active');
    }
  });
}

// --- 19. Contact Form Handling ---
function initFormInteractions() {
  // Only bind legacy demo handler to actual <form class="contact-form"> elements,
  // never to wrapper <div class="contact-form"> containers used by contact.php.
  const forms = document.querySelectorAll('form.contact-form');
  
  forms.forEach(form => {
    form.addEventListener('submit', handleFormSubmit);
    
    // 21. Form Floating Labels
    const inputs = form.querySelectorAll('input, textarea');
    inputs.forEach(input => {
      if (input.value.trim() !== '') {
        input.parentElement.classList.add('filled');
      }
      
      input.addEventListener('focus', () => {
        input.parentElement.classList.add('focused');
      });
      
      input.addEventListener('blur', () => {
        input.parentElement.classList.remove('focused');
        if (input.value.trim() !== '') {
          input.parentElement.classList.add('filled');
        } else {
          input.parentElement.classList.remove('filled');
        }
      });
    });
  });
}

// Export for global access if needed
window.handleSubmit = handleFormSubmit;

function handleFormSubmit(e) {
  e.preventDefault();
  const form = e.target;
  const submitBtn = form.querySelector('button[type="submit"]');
  const nameInput = form.querySelector('input[name="name"]');
  const emailInput = form.querySelector('input[name="email"]');
  const messageInput = form.querySelector('textarea[name="message"]');
  
  let isValid = true;
  
  // Basic validation
  if (!nameInput || nameInput.value.trim() === '') {
    showFormError(nameInput);
    isValid = false;
  }
  
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (!emailInput || !emailRegex.test(emailInput.value.trim())) {
    showFormError(emailInput);
    isValid = false;
  }
  
  if (!messageInput || messageInput.value.trim() === '') {
    showFormError(messageInput);
    isValid = false;
  }
  
  if (!isValid) return;
  
  // Simulate send
  const originalBtnText = submitBtn.textContent;
  submitBtn.textContent = 'Sending...';
  submitBtn.disabled = true;
  
  setTimeout(() => {
    form.reset();
    const inputs = form.querySelectorAll('input, textarea');
    inputs.forEach(input => {
      if(input.parentElement) {
        input.parentElement.classList.remove('filled', 'focused');
      }
    });
    
    submitBtn.textContent = 'Message Sent';
    submitBtn.classList.add('success');
    
    // Create and show thank you message
    let msgEl = form.querySelector('.form-success-msg');
    if (!msgEl) {
      msgEl = document.createElement('div');
      msgEl.className = 'form-success-msg';
      msgEl.textContent = 'Thank you. We will get back to you shortly.';
      msgEl.style.color = 'var(--gold)';
      msgEl.style.marginTop = '15px';
      form.appendChild(msgEl);
    }
    msgEl.style.display = 'block';
    
    setTimeout(() => {
      submitBtn.textContent = originalBtnText;
      submitBtn.disabled = false;
      submitBtn.classList.remove('success');
      msgEl.style.display = 'none';
    }, 4000);
    
  }, 1200); // 1.2s delay
}

function showFormError(input) {
  if (!input) return;
  input.classList.add('error-shake');
  setTimeout(() => {
    input.classList.remove('error-shake');
  }, 500);
}

// --- 20. FAQ Accordion ---
function initFAQAccordion() {
  const details = document.querySelectorAll('details');
  details.forEach(targetDetail => {
    targetDetail.addEventListener('click', () => {
      details.forEach(detail => {
        if (detail !== targetDetail) {
          detail.removeAttribute('open');
        }
      });
    });
  });
}

// --- 22. Smooth Anchor Scrolling ---
function initSmoothAnchors() {
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (href === '#') return;
      
      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        const headerOffset = 80;
        const elementPosition = target.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
  
        window.scrollTo({
          top: offsetPosition,
          behavior: "smooth"
        });
      }
    });
  });
}

// --- 24. Services: Interactive Quote Ordering, Cart & Checkout ---
function initQuoteCartSystem() {
  let quoteCart = [];
  try {
    const saved = localStorage.getItem('vitora-quote-cart');
    if (saved) quoteCart = JSON.parse(saved);
  } catch (e) {
    quoteCart = [];
  }

  const updateCartUI = () => {
    localStorage.setItem('vitora-quote-cart', JSON.stringify(quoteCart));
    
    // Update all badge counters
    const badges = document.querySelectorAll('.cart-badge, #cart-badge');
    const totalCount = quoteCart.reduce((sum, item) => sum + (parseInt(item.qty, 10) || 1), 0);
    badges.forEach(badge => {
      badge.textContent = totalCount;
      badge.style.transform = 'scale(1.25)';
      setTimeout(() => { badge.style.transform = 'scale(1)'; }, 200);
    });

    // Update Drawer content if present
    renderCartDrawer();
  };

  const renderCartDrawer = () => {
    const itemsContainer = document.getElementById('cart-drawer-items');
    const totalCountEl = document.getElementById('cart-total-count');
    const totalEstimateEl = document.getElementById('cart-total-estimate');
    const checkoutBtn = document.getElementById('cart-checkout-btn');
    if (!itemsContainer) return;

    if (quoteCart.length === 0) {
      itemsContainer.innerHTML = `
        <div class="cart-empty-state">
          <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" style="margin: 0 auto 1rem; display:block;">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
          </svg>
          <h4 style="color:var(--text-main); font-size:1.1rem; margin-bottom:0.5rem;">Your Quote Bag is Empty</h4>
          <p style="font-size:0.88rem; color:var(--text-muted); line-height:1.5;">Select services or micro-lots above to configure and add them to your commercial quotation request.</p>
        </div>
      `;
      if (totalCountEl) totalCountEl.textContent = '0 items';
      if (totalEstimateEl) totalEstimateEl.textContent = 'Commercial Quote Basis';
      if (checkoutBtn) checkoutBtn.disabled = true;
      return;
    }

    if (checkoutBtn) checkoutBtn.disabled = false;
    const totalCount = quoteCart.reduce((sum, item) => sum + (parseInt(item.qty, 10) || 1), 0);
    if (totalCountEl) totalCountEl.textContent = `${totalCount} item${totalCount > 1 ? 's' : ''}`;
    if (totalEstimateEl) totalEstimateEl.textContent = 'Commercial Quote Basis';

    itemsContainer.innerHTML = quoteCart.map((item, index) => `
      <div class="cart-item" data-index="${index}">
        <img src="${item.img || 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=120&q=80'}" alt="${item.title}" class="cart-item-img">
        <div class="cart-item-info">
          <div class="cart-item-title">${item.title}</div>
          <div class="cart-item-variant">${item.variant || 'Standard Service Package'}</div>
          <div style="display:flex; align-items:center; justify-content:space-between; margin-top:6px;">
            <div class="cart-qty-ctrl">
              <button class="cart-qty-btn" data-action="dec" data-index="${index}">−</button>
              <span class="cart-qty-num">${item.qty} ${item.unit || 'Units'}</span>
              <button class="cart-qty-btn" data-action="inc" data-index="${index}">+</button>
            </div>
          </div>
        </div>
        <button class="cart-item-remove" data-index="${index}" title="Remove item">&times;</button>
      </div>
    `).join('');

    // Attach item events
    itemsContainer.querySelectorAll('.cart-qty-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const idx = parseInt(btn.dataset.index, 10);
        const action = btn.dataset.action;
        if (action === 'inc') {
          quoteCart[idx].qty = (parseInt(quoteCart[idx].qty, 10) || 1) + 1;
        } else if (action === 'dec') {
          if (quoteCart[idx].qty > 1) {
            quoteCart[idx].qty = (parseInt(quoteCart[idx].qty, 10) || 1) - 1;
          } else {
            quoteCart.splice(idx, 1);
          }
        }
        updateCartUI();
      });
    });

    itemsContainer.querySelectorAll('.cart-item-remove').forEach(btn => {
      btn.addEventListener('click', () => {
        const idx = parseInt(btn.dataset.index, 10);
        quoteCart.splice(idx, 1);
        updateCartUI();
      });
    });
  };

  // Add to Quote Cart Handlers
  document.querySelectorAll('.btn-add-quote').forEach(btn => {
    btn.addEventListener('click', () => {
      const card = btn.closest('.service-card') || btn.closest('.service-card-inner');
      if (!card) return;
      const title = card.querySelector('h3') ? card.querySelector('h3').textContent.trim() : 'Specialty Service';
      const variantSelect = card.querySelector('.quote-variant-select');
      const qtyInput = card.querySelector('.quote-qty-input');
      const img = card.querySelector('img') ? card.querySelector('img').getAttribute('src') : '';
      
      const variant = variantSelect ? variantSelect.value : 'Standard Specification';
      const qty = qtyInput ? (parseInt(qtyInput.value, 10) || 1) : 1;
      const unit = qtyInput && qtyInput.dataset.unit ? qtyInput.dataset.unit : 'Units';

      // Check if existing
      const existing = quoteCart.find(it => it.title === title && it.variant === variant);
      if (existing) {
        existing.qty += qty;
      } else {
        quoteCart.push({ title, variant, qty, unit, img });
      }

      updateCartUI();

      // Visual feedback
      const originalHtml = btn.innerHTML;
      btn.innerHTML = '<span>✓ Added to Quote</span>';
      btn.style.background = '#38A169';
      btn.style.color = '#FFFFFF';
      setTimeout(() => {
        btn.innerHTML = originalHtml;
        btn.style.background = '';
        btn.style.color = '';
      }, 1400);

      openDrawer();
    });
  });

  // Quick Quote Button Handler (Direct to Checkout)
  document.querySelectorAll('.btn-quick-quote').forEach(btn => {
    btn.addEventListener('click', () => {
      const card = btn.closest('.service-card') || btn.closest('.service-card-inner');
      if (card) {
        const title = card.querySelector('h3') ? card.querySelector('h3').textContent.trim() : 'Specialty Service';
        const variantSelect = card.querySelector('.quote-variant-select');
        const qtyInput = card.querySelector('.quote-qty-input');
        const img = card.querySelector('img') ? card.querySelector('img').getAttribute('src') : '';
        const variant = variantSelect ? variantSelect.value : 'Standard Specification';
        const qty = qtyInput ? (parseInt(qtyInput.value, 10) || 1) : 1;
        const unit = qtyInput && qtyInput.dataset.unit ? qtyInput.dataset.unit : 'Units';

        const existing = quoteCart.find(it => it.title === title && it.variant === variant);
        if (existing) {
          existing.qty += qty;
        } else {
          quoteCart.push({ title, variant, qty, unit, img });
        }
        updateCartUI();
      }
      openCheckoutModal();
    });
  });

  // Drawer Controls
  const drawer = document.getElementById('cart-drawer');
  const drawerOverlay = document.getElementById('cart-drawer-overlay');
  const openDrawerBtns = document.querySelectorAll('#cart-toggle-btn, .open-cart-drawer');
  const closeDrawerBtns = document.querySelectorAll('#cart-close-btn, .close-cart-drawer');

  const openDrawer = () => {
    if (drawer) drawer.classList.add('active');
    if (drawerOverlay) drawerOverlay.classList.add('active');
  };

  const closeDrawer = () => {
    if (drawer) drawer.classList.remove('active');
    if (drawerOverlay) drawerOverlay.classList.remove('active');
  };

  openDrawerBtns.forEach(btn => btn.addEventListener('click', openDrawer));
  closeDrawerBtns.forEach(btn => btn.addEventListener('click', closeDrawer));
  if (drawerOverlay) drawerOverlay.addEventListener('click', closeDrawer);

  const clearBtn = document.getElementById('cart-clear-btn');
  if (clearBtn) {
    clearBtn.addEventListener('click', () => {
      quoteCart = [];
      updateCartUI();
    });
  }

  // Checkout Modal Controls
  const checkoutModal = document.getElementById('checkout-modal-overlay');
  const checkoutCloseBtn = document.getElementById('checkout-close-btn');
  const proceedCheckoutBtn = document.getElementById('cart-checkout-btn');
  const checkoutForm = document.getElementById('checkout-form');
  const checkoutSummaryList = document.getElementById('checkout-items-list');

  const openCheckoutModal = () => {
    closeDrawer();
    if (!checkoutModal) return;
    if (quoteCart.length === 0) {
      alert('Please add at least one service or micro-lot to your quote request.');
      return;
    }

    if (checkoutSummaryList) {
      checkoutSummaryList.innerHTML = quoteCart.map(it => `
        <div style="display:flex; justify-content:space-between; padding:6px 0; border-bottom:1px solid rgba(200,151,58,0.15);">
          <span><strong style="color:var(--text-main);">${it.title}</strong> &mdash; ${it.variant}</span>
          <span style="color:var(--gold); font-weight:600;">${it.qty} ${it.unit || 'Units'}</span>
        </div>
      `).join('');
    }

    // Reset confirmation view if any
    const formView = document.getElementById('checkout-form-view');
    const confirmView = document.getElementById('checkout-confirm-view');
    if (formView) formView.style.display = 'block';
    if (confirmView) confirmView.style.display = 'none';

    checkoutModal.classList.add('active');
  };

  const closeCheckoutModal = () => {
    if (checkoutModal) checkoutModal.classList.remove('active');
  };

  if (proceedCheckoutBtn) proceedCheckoutBtn.addEventListener('click', openCheckoutModal);
  if (checkoutCloseBtn) checkoutCloseBtn.addEventListener('click', closeCheckoutModal);
  if (checkoutModal) {
    checkoutModal.addEventListener('click', (e) => {
      if (e.target === checkoutModal) closeCheckoutModal();
    });
  }

  const confirmDoneBtn = document.getElementById('checkout-confirm-done');
  if (confirmDoneBtn) {
    confirmDoneBtn.addEventListener('click', closeCheckoutModal);
  }

  // Checkout Form Submission
  if (checkoutForm) {
    checkoutForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const submitBtn = checkoutForm.querySelector('button[type="submit"]');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Generating Quotation Request...';
      }

      setTimeout(() => {
        const refId = 'VIT-QT-' + Math.floor(100000 + Math.random() * 900000);
        const formView = document.getElementById('checkout-form-view');
        const confirmView = document.getElementById('checkout-confirm-view');
        const refDisplay = document.getElementById('quote-ref-display');
        const buyerNameDisplay = document.getElementById('quote-buyer-name');

        const nameInput = checkoutForm.querySelector('input[name="full_name"]');
        if (buyerNameDisplay && nameInput) {
          buyerNameDisplay.textContent = nameInput.value || 'Partner';
        }
        if (refDisplay) {
          refDisplay.textContent = refId;
        }

        if (formView) formView.style.display = 'none';
        if (confirmView) confirmView.style.display = 'block';

        // Clear cart
        quoteCart = [];
        updateCartUI();

        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = 'Submit Formal Quote Request';
        }
      }, 1000);
    });
  }

  // Initial render
  updateCartUI();
}

// --- 24. Hero Video Alternation System ---
function initHeroVideoAlternation() {
  const videoEl = document.getElementById('hero-video');
  if (!videoEl) return;

  const rawVideos = videoEl.getAttribute('data-videos');
  const playlist = rawVideos ? rawVideos.split(',').map(s => s.trim()).filter(Boolean) : ['hero-video.mp4', 'hero-videoB.mp4'];
  if (playlist.length < 2) return;

  let currentIndex = 0;
  const switchBtn = document.getElementById('btn-video-switch');
  const videoLabel = document.getElementById('video-label');

  const updateLabel = () => {
    if (videoLabel) {
      videoLabel.textContent = `Video ${currentIndex + 1}/${playlist.length}`;
    }
  };

  const switchVideo = (nextIndex) => {
    currentIndex = typeof nextIndex === 'number' ? nextIndex : (currentIndex + 1) % playlist.length;
    const nextSrc = playlist[currentIndex];

    // Smooth transition
    videoEl.style.transition = 'opacity 0.4s ease';
    videoEl.style.opacity = '0.3';

    setTimeout(() => {
      const sourceEl = videoEl.querySelector('source');
      if (sourceEl) sourceEl.src = nextSrc;
      videoEl.src = nextSrc;
      videoEl.muted = true;
      videoEl.load();
      videoEl.play().catch(() => {
        // Fallback if autoplay is restricted or source error
      });
      videoEl.style.opacity = '1';
      updateLabel();
    }, 400);
  };

  // Switch on video ended
  videoEl.addEventListener('ended', () => {
    switchVideo();
  });

  // Manual switch button
  if (switchBtn) {
    switchBtn.addEventListener('click', () => {
      switchVideo();
    });
  }

  // Graceful error recovery: switch back to first video if secondary video fails to load
  videoEl.addEventListener('error', () => {
    if (currentIndex !== 0) {
      console.warn('Alternative video could not be loaded, falling back to primary video.');
      switchVideo(0);
    }
  });

  updateLabel();
}


// ==========================================================================
// SEMESTER II DYNAMIC EXTENSIONS & JQUERY INTEGRATIONS
// ==========================================================================
$(document).ready(function() {
  // 1. Theme toggle button handler for #themeToggleBtn
  var $themeBtn = $('#themeToggleBtn');
  var $themeIcon = $('#themeIcon');
  
  function updateThemeIcon() {
    var curTheme = $('html').attr('data-theme') || 'dark';
    if (curTheme === 'dark') {
      $themeIcon.removeClass('bi-sun-fill text-warning').addClass('bi-moon-stars');
    } else {
      $themeIcon.removeClass('bi-moon-stars').addClass('bi-sun-fill text-warning');
    }
  }
  updateThemeIcon();

  $themeBtn.on('click', function() {
    var current = $('html').attr('data-theme') === 'dark' ? 'light' : 'dark';
    $('html').attr('data-theme', current);
    localStorage.setItem('vitora-theme', current);
    updateThemeIcon();
  });

  // 2. Back to Top Button
  var $backToTop = $('#backToTopBtn');
  $(window).on('scroll', function() {
    if ($(this).scrollTop() > 350) {
      $backToTop.addClass('show');
    } else {
      $backToTop.removeClass('show');
    }
  });
  $backToTop.on('click', function(e) {
    e.preventDefault();
    $('html, body').animate({ scrollTop: 0 }, 500);
  });

  // 3. Dynamic Photo Gallery Category + Search Filter (jQuery)
  function applyGalleryFilters() {
    var activeFilter = $('.gallery-filter-btn.active').attr('data-filter') || 'all';
    var term = ($('#gallerySearchInput').val() || '').toLowerCase().trim();

    $('.gallery-item').each(function() {
      var $item = $(this);
      var cat = $item.attr('data-category');
      var title = $item.find('.card-title').text().toLowerCase();
      var desc = $item.find('.card-text').text().toLowerCase();
      var matchesCat = (activeFilter === 'all' || cat === activeFilter);
      var matchesSearch = (!term || title.indexOf(term) !== -1 || desc.indexOf(term) !== -1);

      if (matchesCat && matchesSearch) {
        $item.fadeIn(200);
      } else {
        $item.hide();
      }
    });
  }

  $('.gallery-filter-btn').on('click', function() {
    $('.gallery-filter-btn').removeClass('active');
    $(this).addClass('active');
    applyGalleryFilters();
  });

  $('#gallerySearchInput').on('keyup input', function() {
    applyGalleryFilters();
  });

  // 4. AJAX Contact Form Submission with jQuery Validation & reCAPTCHA v3
  $('#contactForm').on('submit', function(e) {
    e.preventDefault();
    var $form = $(this);
    var $btn = $form.find('button[type="submit"]');
    var $alertBox = $('#contactAjaxAlert');

    var name = $.trim($form.find('#name').val());
    var email = $.trim($form.find('#email').val());
    var subject = $.trim($form.find('#subject').val());
    var message = $.trim($form.find('#message').val());
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    function showContactAlert(type, title, text) {
      var icon = type === 'success' ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-danger';
      $alertBox.html(
        '<div class="alert alert-' + type + ' alert-dismissible fade show p-4 shadow-sm mb-4 border-start border-4 border-' + type + '" role="alert">' +
          '<div class="d-flex align-items-center gap-3">' +
            '<i class="bi ' + icon + ' fs-2"></i>' +
            '<div><h5 class="fw-bold mb-1">' + title + '</h5><p class="mb-0">' + $('<div>').text(text).html() + '</p></div>' +
          '</div>' +
          '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
        '</div>'
      );
    }

    if (!name || !email || !subject || !message) {
      showContactAlert('danger', 'Submission Review Needed', 'Please fill out all required fields marked with an asterisk (*).');
      return;
    }
    if (!emailRegex.test(email)) {
      showContactAlert('danger', 'Submission Review Needed', 'Please provide a valid corporate email address.');
      return;
    }

    var originalHtml = $btn.html();
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Sending Inquiry...');

    function sendAjax() {
      $.ajax({
        url: $form.attr('action') || 'contact.php',
        type: 'POST',
        dataType: 'json',
        data: $form.serialize() + '&ajax=1',
        success: function(res) {
          if (res && res.success) {
            showContactAlert('success', 'Inquiry Dispatched Successfully', res.message);
            $form.find('#subject, #message').val('');
          } else {
            showContactAlert('danger', 'Submission Review Needed', (res && res.message) ? res.message : 'Unable to process your inquiry.');
          }
        },
        error: function() {
          showContactAlert('danger', 'Network Error', 'Could not reach the server. Please try again.');
        },
        complete: function() {
          $btn.prop('disabled', false).html(originalHtml);
          if (typeof window.triggerRecaptcha === 'function') {
            window.triggerRecaptcha();
          }
        }
      });
    }

    if (typeof grecaptcha !== 'undefined' && typeof window.VITORA_RECAPTCHA_KEY === 'string' && window.VITORA_RECAPTCHA_KEY) {
      try {
        grecaptcha.ready(function() {
          grecaptcha.execute(window.VITORA_RECAPTCHA_KEY, { action: 'contact_submit' })
            .then(function(token) {
              $form.find('#recaptcha_token').val(token);
              sendAjax();
            })
            .catch(function() {
              sendAjax();
            });
        });
      } catch (err) {
        sendAjax();
      }
    } else {
      sendAjax();
    }
  });
});
