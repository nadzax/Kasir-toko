<div class="modal fade" id="modalDelete" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <p id="deleteMessage">Apakah yakin akan dihapus?</p>
                <form action="?" method="POST" style="display: none;" id="formDelete">
                    @csrf
                    @method('DELETE')
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger" id="yesDelete">Ya, Hapus!</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(function () {
        $('#modalDelete').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var url = button.data('url');
            var warning = button.data('warning');

            $('#formDelete').attr('action', url);
            $('#deleteMessage').text(warning || 'Apakah yakin akan dihapus?');
        });

        $('#yesDelete').click(function () {
            $('#formDelete').submit();
        });
    });
</script>
@endpush
