@extends( 
        ($theme =="white") ? 'layouts.white_theme':
     ( ($theme =="red") ? 'layouts.red_theme':
    (($theme =="green") ? 'layouts.green_theme':
    (($theme =="black") ? 'layouts.black_theme':
   ( ($theme =="blue") ?'layouts.blue_theme': 'layouts.yellow_theme' ))))
    )


@section('content')
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid p-3">
            <div class="col-md-12">
                {{ __('No ticket found') }}
            </div>
        </div>
    </main>
</div>
@endsection
