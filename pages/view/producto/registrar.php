<!DOCTYPE html>
<html lang="es">
<?php

$route = "../../../";
$title = "Registrar Producto";

include("../../template/header.php");
include("../../template/loadclase.php");;

$crud_mar = new CRUDMarca();
$crud_cat = new CRUDCategoria();

$rs_marcas = $crud_mar->ListarMarca();
$rs_categorias = $crud_cat->ListarCategoria();
?>

<body>
    <?php include("../../template/menubar.php"); ?>
    <div class="container">
        <header class="my-4">
            <h1><i class="fas fa-plus-circle"></i> <?= $title ?></h1>
        </header>

        <section>
            <article>

                <div class="card shadow-sm col-md-10 col-lg-8 mx-auto">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Formulario de Registro</h5>
                        <a href="listar.php" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Regresar
                        </a>
                    </div>
                    <div class="card-body">

                        <form action="../../controller/ctr_grabar_prod.php" method="POST" id="form_reg_prod">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="txt_cod_prod" class="form-label">Código:</label>
                                        <input type="text" id="txt_cod_prod" name="txt_cod_prod" class="form-control" maxlength="5" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="txt_stk" class="form-label">Stock disponible:</label>
                                        <input type="number" id="txt_stk" name="txt_stk" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="cbo_cod_mar" class="form-label">Marca:</label>
                                        <select id="cbo_cod_mar" name="cbo_cod_mar" class="form-select" required>
                                            <option value="">-- Seleccione --</option>
                                            <?php foreach ($rs_marcas as $marca) { ?>
                                                <option value="<?= $marca->codigo_marca ?>"><?= $marca->marca ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="txt_prod" class="form-label">Nombre:</label>
                                        <input type="text" id="txt_prod" name="txt_prod" class="form-control" maxlength="40" required>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="txt_cst" class="form-label">Costo (S/):</label>
                                            <input type="number" step="0.01" id="txt_cst" name="txt_cst" class="form-control" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="txt_gnc" class="form-label">% Ganancia:</label>
                                            <input type="number" step="0.01" id="txt_gnc" name="txt_gnc" class="form-control" placeholder="Ej: 20" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="cbo_cod_cat" class="form-label">Categoría:</label>
                                        <select id="cbo_cod_cat" name="cbo_cod_cat" class="form-select" required>
                                            <option value="">-- Seleccione --</option>
                                            <?php foreach ($rs_categorias as $categoria) { ?>
                                                <option value="<?= $categoria->codigo_categoria ?>"><?= $categoria->categoria ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <hr>

                            <div class="text-end">
                                <button type="submit" name="btn_registar_prod" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Grabar Información
                                </button>
                                <a href="listar.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Regresar
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </article>
        </section>

        <?php include("../../template/footer.php"); ?>
    </div>
</body>

</html>