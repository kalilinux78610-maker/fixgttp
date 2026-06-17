@extends('admin.master_layout')
@section('title')
    <title>{{ __('Design Certificate Template') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header shadow-sm bg-white rounded-lg p-3 d-flex justify-content-between align-items-center">
                <h1 class="text-primary font-weight-bold m-0"><i class="fas fa-certificate mr-2"></i>{{ __('Design Certificate Template') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted">{{ __('Dashboard') }}</a></div>
                    <div class="breadcrumb-item"><a href="{{ route('admin.certificate-builder.index') }}" class="text-muted">{{ __('Certificate Templates') }}</a></div>
                    <div class="breadcrumb-item active text-primary font-weight-bold">{{ __('Design') }}</div>
                </div>
            </div>
            
            <div class="section-body mt-4">
                <div class="row">
                    <!-- Left Sidebar - Control Panel & Options -->
                    <div class="col-lg-4">
                        <!-- Template Metadata Card -->
                        <div class="card border-0 shadow-sm rounded-lg mb-3">
                            <div class="card-header bg-white border-bottom-0 py-3">
                                <h4 class="text-dark font-weight-bold m-0"><i class="fas fa-cog mr-2 text-primary"></i>{{ __('Template Settings') }}</h4>
                            </div>
                            <div class="card-body pt-0">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-dark small mb-1">{{ __('Certificate Name') }} *</label>
                                    <input type="text" id="cert-title-input" class="form-control" value="{{ $certificate->title }}" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-dark small mb-1">{{ __('Assign Courses') }}</label>
                                    <select id="cert-courses-select" class="form-control select2" multiple style="width: 100%;">
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}" {{ in_array($course->id, $selectedCourseIds) ? 'selected' : '' }}>
                                                {{ $course->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold text-dark small mb-1">{{ __('Change Background (930x600, Max size 2MB)') }}</label>
                                    <button id="upload-bg-trigger" class="btn btn-outline-primary btn-block rounded-pill font-weight-bold">
                                        <i class="fas fa-image mr-1"></i> {{ __('Upload Background') }}
                                    </button>
                                    <input type="file" id="bg-file-input" class="d-none" accept="image/*">
                                </div>
                            </div>
                        </div>

                        <!-- Toolbox Card -->
                        <div class="card border-0 shadow-sm rounded-lg mb-3">
                            <div class="card-header bg-white border-bottom-0 py-3">
                                <h4 class="text-dark font-weight-bold m-0"><i class="fas fa-tools mr-2 text-primary"></i>{{ __('Toolbox') }}</h4>
                            </div>
                            <div class="card-body pt-0">
                                <div class="row">
                                    <div class="col-6 pr-1">
                                        <button id="add-text-btn" class="btn btn-outline-primary btn-block rounded-pill py-2 font-weight-bold">
                                            <i class="fas fa-plus-circle mr-1"></i> {{ __('Add Text') }}
                                        </button>
                                    </div>
                                    <div class="col-6 pl-1">
                                        <button id="upload-sig-trigger" class="btn btn-outline-primary btn-block rounded-pill py-2 font-weight-bold">
                                            <i class="fas fa-file-image mr-1"></i> {{ __('Add Image (Max size 2MB)') }}
                                        </button>
                                        <input type="file" id="sig-file-input" class="d-none" accept="image/*">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Placeholders Guide Card -->
                        <div class="card border-0 shadow-sm rounded-lg mb-3">
                            <div class="card-header bg-white border-bottom-0 py-3">
                                <h4 class="text-dark font-weight-bold m-0"><i class="fas fa-tags mr-2 text-primary"></i>{{ __('Dynamic Placeholders') }}</h4>
                            </div>
                            <div class="card-body pt-0">
                                <p class="text-muted small mb-2">{{ __('Double click to select and copy tags to use in any text element:') }}</p>
                                <div class="table-responsive">
                                    <table class="table table-sm table-borderless m-0" style="font-size: 12px;">
                                        <tbody>
                                            <tr>
                                                <td class="p-1"><code class="user-select-all">[student_name]</code></td>
                                                <td class="p-1 text-muted">{{ __('Student Full Name') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="p-1"><code class="user-select-all">[student_email]</code></td>
                                                <td class="p-1 text-muted">{{ __('Student Email') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="p-1"><code class="user-select-all">[course]</code></td>
                                                <td class="p-1 text-muted">{{ __('Course Name') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="p-1"><code class="user-select-all">[certificate_number]</code></td>
                                                <td class="p-1 text-muted">{{ __('Unique Certificate Code') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="p-1"><code class="user-select-all">[date]</code></td>
                                                <td class="p-1 text-muted">{{ __('Completion Date') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="p-1"><code class="user-select-all">[instructor_name]</code></td>
                                                <td class="p-1 text-muted">{{ __('Instructor Name') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="p-1"><code class="user-select-all">[course_duration]</code></td>
                                                <td class="p-1 text-muted">{{ __('Course Duration') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="p-1"><code class="user-select-all">[platform_name]</code></td>
                                                <td class="p-1 text-muted">{{ __('Platform Name') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Element Properties Card -->
                        <div class="card border-0 shadow-sm rounded-lg mb-3">
                            <div class="card-header bg-white border-bottom-0 py-3 d-flex justify-content-between align-items-center">
                                <h4 class="text-dark font-weight-bold m-0"><i class="fas fa-sliders-h mr-2 text-primary"></i>{{ __('Properties') }}</h4>
                                <span id="selected-element-badge" class="badge badge-secondary font-weight-bold">{{ __('None Selected') }}</span>
                            </div>
                            <div class="card-body pt-0" id="properties-panel">
                                <p class="text-muted text-center py-4">{{ __('Click on an element on the canvas to edit its properties.') }}</p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="card border-0 shadow-sm rounded-lg">
                            <div class="card-body">
                                <button id="save-layout-btn" class="btn btn-success btn-lg btn-block rounded-pill font-weight-bold shadow-sm mb-2">
                                    <i class="fas fa-save mr-1"></i> {{ __('Save Layout') }}
                                </button>
                                <a href="{{ route('admin.certificate-builder.preview', $certificate->id) }}" target="_blank" class="btn btn-info btn-block rounded-pill font-weight-bold mb-2">
                                    <i class="fas fa-eye mr-1"></i> {{ __('View Certificate') }}
                                </a>
                                <a href="{{ route('admin.certificate-builder.index') }}" class="btn btn-light btn-block rounded-pill font-weight-bold">
                                    <i class="fas fa-arrow-left mr-1"></i> {{ __('Back to Templates') }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Right Panel - Certificate Designer Canvas -->
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-lg overflow-hidden">
                            <div class="card-body p-0 bg-dark-deep d-flex flex-column align-items-center justify-content-center py-4 position-relative">
                                <div class="canvas-header mb-3 text-center">
                                    <span class="badge badge-dark text-white px-3 py-2 rounded-pill font-weight-bold">
                                        <i class="fas fa-expand-arrows-alt mr-1"></i> {{ __('Background Canvas: 930px × 600px') }}
                                    </span>
                                </div>
                                <div class="certificate-outer">
                                    <div class="certificate-body shadow-lg" id="certificate-canvas">
                                        <!-- Elements will be loaded here dynamically -->
                                        @foreach($certificateItems as $item)
                                            @if($item->element_type === 'text')
                                                <div id="{{ $item->element_id }}" 
                                                     class="draggable-element text-element" 
                                                     data-type="text"
                                                     data-font-family="{{ $item->font_family ?? 'sans-serif' }}"
                                                     data-font-size="{{ $item->font_size ?? 16 }}"
                                                     data-font-style="{{ $item->font_style ?? 'normal' }}"
                                                     data-font-weight="{{ $item->font_weight ?? 'normal' }}"
                                                     data-color="{{ $item->color ?? '#000000' }}"
                                                     data-text-align="{{ $item->text_align ?? 'left' }}"
                                                     style="left: {{ $item->x_position }}px; 
                                                            top: {{ $item->y_position }}px; 
                                                            font-family: {{ $item->font_family ?? 'sans-serif' }}; 
                                                            font-size: {{ $item->font_size ?? 16 }}px; 
                                                            font-style: {{ $item->font_style ?? 'normal' }}; 
                                                            font-weight: {{ $item->font_weight ?? 'normal' }}; 
                                                            color: {{ $item->color ?? '#000000' }};
                                                            text-align: {{ $item->text_align ?? 'left' }};
                                                            @if($item->width) width: {{ $item->width }}px; @endif
                                                            @if($item->height) height: {{ $item->height }}px; @endif">
                                                    {{ $item->text_content ?? '' }}
                                                </div>
                                            @else
                                                <div id="{{ $item->element_id }}" 
                                                     class="draggable-element image-element" 
                                                     data-type="image"
                                                     data-image-path="{{ $item->image_path }}"
                                                     style="left: {{ $item->x_position }}px; 
                                                            top: {{ $item->y_position }}px;
                                                            @if($item->width) width: {{ $item->width }}px; @else width: 150px; @endif
                                                            @if($item->height) height: {{ $item->height }}px; @else height: 60px; @endif">
                                                    <img src="{{ asset($item->image_path) }}" alt="image" style="width: 100%; height: 100%; object-fit: contain; pointer-events: none;">
                                                </div>
                                            @endif
                                        @endforeach

                                        <!-- Load default core elements if not in DB items yet -->
                                        @if(!$certificateItems->contains('element_id', 'title') && $certificate->title)
                                            <div id="title" 
                                                 class="draggable-element text-element" 
                                                 data-type="text"
                                                 data-font-family="sans-serif"
                                                 data-font-size="24"
                                                 data-font-style="normal"
                                                 data-font-weight="bold"
                                                 data-color="#000000"
                                                 data-text-align="center"
                                                 style="left: 100px; top: 150px; width: 730px; font-family: sans-serif; font-size: 24px; font-weight: bold; color: #000000; text-align: center;">
                                                {{ $certificate->title }}
                                            </div>
                                        @endif

                                        @if(!$certificateItems->contains('element_id', 'sub_title') && $certificate->sub_title)
                                            <div id="sub_title" 
                                                 class="draggable-element text-element" 
                                                 data-type="text"
                                                 data-font-family="sans-serif"
                                                 data-font-size="18"
                                                 data-font-style="normal"
                                                 data-font-weight="normal"
                                                 data-color="#333333"
                                                 data-text-align="center"
                                                 style="left: 100px; top: 210px; width: 730px; font-family: sans-serif; font-size: 18px; font-weight: normal; color: #333333; text-align: center;">
                                                {{ $certificate->sub_title }}
                                            </div>
                                        @endif

                                        @if(!$certificateItems->contains('element_id', 'description') && $certificate->description)
                                            <div id="description" 
                                                 class="draggable-element text-element" 
                                                 data-type="text"
                                                 data-font-family="sans-serif"
                                                 data-font-size="14"
                                                 data-font-style="normal"
                                                 data-font-weight="normal"
                                                 data-color="#555555"
                                                 data-text-align="center"
                                                 style="left: 100px; top: 270px; width: 730px; font-family: sans-serif; font-size: 14px; font-weight: normal; color: #555555; text-align: center;">
                                                {!! clean($certificate->description) !!}
                                            </div>
                                        @endif

                                        @if(!$certificateItems->contains('element_id', 'signature') && $certificate->signature)
                                            <div id="signature" 
                                                 class="draggable-element image-element" 
                                                 data-type="image"
                                                 data-image-path="{{ $certificate->signature }}"
                                                 style="left: 390px; top: 450px; width: 150px; height: 60px;">
                                                <img src="{{ asset($certificate->signature) }}" alt="signature" style="width: 100%; height: 100%; object-fit: contain; pointer-events: none;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('js')
    <script src="{{ asset('global/js/jquery-ui.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            let selectedElement = null;
            let customElementCounter = $('.draggable-element').length;

            // Make existing elements draggable
            initDraggable($('.draggable-element'));

            // Click canvas to deselect elements
            $('#certificate-canvas').click(function(e) {
                if (e.target === this) {
                    deselectAll();
                }
            });

            // Handle selecting elements
            $(document).on('click', '.draggable-element', function(e) {
                e.stopPropagation();
                selectElement($(this));
            });

            // Deselect all elements
            function deselectAll() {
                $('.draggable-element').removeClass('selected-element-active');
                selectedElement = null;
                $('#selected-element-badge').text('None Selected').removeClass('badge-primary').addClass('badge-secondary');
                $('#properties-panel').html('<p class="text-muted text-center py-4">{{ __('Click on an element on the canvas to edit its properties.') }}</p>');
            }

            // Select specific element and build property controls
            function selectElement(el) {
                deselectAll();
                selectedElement = el;
                el.addClass('selected-element-active');
                
                let elId = el.attr('id');
                let elType = el.attr('data-type');
                
                $('#selected-element-badge').text(elId.substring(0, 15)).removeClass('badge-secondary').addClass('badge-primary');
                
                let position = el.position();
                let posX = Math.round(position.left);
                let posY = Math.round(position.top);
                
                let controlsHtml = '';
                
                // Alignment and position coordinates shown as numbers (User Request)
                let positionControls = `
                    <div class="form-row mb-3">
                        <div class="col-6">
                            <label class="font-weight-bold text-dark small mb-1">{{ __('X Pos (px)') }}</label>
                            <input type="number" id="prop-pos-x" class="form-control form-control-sm" value="${posX}" min="0" max="930">
                        </div>
                        <div class="col-6">
                            <label class="font-weight-bold text-dark small mb-1">{{ __('Y Pos (px)') }}</label>
                            <input type="number" id="prop-pos-y" class="form-control form-control-sm" value="${posY}" min="0" max="600">
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-bold text-dark small mb-1">{{ __('Canvas Centering') }}</label>
                        <div class="d-flex">
                            <button id="align-center-h" class="btn btn-sm btn-outline-info mr-2 flex-grow-1 font-weight-bold">
                                <i class="fas fa-arrows-alt-h mr-1"></i> {{ __('Center Horiz.') }}
                            </button>
                            <button id="align-center-v" class="btn btn-sm btn-outline-info flex-grow-1 font-weight-bold">
                                <i class="fas fa-arrows-alt-v mr-1"></i> {{ __('Center Vert.') }}
                            </button>
                        </div>
                    </div>
                `;
                
                if (elType === 'text') {
                    // Get styling attributes
                    let fontFam = el.attr('data-font-family') || 'sans-serif';
                    let fontSize = el.attr('data-font-size') || 16;
                    let fontStyle = el.attr('data-font-style') || 'normal';
                    let fontWeight = el.attr('data-font-weight') || 'normal';
                    let color = el.attr('data-color') || '#000000';
                    let textAlign = el.attr('data-text-align') || 'left';
                    let width = el.width() || 730;
                    let textContent = el.text().trim();
                    
                    controlsHtml = `
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark small mb-1">{{ __('Text Content') }}</label>
                            <textarea id="prop-text" class="form-control form-control-sm" rows="3">${textContent}</textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark small mb-1">{{ __('Width (px)') }}</label>
                            <input type="number" id="prop-txt-width" class="form-control form-control-sm" value="${width}" min="50" max="930">
                        </div>
                        ${positionControls}
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark small mb-1">{{ __('Font Family') }}</label>
                            <select id="prop-font-family" class="form-control form-control-sm">
                                <option value="sans-serif" ${fontFam === 'sans-serif' ? 'selected' : ''}>Sans-Serif</option>
                                <option value="serif" ${fontFam === 'serif' ? 'selected' : ''}>Serif</option>
                                <option value="monospace" ${fontFam === 'monospace' ? 'selected' : ''}>Monospace</option>
                                <option value="'Outfit', sans-serif" ${fontFam.includes('Outfit') ? 'selected' : ''}>Outfit</option>
                                <option value="'Playfair Display', serif" ${fontFam.includes('Playfair') ? 'selected' : ''}>Playfair Display</option>
                                <option value="Georgia, serif" ${fontFam.includes('Georgia') ? 'selected' : ''}>Georgia</option>
                                <option value="Arial, sans-serif" ${fontFam.includes('Arial') ? 'selected' : ''}>Arial</option>
                                <option value="'Times New Roman', serif" ${fontFam.includes('Times New Roman') ? 'selected' : ''}>Times New Roman</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark small mb-1">{{ __('Font Size (px)') }}</label>
                            <input type="number" id="prop-font-size" class="form-control form-control-sm" value="${fontSize}" min="8" max="120">
                        </div>
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark small mb-1">{{ __('Text Color') }}</label>
                            <input type="color" id="prop-color" class="form-control form-control-sm p-1" style="height: 38px;" value="${color}">
                        </div>
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark small mb-1">{{ __('Text Alignment') }}</label>
                            <div class="d-flex">
                                <button id="align-left-btn" class="btn btn-sm btn-outline-secondary mr-1 flex-grow-1 ${textAlign === 'left' ? 'active btn-secondary text-white' : ''}"><i class="fas fa-align-left"></i></button>
                                <button id="align-center-btn" class="btn btn-sm btn-outline-secondary mr-1 flex-grow-1 ${textAlign === 'center' ? 'active btn-secondary text-white' : ''}"><i class="fas fa-align-center"></i></button>
                                <button id="align-right-btn" class="btn btn-sm btn-outline-secondary flex-grow-1 ${textAlign === 'right' ? 'active btn-secondary text-white' : ''}"><i class="fas fa-align-right"></i></button>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark small mb-1">{{ __('Style controls') }}</label>
                            <div class="d-flex">
                                <button id="prop-btn-bold" class="btn btn-sm btn-outline-secondary mr-2 flex-grow-1 ${fontWeight === 'bold' ? 'active btn-secondary text-white' : ''}">
                                    <i class="fas fa-bold"></i> {{ __('Bold') }}
                                </button>
                                <button id="prop-btn-italic" class="btn btn-sm btn-outline-secondary flex-grow-1 ${fontStyle === 'italic' ? 'active btn-secondary text-white' : ''}">
                                    <i class="fas fa-italic"></i> {{ __('Italic') }}
                                </button>
                            </div>
                        </div>
                    `;
                } else {
                    // Image/Signature element
                    let width = el.width();
                    let height = el.height();
                    controlsHtml = `
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark small mb-1">{{ __('Width (px)') }}</label>
                            <input type="number" id="prop-img-width" class="form-control form-control-sm" value="${width}" min="10" max="900">
                        </div>
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-dark small mb-1">{{ __('Height (px)') }}</label>
                            <input type="number" id="prop-img-height" class="form-control form-control-sm" value="${height}" min="10" max="600">
                        </div>
                        ${positionControls}
                    `;
                }

                // If not core/default element, allow deletion
                if (!['title', 'sub_title', 'description', 'signature'].includes(elId)) {
                    controlsHtml += `
                        <hr class="my-3">
                        <button id="delete-selected-btn" class="btn btn-danger btn-sm btn-block rounded-pill">
                            <i class="fas fa-trash-alt mr-1"></i> {{ __('Delete Element') }}
                        </button>
                    `;
                }

                $('#properties-panel').html(controlsHtml);
            }

            // Real-time properties updating
            $(document).on('input', '#prop-text', function() {
                if (selectedElement) {
                    selectedElement.text($(this).val());
                }
            });

            $(document).on('input change', '#prop-txt-width', function() {
                if (selectedElement) {
                    let val = $(this).val();
                    selectedElement.css('width', val + 'px');
                }
            });

            $(document).on('change', '#prop-font-family', function() {
                if (selectedElement) {
                    let val = $(this).val();
                    selectedElement.css('font-family', val);
                    selectedElement.attr('data-font-family', val);
                }
            });

            $(document).on('input change', '#prop-font-size', function() {
                if (selectedElement) {
                    let val = $(this).val();
                    selectedElement.css('font-size', val + 'px');
                    selectedElement.attr('data-font-size', val);
                }
            });

            $(document).on('input change', '#prop-color', function() {
                if (selectedElement) {
                    let val = $(this).val();
                    selectedElement.css('color', val);
                    selectedElement.attr('data-color', val);
                }
            });

            // Alignment options within textbox (Left, Center, Right)
            $(document).on('click', '#align-left-btn', function() {
                if (selectedElement) {
                    selectedElement.css('text-align', 'left');
                    selectedElement.attr('data-text-align', 'left');
                    $('#align-left-btn').addClass('active btn-secondary text-white');
                    $('#align-center-btn, #align-right-btn').removeClass('active btn-secondary text-white');
                }
            });

            $(document).on('click', '#align-center-btn', function() {
                if (selectedElement) {
                    selectedElement.css('text-align', 'center');
                    selectedElement.attr('data-text-align', 'center');
                    $('#align-center-btn').addClass('active btn-secondary text-white');
                    $('#align-left-btn, #align-right-btn').removeClass('active btn-secondary text-white');
                }
            });

            $(document).on('click', '#align-right-btn', function() {
                if (selectedElement) {
                    selectedElement.css('text-align', 'right');
                    selectedElement.attr('data-text-align', 'right');
                    $('#align-right-btn').addClass('active btn-secondary text-white');
                    $('#align-left-btn, #align-center-btn').removeClass('active btn-secondary text-white');
                }
            });

            // Style buttons (Bold, Italic)
            $(document).on('click', '#prop-btn-bold', function() {
                if (selectedElement) {
                    let weight = selectedElement.attr('data-font-weight') === 'bold' ? 'normal' : 'bold';
                    selectedElement.css('font-weight', weight);
                    selectedElement.attr('data-font-weight', weight);
                    $(this).toggleClass('active btn-secondary text-white');
                }
            });

            $(document).on('click', '#prop-btn-italic', function() {
                if (selectedElement) {
                    let style = selectedElement.attr('data-font-style') === 'italic' ? 'normal' : 'italic';
                    selectedElement.css('font-style', style);
                    selectedElement.attr('data-font-style', style);
                    $(this).toggleClass('active btn-secondary text-white');
                }
            });

            $(document).on('input change', '#prop-img-width', function() {
                if (selectedElement) {
                    let val = $(this).val();
                    selectedElement.css('width', val + 'px');
                }
            });

            $(document).on('input change', '#prop-img-height', function() {
                if (selectedElement) {
                    let val = $(this).val();
                    selectedElement.css('height', val + 'px');
                }
            });

            // Manual coordinate updates (Numbers input)
            $(document).on('input change', '#prop-pos-x', function() {
                if (selectedElement) {
                    let val = $(this).val();
                    selectedElement.css('left', val + 'px');
                }
            });

            $(document).on('input change', '#prop-pos-y', function() {
                if (selectedElement) {
                    let val = $(this).val();
                    selectedElement.css('top', val + 'px');
                }
            });

            // Centering Canvas Tools
            $(document).on('click', '#align-center-h', function() {
                if (selectedElement) {
                    let parentWidth = 930;
                    let elWidth = selectedElement.outerWidth();
                    let leftOffset = Math.round((parentWidth - elWidth) / 2);
                    selectedElement.css('left', leftOffset + 'px');
                    $('#prop-pos-x').val(leftOffset);
                }
            });

            $(document).on('click', '#align-center-v', function() {
                if (selectedElement) {
                    let parentHeight = 600;
                    let elHeight = selectedElement.outerHeight();
                    let topOffset = Math.round((parentHeight - elHeight) / 2);
                    selectedElement.css('top', topOffset + 'px');
                    $('#prop-pos-y').val(topOffset);
                }
            });

            $(document).on('click', '#delete-selected-btn', function() {
                if (selectedElement) {
                    selectedElement.remove();
                    deselectAll();
                }
            });

            // Initialize Draggable helper function
            function initDraggable(elements) {
                elements.draggable({
                    containment: '#certificate-canvas',
                    scroll: false,
                    drag: function(event, ui) {
                        // Dynamically update coordinates in properties input fields in real-time
                        if (selectedElement && selectedElement[0] === this) {
                            $('#prop-pos-x').val(Math.round(ui.position.left));
                            $('#prop-pos-y').val(Math.round(ui.position.top));
                        }
                    }
                });
            }

            // Add new custom text element
            $('#add-text-btn').click(function() {
                customElementCounter++;
                let uniqueId = 'custom_text_' + customElementCounter;
                let newTextEl = $(`
                    <div id="${uniqueId}" 
                         class="draggable-element text-element" 
                         data-type="text"
                         data-font-family="sans-serif"
                         data-font-size="16"
                         data-font-style="normal"
                         data-font-weight="normal"
                         data-color="#000000"
                         data-text-align="left"
                         style="left: 150px; top: 150px; width: 300px; font-family: sans-serif; font-size: 16px; color: #000000; text-align: left;">
                        ${__('New custom text')}
                    </div>
                `);
                
                $('#certificate-canvas').append(newTextEl);
                initDraggable(newTextEl);
                selectElement(newTextEl);
            });

            // Background file upload action
            $('#upload-bg-trigger').click(function() {
                $('#bg-file-input').click();
            });

            $('#bg-file-input').change(function() {
                let file = this.files[0];
                if (!file) return;

                if (file.size > 2 * 1024 * 1024) {
                    toastr.error("{{ __('The background image file size must not exceed 2MB.') }}");
                    $(this).val('');
                    return;
                }

                let formData = new FormData();
                formData.append('background', file);
                formData.append('_token', '{{ csrf_token() }}');

                $.ajax({
                    url: '{{ route("admin.certificate-builder.upload-background", $certificate->id) }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    headers: {
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#certificate-canvas').css('background-image', 'url(' + response.url + ')');
                            toastr.success("{{ __('Background updated successfully!') }}");
                        }
                    },
                    error: function(xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, value) {
                                if (Array.isArray(value)) {
                                    toastr.error(value[0]);
                                } else {
                                    toastr.error(value);
                                }
                            });
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            toastr.error(xhr.responseJSON.message);
                        } else {
                            toastr.error("{{ __('An error occurred uploading the background.') }}");
                        }
                    }
                });
            });

            // Add new custom signature/image via file upload
            $('#upload-sig-trigger').click(function() {
                $('#sig-file-input').click();
            });

            $('#sig-file-input').change(function() {
                let file = this.files[0];
                if (!file) return;

                if (file.size > 2 * 1024 * 1024) {
                    toastr.error("{{ __('The image file size must not exceed 2MB.') }}");
                    $(this).val('');
                    return;
                }

                let formData = new FormData();
                formData.append('image', file);
                formData.append('_token', '{{ csrf_token() }}');

                $.ajax({
                    url: '{{ route("admin.certificate-builder.upload-image", $certificate->id) }}',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    headers: {
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            customElementCounter++;
                            let uniqueId = 'custom_image_' + customElementCounter;
                            let newImgEl = $(`
                                <div id="${uniqueId}" 
                                     class="draggable-element image-element" 
                                     data-type="image"
                                     data-image-path="${response.relative_path}"
                                     style="left: 150px; top: 150px; width: 150px; height: 60px;">
                                    <img src="${response.url}" alt="image" style="width: 100%; height: 100%; object-fit: contain; pointer-events: none;">
                                </div>
                            `);
                            
                            $('#certificate-canvas').append(newImgEl);
                            initDraggable(newImgEl);
                            selectElement(newImgEl);
                            toastr.success("{{ __('Image uploaded and added successfully!') }}");
                        }
                    },
                    error: function(xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, value) {
                                if (Array.isArray(value)) {
                                    toastr.error(value[0]);
                                } else {
                                    toastr.error(value);
                                }
                            });
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            toastr.error(xhr.responseJSON.message);
                        } else {
                            toastr.error("{{ __('An error occurred uploading the image.') }}");
                        }
                    }
                });
            });

            // Save layout action (includes title and assigned courses)
            $('#save-layout-btn').click(function() {
                let elementsData = [];
                let certTitle = $('#cert-title-input').val().trim();
                let assignedCourses = $('#cert-courses-select').val();

                if (!certTitle) {
                    toastr.error("{{ __('Certificate name is required.') }}");
                    return;
                }
                
                $('.draggable-element').each(function() {
                    let item = $(this);
                    let id = item.attr('id');
                    let type = item.attr('data-type');
                    let position = item.position();
                    
                    let elData = {
                        element_id: id,
                        element_type: type,
                        x_position: Math.round(position.left),
                        y_position: Math.round(position.top)
                    };
                    
                    if (type === 'text') {
                        elData.text_content = item.text().trim();
                        elData.font_family = item.attr('data-font-family') || 'sans-serif';
                        elData.font_size = parseInt(item.attr('data-font-size')) || 16;
                        elData.font_style = item.attr('data-font-style') || 'normal';
                        elData.font_weight = item.attr('data-font-weight') || 'normal';
                        elData.color = item.attr('data-color') || '#000000';
                        elData.text_align = item.attr('data-text-align') || 'left';
                        elData.width = item.width();
                        elData.height = item.height();
                    } else {
                        elData.image_path = item.attr('data-image-path');
                        elData.width = item.width();
                        elData.height = item.height();
                    }
                    
                    elementsData.push(elData);
                });

                // Send save request
                $.ajax({
                    url: '{{ route("admin.certificate-builder.save-layout", $certificate->id) }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        title: certTitle,
                        courses: assignedCourses,
                        elements: elementsData
                    },
                    dataType: 'json',
                    headers: {
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            toastr.success(response.message);
                        }
                    },
                    error: function(xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function (key, value) {
                                if (Array.isArray(value)) {
                                    toastr.error(value[0]);
                                } else {
                                    toastr.error(value);
                                }
                            });
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            toastr.error(xhr.responseJSON.message);
                        } else {
                            toastr.error("{{ __('Failed to save certificate layout.') }}");
                        }
                    }
                });
            });

            // Translation helper helper function
            function __(key) {
                return key;
            }
        });
    </script>
@endpush

@push('css')
    <!-- Outfit Font & Styles -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        .main-content * {
            font-family: 'Outfit', sans-serif;
        }

        .bg-dark-deep {
            background-color: #111827 !important;
        }

        .certificate-outer {
            display: flex;
            justify-content: center;
            background: #1f2937;
            padding: 20px;
            border-radius: 12px;
            box-shadow: inset 0 2px 8px rgba(0,0,0,0.5);
        }

        .certificate-body {
            width: 930px !important;
            height: 600px !important;
            position: relative;
            background-color: #ffffff;
            background-image: url('{{ asset($certificate->background) }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border: 2px solid #374151;
            overflow: hidden;
        }

        .draggable-element {
            position: absolute;
            cursor: move;
            user-select: none;
            padding: 4px 8px;
            border: 1px dashed transparent;
            box-sizing: border-box;
        }

        .draggable-element:hover {
            border-color: #1a73e8;
            background-color: rgba(26, 115, 232, 0.05);
        }

        .selected-element-active {
            border: 2px solid #1a73e8 !important;
            background-color: rgba(26, 115, 232, 0.1) !important;
            box-shadow: 0 0 8px rgba(26, 115, 232, 0.3);
            z-index: 1000 !important;
        }

        .image-element {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .gap-1 {
            gap: 0.25rem;
        }
    </style>
@endpush
