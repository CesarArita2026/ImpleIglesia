document.addEventListener("click", (e) => {
    if (!e.target.matches(".btn-mas")) return;
    const stock = e.target.closest("tr").cells[3];
    stock.textContent = Number(stock.textContent) + 1;
});

document.querySelectorAll("form[data-lista]").forEach((form) => {
    const lista = document.getElementById(form.dataset.lista);
    const modal = form.closest(".modal");
    const { tipo, cantidad } = form.elements;

    if (tipo && cantidad) {
        form.addEventListener("change", () => {
            cantidad.disabled = tipo.value !== "Ofrenda";
            cantidad.required = !cantidad.disabled;
        });
    }

    form.addEventListener("submit", (e) => {
        e.preventDefault();
        const fila = lista.insertRow();
        fila.insertCell().textContent = lista.rows.length;

        [...form.elements].filter((el) => el.name).forEach((el) => {
            const vacio = el.disabled || el.value === "";
            fila.insertCell().textContent = vacio ? "-" : (el.dataset.prefijo ?? "") + el.value;
        });

        if (form.dataset.boton) {
            const boton = document.createElement("button");
            boton.type = "button";
            boton.className = "btn btn-mc btn-sm btn-mas";
            boton.textContent = form.dataset.boton;
            fila.insertCell().append(boton);
        }

        form.reset();
        form.dispatchEvent(new Event("change"));
        bootstrap.Modal.getOrCreateInstance(modal).hide();
    });
});
