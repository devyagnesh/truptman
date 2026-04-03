<x-layout.auth title="Create new account">
<div class="bg-image"><div class="bg-grey-1"></div></div>
        <div class="form rui-sign-form rui-sign-form-cloud">
          <div class="row vertical-gap sm-gap justify-content-center">
            <div class="col-12">
              <h1 class="display-4 mb-10 text-center">Sign Up</h1>
            </div>

            @if(session('error'))
              <div class="col-12">
                <div class="alert alert-danger">{{ session('error') }}</div>
              </div>
            @endif

            <form action="{{ route('postRegister') }}" method="POST" class="col-12 row vertical-gap sm-gap justify-content-center">
            @csrf

            <div class="col-12">
              <input
                type="text"
                class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                id="name"
                name="name"
                placeholder="Full Name"
                value="{{ old('name') }}"
              />
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <input
                type="email"
                class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                id="email"
                name="email"
                placeholder="Email"
                value="{{ old('email') }}"
              />
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <input
                type="password"
                class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                id="password"
                name="password"
                placeholder="Password"
              />
              @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <input
                type="password"
                class="form-control {{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Confirm Password"
              />
              @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-12">
              <button
                type="submit"
                class="btn btn-brand btn-block text-center"
                >Sign Up</button
              >
            </div>

            </form>

          </div>
        </div>
        <div class="mt-20 text-grey-5">
          Already have an account?
          <a href="{{ route('login') }}" class="text-2">Sign In</a>
        </div>

</x-layout.auth>
