
@extends('layout.instructor')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('enrollment-details') }}</h4>
                        <div class="flex-wrap breadcrumb-action justify-content-center">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#"><i
                                                class="las la-home"></i>{{ trans('enroll-menu-title') }}</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">{{ trans('enroll-list') }}
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="px-20 card global-shadow py-30 px-sm-30 radius-xl w-100 mb-30">

                    <div class="row justify-content-between">
                        <div class="col-sm-6">
                            <div class="text-muted">
                                <h5 class="mb-2 font-size-15">{{ $enrollment->student?->name }}</h5>
                                <p class="mb-1">{{ $enrollment->student?->address }}</p>
                                <p class="mb-1">{{ $enrollment->student?->email }}</p>
                                <p>{{ $enrollment->student?->phone }}</p>
                            </div>
                        </div>
                        <!-- end col -->

                        <a href="#" class="btn btn-primary w-md text-end">Download</a>


                    </div>
                    <!-- end row -->

                    <div class="py-2">
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle table-nowrap table-centered">
                                <thead>
                                    <tr>
                                        <th style="width: 70px;">No.</th>
                                        <th>Item Name</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th class="text-end" style="width: 120px;">Amount</th>
                                    </tr>
                                </thead><!-- end thead -->
                                <tbody>
                                    @foreach ($enrollment->details()->with(['course'])->get() as $en_details)
                                        <tr>
                                            <th scope="row">{{ $loop->iteration }}</th>

                                            <td>
                                                <div>
                                                    <p class="mb-0 text-muted">{{ $en_details->course?->title }}</p>
                                                </div>
                                            </td>
                                            <td>1</td>

                                            <td>$ {{ $en_details->course?->price }}</td>
                                            <td class="text-end">$ {{ $en_details->course?->price }}</td>
                                        </tr>
                                    @endforeach
                                    <!-- end tr -->

                                    <tr>
                                        <th scope="row" colspan="4" class="text-end">Sub Total</th>
                                        <td class="text-end">
                                            ${{ $enrollment->amount + $enrollment->coupon_discount + $enrollment->promotional_discount - $enrollment->tax - $enrollment->other_charges }}
                                        </td>
                                    </tr>
                                    <!-- end tr -->
                                    <tr>
                                        <th scope="row" colspan="4" class="border-0 text-end">
                                            Discount :</th>
                                        <td class="border-0 text-end">-
                                            ${{ $enrollment->coupon_discount + $enrollment->promotional_discount }}</td>
                                    </tr>
                                    <!-- end tr -->
                                    <tr>
                                        <th scope="row" colspan="4" class="border-0 text-end">
                                            Other Charges :</th>
                                        <td class="border-0 text-end">${{ $enrollment->other_charges }}</td>
                                    </tr>
                                    <!-- end tr -->
                                    <tr>
                                        <th scope="row" colspan="4" class="border-0 text-end">
                                            Tax</th>
                                        <td class="border-0 text-end">${{ $enrollment->tax }}</td>
                                    </tr>
                                    <!-- end tr -->
                                    <tr>
                                        <th scope="row" colspan="4" class="border-0 text-end">Total</th>
                                        <td class="border-0 text-end">
                                            <h4 class="m-0 fw-semibold">${{ $enrollment->amount }}</h4>
                                        </td>
                                    </tr>
                                    <!-- end tr -->
                                </tbody><!-- end tbody -->
                            </table><!-- end table -->
                        </div><!-- end table responsive -->

                    </div>
                </div>
            </div><!-- End: .col -->
        </div>
    </div>
@endsection
