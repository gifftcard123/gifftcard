function isJsonString(str) {
  try {
    JSON.parse(str);
  } catch {
    return false;
  }
  return true;
}


function metalTypeProduct(isset_var, category, sub_category, product_id, sell_with_category, metal_type) {

  let select_div_show = "#" + sell_with_category + "_product";

  $.ajax({
    type: "POST",
    url: "./ajax.php",
    data: isset_var + "=1&&category=" + category + "&&subcategory=" + sub_category + "&&product_id=" + product_id + "&&metal_type=" + metal_type,
    success: function (response) {
      console.log(response);

      $('#sample_product').html(response);
      $('#sample_product').show();

      $(function () {
        $(".img_Container").jqZoom({
          selectorWidth: 30,
          selectorHeight: 30,
          viewerWidth: 400,
          viewerHeight: 300
        });
      });

      if (sell_with_category == 'ring' && metal_type != '') {
        $('#country-name').show();
      } else {
        $('#country-name').hide();
      }

      let product_container = document.getElementById('product_container');

      var single_product_card = product_container.getElementsByClassName("single_product_card");

      for (let index = 0; index < single_product_card.length; index++) {
        // console.log(single_product_card[index].classList.contains('active'));

        single_product_card[index].addEventListener("click", function () {
          // console.log($(this).hasClass('active'));
          for (let i = 0; i < single_product_card.length; i++) {
            if (single_product_card[i].classList.contains('active')) {
              single_product_card[i].classList.remove('active')
            }
          }
          if ($(this).hasClass('active')) {
            $(this).removeClass('active');
          } else {
            $(this).addClass('active');
            let product_details = $(this).find('p');
            let sell_with_category_id = product_details[0].innerHTML;
            document.getElementById('sell_with_product_id').value = sell_with_category_id;
            let product_price = $(this).find('span');
            let price = product_price[0].innerHTML;
            document.getElementById('sell_with_product_price').value = price;
          }
        });
      }


      $('#size-system').click(function () {
        console.log();
        let size_system_id = $("#size-system").val();
        let isset_var = "isset_size_system";
        SizeSystem(isset_var, size_system_id);
      })
    }
  });
}



function SizeSystem(isset_var, size_system_id) {
  $.ajax({
    type: "POST",
    url: "./ajax.php",
    data: isset_var + "=1&&size_system_id=" + size_system_id,
    success: function (response) {
      $("#size").show();
      console.log(response);
      let size = document.getElementById('size');
      console.log(size);
      size.innerHTML = response;
    }
  });
}

function add_to_cart_data(formid, isset_var, error_box, event) {
  event.preventDefault();

  var form = document.getElementById(formid);
  var form_data = new FormData(form);
  form_data.append(isset_var, "1");



  $.ajax({
    url: "ajax.php",
    type: "POST",
    data: form_data,
    contentType: false,
    processData: false,
    success: function (data) {
      if (isJsonString(data)) {
        let response = JSON.parse(data);
        let status = response[0];
        if (status != "false") {
          window.location.href = 'cart.php';
        } else {
          $('#' + error_box).html(`<p class='text-danger' style='font-size: 12px;'>${response[1]}</p>`)
        }
      } else { }
      console.log(data);
    },
  });
}



function show_modal(modal_id) {
  $(modal_id).modal("show");
}


$(document).ready(function () {
  $("#whoShouldWearTab").click(function () {
    console.log($('#whoShouldWear'));
    console.log($('#whoShouldWear').hasClass("show") && $('#whoShouldWear').hasClass("active"));

  });
  // console.log($('#size-system'));
})





