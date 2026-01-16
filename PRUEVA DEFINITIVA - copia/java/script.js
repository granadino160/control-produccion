function saveDataToDB() {
    const form = document.getElementById("section1-form");

    // 1. CAPTURAR Y ESTRUCTURAR LOS DATOS EXACTAMENTE COMO ESPERA PHP
    const data = {
        // Datos específicos del área de Limpieza
        limpieza: {
            fecha: form.fecha.value,
            turno: form.turno.value,
            lider: form.lider.value,
            operador1: form.operador1.value,
            operador2: form.operador2.value,
            orden: form.s1_orden_lim.value,
            kg: form.s1_kg_lim.value,
            desperdicio: form.s1_des_lim.value
        }, 
        // Datos específicos del área de Tostador
        tostador: {
            fecha: form.fecha.value,
            turno: form.turno.value,
            lider: form.lider.value,
            operador1: form.operador1.value,
            operador2: form.operador2.value,
            orden: form.s1_orden_tost.value,
            kg: form.s1_kg_tost.value,
            desperdicio: form.s1_des_tost.value
        },
        // Datos específicos del área de Descascarillado (Cascarilla)
        cascarilla: {
            fecha: form.fecha.value,
            turno: form.turno.value,
            lider: form.lider.value,
            operador1: form.operador1.value,
            operador2: form.operador2.value,
            orden: form.s1_orden_desc.value,
            kg: form.s1_kg_desc.value,
            desperdicio: form.s1_des_desc.value
        },
        // Datos específicos del área de Polvillo
        polvillo: {
            fecha: form.fecha.value,
            turno: form.turno.value,
            lider: form.lider.value,
            operador1: form.operador1.value,
            operador2: form.operador2.value,
            orden: form.s1_orden_pol.value,
            kg: form.s1_kg_pol.value,
            desperdicio: form.s1_des_pol.value
        },
        // Observaciones generales (compartidas)
        observaciones: form.s1_obs.value
    };

    // 2. ENVIAR DATOS AL SCRIPT PHP USANDO FETCH API
    fetch("PHP/Guardar.php", {
        method: "POST",
        headers: { 
            "Content-Type": "application/json" 
        },
        // Convertir el objeto JavaScript a una cadena JSON para enviarlo
        body: JSON.stringify(data) 
    })
    .then(response => {
        // Asegurarse de que la respuesta se interpreta como JSON,
        // sin importar el estado HTTP (éxito o error)
        return response.json().then(data => ({
            status: response.status,
            body: data
        }));
    })
    .then(({ status, body }) => {
        // 3. MANEJO DE LA RESPUESTA
        if (status === 200) {
            // ÉXITO: El servidor PHP devolvió un código 200
            alert("✅ Éxito: " + body.mensaje);
            
            // Opcional: Guardar en localStorage y limpiar
            localStorage.setItem('seccion1Data', JSON.stringify(data));
            
            // Función para limpiar el formulario (Asegúrate de que exista)
            // Si no existe, puedes usar: form.reset();
            if (typeof clearContainer === 'function') {
                 clearContainer('#section1-form');
            } else {
                 form.reset();
            }

        } else {
            // ERROR: El servidor PHP devolvió un código 400 o 500
            alert("❌ Error de servidor (" + status + "): " + body.error);
        }
    })
    .catch(error => {
        // ERROR: Fallo de red o problema con la solicitud (Fetch)
        console.error("Error de conexión:", error);
        alert("⚠️ Error de conexión: No se pudo conectar con el script PHP.");
    });
}