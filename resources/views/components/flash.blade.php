@if (session('success'))
    <p id="toast" class="fixed top-6 right-6 bg-green-100 px-4 py-3 text-green-800">{{ session('success') }}</p>
@elseif (session('error'))
    <p id="toast" class="fixed top-6 right-6 bg-red-100 px-4 py-3 text-red-700">{{ session('error') }}</p>
@endif