$(document).ready(function () {
  // Get the container element
  var catContainer = document.getElementById("category_container");
  // Get all buttons with class="btn" inside the container
  var single_category = catContainer.getElementsByClassName("single_category");
  for (var i = 0; i < single_category.length; i++) {
    // single Category Click Event Code Started 
    single_category[i].addEventListener("click", function () {
      let img_container = $('.img_container_for_selection');
      let img_caption = $('.img_caption_for_selection');
      // The Code To Select Only One Active Class in Sell Category
      for (let i = 0; i < img_caption.length; i++) {
        const element = img_caption[i];
        if (element.classList.contains('active')) {
          element.classList.remove('active');
        }
      }
      for (let i = 0; i < img_container.length; i++) {
        const element = img_container[i];
        if (element.classList.contains('active')) {
          element.classList.remove('active');
        }
      }
      // The Code To Active the Active Class Sell Category Color
      parent_container_sell_category = this;
      sell_category = parent_container_sell_category.children;
      for (let index = 0; index < sell_category.length; index++) {
        const element = sell_category[index];
        element.classList.toggle('active');
        let caption = element.classList.contains('img_caption_for_selection');
        if (caption) {
          $('#metal_type').hide();
          $('#country-name').hide();
          $("#size").hide();
          $('#sample_product').hide();
          let sell_with_product = element.innerHTML;
          let category = document.getElementById('category_id').value;
          let sub_cat_id = document.getElementById('sub_cat_id').value;
          let product_id = document.getElementById('product_id').value;
          document.getElementById('sell_with_category').value = sell_with_product;
          if (sell_with_product === 'loose') {
            let buy_now = document.getElementById('buy_now_btn');
            buy_now.disabled = false;
            $('#metal_type').hide();
            $('#country-name').hide();
            // $("#size").hide();
            $('#sample_product').hide();
          } else {
            let isset_var = 'isset_sell_with_category';
            $.ajax({
              type: "POST",
              url: "ajax.php",
              data: isset_var + "=1&&category=" + category + "&&subcategory=" + sub_cat_id + "&&product_id=" + product_id + "&&sell_with_category=" + sell_with_product,
              success: function (response) {
                $('#metal_type').show();
                select_metal_option.innerHTML = response;
                if (sell_with_product == 'ring') {
                  $('#country-name').on('change', '#size-system', function () {
                    let size_system = $(this).val();
                    $('#country_Name_heading').html(size_system);
                    $("#size").show();
                  });
                }
              }
            });
          }
        }
      }
    });
  }
  // <!-- ========== Rating Code Start Section ========== -->
  var star_rating_width = $('.fill-ratings span').width();
  $('.star-ratings').width(star_rating_width);
  // <!-- ========== Rating Code End Section ========== -->
});




function toast(msg) {
  // Get the snackbar DIV
  var x = document.getElementById("snackbar");

  // Add the "show" class to DIV
  x.className = "show";
  x.innerHTML = msg;
  // After 3 seconds, remove the show class from DIV
  setTimeout(function () {
    x.className = x.className.replace("show", "");
  }, 3000);
}


function change_quantity(variables) {
  $.ajax({
    url: "ajax.php",
    type: "POST",
    data: variables,
    success: function (response) {
      console.log(response);
      if (isJsonString(response)) {
        let json_response = JSON.parse(response);
        let status = json_response[0];
        if (status != "false") {
          $("#cart-reload").load(location.href + " #cart-reload");
          toast("Cart updated successfully");
        }
      }
    },
  });
}


function delete_from_cart(variables) {
  $.ajax({
    url: "ajax.php",
    type: "POST",
    data: variables,
    success: function (response) {
      if (isJsonString(response)) {
        let json_response = JSON.parse(response);
        let status = json_response[0];
        if (status != "false") {
          $("#cart-reload").load(location.href + " #cart-reload");
          toast("Cart updated successfully");
        }
      }
    },
  });
}




function uploadData(formid, isset_var, msg, btnbox, event) {
  event.preventDefault();

  let btn_box_data = document.getElementById(btnbox);
  let btn_box_html = btn_box_data.innerHTML;
  btn_box_data.innerHTML = `<img src='assets/images/loading.gif' width='30'>`;

  var form = document.getElementById(formid);
  var form_data = new FormData(form);
  form_data.append(isset_var, "1");

  let status_msg = document.getElementById(msg);

  $.ajax({
    url: "ajax.php",
    type: "POST",
    data: form_data,
    contentType: false,
    processData: false,
    success: function (data) {
      if (isJsonString(data)) {
        let response = JSON.parse(data);
        let status = response[0];
        let msg = response[1];
        let location = response[2];

        if (status == "false") {
          status_msg.innerHTML = `<div id='error-message'><p>${msg}</p></div>`;
          btn_box_data.innerHTML = btn_box_html;
          window.location.href = location;
        } else {
          status_msg.innerHTML = `<div id='success-message'><p>${msg}</p></div>`;
          btn_box_data.innerHTML = btn_box_html;
          form.reset();
          $("#user_register_sent_otp").addClass("d-none"),
          $("#email-otp-verification").removeClass("d-none").addClass("d-block")
        }
      } else {
        status_msg.innerHTML = `<div class='alert alert-danger pt-1 pb-1 pl-2 pr-2 mb-1' role='alert'>Task Incomplete</div>`;
        btn_box_data.innerHTML = btn_box_html;
      }
      console.log(data);
    },
  });
}




