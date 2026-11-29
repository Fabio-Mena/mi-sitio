// ========================================
// MENÚ HAMBURGUESA (MÓVIL)
// ========================================

// Selecciona del DOM el botón hamburguesa, el menú de navegación y el overlay oscuro.
// Si alguno no existe (por ejemplo en una página sin menú), el código se salta este bloque.
const btnMenu = document.querySelector("#btnmenu");
const menu = document.querySelector(".menu");
const menuOverlay = document.querySelector("#menuOverlay");

// Solo continúa si el botón y el menú existen en la página actual (evita errores JS en páginas sin menú).
if (btnMenu && menu) {
  // Función que alterna entre abrir y cerrar el menú móvil.
  function toggleMenu() {
    // toggle("abierto") agrega la clase si no la tiene, o la quita si ya la tiene.
    const abierto = menu.classList.toggle("abierto");

    // Activa o desactiva la animación del botón (transforma las 3 líneas en una X).
    btnMenu.classList.toggle("activo");

    // Muestra u oculta el overlay oscuro solo si existe en el DOM.
    if (menuOverlay) {
      menuOverlay.classList.toggle("visible");
    }

    // Actualiza el atributo aria-expanded para lectores de pantalla.
    btnMenu.setAttribute("aria-expanded", String(abierto));
    btnMenu.setAttribute("aria-label", abierto ? "Cerrar menú" : "Abrir menú");
  }

  // Al hacer clic en el botón hamburguesa, se ejecuta toggleMenu().
  btnMenu.addEventListener("click", toggleMenu);

  // Al hacer clic en el overlay oscuro, se cierra el menú y se resetea el botón.
  if (menuOverlay) {
    menuOverlay.addEventListener("click", () => {
      menu.classList.remove("abierto");
      btnMenu.classList.remove("activo");
      menuOverlay.classList.remove("visible");
      btnMenu.setAttribute("aria-expanded", "false");
      btnMenu.setAttribute("aria-label", "Abrir menú");
    });
  }

  // Al hacer clic en cualquier enlace del menú, se cierra automáticamente.
  document.querySelectorAll(".menu a").forEach(enlace => {
    enlace.addEventListener("click", () => {
      menu.classList.remove("abierto");
      btnMenu.classList.remove("activo");
      if (menuOverlay) {
        menuOverlay.classList.remove("visible");
      }
      btnMenu.setAttribute("aria-expanded", "false");
      btnMenu.setAttribute("aria-label", "Abrir menú");
    });
  });
}

// ========================================
// HEADER SCROLLED STATE
// ========================================

// Selecciona el encabezado fijo (sticky header).
const header = document.querySelector(".header");

if (header) {
  // Escucha el evento de scroll de la ventana.
  window.addEventListener("scroll", () => {
    // Si el usuario hizo scroll más de 20px hacia abajo, agrega la clase "scrolled".
    if (window.scrollY > 20) {
      header.classList.add("scrolled");
    } else {
      // Si vuelve arriba, quita la clase "scrolled".
      header.classList.remove("scrolled");
    }
  });
}

// ========================================
// ANIMACIÓN DE REVELADO AL SCROLL
// ========================================

// Configuración del IntersectionObserver:
// threshold: 0.15 → se activa cuando el 15% del elemento es visible.
// rootMargin: "-50px" → se activa 50px antes de llegar al borde inferior de la pantalla.
const observerOptions = {
  threshold: 0.15,
  rootMargin: "0px 0px -50px 0px"
};

// Crea el observador que detecta cuándo un elemento entra en la zona visible.
const observer = new IntersectionObserver((entries) => {
  // entries es una lista de elementos observados que cambiaron de visibilidad.
  entries.forEach(entry => {
    // isIntersecting es true cuando el elemento está dentro del viewport.
    if (entry.isIntersecting) {
      // Agrega la clase "visible" para activar la animación de entrada (fadeUp).
      entry.target.classList.add("visible");

      // Deja de observar este elemento para no volver a activar la animación.
      observer.unobserve(entry.target);
    }
  });
}, observerOptions);

// Selecciona todos los elementos con la clase "reveal" y los agrega al observador.
document.querySelectorAll(".reveal").forEach(el => {
  observer.observe(el);
});

// ========================================
// ACORDIÓN (PREGUNTAS FRECUENTES)
// ========================================

// Selecciona todos los botones de título dentro del acordeón (clase .titulo dentro de .accordion).
const titulos = document.querySelectorAll(".accordion .titulo");

// Recorre cada título y le asigna un evento de clic.
titulos.forEach(titulo => {
  titulo.addEventListener("click", () => {
    // Encuentra el elemento padre más cercano con la clase .item (la tarjeta de la pregunta).
    const item = titulo.closest(".item");
    if (!item) return; // Si no tiene padre .item, sale sin hacer nada.

    // Cierra todos los demás ítems del acordeón excepto el que se hizo clic (solo uno abierto a la vez).
    document.querySelectorAll(".accordion .item").forEach(otro => {
      if (otro !== item) otro.classList.remove("activo");
    });

    // Abre o cierra el ítem clickeado alternando la clase "activo".
    item.classList.toggle("activo");
  });
});

