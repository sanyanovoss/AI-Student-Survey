document.addEventListener('DOMContentLoaded', () => {
  const cards = document.querySelectorAll('.feature, .response-card');
  const observer = new IntersectionObserver(entries => entries.forEach(entry => {
    if (entry.isIntersecting) { entry.target.classList.add('visible'); observer.unobserve(entry.target); }
  }), {threshold: .12});
  cards.forEach(card => observer.observe(card));
});
