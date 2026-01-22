<!DOCTYPE html>
<html>
<head>
    <title>419 Error Fix - Quick Test</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h1>CSRF Token Test Page</h1>
    
    <p><strong>Current CSRF Token:</strong> <code id="currentToken">{{ csrf_token() }}</code></p>
    
    <button onclick="testCsrfToken()">Test CSRF Token</button>
    <button onclick="refreshToken()">Refresh Token</button>
    <button onclick="testLogin()">Test Login Form</button>
    
    <div id="results" style="margin-top: 20px; padding: 10px; border: 1px solid #ccc;"></div>
    
    <hr>
    
    <h2>Login Form Test</h2>
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div>
            <label>Username: <input type="text" name="username" value="test" required></label>
        </div>
        <div>
            <label>Password: <input type="password" name="password" value="test" required></label>
        </div>
        <button type="submit">Submit Login</button>
    </form>
    
    <script>
        function log(message, color = 'black') {
            const results = document.getElementById('results');
            results.innerHTML += `<div style="color: ${color};">${new Date().toLocaleTimeString()}: ${message}</div>`;
        }
        
        async function testCsrfToken() {
            log('Testing /csrf-token endpoint...', 'blue');
            try {
                const response = await fetch('/csrf-token');
                const data = await response.json();
                log('✓ Response received: ' + JSON.stringify(data), 'green');
                log('✓ Token: ' + data.csrf_token.substring(0, 20) + '...', 'green');
            } catch (error) {
                log('✗ Error: ' + error.message, 'red');
            }
        }
        
        async function refreshToken() {
            log('Refreshing CSRF token...', 'blue');
            try {
                const response = await fetch('/csrf-token');
                const data = await response.json();
                
                // Update meta tag
                document.querySelector('meta[name="csrf-token"]').content = data.csrf_token;
                document.getElementById('currentToken').textContent = data.csrf_token;
                
                log('✓ Token refreshed successfully', 'green');
            } catch (error) {
                log('✗ Error: ' + error.message, 'red');
            }
        }
        
        async function testLogin() {
            log('Testing login POST (with AJAX)...', 'blue');
            try {
                const formData = new FormData();
                formData.append('username', 'test');
                formData.append('password', 'test');
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                
                const response = await fetch('{{ route("login") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                log('✓ Response status: ' + response.status, response.status === 419 ? 'red' : 'green');
                
                if (response.status === 419) {
                    log('✗ 419 PAGE EXPIRED - CSRF token issue!', 'red');
                } else {
                    const text = await response.text();
                    log('Response: ' + text.substring(0, 100), 'blue');
                }
            } catch (error) {
                log('✗ Error: ' + error.message, 'red');
            }
        }
        
        // Auto-test on page load
        window.addEventListener('load', function() {
            log('Page loaded. CSRF token: ' + document.querySelector('meta[name="csrf-token"]').content.substring(0, 20) + '...', 'blue');
        });
    </script>
</body>
</html>
