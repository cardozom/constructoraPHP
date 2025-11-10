<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION["EmpresaId"]) || !isset($_SESSION["UsuarioId"])) {
    header("Location: index.php");
    exit();
}

$empresaId = $_SESSION["EmpresaId"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Obras - Empleados</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/bootstrap.min.css"/>
</head>
<body class="container py-4">

    <!-- Grilla de Obras -->
    <div class="card shadow-lg mb-3">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Obras</h4>
        </div>
        <div class="card-body" id="tablaObras">
            <!-- Aquí carga la tabla con AJAX -->
        </div>
    </div>

    <!-- Textbox con Obra Seleccionada -->
    <div class="card shadow-lg mb-3">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-2">
                    <label class="form-label fw-bold">Obra Seleccionada:</label>
                </div>
                <div class="col-md-8">
                    <input type="text" class="form-control" id="obraSeleccionadaTexto" readonly placeholder="Seleccione una obra de la grilla superior">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success w-100" id="btnGuardarEmpleados" onclick="guardarEmpleados()" style="display:none;">💾 Guardar Asignaciones</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Grilla de Empleados -->
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Empleados de la Obra</h4>
        </div>
        <div class="card-body" id="tablaEmpleados">
            <p class="text-muted text-center">Seleccione una obra de la grilla superior para ver sus empleados</p>
        </div>
    </div>

    <input type="hidden" id="obraSeleccionada" value="">

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    <script>
    function cargarObras(pagina=1) {
        $("#tablaObras").load("obrasempleados_obras.php?pagina=" + pagina);
    }

    function seleccionarObra(obraId, obraNombre) {
        $("#obraSeleccionada").val(obraId);
        if (obraNombre) {
            $("#obraSeleccionadaTexto").val(obraNombre);
        } else {
            $("#obraSeleccionadaTexto").val('Obra ID: ' + obraId);
        }
        $("#btnGuardarEmpleados").show();
        cargarEmpleados(obraId);
    }

    function cargarEmpleados(obraId) {
        $("#tablaEmpleados").load("obrasempleados_empleados.php?ObraId=" + obraId);
    }

    function guardarEmpleados() {
        let obraId = $("#obraSeleccionada").val();
        if (!obraId) {
            alertify.error("❌ No hay obra seleccionada");
            return;
        }

        let empleadosSeleccionados = [];
        $('.empleado-checkbox:checked').each(function() {
            empleadosSeleccionados.push($(this).val());
        });

        if (empleadosSeleccionados.length == 0) {
            alertify.confirm("Confirmar", "¿Desea desasignar todos los empleados de esta obra?",
                function(){
                    $.post("obrasempleados_guardar.php", {
                        ObraId: obraId,
                        EmpleadosIds: []
                    })
                    .done(function(resp) {
                        resp = resp.trim();
                        if (resp=="ok") {
                            alertify.success("✅ Asignaciones guardadas correctamente");
                            cargarEmpleados(obraId);
                        } else {
                            alertify.error("❌ Error: " + resp);
                        }
                    })
                    .fail(function(xhr, status, error) {
                        let errorMsg = "Error al guardar las asignaciones";
                        if (xhr.responseText) {
                            errorMsg = xhr.responseText.trim();
                        } else if (error) {
                            errorMsg = error;
                        }
                        alertify.error("❌ Error: " + errorMsg);
                    });
                },
                function(){}
            );
            return;
        }

        $.post("obrasempleados_guardar.php", {
            ObraId: obraId,
            EmpleadosIds: empleadosSeleccionados
        })
        .done(function(resp) {
            resp = resp.trim();
            if (resp=="ok") {
                alertify.success("✅ Asignaciones guardadas correctamente");
                cargarEmpleados(obraId);
            } else {
                alertify.error("❌ Error: " + resp);
            }
        })
        .fail(function(xhr, status, error) {
            let errorMsg = "Error al guardar las asignaciones";
            if (xhr.responseText) {
                errorMsg = xhr.responseText.trim();
            } else if (error) {
                errorMsg = error;
            }
            alertify.error("❌ Error: " + errorMsg);
        });
    }

    function seleccionarTodos(checkTodos) {
        $('.empleado-checkbox').prop('checked', checkTodos.checked);
    }

    $(document).ready(function(){
        cargarObras();
    });
    </script>
</body>
</html>

