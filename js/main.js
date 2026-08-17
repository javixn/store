// Selección de elementos del DOM
const navWrapper = id('navWrapper');

function id(name) {
  return document.getElementById(name);
}

// Animación de la barra de navegación al hacer scroll
window.addEventListener('scroll', () => {
  if (window.scrollY > 40) {
    navWrapper.classList.add('scrolled');
  } else {
    navWrapper.classList.remove('scrolled');
  }
});

// Desplazamiento horizontal de carruseles
function scrollCarousel(containerId, amount) {
  const container = id(containerId);
  if (!container) return;

  container.scrollBy({ left: amount, behavior: 'smooth' });

  // Actualización de la barra de progreso
  setTimeout(() => {
    if (containerId === 'carousel1') {
      const progressBar = id('progress1');
      if (!progressBar) return;

      const maxScroll = container.scrollWidth - container.clientWidth;
      const scrollPercentage = maxScroll > 0 ? (container.scrollLeft / maxScroll) * 75 : 0;

      progressBar.style.left = `${scrollPercentage}%`;
    }
  }, 200);
}