function send_mobile_otp(formid, isset_var, msg, btnbox, event) {
  event.preventDefault();

  let btn_box_data = document.getElementById(btnbox);
  let btn_box_html = btn_box_data.innerHTML;
  btn_box_data.innerHTML = `<img src='assets/images/loading.gif' width='30'>`;

  var form = document.getElementById(formid);
  var form_data = new FormData(form);
  form_data.append(isset_var, "1");

  let status_msg = document.getElementById(msg);

  let select_mobile = $('#country-code-select').val();



  $.ajax({
    url: "ajax.php",
    type: "POST",
    data: form_data,
    contentType: false,
    processData: false,
    success: function (data) {
      if (isJsonString(data)) {
        let response = JSON.parse(data);
        let status = response[0];
        let msg = response[1];

        if (status == "false") {
          status_msg.innerHTML = `<div id='error-message'><p>${msg}</p></div>`;
          btn_box_data.innerHTML = btn_box_html;
        } else {
          status_msg.innerHTML = `<div id='success-message'><p>${msg}</p></div>`;
          btn_box_data.innerHTML = btn_box_html;
          form.reset();

          $("#send-mobile-otp").addClass("d-none");
          if (select_mobile == 'INDIA') {
            $("#mobile-otp-verification")
              .removeClass("d-none")
              .addClass("d-block");
          } else {
            $("#send-email-otp").removeClass("d-none").addClass("d-block");
          }


        }
      } else {
        status_msg.innerHTML = `<div class='alert alert-danger pt-1 pb-1 pl-2 pr-2 mb-1' role='alert'>Task Incomplete</div>`;
        btn_box_data.innerHTML = btn_box_html;
      }
      console.log(data);
    },
  });
}

function verify_mobile_number(formid, isset_var, msg, btnbox, event) {
  event.preventDefault();

  let btn_box_data = document.getElementById(btnbox);
  let btn_box_html = btn_box_data.innerHTML;
  btn_box_data.innerHTML = `<img src='assets/images/loading.gif' width='30'>`;

  var form = document.getElementById(formid);
  var form_data = new FormData(form);
  form_data.append(isset_var, "1");

  let status_msg = document.getElementById(msg);

  $.ajax({
    url: "ajax.php",
    type: "POST",
    data: form_data,
    contentType: false,
    processData: false,
    success: function (data) {
      if (isJsonString(data)) {
        let response = JSON.parse(data);
        let status = response[0];
        let msg = response[1];
        let location = response[2];

        if (status == "false") {
          status_msg.innerHTML = `<div id='error-message'><p>${msg}</p></div>`;
          btn_box_data.innerHTML = btn_box_html;
          window.location.href = location;
        } else {
          status_msg.innerHTML = `<div id='success-message'><p>${msg}</p></div>`;
          btn_box_data.innerHTML = btn_box_html;
          form.reset();

          $("#send-email-otp").removeClass("d-none").addClass("d-block");
          $("#mobile-otp-verification")
            .removeClass("d-block")
            .addClass("d-none");
        }
      } else {
        status_msg.innerHTML = `<div class='alert alert-danger pt-1 pb-1 pl-2 pr-2 mb-1' role='alert'>Task Incomplete</div>`;
        btn_box_data.innerHTML = btn_box_html;
      }
      console.log(data);
    },
  });
}



