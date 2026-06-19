<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Preview</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Dancing+Script:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f3f4f6;
            font-family: sans-serif;
        }
        .canvas-container {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            background-color: white;
        }
    </style>
</head>
<body>

    <div>
        <canvas id="preview-canvas"></canvas>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const orientation = '{{ $certificate->orientation ?? "landscape" }}';
            const w = orientation === 'landscape' ? 930 : 600;
            const h = orientation === 'landscape' ? 600 : 930;

            const canvas = new fabric.Canvas('preview-canvas', {
                width: w,
                height: h,
                selection: false,
                interactive: false
            });

            const savedJson = {!! json_encode($certificate->canvas_json ?? null) !!};
            const mockData = {!! json_encode($mockData) !!};

            if (savedJson) {
                canvas.loadFromJSON(savedJson, () => {
                    // Lock all objects and replace mock data
                    canvas.getObjects().forEach(function(obj) {
                        obj.set({ selectable: false, evented: false });

                        // Replace text content if it's a text object
                        if (obj.type === 'textbox' || obj.type === 'i-text' || obj.type === 'text') {
                            let txt = obj.text;
                            for (const [key, value] of Object.entries(mockData)) {
                                txt = txt.replace(key, value);
                            }
                            obj.set('text', txt);
                        }

                        // If it's a group (like Name Line Block), recursively check
                        if (obj.type === 'group') {
                            obj.getObjects().forEach(function(subObj) {
                                if (subObj.type === 'textbox' || subObj.type === 'i-text' || subObj.type === 'text') {
                                    let txt = subObj.text;
                                    for (const [key, value] of Object.entries(mockData)) {
                                        txt = txt.replace(key, value);
                                    }
                                    subObj.set('text', txt);
                                }
                            });
                        }
                    });
                    
                    canvas.renderAll();
                });
            } else {
                // Empty canvas fallback
                const text = new fabric.IText('Empty Certificate Template', {
                    left: w/2, top: h/2, fontFamily: 'Arial', fontSize: 24, fill: '#cccccc', originX: 'center', originY: 'center'
                });
                canvas.add(text);
                canvas.renderAll();
            }
        });
    </script>
</body>
</html>
