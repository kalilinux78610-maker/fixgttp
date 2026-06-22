<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #111827;
            margin: 0;
            padding: 0;
            font-size: 10px;
        }
        @page {
            margin: 40px 30px;
        }
        .header-table {
            width: 100%;
            margin-bottom: 20px;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 10px;
        }
        .header-left {
            width: 60%;
            vertical-align: bottom;
        }
        .header-right {
            width: 40%;
            text-align: right;
            vertical-align: bottom;
            color: #6b7280;
            font-size: 10px;
        }
        .document-title {
            font-size: 18px;
            font-weight: bold;
            color: #111827;
            margin-top: 5px;
            margin-bottom: 0;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
        }
        table.data-table thead {
            display: table-header-group;
        }
        table.data-table th {
            background-color: #4f46e5;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 8px 6px;
            border: 1px solid #d1d5db;
        }
        table.data-table td {
            padding: 6px;
            border: 1px solid #d1d5db;
            word-wrap: break-word;
            vertical-align: middle;
        }
        table.data-table tbody tr:nth-child(even) {
            background-color: #f3f4f6;
        }
        .footer {
            position: fixed;
            bottom: -20px;
            left: 0;
            right: 0;
            width: 100%;
            text-align: center;
            font-size: 9px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 5px;
        }
        .page-number:before {
            content: counter(page);
        }
        .align-center {
            text-align: center !important;
        }
    </style>
</head>
<body>

    @php
        $logoPath = public_path('images/gttp.png');
        $logoSrc = '';
        if (file_exists($logoPath)) {
            $logoData = base64_encode(file_get_contents($logoPath));
            $logoSrc = 'data:image/png;base64,' . $logoData;
        }
    @endphp

    <table class="header-table" style="border-bottom: 0; margin-bottom: 15px;">
        <tr>
            <td width="20%" style="vertical-align: middle; text-align: left;">
                @if($logoSrc)
                    <img src="{{ $logoSrc }}" alt="GTTP Logo" style="height: 60px;">
                @endif
            </td>
            <td width="60%" style="vertical-align: middle; text-align: center;">
                <h1 class="document-title" style="margin-bottom: 5px;">The Global Travel and Tourism Partnership</h1>
                <h2 style="margin: 0; font-size: 14px; color: #4b5563; font-weight: normal;">{{ $title }}</h2>
            </td>
            <td width="20%"></td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                @foreach($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
                @php
                    $rowData = $rowCallback($record);
                @endphp
                <tr>
                    @foreach($rowData as $cell)
                        @php
                            $isCentered = is_bool($cell) || preg_match('/^\d{4}-\d{2}-\d{2}/', (string)$cell);
                        @endphp
                        <td class="{{ $isCentered ? 'align-center' : '' }}">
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

    <div style="margin-top: 15px; font-size: 10px; color: #6b7280; text-align: left;">
        <div><strong>Export Date:</strong> {{ now()->format('Y-m-d H:i:s') }}</div>
        <div><strong>Total Records:</strong> {{ count($records) }}</div>
    </div>

    <div class="footer">
        Generated on {{ now()->format('Y-m-d H:i:s') }} &bull; Page <span class="page-number"></span>
    </div>

</body>
</html>