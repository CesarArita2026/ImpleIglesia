const boton = document.getElementById("btn-reporte");

boton.addEventListener("click", async () => {
    const mesId = document.getElementById("mes-reporte").value;

    if (mesId === "") {
        alert("Seleccione el mes del reporte.");
        return;
    }

    // Pedimos al servidor el total y el 10% del mes (también los guarda en la base de datos)
    const token = document.querySelector('meta[name="csrf-token"]').content;
    const respuesta = await fetch(boton.dataset.url + "/" + mesId, {
        method: "POST",
        headers: { "X-CSRF-TOKEN": token, "Accept": "application/json" },
    });

    if (!respuesta.ok) {
        alert("No se pudo generar el reporte.");
        return;
    }

    const datos = await respuesta.json();

    // Armamos el PDF
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    const logo = doc.getImageProperties(LOGO_BASE64);
    const ancho = 24;
    doc.addImage(LOGO_BASE64, "PNG", 14, 10, ancho, (ancho * logo.height) / logo.width);

    doc.setFontSize(16);
    doc.text("MAD Copán - Estado de cuenta", 44, 20);
    doc.setFontSize(11);
    doc.text("Mes: " + datos.mes, 44, 28);
    doc.text("Total ingresado: L " + datos.total, 44, 35);
    doc.text("10% del total: L " + datos.diezPorCiento, 44, 42);
    doc.text("Fecha del reporte: " + new Date().toLocaleDateString("es-HN"), 44, 49);

    doc.autoTable({
        head: [["Familia", "Tipo", "Fecha", "Cantidad"]],
        body: datos.filas,
        startY: 58,
        headStyles: { fillColor: [59, 74, 122] },
    });

    doc.save("estado-de-cuenta-" + datos.mes.replace(" ", "-") + ".pdf");
});
