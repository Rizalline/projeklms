<div class="vertical-menu">

            <div data-simplebar class="h-100">

                <!-- LOGO -->
                <div class="navbar-brand-box">
                    <a href="{{ route('admin.dashboard') }}" class="logo">
                        <span>
                            <img src="{{ asset('admin-assets/assets/images/logo-light.png') }}" alt="" height="15">
                        </span>
                        <i>
                            <img src="{{ asset('admin-assets/assets/images/logo-small.png') }}" alt="" height="24">
                        </i>
                    </a>
                </div>

                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <!-- Left Menu Start -->
                    <ul class="metismenu list-unstyled" id="side-menu">
                        <li class="menu-title">Menu</li>

                        <li>
                            <a href="{{ route('admin.dashboard') }}"><i class="feather-home"></i><span>Dashboard</span></a>
                        </li>

                        <li>
                            <a href="{{ route('admin.courses.index') }}"><i class="feather-book-open"></i><span>Daftar Kelas</span></a>
                        </li>

                        <li>
                            <a href="{{ route('admin.datatable') }}"><i class="feather-users"></i><span>Data Siswa</span></a>
                        </li>

                        <li>
                            <a href="{{ route('admin.course-prices.index') }}"><i class="feather-dollar-sign"></i><span>Atur Harga Kursus</span></a>
                        </li>

                        <li>
                            <a href="{{ route('admin.orders.index') }}"><i class="feather-credit-card"></i><span>Pesanan</span></a>
                        </li>

                        <li>
                            <a href="{{ route('admin.apex-chart') }}"><i class="feather-bar-chart-2"></i><span>Grafik Pembelajaran</span></a>
                        </li>

                        <li>
                            <a href="{{ route('admin.lessons.index') }}"><i class="feather-edit"></i><span>Kelola Kursus</span></a>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow"><i class="feather-copy"></i><span>Pages</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="javascript: void(0);">Invoice</a></li>
                                <li><a href="javascript: void(0);">Starter Page</a></li>
                                <li><a href="javascript: void(0);">Maintenance</a></li>
                                <li><a href="javascript: void(0);">FAQs</a></li>
                                <li><a href="javascript: void(0);">Pricing</a></li>
                                <li><a href="javascript: void(0);">Team</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow"><i class="feather-users"></i><span>Auth Pages</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="javascript: void(0);">Login</a></li>
                                <li><a href="javascript: void(0);">Register</a></li>
                                <li><a href="javascript: void(0);">Recover Password</a></li>
                                <li><a href="javascript: void(0);">Lock Screen</a></li>
                                <li><a href="javascript: void(0);">Error 404</a></li>
                                <li><a href="javascript: void(0);">Error 500</a></li>
                            </ul>
                        </li>

                        <li class="menu-title">Components</li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow"><i class="feather-briefcase"></i><span>UI Elements</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="javascript: void(0);">Typography</a></li>
                                <li><a href="javascript: void(0);">Cards</a></li>
                                <li><a href="javascript: void(0);">Buttons</a></li>
                                <li><a href="javascript: void(0);">Modals</a></li>
                                <li><a href="javascript: void(0);">Tabs</a></li>
                                <li><a href="javascript: void(0);">Progress Bars</a></li>
                                <li><a href="javascript: void(0);">Toasts</a></li>
                                <li><a href="javascript: void(0);">Carousel</a>
                                <li><a href="javascript: void(0);">Embeds</a>
                                <li><a href="javascript: void(0);">Tooltips & Popovers</a></li>
                                <li><a href="javascript: void(0);">Media Objects</a></li>
                                <li><a href="javascript: void(0);">General</a></li>
                                <li><a href="javascript: void(0);">Grid</a></li>
                                <li><a href="javascript: void(0);">Spinners</a></li>
                                <li><a href="javascript: void(0);">Scrollspy</a></li>
                                <li><a href="javascript: void(0);">Sweet Alerts</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow"><i class="feather-bar-chart-2"></i><span>Charts</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="javascript: void(0);">Morris</a></li>
                                <li><a href="javascript: void(0);">Google</a></li>
                                <li><a href="{{ route('admin.apex-chart') }}">Chartjs</a></li>
                                <li><a href="javascript: void(0);">Sparkline</a></li>
                                <li><a href="javascript: void(0);">Jquery Knob</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);"><i class="feather-disc"></i><span class="badge badge-pill badge-primary float-right">06</span><span>Forms</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="javascript: void(0);">Elements</a></li>
                                <li><a href="javascript: void(0);">Plugins</a></li>
                                <li><a href="javascript: void(0);">Validation</a></li>
                                <li><a href="javascript: void(0);">Masks</a></li>
                                <li><a href="javascript: void(0);">Quilljs</a></li>
                                <li><a href="javascript: void(0);">File Uploads</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow"><i class="feather-list"></i><span>Tables</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="javascript: void(0);">Basic Tables</a></li>
                                <li><a href="{{ route('admin.datatable') }}">Data Tables</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow"><i class="feather-box"></i><span>Icons</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="javascript: void(0);">Feather Icons</a></li>
                                <li><a href="javascript: void(0);">Material Design</a></li>
                                <li><a href="javascript: void(0);">Dripicons</a></li>
                                <li><a href="javascript: void(0);">Font awesome</a></li>
                            </ul>
                        </li>

                        <li class="menu-title">More</li>

                        <li><a href="javascript: void(0);"><i class="feather-calendar"></i><span>Calendar</span></a></li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow"><i class="feather-map"></i><span>Maps</span></a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li><a href="javascript: void(0);">Google Maps</a></li>
                                <li><a href="javascript: void(0);">Vector Maps</a></li>
                            </ul>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow"><i class="feather-share"></i><span>Multi Level</span></a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li><a href="javascript: void(0);">Level 1.1</a></li>
                                <li><a href="javascript: void(0);" class="has-arrow">Level 1.2</a>
                                    <ul class="sub-menu" aria-expanded="true">
                                        <li><a href="javascript: void(0);">Level 2.1</a></li>
                                        <li><a href="javascript: void(0);">Level 2.2</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>

                    </ul>
                </div>
                <!-- Sidebar -->
            </div>
        </div>
        <!-- Left Sidebar End -->