// ========================================
// TARJETAS DE SERVICIOS (DINÁMICAS)
// ========================================

// Array con formas de ayudar que se muestran en servicios.php.
// Cada objeto contiene: título, descripción, acción sugerida, imagen y etiqueta.
const servicios = [
  { titulo: "Reciclaje de plástico", descripcion: "Entrega envases limpios y secos para que puedan clasificarse y aprovecharse de nuevo.", accion: "Dona plástico limpio", img: "img/imag1.png", tag: "Materiales" },
  { titulo: "Reciclaje de papel", descripcion: "Separa papel y cartón limpios para evitar que terminen mezclados con la basura.", accion: "Separa papel y cartón", img: "img/imag4.png", tag: "Materiales" },
  { titulo: "Limpieza de playas", descripcion: "Participa en jornadas comunitarias para retirar residuos de las zonas costeras.", accion: "Únete a una jornada", img: "img/imag5.png", tag: "Voluntariado" },
  { titulo: "Reforestación", descripcion: "Colabora en actividades de siembra y cuidado de árboles nativos.", accion: "Apoya la reforestación", img: "img/imag6.png", tag: "Voluntariado" },
  { titulo: "Educación ambiental", descripcion: "Comparte prácticas de separación de residuos y consumo responsable.", accion: "Colabora en talleres", img: "img/imag3.png", tag: "Educación" },
  { titulo: "Recolección comunitaria", descripcion: "Ayuda a recoger residuos reciclables en espacios compartidos de la comunidad.", accion: "Participa como voluntario", img: "img/imag2.png", tag: "Comunidad" },
];

// Selecciona el contenedor donde se inyectarán las tarjetas (solo existe en servicios.php).
const contenedor = document.querySelector("#cards");

// Función que pinta las tarjetas en el contenedor a partir de una lista de servicios.
function pintarCards(lista) {
  // Si el contenedor no existe (página sin #cards), sale sin hacer nada.
  if (!contenedor) return;

  // Limpia el contenido actual del contenedor antes de dibujar nuevas tarjetas.
  contenedor.innerHTML = "";

  // Recorre cada servicio de la lista.
  lista.forEach(s => {
    // Crea un elemento <article> para representar una tarjeta de servicio.
    const art = document.createElement("article");
    art.classList.add("tarjeta");   // Clase de estilo CSS de tarjeta.
    art.classList.add("reveal");    // Clase para animación al hacer scroll.

    // Inserta el HTML interno de la tarjeta usando una plantilla de texto.
    art.innerHTML = `
      <div class="tarjeta-img">
        ${s.tag ? `<span class="tarjeta-tag">${s.tag}</span>` : ''}  <!-- Etiqueta opcional (ej: "Más solicitado") -->
        <img src="${s.img}" alt="${s.titulo}">                       <!-- Imagen del servicio -->
      </div>
      <div class="tarjeta-contenido">
        <h3>${s.titulo}</h3>                                         <!-- Título del servicio -->
        <p>${s.descripcion}</p>                                      <!-- Descripción corta -->
      </div>
      <div class="tarjeta-footer">
        <span class="tarjeta-accion">${s.accion}</span>
      </div>
    `;

    // Agrega la tarjeta terminada al contenedor del DOM.
    contenedor.appendChild(art);
  });
}

// Ejecuta la función solo si el contenedor existe (evita errores en páginas sin #cards).
if (contenedor) pintarCards(servicios);

// ========================================
// VALIDACIÓN DEL FORMULARIO DE CONTACTO
// ========================================

// Selecciona el formulario con clase .formulario (solo existe en contacto.php).
const form = document.querySelector(".formulario");

if (form) {
  // Al intentar enviar el formulario, valida los campos antes de permitir el envío.
  form.addEventListener("submit", (e) => {
    // Obtiene y limpia (elimina espacios al inicio y final) los valores de cada campo.
    const nombre = form.nombre.value.trim();
    const correo = form.correo.value.trim();
    const telefono = form.telefono.value.trim();
    const tipo = form.tipo.value.trim();
    const motivo = form.motivo.value.trim();

    // Array para acumular mensajes de error si algún campo no es válido.
    let errores = [];

    // Validación: nombre no puede estar vacío.
    if (nombre === "") errores.push("El nombre es obligatorio");

    // Validación: correo debe tener formato de email (algo@algo.algo).
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) errores.push("El correo no es valido");

    // Validación: teléfono debe tener exactamente 8 dígitos numéricos.
    if (!/^\d{8}$/.test(telefono)) errores.push("El telefono debe tener 8 digitos");

    // Validación: debe seleccionarse una opción del menú desplegable.
    if (tipo === "") errores.push("Selecciona un tipo de ayuda");

    // Validación: el mensaje debe tener al menos 20 caracteres.
    if (motivo.length < 20) errores.push("El mensaje debe tener al menos 20 caracteres");

    // Si hay al menos un error, impide el envío y muestra los mensajes.
    if (errores.length > 0) {
      e.preventDefault();                                               // Cancela el envío del formulario.
      document.querySelector("#mensajes").textContent = errores.join(" "); // Muestra los errores separados por espacio.
    }
    // Si no hay errores, el formulario se envía normalmente a gracias.php.
  });
}

