<header id="page-topbar">
                <div class="navbar-header">
                    <div class="d-flex align-items-center">
                        <button type="button" class="btn btn-sm mr-2 d-lg-none header-item" id="vertical-menu-btn">
                            <i class="fa fa-fw fa-bars"></i>
                        </button>

                        <div class="header-breadcumb">
                            <h6 class="header-pretitle d-none d-md-block">@yield('breadcrumb-parent', 'Pages') <i class="dripicons-arrow-thin-right"></i> @yield('breadcrumb', 'Dashboard')</h6>
                            <h2 class="header-title">@yield('header-title', 'Overview')</h2>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        
                        <a href="{{ route('admin.datatable', ['export' => 'pdf', 'target' => 'users']) }}" class="btn btn-primary d-none d-lg-block ml-2">
                            <i class="mdi mdi-file-pdf-outline mr-1"></i> Export PDF
                        </a>

                        <div class="dropdown d-inline-block ml-2">
                            <button type="button" class="btn header-item noti-icon" id="page-header-notifications-dropdown"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="mdi mdi-bell-outline"></i>
                                <span class="badge badge-danger badge-pill">{{ $adminNotifications->count() }}</span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-0"
                                aria-labelledby="page-header-notifications-dropdown">
                                <div class="p-3">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h6 class="m-0"> Notifications </h6>
                                        </div>
                                        <div class="col-auto">
                                            <a href="#!" class="small"> View All</a>
                                        </div>
                                    </div>
                                </div>
                                <div data-simplebar style="max-height: 230px;">
                                    @forelse ($adminNotifications as $notification)
                                    <a href="{{ $notification['url'] }}" class="text-reset">
                                        <div class="media py-2 px-3">
                                            @if ($notification['avatar'])
                                            <img src="{{ asset($notification['avatar']) }}" class="mr-3 rounded-circle avatar-xs" alt="user-pic">
                                            @else
                                            <div class="avatar-xs mr-3"><span class="avatar-title bg-success rounded-circle"><i class="{{ $notification['icon'] }}"></i></span></div>
                                            @endif
                                            <div class="media-body">
                                                <h6 class="mt-0 mb-1">{{ $notification['title'] }}</h6>
                                                <p class="font-size-12 mb-1">{{ $notification['message'] }}</p>
                                                <p class="font-size-12 mb-0 text-muted"><i class="mdi mdi-clock-outline"></i> {{ $notification['time']->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </a>
                                    @empty
                                    <div class="p-3 text-muted text-center">Belum ada aktivitas terbaru.</div>
                                    @endforelse
                                </div>
                                <div class="p-2 border-top">
                                    <a class="btn btn-sm btn-light btn-block text-center" href="javascript:void(0)">
                                        <i class="mdi mdi-arrow-down-circle mr-1"></i> Muat Lebih Banyak
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown d-inline-block ml-2">
                            <button type="button" class="btn header-item" id="page-header-user-dropdown"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img class="rounded-circle header-profile-user" src="{{ asset('admin-assets/assets/images/users/avatar-1.jpg') }}"
                                    alt="Header Avatar">
                                <span class="d-none d-sm-inline-block ml-1">{{ auth()->user()->name ?? 'Admin EnglishPath' }}</span>
                                <i class="mdi mdi-chevron-down d-none d-sm-inline-block"></i>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">

                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="javascript:void(0)">
                                    <span>Inbox</span>
                                    <span>
                                        <span class="badge badge-pill badge-success">3</span>
                                    </span>
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="javascript:void(0)">
                                    <span>Profile</span>
                                    <span>
                                        <span class="badge badge-pill badge-info">1</span>
                                    </span>
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="javascript:void(0)">
                                    Settings
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="javascript:void(0)">
                                    <span>Lock Account</span>
                                </a>
                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <span>Log Out</span>
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </header>


