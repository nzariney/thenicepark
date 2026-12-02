@if (session('sweet_alert') || session('status'))
    @php
        $alert = session('sweet_alert') ?? [
            'title' => 'Success',
            'text' => session('status'),
            'icon' => 'success',
            'timer' => 3000,
        ];
    @endphp
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swal === 'undefined') {
                return;
            }
            const alertData = @js($alert);
            Swal.fire({
                title: alertData.title || 'Success',
                text: alertData.text || '',
                icon: alertData.icon || 'success',
                timer: alertData.timer || 3000,
                timerProgressBar: true,
                showConfirmButton: false,
                toast: true,
                position: 'top-end',
                confirmButtonColor: '#07551C',
            });
        });
    </script>
@endif
