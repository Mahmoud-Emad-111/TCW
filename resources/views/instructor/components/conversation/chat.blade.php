<div class="chat-header clearfix">
    {{-- <div class="row">
        <div class="col-lg-6">
            <a href="javascript:void(0);" data-toggle="modal" data-target="#view_info">
                <img src="{{ $conversation->user_image }}" alt="avatar">
            </a>
            <div class="chat-about">
                <h6 class="m-b-0">{{ $conversation->user_name }}</h6>
            </div>
        </div>
    </div> --}}
    <div class="col-lg-6 d-flex align-items-center gap-2">
        <a href="javascript:void(0);" data-toggle="modal" class="position-relative" data-target="#view_info">
            <img src="{{ $conversation->user_image }}" alt="avatar"
                onerror="this.onerror=null;this.src='{{ asset('public/assets/img/svg/user.svg') }}';">
            <span class="position-absolute p-1 bg-success border border-light rounded-circle"
                style="bottom:3px; right: 3px">
                <span class="visually-hidden">New alerts</span>
            </span>
        </a>
        <div class="chat-about">
            {{-- <h6 class="m-b-0">{{ Auth::user()->id }} </h6> --}}
            <h6 class="m-b-0">{{ $conversation->user_name }} </h6>
            <p class="fs-6 ">
                {{ \Carbon\Carbon::createFromTimeStamp(strtotime($conversation->last_messaged_at))->diffForHumans() }}
            </p>
        </div>
    </div>
</div>
<div class="chat-history">
    <ul class="m-b-0" id="message-container">
        @foreach ($messages as $message)
            <li class="{{ $message->is_received ? '' : '' }}">
                <div
                    class="{{ $message->sender_id === Auth::user()->id ? 'align-items-end ' : '' }} d-flex flex-column">
                    <div class="{{ $message->sender_id === Auth::user()->id ? 'align-items-end ' : '' }} d-flex flex-column"
                        style="max-width: 200px">
                        <div class="message-data">
                            <span
                                class="message-data-time">{{ \Carbon\Carbon::createFromTimeStamp(strtotime($message->created_at))->diffForHumans() }}</span>
                        </div>
                        <div class="message my-message{{ $message->is_received ? '' : '' }}">{{ $message->content }}
                        </div>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
</div>
<div class="chat-message clearfix">
    <div class="input-group mb-0">
        <div class="input-group-prepend"
            onclick="sendMessage('{{ $conversation->user_id }}', document.getElementById('content').value)">
            <span role="button" class="input-group-text"><span class="nav-icon uil uil-message"></span></span>
        </div>
        <input type="text" class="form-control" placeholder="Enter text here..." id="content">
    </div>
</div>
