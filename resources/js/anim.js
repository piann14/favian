// Simple, dependency-free animations and smooth scrolling

// IntersectionObserver reveal animations
const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      const target = entry.target;
      // Animate the target
      target.classList.add('animate-in');

      // If container has data-stagger, reveal its [data-item] children with delay
      if (target.hasAttribute('data-stagger')) {
        const items = Array.from(target.querySelectorAll('[data-item]'));
        const base = parseInt(target.getAttribute('data-stagger-base') || '60', 10); // ms per item
        items.forEach((el, i) => {
          setTimeout(() => {
            el.classList.add('animate-in');
            el.classList.remove('opacity-0');
            el.classList.remove('translate-y-8');
          }, i * base);
        });
      }

      // Also animate typical hidden children and clear their hidden utility classes
      const hiddenKids = target.querySelectorAll('.opacity-0, .translate-y-8');
      hiddenKids.forEach((el) => {
        el.classList.add('animate-in');
        el.classList.remove('opacity-0');
        el.classList.remove('translate-y-8');
      });

      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.15 });

window.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-reveal]')?.forEach((el) => observer.observe(el));

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach((link) => {
    link.addEventListener('click', (e) => {
      const href = (link.getAttribute('href') || '').trim();
      if (href.length > 1) {
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // Mobile nav toggle
  const btn = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('[data-nav]');
  btn?.addEventListener('click', () => {
    const expanded = btn.getAttribute('aria-expanded') === 'true';
    btn.setAttribute('aria-expanded', (!expanded).toString());
    nav?.classList.toggle('hidden');
  });

  // Parallax: any element with [data-parallax] where value is speed (e.g., 0.1)
  const parallaxEls = Array.from(document.querySelectorAll('[data-parallax]'));
  let ticking = false;
  const onScroll = () => {
    if (!ticking) {
      window.requestAnimationFrame(() => {
        const y = window.scrollY || 0;
        parallaxEls.forEach((el) => {
          const s = parseFloat(el.getAttribute('data-parallax') || '0.1');
          el.style.transform = `translate3d(0, ${Math.round(y * s)}px, 0)`;
        });

        // Scroll progress bar
        const progress = document.getElementById('scroll-progress');
        if (progress) {
          const doc = document.documentElement;
          const max = (doc.scrollHeight - doc.clientHeight) || 1;
          const ratio = Math.min(1, Math.max(0, y / max));
          progress.style.transform = `scaleX(${ratio})`;
        }

        // Back to top visibility
        const backTop = document.getElementById('back-to-top');
        if (backTop) {
          if (y > 300) backTop.classList.remove('hidden');
          else backTop.classList.add('hidden');
        }
        ticking = false;
      });
      ticking = true;
    }
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Back to top click
  document.getElementById('back-to-top')?.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  // Project filters
  const container = document.querySelector('[data-projects]');
  if (container) {
    const cards = Array.from(container.querySelectorAll('[data-tags]'));
    const applyFilter = (key) => {
      cards.forEach((card) => {
        const tags = (card.getAttribute('data-tags') || '').split(',').map((t) => t.trim());
        const show = key === 'all' || tags.includes(key);
        card.style.display = show ? '' : 'none';
      });
    };
    document.querySelectorAll('[data-filter]')?.forEach((btn) => {
      btn.addEventListener('click', () => {
        const key = btn.getAttribute('data-filter') || 'all';
        applyFilter(key);
        // active state
        document.querySelectorAll('[data-filter]')?.forEach((b) => b.classList.remove('ring-white/30', 'bg-white/10'));
        btn.classList.add('ring-white/30', 'bg-white/10');
      });
    });
    // default
    applyFilter('all');
  }

  // Auto-hide toast
  const toast = document.querySelector('[data-toast]');
  if (toast) {
    setTimeout(() => {
      toast.classList.add('transition', 'opacity-0');
      setTimeout(() => toast.remove(), 400);
    }, 3500);
  }
});
