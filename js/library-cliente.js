$(function () {

    // Abrir modal para registrar cliente
    $(".btn_registrar_modal").click(function (e) {
        e.preventDefault();

        $("#modal-body-registrar").load("registrar_modal.php", function (response, status, xhr) {
            if (status === "error") {
                $("#modal-body-registrar").html('<div class="alert alert-danger">Error al cargar el formulario.</div>');
            }
        });

        $("#md_registrar").modal("show");
    });

    // Redirigir a la página de consulta
    $(".btn_consultar-client").click(function (e) {
        e.preventDefault();
        window.location.href = "consultar_cliente.php";
    });

    // Abrir modal para actualizar cliente
    $(".reg_cliente .btn_actualizar").click(function (e) {
        e.preventDefault();
        let codcli = $(this).closest(".reg_cliente").find(".codcli").text().trim();

        $("#modal-body-actualizar").load(`actualizar_modal.php?codcli=${codcli}`, function (response, status, xhr) {
            if (status === "error") {
                $("#modal-body-actualizar").html('<div class="alert alert-danger">Error al cargar el formulario de actualización.</div>');
            }
        });

        $("#md_actualizar").modal("show");
    });

    // Mostrar Cliente en Modal
    $(".reg_cliente .btn_mostrar").click(function (e) {
        e.preventDefault();
        let codcli = $(this).closest(".reg_cliente").find(".codcli").text().trim();

        $("#modal-body-content").load(`mostrar_modal.php?codcli=${codcli}`, function (response, status, xhr) {
            if (status === "error") {
                $("#modal-body-content").html('<div class="alert alert-danger">Error al cargar los datos del cliente.</div>');
            }
        });

        $("#md_mostrar").modal("show");
    });

    // Borrar Cliente
    $(".reg_cliente .btn_borrar").click(function (e) {
        e.preventDefault();
        let codcli = $(this).closest(".reg_cliente").find(".codcli").text().trim();
        let nombre = $(this).closest(".reg_cliente").find(".nombre").text().trim();
        let apellido = $(this).closest(".reg_cliente").find("td:eq(3)").text().trim();

        $("#md_borrar .lbl_codcli").text(codcli);
        $("#md_borrar .lbl_nombre").text(nombre);
        $("#md_borrar .lbl_apellido").text(apellido);
        $("#md_borrar .btn_borrar").attr("href", "../../controller/ctr_cliente.php?codcli=" + codcli);

        $("#md_borrar").modal("show");
    });

    // Evento focusout (perder el enfoque) del cuadro de texto de la página consultar_cliente.php
    $("#frm_consultar_cli #txt_codcli").focusout(function (e) {
        e.preventDefault();
        // Capturar el valor ingresado en el cuadro de texto
        let codcli = $(this).val();

        if (codcli != "") {
            // Implementar la consulta por medio de AJAX para JQuery
            $.ajax({
                url: "../../controller/ctr_cliente.php",
                type: "POST",
                data: { codcli: codcli },
                success: function (rpta) {
                    let rp = JSON.parse(rpta);

                    if (rp) {
                        $(".nombre").html(rp.nombre);
                        $(".apellido").html(rp.apellido);
                        $(".dni").html(rp.dni);
                        $(".email").html(rp.email);
                        $(".telefono").html(rp.telefono);
                        $(".direccion").html(rp.direccion);
                        $(".fecha_registro").html(rp.fecha_registro);
                    } else {
                        alert("El código " + codcli + " no existe");
                        $("#txt_codcli").val("");

                        let vacio = "&nbsp;";

                        $(".nombre").html(vacio);
                        $(".apellido").html(vacio);
                        $(".dni").html(vacio);
                        $(".email").html(vacio);
                        $(".telefono").html(vacio);
                        $(".direccion").html(vacio);
                        $(".fecha_registro").html(vacio);
                    }

                    $("#txt_codcli").focus();
                }
            });
        }
    });
    $(".btn-filtrar").click(function (e) {
        e.preventDefault();
        let valor = $("#txt_valor").val().trim();

        if (valor != "") {
            $.post("../../controller/ctr_cliente.php", { valor: valor }, function (rpta) {
                $("#tabla").html(rpta);
            });
        } else {
            $("#tabla").html("");
            alert("Escriba un valor para filtrar...");
            $("#txt_valor").focus();
        }
    });

});




