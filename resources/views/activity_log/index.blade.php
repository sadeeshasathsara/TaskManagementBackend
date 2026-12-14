@extends('layouts.app')

@section('title', 'Activity Log - System Users')

@section('content')
    <div class="container-fluid mt-2">
        @include('layouts.system_users_nav_bar')
    </div>

    <div class="page-header page-header-light bg-white shadow-sm mb-3">
        <div class="container-fluid">
            <div class="page-header-content py-2 d-flex flex-column flex-md-row align-items-center justify-content-between">
                <h1 class="page-header-title font-weight-light mb-2 mb-md-0">
                    <div class="page-header-icon"><i class="fas fa-history text-primary"></i></div>
                    <span>System Activity Log</span>
                </h1>
                <div class="d-flex align-items-center" style="gap: 8px;">
                    <span class="badge badge-light border px-2 py-1 small">
                        <i class="fas fa-database mr-1 text-muted"></i> Total: <strong>{{ number_format($stats['total']) }}</strong>
                    </span>
                    <span class="badge badge-success px-2 py-1 small">
                        <i class="fas fa-plus mr-1"></i> Created: <strong>{{ $stats['created'] }}</strong>
                    </span>
                    <span class="badge badge-info px-2 py-1 small">
                        <i class="fas fa-edit mr-1"></i> Updated: <strong>{{ $stats['updated'] }}</strong>
                    </span>
                    <span class="badge badge-danger px-2 py-1 small">
                        <i class="fas fa-trash mr-1"></i> Deleted: <strong>{{ $stats['deleted'] }}</strong>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid mt-2 p-0 p-md-2">
        {{-- Filter Card --}}
        <div class="card shadow-sm mb-3">
            <div class="card-body p-3">
                <form method="GET" action="{{ route('activity_log.index') }}">
                    <div class="form-row align-items-center">
                        <div class="col-12 col-md-3 mb-2 mb-md-0">
                            <label class="small font-weight-bold text-muted mb-1">Search keyword:</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search description, user..." class="form-control form-control-sm">
                        </div>
                        <div class="col-6 col-md-2 mb-2 mb-md-0">
                            <label class="small font-weight-bold text-muted mb-1">Module:</label>
                            <select name="log_name" class="form-control form-control-sm">
                                <option value="">All Modules</option>
                                @foreach($logNames as $name)
                                    <option value="{{ $name }}" {{ request('log_name') == $name ? 'selected' : '' }}>
                                        {{ ucwords(str_replace('_', ' ', $name)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-2 mb-2 mb-md-0">
                            <label class="small font-weight-bold text-muted mb-1">Performed by:</label>
                            <select name="user_id" class="form-control form-control-sm">
                                <option value="">All Users</option>
                                @foreach($users as $u)
                                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                                        {{ $u->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-1 mb-2 mb-md-0">
                            <label class="small font-weight-bold text-muted mb-1">Event:</label>
                            <select name="event" class="form-control form-control-sm">
                                <option value="">All</option>
                                <option value="created" {{ request('event') === 'created' ? 'selected' : '' }}>Created</option>
                                <option value="updated" {{ request('event') === 'updated' ? 'selected' : '' }}>Updated</option>
                                <option value="deleted" {{ request('event') === 'deleted' ? 'selected' : '' }}>Deleted</option>
                                <option value="login" {{ request('event') === 'login' ? 'selected' : '' }}>Login</option>
                                <option value="logout" {{ request('event') === 'logout' ? 'selected' : '' }}>Logout</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-2 mb-2 mb-md-0">
                            <label class="small font-weight-bold text-muted mb-1">Date from:</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-6 col-md-2 mb-2 mb-md-0">
                            <label class="small font-weight-bold text-muted mb-1">Date to:</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-12 col-md-1 d-flex align-self-end mt-2 mt-md-0">
                            <button type="submit" class="btn btn-primary btn-sm flex-fill mr-1 font-weight-bold" title="Apply Filter">
                                <i class="fas fa-filter"></i>
                            </button>
                            @if(request()->hasAny(['search', 'user_id', 'event', 'date_from', 'date_to', 'log_name']))
                                <a href="{{ route('activity_log.index') }}" class="btn btn-secondary btn-sm" title="Clear Filters">
                                    <i class="fas fa-undo"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Activity List Table Card --}}
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-sm nowrap w-100 mb-0" id="activityTable">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 50px;" class="text-center">#</th>
                                <th style="width: 170px;">DATE &amp; TIME</th>
                                <th>PERFORMED BY</th>
                                <th>EVENT</th>
                                <th>MODULE</th>
                                <th>DESCRIPTION</th>
                                <th class="text-right" style="width: 90px;">DETAILS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $index => $activity)
                                @php
                                    $badgeClass = match($activity->event) {
                                        'created' => 'badge-success',
                                        'updated' => 'badge-info',
                                        'deleted' => 'badge-danger',
                                        default   => 'badge-secondary'
                                    };
                                    $causer = $activity->causer;
                                    $initials = $causer ? strtoupper(substr($causer->name, 0, 2)) : 'SYS';
                                @endphp
                                <tr>
                                    <td class="text-center font-weight-bold text-muted">{{ $activity->id }}</td>
                                    <td>
                                        <div class="small font-weight-bold text-dark">
                                            {{ $activity->created_at->format('d M Y, h:i A') }}
                                        </div>
                                        <div class="text-muted" style="font-size: 11px;">
                                            {{ $activity->created_at->diffForHumans() }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-light border text-primary font-weight-bold d-flex align-items-center justify-content-center mr-2" style="width: 28px; height: 28px; font-size: 10px;">
                                                {{ $initials }}
                                            </div>
                                            <div>
                                                <div class="font-weight-bold small text-dark">
                                                    {{ $causer ? $causer->name : 'System / Automated' }}
                                                </div>
                                                @if($causer)
                                                    <div class="text-muted" style="font-size: 11px;">{{ $causer->email }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $badgeClass }} px-2 py-1 font-weight-bold text-uppercase" style="font-size: 11px;">
                                            {{ $activity->event ?: ($activity->log_name ?: 'LOG') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($activity->subject_type)
                                            <span class="badge badge-light border text-dark font-weight-bold px-2 py-1">
                                                {{ class_basename($activity->subject_type) }} #{{ $activity->subject_id }}
                                            </span>
                                        @else
                                            <span class="text-muted small">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-dark small">{{ $activity->description }}</span>
                                    </td>
                                    <td class="text-right">
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-view-diff py-1 px-2 font-weight-bold" data-id="{{ $activity->id }}" style="font-size: 11px;">
                                            <i class="fas fa-eye mr-1"></i> Diff
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fas fa-clipboard-list fa-3x mb-3 opacity-25"></i>
                                        <p class="font-weight-bold mb-0">No activity logs recorded yet.</p>
                                        <small>User and entity actions will appear here automatically.</small>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($activities->hasPages())
                <div class="card-footer bg-white py-2 d-flex justify-content-between align-items-center">
                    <span class="small text-muted">
                        Showing {{ $activities->firstItem() }} to {{ $activities->lastItem() }} of {{ $activities->total() }} entries
                    </span>
                    {{ $activities->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Activity Details / Diff Modal --}}
    <div class="modal fade" id="activityModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white py-2">
                    <h5 class="modal-title font-weight-bold small mb-0">
                        <i class="fas fa-info-circle mr-1"></i> Activity Log Details #<span id="modalActivityId"></span>
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-3">
                    <div class="row mb-3 bg-light rounded p-2 border mx-0 small">
                        <div class="col-md-6 mb-1">
                            <span class="text-muted">Action:</span>
                            <span class="font-weight-bold text-dark ml-1" id="modalAction"></span>
                        </div>
                        <div class="col-md-6 mb-1">
                            <span class="text-muted">Timestamp:</span>
                            <span class="font-weight-bold text-dark ml-1" id="modalDate"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted">Performed By:</span>
                            <span class="font-weight-bold text-primary ml-1" id="modalUser"></span>
                        </div>
                        <div class="col-md-6">
                            <span class="text-muted">Target Subject:</span>
                            <span class="font-weight-bold text-dark ml-1" id="modalSubject"></span>
                        </div>
                    </div>

                    <h6 class="font-weight-bold small text-muted text-uppercase mb-2">
                        <i class="fas fa-exchange-alt mr-1"></i> Changes Recorded
                    </h6>

                    <div id="diffContainer">
                        <table class="table table-bordered table-sm small mb-0" id="diffTable">
                            <thead class="thead-light">
                                <tr>
                                    <th style="width: 25%;">Field</th>
                                    <th style="width: 37.5%;" class="text-danger">Old Value</th>
                                    <th style="width: 37.5%;" class="text-success">New Value</th>
                                </tr>
                            </thead>
                            <tbody id="diffBody">
                            </tbody>
                        </table>
                        <div id="noDiffNotice" class="alert alert-light border py-2 text-center text-muted small mt-2" style="display:none;">
                            No field modifications or snapshot attributes were attached to this activity.
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('.btn-view-diff').on('click', function() {
            let id = $(this).data('id');
            $('#modalActivityId').text(id);

            $.ajax({
                url: "{{ url('activity-log') }}/" + id,
                type: 'GET',
                success: function(res) {
                    if (res.success) {
                        $('#modalAction').text(res.description);
                        $('#modalDate').text(res.created_at);
                        $('#modalUser').text(res.causer);
                        $('#modalSubject').text(res.subject);

                        let diffBody = $('#diffBody');
                        diffBody.empty();

                        let attributes = res.attributes || {};
                        let old = res.old || {};
                        let keys = Object.keys(Object.assign({}, attributes, old));

                        // Exclude hidden/internal fields
                        keys = keys.filter(k => !['password', 'remember_token'].includes(k));

                        if (keys.length > 0) {
                            $('#diffTable').show();
                            $('#noDiffNotice').hide();

                            keys.forEach(function(key) {
                                let oldVal = old[key] !== undefined ? (typeof old[key] === 'object' ? JSON.stringify(old[key]) : old[key]) : '<span class="text-muted">-</span>';
                                let newVal = attributes[key] !== undefined ? (typeof attributes[key] === 'object' ? JSON.stringify(attributes[key]) : attributes[key]) : '<span class="text-muted">-</span>';

                                if (oldVal === true) oldVal = 'true';
                                if (oldVal === false) oldVal = 'false';
                                if (newVal === true) newVal = 'true';
                                if (newVal === false) newVal = 'false';

                                diffBody.append(`
                                    <tr>
                                        <td class="font-weight-bold text-dark">${key}</td>
                                        <td class="text-danger bg-light">${oldVal}</td>
                                        <td class="text-success bg-light">${newVal}</td>
                                    </tr>
                                `);
                            });
                        } else {
                            $('#diffTable').hide();
                            $('#noDiffNotice').show();
                        }

                        $('#activityModal').modal('show');
                    }
                },
                error: function() {
                    alert('Failed to load activity details.');
                }
            });
        });
    });
</script>
@endsection
