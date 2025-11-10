<?php

require_once "verificarsession.php";

require_once "conexion.php";

if (!isset($_SESSION["TipoCosto"])) {
    header("Location: inicio.php");
    exit();
}

$tipoCosto = $_SESSION["TipoCosto"];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Costos Directos de Obra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css" rel="stylesheet"/>
    <link href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/bootstrap.min.css" rel="stylesheet"/>
</head>
<body class="bg-light">

<div class="container mt-4">
    <h4 class="text-center mb-4">
      
   <?php
            switch (htmlspecialchars($tipoCosto)) {
            case "CD":
                echo " Costos de Obra Directos";
                break;
            case "CM":
                echo " Costos de Materiales de Obra";
                break;
            case "CI":
                echo "Costos de Obra Indirectos";
                break;
            default:
                echo "Your favorite color is neither red, blue, nor green!";
            }
        ?>

    </h4>

    <div class="mb-3 text-end">
        <button class="btn btn-success" id="btnNuevo">+ Nuevo Costo</button>
    </div>

    <!-- Tabla dinámica -->
    <div id="tablaContainer"></div>
</div>

<!-- Modal Alta/Edición -->
<div class="modal fade" id="modalRegistro" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formCosto">
        <div class="modal-header">
          <h5 class="modal-title" id="tituloModal">Nuevo Costo</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="CostoId" id="CostoId">
          <div class="mb-3">
            <label class="form-label">Costo</label>
            <input type="text" class="form-control" name="Costo" id="Costo" maxlength="50" autocomplete="off" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary" id="btnGuardar">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>

<script>
$(document).ready(function() {
    // Cargar tabla al iniciar
    cargarTabla();

    // Cargar tabla (AJAX)
    function cargarTabla(pagina = 1) {
        $('#tablaContainer').load('costosdirectosobra_listado.php?pagina=' + pagina);
    }

    // Paginación dinámica
    $(document).on('click', '.page-link-ajax', function(e) {
        e.preventDefault();
        const pagina = $(this).data('pagina');
        cargarTabla(pagina);
    });

    // Inicializar modal
    const modalElement = document.getElementById('modalRegistro');
    const modal = new bootstrap.Modal(modalElement);

    // Botón nuevo - abrir modal con formulario limpio
    $('#btnNuevo').on('click', function() {
        $('#formCosto')[0].reset();
        $('#CostoId').val('');
        $('#tituloModal').text('Nuevo Costo');
        modal.show();
    });

    // Limpiar formulario cuando se cierra el modal
    modalElement.addEventListener('hidden.bs.modal', function() {
        $('#formCosto')[0].reset();
        $('#CostoId').val('');
        $('#tituloModal').text('Nuevo Costo');
        $('body').removeClass('modal-open');
        $('.modal-backdrop').remove();
    });

    // Alta / Edición
    $('#formCosto').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: 'costosdirectosobra_crud.php',
            type: 'POST',
            data: $(this).serialize() + '&accion=guardar',
            success: function(resp) {
                alertify.success(resp);
                modal.hide();
                $('#formCosto')[0].reset();
                $('#CostoId').val('');
                $('#tituloModal').text('Nuevo Costo');
                cargarTabla();
            },
            error: function(xhr, status, error) {
                alertify.error('Error al procesar la solicitud');
            }
        });
    });

    // Editar
    $(document).on('click', '.btnEditar', function(e) {
        e.preventDefault();
        // Usar attr en lugar de data para obtener los valores directamente
        const id = $(this).attr('data-id');
        const costo = $(this).attr('data-costo');
        
        // Asegurar que los valores se establezcan
        $('#CostoId').val(id || '');
        $('#Costo').val(costo || '');
        $('#tituloModal').text('Editar Costo');
        
        // Abrir el modal
        modal.show();
    });

    // Borrar
    $(document).on('click', '.btnBorrar', function() {
        const id = $(this).data('id');
        alertify.confirm('Confirmar', '¿Desea borrar este registro?',
            function(){
                $.post('costosdirectosobra_crud.php', { CostoId: id, accion: 'borrar' }, function(resp) {
                    alertify.success(resp);
                    cargarTabla(); // 🔄 Actualiza solo la tabla
                });
            },
            function(){ alertify.error('Cancelado'); }
        );
    });
});
</script>
</body>
</html>
