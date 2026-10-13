<x-layout title='Login'>

<form class="loginSignupForm" action="{{ route('login') }}" method="POST">

 
    <h1>Login Form</h1>

    <div>
        <label for="email">Email</label>
        <input type="email" name="email" value="{{old('email')}}">
    </div>

    <div>
        <label for="password">Password</label>
        <input type="password" name="password">
    </div>

    <x-form-errors/>
    <button type="submit">Login</button>
    
</form>

</x-layout>