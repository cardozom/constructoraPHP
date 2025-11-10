<?php
require_once "verificarsession.php";

if (!isset($_SESSION["EmpresaId"]) || !isset($_SESSION["UsuarioId"])) {
    header("Location: index.php");
    exit();
}
$empresaId = $_SESSION["EmpresaId"];
require_once("conexion.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Cuentas Bancarias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/bootstrap.min.css"/>
</head>
<body>
<div class="container mt-4">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <h5 class="mb-0">Cuentas Bancarias</h5>
            <button class="btn btn-light btn-sm" onclick="abrirModal()">➕ Nueva Cuenta</button>
        </div>
        <div class="card-body">
            <div id="tablaCuentas"></div>
        </div>
    </div>
</div>

<!-- Modal ABM -->
<div class="modal fade" id="modalCuenta" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="formCuenta">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="tituloModal">Nueva Cuenta Bancaria</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3">
          <input type="hidden" name="CuentaId" id="CuentaId">

          <div class="col-md-6">
            <label class="form-label">Banco <span class="text-danger">*</span></label>
            <input type="text" name="Banco" id="Banco" maxlength="26" autocomplete="off" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Cuenta <span class="text-danger">*</span></label>
            <input type="text" name="Cuenta" id="Cuenta" maxlength="20" autocomplete="off" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">CBU <span class="text-danger">*</span></label>
            <input type="text" name="CBU" id="CBU" maxlength="22" autocomplete="off" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Saldo <span class="text-danger">*</span></label>
            <input type="number" step="0.01" name="Saldo" id="Saldo" class="form-control"  maxlength="22" autocomplete="off" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Guardar</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
<script>
function cargarCuentas(pagina=1){
    $.get("cuentasbancarias_ajax.php",{accion:"listar",pagina:pagina},function(data){
        $("#tablaCuentas").html(data);
    });
}
function abrirModal(cuenta=null){
    if(cuenta){
        $("#tituloModal").text("Editar Cuenta Bancaria");
        for(const key in cuenta){
            $("#"+key).val(cuenta[key]);
        }
    } else {
        $("#tituloModal").text("Nueva Cuenta Bancaria");
        $("#formCuenta")[0].reset();
        $("#CuentaId").val("");
    }
    new bootstrap.Modal(document.getElementById('modalCuenta')).show();
}
$("#formCuenta").submit(function(e){
    e.preventDefault();
    $.post("cuentasbancarias_ajax.php",$(this).serialize()+"&accion=guardar",function(resp){
        alertify.success(resp);
        cargarCuentas();
        bootstrap.Modal.getInstance(document.getElementById('modalCuenta')).hide();
    }).fail(function(xhr){
        alertify.error("Error: " + xhr.responseText);
    });
});
function eliminarCuenta(id){
    alertify.confirm("¿Eliminar cuenta bancaria?","Esta acción no se puede deshacer",function(){
        $.post("cuentasbancarias_ajax.php",{accion:"eliminar",CuentaId:id},function(resp){
            alertify.success(resp);
            cargarCuentas();
        }).fail(function(xhr){
            alertify.error("Error: " + xhr.responseText);
        });
    },function(){});
}
$(document).ready(function(){ cargarCuentas(); });
</script>
</body>
</html>