// ========================================
// CARRUSEL GRANDE (CONTROLES, DOTS, AUTOPLAY)
// ========================================

// Índice de la diapositiva actual (empieza en 0).
let slideIndex = 0;

// Selecciona todas las diapositivas del carrusel.
const slides = document.querySelectorAll(".slide");

// Selecciona los botones de navegación anterior y siguiente.
const btnPrev = document.querySelector("#btnPrev");
const btnNext = document.querySelector("#btnNext");

// Selecciona el contenedor donde se crearán los dots (paginación circular).
const dotsContainer = document.querySelector("#carruselDots");

// Variable para guardar el ID del intervalo de autoplay.
let autoplayInterval;

// Crea los dots de paginación (un botón por cada diapositiva).
function createDots() {
  // Si no hay contenedor de dots ni diapositivas, sale sin hacer nada.
  if (!dotsContainer || !slides.length) return;

  // Limpia cualquier contenido previo del contenedor de dots.
  dotsContainer.innerHTML = "";

  // Recorre todas las diapositivas y crea un botón dot para cada una.
  slides.forEach((_, i) => {
    const dot = document.createElement("button");

    // El primer dot (i === 0) empieza con la clase "activo" porque la primera diapositiva se muestra al inicio.
    dot.className = `dot${i === 0 ? " activo" : ""}`;

    // Etiqueta de accesibilidad para lectores de pantalla.
    dot.setAttribute("aria-label", `Ir a diapositiva ${i + 1}`);

    // Al hacer clic en un dot, va directamente a esa diapositiva.
    dot.addEventListener("click", () => goToSlide(i));

    // Agrega el botón dot al contenedor.
    dotsContainer.appendChild(dot);
  });
}

// Actualiza qué dot está activo según el índice actual de la diapositiva.
function updateDots() {
  if (!dotsContainer) return;

  // Recorre todos los dots y activa/desactiva la clase "activo" según coincidan con slideIndex.
  document.querySelectorAll(".dot").forEach((dot, i) => {
    dot.classList.toggle("activo", i === slideIndex);
  });
}

// Cambia a la diapositiva con el índice dado (soporta números negativos y mayor al total con módulo).
function goToSlide(index) {
  // Quita la clase "activo" de la diapositiva actual.
  slides[slideIndex].classList.remove("activo");

  // Calcula el nuevo índice con bucle infinito (si pasa de la última vuelve a la primera y viceversa).
  slideIndex = (index + slides.length) % slides.length;

  // Agrega la clase "activo" a la nueva diapositiva para mostrarla.
  slides[slideIndex].classList.add("activo");

  // Actualiza los dots para reflejar el nuevo índice.
  updateDots();

  // Resetea el temporizador de autoplay para que no cambie inmediatamente tras interactuar.
  resetAutoplay();
}

// Avanza a la siguiente diapositiva.
function nextSlide() {
  goToSlide(slideIndex + 1);
}

// Retrocede a la diapositiva anterior.
function prevSlide() {
  goToSlide(slideIndex - 1);
}

// Inicia el autoplay: avanza automáticamente cada 4 segundos (4000 milisegundos).
function startAutoplay() {
  autoplayInterval = setInterval(nextSlide, 4000);
}

// Detiene el autoplay actual y lo inicia de nuevo (útil tras una interacción del usuario).
function resetAutoplay() {
  clearInterval(autoplayInterval); // Detiene el intervalo anterior.
  startAutoplay();                 // Inicia uno nuevo.
}

// Si hay diapositivas en la página, inicializa el carrusel.
if (slides.length) {
  createDots();                    // Crea los dots de paginación.
  startAutoplay();                 // Inicia el cambio automático cada 4 segundos.

  // Asigna eventos a los botones de navegación si existen.
  if (btnNext) btnNext.addEventListener("click", nextSlide);
  if (btnPrev) btnPrev.addEventListener("click", prevSlide);

  // Pausa el autoplay cuando el mouse entra sobre el carrusel (para leer con calma).
  const carruselWrapper = document.querySelector(".carrusel-wrapper");
  if (carruselWrapper) {
    carruselWrapper.addEventListener("mouseenter", () => clearInterval(autoplayInterval));
    // Reanuda el autoplay cuando el mouse sale del carrusel.
    carruselWrapper.addEventListener("mouseleave", startAutoplay);
  }
}