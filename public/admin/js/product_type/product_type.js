$(document).ready(function () {
    console.log("ready from product_type");
    $(".modal").on("hidden.bs.modal", function(){
        $("#product_type_form")[0].reset() 
    });
    var table = $('#product_typetable').DataTable({
        processing: true,
        serverSide: true,
        ajax: window.APP_URLS.product_type_get_data,
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });


    $("#Saveproduct_type").on('click' , function(){
       if(valid_product_type() & valid_product_type_status()){
            var url = window.APP_URLS.product_typeStore ;
            $.ajax({
                type: "POST",
                url: url,
                data: $("#product_type_form").serialize(),
                success: function (response, textStatus, jqXHR) {
                    $("#message-pop-up").removeClass('alert-success alert-warning')
                   if(response.result){
                        $('#product_type_modal').modal('hide');
                        $("#product_type_form")[0].reset()
                         $("#product_type_id").val('');
                        $("#message-pop-up").attr('style' , 'display:block')
                        $("#message-pop-up").addClass('alert-success')
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none')
                        }, 3000);
                        table.draw();
                   }else{
                        $('#product_type_modal').modal('hide');
                        $("#product_type_form")[0].reset();
                         $("#product_type_id").val('');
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
       }else{
           return false
       }
       
    })
    
    $(document).on('click' , '.edit_product_type' , function(){
        var product_type_id = $(this).data('id');
        var url = window.APP_URLS.product_type_edit_data.replace(':id' ,product_type_id);
        $.ajax({
            type: "GET",
            url: url,
            success: function (response, textStatus, jqXHR) {
                if(response.result){
                    $("input[name='product_type_status']").prop('checked', false);
                    $('#product_type_modal').modal('show');
                    $("#product_type_id").val(response.data.id);
                    $("#product_type_name").val(response.data.name);
                    $("input[name='product_type_status'][value='" + response.data.status + "']").prop('checked', true);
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

    $(document).on('click' , '.delete_product_type' , function(){
        var product_type_id = $(this).data('id');
        var url = window.APP_URLS.product_type_delete_data.replace(':id' , product_type_id);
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
    

    function valid_product_type(){
        if($("#product_type_name").val() == ''){
            $("#span_product_type").text("Enter product type This Filed is Required.")
            return false
        }else{
            $("#span_product_type").text("")
            return true;
        }
    }

   function valid_product_type_status() {
        // alert("11111111")
        if ($("input[name='product_type_status']:checked").length === 0) {
            $("#span_product_type_status").text("Please select a product type status.");
            return false;
        } else {
            $("#span_product_type_status").text(""); // Clear error message
            return true;
        }
    }
});