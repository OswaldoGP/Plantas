<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Tienda de Plantas - CRUD</title>
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Alertify -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css"/>

    <style>
        body {
            background-color: #f3e5f5;
            padding-top: 20px;
            padding-bottom: 20px;
        }
        .container {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #8e24aa;
            margin-bottom: 20px;
        }
        .btn-primary {
            background-color: #8e24aa;
            border-color: #8e24aa;
        }
        .btn-primary:hover {
            background-color: #6a1b9a;
        }
        .table th {
            background-color: #8e24aa;
            color: white !important;
        }
        .modal-header {
            background-color: #8e24aa;
            color: white;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1 class="text-center">
            <i class="fas fa-seedling"></i> Tienda de Plantas - Administración
        </h1>
        <hr>

        <div class="row mb-3">
            <div class="col-12">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addmodal">
                    <i class="fas fa-plus-circle"></i> Agregar Nueva Planta
                </button>
            </div>
        </div>

        <div id="tablaPlantas"></div>
    </div>

    <!-- Modal Agregar -->
    <div class="modal fade" id="addmodal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Nueva Planta</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="frmAgregar">
                        <div class="mb-3">
                            <label class="form-label">Nombre de la Planta</label>
                            <input type="text" class="form-control" name="nombre" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipo</label>
                            <input type="text" class="form-control" name="tipo" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Precio ($)</label>
                            <input type="number" step="0.01" class="form-control" name="precio" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" class="form-control" name="stock" required>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" id="btnAgregarPlanta">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Actualizar -->
    <div class="modal fade" id="updatemodal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Actualizar Planta</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <form id="frmActualizar">
                        <input type="hidden" id="id_planta" name="id_planta">

                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombreU" name="nombreU" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipo</label>
                            <input type="text" class="form-control" id="tipoU" name="tipoU" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Precio</label>
                            <input type="number" step="0.01" class="form-control" id="precioU" name="precioU" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" class="form-control" id="stockU" name="stockU" required>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-warning" id="btnActualizarPlanta">Actualizar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function () {
            cargarTabla();

            $("#btnAgregarPlanta").click(function () {
                let datos = $("#frmAgregar").serialize();
                $.post("php/insertar.php", datos, function (res) {
                    if (res == 1) {
                        $("#addmodal").modal("hide");
                        $("#frmAgregar")[0].reset();
                        cargarTabla();
                        alertify.success("Planta agregada");
                    } else alertify.error("Error al agregar");
                });
            });

            $("#btnActualizarPlanta").click(function () {
                let datos = $("#frmActualizar").serialize();
                $.post("php/actualizar.php", datos, function (res) {
                    if (res == 1) {
                        $("#updatemodal").modal("hide");
                        cargarTabla();
                        alertify.success("Planta actualizada");
                    } else alertify.error("Error al actualizar");
                });
            });
        });

        function cargarTabla() {
            $("#tablaPlantas").load("tabla.php");
        }

        function obtenerDatos(id) {
            $.post("php/obtenerRegistro.php", { idPlanta: id }, function (data) {
                let p = JSON.parse(data);
                $("#id_planta").val(p.id_planta);
                $("#nombreU").val(p.nombre);
                $("#tipoU").val(p.tipo);
                $("#precioU").val(p.precio);
                $("#stockU").val(p.stock);
                new bootstrap.Modal("#updatemodal").show();
            });
        }

        function eliminarPlanta(id) {
            alertify.confirm("Eliminar planta", "¿Seguro?",
                function () {
                    $.post("php/eliminar.php", { idPlanta: id }, function (res) {
                        if (res == 1) {
                            cargarTabla();
                            alertify.success("Planta eliminada");
                        }
                    });
                },
                function () { alertify.error("Cancelado"); }
            );
        }
    </script>

</body>
</html>
