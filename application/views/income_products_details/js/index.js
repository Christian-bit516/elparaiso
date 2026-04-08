function destroy_datatable_income() {
  $("#datatables-income").dataTable().fnDestroy();
}

function refresh_datatable_income() {
  $("#datatables-income").DataTable().ajax.reload();
}

// -- Sin Uso
function load_datatable_income() {
  destroy_datatable_income();
  let dataTable = $("#datatables-income").DataTable({
    ajax: {
      url: BASE_URL + "",
      cache: false,
    },
    columns: [{ data: "first_name" }],
    // dom: functions.head_datatable(),
    // buttons: functions.custom_buttons_datatable([0,1], '#create_user_modal'), // -- Number of columns
    language: {
      url: BASE_URL + "public/assets/json/languaje-es.json",
    },
  });

  // --
  dataTable.on("xhr", function () {
    // --
    var data = dataTable.ajax.json();
    // --
    functions.toast_message(data.type, data.msg, data.status);
  });
}

function destroy_datatable_income_products() {
  $("#datatables-income-products").dataTable().fnDestroy();
}

function refresh_datatable_income_products() {
  $("#datatables-income-products").DataTable().ajax.reload();
}

// --Carga Productos
function load_datatable_income_products() {
  destroy_datatable_income_products();
  let dataTable = $("#datatables-income-products").DataTable({

    ajax: {
      url: BASE_URL + "Product/get_product",
      cache: false,
    },
    columns: [
      {
        class: "center",
        render: function (data, type, row) {
          return (
            '<button class="btn btn-sm btn-info btn-round btn-icon btn_add" data-process-key="' +
            row.id_product +
            '">' +
            feather.icons["plus"].toSvg({ class: "font-small-4" }) +
            "</button>"
          );
        },
      },
      { data: "product_sku" },
      { data: "product_name" },
      { data: "product_description" },
    ],
    // dom: functions.head_datatable(),
    // buttons: functions.custom_buttons_datatable([2], '#create_product_modal'), // -- Number of columns
    language: {
      url: BASE_URL + "public/assets/json/languaje-es.json",
    },
  });

    dataTable.on("xhr", function () {
    var data = dataTable.ajax.json();
    functions.toast_message(data.type, data.msg, data.status);
  });
}

// --Campo Nombre Cliente
function get_name() {
  // --
  $.ajax({
    url: BASE_URL + "Clients/get_name",
    type: "GET",
    dataType: "json",
    contentType: false,
    processData: false,
    cache: false,
    beforeSend: function () {
      
    },
    success: function (data) {
      // --
      if (data.status === "OK") {
        
        // --
        var html = '<option value="">Seleccionar</option>';
        // --
        data.data.forEach((element) => {
          html +=
            '<option value="' +
            element.id +
            '">' +
            element.name +
            "</option>";
        });
        // -- Set values for select
        $("#create_income_products_details_form :input[name=name]").html(html);
      }
    },
  });
}

// -- Campo Voucher
function get_voucher_type() {
  // --
  $.ajax({
    url: BASE_URL + "Main/get_voucher_type",
    type: "GET",
    dataType: "json",
    contentType: false,
    processData: false,
    cache: false,
    beforeSend: function () {
      
    },
    success: function (data) {
      // --
      if (data.status === "OK") {
        // --
        var html = '<option value="">Seleccionar</option>';
        // --
        data.data.forEach((element) => {
          html +=
            '<option value="' +
            element.id +
            '">' +
            element.description +
            "</option>";
        });
        // -- Set values for select
        $("#create_income_products_details_form :input[name=vt_description]").html(html);
      }
    },
  });
}

// -- Campo Tipo-Pago
function get_payment_type() {
  // --
  $.ajax({
    url: BASE_URL + "Main/get_payment_type",
    type: "GET",
    dataType: "json",
    contentType: false,
    processData: false,
    cache: false,
    beforeSend: function () {
      
    },
    success: function (data) {
      // --
      if (data.status === "OK") {
        // --
        var html = '<option value="">Seleccionar</option>';
        // --
        data.data.forEach((element) => {
          html +=
            '<option value="' +
            element.id +
            '">' +
            element.description +
            "</option>";
        });
        // -- Set values for select
        $("#create_income_products_details_form :input[name=pt_description]").html(html);
      }
    },
  });
}

// Campos payment - shape
function get_payment_shape() {
  $.ajax({
      url: BASE_URL + "Main/get_payment_shape",  
      type: "GET",
      dataType: "json",
      contentType: false,
      processData: false,
      cache: false,
      beforeSend: function () {
        
      },
      success: function (data) {
          if (data.status === "OK") {
              var html = '<option value="">Seleccionar</option>';
              data.data.forEach((element) => {
                  html += '<option value="' + element.id + '">' + element.description + "</option>";
              });
              // Set valores para el select
              $("#create_income_products_details_form :input[name=pm_description]").html(html);
          }
      },
      error: function (xhr, status, error) {
          console.error("Error al obtener los datos de formas de pago: " + error);
      }
  });
}

