
@extends('admin.pages.instructor.instructor_details')
@section('style')
    <style>
        .admin-instructor {
            font-size: 18px !important;
        }

        .contact-person {
            font-size: 40px !important;
            color: #7455F7 !important;
        }

        .collect-profit {
            display: flex !important;
            align-items: center !important;
            align-content: center !important;
            max-width: 130px !important;
            min-width: 130px !important;
            height: 130px !important;
            border: 3px solid #7455F7 !important;
            border-radius: 50% !important
        }

        .collect-profit p {
            font-size: 20px !important;
            color: #7455F7 !important;
        }

        .card-width {
            width: 300px !important;
        }

        .instructor-image {
            width: 376px !important;
            height: 258px !important;
        }

        .instructor-title {
            font-weight: 600;
            font-size: 22px;
        }

        .color-gray {
            color: #4B5864;
        }
    </style>
@endsection
@section('section_details')
    <div class="row mb-50">
        <div class="col-12 d-flex flex-wrap gap-3 ">
            <div class="ap-po-details ap-po-details--2 p-35 radius-xl d-flex justify-content-between card-width">

                <div class="overview-content w-100">
                    <div class=" ap-po-details-content d-flex flex-wrap justify-content-between">
                        <div class="ap-po-details__titlebar">
                            <h1 class="mb-10">$ {{ $instructor->contact_person->wallet?->pending_withdraw ?? 00 }}</h1>
                            <h5>Pending Withdrawns</h5>
                        </div>

                    </div>

                </div>

            </div>
            <div class="ap-po-details ap-po-details--2 p-35 radius-xl d-flex justify-content-between card-width">

                <div class="overview-content w-100">
                    <div class=" ap-po-details-content d-flex flex-wrap justify-content-between">
                        <div class="ap-po-details__titlebar">
                            <h1 class="mb-10">$ {{ $instructor->contact_person->wallet?->total_withdrawn ?? 00 }}</h1>
                            <h5>Already Withdrawn</h5>
                        </div>

                    </div>

                </div>

            </div>
            <div class="ap-po-details ap-po-details--2 p-35 radius-xl d-flex justify-content-between card-width">

                <div class="overview-content w-100">
                    <div class=" ap-po-details-content d-flex flex-wrap justify-content-between">
                        <div class="ap-po-details__titlebar">
                            <h1 class="mb-10">
                                {{ formatCurrency($instructor->enrollment_details()->where('complition_status', '100')->sum('price')) }}
                            </h1>
                            <h5>Sales Completed</h5>
                        </div>

                    </div>

                </div>

            </div>
            <div class="ap-po-details ap-po-details--2 p-35 radius-xl d-flex justify-content-between card-width">

                <div class="overview-content w-100">
                    <div class=" ap-po-details-content d-flex flex-wrap justify-content-between">
                        <div class="ap-po-details__titlebar">
                            <h1 class="mb-10">{{ formatCurrency($instructor->contact_person->wallet?->balance ?? 00) }}
                            </h1>
                            <h5>Withdrwable Amount</h5>
                        </div>

                    </div>

                </div>

            </div>
            <div class="ap-po-details ap-po-details--2 p-35 radius-xl d-flex justify-content-between card-width">

                <div class="overview-content w-100">
                    <div class=" ap-po-details-content d-flex flex-wrap justify-content-between">
                        <div class="ap-po-details__titlebar">
                            <h1 class="mb-10">
                                {{ formatCurrency(
                                    ($instructor->contact_person->wallet?->balance ?? 00) +
                                        ($instructor->contact_person->wallet?->total_withdrawn ?? 00) +
                                        ($instructor->contact_person->wallet?->pending_withdraw ?? 00),
                                ) }}
                            </h1>
                            <h5>Total Earning</h5>
                        </div>

                    </div>

                </div>

            </div>
            <div class="ap-po-details ap-po-details--2 p-35 radius-xl d-flex justify-content-between card-width">

                <div class="overview-content w-100">
                    <div class=" ap-po-details-content d-flex flex-wrap justify-content-between">
                        <div class="ap-po-details__titlebar">
                            <h1 class="mb-10">
                                {{ formatCurrency($instructor->enrollment_details()->whereHas('enrollment', fn($q) => $q->where('status', 'refunded'))->where('complition_status', '100')->sum('price')) }}
                            </h1>
                            <h5>Refund Accepted</h5>
                        </div>

                    </div>

                </div>

            </div>
        </div>


    </div>
    <h4 class="text-capitalize breadcrumb-title mb-3">{{ trans('instructor-information') }}</h4>
    <div class="d-flex align-items-center gap-5 justify-content-between w-100  ">
        <div>
            <img class="ap-img__main mb-20 bg-opacity-primary radius instructor-image"
                src="{{ Storage::url($instructor->logo) }}" alt="profile">
        </div>
        <div class="card col-xxl-12 d-flex flex-column w-100 p-20 gap-20">
            <div class="d-flex flex-column gap-2 ">
                <h4 class="text-capitalize instructor-title">Instructor Information</h4>

                <div class="d-flex flex-column gap-4 ">
                    <h2 class="information-details-box__title">{{ $instructor->name }}</h2>
                    <ul class="contact-list">
                        <li class="d-flex align-items-center gap-1 color-gray color-gray">
                            <span class="material-symbols-outlined">phone_iphone</span>
                            <a href="tel:{{ $instructor->phone }}" class="color-gray">{{ $instructor->phone }}</a>
                        </li>
                        <li class="d-flex align-items-center gap-1 color-gray">
                            <span class="material-symbols-outlined">mail</span>
                            <a href="mailto:{{ $instructor->email }}" class="color-gray">{{ $instructor->email }}</a>
                        </li>
                        <li class="d-flex align-items-center gap-1 color-gray">
                            @if (isset($instructor->social_links['facebook_url']))
                                <a href="{{ $instructor->social_links['facebook_url'] }}" class="color-gray">
                                    <span class="nav-icon uil uil-facebook"></span>
                                </a>
                            @endif
                            @if (isset($instructor->social_links['twitter_url']))
                                <a href="{{ $instructor->social_links['twitter_url'] }}" class="color-gray">
                                    <span class="nav-icon uil uil-twitter"></span>
                                </a>
                            @endif
                            @if (isset($instructor->social_links['linkedin_url']))
                                <a href="{{ $instructor->social_links['linkedin_url'] }}" class="color-gray">
                                    <span class="nav-icon uil uil-linkedin"></span>
                                </a>
                            @endif
                        </li>
                    </ul>
                </div>
            </div>

            <div class=" mt-20 card flex-column flex-sm-row border-0 ">
                <div class="d-flex flex-column gap-2 ">
                    <h4 class="text-capitalize instructor-title">Contact Person Info</h2>
                        <div class="d-flex flex-column gap-4 ">
                            <h3 class="information-details-box__title">{{ $instructor->contact_person->name }}</h3>
                            <ul class="contact-list">
                                <li class="d-flex align-items-center gap-1 color-gray">
                                    <span class="material-symbols-outlined">phone_iphone</span>

                                    <a href="tel:{{ $instructor->contact_person->phone }}"
                                        class="color-gray">{{ $instructor->contact_person->phone }}</a>
                                </li>
                                <li class="d-flex align-items-center gap-1 color-gray">
                                    <span class="material-symbols-outlined">mail</span>
                                    <a href="mailto:{{ $instructor->contact_person->email }}"
                                        class="color-gray">{{ $instructor->contact_person->email }}</a>
                                </li>
                            </ul>
                        </div>
                </div>
            </div>
        </div>
    </div>

@endsection
