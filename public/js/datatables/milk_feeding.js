var DatatableMilkFeeding = function () {

    var reload = function () {
        var datatable = $('#milk_feedings-datatables').DataTable({
            "columnDefs": [
                { "width": "10%", "targets": 0 },
                { "width": "20%", "targets": 1 },
                { "width": "20%", "targets": 2 },
                { "width": "20%", "targets": 3 }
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

    var datatable_milk_feedings = $('#milk_feedings-datatables').DataTable({});

	var $body = $("body");

	$body.on('click', '.toggle-status', function (e){
		e.preventDefault();
		var $rowID = $(this).attr('data-row-id');
		var $action = $(this).attr('action');
		var $url = base_url + 'systems/programs/milk-feedings/update-status/' + $rowID; //agency_id
		var items = []; items.push({ action: $action });
		
        Swal.fire({
            title: 'Are you sure?',
            text: "This agency will be "+$action,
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

    Dropzone.autoDiscover = false;
	var accept = ".csv";
	
	$('#import-milk-feedings-dropzone').dropzone({
		acceptedFiles: accept,
		maxFilesize: 209715200,
		timeout: 0,
		init: function () {
		this.on("processing", function(file) {
			this.options.url = base_url + 'systems/programs/milk-feedings/import';
			console.log(this.options.url);
		}).on("queuecomplete", function (file, response) {
			// console.log(response);
		}).on("success", function (file, response) {
			console.log(response);
			var data = $.parseJSON(response);
			if (data.message == 'success') {
				window.location.replace(base_url + 'systems/programs/milk-feedings');
			}
		});  
		this.on("error", function(file){if (!file.accepted) this.removeFile(file);});            
		}
	});
});