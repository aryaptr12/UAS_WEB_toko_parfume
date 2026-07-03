<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $pageTitle ?? 'Dashboard' }} | Laravel Parfum</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@2.4.18/dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@2.4.18/dist/css/skins/skin-black.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap.min.css">
    <style>
        .skin-black .main-header .logo { background: #1a1612; color: #c9a962; border-right: 1px solid #2a2520; }
        .skin-black .main-header .logo:hover { background: #1a1612; }
        .skin-black .main-header .navbar { background: #c9a962; }
        .skin-black .main-header .navbar .nav > li > a { color: #1a1612; }
        .skin-black .main-sidebar { background: #1a1612; }
        .skin-black .sidebar-menu > li.header { color: #c9a962; background: #141210; }
        .skin-black .sidebar a { color: #b8a88a; }
        .skin-black .sidebar-menu > li.active > a { background: #2a2520; color: #e8d5a3; border-left-color: #c9a962; }
        .skin-black .sidebar-menu > li > .treeview-menu { background: #141210; }
        .btn-success { background: #5a7a4a; border-color: #4a6a3a; }
        .btn-success:hover { background: #4a6a3a; }
    </style>
    @stack('styles')
</head>
<body class="hold-transition skin-black sidebar-mini">
<div class="wrapper">

    <header class="main-header">
        <a href="{{ route('admin.dashboard') }}" class="logo">
            <span class="logo-mini"><b>LP</b></span>
            <span class="logo-lg"><b>Laravel</b> Parfum</span>
        </a>
        <nav class="navbar navbar-static-top">
            <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                <span class="sr-only">Toggle navigation</span>
            </a>
            <div class="navbar-custom-menu">
                <ul class="nav navbar-nav">
                    <li><a href="{{ route('home') }}" target="_blank"><i class="fa fa-external-link"></i> Lihat Toko</a></li>
                    <li class="dropdown user user-menu">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=c9a962&color=1a1612" class="user-image" alt="User">
                            <span class="hidden-xs">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu" style="border: 1px solid rgba(201, 169, 98, 0.18);">
                            <li class="user-header" style="background:#1a1612;">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=c9a962&color=1a1612" class="img-circle" alt="User">
                                <p style="color:#e8d5a3;">
                                    {{ Auth::user()->name }}
                                    <small>{{ Auth::user()->email }}</small>
                                </p>
                            </li>
                            <li class="user-footer" style="background:#141210; border-top: 1px solid rgba(201, 169, 98, 0.18);">
                                <div class="pull-left">
                                    <a href="{{ route('home') }}" class="btn btn-default btn-flat" style="background:#2a2520; color:#e8d5a3; border: 1px solid rgba(201, 169, 98, 0.18);">Toko</a>
                                </div>
                                <div class="pull-right">
                                    <a href="#" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();" class="btn btn-default btn-flat" style="background:#a04040; color:#fff; border: 1px solid #803030;">Logout</a>
                                    <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <aside class="main-sidebar">
        <section class="sidebar">
            <div class="user-panel">
                <div class="pull-left image">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=c9a962&color=1a1612" class="img-circle" alt="User">
                </div>
                <div class="pull-left info">
                    <p style="color:#e8d5a3;">{{ Auth::user()->name }}</p>
                    <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
                </div>
            </div>

            <ul class="sidebar-menu" data-widget="tree">
                <li class="header">NAVIGATION</li>
                <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fa fa-dashboard"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li class="treeview {{ request()->routeIs('admin.kategori.*', 'admin.jasa.*', 'admin.produk.*', 'admin.supplier.*', 'admin.transaksi.*') ? 'active menu-open' : '' }}">
                    <a href="#">
                        <i class="fa fa-leaf"></i> <span>MASTER</span>
                        <span class="pull-right-container"><i class="fa fa-angle-left pull-right"></i></span>
                    </a>
                    <ul class="treeview-menu">
                        <li class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.kategori.index') }}"><i class="fa fa-circle-o"></i> Kategori</a>
                        </li>
                        <li class="{{ request()->routeIs('admin.jasa.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.jasa.index') }}"><i class="fa fa-circle-o"></i> Jasa</a>
                        </li>
                        <li class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.produk.index') }}"><i class="fa fa-circle-o"></i> Parfum</a>
                        </li>
                        <li class="{{ request()->routeIs('admin.supplier.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.supplier.index') }}"><i class="fa fa-circle-o"></i> Supplier</a>
                        </li>
                        <li class="{{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.transaksi.index') }}"><i class="fa fa-circle-o"></i> Transaksi</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </section>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <h1>{{ $pageTitle ?? 'Dashboard' }}</h1>
            <ol class="breadcrumb">
                <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="active">{{ $breadcrumb ?? $pageTitle ?? 'Dashboard' }}</li>
            </ol>
        </section>

        <section class="content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    {{ session('success') }}
                </div>
            @endif
            @if(isset($errors) && $errors->any())
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <ul class="mb-0" style="margin-bottom:0;padding-left:20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </section>
    </div>

    <footer class="main-footer">
        <strong>&copy; {{ date('Y') }} <a href="{{ route('home') }}">Laravel Parfum</a>.</strong>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@2.4.18/dist/js/adminlte.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap.min.js"></script>
@stack('scripts')
</body>
</html>
