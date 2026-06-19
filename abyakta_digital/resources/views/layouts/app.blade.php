<!DOCTYPE html>
<html lang="en" >
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
    <title>Beranda - Sistem Informasi Masjid</title>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <link rel="shortcut icon" href="{{ ('template/media/masjid-logo.png') }}"/>

    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700"/>
    <!--end::Fonts-->

    <!--begin::Vendor Stylesheets(used for this page only)-->
    <link href="{{ asset('template/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css"/>
    <!--end::Vendor Stylesheets-->

    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
        <link href="{{ asset('template/plugins/umum/plugins.bundle.css') }}" rel="stylesheet" type="text/css"/>
        <link href="{{ asset('template/css/style.bundle.css') }}" rel="stylesheet" type="text/css"/>
    <!--end::Global Stylesheets Bundle-->
    <script src="https://cdn.ckeditor.com/4.25.1-lts/standard/ckeditor.js"></script>

</head>
<!--begin::Body-->
<body  id="kt_body"  class="header-extended header-fixed header-tablet-and-mobile-fixed" >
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
	<div class="d-flex flex-column flex-root">
		<div class="page d-flex flex-row flex-column-fluid">
			<div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">

                <!--begin::Header-->
                @extends('layouts.nav')
                <!--end::Header-->

                @yield('content')

                <!--begin::Footer-->
                <div class="footer py-4 d-flex flex-lg-column " id="kt_footer">
                    <!--begin::Container-->
                    <div class=" container-xxl  d-flex flex-column flex-md-row align-items-center justify-content-between">
                        <!--begin::Copyright-->
                        <div class="text-dark order-2 order-md-1">
                            <span class="text-muted fw-semibold me-1">2025&copy;</span>
                            <a href="3" target="_blank" class="text-gray-800 text-hover-primary">Sistem Informasi Masjid</a>
                        </div>
                        <!--end::Copyright-->

                        <!--begin::Menu-->
                        <ul class="menu menu-gray-600 menu-hover-primary fw-semibold order-1">
                            <li class="menu-item"><a href="#" target="_blank" class="menu-link px-1">Devlop</a></li>
                            <li class="menu-item"><a href="#" target="_blank" class="menu-link px-1">By</a></li>
                            <li class="menu-item"><a href="#" target="_blank" class="menu-link px-1">Ahmad Saiful Romli</a></li>
                        </ul>
                        <!--end::Menu-->
                    </div>
                    <!--end::Container-->
                </div>
                <!--end::Footer-->

			</div>
		</div>
	</div>
    <!--end::Main-->

    {{-- logout --}}
    <script>
        function confirmLogout(event) {
            event.preventDefault();

            // Gunakan SweetAlert (jika sudah ada di Metronic) atau fallback ke native confirm()
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Yakin ingin keluar?',
                    text: 'Anda akan logout dari sistem.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, keluar',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('logout-form').submit();
                    }
                });
            } else {
                // Fallback jika SweetAlert belum dimuat
                if (confirm('Yakin ingin keluar?')) {
                    document.getElementById('logout-form').submit();
                }
            }
        }
    </script>
    
    <!--begin::Javascript-->
    <!--begin::Global Javascript Bundle(mandatory for all pages)-->
        <script src="{{ asset('template/plugins/umum/plugins.bundle.js') }}"></script>
        <script src="{{ asset('template/js/scripts.bundle.js') }}"></script>
    <!--end::Global Javascript Bundle-->

    <!--begin::Vendors Javascript(used for this page only)-->
        <script src="{{ asset('template/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <!--end::Vendors Javascript-->

    <!--begin::Custom Javascript(used for this page only)-->
        <script src="{{ asset('template/js/custom/apps/user-management/roles/view/view.js') }}"></script>
        <script src="{{ asset('template/js/custom/apps/user-management/roles/view/update-role.js') }}"></script>
        <script src="{{ asset('template/js/widgets.bundle.js') }}"></script>
        <script src="{{ asset('template/js/custom/widgets.js') }}"></script>
        <script src="{{ asset('template/js/custom/apps/chat/chat.js') }}"></script>
        <script src="{{ asset('template/js/custom/utilities/modals/upgrade-plan.js') }}"></script>
        <script src="{{ asset('template/js/custom/utilities/modals/create-campaign.js') }}"></script>
        <script src="{{ asset('template/js/custom/utilities/modals/create-app.js') }}"></script>
        <script src="{{ asset('template/js/custom/utilities/modals/users-search.js') }}"></script>
    <!--end::Custom Javascript-->

    {{-- toastr --}}
    <script>
       toastr.options = {
        "closeButton": false,
        "debug": false,
        "newestOnTop": false,
        "progressBar": false,
        "positionClass": "toastr-top-right",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
        };

        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif

        @if (session('warning'))
            toastr.warning("{{ session('warning') }}");
        @endif

        @if (session('info'))
            toastr.info("{{ session('info') }}");
        @endif

         @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error("{{ $error }}");
            @endforeach
        @endif
    </script>
    <!--end::Javascript-->

</body>
<!--end::Body-->

<!-- Mirrored from preview.keenthemes.com/metronic8/demo20/apps/user-management/roles/view.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 15 Feb 2023 05:52:29 GMT -->
</html>
