<div class="modal fade" id="adminSearchModal" tabindex="-1" aria-labelledby="adminSearchTitle" aria-hidden="true"
     data-search-url="{{ route('admin.search') }}">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="adminSearchTitle" class="modal-title h5">Search CMS</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label class="visually-hidden" for="adminSearchQuery">Search pages, services, articles and media</label>
                <input type="search" class="form-control mb-3" id="adminSearchQuery" maxlength="100"
                       placeholder="Search pages, services, articles and media">
                <p class="small text-muted mb-2" data-search-status role="status">Enter at least two characters.</p>
                <ul class="list-group list-group-flush admin-search-results" data-search-results></ul>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('backend/assets/js/admin-search.js') }}" defer></script>
