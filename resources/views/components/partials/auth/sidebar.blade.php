<aside class="main-sidebar elevation-4 sidebar-dark-orange">
    <a href="/dashboard" class="brand-link">
        <img src="{{ asset('assets/images/transparency-seal.png') }}" alt="App LOGO" class="brand-image img-circle elevation-3">
        <span class="brand-text font-weight-light">Tariff Commission</span>
    </a>
    
    <!-- Sidebar -->
    <div class="sidebar os-host os-host-resize-disabled os-host-transition os-theme-dark os-host-overflow os-host-overflow-y os-host-scrollbar-horizontal-hidden"><div class="os-resize-observer-host observed"><div class="os-resize-observer" style="left: 0px; right: auto;"></div></div><div class="os-size-auto-observer observed" style="height: calc(100% + 1px); float: left;"><div class="os-resize-observer"></div></div><div class="os-content-glue" style="margin: 0px -8px; width: 249px; height: 1212px;"></div><div class="os-padding"><div class="os-viewport os-viewport-native-scrollbars-invisible" style="overflow-y: scroll;"><div class="os-content" style="padding: 0px 8px; height: 100%; width: 100%;">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('assets/images/transparency-seal.png') }}" alt="Admin Image"  class="img-circle elevation-2">
            </div>
            <div class="info">
                <a href="#" class="d-block">Administrator</a>
            </div>
        </div>
    
        <!-- Sidebar Menu -->
        <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent text-sm nav-flat" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
                with font-awesome or any other icon font library -->
            @foreach ($sidebar as $item)
                @if ($item['type'] == 'single')
                    <li class="nav-item">
                        <a 
                            href="{{ route($item['route']) }}" 
                            class="nav-link text-white {{ request()->route()->getName() == $item['route'] ? 'active' : '' }}"
                        >
                            <i class="nav-icon {{ $item['icon'] }}"></i>
                            <p>{{ $item['title'] }}</p>
                        </a>
                    </li>
                @elseif ($item['type'] == 'tree')
                    <li 
                        class="nav-item {{ in_array(request()->route()->getName(), array_column($item['sub-menus'], 'route')) ? 'menu-open' : '' }}"
                    >
                        <a 
                            href="#" 
                            class="nav-link text-white {{ in_array(request()->route()->getName(), array_column($item['sub-menus'], 'route')) ? 'active' : '' }}">
                            <i class="nav-icon {{ $item['icon'] }}"></i>
                            <p>{{ $item['title'] }}</p>
                            <i class="right fas fa-angle-left"></i>
                        </a>
                    
                        <ul class="nav nav-treeview">
                            @foreach ($item['sub-menus'] as $sub_item)
                                <li class="nav-item">
                                    <a 
                                        href="{{ route($sub_item['route']) }}" 
                                        class="nav-link {{ request()->route()->getName() == $sub_item['route'] ? 'active text-dark' : 'text-white' }}"
                                    >
                                        <i class="nav-icon {{ $sub_item['icon'] }}"></i>
                                        <p>{{ $sub_item['title'] }}</p>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endif
            @endforeach
            {{-- <li class="nav-item">
                <a href="/dashboard" class="nav-link active text-white">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <p>
                        Dashboard
                    </p>
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link ">
                    <i class="nav-icon far fa-id-card "></i>
                    <p>
                        My Applications
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('tc-application') }}" class="nav-link">
                            <i class="far fa-circle nav-icon"></i>
                            <p>TC Application</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('accepted-application') }}" class="nav-link">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Accepted</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('on-going-application') }}" class="nav-link">
                            <i class="far fa-circle nav-icon"></i>
                            <p>On-going</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('pending-application') }}" class="nav-link">
                            <i class="far fa-circle nav-icon"></i>
                            <p>
                                Pending
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('cancelled-application') }}" class="nav-link">
                            <i class="far fa-circle nav-icon"></i>
                            <p>
                                Cancelled
                            </p>
                        </a>
                    </li>
                    
                </ul>
            </li> --}}
    
            
        </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div></div></div><div class="os-scrollbar os-scrollbar-horizontal os-scrollbar-auto-hidden os-scrollbar-unusable"><div class="os-scrollbar-track"><div class="os-scrollbar-handle" style="width: 100%; transform: translate(0px, 0px);"></div></div></div><div class="os-scrollbar os-scrollbar-vertical os-scrollbar-auto-hidden"><div class="os-scrollbar-track"><div class="os-scrollbar-handle" style="height: 89.2568%; transform: translate(0px, 0px);"></div></div></div><div class="os-scrollbar-corner"></div></div>
    <!-- /.sidebar -->
    </aside>