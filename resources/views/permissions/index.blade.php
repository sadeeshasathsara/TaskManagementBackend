@extends('layouts.app')

@section('title', 'User Privilege & Permissions - SM')

@section('content')
    <div class="container-fluid mt-2">
        @include('layouts.system_users_nav_bar')
    </div>

    <div class="page-header page-header-light bg-white shadow-sm mb-3">
        <div class="container-fluid">
            <div class="page-header-content py-2 d-flex flex-column flex-md-row align-items-center justify-content-between">
                <h1 class="page-header-title font-weight-light mb-2 mb-md-0">
                    <div class="page-header-icon"><i data-feather="key"></i></div>
                    <span>User Privilege & Permissions Matrix</span>
                </h1>
                <button type="button" class="btn btn-primary btn-sm px-3" data-toggle="modal" data-target="#newPermModal">
                    <i class="fas fa-plus mr-1"></i> Add New Permission
                </button>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-2 p-0 p-md-2">
        {{-- Alerts --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-2 small font-weight-bold" role="alert">
                <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                <button type="button" class="close py-2" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-2 small font-weight-bold" role="alert">
                <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                <button type="button" class="close py-2" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- Permissions Grid by Module --}}
        @forelse($permissions as $module => $perms)
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white font-weight-bold small py-2 d-flex align-items-center justify-content-between">
                    <span>
                        <i class="fas fa-folder-open mr-1 text-primary"></i> 
                        <span class="text-uppercase">{{ $module }}</span> MODULE
                    </span>
                    <span class="badge badge-light border">{{ $perms->count() }} Permissions</span>
                </div>
                <div class="card-body p-2">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm nowrap w-100 mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 250px;">PERMISSION KEY</th>
                                    <th>ACTION NAME</th>
                                    <th>GRANTED ROLES</th>
                                    <th class="text-right" style="width: 80px;">ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($perms as $perm)
                                    <tr>
                                        <td class="font-weight-bold font-monospace small text-primary">
                                            {{ $perm->name }}
                                        </td>
                                        <td class="small font-weight-bold">
                                            {{ ucwords(str_replace(['.', '-', '_'], ' ', explode('.', $perm->name)[1] ?? $perm->name)) }}
                                        </td>
                                        <td class="small">
                                            @php
                                                $grantedRoles = $roles->filter(fn($r) => $r->hasPermissionTo($perm->name));
                                            @endphp
                                            @forelse($grantedRoles as $r)
                                                <span class="badge badge-light border font-weight-normal mr-1">
                                                    {{ $r->name }}
                                                </span>
                                            @empty
                                                <span class="text-muted font-italic">Unassigned</span>
                                            @endforelse
                                        </td>
                                        <td class="text-right">
                                            <form action="{{ route('permissions.destroy', $perm->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete permission {{ $perm->name }}?');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Delete Permission">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="card shadow-sm">
                <div class="card-body text-center py-5 text-muted">
                    <i class="fas fa-key fa-3x mb-3 text-gray-300 d-block"></i>
                    No permissions registered yet. Click "Add New Permission" to register one.
                </div>
            </div>
        @endforelse
    </div>

    {{-- Add Permission Modal --}}
    <div class="modal fade" id="newPermModal" tabindex="-1" role="dialog" aria-labelledby="newPermModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header py-2 bg-light">
                    <h5 class="modal-title font-weight-bold small" id="newPermModalLabel">
                        <i class="fas fa-plus-circle mr-1 text-primary"></i> Register New Permission
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('permissions.store') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="modal-body p-3">
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Module Name*</label>
                            <input type="text" name="module" required placeholder="e.g. jobs, inventory, customers" class="form-control form-control-sm">
                        </div>
                        <div class="form-group mb-0">
                            <label class="small font-weight-bold">Action Name*</label>
                            <input type="text" name="action" required placeholder="e.g. view, create, edit, delete, approve" class="form-control form-control-sm">
                            <small class="form-text text-muted">Combined key will be saved as <code>module.action</code></small>
                        </div>
                    </div>

                    <div class="modal-footer py-2">
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm px-3">
                            <i class="far fa-save mr-1"></i> Create Permission
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
