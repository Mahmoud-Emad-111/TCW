<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }} - getLMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('public/assets/css/plugin.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/style.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/material-icons.css') }}">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('public/assets/img/favicon.png') }}">
</head>

<body>
    <main>
        <div class="admin" style="background-image:url({{ asset('public/assets/img/admin-bg-light.png') }});">


            <div class="container">
                <div class="position-step">
                    {{-- <div id="login-box" class="apply_box">
                        <div class="content-step">
                            <div class="logo"><img src="{{ asset('public/assets/img/TCW White 2 (1).png') }}" alt=""></div>
                            <h2>Sign In</h2>

                            <form action="">
                                <div class="form_container">
                                    <div class="form_control">
                                        <label for="Email">Email</label>
                                        <input type="email" id="email" class="input" name="email"
                                            placeholder="Enter Email Address" />
                                    </div>
                                    <div class="form_control">
                                        <label for="password">Password</label>
                                        <input type="password" id="password" class="input" name="password"
                                            placeholder="Enter Password" />
                                    </div>
                                </div>

                                <div class="checkbox">
                                    <input type="checkbox" id="remember" name="remember">
                                    <label for="remember">Remember me?</label>
                                </div>

                                <div class="button_content">
                                    <div id="login" class="btn-step">
                                        <button type="submit">LOGIN</button>
                                    </div>

                                </div>
                            </form>

                            <div class="register-step">
                                <p>Want to register as Provider ? </p>
                                <a href="/">Register Here</a>
                            </div>

                            <div class="username-step">
                                <div class="content-user">
                                    <p>username : provider@provider.com <br>
                                        password : provider123456</p>
                                    <div class="logo-user"><img src="{{ asset('public/assets/img/copy-icon') }}"
                                            alt=""></div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    <div id="information-box" class="apply_box">
                        <div class="content-step card-step">
                            <div class="logo"><img src="{{ asset('public/assets/img/TCW White 2 (1).png') }}" alt=""></div>
                            <h2>Sign Up And Get Started</h2>

                            <div class="card-body">
                                <div class="dm-step">
                                    <div class="line-row">
                                        <div class="content active">
                                            <span class="count">1</span>

                                            <span class="text">Provider Information</span>
                                        </div>
                                        <div class="dash active"></div>
                                        <div class="content">
                                            <span class="count">2</span>

                                            <span class="text">Contact Person</span>
                                        </div>
                                        <div class="dash"></div>
                                        <div class="content">
                                            <span class="count">3</span>

                                            <span class="text">Account Information</span>
                                        </div>


                                    </div>
                                </div>
                            </div>

                            <div class="row-step2">
                                <div class="col-1-2 extra-step">
                                    <div class="col-1-step1">
                                        <h4>Profile Logo</h4>
                                        <div class="mb-4 account-profile d-flex align-items-center ">
                                            <div class="ap-img pro_img_wrapper">
                                                <input id="file-upload" type="file" name="image" class="d-none"
                                                    accept="image/x-png,image/gif,image/jpeg">
                                                <!-- Profile picture image-->
                                                <label for="file-upload">
                                                    <img class="ap-img__main rounded-circle wh-120 bg-lighter d-flex"
                                                        src="http://127.0.0.1:8000/assets/img/author/profile.png"
                                                        alt="profile" id="profile-priviewer">
                                                    <span class="cross" id="remove_pro_pic">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="svg replaced-svg">
                                                            <path
                                                                d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z">
                                                            </path>
                                                            <circle cx="12" cy="13" r="4"></circle>
                                                        </svg>
                                                    </span>
                                                </label>
                                            </div>
                                            <div class="account-profile__title">
                                                <p class="fs-15 ms-20 fw-500 text-capitalize">Profile Logo</p>

                                            </div>
                                        </div>
                                        <form action="" class="uploaded" id="step1">
                                            <div class="form_container">
                                                <div class="form_control">
                                                    <label for="name">Name</label>
                                                    <input id="name" class="input" name="name"
                                                        placeholder="Enter Company / Individual Name" />
                                                </div>
                                                <div class="form_control">
                                                    <label for="phone">Phone</label>
                                                    <input type="tel" id="phone" class="input" name="phone"
                                                        placeholder="Enter Phone" />
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-1-2">
                                    <div class="col-1-step2">
                                        <form action="" class="step-address" id="step1-address">
                                            <div class="form_container">
                                                <div class="form_control">
                                                    <label for="address">Address</label>
                                                    <div class="input-step">
                                                        <textarea id="address" class="input address" name="address" placeholder="Enter Address"></textarea>
                                                    </div>
                                                </div>
                                                <h2>Identity Type</h2>
                                                <div class="form_control">
                                                    <select class="form-select" name="identity_type">
                                                        <option selected>Select Identity Type</option>
                                                        <option value="nid">Nid</option>
                                                        <option value="passport">Passport</option>
                                                    </select>
                                                </div>
                                                <div class="form_control">
                                                    <input type="text" class="input" name="identity_number"
                                                        placeholder="Enter Identity Number" />
                                                </div>
                                                <div class="identy-step">
                                                    <h4>Identity Image</h4>
                                                    <div class="upload-step1 extra-step">

                                                        <label for="upload" class="file-upload__label">
                                                            <span class="px-10 upload-product-img d-block">
                                                                <span class="file-upload">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        width="24" height="24"
                                                                        viewBox="0 0 24 24" fill="none"
                                                                        stroke="currentColor" stroke-width="2"
                                                                        stroke-linecap="round" stroke-linejoin="round"
                                                                        class="svg replaced-svg">
                                                                        <path
                                                                            d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4">
                                                                        </path>
                                                                        <polyline points="17 8 12 3 7 8"></polyline>
                                                                        <line x1="12" y1="3"
                                                                            x2="12" y2="15"></line>
                                                                    </svg>
                                                                    <input id="upload"
                                                                        class="file-upload__input upload-one"
                                                                        type="file" name="identity_image"
                                                                        {{-- multiple="" --}}
                                                                        accept="image/x-png,image/gif,image/jpeg">
                                                                </span>
                                                                <span class="pera">Drag and drop an image</span>
                                                                <span>or <a href="#"
                                                                        class="color-secondary">Browse</a> to choose a
                                                                    file</span>
                                                            </span>
                                                        </label>

                                                        <p>Image format - jpg, png, jpeg, gif <br>
                                                            Image Size maximum size 2 MB <br>
                                                            Image Ratio - 1:1</p>
                                                    </div>
                                                    <div class="button_content next-content">

                                                        <div id="provide-information" class="btn-step">
                                                            <button type="button">NEXT</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                    <div id="contact-box" class="apply_box card-box" style="display: none">
                        <div class="content-step card-step">
                            <div class="logo"><img src="{{ asset('public/assets/img/TCW White 2 (1).png') }}" alt=""></div>
                            <h2>Sign Up And Get Started</h2>

                            <div class="card-body">
                                <div class="dm-step">
                                    <div class="line-row">
                                        <div class="content active">
                                            <span class="count">1</span>

                                            <span class="text">Provider Information</span>
                                        </div>
                                        <div class="dash active"></div>
                                        <div class="content active">
                                            <span class="count">2</span>

                                            <span class="text">Contact Person</span>
                                        </div>
                                        <div class="dash"></div>
                                        <div class="content">
                                            <span class="count">3</span>

                                            <span class="text">Account Information</span>
                                        </div>


                                    </div>
                                </div>
                            </div>

                            <form class="content-step mt-110" action="" id="step2">
                                <div class="form_container ">
                                    <div class="form_control">
                                        <label for="name">Name</label>
                                        <input id="name" class="input" name="user_name"
                                            placeholder="Enter Company / Individual Name" />
                                    </div>
                                    <div class="form_control">
                                        <label for="phone">Phone</label>
                                        <input type="tel" id="phone" class="input" name="user_phone"
                                            placeholder="Enter Phone With Country Code" />
                                    </div>
                                    <div class="form_control">
                                        <label for="Email">Email</label>
                                        <input type="email" id="email" class="input" name="email"
                                            placeholder="Enter Email Address" />
                                    </div>
                                    <div class="button-step">
                                        <div class="button_content next-content back-content">
                                            <div id="contact-back" class="btn-step">
                                                <button type="submit">back</button>
                                            </div>
                                        </div>
                                        <div class="button_content next-content">
                                            <div id="contact-next" class="btn-step">
                                                <button type="submit">NEXT</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                    <div id="account-box" class="apply_box card-box" style="display: none">
                        <div class="content-step card-step">
                            <div class="logo"><img src="{{ asset('public/assets/img/TCW White 2 (1).png') }}" alt=""></div>
                            <h2>Sign Up And Get Started</h2>

                            <div class="card-body">
                                <div class="dm-step">
                                    <div class="line-row ">
                                        <div class="content active">
                                            <span class="count">1</span>

                                            <span class="text">Provider Information</span>
                                        </div>
                                        <div class="dash active"></div>
                                        <div class="content active">
                                            <span class="count">2</span>

                                            <span class="text">Contact Person</span>
                                        </div>
                                        <div class="dash active"></div>
                                        <div class="content active">
                                            <span class="count">3</span>

                                            <span class="text">Account Information</span>
                                        </div>


                                    </div>
                                </div>
                            </div>

                            <form class="content-step mt-110" action="" id="step3">
                                <div class="form_container">
                                    <div class="form_control">
                                        <label for="Email">Email</label>
                                        <input type="email" id="email" class="input" name="user_email"
                                            placeholder="Enter Email Address" />
                                    </div>
                                    <div class="form_control">
                                        <label for="password">Password</label>
                                        <input type="password" id="password" class="input" name="password"
                                            placeholder="Enter Password" />
                                    </div>
                                    <div class="form_control">
                                        <label for="password">Confirm Password</label>
                                        <input type="password" id="password" class="input" name="password"
                                            placeholder="Enter Confirm Password" />
                                    </div>

                                    <div class="button-step">
                                        <div class="button_content next-content back-content">
                                            <div id="account-back" class="btn-step">
                                                <button type="button">back</button>
                                            </div>
                                        </div>

                                        <div class="button_content next-content">
                                            <div id="account-next" class="btn-step">
                                                <button type="button" onclick="register()">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>
    <script src="{{ asset('public/assets/js/plugins.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/script.min.js') }}"></script>
    <script>
        // document.querySelector(".logo-user").addEventListener("click", function() {
        //     document.getElementById("email").value = "provider@provider.com";
        //     document.getElementById("password").value = "provider123456";
        // });

        // document.querySelector("#login").addEventListener("click", function(e) {
        //     e.preventDefault();
        //     document.querySelectorAll(".apply_box").forEach((item) => {
        //         item.style.display = "none";
        //     });
        //     document.getElementById("information-box").style.display = "block";
        // });

        document.querySelector("#file-upload").addEventListener("change", function(e) {
            ! function(t) {
                if (t.files && t.files[0]) {
                    let s = new FileReader;
                    s.onload = function(t) {
                        document.getElementById("profile-priviewer").src = t.target.result;
                    }, s.readAsDataURL(t.files[0])
                }
            }(this)
        });

        document
            .querySelector("#provide-information")
            .addEventListener("click", function(e) {
                e.preventDefault();
                document.querySelectorAll(".apply_box").forEach((item) => {
                    item.style.display = "none";
                });
                document.getElementById("contact-box").style.display = "block";
            });
        document.querySelector("#contact-back").addEventListener("click", function(e) {
            e.preventDefault();
            document.querySelectorAll(".apply_box").forEach((item) => {
                item.style.display = "none";
            });
            document.getElementById("information-box").style.display = "block";
        });
        document.querySelector("#contact-next").addEventListener("click", function(e) {
            e.preventDefault();
            document.querySelectorAll(".apply_box").forEach((item) => {
                item.style.display = "none";
            });
            document.getElementById("account-box").style.display = "block";
        });
        document.querySelector("#account-back").addEventListener("click", function(e) {
            e.preventDefault();
            document.querySelectorAll(".apply_box").forEach((item) => {
                item.style.display = "none";
            });
            document.getElementById("contact-box").style.display = "block";
        });

        function register() {

            var data = new FormData();

            //Form data
            var forms = $('form');
            $.each(forms, function(key, form) {
                let form_data = $(form).serializeArray();
                $.each(form_data, function(key, input) {
                    data.append(input.name, input.value);
                });
            })

            //File data
            data.append('image', $('input[name="image"]')[0].files[0]);
            data.append('identity_image', $('input[name="identity_image"]')[0].files[0]);
            // var file_data = $('input[name="identity_images"]')[0].files;
            // for (var i = 0; i < file_data.length; i++) {
            //     data.append("identity_images[]", file_data[i]);
            // }

            // //Custom data
            // data.append('key', 'value');

            $.ajax({
                url: "{{ route('instructor.store') }}",
                method: "post",
                processData: false,
                contentType: false,
                data: data,
                success: function(data) {
                    //success
                    console.log(data);
                    setTimeout(function() {
                        location.href =
                            '{{ \Request::server('HTTP_REFERER') ?? route('login') }}';
                    }, 2000);
                },
                error: function(e) {
                    //error
                    console.log(e.responseJSON.errors);
                    $.each(e.responseJSON.errors, function(key, value) {
                        alert(value[0]);
                    })
                }
            });
        }
    </script>
</body>

</html>
