/* ============================================================
   Abdul Wasay — Portfolio interactions
   Vanilla JS · no dependencies
   ============================================================ */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer  = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  /* ---------------- Navbar state + scroll progress ---------------- */
  var navbar   = document.getElementById('navbar');
  var progress = document.getElementById('scrollProgress');
  var toTop    = document.getElementById('toTop');

  function onScroll() {
    var y = window.scrollY || window.pageYOffset;
    var h = document.documentElement.scrollHeight - window.innerHeight;
    var pct = h > 0 ? (y / h) * 100 : 0;

    if (progress) progress.style.width = pct + '%';
    if (navbar) navbar.classList.toggle('scrolled', y > 20);
    if (toTop) toTop.classList.toggle('show', y > 600);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------------- Mobile menu ---------------- */
  var burger = document.getElementById('burger');
  var navLinks = document.getElementById('navLinks');

  if (burger && navLinks) {
    burger.addEventListener('click', function () {
      var open = navLinks.classList.toggle('open');
      burger.classList.toggle('open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open && window.innerWidth <= 760 ? 'hidden' : '';
    });

    navLinks.addEventListener('click', function (e) {
      if (e.target.tagName === 'A') {
        navLinks.classList.remove('open');
        burger.classList.remove('open');
        burger.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth > 760) {
        navLinks.classList.remove('open');
        burger.classList.remove('open');
        document.body.style.overflow = '';
      }
    });
  }

  /* ---------------- Active nav link on scroll ---------------- */
  var sections = Array.prototype.slice.call(document.querySelectorAll('section[id]'));
  var linkMap = {};
  Array.prototype.forEach.call(document.querySelectorAll('.nav-links a'), function (a) {
    linkMap[a.getAttribute('href')] = a;
  });

  function setActive(id) {
    Object.keys(linkMap).forEach(function (href) {
      linkMap[href].classList.toggle('active', href === '#' + id);
    });
  }

  if ('IntersectionObserver' in window && sections.length) {
    var navObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) setActive(entry.target.id);
      });
    }, { rootMargin: '-45% 0px -50% 0px', threshold: 0 });

    sections.forEach(function (s) { navObserver.observe(s); });
  }

  /* ---------------- Reveal on scroll ---------------- */
  var revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !reduceMotion) {
    var revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });

    revealEls.forEach(function (el) { revealObserver.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('in'); });
  }

  /* ---------------- Typing effect (hero roles) ---------------- */
  var typed = document.getElementById('typed');
  if (typed) {
    var roles = [];
    try { roles = JSON.parse(typed.getAttribute('data-roles') || '[]'); } catch (err) { roles = []; }
    if (!roles.length) roles = ['Full Stack Web Developer'];

    if (reduceMotion) {
      typed.textContent = roles[0];
    } else {
      var roleIndex = 0, charIndex = 0, deleting = false;

      var tick = function () {
        var word = roles[roleIndex];
        charIndex += deleting ? -1 : 1;
        typed.textContent = word.substring(0, charIndex);

        var delay = deleting ? 42 : 78;

        if (!deleting && charIndex === word.length) {
          deleting = true;
          delay = 1700;
        } else if (deleting && charIndex === 0) {
          deleting = false;
          roleIndex = (roleIndex + 1) % roles.length;
          delay = 380;
        }
        setTimeout(tick, delay);
      };
      setTimeout(tick, 700);
    }
  }

  /* ---------------- Spotlight hover on glass cards ---------------- */
  Array.prototype.forEach.call(document.querySelectorAll('[data-spotlight]'), function (card) {
    card.addEventListener('mousemove', function (e) {
      var r = card.getBoundingClientRect();
      card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
      card.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
  });

  /* ---------------- Magnetic buttons ---------------- */
  if (finePointer && !reduceMotion) {
    Array.prototype.forEach.call(document.querySelectorAll('.magnet'), function (el) {
      el.addEventListener('mousemove', function (e) {
        var r = el.getBoundingClientRect();
        var dx = (e.clientX - r.left - r.width / 2) * 0.18;
        var dy = (e.clientY - r.top - r.height / 2) * 0.28;
        el.style.transform = 'translate(' + dx + 'px,' + dy + 'px)';
      });
      el.addEventListener('mouseleave', function () {
        el.style.transform = '';
      });
    });
  }

  /* ---------------- Contact form: counter + client validation ---------------- */
  var form = document.getElementById('contactForm');
  var message = document.getElementById('message');
  var counter = document.getElementById('charCount');

  if (message && counter) {
    var updateCount = function () { counter.textContent = message.value.length; };
    updateCount();
    message.addEventListener('input', updateCount);
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      var fields = [
        { el: form.querySelector('#name'), min: 2, msg: 'Please enter your name.' },
        { el: form.querySelector('#email'), email: true, msg: 'Please enter a valid email address.' },
        { el: form.querySelector('#subject'), min: 3, msg: 'Please add a subject.' },
        { el: form.querySelector('#message'), min: 10, msg: 'Please write at least 10 characters.' }
      ];
      var firstBad = null;

      fields.forEach(function (f) {
        if (!f.el) return;
        var val = f.el.value.trim();
        var bad = f.email
          ? !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val)
          : val.length < f.min;

        f.el.classList.toggle('invalid', bad);
        if (bad && !firstBad) firstBad = f.el;
      });

      if (firstBad) {
        e.preventDefault();
        firstBad.focus();
        firstBad.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
      }

      var btn = form.querySelector('button[type="submit"]');
      if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Sending...';
      }
    });
  }

  /* ---------------- Smooth anchor offset fallback ---------------- */
  Array.prototype.forEach.call(document.querySelectorAll('a[href^="#"]'), function (link) {
    link.addEventListener('click', function (e) {
      var id = link.getAttribute('href');
      if (!id || id === '#' || id.length < 2) return;
      var target = document.querySelector(id);
      if (!target) return;

      e.preventDefault();
      var top = target.getBoundingClientRect().top + window.scrollY - 76;
      window.scrollTo({ top: top, behavior: reduceMotion ? 'auto' : 'smooth' });
      history.replaceState(null, '', id);
    });
  });
})();