function send_email_otp(formid, isset_var, msg, btnbox, event) {
  event.preventDefault();

  let btn_box_data = document.getElementById(btnbox);
  let btn_box_html = btn_box_data.innerHTML;
  btn_box_data.innerHTML = `<img src='assets/images/loading.gif' width='30'>`;

  var form = document.getElementById(formid);
  var form_data = new FormData(form);
  form_data.append(isset_var, "1");

  let status_msg = document.getElementById(msg);

  $.ajax({
    url: "ajax.php",
    type: "POST",
    data: form_data,
    contentType: false,
    processData: false,
    success: function (data) {
      if (isJsonString(data)) {
        let response = JSON.parse(data);
        let status = response[0];
        let msg = response[1];
        let location = response[2];

        if (status == "false") {
          status_msg.innerHTML = `<div id='error-message'><p>${msg}</p></div>`;
          btn_box_data.innerHTML = btn_box_html;
          window.location.href = location;
        } else {
          status_msg.innerHTML = `<div id='success-message'><p>${msg}</p></div>`;
          btn_box_data.innerHTML = btn_box_html;
          form.reset();

          $("#send-email-otp").addClass("hidden");
          $("#email_verify")
          .collapse('show');
        }
      } else {
        status_msg.innerHTML = `<div class='alert alert-danger pt-1 pb-1 pl-2 pr-2 mb-1' role='alert'>Task Incomplete</div>`;
        btn_box_data.innerHTML = btn_box_html;
      }
      console.log(data);
    },
  });
}

function verify_email_otp(formid, isset_var, msg, btnbox, event) {
  event.preventDefault();

  let btn_box_data = document.getElementById(btnbox);
  let btn_box_html = btn_box_data.innerHTML;
  btn_box_data.innerHTML = `<img src='assets/images/loading.gif' width='30'>`;

  var form = document.getElementById(formid);
  var form_data = new FormData(form);
  form_data.append(isset_var, "1");

  let status_msg = document.getElementById(msg);

  $.ajax({
    url: "ajax.php",
    type: "POST",
    data: form_data,
    contentType: false,
    processData: false,
    success: function (data) {
      if (isJsonString(data)) {
        let response = JSON.parse(data);
        let status = response[0];
        let msg = response[1];
        let location = response[2];

        if (status == "false") {
          status_msg.innerHTML = `<div id='error-message'><p>${msg}</p></div>`;
          btn_box_data.innerHTML = btn_box_html;
          window.location.href = location;
        } else {
          status_msg.innerHTML = `<div id='success-message'><p>${msg}</p></div>`;
          btn_box_data.innerHTML = btn_box_html;
          form.reset();
          window.location.href = "checkout.php";
        }
      } else {
        status_msg.innerHTML = `<div class='alert alert-danger pt-1 pb-1 pl-2 pr-2 mb-1' role='alert'>Task Incomplete</div>`;
        btn_box_data.innerHTML = btn_box_html;
      }
      console.log(data);
    },
  });
}

function user_login(formid, isset_var, msg, btnbox, event) {
  event.preventDefault();

  let btn_box_data = document.getElementById(btnbox);
  let btn_box_html = btn_box_data.innerHTML;
  btn_box_data.innerHTML = `<img src='assets/images/loading.gif' width='30'>`;

  var form = document.getElementById(formid);
  var form_data = new FormData(form);
  form_data.append(isset_var, "1");

  let status_msg = document.getElementById(msg);
  $.ajax({
    url: "ajax.php",
    type: "POST",
    data: form_data,
    contentType: false,
    processData: false,
    success: function (data) {
        if (isJsonString(data)) {
            let response = JSON.parse(data);
            let status = response[0];
            let msg = response[1];
            let location = response[2];

            // Handling success and failure
            if (status === "false") {
                status_msg.innerHTML = `<div id='error-message'><p>${msg}</p></div>`;
                btn_box_data.innerHTML = btn_box_html;
            } else {
                status_msg.innerHTML = `<div id='success-message'><p>${msg}</p></div>`;
                btn_box_data.innerHTML = btn_box_html;
                form.reset();
                
                // Hide the first step and show the second step
               $("#user_login_sent_otp").addClass("d-none"),
               $("#user_login_veri_otp").removeClass("d-none").addClass("d-block")
            }
        } else {
            status_msg.innerHTML = `<div class='alert alert-danger pt-1 pb-1 pl-2 pr-2 mb-1' role='alert'>Task Incomplete</div>`;
            btn_box_data.innerHTML = btn_box_html;
        }
    },
});

}

