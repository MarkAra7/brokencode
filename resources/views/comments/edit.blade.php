<form action="/comments/{{$comments->id}}/update" method="post">
    @csrf
    @method('put')
    <input type="text" name="content" value="{{$comments->content}}">
    <input type="submit" value="Update">

</form>