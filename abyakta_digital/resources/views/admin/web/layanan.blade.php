@extends('layouts.app')

@section('content')

   <!--begin::Toolbar-->
    <div class="toolbar mb-n1 pt-3 mb-lg-n3 pt-lg-6" id="kt_toolbar">
        <!--begin::Container-->
        <div id="kt_toolbar_container" class=" container-xxl  d-flex flex-stack flex-wrap gap-2">
            <!--begin::Page title-->
            <div  class="page-title d-flex flex-column align-items-start me-3 py-2 py-lg-0 gap-2">
                <!--begin::Title-->
                <h1 class="d-flex text-dark fw-bold m-0 fs-3">Layanan</h1>
                <!--end::Title-->

                <!--begin::Breadcrumb-->
                <ul class="breadcrumb breadcrumb-dot fw-semibold text-gray-600 fs-7">
                    <li class="breadcrumb-item text-gray-600">
                        <a href="#" class="text-gray-600 text-hover-primary">Website</a>
                    </li>
                    <li class="breadcrumb-item text-gray-600">
                        Layanan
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
                        <!--begin::Card header-->
                        <div class="card-header pt-5">
                            <!--begin::Card title-->
                            <div class="card-title">
                                <a href="{{ route('layanan.create') }}" type="button" class="btn btn-primary"><i class="fa fa-add"></i> Tambah</a>
                            </div>
                            <!--end::Card title-->
                            <!--begin::Card toolbar-->
                            <div class="card-toolbar">
                            <!--begin::Search-->
                            <div class="d-flex align-items-center position-relative my-1"  data-kt-view-roles-table-toolbar="base">
                            <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                            <span class="svg-icon svg-icon-1 position-absolute ms-6"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor"/>
                                <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor"/>
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                            <input type="text" id="search" class="form-control form-control-solid w-250px ps-15" placeholder="Search" />
                            </div>
                                <!--end::Search-->
                            </div>
                            <!--end::Card toolbar-->
                        </div>
                        <!--end::Card header-->

                        <!--begin::Card body-->
                        <div class="card-body pt-0">
                            <div class="table-responsive">
                                <!--begin::Table-->
                                <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0" id="tabel-layanan">
                                    <!--begin::Table head-->
                                    <thead>
                                        <!--begin::Table row-->
                                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                                            <th class="min-w-50px">No</th>
                                            <th class="min-w-125px">Judul</th>
                                            <th class="min-w-125px">Konten</th>
                                            <th class="min-w-125px">Gambar</th>
                                            <th class="min-w-125px">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">

                                    </tbody>
                                    <!--end::Table body-->
                                </table>
                                <!--end::Table-->
                                 <div class="d-flex justify-content-center mt-3">
                                    <nav>
                                        <ul id="pagination" class="pagination"></ul>
                                    </nav>
                                </div>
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


<script>
    document.addEventListener('DOMContentLoaded', () => {
        loadData();

        document.querySelector('#search').addEventListener('keyup', debounce(() => {
            loadData(1);
        }, 400));
    });

    async function loadData(page = 1) {
        const search = document.querySelector('#search').value;
        const url = `{{ route('api.layanan') }}?page=${page}&search=${encodeURIComponent(search)}`;

        const response = await fetch(url);
        const result = await response.json();

        const tbody = document.querySelector('#tabel-layanan tbody');
        tbody.innerHTML = '';

        if (!result.data || result.data.length === 0) {
            tbody.innerHTML = `<tr><td colspan="8" class="text-center">Tidak ada data</td></tr>`;
            document.querySelector('#pagination').innerHTML = '';
            return;
        }

        result.data.forEach((item, index) => {
            tbody.innerHTML += `
                <tr>
                    <td>${result.from + index}</td>
                    <td>${item.judul}</td>
                    <td>${item.konten}</td>
                    <td>${item.gambar
                            ? `<a href="/storage/${item.gambar}" target="_blank" class="btn btn-sm btn-dark">Lihat</a>`
                            : '-'}
                    </td>
                    <td>
                        <a href="/layanan/${item.id}/edit" class="btn btn-warning btn-sm">
                            <i class="fa fa-pencil"></i> Edit
                        </a>
                        <button onclick="hapusLayanan(${item.id})" class="btn btn-danger btn-sm text-white">
                            <i class="fa fa-trash"></i> Hapus
                        </button>
                    </td>
                </tr>
            `;
        });

        renderPagination(result);
        console.log(result)
    }

    function renderPagination(data) {
        const pagination = document.querySelector('#pagination');
        pagination.innerHTML = '';

        if (data.last_page <= 1) return;

        for (let i = 1; i <= data.last_page; i++) {
            pagination.innerHTML += `
                <li class="page-item ${i === data.current_page ? 'active' : ''}">
                    <a class="page-link" href="#" onclick="loadData(${i}); return false;">${i}</a>
                </li>
            `;
        }
    }

    // fungsi debounce biar tidak spam request pas ketik search
    function debounce(func, delay) {
        let timeout;
        return function() {
            clearTimeout(timeout);
            timeout = setTimeout(func, delay);
        }
    }

async function hapusLayanan(id) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data Berita akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then(async (result) => {
        if (result.isConfirmed) {
            const res = await fetch(`/layanan/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();

            if (data.status) {
                toastr.success(data.message);
                loadData(); // refresh tabel
            } else {
                toastr.error(data.message);
            }
        }
    });
}




</script>
@endsection
