@extends('layouts.app')

@section('title', 'User Account - SM')

@section('content')
    <div class="container-fluid mt-2">
        @include('layouts.system_users_nav_bar')
    </div>

    <div class="page-header page-header-light bg-white shadow-sm mb-3">
        <div class="container-fluid">
            <div class="page-header-content py-2 d-flex flex-column flex-md-row align-items-center justify-content-between">
                <h1 class="page-header-title font-weight-light mb-2 mb-md-0">
                    <div class="page-header-icon"><i data-feather="user"></i></div>
                    <span>User Account</span>
                </h1>
                <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm px-3">
                    <i class="fas fa-user-plus mr-1"></i> Add New User
                </a>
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

        {{-- Filter Card --}}
        <div class="card shadow-sm mb-2">
            <div class="card-body p-2">
                <form method="GET" action="{{ route('users.index') }}">
                    <div class="form-row align-items-center">
                        <div class="col-12 col-md-4 mb-1">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..." class="form-control form-control-sm">
                        </div>
                        <div class="col-6 col-md-3 mb-1">
                            <select name="role" class="form-control form-control-sm">
                                <option value="">All Roles</option>
                                @foreach($roles as $roleName)
                                    <option value="{{ $roleName }}" {{ request('role') == $roleName ? 'selected' : '' }}>{{ $roleName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-3 mb-1">
                            <select name="status" class="form-control form-control-sm">
                                <option value="">All Statuses</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-2 mb-1 d-flex">
                            <button type="submit" class="btn btn-primary btn-sm flex-fill mr-1">
                                <i class="fas fa-filter mr-1"></i> Filter
                            </button>
                            @if(request()->hasAny(['search', 'role', 'status']))
                                <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm" title="Reset Filters">
                                    <i class="fas fa-undo"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- User List Card --}}
        <div class="card shadow-sm">
            <div class="card-body p-2">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm nowrap w-100 mb-0" id="dataTable">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>NAME</th>
                                <th>EMAIL / USERNAME</th>
                                <th>ROLE / TYPE</th>
                                <th>COMPANY & BRANCH</th>
                                <th>STATUS</th>
                                <th class="text-right">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $index => $user)
                                <tr>
                                    <td>{{ $users->firstItem() ? $users->firstItem() + $index : $index + 1 }}</td>
                                    <td class="font-weight-bold">{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @forelse($user->roles as $role)
                                            <span class="badge {{ $role->name === 'Super Admin' ? 'badge-primary' : 'badge-light border' }}">
                                                {{ $role->name }}
                                            </span>
                                        @empty
                                            <span class="text-muted small italic">No role</span>
                                        @endforelse

                                        @if($user->permissions->isNotEmpty())
                                            <span class="badge badge-info ml-1" title="Direct Permissions: {{ $user->permissions->pluck('name')->implode(', ') }}" style="cursor: help;">
                                                +{{ $user->permissions->count() }} direct
                                            </span>
                                        @endif
                                    </td>
                                    <td class="small">
                                        {{ $user->company->name ?? 'Head Office' }}
                                        @if($user->branch)
                                            <span class="text-muted">({{ $user->branch->name }})</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('users.toggle-status', $user->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="badge {{ $user->is_active ? 'badge-success' : 'badge-warning' }} border-0" style="cursor: pointer;" title="Click to toggle status">
                                                <i class="fas {{ $user->is_active ? 'fa-check' : 'fa-times' }} mr-1"></i>
                                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-right">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary btn-sm mr-1" title="Edit">
                                                <i class="fas fa-pen"></i>
                                            </a>

                                            <form action="{{ route('users.toggle-status', $user->id) }}" method="POST" class="d-inline mr-1">
                                                @csrf
                                                @method('PATCH')
                                                @if($user->is_active)
                                                    <button type="submit" onclick="return confirm('Are you sure you want to deactivate this user?');" class="btn btn-success btn-sm" title="Active (click to deactivate)">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                @else
                                                    <button type="submit" onclick="return confirm('Are you sure you want to activate this user?');" class="btn btn-warning btn-sm" title="Inactive (click to activate)">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                @endif
                                            </form>

                                            @if(auth()->id() !== $user->id)
                                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="fas fa-user-slash fa-2x mb-2 d-block text-gray-300"></i>
                                        No user accounts found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                    <div class="d-flex justify-content-end mt-2 p-2">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
