<div> <div class="login-box" style="max-width: 400px; margin: auto; padding: 2rem; border: 1px solid #ddd; border-radius: 8px; background: white; margin-top: 50px;">
        <h1 style="text-align: center; font-family: 'cursive';">Register Account</h1>
        <p style="text-align: center; color: #666;">Create your teacher profile</p>

        <form wire:submit.prevent="register" style="display: flex; flex-direction: column; gap: 15px;">
            <div class="form-group">
                <label style="display: block; margin-bottom: 5px;">Full Name</label>
                <input type="text" wire:model="name" placeholder="Juan Dela Cruz" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
                @error('name') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 5px;">Email Address</label>
                <input type="email" wire:model="email" placeholder="email@example.com" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
                @error('email') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 5px;">Password</label>
                <input type="password" wire:model="password" placeholder="••••••••" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
                @error('password') <span style="color: red; font-size: 12px;">{{ $message }}</span> @enderror
            </div>

            <button type="submit" style="background: #2ecc71; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 10px;">
                Create Teacher Account
            </button>
        </form>

        <div style="text-align: center; margin-top: 20px; border-top: 1px solid #eee; padding-top: 15px;">
            <p style="font-size: 14px; color: #666;">
                Already have an account? 
                <a href="{{ route('login') }}" style="color: #3498db; text-decoration: none; font-weight: bold;">Login here</a>
            </p>
        </div>
    </div>
</div>
