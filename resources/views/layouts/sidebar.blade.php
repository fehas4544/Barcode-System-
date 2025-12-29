<aside class="w-64 bg-white border-r border-gray-200 min-h-screen flex flex-col transition-all duration-300">
    <!-- Logo / Brand -->
    <div class="h-16 flex items-center px-6 border-b border-gray-200">
        <span class="text-xl font-bold text-gray-800">Inventory</span>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-4">
        <ul class="space-y-1">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-2 text-gray-600 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>
            </li>

            <!-- Items Section (Dropdown) -->
            <li x-data="{ open: {{ request()->routeIs('items.*') ? 'true' : 'false' }} }">
                <button @click="open = !open" type="button" class="w-full bg-white text-gray-600 rounded-r-full mx-2 px-4 py-2 flex items-center cursor-pointer hover:bg-blue-50 hover:text-blue-700 transition-colors" :class="{ 'bg-blue-50 text-blue-700': open }">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    <span class="font-medium">Items</span>
                    <svg class="w-4 h-4 ml-auto transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <!-- Submenu -->
                <ul x-show="open" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform -translate-y-2"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 transform translate-y-0"
                    x-transition:leave-end="opacity-0 transform -translate-y-2"
                    class="mt-2 space-y-1 pl-12 pr-2">
                    <li>
                        <a href="{{ route('items.create') }}" class="block px-4 py-2 text-sm font-medium {{ request()->routeIs('items.create') ? 'bg-blue-100 text-blue-800' : 'text-gray-600 hover:text-blue-700 hover:bg-gray-50' }} rounded-lg transition-colors">
                            Items
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('items.barcode') }}" class="block px-4 py-2 text-sm {{ request()->routeIs('items.barcode') ? 'font-medium bg-blue-100 text-blue-800' : 'text-gray-600 hover:text-blue-700 hover:bg-gray-50' }} rounded-lg transition-colors">
                            Barcode
                        </a>
                    </li>
                </ul>
            </li>

            <!-- User Management Section -->
            <li>
                <a href="{{ route('users.index') }}" class="flex items-center px-6 py-2 text-gray-600 hover:bg-blue-50 hover:text-blue-700 transition-colors">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    User
                </a>
            </li>

        </ul>
    </nav>
</aside>
