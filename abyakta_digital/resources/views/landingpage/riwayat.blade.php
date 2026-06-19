@extends('landingpage.layouts.app')

@section('content')

<style>
     /* RIWAYAT */
    .history-section{
        padding:50px 20px;
    }

    .history-title{
        text-align:center;
        margin-top:50px;
        margin-bottom:30px;
        font-size: 30px;
    }

    .history-grid{
        display:grid;
        grid-template-columns:
            repeat(
                auto-fill,
                minmax(300px,1fr)
            );

        gap:20px;
    }

    .history-card{
        background:white;

        border-radius:16px;

        overflow:hidden;

        box-shadow:
        0 8px 20px rgba(
            0,
            0,
            0,
            .08
        );
    }

    .history-images{
        display:grid;
        grid-template-columns:
            repeat(2,1fr);
        gap:10px;
        padding:15px;
    }

    .history-image{
        width:100%;
        height:180px;
        object-fit:contain;
        background:#f8fafc;
        border-radius:12px;
    }

    .history-info{
        padding:15px;
    }

    .history-actions{
        display:flex;
        justify-content:center;
        gap:8px;
        margin-top:15px;
    }

    .history-actions a,
    .history-actions form{
        flex:1;
    }

    .history-actions form{
        margin:0;
    }

    .btn-download-history,
    .btn-delete{

        width:100px;
        height:38px;

        display:flex;
        align-items:center;
        justify-content:center;

        border:none;
        border-radius:8px;

        text-decoration:none;

        font-size:13px;
        font-weight:600;

        cursor:pointer;

        transition:.3s;
    }

    .btn-download-history{
        background:#A0263A;
        color:white;
    }

    .btn-download-history:hover{
        background:#4A0E1A;
    }

    .history-actions form{
        margin:0;
    }

    .btn-delete{
        background:#DC2626;
        color:white;
    }

    .btn-delete:hover{
        background:#4A0E1A;
    }

    .riwayat-header{
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-top:50px;
        margin-bottom:20px;
    }

    .btn-delete-all{
        border:none;
        cursor:pointer;

        padding:10px 20px;

        border-radius:10px;

        background:#DC2626;
        color:white;

        font-weight:600;
    }

    .btn-delete-all:hover{
        background:#991B1B;
    }

</style>
<section class="history-section">

    <div class="container">

        {{-- <h2 class="history-title">
            Riwayat Remove Background
        </h2> --}}

        <div class="riwayat-header">

            <h2>Riwayat Remove Background</h2>

            <form
                action="{{ route('riwayat.destroyAll') }}"
                method="POST">

                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    class="btn-delete-all"
                    onclick="return confirm('Hapus semua riwayat?')">

                    Hapus Semua

                </button>
            </form>

        </div>

        @if($riwayat->count())

            <div class="history-grid">

                @foreach($riwayat as $item)

                    <div class="history-card">

                        <div class="history-images">
                            <div>
                                <h5>Asli</h5>
                                <img
                                src="{{ asset('uploads/original/' . $item->original_image) }}"
                                class="history-image">
                            </div>

                            <div>
                                <h5>Hasil</h5>
                                <img
                                src="{{ asset('uploads/' . $item->result_name) }}"
                                class="history-image">
                            </div>
                        </div>

                        <div class="history-info">
                            <h4>
                                {{ $item->original_name }}
                            </h4>
                            <p>
                                Metode:
                                {{ $item->method }}
                            </p>
                            <p>
                                {{ $item->created_at->format('d M Y H:i') }}
                            </p>

                            <div class="history-actions">
                                <a
                                    href="{{ asset('uploads/' . $item->result_name) }}"
                                    download
                                    class="btn-download-history">
                                    Download
                                </a>

                                <form
                                    action="{{ route('riwayat.destroy',$item->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty-history">

                Belum ada riwayat proses.

            </div>

        @endif

    </div>

</section>

@endsection
