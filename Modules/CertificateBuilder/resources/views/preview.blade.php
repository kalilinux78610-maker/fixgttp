<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $template->title }} - Preview</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Arial&family=Times+New+Roman&display=swap" rel="stylesheet">
    <style>
        /* Print rules for perfect PDF scaling */
        @page {
            size: 930px 600px;
            margin: 0;
        }
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            background: #525659; /* PDF viewer grey */
            min-height: 100vh;
        }

        .certificate-body {
            width: 930px;
            height: 600px;
            position: relative;
            background-image: url('{{ $template->background ? asset("storage/".$template->background) : asset("storage/uploads/website-images/certificate.png") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-color: white; /* Fallback */
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
            /* Centering on screen, won't affect print if set right */
            margin: 20px auto;
        }

        @media print {
            body { background: white; margin: 0; }
            .certificate-body { box-shadow: none; margin: 0; }
        }

        .draggable-element {
            position: absolute;
            line-height: 1.2;
        }

        .draggable-element img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Generated Styles from Database */
        @foreach($template->items as $item)
            #{{ $item->element_id }} {
                left: {{ $item->x_position }}px;
                top: {{ $item->y_position }}px;
                @if($item->width) width: {{ $item->width }}px; @endif
                @if($item->height) height: {{ $item->height }}px; @endif
                @if($item->element_type === 'text')
                    font-family: {!! $item->font_family !!};
                    font-size: {{ $item->font_size }}px;
                    font-style: {{ $item->font_style }};
                    font-weight: {{ $item->font_weight }};
                    color: {{ $item->color }};
                    text-align: {{ $item->text_align }};
                @endif
            }
        @endforeach
    </style>
</head>
<body>

    <div class="certificate-body">
        @foreach($template->items as $item)
            <div id="{{ $item->element_id }}" class="draggable-element">
                @if($item->element_type === 'text')
                    @php
                        $content = nl2br(e($item->text_content));
                        // Replace mock data placeholders
                        foreach ($mockData as $key => $value) {
                            $content = str_replace($key, $value, $content);
                        }
                    @endphp
                    {!! $content !!}
                @elseif($item->element_type === 'image')
                    @php
                        // Base64 encode the image for PDF generation
                        $path = storage_path('app/public/' . $item->image_path);
                        $base64 = '';
                        if (file_exists($path)) {
                            $type = pathinfo($path, PATHINFO_EXTENSION);
                            $data = file_get_contents($path);
                            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                        }
                    @endphp
                    @if($base64)
                        <img src="{{ $base64 }}" alt="Image">
                    @else
                        <!-- Image missing -->
                    @endif
                @endif
            </div>
        @endforeach
    </div>

    <script>
        // Optional: auto trigger print when previewing locally
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
