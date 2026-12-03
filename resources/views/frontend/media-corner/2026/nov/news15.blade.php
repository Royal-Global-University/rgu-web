@extends('frontend.master')
@section('title', 'Fourth edition of Sabdakalpa features New Zealand poet Dr Christine Chen')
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
                Fourth edition of Sabdakalpa features New Zealand poet Dr Christine Chen
            </h2>

            <div class="container pt-5 pb-5 text-center"
                style="display: flex; justify-content: center; align-items: center; gap:10px">
                <div class="col-lg-5">
                    <img class=" rounded" src="/mobile-assets/media-corner/2026/nov/dec/1.jpeg"
                        style=" border: 3px solid black; height: 300px; width: 100%;" alt="">
                </div>
                <div class="col-lg-5">
                    <img class=" rounded" src="/mobile-assets/media-corner/2026/nov/dec/2.jpeg"
                        style=" border: 3px solid black; height: 300px; width: 100%;" alt="">
                </div>
            </div>

            <p class="para1 text-dark pt-2">
                <span class="fw-bold"> GUWAHATI, December 2, 2026: </span>
                The Assam Royal Global University, under the aegis of the Office of the Author in Residence, recently
                organised the fourth edition of Sabdakalpa, its monthly literary meet, on November 23, featuring an invited
                lecture by noted New Zealand based poet, translator, editor, and publisher Dr Christine Chen.
                <br><br>
                Dr Chen, who is also the Editor-in-Chief of Global Muse, New Zealand, delivered a lecture titled “Words,
                Imagery and Industry: How the Creative Economy Is Reshaping Publishing, Design and Fine Arts.” The
                engagement marked the fifth stop of her South Asia tour and provided insights into the evolving relationship
                between creativity, culture and the publishing industry. In her lecture, Dr Chen spoke on the influence of
                Rabindranath Tagore in Chinese literature and in her personal growth as a writer and poet. She also spoke on
                the diverse aspects of publishing and editing and in the ways in which a written text becomes a published
                one.
                <br><br>
            </p>
            <p class="para1 text-dark pt-2">
                Eminent poet Rajeev Baruah introduced Dr Chen to the audience and spoke about her contribution in building
                literary bridges between Assamese poetry and the wider world through translation. He also recited an
                Assamese translation of one of Dr Chen’s poems, adding a special dimension to the literary exchange.
                <br><br>
                Dr Chen’s engagement with Indian literature has a particular connection with Assam. She has recently
                translated works by several Assamese poets into Chinese, creating opportunities for Assamese literary voices
                to reach a wider international readership.
                <br><br>
                Speaking on the significance of such initiatives, Prof. Dhruba Jyoti Borah, Chief Advisor to the Chancellor
                and Author in Residence at the university, emphasised the importance of academic and creative interactions
                involving writers, poets and editors from India and abroad. He noted that such engagements play a
                significant role in building bridges between diverse cultures and literary traditions.
                <br><br>
                The event featured a poetry recitation of an English translation of Prof. Dhrubajyoti Borah by a student of
                the university Muskan Suave. Hosted by alumnus Ms. Roselin Akhtar Faruque, the event was graced by the Vice
                Chancellor of the university Prof. Alak Kumar Buragohain, Professor Emeritus and Chairperson, Dr Bhupen
                Hazarika Centre for Creativity Prof. Amarjyoti Choudhury, senior professors and advisors to the various
                departments of the university Prof. Pradip Jyoti Mahanta, Prof. Krishna Barua, Prof. Amlandeep Das, Prof.
                Dorji Thinley, Prof. Mayukh Hazarika as well as other faculty members, students, and research scholars of
                the university.
                <br><br>
            </p>
        </div>

    </section>
@endsection
