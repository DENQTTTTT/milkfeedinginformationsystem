var DatatableSystemHistory = function () {

    var reload = function () {
        var datatable = $('#systems_histories-datatables').DataTable({
            "columnDefs": [
                { "width": "10%", "targets": 0 },
                { "width": "20%", "targets": 1 },
                { "width": "20%", "targets": 2 },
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

    DatatableSystemHistory.reload();

});