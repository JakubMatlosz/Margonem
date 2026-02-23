<!DOCTYPE html>
<html>
<head>
    <title>Bossy Margonem</title>
</head>
<body>

<h1>Lista bossów</h1>

<table border="1" cellpadding="6">
    <tr>
        <th>Nazwa</th>
        <th>Ranga</th>
        <th>Poziom</th>
        <th>Lokacja</th>
        <th>Region</th>
        <th>Profesja</th>
        <th>Żywioł</th>
    </tr>

    @foreach($bosses as $boss)
    <tr>
        <td>{{ $boss->name }}</td>
        <td>{{ $boss->rank }}</td>
        <td>{{ $boss->level }}</td>
        <td>{{ $boss->location }}</td>
        <td>{{ $boss->region }}</td>
        <td>{{ $boss->profession }}</td>
        <td>{{ $boss->element }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>
