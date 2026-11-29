document.getElementById("btn-reporte").addEventListener("click", () => {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    const filas = [...document.querySelectorAll("#tabla-aportes tbody tr")];
    const contar = (tipo) => filas.filter((fila) => fila.cells[1].textContent === tipo).length;

    const logo = doc.getImageProperties(LOGO_BASE64);
    const ancho = 24;
    doc.addImage(LOGO_BASE64, "PNG", 14, 10, ancho, (ancho * logo.height) / logo.width);

    doc.setFontSize(16);
    doc.text("MAD Copán - Estado de cuenta", 44, 20);
    doc.setFontSize(11);
    doc.text(`Fecha: ${new Date().toLocaleDateString("es-HN")}`, 44, 28);
    doc.text(`Diezmos: ${contar("Diezmo")}    Primicias: ${contar("Primicia")}`, 44, 35);
    doc.autoTable({ html: "#tabla-aportes", startY: 48, headStyles: { fillColor: [43, 58, 122] } });
    doc.save("estado-de-cuenta.pdf");
});
