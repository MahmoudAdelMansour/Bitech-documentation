<div class="card user-card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h5 class="card-title mb-1">{{ $user->name }}</h5>
                <p class="card-text text-muted mb-0">{{ $user->email }}</p>
                <small class="text-success fw-bold">{{ $userTypeLabel }}</small>
            </div>
            <div class="dropdown" style="z-index: 2000">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                        data-bs-toggle="dropdown">
                    <i class="fas fa-cog"></i>
                </button>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="#"
                           onclick="showRoleModal('{{ $userType }}', {{ $user->id }}, '{{ $user->name }}')">
                            <i class="fas fa-user-tag me-2"></i>Assign Role
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#"
                           onclick="showPermissionModal('{{ $userType }}', {{ $user->id }}, '{{ $user->name }}')">
                            <i class="fas fa-key me-2"></i>Assign Permission
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Roles -->
        <div class="mb-3">
            <h6 class="fw-bold mb-2">
                <i class="fas fa-user-tag me-1"></i>Roles:
            </h6>
            @forelse($user->roles as $role)
                <span class="badge bg-primary role-badge me-1 mb-1">
                    {{ $role->name }}
                    <button class="btn-close btn-close-white ms-1"
                            onclick="removeRole('{{ $userType }}', {{ $user->id }}, {{ $role->id }})"
                            style="font-size: 0.6rem;"></button>
                </span>
            @empty
                <span class="text-muted small">No roles assigned</span>
            @endforelse
        </div>

        <!-- Permissions -->
        <div>
            <h6 class="fw-bold mb-2">
                <i class="fas fa-key me-1"></i>Permissions:
            </h6>
            <div style="max-height: 100px; overflow-y: auto;">
                @forelse($user->permissions as $permission)
                    <span class="badge bg-success permission-badge me-1 mb-1">
                        {{ $permission->name }}
                        <button class="btn-close btn-close-white ms-1"
                                onclick="removePermission('{{ $userType }}', {{ $user->id }}, {{ $permission->id }})"
                                style="font-size: 0.5rem;"></button>
                    </span>
                @empty
                    <span class="text-muted small">No direct permissions</span>
                @endforelse
            </div>
        </div>
    </div>
</div>

