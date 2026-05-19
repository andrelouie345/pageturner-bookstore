<nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo and Desktop Navigation -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <i class="fas fa-book text-primary text-2xl"></i>
                    <span class="text-xl font-bold text-primary">PageTurner</span>
                </a>
                
                <div class="hidden md:flex ml-10 space-x-1">
                    <a href="{{ route('home') }}" class="nav-link">Home</a>
                    <a href="{{ route('books.index') }}" class="nav-link">Books</a>
                    <a href="{{ route('categories.index') }}" class="nav-link">Categories</a>
                    
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="nav-link">Admin Dashboard</a>
                            <a href="{{ route('admin.books.index') }}" class="nav-link">Manage Books</a>
                            <a href="{{ route('admin.categories.create') }}" class="nav-link">Add Category</a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Right Side Actions -->
            <div class="flex items-center space-x-4">
                <!-- Shopping Cart Icon -->
                <a href="{{ route('cart.index') }}" class="relative group">
                    <div class="flex items-center space-x-1 text-gray-700 hover:text-primary transition-colors">
                        <i class="fas fa-shopping-cart text-lg"></i>
                        @php $cartCount = count(session()->get('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </div>
                    <span class="hidden md:block text-sm">Cart</span>
                </a>

                @guest
                    <a href="{{ route('login') }}" class="nav-link">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                @endguest
                
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="nav-link flex items-center space-x-1">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Admin</span>
                        </a>
                    @endif
                    <a href="{{ route('orders.index') }}" class="nav-link flex items-center space-x-1">
                        <i class="fas fa-shopping-bag"></i>
                        <span>My Orders</span>
                    </a>
                    <a href="{{ route('two-factor.setup') }}" class="nav-link flex items-center space-x-1">
                        <i class="fas fa-shield-alt"></i>
                        <span>2FA</span>
                    </a>
                    
                    <div class="relative" x-data="{ dropdownOpen: false }">
                        <button @click="dropdownOpen = !dropdownOpen" class="flex items-center space-x-2 text-gray-700 hover:text-primary transition-colors">
                            <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center">
                                <span class="text-white text-sm font-medium">{{ substr(auth()->user()->name, 0, 1) }}</span>
                            </div>
                            <span class="hidden md:block">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        
                        <div x-show="dropdownOpen" @click.away="dropdownOpen = false" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform scale-95"
                             x-transition:enter-end="opacity-100 transform scale-100"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1">
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                <i class="fas fa-user mr-2"></i> Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="block">
                                @csrf
                                <button type="submit" class="dropdown-item w-full text-left">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
                
                <!-- Mobile menu button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-700 hover:text-primary">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile Navigation -->
        <div x-show="mobileMenuOpen" x-transition class="md:hidden border-t border-gray-200">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}" class="mobile-nav-link">Home</a>
                <a href="{{ route('books.index') }}" class="mobile-nav-link">Books</a>
                <a href="{{ route('categories.index') }}" class="mobile-nav-link">Categories</a>
                <a href="{{ route('cart.index') }}" class="mobile-nav-link">
                    <i class="fas fa-shopping-cart mr-2"></i> Shopping Cart
                    @php $cartCount = count(session()->get('cart', [])); @endphp
                    @if($cartCount > 0)
                        <span class="ml-2 bg-red-500 text-white text-xs font-bold rounded-full px-2 py-0.5">{{ $cartCount }}</span>
                    @endif
                </a>
                
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="mobile-nav-link">Admin Dashboard</a>
                        <a href="{{ route('admin.books.index') }}" class="mobile-nav-link">Manage Books</a>
                    @endif
                    <a href="{{ route('orders.index') }}" class="mobile-nav-link">My Orders</a>
                    <a href="{{ route('two-factor.setup') }}" class="mobile-nav-link">2FA Setup</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.categories.create') }}" class="mobile-nav-link">Add Category</a>
                    @endif
                @endauth
                
                @guest
                    <a href="{{ route('login') }}" class="mobile-nav-link">Login</a>
                    <a href="{{ route('register') }}" class="mobile-nav-link">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<style>
.nav-link {
    @apply px-3 py-2 rounded-md text-gray-700 hover:text-primary hover:bg-gray-100 transition-all duration-200 font-medium;
}

.mobile-nav-link {
    @apply block px-3 py-2 rounded-md text-gray-700 hover:text-primary hover:bg-gray-100 transition-all duration-200 font-medium;
}

.dropdown-item {
    @apply block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-primary transition-colors;
}

.btn {
    @apply px-4 py-2 rounded-md font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2;
}

.btn-primary {
    @apply bg-primary text-white hover:bg-gray-800 focus:ring-primary;
}
</style>
