<div class="col-xxl-12 col-lg-12 mb-25">


  <div class="mb-20 card p-25 align-items-center">
    <div class="mb-20 stars-rating d-flex align-items-center">
      <span class="star-icon las la-star active"></span>
      <span class="star-icon las la-star active"></span>
      <span class="star-icon las la-star active"></span>
      <span class="star-icon las la-star active"></span>
      <span class="star-icon las la-star-half-alt active"></span>
    </div>
    @php
    $instructor = $instructor->withCount('reviews')->first();
    $total_ratings = $instructor->reviews()->sum('ratings');
    $avg_ratings = $total_ratings/($instructor->reviews_count == 0 ? 1 :
    $instructor->reviews_count);
    @endphp
    <div>
      <span class="stars-rating__point">{{$avg_ratings}}</span>
      <span class="stars-rating__review">
        <span>{{$instructor->reviews_count}}</span> Reviews</span>
    </div>
  </div>

  <div class="border-0 card px-25">
    <div class="p-0 card-body">
      <div class="tab-content">
        <div class="tab-pane fade active show" id="t_selling-today" role="tabpanel"
          aria-labelledby="t_selling-today-tab">
          <div class="selling-table-wrap">
            <div class="table-responsive">
              <table class="table table--default table-borderless">
                <thead>
                  <tr>
                    <th>Enrollment ID</th>
                    <th>Order Date</th>
                    <th>Review</th>
                    <th>Ratings</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($instructor->reviews()->paginate(25) as $review)
                  <tr>
                    <td>
                      <div class="selling-product-img d-flex align-items-center">
                        <img class="radius-xs img-fluid order-bg-opacity-primary"
                          src="{{ Storage::url($review->user?->image ?? '') }}" alt="img">
                        <span>{{$review->user->name}}</span>
                      </div>
                    </td>
                    <td>
                      <div class="orderDatatable-title float-end">
                        {{-- January 20, 2020 --}}
                        {{$review->enrollment?->created_at->date('F d, Y')}}
                      </div>
                    </td>
                    <td>{{$review->comments}}</td>
                    <td>{{$review->ratings}}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>