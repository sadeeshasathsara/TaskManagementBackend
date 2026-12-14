@extends('layouts.app')

@section('title', 'Branch Management - SM')

@section('content')
    <div class="container-fluid mt-2">
        @include('layouts.system_users_nav_bar')
    </div>

    <div class="page-header page-header-light bg-white shadow-sm mb-3">
        <div class="container-fluid">
            <div class="page-header-content py-2 d-flex flex-column flex-md-row align-items-center justify-content-between">
                <h1 class="page-header-title font-weight-light mb-2 mb-md-0">
                    <div class="page-header-icon"><i class="fas fa-code-branch text-primary mr-2"></i></div>
                    <span>Branch Management</span>
                </h1>
                <div class="d-flex align-items-center">
                    @can('create', App\Models\Branch::class)
                        <button class="btn btn-primary btn-sm px-3 shadow-sm" data-toggle="modal" data-target="#createBranchModal">
                            <i class="fas fa-plus mr-1"></i> Add New Branch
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
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Branches</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalBranches }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-code-branch fa-2x text-gray-300"></i>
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
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Branches</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeBranches }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-4 mb-2">
                <div class="card border-left-info shadow-sm h-100 py-2">
                    <div class="card-body p-2 px-3">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Main / HQ Branches</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $mainBranches }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-star fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Branches Table Card --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white font-weight-bold small py-2 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                <span><i class="fas fa-list mr-1 text-primary"></i> Branch List ({{ $branches->total() }})</span>

                {{-- Filter & Search Form --}}
                <form method="GET" action="{{ route('branches.index') }}" class="form-inline mt-2 mt-md-0">
                    <div class="input-group input-group-sm mr-2 mb-1 mb-md-0">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search branch, code, phone...">
                    </div>

                    @if($isSuperAdmin && $companies->count() > 1)
                        <select name="company_id" class="form-control form-control-sm mr-2 mb-1 mb-md-0">
                            <option value="">All Companies</option>
                            @foreach($companies as $comp)
                                <option value="{{ $comp->id }}" {{ request('company_id') == $comp->id ? 'selected' : '' }}>
                                    {{ $comp->name }}
                                </option>
                            @endforeach
                        </select>
                    @endif

                    <select name="status" class="form-control form-control-sm mr-2 mb-1 mb-md-0">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>

                    <button class="btn btn-primary btn-sm px-2 mr-1" type="submit" title="Filter"><i class="fas fa-search"></i></button>
                    @if(request('search') || request('company_id') || request('status'))
                        <a href="{{ route('branches.index') }}" class="btn btn-secondary btn-sm px-2" title="Reset"><i class="fas fa-undo"></i></a>
                    @endif
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-sm nowrap w-100 mb-0">
                        <thead class="thead-light small">
                            <tr>
                                <th style="width: 40px;" class="text-center">#</th>
                                <th>BRANCH NAME</th>
                                <th>CODE</th>
                                <th>COMPANY</th>
                                <th>PHONE</th>
                                <th>ADDRESS</th>
                                <th class="text-center">MAIN BRANCH</th>
                                <th class="text-center">USERS</th>
                                <th class="text-center">STATUS</th>
                                <th class="text-right">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse($branches as $index => $branch)
                                <tr>
                                    <td class="text-center align-middle">{{ $branches->firstItem() ? $branches->firstItem() + $index : $index + 1 }}</td>
                                    <td class="align-middle font-weight-bold">
                                        <i class="fas fa-code-branch text-primary mr-1"></i> {{ $branch->name }}
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge badge-light border font-weight-bold text-dark">{{ $branch->branch_code }}</span>
                                    </td>
                                    <td class="align-middle">
                                        @if($branch->company)
                                            <span class="badge badge-primary-soft text-primary font-weight-bold">
                                                <i class="fas fa-building mr-1"></i> {{ $branch->company->name }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        {{ $branch->phone ?? '-' }}
                                    </td>
                                    <td class="align-middle text-truncate" style="max-width: 180px;" title="{{ $branch->address }}">
                                        {{ $branch->address ?? '-' }}
                                    </td>
                                    <td class="text-center align-middle">
                                        @if($branch->is_main_branch)
                                            <span class="badge badge-warning text-dark font-weight-bold px-2 py-1">
                                                <i class="fas fa-star mr-1"></i> Main Branch
                                            </span>
                                        @else
                                            <span class="text-muted small">No</span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge badge-secondary px-2 py-1">
                                            <i class="fas fa-users mr-1"></i> {{ $branch->users_count }}
                                        </span>
                                    </td>
                                    <td class="text-center align-middle">
                                        @if($branch->is_active)
                                            <span class="badge badge-success px-2 py-1">Active</span>
                                        @else
                                            <span class="badge badge-danger px-2 py-1">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-right align-middle">
                                        <div class="btn-group btn-group-sm">
                                            @can('update', $branch)
                                                <button type="button" 
                                                        class="btn btn-primary btn-sm edit-branch-btn"
                                                        data-id="{{ $branch->id }}"
                                                        data-company_id="{{ $branch->company_id }}"
                                                        data-name="{{ $branch->name }}"
                                                        data-branch_code="{{ $branch->branch_code }}"
                                                        data-phone="{{ $branch->phone }}"
                                                        data-address="{{ $branch->address }}"
                                                        data-is_main_branch="{{ $branch->is_main_branch ? '1' : '0' }}"
                                                        data-is_active="{{ $branch->is_active ? '1' : '0' }}"
                                                        title="Edit Branch">
                                                    <i class="fas fa-pen"></i>
                                                </button>
                                                <form action="{{ route('branches.toggle-status', $branch->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Change status for {{ $branch->name }}?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-{{ $branch->is_active ? 'warning' : 'success' }} btn-sm" title="{{ $branch->is_active ? 'Deactivate' : 'Activate' }}">
                                                        <i class="fas fa-{{ $branch->is_active ? 'ban' : 'check' }}"></i>
                                                    </button>
                                                </form>
                                            @endcan

                                            @can('delete', $branch)
                                                <form action="{{ route('branches.destroy', $branch->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete branch {{ $branch->name }}?');">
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
                                    <td colspan="10" class="text-center py-4 text-muted">
                                        <i class="fas fa-code-branch fa-2x mb-2 d-block text-gray-300"></i>
                                        No branches found matching the criteria.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($branches->hasPages())
                    <div class="d-flex justify-content-between align-items-center p-2 border-top bg-light">
                        <small class="text-muted">Showing {{ $branches->firstItem() }} to {{ $branches->lastItem() }} of {{ $branches->total() }} branches</small>
                        {{ $branches->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Create Branch Modal --}}
    @can('create', App\Models\Branch::class)
        <div class="modal fade" id="createBranchModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0 shadow">
                    <form action="{{ route('branches.store') }}" method="POST">
                        @csrf
                        <div class="modal-header bg-primary text-white py-2">
                            <h5 class="modal-title small font-weight-bold mb-0">
                                <i class="fas fa-plus-circle mr-1"></i> Add New Branch
                            </h5>
                            <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body p-3">
                            @if($isSuperAdmin)
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Assigned Company <span class="text-danger">*</span></label>
                                    <select name="company_id" class="form-control form-control-sm" required>
                                        <option value="">Select Company...</option>
                                        @foreach($companies as $comp)
                                            <option value="{{ $comp->id }}" {{ old('company_id', request('company_id')) == $comp->id ? 'selected' : '' }}>
                                                {{ $comp->name }} ({{ $comp->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @else
                                <input type="hidden" name="company_id" value="{{ auth()->user()->company_id ?? session('company_id') }}">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold text-muted">Company</label>
                                    <div class="form-control form-control-sm bg-light font-weight-bold">
                                        {{ auth()->user()->company->name ?? 'My Assigned Company' }}
                                    </div>
                                </div>
                            @endif

                            <div class="form-row">
                                <div class="form-group col-md-8 mb-2">
                                    <label class="small font-weight-bold">Branch Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control form-control-sm" required placeholder="e.g. Colombo Central Branch" value="{{ old('name') }}">
                                </div>
                                <div class="form-group col-md-4 mb-2">
                                    <label class="small font-weight-bold">Branch Code <span class="text-danger">*</span></label>
                                    <input type="text" name="branch_code" class="form-control form-control-sm text-uppercase" required placeholder="e.g. BR-COL" value="{{ old('branch_code') }}">
                                </div>
                            </div>

                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Contact Phone</label>
                                <input type="text" name="phone" class="form-control form-control-sm" placeholder="e.g. +94 11 987 6543" value="{{ old('phone') }}">
                            </div>

                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Branch Address</label>
                                <textarea name="address" class="form-control form-control-sm" rows="2" placeholder="e.g. 45 Main Street, Colombo 03">{{ old('address') }}</textarea>
                            </div>

                            <div class="form-row mt-2">
                                <div class="col-6">
                                    <div class="custom-control custom-checkbox">
                                        <input type="hidden" name="is_main_branch" value="0">
                                        <input type="checkbox" name="is_main_branch" value="1" class="custom-control-input" id="create_is_main_branch" {{ old('is_main_branch') == '1' ? 'checked' : '' }}>
                                        <label class="custom-control-label small font-weight-bold" for="create_is_main_branch">Main Headquarters</label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="custom-control custom-switch">
                                        <input type="hidden" name="is_active" value="0">
                                        <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="create_branch_active" checked>
                                        <label class="custom-control-label small font-weight-bold" for="create_branch_active">Active Branch</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light py-2">
                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm px-3">
                                <i class="fas fa-save mr-1"></i> Save Branch
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcan

    {{-- Edit Branch Modal --}}
    <div class="modal fade" id="editBranchModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow">
                <form id="editBranchForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header bg-primary text-white py-2">
                        <h5 class="modal-title small font-weight-bold mb-0">
                            <i class="fas fa-edit mr-1"></i> Edit Branch Details
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-3">
                        @if($isSuperAdmin)
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Assigned Company <span class="text-danger">*</span></label>
                                <select name="company_id" id="edit_branch_company_id" class="form-control form-control-sm" required>
                                    @foreach($companies as $comp)
                                        <option value="{{ $comp->id }}">
                                            {{ $comp->name }} ({{ $comp->code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <input type="hidden" name="company_id" id="edit_branch_company_id" value="{{ auth()->user()->company_id ?? session('company_id') }}">
                        @endif

                        <div class="form-row">
                            <div class="form-group col-md-8 mb-2">
                                <label class="small font-weight-bold">Branch Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="edit_branch_name" class="form-control form-control-sm" required>
                            </div>
                            <div class="form-group col-md-4 mb-2">
                                <label class="small font-weight-bold">Branch Code <span class="text-danger">*</span></label>
                                <input type="text" name="branch_code" id="edit_branch_code" class="form-control form-control-sm text-uppercase" required>
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Contact Phone</label>
                            <input type="text" name="phone" id="edit_branch_phone" class="form-control form-control-sm">
                        </div>

                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Branch Address</label>
                            <textarea name="address" id="edit_branch_address" class="form-control form-control-sm" rows="2"></textarea>
                        </div>

                        <div class="form-row mt-2">
                            <div class="col-6">
                                <div class="custom-control custom-checkbox">
                                    <input type="hidden" name="is_main_branch" value="0">
                                    <input type="checkbox" name="is_main_branch" value="1" class="custom-control-input" id="edit_is_main_branch">
                                    <label class="custom-control-label small font-weight-bold" for="edit_is_main_branch">Main Headquarters</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="custom-control custom-switch">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="edit_branch_active">
                                    <label class="custom-control-label small font-weight-bold" for="edit_branch_active">Active Branch</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm px-3">
                            <i class="fas fa-save mr-1"></i> Update Branch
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
            $('.edit-branch-btn').on('click', function () {
                var id = $(this).data('id');
                var companyId = $(this).data('company_id');
                var name = $(this).data('name');
                var branchCode = $(this).data('branch_code');
                var phone = $(this).data('phone') || '';
                var address = $(this).data('address') || '';
                var isMainBranch = $(this).data('is_main_branch') == '1';
                var isActive = $(this).data('is_active') == '1';

                $('#edit_branch_company_id').val(companyId);
                $('#edit_branch_name').val(name);
                $('#edit_branch_code').val(branchCode);
                $('#edit_branch_phone').val(phone);
                $('#edit_branch_address').val(address);
                $('#edit_is_main_branch').prop('checked', isMainBranch);
                $('#edit_branch_active').prop('checked', isActive);

                $('#editBranchForm').attr('action', '{{ url("branches") }}/' + id);
                $('#editBranchModal').modal('show');
            });
        });
    </script>
@endsection
