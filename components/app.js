$(document).ready(function () {
  function reload() {
    $.ajax({
      type: "GET",
      url: "render.php",
      dataType: "html",
      success: function (response) {
        $("#table").html(response);
      },
    });
  }
  reload();
  $("#save").click(function () {
    // for show when edit
    const id = $("#product_id").val();
    //  for save
    const name = $("#name").val();
    const price = $("#price").val();
    const quantity = $("#quantity").val();
    const formData = new FormData();
    formData.append("name", name);
    formData.append("price", price);
    formData.append("quantity", quantity);
    const imageFile = $("#image")[0].files[0];
    // for add image when add new
    if (imageFile && !id) {
      formData.append("image", imageFile);
    } else if (id) {
      formData.append("id", id);
      if (imageFile) {
        formData.append("image", imageFile);
      }
    }
    const url = id ? "update.php" : "insert.php";
    $.ajax({
      type: "POST",
      url: url,
      data: formData,
      contentType: false,
      processData: false,
      dataType: "html",
      success: function (response) {
        $("#staticBackdrop").modal("hide");
        $("#product_id").val("");
        $("#name").val("");
        $("#price").val("");
        $("#quantity").val("");
        $("#current_image").val("");
        $("#imagePreview").html("");
        reload();
      },
    });
  });
  $(document).on("click", ".delete-btn", function () {
    const id = $(this).data("id");
    if (confirm("Do you want to delete this product?")) {
      $.ajax({
        type: "POST",
        url: "delete.php",
        data: {
          id: id,
        },
        dataType: "html",
        success: function (response) {
          reload();
        },
      });
    }
  });
  $(document).on("click", ".update-btn", function () {
    $("#staticBackdrop").modal("show");
    $("#modalTitle").text("Update");
    $("#save").text("Update");
    const id = $(this).data("id");
    const name = $(this).data("name");
    const image = $(this).data("image");
    const price = $(this).data("price");
    const quantity = $(this).data("quantity");
    $("#product_id").val(id);
    $("#name").val(name);
    $("#price").val(price);
    $("#quantity").val(quantity);
    $("#current_image").val(image);
    $("#imagePreview").html(`<div class="d-flex flex-column">
        <img src="../uploads/${image}" style="width: 100px;" class="rounded-3" alt="">
        <smal>some smale img</smal>
        </div>`);
  });
});
