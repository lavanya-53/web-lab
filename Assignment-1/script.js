$(function () {
  $('.menu-toggle').on('click', function () {
    const expanded = $(this).attr('aria-expanded') === 'true';
    $(this).attr('aria-expanded', String(!expanded));
    $('.site-header').toggleClass('menu-open');
  });
  if (window.matchMedia('(prefers-reduced-motion: no-preference)').matches) {
    $('.hero-card').css({ opacity: 0, transform: 'translateY(12px)' }).animate({ opacity: 1 }, 450).css('transform', 'none');
  }
});
