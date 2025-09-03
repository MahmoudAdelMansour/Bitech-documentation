<div class="modal fade" id="roleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="roleModalLabel">Assign Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('management.assign-role') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="user_type" id="roleUserType">
                    <input type="hidden" name="user_id" id="roleUserId">

                    <div class="mb-3">
                        <label for="role_id" class="form-label">Select Role:</label>
                        <select name="role_id" id="role_id" class="form-select" required>
                            <option value="">Choose a role...</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Assign Role</button>
                </div>
            </form>
        </div>
    </div>
</div>
