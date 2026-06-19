<!DOCTYPE html>
<html lang="en" >
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
    <title>Register - Sistem Informasi Masjid</title>
    <meta charset="utf-8"/>

    <link rel="shortcut icon" href="{{ ('template/media/masjid-logo.png') }}"/>

    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700"/>        <!--end::Fonts-->

    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
        <link href="{{ ('template/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css"/>
        <link href="{{ ('template/css/style.bundle.css') }}" rel="stylesheet" type="text/css"/>
    <!--end::Global Stylesheets Bundle-->
</head>
<!--end::Head-->

<!--begin::Body-->
<body  id="kt_body"  class="auth-bg" >
    <!--begin::Theme mode setup on page load-->
    <script>
        var defaultThemeMode = "light";
        var themeMode;

        if ( document.documentElement ) {
            if ( document.documentElement.hasAttribute("data-bs-theme-mode")) {
                themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
            } else {
                if ( localStorage.getItem("data-bs-theme") !== null ) {
                    themeMode = localStorage.getItem("data-bs-theme");
                } else {
                    themeMode = defaultThemeMode;
                }
            }

            if (themeMode === "system") {
                themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
            }

            document.documentElement.setAttribute("data-bs-theme", themeMode);
        }
    </script>
    <!--end::Theme mode setup on page load-->

    <!--begin::Main-->
	<!--begin::Root-->
	<div class="d-flex flex-column flex-root">

        <!--begin::Authentication - Sign-in -->
        <div class="d-flex flex-column flex-lg-row flex-column-fluid">
            <!--begin::Body-->
            <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-1">
                <!--begin::Form-->
                <div class="d-flex flex-center flex-column flex-lg-row-fluid">
                    <!--begin::Wrapper-->
                    <div class="w-lg-500px">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{ route('register.post') }}" method="POST" class="form w-100" novalidate="novalidate" id="kt_sign_in_form">
                        @csrf
                            <div class="text-center mb-11">
                                <h1 class="text-dark fw-bolder mb-3">
                                    Daftar
                                </h1>
                                <div class="text-gray-500 fw-semibold fs-6">
                                    Silahkan Masukkan Nama, Email dan Password Anda
                                </div>
                            </div>

                            <div class="fv-row mb-8">
                                <input type="text" placeholder="Nama" name="name" autocomplete="off" class="form-control bg-transparent" required/>
                            </div>

                            <div class="fv-row mb-8">
                                <input type="text" placeholder="Email" name="email" autocomplete="off" class="form-control bg-transparent" required/>
                            </div>

                            <div class="fv-row mb-8">
                                <input type="password" placeholder="Password" name="password" autocomplete="off" class="form-control bg-transparent" required/>
                            </div>

                            <div class="d-grid mb-10">
                                <button type="submit" id="" class="btn btn-primary">
                                    <span class="indicator-label">Daftar</span>
                                    <span class="indicator-progress">
                                        Mohong tunggu...    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                    </span>
                                </button>
                            </div>

                            <div class="text-gray-500 text-center fw-semibold fs-6">
                                Sudah mempunyai akun?
                                <a href="{{ route('login') }}" class="link-primary">Masuk</a>
                            </div>
                        </form>

                    </div>
                    <!--end::Wrapper-->
                </div>
                <!--end::Form-->
            </div>
            <!--end::Body-->

            <!--begin::Aside-->
            <div class="d-flex flex-lg-row-fluid w-lg-50 bgi-size-cover bgi-position-center order-1 order-lg-2" style="background-image: url({{ ('template/media/misc/auth-bg.png') }})">
                <!--begin::Content-->
                <div class="d-flex flex-column flex-center py-7 py-lg-5 px-5 px-md-5 w-100">
                    <!--begin::Logo-->
                    <a href="#" class="mb-0 mb-lg-12">
                        <img alt="Logo" src="template/media/masjid-logo.png" class="h-60px h-lg-80px"/>
                    </a>
                    <!--end::Logo-->

                    <!--begin::Image-->
                    <img class="d-none d-lg-block mx-auto w-275px w-md-50 w-xl-250px mb-5 mb-lg-20" src="{{ ('template/media/masjid5.png') }}" alt=""/>
                    <!--end::Image-->

                    <!--begin::Title-->
                    <h1 class="d-none d-lg-block text-white fs-2qx fw-bolder text-center mb-7">
                        Selamat datang di Sistem Informasi Masjid (SIMAS)
                    </h1>
                    <!--end::Title-->

                    <!--begin::Text-->
                    <div class="d-none d-lg-block text-white fs-base text-center">
                        SIMAS adalah sebuah aplikasi yang mengelola informasi masjid, hingga keuangan masjid
                    </div>
                    <!--end::Text-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Aside-->
        </div>
        <!--end::Authentication - Sign-in-->
    </div>
    <!--end::Root-->
    <!--end::Main-->

    <!--begin::Javascript-->
    <script>
        var hostUrl = "{{ ('template/index.html') }}";
    </script>

    <!--begin::Global Javascript Bundle(mandatory for all pages)-->
        <script src="{{ ('template/plugins/umum/plugins.bundle.js') }}"></script>
        <script src="{{ ('template/js/scripts.bundle.js') }}"></script>
    <!--end::Global Javascript Bundle-->

    <!--begin::Custom Javascript(used for this page only)-->
        <script src="{{ ('template/js/custom/authentication/sign-in/general.js') }}"></script>
    <!--end::Custom Javascript-->
    <!--end::Javascript-->

</body>
<!--end::Body-->

<!-- Mirrored from preview.keenthemes.com/metronic8/demo8/authentication/layouts/corporate/sign-in.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 16 Feb 2023 12:02:44 GMT -->
</html>
