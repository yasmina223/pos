<aside class="main-sidebar">

    <div style="text-align: center; padding: 20px;">
        <a href="#">
            <img src="{{ asset('assets/images/user_images/default.png') }}" alt="User Image"
                 style="width: 70px; height: 70px; object-fit: cover; border-radius: 50%;">
        </a>
        <br>
        <a href="{{ url('/ar/users/' . Auth::user()->id . '/edit') }}"
           style="display: block; margin-top: 10px; font-weight: bold; color: #fff;"
           title="{{ __('dashboard.info') }}">
            {{ auth()->user()->first_name }}
        </a>
    </div>



    <section class="sidebar">

        <ul class="sidebar-menu" data-widget="tree">
            {{-- <li><a href="#"><i class="fa fa-th"></i><span>@lang('site.dashboard')</span></a></li> --}}


            <li><a href="{{route('dashboard.welcome')}}"><i class="fa fa-th"></i><span>@lang('site.dashboard')</span></a></li>


            @if (auth()->user()->hasPermission('categories-read'))
            <li><a href="{{route('dashboard.categories.index')}}"><i class="fa fa-th"></i><span>@lang('site.categories')</span></a></li>
            @endif

            @if (auth()->user()->hasPermission('products-read'))
            <li><a href="{{route('dashboard.products.index')}}"><i class="fa fa-th"></i><span>@lang('site.products')</span></a></li>
            @endif

            @if (auth()->user()->hasPermission('users-read'))
                <li><a href="{{route('dashboard.users.index')}}"><i class="fa fa-th"></i><span>@lang('site.users')</span></a></li>
            @endif

            @if (auth()->user()->hasPermission('clients-read'))
                <li><a href="{{route('dashboard.clients.index')}}"><i class="fa fa-th"></i><span>@lang('site.clients')</span></a></li>
            @endif
            @if (auth()->user()->hasPermission('orders-read'))
                <li><a href="{{route('dashboard.orders.index')}}"><i class="fa fa-th"></i><span>@lang('site.orders')</span></a></li>
            @endif
            @if (auth()->user()->hasPermission('orders-read'))
                <li><a href="{{route('dashboard.orders.index')}}"><i class="fa fa-th"></i><span>الاعدادات</span></a></li>
            @endif



        </ul>

    </section>

</aside>

