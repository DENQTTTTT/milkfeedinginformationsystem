var DatatableSubModule = function () {

    var reload = function () {
        var datatable = $('#submodules-datatables').DataTable({
            "columnDefs": [
                { "width": "10%", "targets": 0 },
                { "width": "20%", "targets": 1 },
                { "width": "20%", "targets": 2 },
                { "width": "20%", "targets": 3 },
                { "width": "20%", "targets": 4 },
                { "width": "20%", "targets": 5 }
            ]
        });
	}

    return {
		reload: function () {
			reload();
		},
        destroy :  function () {
            
        }
	};
}();

$(document).ready(function () {

    DatatableSubModule.reload();

	var $body = $("body");

	$body.on('click', '.toggle-status', function (e){
		e.preventDefault();
		var $rowID = $(this).attr('data-row-id');
		var $action = $(this).attr('action');
		var $url = base_url + 'developers/menus/sub-modules/update-status/' + $rowID; //submodule_id
		var items = []; items.push({ action: $action });
		
        Swal.fire({
            title: 'Are you sure?',
            text: "This submodule will be "+$action,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, '+$action+' it!'
        }).then((result) => {
            if (result.isConfirmed) {
                console.log($url);
				$.ajax({
					type: 'PUT',
					url: $url,
					data: { items },
					success: function(response) {
                        var data = $.parseJSON(response);   
						console.log(data);
                        setTimeout(function () {
                            Swal.fire({
                                title: data.title,
                                text: data.text,
                                icon: data.icon,
                                confirmButtonColor: '#3085d6',
                                cancelButtonColor: '#d33',
                                didClose: () => {
                                    location.reload();
                                }
                            });
                        }, 500 + 300 * (Math.random() * 5));
					}, 
					complete: function() {
						window.onkeydown = null;
						window.onfocus = null;
					}
				});
            }
        })
	});
});