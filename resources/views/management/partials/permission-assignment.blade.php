
<div class="modal fade" id="permissionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="permissionModalLabel">Assign Permission</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('management.assign-permission') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="user_type" id="permissionUserType">
                    <input type="hidden" name="user_id" id="permissionUserId">

                    <div class="mb-3">
                        <label for="permission_id" class="form-label">Select Permission:</label>
                        <select name="permission_id" id="permission_id" class="form-select" required>
                            <option value="">Choose a permission...</option>
                            @foreach($permissions as $permission)
                                <option value="{{ $permission->id }}">{{ $permission->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Assign Permission</button>
                </div>
            </form>
        </div>
    </div>
</div>
