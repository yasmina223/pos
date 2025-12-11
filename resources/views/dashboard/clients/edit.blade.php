@extends('layouts.dashboard.app')
@section('content')
@section('title')
@lang('site.Edit Clients')
@endsection

<div class="content-wrapper">
    <section class="content-header">

        <h1>@lang('site.clients')</h1>
        <ol class="breadcrumb">
            <li><a href="{{route('dashboard.welcome')}}"><i class="fa fa-dashboard"></i> @lang('site.dashboard')</a></li>
            <li ><a href="{{route('dashboard.welcome')}}"></i> @lang('site.clients')</a></li>
            <li class="active">@lang('site.edit')</li>
        </ol>

    </section>

    <section class="content">

        <div class="box box-primary">

            <div class="box-header with-border">
                <h3 class="box-title">@lang('site.edit')</h3>
            </div><!-- end of box header -->

            <div class="box-body">

                @include('partials._errors')

                <form action="{{ route('dashboard.clients.update',$clients->id) }}" method="post" enctype="multipart/form-data" >

                    {{ csrf_field() }}
                    {{ method_field('put') }}

                <div class="form-group">
                    <label>@lang('site.name')</label>
                    <input type="text" name="name"  class="form-control" value="{{$clients->name }}">
                </div>

                @for ($i = 0; $i < 2; $i++)
                            <div class="form-group">
                                <label>@lang('site.phone')</label>
                                <input type="text" name="phone[]" class="form-control" value="{{$clients->phone[$i] ?? ''}}">
                            </div>
                       @endfor


                <div class="form-group">
                    <label>@lang('site.editress')</label>
                    <input type="text" name="address" class="form-control" value="{{ $clients->address }}">
                </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> @lang('site.edit')</button>
                    </div>

                </form><!-- end of form -->


            </div><!-- end of box body -->


        </div><!-- end of box -->

    </section><!-- end of content -->

</div><!-- end of content wrapper -->


@endsection
