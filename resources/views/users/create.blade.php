@extends('layouts.app')

@section('title', 'Create User Account - SM')

@section('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" />
    <style>
        /* Match form-control-sm height, border, and typography on the User Details card */
        #createUserForm .select2-container--bootstrap4 .select2-selection--single {
            height: calc(1.5em + .5rem + 2px) !important;
            font-size: .8125rem;
            border-color: #c5ccd6;
            border-radius: .2rem;
        }
        #createUserForm .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
            line-height: calc(1.5em + .5rem);
            padding-left: .5rem;
        }
        #createUserForm .select2-container--bootstrap4 .select2-selection--single .select2-selection__clear {
            margin-top: 0.28rem;
            margin-right: 0.45rem;
        }
        .select2-container--bootstrap4 .select2-results__option,
        .select2-container--bootstrap4 .select2-search__field {
            font-size: .8125rem;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid mt-2">
        @include('layouts.system_users_nav_bar')
    </div>

    <div class="page-header page-header-light bg-white shadow-sm mb-3">
        <div class="container-fluid">
            <div class="page-header-content py-2 d-flex flex-column flex-md-row align-items-center justify-content-between">
                <h1 class="page-header-title font-weight-light mb-2 mb-md-0">
                    <div class="page-header-icon"><i data-feather="user-plus"></i></div>
                    <span>Create User Account</span>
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
                <i class="fas fa-user-edit mr-1 text-primary"></i> User Details
            </div>
            <div class="card-body p-3">
                <form id="createUserForm" action="{{ route('users.store') }}" method="POST" autocomplete="off">
                    @csrf

                    <div class="form-row">
                        <div class="form-group col-md-6 mb-2">
                            <label class="small font-weight-bold">Full Name*</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="form-control form-control-sm" placeholder="e.g. John Doe">
                        </div>

                        <div class="form-group col-md-6 mb-2">
                            <label class="small font-weight-bold">Email Address / Username*</label>
                            <input type="email" name="email" value="{{ old('email') }}" required class="form-control form-control-sm" placeholder="e.g. john@servicepro.com">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6 mb-2">
                            <label class="small font-weight-bold">Password*</label>
                            <input type="password" name="password" required class="form-control form-control-sm" placeholder="Minimum 8 characters">
                        </div>

                        <div class="form-group col-md-6 mb-2">
                            <label class="small font-weight-bold">Confirm Password*</label>
                            <input type="password" name="password_confirmation" required class="form-control form-control-sm" placeholder="Re-type password">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4 mb-2">
                            <label class="small font-weight-bold">User Role / Type*</label>
                            <select name="role" id="user_role_select" required class="form-control form-control-sm user-searchable-select" data-placeholder="Select Role">
                                <option value="">Select Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ old('role') === $role->name ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-md-4 mb-2">
                            <label class="small font-weight-bold">Assigned Company</label>
                            @if($isSuperAdmin)
                                <select name="company_id" id="user_company_select" class="form-control form-control-sm user-searchable-select" data-placeholder="None / Head Office" data-allow-clear="true">
                                    <option value="">None / Head Office</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                            {{ $company->name }} ({{ $company->code }})
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <input type="hidden" name="company_id" value="{{ auth()->user()->company_id }}">
                                <div class="form-control form-control-sm bg-light font-weight-bold">
                                    {{ auth()->user()->company->name ?? 'My Assigned Company' }}
                                </div>
                            @endif
                        </div>

                        <div class="form-group col-md-4 mb-2">
                            <label class="small font-weight-bold">Assigned Branch (Optional)</label>
                            <select name="branch_id" id="user_branch_select" class="form-control form-control-sm user-searchable-select" data-placeholder="None / All Branches" data-allow-clear="true">
                                <option value="">None / All Branches</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" data-company-id="{{ $branch->company_id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->name }} ({{ $branch->company->name ?? 'Company' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group mt-2 mb-3">
                        <div class="custom-control custom-checkbox">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="is_active" {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                            <label class="custom-control-label small font-weight-bold" for="is_active">Account Active immediately</label>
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
                                                               id="perm_{{ $perm->id }}"
                                                               {{ is_array(old('permissions')) && in_array($perm->name, old('permissions')) ? 'checked' : '' }}>
                                                        <label class="custom-control-label small" for="perm_{{ $perm->id }}">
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
                            <i class="far fa-save mr-1"></i> Save User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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

    function initUserSearchableSelect($select) {
        if (!$select.length || $select.hasClass('select2-hidden-accessible')) return;

        $select.select2({
            theme: 'bootstrap4',
            width: '100%',
            placeholder: $select.data('placeholder') || '',
            allowClear: Boolean($select.data('allow-clear'))
        });

        // Focus the search input when the dropdown opens
        $select.on('select2:open', function() {
            var search = document.querySelector('.select2-container--open .select2-search__field');
            if (search) search.focus();
        });

        // Native required validation targets the hidden select, so flag the visible Select2 widget
        $select[0].addEventListener('invalid', function() {
            $select.next('.select2-container').find('.select2-selection').addClass('border-danger');
        });
        $select.on('change', function() {
            $select.next('.select2-container').find('.select2-selection').removeClass('border-danger');
        });
    }

    $(document).ready(function() {
        var $branchSelect = $('#user_branch_select');
        var $companySelect = $('#user_company_select');

        // Snapshot all branch options so Select2 filtering rebuilds real <option> nodes
        var allBranchOptions = $branchSelect.find('option').filter(function() {
            return $(this).val() !== '';
        }).map(function() {
            return {
                value: $(this).val(),
                text: $(this).text().trim(),
                companyId: $(this).data('company-id')
            };
        }).get();

        // Initialize Select2 on all three user dropdowns
        $('.user-searchable-select').each(function() {
            initUserSearchableSelect($(this));
        });

        function filterBranchesByCompany(selectedCompanyId) {
            var currentBranchVal = $branchSelect.val();
            var keepCurrent = false;

            $branchSelect.empty();
            $branchSelect.append($('<option>', { value: '', text: 'None / All Branches' }));

            allBranchOptions.forEach(function(opt) {
                if (!selectedCompanyId || String(opt.companyId) === String(selectedCompanyId)) {
                    var $opt = $('<option>', { value: opt.value, text: opt.text })
                        .attr('data-company-id', opt.companyId);
                    $branchSelect.append($opt);
                    if (String(opt.value) === String(currentBranchVal)) {
                        keepCurrent = true;
                    }
                }
            });

            $branchSelect.val(keepCurrent ? currentBranchVal : '').trigger('change.select2');
        }

        if ($companySelect.length) {
            $companySelect.on('change', function() {
                filterBranchesByCompany($(this).val());
            });
            filterBranchesByCompany($companySelect.val());
        }
    });
</script>
@endpush
