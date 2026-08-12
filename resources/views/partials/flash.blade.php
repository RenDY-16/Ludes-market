@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{!! addslashes(session('success')) !!}",
            customClass: {
                popup: 'swal-artisanal'
            },
            confirmButtonColor: '#c49a45',
            confirmButtonText: 'OK'
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: "{!! addslashes(session('error')) !!}",
            customClass: {
                popup: 'swal-artisanal'
            },
            confirmButtonColor: '#d95338',
            confirmButtonText: 'Tutup'
        });
    @endif

    @if(session('warning'))
        Swal.fire({
            icon: 'warning',
            title: 'Perhatian',
            text: "{!! addslashes(session('warning')) !!}",
            customClass: {
                popup: 'swal-artisanal'
            },
            confirmButtonColor: '#c49a45',
            confirmButtonText: 'OK'
        });
    @endif

    @if(session('info'))
        Swal.fire({
            icon: 'info',
            title: 'Informasi',
            text: "{!! addslashes(session('info')) !!}",
            customClass: {
                popup: 'swal-artisanal'
            },
            confirmButtonColor: '#c49a45',
            confirmButtonText: 'OK'
        });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Periksa Input Anda',
            html: '<ul class="text-start mb-0 text-white-50" style="font-size:14px;">@foreach($errors->all() as $error)<li>{!! addslashes($error) !!}</li>@endforeach</ul>',
            customClass: {
                popup: 'swal-artisanal'
            },
            confirmButtonColor: '#d95338',
            confirmButtonText: 'Perbaiki'
        });
    @endif
});
</script>
@endpush
