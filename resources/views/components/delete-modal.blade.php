<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="deleteConfirmForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="deleteModalTitle">Delete item?</h5>
                </div>
                <div class="modal-body text-muted" id="deleteModalMessage">
                    Are you sure you want to delete this item?
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="deleteModalSubmitBtn">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('deleteConfirmModal');
        if (!modal) return;

        modal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('deleteConfirmForm').action = button.getAttribute('data-action');
            document.getElementById('deleteModalTitle').textContent = button.getAttribute('data-title') || 'Delete item?';
            document.getElementById('deleteModalMessage').textContent = button.getAttribute('data-message') || '';
            document.getElementById('deleteModalSubmitBtn').textContent = button.getAttribute('data-button') || 'Delete';
        });
    });
</script>