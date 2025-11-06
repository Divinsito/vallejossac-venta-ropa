$(function () {
    // Abrir modal para registrar pedido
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
    $(".btn_consultar").click(function (e) {
        e.preventDefault();
        window.location.href = "consultar_pedido.php";
    });

    // Abrir modal para actualizar pedido
    $(".reg_pedido .btn_actualizar").click(function (e) {
        e.preventDefault();
        let codped = $(this).closest(".reg_pedido").find(".codped").text().trim();
        $("#modal-body-actualizar").load(`actualizar_modal.php?codped=${codped}`, function (response, status, xhr) {
            if (status === "error") {
                $("#modal-body-actualizar").html('<div class="alert alert-danger">Error al cargar el formulario de actualización.</div>');
            }
        });
        $("#md_actualizar").modal("show");
    });

    // Mostrar Pedido en Modal
    $(".reg_pedido .btn_mostrar").click(function (e) {
        e.preventDefault();
        let codped = $(this).closest(".reg_pedido").find(".codped").text().trim();
        $("#modal-body-content").load(`mostrar_pedido.php?codped=${codped}`, function (response, status, xhr) {
            if (status === "error") {
                $("#modal-body-content").html('<div class="alert alert-danger">Error al cargar los datos del pedido</div>');
            }
        });
        $("#md_mostrar").modal("show");
    });

    // Borrar Pedido
    $(".reg_pedido .btn_borrar").click(function (e) {
        e.preventDefault();
        let codped = $(this).closest(".reg_pedido").find(".codped").text().trim();
        let cliente = $(this).closest(".reg_pedido").find("td:eq(2)").text().trim();
        $("#md_borrar .lbl_codped").text(codped);
        $("#md_borrar .lbl_cliente").text(cliente);
        $("#md_borrar .btn_borrar").attr("href", "../../controller/ctr_pedido.php?codped=" + codped);
        $("#md_borrar").modal("show");
    });

    // Consultar Pedido
    $("#frm_consultar_ped #txt_codped").focusout(function (e) {
        e.preventDefault();
        let codped = $(this).val();
        if (codped != "") {
            $.ajax({
                url: "../../controller/ctr_pedido.php",
                type: "POST",
                data: { codped: codped },
                success: function (rpta) {
                    let rp = JSON.parse(rpta);
                    if (rp) {
                        $(".nombre_cliente").html(rp.nombre_cliente);
                        $(".fecha_pedido").html(rp.fecha_pedido);
                        $(".estado").html(rp.estado);
                        $(".metodo_pago").html(rp.metodo_pago);
                        $(".total").html('S/ ' + parseFloat(rp.total).toFixed(2));
                    } else {
                        alert("El código " + codped + " no existe");
                        $("#txt_codped").val("");
                        let vacio = "&nbsp;";
                        $(".nombre_cliente, .fecha_pedido, .estado, .metodo_pago, .total").html(vacio);
                    }
                    $("#txt_codped").focus();
                }
            });
        }
    });

    // Filtrar Pedido
    $("#btn_filtrar_pedido").click(function (e) {
        e.preventDefault();
        let valor = $("#txt_valor").val().trim();
        if (valor != "") {
            $.post("../../controller/ctr_pedido.php", { valor: valor }, function (rpta) {
                $("#tabla_resultados").html(rpta);
            });
        } else {
            $("#tabla_resultados").html("");
            alert("Escriba un valor para filtrar...");
            $("#txt_valor").focus();
        }
    });


});