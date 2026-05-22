/**
 * Reta Dosage Calculator Logic - Dynamic WooCommerce Version
 */

jQuery(document).ready(function($) {
    console.log('Reta Dosage Calculator: Initializing dynamic version');
    
    const calculator = $('#reta-dosage-calculator');
    if (!calculator.length) return;

    // Fetch localized product data from PHP
    const rawProducts = (typeof reta_calc_data !== 'undefined' && reta_calc_data.products) ? reta_calc_data.products : [];
    
    // Filter products: must have valid variation data (strengths)
    const products = rawProducts.filter(p => p.strengths && p.strengths.length > 0);

    if (products.length === 0) {
        console.warn('Reta Dosage Calculator: No variable products with valid variations found.');
        $('#reta-dosage-calculator').html(`
            <div class="text-center py-12 bg-surface rounded-[2rem] border border-border/50">
                <svg class="w-16 h-16 text-muted mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                <h3 class="text-xl font-bold text-main mb-2">No Valid Products</h3>
                <p class="text-muted">Please configure WooCommerce variable products with 20mg, 40mg, or 60mg variations.</p>
            </div>
        `);
        return;
    }

    console.log('Reta Dosage Calculator: Loaded', products.length, 'valid products');

    let currentProduct = null;
    let inputMode = 'mg'; // 'mg' or 'kliks'
    let selectedStrength = 40; // Default strength

    // Elements
    const $productTrigger = $('#reta-calc-product-trigger');
    const $productOptions = $('#reta-calc-product-options');
    const $productNameDisplay = $('#reta-calc-selected-product-name');
    
    const $mainInput = $('#reta-calc-main-input');
    const $inputUnit = $('#reta-calc-input-unit');
    const $quickSelect = $('#reta-calc-quick-select');
    
    const $resultValue = $('#reta-calc-result-value');
    const $resultUnit = $('#reta-calc-result-unit');
    
    const $slider = $('#reta-calc-slider');
    const $sliderUnit = $('#reta-calc-slider-unit');
    const $sliderMax = $('#reta-calc-slider-max');

    const $previewImg = $('#reta-calc-preview-img');
    const $previewPlaceholder = $('#reta-calc-preview-placeholder');
    const $previewName = $('#reta-calc-preview-name');
    const $previewCat = $('#reta-calc-preview-cat');
    const $previewPrice = $('#reta-calc-preview-price');
    
    const $notice = $('#reta-calc-notice');

    // Bottom Result Elements
    const $bottomResult = $('#reta-calc-bottom-result');
    const $finalProduct = $('#reta-calc-final-product');
    const $finalDose = $('#reta-calc-final-dose');
    const $finalKliks = $('#reta-calc-final-kliks');

    // Initialize Dropdowns
    function initDropdowns() {
        const productList = $productOptions.find('> div:first-child');
        productList.empty();
        
        products.forEach(p => {
            const btn = $(`<button type="button" class="calc-dropdown-option" data-id="${p.id}">
                <span>${p.name}</span>
                <span class="calc-select-badge">Select</span>
            </button>`);
            productList.append(btn);
        });

        $productTrigger.on('click', () => {
            $productOptions.toggleClass('hidden');
            $productTrigger.find('svg').toggleClass('rotate-180');
        });

        $(document).on('click', (e) => {
            if (!$(e.target).closest('#reta-calc-product-dropdown').length) {
                $productOptions.addClass('hidden');
                $productTrigger.find('svg').removeClass('rotate-180');
            }
        });

        $productOptions.on('click', 'button', function() {
            const id = $(this).data('id');
            selectProduct(id);
            $productOptions.addClass('hidden');
            $productTrigger.find('svg').removeClass('rotate-180');
        });
    }

    function updateStrengthUI() {
        const $strengthSelect = $('#reta-calc-strength-select');
        $strengthSelect.empty();
        
        if (!currentProduct || !currentProduct.strengths || currentProduct.strengths.length === 0) {
            $strengthSelect.html('<div class="col-span-3 text-xs text-muted opacity-60 italic py-2">Please select a product first to see available strengths</div>');
            return;
        }

        // Sort strengths ascending
        const sorted = [...currentProduct.strengths].sort((a, b) => a.strength - b.strength);

        sorted.forEach(s => {
            const isActive = s.strength === selectedStrength;
            const btn = $(`<button type="button" class="calc-strength-btn${isActive ? ' active' : ''}" data-strength="${s.strength}">${s.strength}mg</button>`);
            $strengthSelect.append(btn);
        });
    }

    function selectProduct(id) {
        currentProduct = products.find(p => parseInt(p.id) === parseInt(id));
        if (!currentProduct) return;

        toggleInteractiveState(true);

        $productNameDisplay.text(currentProduct.name);
        
        // Show/Hide Recommended Notice
        if (currentProduct.recommended) {
            $notice.removeClass('hidden').addClass('animate-slide-up');
        } else {
            $notice.addClass('hidden');
        }

        // Auto-detect strength from product name (e.g. 20mg, 40mg, 60mg) or select first available variation
        let detectedStrength = 40;
        const match = currentProduct.name.match(/(\d+)\s*mg/i);
        if (match) {
            detectedStrength = parseInt(match[1]);
        }
        
        const availableStrengths = currentProduct.strengths.map(s => s.strength);
        if (availableStrengths.includes(detectedStrength)) {
            selectedStrength = detectedStrength;
        } else if (availableStrengths.length > 0) {
            // Sort ascending and pick first
            const sorted = [...availableStrengths].sort((a, b) => a - b);
            selectedStrength = sorted[0];
        }

        updateStrengthUI();

        // Update Slider Range to default 240 clicks
        $slider.attr('max', 240);
        $sliderMax.text('240 kliks');

        // Update Preview
        $previewName.text(currentProduct.name);
        $previewCat.text(currentProduct.category || 'Peptides');
        
        // Update Variation price/img if match
        const variation = currentProduct.strengths.find(s => s.strength === selectedStrength);
        if (variation) {
            $previewPrice.html(variation.price_html);
            if (variation.img) {
                $previewImg.attr('src', variation.img).removeClass('hidden');
                $previewPlaceholder.addClass('hidden');
            } else {
                $previewImg.addClass('hidden');
                $previewPlaceholder.removeClass('hidden');
            }
        } else {
            $previewPrice.html(currentProduct.price_html);
            if (currentProduct.img) {
                $previewImg.attr('src', currentProduct.img).removeClass('hidden');
                $previewPlaceholder.addClass('hidden');
            } else {
                $previewImg.addClass('hidden');
                $previewPlaceholder.removeClass('hidden');
            }
        }

        // Update Quick Select Buttons
        updateQuickSelect();

        // Animation for preview card
        $('#reta-calc-product-preview').removeClass('animate-slide-up').width(); // trigger reflow
        $('#reta-calc-product-preview').addClass('animate-slide-up');

        calculate();
    }

    function updateQuickSelect() {
        $quickSelect.empty();
        if (inputMode === 'mg') {
            const increments = [0.25, 0.5, 1.0, 2.0];
            increments.forEach(inc => {
                const btn = $(`<button type="button" class="calc-quick-btn" data-val="${inc}">${inc}mg</button>`);
                $quickSelect.append(btn);
            });
        } else {
            const increments = [10, 20, 30];
            increments.forEach(inc => {
                const btn = $(`<button type="button" class="calc-quick-btn" data-val="${inc}">${inc} Kliks</button>`);
                $quickSelect.append(btn);
            });
        }
    }

    // Input Mode Switch
    $('[data-mode]').on('click', function() {
        inputMode = $(this).data('mode');
        $('[data-mode]').removeClass('active');
        $(this).addClass('active');
        
        $inputUnit.text(inputMode === 'mg' ? 'mg' : 'kliks');
        $resultUnit.text(inputMode === 'mg' ? 'kliks' : 'mg');
        $sliderUnit.text('kliks');
        
        // Convert current value
        const val = parseFloat($mainInput.val()) || 0;
        const mgPerKlik = selectedStrength / 240;

        if (inputMode === 'kliks') {
            // From MG to Kliks
            $mainInput.val(Math.round(val / mgPerKlik));
        } else {
            // From Kliks to MG
            $mainInput.val((val * mgPerKlik).toFixed(2));
        }
        
        updateQuickSelect();
        calculate();
    });

    // Main Calculation
    function calculate() {
        if (!currentProduct) return;

        let val = parseFloat($mainInput.val()) || 0;
        const mgPerKlik = selectedStrength / 240;
        const maxDose = parseFloat(currentProduct.max_dose) || 10;

        let finalMG = 0;
        let finalKliks = 0;

        if (inputMode === 'mg') {
            // Result is Kliks
            finalKliks = Math.round(val / mgPerKlik);
            if (finalKliks > 240) finalKliks = 240;
            finalMG = finalKliks * mgPerKlik;
            
            $resultValue.text(finalKliks);
            $slider.val(finalKliks);
        } else {
            // Result is MG
            finalKliks = Math.round(val);
            if (finalKliks > 240) finalKliks = 240;
            finalMG = finalKliks * mgPerKlik;
            
            $resultValue.text(finalMG.toFixed(2));
            $slider.val(finalKliks);
        }

        // Update Bottom Result Section
        if (val > 0) {
            $bottomResult.removeClass('hidden');
            $finalProduct.text(currentProduct.name);
            $finalDose.text(parseFloat(finalMG).toFixed(2) + 'mg');
            $finalKliks.text(finalKliks + ' kliks');

            // Detailed result indicators
            $('#reta-calc-detail-kliks').text(finalKliks + ' kliks');
            $('#reta-calc-detail-mg').text(parseFloat(finalMG).toFixed(2) + ' mg');
            $('#reta-calc-detail-mg-per-click').text(mgPerKlik.toFixed(4) + ' mg/klik');
            $('#reta-calc-detail-strength').text(selectedStrength + ' mg');
        } else {
            $bottomResult.addClass('hidden');
        }

        const $inputWrapper = $('#reta-calc-input-wrapper');
        // Limit validation
        if ((inputMode === 'mg' && val > maxDose) || (inputMode === 'kliks' && val > 240)) {
            $inputWrapper.addClass('calc-input-error');
            $mainInput.addClass('text-error-dark');
        } else {
            $inputWrapper.removeClass('calc-input-error');
            $mainInput.removeClass('text-error-dark');
        }
    }

    function toggleInteractiveState(enabled) {
        $mainInput.prop('disabled', !enabled);
        $slider.prop('disabled', !enabled);
        
        const $modeButtons = $('.calc-mode-btn');
        const $inputWrapper = $('#reta-calc-input-wrapper');
        const $sliderContainer = $slider.parent();
        
        if (enabled) {
            $inputWrapper.removeClass('opacity-50 pointer-events-none');
            $sliderContainer.removeClass('opacity-50 pointer-events-none');
            $modeButtons.removeClass('opacity-50 pointer-events-none');
            $quickSelect.removeClass('opacity-50 pointer-events-none');
        } else {
            $inputWrapper.addClass('opacity-50 pointer-events-none');
            $sliderContainer.addClass('opacity-50 pointer-events-none');
            $modeButtons.addClass('opacity-50 pointer-events-none');
            $quickSelect.addClass('opacity-50 pointer-events-none');
        }
    }

    // Events
    $mainInput.on('input', calculate);
    
    $slider.on('input', function() {
        const val = parseInt($(this).val());
        const mgPerKlik = selectedStrength / 240;
        
        if (inputMode === 'mg') {
            $mainInput.val((val * mgPerKlik).toFixed(2));
        } else {
            $mainInput.val(val);
        }
        calculate();
    });

    $quickSelect.on('click', 'button', function() {
        const val = parseFloat($(this).data('val'));
        $mainInput.val(val);
        calculate();
    });

    // Pen Strength Selection Change
    $('#reta-calc-strength-select').on('click', 'button', function() {
        selectedStrength = parseInt($(this).data('strength'));
        updateStrengthUI();
        
        // Update product preview price and image for selected variation
        const variation = currentProduct.strengths.find(s => s.strength === selectedStrength);
        if (variation) {
            $previewPrice.html(variation.price_html);
            if (variation.img) {
                $previewImg.attr('src', variation.img).removeClass('hidden');
                $previewPlaceholder.addClass('hidden');
            } else {
                $previewImg.addClass('hidden');
                $previewPlaceholder.removeClass('hidden');
            }
        }
        
        calculate();
    });

    // Shop Button Handler
    $('#reta-dosage-calculator').on('click', '#reta-calc-shop-btn', function() {
        if (currentProduct) {
            let url = currentProduct.url;
            const variation = currentProduct.strengths.find(s => s.strength === selectedStrength);
            if (variation) {
                url += '?variation_id=' + variation.id;
            }
            window.location.href = url;
        }
    });

    // Init
    initDropdowns();
    updateStrengthUI();
    toggleInteractiveState(false);
    
    // Clear preview card text and image
    $productNameDisplay.text('Select a Product');
    $previewName.text('Choose a product');
    $previewCat.text('Peptides');
    $previewPrice.html('');
    $previewImg.addClass('hidden');
    $previewPlaceholder.removeClass('hidden');
    
    // Setup quick select based on 'mg' initially
    updateQuickSelect();
    
    // Set default starting dose value in input
    $mainInput.val(0.25);
});
