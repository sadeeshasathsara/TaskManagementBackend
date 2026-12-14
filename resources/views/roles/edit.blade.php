@extends('layouts.app')

@section('title', 'Edit Role & Permissions - SM')

@section('content')
    <div class="container-fluid mt-2">
        @include('layouts.system_users_nav_bar')
    </div>

    <div class="page-header page-header-light bg-white shadow-sm mb-3">
        <div class="container-fluid">
            <div class="page-header-content py-2 d-flex flex-column flex-md-row align-items-center justify-content-between">
                <h1 class="page-header-title font-weight-light mb-2 mb-md-0">
                    <div class="page-header-icon"><i data-feather="shield"></i></div>
                    <span>Edit Role: {{ $role->name }}</span>
                </h1>
                <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Roles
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

        <form action="{{ route('roles.update', $role->id) }}" method="POST" autocomplete="off">
            @csrf
            @method('PUT')

            {{-- Role Name Card --}}
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white font-weight-bold small py-2">
                    <i class="fas fa-id-badge mr-1 text-primary"></i> Role Information
                </div>
                <div class="card-body p-3">
                    <div class="form-group mb-0" style="max-width: 450px;">
                        <label class="small font-weight-bold">Role Name*</label>
                        <input type="text" name="name" value="{{ old('name', $role->name) }}" {{ $role->name === 'Super Admin' ? 'readonly' : 'required' }} class="form-control form-control-sm {{ $role->name === 'Super Admin' ? 'bg-light' : '' }}">
                        @if($role->name === 'Super Admin')
                            <small class="form-text text-primary font-weight-bold"><i class="fas fa-info-circle mr-1"></i> Super Admin has global bypass and all permissions enabled.</small>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Permissions Assignment Matrix Card --}}
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white font-weight-bold small py-2 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                    <span><i class="fas fa-key mr-1 text-primary"></i> Role Permissions Matrix</span>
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
                    @if($permissions->isEmpty())
                        <div class="py-4 text-center text-muted small">
                            No permissions found. You can define permissions in the <a href="{{ route('permissions.index') }}">Permission Matrix</a>.
                        </div>
                    @else
                        <div class="row">
                            @foreach($permissions as $module => $perms)
                                <div class="col-12 col-md-6 col-lg-4 mb-3">
                                    <div class="border rounded p-2 bg-light h-100">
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
                                                       {{ in_array($perm->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                                <label class="custom-control-label small" for="perm_{{ $perm->id }}">
                                                    {{ ucwords(str_replace(['.', '-', '_'], ' ', $perm->name)) }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="card-footer bg-white text-right py-2">
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary btn-sm px-3 mr-1">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="far fa-save mr-1"></i> Update Role Permissions
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        function toggleModule(module) {
            const checkboxes = document.querySelectorAll('.perm-group-' + module);
            const anyUnchecked = Array.from(checkboxes).some(cb => !cb.checked);
            checkboxes.forEach(cb => cb.checked = anyUnchecked);
        }

        function toggleAllGlobal(state) {
            document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = state);
        }
    </script>
@endsection
