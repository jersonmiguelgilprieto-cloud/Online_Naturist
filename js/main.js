// main.js

// ---------------------------------------
// 1. REFERENCIAS A ELEMENTOS DEL DOM
// ---------------------------------------

// Enlace del carrito en el header (🛒 Carrito (0))
const cartLink = document.querySelector('.cart-link');

// Todos los botones "Agregar al carrito"
const addToCartButtons = document.querySelectorAll('.btn-secondary');

// ---------------------------------------
// 2. ESTADO INICIAL DEL CARRITO
// ---------------------------------------

// Leemos el valor guardado en localStorage (si existe)
let cartCount = 0;

const storedCount = localStorage.getItem('online_naturist_cart_count');
if (storedCount) {
  cartCount = parseInt(storedCount, 10) || 0;
}

// Mostramos el valor inicial en el texto del carrito
updateCartText();

// ---------------------------------------
// 3. ASIGNAR EVENTOS A LOS BOTONES
// ---------------------------------------

addToCartButtons.forEach((button) => {
  button.addEventListener('click', () => {
    // Cada clic suma 1 producto al carrito
    cartCount++;

    // Guardamos el nuevo valor en localStorage
    localStorage.setItem('online_naturist_cart_count', cartCount.toString());

    // Actualizamos el texto del carrito
    updateCartText();
  });
});

// ---------------------------------------
// 4. FUNCIÓN PARA ACTUALIZAR EL TEXTO
// ---------------------------------------

function updateCartText() {
  if (!cartLink) return;

  cartLink.textContent = `🛒 Carrito (${cartCount})`;
}

// ---------------------------------------
// 5. MENÚ DE USUARIO + LOGOUT CON ALERTA
// ---------------------------------------

document.addEventListener('DOMContentLoaded', () => {
  // Menú de usuario desplegable
  const userMenu = document.querySelector('.user-menu');
  const userMenuToggle = document.querySelector('.user-menu-toggle');

  if (userMenu && userMenuToggle) {
    // Abrir / cerrar al hacer clic en el botón
    userMenuToggle.addEventListener('click', (e) => {
      e.stopPropagation(); // Evita que el click se propague al document
      userMenu.classList.toggle('open');
    });

    // Cerrar si hace clic fuera
    document.addEventListener('click', (e) => {
      if (!userMenu.contains(e.target)) {
        userMenu.classList.remove('open');
      }
    });
  }

  // Confirmación al cerrar sesión
  const logoutLink = document.querySelector('.logout-link');

  if (logoutLink && typeof Swal !== 'undefined') {
    logoutLink.addEventListener('click', (e) => {
      e.preventDefault(); // Evita ir directo a logout.php

      Swal.fire({
        title: '¿Cerrar sesión?',
        text: 'Vas a salir de tu cuenta.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, salir',
        cancelButtonText: 'Cancelar'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = logoutLink.getAttribute('href');
        }
      });
    });
  }
});

