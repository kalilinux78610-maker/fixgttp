<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; table-layout: fixed; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; font-size: 10px; word-wrap: break-word; overflow-wrap: break-word; hyphens: auto; }
        th { background-color: #f2f2f2; font-weight: bold; }
        h2 { text-align: center; color: #333; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #777; }
    </style>
</head>
<body>
    <h2>{{ $title }}</h2>
    <table>
        <thead>
            <tr>
                @foreach($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
                <tr>
                    @foreach($rowCallback($record) as $cell)
                        <td>
                            @if(is_bool($cell))
                                {{ $cell ? 'Yes' : 'No' }}
                            @elseif(is_array($cell) || is_object($cell))
                                {{ json_encode($cell) }}
                            @else
                                {{ $cell ?? '-' }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">
        Generated on {{ date('Y-m-d H:i:s') }}
    </div>
</body>
</html>