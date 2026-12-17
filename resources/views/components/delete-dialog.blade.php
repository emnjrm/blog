<div class="modal fade" id="deleteDialog" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="deleteDialogForm" action="">
                @csrf
                @method('DELETE')

                <div class="modal-body">
                    <h5 id="deleteDialogTitle">Delete?</h5>
                    <p id="deleteDialogMessage" class="text-muted mb-0"></p>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="deleteDialogButton" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('deleteDialog').addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        document.getElementById('deleteDialogForm').action = button.dataset.url;
        document.getElementById('deleteDialogTitle').textContent = button.dataset.title || 'Delete?';
        document.getElementById('deleteDialogMessage').textContent = button.dataset.message || '';
        document.getElementById('deleteDialogButton').textContent = button.dataset.label || 'Delete';
    });
</script>