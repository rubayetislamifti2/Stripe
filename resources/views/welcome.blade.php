
<a href="{{route('stripe')}}">Stripe Pay</a>
<a href="{{route('connect.account')}}">Connect Account</a>


<form action="{{route('user.store')}}" method="post">
    @csrf

    <input type="text" name="name">
    <input type="email" name="email">
    <input type="password" name="password">

    <button type="submit">Submit</button>
</form>


<form action="{{route('user.login')}}" method="post">
    @csrf

    <input type="email" name="email">
    <input type="password" name="password">

    <button type="submit">Submit</button>
</form>