//---------------------------------ESTO ES PARA INGRESAR EL AGREGAR PRODUCTO--------------------------------
//--sirve para que al precionar baje el producto - IMPORTANTE
$(document).on("click", ".btn_add", function () {
  // --
  let value = $(this).attr("data-process-key");
  // --
  let params = { id_product: value };
  // --
  $.ajax({
    url: BASE_URL + "Product/get_product_by_id",
    type: "GET",
    data: params,
    dataType: "json",
    contentType: false,
    processData: true,
    cache: false,
    beforeSend: function () {
     // console.log("Cargando...");
    },
    success: function (data) {
      if (data.status === "OK") {
        let item = data.data;
        let productRow = $(`tr[data-product-id="${item.id_product}"]`);
  
        if (productRow.length > 0) {
          // Si el producto ya existe, aumentar la cantidad
          let quantityInput = productRow.find(".product-quantity");
          let newQuantity = parseInt(quantityInput.val()) + 1;
          quantityInput.val(newQuantity);
          calcularSubtotal(quantityInput); // Recalcular subtotal
        } else {
          // Si el producto no está en la tabla, agregar una nueva fila
          $("#add_products").append(getHtml(item));
          calcularSubtotal();
        }
      }
    },
  });
});


function getHtml(item) {
  var stock = 1;
  var purchase_price = parseFloat(item.product_price) || 0;;
  var subtotal = stock * purchase_price;
  var soles = subtotal.toLocaleString("es-PE", {
    style: "currency",
    currency: "PEN",
  });
  return ` <tr class="text-center" data-product-id="${item.id_product}">
    <td><button class="btn btn-danger btn-delete-product"><i class="fa fa-x"></i></button></td>
    <td class="product-name">${item.product_name}</td>
    <td><input type="number" name="stock[]" value="${stock}" 
    class="form-control form-control-sm product-quantity" 
    style="width:70px; min-width:70px; max-width:70px;" 
    oninput="calcularSubtotal(this)">
    </td>
    <td>
    <input type="number"
    name="price[]"
    value="${purchase_price}"
    class="form-control form-control-sm product-price-input"
    style="width:80px;"
    step="0.01"
    oninput="calcularSubtotal(this)">
</td>
    <td><span class="subtotal product-subtotal" data-value="${subtotal}">${soles}</span></td>
    </tr>`;
}

function calcularSubtotal(element) {
    var row = $(element).closest("tr");

    var stock = parseFloat(row.find('input[name="stock[]"]').val()) || 0;
    var purchasePrice = parseFloat(row.find('input[name="price[]"]').val()) || 0;

    var subtotal = stock * purchasePrice;

    row.find("span.subtotal").text("S/" + subtotal.toFixed(2));
    row.find("span.subtotal").attr("data-value", subtotal.toFixed(2));
}


$(document).ready(function () {
  $("#btn_guardar_product").click(function (event) {
      let formData = {
          id_client: $("select[name='name']").val(), // Cliente
          id_voucher_type: $("select[name='vt_description']").val(),
          id_payment_type: $("select[name='pt_description']").val(), 
          id_payment_shape: $("select[name='pm_description']").val(), 
          series: $("input[name='series']").val(),
          number_serial: $("input[name='number_serial']").val(),
          expiration_date: $("input[name='expiration_date']").val()
      };
      $.ajax({
          url: BASE_URL + "Income_Products/create_income_products",
          type: "POST",
          data: JSON.stringify(formData),
          contentType: "application/json",
          dataType: "json",
          success: function (response) {
              if (response.status === "OK") {
                  let insertedId = response.id; 
                  enviarProductos(insertedId); 
              } else {
                  alert("Error al guardar los datos: " + response.msg);
              }
          },
          error: function (xhr, status, error) {
              console.error("Error en la petición AJAX:", error);
          }
      });
  });
});

function enviarProductos(idIngreso) {
  let productos = [];

  $("#add_products tr").each(function () {
    let productId = $(this).attr("data-product-id");
    let stock = parseInt($(this).find('input[name="stock[]"]').val()) || 0;
    let purchasePrice = parseFloat($(this).find(".purchase-price").attr("data-value")) || 0;
    let subtotal = parseFloat($(this).find(".subtotal").attr("data-value")) || 0;

    if (productId && stock > 0 && purchasePrice > 0 && subtotal > 0) {
        productos.push({
            id_income_products: idIngreso,
            id_product: productId, 
            quantity: stock, 
            subtotal: subtotal, 
            full_purchase: purchasePrice 
        });
    }
  });

  if (productos.length > 0) {
      $.ajax({
          url: BASE_URL + "Income_Products/create_income_products_details",
          type: "POST",
          data: JSON.stringify({ productos }),
          contentType: "application/json",
          dataType: "json",
          success: function (response) {
              if (response.status === "OK") {
                  Swal.fire({
                      icon: "success",
                      title: "Compra registrada",
                      text: "Los productos han sido guardados exitosamente."
                  }).then(() => {
                      window.location.href = BASE_URL + "Income_Products/index.php";
                  });
              } else {
                  Swal.fire({
                      icon: "error",
                      title: "Error",
                      text: response.msg
                  });
                  if (response.data && response.data.error_log) {
                      console.error(" Error en el servidor:", response.data.error_log);
                  }
              }
          },
          error: function (xhr, status, error) {
              console.error("Error en la petición AJAX de productos:", error);
              console.error("Respuesta del servidor:", xhr.responseText);
              alert("Ocurrió un error al guardar los productos. Ver consola.");
          }
      });
  } else {
      alert("No hay productos para guardar.");
  }
}

$(document).on("click", ".btn-delete-product", function () {
  // Delete the row corresponding to the button "x" clicked
  $(this).closest("tr").remove();
});

load_datatable_income();
load_datatable_income_products();
get_payment_type();
get_payment_shape();
get_name();
get_voucher_type();

