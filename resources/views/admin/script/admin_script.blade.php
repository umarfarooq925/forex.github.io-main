<script>


function fetchForm(event,route,modal_id,bind_id)
{
  event.preventDefault();
    // One.layout('header_loader_on');
    $.get(route, function(data) {
        // One.layout('header_loader_off');
        $(bind_id).html(data);
        $(modal_id).modal('show');
    });
    
}


function submitForm(event,obj, form_id) {
    
    event.preventDefault();
    
    swal({
            title: "Are you sure ?",
    
            showCancelButton: true,
    
            text: 'You want to ' + $(obj).attr("content"),
    
            icon: "warning",
    
            dangerMode: true,
    
            buttons: true,
    
        })
        .then((willDelete) => {
    
            if (willDelete) {
                var obj = $(form_id);

                var form = document.querySelector(form_id) // Find the <form> element
    
                var formData = new FormData(form); // Wrap form contents
    
                var route = obj.attr('action');

                $.ajax({
    
                    url: route,
    
                    type: obj.attr('method'),
    
                    data: formData,
    
                    dataType: "json",
    
                    contentType: false,
    
                    cache: false,
    
                    processData: false,
    
                    success: function(result) {
    
                        if (result.status) {
    
    
                            location.reload(true);
    
                            $(form_id)[0].reset();
                            // alert($('#pills-home-section-' + result.data.sub_section_id));
                            // messageToaster('success', result.message, 'Success');

    
    
                        } else {
    
                            // messageToaster('error', result.message, 'Failed');
    
                        }
    
                    },
                    error: function(result) { 
    
                    }
                });
    
            } else {
                // messageToaster('error', result.message, 'Failed');
    
            }
        });
    
}

    



</script>