<h1>New {{ $formType }}</h1>
<p>A new submission was received through the Rathinam College of Pharmacy website.</p>

<table>
    <tbody>
        @foreach ($fields as $label => $value)
            <tr>
                <th scope="row" style="padding: 8px; text-align: left;">{{ $label }}</th>
                <td style="padding: 8px;">{{ $value }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
