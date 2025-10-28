const API_BASE = 'http://localhost/barberia/backend';

let clienteActual = null;
let html5QrcodeScanner = null;

// Mostrar sección específica
function showSection(sectionName) {
    document.querySelectorAll('.section').forEach(section => {
        section.style.display = 'none';
    });
    document.getElementById(sectionName + '-section').style.display = 'block';
    
    if(sectionName === 'clientes') {
        cargarClientes();
    } else if(sectionName === 'citas') {
        cargarBarberos();
        cargarClientesSelect();
        cargarCitasDelDia();
    }
}

// Inicializar scanner QR
function initQRScanner() {
    if(html5QrcodeScanner) {
        html5QrcodeScanner.clear();
    }
    
    html5QrcodeScanner = new Html5QrcodeScanner(
        "qr-reader", 
        { 
            fps: 10, 
            qrbox: { width: 250, height: 250 } 
        },
        false
    );
    
    html5QrcodeScanner.render(onQRScanSuccess, onQRScanFailure);
}

function onQRScanSuccess(decodedText) {
    console.log("QR escaneado:", decodedText);
    
    // Buscar cliente por QR
    fetch(`${API_BASE}/clientes?qr_code=${decodedText}`)
        .then(response => response.json())
        .then(data => {
            if(data.message && data.message === "Cliente no encontrado") {
                alert("Cliente no encontrado");
                return;
            }
            
            clienteActual = data;
            mostrarInfoCliente(data);
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Error al buscar cliente");
        });
}

function onQRScanFailure(error) {
    // Error handling is ignored
}

function mostrarInfoCliente(cliente) {
    document.getElementById('cliente-nombre').textContent = cliente.nombre;
    document.getElementById('cliente-telefono').textContent = cliente.telefono;
    document.getElementById('cliente-puntos').textContent = cliente.puntos;
    document.getElementById('cliente-visitas').textContent = cliente.total_visitas;
    
    const promocionInfo = document.getElementById('promocion-info');
    if(cliente.promocion_activa) {
        promocionInfo.style.display = 'block';
        promocionInfo.textContent = `¡Promoción disponible! ${cliente.promocion_activa.nombre}`;
    } else {
        promocionInfo.style.display = 'none';
    }
    
    document.getElementById('cliente-info').style.display = 'block';
}

// Registrar visita
function registrarVisita() {
    if(!clienteActual) return;
    
    const visitaData = {
        cliente_id: clienteActual.id,
        barbero_id: 1, // En una app real, seleccionar barbero
        servicio_id: 1 // En una app real, seleccionar servicio
    };
    
    fetch(`${API_BASE}/visitas`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(visitaData)
    })
    .then(response => response.json())
    .then(data => {
        if(data.message) {
            alert("Visita registrada exitosamente!");
            // Actualizar información del cliente
            mostrarInfoCliente({
                ...clienteActual,
                puntos: data.puntos_totales,
                total_visitas: data.total_visitas,
                promocion_activa: data.promocion_activa
            });
        } else {
            alert("Error al registrar visita");
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al registrar visita");
    });
}

// Registrar nuevo cliente
document.getElementById('registro-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = {
        nombre: document.getElementById('nombre').value,
        telefono: document.getElementById('telefono').value,
        email: document.getElementById('email').value
    };
    
    fetch(`${API_BASE}/clientes`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if(data.message && data.message === "Cliente creado exitosamente") {
            document.getElementById('qr-code-generated').textContent = data.qr_code;
            document.getElementById('qr-result').style.display = 'block';
            document.getElementById('registro-form').reset();
        } else {
            alert("Error al registrar cliente");
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al registrar cliente");
    });
});

// Cargar clientes para select
function cargarClientesSelect() {
    fetch(`${API_BASE}/clientes`)
        .then(response => response.json())
        .then(clientes => {
            const select = document.getElementById('cliente-cita');
            select.innerHTML = '<option value="">Seleccionar cliente...</option>';
            
            clientes.forEach(cliente => {
                const option = document.createElement('option');
                option.value = cliente.id;
                option.textContent = `${cliente.nombre} (${cliente.telefono})`;
                select.appendChild(option);
            });
        });
}

// Cargar barberos
function cargarBarberos() {
    fetch(`${API_BASE}/barberos`)
        .then(response => response.json())
        .then(barberos => {
            const select = document.getElementById('barbero-cita');
            select.innerHTML = '<option value="">Seleccionar barbero...</option>';
            
            barberos.forEach(barbero => {
                const option = document.createElement('option');
                option.value = barbero.id;
                option.textContent = barbero.nombre;
                select.appendChild(option);
            });
        });
}

// Crear cita
document.getElementById('cita-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const citaData = {
        cliente_id: document.getElementById('cliente-cita').value,
        barbero_id: document.getElementById('barbero-cita').value,
        servicio_id: 1, // Servicio por defecto
        fecha_hora: document.getElementById('fecha-cita').value
    };
    
    fetch(`${API_BASE}/citas`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(citaData)
    })
    .then(response => response.json())
    .then(data => {
        if(data.message && data.message === "Cita creada exitosamente") {
            alert("Cita creada exitosamente!");
            document.getElementById('cita-form').reset();
            cargarCitasDelDia();
        } else {
            alert(data.message || "Error al crear cita");
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("Error al crear cita");
    });
});

// Cargar citas del día
function cargarCitasDelDia() {
    const barberoId = document.getElementById('barbero-cita').value || 1;
    
    fetch(`${API_BASE}/citas?barbero_id=${barberoId}`)
        .then(response => response.json())
        .then(citas => {
            const lista = document.getElementById('lista-citas');
            
            if(citas.length === 0) {
                lista.innerHTML = '<p>No hay citas para hoy</p>';
                return;
            }
            
            let html = '';
            citas.forEach(cita => {
                html += `
                    <div class="card mb-2">
                        <div class="card-body">
                            <h6 class="card-title">${cita.cliente_nombre}</h6>
                            <p class="card-text">
                                Servicio: ${cita.servicio}<br>
                                Hora: ${new Date(cita.fecha_hora).toLocaleString()}<br>
                                Estado: <span class="badge bg-${getBadgeColor(cita.estado)}">${cita.estado}</span>
                            </p>
                        </div>
                    </div>
                `;
            });
            
            lista.innerHTML = html;
        });
}

function getBadgeColor(estado) {
    switch(estado) {
        case 'confirmada': return 'success';
        case 'pendiente': return 'warning';
        case 'completada': return 'primary';
        case 'cancelada': return 'danger';
        default: return 'secondary';
    }
}

// Cargar lista de clientes
function cargarClientes() {
    fetch(`${API_BASE}/clientes`)
        .then(response => response.json())
        .then(clientes => {
            const tbody = document.getElementById('tabla-clientes');
            tbody.innerHTML = '';
            
            clientes.forEach(cliente => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${cliente.nombre}</td>
                    <td>${cliente.telefono}</td>
                    <td>${cliente.puntos}</td>
                    <td>${cliente.total_visitas}</td>
                    <td>${new Date(cliente.fecha_registro).toLocaleDateString()}</td>
                `;
                tbody.appendChild(tr);
            });
        });
}

// Inicializar la aplicación
document.addEventListener('DOMContentLoaded', function() {
    showSection('scanner');
    initQRScanner();
});