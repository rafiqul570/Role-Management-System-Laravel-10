    <!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.partials.admin-header')
</head>
<body>

    {{-- Left Sidebar --}}
    @include('layouts.partials.admin-leftpanel')

    {{-- Top Header --}}
    @include('layouts.partials.admin-headpanel')

    <!-- ########## START: MAIN PANEL ########## -->
    <div class="sl-mainpanel">

        {{-- Breadcrumb --}}
        <nav class="breadcrumb sl-breadcrumb">
            <span class="breadcrumb-item active">Dashboard</span>

            @hasSection('title')
                <span class="breadcrumb-item active">@yield('title')</span>
            @endif
        </nav>

        {{-- Page Body --}}
        <div class="sl-pagebody">
            @yield('content')
        </div>

    </div>
    <!-- ########## END: MAIN PANEL ########## -->

    {{-- Footer --}}
    @include('layouts.partials.admin-footer')

    @stack('scripts')

</body>
</html>


 
  

   


