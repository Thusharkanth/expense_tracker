<!DOCTYPE html>
<html>
<head>
    <title>Expense Tracker</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-10">

    <div class="max-w-3xl mx-auto">

        <h1 class="text-3xl font-bold mb-6">
            Expense Tracker
        </h1>

        <!-- Expense Form -->
        <form action="/expenses" method="POST" class="bg-white p-6 rounded shadow mb-8">

            @csrf

            <div class="mb-4">
                <label class="block mb-1">Title</label>

                <input
                    type="text"
                    name="title"
                    class="w-full border p-2 rounded"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="block mb-1">Amount</label>

                <input
                    type="number"
                    step="0.01"
                    name="amount"
                    class="w-full border p-2 rounded"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="block mb-1">Category</label>

                <input
                    type="text"
                    name="category"
                    class="w-full border p-2 rounded"
                    required
                >
            </div>

            <button
                type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded"
            >
                Add Expense
            </button>

        </form>

        <!-- Expense List -->

        <div class="bg-white p-6 rounded shadow">

            <h2 class="text-xl font-semibold mb-4">
                All Expenses
            </h2>

            @foreach($expenses as $expense)

                <div class="border-b py-3 flex justify-between">

                    <div>
                        <p class="font-semibold">
                            {{ $expense->title }}
                        </p>

                        <p class="text-sm text-gray-500">
                            {{ $expense->category }}
                        </p>
                    </div>

                    <div class="font-bold text-green-600">
                        ${{ $expense->amount }}
                    </div>

                </div>

            @endforeach

        </div>

    </div>

</body>
</html>