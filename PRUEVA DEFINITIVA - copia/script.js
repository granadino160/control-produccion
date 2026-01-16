/**
 * script.js - Funciones de utilidad para el Sistema de Producción
 */

// Función para limpiar el formulario después de guardar datos
function clearContainer(selector) {
    const element = document.querySelector(selector);
    if (element) {
        if (element.tagName === 'FORM') {
            element.reset();
            console.log("Formulario limpiado con éxito.");
        } else {
            element.innerHTML = '';
        }
    }
}

// Inicialización de componentes adicionales (si los hay)
document.addEventListener('DOMContentLoaded', function() {
    console.log("Script de utilidades cargado y listo.");
    
    // Aquí puedes agregar validaciones extra de campos antes de enviar
});

// Función de apoyo para manejo de errores de red
function handleNetworkError(error) {
    console.error("Error en la solicitud:", error);
    alert("Hubo un problema de conexión con el servidor XAMPP.");
}