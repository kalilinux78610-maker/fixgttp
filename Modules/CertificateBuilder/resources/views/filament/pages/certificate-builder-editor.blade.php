<x-filament-panels::page>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Lato:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@400;500;600;700&family=Open+Sans:ital,wght@0,400;0,600;0,700;1,400&family=Outfit:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Poppins:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Roboto:ital,wght@0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">

<style>
    :root {
        --designer-bg: #f3f4f6;
        --toolbar-bg: #ffffff;
        --border-color: #e5e7eb;
        --primary: #4f46e5;
        --primary-hover: #4338ca;
        --text-main: #1f2937;
        --text-muted: #6b7280;
    }

    .designer-layout {
        display: flex;
        flex-direction: column;
        height: 85vh; /* Take up most of the viewport */
        background: var(--designer-bg);
        border: 1px solid var(--border-color);
        border-radius: 0.5rem;
        overflow: hidden;
        font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    /* Top Bar */
    .designer-top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--toolbar-bg);
        border-bottom: 1px solid var(--border-color);
        padding: 0.75rem 1.5rem;
        z-index: 10;
    }
    .designer-top-bar h2 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-main);
        margin: 0;
    }
    .designer-actions {
        display: flex;
        gap: 0.75rem;
    }

    /* Toolbar */
    .designer-toolbar {
        display: flex;
        align-items: center;
        background: var(--toolbar-bg);
        border-bottom: 1px solid var(--border-color);
        padding: 0.5rem 1.5rem;
        gap: 1rem;
        flex-wrap: wrap;
        z-index: 9;
    }
    .designer-toolbar-group {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .designer-toolbar-divider {
        width: 1px;
        height: 24px;
        background: var(--border-color);
    }
    
    /* Buttons */
    .d-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        font-weight: 500;
        border-radius: 0.375rem;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid transparent;
        white-space: nowrap;
    }
    .d-btn-primary {
        background: var(--primary);
        color: white;
    }
    .d-btn-primary:hover:not(:disabled) { background: var(--primary-hover); }
    .d-btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }
    .d-btn-secondary {
        background: white;
        color: var(--text-main);
        border-color: var(--border-color);
    }
    .d-btn-secondary:hover { background: #f9fafb; }
    .d-btn-icon {
        padding: 0.375rem;
        background: transparent;
        border: 1px solid transparent;
        color: var(--text-main);
        border-radius: 0.25rem;
    }
    .d-btn-icon:hover { background: #f3f4f6; border-color: var(--border-color); }
    .d-btn-icon.active { background: #e5e7eb; border-color: #d1d5db; }

    /* Inputs */
    .d-input, .d-select {
        border: 1px solid var(--border-color);
        border-radius: 0.375rem;
        padding: 0.375rem 0.5rem;
        font-size: 0.875rem;
        outline: none;
    }
    .d-input:focus, .d-select:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 1px var(--primary);
    }
    .d-color-picker {
        width: 32px;
        height: 32px;
        padding: 0;
        border: 1px solid var(--border-color);
        border-radius: 0.25rem;
        cursor: pointer;
    }

    /* Canvas Area */
    .designer-canvas-area {
        flex: 1;
        position: relative;
        overflow: auto;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #e5e7eb;
        padding: 2rem;
    }
    .designer-canvas-wrapper {
        position: relative;
        transition: transform 0.2s ease;
        transform-origin: center center;
    }
    .designer-canvas {
        width: 930px;
        height: 600px;
        background-color: #fff;
        background-image: url('{{ $template->background ? asset("storage/".$template->background) : asset("storage/uploads/website-images/certificate.png") }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        position: relative;
        overflow: hidden;
    }

    /* Elements on Canvas */
    .cb-element {
        position: absolute;
        cursor: move;
        line-height: 1.3;
        user-select: none;
        border: 2px dashed transparent;
        box-sizing: border-box;
    }
    .cb-element:hover:not(.locked) {
        border-color: rgba(79, 70, 229, 0.4);
    }
    .cb-element.selected {
        border-color: var(--primary);
        box-shadow: 0 0 0 1px var(--primary);
    }
    .cb-element.locked {
        cursor: not-allowed;
    }
    .cb-element img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        pointer-events: none;
    }
    /* jQuery UI Resizable Handles */
    .cb-element.selected .ui-resizable-handle { display: block !important; }
    .cb-element .ui-resizable-handle { display: none !important; }

    /* Zoom Controls */
    .designer-zoom-controls {
        position: absolute;
        bottom: 1.5rem;
        right: 1.5rem;
        background: white;
        padding: 0.5rem;
        border-radius: 0.5rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        z-index: 20;
    }
    .designer-zoom-controls span {
        font-size: 0.875rem;
        font-weight: 500;
        min-width: 3rem;
        text-align: center;
    }

    /* Bottom Settings */
    .designer-bottom-settings {
        background: var(--toolbar-bg);
        border-top: 1px solid var(--border-color);
        padding: 1rem 1.5rem;
        display: flex;
        gap: 2rem;
        z-index: 10;
        overflow-y: auto;
        max-height: 250px;
    }
    .settings-col {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .settings-col h4 {
        margin: 0;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    .form-group label {
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--text-main);
    }

    /* Placeholders Tags */
    .cb-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.375rem;
    }
    .cb-tag {
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        color: #374151;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-family: monospace;
        cursor: pointer;
        transition: background 0.15s;
    }
    .cb-tag:hover { background: #e5e7eb; }

    /* Guides */
    .snap-guide {
        position: absolute;
        background: #ef4444;
        display: none;
        z-index: 9999;
    }
    .snap-guide-v { width: 1px; height: 100%; top: 0; }
    .snap-guide-h { height: 1px; width: 100%; left: 0; }

</style>

<div class="designer-layout">
    
    <!-- Top Bar -->
    <div class="designer-top-bar">
        <div class="designer-actions">
            <a href="{{ \Modules\CertificateBuilder\App\Filament\Pages\CertificateBuilderIndex::getUrl() }}" class="d-btn d-btn-secondary">← Back</a>
        </div>
        <h2>Certificate Designer</h2>
        <div class="designer-actions">
            @if($template->exists)
                <a href="{{ route('admin.certificate-builder.preview', $template->id) }}" target="_blank" class="d-btn d-btn-secondary">👁 Preview</a>
            @endif
            <button id="save-layout-btn" class="d-btn d-btn-primary">💾 Save Layout</button>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="designer-toolbar">
        <div class="designer-toolbar-group">
            <button class="d-btn d-btn-secondary" id="add-text-btn">+ Add Text</button>
            <input type="file" id="upload-img-input" accept="image/*" style="display:none;">
            <button class="d-btn d-btn-secondary" onclick="document.getElementById('upload-img-input').click()">+ Add Image</button>
            <input type="file" id="upload-bg-input" accept="image/*" style="display:none;">
            <button class="d-btn d-btn-secondary" onclick="document.getElementById('upload-bg-input').click()">📷 Upload New Background</button>
        </div>
        
        <div class="designer-toolbar-divider"></div>

        <div class="designer-toolbar-group">
            <button class="d-btn-icon" id="undo-btn" title="Undo (Ctrl+Z)">↩</button>
            <button class="d-btn-icon" id="redo-btn" title="Redo (Ctrl+Y)">↪</button>
        </div>

        <div class="designer-toolbar-divider"></div>

        <!-- Dynamic Inspector (Hidden until element selected) -->
        <div class="designer-toolbar-group" id="inspector-toolbar" style="visibility: hidden;">
            
            <div id="text-controls" style="display:flex; gap:0.5rem; align-items:center;">
                <select id="prop-font" class="d-select" style="width: 160px;">
                    <option value="Arial, sans-serif">Arial</option>
                    <option value="'Baskerville', serif">Baskerville</option>
                    <option value="'Book Antiqua', serif">Book Antiqua</option>
                    <option value="'Calibri', sans-serif">Calibri</option>
                    <option value="'Cambria', serif">Cambria</option>
                    <option value="'Cinzel', serif">Cinzel</option>
                    <option value="'Garamond', serif">Garamond</option>
                    <option value="'Georgia', serif">Georgia</option>
                    <option value="'Helvetica', sans-serif">Helvetica</option>
                    <option value="'Lato', sans-serif">Lato</option>
                    <option value="'Montserrat', sans-serif">Montserrat</option>
                    <option value="'Open Sans', sans-serif">Open Sans</option>
                    <option value="'Outfit', sans-serif">Outfit</option>
                    <option value="'Palatino', serif">Palatino</option>
                    <option value="'Playfair Display', serif">Playfair Display</option>
                    <option value="'Poppins', sans-serif">Poppins</option>
                    <option value="'Roboto', sans-serif">Roboto</option>
                    <option value="'Tahoma', sans-serif">Tahoma</option>
                    <option value="'Times New Roman', serif">Times New Roman</option>
                    <option value="'Trebuchet MS', sans-serif">Trebuchet MS</option>
                    <option value="'Verdana', sans-serif">Verdana</option>
                </select>
                <input type="number" id="prop-size" class="d-input" style="width: 60px;" title="Font Size">
                <input type="color" id="prop-color" class="d-color-picker" title="Text Color">
                
                <button class="d-btn-icon" id="prop-bold" title="Bold"><b>B</b></button>
                <button class="d-btn-icon" id="prop-italic" title="Italic"><i>I</i></button>
                <button class="d-btn-icon" id="prop-underline" title="Underline"><u>U</u></button>
                
                <div class="designer-toolbar-divider"></div>
                
                <button class="d-btn-icon align-btn" data-align="left" title="Align Left">⇤</button>
                <button class="d-btn-icon align-btn" data-align="center" title="Align Center">⇹</button>
                <button class="d-btn-icon align-btn" data-align="right" title="Align Right">⇥</button>
            </div>

            <div class="designer-toolbar-divider"></div>

            <div style="display:flex; gap:0.5rem; align-items:center;">
                <!-- Alignment on Canvas -->
                <button class="d-btn-icon" id="btn-center-h" title="Center Horizontally on Canvas">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg>
                </button>
                <button class="d-btn-icon" id="btn-center-v" title="Center Vertically on Canvas">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 8.25L18.75 12l-3.75 3.75m-6-7.5L5.25 12l3.75 3.75" /></svg>
                </button>
                
                <div class="designer-toolbar-divider"></div>
                <!-- Layering -->
                <button class="d-btn-icon" id="btn-bring-forward" title="Bring Forward">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19.5v-15m0 0l-6.75 6.75M12 4.5l6.75 6.75" /></svg>
                </button>
                <button class="d-btn-icon" id="btn-send-backward" title="Send Backward">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m0 0l6.75-6.75M12 19.5l-6.75-6.75" /></svg>
                </button>
                
                <!-- Rotation -->
                <input type="number" id="prop-rotate" class="d-input" style="width: 70px;" placeholder="0°" title="Rotation (Degrees)">
                
                <div class="designer-toolbar-divider"></div>
                
                <!-- Actions -->
                <button class="d-btn-icon" id="btn-duplicate" title="Duplicate">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 01-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 011.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 00-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 01-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 00-3.375-3.375h-1.5a1.125 1.125 0 01-1.125-1.125v-1.5a3.375 3.375 0 00-3.375-3.375H9.75" /></svg>
                </button>
                <button class="d-btn-icon" id="btn-lock" title="Lock/Unlock">
                    <svg class="w-5 h-5 svg-unlocked" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5V6.75a4.5 4.5 0 119 0v3.75M3.75 21.75h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H3.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
                    <svg class="w-5 h-5 svg-locked" style="display:none;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
                </button>
                <button class="d-btn-icon text-red-500" id="btn-delete" title="Delete" style="color: #ef4444;">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                </button>
            </div>
            
        </div>
    </div>

    <!-- Canvas Area -->
    <div class="designer-canvas-area" id="canvas-area">
        
        <div class="designer-canvas-wrapper" id="canvas-wrapper">
            <div class="designer-canvas" id="certificate-canvas">
                <!-- Snap guides -->
                <div class="snap-guide snap-guide-v" id="guide-v" style="left: 465px;"></div>
                <div class="snap-guide snap-guide-h" id="guide-h" style="top: 300px;"></div>
                <!-- Elements injected here -->
            </div>
        </div>

        <div class="designer-zoom-controls">
            <button class="d-btn-icon" id="zoom-out-btn" title="Zoom Out">➖</button>
            <span id="zoom-level">100%</span>
            <button class="d-btn-icon" id="zoom-in-btn" title="Zoom In">➕</button>
            <button class="d-btn d-btn-secondary" id="fit-screen-btn" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">Fit</button>
        </div>
    </div>

    <!-- Bottom Settings -->
    <div class="designer-bottom-settings">
        <div class="settings-col">
            <h4>Certificate Settings</h4>
            <div class="form-group">
                <label>Template Title</label>
                <input type="text" id="template-title" class="d-input" value="{{ $template->title ?? 'New Certificate Template' }}">
            </div>
            <div class="form-group" style="margin-top: 0.5rem;" id="text-edit-container">
                <label>Edit Selected Text</label>
                <textarea id="prop-text" class="d-input" rows="3" placeholder="Select a text element to edit..." disabled style="resize: vertical;"></textarea>
            </div>
        </div>

        <div class="settings-col">
            <h4>Assign Courses</h4>
            <div class="form-group">
                <select id="template-courses" class="d-select" multiple style="width: 100%;">
                    @php $selectedCourseIds = $template->courses->pluck('id')->toArray(); @endphp
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ in_array($course->id, $selectedCourseIds) ? 'selected' : '' }}>{{ $course->title }}</option>
                    @endforeach
                </select>
                <span style="font-size:0.65rem; color:var(--text-muted); margin-top: 0.25rem;">Search and select multiple courses easily.</span>
            </div>
        </div>

        <div class="settings-col" style="flex: 2;">
            <h4>Placeholders</h4>
            <p style="font-size:0.75rem; color:var(--text-muted); margin:0 0 0.5rem 0;">Click to copy to clipboard, then paste into any text element.</p>
            <div class="cb-tags">
                <span class="cb-tag" onclick="copyTag(this)">[student_name]</span>
                <span class="cb-tag" onclick="copyTag(this)">[student_email]</span>
                <span class="cb-tag" onclick="copyTag(this)">[course]</span>
                <span class="cb-tag" onclick="copyTag(this)">[certificate_number]</span>
                <span class="cb-tag" onclick="copyTag(this)">[date]</span>
                <span class="cb-tag" onclick="copyTag(this)">[instructor_name]</span>
                <span class="cb-tag" onclick="copyTag(this)">[platform_name]</span>
                <span class="cb-tag" onclick="copyTag(this)">[course_duration]</span>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    'use strict';

    // Initialize Select2
    $('#template-courses').select2({
        placeholder: "Select courses...",
        allowClear: true
    });
    $('#prop-font').select2({
        width: '160px'
    });

    let isUpdatingInspector = false;

    // Global State
    const CANVAS_WIDTH = 930;
    const CANVAS_HEIGHT = 600;
    let activeElement = null;
    let elementsData = [];
    let templateId = "{{ $template->id ?? '' }}";
    
    // History (Undo/Redo)
    let history = [];
    let historyIndex = -1;

    // Zoom State
    let zoomLevel = 1.0;

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    });

    // ===== INIT DATA =====
    const existingItems = @json($template->items ?? []);

    if (existingItems.length > 0) {
        existingItems.forEach(item => {
            elementsData.push(mapDbToState(item));
        });
    } else if ({{ $isNewDraft ? 'true' : 'false' }}) {
        elementsData = [
            { element_id: generateId(), element_type: 'text', text_content: 'CERTIFICATE OF COMPLETION', font_size: 40, font_weight: 'bold', font_family: "'Playfair Display', serif", text_align: 'center', color: '#1a1a1a', x_position: 115, y_position: 100, width: 700, z_index: 1 },
            { element_id: generateId(), element_type: 'text', text_content: '[student_name]', font_size: 48, font_weight: 'bold', font_family: "'Playfair Display', serif", color: '#1a73e8', text_align: 'center', x_position: 115, y_position: 250, width: 700, z_index: 2 },
            { element_id: generateId(), element_type: 'text', text_content: 'has successfully completed the course\n[course]', font_size: 18, text_align: 'center', color: '#444444', font_family: "'Outfit', sans-serif", x_position: 115, y_position: 350, width: 700, z_index: 3 },
            { element_id: generateId(), element_type: 'text', text_content: 'Date: [date]', font_size: 14, color: '#666666', font_family: "'Outfit', sans-serif", x_position: 150, y_position: 480, width: null, z_index: 4 },
            { element_id: generateId(), element_type: 'text', text_content: 'Instructor Signature', font_size: 14, color: '#666666', font_family: "'Outfit', sans-serif", x_position: 650, y_position: 520, width: null, z_index: 5 }
        ];
    }
    
    // Normalize data
    function mapDbToState(item) {
        return {
            element_id: item.element_id,
            element_type: item.element_type,
            text_content: item.text_content,
            image_path: item.image_path,
            font_family: item.font_family || "'Outfit', sans-serif",
            font_size: parseInt(item.font_size) || 16,
            font_style: item.font_style || 'normal',
            font_weight: item.font_weight || 'normal',
            text_decoration: item.text_decoration || 'none',
            color: item.color || '#000000',
            text_align: item.text_align || 'left',
            x_position: parseInt(item.x_position) || 0,
            y_position: parseInt(item.y_position) || 0,
            width: parseInt(item.width) || null,
            height: parseInt(item.height) || null,
            rotation: parseInt(item.rotation) || 0,
            z_index: parseInt(item.z_index) || 0,
            is_locked: item.is_locked ? true : false
        };
    }

    // Save initial state to history
    saveHistory();
    renderCanvas();

    // ===== RENDER FUNCTION =====
    function renderCanvas() {
        const $canvas = $('#certificate-canvas');
        $canvas.find('.cb-element').remove(); // Clear only elements, keep guides

        elementsData.sort((a,b) => a.z_index - b.z_index).forEach(el => {
            const $dom = $('<div></div>')
                .attr('id', el.element_id)
                .addClass('cb-element')
                .css({
                    left: el.x_position + 'px',
                    top: el.y_position + 'px',
                    width: el.width ? el.width + 'px' : 'auto',
                    height: el.height ? el.height + 'px' : 'auto',
                    transform: `rotate(${el.rotation || 0}deg)`,
                    zIndex: el.z_index || 0
                });

            if (el.is_locked) {
                $dom.addClass('locked');
            }

            if (el.element_type === 'text') {
                $dom.html((el.text_content || '').replace(/\n/g, '<br>'))
                    .css({
                        fontFamily: el.font_family,
                        fontSize: (el.font_size || 16) + 'px',
                        fontStyle: el.font_style || 'normal',
                        fontWeight: el.font_weight || 'normal',
                        textDecoration: el.text_decoration || 'none',
                        color: el.color || '#000000',
                        textAlign: el.text_align || 'left',
                        whiteSpace: el.width ? 'normal' : 'nowrap'
                    });
            } else if (el.element_type === 'image') {
                $dom.append($('<img>').attr('src', '/storage/' + el.image_path));
            }

            // Interactions
            if (!el.is_locked) {
                $dom.draggable({
                    containment: '#certificate-canvas',
                    drag: function(event, ui) {
                        checkSnapGuides(ui.position, el.width || $dom.outerWidth(), el.height || $dom.outerHeight());
                    },
                    stop: function(event, ui) {
                        $('#guide-v, #guide-h').hide();
                        el.x_position = Math.round(ui.position.left);
                        el.y_position = Math.round(ui.position.top);
                        updateInspector();
                        saveHistory();
                    }
                });

                $dom.resizable({
                    handles: 'ne, se, sw, nw, e, w',
                    containment: '#certificate-canvas',
                    stop: function(event, ui) {
                        el.width = Math.round(ui.size.width);
                        el.height = Math.round(ui.size.height);
                        updateInspector();
                        saveHistory();
                    }
                });
            }

            $dom.on('mousedown', function(e) {
                e.stopPropagation();
                selectElement(el.element_id);
            });

            $canvas.append($dom);
        });

        if (activeElement) {
            $('#' + activeElement).addClass('selected');
        }
    }

    // ===== SNAP GUIDES =====
    function checkSnapGuides(pos, width, height) {
        const centerX = CANVAS_WIDTH / 2;
        const centerY = CANVAS_HEIGHT / 2;
        const elCenterX = pos.left + (width / 2);
        const elCenterY = pos.top + (height / 2);

        // Snap tolerance: 5px
        if (Math.abs(elCenterX - centerX) < 5) {
            pos.left = centerX - (width / 2);
            $('#guide-v').show();
        } else {
            $('#guide-v').hide();
        }

        if (Math.abs(elCenterY - centerY) < 5) {
            pos.top = centerY - (height / 2);
            $('#guide-h').show();
        } else {
            $('#guide-h').hide();
        }
    }

    // ===== SELECTION & INSPECTOR =====
    function selectElement(id) {
        $('.cb-element').removeClass('selected');
        $('#' + id).addClass('selected');
        activeElement = id;
        updateInspector();
    }

    function deselectElement() {
        $('.cb-element').removeClass('selected');
        activeElement = null;
        $('#inspector-toolbar').css('visibility', 'hidden');
        $('#prop-text').val('').prop('disabled', true);
    }

    $('#certificate-canvas').on('mousedown', function(e) {
        if (e.target === this) deselectElement();
    });

    function getActive() {
        return elementsData.find(e => e.element_id === activeElement);
    }

    function updateInspector() {
        const el = getActive();
        if (!el) {
            $('#inspector-toolbar').css('visibility', 'hidden');
            $('#prop-text').val('').prop('disabled', true);
            return;
        }

        $('#inspector-toolbar').css('visibility', 'visible');
        
        isUpdatingInspector = true;
        // Show/Hide text controls
        if (el.element_type === 'text') {
            $('#text-controls').show();
            $('#prop-text').val(el.text_content).prop('disabled', el.is_locked);
            $('#prop-font').val(el.font_family).trigger('change');
            $('#prop-size').val(el.font_size);
            $('#prop-color').val(el.color);
            
            $('#prop-bold').toggleClass('active', el.font_weight === 'bold');
            $('#prop-italic').toggleClass('active', el.font_style === 'italic');
            $('#prop-underline').toggleClass('active', el.text_decoration === 'underline');
            
            $('.align-btn').removeClass('active');
            $(`.align-btn[data-align="${el.text_align}"]`).addClass('active');
        } else {
            $('#text-controls').hide();
            $('#prop-text').val('').prop('disabled', true);
        }

        $('#prop-rotate').val(el.rotation || 0);
        isUpdatingInspector = false;
        
        // Lock state
        $('#btn-lock').toggleClass('active', el.is_locked);
        if (el.is_locked) {
            $('#btn-lock .svg-locked').show();
            $('#btn-lock .svg-unlocked').hide();
        } else {
            $('#btn-lock .svg-locked').hide();
            $('#btn-lock .svg-unlocked').show();
        }

        // Disable toolbar inputs if locked
        $('#inspector-toolbar input, #inspector-toolbar select, #inspector-toolbar button').not('#btn-lock').prop('disabled', el.is_locked);
    }

    // ===== INSPECTOR EVENTS =====
    $('#prop-text').on('input', function() {
        const el = getActive(); if (!el || el.is_locked) return;
        el.text_content = $(this).val();
        $('#' + activeElement).html(el.text_content.replace(/\n/g, '<br>'));
    });
    $('#prop-text').on('change', saveHistory);

    $('#prop-font').change(function() {
        if (isUpdatingInspector) return;
        const el = getActive(); if (!el || el.is_locked) return;
        el.font_family = $(this).val();
        $('#' + activeElement).css('font-family', el.font_family);
        saveHistory();
    });

    $('#prop-size').change(function() {
        const el = getActive(); if (!el || el.is_locked) return;
        el.font_size = parseInt($(this).val());
        $('#' + activeElement).css('font-size', el.font_size + 'px');
        saveHistory();
    });

    $('#prop-color').change(function() {
        const el = getActive(); if (!el || el.is_locked) return;
        el.color = $(this).val();
        $('#' + activeElement).css('color', el.color);
        saveHistory();
    });

    $('#prop-bold').click(function() {
        const el = getActive(); if (!el || el.is_locked) return;
        el.font_weight = el.font_weight === 'bold' ? 'normal' : 'bold';
        $(this).toggleClass('active');
        $('#' + activeElement).css('font-weight', el.font_weight);
        saveHistory();
    });

    $('#prop-italic').click(function() {
        const el = getActive(); if (!el || el.is_locked) return;
        el.font_style = el.font_style === 'italic' ? 'normal' : 'italic';
        $(this).toggleClass('active');
        $('#' + activeElement).css('font-style', el.font_style);
        saveHistory();
    });

    $('#prop-underline').click(function() {
        const el = getActive(); if (!el || el.is_locked) return;
        el.text_decoration = el.text_decoration === 'underline' ? 'none' : 'underline';
        $(this).toggleClass('active');
        $('#' + activeElement).css('text-decoration', el.text_decoration);
        saveHistory();
    });

    $('.align-btn').click(function() {
        const el = getActive(); if (!el || el.is_locked) return;
        el.text_align = $(this).data('align');
        $('.align-btn').removeClass('active');
        $(this).addClass('active');
        $('#' + activeElement).css('text-align', el.text_align);
        saveHistory();
    });

    $('#prop-rotate').change(function() {
        const el = getActive(); if (!el || el.is_locked) return;
        el.rotation = parseInt($(this).val()) || 0;
        $('#' + activeElement).css('transform', `rotate(${el.rotation}deg)`);
        saveHistory();
    });

    // Centering
    $('#btn-center-h').click(function() {
        const el = getActive(); if (!el || el.is_locked) return;
        const width = el.width || $('#' + activeElement).outerWidth();
        el.x_position = Math.round(CANVAS_WIDTH / 2 - width / 2);
        $('#' + activeElement).css('left', el.x_position + 'px');
        saveHistory();
    });
    $('#btn-center-v').click(function() {
        const el = getActive(); if (!el || el.is_locked) return;
        const height = el.height || $('#' + activeElement).outerHeight();
        el.y_position = Math.round(CANVAS_HEIGHT / 2 - height / 2);
        $('#' + activeElement).css('top', el.y_position + 'px');
        saveHistory();
    });

    // Layering
    $('#btn-bring-forward').click(function() {
        const el = getActive(); if (!el || el.is_locked) return;
        el.z_index += 1;
        renderCanvas();
        saveHistory();
    });
    $('#btn-send-backward').click(function() {
        const el = getActive(); if (!el || el.is_locked) return;
        el.z_index = Math.max(0, el.z_index - 1);
        renderCanvas();
        saveHistory();
    });

    // Lock
    $('#btn-lock').click(function() {
        const el = getActive(); if (!el) return;
        el.is_locked = !el.is_locked;
        renderCanvas();
        updateInspector();
        saveHistory();
    });

    // Duplicate
    $('#btn-duplicate').click(function() {
        const el = getActive(); if (!el || el.is_locked) return;
        const newEl = JSON.parse(JSON.stringify(el));
        newEl.element_id = generateId();
        newEl.x_position += 20;
        newEl.y_position += 20;
        elementsData.push(newEl);
        renderCanvas();
        selectElement(newEl.element_id);
        saveHistory();
    });

    // Delete
    $('#btn-delete').click(deleteActive);
    
    function deleteActive() {
        const el = getActive(); if (!el || el.is_locked) return;
        elementsData = elementsData.filter(e => e.element_id !== activeElement);
        deselectElement();
        renderCanvas();
        saveHistory();
    }

    // Keyboard Shortcuts
    $(document).keydown(function(e) {
        if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
        if (e.key === 'Delete' || e.key === 'Backspace') {
            e.preventDefault();
            deleteActive();
        }
        // Ctrl+Z / Ctrl+Y
        if (e.ctrlKey || e.metaKey) {
            if (e.key === 'z') { e.preventDefault(); undo(); }
            if (e.key === 'y') { e.preventDefault(); redo(); }
        }
    });

    // Context Menu
    const $ctxMenu = $('<div id="ctx-menu" style="display:none;position:absolute;background:white;border:1px solid #ccc;box-shadow:2px 2px 5px rgba(0,0,0,0.2);z-index:10000;padding:5px;border-radius:4px;font-size:14px;min-width:150px;">' +
        '<div class="ctx-item" id="ctx-bring-forward" style="padding:8px 12px;cursor:pointer;">Bring Forward</div>' +
        '<div class="ctx-item" id="ctx-send-backward" style="padding:8px 12px;cursor:pointer;">Send Backward</div>' +
        '<div style="height:1px;background:#e5e7eb;margin:4px 0;"></div>' +
        '<div class="ctx-item" id="ctx-duplicate" style="padding:8px 12px;cursor:pointer;">Duplicate</div>' +
        '<div class="ctx-item" id="ctx-delete" style="padding:8px 12px;cursor:pointer;color:#ef4444;">Delete</div>' +
        '</div>').appendTo('body');
    
    $ctxMenu.on('mouseenter', '.ctx-item', function() { $(this).css('background', '#f3f4f6'); });
    $ctxMenu.on('mouseleave', '.ctx-item', function() { $(this).css('background', 'white'); });

    $('#certificate-canvas').on('contextmenu', '.cb-element', function(e) {
        e.preventDefault();
        e.stopPropagation();
        selectElement(this.id);
        $ctxMenu.css({ top: e.pageY + 'px', left: e.pageX + 'px' }).show();
    });

    $(document).click(function() {
        $ctxMenu.hide();
    });

    $('#ctx-delete').click(function() { deleteActive(); $ctxMenu.hide(); });
    $('#ctx-duplicate').click(function() { $('#btn-duplicate').click(); $ctxMenu.hide(); });
    $('#ctx-bring-forward').click(function() { $('#btn-bring-forward').click(); $ctxMenu.hide(); });
    $('#ctx-send-backward').click(function() { $('#btn-send-backward').click(); $ctxMenu.hide(); });

    // ===== ADD ELEMENTS =====
    function generateId() { return 'el_' + Math.random().toString(36).substr(2, 9); }

    $('#add-text-btn').click(function() {
        const newEl = {
            element_id: generateId(),
            element_type: 'text',
            text_content: 'New Text',
            font_family: "'Outfit', sans-serif",
            font_size: 24,
            font_style: 'normal',
            font_weight: 'normal',
            text_decoration: 'none',
            color: '#000000',
            text_align: 'center',
            x_position: Math.round(CANVAS_WIDTH/2 - 100),
            y_position: Math.round(CANVAS_HEIGHT/2 - 20),
            width: null,
            height: null,
            rotation: 0,
            z_index: elementsData.length + 1,
            is_locked: false
        };
        elementsData.push(newEl);
        renderCanvas();
        selectElement(newEl.element_id);
        saveHistory();
    });

    $('#upload-img-input').change(function() {
        const file = this.files[0];
        if (!file) return;
        const formData = new FormData();
        formData.append('image', file);

        $.ajax({
            url: "{{ route('admin.certificate-builder.upload-image') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.status === 'success') {
                    const newEl = {
                        element_id: generateId(),
                        element_type: 'image',
                        image_path: res.path,
                        x_position: Math.round(CANVAS_WIDTH/2 - 75),
                        y_position: Math.round(CANVAS_HEIGHT/2 - 75),
                        width: 150,
                        height: null,
                        rotation: 0,
                        z_index: elementsData.length + 1,
                        is_locked: false
                    };
                    elementsData.push(newEl);
                    renderCanvas();
                    selectElement(newEl.element_id);
                    saveHistory();
                }
            }
        });
        $(this).val('');
    });

    // ===== UPLOAD BACKGROUND =====
    $('#upload-bg-input').change(function() {
        const file = this.files[0];
        if (!file) return;
        const formData = new FormData();
        formData.append('background', file);
        const url = "{{ route('admin.certificate-builder.upload-background', ['template' => 'TEMP_ID']) }}".replace('TEMP_ID', templateId);
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.status === 'success') {
                    $('#certificate-canvas').css('background-image', 'url(/storage/' + res.path + ')');
                    alert('Background updated successfully!');
                }
            }
        });
        $(this).val('');
    });

    // ===== HISTORY (UNDO/REDO) =====
    function saveHistory() {
        // Drop future history if we made a new change
        history = history.slice(0, historyIndex + 1);
        history.push(JSON.parse(JSON.stringify(elementsData)));
        historyIndex++;
        updateHistoryButtons();
    }
    function undo() {
        if (historyIndex > 0) {
            historyIndex--;
            elementsData = JSON.parse(JSON.stringify(history[historyIndex]));
            renderCanvas();
            updateHistoryButtons();
            deselectElement();
        }
    }
    function redo() {
        if (historyIndex < history.length - 1) {
            historyIndex++;
            elementsData = JSON.parse(JSON.stringify(history[historyIndex]));
            renderCanvas();
            updateHistoryButtons();
            deselectElement();
        }
    }
    function updateHistoryButtons() {
        $('#undo-btn').css('opacity', historyIndex > 0 ? '1' : '0.4').prop('disabled', historyIndex === 0);
        $('#redo-btn').css('opacity', historyIndex < history.length - 1 ? '1' : '0.4').prop('disabled', historyIndex === history.length - 1);
    }
    $('#undo-btn').click(undo);
    $('#redo-btn').click(redo);

    // ===== ZOOM CONTROLS =====
    function applyZoom() {
        $('#canvas-wrapper').css('transform', `scale(${zoomLevel})`);
        $('#zoom-level').text(Math.round(zoomLevel * 100) + '%');
    }
    $('#zoom-in-btn').click(function() { zoomLevel = Math.min(2.0, zoomLevel + 0.1); applyZoom(); });
    $('#zoom-out-btn').click(function() { zoomLevel = Math.max(0.3, zoomLevel - 0.1); applyZoom(); });
    $('#fit-screen-btn').click(function() {
        const areaWidth = $('#canvas-area').width() - 40; // padding
        const areaHeight = $('#canvas-area').height() - 40;
        const scaleX = areaWidth / CANVAS_WIDTH;
        const scaleY = areaHeight / CANVAS_HEIGHT;
        zoomLevel = Math.min(1.0, Math.min(scaleX, scaleY));
        applyZoom();
    });

    // Initial Fit
    setTimeout(() => $('#fit-screen-btn').click(), 100);
    $(window).resize(() => $('#fit-screen-btn').click());

    // ===== HELPERS =====
    window.copyTag = function(el) {
        navigator.clipboard.writeText(el.innerText);
        const orig = el.innerText;
        el.innerText = 'Copied!';
        setTimeout(() => { el.innerText = orig; }, 1000);
    };

    // ===== SAVE LAYOUT =====
    $('#save-layout-btn').click(function() {
        const title = $('#template-title').val();
        const courses = $('#template-courses').val() || [];

        if (!title) { alert('Template title is required'); return; }

        const payload = { title: title, courses: courses, elements: elementsData };
        let url = "{{ route('admin.certificate-builder.save-layout', ['template' => 'TEMP_ID']) }}";
        url = templateId ? url.replace('TEMP_ID', templateId) : url.replace('/TEMP_ID', '');

        const $btn = $(this);
        $btn.text('Saving...').prop('disabled', true).css('opacity', '0.7');

        $.ajax({
            url: url,
            type: 'POST',
            data: JSON.stringify(payload),
            contentType: 'application/json',
            success: function(res) {
                if (res.status === 'success') {
                    alert('Layout saved successfully!');
                    if (!templateId) {
                        window.location.href = "{{ \Modules\CertificateBuilder\App\Filament\Pages\CertificateBuilderEditor::getUrl(['template' => 'TEMP_ID']) }}".replace('TEMP_ID', res.template_id);
                    }
                }
            },
            error: function(err) {
                alert('Error saving layout. Check console.');
                console.error(err);
            },
            complete: function() {
                $btn.text('💾 Save Layout').prop('disabled', false).css('opacity', '1');
            }
        });
    });

});
</script>

</x-filament-panels::page>
