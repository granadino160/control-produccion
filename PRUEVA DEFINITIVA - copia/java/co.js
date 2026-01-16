const data = {
    limpieza: { orden: form.s1_orden_lim.value, kg: form.s1_kg_lim.value, desperdicio: form.s1_des_lim.value },
    tostador: { orden: form.s1_orden_tost.value, kg: form.s1_kg_tost.value, desperdicio: form.s1_des_tost.value },
    cascarilla: { orden: form.s1_orden_desc.value, kg: form.s1_kg_desc.value, desperdicio: form.s1_des_desc.value },
    polvillo: { orden: form.s1_orden_pol.value, kg: form.s1_kg_pol.value, desperdicio: form.s1_des_pol.value },
    observaciones: form.s1_obs.value,
    fecha: form.fecha.value,
    turno: form.turno.value,
    supervisor: form.supervisor.value,
    operador1: form.operador1.value,
    operador2: form.operador2.value
};

 
const dataExtra = { 
    Fecha: form.fecha.value,
    Turno: form.turno.value,
    Supervisor: form.supervisor.value,
    Operador_I: form.operador1.value,
    Operador_II: form.operador2.value
};

// Luego los combinamos con las áreas
const worksheet = XLSX.utils.json_to_sheet([
    { ...dataExtra, Área: "LIMPIEZA", ...data["LIMPIEZA"] },
    { ...dataExtra, Área: "TOSTADOR", ...data["TOSTADOR"] },
    { ...dataExtra, Área: "CASCARILLA", ...data["CASCARILLA"] },
    { ...dataExtra, Área: "POLVILLO", ...data["POLVILLO"] },
    { ...dataExtra, Área: "OBSERVACIONES", Observaciones: data["OBSERVACIONES"] }
]);
const workbook = XLSX.utils.book_new();
XLSX.utils.book_append_sheet(workbook, worksheet, "Reporte de Producción");