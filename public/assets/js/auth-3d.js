/*
 * Log-in / sign-up 3D side scene: the whole world tilts gently towards the pointer.
 * Everything else is CSS (assets/css/auth-3d.css). Skipped for touch screens and reduced motion.
 */
(function () {
  'use strict';
  var scene = document.querySelector('[data-a3]');
  var world = scene && scene.querySelector('[data-a3-world]');
  if (!world || window.matchMedia('(prefers-reduced-motion: reduce)').matches || !window.matchMedia('(hover: hover)').matches) return;

  var panel = scene.closest('.auth-visual') || scene;
  var tx = 0, ty = 0, cx = 0, cy = 0, raf = 0;

  function frame() {
    cx += (tx - cx) * 0.08; cy += (ty - cy) * 0.08;
    world.style.transform = 'rotateY(' + (cx * 8).toFixed(2) + 'deg) rotateX(' + (-cy * 6).toFixed(2) + 'deg)';
    raf = (Math.abs(tx - cx) > 0.001 || Math.abs(ty - cy) > 0.001) ? requestAnimationFrame(frame) : 0;
  }
  function kick() { if (!raf) raf = requestAnimationFrame(frame); }

  // Listen on the whole window so the scene reacts while the visitor uses the form too
  window.addEventListener('pointermove', function (e) {
    var r = panel.getBoundingClientRect();
    if (!r.width) return;   // panel hidden (small screens)
    tx = Math.max(-1, Math.min(1, (e.clientX - (r.left + r.width / 2)) / r.width));
    ty = Math.max(-1, Math.min(1, (e.clientY - (r.top + r.height / 2)) / r.height));
    kick();
  }, { passive: true });
  document.addEventListener('pointerleave', function () { tx = ty = 0; kick(); });
})();
