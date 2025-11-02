$(document).ready(function () {
    $(".modal").on("hidden.bs.modal", function(){
        $("#banner_form")[0].reset() 
        $("#preview_banner_image").hide();
    });
    console.log("Banner JS Loaded");

    var table = $('#bannerTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: window.APP_URLS.getBannersData,
        columns: [
            { data: 'id', name: 'id' },
            { data: 'banner_title', name: 'banner_title' },
            { data: 'banner_status', name: 'banner_status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });


    $("#SaveBanner").on("click", function () {
        
        if(valid_banner_button_text() & valid_banner_title() & valid_banner_sub_title() & valid_banner_status() & validateAndPreviewImage() & valid_banner_offer_text()){
            var id = $("#banner_id").val();
            if (id) {   
                var url = window.APP_URLS.bannerUpdate.replace(':id', id);
            }else{
                var url = window.APP_URLS.bannerStore;
            }
            var formData = new FormData($("#banner_form")[0]);
            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                contentType: false,
                processData: false,
                success: function (response) {
                    $("#message-pop-up").removeClass('alert-success alert-warning')
                    if (response.result) {
                        $("#banner_form")[0].reset();
                        $("#banner_id").val("");
                        $("#span_banner_image").text("");
                        $("#preview_banner_image").hide();
                        $("#banner_modal").modal("hide");
                        $("#message-pop-up").attr('style' , 'display:block')
                        $("#message-pop-up").addClass('alert-success')
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none')
                        }, 3000);
                        table.draw();
                    }else{
                        $("#banner_form")[0].reset();
                        $("#span_banner_image").text("");
                        $("#banner_id").val("");

                        $("#preview_banner_image").hide();
                        $("#banner_modal").modal("hide");
                        $("#message-pop-up").attr('style' , 'display:block')
                        $("#message-pop-up").addClass('alert-warning')
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none')
                        }, 3000);
                    }
                },
                error: function (xhr, status, error) {
                    if (xhr.status == 422) {
                        var errors = xhr.responseJSON.errors;
                    }
                }
            });
        }
    });

    $(document).on('click' , '.edit_banners' , function(){
        var banner_id = $(this).data('id');
        var url = window.APP_URLS.editBanners.replace(':id' , banner_id);
        $.ajax({
            type: "GET",
            url: url,
            success: function (response, textStatus, jqXHR) {
                if(response.result){
                    $("input[name='banner_status']").prop('checked', false);
                    $('#banner_modal').modal('show');
                    $("#banner_id").val(response.data.id);
                    $("#category_name").val(response.data.name);
                    $("#banner_sub_title").val(response.data.banner_subtitle);
                    $("#banner_button_text").val(response.data.banner_button_text);
                    $("#banner_offer_text").val(response.data.banner_offer_text);
                    $("#banner_title").val(response.data.banner_title);
                    if(response.data.banner_image){
                        $("#preview_banner_image").show();
                        $("#preview_banner_image").attr("src", response.data.banner_image);
                    }
                    $("input[name='banner_status'][value='" + response.data.banner_status + "']").prop('checked', true);
                }else{
                    $("#message-pop-up").attr('style' , 'display:block')
                    $("#message-pop-up").addClass('alert-warning')
                    $("#success-message").html(response.message);
                    setTimeout(() => {
                        $("#message-pop-up").attr('style' , 'display:none')
                    }, 3000);
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.table(jqXHR)
            }
        });
    })

    $(document).on('click' , '.delete_banners' , function(){
        var banner_id = $(this).data('id');
        var url = window.APP_URLS.banners_delete_data.replace(':id' , banner_id);
        var confrim_delete = confirm("Are You Sure want To Delete?");
        if(confrim_delete){
            $.ajax({
                type: "Delete",
                url: url,
                headers: {
                    'X-CSRF-TOKEN': window.APP_URLS.csrfToken
                },
                success: function (response, textStatus, jqXHR) {
                    if(response.result){
                        $("#message-pop-up").attr('style' , 'display:block')
                        $("#message-pop-up").addClass('alert-success')
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none')
                        }, 3000);
                        table.draw();
                    }else{
                        $("#message-pop-up").attr('style' , 'display:block')
                        $("#message-pop-up").addClass('alert-warning')
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none')
                        }, 3000);
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.table(jqXHR)
                }
            });
        }
        
    })

    function valid_banner_title(){
        if ($("#banner_title").val() == "") {
            $("#span_banner_titile").text("Please enter banner title");
            return false;
        }else{
            $("#span_banner_titile").text("");
            return true;
        }
    }
    function valid_banner_sub_title(){
        if ($("#banner_sub_title").val() == "") {
            $("#span_banner_sub_title").text("Please enter banner sub title");
            return false;
        }else{
            $("#span_banner_sub_title").text("");
            return true;
        }
    }

    function valid_banner_button_text(){
        if ($("#banner_button_text").val() == "") {
            $("#span_banner_button_text").text("Please enter banner button text");
            return false;
        }else{
            $("#span_banner_button_text").text("");
            return true;
        }
    }
   
    function valid_banner_offer_text(){
        if ($("#banner_offer_text").val() == "") {
            $("#span_banner_offer_text").text("Please enter banner offer text");
            return false;
        }else{
            $("#span_banner_offer_text").text("");
            return true;
        }
    }

    function valid_banner_status(){
        if ($("input[name='banner_status']:checked").length == 0) {
            $("#span_banner_status").text("Please select banner status");
            return false;
        }else{
            $("#span_banner_status").text("");
            return true;
        }
    }
    
});
    function validateAndPreviewImage() {
        const input = document.getElementById("banner_image");
        const file = input.files[0];
        const errorSpan = document.getElementById("span_banner_image");
        const previewImg = document.getElementById("preview_banner_image");
        const bannerId = document.getElementById("banner_id")?.value;
        // Check if file selected
        if (bannerId && !file) {
            errorSpan.innerText = "";
            return true; // allow update without new image
        }
        if (!file) {
            errorSpan.innerText = "Banner image is required.";
            previewImg.style.display = "none";
            return false;
        }

        if (!file.type.startsWith("image/")) {
            errorSpan.innerText = "Only image files are allowed.";
            input.value = ""; // reset input
            previewImg.style.display = "none";
            return false;
        }

        // Show image preview
        const reader = new FileReader();
        reader.onload = function (e) {
            previewImg.src = e.target.result;
            previewImg.style.display = "block";
            errorSpan.innerText = "";
        }
        reader.readAsDataURL(file);
        return true;
    }