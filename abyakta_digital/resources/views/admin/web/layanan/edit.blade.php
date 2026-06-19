@extends('layouts.app')

@section('content')

<!--begin::Toolbar-->
    <div class="toolbar mb-n1 pt-3 mb-lg-n3 pt-lg-6" id="kt_toolbar">
        <!--begin::Container-->
        <div id="kt_toolbar_container" class=" container-xxl  d-flex flex-stack flex-wrap gap-2">
            <!--begin::Page title-->
            <div  class="page-title d-flex flex-column align-items-start me-3 py-2 py-lg-0 gap-2">
                <!--begin::Title-->
                <h1 class="d-flex text-dark fw-bold m-0 fs-3">Form Edit Data</h1>
                <!--end::Title-->

                <!--begin::Breadcrumb-->
                <ul class="breadcrumb breadcrumb-dot fw-semibold text-gray-600 fs-7">
                    <li class="breadcrumb-item text-gray-600">
                        <a href="{{ route('layanan.index') }}" class="text-gray-600 text-hover-primary">Berita</a>
                    </li>
                    <li class="breadcrumb-item text-gray-600">
                        Form Edit Data
                    </li>
                </ul>
                <!--end::Breadcrumb-->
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

                            <div class="mt-6">
                                <form action="{{ route('layanan.update', $layanan->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-5">
                                                <div class="mb-2">
                                                    <strong>Judul</strong>
                                                </div>
                                                <input type="text" class="form-control" name="judul" value="{{ $layanan->judul }}">
                                            </div>
                                            <div class="mb-5">
                                                <div class="mb-2">
                                                    <strong>Gambar</strong>
                                                </div>
                                                <input type="file" class="form-control" name="gambar">
                                                @if ($layanan->gambar)
                                                    <div class="mt-3">
                                                        <small>Gambar Saat ini:</small><br>
                                                        <img src="{{ asset('storage/' . $layanan->gambar) }}"
                                                            alt="Gambar Layanan"
                                                            class="img-fluid img-thumbnail mt-2"
                                                            width="120">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-5">
                                            <div class="mb-2">
                                                <strong>Konten</strong>
                                            </div>
                                            <textarea type="text" class="form-control" name="konten" style="height: 200px" >{{ $layanan->konten }}</textarea>
                                        </div>
                                        <div class="d-grid gap-2 col-6 mx-auto mt-5">
                                            <button type="submit" class="btn btn-primary"> Simpan</button>
                                        </div>
                                    </div>
                                </form>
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

@endsection

