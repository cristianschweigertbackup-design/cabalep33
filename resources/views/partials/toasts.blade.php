@php
    $alerts = [];

    if (session('success')) {
        $alerts[] = [
            'icon' => 'success',
            'title' => 'Tudo certo!',
            'text' => session('success'),
        ];
    }

    $infoMessage = session('status') ?? session('info');
    if ($infoMessage) {
        $alerts[] = [
            'icon' => 'info',
            'title' => 'Informação',
            'text' => $infoMessage,
        ];
    }

    if (session('error')) {
        $alerts[] = [
            'icon' => 'error',
            'title' => 'Ops!',
            'text' => session('error'),
        ];
    }

    if (isset($errors) && $errors->count() > 0) {
        $alerts[] = [
            'icon' => 'error',
            'title' => 'Verifique os dados',
            'text' => $errors->first(),
        ];
    }
@endphp

@if(!empty($alerts))
    <style>
        .swal-theme-popup {
            background: linear-gradient(135deg, rgba(17,13,9,.95), rgba(34,23,16,.92));
            border: 1px solid rgba(255,168,92,.35);
            box-shadow: 0 20px 45px rgba(0,0,0,.65);
            color: #ffe8c7;
            font-family: 'Open Sans', sans-serif;
        }
        .swal-theme-title {
            font-size: .85rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #ffd7ad;
        }
        .swal-theme-text {
            font-size: .78rem;
            color: #fef5eb;
        }
        .swal-theme-progress {
            background: linear-gradient(90deg, rgba(255,138,60,.2), rgba(255,226,150,.65));
        }
    </style>
    <script>
        (function () {
            if (!window.Swal) { return; }

            const alerts = @json($alerts);
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                showCloseButton: true,
                timer: 2600,
                timerProgressBar: true,
                customClass: {
                    popup: 'swal-theme-popup',
                    title: 'swal-theme-title',
                    htmlContainer: 'swal-theme-text',
                    timerProgressBar: 'swal-theme-progress',
                },
                didOpen: popup => {
                    popup.addEventListener('mouseenter', Swal.stopTimer);
                    popup.addEventListener('mouseleave', Swal.resumeTimer);
                },
            });

            alerts.reduce((promise, alert) => {
                return promise.then(() => Toast.fire({
                    icon: alert.icon,
                    title: alert.title,
                    html: alert.text,
                }));
            }, Promise.resolve());
        })();
    </script>
@endif
