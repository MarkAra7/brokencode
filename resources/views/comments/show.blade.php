    <h2>{{$comments->id}}</h2>
    <li>{{$comments->content}}</li>

    <form>
        @csrf

        <select name="visability" id="cars">
            <option value="0">Visable</option>
            <option value="1">Private</option>


        </select>


    </form>

    <a href="/comments">Back to the list</a>