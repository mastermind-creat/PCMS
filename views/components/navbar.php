<nav class="bg-white shadow-lg fixed top-0 left-0 right-0 z-50 no-print">
    <div class="max-w-full mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <!-- Logo and Brand -->
            <div class="flex items-center space-x-4">
                <button id="sidebarToggle" class="lg:hidden text-gray-600 hover:text-gray-900 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <a href="<?= url('dashboard') ?>" class="flex items-center space-x-2">
                    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white w-10 h-10 rounded-lg flex items-center justify-center">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="hidden md:block">
                        <h1 class="text-xl font-bold text-gray-800"><?= APP_SHORT_NAME ?></h1>
                        <p class="text-xs text-gray-500">Petty Cash Management</p>
                    </div>
                </a>
            </div>
            
            <!-- User Menu -->
            <div class="flex items-center space-x-4">
                <!-- Notifications -->
                <div class="relative" x-data="{ open: false, unreadCount: 0, notifications: [] }" 
                     x-init="
                        fetch('<?= url('notifications/recent') ?>')
                            .then(res => res.json())
                            .then(data => {
                                unreadCount = data.unread_count;
                                notifications = data.notifications;
                            });
                        setInterval(() => {
                            fetch('<?= url('notifications/recent') ?>')
                                .then(res => res.json())
                                .then(data => {
                                    unreadCount = data.unread_count;
                                    notifications = data.notifications;
                                });
                        }, 30000);
                     ">
                    <button @click="open = !open; if(open && unreadCount > 0) { fetch('<?= url('notifications/mark-read') ?>', {method: 'POST', body: '<?= CSRF_TOKEN_NAME ?>=<?= generateCsrfToken() ?>', headers: {'Content-Type': 'application/x-www-form-urlencoded'}}); unreadCount = 0; }" 
                            class="relative p-2 text-gray-600 hover:text-gray-900 focus:outline-none transition">
                        <i class="fas fa-bell text-xl"></i>
                        <template x-if="unreadCount > 0">
                            <span class="notification-badge" x-text="unreadCount"></span>
                        </template>
                    </button>
                    
                    <div x-show="open" @click.away="open = false" 
                         class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-2xl py-2 z-50 border border-gray-100"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         style="display: none;">
                        <div class="px-4 py-2 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="font-bold text-gray-800">Notifications</h3>
                            <a href="#" class="text-xs text-blue-600 hover:underline">Mark all as read</a>
                        </div>
                        <div class="max-h-96 overflow-y-auto">
                            <template x-if="notifications.length === 0">
                                <div class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-bell-slash text-2xl mb-2 opacity-20"></i>
                                    <p class="text-sm">No new notifications</p>
                                </div>
                            </template>
                            <template x-for="n in notifications" :key="n.id">
                                <div class="px-4 py-3 hover:bg-gray-50 transition cursor-pointer border-b border-gray-50"
                                     @click="if(n.link) window.location.href = n.link">
                                    <div class="flex items-start">
                                        <div :class="{
                                            'bg-blue-100 text-blue-600': n.type === 'info',
                                            'bg-green-100 text-green-600': n.type === 'success',
                                            'bg-yellow-100 text-yellow-600': n.type === 'warning',
                                            'bg-red-100 text-red-600': n.type === 'error'
                                        }" class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 mr-3">
                                            <i :class="{
                                                'fas fa-info-circle': n.type === 'info',
                                                'fas fa-check-circle': n.type === 'success',
                                                'fas fa-exclamation-triangle': n.type === 'warning',
                                                'fas fa-times-circle': n.type === 'error'
                                            }"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-bold text-gray-800" x-text="n.title"></p>
                                            <p class="text-xs text-gray-600 truncate" x-text="n.message"></p>
                                            <p class="text-[10px] text-gray-400 mt-1" x-text="new Date(n.created_at).toLocaleString()"></p>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div class="px-4 py-2 text-center border-t border-gray-100">
                            <a href="#" class="text-xs text-gray-500 hover:text-gray-800">View all notifications</a>
                        </div>
                    </div>
                </div>

                <!-- User Info -->
                <div class="hidden md:block text-right">
                    <p class="text-sm font-medium text-gray-800"><?= $_SESSION['first_name'] . ' ' . $_SESSION['last_name'] ?></p>
                    <p class="text-xs text-gray-500 capitalize"><?= str_replace('_', ' ', $_SESSION['role']) ?></p>
                </div>
                
                <!-- Profile Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 focus:outline-none">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 flex items-center justify-center text-white font-semibold">
                            <?= strtoupper(substr($_SESSION['first_name'], 0, 1) . substr($_SESSION['last_name'], 0, 1)) ?>
                        </div>
                        <i class="fas fa-chevron-down text-sm"></i>
                    </button>
                    
                    <div x-show="open" @click.away="open = false" 
                         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl py-2 z-50"
                         style="display: none;">
                        <a href="<?= url('profile') ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                            <i class="fas fa-user mr-2"></i> My Profile
                        </a>
                        <hr class="my-2">
                        <a href="<?= url('auth/logout') ?>" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Alpine.js for dropdown -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
