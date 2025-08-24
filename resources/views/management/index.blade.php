
@extends('management.app')

@section('title', 'User Management Dashboard')

@section('content')
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="fas fa-users me-2"></i>User Management Dashboard
            </h1>

            <!-- Navigation Tabs -->
            <ul class="nav nav-pills nav-fill mb-4" id="userTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'clients' ? 'active' : '' }}"
                            id="clients-tab" data-bs-toggle="pill" data-bs-target="#clients"
                            type="button" role="tab" onclick="updateTab('clients')">
                        <i class="fas fa-user me-2"></i>
                        Clients <span class="badge bg-secondary ms-1">{{ count($users) }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'admins' ? 'active' : '' }}"
                            id="admins-tab" data-bs-toggle="pill" data-bs-target="#admins"
                            type="button" role="tab" onclick="updateTab('admins')">
                        <i class="fas fa-user-shield me-2"></i>
                        Admins <span class="badge bg-secondary ms-1">{{ count($admins) }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $activeTab === 'developers' ? 'active' : '' }}"
                            id="developers-tab" data-bs-toggle="pill" data-bs-target="#developers"
                            type="button" role="tab" onclick="updateTab('developers')">
                        <i class="fas fa-code me-2"></i>
                        Developers <span class="badge bg-secondary ms-1">{{ count($developers) }}</span>
                    </button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="userTabsContent">
                <!-- Clients Tab -->
                <div class="tab-pane fade {{ $activeTab === 'clients' ? 'show active' : '' }}"
                     id="clients" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3><i class="fas fa-user me-2"></i>Clients Management</h3>
                        <a href="{{ route('users.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Add New Client
                        </a>
                    </div>

                    <div class="row">
                        @forelse($users as $user)
                            <div class="col-md-6 col-lg-4 mb-4">
                                @include('management.partials.user-card', [
                                    'user' => $user,
                                    'userType' => 'user',
                                    'userTypeLabel' => 'Client'
                                ])
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info text-center">
                                    <i class="fas fa-info-circle me-2"></i>No clients found.
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Admins Tab -->
                <div class="tab-pane fade {{ $activeTab === 'admins' ? 'show active' : '' }}"
                     id="admins" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3><i class="fas fa-user-shield me-2"></i>Admins Management</h3>
                        <button class="btn btn-primary" onclick="showCreateModal('admin')">
                            <i class="fas fa-plus me-1"></i>Add New Admin
                        </button>
                    </div>

                    <div class="row">
                        @forelse($admins as $admin)
                            <div class="col-md-6 col-lg-4 mb-4">
                                @include('management.partials.user-card', [
                                    'user' => $admin,
                                    'userType' => 'admin',
                                    'userTypeLabel' => 'Admin'
                                ])
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info text-center">
                                    <i class="fas fa-info-circle me-2"></i>No admins found.
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Developers Tab -->
                <div class="tab-pane fade {{ $activeTab === 'developers' ? 'show active' : '' }}"
                     id="developers" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3><i class="fas fa-code me-2"></i>Developers Management</h3>
                        <button class="btn btn-primary" onclick="showCreateModal('developer')">
                            <i class="fas fa-plus me-1"></i>Add New Developer
                        </button>
                    </div>

                    <div class="row">
                        @forelse($developers as $developer)
                            <div class="col-md-6 col-lg-4 mb-4">
                                @include('management.partials.user-card', [
                                    'user' => $developer,
                                    'userType' => 'developer',
                                    'userTypeLabel' => 'Developer'
                                ])
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info text-center">
                                    <i class="fas fa-info-circle me-2"></i>No developers found.
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Role Assignment Modal -->
    @include('management.partials.role-assignment')

    <!-- Permission Assignment Modal -->
    @include('management.partials.permission-assignment')

@endsection

@section('scripts')
    <script>
        function updateTab(tab) {
            window.location.href = "{{ route('management.index') }}?tab=" + tab;
        }

        function showRoleModal(userType, userId, userName) {
            document.getElementById('roleUserType').value = userType;
            document.getElementById('roleUserId').value = userId;
            document.getElementById('roleModalLabel').textContent = 'Assign Role to ' + userName;
            new bootstrap.Modal(document.getElementById('roleModal')).show();
        }

        function showPermissionModal(userType, userId, userName) {
            document.getElementById('permissionUserType').value = userType;
            document.getElementById('permissionUserId').value = userId;
            document.getElementById('permissionModalLabel').textContent = 'Assign Permission to ' + userName;
            new bootstrap.Modal(document.getElementById('permissionModal')).show();
        }

        function removeRole(userType, userId, roleId) {
            if (confirm('Are you sure you want to remove this role?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('management.remove-role') }}";

                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = "{{ csrf_token() }}";

                const userTypeInput = document.createElement('input');
                userTypeInput.type = 'hidden';
                userTypeInput.name = 'user_type';
                userTypeInput.value = userType;

                const userIdInput = document.createElement('input');
                userIdInput.type = 'hidden';
                userIdInput.name = 'user_id';
                userIdInput.value = userId;

                const roleIdInput = document.createElement('input');
                roleIdInput.type = 'hidden';
                roleIdInput.name = 'role_id';
                roleIdInput.value = roleId;

                form.appendChild(csrfToken);
                form.appendChild(userTypeInput);
                form.appendChild(userIdInput);
                form.appendChild(roleIdInput);

                document.body.appendChild(form);
                form.submit();
            }
        }

        function removePermission(userType, userId, permissionId) {
            if (confirm('Are you sure you want to remove this permission?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('management.remove-permission') }}";

                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = "{{ csrf_token() }}";

                const userTypeInput = document.createElement('input');
                userTypeInput.type = 'hidden';
                userTypeInput.name = 'user_type';
                userTypeInput.value = userType;

                const userIdInput = document.createElement('input');
                userIdInput.type = 'hidden';
                userIdInput.name = 'user_id';
                userIdInput.value = userId;

                const permissionIdInput = document.createElement('input');
                permissionIdInput.type = 'hidden';
                permissionIdInput.name = 'permission_id';
                permissionIdInput.value = permissionId;

                form.appendChild(csrfToken);
                form.appendChild(userTypeInput);
                form.appendChild(userIdInput);
                form.appendChild(permissionIdInput);

                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
@endsection
