<div class="row nowrap mb-2" style="padding-top: 5px;padding-bottom: 5px; margin-left: 0; margin-right: 0;">
    <div class="dropdown col-12 p-0">
        <a role="button" class="btn navbtncolor {{ request()->routeIs('users.*') ? 'active' : '' }}" 
           href="{{ route('users.index') }}" id="user_account_link">
            User Account <span class="caret"></span>
        </a>
        @if(auth()->user() && auth()->user()->hasRole('Super Admin'))
            <a role="button" class="btn navbtncolor {{ request()->routeIs('companies.*') ? 'active' : '' }}" 
               href="{{ route('companies.index') }}" id="companies_link">
                Companies <span class="caret"></span>
            </a>
        @endif
        @if(auth()->user() && (auth()->user()->can('branches.view') || auth()->user()->hasAnyRole(['Super Admin', 'Company Admin', 'Branch Manager', 'Admin'])))
            <a role="button" class="btn navbtncolor {{ request()->routeIs('branches.*') ? 'active' : '' }}" 
               href="{{ route('branches.index') }}" id="branches_link">
                Branches <span class="caret"></span>
            </a>
        @endif
        <a role="button" class="btn navbtncolor {{ request()->routeIs('roles.*') ? 'active' : '' }}" 
           href="{{ route('roles.index') }}" id="user_roles_link">
            User Roles <span class="caret"></span>
        </a>
        <a role="button" class="btn navbtncolor {{ request()->routeIs('permissions.*') ? 'active' : '' }}" 
           href="{{ route('permissions.index') }}" id="user_permissions_link">
            User Permissions <span class="caret"></span>
        </a>
        <a role="button" class="btn navbtncolor {{ request()->routeIs('activity_log.*') ? 'active' : '' }}" 
           href="{{ route('activity_log.index') }}" id="user_activity_log_link">
            Activity Log <span class="caret"></span>
        </a>
    </div>
</div>
