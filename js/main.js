// ========================================
// MENÚ HAMBURGUESA (MÓVIL)
// ========================================
const btnMenu = document.querySelector("#btnmenu");
const menu = document.querySelector(".menu");
const menuOverlay = document.querySelector("#menuOverlay");

// Solo continúa si ambos elementos existen en la página
if (btnMenu && menu) {
  // Alterna apertura/cierre del menú
  function toggleMenu() {
    const abierto = menu.classList.toggle("abierto");
    btnMenu.classList.toggle("activo");
    menuOverlay.classList.toggle("visible");
    btnMenu.setAttribute("aria-expanded", String(abierto));
    btnMenu.setAttribute("aria-label", abierto ? "Cerrar menú" : "Abrir menú");
  }

  btnMenu.addEventListener("click", toggleMenu);

  // Cierra al hacer clic en el overlay
  menuOverlay.addEventListener("click", () => {
    menu.classList.remove("abierto");
    btnMenu.classList.remove("activo");
    menuOverlay.classList.remove("visible");
    btnMenu.setAttribute("aria-expanded", "false");
    btnMenu.setAttribute("aria-label", "Abrir menú");
  });

  // Cierra al hacer clic en cualquier enlace
  document.querySelectorAll(".menu a").forEach(enlace => {
    enlace.addEventListener("click", () => {
      menu.classList.remove("abierto");
      btnMenu.classList.remove("activo");
      menuOverlay.classList.remove("visible");
      btnMenu.setAttribute("aria-expanded", "false");
      btnMenu.setAttribute("aria-label", "Abrir menú");
    });
  });
}

// ========================================
// HEADER SCROLLED STATE
// ========================================
const header = document.querySelector(".header");

if (header) {
  window.addEventListener("scroll", () => {
    if (window.scrollY > 20) {
      header.classList.add("scrolled");
    } else {
      header.classList.remove("scrolled");
    }
  });
}

// ========================================
// ANIMACIÓN DE REVELADO AL SCROLL
// ========================================
const observerOptions = {
  threshold: 0.15,
  rootMargin: "0px 0px -50px 0px"
};

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add("visible");
      observer.unobserve(entry.target);
    }
  });
}, observerOptions);

document.querySelectorAll(".reveal").forEach(el => {
  observer.observe(el);
});

// ========================================
// ACORDIÓN (PREGUNTAS FRECUENTES)
// ========================================
const titulos = document.querySelectorAll(".accordion .titulo");

titulos.forEach(titulo => {
  titulo.addEventListener("click", () => {
    const item = titulo.closest(".item");
    if (!item) return;

    document.querySelectorAll(".accordion .item").forEach(otro => {
      if (otro !== item) otro.classList.remove("activo");
    });

    item.classList.toggle("activo");
  });
});

// ========================================
// TARJETAS DE SERVICIOS (DINÁMICAS)
// ========================================
const servicios = [
  { titulo: "Reciclaje de plástico", descripcion: "Recolección y procesamiento de residuos plásticos para darles una segunda vida.", precio: "₡30.000", img: "img/imag1.png", tag: "Más solicitado" },
  { titulo: "Reciclaje de papel", descripcion: "Recuperamos papel y cartón para reducir la tala de árboles.", precio: "₡10.000", img: "img/imag4.png", tag: "Eco" },
  { titulo: "Limpieza de playas", descripcion: "Jornadas de limpieza costera para proteger los ecosistemas marinos.", precio: "₡10.000", img: "img/imag5.png", tag: "Comunidad" },
  { titulo: "Reforestación", descripcion: "Siembra de árboles nativos para restaurar áreas verdes dañadas.", precio: "₡55.000", img: "img/imag6.png", tag: "Naturaleza" },
  { titulo: "Talleres educativos", descripcion: "Capacitación sobre separación de residuos y economía circular.", precio: "₡25.000", img: "img/imag3.png", tag: "Educación" },
  { titulo: "Banco de alimentos", descripcion: "Rescate y distribución de alimentos en buen estado.", precio: "₡4.000", img: "img/imag7.png", tag: "Solidario" },
];

