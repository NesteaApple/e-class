<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Class Record System</title>
    @livewireStyles
    <style>
        /* Minimal centering for the login box */
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background: #f0f2f5; }
        .login-container { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 300px; }
    </style>
</head>
<body>
    <div class="login-container">
        {{ $slot }}
    </div>
    @livewireScripts
</body>
</html>
