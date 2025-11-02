$(document).ready(function () {

    $(".modal").on("hidden.bs.modal", function(){
        $("#sub_category_form")[0].reset() 
    });
    console.log("ready from sub category");

    var table = $('#sub_categorytable').DataTable({
        processing: true,
        serverSide: true,
        ajax: window.APP_URLS.sub_category_get_data,
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });


    $("#SaveSubCategory").on('click' , function(){
       if(valid_sub_category() & valid_sub_category_status() & valid_gst_percentage()){
            var url = window.APP_URLS.subcategoryStore ;
            $.ajax({
                type: "POST",
                url: url,
                data: $("#sub_category_form").serialize(),
                success: function (response, textStatus, jqXHR) {
                    $("#message-pop-up").removeClass('alert-success alert-warning')
                   if(response.result){
                        $('#sub_category_modal').modal('hide');
                        $("#sub_category_form")[0].reset();
                        $("#sub_category_id").val('');
                        $("#message-pop-up").attr('style' , 'display:block')
                        $("#message-pop-up").addClass('alert-success')
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none')
                        }, 3000);
                        table.draw();
                   }else{
                        $('#sub_category_modal').modal('hide');
                        $("#sub_category_form")[0].reset();
                        $("#sub_category_id").val('');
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
    
    $(document).on('click' , '.edit_sub_category' , function(){
        var sub_category_id = $(this).data('id');
        var url = window.APP_URLS.sub_category_edit_data.replace(':id' , sub_category_id);
        $.ajax({
            type: "GET",
            url: url,
            success: function (response, textStatus, jqXHR) {
                if(response.result){
                    $("input[name='sub_category_status']").prop('checked', false);
                    $('#sub_category_modal').modal('show');
                    $("#sub_category_id").val(response.data.id);
                    $("#sub_category_name").val(response.data.name);
                    $("#gst_percentage").val(response.data.gst_percentage);
                    $("input[name='sub_category_status'][value='" + response.data.status + "']").prop('checked', true);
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

    $(document).on('click' , '.delete_sub_category' , function(){
        var category_id = $(this).data('id');
        var url = window.APP_URLS.sub_category_delete_data.replace(':id' , category_id);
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
    

    function valid_sub_category(){
        if($("#sub_category_name").val() == ''){
            $("#span_sub_category").text("Enter Sub Category This Filed is Required.")
            return false
        }else{
            $("#span_sub_category").text("")
            return true;
        }
    }

    function valid_gst_percentage(){
        if($("#gst_percentage").val() == ''){
            $("#span_gst_percentage").text("Enter GST Percentage This Filed is Required.")
            return false
        }else{
            $("#span_gst_percentage").text("")
            return true;
        }
    }

   function valid_sub_category_status() {
        // alert("11111111")
        if ($("input[name='sub_category_status']:checked").length === 0) {
            $("#span_sub_category_status").text("Please select a Sub category status.");
            return false;
        } else {
            $("#span_sub_category_status").text(""); // Clear error message
            return true;
        }
    }
});