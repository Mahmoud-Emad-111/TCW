<!-- NOTIFICATIONS -->
<div class="configuration">
    <div class="configuration-header">
        <div class="titlebox">
            <figure class="icon">
                <img src="{{ asset('public/assets/img/bell.svg') }}" alt="bell-icon" class="img-fluid" />
            </figure>

            <h5 class="configtitle">{{ trans('notification_management')}}</h5>
        </div>
    </div>
    @php($config = MyApp::getConfig($tab))
    <div class="configuration-body">
        <form action="{{route('configuration.update',['language'=>app()->getLocale(),'tab'=>'notifications','type'=>'notifications'])}}" method="POST">
            @csrf
            <div class="configdescription">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="configdesctitle">{{ trans('course_enrollment')}}</h5>
                    <div class="form-check form-switch form-switch-secondary form-switch-sm me-0">
                        <input type="checkbox" name="status" class="form-check-input" value="1" id="switch-s3" {{$config?->status ? "checked" : ""}}>
                        <label class="form-check-label" for="switch-s3"></label>
                    </div>
                </div>
                
                <div class="configdescription-body">
                    <div class="inputbox">
                        <label for="course-enrole" class="inputlabel">
                        {{ trans('course_enrollment_message')}} *
                        </label>
                        <input type="text" name="value" value="{{$config?->config_value}}" id="course-enrole" class="inputfield" placeholder="Course Enrolment Successfully Done"/>
                    </div>
                    <div class="form-group p-2 d-flex justify-content-end">
                        <button class="btn btn-primary" type="submit">{{trans('submit')}}</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>