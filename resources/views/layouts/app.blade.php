<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Koi The Cambodia')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Main content --}}
    <div class="main-content">
        @yield('content')
    </div>

    {{-- Login Modal --}}
    @include('partials.login-modal')

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- AJAX Login Script --}}
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const loginForm = document.getElementById('loginForm');
        if(loginForm) {
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const username = document.getElementById('username').value;
                const password = document.getElementById('password').value;

                fetch("{{ url('login/authenticate') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ username, password })
                })
                .then(res => res.json())
                .then(data => {
                    const errorDiv = document.getElementById('loginError');
                    if(data.message === 'Login successful') {
                        location.reload();
                    } else {
                        errorDiv.innerText = data.message;
                        errorDiv.style.display = 'block';
                    }
                })
                .catch(err => console.error(err));
            });
        }
    });
    </script>

    @yield('scripts')
</body>
</html>
