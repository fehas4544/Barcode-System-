<x-app-layout>
    <div class="max-w-7xl mx-auto" x-data="{
        itemCode: 'ITEM' + Math.floor(1000000 + Math.random() * 9000000),
        customFields: [],
        variants: [
            { id: 1, batch: 'BTC' + Math.floor(100000 + Math.random() * 900000), barcode: 'BAR' + Math.floor(1000000 + Math.random() * 9000000) }
        ],
        addCustomField() {
            this.customFields.push({ name: '', value: '' });
        },
        removeCustomField(index) {
            this.customFields.splice(index, 1);
        },
        addVariant() {
            const newId = this.variants.length + 1;
            this.variants.push({ 
                id: newId, 
                batch: 'BTC' + Math.floor(100000 + Math.random() * 900000), 
                barcode: 'BAR' + Math.floor(1000000 + Math.random() * 9000000) 
            });
        },
        removeVariant(index) {
            if (this.variants.length > 1) {
                this.variants.splice(index, 1);
            }
        }
    }">
        <!-- Page Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Create Item</h1>
                <p class="text-sm text-gray-500">Add a new item to the inventory system</p>
            </div>
            <a href="#" class="inline-flex items-center px-4 py-2 bg-black border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-800 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- SECTION 1: Item Information -->
            <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-6 mb-6">
                <div class="flex items-center mb-4">
                    <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    <h2 class="text-lg font-semibold text-gray-800">Item Information</h2>
                </div>

                <div class="grid grid-cols-12 gap-6">
                    <!-- Item Name -->
                    <div class="col-span-8">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Item Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required placeholder="Enter New Item or Search Item Name / Item Code" 
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2">
                    </div>

                    <!-- Item Code -->
                    <div class="col-span-4">
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-sm font-medium text-gray-700">Item Code <span class="text-red-500">*</span></label>
                            <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded-full font-medium">Auto Generated</span>
                        </div>
                        <input type="text" name="item_code" x-model="itemCode" readonly
                               class="w-full bg-white rounded-md border-gray-300 shadow-sm text-gray-500 text-sm py-2 cursor-not-allowed">
                    </div>

                    <!-- Short Name -->
                    <div class="col-span-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Short Name</label>
                        <input type="text" name="short_name" placeholder="Enter short name" 
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2">
                    </div>

                    <!-- HSN Code -->
                    <div class="col-span-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">HSN Code</label>
                        <input type="text" name="hsn_code" placeholder="Enter HSN code" 
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2">
                    </div>

                    <!-- Unit -->
                    <div class="col-span-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                        <div class="flex">
                            <select name="unit" class="w-full rounded-l-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2">
                                <option value="">Select Unit</option>
                                <option>Pieces</option>
                                <option>Kg</option>
                            </select>
                            <button type="button" class="bg-blue-800 text-white px-3 rounded-r-md hover:bg-blue-900">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Supplier -->
                    <div class="col-span-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Supplier</label>
                        <div class="flex">
                            <input type="text" name="supplier" placeholder="Search supplier..." 
                                   class="w-full rounded-l-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2">
                            <button type="button" class="bg-blue-800 text-white px-3 rounded-r-md hover:bg-blue-900">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Brand -->
                    <div class="col-span-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Brand</label>
                        <div class="flex">
                            <input type="text" name="brand" placeholder="Search brand..." 
                                   class="w-full rounded-l-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2">
                            <button type="button" class="bg-blue-800 text-white px-3 rounded-r-md hover:bg-blue-900">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Category -->
                    <div class="col-span-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <div class="flex">
                            <input type="text" name="category" placeholder="Search category..." 
                                   class="w-full rounded-l-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2">
                            <button type="button" class="bg-blue-800 text-white px-3 rounded-r-md hover:bg-blue-900">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Photo -->
                    <div class="col-span-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Photo</label>
                        <input type="file" name="photo" class="w-full text-sm text-gray-500
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-md file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-white file:text-gray-700
                                  file:border-gray-300 file:border
                                  hover:file:bg-gray-50"/>
                    </div>

                    <!-- Description -->
                    <div class="col-span-12">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="2" placeholder="Enter item description" 
                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2"></textarea>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Extra Fields -->
            <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        <h2 class="text-lg font-semibold text-gray-800">Extra Fields</h2>
                    </div>
                    <button type="button" @click="addCustomField()" class="items-center px-4 py-1.5 bg-black text-white text-xs font-semibold rounded-md hover:bg-gray-800">
                        + Add Custom Field
                    </button>
                </div>
                
                <div x-show="customFields.length === 0" class="text-center py-6 text-gray-500 text-sm">
                    No extra fields added. Click "Add Field" to create custom fields.
                </div>

                <div class="space-y-4">
                    <template x-for="(field, index) in customFields" :key="index">
                        <div class="grid grid-cols-12 gap-4 items-end bg-white p-3 rounded-lg border border-gray-100 flex items-center">
                            <div class="col-span-5">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Field Name</label>
                                <input type="text" :name="'custom_fields[' + index + '][name]'" x-model="field.name" placeholder="e.g. Color" class="w-full rounded-md border-gray-300 text-sm py-1.5 shadow-sm">
                            </div>
                            <div class="col-span-6">
                                <label class="block text-xs font-medium text-gray-500 mb-1">Value</label>
                                <input type="text" :name="'custom_fields[' + index + '][value]'" x-model="field.value" placeholder="e.g. Red" class="w-full rounded-md border-gray-300 text-sm py-1.5 shadow-sm">
                            </div>
                            <div class="col-span-1 text-right">
                                <button type="button" @click="removeCustomField(index)" class="text-red-500 hover:text-red-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- SECTION 3: Item Variants -->
            <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-6 mb-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 01-2-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <h2 class="text-lg font-semibold text-gray-800">Item Variants</h2>
                    </div>
                    <button type="button" @click="addVariant()" class="items-center px-4 py-1.5 bg-black text-white text-xs font-semibold rounded-md hover:bg-gray-800">
                        + Add New Variant
                    </button>
                </div>

                <div class="space-y-6">
                    <template x-for="(variant, index) in variants" :key="index">
                        <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-100 relative">
                            <div class="flex justify-between items-center mb-4 border-b border-gray-50 pb-2">
                                <h3 class="text-md font-bold text-gray-800" x-text="'Variant #' + (index + 1)"></h3>
                                <button type="button" x-show="variants.length > 1" @click="removeVariant(index)" class="text-red-400 hover:text-red-600 text-xs flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    Remove Variant
                                </button>
                            </div>
                            
                            <div class="grid grid-cols-12 gap-6 mb-6">
                                <!-- Batch Number -->
                                <div class="col-span-4">
                                    <div class="flex items-center justify-between mb-1">
                                        <label class="block text-sm font-medium text-gray-700">Batch Number</label>
                                        <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded-full font-medium">Auto Generated</span>
                                    </div>
                                    <input type="text" :name="'variants[' + index + '][batch_number]'" x-model="variant.batch" readonly class="w-full bg-gray-50 rounded-md border-gray-300 shadow-sm text-gray-500 text-sm py-2">
                                </div>

                                <!-- Barcode -->
                                <div class="col-span-4">
                                    <div class="flex items-center justify-between mb-1">
                                        <label class="block text-sm font-medium text-gray-700">Barcode</label>
                                        <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded-full font-medium">Auto Generated</span>
                                    </div>
                                    <input type="text" :name="'variants[' + index + '][barcode]'" x-model="variant.barcode" readonly class="w-full bg-gray-50 rounded-md border-gray-300 shadow-sm text-gray-500 text-sm py-2">
                                </div>

                                <!-- Expiry Date -->
                                <div class="col-span-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date</label>
                                    <input type="date" :name="'variants[' + index + '][expiry_date]'" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2">
                                </div>
                            </div>

                            <!-- Pricing Row 1 -->
                            <div class="grid grid-cols-12 gap-6 mb-4">
                                <div class="col-span-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Buying Price</label>
                                    <div class="relative rounded-md shadow-sm">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                            <span class="text-gray-500 sm:text-sm">₹</span>
                                        </div>
                                        <input type="number" :name="'variants[' + index + '][buying_price]'" step="0.01" class="block w-full rounded-md border-gray-300 pl-7 focus:border-blue-500 focus:ring-blue-500 text-sm py-2" placeholder="0.00">
                                    </div>
                                </div>
                                <div class="col-span-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Sales Price</label>
                                    <div class="flex space-x-2">
                                        <div class="relative rounded-md shadow-sm flex-1">
                                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                <span class="text-gray-500 sm:text-sm">₹</span>
                                            </div>
                                            <input type="number" :name="'variants[' + index + '][sales_price]'" step="0.01" class="block w-full rounded-md border-gray-300 pl-7 focus:border-blue-500 focus:ring-blue-500 text-sm py-2" placeholder="0.00">
                                        </div>
                                        <div class="w-20 relative rounded-md shadow-sm">
                                            <input type="number" class="block w-full rounded-md border-gray-300 pr-6 focus:border-blue-500 focus:ring-blue-500 text-sm py-2" placeholder="0">
                                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                                <span class="text-gray-500 sm:text-sm">%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Pricing Row 2 -->
                            <div class="grid grid-cols-12 gap-6 mb-4">
                                <div class="col-span-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Minimum Price</label>
                                    <div class="flex space-x-2">
                                        <div class="relative rounded-md shadow-sm flex-1">
                                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                <span class="text-gray-500 sm:text-sm">₹</span>
                                            </div>
                                            <input type="number" :name="'variants[' + index + '][min_price]'" step="0.01" class="block w-full rounded-md border-gray-300 pl-7 focus:border-blue-500 focus:ring-blue-500 text-sm py-2" placeholder="0.00">
                                        </div>
                                        <div class="w-20 relative rounded-md shadow-sm">
                                            <input type="number" class="block w-full rounded-md border-gray-300 pr-6 focus:border-blue-500 focus:ring-blue-500 text-sm py-2" placeholder="0">
                                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                                <span class="text-gray-500 sm:text-sm">%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Wholesale Price</label>
                                    <div class="flex space-x-2">
                                        <div class="relative rounded-md shadow-sm flex-1">
                                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                <span class="text-gray-500 sm:text-sm">₹</span>
                                            </div>
                                            <input type="number" :name="'variants[' + index + '][wholesale_price]'" step="0.01" class="block w-full rounded-md border-gray-300 pl-7 focus:border-blue-500 focus:ring-blue-500 text-sm py-2" placeholder="0.00">
                                        </div>
                                        <div class="w-20 relative rounded-md shadow-sm">
                                            <input type="number" class="block w-full rounded-md border-gray-300 pr-6 focus:border-blue-500 focus:ring-blue-500 text-sm py-2" placeholder="0">
                                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                                <span class="text-gray-500 sm:text-sm">%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Pricing Row 3: MRP -->
                            <div class="grid grid-cols-12 gap-6 mb-6">
                                <div class="col-span-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">MRP</label>
                                    <div class="flex space-x-2">
                                        <div class="relative rounded-md shadow-sm flex-1">
                                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                <span class="text-gray-500 sm:text-sm">₹</span>
                                            </div>
                                            <input type="number" :name="'variants[' + index + '][mrp]'" step="0.01" class="block w-full rounded-md border-gray-300 pl-7 focus:border-blue-500 focus:ring-blue-500 text-sm py-2" placeholder="0.00">
                                        </div>
                                        <div class="w-20 relative rounded-md shadow-sm">
                                            <input type="number" class="block w-full rounded-md border-gray-300 pr-6 focus:border-blue-500 focus:ring-blue-500 text-sm py-2" placeholder="0">
                                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                                <span class="text-gray-500 sm:text-sm">%</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Discounts -->
                            <div class="grid grid-cols-12 gap-6 mb-6">
                                <div class="col-span-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Min Discount Percentage</label>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs text-gray-500 whitespace-nowrap">Sales Price: ₹ 0.00</span>
                                        <input type="number" class="block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm py-2" placeholder="0 %">
                                    </div>
                                </div>
                                <div class="col-span-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Max Discount Percentage</label>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs text-gray-500 whitespace-nowrap">Sales Price: ₹ 0.00</span>
                                        <input type="number" class="block w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm py-2" placeholder="0 %">
                                    </div>
                                </div>
                            </div>

                            <!-- Branch Stock Table -->
                            <div class="mt-6 bg-gray-50 p-4 rounded-lg">
                                <div class="grid grid-cols-12 gap-4 mb-3">
                                    <div class="col-span-4 font-bold text-xs uppercase text-gray-500">Branch</div>
                                    <div class="col-span-4 font-bold text-xs uppercase text-gray-500 text-center">Min Stock</div>
                                    <div class="col-span-4 font-bold text-xs uppercase text-gray-500 text-center">Opening Stock</div>
                                </div>
                                
                                <div class="space-y-3">
                                    <div class="grid grid-cols-12 gap-4 items-center">
                                        <div class="col-span-4 text-sm font-medium text-gray-700">Main Branch</div>
                                        <div class="col-span-4"><input type="number" class="w-full rounded-md border-gray-300 text-sm py-1"></div>
                                        <div class="col-span-4"><input type="number" class="w-full rounded-md border-gray-300 text-sm py-1"></div>
                                    </div>
                                    <div class="grid grid-cols-12 gap-4 items-center">
                                        <div class="col-span-4 text-sm font-medium text-gray-700">Sub Branch</div>
                                        <div class="col-span-4"><input type="number" class="w-full rounded-md border-gray-300 text-sm py-1"></div>
                                        <div class="col-span-4"><input type="number" class="w-full rounded-md border-gray-300 text-sm py-1"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Footer Action -->
            <div class="flex justify-end pb-12">
                <button type="submit" class="bg-blue-800 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-900 shadow-xl flex items-center transform transition hover:scale-105 active:scale-95">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Create Item New
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

