<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>ElectroCert | Add New Product</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet"/>
</head>
<body class="bg-[#f9f9ff] text-[#041b3c] min-h-screen flex items-center justify-center p-md">

    <div class="w-full max-w-2xl bg-white rounded-xl shadow-xl border border-[#c3c6d6] overflow-hidden">
        <div class="p-6 border-b border-[#c3c6d6] bg-[#f1f3ff]">
            <h2 class="text-xl font-bold text-[#003d9b]">Register New Product</h2>
            <p class="text-sm text-[#434654]">Please Enter Your Details.</p>
        </div>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-semibold">Product Name *</label>
                    <input name="name" required class="w-full px-4 py-2 border border-[#c3c6d6] rounded-lg focus:ring-2 focus:ring-[#003d9b]" placeholder="Wireless ECG Monitor" type="text"/>
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-semibold">Category *</label>
                    <select name="category" required class="w-full px-4 py-2 border border-[#c3c6d6] rounded-lg focus:ring-2 focus:ring-[#003d9b]">
                        <option value="Medical Device (Class IIa)">Medical Device (Class IIa)</option>
                        <option value="Industrial Controller">Industrial Controller</option>
                        <option value="Consumer Electronics">Consumer Electronics</option>
                        <option value="Telecommunications">Telecommunications</option>
                    </select>
                </div>

               <div class="flex flex-col gap-1">
    <label class="text-sm font-semibold">Model Number *</label>
    <input id="model_number" name="model_number" required class="w-full px-4 py-2 border border-[#c3c6d6] rounded-lg focus:ring-2 focus:ring-[#003d9b]" placeholder="WM-400-PRO" type="text"/>
</div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-semibold">Manufacturer Name *</label>
                    <input name="manufacturer" required class="w-full px-4 py-2 border border-[#c3c6d6] rounded-lg focus:ring-2 focus:ring-[#003d9b]" placeholder="ElectroCorp Ltd." type="text"/>
                </div>
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-sm font-semibold">Upload Technical Document (PDF Only, Optional)</label>
                <input type="file" name="document" accept="application/pdf" class="w-full p-3 bg-[#f1f3ff] border border-dashed border-[#c3c6d6] rounded-lg"/>
            </div>

            <div class="pt-4 border-t border-[#c3c6d6] flex items-center justify-end gap-3">
                <a href="{{ route('products.index') }}" class="px-5 py-2 text-[#434654] hover:bg-gray-100 rounded-lg font-semibold transition-colors">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-[#003d9b] text-white rounded-lg font-bold shadow hover:opacity-90 transition-opacity">
                    Submit
                </button>
            </div>
        </form>
    </div>

</body>


<script>
document.getElementById('model_number').addEventListener('input', function (e) {
    // Sab se pehle extra characters ko saaf kar rahe hain aur uppercase kar rahe hain
    let value = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    let formattedValue = '';

    // 1. Pehle 2 characters
    if (value.length > 0) {
        formattedValue += value.substring(0, 2);
    }
    // 2. Agle 3 characters se pehle underscore
    if (value.length > 2) {
        formattedValue += '-' + value.substring(2, 5);
    }
    // 3. Baaki characters se pehle underscore
    if (value.length > 5) {
        formattedValue += '-' + value.substring(5, 8);
    }

    // Input field mein formatted text wapas daal rahe hain
    e.target.value = formattedValue;
});
</script>
</html>