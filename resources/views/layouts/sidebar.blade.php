@php
    $currentUser = auth()->user();
    $isSuperAdmin = $currentUser && $currentUser->hasRole('Super Admin');
    $isAdmin = $currentUser && $currentUser->hasAnyRole(['Super Admin', 'Company Admin']);
    $functionmenu = trim(request()->path(), '/');
    $segments = explode('/', $functionmenu);
    $functionmenu2 = last($segments);

    $items = [
        [
            'label'  => 'Dashboard',
            'icon'   => 'fas fa-tachometer-alt',
            'url'    => route('dashboard'),
            'show'   => true,
            'active' => $functionmenu2 === 'dashboard' || $functionmenu === '',
        ],
        [
            'label'  => 'System Users',
            'icon'   => 'fas fa-users-cog',
            'url'    => route('users.index'),
            'show'   => $isAdmin,
            'active' => request()->is('users*') || request()->is('branches*') || request()->is('roles*') || request()->is('permissions*') || request()->is('activity-log*') || request()->is('companies*'),
        ],
        [
            'label'  => 'Companies',
            'icon'   => 'fas fa-building',
            'url'    => route('companies.index'),
            'show'   => $isSuperAdmin,
            'active' => request()->is('companies*'),
        ],
        [
            'label'  => 'Branches',
            'icon'   => 'fas fa-code-branch',
            'url'    => route('branches.index'),
            'show'   => $isAdmin,
            'active' => request()->is('branches*'),
        ],
        [
            'label'  => 'Roles & Permissions',
            'icon'   => 'fas fa-user-shield',
            'url'    => route('roles.index'),
            'show'   => $isAdmin,
            'active' => request()->is('roles*') || request()->is('permissions*'),
        ],
        [
            'label'  => 'Activity Log',
            'icon'   => 'fas fa-history',
            'url'    => route('activity_log.index'),
            'show'   => $isAdmin,
            'active' => request()->is('activity-log*'),
        ],
        [
            'label'  => 'My Account',
            'icon'   => 'fas fa-user-circle',
            'url'    => route('profile.edit'),
            'show'   => true,
            'active' => request()->is('profile*'),
        ],
    ];
@endphp

<div class="sidebar-backdrop" :class="{ 'show': mobileSidebarOpen }" @click="mobileSidebarOpen = false"></div>

<aside class="sidebar" id="mainSidebar" :class="{ 'mobile-open': mobileSidebarOpen }">
    <ul class="nav-list">
        @foreach ($items as $item)
            @if ($item['show'])
                <li>
                    <a href="{{ $item['url'] }}"
                       class="{{ $item['active'] ? 'active' : '' }}"
                       title="{{ $item['label'] }}">
                        <i class="{{ $item['icon'] }}"></i>
                        <span class="links_name">{{ $item['label'] }}</span>
                    </a>
                </li>
            @endif
        @endforeach
    </ul>
</aside>
