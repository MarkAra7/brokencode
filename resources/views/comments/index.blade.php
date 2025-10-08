<h1>Komentaru saraksts</h1>
<ul>
    @foreach ($comments as $comment)
    <h2>{{$comment->id}}</h2>
    <li>{{$comment->content}}</li>
    <form action="/comments/{{$comment->id}}/delete" method="post">
        @csrf

        @method('delete')
        <button type="submit">DELETE</button>
    </form>
    <a href="/comments/{{$comment->id}}/edit">Edit This Comment</a>
    <br> <a href="/comments/{{$comment->id}}">See more</a>

    @endforeach



</ul>

<a href="/comments/create">Create A New Comment</a>