<x-layouts.app title="Login">
    <h1>Login</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <x-form-input
            name="email"
            label="Email"
            type="email"
            required
        />

        <x-form-input
            name="password"
            label="Password"
            type="password"
            required
        />

        <div style="margin-bottom: 16px;">
            <label style="font-weight: normal; display: inline-flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="remember" value="1" style="display: inline; width: auto; margin: 0;">
                Remember me
            </label>
        </div>

        <button type="submit" class="btn">Login</button>
    </form>

    <p>Don't have an account? <a href="{{ route('register') }}">Register</a></p>
</x-layouts.app>
