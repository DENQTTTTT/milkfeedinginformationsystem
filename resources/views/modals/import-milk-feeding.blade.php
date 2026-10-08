<div class="modal fade" style="top:0; left:0; width:100%; height:100%; background:rgba(0, 0, 0, 0.6);" id="import-milk-feedings" tabindex="-1" role="dialog" aria-labelledby="importMilkFeedings">
    <div class="modal-dialog modal-lg" style="margin-top: -80px; " role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#263148;" >
                <h5 class="modal-title full-width text-white" id="importMilkFeeding">
                    Import Milk Feeding
                </h5>
                <a href="javascript:;" class="text-right text-white" data-dismiss="modal">
                    <i class="tim-icons icon-simple-remove"></i>
                </a>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ url('/systems/programs/milk-feedings/import') }}" class="dropzone dz-clickable" id="import-milk-feedings-dropzone">
                    @csrf
                    <div class="dz-default dz-message"><span>Drop files here to upload</span></div>
                </form>
            </div>
            <div class="modal-footer" style="justify-content: flex-end;">
                <a class="text-dark" href="{{url('/imports/mfis-milk-feedings-documentation.xlsx')}}" download>
                    <i class="fa fa-download" title="Download this documentation"></i> Documentation
                </a>
                <a class="text-dark" href="{{url('/imports/mfis-milk-feedings-template.csv')}}" download>
                    <i class="fa fa-download" title="Download this template"></i> Template
                </a>
            </div>
        </div>
    </div>
</div>