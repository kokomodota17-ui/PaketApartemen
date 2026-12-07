{{-- Flash message & error validasi → toast SweetAlert2 --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if (session('success')) toast('success', @js(session('success'))); @endif
        @if (session('error')) toast('error', @js(session('error'))); @endif
        @if ($errors->any() && ! request()->routeIs('login.attempt', 'login'))
            toast('error', 'Terdapat kesalahan pada input, periksa kembali form.');
        @endif
    });
</script>
