@extends('layouts.app')

@section('title', 'User Type & Roles - SM')

@section('content')
    <div class="container-fluid mt-2">
        @include('layouts.system_users_nav_bar')
    </div>

    <div class="page-header page-header-light bg-white shadow-sm mb-3">
        <div class="container-fluid">
            <div class="page-header-content py-2 d-flex flex-column flex-md-row align-items-center justify-content-between">
                <h1 class="page-header-title font-weight-light mb-2 mb-md-0">
                    <div class="page-header-icon"><i data-feather="shield"></i></div>
                    <span>User Type & Access Roles</span>
                </h1>
                <a href="{{ route('roles.create') }}" class="btn btn-primary btn-sm px-3">
                    <i class="fas fa-plus mr-1"></i> Add New Role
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

        {{-- Roles Table / List Card --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white font-weight-bold small py-2 d-flex align-items-center justify-content-between">
                <span><i class="fas fa-user-shield mr-1 text-primary"></i> Defined Roles & Privilege Summary</span>
                <span class="badge badge-light border">{{ $roles->count() }} Roles Configured</span>
            </div>
            <div class="card-body p-2">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-sm nowrap w-100 mb-0" id="dataTable">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>ROLE NAME</th>
                                <th>USERS ASSIGNED</th>
                                <th>PERMISSIONS COUNT</th>
                                <th>SAMPLE PRIVILEGES</th>
                                <th class="text-right">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($roles as $index => $role)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="font-weight-bold">
                                      {{ $role->name }}
                                    </td>
                                    <td>
                                        <span class="badge badge-light border font-weight-normal">
                                            <i class="fas fa-users mr-1 text-muted"></i> {{ $role->users_count }} Users
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-light border font-weight-normal">
                                            <i class="fas fa-key mr-1 text-info"></i> {{ $role->permissions->count() }} Permissions
                                        </span>
                                    </td>
                                    <td class="small">
                                        @if($role->name === 'Super Admin')
                                            <span class="badge badge-primary font-weight-normal">Full System Access (All Privileges)</span>
                                        @else
                                            @forelse($role->permissions->take(3) as $perm)
                                                <span class="badge badge-light border font-weight-normal mr-1">{{ $perm->name }}</span>
                                            @empty
                                                <span class="text-muted font-italic">No permissions assigned</span>
                                            @endforelse
                                            @if($role->permissions->count() > 3)
                                                <span class="badge badge-light text-muted border font-weight-normal">+{{ $role->permissions->count() - 3 }} more</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-primary btn-sm mr-1" title="Configure Permissions">
                                                <i class="fas fa-pen"></i>
                                            </a>

                                            @if($role->name !== 'Super Admin')
                                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete role {{ $role->name }}?');" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete Role">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="fas fa-shield-alt fa-2x mb-2 d-block text-gray-300"></i>
                                        No roles found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
