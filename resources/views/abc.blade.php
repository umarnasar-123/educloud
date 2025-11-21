<form method="post" action="{{route('def')}}">
    @csrf
    <input type="text" name="user_id" >
    <input type="password" name="pass" >
    <button>submit</button>
</form>
