<x-app-layout>
    <div class="max-w-4xl mx-auto py-6" x-data="{
        search: '',
        paperSize: 'single',
        selectedTemplate: 1,
        showPreview: false,
        items: {{ $items->map(function($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'code' => $item->item_code,
                'unit' => $item->unit ?? 'Kg',
                'supplier' => $item->supplier ?? 'S.Abdulally, Col 12. Sri Lanka',
                'variants' => $item->variants->map(function($v) {
                    $expiryDate = $v->expiry_date ? \Carbon\Carbon::parse($v->expiry_date)->format('d/m/Y') : null;
                    $packedDate = $v->created_at ? \Carbon\Carbon::parse($v->created_at)->format('d/m/Y') : null;
                    return [
                        'batch' => $v->batch_number,
                        'barcode' => $v->barcode,
                        'expiry' => $expiryDate,
                        'packed' => $packedDate,
                        'mrp' => $v->mrp,
                    ];
                })
            ];
        })->toJson() }},
        selectedProduct: null,
        selectedVariant: null,
        get filteredItems() {
            if (this.search.length < 2) return [];
            return this.items.filter(i => 
                i.name.toLowerCase().includes(this.search.toLowerCase()) || 
                i.code.toLowerCase().includes(this.search.toLowerCase())
            );
        },
        get barcodeCount() {
            return this.paperSize === 'single' ? 1 : (this.paperSize === 'double' ? 2 : 3);
        },
        selectProduct(item) {
            this.selectedProduct = item;
            this.selectedVariant = item.variants.length > 0 ? item.variants[0] : null;
            this.search = '';
            this.showPreview = false;
        },
        selectTemplate(templateNum) {
            this.selectedTemplate = templateNum;
            // Keep preview visible if it was already shown
            if (this.showPreview && this.selectedProduct) {
                this.showPreview = true;
            }
        },
        generateBarcode() {
            if (this.selectedProduct) {
                this.showPreview = true;
                setTimeout(() => {
                    document.querySelector('#preview-section')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 100);
            }
        }
    }">
        <h1 class="text-2xl font-bold text-center text-blue-900 mb-8 uppercase tracking-wider">Barcode Generator</h1>

        <div class="space-y-6">
            <!-- Search Section -->
            <div class="relative bg-white rounded-lg shadow-sm border border-gray-100 p-4">
                <input type="text" x-model="search" placeholder="Search by Product Name or Item Code" 
                       class="w-full rounded-md border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                
                <!-- Search Results Dropdown -->
                <div x-show="filteredItems.length > 0" 
                     class="absolute left-0 right-0 mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-50 max-h-60 overflow-y-auto mx-4"
                     x-cloak>
                    <template x-for="item in filteredItems" :key="item.id">
                        <div @click="selectProduct(item)" 
                             class="px-4 py-2 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-0">
                            <div class="font-bold text-sm text-gray-800" x-text="item.name"></div>
                            <div class="text-xs text-gray-500" x-text="item.code"></div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Selected Product Details -->
            <div class="bg-blue-50 border border-blue-100 rounded-lg p-6 space-y-2 transition-all duration-300" 
                 :class="selectedProduct ? 'opacity-100 translate-y-0' : 'opacity-50 pointer-events-none'">
                <h2 class="text-blue-900 font-bold text-lg mb-3">
                    Selected: <span x-text="selectedProduct ? selectedProduct.name : 'No Product Selected'"></span>
                </h2>
                
                <div class="grid grid-cols-2 gap-y-4 text-sm" x-show="selectedProduct">
                    <div class="text-gray-600 font-medium">Batch No: 
                        <span class="text-gray-800 font-bold" x-text="selectedVariant ? selectedVariant.batch : 'N/A'"></span>
                    </div>
                    <div class="text-gray-600 font-medium">Barcode: 
                        <span class="text-gray-800 font-bold font-mono" x-text="selectedVariant ? selectedVariant.barcode : 'N/A'"></span>
                    </div>
                    <div class="text-gray-600 font-medium">EXP Date: 
                        <span class="text-gray-800 font-bold" x-text="selectedVariant && selectedVariant.expiry ? selectedVariant.expiry : 'N/A'"></span>
                    </div>
                    <div class="text-gray-600 font-medium">MRP: 
                        <span class="text-gray-800 font-bold text-lg" x-text="selectedVariant ? 'LKR ' + parseFloat(selectedVariant.mrp).toLocaleString() : 'N/A'"></span>
                    </div>
                    <div class="text-gray-600 font-medium">Item Code: 
                        <span class="text-gray-800 font-bold" x-text="selectedProduct.code"></span>
                    </div>
                </div>

                <div x-show="!selectedProduct" class="text-center py-4 text-gray-500 italic">
                    Search and select a product to see details
                </div>
            </div>

            <!-- Settings Row -->
            <div class="grid grid-cols-2 gap-6 p-1">
                <div>
                    <label class="block text-sm font-bold text-blue-900 mb-2">Template Size</label>
                    <select class="w-full rounded-md border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option>50mm x 25mm</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-blue-900 mb-2">Paper Size</label>
                    <select x-model="paperSize" class="w-full rounded-md border-gray-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="single">Single</option>
                        <option value="double">Double</option>
                        <option value="triple">Triple</option>
                    </select>
                </div>
            </div>

            <!-- Select Template Grid -->
            <div>
                <h3 class="text-sm font-bold text-blue-900 mb-4 px-1">Select Template</h3>
                <div class="grid grid-cols-3 gap-4">
                    <!-- Template 1 (Custom Design from Image) -->
                    <div @click="selectTemplate(1)" :class="selectedTemplate === 1 ? 'border-blue-500 ring-1 ring-blue-500' : 'border-gray-200'" class="bg-white border rounded-lg p-2 flex flex-col items-center justify-center cursor-pointer hover:border-blue-400 transition-colors shadow-sm">
                        <div class="w-full flex flex-col items-center justify-center bg-white space-y-0.5">
                            <span class="text-[9px] font-bold text-gray-800 uppercase" x-text="selectedProduct ? selectedProduct.name : 'PRODUCT NAME'"></span>
                            <div class="w-full flex justify-center">
                                <svg class="w-full h-8 text-black" fill="currentColor" viewBox="0 0 100 20">
                                    <rect width="2" height="20" x="5"></rect><rect width="1" height="20" x="10"></rect>
                                    <rect width="3" height="20" x="15"></rect><rect width="1" height="20" x="22"></rect>
                                    <rect width="2" height="20" x="28"></rect><rect width="4" height="20" x="35"></rect>
                                    <rect width="1" height="20" x="42"></rect><rect width="2" height="20" x="48"></rect>
                                    <rect width="1" height="20" x="54"></rect><rect width="3" height="20" x="60"></rect>
                                    <rect width="1" height="20" x="68"></rect><rect width="2" height="20" x="74"></rect>
                                    <rect width="1" height="20" x="80"></rect><rect width="4" height="20" x="85"></rect>
                                </svg>
                            </div>
                            <span class="text-[9px] font-medium text-gray-700 font-mono" x-text="selectedVariant ? selectedVariant.barcode : '2326498189'"></span>
                            <span class="text-[10px] font-bold text-black" x-text="selectedVariant ? 'Rs ' + parseFloat(selectedVariant.mrp).toFixed(2) : 'Rs 600.00'"></span>
                        </div>
                    </div>

                    <!-- Template 2 (Complete Label Design - Matching Reference Image) -->
                    <div @click="selectTemplate(2)" :class="selectedTemplate === 2 ? 'border-blue-500 ring-1 ring-blue-500' : 'border-gray-200'" class="bg-white border rounded-lg p-2 flex flex-col items-center justify-center cursor-pointer hover:border-blue-400 transition-colors shadow-sm">
                        <div class="w-full flex flex-col items-start justify-start bg-white space-y-0.5 px-1.5 py-1">
                            <!-- Product Name Section - Multilingual -->
                            <div class="w-full flex flex-col items-start justify-start space-y-0.5 mb-1">
                                <!-- English Product Name (Top, Bold, Uppercase) -->
                                <span class="text-[10px] font-bold text-gray-900 uppercase leading-tight w-full text-left" 
                                      x-text="selectedProduct ? selectedProduct.name.toUpperCase() : 'PRODUCT NAME'"
                                      style="font-family: Arial, sans-serif; letter-spacing: 0.02em;"></span>
                                <!-- Tamil Product Name (Middle) -->
                                <span class="text-[9px] font-semibold text-gray-800 leading-tight w-full text-left" 
                                      x-text="selectedProduct ? selectedProduct.name : 'தயாரிப்பு பெயர்'"
                                      style="font-family: 'Noto Sans Tamil', Arial, sans-serif;"></span>
                                <!-- Sinhala Product Name (Bottom) -->
                                <span class="text-[9px] font-semibold text-gray-800 leading-tight w-full text-left" 
                                      x-text="selectedProduct ? selectedProduct.name : 'නිෂ්පාදන නම'"
                                      style="font-family: 'Noto Sans Sinhala', Arial, sans-serif;"></span>
                            </div>
                            
                            <!-- Details Section - Matching Reference Image Layout -->
                            <div class="w-full flex flex-col items-start justify-start space-y-0.5 text-[7px] text-gray-700 leading-tight">
                                <!-- Packed Date -->
                                <div class="w-full flex items-start">
                                    <span class="font-medium">Pkd / පැකේජ් කළ දිනය / பேக்கேஜ் செய்யப்பட்ட தேதி:</span>
                                    <span class="font-bold ml-1" x-text="selectedVariant && selectedVariant.packed ? selectedVariant.packed : 'N/A'"></span>
                                </div>
                                
                                <!-- Expiry Date -->
                                <div class="w-full flex items-start">
                                    <span class="font-medium">Exp / கල் ඉකුත් වන දිනය / காலாவதி தேதி:</span>
                                    <span class="font-bold ml-1" x-text="selectedVariant && selectedVariant.expiry ? selectedVariant.expiry : 'N/A'"></span>
                                </div>
                                
                                <!-- Batch Number -->
                                <div class="w-full flex items-start">
                                    <span class="font-medium">Batch No / කණ්ඩායම් අංකය / தொகுதி எண்:</span>
                                    <span class="font-bold ml-1" x-text="selectedVariant && selectedVariant.batch ? selectedVariant.batch : 'N/A'"></span>
                                </div>
                            </div>
                            
                            <!-- Barcode SVG -->
                            <div class="w-full flex justify-center my-1">
                                <svg class="w-full h-8 text-black" fill="currentColor" viewBox="0 0 100 20">
                                    <rect width="2" height="20" x="5"></rect><rect width="1" height="20" x="10"></rect>
                                    <rect width="3" height="20" x="15"></rect><rect width="1" height="20" x="22"></rect>
                                    <rect width="2" height="20" x="28"></rect><rect width="4" height="20" x="35"></rect>
                                    <rect width="1" height="20" x="42"></rect><rect width="2" height="20" x="48"></rect>
                                    <rect width="1" height="20" x="54"></rect><rect width="3" height="20" x="60"></rect>
                                    <rect width="1" height="20" x="68"></rect><rect width="2" height="20" x="74"></rect>
                                    <rect width="1" height="20" x="80"></rect><rect width="4" height="20" x="85"></rect>
                                </svg>
                            </div>
                            
                            <!-- Barcode Number -->
                            <div class="w-full flex justify-center mb-0.5">
                                <span class="text-[8px] font-medium text-gray-700 font-mono" 
                                      x-text="selectedVariant && selectedVariant.barcode ? selectedVariant.barcode : 'BARCODE00X'"></span>
                            </div>
                            
                            <!-- Importer/Packer Information -->
                            <div class="w-full flex items-start justify-start mt-0.5">
                                <span class="text-[7px] font-medium text-gray-700 leading-tight" 
                                      x-text="selectedProduct && selectedProduct.supplier ? 'Imp & Packed by ' + selectedProduct.supplier : 'Imp & Packed by S.Abdulally, Col 12. Sri Lanka'"></span>
                            </div>
                        </div>
                    </div>

                    @for ($i = 3; $i <= 9; $i++)
                        <div @click="selectTemplate({{ $i }})" :class="selectedTemplate === {{ $i }} ? 'border-blue-500 ring-1 ring-blue-500' : 'border-gray-200'" class="bg-white border rounded-lg p-2 flex flex-col items-center justify-center cursor-pointer hover:border-blue-400 transition-colors shadow-sm">
                            <div class="w-full h-16 flex flex-col items-center justify-center bg-white">
                                <span class="text-[8px] text-gray-500 mb-1">BRAND NAME</span>
                                <div class="w-full flex justify-center">
                                    <svg class="w-3/4 h-8 text-black" fill="currentColor" viewBox="0 0 100 20">
                                        <rect width="2" height="20" x="5"></rect><rect width="1" height="20" x="10"></rect>
                                        <rect width="3" height="20" x="15"></rect><rect width="1" height="20" x="22"></rect>
                                        <rect width="2" height="20" x="28"></rect><rect width="4" height="20" x="35"></rect>
                                        <rect width="1" height="20" x="42"></rect><rect width="2" height="20" x="48"></rect>
                                        <rect width="1" height="20" x="54"></rect><rect width="3" height="20" x="60"></rect>
                                        <rect width="1" height="20" x="68"></rect><rect width="2" height="20" x="74"></rect>
                                        <rect width="1" height="20" x="80"></rect><rect width="4" height="20" x="85"></rect>
                                    </svg>
                                </div>
                                <span class="text-[8px] text-gray-500 mt-1" x-text="selectedVariant ? selectedVariant.barcode : 'BARCODE00X'"></span>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Preview Section -->
            <div id="preview-section" class="pt-8 text-center" x-show="selectedProduct && showPreview" x-transition>>
                <h3 class="text-sm font-bold text-blue-900 mb-6 uppercase tracking-widest">Generated Barcode (Preview)</h3>
                <div class="flex flex-wrap justify-center gap-4">
                    <template x-for="i in barcodeCount" :key="i">
                        <!-- Template 1: Simple Format -->
                        <div x-show="selectedTemplate === 1" class="inline-block bg-white border border-gray-200 p-6 rounded-xl shadow-md w-72 flex flex-col items-center justify-center space-y-1">
                            <span class="text-[11px] font-bold text-gray-800 uppercase tracking-tight text-center leading-tight mb-1" x-text="selectedProduct.name"></span>
                            <div class="w-full flex justify-center py-1">
                                <svg class="w-full h-12 text-black" fill="currentColor" viewBox="0 0 100 20">
                                    <rect width="2" height="20" x="5"></rect><rect width="1" height="20" x="10"></rect>
                                    <rect width="3" height="20" x="15"></rect><rect width="1" height="20" x="22"></rect>
                                    <rect width="2" height="20" x="28"></rect><rect width="4" height="20" x="35"></rect>
                                    <rect width="1" height="20" x="42"></rect><rect width="2" height="20" x="48"></rect>
                                    <rect width="1" height="20" x="54"></rect><rect width="1.5" height="20" x="60"></rect>
                                    <rect width="2.5" height="20" x="65"></rect><rect width="1" height="20" x="72"></rect>
                                    <rect width="3" height="20" x="78"></rect><rect width="2" height="20" x="85"></rect>
                                    <rect width="1" height="20" x="92"></rect>
                                </svg>
                            </div>
                            <span class="text-[11px] font-bold text-gray-700 tracking-widest font-mono" x-text="selectedVariant ? selectedVariant.barcode : ''"></span>
                            <div class="text-[14px] font-black text-black pt-1" x-text="selectedVariant ? 'Rs ' + parseFloat(selectedVariant.mrp).toFixed(2) : ''"></div>
                        </div>

                        <!-- Template 2: Detailed Multilingual Format -->
                        <div x-show="selectedTemplate === 2" class="inline-block bg-white border border-gray-200 p-6 rounded-xl shadow-md w-80 flex flex-col items-start justify-start space-y-1">
                            <!-- Product Name Section - Multilingual -->
                            <div class="w-full flex flex-col items-start justify-start space-y-0.5 mb-2">
                                <span class="text-[12px] font-bold text-gray-900 uppercase leading-tight w-full text-left" x-text="selectedProduct.name.toUpperCase()" style="font-family: Arial, sans-serif; letter-spacing: 0.02em;"></span>
                                <span class="text-[11px] font-semibold text-gray-800 leading-tight w-full text-left" x-text="selectedProduct.name" style="font-family: 'Noto Sans Tamil', Arial, sans-serif;"></span>
                                <span class="text-[11px] font-semibold text-gray-800 leading-tight w-full text-left" x-text="selectedProduct.name" style="font-family: 'Noto Sans Sinhala', Arial, sans-serif;"></span>
                            </div>
                            
                            <!-- Details Section -->
                            <div class="w-full flex flex-col items-start justify-start space-y-1 text-[9px] text-gray-700 leading-tight">
                                <div class="w-full flex items-start">
                                    <span class="font-medium">Pkd / පැකේජ් කළ දිනය / பேக்கேஜ் செய்யப்பட்ட தேதி:</span>
                                    <span class="font-bold ml-1" x-text="selectedVariant && selectedVariant.packed ? selectedVariant.packed : 'N/A'"></span>
                                </div>
                                <div class="w-full flex items-start">
                                    <span class="font-medium">Exp / කල් ඉකුත් වන දිනය / காலாவதி தேதி:</span>
                                    <span class="font-bold ml-1" x-text="selectedVariant && selectedVariant.expiry ? selectedVariant.expiry : 'N/A'"></span>
                                </div>
                                <div class="w-full flex items-start">
                                    <span class="font-medium">Batch No / කණ්ඩායම් අංකය / தொகுதி எண்:</span>
                                    <span class="font-bold ml-1" x-text="selectedVariant && selectedVariant.batch ? selectedVariant.batch : 'N/A'"></span>
                                </div>
                            </div>
                            
                            <!-- Barcode SVG -->
                            <div class="w-full flex justify-center my-2">
                                <svg class="w-full h-12 text-black" fill="currentColor" viewBox="0 0 100 20">
                                    <rect width="2" height="20" x="5"></rect><rect width="1" height="20" x="10"></rect>
                                    <rect width="3" height="20" x="15"></rect><rect width="1" height="20" x="22"></rect>
                                    <rect width="2" height="20" x="28"></rect><rect width="4" height="20" x="35"></rect>
                                    <rect width="1" height="20" x="42"></rect><rect width="2" height="20" x="48"></rect>
                                    <rect width="1" height="20" x="54"></rect><rect width="1.5" height="20" x="60"></rect>
                                    <rect width="2.5" height="20" x="65"></rect><rect width="1" height="20" x="72"></rect>
                                    <rect width="3" height="20" x="78"></rect><rect width="2" height="20" x="85"></rect>
                                    <rect width="1" height="20" x="92"></rect>
                                </svg>
                            </div>
                            
                            <!-- Barcode Number -->
                            <div class="w-full flex justify-center mb-1">
                                <span class="text-[10px] font-medium text-gray-700 font-mono" x-text="selectedVariant && selectedVariant.barcode ? selectedVariant.barcode : 'BARCODE00X'"></span>
                            </div>
                            
                            <!-- Importer/Packer Information -->
                            <div class="w-full flex items-start justify-start mt-1">
                                <span class="text-[9px] font-medium text-gray-700 leading-tight" x-text="selectedProduct && selectedProduct.supplier ? 'Imp & Packed by ' + selectedProduct.supplier : 'Imp & Packed by S.Abdulally, Col 12. Sri Lanka'"></span>
                            </div>
                        </div>

                        <!-- Template 3-9: Generic Format -->
                        <div x-show="selectedTemplate >= 3" class="inline-block bg-white border border-gray-200 p-6 rounded-xl shadow-md w-72 flex flex-col items-center justify-center space-y-1">
                            <span class="text-[9px] text-gray-500 mb-1">BRAND NAME</span>
                            <div class="w-full flex justify-center">
                                <svg class="w-3/4 h-12 text-black" fill="currentColor" viewBox="0 0 100 20">
                                    <rect width="2" height="20" x="5"></rect><rect width="1" height="20" x="10"></rect>
                                    <rect width="3" height="20" x="15"></rect><rect width="1" height="20" x="22"></rect>
                                    <rect width="2" height="20" x="28"></rect><rect width="4" height="20" x="35"></rect>
                                    <rect width="1" height="20" x="42"></rect><rect width="2" height="20" x="48"></rect>
                                    <rect width="1" height="20" x="54"></rect><rect width="1.5" height="20" x="60"></rect>
                                    <rect width="2.5" height="20" x="65"></rect><rect width="1" height="20" x="72"></rect>
                                    <rect width="3" height="20" x="78"></rect><rect width="2" height="20" x="85"></rect>
                                    <rect width="1" height="20" x="92"></rect>
                                </svg>
                            </div>
                            <span class="text-[9px] text-gray-500 mt-1" x-text="selectedVariant ? selectedVariant.barcode : 'BARCODE00X'"></span>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Buttons Row -->
            <div class="flex justify-center space-x-4 pt-6 pb-12">
                <button type="button" @click="generateBarcode()" :disabled="!selectedProduct" :class="!selectedProduct ? 'opacity-50 cursor-not-allowed' : 'hover:bg-blue-800'" class="bg-blue-900 text-white px-8 py-2.5 rounded shadow transition font-medium">
                    Generate Barcode
                </button>
                <button type="button" @click="window.print()" :disabled="!showPreview" :class="!showPreview ? 'opacity-50 cursor-not-allowed' : 'hover:bg-green-700'" class="bg-green-600 text-white px-8 py-2.5 rounded shadow transition font-medium">
                    Print Barcodes
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
