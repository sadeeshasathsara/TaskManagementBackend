@extends('layouts.app')

@section('title', 'Company Management - SM')

@section('content')
    <div class="container-fluid mt-2">
        @include('layouts.system_users_nav_bar')
    </div>

    <div class="page-header page-header-light bg-white shadow-sm mb-3">
        <div class="container-fluid">
            <div class="page-header-content py-2 d-flex flex-column flex-md-row align-items-center justify-content-between">
                <h1 class="page-header-title font-weight-light mb-2 mb-md-0">
                    <div class="page-header-icon"><i class="fas fa-building text-primary mr-2"></i></div>
                    <span>Company Management</span>
                </h1>
                <div class="d-flex align-items-center">
                    @can('create', App\Models\Company::class)
                        <button class="btn btn-primary btn-sm px-3 shadow-sm" data-toggle="modal" data-target="#createCompanyModal">
                            <i class="fas fa-plus mr-1"></i> Add New Company
                        </button>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-2 p-0 p-md-2">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-3 small font-weight-bold" role="alert">
                <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                <button type="button" class="close py-2" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-3 small font-weight-bold" role="alert">
                <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                <button type="button" class="close py-2" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-3 small font-weight-bold" role="alert">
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

        {{-- Statistics Row --}}
        <div class="row mb-3">
            <div class="col-xl-4 col-md-4 mb-2">
                <div class="card border-left-primary shadow-sm h-100 py-2">
                    <div class="card-body p-2 px-3">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Registered Companies</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalCompanies }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-building fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-4 mb-2">
                <div class="card border-left-success shadow-sm h-100 py-2">
                    <div class="card-body p-2 px-3">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Companies</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeCompanies }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-4 mb-2">
                <div class="card border-left-secondary shadow-sm h-100 py-2">
                    <div class="card-body p-2 px-3">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Inactive Companies</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $inactiveCompanies }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-ban fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Companies Card & Table --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white font-weight-bold small py-2 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                <span><i class="fas fa-list mr-1 text-primary"></i> Company List ({{ $companies->total() }})</span>

                {{-- Filter & Search Form --}}
                <form method="GET" action="{{ route('companies.index') }}" class="form-inline mt-2 mt-md-0">
                    <div class="input-group input-group-sm mr-2 mb-1 mb-md-0">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search name, code, email...">
                    </div>
                    <select name="status" class="form-control form-control-sm mr-2 mb-1 mb-md-0">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <button class="btn btn-primary btn-sm px-2 mr-1" type="submit" title="Filter"><i class="fas fa-search"></i></button>
                    @if(request('search') || request('status'))
                        <a href="{{ route('companies.index') }}" class="btn btn-secondary btn-sm px-2" title="Reset"><i class="fas fa-undo"></i></a>
                    @endif
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-sm nowrap w-100 mb-0">
                        <thead class="thead-light small">
                            <tr>
                                <th style="width: 40px;" class="text-center">#</th>
                                <th>COMPANY NAME</th>
                                <th>CODE</th>
                                <th>CONTACT INFO</th>
                                <th>ADDRESS</th>
                                <th class="text-center">BRANCHES</th>
                                <th class="text-center">USERS</th>
                                <th class="text-center">STATUS</th>
                                <th class="text-right">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse($companies as $index => $company)
                                <tr>
                                    <td class="text-center align-middle">{{ $companies->firstItem() ? $companies->firstItem() + $index : $index + 1 }}</td>
                                    <td class="align-middle font-weight-bold">
                                        <i class="fas fa-building text-primary mr-1"></i> {{ $company->name }}
                                        @if($company->hrm_enabled)
                                            <span class="badge badge-info ml-1" title="HRM Synced: {{ $company->hrm_api_base_url }}">
                                                <i class="fas fa-sync-alt mr-1"></i> HRM
                                            </span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge badge-light border font-weight-bold text-dark">{{ $company->code }}</span>
                                    </td>
                                    <td class="align-middle">
                                        @if($company->email)
                                            <div><i class="fas fa-envelope text-muted mr-1"></i> {{ $company->email }}</div>
                                        @endif
                                        @if($company->phone)
                                            <div><i class="fas fa-phone text-muted mr-1"></i> {{ $company->phone }}</div>
                                        @endif
                                        @if(!$company->email && !$company->phone)
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="align-middle text-truncate" style="max-width: 200px;" title="{{ $company->address }}">
                                        {{ $company->address ?? '-' }}
                                    </td>
                                    <td class="text-center align-middle">
                                        <a href="{{ route('branches.index', ['company_id' => $company->id]) }}" class="badge badge-info px-2 py-1" title="View Branches">
                                            <i class="fas fa-code-branch mr-1"></i> {{ $company->branches_count }}
                                        </a>
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge badge-secondary px-2 py-1">
                                            <i class="fas fa-users mr-1"></i> {{ $company->users_count }}
                                        </span>
                                    </td>
                                    <td class="text-center align-middle">
                                        @if($company->is_active)
                                            <span class="badge badge-success px-2 py-1">Active</span>
                                        @else
                                            <span class="badge badge-danger px-2 py-1">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-right align-middle">
                                        <div class="btn-group btn-group-sm">
                                            @can('update', $company)
                                                <button type="button" 
                                                        class="btn btn-primary btn-sm edit-company-btn"
                                                        data-id="{{ $company->id }}"
                                                        data-name="{{ $company->name }}"
                                                        data-code="{{ $company->code }}"
                                                        data-email="{{ $company->email }}"
                                                        data-phone="{{ $company->phone }}"
                                                        data-address="{{ $company->address }}"
                                                        data-is_active="{{ $company->is_active ? '1' : '0' }}"
                                                        data-hrm_enabled="{{ $company->hrm_enabled ? '1' : '0' }}"
                                                        data-hrm_api_base_url="{{ $company->hrm_api_base_url }}"
                                                        title="Edit Company">
                                                    <i class="fas fa-pen"></i>
                                                </button>
                                                <form action="{{ route('companies.toggle-status', $company->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Change status for {{ $company->name }}? {{ $company->is_active ? 'Deactivating will deactivate all branches and users.' : '' }}');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-{{ $company->is_active ? 'warning' : 'success' }} btn-sm" title="{{ $company->is_active ? 'Deactivate' : 'Activate' }}">
                                                        <i class="fas fa-{{ $company->is_active ? 'ban' : 'check' }}"></i>
                                                    </button>
                                                </form>
                                            @endcan

                                            @can('delete', $company)
                                                <form action="{{ route('companies.destroy', $company->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete company {{ $company->name }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        <i class="fas fa-building fa-2x mb-2 d-block text-gray-300"></i>
                                        No companies found matching the criteria.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($companies->hasPages())
                    <div class="d-flex justify-content-between align-items-center p-2 border-top bg-light">
                        <small class="text-muted">Showing {{ $companies->firstItem() }} to {{ $companies->lastItem() }} of {{ $companies->total() }} companies</small>
                        {{ $companies->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Create Company Modal --}}
    @can('create', App\Models\Company::class)
        <div class="modal fade" id="createCompanyModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0 shadow">
                    <form action="{{ route('companies.store') }}" method="POST">
                        @csrf
                        <div class="modal-header bg-primary text-white py-2">
                            <h5 class="modal-title small font-weight-bold mb-0">
                                <i class="fas fa-plus-circle mr-1"></i> Add New Company
                            </h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body p-3">
                            <div class="form-row">
                                <div class="form-group col-md-8 mb-2">
                                    <label class="small font-weight-bold">Company Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control form-control-sm" required placeholder="e.g. Acme Services Ltd" value="{{ old('name') }}">
                                </div>
                                <div class="form-group col-md-4 mb-2">
                                    <label class="small font-weight-bold">Company Code <span class="text-danger">*</span></label>
                                    <input type="text" name="code" class="form-control form-control-sm text-uppercase" required placeholder="e.g. ACME" value="{{ old('code') }}">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6 mb-2">
                                    <label class="small font-weight-bold">Email Address</label>
                                    <input type="email" name="email" class="form-control form-control-sm" placeholder="e.g. info@acme.com" value="{{ old('email') }}">
                                </div>
                                <div class="form-group col-md-6 mb-2">
                                    <label class="small font-weight-bold">Phone Number</label>
                                    <input type="text" name="phone" class="form-control form-control-sm" placeholder="e.g. +94 11 234 5678" value="{{ old('phone') }}">
                                </div>
                            </div>

                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Head Office Address</label>
                                <textarea name="address" class="form-control form-control-sm" rows="2" placeholder="e.g. 123 Business Avenue, Colombo">{{ old('address') }}</textarea>
                            </div>

                            <div class="custom-control custom-switch mt-2">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="create_comp_active" checked>
                                <label class="custom-control-label small font-weight-bold" for="create_comp_active">Active Company</label>
                            </div>

                            <hr class="my-2">
                            <h6 class="small font-weight-bold text-primary mb-2"><i class="fas fa-network-wired mr-1"></i> HRM Integration (Optional)</h6>
                            <div class="custom-control custom-switch mb-2">
                                <input type="hidden" name="hrm_enabled" value="0">
                                <input type="checkbox" name="hrm_enabled" value="1" class="custom-control-input" id="create_hrm_enabled">
                                <label class="custom-control-label small font-weight-bold" for="create_hrm_enabled">Enable HRM System Sync</label>
                            </div>
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">HRM API Base URL</label>
                                <input type="url" name="hrm_api_base_url" class="form-control form-control-sm" placeholder="e.g. https://aws.erav.lk/SuperGenLankaHRM/api/v1" value="{{ old('hrm_api_base_url') }}">
                                <small class="form-text text-muted">Base URL of the HRM system (endpoint /GetEmployees will be appended)</small>
                            </div>
                        </div>
                        <div class="modal-footer bg-light py-2">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm px-3">
                                <i class="fas fa-save mr-1"></i> Save Company
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan

    {{-- Edit Company Modal --}}
    <div class="modal fade" id="editCompanyModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow">
                <form id="editCompanyForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-primary text-white py-2">
                        <h5 class="modal-title small font-weight-bold mb-0">
                            <i class="fas fa-edit mr-1"></i> Edit Company Details
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-3">
                        <div class="form-row">
                            <div class="form-group col-md-8 mb-2">
                                <label class="small font-weight-bold">Company Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="edit_comp_name" class="form-control form-control-sm" required>
                            </div>
                            <div class="form-group col-md-4 mb-2">
                                <label class="small font-weight-bold">Company Code <span class="text-danger">*</span></label>
                                <input type="text" name="code" id="edit_comp_code" class="form-control form-control-sm text-uppercase" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6 mb-2">
                                <label class="small font-weight-bold">Email Address</label>
                                <input type="email" name="email" id="edit_comp_email" class="form-control form-control-sm">
                            </div>
                            <div class="form-group col-md-6 mb-2">
                                <label class="small font-weight-bold">Phone Number</label>
                                <input type="text" name="phone" id="edit_comp_phone" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Head Office Address</label>
                            <textarea name="address" id="edit_comp_address" class="form-control form-control-sm" rows="2"></textarea>
                        </div>

                        <div class="custom-control custom-switch mt-2">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="edit_comp_active">
                            <label class="custom-control-label small font-weight-bold" for="edit_comp_active">Active Company</label>
                        </div>

                        <hr class="my-2">
                        <h6 class="small font-weight-bold text-primary mb-2"><i class="fas fa-network-wired mr-1"></i> HRM Integration (Optional)</h6>
                        <div class="custom-control custom-switch mb-2">
                            <input type="hidden" name="hrm_enabled" value="0">
                            <input type="checkbox" name="hrm_enabled" value="1" class="custom-control-input" id="edit_hrm_enabled">
                            <label class="custom-control-label small font-weight-bold" for="edit_hrm_enabled">Enable HRM System Sync</label>
                        </div>
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">HRM API Base URL</label>
                            <input type="url" name="hrm_api_base_url" id="edit_hrm_api_base_url" class="form-control form-control-sm" placeholder="e.g. https://aws.erav.lk/SuperGenLankaHRM/api/v1">
                            <small class="form-text text-muted">Base URL of the HRM system (endpoint /GetEmployees will be appended)</small>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm px-3">
                            <i class="fas fa-save mr-1"></i> Update Company
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function () {
            $('.edit-company-btn').on('click', function () {
                var id = $(this).data('id');
                var name = $(this).data('name');
                var code = $(this).data('code');
                var email = $(this).data('email') || '';
                var phone = $(this).data('phone') || '';
                var address = $(this).data('address') || '';
                var isActive = $(this).data('is_active') == '1';
                var hrmEnabled = $(this).data('hrm_enabled') == '1';
                var hrmUrl = $(this).data('hrm_api_base_url') || '';

                $('#edit_comp_name').val(name);
                $('#edit_comp_code').val(code);
                $('#edit_comp_email').val(email);
                $('#edit_comp_phone').val(phone);
                $('#edit_comp_address').val(address);
                $('#edit_comp_active').prop('checked', isActive);
                $('#edit_hrm_enabled').prop('checked', hrmEnabled);
                $('#edit_hrm_api_base_url').val(hrmUrl);

                $('#editCompanyForm').attr('action', '{{ url("companies") }}/' + id);
                $('#editCompanyModal').modal('show');
            });
        });
    </script>
@endsection
