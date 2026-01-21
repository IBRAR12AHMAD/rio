    <header>
        <div class="topbar">
            <nav class="navbar navbar-expand gap-2 align-items-center">
                <div class="mobile-toggle-menu d-flex" onclick="toggleSidebar()"><i class='bx bx-menu'></i></div>
                <div class="top-menu ms-auto">
                    <ul class="navbar-nav align-items-center gap-1">
                        <li class="nav-item dropdown dropdown-app">
                            <div class="dropdown-menu dropdown-menu-end p-0">
                                <div class="app-container p-2 my-2">
                                  <div class="row gx-0 gy-2 row-cols-3 justify-content-center p-2">
                                  </div>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item dropdown dropdown-large">
                            <div class="dropdown-menu dropdown-menu-end">
                                <div class="header-notifications-list">
                                </div>
                            </div>
                        </li>
                        <li class="nav-item dropdown dropdown-large">
                            <div class="dropdown-menu dropdown-menu-end">
                                <div class="header-message-list">
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="user-box dropdown px-3">
                    <a class="d-flex align-items-center nav-link dropdown-toggle gap-3 dropdown-toggle-nocaret" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        @if (Auth::user()->profile_img)
                            <img src="{{ asset('public/userprofile/' . Auth::user()->profile_img) }}" class="user-img" alt="user avatar">
                        @else
                            <img src="{{ asset('public/userprofile/21.jpg') }}" class="user-img" alt="user avatar">
                        @endif
                        <div class="user-info">
                            <p class="user-name mb-0">{{ Auth::user()->name ?? Auth::user()->FullName }}</p>
                            <p class="designattion mb-0">{{ Auth::user()->designation ?? Auth::user()->ScStext }}</p>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        {{-- <li><a class="dropdown-item d-flex align-items-center" href="{{ route('userprofile') }}"><i class="bx bx-user fs-5"></i><span>Profile</span></a>
                        </li> --}}
                        <li>
                            @if (Auth::user()->role_id == 1)
                                <a class="dropdown-item d-flex align-items-center" href="{{ route('userprofile') }}">
                                    <i class="bx bx-user fs-5"></i><span>Profile</span>
                                </a>
                            @else
                            <a class="dropdown-item d-flex align-items-center" href="#" onclick="return false;">
                                <i class="bx bx-user fs-5"></i><span>Profile</span>
                            </a>
                            @endif
                        </li>
                        <li>
                            @if (Auth::user()->role_id == 1)
                                <a class="dropdown-item d-flex align-items-center" href="{{ route('managelogo') }}">
                                    <i class="bx bx-cog fs-5"></i><span>Settings</span>
                                </a>
                            @else
                                <a class="dropdown-item d-flex align-items-center" href="#" onclick="return false;">
                                    <i class="bx bx-cog fs-5"></i><span>Settings</span>
                                </a>
                            @endif
                        </li>
                        <li>
                            <div class="dropdown-divider mb-0"></div>
                        </li>
                        <li><a class="dropdown-item d-flex align-items-center" href="{{ route('logoutuser') }}"><i class="bx bx-log-out-circle text-danger"></i><span class="text-danger">Logout</span></a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>
