@extends('layouts.presensi')

@section('content')
<div class="history-filter-card">

    <div class="filter-title">
        <ion-icon name="calendar-outline"></ion-icon>
        <div>
            <h5>Filter Riwayat Absen</h5>
            <small>Pilih bulan dan tahun</small>
        </div>
    </div>

    <div class="modern-input">

        <label>Bulan</label>

        <div class="input-box">

            <ion-icon name="calendar-clear-outline"></ion-icon>

            <select name="bulan" id="bulan">

                <option value="">Pilih Bulan</option>

                @for($i=1;$i<=12;$i++)
                    <option value="{{$i}}" {{ date("m") == $i ? 'selected' : ''}}>
                    {{$namabulan[$i]}}
                    </option>
                    @endfor

            </select>

        </div>

    </div>


    <div class="modern-input">

        <label>Tahun</label>

        <div class="input-box">

            <ion-icon name="calendar-number-outline"></ion-icon>

            <select name="tahun" id="tahun">

                <option value="">Pilih Tahun</option>

                @php
                $tahunmulai = 2025;
                $tahunskrng = date('Y');
                @endphp

                @for($tahun=$tahunmulai;$tahun<=$tahunskrng;$tahun++)
                    <option value="{{$tahun}}" {{ date("Y") == $tahun ? 'selected' : ''}}>
                    {{$tahun}}
                    </option>
                    @endfor

            </select>

        </div>

    </div>


    <button class="btn-history-search" id="getdata">

        <ion-icon name="search-outline"></ion-icon>

        Cari Riwayat Absen

    </button>

</div>
<div class="row">
    <div class="col" id="showhistori"></div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        $("#getdata").click(function(e) {
            var bulan = $("#bulan").val();
            var tahun = $("#tahun").val();

            $.ajax({
                type: 'POST',
                url: '/gethistori',
                data: {
                    _token: "{{ csrf_token() }}",
                    bulan: bulan,
                    tahun: tahun
                },
                cache: false,
                success: function(respond) {
                    $("#showhistori").html(respond);
                }
            });
        });
    });
</script>
@endpush