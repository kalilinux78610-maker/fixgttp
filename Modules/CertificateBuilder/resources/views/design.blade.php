<x-filament-panels::page>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Dancing+Script:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@simonwep/pickr/dist/themes/nano.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/@simonwep/pickr/dist/pickr.min.js"></script>
    
    <style>
        .cert-builder-container {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        .cert-builder-main {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f3f4f6;
            padding: 2rem 1rem;
            border-radius: 0.75rem;
            border: 1px solid rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        .dark .cert-builder-main {
            background: rgba(255, 255, 255, 0.03);
            border-color: rgba(255,255,255,0.1);
        }
        .cert-canvas-wrapper {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            background: white;
            transition: all 0.3s ease;
            margin: 0 auto;
        }
        .cert-panels-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            align-items: start;
        }
        @media (max-width: 1024px) {
            .cert-panels-grid {
                grid-template-columns: 1fr;
            }
        }
        .cert-btn {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            width: 100%;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            border-radius: 0.5rem;
            border: 1px solid rgba(0,0,0,0.1);
            background: #f9fafb;
            color: #374151;
            cursor: pointer;
            margin-bottom: 0.5rem;
            transition: background 0.2s;
        }
        .cert-btn:hover {
            background: #f3f4f6;
        }
        .dark .cert-btn {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255,255,255,0.1);
            color: #d1d5db;
        }
        .dark .cert-btn:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        .cert-input {
            width: 100%;
            padding: 0.5rem;
            border-radius: 0.5rem;
            border: 1px solid rgba(0,0,0,0.2);
            background: white;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            color: #000;
        }
        .dark .cert-input {
            background: rgba(0,0,0,0.2);
            border-color: rgba(255,255,255,0.1);
            color: white;
        }
        .cert-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: #374151;
        }
        .dark .cert-label {
            color: #d1d5db;
        }
    </style>

    <div x-data="certificateBuilder()" x-init="initBuilder()" @keydown.delete.window="handleKeyDown($event)" @keydown.backspace.window="handleKeyDown($event)">
        
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h2 style="font-size: 1.5rem; font-weight: bold; margin: 0;">
                    {{ __('Design Certificate:') }} {{ $certificate->title }}
                </h2>
                <p style="color: #6b7280; font-size: 0.875rem; margin-top: 0.25rem;">
                    {{ __('Drag and drop elements, customize text, and design your pixel-perfect template.') }}
                </p>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <x-filament::button @click="saveLayout" color="primary" icon="heroicon-m-check">
                    {{ __('Save Layout') }}
                </x-filament::button>
                <x-filament::button @click="exportPNG" color="gray" icon="heroicon-m-photo">
                    {{ __('Export PNG') }}
                </x-filament::button>
                <x-filament::button tag="a" href="{{ route('admin.certificate-builder.preview', $certificate->id) }}" target="_blank" color="info" icon="heroicon-m-eye">
                    {{ __('Preview') }}
                </x-filament::button>
            </div>
        </header>

        <div class="cert-builder-container">
            <!-- Main Canvas -->
            <div class="cert-builder-main" wire:ignore>
                <div class="cert-canvas-wrapper" :style="{ width: orientation === 'landscape' ? '930px' : '600px', height: orientation === 'landscape' ? '600px' : '930px' }">
                    <canvas id="certificate-canvas"></canvas>
                </div>
            </div>

            <!-- Panels Grid -->
            <div class="cert-panels-grid">
                <!-- Left Panel: Tools -->
                <div>
                    <x-filament::section>
                        <x-slot name="heading">{{ __('Add Elements') }}</x-slot>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                            <button type="button" class="cert-btn" @click="addText">
                                <i class="fas fa-font" style="margin-right: 0.5rem; width: 16px; text-align: center;"></i> Text
                            </button>
                            <button type="button" class="cert-btn" @click="triggerImageUpload">
                                <i class="fas fa-image" style="margin-right: 0.5rem; width: 16px; text-align: center;"></i> Image
                            </button>
                            <button type="button" class="cert-btn" @click="triggerBgUpload">
                                <i class="fas fa-image" style="margin-right: 0.5rem; width: 16px; text-align: center; color: #2563eb;"></i> Background
                            </button>
                            <button type="button" class="cert-btn" @click="clearBackground">
                                <i class="fas fa-trash" style="margin-right: 0.5rem; width: 16px; text-align: center; color: #dc2626;"></i> Clear BG
                            </button>
                            <button type="button" class="cert-btn" style="grid-column: span 2;" @click="addNameLine">
                                <i class="fas fa-grip-lines" style="margin-right: 0.5rem; width: 16px; text-align: center;"></i> Name Line Block
                            </button>
                            <button type="button" class="cert-btn" style="grid-column: span 2;" @click="addSignatureBlock">
                                <i class="fas fa-signature" style="margin-right: 0.5rem; width: 16px; text-align: center;"></i> Signature Block
                            </button>
                            
                            <input type="file" id="imageUploadInput" style="display: none;" accept="image/*" @change="handleImageUpload">
                            <input type="file" id="bgUploadInput" style="display: none;" accept="image/*" @change="handleBgUpload">
                        </div>

                        <h4 style="font-size: 0.875rem; font-weight: bold; margin: 1.5rem 0 0.5rem 0;">{{ __('Dynamic Tags') }}</h4>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                            <template x-for="tag in ['[student_name]', '[course]', '[date]', '[date_formal]', '[instructor_name]', '[certificate_number]']">
                                <button type="button" class="cert-btn" @click="addTag(tag)" style="font-family: monospace; font-size: 0.75rem; margin-bottom: 0;">
                                    <span x-text="tag" style="color: #2563eb;"></span>
                                </button>
                            </template>
                        </div>

                        <h4 style="font-size: 0.875rem; font-weight: bold; margin: 1.5rem 0 0.5rem 0;">{{ __('Canvas Settings') }}</h4>
                        <label class="cert-label">Orientation</label>
                        <select class="cert-input" style="margin-bottom: 0;" x-model="orientation" @change="updateOrientation">
                            <option value="landscape">Landscape (930x600)</option>
                            <option value="portrait">Portrait (600x930)</option>
                        </select>
                    </x-filament::section>
                </div>

                <!-- Right Panel: Properties -->
                <div>
                    <x-filament::section>
                        <x-slot name="heading">{{ __('Properties') }}</x-slot>
                        
                        <div x-show="!selectedType" style="text-align: center; padding: 2rem 0; color: #6b7280; font-size: 0.875rem;">
                            {{ __('Click an element on the canvas to edit its properties.') }}
                        </div>

                        <div x-show="selectedType" style="display: none;">
                            <!-- Actions -->

                            <label class="cert-label">Canvas Alignment</label>
                            <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem; border-bottom: 1px solid rgba(0,0,0,0.1); padding-bottom: 1rem;">
                                <button type="button" class="cert-btn" style="flex: 1; flex-direction: column; padding: 0.5rem; margin: 0;" @click="centerHorizontally" title="Center Horizontally">
                                    <i class="fas fa-arrows-alt-h"></i> <span style="font-size: 0.7rem; margin-top: 0.25rem;">Center X</span>
                                </button>
                                <button type="button" class="cert-btn" style="flex: 1; flex-direction: column; padding: 0.5rem; margin: 0;" @click="centerVertically" title="Center Vertically">
                                    <i class="fas fa-arrows-alt-v"></i> <span style="font-size: 0.7rem; margin-top: 0.25rem;">Center Y</span>
                                </button>
                            </div>

                            <div x-show="isText || isGroupWithText" style="display: none;">
                                <label class="cert-label">Text Content</label>
                                <textarea class="cert-input" rows="3" x-model="props.text" @input="updateProp('text', props.text)"></textarea>

                                <label class="cert-label">Font Family</label>
                                <select class="cert-input" x-model="props.fontFamily" @change="updateProp('fontFamily', props.fontFamily)">
                                    <option value="Arial">Arial</option>
                                    <option value="Times New Roman">Times New Roman</option>
                                    <option value="Courier New">Courier New</option>
                                    <option value="Georgia">Georgia</option>
                                    <option value="Outfit">Outfit</option>
                                    <option value="Playfair Display">Playfair Display</option>
                                    <option value="Dancing Script">Dancing Script</option>
                                </select>

                                <div style="display: flex; gap: 1rem;">
                                    <div style="flex: 1;">
                                        <label class="cert-label">Size (px)</label>
                                        <input type="number" class="cert-input" x-model="props.fontSize" @input="updateProp('fontSize', parseInt(props.fontSize))">
                                    </div>
                                    <div style="flex: 1;" x-init="
                                        const pickr = Pickr.create({
                                            el: $refs.colorPicker,
                                            theme: 'nano',
                                            default: props.fill || '#000000',
                                            swatches: ['#000000', '#ffffff', '#ef4444', '#3b82f6', '#10b981', '#f59e0b'],
                                            components: {
                                                preview: true,
                                                opacity: false,
                                                hue: true,
                                                interaction: {
                                                    hex: true,
                                                    input: true,
                                                    save: true
                                                }
                                            }
                                        });
                                        pickr.on('save', (color) => {
                                            const hex = color.toHEXA().toString();
                                            props.fill = hex;
                                            updateProp('fill', hex);
                                            pickr.hide();
                                        }).on('change', (color) => {
                                            const hex = color.toHEXA().toString();
                                            props.fill = hex;
                                            updateProp('fill', hex);
                                        });
                                        $watch('props.fill', (val) => {
                                            if(val && val !== pickr.getColor().toHEXA().toString()){
                                                pickr.setColor(val);
                                            }
                                        });
                                    ">
                                        <label class="cert-label">Color</label>
                                        <div style="margin-top: 0.25rem;">
                                            <div x-ref="colorPicker"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Text formatting -->
                                <div>
                                    <label class="cert-label">Text Alignment</label>
                                    <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem;">
                                        <button type="button" class="cert-btn" style="flex: 1; flex-direction: column; padding: 0.5rem; margin: 0;" :style="props.textAlign === 'left' ? 'color: #3b82f6; border-color: #3b82f6;' : ''" @click="updateProp('textAlign', 'left')">
                                            <i class="fas fa-align-left"></i> <span style="font-size: 0.7rem; margin-top: 0.25rem;">Left</span>
                                        </button>
                                        <button type="button" class="cert-btn" style="flex: 1; flex-direction: column; padding: 0.5rem; margin: 0;" :style="props.textAlign === 'center' ? 'color: #3b82f6; border-color: #3b82f6;' : ''" @click="updateProp('textAlign', 'center')">
                                            <i class="fas fa-align-center"></i> <span style="font-size: 0.7rem; margin-top: 0.25rem;">Center</span>
                                        </button>
                                        <button type="button" class="cert-btn" style="flex: 1; flex-direction: column; padding: 0.5rem; margin: 0;" :style="props.textAlign === 'right' ? 'color: #3b82f6; border-color: #3b82f6;' : ''" @click="updateProp('textAlign', 'right')">
                                            <i class="fas fa-align-right"></i> <span style="font-size: 0.7rem; margin-top: 0.25rem;">Right</span>
                                        </button>
                                    </div>
                                    
                                    <label class="cert-label">Text Style</label>
                                    <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem;">
                                        <button type="button" class="cert-btn" style="flex: 1; flex-direction: column; padding: 0.5rem; margin: 0;" :style="props.fontWeight === 'bold' ? 'color: #3b82f6; border-color: #3b82f6;' : ''" @click="toggleFontWeight">
                                            <i class="fas fa-bold"></i> <span style="font-size: 0.7rem; margin-top: 0.25rem;">Bold</span>
                                        </button>
                                        <button type="button" class="cert-btn" style="flex: 1; flex-direction: column; padding: 0.5rem; margin: 0;" :style="props.fontStyle === 'italic' ? 'color: #3b82f6; border-color: #3b82f6;' : ''" @click="toggleFontStyle">
                                            <i class="fas fa-italic"></i> <span style="font-size: 0.7rem; margin-top: 0.25rem;">Italic</span>
                                        </button>
                                        <button type="button" class="cert-btn" style="flex: 1; flex-direction: column; padding: 0.5rem; margin: 0;" :style="props.underline ? 'color: #3b82f6; border-color: #3b82f6;' : ''" @click="toggleUnderline">
                                            <i class="fas fa-underline"></i> <span style="font-size: 0.7rem; margin-top: 0.25rem;">Underline</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div style="display: flex; gap: 1rem;">
                                <div style="flex: 1;">
                                    <label class="cert-label">Width (px)</label>
                                    <input type="number" step="1" class="cert-input" x-model="props.width" @input="updateProp('width', parseInt(props.width))">
                                </div>
                                <div style="flex: 1;" x-show="!isText && !isGroupWithText">
                                    <label class="cert-label">Height (px)</label>
                                    <input type="number" step="1" class="cert-input" x-model="props.height" @input="updateProp('height', parseInt(props.height))">
                                </div>
                                <div style="flex: 1;" x-show="isText || isGroupWithText"></div>
                            </div>

                            <div style="margin-top: 1rem; border-top: 1px solid rgba(0,0,0,0.1); padding-top: 1rem;">
                                <x-filament::button color="danger" icon="heroicon-m-trash" @click="deleteSelected" style="width: 100%; justify-content: center;">
                                    {{ __('Delete Selected Element') }}
                                </x-filament::button>
                            </div>
                        </div>
                    </x-filament::section>
                </div>
            </div>
        </div>
    </div>

    <script>
    let fabricCanvasInstance = null;
    
    document.addEventListener('alpine:init', () => {
        Alpine.data('certificateBuilder', () => ({
            // fabricCanvasInstance is kept out of reactive state to prevent proxy issues
            get canvas() {
                return fabricCanvasInstance;
            },
            certificateId: {{ $certificate->id }},
            orientation: '{{ $certificate->orientation ?? "landscape" }}',
            selectedType: null,
            isText: false,
            isGroupWithText: false,
            groupTextObj: null,
            props: {
                text: '', fontFamily: 'Arial', fontSize: 20, fill: '#000000',
                fontWeight: 'normal', fontStyle: 'normal', underline: false, textAlign: 'left',
                scaleX: 1, scaleY: 1, width: 250, height: 250
            },

            initBuilder() {
                setTimeout(() => {
                    const w = this.orientation === 'landscape' ? 930 : 600;
                    const h = this.orientation === 'landscape' ? 600 : 930;
                    
                    // Hide top/bottom handles for Textboxes to prevent vertical squishing
                    if(fabric.Textbox) fabric.Textbox.prototype.setControlsVisibility({ mt: false, mb: false });
                    
                    // Hide all middle handles for legacy text types to prevent stretching (corners only)
                    if(fabric.IText) fabric.IText.prototype.setControlsVisibility({ mt: false, mb: false, ml: false, mr: false });
                    if(fabric.Text) fabric.Text.prototype.setControlsVisibility({ mt: false, mb: false, ml: false, mr: false });
                    
                    // Explicitly enable middle left/right for Textbox so users can resize width on canvas natively!
                    if(fabric.Textbox) {
                        // Restore corner handles for proportional scaling. Padding will prevent them from overlapping the side handles.
                        fabric.Textbox.prototype.setControlsVisibility({ 
                            mt: false, mb: false, 
                            tl: true, tr: true, bl: true, br: true, 
                            ml: true, mr: true 
                        });
                        
                        // Prevent overlapping handles on short single-line text
                        fabric.Textbox.prototype.set({
                            padding: 12,
                            transparentCorners: false,
                            cornerColor: '#3b82f6',
                            borderColor: '#3b82f6',
                            cornerSize: 10
                        });
                        
                        // Force proportional scaling ONLY on corners to prevent squishing, while keeping side handles unlocked for width resizing
                        if (fabric.Textbox.prototype.controls && fabric.controlsUtils && fabric.controlsUtils.scalingEqually) {
                            fabric.Textbox.prototype.controls.tr.actionHandler = fabric.controlsUtils.scalingEqually;
                            fabric.Textbox.prototype.controls.tl.actionHandler = fabric.controlsUtils.scalingEqually;
                            fabric.Textbox.prototype.controls.br.actionHandler = fabric.controlsUtils.scalingEqually;
                            fabric.Textbox.prototype.controls.bl.actionHandler = fabric.controlsUtils.scalingEqually;
                        }
                    }

                    fabricCanvasInstance = new fabric.Canvas('certificate-canvas', {
                        width: w,
                        height: h,
                        preserveObjectStacking: true,
                        backgroundColor: '#ffffff'
                    });

                    let savedJsonString = {!! json_encode($certificate->canvas_json ?: '') !!};
                    
                    if (savedJsonString && savedJsonString.trim() !== '') {
                        try {
                            // Automatically upgrade any legacy 'i-text' or 'text' elements from the database to 'textbox'
                            // This ensures older certificates can now use width-resizing and text wrapping natively!
                            savedJsonString = savedJsonString.replace(/"type":"i-text"/g, '"type":"textbox"');
                            savedJsonString = savedJsonString.replace(/"type":"text"/g, '"type":"textbox"');
                            
                            let savedJson = JSON.parse(savedJsonString);
                            this.canvas.loadFromJSON(savedJson, () => {
                                // Forcefully fix all existing elements loaded from the database to ensure they get the updated padding/scaling fixes!
                                this.canvas.getObjects().forEach(obj => {
                                    if (obj.type === 'textbox' || obj.type === 'i-text' || obj.type === 'text') {
                                        obj.set({
                                            padding: 12,
                                            cornerSize: 10,
                                            transparentCorners: false,
                                            cornerColor: '#3b82f6',
                                            borderColor: '#3b82f6'
                                        });
                                        obj.setControlsVisibility({ 
                                            mt: false, mb: false, 
                                            tl: true, tr: true, bl: true, br: true, 
                                            ml: true, mr: true 
                                        });
                                    }
                                });
                                this.canvas.renderAll();
                            });
                        } catch (e) {
                            console.error('Failed to parse JSON:', e);
                        }
                    }

                    this.canvas.on('selection:created', (e) => this.handleSelection(e.selected[0]));
                    this.canvas.on('selection:updated', (e) => this.handleSelection(e.selected[0]));
                    this.canvas.on('selection:cleared', () => this.handleDeselection());
                    this.canvas.on('object:scaling', (e) => this.handleSelection(e.target));
                    this.canvas.on('object:resizing', (e) => this.handleSelection(e.target));
                    this.canvas.on('object:moving', (e) => this.handleSelection(e.target));
                    this.canvas.on('object:modified', (e) => {
                        var obj = e.target;
                        if (obj && (obj.type === 'textbox' || obj.type === 'i-text' || obj.type === 'text')) {
                            if (obj.scaleX !== 1 || obj.scaleY !== 1) {
                                obj.set({
                                    width: obj.width * obj.scaleX,
                                    fontSize: Math.round(obj.fontSize * obj.scaleY),
                                    scaleX: 1,
                                    scaleY: 1
                                });
                                obj.setCoords();
                            }
                        }
                        this.handleSelection(obj);
                    });
                }, 100);
            },

            updateOrientation() {
                const w = this.orientation === 'landscape' ? 930 : 600;
                const h = this.orientation === 'landscape' ? 600 : 930;
                this.canvas.setWidth(w);
                this.canvas.setHeight(h);
                this.canvas.renderAll();
            },

            handleSelection(obj) {
                if (!obj) return;
                this.selectedType = obj.type;
                this.isText = obj.type === 'i-text' || obj.type === 'text' || obj.type === 'textbox';
                this.isGroupWithText = false;
                this.groupTextObj = null;
                
                this.props.scaleX = (obj.scaleX || 1).toFixed(2);
                this.props.scaleY = (obj.scaleY || 1).toFixed(2);
                this.props.width = Math.round(obj.width * (obj.scaleX || 1));
                this.props.height = Math.round(obj.height * (obj.scaleY || 1));
                
                if (this.isText) {
                    this.props.text = obj.text;
                    this.props.fontFamily = obj.fontFamily;
                    this.props.fontSize = obj.fontSize;
                    this.props.fill = obj.fill;
                    this.props.fontWeight = obj.fontWeight;
                    this.props.fontStyle = obj.fontStyle;
                    this.props.underline = obj.underline;
                    this.props.textAlign = obj.textAlign;
                } else if (obj.type === 'group') {
                    const textObj = obj.getObjects().find(o => o.type === 'i-text' || o.type === 'text');
                    if (textObj) {
                        this.isGroupWithText = true;
                        this.groupTextObj = textObj;
                        this.props.text = textObj.text;
                        this.props.fontFamily = textObj.fontFamily;
                        this.props.fontSize = textObj.fontSize;
                        this.props.fill = textObj.fill;
                        this.props.width = Math.round(textObj.width * (textObj.scaleX || 1));
                    }
                }
            },

            handleDeselection() {
                this.selectedType = null;
                this.isText = false;
                this.isGroupWithText = false;
                this.groupTextObj = null;
            },

            handleKeyDown(e) {
                // Ignore if user is typing inside an input field or textarea in the properties panel
                const activeEl = document.activeElement;
                if (activeEl && (activeEl.tagName === 'INPUT' || activeEl.tagName === 'TEXTAREA' || activeEl.tagName === 'SELECT')) {
                    return;
                }

                const obj = this.canvas.getActiveObject();
                // Ignore if the user is actively typing inside a Fabric.js text box on the canvas
                if (obj && obj.isEditing) {
                    return;
                }

                if (obj) {
                    e.preventDefault();
                    this.deleteSelected();
                }
            },

            updateProp(key, value) {
                const obj = this.canvas.getActiveObject();
                if (!obj) return;

                // Prevent NaN or empty values from corrupting Fabric geometry when inputs are cleared
                if ((typeof value === 'number' && isNaN(value)) || value === '') return;

                // When changing fontSize or width via the properties panel, bake any existing scale into it first
                if (obj.type === 'textbox' || obj.type === 'i-text' || obj.type === 'text') {
                    if (key === 'fontSize' || key === 'width') {
                        if (obj.scaleX !== 1 || obj.scaleY !== 1) {
                            obj.set({
                                width: obj.width * obj.scaleX,
                                fontSize: Math.round(obj.fontSize * obj.scaleY),
                                scaleX: 1,
                                scaleY: 1
                            });
                        }
                    }
                }

                if (this.isGroupWithText && ['text', 'fontFamily', 'fontSize', 'fill', 'width'].includes(key)) {
                    this.groupTextObj.set(key, value);
                    
                    if (key === 'fill') {
                        obj.getObjects().forEach(o => {
                            if (o.type === 'line') {
                                o.set('stroke', value);
                            }
                        });
                    }
                    
                    obj.addWithUpdate();
                    this.canvas.renderAll();
                } else if (!this.isText && !this.isGroupWithText && key === 'width') {
                    if (obj.width > 0) obj.set('scaleX', value / obj.width);
                    obj.setCoords();
                    this.canvas.renderAll();
                } else if (!this.isText && !this.isGroupWithText && key === 'height') {
                    if (obj.height > 0) obj.set('scaleY', value / obj.height);
                    obj.setCoords();
                    this.canvas.renderAll();
                } else {
                    obj.set(key, value);
                    obj.setCoords();
                    this.canvas.renderAll();
                }
                this.props[key] = value;
            },

            toggleFontWeight() {
                const w = this.props.fontWeight === 'bold' ? 'normal' : 'bold';
                this.updateProp('fontWeight', w);
            },
            toggleFontStyle() {
                const s = this.props.fontStyle === 'italic' ? 'normal' : 'italic';
                this.updateProp('fontStyle', s);
            },
            toggleUnderline() {
                const u = !this.props.underline;
                this.updateProp('underline', u);
            },

            bringForward() {
                const obj = this.canvas.getActiveObject();
                if (obj) { this.canvas.bringForward(obj); this.canvas.renderAll(); }
            },
            sendBackward() {
                const obj = this.canvas.getActiveObject();
                if (obj) { this.canvas.sendBackwards(obj); this.canvas.renderAll(); }
            },
            centerHorizontally() {
                const obj = this.canvas.getActiveObject();
                if (obj) { obj.centerH(); obj.setCoords(); this.canvas.renderAll(); }
            },
            centerVertically() {
                const obj = this.canvas.getActiveObject();
                if (obj) { obj.centerV(); obj.setCoords(); this.canvas.renderAll(); }
            },
            deleteSelected() {
                const obj = this.canvas.getActiveObject();
                if (obj) { this.canvas.remove(obj); this.handleDeselection(); }
            },

            addText() {
                const w = this.orientation === 'landscape' ? 930 : 600;
                const textWidth = Math.min(600, w - 100);
                const text = new fabric.Textbox('New Text', {
                    width: textWidth,
                    left: (w - textWidth) / 2, top: 100, fontFamily: 'Outfit', fontSize: 24, fill: '#000000', textAlign: 'center',
                    padding: 12
                });
                this.canvas.add(text);
                this.canvas.setActiveObject(text);
            },

            addTag(tag) {
                const w = this.orientation === 'landscape' ? 930 : 600;
                const textWidth = Math.min(600, w - 100);
                const text = new fabric.Textbox(tag, {
                    width: textWidth,
                    left: (w - textWidth) / 2, top: 100, fontFamily: 'Outfit', fontSize: 24, fill: '#1a73e8', fontWeight: 'bold', textAlign: 'center',
                    padding: 12
                });
                this.canvas.add(text);
                this.canvas.setActiveObject(text);
            },

            triggerImageUpload() {
                document.getElementById('imageUploadInput').click();
            },
            
            triggerBgUpload() {
                document.getElementById('bgUploadInput').click();
            },

            handleImageUpload(e) {
                const file = e.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (f) => {
                    fabric.Image.fromURL(f.target.result, (img) => {
                        img.scaleToWidth(200);
                        img.set({ left: 100, top: 100 });
                        this.canvas.add(img);
                        this.canvas.setActiveObject(img);
                    });
                };
                reader.readAsDataURL(file);
            },
            
            handleBgUpload(e) {
                const file = e.target.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = (f) => {
                    fabric.Image.fromURL(f.target.result, (img) => {
                        img.set({
                            originX: 'left',
                            originY: 'top',
                            scaleX: this.canvas.width / img.width,
                            scaleY: this.canvas.height / img.height
                        });
                        this.canvas.setBackgroundImage(img, this.canvas.renderAll.bind(this.canvas));
                    });
                };
                reader.readAsDataURL(file);
            },
            
            clearBackground() {
                this.canvas.setBackgroundImage(null, this.canvas.renderAll.bind(this.canvas));
                this.canvas.backgroundColor = '#ffffff';
            },

            addNameLine() {
                const w = this.orientation === 'landscape' ? 930 : 600;
                const blockWidth = Math.min(600, w - 100);
                const leftPos = (w - blockWidth) / 2;
                
                // Name on top, Line below
                const text = new fabric.Textbox('[student_name]', {
                    width: blockWidth,
                    left: leftPos, top: 100, fontFamily: 'Playfair Display', fontSize: 36, fill: '#000000', textAlign: 'center', fontWeight: 'bold'
                });
                const line = new fabric.Line([0, 0, blockWidth, 0], {
                    left: leftPos, top: 145, stroke: '#000000', strokeWidth: 2
                });
                this.canvas.add(text, line);
                this.canvas.setActiveObject(text);
            },

            addSignatureBlock() {
                const w = this.orientation === 'landscape' ? 930 : 600;
                const blockWidth = 300;
                const leftPos = (w - blockWidth) / 2;
                
                // Line on top, Name below
                const line = new fabric.Line([0, 0, blockWidth, 0], {
                    left: leftPos, top: 400, stroke: '#000000', strokeWidth: 2
                });
                const name = new fabric.Textbox('Instructor Name', {
                    width: blockWidth,
                    left: leftPos, top: 410, fontFamily: 'Outfit', fontSize: 16, fill: '#000000', textAlign: 'center'
                });
                this.canvas.add(line, name);
                this.canvas.setActiveObject(name);
            },

            saveLayout() {
                this.canvas.discardActiveObject();
                this.canvas.renderAll();
                
                const json = JSON.stringify(this.canvas.toJSON());
                const thumbnail = this.canvas.toDataURL({ format: 'png', quality: 0.8, multiplier: 0.5 });
                
                @this.call('saveLayout', json, thumbnail, this.orientation);
            },

            exportPNG() {
                this.canvas.discardActiveObject();
                this.canvas.renderAll();
                const dataURL = this.canvas.toDataURL({ format: 'png', multiplier: 2 });
                const link = document.createElement('a');
                link.download = 'certificate-template.png';
                link.href = dataURL;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        }));
    });
    </script>
</x-filament-panels::page>
