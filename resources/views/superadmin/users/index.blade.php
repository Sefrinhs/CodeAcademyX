@extends('layouts.volt')

@section('title','Superadmin • Users')

@section('content')

<style>
    /* ===== SUPERADMIN THEME - SOLID BLUE ===== */
    .users-container {
        background: #f8fafc;
        min-height: calc(100vh - 56px);
        padding: 2.5rem 1rem;
    }

    .users-wrapper {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Header Section */
    .users-header {
        background: #2563eb;
        border-radius: 20px;
        padding: 2.5rem 2.5rem 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.2);
        position: relative;
        overflow: hidden;
    }

    .users-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .header-content {
        position: relative;
        z-index: 1;
    }

    .header-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        padding: 0.5rem 1.25rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 1rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .header-title {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }

    .header-subtitle {
        font-size: 1.1rem;
        opacity: 0.95;
        margin-bottom: 1.5rem;
    }

    /* Filter Form */
    .filter-form {
        position: relative;
        z-index: 1;
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .filter-form input[type="text"],
    .filter-form select {
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-weight: 600;
        color: #1e293b;
        transition: all 0.3s ease;
        flex: 1;
        min-width: 150px;
    }

    .filter-form input[type="text"]:focus,
    .filter-form select:focus {
        outline: none;
        background: white;
        box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.3);
    }

    .filter-form input[type="text"]::placeholder {
        color: #64748b;
        font-weight: 500;
    }

    .filter-form .btn {
        background: rgba(255, 255, 255, 0.95);
        color: #2563eb;
        border: 2px solid rgba(255, 255, 255, 0.3);
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .filter-form .btn:hover {
        background: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    /* Table Card */
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .custom-table {
        width: 100%;
        margin: 0;
    }

    .custom-table thead {
        background: #f8fafc;
    }

    .custom-table thead th {
        padding: 1rem 1.5rem;
        font-size: 0.85rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .custom-table tbody td {
        padding: 1.25rem 1.5rem;
        color: #1e293b;
        border-top: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .custom-table tbody tr {
        transition: all 0.2s ease;
    }

    .custom-table tbody tr:hover {
        background: #f8fafc;
    }

    /* Avatar */
    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid #e2e8f0;
    }

    /* User Name */
    .user-name {
        font-weight: 600;
        color: #1e293b;
    }

    /* Role Badge */
    .role-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.875rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        letter-spacing: 0.3px;
        background: #e0f2fe;
        color: #075985;
    }

    /* Status Badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.875rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.85rem;
        letter-spacing: 0.3px;
    }

    .status-badge.active {
        background: #d1fae5;
        color: #065f46;
    }

    .status-badge.inactive {
        background: #e2e8f0;
        color: #475569;
    }

    /* Action Buttons */
    .action-btn-group {
        display: flex;
        gap: 0.375rem;
    }

    .action-btn {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        color: #64748b;
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
        transition: all 0.2s ease;
        cursor: pointer;
        font-size: 0.9rem;
    }

    .action-btn:hover {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
        transform: translateY(-2px);
        text-decoration: none;
    }

    .action-btn.delete {
        background: #fee2e2;
        border-color: #fecaca;
        color: #991b1b;
    }

    .action-btn.delete:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
    }

    /* Table Footer */
    .table-footer {
        padding: 1.5rem 2rem;
        background: #f8fafc;
        border-top: 2px solid #e2e8f0;
        display: flex;
        justify-content: center;
    }

    /* Pagination */
    .pagination {
        margin: 0;
        gap: 0.5rem;
    }

    .pagination .page-link {
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        color: #64748b;
        padding: 0.5rem 0.875rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .pagination .page-link:hover {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
    }

    .pagination .page-item.active .page-link {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
    }

    .pagination .page-item.disabled .page-link {
        background: #f8fafc;
        border-color: #e2e8f0;
        color: #cbd5e1;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 3rem;
        color: #cbd5e1;
        margin-bottom: 1rem;
        display: block;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .users-container {
            padding: 1.5rem 0.75rem;
        }

        .users-header {
            padding: 2rem 1.5rem 1.5rem;
        }

        .header-title {
            font-size: 2rem;
        }

        .filter-form {
            flex-direction: column;
        }

        .filter-form input[type="text"],
        .filter-form select,
        .filter-form .btn {
            width: 100%;
        }

        .custom-table {
            font-size: 0.85rem;
        }

        .custom-table thead th,
        .custom-table tbody td {
            padding: 0.875rem 1rem;
        }
    }

    /* Hide some columns on mobile */
    @media (max-width: 768px) {
        .custom-table .hide-mobile {
            display: none;
        }
    }

</style>

</style>

<style>
    /* MANUAL BACKDROP FIX (FOOLPROOF) */
    .modal {
        background: rgba(0,0,0,0.5); /* This is our manual backdrop */
        z-index: 10001 !important;
    }
    .modal-dialog {
        z-index: 10002 !important;
        pointer-events: auto !important;
    }
    /* Disable Bootstrap's native backdrop to prevent interaction locks */
    .modal-backdrop {
        display: none !important;
    }
</style>

<div class="users-container">
    <div class="users-wrapper">

        {{-- Header with Filter --}}
        <div class="users-header">
            <div class="header-content">
                <div class="header-badge">
                    <i class="bi bi-people me-1"></i>
                    User Management
                </div>
                <h1 class="header-title">👥 Users</h1>
                <p class="header-subtitle">Manage student, instructor, and admin accounts</p>

                {{-- Filter Form --}}
                <form method="GET" class="filter-form" id="filterForm">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search user..."
                           id="searchInput">
                    
                    <select name="role" id="roleSelect" onchange="document.getElementById('filterForm').submit()">
                        <option value="">All Roles</option>
                        @foreach (['student','instructor','admin','superadmin'] as $r)
                            <option value="{{ $r }}" {{ request('role')===$r?'selected':'' }}>
                                {{ ucfirst($r) }}
                            </option>
                        @endforeach
                    </select>

                    <button type="button"
                            class="btn"
                            data-bs-toggle="modal"
                            data-bs-target="#modalCreateUser">
                        <i class="bi bi-plus-lg me-1"></i> New User
                    </button>
                </form>

                <script>
                    // Auto-submit search with debounce
                    let searchTimeout;
                    document.getElementById('searchInput').addEventListener('input', function() {
                        clearTimeout(searchTimeout);
                        searchTimeout = setTimeout(() => {
                            document.getElementById('filterForm').submit();
                        }, 500); // Submit after 500ms of no typing
                    });
                </script>
            </div>
        </div>

        {{-- Users Table --}}
        <div class="table-card">
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th style="width:60px"></th>
                            <th>Name</th>
                            <th class="hide-mobile">Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th class="hide-mobile">Joined</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <img src="https://i.pravatar.cc/40?u={{ $user->id }}"
                                         class="user-avatar"
                                         alt="{{ $user->name }}">
                                </td>
                                <td>
                                    <span class="user-name">{{ $user->name }}</span>
                                </td>
                                <td class="hide-mobile">{{ $user->email }}</td>
                                <td>
                                    <span class="role-badge">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge {{ $user->is_active ? 'active' : 'inactive' }}">
                                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="hide-mobile">{{ $user->created_at?->format('Y-m-d') }}</td>
                                <td class="text-end">
                                    <div class="action-btn-group">
                                        {{-- Toggle Active --}}
                                        <form action="{{ route('superadmin.users.toggle',$user) }}"
                                              method="POST"
                                              style="display: inline;">
                                            @csrf
                                            <button type="submit"
                                                    class="action-btn"
                                                    title="Toggle active">
                                                <i class="bi bi-key"></i>
                                            </button>
                                        </form>

                                        {{-- Edit (Refactored to single modal) --}}
                                        <button type="button"
                                                class="action-btn btn-edit-user"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEditUser"
                                                data-id="{{ $user->id }}"
                                                data-name="{{ $user->name }}"
                                                data-email="{{ $user->email }}"
                                                data-role="{{ $user->role }}"
                                                data-url="{{ route('superadmin.users.update', $user) }}"
                                                title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        {{-- Delete --}}
                                        <form action="{{ route('superadmin.users.destroy',$user) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this user?')"
                                              style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="action-btn delete"
                                                    title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <p style="margin: 0; font-size: 0.95rem;">No users found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="table-footer">
                {{ $users->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>

    </div>
</div>

@push('modals')
    {{-- SINGLE MODAL EDIT (Refactored for stability) --}}
    <div class="modal fade" id="modalEditUser" data-bs-backdrop="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-light">
                    <h6 class="modal-title font-bold text-primary">
                        <i class="bi bi-pencil-square me-2"></i>Edit User
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEditUser" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small uppercase">Name</label>
                            <input class="form-control form-control-lg bg-light border-0"
                                   id="edit_name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small uppercase">Email Address</label>
                            <input type="email" class="form-control form-control-lg bg-light border-0"
                                   id="edit_email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small uppercase">Role</label>
                            <select class="form-select form-select-lg bg-light border-0" id="edit_role" name="role" required>
                                @foreach (['student','instructor','admin','superadmin'] as $r)
                                    <option value="{{ $r }}">{{ ucfirst($r) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-bold text-muted small uppercase">New Password (optional)</label>
                            <input type="password" class="form-control form-control-lg bg-light border-0"
                                   placeholder="Leave blank to keep current" name="password">
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm" 
                                style="background: #2563eb; border: none;">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Create --}}
    <div class="modal fade" id="modalCreateUser" data-bs-backdrop="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-light">
                    <h6 class="modal-title font-bold text-primary">
                        <i class="bi bi-person-plus me-2"></i>Create New User
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('superadmin.users.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold text-muted small uppercase">Name</label>
                                <input class="form-control form-control-lg bg-light border-0" name="name" placeholder="Full Name" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-muted small uppercase">Email Address</label>
                                <input type="email" class="form-control form-control-lg bg-light border-0"
                                       name="email" placeholder="email@example.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-muted small uppercase">Role</label>
                                <select class="form-select form-select-lg bg-light border-0" name="role" required>
                                    <option value="student" selected>Student</option>
                                    <option value="instructor">Instructor</option>
                                    <option value="admin">Admin</option>
                                    <option value="superadmin">Superadmin</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-muted small uppercase">Password</label>
                                <input type="password" class="form-control form-control-lg bg-light border-0"
                                       name="password" placeholder="Min. 6 characters" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button"
                                class="btn btn-secondary px-4"
                                data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm"
                                style="background: #2563eb; border: none;">
                            Create User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle Edit User Modal Population
        document.addEventListener('click', function(e) {
            const btn = e.target.closest('.btn-edit-user');
            if (btn) {
                const editForm = document.getElementById('formEditUser');
                const inputName = document.getElementById('edit_name');
                const inputEmail = document.getElementById('edit_email');
                const inputRole = document.getElementById('edit_role');
                
                inputName.value = btn.getAttribute('data-name');
                inputEmail.value = btn.getAttribute('data-email');
                inputRole.value = btn.getAttribute('data-role');
                editForm.action = btn.getAttribute('data-url');
            }
        });

        // Manual Backdrop Dismissal
        const modalElements = document.querySelectorAll('.modal');
        modalElements.forEach(m => {
            m.addEventListener('click', function(e) {
                if (e.target === this) {
                    const inst = bootstrap.Modal.getInstance(this) || new bootstrap.Modal(this);
                    inst.hide();
                }
            });
            
            m.addEventListener('hidden.bs.modal', function () {
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
            });

            m.addEventListener('shown.bs.modal', function() {
                setTimeout(() => {
                    const firstInput = this.querySelector('input:not([type="hidden"])');
                    if (firstInput) {
                        firstInput.focus();
                        firstInput.select();
                    }
                }, 100);
            });
        });
    });
</script>
@endpush

@endsection
