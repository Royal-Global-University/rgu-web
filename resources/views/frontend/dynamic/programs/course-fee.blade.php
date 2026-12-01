@extends('frontend.master')
@section('title', 'RGU Fees Structure 2026-27: Course Cost, Admission & Semester Fees')
@section('meta_description',
    'RGU Fees 2026-27: Check Registration & Admission Fees (Paid Once) and Yearly/Semester
    Payment for B.Tech, MBA, BBA, B.Pharm. View Full Cost & Apply Now')
@section('meta_keywords', 'Course fee')
@section('content')
    <div class="mobile">
        @include('frontend/components/mobileheader')
        <!-- header image  -->
        <div style="padding-top: 90px; position: relative;">
            <img src="mobile-assets/admission-fee-and-programmee/mob-admission-fee.png" alt="">
        </div>
        <!-- header image  -->
    </div>

    <div class="website">
        @include('frontend/components/aheader')
        <!-- header image  -->
        <div>
            <img src="mobile-assets/admission-fee-and-programmee/web-admission-fee.png" alt="">
        </div>
        <!-- header image  -->
    </div>

    <div>
        <!-- heading  -->
        <div style="margin-top: 40px;"
            class="text-center elementor-element elementor-element-e22f91b elementor-widget elementor-widget-go-s-heading"
            data-id="e22f91b" data-element_type="widget" data-widget_type="go-s-heading.default">
            <div class="elementor-widget-container">
                <div class="prthalign">

                    <h1 style="font-weight: 600;" class="headd2 text-dark kd-title-ani kd-split-text">
                        For Academic Session 2027–28</h1>
                </div>
            </div>
        </div>
        <!-- heading  -->

        <!-- table content -->
        <section class="sptb bg-white">
            <div class="container">

                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12">

                        <h3 class="fw-bold pt-4 pb-2 text-dark text-capitalize headd3">A. Registration & Admission Fees
                            (To Be Paid Once Only)</h3>

                        <div class="table-responsive">
                            <table class="table border table-responsive table-striped  vertical-scroll">

                                <thead class="text-light  para1" style="font-size: 14px;">
                                    <th class="text-light  font-weight-bold">SL. NO.</th>
                                    <th class="text-light  font-weight-bold"></th>
                                    <th class="text-light  font-weight-bold">AMOUNT (Rs)</th>
                                </thead>
                                <tbody class="para1">
                                    <tr>
                                        <td>A.</td>
                                        <td>Prospectus & Form</td>
                                        <td>1500.00</td>
                                    </tr>
                                    <tr>
                                        <td>B.</td>
                                        <td>Registration (To be paid during the admission for all courses)</td>
                                        <td>10000.00</td>
                                    </tr>
                                    <tr>
                                        <td>C.</td>
                                        <td>Caution Money (Common for all streams) - Refundable</td>
                                        <td>10000.00</td>
                                    </tr>
                                    <tr>
                                        <td>D.</td>
                                        <td>Admission Fee</td>
                                        <td>60000.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <hr>

                        <h3 class="fw-bold pt-4 pb-3 text-dark text-capitalize headd3">B. Institutions /Schools
                            /Programmes fee to be paid yearly/Semester Payment for New Students 2027-28
                        </h3>

                        @php
                            if (!isset($schoolFeeGroups)) {
                                $schoolFeeGroups = app(\App\Http\Controllers\ProgrammeController::class)->fetchCourseFeeGroups();
                            }
                        @endphp

                        @forelse ($schoolFeeGroups as $schoolName => $courses)
                            <!-- ----- new ----- -->
                            <div>
                                <div style="background-color: #c7daf9; display: flex; justify-content: center; align-items: center; margin-top: 40px;"
                                    class="text-dark fw-bold para1 p-2">
                                    <th>{{ $schoolName }}</th>
                                </div>
                                <div class="table-responsive">
                                    <table class="table border table-responsive table-striped  vertical-scroll">
                                        <thead class="text-light  para1" style="font-size: 14px;">
                                            <th class="text-light  font-weight-bold">SL. NO.</th>
                                            <th class="text-light  font-weight-bold">COURSES</th>
                                            <th class="text-light  font-weight-bold">YLY PAY (Rs)</th>
                                            <th class="text-light  font-weight-bold">SEM PAY (Rs)</th>
                                            <th class="text-light  font-weight-bold">DETAILS</th>
                                        </thead>
                                        <tbody class="para1">
                                            @foreach ($courses as $index => $course)
                                                @php
                                                    $metaParts = [];
                                                    if (!empty($course["duration"])) {
                                                        $dur = trim($course["duration"]);
                                                        $metaParts[] = stripos($dur, "duration") === 0 ? $dur : "Duration: " . $dur;
                                                    }
                                                    if (isset($course["admission_fee"]) && is_numeric($course["admission_fee"])) {
                                                        $metaParts[] = "Admission Fee: " . number_format((float) $course["admission_fee"], 2, ".", "");
                                                    }
                                                    $yearlyPay = isset($course["yearlyFee"]) && is_numeric($course["yearlyFee"])
                                                        ? number_format((float) $course["yearlyFee"], 2, ".", "")
                                                        : "-";
                                                    $semPay = isset($course["semFee"]) && is_numeric($course["semFee"])
                                                        ? number_format((float) $course["semFee"], 2, ".", "")
                                                        : "-";
                                                    $detailsUrl = $course["details_url"] ?? "#";
                                                @endphp
                                                <tr>
                                                    <td>{{ $index + 1 }}.</td>
                                                    <td>
                                                        <p>
                                                            <strong style="color: #023e8a;" class="#">{{ $course["name"] }}</strong>
                                                            @if (!empty($metaParts))
                                                                <br>
                                                                <a href="{{ $detailsUrl }}" class="text-primary"><span
                                                                        style="font-size: 16px;">{{ implode(" | ", $metaParts) }}</span></a>
                                                            @endif
                                                        </p>
                                                    </td>
                                                    <td>{{ $yearlyPay }}</td>
                                                    <td>{{ $semPay }}</td>
                                                    <td><a href="{{ $detailsUrl }}"><button type="button"
                                                                class="btn btn-primary btn-sm custom-details-btn">Details</button></a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- ----- new ----- -->
                        @empty
                            <div class="alert alert-info text-center my-4">
                                Course fee details are currently unavailable. Please check back shortly.
                            </div>
                        @endforelse

                        <!-- ----- new ----- -->
                        <div>
                            <h3 class="headd3 p-2"
                                style="color: #343a40; text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1); margin-top: 20px; padding-bottom: 10px;">
                                C) HOSTEL FEES 2026-27(FOR OLD & NEW STUDENTS)
                            </h3>
                            <div class="table-responsive">
                                <table class="table border table-responsive table-striped  vertical-scroll">
                                    <thead class="text-light  para1" style="font-size: 14px;">
                                        <th class="text-light  font-weight-bold">SL. NO.</th>
                                        <th class="text-light  font-weight-bold">AMOUNT(RS.)</th>
                                    </thead>
                                    <tbody class="para1">
                                        <tr>
                                            <td>A) Hostel Admission Fee(To be paid at the time of admission)</td>
                                            <td>15000.00</td>
                                        </tr>
                                        <tr>
                                            <td>B) Caution Money (Common for all streams) - Refundable</td>
                                            <td>10000.00</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- ----- new ----- -->

                        <!-- ----- new ----- -->
                        <div class="table-responsive">
                            <table class="table border table-responsive table-striped  vertical-scroll">
                                <thead class="text-light  para1" style="font-size: 14px;">
                                    <th class="text-light  font-weight-bold">SL. NO.</th>
                                    <th class="text-light  font-weight-bold">HOSTEL FEE</th>
                                    <th class="text-light  font-weight-bold">YLY PAY(RS.)</th>
                                </thead>
                                <tbody class="para1">
                                    <tr>
                                        <td>1.</td>
                                        <td>
                                            <p>
                                                <strong style="color: #1b4332;" class="#">*** Hostel Fee - 1
                                                    Seater(Premium Suit)</strong>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Admission Fee -
                                                        15000.00)</span></a>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Anual Fee -
                                                        15000.00)</span></a>
                                            </p>
                                        </td>
                                        <td>300000.00</td>
                                    </tr>
                                    <tr>
                                        <td>2.</td>
                                        <td>
                                            <p>
                                                <strong style="color: #1b4332;" class="#">*** Hostel Fee - 2
                                                    Seater(Suit/Premium)</strong>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Admission Fee -
                                                        15000.00)</span></a>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Anual Fee -
                                                        15000.00)</span></a>
                                            </p>
                                        </td>
                                        <td>240000.00</td>
                                    </tr>
                                    <tr>
                                        <td>3.</td>
                                        <td>
                                            <p>
                                                <strong style="color: #1b4332;" class="#">*** Hostel Fee - 2
                                                    Seater(Premium)</strong>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Admission Fee -
                                                        15000.00)</span></a>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Anual Fee -
                                                        15000.00)</span></a>
                                            </p>
                                        </td>
                                        <td>210000.00</td>
                                    </tr>
                                    <tr>
                                        <td>4.</td>
                                        <td>
                                            <p>
                                                <strong style="color: #1b4332;" class="#">*** Hostel Fee - 2
                                                    Seater(Heyansh House - Boys)</strong>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Admission Fee -
                                                        15000.00)</span></a>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Anual Fee -
                                                        15000.00)</span></a>
                                            </p>
                                        </td>
                                        <td>192000.00</td>
                                    </tr>
                                    <tr>
                                        <td>5.</td>
                                        <td>
                                            <p>
                                                <strong style="color: #1b4332;" class="#">*** Hostel Fee - 2
                                                    Seater(Aditya House - Boys, Harsha House - Girls)</strong>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Admission Fee -
                                                        15000.00)</span></a>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Anual Fee -
                                                        15000.00)</span></a>
                                            </p>
                                        </td>
                                        <td>192000.00</td>
                                    </tr>
                                    <tr>
                                        <td>6.</td>
                                        <td>
                                            <p>
                                                <strong style="color: #1b4332;" class="#">*** Hostel Fee - 3
                                                    Seater(Heyansh House - Boys, Samaya House - Girls, Aditya House -
                                                    Boys, Harsha House - Girls)</strong>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Admission Fee -
                                                        15000.00)</span></a>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Anual Fee -
                                                        15000.00)</span></a>
                                            </p>
                                        </td>
                                        <td>180000.00</td>
                                    </tr>
                                    <tr>
                                        <td>7.</td>
                                        <td>
                                            <p>
                                                <strong style="color: #1b4332;" class="#">*** Hostel Fee - 4
                                                    Seater(Samaya House - Girls, Aditya House - Boys, Harsha House -
                                                    Girls)</strong>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Admission Fee -
                                                        15000.00)</span></a>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Anual Fee -
                                                        15000.00)</span></a>
                                            </p>
                                        </td>
                                        <td>132000.00</td>
                                    </tr>
                                    <tr>
                                        <td>8.</td>
                                        <td>
                                            <p>
                                                <strong style="color: #1b4332;" class="#">*** Hostel Fee - 5
                                                    Seater(Heyansh House - Boys)</strong>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Admission Fee -
                                                        15000.00)</span></a>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Anual Fee -
                                                        15000.00)</span></a>
                                            </p>
                                        </td>
                                        <td>120000.00</td>
                                    </tr>
                                    <tr>
                                        <td>9.</td>
                                        <td>
                                            <p>
                                                <strong style="color: #1b4332;" class="#">*** Hostel Fee -
                                                    Dormitory(Heyansh House - Boys)</strong>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Admission Fee -
                                                        15000.00)</span></a>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Anual Fee -
                                                        15000.00)</span></a>
                                            </p>
                                        </td>
                                        <td>100000.00</td>
                                    </tr>
                                    <tr>
                                        <td>10.</td>
                                        <td>
                                            <p>
                                                <strong style="color: #1b4332;" class="#">*** Hostel Fee -
                                                    Dormitory(Aditya House - Boys, Harsha House - Girls)</strong>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Admission Fee -
                                                        15000.00)</span></a>
                                                <br>
                                                <a class="text-black"><span style="font-size: 16px;">(Anual Fee -
                                                        15000.00)</span></a>
                                            </p>
                                        </td>
                                        <td>100000.00</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <!-- ----- new ----- -->

                        <!-- ----- new ----- -->
                        <div>
                            <h3 class="headd3 p-2"
                                style="color: #343a40; text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1); margin-top: 20px; padding-bottom: 10px;">
                                D) TRANSPORTATION FEES 2026-27(FOR OLD & NEW STUDENTS)
                            </h3>
                            <div class="table-responsive">
                                <table class="table border table-responsive table-striped  vertical-scroll">
                                    <thead class="text-light  para1" style="font-size: 14px;">
                                        <th class="text-light  font-weight-bold">SL. NO.</th>
                                        <th class="text-light  font-weight-bold">TRANSPORTATION FEE</th>
                                        <th class="text-light  font-weight-bold">YLY PAY(Rs.)</th>
                                        <th class="text-light  font-weight-bold">-</th>
                                    </thead>
                                    <tbody class="para1">
                                        <tr>
                                            <td>1.</td>
                                            <td>
                                                <p>
                                                    <strong style="color: #1b4332;" class="#">Transportation
                                                        Fee</strong>
                                                    <br>
                                                    <a class="text-black"><span style="font-size: 16px;">(Admission Fee
                                                            -
                                                            1000.00)</span></a>
                                                </p>
                                            </td>
                                            <td>69600.00</td>
                                            <td>-</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- ----- new ----- -->

                        <hr>
                        <h2 class="headd2 pt-2"
                            style="color: #343a40; text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1); margin-top: 20px; padding-bottom: 10px;">
                            ACCOUNTS DEPARTMENT
                        </h2>
                        <div class="row g-3">
                            <div class="col-lg-4">
                                <div class="card border-0 shadow-lg" style="border-radius: 10px;">
                                    <div class="card-body text-center fw-bold text-dark">
                                        <i class="fa-solid fa-phone fa-beat me-2" style="color: #007bff;"></i>+91
                                        70990-88711
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-4">
                                <div class="card border-0 shadow-lg" style="border-radius: 10px;">
                                    <div class="card-body text-center fw-bold text-dark">
                                        <i class="fa-solid fa-envelope fa-beat me-2"
                                            style="color: #007bff;"></i>vijay.sharma@rgi.edu.in
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div>
                            <h2 class="headd2"
                                style="color: #343a40; text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.1); margin-top: 20px; padding-bottom: 10px;">
                                **NOTE
                            </h2>
                            <h5 class="text-center text-danger fw-bold" style="font-size: 1.5rem; margin-bottom: 20px;">
                                ** Clinical Posting Charges of Rs.5000/- Per Semester as applicable will be charged
                                additional paid by the student over & above the prescribed semester fee.
                            </h5>
                        </div>
                    </div>
                </div>
                <hr>
            </div>
        </section>
    </div>
@endsection
