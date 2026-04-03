<x-layout.auth>
<div class="bg-image"><div class="bg-grey-1"></div></div>
        <div class="form rui-sign-form rui-sign-form-cloud">
          <div class="row vertical-gap sm-gap justify-content-center">
            <div class="col-12">
              <h1 class="display-4 mb-10 text-center">Sign In</h1>
            </div>

            @if(session('error'))
              <div class="col-12">
                <div class="alert alert-danger">{{ session('error') }}</div>
              </div>
            @endif

            <form action="{{ route('postLogin') }}" method="POST" class="col-12 row vertical-gap sm-gap justify-content-center">
            @csrf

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
            <div class="col-sm-6">
              <div
                class="custom-control custom-checkbox d-flex justify-content-start"
              >
                <input
                  type="checkbox"
                  class="custom-control-input"
                  id="rememberMe"
                  name="remember"
                />
                <label class="custom-control-label fs-13" for="rememberMe"
                  >Remember me</label
                >
              </div>
            </div>
            <div class="col-sm-6">
              <div class="d-flex justify-content-end">
                <a href="#" class="fs-13">Forget password?</a>
              </div>
            </div>
            <div class="col-12">
              <button
                type="submit"
                class="btn btn-brand btn-block text-center"
                >Sign in</button
              >
            </div>

            </form>

          </div>
        </div>
        <div class="mt-20 text-grey-5">
          Don't you have an account?
          <a href="{{route('register')}}" class="text-2">Sign Up</a>
        </div>

</x-layout.auth>
