@extends('layouts.app')

@section('title', 'Edit User Account - SM')

@section('content')
    <div class="container-fluid mt-2">
        @include('layouts.system_users_nav_bar')
    </div>

    <div class="page-header page-header-light bg-white shadow-sm mb-3">
        <div class="container-fluid">
            <div class="page-header-content py-2 d-flex flex-column flex-md-row align-items-center justify-content-between">
                <h1 class="page-header-title font-weight-light mb-2 mb-md-0">
                    <div class="page-header-icon"><i data-feather="user-check"></i></div>
                    <span>Edit User: {{ $user->name }}</span>
                </h1>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Users
                </a>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-2 p-0 p-md-2">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-2 small font-weight-bold" role="alert">
                <i class="fas fa-exclamation-triangle mr-1"></i> Please fix the following errors:
                <ul class="mb-0 mt-1 pl-3 font-weight-normal">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close py-2" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-white font-weight-bold small py-2">
                <i class="fas fa-user-edit mr-1 text-primary"></i> Edit User Information
            </div>
            <div class="card-body p-3">
                <form action="{{ route('users.update', $user->id) }}" method="POST" autocomplete="off">
                    @csrf
                    @method('PUT')

                    <div class="form-row">
                        <div class="form-group col-md-6 mb-2">
                            <label class="small font-weight-bold">Full Name*</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-control form-control-sm">
                        </div>

                        <div class="form-group col-md-6 mb-2">
                            <label class="small font-weight-bold">Email Address / Username*</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-control form-control-sm">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4 mb-2">
                            <label class="small font-weight-bold">User Role / Type*</label>
                            <select name="role" required class="form-control form-control-sm">
                                <option value="">Select Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ old('role', $userRole) === $role->name ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-md-4 mb-2">
                            <label class="small font-weight-bold">Assigned Company</label>
                            @if($isSuperAdmin)
                                <select name="company_id" id="user_company_select" class="form-control form-control-sm">
                                    <option value="">None / Head Office</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->id }}" {{ old('company_id', $user->company_id) == $company->id ? 'selected' : '' }}>
                                            {{ $company->name }} ({{ $company->code }})
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input type="hidden" name="company_id" value="{{ $user->company_id ?? auth()->user()->company_id }}">
                                <div class="form-control form-control-sm bg-light font-weight-bold">
                                    {{ $user->company->name ?? (auth()->user()->company->name ?? 'My Assigned Company') }}
                                </div>
                            @endif
                        </div>

                        <div class="form-group col-md-4 mb-2">
                            <label class="small font-weight-bold">Assigned Branch (Optional)</label>
                            <select name="branch_id" id="user_branch_select" class="form-control form-control-sm">
                                <option value="">None / All Branches</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" data-company-id="{{ $branch->company_id }}" {{ old('branch_id', $user->branch_id) == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->name }} ({{ $branch->company->name ?? 'Company' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group mt-2 mb-3">
                        <div class="custom-control custom-checkbox">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="is_active" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                            <label class="custom-control-label small font-weight-bold" for="is_active">Account Active</label>
                        </div>
                    </div>

                    <div class="border-top pt-3 mt-3">
                        <h6 class="small font-weight-bold text-muted text-uppercase mb-2">
                            <i class="fas fa-key mr-1"></i> Change Password (Optional)
                        </h6>
                        <div class="form-row">
                            <div class="form-group col-md-6 mb-2">
                                <label class="small font-weight-bold">New Password</label>
                                <input type="password" name="password" class="form-control form-control-sm" placeholder="Leave blank to keep existing password">
                            </div>

                            <div class="form-group col-md-6 mb-2">
                                <label class="small font-weight-bold">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control form-control-sm" placeholder="Re-type new password">
                            </div>
                        </div>
                    </div>

                    {{-- Direct Permissions Assignment Matrix --}}
                    <div class="card shadow-sm border mt-3 mb-3">
                        <div class="card-header bg-light font-weight-bold small py-2 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                            <div>
                                <i class="fas fa-key mr-1 text-primary"></i> Direct Permissions (Optional User Override)
                                <small class="text-muted d-block d-md-inline ml-md-2 font-weight-normal">
                                    Assign specific extra permissions directly to this user in addition to their role.
                                </small>
                            </div>
                            <div class="mt-2 mt-md-0">
                                <button type="button" onclick="toggleAllGlobal(true)" class="btn btn-outline-primary btn-sm py-0 px-2 mr-1">
                                    <i class="fas fa-check-double mr-1"></i> Select All
                                </button>
                                <button type="button" onclick="toggleAllGlobal(false)" class="btn btn-outline-secondary btn-sm py-0 px-2">
                                    <i class="fas fa-times mr-1"></i> Deselect All
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-3">
                            @if(isset($permissions) && $permissions->isNotEmpty())
                                <div class="row">
                                    @foreach($permissions as $module => $perms)
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="border rounded p-2 bg-white h-100">
                                                <div class="d-flex align-items-center justify-content-between border-bottom pb-1 mb-2">
                                                    <span class="font-weight-bold small text-dark text-uppercase">
                                                        <i class="fas fa-folder-open text-primary mr-1"></i> {{ $module }}
                                                    </span>
                                                    <button type="button" onclick="toggleModule('{{ $module }}')" class="btn btn-link btn-sm py-0 px-1 text-primary" style="font-size: 11px;">
                                                        Toggle
                                                    </button>
                                                </div>

                                                @foreach($perms as $perm)
                                                    <div class="custom-control custom-checkbox mb-1">
                                                        <input type="checkbox" 
                                                               name="permissions[]" 
                                                               value="{{ $perm->name }}" 
                                                               class="custom-control-input perm-checkbox perm-group-{{ $module }}" 
                                                               id="user_perm_{{ $perm->id }}"
                                                               {{ (is_array(old('permissions')) && in_array($perm->name, old('permissions'))) || (!old('permissions') && in_array($perm->name, $userDirectPermissions ?? [])) ? 'checked' : '' }}>
                                                        <label class="custom-control-label small" for="user_perm_{{ $perm->id }}">
                                                            {{ ucwords(str_replace(['.', '-', '_'], ' ', $perm->name)) }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="py-2 text-center text-muted small">
                                    No permissions available.
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="form-group mb-0 text-right border-top pt-2">
                        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm px-3 mr-1">Cancel</a>
                        <button type="submit" class="btn btn-primary btn-sm px-4">
                            <i class="far fa-save mr-1"></i> Update User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function toggleAllGlobal(state) {
        document.querySelectorAll('.perm-checkbox').forEach(function(cb) {
            cb.checked = state;
        });
    }

    function toggleModule(module) {
        document.querySelectorAll('.perm-group-' + module).forEach(function(cb) {
            cb.checked = !cb.checked;
        });
    }

    $(document).ready(function() {
        $('#user_company_select').on('change', function() {
            var selectedCompanyId = $(this).val();
            var branchSelect = $('#user_branch_select');
            
            branchSelect.find('option').each(function() {
                var option = $(this);
                var compId = option.data('company-id');
                
                if (!option.val() || !selectedCompanyId || compId == selectedCompanyId) {
                    option.show();
                } else {
                    option.hide();
                    if (option.is(':selected')) {
                        branchSelect.val('');
                    }
                }
            });
        }).trigger('change');
    });
</script>
@endpush
