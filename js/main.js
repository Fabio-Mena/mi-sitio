// ========================================
// MENÚ HAMBURGUESA (MÓVIL)
// ========================================
// Selecciona el botón hamburguesa y el menú de navegación del DOM
const btnMenu = document.querySelector("#btnmenu");
const menu = document.querySelector(".menu");

// Solo continúa si ambos elementos existen en la página (evita errores en páginas sin menú)
if (btnMenu && menu) {
  // Al hacer clic en el botón hamburguesa, alterna las clases para abrir/cerrar el menú
  btnMenu.addEventListener("click", () => {
    menu.classList.toggle("abierto");     // Muestra u oculta el menú de navegación
    btnMenu.classList.toggle("activo");   // Activa la animación del botón (se convierte en X)
    const menuAbierto = menu.classList.contains("abierto");
    // Estos atributos comunican el estado y la acción del botón a lectores de pantalla.
    btnMenu.setAttribute("aria-expanded", String(menuAbierto));
    btnMenu.setAttribute("aria-label", menuAbierto ? "Cerrar menú" : "Abrir menú");
  });

  // Al hacer clic en cualquier enlace del menú, se cierra automáticamente
  // para que el menú no tape el contenido al navegar
  document.querySelectorAll(".menu a").forEach(enlace => {
    enlace.addEventListener("click", () => {
      menu.classList.remove("abierto");   // Quita la clase que muestra el menú
      btnMenu.classList.remove("activo"); // Quita la animación del botón
      btnMenu.setAttribute("aria-expanded", "false");
      btnMenu.setAttribute("aria-label", "Abrir menú");
    });
  });
}

// ========================================
// ACORDIÓN (PREGUNTAS FRECUENTES)
// ========================================
// Selecciona todos los títulos de preguntas dentro del acordeón
const titulos = document.querySelectorAll(".accordion .titulo");

// Recorre cada título y le asigna un evento de clic
titulos.forEach(titulo => {
  titulo.addEventListener("click", () => {
    // Encuentra el ítem padre del acordeón al que pertenece el título clicado
    const item = titulo.closest(".item");
    if (!item) return; // Si no tiene ítem padre, sale sin hacer nada

    // Cierra todos los demás ítems excepto el clicado (solo uno abierto a la vez)
    document.querySelectorAll(".accordion .item").forEach(otro => {
      if (otro !== item) otro.classList.remove("activo");
    });

    // Abre o cierra el ítem clicado (toggle de la clase "activo")
    item.classList.toggle("activo");
  });
});

// ========================================
// TARJETAS DE SERVICIOS (DINÁMICAS)
// ========================================
// Array con los datos de cada servicio: título, precio/descripción e imagen
const servicios = [
  { titulo: "Reciclaje de plástico", descripcion: "Recolectado: ₡300000", img: "img/imag1.png" },
  { titulo: "Reciclaje de papel",descripcion: "Recolectado: ₡100000", img: "img/imag4.png" },
  { titulo: "Limpieza de playas", descripcion: "Recolectado: ₡100000", img: "img/imag5.png" },
  { titulo: "Reforestación",descripcion: "inversión : ₡550000", img: "img/imag6.png" },
  { titulo: "Talleres educativos", descripcion : "recolectado: ₡250000", img: "img/imag3.png" },
  { titulo: "Banco de alimentos",  descripcion : "recolectado: ₡40000", img: "img/imag7.png" },
];

// Contenedor del DOM donde se inyectan las tarjetas (solo existe en servicios.php)
const contenedor = document.querySelector("#cards");

// Función que pinta las tarjetas en el contenedor a partir de una lista de servicios
function pintarCards(lista) {
  contenedor.innerHTML = ""; // Limpia el contenedor antes de dibujar nuevas tarjetas

  lista.forEach(s => {
    // Crea un elemento <article> para cada servicio
    const art = document.createElement("article");
    art.classList.add("tarjeta"); // Aplica la clase CSS de estilo tarjeta

    // Inserta la imagen, título y descripción dentro del artículo usando template literal
    art.innerHTML = `
      <img src="${s.img}" alt="${s.titulo}">
      <h3>${s.titulo}</h3>
      <p>${s.descripcion}</p>
      `;
    // Agrega la tarjeta terminada al contenedor del DOM
    contenedor.appendChild(art);
  });
}

// Ejecuta la función solo si el contenedor existe (evita errores en páginas sin #cards)
if (contenedor) pintarCards(servicios);

// ========================================
// VALIDACIÓN DEL FORMULARIO DE CONTACTO
// ========================================
// Selecciona el formulario con clase .formulario (solo existe en contacto.php)
const form = document.querySelector(".formulario");

if (form) {
  // Al enviar el formulario, valida los campos antes de permitir el envío
  form.addEventListener("submit", (e) => {
    // Obtiene y limpia (elimina espacios al inicio y final) los valores de cada campo
    const nombre = form.nombre.value.trim();
    const correo = form.correo.value.trim();
    const telefono = form.telefono.value.trim();
    const tipo = form.tipo.value.trim();
    const motivo = form.motivo.value.trim();
    let errores = []; // Array para acumular mensajes de error

    // Validaciones individuales de cada campo
    if (nombre === "") errores.push("El nombre es obligatorio");                          // Nombre no vacío
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(correo)) errores.push("El correo no es valido"); // Formato de email válido
    if (!/^\d{8}$/.test(telefono)) errores.push("El telefono debe tener 8 digitos");      // Teléfono de exactamente 8 dígitos
    if (tipo === "") errores.push("Selecciona un tipo de ayuda");                         // Debe elegir una opción del select
    if (motivo.length < 20) errores.push("El mensaje debe tener al menos 20 caracteres"); // Mensaje mínimo de 20 caracteres

    // Si hay errores, impide el envío del formulario y muestra los mensajes
    if (errores.length > 0) {
      e.preventDefault();                                    // Cancela el envío del formulario
      document.querySelector("#mensajes").textContent = errores.join(" "); // Muestra los errores separados por espacio
    }
  });
}

// ========================================
// CARRUSEL AUTOMÁTICO (SLIDESHOW)
// ========================================
// Índice de la diapositiva actual (empieza en 0)
let slideIndex = 0;

// Selecciona todas las diapositivas del DOM
const slides = document.querySelectorAll(".slide");

// Si hay diapositivas en la página, inicia el carrusel automático
if (slides.length) {
  // Cada 3 segundos avanza a la siguiente diapositiva
  setInterval(() => {
    slides[slideIndex].classList.remove("activo");   // Quita la clase activa de la diapositiva actual
    slideIndex = (slideIndex + 1) % slides.length;   // Avanza al siguiente índice (vuelve al 0 al final)
    slides[slideIndex].classList.add("activo");      // Activa la nueva diapositiva
  }, 3000); // Intervalo de 3000 milisegundos (3 segundos)
}
