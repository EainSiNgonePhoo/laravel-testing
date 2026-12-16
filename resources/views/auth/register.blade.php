<x-layout>
    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    <form action="/register" method="POST">
        @csrf

        <fieldset class="fieldset bg-base-200 border-base-300 rounded-box w-xs border p-4">
            <legend class="fieldset-legend">Register</legend>

            <label class="label">Name</label>
            <input type="text" name="name" class="input" placeholder="Your Name" required />

            <label class="label">Email</label>
            <input type="email" name="email" class="input" placeholder="Your Email" required />

            <label class="label">Password</label>
            <input type="password" name="password" class="input" placeholder="Password" required />

            <button type="submit" class="btn btn-neutral mt-4" data-test="register-button">
                Register
            </button>
        </fieldset>
    </form>
</x-layout>
