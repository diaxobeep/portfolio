/**
 * Portfolio Lobry Axel - JavaScript principal
 */

(function() {
  'use strict';

  const navLinks = document.querySelectorAll('.nav nav a');
  const navToggle = document.querySelector('.nav__toggle');
  const navMenu = document.querySelector('.nav nav');
  const parallaxItems = document.querySelectorAll('[data-parallax]');
  const contactForm = document.getElementById('portfolio-contact-form');

  // Navigation active au scroll
  const setActiveLink = () => {
    const fromTop = window.scrollY + 140;
    navLinks.forEach((link) => {
      const href = link.getAttribute('href');
      if (!href || href.indexOf('#') === -1) return;

      const hash = href.slice(href.indexOf('#'));
      if (!hash || hash === '#') return;

      let section = null;
      try {
        section = document.querySelector(hash);
      } catch (error) {
        section = null;
      }
      if (!section) return;
      
      const top = section.offsetTop;
      const height = section.offsetHeight;
      const active = fromTop >= top && fromTop < top + height;
      link.classList.toggle('active', active);
    });
  };

  // Menu mobile
  const toggleMenu = () => {
    if (navMenu) {
      navMenu.classList.toggle('open');
    }
  };

  const closeMenu = () => {
    if (navMenu) {
      navMenu.classList.remove('open');
    }
  };

  // Effet parallax
  const parallax = (event) => {
    if (!parallaxItems.length) return;
    
    const { clientX, clientY } = event;
    const centerX = window.innerWidth / 2;
    const centerY = window.innerHeight / 2;
    
    parallaxItems.forEach((item) => {
      const speed = Number(item.dataset.parallax) || 10;
      const x = ((clientX - centerX) / centerX) * speed;
      const y = ((clientY - centerY) / centerY) * speed;
      item.style.transform = `translate(${x}px, ${y}px)`;
    });
  };

  // Animation au scroll
  const revealOnScroll = () => {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('reveal');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.2 }
    );

    document.querySelectorAll('.section').forEach((section) => {
      section.classList.add('will-reveal');
      observer.observe(section);
    });
  };

  // Formulaire de contact (AJAX)
  const handleContactForm = (event) => {
    if (!contactForm) return;
    
    event.preventDefault();
    
    const formData = new FormData(contactForm);
    const feedback = contactForm.querySelector('.form__feedback');
    
    // Désactiver le bouton
    const submitBtn = contactForm.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'Envoi...';
    
    // Envoyer via AJAX
    const ajaxUrl = (typeof portfolioAjax !== 'undefined' && portfolioAjax.ajaxurl) 
      ? portfolioAjax.ajaxurl 
      : (typeof ajaxurl !== 'undefined' ? ajaxurl : '/wp-admin/admin-ajax.php');
    fetch(ajaxUrl, {
      method: 'POST',
      body: formData,
    })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          feedback.textContent = data.data.message || 'Message envoyé avec succès !';
          feedback.style.color = 'var(--success)';
          contactForm.reset();
        } else {
          feedback.textContent = data.data.message || 'Erreur lors de l\'envoi';
          feedback.style.color = '#ff6b6b';
        }
      })
      .catch(error => {
        feedback.textContent = 'Erreur de connexion';
        feedback.style.color = '#ff6b6b';
        console.error('Erreur:', error);
      })
      .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
      });
  };

  // Initialisation
  if (navToggle) {
    navToggle.addEventListener('click', toggleMenu);
  }
  
  navLinks.forEach((link) => {
    link.addEventListener('click', closeMenu);
  });
  
  window.addEventListener('scroll', setActiveLink);
  window.addEventListener('mousemove', parallax);
  
  if (contactForm) {
    contactForm.addEventListener('submit', handleContactForm);
  }
  
  revealOnScroll();
  setActiveLink();
})();


