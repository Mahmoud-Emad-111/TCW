@extends('layout.instructor')
@section('content')
    <style>
        body {
            background-color: #f4f7f6;
            margin-top: 20px;
        }

        .card {
            background: #fff;
            transition: .5s;
            border: 0;
            margin-bottom: 30px;
            border-radius: .55rem;
            position: relative;
            box-shadow: 0 1px 2px 0 rgb(0 0 0 / 10%);
        }

        .chat-app .people-list {
            width: 280px;
            position: absolute;
            left: 0;
            top: 0;
            padding: 20px;
            z-index: 7
        }

        .chat-app .chat {
            margin-left: 280px;
            border-left: 1px solid #eaeaea width: 100%;
            width: calc(100% - 280px)
        }

        .people-list {
            -moz-transition: .5s;
            -o-transition: .5s;
            -webkit-transition: .5s;
            transition: .5s
        }

        .people-list .chat-list li {
            padding: 10px 15px;
            list-style: none;
            border-radius: 3px
        }

        .people-list .chat-list li:hover {
            background: #efefef;
            cursor: pointer
        }

        .people-list .chat-list li.active {
            background: #efefef
        }

        .people-list .chat-list li .name {
            font-size: 15px
        }

        .people-list .chat-list img {
            width: 45px;
            border-radius: 50%
        }

        .people-list img {
            float: left;
            border-radius: 50%
        }

        .people-list .about {
            float: left;
            padding-left: 8px
        }

        .people-list .status {
            color: #999;
            font-size: 13px
        }

        .chat .chat-header {
            padding: 15px 20px;
            border-bottom: 2px solid #f4f7f6
        }

        .chat .chat-header img {
            float: left;
            border-radius: 40px;
            width: 40px
        }

        .chat .chat-header .chat-about {
            float: left;
            padding-left: 10px
        }

        .chat .chat-history {
            padding: 20px;
            border-bottom: 2px solid #fff
        }

        .chat .chat-history ul {
            padding: 0
        }

        .chat .chat-history ul li {
            list-style: none;
            margin-bottom: 30px
        }

        .chat .chat-history ul li:last-child {
            margin-bottom: 0px
        }

        .chat .chat-history .message-data {
            margin-bottom: 15px
        }

        .chat .chat-history .message-data img {
            border-radius: 40px;
            width: 40px
        }

        .chat .chat-history .message-data-time {
            color: #434651;
            padding-left: 6px
        }

        .chat .chat-history .message {
            color: #444;
            padding: 18px 20px;
            line-height: 26px;
            font-size: 16px;
            border-radius: 7px;
            display: inline-block;
            position: relative
        }

        .chat .chat-history .message:after {
            bottom: 100%;
            left: 7%;
            border: solid transparent;
            content: " ";
            height: 0;
            width: 0;
            position: absolute;
            pointer-events: none;
            border-bottom-color: #fff;
            border-width: 10px;
            margin-left: -10px
        }

        .chat .chat-history .my-message {
            background: #efefef
        }

        .chat .chat-history .my-message:after {
            bottom: 100%;
            left: 30px;
            border: solid transparent;
            content: " ";
            height: 0;
            width: 0;
            position: absolute;
            pointer-events: none;
            border-bottom-color: #efefef;
            border-width: 10px;
            margin-left: -10px
        }

        .chat .chat-history .other-message {
            background: #e8f1f3;
            text-align: right
        }

        .chat .chat-history .other-message:after {
            border-bottom-color: #e8f1f3;
            left: 93%
        }

        .chat .chat-message {
            padding: 20px
        }

        .online,
        .offline,
        .me {
            margin-right: 2px;
            font-size: 8px;
            vertical-align: middle
        }

        .online {
            color: #86c541
        }

        .offline {
            color: #e47297
        }

        .me {
            color: #1d8ecd
        }

        .float-right {
            float: right
        }

        .clearfix:after {
            visibility: hidden;
            display: block;
            font-size: 0;
            content: " ";
            clear: both;
            height: 0
        }

        @media only screen and (max-width: 767px) {
            .chat-app .people-list {
                height: 465px;
                width: 100%;
                overflow-x: auto;
                background: #fff;
                left: -400px;
                display: none
            }

            .chat-app .people-list.open {
                left: 0
            }

            .chat-app .chat {
                margin: 0
            }

            .chat-app .chat .chat-header {
                border-radius: 0.55rem 0.55rem 0 0
            }

            .chat-app .chat-history {
                height: 300px;
                overflow-x: auto
            }
        }

        @media only screen and (min-width: 768px) and (max-width: 992px) {
            .chat-app .chat-list {
                height: 650px;
                overflow-x: auto
            }

            .chat-app .chat-history {
                height: 600px;
                overflow-x: auto
            }
        }

        @media only screen and (min-device-width: 768px) and (max-device-width: 1024px) and (orientation: landscape) and (-webkit-min-device-pixel-ratio: 1) {
            .chat-app .chat-list {
                height: 480px;
                overflow-x: auto
            }

            .chat-app .chat-history {
                height: calc(100vh - 350px);
                overflow-x: auto
            }
        }
    </style>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="shop-breadcrumb">

                    <div class="breadcrumb-main">
                        <h4 class="text-capitalize breadcrumb-title">{{ trans('student-list') }}</h4>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row clearfix">
            <div class="col-lg-12">
                <div class="card chat-app">
                    <div id="plist" class="people-list d-flex gap-4 flex-column">
                        <div class="row">
                            <div class="col-lg-6 d-flex align-items-center gap-2">
                                <a href="javascript:void(0);" data-toggle="modal" class="position-relative"
                                    data-target="#view_info">
                                    <img src="https://placehold.co/60x60" alt="avatar">
                                    <span class="position-absolute p-1 bg-success border border-light rounded-circle"
                                        style="bottom:5px; right: 5px">
                                        <span class="visually-hidden">New alerts</span>
                                    </span>
                                </a>

                            </div>
                        </div>
                        <div class="position-relative d-flex align-items-center">
                            <span class="position-absolute" style="left: 10px"><i class="fa fa-search"></i></span>
                            <input type="text" class="form-control" style="padding-left: 30px" placeholder="Search...">
                        </div>
                        <ul class="list-unstyled chat-list mt-2 mb-0">
                            @foreach (json_decode($conversations) as $conversation)
                                <li class="clearfix" onclick="loadMessages('{{ $conversation->id }}')">
                                    {{-- <img src="{{ Storage::url($conversation->user_image) }}">
                                    <div class="about">
                                        <div class="name"></div>
                                        <div class="status"> </div>
                                    </div> --}}
                                    <div class="col-lg-6 d-flex align-items-center gap-2">
                                        <a href="javascript:void(0);" data-toggle="modal" class="position-relative"
                                            data-target="#view_info">
                                            <img src="https://placehold.co/40x40" alt="{{ $conversation->user_name }}"
                                                onerror="this.onerror=null;this.src='{{ asset('public/assets/img/svg/user.svg') }}';">
                                            <span
                                                class="position-absolute p-1 bg-success border border-light rounded-circle"
                                                style="bottom:3px; right: 3px">
                                                <span class="visually-hidden">New alerts</span>
                                            </span>
                                        </a>
                                        <div class="chat-about">
                                            <h6 class="m-b-0">{{ $conversation->user_name }} </h6>
                                            <p class="fs-6 ">
                                                {{ \Carbon\Carbon::createFromTimeStamp(strtotime($conversation->last_messaged_at))->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="chat" id="messageBox">

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        let currentConversationId = undefined;
        let lastMessageId = undefined;

        function loadMessages(conversationId) {
            currentConversationId = conversationId
            $.ajax({
                url: "{{ route('instructor.conversation.index', ['language' => app()->getLocale()]) }}/" +
                    conversationId + "?last_message_id=" + (lastMessageId == undefined ? '' : lastMessageId),
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.last_message_id) {
                        lastMessageId = data.last_message_id
                        if (data.view) {
                            $('#messageBox').empty().append(data.view);
                        } else if (data.messages) {
                            if ($('#message-container').length) {
                                $('#message-container').append(data.messages)
                            } else {
                                console.log("Conversation not loaded!");
                            }
                        }
                    }
                },
                error: function(error) {
                    console.error('Error fetching data:', error);
                }
            });
        }

        function checkMessages() {
            $.ajax({
                url: "{{ route('instructor.check-new-message', ['language' => app()->getLocale()]) }}",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log(data);
                    if (data.data) {

                    }
                },
                error: function(error) {
                    console.error('Error fetching data:', error);
                }
            });
        }

        setInterval(() => {
            if (currentConversationId && lastMessageId) {
                loadMessages(currentConversationId)
            }
        }, 5000);

        function sendMessage(receiver_id, content) {
            if (content.trim().length < 1) {
                return;
            }
            $.ajax({
                url: "{{ route('instructor.conversation.index', ['language' => app()->getLocale()]) }}",
                type: 'POST',
                dataType: 'json',
                data: {
                    receiver_id: receiver_id,
                    content: content
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    console.log(data);
                    loadMessages(data.conversationId);
                },
                error: function(error) {
                    console.error('Error fetching data:', error);
                }
            });
        }
    </script>
@endpush
