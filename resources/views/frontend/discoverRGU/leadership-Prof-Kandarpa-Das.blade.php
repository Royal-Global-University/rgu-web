@extends('frontend.master')
@section('content')
    <div class="mobile">
        @include('frontend/components/mobileheader')
        <div style="padding-top: 90px; position: relative;">
            <img src="/assets/img/vc/Prof-Kandarpa-Das-mob.png" alt="">
        </div>
    </div>

    <div class="website">
        @include('frontend/components/aheader')
        <img src="/assets/img/vc/Prof-Kandarpa-Das-web.png" alt="">
    </div>
@endsection
