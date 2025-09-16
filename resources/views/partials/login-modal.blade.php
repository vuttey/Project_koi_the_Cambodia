<!-- partials/login-modal.blade.php -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-5 overflow-hidden" style="background-color: #1c1c1c; color: white;">
            <div class="modal-body d-flex p-0">

                <!-- Left Side: Image -->
                <div class="col-md-6 d-flex flex-column justify-content-center align-items-center bg-light text-center p-4"
                     style="border-top-left-radius: 20px; border-bottom-left-radius: 20px;">
                    <img src="{{ asset('images/coffee-cup.png') }}" alt="coffee cup" width="300">
                    <h4 class="text-dark fw-bold">find coffee</h4>
                    <p class="text-muted">find the best coffee to accompany your days</p>
                </div>

                <!-- Right Side: Login Form -->
                <div class="col-md-6 p-5 rounded-5">
                    <h3 class="fw-bold text-white mb-3 text-center">Koi The Cambodia</h3>
                    <div class="border-bottom mb-3 mx-auto" style="width: 60px; border-width: 3px;"></div>
                    <p class="mb-4 text-white-50 text-center">Welcome Back! Please login to your account</p>

                    <!-- Recent Users (AJAX will fill this) -->
                    <div id="recentUsers" class="mb-3 text-center"></div>

                    <form id="loginForm">
                        <div class="mb-3">
                            <input type="text" id="username" name="username" class="form-control bg-dark text-white rounded-4 border-0 px-4 py-2" placeholder="Username" required>
                        </div>
                        <div class="mb-4">
                            <input type="password" id="password" name="password" class="form-control bg-dark text-white rounded-4 border-0 px-4 py-2" placeholder="Password" required>
                        </div>

                        <div id="loginError" class="text-danger mb-2" style="display:none;"></div>

                        <button type="submit" class="btn btn-light rounded-pill w-100 py-2 fw-bold">Sign In</button>

                        <div class="text-center my-3 text-white-50">or</div>

                        <button type="button" class="btn btn-outline-light w-100 rounded-pill d-flex align-items-center justify-content-center">
                            <i class="bi bi-google me-2"></i> Sign in with Google
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const recentUsersDiv = document.getElementById('recentUsers');

    // Fetch recent users via AJAX
    fetch("{{ url('login/recent') }}")
    .then(res => res.json())
    .then(data => {
        if(data.length > 0){
            let html = '<p class="text-white-50 mb-2">Select your account:</p>';
            data.forEach(user => {
                html += `<button type="button" class="btn btn-outline-light rounded-pill mb-1 px-4 user-btn" data-username="${user.username}">
                            ${user.staff_name}
                        </button>`;
            });
            recentUsersDiv.innerHTML = html;

            // Add click events
            document.querySelectorAll('.user-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.getElementById('username').value = this.dataset.username;
                    document.getElementById('password').focus();
                });
            });
        }
    })
    .catch(err => console.error(err));

    // Login form submission
    const loginForm = document.getElementById('loginForm');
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
            credentials: 'same-origin', // ✅ important: send cookies for session
            body: JSON.stringify({ username, password })
        })
        .then(res => res.json())
        .then(data => {
            const errorDiv = document.getElementById('loginError');
            if(data.message === 'Login successful'){
                location.reload(); // session now persists
            } else {
                errorDiv.innerText = data.message;
                errorDiv.style.display = 'block';
            }
        })
        .catch(err => console.error(err));
    });
});
</script>
