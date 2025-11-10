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
    <title>Obras</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/bootstrap.min.css"/>
</head>
<body class="container py-4">

    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <h4 class="mb-0">Obras</h4>
            <button class="btn btn-light btn-sm" onclick="abrirModal()">➕ Nuevo</button>
        </div>
        <div class="card-body" id="tablaObras">
            <!-- Aquí carga la tabla con AJAX -->
        </div>
    </div>

    <!-- Modal ABM -->
    <div class="modal fade" id="modalObra" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form id="formObra" class="modal-content">
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title">Obra</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="ObraId" id="ObraId">
                    <input type="hidden" name="EstadoObraId" id="EstadoObraId" value="1">

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Obra</label>
                            <input type="text" class="form-control" name="Obra" id="Obra" maxlength="200" autocomplete="off" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha Inicio</label>
                            <input type="date" class="form-control" name="Fecha_inicio" id="Fecha_inicio" autocomplete="off" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Fecha Cierre</label>
                            <input type="date" class="form-control" name="Fecha_Cierre" id="Fecha_Cierre" autocomplete="off">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Contacto</label>
                            <input type="text" class="form-control" name="Contacto" id="Contacto" maxlength="50" autocomplete="off">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" class="form-control" name="Telefono" id="Telefono" maxlength="50" autocomplete="off">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mail</label>
                            <input type="email" class="form-control" name="Mail" id="Mail" maxlength="50" autocomplete="off">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Saldo</label>
                            <input type="number" step="1" class="form-control" name="Saldo" id="Saldo" autocomplete="off" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="Etapas" id="Etapas" value="1">
                                <label class="form-check-label" for="Etapas">
                                    Etapas
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="ConfiguracionCertificadoId" id="ConfiguracionCertificadoId" value="1">
                                <label class="form-check-label" for="ConfiguracionCertificadoId">
                                    Configuración Certificado
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Precio</label>
                            <input type="number" step="1" class="form-control" name="Precio" id="Precio" autocomplete="off">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    <script>
    let modal = new bootstrap.Modal(document.getElementById('modalObra'));

    function cargarTabla(pagina=1) {
        $("#tablaObras").load("obras_listar.php?pagina=" + pagina);
    }

    function abrirModal(id=null) {
        if (id) {
            $.get("obras_get.php", {ObraId: id}, function(data) {
                let obra = JSON.parse(data);
                $("#ObraId").val(obra.ObraId);
                $("#Obra").val(obra.Obra);
                
                // Convertir Fecha_inicio a formato date (solo fecha)
                let fechaInicio = obra.Fecha_inicio.split(' ')[0];
                $("#Fecha_inicio").val(fechaInicio);
                
                // Convertir Fecha_Cierre a formato date si existe
                if (obra.Fecha_Cierre) {
                    let fechaCierre = obra.Fecha_Cierre.split(' ')[0];
                    $("#Fecha_Cierre").val(fechaCierre);
                } else {
                    $("#Fecha_Cierre").val('');
                }
                
                $("#Contacto").val(obra.Contacto || '');
                $("#Telefono").val(obra.Telefono || '');
                $("#Mail").val(obra.Mail || '');
                $("#EstadoObraId").val(obra.EstadoObraId);
                $("#Saldo").val(obra.Saldo);
                
                // Restaurar checkbox de Etapas (0 o 1)
                if (obra.Etapas == 1 || obra.Etapas == "1") {
                    $("#Etapas").prop('checked', true);
                } else {
                    $("#Etapas").prop('checked', false);
                }
                
                // Restaurar checkbox de ConfiguracionCertificadoId (0 o 1)
                if (obra.ConfiguracionCertificadoId == 1 || obra.ConfiguracionCertificadoId == "1") {
                    $("#ConfiguracionCertificadoId").prop('checked', true);
                } else {
                    $("#ConfiguracionCertificadoId").prop('checked', false);
                }
                
                $("#Precio").val(obra.Precio || '');
                
                modal.show();
            });
        } else {
            $("#formObra")[0].reset();
            $("#ObraId").val('');
            $("#EstadoObraId").val('1');
            $("#Etapas").prop('checked', false);
            $("#ConfiguracionCertificadoId").prop('checked', false);
            modal.show();
        }
    }

    // Hacer que los checkboxes sean mutuamente excluyentes
    $(document).on('change', '#Etapas', function() {
        if ($(this).is(':checked')) {
            $('#ConfiguracionCertificadoId').prop('checked', false);
        }
    });
    
    $(document).on('change', '#ConfiguracionCertificadoId', function() {
        if ($(this).is(':checked')) {
            $('#Etapas').prop('checked', false);
        }
    });

    $("#formObra").on("submit", function(e) {
        e.preventDefault();
        $.post("obras_abm.php", $(this).serialize())
            .done(function(resp) {
                resp = resp.trim();
                if (resp=="ok") {
                    modal.hide();
                    alertify.success("✅ Guardado correctamente");
                    cargarTabla();
                } else {
                    alertify.error("❌ Error: " + resp);
                }
            })
            .fail(function(xhr, status, error) {
                let errorMsg = "Error al procesar la solicitud";
                if (xhr.responseText) {
                    errorMsg = xhr.responseText.trim();
                } else if (error) {
                    errorMsg = error;
                }
                alertify.error("❌ Error: " + errorMsg);
            });
    });

    function eliminarObra(id) {
        alertify.confirm("Eliminar", "¿Desea eliminar esta obra?",
            function(){
                $.post("obras_abm.php", {accion:"eliminar", ObraId:id})
                    .done(function(resp) {
                        resp = resp.trim();
                        if(resp=="ok"){
                            alertify.success("🗑️ Eliminado");
                            cargarTabla();
                        } else {
                            alertify.error("❌ Error: " + resp);
                        }
                    })
                    .fail(function(xhr, status, error) {
                        let errorMsg = "Error al eliminar la obra";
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
    }

    $(document).ready(function(){
        cargarTabla();
    });
    </script>
</body>
</html>

