<?php

<table border="1" cellpadding="10">
    <tr>
        <th>Numeris</th>
        <th>Markė</th>
        <th>Modelis</th>
        <th>Savininkas</th>
    </tr>

@foreach($cars as $car)
    <tr>
        <td>{{ $car->reg_number }}</td>
        <td>{{ $car->brand }}</td>
        <td>{{ $car->model }}</td>
        <td>{{ $car->owner->name }}</td>
    </tr>
    @endforeach
    </table>
