<form method="post" action="{{url('/apply/leave/noti/post')}}">
    @csrf
    <input type="text" name="name" >
    <input type="submit" name="submit" >
</form>
