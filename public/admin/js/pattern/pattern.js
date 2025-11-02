$(document).ready(function () {
    console.log("ready from pattern");
    $(".modal").on("hidden.bs.modal", function(){
        $("#pattern_form")[0].reset() 
    });
    var table = $('#patterntable').DataTable({
        processing: true,
        serverSide: true,
        ajax: window.APP_URLS.pattern_get_data,
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });


    $("#Savepattern").on('click' , function(){
       if(valid_pattern() & valid_pattern_status()){
            var url = window.APP_URLS.patternStore ;
            $.ajax({
                type: "POST",
                url: url,
                data: $("#pattern_form").serialize(),
                success: function (response, textStatus, jqXHR) {
                    $("#message-pop-up").removeClass('alert-success alert-warning')
                   if(response.result){
                        $('#pattern_modal').modal('hide');
                        $("#pattern_form")[0].reset()
                        $("#banner_id").val('');
                        $("#message-pop-up").attr('style' , 'display:block')
                        $("#message-pop-up").addClass('alert-success')
                        $("#success-message").html(response.message);
                        setTimeout(() => {
                            $("#message-pop-up").attr('style' , 'display:none')
                        }, 3000);
                        table.draw();
                   }else{
                        $('#pattern_modal').modal('hide');
                        $("#pattern_form")[0].reset();
                        $("#banner_id").val('');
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
    
    $(document).on('click' , '.edit_pattern' , function(){
        var pattern_id = $(this).data('id');
        var url = window.APP_URLS.pattern_edit_data.replace(':id' ,pattern_id);
        $.ajax({
            type: "GET",
            url: url,
            success: function (response, textStatus, jqXHR) {
                if(response.result){
                    $("input[name='pattern_status']").prop('checked', false);
                    $('#pattern_modal').modal('show');
                    $("#pattern_id").val(response.data.id);
                    $("#pattern_name").val(response.data.name);
                    $("input[name='pattern_status'][value='" + response.data.status + "']").prop('checked', true);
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

    $(document).on('click' , '.delete_pattern' , function(){
        var pattern_id = $(this).data('id');
        var url = window.APP_URLS.pattern_delete_data.replace(':id' , pattern_id);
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
    

    function valid_pattern(){
        if($("#pattern_name").val() == ''){
            $("#span_pattern").text("Enter Pattern This Filed is Required.")
            return false
        }else{
            $("#span_pattern").text("")
            return true;
        }
    }

   function valid_pattern_status() {
        // alert("11111111")
        if ($("input[name='pattern_status']:checked").length === 0) {
            $("#span_pattern_status").text("Please select a Pattern status.");
            return false;
        } else {
            $("#span_pattern_status").text(""); // Clear error message
            return true;
        }
    }
});