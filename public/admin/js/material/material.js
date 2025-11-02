$(document).ready(function () {
    $(".modal").on("hidden.bs.modal", function(){
        $("#material_form")[0].reset() 
    });
    console.log("ready from material");

    var table = $('#materialtable').DataTable({
        processing: true,
        serverSide: true,
        ajax: window.APP_URLS.material_get_data,
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });


    $("#Savematerial").on('click' , function(){
       if(valid_material() & valid_material_status()){
            var url = window.APP_URLS.materialStore ;
            $.ajax({
                type: "POST",
                url: url,
                data: $("#material_form").serialize(),
                success: function (response, textStatus, jqXHR) {
                    $("#message-pop-up").removeClass('alert-success alert-warning')
                   if(response.result){
                        $('#material_modal').modal('hide');
                        $("#material_form")[0].reset()
                        $("#material_id").val('');
                        $("#message-pop-up").attr('style' , 'display:block')
                        $("#message-pop-up").addClass('alert-success')
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none')
                        }, 3000);
                        table.draw();
                   }else{
                        $('#material_modal').modal('hide');
                        $("#material_form")[0].reset();
                        $("#material_id").val('');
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
    
    $(document).on('click' , '.edit_material' , function(){
        var material_id = $(this).data('id');
        var url = window.APP_URLS.material_edit_data.replace(':id' ,material_id);
        $.ajax({
            type: "GET",
            url: url,
            success: function (response, textStatus, jqXHR) {
                if(response.result){
                    $("input[name='material_status']").prop('checked', false);
                    $('#material_modal').modal('show');
                    $("#material_id").val(response.data.id);
                    $("#material_name").val(response.data.name);
                    $("input[name='material_status'][value='" + response.data.status + "']").prop('checked', true);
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

    $(document).on('click' , '.delete_material' , function(){
        var material_id = $(this).data('id');
        var url = window.APP_URLS.material_delete_data.replace(':id' , material_id);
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
    

    function valid_material(){
        if($("#material_name").val() == ''){
            $("#span_material").text("Enter Material This Filed is Required.")
            return false
        }else{
            $("#span_material").text("")
            return true;
        }
    }

   function valid_material_status() {
        // alert("11111111")
        if ($("input[name='material_status']:checked").length === 0) {
            $("#span_material_status").text("Please select a Material status.");
            return false;
        } else {
            $("#span_material_status").text(""); // Clear error message
            return true;
        }
    }
});