<div> <div class="login-box">
        <h1 style="text-align: center; font-family: 'cursive';">Class Record System</h1>
        <p style="text-align: center; color: #666;">Please sign in to continue</p>

        <form wire:submit.prevent="login" style="display: flex; flex-direction: column; gap: 15px;">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" wire:model="email" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                @error('email') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" wire:model="password" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                @error('password') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
            </div>

            <button type="submit" style="background: #3498db; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
                Login
            </button>
            
            @if (session()->has('error'))
                <div style="color: red; text-align: center; margin-top: 10px;">{{ session('error') }}</div>
            @endif
        </form>
    </div>

    <div style="text-align: center; margin-top: 15px;">
        <p style="font-size: 14px; color: #666;">
            Don't have an account? 
            <a href="{{ route('register') }}" style="color: #3498db; text-decoration: none;">Register here</a>
        </p>
    </div>
</div> 