const contenedor = document.querySelector("#cards");

function pintarCards(lista) {
  if (!contenedor) return;
  contenedor.innerHTML = "";

  lista.forEach(s => {
    const art = document.createElement("article");
    art.classList.add("tarjeta");
    art.classList.add("reveal");

    art.innerHTML = `
      <div class="tarjeta-img">
        ${s.tag ? `<span class="tarjeta-tag">${s.tag}</span>` : ''}
        <img src="${s.img}" alt="${s.titulo}">
      </div>
      <div class="tarjeta-contenido">
        <h3>${s.titulo}</h3>
        <p>${s.descripcion}</p>
      </div>
      <div class="tarjeta-footer">
        <span class="tarjeta-precio">${s.precio}</span>
      </div>
    `;
    contenedor.appendChild(art);
  });
}

if (contenedor) pintarCards(servicios);

// ========================================
// VALIDACIÓN DEL FORMULARIO DE CONTACTO
// ========================================
const form = document.querySelector(".formulario");

if (form) {
  form.addEventListener("submit", (e) => {
    const nombre = form.nombre.value.trim();
    const correo = form.correo.value.trim();
    const telefono = form.telefono.value.trim();
    const tipo = form.tipo.value.trim();
    const motivo = form.motivo.value.trim();
    let errores = [];

    if (nombre === "") errores.push("El nombre es obligatorio");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) errores.push("El correo no es valido");
    if (!/^\d{8}$/.test(telefono)) errores.push("El telefono debe tener 8 digitos");
    if (tipo === "") errores.push("Selecciona un tipo de ayuda");
    if (motivo.length < 20) errores.push("El mensaje debe tener al menos 20 caracteres");

    if (errores.length > 0) {
      e.preventDefault();
      document.querySelector("#mensajes").textContent = errores.join(" ");
    }
  });
}

// ========================================
// CARRUSEL GRANDE (CONTROLES, DOTS, AUTOPLAY)
// ========================================
let slideIndex = 0;
const slides = document.querySelectorAll(".slide");
const btnPrev = document.querySelector("#btnPrev");
const btnNext = document.querySelector("#btnNext");
const dotsContainer = document.querySelector("#carruselDots");
let autoplayInterval;

function createDots() {
  if (!dotsContainer || !slides.length) return;
  dotsContainer.innerHTML = "";
  slides.forEach((_, i) => {
    const dot = document.createElement("button");
    dot.className = `dot${i === 0 ? " activo" : ""}`;
    dot.setAttribute("aria-label", `Ir a diapositiva ${i + 1}`);
    dot.addEventListener("click", () => goToSlide(i));
    dotsContainer.appendChild(dot);
  });
}

function updateDots() {
  if (!dotsContainer) return;
  document.querySelectorAll(".dot").forEach((dot, i) => {
    dot.classList.toggle("activo", i === slideIndex);
  });
}

function goToSlide(index) {
  slides[slideIndex].classList.remove("activo");
  slideIndex = (index + slides.length) % slides.length;
  slides[slideIndex].classList.add("activo");
  updateDots();
  resetAutoplay();
}

function nextSlide() {
  goToSlide(slideIndex + 1);
}

function prevSlide() {
  goToSlide(slideIndex - 1);
}

function startAutoplay() {
  autoplayInterval = setInterval(nextSlide, 4000);
}

function resetAutoplay() {
  clearInterval(autoplayInterval);
  startAutoplay();
}

if (slides.length) {
  createDots();
  startAutoplay();

  if (btnNext) btnNext.addEventListener("click", nextSlide);
  if (btnPrev) btnPrev.addEventListener("click", prevSlide);

  // Pausar autoplay al pasar el mouse sobre el carrusel
  const carruselWrapper = document.querySelector(".carrusel-wrapper");
  if (carruselWrapper) {
    carruselWrapper.addEventListener("mouseenter", () => clearInterval(autoplayInterval));
    carruselWrapper.addEventListener("mouseleave", startAutoplay);
  }
}