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
                Prof. Kandarpa Das Joins Royal Global University as Vice-Chancellor
            </h2>

            <div class="container pt-5 pb-5 text-center"
                style="display: flex; justify-content: center; align-items: center; gap:10px">
                <div class="col-lg-6">
                    <img class=" rounded" src="/new-web/assets/leadership/kandrapa.jpeg"
                        style=" border: 3px solid black; height: 450px; width: 100%;" alt="">
                </div>
            </div>

            <p class="para1 text-dark pt-2">
                <span class="fw-bold"> GUWAHATI, December 14, 2026: </span>
                Prof. Kandarpa Das has joined The Assam Royal Global University (RGU) as its Vice-Chancellor with effect
                from today, December 14, 2026.
                <br><br>
                Prof. Das was formally welcomed by the Chancellor, Dr Ashok Kumar Pansari, Pro Chancellor Mr Ankur Pansari,
                and other senior university officials at a simple ceremony held at the Vice-Chancellor’s Office on the
                university campus.
                <br><br>
                Prof. Alak Kumar Buragohain, who was serving as the Vice-Chancellor (Interim) until today, will continue his
                association with the University as Chairperson, Academics.
                <br><br>
                Upon assuming charge, Prof. Kandarpa Das expressed his gratitude to the University leadership for entrusting
                him with the responsibility. He acknowledged the University's growth and academic achievements and stated
                that he would work collectively with the leadership, faculty members, staff and students to further
                strengthen its academic ecosystem, promote research and innovation, enhance institutional excellence and
                expand its national and international engagement.
                <br><br>
                Prof. Kandarpa Das brings with him extensive experience in higher education, academic leadership and
                university administration. Prof. Das has held significant positions in national and state-level academic
                bodies and has actively participated in policy formulation and consultations at national and international
                forums.
                <br><br>
                With his rich academic experience, institutional leadership and international exposure, Prof. Kandarpa Das
                is expected to contribute significantly to Royal Global University's continued growth and its pursuit of
                academic excellence, research advancement and global engagement.
                <br><br>
            </p>
        </div>

    </section>
@endsection
