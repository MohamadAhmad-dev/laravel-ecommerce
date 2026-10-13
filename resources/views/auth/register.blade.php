<x-layout title='Register'>

<form class="loginSignupForm" action="{{ route('register') }}" method="POST">


    <h1>Register Form</h1>
    <div>
        <label for="name">Name</label>
        <input type="text" name="name" value="{{old('name')}}">
    </div>

    <div>
        <label for="email">Email</label>
        <input type="email" name="email" value="{{old('email')}}"">
    </div>

    <div>
        <label for="password">Password</label>
        <input type="password" name="password">
    </div>
    <x-form-errors/>
    <button type="submit">Register</button>

</form>

</x-layout>