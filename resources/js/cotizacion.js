function initFormulario() {
    const startBtn = document.getElementsByClassName("activar")[0];
    const formulario = document.getElementById("formulario");
    const section = document.getElementById("second-section");

    const steps = formulario.getElementsByTagName("fieldset");
    let currentStep = 0;

    // Mostrar sección y formulario al iniciar
    startBtn.onclick = function () {
        section.style.display = "flex";
        formulario.style.display = "block";
        showStep(currentStep);
    };

    // Mostrar un paso específico
    function showStep(n) {
        for (let i = 0; i < steps.length; i++) {
            steps[i].classList.remove("active");
            steps[i].style.display = "none";
        }
        steps[n].classList.add("active");
        steps[n].style.display = "flex";
    }

    // Validar campos requeridos antes de avanzar
    function validateStep(n) {
        const inputs = steps[n].getElementsByClassName("input-field");
        for (let i = 0; i < inputs.length; i++) {
            if (!inputs[i].checkValidity()) {
                inputs[i].reportValidity();
                return false;
            }
        }
        return true;
    }

    // Avanzar
    function nextStep() {
        if (!validateStep(currentStep)) return;
        if (currentStep < steps.length - 1) {
            currentStep++;
            showStep(currentStep);
        }
    }

    // Retroceder
    function prevStep() {
        if (currentStep > 0) {
            currentStep--;
            showStep(currentStep);
        }
    }

    // Asignar eventos a botones siguiente
    const nextBtns = formulario.getElementsByClassName("next-btn");
    for (let i = 0; i < nextBtns.length; i++) {
        nextBtns[i].onclick = nextStep;
    }

    // Asignar eventos a botones atrás
    const prevBtns = formulario.getElementsByClassName("prev-btn");
    for (let i = 0; i < prevBtns.length; i++) {
        prevBtns[i].onclick = prevStep;
    }

    // Manejo del submit
    formulario.onsubmit = function (e) {
        e.preventDefault();

        // Recolectar todos los datos
        const data = {};
        const inputs = formulario.getElementsByClassName("input-field");

        for (let i = 0; i < inputs.length; i++) {
            data[inputs[i].name] = inputs[i].value;
        }

        // Aquí puedes mostrar un resumen antes de enviar
        console.log("Resumen de cotización:", data);

        // Simulación de envío
        formulario.submit();
    };

    // Ejemplo de cómo obtener dirección desde Google Autocomplete
    window.initAutocomplete = function () {
        const placeInputs = ["origin", "destination"];
        placeInputs.forEach(id => {
            const input = document.getElementById(id);
            if (input) {
                const autocomplete = new google.maps.places.Autocomplete(input);
                autocomplete.addListener("place_changed", function () {
                    const place = autocomplete.getPlace();
                    if (place && place.formatted_address) {
                        input.value = place.formatted_address;
                    }
                });
            }
        });
    };
}

document.addEventListener("DOMContentLoaded", function () {
    var fechaInput = document.getElementById("fecha");
    var hoy = new Date();
    var yyyy = hoy.getFullYear();
    var mm = String(hoy.getMonth() + 1).padStart(2, '0');
    var dd = String(hoy.getDate()).padStart(2, '0');
    var fechaHoy = yyyy + '-' + mm + '-' + dd;
    fechaInput.setAttribute("min", fechaHoy);

    // ⬇️ Nuevo: validar o enviar cuando se presione "Enviar"
    var form = document.getElementById("formulario");
    form.addEventListener("submit", function (e) {
        // Validación extra en frontend (opcional)
        var inputs = form.querySelectorAll(".input-field");
        var valido = true;
        inputs.forEach(function (input) {
            if (!input.checkValidity()) {
                valido = false;
            }
        });

        if (!valido) {
            e.preventDefault(); // Detener envío
            alert("Por favor, completa todos los campos antes de enviar.");
            return;
        }
    });
});

// Inicializar cuando cargue la página
document.addEventListener("DOMContentLoaded", initFormulario);
