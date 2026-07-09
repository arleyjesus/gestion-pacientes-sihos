<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pacientes - SIHOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-primary">Sistema de Gestión de Pacientes</h1>
        <button class="btn btn-success" onclick="abrirModalCrear()">+ Nuevo Paciente</button>
    </div>

    <div id="alertaMensaje" class="alert d-none" role="alert"></div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <div class="input-group">
                <input type="text" id="inputBusqueda" class="form-control" placeholder="Buscar paciente por nombre, apellido o correo...">
                <button class="btn btn-outline-primary" type="button" onclick="cargarPacientes()">Buscar</button>
                <button class="btn btn-outline-secondary" type="button" onclick="limpiarBusqueda()">Limpiar</button>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Documento</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaPacientes">
                    <tr>
                        <td colspan="6" class="text-center">Cargando pacientes...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPaciente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloModal">Nuevo Paciente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="erroresFormulario" class="alert alert-danger d-none"></div>

                <form id="formPaciente">
                    <input type="hidden" id="pacienteId">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tipo Documento</label>
                            <select id="tipo_documento_id" class="form-select" required>
                                <option value="1">Cédula de Ciudadanía</option>
                                <option value="2">Tarjeta de Identidad</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Número Documento *</label>
                            <input type="text" id="numero_documento" class="form-control" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Primer Nombre *</label>
                            <input type="text" id="nombre1" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Segundo Nombre</label>
                            <input type="text" id="nombre2" class="form-control">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Primer Apellido *</label>
                            <input type="text" id="apellido1" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Segundo Apellido</label>
                            <input type="text" id="apellido2" class="form-control">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Género</label>
                            <select id="genero_id" class="form-select" required>
                                <option value="1">Masculino</option>
                                <option value="2">Femenino</option>
                                <option value="3">Otro</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Departamento</label>
                            <select id="departamento_id" class="form-select" required>
                                <option value="1">Bogotá D.C.</option>
                                <option value="2">Antioquia</option>
                                <option value="3">Valle del Cauca</option>
                                <option value="4">Cundinamarca</option>
                                <option value="5">Santander</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Municipio ID</label>
                            <input type="number" id="municipio_id" class="form-control" value="1" min="1" max="10" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Correo Electrónico *</label>
                        <input type="email" id="correo" class="form-control" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarPaciente()">Guardar</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Instancia del modal de Bootstrap
    let modalPaciente;

    // Cuando la página carga, se inicializa el modal y se cargan los datos
    document.addEventListener("DOMContentLoaded", function() {
        modalPaciente = new bootstrap.Modal(document.getElementById('modalPaciente'));
        cargarPacientes();
    });

    // 1. LEER: Función para cargar la lista desde la API de Laravel
    async function cargarPacientes() {
        const busqueda = document.getElementById('inputBusqueda').value;
        let url = '/api/pacientes';
        if (busqueda) {
            url += `?search=${encodeURIComponent(busqueda)}`;
        }

        try {
            const respuesta = await fetch(url);
            const pacientes = await respuesta.json();
            
            const tbody = document.getElementById('tablaPacientes');
            tbody.innerHTML = '';

            if (pacientes.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No se encontraron pacientes registrados.</td></tr>';
                return;
            }

            pacientes.forEach(p => {
                const fila = `
                    <tr>
                        <td>${p.id}</td>
                        <td><strong>${p.numero_documento}</strong></td>
                        <td>${p.nombre1} ${p.nombre2 || ''}</td>
                        <td>${p.apellido1} ${p.apellido2 || ''}</td>
                        <td>${p.correo}</td>
                        <td>
                            <button class="btn btn-sm btn-warning me-1" onclick="abrirModalEditar(${p.id})">Editar</button>
                            <button class="btn btn-sm btn-danger" onclick="eliminarPaciente(${p.id})">Eliminar</button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += fila;
            });
        } catch (error) {
            mostrarAlerta('Error de conexión al cargar pacientes.', 'danger');
        }
    }

    function limpiarBusqueda() {
        document.getElementById('inputBusqueda').value = '';
        cargarPacientes();
    }

    // 2. ABRIR MODAL CREAR
    function abrirModalCrear() {
        document.getElementById('formPaciente').reset();
        document.getElementById('pacienteId').value = '';
        document.getElementById('tituloModal').innerText = 'Nuevo Paciente';
        document.getElementById('erroresFormulario').classList.add('d-none');
        modalPaciente.show();
    }

    // 3. ABRIR MODAL EDITAR (Carga datos en el formulario)
    async function abrirModalEditar(id) {
        document.getElementById('erroresFormulario').classList.add('d-none');
        try {
            const respuesta = await fetch(`/api/pacientes/${id}`);
            const p = await respuesta.json();

            document.getElementById('pacienteId').value = p.id;
            document.getElementById('tipo_documento_id').value = p.tipo_documento_id;
            document.getElementById('numero_documento').value = p.numero_documento;
            document.getElementById('nombre1').value = p.nombre1;
            document.getElementById('nombre2').value = p.nombre2 || '';
            document.getElementById('apellido1').value = p.apellido1;
            document.getElementById('apellido2').value = p.apellido2 || '';
            document.getElementById('genero_id').value = p.genero_id;
            document.getElementById('departamento_id').value = p.departamento_id;
            document.getElementById('municipio_id').value = p.municipio_id;
            document.getElementById('correo').value = p.correo;

            document.getElementById('tituloModal').innerText = 'Editar Paciente (ID: ' + p.id + ')';
            modalPaciente.show();
        } catch (error) {
            mostrarAlerta('No se pudieron obtener los datos del paciente.', 'danger');
        }
    }

    // 4. GUARDAR (Crear o Actualizar)
    async function guardarPaciente() {
        const id = document.getElementById('pacienteId').value;
        const metodo = id ? 'PUT' : 'POST';
        const url = id ? `/api/pacientes/${id}` : '/api/pacientes';

        // Recolectar datos del formulario
        const datos = {
            tipo_documento_id: parseInt(document.getElementById('tipo_documento_id').value),
            numero_documento: document.getElementById('numero_documento').value.trim(),
            nombre1: document.getElementById('nombre1').value.trim(),
            nombre2: document.getElementById('nombre2').value.trim() || null,
            apellido1: document.getElementById('apellido1').value.trim(),
            apellido2: document.getElementById('apellido2').value.trim() || null,
            genero_id: parseInt(document.getElementById('genero_id').value),
            departamento_id: parseInt(document.getElementById('departamento_id').value),
            municipio_id: parseInt(document.getElementById('municipio_id').value),
            correo: document.getElementById('correo').value.trim()
        };

        // Validación básica en el cliente (Desafío 3.4)
        if (!datos.numero_documento || !datos.nombre1 || !datos.apellido1 || !datos.correo) {
            const errDiv = document.getElementById('erroresFormulario');
            errDiv.innerHTML = 'Por favor completa los campos obligatorios (*)';
            errDiv.classList.remove('d-none');
            return;
        }

        try {
            const respuesta = await fetch(url, {
                method: metodo,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(datos)
            });

            const resultado = await respuesta.json();

            if (!respuesta.ok) {
                // Si la validación del Backend falló, mostramos los errores
                let mensajesError = 'Error al guardar:<br>';
                if (resultado.errores) {
                    for (let campo in resultado.errores) {
                        mensajesError += `- ${resultado.errores[campo][0]}<br>`;
                    }
                } else {
                    mensajesError = resultado.error || 'Ocurrió un error inesperado.';
                }
                const errDiv = document.getElementById('erroresFormulario');
                errDiv.innerHTML = mensajesError;
                errDiv.classList.remove('d-none');
                return;
            }

            // Éxito: Cerrar modal, recargar tabla y mostrar alerta dinámica (Punto 3.3)
            modalPaciente.hide();
            cargarPacientes();
            mostrarAlerta(id ? 'Paciente actualizado correctamente' : 'paciente creado correctamente', 'success');

        } catch (error) {
            mostrarAlerta('Error de red al intentar guardar.', 'danger');
        }
    }

    // 5. ELIMINAR PACIENTE
    async function eliminarPaciente(id) {
        if (!confirm('¿Estás seguro de que deseas eliminar este registro?')) {
            return;
        }

        try {
            const respuesta = await fetch(`/api/pacientes/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' }
            });

            if (respuesta.ok) {
                cargarPacientes();
                mostrarAlerta('Paciente eliminado correctamente', 'success');
            } else {
                mostrarAlerta('Error al eliminar paciente.', 'danger');
            }
        } catch (error) {
            mostrarAlerta('Error de red al intentar eliminar.', 'danger');
        }
    }

    // Función para mostrar mensajes dinámicos en la interfaz
    function mostrarAlerta(mensaje, tipo) {
        const alerta = document.getElementById('alertaMensaje');
        alerta.className = `alert alert-${tipo} alert-dismissible fade show`;
        alerta.innerHTML = `
            ${mensaje}
            <button type="button" class="btn-close" onclick="document.getElementById('alertaMensaje').classList.add('d-none')"></button>
        `;
        alerta.classList.remove('d-none');
        // Ocultar alerta después de 5 segundos
        setTimeout(() => { alerta.classList.add('d-none'); }, 5000);
    }
</script>
</body>
</html>