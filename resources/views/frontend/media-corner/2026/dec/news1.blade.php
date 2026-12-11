@extends('frontend.master')
@section('title', 'RGU felicitates its Achiever Students')
@section('meta_keywords', 'Blog')
@section('content')
    <section style="background-image: url(mobile-assets/all-faculty/bg.svg); background-size: cover;">

        <div class="mobile">
            @include('frontend/components/mobileheader')

        </div>

        <div class="website">
            @include('frontend/components/aheader')

        </div>

        <div class="container mt-5" style="padding: 20px; text-align: justify;">

            <h2 class="headd2 fw-bold text-center" style="color: #27467A; font-size: 30px;">
                RGU felicitates its Achiever Students
            </h2>

            <div class="container pt-5 pb-5 text-center"
                style="display: flex; justify-content: center; align-items: center; gap:10px">
                <div class="col-lg-4">
                    <img class=" rounded" src="/new-web/assets/media-corner/media/dec/1.jpg"
                        style=" border: 3px solid black; height: 450px; width: 100%;" alt="">
                </div>
                <div class="col-lg-4">
                    <img class=" rounded" src="/new-web/assets/media-corner/media/dec/2.jpeg"
                        style=" border: 3px solid black; height: 450px; width: 100%;" alt="">
                </div>
            </div>

            <p class="para1 text-dark pt-2">
                <span class="fw-bold"> GUWAHATI, December 9, 2026: </span>
                Royal Global University has felicitated celebrated archer Deepika Kumari, a four-time Olympian and two-time
                World Championships silver medallist, Arjuna Awardee (2012) and Padma Shri Awardee (2016), as she embarks on
                an exciting new academic journey with the Bachelor of Commerce (B Com) programme at RGU.
                <br><br>
                Another inspiring development in the sports department of the University is that, Jintimani Kalita, a
                student of the Royal School of Physical Education and Sports, has represented India in Test cricket in the
                ongoing India vs South Africa Test match.
                <br><br>
            </p>
        </div>

    </section>
@endsection
