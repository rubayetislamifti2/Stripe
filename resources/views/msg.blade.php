@vite(['resources/js/app.js'])
<form action="{{route('user.msg.store')}}" method="post">
    @csrf
    <input type="text" name="from_user_id" value="{{$user->id}}">
    <label>Msg</label>
    <input type="text" name="message">

    <select name="to_user_id">
        <option value="">-- Choose User --</option>
        @foreach($allUser as $use)
            <option value="{{$use->id}}">{{$use->name}}</option>
        @endforeach

    </select>

    <button type="submit">Submit</button>
</form>



{{--<script src="{{ mix('js/app.js') }}"></script>--}}
<script>
    setTimeout(()=>{
        window.Echo.channel('msgsent')
            .listen('Msgsent', (e) => {
                console.log("Msg:", e.msg);
                console.log("User:", e.userID);
            });
    },200)
</script>
