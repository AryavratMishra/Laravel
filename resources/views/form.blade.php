<form method="POST" action="/submit">
    @csrf

    <input type="checkbox" name="hobbies[]" value="cricket"> Cricket
    <input type="checkbox" name="hobbies[]" value="football"> Football

    <input type="radio" name="gender" value="male"> Male
    <input type="radio" name="gender" value="female"> Female

    <select name="city">
        <option value="indore">Indore</option>
        <option value="bhopal">Bhopal</option>
    </select>

    <button type="submit">Submit</button>
</form>