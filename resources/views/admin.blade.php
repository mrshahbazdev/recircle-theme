<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <title>ReCircle waitlist · admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
<div class="max-w-6xl mx-auto p-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold">ReCircle waitlist</h1>
            <p class="text-slate-500 text-sm">Total signups: <strong>{{ number_format($total) }}</strong></p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.waitlist.csv', ['key' => $key]) }}"
               class="rounded-lg bg-emerald-700 hover:bg-emerald-600 text-white font-semibold px-4 py-2 text-sm">
                Download CSV
            </a>
            <a href="{{ route('landing') }}"
               class="rounded-lg border border-slate-200 hover:border-slate-400 px-4 py-2 text-sm">
                ← Landing
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-slate-600 text-xs uppercase tracking-wider">
                <tr>
                    <th class="text-left px-4 py-3">#</th>
                    <th class="text-left px-4 py-3">Email</th>
                    <th class="text-left px-4 py-3">Store type</th>
                    <th class="text-left px-4 py-3">Country</th>
                    <th class="text-left px-4 py-3">Role</th>
                    <th class="text-left px-4 py-3">Created</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($entries as $e)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-slate-400">{{ $e->id }}</td>
                        <td class="px-4 py-3 font-medium">{{ $e->email }}</td>
                        <td class="px-4 py-3">{{ $e->store_type }}</td>
                        <td class="px-4 py-3">{{ $e->country }}</td>
                        <td class="px-4 py-3">{{ $e->role }}</td>
                        <td class="px-4 py-3 text-slate-500 text-xs">{{ $e->created_at?->toDayDateTimeString() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-slate-400">No signups yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $entries->appends(['key' => $key])->links() }}
    </div>
</div>
</body>
</html>
