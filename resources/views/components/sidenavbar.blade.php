 <div id="layoutSidenav_nav">
     <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
         <div class="sb-sidenav-menu">
             <div class="nav">
                 <a class="nav-link {{ request()->routeIs('dashboard*') ? 'active' : '' }}"
                     href="{{ route('dashboard') }}">
                     <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                     Dashboard
                 </a>
                 <a class="nav-link collapsed" href="#" data-bs-toggle="collapse"
                     data-bs-target="#collapseCategory"
                     aria-expanded="{{ request()->routeIs('categories.*') ? 'true' : 'false' }}"
                     aria-controls="collapseLayouts">
                     <div class="sb-nav-link-icon"><i class="fa-solid fa-layer-group"></i></div>
                     Task Category
                     <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                 </a>
                 <div class="collapse {{ request()->routeIs('categories.*') ? 'show' : '' }}" id="collapseCategory"
                     aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                     <nav class="sb-sidenav-menu-nested nav">
                         <a class="nav-link {{ request()->routeIs('categories.index') ? 'active' : '' }}"
                             href="{{ route('categories.index') }}">Show All</a>
                         @can('create', \App\Models\Category::class)
                             <a class="nav-link {{ Route::currentRouteName() === 'categories.create' ? 'active' : '' }}"
                                 href="{{ route('categories.create') }}">Create New</a>
                         @endcan
                     </nav>
                 </div>
                 <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseTasks"
                     aria-expanded="{{ request()->routeIs('tasks.*') ? 'true' : 'false' }}"
                     aria-controls="collapseLayouts">
                     <div class="sb-nav-link-icon"><i class="fa-solid fa-list-ul"></i></div>
                     Tasks
                     <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                 </a>
                 <div class="collapse {{ request()->routeIs('tasks.*') ? 'show' : '' }}" id="collapseTasks"
                     aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                     <nav class="sb-sidenav-menu-nested nav">
                         <a class="nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}"
                             href="{{ route('tasks.index') }}">Show All</a>
                         <a class="nav-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}"
                             href="{{ route('tasks.create') }}">Create New</a>
                     </nav>
                 </div>
                 {{-- Users menu --}}
                 @can('viewAny', \App\Models\User::class)
                     <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseUsers"
                         aria-expanded="{{ request()->routeIs('users.*') ? 'true' : 'false' }}"
                         aria-controls="collapseLayouts">
                         <div class="sb-nav-link-icon"><i class="fa-regular fa-user"></i></div>
                         Users
                         <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                     </a>
                     <div class="collapse {{ request()->routeIs('users.*') ? 'show' : '' }}" id="collapseUsers"
                         aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                         <nav class="sb-sidenav-menu-nested nav">
                             <a class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}"
                                 href="{{ route('users.index') }}">Show All</a>
                             <a class="nav-link {{ request()->routeIs('users.create') ? 'active' : '' }}"
                                 href="{{ route('users.create') }}">Create User</a>
                         </nav>
                     </div>
                 @endcan
             </div>
         </div>
         <div class="sb-sidenav-footer">
             <div class="small">Logged in as:</div>
             {{ auth()->user()->name }}
         </div>
     </nav>
 </div>