function user_login_otp_verification(formid, isset_var, msg, btnbox, event) {
  event.preventDefault();

  let btn_box_data = document.getElementById(btnbox);
  let btn_box_html = btn_box_data.innerHTML;
  btn_box_data.innerHTML = `<img src='assets/images/loading.gif' width='30'>`;

  var form = document.getElementById(formid);
  var form_data = new FormData(form);
  form_data.append(isset_var, "1");

  let status_msg = document.getElementById(msg);

  $.ajax({
    url: "ajax.php",
    type: "POST",
    data: form_data,
    contentType: false,
    processData: false,
    success: function (data) {
      if (isJsonString(data)) {
        let response = JSON.parse(data);
        let status = response[0];
        let msg = response[1];
        let location = response[2];

        if (status == "false") {
          status_msg.innerHTML = `<div id='error-message'><p>${msg}</p></div>`;
          btn_box_data.innerHTML = btn_box_html;
          window.location.href = location;
        } else {
          status_msg.innerHTML = `<div id='success-message'><p>${msg}</p></div>`;
          btn_box_data.innerHTML = btn_box_html;
          form.reset();

          window.location.href = "checkout.php";

        }
      } else {
        status_msg.innerHTML = `<div class='alert alert-danger pt-1 pb-1 pl-2 pr-2 mb-1' role='alert'>Task Incomplete</div>`;
        btn_box_data.innerHTML = btn_box_html;
      }
    },
  });
}


function resend_otp(isset, resend) {
  let resend_btn = document.getElementById(resend);
  resend_btn.innerHTML = "<img src='assets/images/loading.gif' width='30'>";
  $.ajax({
    type: "POST",
    url: "ajax.php",
    data: isset + "=1",
    success: function (response) {
      resend_btn.innerHTML = "Resend";
    }
  });
}


$("#show_add_shipping_address").on("click", function () {
  $("#shipping-address-form").toggleClass("d-none");
});




function delete_shipping_address(variables) {
  $.ajax({
    type: "POST",
    url: "ajax.php",
    data: variables,
    success: function (response) {
      if (isJsonString(response)) {
        let json_response = JSON.parse(response);
        let status = json_response[0];
        let msg = json_response[1];
        if (status != "false") {
          $("#all_shipping_address_row").load(
            location.href + " #all_shipping_address_row"
          );
          toast(msg);
        } else {
          $("#all_shipping_address_row").load(
            location.href + " #all_shipping_address_row"
          );
          toast(msg);
        }
      }
    },
  });
}

function edit_shipping_address(variables) {
  $.ajax({
    type: "POST",
    url: "ajax.php",
    data: variables,
    success: function (response) {
      console.log(response);
      $("#update-shipping-modal").modal("show");
      $("#edit-shipping-address").html(response);
    },
  });
}




function live_search(input_val) {
  $('.search-result').removeClass('d-none')
  if (input_val != '') {
    $.ajax({
      url: 'search.php',
      type: 'post',
      data: ({
        isset_search: input_val
      }),
      success: function (data) {
        $('.search-result ul').html(data);
      }
    })
  } else {
    $('.search-result').addClass('d-none')
  }
}

$('#placeOrderBtn').click(function(e){
    e.preventDefault();
    $('#orderMsg').html('Placing order...');
    $.ajax({
        url: 'ajax.php',
        type: 'POST',
        data: { ajax_checkout: 1 },
        dataType: 'json',
        success: function(res){
            if(res[0] === 'true'){
                $('#orderMsg').html('<span style="color:green;">'+res[1]+'</span>');
                window.location.href = res[2]; // Redirect to order-success.php
            } else {
                $('#orderMsg').html('<span style="color:red;">'+res[1]+'</span>');
            }
        },
        error: function(){
            $('#orderMsg').html('<span style="color:red;">Server error. Try again.</span>');
        }
    });
});

