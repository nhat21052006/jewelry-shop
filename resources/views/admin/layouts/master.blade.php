<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white min-h-screen px-6 py-6">
        <h2 class="text-2xl font-bold mb-6">Admin Panel</h2>

        <ul class="space-y-3">
            <li><a href="{{ route('admin.dashboard') }}" class="block py-2 hover:text-red-400">Dashboard</a></li>
            <li><a href="{{ route('admin.products.index') }}" class="block py-2 hover:text-red-400">Sản phẩm</a></li>
            <li><a href="{{ route('admin.categories.index') }}" class="block py-2 hover:text-red-400">Danh mục</a></li>
            <li><a href="{{ route('admin.orders.index') }}" class="block py-2 hover:text-red-400">Đơn hàng</a></li>
            <li><a href="{{ route('admin.users.index') }}" class="block py-2 hover:text-red-400">Người dùng</a></li>
        </ul>
    </aside>

    <!-- Content -->
    <main class="flex-1 p-10">
        @yield('content')
    </main>

</body>
</html>
