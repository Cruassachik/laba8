// Мобильная навигация
const menuButton = document.querySelector('.menu-toggle');
const navigation = document.querySelector('.main-nav');

if (menuButton && navigation) {
  menuButton.addEventListener('click', () => {
    const opened = navigation.classList.toggle('open');
    menuButton.setAttribute('aria-expanded', String(opened));
    menuButton.innerHTML = opened
      ? '<i class="fa-solid fa-xmark"></i>'
      : '<i class="fa-solid fa-bars"></i>';
  });

  navigation.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      navigation.classList.remove('open');
      menuButton.setAttribute('aria-expanded', 'false');
      menuButton.innerHTML = '<i class="fa-solid fa-bars"></i>';
    });
  });
}

// Слайдер возможностей — работает на компьютере и телефоне
const track = document.getElementById('featureTrack');
if (track) {
  const cards = Array.from(track.querySelectorAll('.feature-card'));
  const previousButton = document.getElementById('prevSlide');
  const nextButton = document.getElementById('nextSlide');
  const current = document.getElementById('slideCurrent');
  const progress = document.getElementById('sliderProgress');
  let active = 0;

  function showSlide(index) {
    if (!cards.length) return;
    active = (index + cards.length) % cards.length;
    track.style.transform = `translateX(-${active * 100}%)`;
    if (current) current.textContent = String(active + 1).padStart(2, '0');
    if (progress) progress.style.width = `${((active + 1) / cards.length) * 100}%`;
    cards.forEach((card, i) => card.setAttribute('aria-hidden', String(i !== active)));
  }

  previousButton?.addEventListener('click', () => showSlide(active - 1));
  nextButton?.addEventListener('click', () => showSlide(active + 1));

  // Свайп на телефоне
  let touchStartX = 0;
  track.addEventListener('touchstart', event => {
    touchStartX = event.changedTouches[0].clientX;
  }, { passive: true });
  track.addEventListener('touchend', event => {
    const delta = event.changedTouches[0].clientX - touchStartX;
    if (Math.abs(delta) > 45) showSlide(active + (delta < 0 ? 1 : -1));
  }, { passive: true });

  showSlide(0);
}
