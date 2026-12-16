@if (session('sukses') || session('error') || $errors->any())
    <div id="notifikasi-pesan" style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; width: 90%; max-width: 420px; transition: opacity 0.5s ease;">
        @if (session('sukses'))
            <div style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 10px; margin-bottom: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); text-align: center; font-size: 14px;">
                {{ session('sukses') }}
            </div>
        @endif

        @if (session('error'))
            <div style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 10px; margin-bottom: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); text-align: center; font-size: 14px;">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 10px; margin-bottom: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); text-align: center; font-size: 14px;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
    </div>

    <script>
        setTimeout(() => {
            const notif = document.getElementById('notifikasi-pesan');
            if (notif) {
                notif.style.opacity = '0';
                setTimeout(() => notif.remove(), 500);
            }
        }, 3000);
    </script>
@endif