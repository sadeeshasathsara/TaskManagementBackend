@extends('layouts.app')
@section('title', 'Dashboard — ' . (auth()->user()->company->name ?? config('app.name', 'User Management')))

@section('content')
<main>
    <div class="container-fluid mt-3">
        <div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #0b6b7a 0%, #1AC6D9 100%); color: #fff; border-radius: 16px;">
            <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between">
                <div>
                    <div class="small text-uppercase font-weight-bold mb-1" style="opacity: .85;">User Management Console</div>
                    <h2 class="font-weight-bold mb-1">Welcome, {{ auth()->user()->name }}</h2>
                    <p class="mb-0 small" style="opacity: .9;">
                        Role: {{ auth()->user()->getRoleNames()->implode(', ') ?: 'Standard User' }}
                        @if(auth()->user()->company)
                            &bull; Company: {{ auth()->user()->company->name }}
                        @endif
                        @if(auth()->user()->branch)
                            &bull; Branch: {{ auth()->user()->branch->name }}
                        @endif
                    </p>
                </div>
                @if(auth()->user()->hasAnyRole(['Super Admin', 'Company Admin']))
                    <div class="mt-3 mt-md-0 d-flex flex-wrap" style="gap: 8px;">
                        <a href="{{ route('users.create') }}" class="btn btn-light btn-sm font-weight-bold text-dark">
                            <i class="fas fa-user-plus mr-1"></i> Create User
                        </a>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-light btn-sm font-weight-bold">
                            <i class="fas fa-users mr-1"></i> Manage Users
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-lg-2 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small font-weight-bold text-uppercase">Total Users</div>
                        <div class="h3 font-weight-bold text-dark mt-1 mb-0">{{ $stats['total_users'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small font-weight-bold text-uppercase">Active Users</div>
                        <div class="h3 font-weight-bold text-success mt-1 mb-0">{{ $stats['active_users'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small font-weight-bold text-uppercase">Companies</div>
                        <div class="h3 font-weight-bold text-info mt-1 mb-0">{{ $stats['total_companies'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small font-weight-bold text-uppercase">Branches</div>
                        <div class="h3 font-weight-bold text-primary mt-1 mb-0">{{ $stats['total_branches'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small font-weight-bold text-uppercase">Roles</div>
                        <div class="h3 font-weight-bold text-warning mt-1 mb-0">{{ $stats['total_roles'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-2 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small font-weight-bold text-uppercase">Permissions</div>
                        <div class="h3 font-weight-bold text-secondary mt-1 mb-0">{{ $stats['total_permissions'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if(auth()->user()->hasAnyRole(['Super Admin', 'Company Admin']))
            <div class="card border-0 shadow-sm mt-2">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-history mr-2 text-info"></i>Recent Activity</h6>
                    <a href="{{ route('activity_log.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="pl-3">Description</th>
                                    <th>Module</th>
                                    <th>Event</th>
                                    <th>User</th>
                                    <th class="pr-3">When</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentActivities as $act)
                                    <tr>
                                        <td class="pl-3">{{ $act->description }}</td>
                                        <td><span class="badge badge-light border">{{ $act->log_name ?? 'default' }}</span></td>
                                        <td><span class="badge badge-info">{{ $act->event ?? 'log' }}</span></td>
                                        <td>{{ $act->causer?->name ?? 'System' }}</td>
                                        <td class="pr-3 text-muted small">{{ $act->created_at?->diffForHumans() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No activity recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</main>
@endsection
