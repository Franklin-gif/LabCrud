// view/script.js

// Ruta relativa adaptada a tus carpetas en inglés y en minúsculas
const CONTROLADOR = "../Controller/registrar.php";

document.addEventListener("DOMContentLoaded", () => {
    ListarProductos();

    const form = document.getElementById("formularioProducto");
    form.addEventListener("submit", (e) => {
        e.preventDefault();
        
        if (!form.checkValidity()) {
            Swal.fire("Atención", "Por favor, completa todos los campos correctamente antes de enviar.", "warning");
            return;
        }
        
        GuardarEditarProducto();
    });
});

async function ListarProductos() {
    try {
        const response = await fetch(`${CONTROLADOR}?Accion=Listar`);
        if (!response.ok) throw new Error("Error al traer los productos.");

        const productos = await response.json();
        const tabla = document.getElementById("tablaProductos");
        tabla.innerHTML = "";

        if (!productos || productos.length === 0) {
            tabla.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-3">No hay productos registrados en el inventario.</td></tr>`;
            return;
        }

        productos.forEach(prod => {
            tabla.innerHTML += `
                <tr>
                    <td class="ps-4 font-monospace fw-bold text-secondary">${prod.codigo}</td>
                    <td class="fw-semibold">${prod.producto}</td>
                    <td>$${parseFloat(prod.precio).toFixed(2)}</td>
                    <td>
                        <span class="badge ${prod.cantidad > 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'} px-2 py-1">
                            ${prod.cantidad} unds
                        </span>
                    </td>
                    <td class="text-center pe-4">
                        <button class="btn btn-sm btn-warning fw-bold px-3 shadow-sm" onclick="PrepararEditar(${prod.id})">Editar</button>
                    </td>
                </tr>
            `;
        });
    } catch (error) {
        console.error("Error en ListarProductos:", error);
    }
}

async function GuardarEditarProducto() {
    const form = document.getElementById("formularioProducto");
    const formData = new FormData(form);

    try {
        const response = await fetch(CONTROLADOR, {
            method: "POST",
            body: formData
        });

        if (!response.ok) throw new Error("Fallo en la comunicación con el Servidor.");

        const resultado = await response.json();

        // CORRECCIÓN CRÍTICA: Cambiado switch por estructura IF/ELSE limpia
        if (resultado.success) {
            Swal.fire({
                icon: 'success',
                title: '¡Hecho!',
                text: resultado.message,
                timer: 2000,
                showConfirmButton: false
            });
            resetFormulario();
            ListarProductos(); // Esto refresca la tabla asíncronamente al instante
        } else {
            let msgError = resultado.message;
            if (resultado.errors && resultado.errors.length > 0) {
                msgError += "<br><ul class='text-start'>";
                resultado.errors.forEach(err => msgError += `<li>${err}</li>`);
                msgError += "</ul>";
            }
            Swal.fire({
                icon: 'error',
                title: 'Validación de Servidor',
                html: msgError
            });
        }
    } catch (error) {
        console.error("Error en GuardarEditar:", error);
        Swal.fire("Error", "No se pudo procesar la solicitud asíncrona.", "error");
    }
}

async function PrepararEditar(id) {
    try {
        const response = await fetch(`${CONTROLADOR}?Accion=BuscarPorId&Id=${id}`);
        if (!response.ok) throw new Error("Error al consultar el producto.");

        const res = await response.json();
        if (res.success) {
            document.getElementById("Id").value = res.data.id;
            document.getElementById("Codigo").value = res.data.codigo;
            document.getElementById("Producto").value = res.data.producto;
            document.getElementById("Precio").value = res.data.precio;
            
            const inputCantidad = document.getElementById("Cantidad");
            inputCantidad.min = "0";
            inputCantidad.value = res.data.cantidad;

            document.getElementById("contenedorFormulario").classList.add("en-edicion");
            document.getElementById("form-title").innerText = "Modificar Producto";
            document.getElementById("Accion").value = "Modificar";
            document.getElementById("btnSubmit").innerText = "Actualizar Producto";
            document.getElementById("btnSubmit").className = "btn btn-warning w-100 fw-bold py-2";
            document.getElementById("btnCancelar").classList.remove("d-none");
        } else {
            Swal.fire("Error", res.message, "error");
        }
    } catch (error) {
        Swal.fire("Error", "No se pudo obtener la información.", "error");
    }
}

function resetFormulario() {
    const form = document.getElementById("formularioProducto");
    form.reset();
    
    document.getElementById("Cantidad").min = "1";
    document.getElementById("Id").value = "";
    document.getElementById("Accion").value = "Guardar";
    
    document.getElementById("contenedorFormulario").classList.remove("en-edicion");
    document.getElementById("form-title").innerText = "Registrar Producto";
    document.getElementById("btnSubmit").innerText = "Guardar Producto";
    document.getElementById("btnSubmit").className = "btn btn-success w-100 fw-bold py-2";
    document.getElementById("btnCancelar").classList.add("d-none");
}