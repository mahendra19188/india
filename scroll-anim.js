// Scroll Animation - Fade in elements on scroll
(function () {
  "use strict";

  // Intersection Observer for scroll animations
  const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -50px 0px",
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("fade-in-visible");
        // Optional: stop observing after animation
        // observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  // Observe all elements with fade-in class
  document.addEventListener("DOMContentLoaded", () => {
    const fadeElements = document.querySelectorAll(
      ".fade-in, .scroll-fade, .animate-on-scroll"
    );
    fadeElements.forEach((el) => observer.observe(el));
  });
})();
