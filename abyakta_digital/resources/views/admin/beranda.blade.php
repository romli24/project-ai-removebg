@extends('layouts.app')

@section('content')


    <!--begin::Toolbar-->
    <div class="toolbar mb-n1 pt-3 mb-lg-n3 pt-lg-6" id="kt_toolbar">
        <!--begin::Container-->
        <div id="kt_toolbar_container" class=" container-xxl  d-flex flex-stack flex-wrap gap-2">
            <!--begin::Page title-->
            <div  class="page-title d-flex flex-column align-items-start me-3 py-2 py-lg-0 gap-2">
                <!--begin::Title-->
                <h1 class="d-flex text-dark fw-bold m-0 fs-3">Beranda</h1>
                <!--end::Title-->
            </div>
            <!--end::Page title-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Toolbar-->

    <!--begin::Container-->
    <div id="kt_content_container" class="d-flex flex-column-fluid align-items-start  container-xxl ">
        <!--begin::Post-->
        <div class="content flex-row-fluid" id="kt_content">
            <!--begin::Layout-->
            <div class="d-flex flex-column flex-lg-row">
                <!--begin::Content-->
                <div class="flex-lg-row-fluid">
                    <!--begin::Card-->
                    <div class="card card-flush mb-6 mb-xl-9">
                        <!--begin::Card body-->
                        <div class="card-body pt-0">

                            <div class="text-center mt-6">
                                <h1 class="mb-5">Hallo {{ Auth::user()->name }}, Selamat Datang di Sistem Informasi Manajemen Masjid</h1>
                            </div>

                        </div>
                        <!--end::Card body-->
                    </div>
                <!--end::Card-->
                </div>
            <!--end::Content-->
            </div>
        <!--end::Layout-->
        </div>
    <!--end::Post-->
    </div>
    <!--end::Container-->


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


@endsection
