<form method="post" action="{{route('att-api-post')}}">
    @csrf
    <input type="date" name="Dates">
    <input type="date" name="DatesTo">
    <input type="submit" value="submit">
</form>
