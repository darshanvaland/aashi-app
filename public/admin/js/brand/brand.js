$(document).ready(function () {
    console.log("ready from brand");
    $(".modal").on("hidden.bs.modal", function(){
        $("#brand_form")[0].reset() 
    }); 
    var table = $('#brandtable').DataTable({
        processing: true,
        serverSide: true,
        ajax: window.APP_URLS.brand_get_data,
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });


    $("#Savebrand").on('click' , function(){
       if(valid_brand() & valid_brand_status()){
            var url = window.APP_URLS.brandStore ;
            $.ajax({
                type: "POST",
                url: url,
                data: $("#brand_form").serialize(),
                success: function (response, textStatus, jqXHR) {
                    $("#message-pop-up").removeClass('alert-success alert-warning')
                   if(response.result){
                        $('#brand_modal').modal('hide');
                        $("#brand_form")[0].reset();
                        $("#brand_id").val('');
                        $("#message-pop-up").attr('style' , 'display:block')
                        $("#message-pop-up").addClass('alert-success')
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none')
                        }, 3000);
                        table.draw();
                   }else{
                        $('#brand_modal').modal('hide');
                        $("#brand_form")[0].reset()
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
    
    $(document).on('click' , '.edit_brand' , function(){
        var brand_id = $(this).data('id');
        var url = window.APP_URLS.brand_edit_data.replace(':id' , brand_id);
        $.ajax({
            type: "GET",
            url: url,
            success: function (response, textStatus, jqXHR) {
                if(response.result){
                    $("input[name='brand_status']").prop('checked', false);
                    $('#brand_modal').modal('show');
                    $("#brand_id").val(response.data.id);
                    $("#brand_name").val(response.data.name);
                    $("input[name='brand_status'][value='" + response.data.status + "']").prop('checked', true);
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

    $(document).on('click' , '.delete_brand' , function(){
        var brand_id = $(this).data('id');
        var url = window.APP_URLS.brand_delete_data.replace(':id' , brand_id);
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
    

    function valid_brand(){
        if($("#brand_name").val() == ''){
            $("#span_brand").text("Enter Brand This Filed is Required.")
            return false
        }else{
            $("#span_brand").text("")
            return true;
        }
    }

   function valid_brand_status() {
        // alert("11111111")
        if ($("input[name='brand_status']:checked").length === 0) {
            $("#span_brand_status").text("Please select a Brand status.");
            return false;
        } else {
            $("#span_brand_status").text(""); // Clear error message
            return true;
        }
    }
});